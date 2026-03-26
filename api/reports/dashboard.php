<?php
// api/reports/dashboard.php — dashboard KPIs + chart data
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
requireAuth();
$pdo = getDB();

// KPI cards
$revenue   = $pdo->query("SELECT COALESCE(SUM(total),0) FROM sales WHERE status='completed' AND MONTH(sale_date)=MONTH(NOW()) AND YEAR(sale_date)=YEAR(NOW())")->fetchColumn();
$orders    = $pdo->query("SELECT COUNT(*) FROM sales WHERE MONTH(sale_date)=MONTH(NOW()) AND YEAR(sale_date)=YEAR(NOW())")->fetchColumn();
$products  = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1 AND stock_quantity>0")->fetchColumn();
$customers = $pdo->query("SELECT COUNT(*) FROM customers WHERE is_active=1")->fetchColumn();
$lowStock  = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1 AND stock_quantity>0 AND stock_quantity<=low_stock_alert")->fetchColumn();

// Monthly revenue last 6 months
$monthly = $pdo->query("SELECT DATE_FORMAT(sale_date,'%b') AS month, COALESCE(SUM(total),0) AS revenue
    FROM sales WHERE status='completed' AND sale_date >= DATE_SUB(NOW(),INTERVAL 6 MONTH)
    GROUP BY YEAR(sale_date),MONTH(sale_date),DATE_FORMAT(sale_date,'%b')
    ORDER BY YEAR(sale_date),MONTH(sale_date)")->fetchAll();

// Category sales breakdown
$categories = $pdo->query("SELECT c.name, COALESCE(SUM(si.total),0) AS total
    FROM sale_items si
    JOIN products p ON si.product_id=p.id
    LEFT JOIN categories c ON p.category_id=c.id
    WHERE si.sale_id IN (SELECT id FROM sales WHERE status='completed' AND sale_date>=DATE_SUB(NOW(),INTERVAL 30 DAY))
    GROUP BY c.name ORDER BY total DESC LIMIT 5")->fetchAll();

// Recent sales
$recent = $pdo->query("SELECT s.invoice_number, COALESCE(c.name,'Walk-in') AS customer_name,
    (SELECT COUNT(*) FROM sale_items WHERE sale_id=s.id) AS item_count, s.total, s.status
    FROM sales s LEFT JOIN customers c ON s.customer_id=c.id
    ORDER BY s.sale_date DESC LIMIT 5")->fetchAll();

// Top products by revenue — no icon_emoji column, use name only
$topProducts = $pdo->query("SELECT p.name, SUM(si.total) AS revenue
    FROM sale_items si JOIN products p ON si.product_id=p.id
    WHERE si.sale_id IN (SELECT id FROM sales WHERE status='completed' AND sale_date>=DATE_SUB(NOW(),INTERVAL 30 DAY))
    GROUP BY p.id, p.name ORDER BY revenue DESC LIMIT 5")->fetchAll();

echo json_encode([
    'kpi' => [
        'revenue'   => round((float)$revenue,2),
        'orders'    => (int)$orders,
        'products'  => (int)$products,
        'customers' => (int)$customers,
        'low_stock' => (int)$lowStock,
    ],
    'monthly_revenue' => $monthly,
    'categories'      => $categories,
    'recent_sales'    => $recent,
    'top_products'    => $topProducts,
]);