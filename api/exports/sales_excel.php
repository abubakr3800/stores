<?php
// ============================================================
//  api/exports/sales_excel.php
//
//  Exports sales data as a professional .xlsx file.
//  Uses PhpSpreadsheet with proper formatting, column widths,
//  frozen headers, and a summary sheet.
//
//  Usage:
//    GET /api/exports/sales_excel.php
//    GET ?from=2024-01-01&to=2024-01-31
//    GET ?status=completed
//
//  Requires: composer require phpoffice/phpspreadsheet
// ============================================================

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Chart\Chart;

requireAuthExport();

$pdo = getDB();

// ── Query params ─────────────────────────────────────────────
// Default to current month if dates not provided or empty
$from   = !empty($_GET['from'])   ? $_GET['from']   : date('Y-m-01');
$to     = !empty($_GET['to'])     ? $_GET['to']     : date('Y-m-d');
$status = $_GET['status'] ?? '';

// ── Load settings ─────────────────────────────────────────────
$settings = [];
foreach ($pdo->query("SELECT `key`, value FROM settings")->fetchAll() as $r) {
    $settings[$r['key']] = $r['value'];
}
$storeName = $settings['store_name']      ?? 'My Store';
$currency  = $settings['currency_symbol'] ?? '$';

// ── Fetch data ─────────────────────────────────────────────────
$where  = ['s.sale_date >= ?', 's.sale_date <= ?'];
$params = [$from . ' 00:00:00', $to . ' 23:59:59'];
if ($status) { $where[] = 's.status = ?'; $params[] = $status; }

$sales = $pdo->prepare("
    SELECT s.invoice_number,
           DATE_FORMAT(s.sale_date,'%d/%m/%Y')   AS sale_date,
           TIME_FORMAT(s.sale_date,'%H:%i')       AS sale_time,
           COALESCE(c.name,'Walk-in')             AS customer,
           u.name                                 AS cashier,
           s.subtotal, s.discount_amount,
           s.tax_amount, s.total,
           s.amount_paid, s.change_due,
           s.payment_method, s.status,
           (SELECT COUNT(*) FROM sale_items WHERE sale_id=s.id) AS items_count
    FROM   sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    LEFT JOIN users     u ON s.user_id     = u.id
    WHERE  " . implode(' AND ', $where) . "
    ORDER  BY s.sale_date DESC
");
$sales->execute($params);
$rows = $sales->fetchAll();

// ── Fetch line items for detail sheet ─────────────────────────
$detail = $pdo->prepare("
    SELECT s.invoice_number,
           DATE_FORMAT(s.sale_date,'%d/%m/%Y') AS sale_date,
           si.product_name, si.sku,
           si.quantity, si.unit_price,
           si.discount_pct, si.tax_rate, si.total
    FROM   sale_items si
    JOIN   sales s ON si.sale_id = s.id
    WHERE  " . implode(' AND ', $where) . "
    ORDER  BY s.sale_date DESC, s.id, si.id
");
$detail->execute($params);
$detailRows = $detail->fetchAll();

// ── Summary totals ─────────────────────────────────────────────
$totalRevenue  = array_sum(array_column($rows, 'total'));
$totalTax      = array_sum(array_column($rows, 'tax_amount'));
$totalDiscount = array_sum(array_column($rows, 'discount_amount'));
$countSales    = count($rows);

// ════════════════════════════════════════════════════════════
//  BUILD SPREADSHEET
// ════════════════════════════════════════════════════════════
$spreadsheet = new Spreadsheet();
$spreadsheet->getProperties()
    ->setCreator('StoreOS')
    ->setLastModifiedBy('StoreOS')
    ->setTitle('Sales Report — ' . $storeName)
    ->setSubject('Sales Export')
    ->setDescription('Sales report from ' . $from . ' to ' . $to)
    ->setKeywords('sales report invoice');

// ── Colour palette ─────────────────────────────────────────────
$clrHeader   = '0D1320';   // dark navy
$clrAccent   = '00B894';   // teal
$clrAltRow   = 'F4F6FA';   // light grey for alternate rows
$clrTotalBg  = 'E8F5F3';   // light teal for totals
$clrWhite    = 'FFFFFF';
$clrText     = '111827';
$clrMuted    = '6B7280';
$clrBorder   = 'D1D5DB';

// ════════════════════════════════════════════════════════════
//  SHEET 1 — Summary
// ════════════════════════════════════════════════════════════
$summary = $spreadsheet->getActiveSheet();
$summary->setTitle('Summary');

// Store name + report title
$summary->setCellValue('A1', $storeName);
$summary->setCellValue('A2', 'Sales Report: ' . $from . ' → ' . $to);
$summary->setCellValue('A3', 'Generated: ' . date('d M Y H:i'));

$summary->getStyle('A1')->applyFromArray([
    'font' => ['bold' => true, 'size' => 16, 'color' => ['argb' => 'FF' . $clrAccent]],
]);
$summary->getStyle('A2')->applyFromArray([
    'font' => ['bold' => true, 'size' => 12, 'color' => ['argb' => 'FF' . $clrText]],
]);
$summary->getStyle('A3')->applyFromArray([
    'font' => ['size' => 9, 'color' => ['argb' => 'FF' . $clrMuted]],
]);

// KPI boxes
$kpis = [
    ['B5', 'C5', 'Total Sales',    $countSales,                       false],
    ['B6', 'C6', 'Total Revenue',  $currency . number_format($totalRevenue,  2), true],
    ['B7', 'C7', 'Total Tax',      $currency . number_format($totalTax,      2), true],
    ['B8', 'C8', 'Total Discounts',$currency . number_format($totalDiscount, 2), true],
];

$summary->setCellValue('A5', '📊 Key Metrics');
$summary->getStyle('A5')->applyFromArray(['font' => ['bold' => true, 'size' => 11]]);

foreach ($kpis as [$labelCell, $valCell, $label, $value, $isCurrency]) {
    $summary->setCellValue($labelCell, $label);
    $summary->setCellValue($valCell,   $value);
    $summary->getStyle($labelCell)->applyFromArray([
        'font'      => ['color' => ['argb' => 'FF' . $clrMuted], 'size' => 10],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    ]);
    $summary->getStyle($valCell)->applyFromArray([
        'font'      => ['bold' => true, 'size' => 11, 'color' => ['argb' => 'FF' . $clrText]],
        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . $clrTotalBg]],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
    ]);
}

