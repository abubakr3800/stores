<?php // pages/reports.php ?>
<div class="sec-header">
  <div><h4><?= __('analytics') ?></h4><p><?= isRTL() ? 'رؤى عبر جميع الفترات الزمنية' : 'Insights across all time periods' ?></p></div>
  <div class="d-flex gap-2">
    <button class="btn-ghost" onclick="exportReportPDF()"><i class="bi bi-download"></i> <?= __('export') ?></button>
    <select class="form-dark" id="reportPeriod" style="width:150px" onchange="initReports()">
      <option value="30"><?= __('last_30_days') ?></option>
      <option value="90"><?= __('last_90_days') ?></option>
      <option value="365"><?= __('this_year') ?></option>
    </select>
  </div>
</div>
<div class="chart-row-12 stagger">
  <div class="c-card">
    <div class="c-card-h"><span class="c-card-t"><?= __('revenue_expenses') ?></span></div>
    <div class="c-card-b"><div class="chart-h"><canvas id="revExpChart"></canvas></div></div>
  </div>
  <div class="c-card">
    <div class="c-card-h"><span class="c-card-t"><?= __('payment_methods') ?></span></div>
    <div class="c-card-b" style="display:flex;flex-direction:column;align-items:center">
      <div class="chart-h" style="height:160px;width:160px"><canvas id="paymentChart"></canvas></div>
      <div id="paymentLegend" style="width:100%;margin-top:10px"></div>
    </div>
  </div>
</div>
<div class="c-card stagger">
  <div class="c-card-h"><span class="c-card-t"><?= __('monthly_profit') ?></span></div>
  <div class="c-card-b"><div class="chart-h"><canvas id="profitChart"></canvas></div></div>
</div>
