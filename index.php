<?php
// ============================================================
//  index.php — Main Router
//  php -S localhost:5000   (no router.php needed)
//  Also works with Apache + .htaccess
// ============================================================

// ── Serve static files directly (built-in server fallback) ───
// When php -S is used without router.php, missing files fall
// through to index.php. We must serve real files ourselves.
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$localFile   = __DIR__ . $requestPath;

if ($requestPath !== '/' && file_exists($localFile) && !is_dir($localFile) && !str_ends_with($requestPath, '.php')) {
    // Let PHP serve the file with correct MIME type
    $ext  = strtolower(pathinfo($localFile, PATHINFO_EXTENSION));
    $mime = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
        'ttf'  => 'font/ttf',
        'json' => 'application/json',
    ][$ext] ?? 'application/octet-stream';
    header('Content-Type: ' . $mime);
    readfile($localFile);
    exit;
}

// ── Block /config direct access ───────────────────────────────
if (str_starts_with($requestPath, '/config')) {
    http_response_code(403);
    exit('Forbidden');
}

// ── Pass through direct .php file requests ────────────────────
// e.g. /test_seeder.php, /reset_password.php
// These are real files that should execute directly, not be routed
$phpFile = __DIR__ . $requestPath;
if (str_ends_with($requestPath, '.php') && file_exists($phpFile) && basename($phpFile) !== 'index.php') {
    require $phpFile;
    exit;
}

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/session.php';

// ── Load language from session (set by settings page) ─────────
// Falls back to DB value, then defaults to 'en'
if (!isset($_SESSION['lang'])) {
    // Try to read from DB without requiring auth
    try {
        $__pdo = getDB();
        $__langRow = $__pdo->prepare("SELECT value FROM settings WHERE `key`='language' LIMIT 1");
        $__langRow->execute();
        $__lang = $__langRow->fetchColumn();
        $_SESSION['lang'] = in_array($__lang, ['en','ar']) ? $__lang : 'en';
    } catch (Exception $e) {
        $_SESSION['lang'] = 'en';
    }
}
require_once __DIR__ . '/config/lang.php';

// ── Parse page from URL path ──────────────────────────────────
// Handles both:
//   Built-in server: /purchases → page=purchases
//   Apache htaccess: ?page=purchases already set
if (empty($_GET['page'])) {
    $path         = trim($requestPath, '/');
    $segments     = explode('/', $path);
    $_GET['page'] = $segments[0] ?? '';
}

$page = resolvePage();

// ── Logout ────────────────────────────────────────────────────
if ($page === 'logout') {
    sessionLogout(); // destroys session, redirects to /login
}

// ── Login page (no auth required) ────────────────────────────
if ($page === 'login') {
    if (isAuthenticated()) {
        redirect('dashboard');
    }
    require_once __DIR__ . '/pages/login.php';
    exit;
}

// ── All other pages require auth ──────────────────────────────
$currentUser = requireSession();

$meta         = getPageMeta($page);
$pageTitle    = $meta[0] ?? 'Dashboard';
$pageSubtitle = $meta[1] ?? '';
$pageJS       = $meta[2] ?? null;

$pageFile = __DIR__ . '/pages/' . $page . '.php';
if (!file_exists($pageFile)) {
    $pageFile     = __DIR__ . '/pages/dashboard.php';
    $page         = 'dashboard';
    $pageTitle    = 'Dashboard';
    $pageSubtitle = '';
    $pageJS       = 'dashboard.js';
}

require_once __DIR__ . '/layout/head.php';
?>
<body>
<div class="app">
<?php require_once __DIR__ . '/layout/sidebar.php'; ?>
<div class="main">
<?php require_once __DIR__ . '/layout/topbar.php'; ?>
  <div class="content" id="contentArea">
<?php require_once $pageFile; ?>
  </div>
</div>
</div>
<?php require_once __DIR__ . '/layout/footer.php'; ?>
</body>
</html>