// ============================================================
//  js/suppliers.js
// ============================================================
'use strict';

let allSuppliersData = [];

async function loadSuppliers() {
    const tbody = document.getElementById('suppliersBody');
    if (tbody) tbody.innerHTML = '<tr class="loading-row"><td colspan="7"><div class="table-spinner"></div>Loading...</td></tr>';
    try {
        const res  = await axios.get('api/suppliers/index.php');
        allSuppliersData = res.data.data || [];
        if (!tbody) return;
        if (!allSuppliersData.length) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:30px;color:var(--t3)">No suppliers yet</td></tr>';
            return;
        }
        tbody.innerHTML = allSuppliersData.map(s => `
            <tr>
                <td><b>${s.company_name}</b></td>
                <td>${s.contact_name || '—'}</td>
                <td class="td-m mono">${s.phone || '—'}</td>
                <td class="td-m">${s.email || '—'}</td>
                <td class="mono">${s.product_count || 0}</td>
                <td>${s.is_active == 1 ? '<span class="pill pill-s">Active</span>' : '<span class="pill pill-m">Inactive</span>'}</td>
                <td style="display:flex;gap:4px">
                    <button class="btn-ghost btn-sm" onclick="editSupplier(${s.id})" title="Edit"><i class="bi bi-pencil"></i></button>
                    <button class="btn-ghost btn-sm" onclick="viewSupplierProducts(${s.id},'${s.company_name.replace(/'/g, "\\'")}')" title="View products">
                        <i class="bi bi-box-seam"></i>
                    </button>
                    <button class="btn-ghost btn-sm" style="color:var(--${s.is_active==1?'rd':'acc'})"
                        onclick="toggleSupplier(${s.id},${s.is_active})" title="${s.is_active==1?'Deactivate':'Activate'}">
                        <i class="bi bi-${s.is_active==1?'slash-circle':'check-circle'}"></i>
                    </button>
                </td>
            </tr>`).join('');
    } catch (err) {
        toast('Failed to load suppliers', 'error');
    }
}

function editSupplier(id) {
    const s = allSuppliersData.find(x => x.id == id);
    if (!s) return;

    let modalEl = document.getElementById('modalEditSupplier');
    if (!modalEl) {
        modalEl = document.createElement('div');
        modalEl.id        = 'modalEditSupplier';
        modalEl.className = 'modal fade modal-dark';
        modalEl.tabIndex  = -1;
        document.body.appendChild(modalEl);
    }

    modalEl.innerHTML = `
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-pencil me-2" style="color:var(--am)"></i>Edit Supplier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body"><div class="row g-3">
        <input type="hidden" id="esId" value="${s.id}">
        <div class="col-12"><label class="form-lbl">Company Name *</label><input class="form-dark" id="esCompany" value="${s.company_name}"></div>
        <div class="col-md-6"><label class="form-lbl">Contact Name</label><input class="form-dark" id="esContact" value="${s.contact_name || ''}"></div>
        <div class="col-md-6"><label class="form-lbl">Phone</label><input class="form-dark" id="esPhone" value="${s.phone || ''}"></div>
        <div class="col-md-6"><label class="form-lbl">Email</label><input class="form-dark" id="esEmail" value="${s.email || ''}"></div>
        <div class="col-md-6"><label class="form-lbl">City</label><input class="form-dark" id="esCity" value="${s.city || ''}"></div>
        <div class="col-12"><label class="form-lbl">Address</label><textarea class="form-dark" id="esAddress" rows="2">${s.address || ''}</textarea></div>
      </div></div>
      <div class="modal-footer">
        <button class="btn-ghost" data-bs-dismiss="modal">Cancel</button>
        <button class="btn-accent" onclick="updateSupplier()"><i class="bi bi-check-lg"></i> Save Changes</button>
      </div>
    </div></div>`;

    new bootstrap.Modal(modalEl).show();
}

