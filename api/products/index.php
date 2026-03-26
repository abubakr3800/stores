<?php
// api/products/index.php — GET all products
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
requireAuth();
$pdo = getDB();
$where = ['1=1']; $params = [];
if (!empty($_GET['search'])) { $where[] = '(p.name LIKE ? OR p.sku LIKE ? OR p.barcode LIKE ?)'; $s = '%'.$_GET['search'].'%'; $params = array_merge($params, [$s,$s,$s]); }
if (!empty($_GET['category_id'])) { $where[] = 'p.category_id = ?'; $params[] = $_GET['category_id']; }
if (!empty($_GET['supplier_id'])) { $where[] = 'p.supplier_id = ?'; $params[] = $_GET['supplier_id']; }
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'out')  $where[] = 'p.stock_quantity = 0';
    if ($_GET['status'] === 'low')  $where[] = 'p.stock_quantity > 0 AND p.stock_quantity <= p.low_stock_alert';
    if ($_GET['status'] === 'in')   $where[] = 'p.stock_quantity > p.low_stock_alert';
}
$sort = match($_GET['sort'] ?? 'name') {
    'price_high' => 'p.selling_price DESC',
    'stock_low'  => 'p.stock_quantity ASC',
    default      => 'p.name ASC'
};
$sql = "SELECT p.*, c.name AS category_name, s.company_name AS supplier_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN suppliers  s ON p.supplier_id  = s.id
        WHERE p.is_active = 1 AND " . implode(' AND ', $where) . " ORDER BY $sort";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
$total = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
$lowCount = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1 AND stock_quantity>0 AND stock_quantity<=low_stock_alert")->fetchColumn();
echo json_encode(['data' => $products, 'meta' => ['total' => (int)$total, 'low_stock_count' => (int)$lowCount]]);