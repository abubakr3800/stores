<?php
// ============================================================
//  api/exports/inventory_csv.php
//
//  Exports full product inventory as CSV.
//  Clean, UTF-8 with BOM (for Excel compatibility).
//
//  Usage:
//    GET /api/exports/inventory_csv.php
//    GET ?category_id=3
//    GET ?status=low     → only low stock
//    GET ?status=out     → only out of stock
// ============================================================

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';

requireAuthExport();

$pdo = getDB();

// ── Filters ───────────────────────────────────────────────────
$where  = ['p.is_active = 1'];
$params = [];

if (!empty($_GET['category_id'])) {
    $where[]  = 'p.category_id = ?';
    $params[] = (int)$_GET['category_id'];
}

if (!empty($_GET['status'])) {
    match($_GET['status']) {
        'out'  => $where[] = 'p.stock_quantity = 0',
        'low'  => $where[] = 'p.stock_quantity > 0 AND p.stock_quantity <= p.low_stock_alert',
        'in'   => $where[] = 'p.stock_quantity > p.low_stock_alert',
        default => null,
    };
}

// ── Fetch ─────────────────────────────────────────────────────
$sql = "
    SELECT
        p.sku,
        p.barcode,
        p.name                                  AS product_name,
        c.name                                  AS category,
        s.company_name                          AS supplier,
        p.unit,
        p.purchase_price,
        p.selling_price,
        ROUND(p.selling_price - p.purchase_price, 2)        AS profit_per_unit,
        ROUND((p.selling_price - p.purchase_price)
              / NULLIF(p.selling_price, 0) * 100, 1)        AS margin_pct,
        p.stock_quantity,
        p.low_stock_alert,
        ROUND(p.stock_quantity * p.purchase_price, 2)       AS stock_cost_value,
        ROUND(p.stock_quantity * p.selling_price, 2)        AS stock_retail_value,
        CASE
            WHEN p.stock_quantity = 0                           THEN 'Out of Stock'
            WHEN p.stock_quantity <= p.low_stock_alert          THEN 'Low Stock'
            ELSE 'In Stock'
        END                                     AS stock_status,
        p.tax_rate,
        p.description,
        p.updated_at
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers  s ON p.supplier_id  = s.id
    WHERE " . implode(' AND ', $where) . "
    ORDER BY p.name ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// ── Settings ──────────────────────────────────────────────────
$settings = [];
foreach ($pdo->query("SELECT `key`, value FROM settings")->fetchAll() as $r) {
    $settings[$r['key']] = $r['value'];
}
$storeName = $settings['store_name']      ?? 'My Store';
$currency  = $settings['currency_symbol'] ?? '$';

// ── Output headers ────────────────────────────────────────────
$filename = 'Inventory_' . preg_replace('/[^A-Za-z0-9]/', '_', $storeName) . '_' . date('Y-m-d') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');
header('Pragma: public');

$out = fopen('php://output', 'w');

// UTF-8 BOM — makes Excel open it correctly without encoding issues
fwrite($out, "\xEF\xBB\xBF");

// ── Report header rows ────────────────────────────────────────
fputcsv($out, [$storeName . ' — Inventory Export']);
fputcsv($out, ['Generated:', date('d M Y H:i:s')]);
fputcsv($out, ['Total Products:', count($products)]);
fputcsv($out, ['Filter Status:', $_GET['status'] ?? 'All']);
fputcsv($out, []); // blank row

// ── Column headers ────────────────────────────────────────────
fputcsv($out, [
    'SKU',
    'Barcode',
    'Product Name',
    'Category',
    'Supplier',
    'Unit',
    'Purchase Price (' . $currency . ')',
    'Selling Price (' . $currency . ')',
    'Profit / Unit (' . $currency . ')',
    'Margin %',
    'Stock Qty',
    'Low Stock Alert',
    'Stock Cost Value (' . $currency . ')',
    'Stock Retail Value (' . $currency . ')',
    'Stock Status',
    'Tax Rate %',
    'Description',
    'Last Updated',
]);

// ── Data rows ─────────────────────────────────────────────────
foreach ($products as $p) {
    fputcsv($out, [
        $p['sku'],
        $p['barcode'] ?? '',
        $p['product_name'],
        $p['category']  ?? '',
        $p['supplier']  ?? '',
        $p['unit'],
        number_format($p['purchase_price'],   2),
        number_format($p['selling_price'],    2),
        number_format($p['profit_per_unit'],  2),
        number_format($p['margin_pct'],       1) . '%',
        $p['stock_quantity'],
        $p['low_stock_alert'],
        number_format($p['stock_cost_value'],   2),
        number_format($p['stock_retail_value'], 2),
        $p['stock_status'],
        number_format($p['tax_rate'], 2) . '%',
        $p['description'] ?? '',
        $p['updated_at'],
    ]);
}

// ── Summary footer ────────────────────────────────────────────
fputcsv($out, []);
$totalCost   = array_sum(array_column($products, 'stock_cost_value'));
$totalRetail = array_sum(array_column($products, 'stock_retail_value'));
fputcsv($out, ['TOTAL STOCK COST VALUE',  '', '', '', '', '', '', '', '', '', '', '', number_format($totalCost,   2)]);
fputcsv($out, ['TOTAL STOCK RETAIL VALUE','', '', '', '', '', '', '', '', '', '', '', '', number_format($totalRetail, 2)]);
fputcsv($out, ['POTENTIAL GROSS PROFIT',  '', '', '', '', '', '', '', '', '', '', '', '', number_format($totalRetail - $totalCost, 2)]);

fclose($out);
exit;