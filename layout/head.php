<!DOCTYPE html>
<html lang="<?= htmlLang() ?>" dir="<?= htmlDir() ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> — <?= APP_NAME ?></title>
<meta name="robots" content="noindex, nofollow">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<?php if (isRTL()): ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<?php else: ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php endif; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/css/style.css" rel="stylesheet">
<?php if (isRTL()): ?>
<style>
:root { --fn: 'Cairo', sans-serif; }
.sb-nav .nav-item { text-align: right; }
.nav-item .ni { margin-left: 8px; margin-right: 0; }
.nav-item.active::after { right: auto; left: 0; border-radius: 0 3px 3px 0; }
.sidebar::after { left: auto; right: 0; }
.kpi-chg { flex-direction: row-reverse; }
</style>
<?php endif; ?>
<script>
(function(){
    const t = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', t);
})();
</script>
</head>