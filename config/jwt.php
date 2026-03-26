<?php
// ============================================================
//  config/jwt.php
//  Lightweight JWT sign / verify — no external library needed
//  Algorithm: HS256 (HMAC-SHA256)
// ============================================================

define('JWT_SECRET',  'CHANGE_THIS_TO_A_LONG_RANDOM_STRING_MIN_32_CHARS');
define('JWT_EXPIRES', 60 * 60 * 8);   // 8 hours in seconds
define('JWT_ISSUER',  'storeos');

// ── Sign a new token ─────────────────────────────────────────
function jwtSign(array $payload): string {
    $header = base64url_encode(json_encode([
        'alg' => 'HS256',
        'typ' => 'JWT'
    ]));

    $payload['iss'] = JWT_ISSUER;
    $payload['iat'] = time();
    $payload['exp'] = time() + JWT_EXPIRES;

    $body = base64url_encode(json_encode($payload));
    $sig  = base64url_encode(hash_hmac('sha256', "$header.$body", JWT_SECRET, true));

    return "$header.$body.$sig";
}

// ── Verify and decode a token ────────────────────────────────
function jwtVerify(string $token): ?array {
    $parts = explode('.', $token);
    if (count($parts) !== 3) return null;

    [$header, $body, $sig] = $parts;

    $expected = base64url_encode(hash_hmac('sha256', "$header.$body", JWT_SECRET, true));
    if (!hash_equals($expected, $sig)) return null;

    $payload = json_decode(base64url_decode($body), true);
    if (!$payload) return null;

    if (isset($payload['exp']) && $payload['exp'] < time()) return null;

    return $payload;
}

// ── Extract token from Authorization header ──────────────────
function getBearerToken(): ?string {
    $header = $_SERVER['HTTP_AUTHORIZATION']
           ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
           ?? '';

    if (preg_match('/Bearer\s+(.+)/i', $header, $m)) {
        return trim($m[1]);
    }
    return null;
}

// ── Middleware: protect any endpoint ────────────────────────
// Call this at the top of any API file that needs auth.
// Returns the decoded payload so you can access $auth['user_id'], etc.
function requireAuth(): array {
    $token = getBearerToken();
    if (!$token) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'No token provided']);
        exit;
    }

    $payload = jwtVerify($token);
    if (!$payload) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid or expired token']);
        exit;
    }

    return $payload;
}

// ── Middleware: for export endpoints opened in a new browser tab ──
// Browser window.open() cannot send Authorization headers.
// Export files use this — token is passed as ?token=xxx in the URL.
// The token is short-lived and comes from localStorage on the client.
function requireAuthExport(): array {
    // 1. Try Authorization header first (axios calls)
    $token = getBearerToken();

    // 2. Fall back to ?token= query param (browser window.open)
    if (!$token && !empty($_GET['token'])) {
        $token = trim($_GET['token']);
    }

    if (!$token) {
        http_response_code(401);
        // Return HTML error for browser tab context
        echo '<p style="font-family:monospace;color:red;padding:20px">
                Error 401: Authentication required.<br>
                Please log in and try again.
              </p>';
        exit;
    }

    $payload = jwtVerify($token);
    if (!$payload) {
        http_response_code(401);
        echo '<p style="font-family:monospace;color:red;padding:20px">
                Error 401: Token expired or invalid.<br>
                Please log in again and retry the export.
              </p>';
        exit;
    }

    return $payload;
}

// ── Base64url helpers (RFC 4648) ─────────────────────────────
function base64url_encode(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}
function base64url_decode(string $data): string {
    return base64_decode(strtr($data, '-_', '+/'));
}