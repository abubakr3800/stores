// ============================================================
//  js/customers.js
// ============================================================
'use strict';

let allCustomersData = [];

async function loadCustomers() {
    const tbody = document.getElementById('customersBody');
    if (tbody) tbody.innerHTML = '<tr class="loading-row"><td colspan="7"><div class="table-spinner"></div>Loading...</td></tr>';

    try {
        const res  = await axios.get('api/customers/index.php');
        allCustomersData = res.data.data || [];

        if (!tbody) return;
        if (!allCustomersData.length) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:30px;color:var(--t3)">No customers yet</td></tr>';
            return;
        }

        tbody.innerHTML = allCustomersData.map(c => {
            const active = parseInt(c.is_active, 10) === 1;
            const rowStyle = active ? '' : 'opacity:0.55';
            const bal = parseFloat(c.credit_balance || 0);
            const balColor = bal > 0 ? 'var(--am)' : bal < 0 ? 'var(--rd)' : 'var(--t3)';
            const safeName = c.name.replace(/\\/g,'\\\\').replace(/'/g,"\\'");
            return `<tr style="${rowStyle}">
                <td><b>${c.name}</b></td>
                <td class="td-m mono">${c.phone || '—'}</td>
                <td class="td-m">${c.email || '—'}</td>
                <td class="mono">${c.total_purchases || 0}</td>
                <td><span class="mono" style="color:${balColor}">$${Math.abs(bal).toFixed(2)}</span></td>
                <td>${active
                    ? '<span class="pill pill-s">Active</span>'
                    : '<span class="pill pill-m">Inactive</span>'}</td>
                <td style="display:flex;gap:4px">
                    <button class="btn-ghost btn-sm" onclick="editCustomer(${c.id})" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn-ghost btn-sm" onclick="viewCustomerHistory(${c.id},'${safeName}')" title="View history">
                        <i class="bi bi-clock-history"></i>
                    </button>
                    <button class="btn-ghost btn-sm"
                        style="color:${active ? 'var(--rd)' : 'var(--acc)'};border-color:${active ? 'var(--rd-d)' : 'var(--acc-d)'}"
                        onclick="toggleCustomer(${c.id},${c.is_active})"
                        title="${active ? 'Deactivate' : 'Activate'}">
                        <i class="bi bi-${active ? 'person-x' : 'person-check'}"></i>
                        <span style="font-size:10px">${active ? 'Deactivate' : 'Activate'}</span>
                    </button>
                </td>
            </tr>`;
        }).join('');
    } catch (err) {
        toast('Failed to load customers', 'error');
    }
}

// ── Edit customer ─────────────────────────────────────────────
function editCustomer(id) {
    const c = allCustomersData.find(x => x.id == id);
    if (!c) return;

    let modalEl = document.getElementById('modalEditCustomer');
    if (!modalEl) {
        modalEl = document.createElement('div');
        modalEl.id        = 'modalEditCustomer';
        modalEl.className = 'modal fade modal-dark';
        modalEl.tabIndex  = -1;
        document.body.appendChild(modalEl);
    }

    modalEl.innerHTML = `
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-pencil me-2" style="color:var(--am)"></i>Edit Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body"><div class="row g-3">
        <input type="hidden" id="ecId" value="${c.id}">
        <div class="col-12"><label class="form-lbl">Full Name *</label><input class="form-dark" id="ecName" value="${c.name}"></div>
        <div class="col-md-6"><label class="form-lbl">Phone</label><input class="form-dark" id="ecPhone" value="${c.phone || ''}"></div>
        <div class="col-md-6"><label class="form-lbl">Email</label><input class="form-dark" id="ecEmail" value="${c.email || ''}"></div>
        <div class="col-12"><label class="form-lbl">Address</label><textarea class="form-dark" id="ecAddress" rows="2">${c.address || ''}</textarea></div>
      </div></div>
      <div class="modal-footer">
        <button class="btn-ghost" data-bs-dismiss="modal">Cancel</button>
        <button class="btn-accent" onclick="updateCustomer()"><i class="bi bi-check-lg"></i> Save Changes</button>
      </div>
    </div></div>`;

    new bootstrap.Modal(modalEl).show();
}

async function updateCustomer() {
    const payload = {
        id:      parseInt(document.getElementById('ecId').value),
        name:    document.getElementById('ecName').value.trim(),
        phone:   document.getElementById('ecPhone').value.trim(),
        email:   document.getElementById('ecEmail').value.trim(),
        address: document.getElementById('ecAddress').value.trim(),
    };
    if (!payload.name) { toast('Name is required', 'error'); return; }
    try {
        await axios.put('api/customers/update.php', payload);
        toast('Customer updated!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalEditCustomer'))?.hide();
        await loadCustomers();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to update customer', 'error');
    }
}