// Payment method breakdown
$payBreak = [];
foreach ($rows as $r) {
    $pm = $r['payment_method'];
    if (!isset($payBreak[$pm])) $payBreak[$pm] = ['count' => 0, 'total' => 0];
    $payBreak[$pm]['count']++;
    $payBreak[$pm]['total'] += $r['total'];
}

$summary->setCellValue('A11', '💳 Payment Methods');
$summary->getStyle('A11')->applyFromArray(['font' => ['bold' => true, 'size' => 11]]);
$summary->setCellValue('B12', 'Method');
$summary->setCellValue('C12', 'Count');
$summary->setCellValue('D12', 'Revenue');
$summary->getStyle('B12:D12')->applyFromArray([
    'font' => ['bold' => true, 'color' => ['argb' => 'FF' . $clrWhite]],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . $clrHeader]],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
]);

$row = 13;
foreach ($payBreak as $method => $data) {
    $summary->setCellValue('B' . $row, ucfirst($method));
    $summary->setCellValue('C' . $row, $data['count']);
    $summary->setCellValue('D' . $row, $currency . number_format($data['total'], 2));
    $row++;
}

foreach (['A', 'B', 'C', 'D'] as $col) {
    $summary->getColumnDimension($col)->setAutoSize(true);
}

// ════════════════════════════════════════════════════════════
//  SHEET 2 — Sales List
// ════════════════════════════════════════════════════════════
$sheet = $spreadsheet->createSheet();
$sheet->setTitle('Sales');

// Header row
$headers = [
    'A' => 'Invoice #',
    'B' => 'Date',
    'C' => 'Time',
    'D' => 'Customer',
    'E' => 'Cashier',
    'F' => 'Items',
    'G' => 'Subtotal',
    'H' => 'Discount',
    'I' => 'Tax',
    'J' => 'Total',
    'K' => 'Paid',
    'L' => 'Change',
    'M' => 'Payment',
    'N' => 'Status',
];

foreach ($headers as $col => $label) {
    $sheet->setCellValue($col . '1', $label);
}

$sheet->getStyle('A1:N1')->applyFromArray([
    'font'      => ['bold' => true, 'color' => ['argb' => 'FF' . $clrWhite], 'size' => 10],
    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . $clrHeader]],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF' . $clrBorder]]],
]);
$sheet->getRowDimension(1)->setRowHeight(20);

// Freeze header
$sheet->freezePane('A2');

// Data rows
$rowNum = 2;
foreach ($rows as $i => $r) {
    $isAlt = ($i % 2 === 1);
    $bgClr = $isAlt ? $clrAltRow : $clrWhite;

    $sheet->setCellValue('A' . $rowNum, $r['invoice_number']);
    $sheet->setCellValue('B' . $rowNum, $r['sale_date']);
    $sheet->setCellValue('C' . $rowNum, $r['sale_time']);
    $sheet->setCellValue('D' . $rowNum, $r['customer']);
    $sheet->setCellValue('E' . $rowNum, $r['cashier']);
    $sheet->setCellValue('F' . $rowNum, (int)$r['items_count']);
    $sheet->setCellValue('G' . $rowNum, (float)$r['subtotal']);
    $sheet->setCellValue('H' . $rowNum, (float)$r['discount_amount']);
    $sheet->setCellValue('I' . $rowNum, (float)$r['tax_amount']);
    $sheet->setCellValue('J' . $rowNum, (float)$r['total']);
    $sheet->setCellValue('K' . $rowNum, (float)$r['amount_paid']);
    $sheet->setCellValue('L' . $rowNum, (float)$r['change_due']);
    $sheet->setCellValue('M' . $rowNum, $r['payment_method']);
    $sheet->setCellValue('N' . $rowNum, $r['status']);

    // Row background
    $sheet->getStyle('A' . $rowNum . ':N' . $rowNum)->applyFromArray([
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . $bgClr]],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['argb' => 'FF' . $clrBorder]]],
    ]);

    // Currency format for numeric columns
    foreach (['G', 'H', 'I', 'J', 'K', 'L'] as $col) {
        $sheet->getStyle($col . $rowNum)
              ->getNumberFormat()
              ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
    }

    // Status colour
    $statusColor = match($r['status']) {
        'completed' => '10B981',
        'refunded'  => 'EF4444',
        'void'      => '6B7280',
        default     => $clrText,
    };
    $sheet->getStyle('N' . $rowNum)->applyFromArray([
        'font' => ['color' => ['argb' => 'FF' . $statusColor], 'bold' => true],
    ]);

    $rowNum++;
}

