<?php
// ============================================================
//  config/app.php
// ============================================================

define('APP_NAME',    'StoreOS');
define('APP_VERSION', '2.0');

// ── BASE_URL: empty for built-in server at root ───────────────
// If running in a subfolder on Apache e.g. /storeos, set to '/storeos'
// For php -S localhost:5000, always leave as ''
define('BASE_URL', '');

// ── Redirect helper ───────────────────────────────────────────
function redirect(string $page): void {
    $page = ltrim($page, '/');
    header('Location: ' . BASE_URL . '/' . $page);
    http_response_code(302);
    exit;
}

// ── Valid routes ──────────────────────────────────────────────
const ROUTES = [
    'login'     => ['Login',        '',                        null,           false],
    'logout'    => ['Logout',       '',                        null,           false],
    'dashboard' => ['Dashboard',    'Welcome back',            'dashboard.js', true],
    'inventory' => ['Inventory',    'Manage products',         'products.js',  true],
    'pos'       => ['Point of Sale','Create new orders',       'products.js',  true],
    'sales'     => ['Sales',        'Invoices & transactions', 'sales.js',     true],
    'purchases' => ['Purchases',    'Purchase orders',         'purchases.js', true],
    'customers' => ['Customers',    'Manage customer base',    'customers.js', true],
    'expenses'  => ['Expenses',     'Track business costs',    'expenses.js',  true],
    'reports'   => ['Reports',      'Analytics & insights',    'reports.js',   true],
    'suppliers' => ['Suppliers',    'Vendor management',       'suppliers.js', true],
    'settings'  => ['Settings',     'System configuration',   'settings.js',  true],
];

// ── Sidebar nav ───────────────────────────────────────────────
const NAV = [
    'Overview' => [
        ['dashboard', 'bi-grid-1x2',      'Dashboard',     null],
    ],
    'Store' => [
        ['pos',       'bi-bag-plus',       'Point of Sale', 'POS'],
        ['inventory', 'bi-box-seam',       'Inventory',     null],
        ['sales',     'bi-receipt',        'Sales',         null],
        ['purchases', 'bi-truck',          'Purchases',     null],
        ['customers', 'bi-people',         'Customers',     null],
    ],
    'Finance' => [
        ['expenses',  'bi-wallet2',        'Expenses',      null],
        ['reports',   'bi-bar-chart-line', 'Reports',       null],
    ],
    'System' => [
        ['suppliers', 'bi-building',       'Suppliers',     null],
        ['settings',  'bi-gear',           'Settings',      null],
    ],
];

// ── Resolve page ──────────────────────────────────────────────
function resolvePage(): string {
    $page = trim($_GET['page'] ?? '');
    $page = strtolower(preg_replace('/[^a-z0-9_-]/', '', $page));
    if ($page === '') return 'dashboard';
    if (!array_key_exists($page, ROUTES)) return 'dashboard';
    return $page;
}

function getPageMeta(string $page): array {
    $meta = ROUTES[$page] ?? ['Dashboard', '', 'dashboard.js', true];
    // Translate title if lang.php is loaded
    if (function_exists('__')) {
        $meta[0] = __(strtolower($meta[0]), $meta[0]);
    }
    return $meta;
}
