<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>StoreOS — Test Data Seeder</title>
<style>
:root{--bg:#070b12;--surf:#0d1320;--card:#111827;--elev:#161f30;--bdr:rgba(255,255,255,0.06);--bdr2:rgba(255,255,255,0.11);--acc:#00d4aa;--acc-d:rgba(0,212,170,0.12);--bl:#3b82f6;--rd:#ef4444;--rd-d:rgba(239,68,68,0.12);--am:#f59e0b;--am-d:rgba(245,158,11,0.12);--t1:#f0f4ff;--t2:#8892a4;--t3:#4b5563;--fn:'Segoe UI',sans-serif;--r:10px;--rs:7px;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:var(--fn);background:var(--bg);color:var(--t1);min-height:100vh;padding:24px;}
h1{font-size:20px;font-weight:700;color:var(--acc);margin-bottom:4px;}
.sub{font-size:12px;color:var(--t3);margin-bottom:24px;}
.grid{display:grid;grid-template-columns:340px 1fr;gap:20px;align-items:start;}
.card{background:var(--card);border:1px solid var(--bdr);border-radius:var(--r);padding:20px;}
.card-title{font-size:13px;font-weight:700;color:var(--t2);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--bdr);}
.form-group{margin-bottom:13px;}
.form-lbl{font-size:11px;font-weight:600;color:var(--t2);display:block;margin-bottom:5px;}
.form-input,.form-select{width:100%;background:var(--elev);border:1px solid var(--bdr2);color:var(--t1);border-radius:var(--rs);font-family:var(--fn);font-size:12.5px;padding:8px 11px;outline:none;}
.form-input:focus,.form-select:focus{border-color:var(--acc);}
.form-select option{background:var(--card);}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
.btn{width:100%;padding:11px;border:none;border-radius:var(--rs);font-family:var(--fn);font-size:13px;font-weight:700;cursor:pointer;margin-top:4px;transition:all .2s;}
.btn-seed{background:var(--acc);color:#000;}
.btn-seed:hover{background:#00e6b8;}
.btn-seed:disabled{opacity:.5;cursor:not-allowed;}
.btn-clean{background:var(--rd-d);color:var(--rd);border:1px solid rgba(239,68,68,.25);}
.btn-clean:hover{background:var(--rd);color:#fff;}
.btn-clean:disabled{opacity:.5;cursor:not-allowed;}
.btn-row{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:8px;}
.section-label{font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:1px;margin:14px 0 8px;padding-top:14px;border-top:1px solid var(--bdr);}
.check-group{display:grid;grid-template-columns:1fr 1fr;gap:6px;}
.check-item{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--t2);cursor:pointer;}
.check-item input{accent-color:var(--acc);cursor:pointer;}
.log{background:var(--elev);border:1px solid var(--bdr);border-radius:var(--rs);font-family:'Courier New',monospace;font-size:11.5px;height:500px;overflow-y:auto;padding:14px;}
.log-line{padding:2px 0;border-bottom:1px solid rgba(255,255,255,.03);line-height:1.6;}
.log-line.ok{color:#00d4aa;}.log-line.err{color:#ef4444;}.log-line.info{color:#8892a4;}.log-line.warn{color:#f59e0b;}.log-line.head{color:#f0f4ff;font-weight:700;border-bottom:1px solid var(--bdr2);margin-bottom:4px;padding-bottom:4px;}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:16px;}
.stat{background:var(--elev);border:1px solid var(--bdr);border-radius:var(--rs);padding:10px;text-align:center;}
.stat-val{font-size:22px;font-weight:700;color:var(--acc);font-family:monospace;}
.stat-lbl{font-size:10px;color:var(--t3);margin-top:2px;}
.progress{height:4px;background:var(--elev);border-radius:99px;margin:10px 0;overflow:hidden;display:none;}
.progress-fill{height:100%;background:var(--acc);border-radius:99px;width:0%;transition:width .3s;}
.warning-box{background:var(--rd-d);border:1px solid rgba(239,68,68,.25);border-radius:var(--rs);padding:10px 12px;font-size:11.5px;color:var(--rd);margin-bottom:14px;}
.info-box{background:var(--acc-d);border:1px solid rgba(0,212,170,.2);border-radius:var(--rs);padding:10px 12px;font-size:11.5px;color:var(--acc);margin-bottom:14px;}
</style>
</head>
<body>

<?php
require_once __DIR__ . '/config/database.php';

// ── Handle AJAX requests ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $pdo = getDB();

    if ($_POST['action'] === 'get_stats') {
        echo json_encode([
            'products'   => $pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn(),
            'customers'  => $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn(),
            'suppliers'  => $pdo->query("SELECT COUNT(*) FROM suppliers")->fetchColumn(),
            'sales'      => $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn(),
            'sale_items' => $pdo->query("SELECT COUNT(*) FROM sale_items")->fetchColumn(),
            'expenses'   => $pdo->query("SELECT COUNT(*) FROM expenses")->fetchColumn(),
            'purchases'  => $pdo->query("SELECT COUNT(*) FROM purchases")->fetchColumn(),
            'categories' => $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
        ]);
        exit;
    }

    if ($_POST['action'] === 'clean') {
        $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
        $pdo->exec("DELETE FROM sale_items WHERE sale_id IN (SELECT id FROM sales WHERE invoice_number LIKE 'TEST-%')");
        $pdo->exec("DELETE FROM sales WHERE invoice_number LIKE 'TEST-%'");
        $pdo->exec("DELETE FROM purchase_items WHERE purchase_id IN (SELECT id FROM purchases WHERE po_number LIKE 'TEST-%')");
        $pdo->exec("DELETE FROM purchases WHERE po_number LIKE 'TEST-%'");
        $pdo->exec("DELETE FROM expenses WHERE notes LIKE '%[TEST]%'");
        $pdo->exec("DELETE FROM stock_movements WHERE reason LIKE '%[TEST]%'");
        // Reset product stock to original
        $pdo->exec("UPDATE products SET stock_quantity = 50 WHERE name LIKE '%[TEST]%'");
        $pdo->exec("DELETE FROM products WHERE name LIKE '%[TEST]%'");
        $pdo->exec("DELETE FROM customers WHERE name LIKE '%[TEST]%'");
        $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
        echo json_encode(['success' => true, 'message' => 'All test data cleaned']);
        exit;
    }

    if ($_POST['action'] === 'seed') {
        $logs = [];
        $pdo->exec("SET SQL_MODE=''");

        // ── Config from POST ──────────────────────────────────
        $dateFrom     = $_POST['date_from']     ?? date('Y-m-01');
        $dateTo       = $_POST['date_to']       ?? date('Y-m-d');
        $numSales     = (int)($_POST['num_sales']     ?? 30);
        $numExpenses  = (int)($_POST['num_expenses']  ?? 10);
        $numPurchases = (int)($_POST['num_purchases'] ?? 5);
        $numCustomers = (int)($_POST['num_customers'] ?? 8);
        $numProducts  = (int)($_POST['num_products']  ?? 0);
        $payMethods   = $_POST['pay_methods'] ?? ['cash','card','transfer'];
        $seedSales    = isset($_POST['seed_sales']);
        $seedExpenses = isset($_POST['seed_expenses']);
        $seedPurchases= isset($_POST['seed_purchases']);
        $seedCustomers= isset($_POST['seed_customers']);
        $seedProducts = isset($_POST['seed_products']);

        if (!is_array($payMethods)) $payMethods = ['cash'];

        // ── Date range helper ─────────────────────────────────
        $tsFrom = strtotime($dateFrom . ' 08:00:00');
        $tsTo   = strtotime($dateTo   . ' 22:00:00');
        if ($tsTo < $tsFrom) { echo json_encode(['logs'=>[['type'=>'err','msg'=>'Date To must be after Date From']]]); exit; }

        function randDate(int $from, int $to): string {
            return date('Y-m-d H:i:s', rand($from, $to));
        }
        function randEl(array $arr) {
            return $arr[array_rand($arr)];
        }

        // ── Get existing data ─────────────────────────────────
        $adminId = (int)$pdo->query("SELECT id FROM users WHERE role='admin' LIMIT 1")->fetchColumn();
        if (!$adminId) $adminId = 1;

        $existingProducts = $pdo->query("SELECT * FROM products WHERE is_active=1 ORDER BY RAND()")->fetchAll();
        $existingCategories = $pdo->query("SELECT id FROM categories")->fetchAll(PDO::FETCH_COLUMN);
        $existingSuppliers = $pdo->query("SELECT id FROM suppliers")->fetchAll(PDO::FETCH_COLUMN);
        $existingCustomers = $pdo->query("SELECT id FROM customers WHERE is_active=1")->fetchAll(PDO::FETCH_COLUMN);

        // ── 1. Seed Products ──────────────────────────────────
        if ($seedProducts && $numProducts > 0) {
            $logs[] = ['type'=>'head','msg'=>"── Seeding {$numProducts} products ──"];
            $testProducts = [
                ['Wireless Mouse','Electronics',45,120,'piece'],
                ['USB-C Hub','Electronics',80,200,'piece'],
                ['Notebook A5','Stationery',5,15,'piece'],
                ['Coffee Mug','Kitchen',12,35,'piece'],
                ['LED Desk Lamp','Electronics',60,150,'piece'],
                ['Ballpoint Pens (Pack 10)','Stationery',8,22,'pack'],
                ['Hand Sanitizer 500ml','Health',18,45,'litre'],
                ['Sticky Notes','Stationery',6,18,'pack'],
                ['Phone Stand','Electronics',20,55,'piece'],
                ['Water Bottle 1L','Kitchen',25,70,'piece'],
                ['Bluetooth Speaker','Electronics',150,380,'piece'],
                ['Laptop Bag','Accessories',200,490,'piece'],
                ['Screen Cleaner Kit','Electronics',15,42,'piece'],
                ['Cable Organizer','Accessories',10,28,'piece'],
                ['Whiteboard Markers','Stationery',12,30,'pack'],
            ];

            $catId = !empty($existingCategories) ? $existingCategories[0] : null;
            $supId = !empty($existingSuppliers)  ? $existingSuppliers[0]  : null;
            $added = 0;

            for ($i = 0; $i < $numProducts && $i < count($testProducts); $i++) {
                [$name,$cat,$cost,$price,$unit] = $testProducts[$i];
                $sku   = 'TEST-' . strtoupper(substr($name, 0, 3)) . '-' . rand(100,999);
                $stock = rand(20, 150);
                try {
                    $pdo->prepare("INSERT INTO products (sku,name,category_id,supplier_id,unit,purchase_price,selling_price,stock_quantity,low_stock_alert,is_active)
                        VALUES (?,?,?,?,?,?,?,?,5,1)")
                        ->execute([$sku, $name.' [TEST]', $catId, $supId, $unit, $cost, $price, $stock]);
                    $logs[] = ['type'=>'ok','msg'=>"  + Product: {$name} | SKU:{$sku} | Stock:{$stock} | Price:\${$price}"];
                    $added++;
                } catch (Exception $e) {
                    $logs[] = ['type'=>'warn','msg'=>"  ! Skipped {$name}: ".$e->getMessage()];
                }
            }

            // Refresh product list
            $existingProducts = $pdo->query("SELECT * FROM products WHERE is_active=1 ORDER BY RAND()")->fetchAll();
            $logs[] = ['type'=>'info','msg'=>"  → Added {$added} test products"];
        }

        if (empty($existingProducts)) {
            $logs[] = ['type'=>'err','msg'=>'No products in DB. Add products first or enable "Seed Products".'];
            echo json_encode(['logs' => $logs]);
            exit;
        }

        // ── 2. Seed Customers ─────────────────────────────────
        if ($seedCustomers && $numCustomers > 0) {
            $logs[] = ['type'=>'head','msg'=>"── Seeding {$numCustomers} customers ──"];
            $names = ['Ahmed Hassan','Sara Mohamed','Omar Ali','Fatima Karim','Youssef Nader',
                      'Nour Ibrahim','Khaled Samir','Mariam Tawfik','Tarek Adel','Hana Saleh',
                      'Mostafa Ezz','Dina Gamal','Islam Fathy','Rania Ashraf','Sherif Mansour'];
            shuffle($names);
            $added = 0;
            for ($i = 0; $i < $numCustomers && $i < count($names); $i++) {
                $name = $names[$i] . ' [TEST]';
                $phone = '+20 1' . rand(0,2) . rand(10000000,99999999);
                $pdo->prepare("INSERT INTO customers (name,phone,email,is_active) VALUES (?,?,?,1)")
                    ->execute([$name, $phone, strtolower(str_replace([' ','[TEST]'],'',str_replace(' ','',$names[$i]))).'@test.com']);
                $existingCustomers[] = $pdo->lastInsertId();
                $logs[] = ['type'=>'ok','msg'=>"  + Customer: {$name} | {$phone}"];
                $added++;
            }
            $logs[] = ['type'=>'info','msg'=>"  → Added {$added} test customers"];
        }

        // ── 3. Seed Sales ─────────────────────────────────────
        if ($seedSales && $numSales > 0) {
            $logs[] = ['type'=>'head','msg'=>"── Seeding {$numSales} sales ({$dateFrom} → {$dateTo}) ──"];

            // Get last invoice number
            $lastInv = $pdo->query("SELECT invoice_number FROM sales ORDER BY id DESC LIMIT 1")->fetchColumn();
            $lastNum = 0;
            if ($lastInv) { preg_match('/(\d+)$/', $lastInv, $m); $lastNum = (int)($m[1] ?? 0); }

            $taxRate = 14.0;
            $totalRevenue = 0;

            for ($i = 0; $i < $numSales; $i++) {
                $saleDate   = randDate($tsFrom, $tsTo);
                $invoiceNum = 'TEST-' . str_pad($lastNum + $i + 1, 6, '0', STR_PAD_LEFT);
                $payMethod  = randEl($payMethods);
                $custId     = !empty($existingCustomers) && rand(0,1) ? randEl($existingCustomers) : null;

                // Pick 1-4 random products
                $numItems   = rand(1, min(4, count($existingProducts)));
                $shuffled   = $existingProducts;
                shuffle($shuffled);
                $cartItems  = array_slice($shuffled, 0, $numItems);

                $subtotal = 0;
                $itemsData = [];
                foreach ($cartItems as $p) {
                    $qty   = rand(1, 5);
                    $price = (float)$p['selling_price'];
                    $line  = round($qty * $price, 2);
                    $subtotal += $line;
                    $itemsData[] = ['product' => $p, 'qty' => $qty, 'line' => $line];
                }

                $discPct   = rand(0, 1) ? rand(0, 10) : 0;
                $discAmt   = round($subtotal * $discPct / 100, 2);
                $afterDisc = $subtotal - $discAmt;
                $taxAmt    = round($afterDisc * $taxRate / 100, 2);
                $total     = round($afterDisc + $taxAmt, 2);

                // Insert sale header
                $pdo->prepare("INSERT INTO sales (invoice_number,customer_id,user_id,subtotal,discount_amount,tax_amount,total,amount_paid,change_due,payment_method,status,sale_date)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
                    ->execute([$invoiceNum,$custId,$adminId,$subtotal,$discAmt,$taxAmt,$total,$total,0,$payMethod,'completed',$saleDate]);
                $saleId = $pdo->lastInsertId();

                // Insert sale items + deduct stock
                foreach ($itemsData as $item) {
                    $p = $item['product'];
                    $pdo->prepare("INSERT INTO sale_items (sale_id,product_id,product_name,sku,quantity,unit_price,discount_pct,tax_rate,total)
                        VALUES (?,?,?,?,?,?,0,?,?)")
                        ->execute([$saleId,$p['id'],$p['name'],$p['sku'],$item['qty'],$p['selling_price'],$taxRate,$item['line']]);
                    $newQty = max(0, (int)$p['stock_quantity'] - $item['qty']);
                    $pdo->prepare("UPDATE products SET stock_quantity=? WHERE id=?")->execute([$newQty,$p['id']]);
                    $pdo->prepare("INSERT INTO stock_movements (product_id,user_id,type,quantity,before_qty,after_qty,reference,reason,created_at)
                        VALUES (?,?,?,?,?,?,?,?,?)")
                        ->execute([$p['id'],$adminId,'sale',$item['qty'],$p['stock_quantity'],$newQty,$invoiceNum,'Sale [TEST]',$saleDate]);
                    // Update local product stock so next iteration is accurate
                    foreach ($existingProducts as &$ep) {
                        if ($ep['id'] == $p['id']) { $ep['stock_quantity'] = $newQty; break; }
                    }
                    unset($ep);
                }

                $totalRevenue += $total;
                if ($i < 5 || $i === $numSales - 1) {
                    $logs[] = ['type'=>'ok','msg'=>"  + {$invoiceNum} | {$saleDate} | {$payMethod} | \${$total} | ".count($itemsData)." items"];
                } elseif ($i === 5) {
                    $logs[] = ['type'=>'info','msg'=>"  ... (remaining sales being inserted) ..."];
                }
            }
            $logs[] = ['type'=>'info','msg'=>"  → {$numSales} sales seeded | Total revenue: \$".number_format($totalRevenue,2)];
        }

        // ── 4. Seed Expenses ──────────────────────────────────
        if ($seedExpenses && $numExpenses > 0) {
            $logs[] = ['type'=>'head','msg'=>"── Seeding {$numExpenses} expenses ──"];
            $expTypes = [
                ['Monthly Rent',       'Rent',      [2000,5000]],
                ['Electricity Bill',   'Utilities', [200,600]],
                ['Water Bill',         'Utilities', [50,150]],
                ['Staff Salaries',     'Salaries',  [3000,8000]],
                ['Delivery Charges',   'Transport', [100,400]],
                ['Office Supplies',    'Other',     [50,200]],
                ['Internet Bill',      'Utilities', [100,250]],
                ['Cleaning Service',   'Other',     [150,400]],
                ['Marketing',          'Other',     [200,1000]],
                ['Equipment Repair',   'Other',     [100,500]],
                ['Security Service',   'Other',     [300,700]],
                ['Packaging Materials','Other',     [80,300]],
            ];
            $totalExp = 0;
            for ($i = 0; $i < $numExpenses; $i++) {
                $type    = $expTypes[$i % count($expTypes)];
                $amt     = rand($type[2][0], $type[2][1]);
                $expDate = randDate($tsFrom, $tsTo);
                $pay     = randEl(['cash','card','transfer']);
                $pdo->prepare("INSERT INTO expenses (title,amount,category,payment_method,user_id,notes,expense_date)
                    VALUES (?,?,?,?,?,?,?)")
                    ->execute([$type[0], $amt, $type[1], $pay, $adminId, 'Auto-seeded test data [TEST]', date('Y-m-d', strtotime($expDate))]);
                $totalExp += $amt;
                $logs[] = ['type'=>'ok','msg'=>"  + {$type[0]} | {$type[1]} | \${$amt} | ".date('Y-m-d', strtotime($expDate))];
            }
            $logs[] = ['type'=>'info','msg'=>"  → {$numExpenses} expenses seeded | Total: \$".number_format($totalExp,2)];
        }

        // ── 5. Seed Purchases ─────────────────────────────────
        if ($seedPurchases && $numPurchases > 0 && !empty($existingSuppliers)) {
            $logs[] = ['type'=>'head','msg'=>"── Seeding {$numPurchases} purchase orders ──"];
            $statuses = ['draft','ordered','partial','received'];
            $lastPO   = $pdo->query("SELECT po_number FROM purchases ORDER BY id DESC LIMIT 1")->fetchColumn();
            $lastPONum = 0;
            if ($lastPO) { preg_match('/(\d+)$/', $lastPO, $m); $lastPONum = (int)($m[1] ?? 0); }

            for ($i = 0; $i < $numPurchases; $i++) {
                $poNum   = 'TEST-PO-' . str_pad($lastPONum + $i + 1, 5, '0', STR_PAD_LEFT);
                $supId   = randEl($existingSuppliers);
                $status  = randEl($statuses);
                $poDate  = randDate($tsFrom, $tsTo);
                $total   = 0;

                $pdo->prepare("INSERT INTO purchases (po_number,supplier_id,user_id,status,notes,total_cost,purchase_date)
                    VALUES (?,?,?,?,?,?,?)")
                    ->execute([$poNum,$supId,$adminId,$status,'Test PO [TEST]',0,$poDate]);
                $poId = $pdo->lastInsertId();

                // Add 2-5 items
                $numPoItems = rand(2, 5);
                $poProds = $existingProducts;
                shuffle($poProds);
                $poProds = array_slice($poProds, 0, $numPoItems);
                foreach ($poProds as $p) {
                    $qty     = rand(10, 100);
                    $cost    = (float)$p['purchase_price'];
                    $lineT   = round($qty * $cost, 2);
                    $total  += $lineT;
                    $recvQty = $status === 'received' ? $qty : ($status === 'partial' ? rand(1,$qty-1) : 0);
                    $pdo->prepare("INSERT INTO purchase_items (purchase_id,product_id,quantity,received_qty,unit_cost,total)
                        VALUES (?,?,?,?,?,?)")
                        ->execute([$poId,$p['id'],$qty,$recvQty,$cost,$lineT]);
                }
                $pdo->prepare("UPDATE purchases SET total_cost=? WHERE id=?")->execute([$total,$poId]);
                $logs[] = ['type'=>'ok','msg'=>"  + {$poNum} | Status:{$status} | Items:{$numPoItems} | \$".number_format($total,2)];
            }
            $logs[] = ['type'=>'info','msg'=>"  → {$numPurchases} purchase orders seeded"];
        } elseif ($seedPurchases && empty($existingSuppliers)) {
            $logs[] = ['type'=>'warn','msg'=>'  ! No suppliers found — add suppliers first to seed purchases'];
        }

        $logs[] = ['type'=>'head','msg'=>'── Seeding complete ──'];
        echo json_encode(['logs' => $logs, 'success' => true]);
        exit;
    }
}

// ── Get current stats for display ────────────────────────────
$pdo   = getDB();
$stats = [
    'products'  => $pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn(),
    'customers' => $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn(),
    'sales'     => $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn(),
    'expenses'  => $pdo->query("SELECT COUNT(*) FROM expenses")->fetchColumn(),
];
?>

<div style="max-width:1100px;margin:0 auto">
  <h1>⚡ StoreOS — Test Data Seeder</h1>
  <div class="sub">Generates realistic test data across any date range. All test records are tagged for easy cleanup.</div>

  <div class="stats">
    <div class="stat"><div class="stat-val" id="sProducts"><?= $stats['products'] ?></div><div class="stat-lbl">Products</div></div>
    <div class="stat"><div class="stat-val" id="sCustomers"><?= $stats['customers'] ?></div><div class="stat-lbl">Customers</div></div>
    <div class="stat"><div class="stat-val" id="sSales"><?= $stats['sales'] ?></div><div class="stat-lbl">Sales</div></div>
    <div class="stat"><div class="stat-val" id="sExpenses"><?= $stats['expenses'] ?></div><div class="stat-lbl">Expenses</div></div>
  </div>

  <div class="grid">
    <!-- Left: config form -->
    <div class="card">
      <div class="card-title">Seed Configuration</div>

      <div class="warning-box">⚠ All test records are tagged <code>[TEST]</code> and can be cleaned with one click.</div>

      <div class="section-label">Date Range</div>
      <div class="form-group row2">
        <div>
          <label class="form-lbl">From</label>
          <input class="form-input" type="date" id="dateFrom" value="<?= date('Y-m-01') ?>">
        </div>
        <div>
          <label class="form-lbl">To</label>
          <input class="form-input" type="date" id="dateTo" value="<?= date('Y-m-d') ?>">
        </div>
      </div>

      <div class="section-label">Quick Date Presets</div>
      <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:10px">
        <button class="btn" style="width:auto;padding:5px 10px;font-size:11px;background:var(--elev);color:var(--t2);border:1px solid var(--bdr2)" onclick="setPreset('today')">Today</button>
        <button class="btn" style="width:auto;padding:5px 10px;font-size:11px;background:var(--elev);color:var(--t2);border:1px solid var(--bdr2)" onclick="setPreset('week')">This Week</button>
        <button class="btn" style="width:auto;padding:5px 10px;font-size:11px;background:var(--elev);color:var(--t2);border:1px solid var(--bdr2)" onclick="setPreset('month')">This Month</button>
        <button class="btn" style="width:auto;padding:5px 10px;font-size:11px;background:var(--elev);color:var(--t2);border:1px solid var(--bdr2)" onclick="setPreset('3months')">Last 3 Months</button>
        <button class="btn" style="width:auto;padding:5px 10px;font-size:11px;background:var(--elev);color:var(--t2);border:1px solid var(--bdr2)" onclick="setPreset('year')">This Year</button>
        <button class="btn" style="width:auto;padding:5px 10px;font-size:11px;background:var(--elev);color:var(--t2);border:1px solid var(--bdr2)" onclick="setPreset('custom')">Custom…</button>
      </div>

      <div class="section-label">What to Seed</div>
      <div class="check-group" style="margin-bottom:12px">
        <label class="check-item"><input type="checkbox" id="chkSales"     checked> Sales</label>
        <label class="check-item"><input type="checkbox" id="chkExpenses"  checked> Expenses</label>
        <label class="check-item"><input type="checkbox" id="chkPurchases" checked> Purchases</label>
        <label class="check-item"><input type="checkbox" id="chkCustomers">         Customers</label>
        <label class="check-item"><input type="checkbox" id="chkProducts">          Products</label>
      </div>

      <div class="section-label">Quantities</div>
      <div class="row2">
        <div class="form-group">
          <label class="form-lbl">Sales</label>
          <input class="form-input" type="number" id="numSales" value="30" min="1" max="500">
        </div>
        <div class="form-group">
          <label class="form-lbl">Expenses</label>
          <input class="form-input" type="number" id="numExpenses" value="12" min="1" max="100">
        </div>
        <div class="form-group">
          <label class="form-lbl">Purchases</label>
          <input class="form-input" type="number" id="numPurchases" value="5" min="1" max="50">
        </div>
        <div class="form-group">
          <label class="form-lbl">Customers</label>
          <input class="form-input" type="number" id="numCustomers" value="8" min="1" max="15">
        </div>
        <div class="form-group">
          <label class="form-lbl">Products</label>
          <input class="form-input" type="number" id="numProducts" value="10" min="1" max="15">
        </div>
      </div>

      <div class="section-label">Payment Methods</div>
      <div class="check-group" style="margin-bottom:14px">
        <label class="check-item"><input type="checkbox" name="pay" value="cash"     checked> Cash</label>
        <label class="check-item"><input type="checkbox" name="pay" value="card"     checked> Card</label>
        <label class="check-item"><input type="checkbox" name="pay" value="transfer" checked> Transfer</label>
      </div>

      <div class="btn-row">
        <button class="btn btn-seed" id="btnSeed" onclick="runSeed()">▶ Run Seeder</button>
        <button class="btn btn-clean" id="btnClean" onclick="runClean()">🗑 Clean Test Data</button>
      </div>

      <div class="progress" id="progressBar">
        <div class="progress-fill" id="progressFill"></div>
      </div>
    </div>

    <!-- Right: log output -->
    <div class="card">
      <div class="card-title">Output Log</div>
      <div class="log" id="logBox">
        <div class="log-line info">Ready. Configure options and click "Run Seeder".</div>
      </div>
    </div>
  </div>
</div>

<script>
// ── Date presets ──────────────────────────────────────────────
function setPreset(p) {
    const now   = new Date();
    const pad   = n => String(n).padStart(2,'0');
    const fmt   = d => `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
    const today = fmt(now);

    const presets = {
        today:   [today, today],
        week:    [fmt(new Date(now - 6*86400000)), today],
        month:   [`${now.getFullYear()}-${pad(now.getMonth()+1)}-01`, today],
        '3months':[fmt(new Date(now.getFullYear(), now.getMonth()-2, 1)), today],
        year:    [`${now.getFullYear()}-01-01`, today],
        custom:  [fmt(new Date(now.getFullYear()-1, now.getMonth(), now.getDate())), today],
    };
    if (presets[p]) {
        document.getElementById('dateFrom').value = presets[p][0];
        document.getElementById('dateTo').value   = presets[p][1];
    }
}

// ── Log helpers ───────────────────────────────────────────────
function clearLog() { document.getElementById('logBox').innerHTML = ''; }
function log(msg, type='info') {
    const el   = document.getElementById('logBox');
    const line = document.createElement('div');
    line.className  = 'log-line ' + type;
    line.textContent = msg;
    el.appendChild(line);
    el.scrollTop = el.scrollHeight;
}

// ── Update stats ──────────────────────────────────────────────
async function refreshStats() {
    const fd = new FormData();
    fd.append('action', 'get_stats');
    const r = await fetch('test_seeder.php', { method:'POST', body:fd });
    const d = await r.json();
    document.getElementById('sProducts').textContent  = d.products;
    document.getElementById('sCustomers').textContent = d.customers;
    document.getElementById('sSales').textContent     = d.sales;
    document.getElementById('sExpenses').textContent  = d.expenses;
}

// ── Run seeder ────────────────────────────────────────────────
async function runSeed() {
    const btn = document.getElementById('btnSeed');
    const bar = document.getElementById('progressBar');
    const fill = document.getElementById('progressFill');
    btn.disabled = true;
    btn.textContent = '⏳ Seeding...';
    bar.style.display = 'block';

    clearLog();
    log('Starting seeder...', 'info');

    // Animate progress bar
    let pct = 0;
    const prog = setInterval(() => { pct = Math.min(pct + 2, 90); fill.style.width = pct + '%'; }, 200);

    const payMethods = [...document.querySelectorAll('[name=pay]:checked')].map(c => c.value);
    if (!payMethods.length) { log('Select at least one payment method', 'err'); btn.disabled=false; btn.textContent='▶ Run Seeder'; clearInterval(prog); return; }

    const fd = new FormData();
    fd.append('action',        'seed');
    fd.append('date_from',     document.getElementById('dateFrom').value);
    fd.append('date_to',       document.getElementById('dateTo').value);
    fd.append('num_sales',     document.getElementById('numSales').value);
    fd.append('num_expenses',  document.getElementById('numExpenses').value);
    fd.append('num_purchases', document.getElementById('numPurchases').value);
    fd.append('num_customers', document.getElementById('numCustomers').value);
    fd.append('num_products',  document.getElementById('numProducts').value);
    payMethods.forEach(m => fd.append('pay_methods[]', m));
    if (document.getElementById('chkSales').checked)     fd.append('seed_sales',     '1');
    if (document.getElementById('chkExpenses').checked)  fd.append('seed_expenses',  '1');
    if (document.getElementById('chkPurchases').checked) fd.append('seed_purchases', '1');
    if (document.getElementById('chkCustomers').checked) fd.append('seed_customers', '1');
    if (document.getElementById('chkProducts').checked)  fd.append('seed_products',  '1');

    try {
        const r = await fetch('test_seeder.php', { method:'POST', body:fd });
        const d = await r.json();
        clearInterval(prog);
        fill.style.width = '100%';

        if (d.logs) {
            d.logs.forEach(l => log(l.msg, l.type));
        }
        if (d.success) {
            log('', 'info');
            log('✓ Done! Refresh the dashboard to see new data.', 'ok');
            await refreshStats();
        }
    } catch (e) {
        clearInterval(prog);
        log('Error: ' + e.message, 'err');
    }

    setTimeout(() => { bar.style.display='none'; fill.style.width='0%'; }, 1000);
    btn.disabled = false;
    btn.textContent = '▶ Run Seeder';
}

// ── Clean test data ───────────────────────────────────────────
async function runClean() {
    if (!confirm('Delete all [TEST] tagged records? This cannot be undone.')) return;
    const btn = document.getElementById('btnClean');
    btn.disabled = true;
    btn.textContent = '⏳ Cleaning...';
    clearLog();
    log('Cleaning test data...', 'warn');

    const fd = new FormData();
    fd.append('action', 'clean');
    try {
        const r = await fetch('test_seeder.php', { method:'POST', body:fd });
        const d = await r.json();
        log(d.success ? '✓ ' + d.message : '✗ ' + (d.error||'Failed'), d.success?'ok':'err');
        await refreshStats();
    } catch (e) {
        log('Error: ' + e.message, 'err');
    }
    btn.disabled = false;
    btn.textContent = '🗑 Clean Test Data';
}
</script>
</body>
</html>