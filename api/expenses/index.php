<?php
// api/expenses/index.php — GET expenses
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
requireAuth();
$pdo = getDB();
$expenses = $pdo->query("SELECT e.*, u.name AS recorded_by FROM expenses e LEFT JOIN users u ON e.user_id=u.id ORDER BY e.expense_date DESC, e.created_at DESC LIMIT 200")->fetchAll();

// Monthly summary
$month = date('Y-m');
$rows  = $pdo->query("SELECT category, SUM(amount) AS total FROM expenses WHERE DATE_FORMAT(expense_date,'%Y-%m')='$month' GROUP BY category")->fetchAll();
$summary = ['total'=>0,'Rent'=>0,'Utilities'=>0,'Salaries'=>0,'Other'=>0];
foreach ($rows as $r) {
    $summary['total'] += $r['total'];
    $key = in_array($r['category'],['Rent','Utilities','Salaries']) ? $r['category'] : 'Other';
    $summary[$key] += $r['total'];
}
echo json_encode(['data'=>$expenses,'summary'=>$summary]);
