<?php
// ============================================================
//  DATABASE TEST PAGE
//  Place this file in your project root
//  Visit: http://localhost/your-project/db_test.php
// ============================================================

// ── CONFIG ── change these to match your setup ──────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'storage_system');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', '3306');
// ────────────────────────────────────────────────────────────

// ── PDO CONNECTION ──────────────────────────────────────────
$conn_status = 'connected';
$conn_error  = '';
$pdo         = null;

try {
    $dsn = 'mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    $conn_status = 'failed';
    $conn_error  = $e->getMessage();
}

// ── HANDLE AJAX ACTIONS ─────────────────────────────────────
if (isset($_GET['action']) && $pdo) {
    header('Content-Type: application/json');

    $action = $_GET['action'];

    // ── INSERT TEST DATA ────────────────────────────────────
    if ($action === 'seed') {
        $results = [];

        try {
            // 1. Category
            $pdo->exec("INSERT IGNORE INTO categories (name, description) VALUES ('Test Electronics','Test category')");
            $cat_id = $pdo->lastInsertId() ?: $pdo->query("SELECT id FROM categories WHERE name='Test Electronics'")->fetchColumn();
            $results[] = ['table'=>'categories','status'=>'ok','msg'=>'Test category inserted (id='.$cat_id.')'];

            // 2. Supplier
            $pdo->exec("INSERT IGNORE INTO suppliers (company_name,contact_name,phone,email) VALUES ('Test Supplier','Ali Hassan','01099999999','supplier@test.com')");
            $sup_id = $pdo->lastInsertId() ?: $pdo->query("SELECT id FROM suppliers WHERE company_name='Test Supplier'")->fetchColumn();
            $results[] = ['table'=>'suppliers','status'=>'ok','msg'=>'Test supplier inserted (id='.$sup_id.')'];

            // 3. Product
            $pdo->exec("INSERT IGNORE INTO products (sku,name,category_id,supplier_id,purchase_price,selling_price,stock_quantity,low_stock_alert,unit)
                        VALUES ('TEST-001','Test Product',$cat_id,$sup_id,50.00,80.00,100,10,'piece')");
            $prod_id = $pdo->lastInsertId() ?: $pdo->query("SELECT id FROM products WHERE sku='TEST-001'")->fetchColumn();
            $results[] = ['table'=>'products','status'=>'ok','msg'=>'Test product inserted (id='.$prod_id.')'];

            // 4. Customer
            $pdo->exec("INSERT IGNORE INTO customers (name,phone,email) VALUES ('Test Customer','01011111111','customer@test.com')");
            $cust_id = $pdo->lastInsertId() ?: $pdo->query("SELECT id FROM customers WHERE phone='01011111111'")->fetchColumn();
            $results[] = ['table'=>'customers','status'=>'ok','msg'=>'Test customer inserted (id='.$cust_id.')'];

            // 5. Sale
            $inv = 'TEST-INV-'.time();
            $pdo->exec("INSERT INTO sales (invoice_number,customer_id,user_id,subtotal,discount_amount,tax_amount,total,amount_paid,payment_method,status)
                        VALUES ('$inv',$cust_id,1,80.00,0,0,80.00,80.00,'cash','completed')");
            $sale_id = $pdo->lastInsertId();
            $results[] = ['table'=>'sales','status'=>'ok','msg'=>'Test sale inserted (id='.$sale_id.')'];

            // 6. Sale item
            $pdo->exec("INSERT INTO sale_items (sale_id,product_id,product_name,sku,quantity,unit_price,discount_pct,tax_rate,total)
                        VALUES ($sale_id,$prod_id,'Test Product','TEST-001',1,80.00,0,0,80.00)");
            $results[] = ['table'=>'sale_items','status'=>'ok','msg'=>'Sale item inserted'];

            // 7. Reduce stock
            $pdo->exec("UPDATE products SET stock_quantity = stock_quantity - 1 WHERE id = $prod_id");
            $results[] = ['table'=>'products','status'=>'ok','msg'=>'Stock reduced by 1 (now 99)'];

            // 8. Stock movement
            $pdo->exec("INSERT INTO stock_movements (product_id,user_id,type,quantity,before_qty,after_qty,reference,reason)
                        VALUES ($prod_id,1,'sale',1,100,99,'$inv','Test sale movement')");
            $results[] = ['table'=>'stock_movements','status'=>'ok','msg'=>'Stock movement logged'];

            // 9. Purchase
            $po = 'TEST-PO-'.time();
            $pdo->exec("INSERT INTO purchases (po_number,supplier_id,user_id,subtotal,total_cost,status)
                        VALUES ('$po',$sup_id,1,50.00,50.00,'received')");
            $pur_id = $pdo->lastInsertId();
            $results[] = ['table'=>'purchases','status'=>'ok','msg'=>'Test purchase inserted (id='.$pur_id.')'];

            // 10. Purchase item
            $pdo->exec("INSERT INTO purchase_items (purchase_id,product_id,product_name,quantity,unit_cost,received_qty,total)
                        VALUES ($pur_id,$prod_id,'Test Product',2,50.00,2,100.00)");
            $results[] = ['table'=>'purchase_items','status'=>'ok','msg'=>'Purchase item inserted'];

            // 11. Expense
            $pdo->exec("INSERT INTO expenses (title,amount,category,payment_method,user_id,expense_date)
                        VALUES ('Test Rent',1500.00,'Rent','cash',1,CURDATE())");
            $results[] = ['table'=>'expenses','status'=>'ok','msg'=>'Expense inserted'];

            // 12. Activity log
            $pdo->exec("INSERT INTO activity_log (user_id,action,model,model_id,description,ip_address)
                        VALUES (1,'test.seed','db_test',0,'DB test seed run','127.0.0.1')");
            $results[] = ['table'=>'activity_log','status'=>'ok','msg'=>'Activity log entry inserted'];

        } catch (PDOException $e) {
            $results[] = ['table'=>'ERROR','status'=>'error','msg'=>$e->getMessage()];
        }

        echo json_encode(['action'=>'seed','results'=>$results]);
        exit;
    }

    // ── READ ALL TABLES ─────────────────────────────────────
    if ($action === 'read') {
        $tables = [
            'users','categories','suppliers','products',
            'customers','sales','sale_items','purchases',
            'purchase_items','stock_movements','expenses',
            'activity_log','settings'
        ];
        $data = [];
        foreach ($tables as $t) {
            try {
                $stmt   = $pdo->query("SELECT * FROM `$t` LIMIT 5");
                $rows   = $stmt->fetchAll();
                $cols   = $rows ? array_keys($rows[0]) : [];
                $count  = $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
                $data[] = [
                    'table'   => $t,
                    'count'   => (int)$count,
                    'columns' => $cols,
                    'rows'    => $rows,
                    'status'  => 'ok'
                ];
            } catch (PDOException $e) {
                $data[] = ['table'=>$t,'status'=>'error','msg'=>$e->getMessage()];
            }
        }
        echo json_encode(['action'=>'read','tables'=>$data]);
        exit;
    }

    // ── READ VIEWS ──────────────────────────────────────────
    if ($action === 'views') {
        $views = ['v_stock_value','v_low_stock','v_sales_daily','v_profit_monthly'];
        $data  = [];
        foreach ($views as $v) {
            try {
                $rows  = $pdo->query("SELECT * FROM `$v` LIMIT 5")->fetchAll();
                $cols  = $rows ? array_keys($rows[0]) : [];
                $data[] = ['view'=>$v,'columns'=>$cols,'rows'=>$rows,'status'=>'ok'];
            } catch (PDOException $e) {
                $data[] = ['view'=>$v,'status'=>'error','msg'=>$e->getMessage()];
            }
        }
        echo json_encode(['action'=>'views','views'=>$data]);
        exit;
    }

    // ── CLEAN TEST DATA ─────────────────────────────────────
    if ($action === 'clean') {
        try {
            $pdo->exec("DELETE FROM activity_log WHERE action='test.seed'");
            $pdo->exec("DELETE FROM expenses WHERE title='Test Rent'");
            $pdo->exec("DELETE FROM stock_movements WHERE reason='Test sale movement'");
            $pdo->exec("DELETE si FROM sale_items si JOIN sales s ON si.sale_id=s.id WHERE s.invoice_number LIKE 'TEST-INV-%'");
            $pdo->exec("DELETE FROM sales WHERE invoice_number LIKE 'TEST-INV-%'");
            $pdo->exec("DELETE pi FROM purchase_items pi JOIN purchases p ON pi.purchase_id=p.id WHERE p.po_number LIKE 'TEST-PO-%'");
            $pdo->exec("DELETE FROM purchases WHERE po_number LIKE 'TEST-PO-%'");
            $pdo->exec("DELETE FROM products WHERE sku='TEST-001'");
            $pdo->exec("DELETE FROM customers WHERE phone='01011111111'");
            $pdo->exec("DELETE FROM suppliers WHERE company_name='Test Supplier'");
            $pdo->exec("DELETE FROM categories WHERE name='Test Electronics'");
            echo json_encode(['action'=>'clean','status'=>'ok','msg'=>'All test data removed']);
        } catch (PDOException $e) {
            echo json_encode(['action'=>'clean','status'=>'error','msg'=>$e->getMessage()]);
        }
        exit;
    }

    // ── DB INFO ─────────────────────────────────────────────
    if ($action === 'info') {
        $version  = $pdo->query("SELECT VERSION()")->fetchColumn();
        $tables   = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        $views_q  = $pdo->query("SHOW FULL TABLES WHERE Table_type='VIEW'")->fetchAll(PDO::FETCH_COLUMN);
        $mode     = $pdo->query("SELECT @@sql_mode")->fetchColumn();
        echo json_encode([
            'version'     => $version,
            'database'    => DB_NAME,
            'tables'      => $tables,
            'views'       => $views_q,
            'sql_mode'    => $mode,
            'php_version' => PHP_VERSION
        ]);
        exit;
    }

    echo json_encode(['error'=>'Unknown action']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DB Test — Storage System</title>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Syne:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:       #0d0f14;
    --surface:  #141720;
    --card:     #1a1e2a;
    --border:   #252a38;
    --accent:   #4f8fff;
    --green:    #3ecf8e;
    --red:      #f05c5c;
    --amber:    #f5a623;
    --purple:   #a78bfa;
    --text:     #e8eaf0;
    --muted:    #6b7280;
    --mono:     'JetBrains Mono', monospace;
    --sans:     'Syne', sans-serif;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    background: var(--bg);
    color: var(--text);
    font-family: var(--sans);
    min-height: 100vh;
  }

  /* ── TOP BAR ── */
  .topbar {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 32px;
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    position: sticky; top: 0; z-index: 100;
  }
  .topbar-brand { display: flex; align-items: center; gap: 12px; }
  .topbar-brand .dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: var(--green);
    box-shadow: 0 0 8px var(--green);
    animation: pulse 2s ease-in-out infinite;
  }
  .topbar-brand .dot.offline { background: var(--red); box-shadow: 0 0 8px var(--red); }
  @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.5} }
  .topbar-brand h1 { font-size: 15px; font-weight: 600; letter-spacing: 0.5px; }
  .topbar-brand span { font-family: var(--mono); font-size: 11px; color: var(--muted); }
  .conn-badge {
    font-family: var(--mono); font-size: 11px; padding: 4px 12px;
    border-radius: 20px; font-weight: 600;
  }
  .conn-badge.ok  { background:#0d2e1e; color: var(--green); border:1px solid #1a5c3a; }
  .conn-badge.err { background:#2e0d0d; color: var(--red);   border:1px solid #5c1a1a; }

  /* ── LAYOUT ── */
  .container { max-width: 1280px; margin: 0 auto; padding: 32px; }

  /* ── ACTION BUTTONS ── */
  .actions {
    display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 28px;
  }
  .btn {
    font-family: var(--mono); font-size: 12px; font-weight: 600;
    padding: 10px 20px; border-radius: 8px; border: none;
    cursor: pointer; display: flex; align-items: center; gap: 8px;
    transition: all 0.2s ease; letter-spacing: 0.3px;
  }
  .btn:hover { transform: translateY(-1px); }
  .btn:active { transform: translateY(0); }
  .btn-accent { background: var(--accent);  color: #fff; }
  .btn-green  { background: #0d3b26; color: var(--green); border: 1px solid #1a6644; }
  .btn-amber  { background: #3b2a0d; color: var(--amber); border: 1px solid #664a1a; }
  .btn-red    { background: #3b0d0d; color: var(--red);   border: 1px solid #661a1a; }
  .btn-ghost  { background: var(--card); color: var(--text); border: 1px solid var(--border); }
  .btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

  /* ── LOG TERMINAL ── */
  .log-wrap { margin-bottom: 28px; }
  .log-label {
    font-family: var(--mono); font-size: 11px; color: var(--muted);
    text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;
  }
  #log {
    background: #080a0f; border: 1px solid var(--border); border-radius: 10px;
    padding: 16px; font-family: var(--mono); font-size: 12px;
    min-height: 120px; max-height: 260px; overflow-y: auto;
    line-height: 1.8;
  }
  #log .entry { display: flex; gap: 10px; }
  #log .ts   { color: var(--muted); flex-shrink: 0; }
  #log .ok   { color: var(--green); }
  #log .err  { color: var(--red); }
  #log .info { color: var(--accent); }
  #log .warn { color: var(--amber); }
  #log .empty { color: var(--muted); font-style: italic; }

  /* ── STATS ROW ── */
  .stats { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 12px; margin-bottom: 28px; }
  .stat-card {
    background: var(--card); border: 1px solid var(--border); border-radius: 10px;
    padding: 16px; text-align: center; transition: border-color 0.2s;
  }
  .stat-card:hover { border-color: var(--accent); }
  .stat-num  { font-family: var(--mono); font-size: 24px; font-weight: 600; color: var(--accent); }
  .stat-lbl  { font-size: 11px; color: var(--muted); margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px; }

  /* ── TABLE SECTION ── */
  .section { margin-bottom: 24px; }
  .section-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 16px;
    background: var(--card); border: 1px solid var(--border);
    border-radius: 10px 10px 0 0; cursor: pointer;
    transition: background 0.15s;
  }
  .section-head:hover { background: #1f2535; }
  .section-head .tname {
    font-family: var(--mono); font-size: 13px; font-weight: 600;
    display: flex; align-items: center; gap: 10px;
  }
  .section-head .badge {
    font-size: 10px; padding: 2px 8px; border-radius: 20px;
    background: #0d2e1e; color: var(--green); border: 1px solid #1a5c3a;
  }
  .section-head .badge.zero {
    background: #1e1c0d; color: var(--amber); border-color: #5c4a1a;
  }
  .section-head .arrow { color: var(--muted); font-size: 12px; transition: transform 0.2s; }
  .section-head.open .arrow { transform: rotate(180deg); }
  .section-body {
    border: 1px solid var(--border); border-top: none;
    border-radius: 0 0 10px 10px; overflow: hidden;
    display: none;
  }
  .section-body.open { display: block; }

  /* ── DATA TABLE ── */
  .data-table { width: 100%; border-collapse: collapse; font-size: 12px; }
  .data-table th {
    background: #111520; padding: 8px 12px; text-align: left;
    font-family: var(--mono); font-size: 10px; color: var(--muted);
    text-transform: uppercase; letter-spacing: 0.8px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
  }
  .data-table td {
    padding: 8px 12px; border-bottom: 1px solid var(--border);
    font-family: var(--mono); color: var(--text); max-width: 220px;
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
  }
  .data-table tr:last-child td { border-bottom: none; }
  .data-table tr:hover td { background: #1a1e2a; }
  .null-val { color: var(--muted); font-style: italic; }
  .no-rows { padding: 20px; text-align: center; color: var(--muted); font-family: var(--mono); font-size: 12px; }

  /* ── LOADING SPINNER ── */
  .spinner {
    display: inline-block; width: 14px; height: 14px;
    border: 2px solid var(--border); border-top-color: var(--accent);
    border-radius: 50%; animation: spin 0.6s linear infinite;
  }
  @keyframes spin { to { transform: rotate(360deg); } }

  /* ── ERROR BANNER ── */
  .error-banner {
    background: #2e0d0d; border: 1px solid #5c1a1a;
    border-radius: 10px; padding: 20px 24px; margin-bottom: 28px;
    font-family: var(--mono); font-size: 13px; color: var(--red);
  }
  .error-banner strong { display: block; margin-bottom: 8px; font-size: 15px; }
</style>
</head>
<body>

<div class="topbar">
  <div class="topbar-brand">
    <div class="dot <?= $conn_status==='failed' ? 'offline' : '' ?>"></div>
    <div>
      <h1>DB Test Console</h1>
      <span>storage_system @ <?= DB_HOST ?></span>
    </div>
  </div>
  <span class="conn-badge <?= $conn_status==='connected' ? 'ok' : 'err' ?>">
    <?= $conn_status==='connected' ? '✓ CONNECTED' : '✗ FAILED' ?>
  </span>
</div>

<div class="container">

  <?php if ($conn_status === 'failed'): ?>
  <div class="error-banner">
    <strong>⚠ Connection Failed</strong>
    <?= htmlspecialchars($conn_error) ?><br><br>
    Check: DB_HOST, DB_NAME, DB_USER, DB_PASS at the top of this file.
  </div>
  <?php endif; ?>

  <!-- ACTION BUTTONS -->
  <div class="actions">
    <button class="btn btn-ghost"   onclick="loadInfo()">ℹ DB Info</button>
    <button class="btn btn-accent"  onclick="seedData()">⚡ Insert Test Data</button>
    <button class="btn btn-green"   onclick="readTables()">⬇ Read All Tables</button>
    <button class="btn btn-amber"   onclick="readViews()">👁 Test Views</button>
    <button class="btn btn-red"     onclick="cleanData()">🗑 Clean Test Data</button>
    <button class="btn btn-ghost"   onclick="clearLog()" style="margin-left:auto">Clear Log</button>
  </div>

  <!-- STATS -->
  <div class="stats" id="stats"></div>

  <!-- LOG -->
  <div class="log-wrap">
    <div class="log-label">▸ Console output</div>
    <div id="log"><div class="entry"><span class="empty">Click a button to run a test...</span></div></div>
  </div>

  <!-- TABLE OUTPUT -->
  <div id="output"></div>

</div>

<script>
const $ = id => document.getElementById(id);

function ts() {
  return new Date().toLocaleTimeString('en-GB',{hour12:false});
}

function log(msg, type='info') {
  const el = $('log');
  const isEmpty = el.querySelector('.empty');
  if (isEmpty) isEmpty.parentElement.remove();
  el.innerHTML += `<div class="entry"><span class="ts">[${ts()}]</span><span class="${type}">${msg}</span></div>`;
  el.scrollTop = el.scrollHeight;
}

function clearLog() {
  $('log').innerHTML = '<div class="entry"><span class="empty">Log cleared.</span></div>';
}

async function fetchAction(action) {
  const res  = await fetch(`?action=${action}`);
  return await res.json();
}

// ── DB INFO ─────────────────────────────────────────────────
async function loadInfo() {
  log('Fetching database info...', 'info');
  const d = await fetchAction('info');
  log(`MySQL version: ${d.version}`, 'ok');
  log(`PHP version: ${d.php_version}`, 'ok');
  log(`Tables found: ${d.tables.join(', ')}`, 'info');
  log(`Views found: ${d.views.length ? d.views.join(', ') : 'none'}`, 'info');
  log(`SQL mode: ${d.sql_mode || 'default'}`, 'info');
}

// ── SEED ────────────────────────────────────────────────────
async function seedData() {
  log('Inserting test data into all tables...', 'warn');
  const d = await fetchAction('seed');
  d.results.forEach(r => {
    log(`[${r.table}] ${r.msg}`, r.status === 'ok' ? 'ok' : 'err');
  });
  log('Seed complete. Now click ⬇ Read All Tables to verify.', 'info');
}

// ── READ TABLES ─────────────────────────────────────────────
async function readTables() {
  log('Reading all tables (up to 5 rows each)...', 'info');
  const d = await fetchAction('read');

  // Build stats row
  const stats = $('stats');
  stats.innerHTML = d.tables.map(t => `
    <div class="stat-card">
      <div class="stat-num">${t.count}</div>
      <div class="stat-lbl">${t.table}</div>
    </div>`).join('');

  // Render tables
  const out = $('output');
  out.innerHTML = d.tables.map(t => renderSection(t)).join('');

  // Auto-open non-empty tables
  document.querySelectorAll('.section-head').forEach(h => {
    const badge = h.querySelector('.badge');
    if (badge && !badge.classList.contains('zero')) toggleSection(h);
  });

  log(`Loaded ${d.tables.length} tables.`, 'ok');
}

// ── READ VIEWS ───────────────────────────────────────────────
async function readViews() {
  log('Testing database views...', 'info');
  const d = await fetchAction('views');
  const out = $('output');
  out.innerHTML = d.views.map(v => renderViewSection(v)).join('');
  document.querySelectorAll('.section-head').forEach(h => toggleSection(h));
  log(`Loaded ${d.views.length} views.`, 'ok');
}

// ── CLEAN ────────────────────────────────────────────────────
async function cleanData() {
  if (!confirm('Remove all test data?')) return;
  log('Cleaning test data...', 'warn');
  const d = await fetchAction('clean');
  log(d.msg, d.status === 'ok' ? 'ok' : 'err');
  $('output').innerHTML = '';
  $('stats').innerHTML = '';
}

// ── RENDER HELPERS ───────────────────────────────────────────
function renderSection(t) {
  const zero  = t.count === 0;
  const badge = `<span class="badge${zero ? ' zero' : ''}">${t.count} rows</span>`;

  let body = '';
  if (t.status === 'error') {
    body = `<div class="no-rows" style="color:var(--red)">Error: ${t.msg}</div>`;
  } else if (!t.rows || t.rows.length === 0) {
    body = `<div class="no-rows">No rows yet</div>`;
  } else {
    const hdrs = t.columns.map(c=>`<th>${c}</th>`).join('');
    const rows = t.rows.map(r =>
      `<tr>${t.columns.map(c=>`<td title="${r[c]??''}">${r[c]===null?'<span class="null-val">NULL</span>':String(r[c]).substring(0,60)}</td>`).join('')}</tr>`
    ).join('');
    body = `<div style="overflow-x:auto"><table class="data-table"><thead><tr>${hdrs}</tr></thead><tbody>${rows}</tbody></table></div>`;
  }

  return `
    <div class="section">
      <div class="section-head" onclick="toggleSection(this)">
        <span class="tname">${t.table} ${badge}</span>
        <span class="arrow">▼</span>
      </div>
      <div class="section-body">${body}</div>
    </div>`;
}

function renderViewSection(v) {
  const badge = `<span class="badge" style="background:#0d1e3b;color:var(--accent);border-color:#1a3a6b">VIEW</span>`;
  let body = '';
  if (v.status === 'error') {
    body = `<div class="no-rows" style="color:var(--red)">Error: ${v.msg}</div>`;
  } else if (!v.rows || v.rows.length === 0) {
    body = `<div class="no-rows">View exists but returned no rows (insert test data first)</div>`;
  } else {
    const hdrs = v.columns.map(c=>`<th>${c}</th>`).join('');
    const rows = v.rows.map(r =>
      `<tr>${v.columns.map(c=>`<td>${r[c]===null?'<span class="null-val">NULL</span>':String(r[c]).substring(0,80)}</td>`).join('')}</tr>`
    ).join('');
    body = `<div style="overflow-x:auto"><table class="data-table"><thead><tr>${hdrs}</tr></thead><tbody>${rows}</tbody></table></div>`;
  }
  return `
    <div class="section">
      <div class="section-head" onclick="toggleSection(this)">
        <span class="tname">${v.view} ${badge}</span>
        <span class="arrow">▼</span>
      </div>
      <div class="section-body">${body}</div>
    </div>`;
}

function toggleSection(head) {
  head.classList.toggle('open');
  const body = head.nextElementSibling;
  body.classList.toggle('open');
}

// Auto-load info on page load
window.onload = () => {
  <?php if ($conn_status === 'connected'): ?>
  loadInfo();
  <?php else: ?>
  log('Connection failed. Fix your DB credentials at the top of db_test.php', 'err');
  <?php endif; ?>
};
</script>
</body>
</html>