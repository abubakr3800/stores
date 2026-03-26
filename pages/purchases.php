<?php // pages/purchases.php ?>
<div class="sec-header">
  <div><h4><?= __('purchases') ?></h4><p><?= isRTL() ? 'أوامر الشراء واستلام المخزون' : 'Purchase orders and stock receiving' ?></p></div>
  <button class="btn-accent" onclick="openModal('modalAddPurchase')"><i class="bi bi-plus-lg"></i> <?= __('new_po') ?></button>
</div>
<div class="c-card">
  <div class="tbl-wrap">
    <table class="dtable">
      <thead><tr>
        <th><?= __('po_number') ?></th><th><?= __('supplier') ?></th>
        <th><?= isRTL() ? 'العناصر' : 'Items' ?></th><th><?= isRTL() ? 'إجمالي التكلفة' : 'Total Cost' ?></th>
        <th><?= __('status') ?></th><th><?= __('date') ?></th><th><?= __('actions') ?></th>
      </tr></thead>
      <tbody id="purchasesBody"><tr class="loading-row"><td colspan="7"><div class="table-spinner"></div></td></tr></tbody>
    </table>
  </div>
</div>
<div class="modal fade modal-dark" id="modalAddPurchase" tabindex="-1">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title"><i class="bi bi-truck me-2" style="color:var(--bl)"></i><?= __('new_po') ?></h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body"><div class="row g-3">
      <div class="col-md-6"><label class="form-lbl"><?= __('supplier') ?> *</label><select class="form-dark" id="poSupplier"><option value=""><?= isRTL() ? 'اختر المورد...' : 'Select supplier...' ?></option></select></div>
      <div class="col-md-6"><label class="form-lbl"><?= __('expected_date') ?></label><input class="form-dark" id="poExpected" type="date"></div>
      <div class="col-12"><label class="form-lbl"><?= __('notes') ?></label><textarea class="form-dark" id="poNotes" rows="2"></textarea></div>
    </div></div>
    <div class="modal-footer">
      <button class="btn-ghost" data-bs-dismiss="modal"><?= __('cancel') ?></button>
      <button class="btn-accent" onclick="savePurchase()"><i class="bi bi-check-lg"></i> <?= isRTL() ? 'إنشاء أمر الشراء' : 'Create PO' ?></button>
    </div>
  </div></div>
</div>
