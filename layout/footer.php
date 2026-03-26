<?php // layout/footer.php ?>

<div id="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<script>
window.__AUTH_TOKEN__   = <?= json_encode(getTokenForJS()) ?>;
window.__CURRENT_USER__ = <?= json_encode([
    'id'    => $currentUser['id']    ?? 0,
    'name'  => $currentUser['name']  ?? '',
    'email' => $currentUser['email'] ?? '',
    'role'  => $currentUser['role']  ?? '',
]) ?>;
window.__CURRENT_PAGE__ = <?= json_encode($page) ?>;
window.__BASE_URL__     = <?= json_encode(BASE_URL) ?>;
</script>

<script src="<?= BASE_URL ?>/js/app.js"></script>

<?php if ($pageJS): ?>
<script src="<?= BASE_URL ?>/js/<?= htmlspecialchars($pageJS) ?>"></script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const theme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', theme);
    if (typeof applyThemeUI === 'function') applyThemeUI(theme);

    <?php if ($page === 'dashboard'): ?>
    if (typeof initDashboard  === 'function') initDashboard();
    <?php elseif ($page === 'inventory'): ?>
    if (typeof loadProducts   === 'function') loadProducts();
    if (typeof loadMeta       === 'function') loadMeta();
    <?php elseif ($page === 'pos'): ?>
    if (typeof loadProducts   === 'function') loadProducts().then(() => { if (typeof renderPosGrid === 'function') renderPosGrid(); });
    if (typeof loadMeta       === 'function') loadMeta();
    if (typeof loadPosCustomers === 'function') loadPosCustomers();
    <?php elseif ($page === 'sales'): ?>
    if (typeof loadSales      === 'function') loadSales();
    <?php elseif ($page === 'purchases'): ?>
    if (typeof loadPurchases  === 'function') loadPurchases();
    if (typeof loadMeta       === 'function') loadMeta();
    <?php elseif ($page === 'customers'): ?>
    if (typeof loadCustomers  === 'function') loadCustomers();
    <?php elseif ($page === 'expenses'): ?>
    if (typeof loadExpenses   === 'function') loadExpenses();
    <?php elseif ($page === 'reports'): ?>
    if (typeof initReports    === 'function') setTimeout(initReports, 80);
    <?php elseif ($page === 'suppliers'): ?>
    if (typeof loadSuppliers  === 'function') loadSuppliers();
    <?php elseif ($page === 'settings'): ?>
    if (typeof loadSettings   === 'function') loadSettings();
    <?php endif; ?>
});
</script>
