<?php
// api/customers/store.php — POST create customer
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
$auth = requireAuth();
$b = json_decode(file_get_contents('php://input'), true);
if (empty($b['name'])) { http_response_code(422); echo json_encode(['error'=>'Customer name is required']); exit; }
$pdo = getDB();
$pdo->prepare("INSERT INTO customers (name,phone,email,address,is_active) VALUES (?,?,?,?,1)")
    ->execute([$b['name'],$b['phone']??null,$b['email']??null,$b['address']??null]);
$id = $pdo->lastInsertId();
$pdo->prepare("INSERT INTO activity_log (user_id,action,model,model_id,description) VALUES (?,?,?,?,?)")
    ->execute([$auth['user_id'],'customer.created','customers',$id,'Created customer: '.$b['name']]);
http_response_code(201);
echo json_encode(['success'=>true,'id'=>(int)$id,'message'=>'Customer created']);
