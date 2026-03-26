// ============================================================
//  js/dashboard.js
//  Dashboard KPIs, charts, recent sales, top products
//  All data fetched from api/reports/dashboard.php
// ============================================================

'use strict';

let revChart = null;
let catChart = null;

function baseChartOpts() {
    return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1a1e2a',
                borderColor: 'rgba(255,255,255,0.1)',
                borderWidth: 1,
                padding: 10,
                cornerRadius: 8,
            }
        },
        scales: {
            x: { grid: { color: 'rgba(255,255,255,0.04)', drawBorder: false }, ticks: { font: { size: 11 } } },
            y: { grid: { color: 'rgba(255,255,255,0.04)', drawBorder: false }, ticks: { font: { size: 11 } } }
        }
    };
}

// ── Main init called by showPage('dashboard') ────────────────
async function initDashboard() {
    try {
        const res = await axios.get('api/reports/dashboard.php');

        // Guard: make sure we got valid JSON with expected shape
        if (!res.data || typeof res.data !== 'object') {
            throw new Error('Invalid response from dashboard API');
        }

        const data = res.data;

        // Each render is wrapped so one failure doesn't block the rest
        if (data.kpi)            renderKPIs(data.kpi);
        if (data.monthly_revenue) renderRevenueChart(data.monthly_revenue);
        if (data.categories)     renderCategoryChart(data.categories);
        if (data.recent_sales)   renderRecentSales(data.recent_sales);
        if (data.top_products)   renderTopProducts(data.top_products);

        // Low stock badge
        const badge    = document.getElementById('lowStockBadge');
        const notifDot = document.getElementById('notifDot');
        if (badge && data.kpi?.low_stock > 0) {
            badge.textContent    = data.kpi.low_stock;
            badge.style.display  = '';
            if (notifDot) notifDot.style.display = '';
        }

    } catch (err) {
        console.error('Dashboard load error:', err);
        // Show what actually went wrong
        const msg = err.response?.data?.error || err.message || 'Failed to load dashboard';
        toast(msg, 'error');
    }
}

// ── KPI Cards ────────────────────────────────────────────────
function renderKPIs(kpi) {
    if (!kpi) return;

    const revenue   = document.getElementById('kpiRevenue');
    const orders    = document.getElementById('kpiOrders');
    const products  = document.getElementById('kpiProducts');
    const customers = document.getElementById('kpiCustomers');

    if (revenue)   animateCounter(revenue,   kpi.revenue   || 0, true);
    if (orders)    animateCounter(orders,     kpi.orders    || 0, false);
    if (products)  animateCounter(products,   kpi.products  || 0, false);
    if (customers) animateCounter(customers,  kpi.customers || 0, false);

    const chgP = document.getElementById('kpiProductsChg');
    if (chgP && (kpi.low_stock || 0) > 0) {
        chgP.innerHTML = `<i class="bi bi-arrow-down-right"></i> ${kpi.low_stock} items low stock`;
        chgP.className = 'kpi-chg down';
    }
}

function animateCounter(el, target, isCurrency) {
    const duration = 1100;
    const start    = performance.now();
    (function step(now) {
        const p = Math.min((now - start) / duration, 1);
        const e = 1 - Math.pow(1 - p, 3);
        const val = e * target;
        if (isCurrency) {
            el.textContent = val >= 1000 ? '$' + (val / 1000).toFixed(1) + 'k' : '$' + val.toFixed(0);
        } else {
            el.textContent = Math.floor(val).toLocaleString();
        }
        if (p < 1) requestAnimationFrame(step);
    })(performance.now());
}

