<?php
// api/reports/monthly.php — revenue vs expenses + profit chart data
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
requireAuth();
$pdo = getDB();
$days = (int)($_GET['days'] ?? 30);
$limit = $days <= 30 ? 6 : ($days <= 90 ? 6 : 12);

$revenue = $pdo->query("SELECT DATE_FORMAT(sale_date,'%b %Y') AS month,
    COALESCE(SUM(total),0) AS revenue,
    COALESCE(SUM(total) - SUM((SELECT SUM(pi2.quantity*pi2.unit_cost) FROM sale_items si2 JOIN products pr2 ON si2.product_id=pr2.id LEFT JOIN purchase_items pi2 ON pi2.product_id=pr2.id WHERE si2.sale_id=s.id LIMIT 1)),0) AS profit
    FROM sales s WHERE status='completed' AND sale_date >= DATE_SUB(NOW(),INTERVAL $limit MONTH)
    GROUP BY YEAR(sale_date),MONTH(sale_date) ORDER BY YEAR(sale_date),MONTH(sale_date)")->fetchAll();

$expenses = $pdo->query("SELECT DATE_FORMAT(expense_date,'%b %Y') AS month, COALESCE(SUM(amount),0) AS total
    FROM expenses WHERE expense_date >= DATE_SUB(NOW(),INTERVAL $limit MONTH)
    GROUP BY YEAR(expense_date),MONTH(expense_date) ORDER BY YEAR(expense_date),MONTH(expense_date)")->fetchAll();

$payments = $pdo->query("SELECT payment_method, COUNT(*) AS count, SUM(total) AS total
    FROM sales WHERE status='completed' AND sale_date>=DATE_SUB(NOW(),INTERVAL $days DAY)
    GROUP BY payment_method")->fetchAll();

echo json_encode(['revenue'=>$revenue,'expenses'=>$expenses,'payments'=>$payments]);