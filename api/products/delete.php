<?php
// api/products/delete.php — DELETE product (soft delete)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: DELETE, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
$auth = requireAuth();
$b  = json_decode(file_get_contents('php://input'), true);
$id = (int)($b['id'] ?? $_GET['id'] ?? 0);
if (!$id) { http_response_code(422); echo json_encode(['error'=>'Product ID required']); exit; }
$pdo = getDB();
$pdo->prepare('UPDATE products SET is_active=0 WHERE id=?')->execute([$id]);
$pdo->prepare("INSERT INTO activity_log (user_id,action,model,model_id,description) VALUES (?,?,?,?,?)")
    ->execute([$auth['user_id'],'product.deleted','products',$id,'Deleted product ID: '.$id]);
echo json_encode(['success'=>true,'message'=>'Product deleted']);