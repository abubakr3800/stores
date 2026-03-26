<?php
// ============================================================
//  config/session.php
// ============================================================

require_once __DIR__ . '/jwt.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name('storeos_sess');
    session_start();
}

function isAuthenticated(): bool {
    if (empty($_SESSION['token'])) return false;
    return jwtVerify($_SESSION['token']) !== null;
}

function getCurrentUser(): ?array {
    if (empty($_SESSION['token'])) return null;
    $payload = jwtVerify($_SESSION['token']);
    if (!$payload) return null;
    return [
        'id'    => $payload['user_id'] ?? 0,
        'name'  => $payload['name']    ?? 'User',
        'email' => $payload['email']   ?? '',
        'role'  => $payload['role']    ?? 'cashier',
        'token' => $_SESSION['token'],
    ];
}

// Called only from index.php for protected pages — never from login page
function requireSession(): array {
    if (!isAuthenticated()) {
        redirect('login');
    }
    return getCurrentUser();
}

function sessionLogin(string $token, array $user): void {
    session_regenerate_id(true);
    $_SESSION['token']        = $token;
    $_SESSION['user_id']      = $user['id'];
    $_SESSION['user_name']    = $user['name'];
    $_SESSION['user_role']    = $user['role'];
    $_SESSION['logged_in_at'] = time();
}

function sessionLogout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    redirect('login');
}

function getTokenForJS(): string {
    return $_SESSION['token'] ?? '';
}