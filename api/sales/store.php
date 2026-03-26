<?php
ini_set("display_errors", 1);
error_reporting(E_ALL);
// api/sales/store.php — POST create sale from POS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit;
}
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
$auth = requireAuth();
$b    = json_decode(file_get_contents('php://input'), true);

if (empty($b['items']) || !is_array($b['items'])) {
    http_response_code(422); echo json_encode(['error'=>'Cart items are required']); exit;
}

$pdo = getDB();
$pdo->beginTransaction();

try {
    // ── Invoice number ────────────────────────────────────────
    $lastInv = $pdo->query("SELECT invoice_number FROM sales ORDER BY id DESC LIMIT 1")->fetchColumn();
    $prefix  = 'INV-';
    $sp      = $pdo->prepare("SELECT value FROM settings WHERE `key`='invoice_prefix'");
    $sp->execute();
    $spVal = $sp->fetchColumn();
    if ($spVal) $prefix = $spVal;

    $lastNum = 0;
    if ($lastInv) { preg_match('/(\d+)$/', $lastInv, $m); $lastNum = (int)($m[1] ?? 0); }
    $invoiceNumber = $prefix . str_pad($lastNum + 1, 6, '0', STR_PAD_LEFT);

    // ── Build cart items ──────────────────────────────────────
    $subtotal = 0;
    $items    = [];
    foreach ($b['items'] as $item) {
        $stmt = $pdo->prepare('SELECT id, name, sku, selling_price, stock_quantity FROM products WHERE id = ? AND is_active = 1');
        $stmt->execute([$item['product_id']]);
        $p = $stmt->fetch();
        if (!$p) throw new Exception("Product ID {$item['product_id']} not found");
        if ((int)$p['stock_quantity'] < (int)$item['quantity']) {
            throw new Exception("Insufficient stock for {$p['name']} (have {$p['stock_quantity']}, need {$item['quantity']})");
        }
        $discPct   = (float)($item['discount_pct'] ?? 0);
        $lineTotal = round($item['quantity'] * $p['selling_price'] * (1 - $discPct / 100), 2);
        $subtotal += $lineTotal;
        $items[]   = [
            'product'      => $p,
            'quantity'     => (int)$item['quantity'],
            'discount_pct' => $discPct,
            'total'        => $lineTotal,
        ];
    }

    // ── Totals ────────────────────────────────────────────────
    $discountPct = (float)($b['discount_pct'] ?? 0);
    $discountAmt = round($subtotal * $discountPct / 100, 2);

    $taxRate = 14.00;
    $tr      = $pdo->prepare("SELECT value FROM settings WHERE `key` = 'tax_rate_default'");
    $tr->execute();
    $trVal = $tr->fetchColumn();
    if ($trVal !== false) $taxRate = (float)$trVal;

    $afterDiscount = $subtotal - $discountAmt;
    $taxAmount     = round($afterDiscount * $taxRate / 100, 2);
    $total         = round($afterDiscount + $taxAmount, 2);
    $amountPaid    = (float)($b['amount_paid'] ?? $total);
    $changeDue     = round(max(0, $amountPaid - $total), 2);
    $paymentMethod = $b['payment_method'] ?? 'cash';
    $customerId    = !empty($b['customer_id']) ? (int)$b['customer_id'] : null;

    // ── Insert sale header — all values as bound params ───────
    $pdo->prepare("
        INSERT INTO sales
            (invoice_number, customer_id, user_id, subtotal, discount_amount,
             tax_amount, total, amount_paid, change_due, payment_method, status, sale_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ")->execute([
        $invoiceNumber, $customerId, $auth['user_id'],
        $subtotal, $discountAmt, $taxAmount, $total,
        $amountPaid, $changeDue, $paymentMethod, 'completed',
    ]);
    $saleId = (int)$pdo->lastInsertId();

    // ── Insert items + deduct stock ───────────────────────────
    foreach ($items as $item) {
        $p = $item['product'];

        $pdo->prepare("
            INSERT INTO sale_items
                (sale_id, product_id, product_name, sku, quantity, unit_price, discount_pct, tax_rate, total)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ")->execute([
            $saleId, $p['id'], $p['name'], $p['sku'],
            $item['quantity'], $p['selling_price'],
            $item['discount_pct'], $taxRate, $item['total'],
        ]);

        $newQty = (int)$p['stock_quantity'] - $item['quantity'];
        $pdo->prepare('UPDATE products SET stock_quantity = ? WHERE id = ?')
            ->execute([$newQty, $p['id']]);

        $pdo->prepare("
            INSERT INTO stock_movements
                (product_id, user_id, type, quantity, before_qty, after_qty, reference, reason)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ")->execute([
            $p['id'], $auth['user_id'], 'sale',
            $item['quantity'], $p['stock_quantity'], $newQty,
            $invoiceNumber, 'Sale: ' . $invoiceNumber,
        ]);
    }

    // ── Activity log ──────────────────────────────────────────
    $pdo->prepare("
        INSERT INTO activity_log (user_id, action, model, model_id, description)
        VALUES (?, ?, ?, ?, ?)
    ")->execute([
        $auth['user_id'], 'sale.created', 'sales', $saleId,
        'New sale: ' . $invoiceNumber . ' — $' . $total,
    ]);

    $pdo->commit();
    http_response_code(201);
    echo json_encode([
        'success'        => true,
        'invoice_number' => $invoiceNumber,
        'sale_id'        => $saleId,
        'total'          => $total,
        'change_due'     => $changeDue,
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(422);
    echo json_encode(['error' => $e->getMessage()]);
}