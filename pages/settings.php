<?php // pages/settings.php ?>
<div class="sec-header">
  <div><h4><?= __('settings') ?></h4><p><?= isRTL() ? 'تكوين النظام' : 'System configuration' ?></p></div>
</div>
<div class="row g-4">
  <div class="col-md-6">
    <div class="c-card">
      <div class="c-card-h"><span class="c-card-t"><?= __('store_info') ?></span></div>
      <div class="c-card-b">
        <div class="mb-3"><label class="form-lbl"><?= __('store_name') ?></label><input class="form-dark" id="setStoreName"></div>
        <div class="mb-3"><label class="form-lbl"><?= __('store_phone') ?></label><input class="form-dark" id="setStorePhone"></div>
        <div class="mb-3"><label class="form-lbl"><?= __('store_email') ?></label><input class="form-dark" id="setStoreEmail"></div>
        <div class="mb-3"><label class="form-lbl"><?= __('store_address') ?></label><textarea class="form-dark" id="setStoreAddress" rows="2"></textarea></div>
        <button class="btn-accent" onclick="saveSettings()"><i class="bi bi-check-lg"></i> <?= __('save_changes') ?></button>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="c-card">
      <div class="c-card-h"><span class="c-card-t"><?= isRTL() ? 'الفاتورة والضريبة' : 'Invoice &amp; Tax' ?></span></div>
      <div class="c-card-b">
        <div class="mb-3"><label class="form-lbl"><?= __('currency') ?></label><input class="form-dark" id="setCurrency" placeholder="$"></div>
        <div class="mb-3"><label class="form-lbl"><?= __('tax_rate') ?> (%)</label><input class="form-dark" id="setTax" type="number" min="0" max="100" step="0.1"></div>
        <div class="mb-3"><label class="form-lbl"><?= __('invoice_prefix') ?></label><input class="form-dark" id="setInvPrefix" placeholder="INV-"></div>
        <div class="mb-3"><label class="form-lbl"><?= __('receipt_footer') ?></label><input class="form-dark" id="setFooter"></div>
        <button class="btn-accent" onclick="saveSettings()"><i class="bi bi-check-lg"></i> <?= __('save_changes') ?></button>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="c-card">
      <div class="c-card-h"><span class="c-card-t"><?= isRTL() ? 'المظهر واللغة' : 'Appearance &amp; Language' ?></span></div>
      <div class="c-card-b">
        <div class="mb-3">
          <label class="form-lbl"><?= __('theme') ?></label>
          <button class="btn-ghost w-100" onclick="toggleTheme()">
            <i class="bi bi-circle-half"></i> <span id="settingsThemeTxt"><?= isRTL() ? 'تبديل المظهر' : 'Switch Theme' ?></span>
          </button>
        </div>
        <div class="mb-3">
          <label class="form-lbl"><?= isRTL() ? 'اللغة' : 'Language' ?></label>
          <div class="d-flex gap-2">
            <button class="btn-ghost w-100 <?= LANG==='en' ? 'btn-accent' : '' ?>" onclick="switchLanguage('en')">🇬🇧 English</button>
            <button class="btn-ghost w-100 <?= LANG==='ar' ? 'btn-accent' : '' ?>" onclick="switchLanguage('ar')">🇸🇦 العربية</button>
          </div>
          <div style="font-size:11px;color:var(--t3);margin-top:6px">
            <?= isRTL() ? 'تغيير اللغة يعيد تحميل الصفحة تلقائياً.' : 'Changing language reloads the page automatically.' ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="c-card">
      <div class="c-card-h"><span class="c-card-t"><?= isRTL() ? 'الحساب' : 'Account' ?></span></div>
      <div class="c-card-b">
        <div class="mb-3">
          <label class="form-lbl"><?= isRTL() ? 'مسجل الدخول بوصفك' : 'Logged in as' ?></label>
          <div style="display:flex;align-items:center;gap:10px;margin-top:6px;background:var(--elev);padding:12px;border-radius:var(--rs)">
            <div class="avatar"><?= strtoupper(substr($currentUser['name'] ?? 'A', 0, 1)) ?></div>
            <div>
              <div style="font-weight:600;font-size:13px"><?= htmlspecialchars($currentUser['name'] ?? '') ?></div>
              <div style="font-size:11px;color:var(--t3)"><?= htmlspecialchars($currentUser['email'] ?? '') ?> · <?= ucfirst($currentUser['role'] ?? '') ?></div>
            </div>
          </div>
        </div>
        <a class="btn-ghost" href="<?= BASE_URL ?>/logout" style="color:var(--rd);border-color:var(--rd-d)" onclick="return confirm('<?= isRTL() ? 'تسجيل الخروج؟' : 'Log out?' ?>')">
          <i class="bi bi-box-arrow-right"></i> <?= __('logout') ?>
        </a>
      </div>
    </div>
  </div>
</div>
