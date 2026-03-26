<?php
// api/purchases/store.php — POST create purchase order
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
if (empty($b['supplier_id'])) { http_response_code(422); echo json_encode(['error'=>'Supplier is required']); exit; }
$pdo = getDB();
// Generate PO number
$last = $pdo->query("SELECT po_number FROM purchases ORDER BY id DESC LIMIT 1")->fetchColumn();
$lastNum = 0;
if ($last) { preg_match('/(\d+)$/',$last,$m); $lastNum=(int)($m[1]??0); }
$poNumber = 'PO-'.str_pad($lastNum+1,6,'0',STR_PAD_LEFT);
$pdo->prepare("INSERT INTO purchases (po_number,supplier_id,user_id,status,notes,expected_date) VALUES (?,?,?,'draft',?,?)")
    ->execute([$poNumber,$b['supplier_id'],$auth['user_id'],$b['notes']??null,$b['expected_date']??null]);
$id = $pdo->lastInsertId();
http_response_code(201);
echo json_encode(['success'=>true,'id'=>(int)$id,'po_number'=>$poNumber,'message'=>'Purchase order created']);
