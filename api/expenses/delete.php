<?php
// api/expenses/delete.php — DELETE expense
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: DELETE, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
requireAuth();
$b  = json_decode(file_get_contents('php://input'), true);
$id = (int)($b['id'] ?? 0);
if (!$id) { http_response_code(422); echo json_encode(['error'=>'Expense ID required']); exit; }
$pdo = getDB();
$pdo->prepare('DELETE FROM expenses WHERE id=?')->execute([$id]);
echo json_encode(['success'=>true,'message'=>'Expense deleted']);