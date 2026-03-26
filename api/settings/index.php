<?php
// ============================================================
//  api/settings/index.php
//  GET  → return all settings as key:value object
//  POST → update one or many settings
// ============================================================
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';
$auth = requireAuth();

$pdo = getDB();

// ── GET — return all settings ─────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows = $pdo->query("SELECT `key`, value FROM settings ORDER BY `key`")->fetchAll();
    $out  = [];
    foreach ($rows as $r) $out[$r['key']] = $r['value'];
    echo json_encode(['success' => true, 'data' => $out]);
    exit;
}

// ── POST — upsert settings ────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $b = json_decode(file_get_contents('php://input'), true);
    if (!$b || !is_array($b)) {
        http_response_code(422);
        echo json_encode(['error' => 'Invalid JSON body']);
        exit;
    }

    // Allowed keys — whitelist to prevent arbitrary writes
    $allowed = [
        'store_name', 'store_phone', 'store_email', 'store_address',
        'currency_symbol', 'tax_rate_default', 'invoice_prefix',
        'receipt_footer', 'store_logo', 'timezone', 'date_format',
        'language', 'theme',
    ];

    $updated = [];
    $stmt    = $pdo->prepare("
        INSERT INTO settings (`key`, value)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE value = VALUES(value)
    ");

    foreach ($b as $key => $value) {
        if (!in_array($key, $allowed)) continue;
        $stmt->execute([$key, (string)$value]);
        $updated[] = $key;
    }

    $pdo->prepare("INSERT INTO activity_log (user_id, action, model, description) VALUES (?,?,?,?)")
        ->execute([$auth['user_id'], 'settings.updated', 'settings',
                   'Updated settings: ' . implode(', ', $updated)]);

    // If language was changed, update the session immediately
    // so the next page load reflects it without needing to re-login
    if (isset($b['language']) && in_array($b['language'], ['en', 'ar'])) {
        session_name('storeos_sess');
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['lang'] = $b['language'];
    }

    echo json_encode([
        'success' => true,
        'message' => 'Settings saved',
        'updated' => $updated,
    ]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);