// Totals row
$totalRow = $rowNum;
$sheet->setCellValue('A' . $totalRow, 'TOTALS');
$sheet->setCellValue('G' . $totalRow, array_sum(array_column($rows, 'subtotal')));
$sheet->setCellValue('H' . $totalRow, array_sum(array_column($rows, 'discount_amount')));
$sheet->setCellValue('I' . $totalRow, array_sum(array_column($rows, 'tax_amount')));
$sheet->setCellValue('J' . $totalRow, $totalRevenue);

$sheet->getStyle('A' . $totalRow . ':N' . $totalRow)->applyFromArray([
    'font' => ['bold' => true, 'color' => ['argb' => 'FF' . $clrWhite]],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . $clrHeader]],
]);
foreach (['G', 'H', 'I', 'J'] as $col) {
    $sheet->getStyle($col . $totalRow)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
}

// Column widths
$colWidths = ['A'=>16,'B'=>11,'C'=>7,'D'=>20,'E'=>16,'F'=>6,'G'=>12,'H'=>10,'I'=>10,'J'=>12,'K'=>12,'L'=>10,'M'=>11,'N'=>11];
foreach ($colWidths as $col => $w) {
    $sheet->getColumnDimension($col)->setWidth($w);
}

// Auto-filter
$sheet->setAutoFilter('A1:N1');

// ════════════════════════════════════════════════════════════
//  SHEET 3 — Line Items Detail
// ════════════════════════════════════════════════════════════
$detail_sheet = $spreadsheet->createSheet();
$detail_sheet->setTitle('Item Details');

$dHeaders = ['A'=>'Invoice #','B'=>'Date','C'=>'Product','D'=>'SKU','E'=>'Qty','F'=>'Unit Price','G'=>'Disc%','H'=>'Tax%','I'=>'Line Total'];
foreach ($dHeaders as $col => $label) $detail_sheet->setCellValue($col . '1', $label);

$detail_sheet->getStyle('A1:I1')->applyFromArray([
    'font' => ['bold' => true, 'color' => ['argb' => 'FF' . $clrWhite], 'size' => 10],
    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . $clrAccent]],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
]);
$detail_sheet->getRowDimension(1)->setRowHeight(20);
$detail_sheet->freezePane('A2');

$dr = 2;
foreach ($detailRows as $i => $d) {
    $bg = ($i % 2 === 1) ? $clrAltRow : $clrWhite;
    $detail_sheet->setCellValue('A' . $dr, $d['invoice_number']);
    $detail_sheet->setCellValue('B' . $dr, $d['sale_date']);
    $detail_sheet->setCellValue('C' . $dr, $d['product_name']);
    $detail_sheet->setCellValue('D' . $dr, $d['sku']);
    $detail_sheet->setCellValue('E' . $dr, (float)$d['quantity']);
    $detail_sheet->setCellValue('F' . $dr, (float)$d['unit_price']);
    $detail_sheet->setCellValue('G' . $dr, (float)$d['discount_pct']);
    $detail_sheet->setCellValue('H' . $dr, (float)$d['tax_rate']);
    $detail_sheet->setCellValue('I' . $dr, (float)$d['total']);
    $detail_sheet->getStyle('A' . $dr . ':I' . $dr)->applyFromArray([
        'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . $bg]],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['argb' => 'FF' . $clrBorder]]],
    ]);
    foreach (['F', 'I'] as $col) {
        $detail_sheet->getStyle($col . $dr)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2);
    }
    $dr++;
}

foreach (['A'=>16,'B'=>11,'C'=>28,'D'=>12,'E'=>7,'F'=>12,'G'=>7,'H'=>7,'I'=>13] as $col => $w) {
    $detail_sheet->getColumnDimension($col)->setWidth($w);
}
$detail_sheet->setAutoFilter('A1:I1');

// ── Set active sheet to Sales ─────────────────────────────────
$spreadsheet->setActiveSheetIndex(1);

// ── Output ────────────────────────────────────────────────────
$filename = 'Sales_' . $storeName . '_' . $from . '_to_' . $to . '.xlsx';
$filename = preg_replace('/[^A-Za-z0-9_\-.]/', '_', $filename);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
header('Pragma: public');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;