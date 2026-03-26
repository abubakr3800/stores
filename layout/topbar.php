<?php // layout/topbar.php ?>
<header class="topbar">
  <button class="tb-btn d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('mob-open')">
    <i class="bi bi-list"></i>
  </button>
  <div>
    <p class="pg-title"><?= htmlspecialchars($pageTitle) ?></p>
    <p class="pg-sub">
      <?php if ($pageSubtitle): ?>
        <?= htmlspecialchars($pageSubtitle) ?>
      <?php else: ?>
        <?= isRTL() ? 'مرحباً بعودتك، ' : 'Welcome back, ' ?><?= htmlspecialchars($currentUser['name'] ?? 'Administrator') ?>
      <?php endif; ?>
    </p>
  </div>
  <div class="tb-right">
    <div class="search-wrap">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="<?= isRTL() ? 'بحث...' : 'Search anything...' ?>" id="globalSearch">
    </div>
    <div class="tb-btn" title="<?= isRTL() ? 'الإشعارات' : 'Notifications' ?>">
      <i class="bi bi-bell"></i>
      <span class="notif-dot" id="notifDot" style="display:none"></span>
    </div>
    <div class="tb-btn" onclick="toast('<?= isRTL() ? 'استخدم أزرار التصدير داخل كل صفحة' : 'Use export buttons inside each page' ?>','info')">
      <i class="bi bi-download"></i>
    </div>
    <button class="theme-btn" onclick="toggleTheme()">
      <i class="bi bi-moon-stars-fill" id="themeIco"></i>
      <span id="themeTxt"><?= isRTL() ? 'داكن' : 'Dark' ?></span>
    </button>
  </div>
</header>
