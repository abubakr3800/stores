<?php
$userInitial = strtoupper(substr($currentUser['name'] ?? 'A', 0, 1));
$base = BASE_URL;
?>
<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <div class="sb-logo"><i class="bi bi-lightning-charge-fill"></i></div>
    <div>
      <div class="sb-title"><?= APP_NAME ?></div>
      <div class="sb-sub">v<?= APP_VERSION ?> · <?= isRTL() ? 'مخزون' : 'inventory' ?></div>
    </div>
  </div>
  <div class="sb-nav">
    <?php
    // Arabic section labels
    $sectionLabels = [
        'Overview' => isRTL() ? 'نظرة عامة' : 'Overview',
        'Store'    => isRTL() ? 'المتجر'    : 'Store',
        'Finance'  => isRTL() ? 'المالية'   : 'Finance',
        'System'   => isRTL() ? 'النظام'    : 'System',
    ];
    foreach (NAV as $sectionLabel => $items):
    ?>
    <span class="sb-sec-lbl"><?= $sectionLabels[$sectionLabel] ?? $sectionLabel ?></span>
    <?php foreach ($items as [$slug, $icon, $label, $badge]): ?>
    <?php $isActive = ($page === $slug); ?>
    <a class="nav-item<?= $isActive ? ' active' : '' ?>" href="<?= $base ?>/<?= $slug ?>">
      <i class="ni bi <?= $icon ?>"></i>
      <?= __($slug, $label) ?>
      <?php if ($badge): ?><span class="nav-badge g"><?= htmlspecialchars($badge) ?></span><?php endif; ?>
    </a>
    <?php endforeach; ?>
    <?php endforeach; ?>
    <a class="nav-item" href="<?= $base ?>/inventory" style="color:var(--rd)">
      <i class="ni bi bi-exclamation-triangle"></i>
      <?= __('low_stock') ?>
      <span class="nav-badge" id="lowStockBadge" style="display:none">0</span>
    </a>
    <a class="nav-item" href="<?= $base ?>/logout" style="color:var(--rd);margin-top:4px" onclick="return confirm('<?= isRTL() ? 'تسجيل الخروج؟' : 'Log out?' ?>')">
      <i class="ni bi bi-box-arrow-right"></i>
      <?= __('logout') ?>
    </a>
    <div style="height:8px"></div>
  </div>
  <div class="sb-footer">
    <a class="user-card" href="<?= $base ?>/settings" style="text-decoration:none">
      <div class="avatar"><?= $userInitial ?></div>
      <div>
        <div class="u-name"><?= htmlspecialchars($currentUser['name'] ?? 'User') ?></div>
        <div class="u-role"><?= htmlspecialchars(ucfirst($currentUser['role'] ?? 'admin')) ?></div>
      </div>
      <i class="bi bi-chevron-right ms-auto" style="color:var(--t3);font-size:11px"></i>
    </a>
  </div>
</aside>
