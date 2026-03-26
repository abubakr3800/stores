<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: PUT, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
$auth = requireAuth();
$b    = json_decode(file_get_contents('php://input'), true);
$id   = (int)($b['id'] ?? 0);
if (!$id) { http_response_code(422); echo json_encode(['error'=>'Customer ID required']); exit; }
$pdo    = getDB();
$fields = []; $params = [];
if (array_key_exists('name', $b))      { $fields[] = 'name=?';      $params[] = $b['name']; }
if (array_key_exists('phone', $b))     { $fields[] = 'phone=?';     $params[] = $b['phone']; }
if (array_key_exists('email', $b))     { $fields[] = 'email=?';     $params[] = $b['email']; }
if (array_key_exists('address', $b))   { $fields[] = 'address=?';   $params[] = $b['address']; }
if (array_key_exists('is_active', $b)) { $fields[] = 'is_active=?'; $params[] = (int)$b['is_active']; }
if (empty($fields)) { echo json_encode(['success'=>true,'message'=>'Nothing to update']); exit; }
$params[] = $id;
$pdo->prepare('UPDATE customers SET ' . implode(', ', $fields) . ' WHERE id = ?')->execute($params);
$pdo->prepare("INSERT INTO activity_log (user_id,action,model,model_id,description) VALUES (?,?,?,?,?)")
    ->execute([$auth['user_id'],'customer.updated','customers',$id,'Updated customer ID:'.$id]);
echo json_encode(['success'=>true,'message'=>'Customer updated']);