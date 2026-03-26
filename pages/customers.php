<?php // pages/customers.php ?>
<div class="sec-header">
  <div><h4><?= __('customers') ?></h4><p><?= isRTL() ? 'إدارة قاعدة العملاء' : 'Manage your customer base' ?></p></div>
  <button class="btn-accent" onclick="openModal('modalAddCustomer')"><i class="bi bi-person-plus"></i> <?= __('add_customer') ?></button>
</div>
<div class="c-card">
  <div class="tbl-wrap">
    <table class="dtable">
      <thead><tr>
        <th><?= isRTL() ? 'الاسم' : 'Name' ?></th><th><?= __('phone') ?></th><th><?= __('email') ?></th>
        <th><?= isRTL() ? 'إجمالي المشتريات' : 'Total Purchases' ?></th>
        <th><?= __('balance') ?></th><th><?= __('status') ?></th><th><?= __('actions') ?></th>
      </tr></thead>
      <tbody id="customersBody"><tr class="loading-row"><td colspan="7"><div class="table-spinner"></div></td></tr></tbody>
    </table>
  </div>
</div>
<div class="modal fade modal-dark" id="modalAddCustomer" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title"><i class="bi bi-person-plus me-2" style="color:var(--acc)"></i><?= __('add_customer') ?></h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body"><div class="row g-3">
      <div class="col-12"><label class="form-lbl"><?= __('full_name') ?> *</label><input class="form-dark" id="cName"></div>
      <div class="col-md-6"><label class="form-lbl"><?= __('phone') ?></label><input class="form-dark" id="cPhone"></div>
      <div class="col-md-6"><label class="form-lbl"><?= __('email') ?></label><input class="form-dark" id="cEmail"></div>
      <div class="col-12"><label class="form-lbl"><?= __('address') ?></label><textarea class="form-dark" id="cAddress" rows="2"></textarea></div>
    </div></div>
    <div class="modal-footer">
      <button class="btn-ghost" data-bs-dismiss="modal"><?= __('cancel') ?></button>
      <button class="btn-accent" onclick="saveCustomer()"><i class="bi bi-check-lg"></i> <?= __('add_customer') ?></button>
    </div>
  </div></div>
</div>
