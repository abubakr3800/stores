<?php // pages/dashboard.php ?>

<div class="kpi-grid stagger">
  <div class="kpi-card ca"><div class="kpi-glow"></div>
    <div class="kpi-icon"><i class="bi bi-currency-dollar"></i></div>
    <div class="kpi-val"><span id="kpiRevenue">—</span></div>
    <div class="kpi-lbl"><?= __('monthly_revenue') ?></div>
    <div class="kpi-chg up" id="kpiRevenueChg"></div>
  </div>
  <div class="kpi-card cb"><div class="kpi-glow"></div>
    <div class="kpi-icon"><i class="bi bi-bag-check"></i></div>
    <div class="kpi-val"><span id="kpiOrders">—</span></div>
    <div class="kpi-lbl"><?= __('total_orders') ?></div>
    <div class="kpi-chg up" id="kpiOrdersChg"></div>
  </div>
  <div class="kpi-card cam"><div class="kpi-glow"></div>
    <div class="kpi-icon"><i class="bi bi-box-seam"></i></div>
    <div class="kpi-val"><span id="kpiProducts">—</span></div>
    <div class="kpi-lbl"><?= __('products_stock') ?></div>
    <div class="kpi-chg down" id="kpiProductsChg"></div>
  </div>
  <div class="kpi-card cp"><div class="kpi-glow"></div>
    <div class="kpi-icon"><i class="bi bi-people"></i></div>
    <div class="kpi-val"><span id="kpiCustomers">—</span></div>
    <div class="kpi-lbl"><?= __('active_customers') ?></div>
    <div class="kpi-chg up" id="kpiCustomersChg"></div>
  </div>
</div>

<div class="chart-row-12">
  <div class="c-card">
    <div class="c-card-h">
      <span class="c-card-t"><?= __('revenue_overview') ?></span>
      <div class="d-flex gap-2">
        <button class="btn-ghost btn-sm" onclick="switchRevChart('weekly')"><?= isRTL() ? 'أسبوع' : 'Week' ?></button>
        <button class="btn-ghost btn-sm" onclick="switchRevChart('monthly')"><?= isRTL() ? 'شهر' : 'Month' ?></button>
        <button class="btn-ghost btn-sm" onclick="switchRevChart('yearly')"><?= isRTL() ? 'سنة' : 'Year' ?></button>
      </div>
    </div>
    <div class="c-card-b"><div class="chart-h"><canvas id="revenueChart"></canvas></div></div>
  </div>
  <div class="c-card">
    <div class="c-card-h"><span class="c-card-t"><?= __('by_category') ?></span></div>
    <div class="c-card-b">
      <div class="chart-h" style="height:160px"><canvas id="categoryChart"></canvas></div>
      <div id="catLegend" style="margin-top:12px"></div>
    </div>
  </div>
</div>

<div class="chart-row-21">
  <div class="c-card">
    <div class="c-card-h">
      <span class="c-card-t"><?= __('recent_sales') ?></span>
      <a class="btn-ghost btn-sm" href="<?= BASE_URL ?>/sales"><?= __('view_all') ?></a>
    </div>
    <div class="tbl-wrap">
      <table class="dtable">
        <thead><tr>
          <th><?= __('invoice') ?></th>
          <th><?= __('customer') ?></th>
          <th><?= isRTL() ? 'العناصر' : 'Items' ?></th>
          <th><?= __('total') ?></th>
          <th><?= __('status') ?></th>
        </tr></thead>
        <tbody id="dashSalesBody">
          <tr class="loading-row"><td colspan="5"><div class="table-spinner"></div></td></tr>
        </tbody>
      </table>
    </div>
  </div>
  <div class="c-card">
    <div class="c-card-h"><span class="c-card-t"><?= __('top_products') ?></span></div>
    <div class="c-card-b" id="topProductsBody">
      <div class="empty-state"><i class="bi bi-box"></i><p><?= isRTL() ? 'جاري التحميل...' : 'Loading...' ?></p></div>
    </div>
  </div>
</div>
