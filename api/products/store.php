<?php
// api/products/store.php — POST create product
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
$auth = requireAuth();
$b = json_decode(file_get_contents('php://input'), true);
if (empty($b['name']) || empty($b['sku']) || empty($b['selling_price'])) {
    http_response_code(422); echo json_encode(['error'=>'Name, SKU and selling price are required']); exit;
}
$pdo = getDB();
// Check SKU unique
$exists = $pdo->prepare('SELECT id FROM products WHERE sku = ?');
$exists->execute([$b['sku']]);
if ($exists->fetch()) { http_response_code(422); echo json_encode(['error'=>'SKU already exists']); exit; }
$barcode = isset($b['barcode']) ? trim((string)$b['barcode']) : null;
if ($barcode === '') { $barcode = null; }
$stmt = $pdo->prepare("INSERT INTO products (sku,barcode,name,description,category_id,supplier_id,unit,purchase_price,selling_price,stock_quantity,low_stock_alert,is_active)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,1)");
$stmt->execute([
    $b['sku'], $barcode, $b['name'], $b['description']??null,
    $b['category_id']??null, $b['supplier_id']??null, $b['unit']??'piece',
    $b['purchase_price']??0, $b['selling_price'], $b['stock_quantity']??0, $b['low_stock_alert']??5
]);
$id = $pdo->lastInsertId();
// Log initial stock movement if stock > 0
if (($b['stock_quantity']??0) > 0) {
    $pdo->prepare("INSERT INTO stock_movements (product_id,user_id,type,quantity,before_qty,after_qty,reason) VALUES (?,?,'initial',?,0,?,?)")
        ->execute([$id, $auth['user_id'], $b['stock_quantity'], $b['stock_quantity'], 'Initial stock']);
}
$pdo->prepare("INSERT INTO activity_log (user_id,action,model,model_id,description) VALUES (?,?,?,?,?)")
    ->execute([$auth['user_id'],'product.created','products',$id,'Created product: '.$b['name']]);
http_response_code(201);
echo json_encode(['success'=>true, 'id'=>(int)$id, 'message'=>'Product created successfully']);