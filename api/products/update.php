<?php
// api/products/update.php — PUT update product
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: PUT, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
$auth = requireAuth();
$b = json_decode(file_get_contents('php://input'), true);
$id = (int)($b['id'] ?? 0);
if (!$id) { http_response_code(422); echo json_encode(['error'=>'Product ID required']); exit; }
$pdo = getDB();
$old = $pdo->prepare('SELECT * FROM products WHERE id=?');
$old->execute([$id]); $oldData = $old->fetch();
if (!$oldData) { http_response_code(404); echo json_encode(['error'=>'Product not found']); exit; }
$barcode = isset($b['barcode']) ? trim((string)$b['barcode']) : null;
if ($barcode === '') { $barcode = null; }
$pdo->prepare("UPDATE products SET name=?,description=?,category_id=?,supplier_id=?,unit=?,purchase_price=?,selling_price=?,stock_quantity=?,low_stock_alert=?,barcode=? WHERE id=?")
    ->execute([$b['name'],$b['description']??null,$b['category_id']??null,$b['supplier_id']??null,$b['unit']??'piece',$b['purchase_price']??0,$b['selling_price'],$b['stock_quantity'],$b['low_stock_alert']??5,$barcode,$id]);
// Log stock change if qty changed
$newQty = (int)$b['stock_quantity'];
$oldQty = (int)$oldData['stock_quantity'];
if ($newQty !== $oldQty) {
    $type = $newQty > $oldQty ? 'adjustment_in' : 'adjustment_out';
    $diff = abs($newQty - $oldQty);
    $pdo->prepare("INSERT INTO stock_movements (product_id,user_id,type,quantity,before_qty,after_qty,reason) VALUES (?,?,?,?,?,?,'Manual adjustment')")
        ->execute([$id,$auth['user_id'],$type,$diff,$oldQty,$newQty]);
}
$pdo->prepare("INSERT INTO activity_log (user_id,action,model,model_id,description) VALUES (?,?,?,?,?)")
    ->execute([$auth['user_id'],'product.updated','products',$id,'Updated product: '.$b['name']]);
echo json_encode(['success'=>true,'message'=>'Product updated successfully']);