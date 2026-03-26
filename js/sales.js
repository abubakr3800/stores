// @ts-nocheck
// ============================================================
//  js/sales.js
// ============================================================
'use strict';

async function loadSales() {
    const from   = document.getElementById('salesFrom')?.value || '';
    const to     = document.getElementById('salesTo')?.value   || '';
    const status = document.getElementById('salesStatus')?.value || '';
    const params = new URLSearchParams();
    if (from)   params.set('from',   from);
    if (to)     params.set('to',     to);
    if (status) params.set('status', status);

    const tbody = document.getElementById('salesTableBody');
    if (tbody) tbody.innerHTML = '<tr class="loading-row"><td colspan="10"><div class="table-spinner"></div>Loading...</td></tr>';

    try {
        const res     = await axios.get('api/sales/index.php?' + params.toString());
        const { data, summary } = res.data;

        const fmt = n => '$' + parseFloat(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const s   = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
        s('salesToday', fmt(summary.today));
        s('salesWeek',  fmt(summary.week));
        s('salesMonth', fmt(summary.month));
        s('salesCount', summary.count.toLocaleString());

        const payIco = { cash: '💵', card: '💳', transfer: '🏦', credit: '📋', mixed: '🔀' };
        if (!tbody) return;

        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="10" style="text-align:center;padding:30px;color:var(--t3)">No sales found</td></tr>';
            return;
        }

        tbody.innerHTML = data.map(s => `
            <tr>
                <td><span class="mono" style="font-size:11.5px;color:var(--acc)">${s.invoice_number}</span></td>
                <td class="td-m">${s.sale_date?.split(' ')[0] || ''}</td>
                <td>${s.customer_name}</td>
                <td class="td-m">${s.item_count}</td>
                <td class="mono">$${parseFloat(s.subtotal).toFixed(2)}</td>
                <td class="td-m mono">$${parseFloat(s.tax_amount).toFixed(2)}</td>
                <td><b class="mono">$${parseFloat(s.total).toFixed(2)}</b></td>
                <td class="td-m">${payIco[s.payment_method] || ''} ${s.payment_method}</td>
                <td>${statusPill(s.status)}</td>
                <td>
                    <button class="btn-ghost btn-sm" onclick="printInvoice(${s.id})" title="Print receipt"><i class="bi bi-printer"></i></button>
                    <button class="btn-ghost btn-sm" onclick="downloadInvoice(${s.id})" title="Download PDF"><i class="bi bi-filetype-pdf"></i></button>
                </td>
            </tr>`).join('');
    } catch (err) {
        toast('Failed to load sales', 'error');
        if (tbody) tbody.innerHTML = '<tr><td colspan="10" style="text-align:center;padding:30px;color:var(--rd)">Error loading data</td></tr>';
    }
}

function printInvoice(id) {
    window.open(exportUrl('api/exports/receipt_print.php?id=' + id + '&size=80mm&auto=1'), '_blank');
}

function downloadInvoice(id) {
    window.open(exportUrl('api/exports/invoice_pdf.php?id=' + id + '&size=A4'), '_blank');
}

function exportSalesExcel() {
    // Only pass dates if user actually selected them
    const from = document.getElementById('salesFrom')?.value;
    const to   = document.getElementById('salesTo')?.value;

    let url = 'api/exports/sales_excel.php';
    const qp = new URLSearchParams();
    if (from) qp.set('from', from);
    if (to)   qp.set('to',   to);
    const qs = qp.toString();
    if (qs) url += '?' + qs;

    window.open(exportUrl(url), '_blank');
}

function exportSalesPDF() {
    const from = document.getElementById('salesFrom')?.value;
    const to   = document.getElementById('salesTo')?.value;
    let url = 'api/exports/sales_pdf.php';
    const qp = new URLSearchParams();
    if (from) qp.set('from', from);
    if (to)   qp.set('to',   to);
    const qs = qp.toString();
    if (qs) url += '?' + qs;
    window.open(exportUrl(url), '_blank');
}