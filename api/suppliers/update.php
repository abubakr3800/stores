<?php
// api/suppliers/update.php — PUT update supplier
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: PUT, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
$auth = requireAuth();

$b  = json_decode(file_get_contents('php://input'), true);
$id = (int)($b['id'] ?? 0);

if (!$id) {
    http_response_code(422);
    echo json_encode(['error' => 'Supplier ID required']);
    exit;
}

$pdo    = getDB();
$fields = [];
$params = [];

// Use array_key_exists so is_active=0 (falsy) is not skipped
if (array_key_exists('company_name', $b)) { $fields[] = 'company_name=?'; $params[] = $b['company_name']; }
if (array_key_exists('contact_name', $b)) { $fields[] = 'contact_name=?'; $params[] = $b['contact_name']; }
if (array_key_exists('phone', $b))        { $fields[] = 'phone=?';        $params[] = $b['phone']; }
if (array_key_exists('email', $b))        { $fields[] = 'email=?';        $params[] = $b['email']; }
if (array_key_exists('city', $b))         { $fields[] = 'city=?';         $params[] = $b['city']; }
if (array_key_exists('address', $b))      { $fields[] = 'address=?';      $params[] = $b['address']; }
if (array_key_exists('notes', $b))        { $fields[] = 'notes=?';        $params[] = $b['notes']; }
if (array_key_exists('is_active', $b))    { $fields[] = 'is_active=?';    $params[] = (int)$b['is_active']; }

if (empty($fields)) {
    echo json_encode(['success' => true, 'message' => 'Nothing to update']);
    exit;
}

$params[] = $id;
$pdo->prepare('UPDATE suppliers SET ' . implode(', ', $fields) . ' WHERE id = ?')->execute($params);

$pdo->prepare("INSERT INTO activity_log (user_id, action, model, model_id, description) VALUES (?,?,?,?,?)")
    ->execute([$auth['user_id'], 'supplier.updated', 'suppliers', $id, 'Updated supplier ID: ' . $id]);

echo json_encode(['success' => true, 'message' => 'Supplier updated']);