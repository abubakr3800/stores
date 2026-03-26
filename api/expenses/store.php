<?php
// api/expenses/store.php — POST create expense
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
if (empty($b['title']) || empty($b['amount'])) { http_response_code(422); echo json_encode(['error'=>'Title and amount are required']); exit; }
$pdo = getDB();
$pdo->prepare("INSERT INTO expenses (title,amount,category,payment_method,user_id,notes,expense_date) VALUES (?,?,?,?,?,?,?)")
    ->execute([$b['title'],$b['amount'],$b['category']??'Other',$b['payment_method']??'cash',$auth['user_id'],$b['notes']??null,$b['expense_date']??date('Y-m-d')]);
$id = $pdo->lastInsertId();
http_response_code(201);
echo json_encode(['success'=>true,'id'=>(int)$id,'message'=>'Expense saved']);
