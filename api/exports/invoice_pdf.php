<?php
// ============================================================
//  api/exports/invoice_pdf.php
//
//  Generates a professional invoice PDF for any sale.
//
//  Usage:
//    GET ?id=42               → download PDF
//    GET ?id=42&preview=1     → open inline in browser
//    GET ?id=42&size=A5       → use A5 paper
//    GET ?id=42&size=80mm     → thermal 80mm receipt
//    GET ?id=42&size=57mm     → thermal 57mm receipt
//    GET ?id=42&size=A6       → compact A6
//    GET ?id=42&size=label    → 100×150mm label/ticket
//
//  Requires: composer require tecnickcom/tcpdf
// ============================================================

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';

requireAuthExport();

// ── Paper size definitions ───────────────────────────────────
//  [width_mm, height_mm, font_size_base, font_size_small, padding_mm]
const PAPER_SIZES = [
    'A4'     => [210,  297,  10, 8,  15],   // ISO 216 standard
    'A5'     => [148,  210,  9,  7,  12],   // Half of A4
    'A6'     => [105,  148,  8,  6,  8],    // Quarter of A4
    '80mm'   => [80,   0,    8,  7,  4],    // Thermal POS — dynamic height
    '57mm'   => [57,   0,    7,  6,  3],    // Compact thermal — dynamic height
    'dotmatrix' => [241, 279, 9,  7,  10],  // Tractor-fed 9.5" × 11"
    'label'  => [100,  150,  7,  6,  5],    // Shipping label / ticket
];

// ── Input validation ─────────────────────────────────────────
$saleId  = (int)($_GET['id']      ?? 0);
$size    = strtolower(trim($_GET['size']    ?? 'A4'));
$preview = !empty($_GET['preview']);

// Normalise size key
$sizeKey = match(true) {
    in_array($size, ['a4','A4'])         => 'A4',
    in_array($size, ['a5','A5'])         => 'A5',
    in_array($size, ['a6','A6'])         => 'A6',
    in_array($size, ['80mm','80'])       => '80mm',
    in_array($size, ['57mm','57'])       => '57mm',
    in_array($size, ['dotmatrix','dot']) => 'dotmatrix',
    in_array($size, ['label','ticket'])  => 'label',
    default                              => 'A4',
};

if (!$saleId) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Sale ID is required']);
    exit;
}

// ── Fetch sale data ──────────────────────────────────────────
$pdo = getDB();

