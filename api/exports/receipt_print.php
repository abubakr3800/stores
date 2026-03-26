<!DOCTYPE html>
<html lang="en">
<!--
  api/exports/receipt_print.php
  Thermal-optimized HTML receipt for browser printing.
  Works as both a screen preview and direct print trigger.

  Usage:
    GET ?id=42              → default 80mm thermal
    GET ?id=42&size=80mm    → 80mm thermal
    GET ?id=42&size=57mm    → 57mm thermal
    GET ?id=42&size=A4      → A4 full invoice style
    GET ?id=42&size=A5      → A5
    GET ?id=42&size=A6      → A6
    GET ?id=42&size=label   → 100×58mm label/ticket
    GET ?id=42&auto=1       → auto-open print dialog
-->
<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';

requireAuthExport();

$pdo    = getDB();
$id     = (int)($_GET['id']   ?? 0);
$size   = strtolower($_GET['size'] ?? '80mm');
$auto   = !empty($_GET['auto']);

if (!$id) { echo '<p style="color:red;font-family:monospace">Error: Sale ID required</p>'; exit; }

// ── Fetch data ─────────────────────────────────────────────
$saleStmt = $pdo->prepare("
    SELECT s.*,
           COALESCE(c.name,'Walk-in Customer')  AS customer_name,
           c.phone   AS customer_phone,
           u.name    AS cashier_name
    FROM   sales s
    LEFT JOIN customers c ON s.customer_id = c.id
    LEFT JOIN users     u ON s.user_id     = u.id
    WHERE  s.id = ?
");
$saleStmt->execute([$id]);
$sale = $saleStmt->fetch();
if (!$sale) { echo '<p style="color:red;font-family:monospace">Error: Sale not found</p>'; exit; }

$items = $pdo->prepare("SELECT * FROM sale_items WHERE sale_id = ? ORDER BY id");
$items->execute([$id]);
$items = $items->fetchAll();

$settings = [];
foreach ($pdo->query("SELECT `key`, value FROM settings")->fetchAll() as $r) {
    $settings[$r['key']] = $r['value'];
}
$storeName    = $settings['store_name']      ?? 'My Store';
$storePhone   = $settings['store_phone']     ?? '';
$storeEmail   = $settings['store_email']     ?? '';
$storeAddress = $settings['store_address']   ?? '';
$currency     = $settings['currency_symbol'] ?? '$';
$footer       = $settings['receipt_footer']  ?? 'Thank you for your business!';

// ── Size config ─────────────────────────────────────────────
// [page_width_mm, font_size_px, font_family, padding_mm, show_logo]
$sizes = [
    '80mm'  => [80,   11, 'Courier New, monospace', 3,  false],
    '57mm'  => [57,   9,  'Courier New, monospace', 2,  false],
    'A4'    => [210,  12, 'Arial, sans-serif',       15, true],
    'A5'    => [148,  11, 'Arial, sans-serif',       12, true],
    'A6'    => [105,  10, 'Arial, sans-serif',       8,  true],
    'label' => [58,   8,  'Courier New, monospace', 2,  false],
];

$sizeKey = array_key_exists($size, $sizes) ? $size : '80mm';
[$pageW, $fontSize, $fontFamily, $pagePad, $showLogo] = $sizes[$sizeKey];

$isThermal = in_array($sizeKey, ['80mm', '57mm', 'label']);
$pageH     = $isThermal ? 'auto' : match($sizeKey) {
    'A4'    => '297mm',
    'A5'    => '210mm',
    'A6'    => '148mm',
    default => 'auto',
};

$dividerChar = $isThermal ? str_repeat('-', $sizeKey === '57mm' ? 28 : 40) : '';
$lineH       = $isThermal ? 1.3 : 1.5;
?>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Receipt — <?= htmlspecialchars($sale['invoice_number']) ?></title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: <?= $fontFamily ?>;
    font-size: <?= $fontSize ?>px;
    line-height: <?= $lineH ?>;
    color: #000;
    background: <?= $isThermal ? '#fff' : '#f0f2f5' ?>;
}

