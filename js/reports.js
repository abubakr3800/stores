// @ts-nocheck
// ============================================================
//  js/reports.js
// ============================================================
'use strict';

let revExpChart = null;
let payChart    = null;
let profitChart = null;

function baseOpts() {
    return {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { backgroundColor: '#1a1e2a', borderColor: 'rgba(255,255,255,.1)', borderWidth: 1, padding: 10, cornerRadius: 8 }
        },
        scales: {
            x: { grid: { color: 'rgba(255,255,255,.04)', drawBorder: false }, ticks: { font: { size: 11 } } },
            y: { grid: { color: 'rgba(255,255,255,.04)', drawBorder: false }, ticks: { font: { size: 11 } } }
        }
    };
}

async function initReports() {
    const days = document.getElementById('reportPeriod')?.value || 30;
    try {
        const res  = await axios.get(`api/reports/monthly.php?days=${days}`);
        const data = res.data;
        renderRevExpChart(data.revenue, data.expenses);
        renderPaymentChart(data.payments);
        renderProfitChart(data.revenue);
    } catch (err) {
        toast('Failed to load report data', 'error');
    }
}

function renderRevExpChart(revenue, expenses) {
    const ctx = document.getElementById('revExpChart');
    if (!ctx) return;
    if (revExpChart) { revExpChart.destroy(); revExpChart = null; }

    const labels   = revenue.map(r => r.month);
    const revVals  = revenue.map(r => parseFloat(r.revenue));
    const expMap   = {};
    expenses.forEach(e => { expMap[e.month] = parseFloat(e.total); });
    const expVals  = labels.map(l => expMap[l] || 0);

    revExpChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Revenue', data: revVals, backgroundColor: 'rgba(0,212,170,.65)', borderRadius: 4 },
                { label: 'Expenses', data: expVals, backgroundColor: 'rgba(239,68,68,.55)', borderRadius: 4 }
            ]
        },
        options: {
            ...baseOpts(),
            plugins: {
                ...baseOpts().plugins,
                legend: { display: true, labels: { color: '#8892a4', usePointStyle: true, pointStyleWidth: 8, font: { size: 11 } } }
            }
        }
    });
}

function renderPaymentChart(payments) {
    const ctx = document.getElementById('paymentChart');
    if (!ctx) return;
    if (payChart) { payChart.destroy(); payChart = null; }

    const labels = payments.map(p => p.payment_method);
    const values = payments.map(p => parseFloat(p.total));
    const total  = values.reduce((s, v) => s + v, 0);

    payChart = new Chart(ctx, {
        type: 'doughnut',
        data: { labels, datasets: [{ data: values, backgroundColor: CHART_COLORS, borderWidth: 0, hoverOffset: 4 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1a1e2a', padding: 10, cornerRadius: 8 } } }
    });

    const leg = document.getElementById('paymentLegend');
    if (leg) leg.innerHTML = labels.map((l, i) => {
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

function renderProfitChart(revenue) {
    const ctx = document.getElementById('profitChart');
    if (!ctx) return;
    if (profitChart) { profitChart.destroy(); profitChart = null; }
    profitChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: revenue.map(r => r.month),
            datasets: [{
                data: revenue.map(r => parseFloat(r.revenue) * 0.72),
                borderColor: '#8b5cf6', borderWidth: 2.5, fill: false,
                tension: 0.4, pointRadius: 4,
                pointBackgroundColor: '#8b5cf6', pointBorderColor: '#070b12', pointBorderWidth: 2
            }]
        },
        options: baseOpts()
    });
}

function exportReportPDF() {
    const days  = document.getElementById('reportPeriod')?.value || 30;
    const today = new Date().toISOString().split('T')[0];
    const from  = new Date(Date.now() - days * 86400000).toISOString().split('T')[0];
    window.open(exportUrl('api/exports/sales_excel.php?from=' + from + '&to=' + today), '_blank');
    toast('Downloading report...', 'info');
}