// ── View purchase history ─────────────────────────────────────
async function viewCustomerHistory(id, name) {
    let modalEl = document.getElementById('modalCustomerHistory');
    if (!modalEl) {
        modalEl = document.createElement('div');
        modalEl.id        = 'modalCustomerHistory';
        modalEl.className = 'modal fade modal-dark';
        modalEl.tabIndex  = -1;
        document.body.appendChild(modalEl);
    }

    // Show modal with loading state first
    modalEl.innerHTML = `
    <div class="modal-dialog modal-lg"><div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-clock-history me-2" style="color:var(--bl)"></i>${name} — Purchase History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="custHistoryBody">
        <div style="text-align:center;padding:30px;color:var(--t3)">
          <div class="table-spinner" style="margin:0 auto 10px"></div>Loading...
        </div>
      </div>
    </div></div>`;

    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    try {
        const res  = await axios.get(`api/sales/index.php?customer=${id}`);
        const data = res.data.data || [];
        const body = document.getElementById('custHistoryBody');
        if (!body) return;

        if (!data.length) {
            body.innerHTML = '<div class="empty-state"><i class="bi bi-bag-x"></i><h5>No purchases yet</h5><p>This customer has no sales history</p></div>';
            return;
        }

        const total = data.reduce((s, r) => s + parseFloat(r.total), 0);

        body.innerHTML = `
            <div style="display:flex;gap:12px;margin-bottom:16px">
                <div style="flex:1;background:var(--elev);border-radius:8px;padding:12px;text-align:center">
                    <div style="font-size:11px;color:var(--t3);margin-bottom:4px">Total Orders</div>
                    <div class="mono" style="font-size:20px;font-weight:700">${data.length}</div>
                </div>
                <div style="flex:1;background:var(--elev);border-radius:8px;padding:12px;text-align:center">
                    <div style="font-size:11px;color:var(--t3);margin-bottom:4px">Total Spent</div>
                    <div class="mono" style="font-size:20px;font-weight:700;color:var(--acc)">$${total.toFixed(2)}</div>
                </div>
            </div>
            <div class="tbl-wrap">
            <table class="dtable">
                <thead><tr><th>Invoice</th><th>Date</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    ${data.map(s => `
                    <tr>
                        <td><span class="mono" style="font-size:11px;color:var(--acc)">${s.invoice_number}</span></td>
                        <td class="td-m">${s.sale_date?.split(' ')[0] || ''}</td>
                        <td class="td-m">${s.item_count}</td>
                        <td><b class="mono">$${parseFloat(s.total).toFixed(2)}</b></td>
                        <td class="td-m">${s.payment_method}</td>
                        <td>${statusPill(s.status)}</td>
                        <td>
                            <button class="btn-ghost btn-sm" onclick="downloadInvoice(${s.id})" title="Download PDF">
                                <i class="bi bi-filetype-pdf"></i>
                            </button>
                        </td>
                    </tr>`).join('')}
                </tbody>
            </table>
            </div>`;
    } catch (err) {
        const body = document.getElementById('custHistoryBody');
        if (body) body.innerHTML = '<div style="color:var(--rd);padding:20px;text-align:center">Failed to load history</div>';
    }
}

// ── Toggle active status ──────────────────────────────────────
async function toggleCustomer(id, currentActive) {
    const isActive  = parseInt(currentActive, 10);
    const newActive = isActive === 1 ? 0 : 1;
    const action    = isActive === 1 ? 'deactivate' : 'activate';
    if (!confirm(action.charAt(0).toUpperCase() + action.slice(1) + ' this customer?')) return;
    try {
        await axios.put('api/customers/update.php', {
            id:        parseInt(id, 10),
            is_active: newActive
        });
        toast('Customer ' + action + 'd successfully', 'success');
        await loadCustomers();
    } catch (err) {
        console.error('toggleCustomer error:', err.response?.data);
        toast(err.response?.data?.error || 'Failed to update customer', 'error');
    }
}

// ── Save new customer ─────────────────────────────────────────
async function saveCustomer() {
    const payload = {
        name:    document.getElementById('cName').value.trim(),
        phone:   document.getElementById('cPhone').value.trim(),
        email:   document.getElementById('cEmail').value.trim(),
        address: document.getElementById('cAddress').value.trim(),
    };
    if (!payload.name) { toast('Customer name is required', 'error'); return; }
    try {
        await axios.post('api/customers/store.php', payload);
        toast('Customer added!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalAddCustomer'))?.hide();
        ['cName','cPhone','cEmail','cAddress'].forEach(id => { const el = document.getElementById(id); if (el) el.value = ''; });
        await loadCustomers();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to save customer', 'error');
    }
}