/* ── Screen preview wrapper ── */
.receipt-wrapper {
    background: #fff;
    <?php if (!$isThermal): ?>
    margin: 20px auto;
    padding: <?= $pagePad ?>mm;
    width: <?= $pageW ?>mm;
    min-height: <?= $pageH ?>;
    box-shadow: 0 4px 24px rgba(0,0,0,.15);
    border-radius: 4px;
    <?php else: ?>
    margin: 0 auto;
    padding: <?= $pagePad ?>mm;
    width: <?= $pageW ?>mm;
    <?php endif; ?>
}

/* ── Header ── */
.store-name {
    font-size: <?= $fontSize + ($isThermal ? 3 : 6) ?>px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 2px;
    <?php if (!$isThermal): ?>
    color: #0d1320;
    letter-spacing: 1px;
    <?php endif; ?>
}
.store-sub {
    text-align: center;
    font-size: <?= $fontSize - 1 ?>px;
    color: #555;
    margin-bottom: 2px;
}
.divider-line {
    border: none;
    border-top: 1px <?= $isThermal ? 'dashed' : 'solid' ?> #ccc;
    margin: 4px 0;
}
.divider-text {
    font-family: Courier New, monospace;
    color: #aaa;
    font-size: <?= $fontSize - 2 ?>px;
    word-break: break-all;
}
.section-title {
    font-weight: bold;
    font-size: <?= $fontSize - 1 ?>px;
    text-transform: uppercase;
    color: #555;
    margin: 4px 0 2px;
    <?php if (!$isThermal): ?>
    border-bottom: 2px solid #0d1320;
    padding-bottom: 2px;
    <?php endif; ?>
}
.meta-row {
    display: flex;
    justify-content: space-between;
    font-size: <?= $fontSize - 1 ?>px;
    margin: 1px 0;
}
.meta-lbl { color: #777; }
.meta-val { font-weight: bold; }

/* ── Items table ── */
.items-table {
    width: 100%;
    border-collapse: collapse;
    font-size: <?= $fontSize - 1 ?>px;
    margin: 4px 0;
}
.items-table th {
    text-align: left;
    border-bottom: 1px <?= $isThermal ? 'dashed' : 'solid' ?> #999;
    padding: 1px 2px;
    font-size: <?= $fontSize - 2 ?>px;
    color: #555;
    text-transform: uppercase;
}
.items-table td {
    padding: 2px 2px;
    vertical-align: top;
    <?php if (!$isThermal): ?>
    border-bottom: 1px solid #f0f0f0;
    <?php endif; ?>
}
.items-table tr:nth-child(even) td {
    <?php if (!$isThermal): ?>
    background: #f9fafb;
    <?php endif; ?>
}
.col-name  { width: 45%; }
.col-qty   { width: 10%; text-align: center; }
.col-price { width: 20%; text-align: right; }
.col-total { width: 25%; text-align: right; font-weight: bold; }

/* ── Totals ── */
.totals-table {
    width: 100%;
    margin: 4px 0;
    font-size: <?= $fontSize - 1 ?>px;
}
.totals-table td { padding: 1px 0; }
.tot-lbl { color: #555; }
.tot-val { text-align: right; }
.grand-row td {
    font-size: <?= $fontSize + 2 ?>px;
    font-weight: bold;
    padding-top: 3px;
    border-top: 1px <?= $isThermal ? 'dashed' : 'solid' ?> #000;
}

/* ── Footer ── */
.receipt-footer {
    text-align: center;
    font-size: <?= $fontSize - 2 ?>px;
    color: #888;
    margin-top: 6px;
    font-style: italic;
}
.receipt-timestamp {
    text-align: center;
    font-size: <?= $fontSize - 3 ?>px;
    color: #aaa;
    margin-top: 2px;
}

/* ── A4/A5 specific extras ── */
<?php if (!$isThermal): ?>
.header-band {
    background: #0d1320;
    color: #fff;
    padding: 10px 14px;
    border-radius: 4px;
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.header-band .store-name { color: #00d4aa; text-align: left; }
.header-band .inv-label { font-size: 18px; font-weight: bold; color: #fff; letter-spacing: 2px; }
.bill-to-box {
    background: #f4f6fa;
    border-radius: 4px;
    padding: 8px 10px;
    margin-bottom: 10px;
    font-size: <?= $fontSize - 1 ?>px;
}
.bill-to-box strong { display: block; font-size: <?= $fontSize ?>px; margin-bottom: 2px; }
<?php endif; ?>

/* ── Print styles ── */
@media print {
    body { background: #fff; }
    .receipt-wrapper {
        box-shadow: none;
        margin: 0;
        border-radius: 0;
        <?php if ($isThermal): ?>
        width: <?= $pageW ?>mm;
        padding: <?= $pagePad ?>mm;
        <?php else: ?>
        width: <?= $pageW ?>mm;
        min-height: <?= $pageH ?>;
        padding: <?= $pagePad ?>mm;
        <?php endif; ?>
    }
    .no-print { display: none !important; }
}

/* ── Screen toolbar ── */
.toolbar {
    position: fixed;
    top: 12px; right: 16px;
    display: flex; gap: 8px;
    z-index: 999;
}
.btn-print, .btn-size {
    background: #0d1320; color: #fff;
    border: none; border-radius: 6px;
    padding: 8px 16px; font-size: 12px;
    font-weight: bold; cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,.3);
}
.btn-print:hover { background: #00d4aa; color: #000; }
.btn-size { background: #161f30; font-size: 11px; padding: 8px 10px; }
.btn-size:hover { background: #1e2a40; }
</style>
</head>
<body>

<!-- Screen toolbar — hidden on print -->
<div class="toolbar no-print">
    <button class="btn-print" onclick="window.print()">🖨 Print</button>
    <?php
    // Preserve token across size switches
    $currentToken = $_GET['token'] ?? '';
    $tokenParam   = $currentToken ? '&token=' . urlencode($currentToken) : '';
    $otherSizes   = array_filter(array_keys($sizes), fn($s) => $s !== $sizeKey);
    foreach ($otherSizes as $s): ?>
    <button class="btn-size"
        onclick="window.location.href='/api/exports/receipt_print.php?id=<?= $id ?>&size=<?= $s ?>&auto=0<?= $tokenParam ?>'">
        <?= $s ?>
    </button>
    <?php endforeach; ?>
    <button class="btn-size"
        onclick="window.location.href='/api/exports/invoice_pdf.php?id=<?= $id ?>&size=<?= $sizeKey ?><?= $tokenParam ?>'">
        📥 PDF
    </button>
</div>

<div class="receipt-wrapper">

    <?php if (!$isThermal): ?>
    <!-- A4/A5/A6 header band -->
    <div class="header-band">
        <div>
            <div class="store-name"><?= htmlspecialchars($storeName) ?></div>
            <?php if ($storeAddress): ?><div style="font-size:10px;color:#8892a4"><?= htmlspecialchars($storeAddress) ?></div><?php endif; ?>
            <?php if ($storePhone):   ?><div style="font-size:10px;color:#8892a4"><?= htmlspecialchars($storePhone) ?></div><?php endif; ?>
        </div>
        <div class="inv-label">INVOICE</div>
    </div>

    <div style="display:flex;justify-content:space-between;margin-bottom:12px;gap:12px">
        <!-- Bill To -->
        <div class="bill-to-box" style="flex:1">
            <div style="font-size:<?= $fontSize - 2 ?>px;color:#888;text-transform:uppercase;font-weight:bold;margin-bottom:4px">Bill To</div>
            <strong><?= htmlspecialchars($sale['customer_name']) ?></strong>
            <?php if ($sale['customer_phone']): ?><div style="color:#555;font-size:<?= $fontSize - 1 ?>px"><?= htmlspecialchars($sale['customer_phone']) ?></div><?php endif; ?>
        </div>
        <!-- Invoice meta -->
        <div class="bill-to-box" style="flex:1;text-align:right">
            <table style="width:100%;font-size:<?= $fontSize - 1 ?>px">
                <tr><td style="color:#888">Invoice #</td><td style="font-weight:bold"><?= htmlspecialchars($sale['invoice_number']) ?></td></tr>
                <tr><td style="color:#888">Date</td><td><?= date('d M Y', strtotime($sale['sale_date'])) ?></td></tr>
                <tr><td style="color:#888">Time</td><td><?= date('H:i', strtotime($sale['sale_date'])) ?></td></tr>
                <tr><td style="color:#888">Cashier</td><td><?= htmlspecialchars($sale['cashier_name']) ?></td></tr>
                <tr><td style="color:#888">Payment</td><td><?= ucfirst($sale['payment_method']) ?></td></tr>
            </table>
        </div>
    </div>

    <?php else: ?>
    <!-- Thermal header -->
    <div class="store-name"><?= htmlspecialchars($storeName) ?></div>
    <?php if ($storeAddress): ?><div class="store-sub"><?= htmlspecialchars($storeAddress) ?></div><?php endif; ?>
    <?php if ($storePhone):   ?><div class="store-sub">Tel: <?= htmlspecialchars($storePhone) ?></div><?php endif; ?>
    <hr class="divider-line">

    <div class="meta-row"><span class="meta-lbl">Invoice</span><span class="meta-val"><?= htmlspecialchars($sale['invoice_number']) ?></span></div>
    <div class="meta-row"><span class="meta-lbl">Date</span><span><?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?></span></div>
    <div class="meta-row"><span class="meta-lbl">Cashier</span><span><?= htmlspecialchars($sale['cashier_name']) ?></span></div>
    <div class="meta-row"><span class="meta-lbl">Customer</span><span><?= htmlspecialchars($sale['customer_name']) ?></span></div>
    <hr class="divider-line">
    <?php endif; ?>

    <!-- Items -->
    <div class="section-title">Items</div>
    <table class="items-table">
        <thead>
            <tr>
                <th class="col-name">Item</th>
                <th class="col-qty">Qty</th>
                <th class="col-price">Price</th>
                <th class="col-total">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td class="col-name">
                    <?= htmlspecialchars($item['product_name']) ?>
                    <?php if ((float)$item['discount_pct'] > 0): ?>
                        <br><span style="color:#888;font-size:<?= $fontSize - 3 ?>px">Disc: <?= number_format($item['discount_pct'], 1) ?>%</span>
                    <?php endif; ?>
                </td>
                <td class="col-qty"><?= number_format($item['quantity'], 0) ?></td>
                <td class="col-price"><?= $currency . number_format($item['unit_price'], 2) ?></td>
                <td class="col-total"><?= $currency . number_format($item['total'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Totals -->
    <hr class="divider-line">
    <table class="totals-table">
        <tr>
            <td class="tot-lbl">Subtotal</td>
            <td class="tot-val"><?= $currency . number_format($sale['subtotal'], 2) ?></td>
        </tr>
        <?php if ((float)$sale['discount_amount'] > 0): ?>
        <tr>
            <td class="tot-lbl">Discount</td>
            <td class="tot-val" style="color:#e53e3e">- <?= $currency . number_format($sale['discount_amount'], 2) ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td class="tot-lbl">Tax</td>
            <td class="tot-val"><?= $currency . number_format($sale['tax_amount'], 2) ?></td>
        </tr>
        <tr class="grand-row">
            <td class="tot-lbl">TOTAL</td>
            <td class="tot-val"><?= $currency . number_format($sale['total'], 2) ?></td>
        </tr>
        <?php if ((float)$sale['amount_paid'] > 0): ?>
        <tr>
            <td class="tot-lbl" style="font-size:<?= $fontSize - 2 ?>px;color:#888">Paid (<?= ucfirst($sale['payment_method']) ?>)</td>
            <td class="tot-val" style="font-size:<?= $fontSize - 2 ?>px;color:#888"><?= $currency . number_format($sale['amount_paid'], 2) ?></td>
        </tr>
        <?php if ((float)$sale['change_due'] > 0): ?>
        <tr>
            <td class="tot-lbl" style="font-size:<?= $fontSize - 2 ?>px;color:#888">Change</td>
            <td class="tot-val" style="font-size:<?= $fontSize - 2 ?>px;color:#888"><?= $currency . number_format($sale['change_due'], 2) ?></td>
        </tr>
        <?php endif; ?>
        <?php endif; ?>
    </table>

    <!-- Footer -->
    <?php if (!$isThermal): ?>
    <hr class="divider-line" style="margin-top:16px">
    <?php endif; ?>
    <div class="receipt-footer"><?= htmlspecialchars($footer) ?></div>
    <div class="receipt-timestamp">
        <?= date('d M Y H:i:s') ?> · StoreOS
        <?php if ($isThermal): ?>
        <br><?= htmlspecialchars($sale['invoice_number']) ?>
        <?php endif; ?>
    </div>

</div><!-- /receipt-wrapper -->

<?php if ($auto): ?>
<script>window.addEventListener('load', () => setTimeout(() => window.print(), 400));</script>
<?php endif; ?>
</body>
</html>