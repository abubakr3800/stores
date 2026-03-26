<?php // pages/sales.php ?>
<div class="sec-header">
  <div><h4><?= __('sales') ?></h4><p><?= isRTL() ? 'جميع الفواتير والمعاملات' : 'All invoices and transactions' ?></p></div>
  <div class="d-flex gap-2">
    <button class="btn-ghost" onclick="exportSalesExcel()"><i class="bi bi-file-earmark-excel"></i> Excel</button>
    <button class="btn-ghost" onclick="exportSalesPDF()"><i class="bi bi-filetype-pdf"></i> PDF</button>
    <a class="btn-accent" href="<?= BASE_URL ?>/pos"><i class="bi bi-plus-lg"></i> <?= isRTL() ? 'بيع جديد' : 'New Sale' ?></a>
  </div>
</div>
<div class="kpi-grid stagger mb-3" style="grid-template-columns:repeat(4,1fr)">
  <div class="kpi-card ca" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-calendar-day"></i></div><div class="kpi-val" style="font-size:18px" id="salesToday">—</div><div class="kpi-lbl"><?= __('today') ?></div></div>
  <div class="kpi-card cb" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-calendar-week"></i></div><div class="kpi-val" style="font-size:18px" id="salesWeek">—</div><div class="kpi-lbl"><?= __('this_week') ?></div></div>
  <div class="kpi-card cam" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-calendar-month"></i></div><div class="kpi-val" style="font-size:18px" id="salesMonth">—</div><div class="kpi-lbl"><?= __('this_month') ?></div></div>
  <div class="kpi-card cp" style="padding:14px"><div class="kpi-glow"></div><div class="kpi-icon" style="width:30px;height:30px;font-size:14px;margin-bottom:8px"><i class="bi bi-receipt"></i></div><div class="kpi-val" style="font-size:18px" id="salesCount">—</div><div class="kpi-lbl"><?= __('invoices') ?></div></div>
</div>
<div class="c-card">
  <div class="c-card-h">
    <span class="c-card-t"><?= __('all_invoices') ?></span>
    <div class="d-flex gap-2">
      <input type="date" class="form-dark" style="width:auto" id="salesFrom">
      <input type="date" class="form-dark" style="width:auto" id="salesTo">
      <select class="form-dark" style="width:auto" id="salesStatus" onchange="loadSales()">
        <option value=""><?= __('all_status') ?></option>
        <option value="completed"><?= __('completed') ?></option>
        <option value="refunded"><?= __('refunded') ?></option>
        <option value="void"><?= __('void') ?></option>
      </select>
      <button class="btn-ghost btn-sm" onclick="loadSales()"><i class="bi bi-search"></i></button>
    </div>
  </div>
  <div class="tbl-wrap">
    <table class="dtable">
      <thead><tr>
        <th><?= __('invoice_number') ?></th><th><?= __('date') ?></th><th><?= __('customer') ?></th>
        <th><?= isRTL() ? 'العناصر' : 'Items' ?></th><th><?= __('subtotal') ?></th>
        <th><?= __('tax') ?></th><th><?= __('total') ?></th>
        <th><?= __('payment') ?></th><th><?= __('status') ?></th><th><?= __('actions') ?></th>
      </tr></thead>
      <tbody id="salesTableBody"><tr class="loading-row"><td colspan="10"><div class="table-spinner"></div></td></tr></tbody>
    </table>
  </div>
</div>
