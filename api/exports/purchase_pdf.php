<?php
// api/exports/purchase_pdf.php
// Purchase Order PDF — reuses invoice_pdf layout adapted for POs
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';

requireAuthExport();

$pdo = getDB();
$id  = (int)($_GET['id'] ?? 0);
if (!$id) { echo '<p style="font-family:monospace;color:red;padding:20px">Error: PO ID required</p>'; exit; }

$po = $pdo->prepare("SELECT p.*, s.company_name AS supplier_name, s.phone AS supplier_phone,
    s.email AS supplier_email, s.address AS supplier_address, u.name AS created_by
    FROM purchases p LEFT JOIN suppliers s ON p.supplier_id=s.id LEFT JOIN users u ON p.user_id=u.id
    WHERE p.id=?");
$po->execute([$id]); $po = $po->fetch();
if (!$po) { echo '<p style="font-family:monospace;color:red;padding:20px">Error: Purchase order not found</p>'; exit; }

$items = $pdo->prepare("SELECT pi.*, p.name AS product_name, p.sku FROM purchase_items pi LEFT JOIN products p ON pi.product_id=p.id WHERE pi.purchase_id=? ORDER BY pi.id");
$items->execute([$id]); $items = $items->fetchAll();

$settings = [];
foreach ($pdo->query("SELECT `key`, value FROM settings")->fetchAll() as $r) $settings[$r['key']] = $r['value'];
$storeName = $settings['store_name'] ?? 'My Store';
$currency  = $settings['currency_symbol'] ?? '$';

// Build HTML receipt for PO
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>PO <?= htmlspecialchars($po['po_number']) ?></title>
<style>
body{font-family:Arial,sans-serif;font-size:12px;color:#111;margin:0;padding:20px}
.header{background:#0d1320;color:#fff;padding:14px 18px;border-radius:4px;margin-bottom:16px;display:flex;justify-content:space-between;align-items:center}
.store{font-size:18px;font-weight:bold;color:#00d4aa}.po-label{font-size:16px;font-weight:bold}
.meta{display:flex;gap:16px;margin-bottom:16px}.meta-box{background:#f4f6fa;border-radius:4px;padding:10px 14px;flex:1}
.meta-box label{font-size:10px;color:#888;display:block;margin-bottom:2px;text-transform:uppercase}.meta-box b{font-size:13px}
table{width:100%;border-collapse:collapse;margin-bottom:16px}
th{background:#0d1320;color:#fff;padding:7px 10px;text-align:left;font-size:11px}
td{padding:7px 10px;border-bottom:1px solid #eee}tr:nth-child(even) td{background:#f9f9f9}
.total-row{text-align:right;font-size:14px;font-weight:bold;margin-top:8px}
.footer{text-align:center;color:#999;font-size:10px;margin-top:20px;border-top:1px solid #eee;padding-top:10px}
.btn{background:#0d1320;color:#fff;border:none;padding:8px 18px;border-radius:6px;cursor:pointer;font-size:12px;font-weight:bold;margin-right:8px}
.btn:hover{background:#00d4aa;color:#000}
@media print{.no-print{display:none}body{padding:10px}}
</style></head><body>
<div class="no-print" style="margin-bottom:16px">
    <button class="btn" onclick="window.print()">🖨 Print</button>
    <button class="btn" onclick="window.close()">✕ Close</button>
</div>
<div class="header">
    <div class="store"><?= htmlspecialchars($storeName) ?></div>
    <div class="po-label">PURCHASE ORDER</div>
</div>
<div class="meta">
    <div class="meta-box"><label>PO Number</label><b><?= htmlspecialchars($po['po_number']) ?></b></div>
    <div class="meta-box"><label>Date</label><b><?= date('d M Y', strtotime($po['purchase_date'])) ?></b></div>
    <div class="meta-box"><label>Status</label><b><?= strtoupper($po['status']) ?></b></div>
    <div class="meta-box"><label>Created By</label><b><?= htmlspecialchars($po['created_by']) ?></b></div>
</div>
<div class="meta">
    <div class="meta-box" style="flex:2"><label>Supplier</label>
        <b><?= htmlspecialchars($po['supplier_name'] ?? '—') ?></b>
        <?php if ($po['supplier_phone']): ?><div style="color:#555"><?= htmlspecialchars($po['supplier_phone']) ?></div><?php endif; ?>
        <?php if ($po['supplier_email']): ?><div style="color:#555"><?= htmlspecialchars($po['supplier_email']) ?></div><?php endif; ?>
    </div>
    <?php if ($po['expected_date']): ?>
    <div class="meta-box"><label>Expected Delivery</label><b><?= date('d M Y', strtotime($po['expected_date'])) ?></b></div>
    <?php endif; ?>
    <?php if ($po['notes']): ?>
    <div class="meta-box" style="flex:2"><label>Notes</label><?= htmlspecialchars($po['notes']) ?></div>
    <?php endif; ?>
</div>
<?php if ($items): ?>
<table>
    <thead><tr><th>#</th><th>Product</th><th>SKU</th><th>Ordered Qty</th><th>Received Qty</th><th>Unit Cost</th><th>Total</th></tr></thead>
    <tbody>
    <?php foreach ($items as $i => $item): ?>
    <tr>
        <td><?= $i+1 ?></td>
        <td><b><?= htmlspecialchars($item['product_name']) ?></b></td>
        <td style="font-family:monospace;font-size:11px;color:#888"><?= htmlspecialchars($item['sku'] ?? '') ?></td>
        <td><?= number_format($item['quantity'], 0) ?></td>
        <td><?= number_format($item['received_qty'], 0) ?></td>
        <td><?= $currency . number_format($item['unit_cost'], 2) ?></td>
        <td><b><?= $currency . number_format($item['total'], 2) ?></b></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="total-row">Total Cost: <?= $currency . number_format($po['total_cost'], 2) ?></div>
<?php else: ?>
<p style="color:#888;text-align:center;padding:20px">No items added to this purchase order yet.</p>
<?php endif; ?>
<div class="footer">Generated by StoreOS · <?= date('d M Y H:i') ?> · <?= htmlspecialchars($po['po_number']) ?></div>
</body></html>