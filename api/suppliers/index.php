<?php
// api/suppliers/index.php — GET all suppliers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
requireAuth();
$pdo = getDB();
$suppliers = $pdo->query("SELECT s.*, (SELECT COUNT(*) FROM products WHERE supplier_id=s.id AND is_active=1) AS product_count FROM suppliers s ORDER BY s.company_name")->fetchAll();
echo json_encode(['data' => $suppliers]);
