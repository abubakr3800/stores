<?php // pages/suppliers.php ?>
<div class="sec-header">
  <div><h4><?= __('suppliers') ?></h4><p><?= isRTL() ? 'إدارة علاقات الموردين' : 'Manage vendor relationships' ?></p></div>
  <button class="btn-accent" onclick="openModal('modalAddSupplier')"><i class="bi bi-plus-lg"></i> <?= __('add_supplier') ?></button>
</div>
<div class="c-card">
  <div class="tbl-wrap">
    <table class="dtable">
      <thead><tr>
        <th><?= __('company_name') ?></th><th><?= __('contact_name') ?></th>
        <th><?= __('phone') ?></th><th><?= __('email') ?></th>
        <th><?= isRTL() ? 'المنتجات' : 'Products' ?></th><th><?= __('status') ?></th><th><?= __('actions') ?></th>
      </tr></thead>
      <tbody id="suppliersBody"><tr class="loading-row"><td colspan="7"><div class="table-spinner"></div></td></tr></tbody>
    </table>
  </div>
</div>
<div class="modal fade modal-dark" id="modalAddSupplier" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title"><i class="bi bi-building me-2" style="color:var(--bl)"></i><?= __('add_supplier') ?></h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body"><div class="row g-3">
      <div class="col-12"><label class="form-lbl"><?= __('company_name') ?> *</label><input class="form-dark" id="suCompany"></div>
      <div class="col-md-6"><label class="form-lbl"><?= __('contact_name') ?></label><input class="form-dark" id="suContact"></div>
      <div class="col-md-6"><label class="form-lbl"><?= __('phone') ?></label><input class="form-dark" id="suPhone"></div>
      <div class="col-md-6"><label class="form-lbl"><?= __('email') ?></label><input class="form-dark" id="suEmail"></div>
      <div class="col-md-6"><label class="form-lbl"><?= __('city') ?></label><input class="form-dark" id="suCity"></div>
      <div class="col-12"><label class="form-lbl"><?= __('address') ?></label><textarea class="form-dark" id="suAddress" rows="2"></textarea></div>
    </div></div>
    <div class="modal-footer">
      <button class="btn-ghost" data-bs-dismiss="modal"><?= __('cancel') ?></button>
      <button class="btn-accent" onclick="saveSupplier()"><i class="bi bi-check-lg"></i> <?= __('add_supplier') ?></button>
    </div>
  </div></div>
</div>