$saleStmt = $pdo->prepare("
    SELECT s.*,
           COALESCE(c.name, 'Walk-in Customer') AS customer_name,
           c.phone   AS customer_phone,
           c.email   AS customer_email,
           c.address AS customer_address,
           u.name    AS cashier_name
    FROM   sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    LEFT JOIN users     u ON s.user_id     = u.id
    WHERE  s.id = ?
");
$saleStmt->execute([$saleId]);
$sale = $saleStmt->fetch();

if (!$sale) {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Sale not found']);
    exit;
}

$itemsStmt = $pdo->prepare("
    SELECT si.*, p.unit
    FROM   sale_items si
    LEFT JOIN products p ON si.product_id = p.id
    WHERE  si.sale_id = ?
    ORDER  BY si.id
");
$itemsStmt->execute([$saleId]);
$items = $itemsStmt->fetchAll();

// ── Load settings ────────────────────────────────────────────
$settings = [];
$settRows = $pdo->query("SELECT `key`, value FROM settings")->fetchAll();
foreach ($settRows as $r) $settings[$r['key']] = $r['value'];

$storeName    = $settings['store_name']     ?? 'My Store';
$storePhone   = $settings['store_phone']    ?? '';
$storeEmail   = $settings['store_email']    ?? '';
$storeAddress = $settings['store_address']  ?? '';
$currency     = $settings['currency_symbol'] ?? '$';
$footer       = $settings['receipt_footer'] ?? 'Thank you for your business!';

// ── Paper config ─────────────────────────────────────────────
[$w, $h, $fBase, $fSmall, $pad] = PAPER_SIZES[$sizeKey];

$isThermal  = in_array($sizeKey, ['80mm', '57mm']);
$isLabel    = $sizeKey === 'label';
$isDotMatrix = $sizeKey === 'dotmatrix';

// ── Build TCPDF ──────────────────────────────────────────────
// For thermal/label: estimate dynamic height
if ($isThermal || $isLabel) {
    $lineH  = $fBase * 0.4;  // mm per line approx
    $nItems = count($items);
    $h      = max(80, 35 + ($nItems * 8) + 40);  // header + lines + footer
}

$orientation = ($w > $h && !$isThermal && !$isLabel) ? 'L' : 'P';
$unit        = 'mm';
$pageSize    = $isThermal || $isLabel || $isDotMatrix
    ? [$w, $h]
    : strtoupper($sizeKey === 'A4' || $sizeKey === 'A5' || $sizeKey === 'A6' ? $sizeKey : [$w, $h]);

class StorePDF extends TCPDF {
    public string $footerText = '';
    public int    $footerFontSize = 7;
    public function Footer() {
        $this->SetY(-12);
        $this->SetFont('helvetica', 'I', $this->footerFontSize);
        $this->SetTextColor(150, 150, 150);
        $this->Cell(0, 5, $this->footerText, 0, 0, 'C');
    }
}

$pdf = new StorePDF($orientation, $unit, $pageSize, true, 'UTF-8', false);
$pdf->footerText     = $footer;
$pdf->footerFontSize = $fSmall - 1;

$pdf->SetCreator('StoreOS');
$pdf->SetAuthor($storeName);
$pdf->SetTitle('Invoice ' . $sale['invoice_number']);
$pdf->SetSubject('Invoice');
$pdf->SetKeywords('invoice, receipt, ' . $sale['invoice_number']);

$pdf->SetMargins($pad, $pad, $pad);
$pdf->SetAutoPageBreak(true, $isThermal ? 5 : 15);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(!$isThermal); // footer built into thermal manually
$pdf->AddPage();

// ── Helper colours ───────────────────────────────────────────
$cAccent  = [0,   150, 136];  // teal
$cDark    = [30,  30,  45];   // near-black
$cMid     = [80,  80,  95];   // medium grey
$cLight   = [220, 225, 235];  // light grey
$cWhite   = [255, 255, 255];

// ── PAGE WIDTH ───────────────────────────────────────────────
$pw = $pdf->getPageWidth() - 2 * $pad;

// ════════════════════════════════════════════════════════════
//  LAYOUT — A4 / A5 / A6 / Dot-Matrix
// ════════════════════════════════════════════════════════════
if (!$isThermal && !$isLabel) {

    // ── Header band ──────────────────────────────────────────
    $pdf->SetFillColor(30,30,45);
    $pdf->Rect($pad, $pad, $pw, ($fBase * 1.6), 'F');

    $pdf->SetTextColor(0,150,136);
    $pdf->SetFont('helvetica', 'B', $fBase + 4);
    $pdf->SetXY($pad + 3, $pad + 1);
    $pdf->Cell($pw * 0.6, $fBase * 1.6, $storeName, 0, 0, 'L');

    $pdf->SetTextColor(255,255,255);
    $pdf->SetFont('helvetica', 'B', $fBase + 2);
    $pdf->SetXY($pad, $pad + 1);
    $pdf->Cell($pw - 2, $fBase * 1.6, 'INVOICE', 0, 1, 'R');

    $y = $pad + ($fBase * 1.6) + 3;

    // ── Store info block (left) + Invoice meta (right) ───────
    $leftW  = $pw * 0.5;
    $rightW = $pw * 0.5;
    $colR   = $pad + $leftW;

    $pdf->SetTextColor(80,80,95);
    $pdf->SetFont('helvetica', '', $fSmall - 1);

    // Store address block
    $storeLines = array_filter([$storeAddress, $storePhone, $storeEmail]);
    $pdf->SetXY($pad, $y);
    foreach ($storeLines as $line) {
        $pdf->SetX($pad);
        $pdf->Cell($leftW, 4, $line, 0, 1, 'L');
    }

    // Invoice meta block (right)
    $metaY = $y;
    $meta  = [
        ['Invoice #',  $sale['invoice_number']],
        ['Date',       date('d M Y', strtotime($sale['sale_date']))],
        ['Cashier',    $sale['cashier_name']],
        ['Payment',    ucfirst($sale['payment_method'])],
        ['Status',     strtoupper($sale['status'])],
    ];
    foreach ($meta as [$label, $value]) {
        $pdf->SetXY($colR, $metaY);
        $pdf->SetTextColor(80,80,95);
        $pdf->SetFont('helvetica', '', $fSmall - 1);
        $pdf->Cell($rightW * 0.45, 4, $label . ':', 0, 0, 'L');
        $pdf->SetTextColor(30,30,45);
        $pdf->SetFont('helvetica', 'B', $fSmall - 1);
        $pdf->Cell($rightW * 0.55, 4, $value, 0, 0, 'L');
        $metaY += 4;
    }

    $y = max($pdf->GetY(), $metaY) + 4;

    // ── Bill To block ─────────────────────────────────────────
    $pdf->SetFillColor(220,225,235);
    $pdf->RoundedRect($pad, $y, $pw * 0.48, 20, 2, '1111', 'F');

    $pdf->SetXY($pad + 3, $y + 2);
    $pdf->SetFont('helvetica', 'B', $fSmall - 1);
    $pdf->SetTextColor(0,150,136);
    $pdf->Cell(0, 4, 'BILL TO', 0, 1, 'L');

    $pdf->SetX($pad + 3);
    $pdf->SetFont('helvetica', 'B', $fSmall);
    $pdf->SetTextColor(30,30,45);
    $pdf->Cell(0, 4, $sale['customer_name'], 0, 1, 'L');

    if ($sale['customer_phone']) {
        $pdf->SetX($pad + 3);
        $pdf->SetFont('helvetica', '', $fSmall - 1);
        $pdf->SetTextColor(80,80,95);
        $pdf->Cell(0, 3.5, $sale['customer_phone'], 0, 1, 'L');
    }
    if ($sale['customer_email']) {
        $pdf->SetX($pad + 3);
        $pdf->Cell(0, 3.5, $sale['customer_email'], 0, 1, 'L');
    }

    $y += 24;

    // ── Items table header ────────────────────────────────────
    $pdf->SetFillColor(30,30,45);
    $pdf->Rect($pad, $y, $pw, $fSmall + 2, 'F');

    $pdf->SetTextColor(255,255,255);
    $pdf->SetFont('helvetica', 'B', $fSmall - 1);
    $pdf->SetXY($pad + 2, $y);

    $colDesc  = $pw * 0.42;
    $colQty   = $pw * 0.10;
    $colUnit  = $pw * 0.17;
    $colDisc  = $pw * 0.11;
    $colTotal = $pw * 0.20;

    $pdf->Cell($colDesc,  $fSmall + 2, 'Description',  0, 0, 'L');
    $pdf->Cell($colQty,   $fSmall + 2, 'Qty',          0, 0, 'C');
    $pdf->Cell($colUnit,  $fSmall + 2, 'Unit Price',   0, 0, 'R');
    $pdf->Cell($colDisc,  $fSmall + 2, 'Disc%',        0, 0, 'C');
    $pdf->Cell($colTotal, $fSmall + 2, 'Total',        0, 0, 'R');

    $y += $fSmall + 2;

    // ── Items rows ────────────────────────────────────────────
    $rowH  = $fSmall + 1.5;
    $alt   = false;

    foreach ($items as $item) {
        if ($alt) {
            $pdf->SetFillColor(245, 246, 250);
            $pdf->Rect($pad, $y, $pw, $rowH, 'F');
        }
        $alt = !$alt;

        $pdf->SetTextColor(30,30,45);
        $pdf->SetFont('helvetica', '', $fSmall - 1);
        $pdf->SetXY($pad + 2, $y);

        $desc = $item['product_name'];
        if (strlen($desc) > 38) $desc = substr($desc, 0, 36) . '…';

        $pdf->Cell($colDesc,  $rowH, $desc, 0, 0, 'L');
        $pdf->Cell($colQty,   $rowH, number_format($item['quantity'], 2), 0, 0, 'C');
        $pdf->Cell($colUnit,  $rowH, $currency . number_format($item['unit_price'], 2), 0, 0, 'R');
        $pdf->Cell($colDisc,  $rowH, number_format($item['discount_pct'], 1) . '%', 0, 0, 'C');
        $pdf->SetFont('helvetica', 'B', $fSmall - 1);
        $pdf->Cell($colTotal, $rowH, $currency . number_format($item['total'], 2), 0, 0, 'R');

        $y += $rowH;
    }

    // ── Divider ───────────────────────────────────────────────
    $pdf->SetDrawColor(220,225,235);
    $pdf->Line($pad, $y + 1, $pad + $pw, $y + 1);
    $y += 4;

    // ── Totals block ──────────────────────────────────────────
    $totW   = $pw * 0.38;
    $totX   = $pad + $pw - $totW;
    $totH   = 4.5;

    $totals = [
        ['Subtotal',          $currency . number_format($sale['subtotal'], 2),        false],
        ['Discount',          '- ' . $currency . number_format($sale['discount_amount'], 2), false],
        ['Tax (' . number_format($sale['tax_amount'] / max($sale['subtotal'] - $sale['discount_amount'], 0.01) * 100, 0) . '%)',
                              $currency . number_format($sale['tax_amount'], 2),       false],
    ];

    foreach ($totals as [$lbl, $val, $bold]) {
        $pdf->SetXY($totX, $y);
        $pdf->SetFont('helvetica', '', $fSmall - 1);
        $pdf->SetTextColor(80,80,95);
        $pdf->Cell($totW * 0.55, $totH, $lbl, 0, 0, 'L');
        $pdf->SetFont('helvetica', $bold ? 'B' : '', $fSmall - 1);
        $pdf->SetTextColor(30,30,45);
        $pdf->Cell($totW * 0.45, $totH, $val, 0, 0, 'R');
        $y += $totH;
    }

    // Grand total row
    $pdf->SetFillColor(30,30,45);
    $pdf->Rect($totX - 2, $y, $totW + 2, $totH + 2, 'F');
    $pdf->SetXY($totX, $y);
    $pdf->SetFont('helvetica', 'B', $fBase);
    $pdf->SetTextColor(255,255,255);
    $pdf->Cell($totW * 0.5, $totH + 2, 'TOTAL', 0, 0, 'L');
    $pdf->Cell($totW * 0.5, $totH + 2, $currency . number_format($sale['total'], 2), 0, 0, 'R');

    $y += $totH + 6;

    // ── Payment note ──────────────────────────────────────────
    if ($sale['amount_paid'] > 0) {
        $pdf->SetXY($totX, $y);
        $pdf->SetFont('helvetica', '', $fSmall - 2);
        $pdf->SetTextColor(80,80,95);
        $pdf->Cell($totW, 4, 'Amount Paid: ' . $currency . number_format($sale['amount_paid'], 2), 0, 1, 'R');
        if ($sale['change_due'] > 0) {
            $pdf->SetX($totX);
            $pdf->Cell($totW, 4, 'Change Due: ' . $currency . number_format($sale['change_due'], 2), 0, 1, 'R');
        }
    }

    // ── Footer note ───────────────────────────────────────────
    $pdf->SetY(-25);
    $pdf->SetFont('helvetica', 'I', $fSmall - 2);
    $pdf->SetTextColor(80,80,95);
    $pdf->Cell($pw, 4, $footer, 0, 1, 'C');
    $pdf->SetFont('helvetica', '', $fSmall - 3);
    $pdf->Cell($pw, 3, 'Generated by StoreOS · ' . date('d M Y H:i'), 0, 0, 'C');

}

// ════════════════════════════════════════════════════════════
//  LAYOUT — THERMAL (80mm / 57mm)
// ════════════════════════════════════════════════════════════
elseif ($isThermal) {

    $y    = $pad;
    $font = 'courier';  // monospace for thermal printers

    // Store header
    $pdf->SetFont($font, 'B', $fBase + 1);
    $pdf->SetTextColor(30,30,45);
    $pdf->SetXY($pad, $y);
    $pdf->MultiCell($pw, 4.5, strtoupper($storeName), 0, 'C');
    $y = $pdf->GetY();

    if ($storeAddress) {
        $pdf->SetFont($font, '', $fSmall - 1);
        $pdf->SetTextColor(80,80,95);
        $pdf->SetXY($pad, $y);
        $pdf->MultiCell($pw, 3.5, $storeAddress, 0, 'C');
        $y = $pdf->GetY();
    }
    if ($storePhone) {
        $pdf->SetXY($pad, $y);
        $pdf->Cell($pw, 3.5, 'Tel: ' . $storePhone, 0, 1, 'C');
        $y = $pdf->GetY();
    }

    // Divider
    $pdf->SetDrawColor(80,80,95);
    $y += 1;
    $pdf->Line($pad, $y, $pad + $pw, $y);
    $y += 2;

    // Invoice meta
    $pdf->SetFont($font, '', $fSmall - 1);
    $pdf->SetTextColor(30,30,45);
    $metaPairs = [
        ['Invoice', $sale['invoice_number']],
        ['Date',    date('d/m/Y H:i', strtotime($sale['sale_date']))],
        ['Cashier', $sale['cashier_name']],
        ['Customer',$sale['customer_name']],
    ];
    foreach ($metaPairs as [$k, $v]) {
        $pdf->SetXY($pad, $y);
        $pdf->Cell($pw * 0.38, 3.5, $k . ':', 0, 0, 'L');
        $pdf->Cell($pw * 0.62, 3.5, $v, 0, 0, 'L');
        $y += 3.5;
    }

    $y += 1;
    $pdf->Line($pad, $y, $pad + $pw, $y);
    $y += 2;

    // Column headers
    $pdf->SetFont($font, 'B', $fSmall - 2);
    $pdf->SetXY($pad, $y);
    $descW  = $pw * 0.46;
    $qtyW   = $pw * 0.14;
    $priceW = $pw * 0.20;
    $totWc  = $pw * 0.20;
    $pdf->Cell($descW,  3.5, 'Item',  0, 0, 'L');
    $pdf->Cell($qtyW,   3.5, 'Qty',   0, 0, 'C');
    $pdf->Cell($priceW, 3.5, 'Price', 0, 0, 'R');
    $pdf->Cell($totWc,  3.5, 'Total', 0, 0, 'R');
    $y += 3.5;

    $pdf->Line($pad, $y, $pad + $pw, $y);
    $y += 1.5;

    // Items
    $pdf->SetFont($font, '', $fSmall - 2);
    $pdf->SetTextColor(30,30,45);
    foreach ($items as $item) {
        $name = $item['product_name'];
        if (strlen($name) > 16) $name = substr($name, 0, 15) . '.';
        $pdf->SetXY($pad, $y);
        $pdf->Cell($descW,  3.5, $name, 0, 0, 'L');
        $pdf->Cell($qtyW,   3.5, number_format($item['quantity'], 0), 0, 0, 'C');
        $pdf->Cell($priceW, 3.5, number_format($item['unit_price'], 2), 0, 0, 'R');
        $pdf->Cell($totWc,  3.5, number_format($item['total'], 2), 0, 0, 'R');
        $y += 3.5;
    }

    $y += 1;
    $pdf->Line($pad, $y, $pad + $pw, $y);
    $y += 2;

    // Totals
    $totals = [
        ['Subtotal',  number_format($sale['subtotal'], 2)],
        ['Discount',  '-' . number_format($sale['discount_amount'], 2)],
        ['Tax',       number_format($sale['tax_amount'], 2)],
    ];
    $pdf->SetFont($font, '', $fSmall - 2);
    foreach ($totals as [$k, $v]) {
        $pdf->SetXY($pad, $y);
        $pdf->Cell($pw * 0.6, 3.5, $k, 0, 0, 'L');
        $pdf->Cell($pw * 0.4, 3.5, $currency . $v, 0, 0, 'R');
        $y += 3.5;
    }

    // Grand total
    $y += 1;
    $pdf->SetFont($font, 'B', $fSmall);
    $pdf->SetXY($pad, $y);
    $pdf->Cell($pw * 0.5, 4.5, 'TOTAL', 0, 0, 'L');
    $pdf->Cell($pw * 0.5, 4.5, $currency . number_format($sale['total'], 2), 0, 0, 'R');
    $y += 5;

    if ($sale['change_due'] > 0) {
        $pdf->SetFont($font, '', $fSmall - 2);
        $pdf->SetXY($pad, $y);
        $pdf->Cell($pw * 0.5, 3.5, 'Change', 0, 0, 'L');
        $pdf->Cell($pw * 0.5, 3.5, $currency . number_format($sale['change_due'], 2), 0, 0, 'R');
        $y += 4;
    }

    $y += 2;
    $pdf->Line($pad, $y, $pad + $pw, $y);
    $y += 3;

    // Footer
    $pdf->SetFont($font, 'I', $fSmall - 2);
    $pdf->SetTextColor(80,80,95);
    $pdf->SetXY($pad, $y);
    $pdf->MultiCell($pw, 3.5, $footer, 0, 'C');
    $y = $pdf->GetY() + 1;
    $pdf->SetXY($pad, $y);
    $pdf->SetFont($font, '', $fSmall - 3);
    $pdf->Cell($pw, 3, date('d/m/Y H:i:s'), 0, 0, 'C');
}

// ════════════════════════════════════════════════════════════
//  LAYOUT — LABEL / TICKET (100×150mm)
// ════════════════════════════════════════════════════════════
else {
    $y = $pad;

    // Compact header
    $pdf->SetFillColor(30,30,45);
    $pdf->Rect(0, 0, $w, 12, 'F');
    $pdf->SetFont('helvetica', 'B', $fBase);
    $pdf->SetTextColor(255,255,255);
    $pdf->SetXY($pad, 2);
    $pdf->Cell($pw, 8, strtoupper($storeName), 0, 0, 'C');
    $y = 14;

    $pdf->SetFont('helvetica', 'B', $fSmall - 1);
    $pdf->SetTextColor(30,30,45);
    $pdf->SetXY($pad, $y);
    $pdf->Cell($pw, 4, $sale['invoice_number'], 0, 1, 'C');
    $y += 5;

    $pdf->SetFont('helvetica', '', $fSmall - 2);
    $pdf->SetTextColor(80,80,95);
    $pdf->SetXY($pad, $y);
    $pdf->Cell($pw, 3.5, date('d M Y', strtotime($sale['sale_date'])), 0, 1, 'C');
    $y += 4;

    // Items compact list
    $pdf->SetFont('helvetica', '', $fSmall - 2);
    $pdf->SetTextColor(30,30,45);
    foreach ($items as $item) {
        $pdf->SetXY($pad, $y);
        $name = strlen($item['product_name']) > 18 ? substr($item['product_name'], 0, 16) . '..' : $item['product_name'];
        $pdf->Cell($pw * 0.6, 3.5, $name, 0, 0, 'L');
        $pdf->Cell($pw * 0.4, 3.5, $currency . number_format($item['total'], 2), 0, 0, 'R');
        $y += 3.5;
    }

    $y += 1;
    $pdf->SetDrawColor(220,225,235);
    $pdf->Line($pad, $y, $pad + $pw, $y);
    $y += 2;

    // Total only
    $pdf->SetFont('helvetica', 'B', $fBase);
    $pdf->SetTextColor(30,30,45);
    $pdf->SetXY($pad, $y);
    $pdf->Cell($pw * 0.5, 5, 'TOTAL', 0, 0, 'L');
    $pdf->Cell($pw * 0.5, 5, $currency . number_format($sale['total'], 2), 0, 0, 'R');
    $y += 7;

    // Footer
    $pdf->SetFont('helvetica', 'I', $fSmall - 2);
    $pdf->SetTextColor(80,80,95);
    $pdf->SetXY($pad, $y);
    $pdf->Cell($pw, 3.5, $footer, 0, 0, 'C');
}

// ── Output ───────────────────────────────────────────────────
$filename = 'Invoice_' . $sale['invoice_number'] . '_' . $sizeKey . '.pdf';
$dest     = $preview ? 'I' : 'D';   // I = inline, D = download

$pdf->Output($filename, $dest);
exit;