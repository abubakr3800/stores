<?php // pages/expenses.php ?>
<div class="sec-header">
  <div><h4><?= __('expenses') ?></h4><p><?= isRTL() ? 'تتبع تكاليف الأعمال' : 'Track business costs' ?></p></div>
  <button class="btn-accent" onclick="openModal('modalAddExpense')"><i class="bi bi-plus-lg"></i> <?= __('add_expense') ?></button>
</div>
<div class="kpi-grid stagger mb-3" style="grid-template-columns:repeat(4,1fr)">
  <div class="kpi-card cr" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-cash-stack"></i></div><div class="kpi-val" style="font-size:18px" id="expTotal">—</div><div class="kpi-lbl"><?= __('this_month') ?></div></div>
  <div class="kpi-card cam" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-house"></i></div><div class="kpi-val" style="font-size:18px" id="expRent">—</div><div class="kpi-lbl"><?= __('rent') ?> &amp; <?= __('utilities') ?></div></div>
  <div class="kpi-card cb" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-person-badge"></i></div><div class="kpi-val" style="font-size:18px" id="expSalaries">—</div><div class="kpi-lbl"><?= __('salaries') ?></div></div>
  <div class="kpi-card cp" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-three-dots"></i></div><div class="kpi-val" style="font-size:18px" id="expOther">—</div><div class="kpi-lbl"><?= __('other') ?></div></div>
</div>
<div class="c-card">
  <div class="tbl-wrap">
    <table class="dtable">
      <thead><tr>
        <th><?= __('title') ?></th><th><?= isRTL() ? 'الفئة' : 'Category' ?></th>
        <th><?= __('amount') ?></th><th><?= __('payment') ?></th>
        <th><?= __('date') ?></th><th><?= __('actions') ?></th>
      </tr></thead>
      <tbody id="expensesBody"><tr class="loading-row"><td colspan="6"><div class="table-spinner"></div></td></tr></tbody>
    </table>
  </div>
</div>
<div class="modal fade modal-dark" id="modalAddExpense" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title"><i class="bi bi-wallet2 me-2" style="color:var(--am)"></i><?= __('add_expense') ?></h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body"><div class="row g-3">
      <div class="col-12"><label class="form-lbl"><?= __('title') ?> *</label><input class="form-dark" id="exTitle"></div>
      <div class="col-md-6"><label class="form-lbl"><?= __('amount') ?> *</label><input class="form-dark" id="exAmount" type="number" step="0.01"></div>
      <div class="col-md-6"><label class="form-lbl"><?= isRTL() ? 'الفئة' : 'Category' ?></label>
        <select class="form-dark" id="exCategory">
          <option><?= __('rent') ?></option><option><?= __('utilities') ?></option>
          <option><?= __('salaries') ?></option><option><?= __('transport') ?></option>
          <option><?= __('other') ?></option>
        </select>
      </div>
      <div class="col-md-6"><label class="form-lbl"><?= __('payment') ?></label>
        <select class="form-dark" id="exPayment">
          <option value="cash"><?= __('cash') ?></option>
          <option value="card"><?= __('card') ?></option>
          <option value="transfer"><?= __('transfer') ?></option>
        </select>
      </div>
      <div class="col-md-6"><label class="form-lbl"><?= __('date') ?></label><input class="form-dark" id="exDate" type="date"></div>
      <div class="col-12"><label class="form-lbl"><?= __('notes') ?></label><textarea class="form-dark" id="exNotes" rows="2"></textarea></div>
    </div></div>
    <div class="modal-footer">
      <button class="btn-ghost" data-bs-dismiss="modal"><?= __('cancel') ?></button>
      <button class="btn-accent" onclick="saveExpense()"><i class="bi bi-check-lg"></i> <?= __('save') ?></button>
    </div>
  </div></div>
</div>
