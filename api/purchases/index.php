<?php
// api/purchases/index.php — GET purchase orders
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
requireAuth();
$pdo = getDB();
$purchases = $pdo->query("SELECT p.*, s.company_name AS supplier_name, u.name AS created_by,
    (SELECT COUNT(*) FROM purchase_items WHERE purchase_id=p.id) AS item_count
    FROM purchases p
    LEFT JOIN suppliers s ON p.supplier_id=s.id
    LEFT JOIN users u ON p.user_id=u.id
    ORDER BY p.purchase_date DESC LIMIT 100")->fetchAll();
echo json_encode(['data' => $purchases]);