async function updateSupplier() {
    const payload = {
        id:           parseInt(document.getElementById('esId').value),
        company_name: document.getElementById('esCompany').value.trim(),
        contact_name: document.getElementById('esContact').value.trim(),
        phone:        document.getElementById('esPhone').value.trim(),
        email:        document.getElementById('esEmail').value.trim(),
        city:         document.getElementById('esCity').value.trim(),
        address:      document.getElementById('esAddress').value.trim(),
    };
    if (!payload.company_name) { toast('Company name is required', 'error'); return; }
    try {
        await axios.put('api/suppliers/update.php', payload);
        toast('Supplier updated!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalEditSupplier'))?.hide();
        await loadSuppliers();
        if (typeof loadMeta === 'function') loadMeta();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to update supplier', 'error');
    }
}

async function viewSupplierProducts(id, name) {
    let modalEl = document.getElementById('modalSupplierProducts');
    if (!modalEl) {
        modalEl = document.createElement('div');
        modalEl.id        = 'modalSupplierProducts';
        modalEl.className = 'modal fade modal-dark';
        modalEl.tabIndex  = -1;
        document.body.appendChild(modalEl);
    }

    modalEl.innerHTML = `
    <div class="modal-dialog modal-lg"><div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-box-seam me-2" style="color:var(--acc)"></i>${name} — Products</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="supProductsBody">
        <div style="text-align:center;padding:30px;color:var(--t3)">
          <div class="table-spinner" style="margin:0 auto 10px"></div>Loading...
        </div>
      </div>
    </div></div>`;

    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    try {
        const res  = await axios.get('api/products/index.php?supplier_id=' + id);
        const data = res.data.data || [];
        const body = document.getElementById('supProductsBody');
        if (!body) return;
        if (!data.length) {
            body.innerHTML = '<div class="empty-state"><i class="bi bi-box"></i><h5>No products</h5><p>No products linked to this supplier yet</p></div>';
            return;
        }
        body.innerHTML = `<div class="tbl-wrap"><table class="dtable">
            <thead><tr><th>SKU</th><th>Product</th><th>Price</th><th>Stock</th><th>Status</th></tr></thead>
            <tbody>${data.map(p => {
                const stock = parseInt(p.stock_quantity);
                const low   = parseInt(p.low_stock_alert);
                const pill  = stock===0 ? '<span class="pill pill-d">Out</span>' : stock<=low ? '<span class="pill pill-w">Low</span>' : '<span class="pill pill-s">OK</span>';
                return `<tr>
                    <td class="mono td-m">${p.sku}</td>
                    <td><b>${p.name}</b></td>
                    <td class="mono">$${parseFloat(p.selling_price).toFixed(2)}</td>
                    <td class="mono">${stock}</td>
                    <td>${pill}</td>
                </tr>`;
            }).join('')}</tbody>
        </table></div>`;
    } catch (err) {
        const body = document.getElementById('supProductsBody');
        if (body) body.innerHTML = '<div style="color:var(--rd);padding:20px;text-align:center">Failed to load products</div>';
    }
}

async function toggleSupplier(id, currentActive) {
    const action = currentActive == 1 ? 'deactivate' : 'activate';
    if (!confirm(action.charAt(0).toUpperCase() + action.slice(1) + ' this supplier?')) return;
    try {
        await axios.put('api/suppliers/update.php', { id, is_active: currentActive == 1 ? 0 : 1 });
        toast('Supplier ' + action + 'd', 'success');
        await loadSuppliers();
    } catch (err) {
        toast('Failed to update supplier', 'error');
    }
}

async function saveSupplier() {
    const payload = {
        company_name: document.getElementById('suCompany').value.trim(),
        contact_name: document.getElementById('suContact').value.trim(),
        phone:        document.getElementById('suPhone').value.trim(),
        email:        document.getElementById('suEmail').value.trim(),
        city:         document.getElementById('suCity').value.trim(),
        address:      document.getElementById('suAddress').value.trim(),
    };
    if (!payload.company_name) { toast('Company name is required', 'error'); return; }
    try {
        await axios.post('api/suppliers/store.php', payload);
        toast('Supplier added!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalAddSupplier'))?.hide();
        ['suCompany','suContact','suPhone','suEmail','suCity','suAddress'].forEach(id => {
            const el = document.getElementById(id); if (el) el.value = '';
        });
        await loadSuppliers();
        if (typeof loadMeta === 'function') loadMeta();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to save supplier', 'error');
    }
}