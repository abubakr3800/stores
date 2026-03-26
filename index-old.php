<?php
// ============================================================
//  index.php — Main Router
// ============================================================

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/session.php';

$page = resolvePage();

// ── Logout ────────────────────────────────────────────────────
if ($page === 'logout') {
    sessionLogout(); // destroys session + redirects to login
}

// ── Login page ────────────────────────────────────────────────
if ($page === 'login') {
    if (isAuthenticated()) {
        redirect('dashboard');
    }
    require_once __DIR__ . '/pages/login.php';
    exit;
}

// ── Protected pages ───────────────────────────────────────────
$currentUser = requireSession(); // redirects to login if not authed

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

// ── Render ────────────────────────────────────────────────────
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
