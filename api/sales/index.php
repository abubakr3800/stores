<?php
// api/sales/index.php — GET sales list with filters
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
requireAuth();
$pdo = getDB();
$where = ['1=1']; $params = [];
if (!empty($_GET['status']))   { $where[] = 's.status = ?';                    $params[] = $_GET['status']; }
if (!empty($_GET['from']))     { $where[] = 'DATE(s.sale_date) >= ?';           $params[] = $_GET['from']; }
if (!empty($_GET['to']))       { $where[] = 'DATE(s.sale_date) <= ?';           $params[] = $_GET['to']; }
if (!empty($_GET['customer'])) { $where[] = 's.customer_id = ?';               $params[] = $_GET['customer']; }

$sql = "SELECT s.*, COALESCE(c.name,'Walk-in') AS customer_name, u.name AS cashier_name,
        (SELECT COUNT(*) FROM sale_items WHERE sale_id=s.id) AS item_count
        FROM sales s
        LEFT JOIN customers c ON s.customer_id = c.id
        LEFT JOIN users u ON s.user_id = u.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY s.sale_date DESC LIMIT 200";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sales = $stmt->fetchAll();

// Summary stats
$today   = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM sales WHERE status='completed' AND DATE(sale_date)=CURDATE()");
$week    = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM sales WHERE status='completed' AND sale_date >= DATE_SUB(NOW(),INTERVAL 7 DAY)");
$month   = $pdo->prepare("SELECT COALESCE(SUM(total),0) FROM sales WHERE status='completed' AND MONTH(sale_date)=MONTH(NOW()) AND YEAR(sale_date)=YEAR(NOW())");
$count   = $pdo->prepare("SELECT COUNT(*) FROM sales WHERE MONTH(sale_date)=MONTH(NOW()) AND YEAR(sale_date)=YEAR(NOW())");
foreach ([$today,$week,$month,$count] as $s) $s->execute();

echo json_encode([
    'data' => $sales,
    'summary' => [
        'today'  => round((float)$today->fetchColumn(), 2),
        'week'   => round((float)$week->fetchColumn(), 2),
        'month'  => round((float)$month->fetchColumn(), 2),
        'count'  => (int)$count->fetchColumn(),
    ]
]);
