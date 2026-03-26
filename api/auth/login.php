<?php
// ============================================================
//  api/auth/login.php
//  POST /api/auth/login.php
//  Body: { "email": "...", "password": "..." }
//  Returns: { "token": "...", "user": { id, name, role } }
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/jwt.php';

// ── Read JSON body ───────────────────────────────────────────
$body = json_decode(file_get_contents('php://input'), true);

$email    = trim($body['email']    ?? '');
$password = trim($body['password'] ?? '');

if (!$email || !$password) {
    http_response_code(422);
    echo json_encode(['error' => 'Email and password are required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['error' => 'Invalid email format']);
    exit;
}

// ── Look up user ─────────────────────────────────────────────
$pdo  = getDB();
$stmt = $pdo->prepare('SELECT id, name, email, password_hash, role, is_active FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid email or password']);
    exit;
}

if (!$user['is_active']) {
    http_response_code(403);
    echo json_encode(['error' => 'Account is disabled']);
    exit;
}

if (!password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid email or password']);
    exit;
}

// ── Update last_login ─────────────────────────────────────────
$pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);

// ── Sign token ────────────────────────────────────────────────
$token = jwtSign([
    'user_id' => $user['id'],
    'name'    => $user['name'],
    'email'   => $user['email'],
    'role'    => $user['role'],
]);

// ── Log activity ──────────────────────────────────────────────
$pdo->prepare(
    'INSERT INTO activity_log (user_id, action, model, description, ip_address) VALUES (?,?,?,?,?)'
)->execute([
    $user['id'],
    'auth.login',
    'users',
    'User logged in successfully',
    $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
]);

// ── Respond ───────────────────────────────────────────────────
http_response_code(200);
echo json_encode([
    'token' => $token,
    'user'  => [
        'id'    => (int)$user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ]
]);