// ── Revenue Line Chart ───────────────────────────────────────
function renderRevenueChart(monthlyData) {
    const ctx = document.getElementById('revenueChart');
    if (!ctx) return;

    const labels = monthlyData.map(r => r.month);
    const values = monthlyData.map(r => parseFloat(r.revenue));

    if (revChart) { revChart.destroy(); revChart = null; }

    const grad = ctx.getContext('2d').createLinearGradient(0, 0, 0, 200);
    grad.addColorStop(0, 'rgba(0,212,170,0.22)');
    grad.addColorStop(1, 'rgba(0,212,170,0)');

    revChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                data: values,
                borderColor: '#00d4aa',
                borderWidth: 2.5,
                backgroundColor: grad,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#00d4aa',
                pointBorderColor: '#070b12',
                pointBorderWidth: 2,
            }]
        },
        options: { ...baseChartOpts(), interaction: { intersect: false, mode: 'index' } }
    });
}

// ── Switch revenue chart period ──────────────────────────────
async function switchRevChart(period) {
    try {
        const days = { weekly: 7, monthly: 30, yearly: 365 };
        const res  = await axios.get(`api/reports/monthly.php?days=${days[period] || 30}`);
        const data = res.data.revenue || [];
        if (revChart) {
            revChart.data.labels             = data.map(r => r.month);
            revChart.data.datasets[0].data   = data.map(r => parseFloat(r.revenue));
            revChart.update('active');
        }
    } catch (err) {
        toast('Failed to load chart data', 'error');
    }
}

// ── Category Donut Chart ─────────────────────────────────────
function renderCategoryChart(categories) {
    const ctx = document.getElementById('categoryChart');
    if (!ctx) return;

    const labels = categories.length ? categories.map(c => c.name || 'Uncategorised') : ['No data'];
    const values = categories.length ? categories.map(c => parseFloat(c.total)) : [1];

    if (catChart) { catChart.destroy(); catChart = null; }

    catChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{ data: values, backgroundColor: CHART_COLORS, borderWidth: 0, hoverOffset: 4 }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: '#1a1e2a', padding: 10, cornerRadius: 8 }
            }
        }
    });

    const total = values.reduce((s, v) => s + v, 0);
    document.getElementById('catLegend').innerHTML = labels.map((l, i) => {
        const pct = total > 0 ? Math.round(values[i] / total * 100) : 0;
        return `<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;font-size:11.5px">
            <div style="display:flex;align-items:center;gap:6px">
                <span style="width:8px;height:8px;border-radius:50%;background:${CHART_COLORS[i]};display:inline-block"></span>
                <span style="color:var(--t2)">${l}</span>
            </div>
            <span class="mono" style="font-weight:700">${pct}%</span>
        </div>`;
    }).join('');
}

// ── Recent Sales Table ───────────────────────────────────────
function renderRecentSales(sales) {
    const el = document.getElementById('dashSalesBody');
    if (!el) return;
    if (!sales || !sales.length) {
        el.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:30px;color:var(--t3)">No sales yet</td></tr>';
        return;
    }
    el.innerHTML = sales.map(s => `
        <tr>
            <td><span class="mono" style="font-size:11.5px;color:var(--acc)">${s.invoice_number}</span></td>
            <td>${s.customer_name}</td>
            <td class="td-m">${s.item_count}</td>
            <td><b class="mono">$${parseFloat(s.total).toFixed(2)}</b></td>
            <td>${statusPill(s.status)}</td>
        </tr>`).join('');
}

// ── Top Products ─────────────────────────────────────────────
function renderTopProducts(products) {
    const el = document.getElementById('topProductsBody');
    if (!el) return;
    if (!products || !products.length) {
        el.innerHTML = '<div class="empty-state"><i class="bi bi-box"></i><p>No sales data yet</p></div>';
        return;
    }
    const max = parseFloat(products[0].revenue) || 1;
    el.innerHTML = products.map(p => {
        const pct = Math.round(parseFloat(p.revenue) / max * 100);
        return `<div style="margin-bottom:13px">
            <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                <span>📦 ${p.name}</span>
                <span class="mono" style="color:var(--acc);font-weight:700">$${Math.round(p.revenue).toLocaleString()}</span>
            </div>
            <div class="stock-bar"><div class="stock-fill" style="width:${pct}%;background:var(--acc)"></div></div>
        </div>`;
    }).join('');
}

// ── Init on DOMContentLoaded ─────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    initDashboard();
});