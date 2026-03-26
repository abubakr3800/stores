<?php
// api/customers/index.php — GET all customers (active + inactive)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
requireAuth();
$pdo = getDB();
// Always return all customers — UI handles active/inactive display
$sql = "SELECT c.*,
        (SELECT COUNT(*) FROM sales WHERE customer_id=c.id AND status='completed') AS total_purchases
        FROM customers c
        ORDER BY c.is_active DESC, c.name ASC";
$customers = $pdo->query($sql)->fetchAll();
echo json_encode(['data' => $customers]);