// @ts-nocheck
// ============================================================
//  js/purchases.js
// ============================================================
'use strict';

async function loadPurchases() {
    const tbody = document.getElementById('purchasesBody');
    if (tbody) tbody.innerHTML = '<tr class="loading-row"><td colspan="7"><div class="table-spinner"></div>Loading...</td></tr>';
    try {
        const res  = await axios.get('api/purchases/index.php');
        const data = res.data.data || [];
        if (!tbody) return;
        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:30px;color:var(--t3)">No purchase orders yet</td></tr>';
            return;
        }
        tbody.innerHTML = data.map(p => `
            <tr>
                <td><span class="mono" style="font-size:11.5px;color:var(--bl)">${p.po_number}</span></td>
                <td><b>${p.supplier_name || '—'}</b></td>
                <td class="td-m">${p.item_count || 0}</td>
                <td><b class="mono">$${parseFloat(p.total_cost || 0).toFixed(2)}</b></td>
                <td>${statusPill(p.status)}</td>
                <td class="td-m mono">${p.purchase_date?.split(' ')[0] || ''}</td>
                <td style="display:flex;gap:4px">
                    <button class="btn-ghost btn-sm" onclick="viewPurchase(${p.id},'${p.po_number}')" title="View details">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn-ghost btn-sm" onclick="exportPurchasePDF(${p.id},'${p.po_number}')" title="Download PDF">
                        <i class="bi bi-filetype-pdf"></i>
                    </button>
                    <button class="btn-ghost btn-sm" onclick="updatePOStatus(${p.id},'${p.status}')" title="Update status">
                        <i class="bi bi-arrow-repeat"></i>
                    </button>
                </td>
            </tr>`).join('');
    } catch (err) {
        toast('Failed to load purchases', 'error');
    }
}

// ── Export PO as PDF using invoice layout ────────────────────
function exportPurchasePDF(id, poNumber) {
    window.open(exportUrl('api/exports/purchase_pdf.php?id=' + id), '_blank');
    toast('Generating PDF for ' + poNumber + '...', 'info');
}

// ── View PO details in a modal ───────────────────────────────
async function viewPurchase(id, poNumber) {
    try {
        const res  = await axios.get(`api/purchases/index.php?id=${id}`);
        const data = res.data.data || [];
        const po   = data.find(p => p.id == id);
        if (!po) { toast('Purchase order not found', 'error'); return; }

        // Build a quick detail modal dynamically
        let modalEl = document.getElementById('modalViewPO');
        if (!modalEl) {
            modalEl = document.createElement('div');
            modalEl.id        = 'modalViewPO';
            modalEl.className = 'modal fade modal-dark';
            modalEl.tabIndex  = -1;
            document.body.appendChild(modalEl);
        }

        modalEl.innerHTML = `
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">
                <i class="bi bi-truck me-2" style="color:var(--bl)"></i>
                Purchase Order — ${poNumber}
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <div style="background:var(--elev);border-radius:8px;padding:12px">
                    <div class="form-lbl mb-1">Supplier</div>
                    <b>${po.supplier_name || '—'}</b>
                  </div>
                </div>
                <div class="col-md-3">
                  <div style="background:var(--elev);border-radius:8px;padding:12px">
                    <div class="form-lbl mb-1">Status</div>
                    ${statusPill(po.status)}
                  </div>
                </div>
                <div class="col-md-3">
                  <div style="background:var(--elev);border-radius:8px;padding:12px">
                    <div class="form-lbl mb-1">Date</div>
                    <span class="mono" style="font-size:12px">${po.purchase_date?.split(' ')[0] || '—'}</span>
                  </div>
                </div>
              </div>
              <div style="background:var(--elev);border-radius:8px;padding:12px;text-align:center;color:var(--t3)">
                <i class="bi bi-info-circle" style="font-size:20px;display:block;margin-bottom:6px"></i>
                <div style="font-size:12px">Line items will appear here once you add items to this PO.</div>
              </div>
            </div>
            <div class="modal-footer">
              <button class="btn-ghost" data-bs-dismiss="modal">Close</button>
              <button class="btn-accent" onclick="exportPurchasePDF(${id},'${poNumber}')">
                <i class="bi bi-filetype-pdf"></i> Download PDF
              </button>
            </div>
          </div>
        </div>`;

        new bootstrap.Modal(modalEl).show();
    } catch (err) {
        toast('Failed to load PO details', 'error');
    }
}

// ── Quick status update ───────────────────────────────────────
async function updatePOStatus(id, currentStatus) {
    const next = {
        draft:    'ordered',
        ordered:  'partial',
        partial:  'received',
        received: 'received',
        cancelled:'cancelled',
    };
    const nextStatus = next[currentStatus] || 'ordered';
    if (currentStatus === 'received') { toast('This PO is already fully received', 'info'); return; }
    if (!confirm(`Mark PO as "${nextStatus}"?`)) return;
    try {
        await axios.post('api/purchases/store.php', { id, status: nextStatus, _action: 'update_status' });
        toast(`Status updated to ${nextStatus}`, 'success');
        await loadPurchases();
    } catch (err) {
        toast('Failed to update status', 'error');
    }
}

async function savePurchase() {
    const payload = {
        supplier_id:   document.getElementById('poSupplier').value,
        expected_date: document.getElementById('poExpected').value || null,
        notes:         document.getElementById('poNotes').value.trim(),
    };
    if (!payload.supplier_id) { toast('Please select a supplier', 'error'); return; }
    try {
        const res = await axios.post('api/purchases/store.php', payload);
        toast(`Purchase order ${res.data.po_number} created!`, 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalAddPurchase'))?.hide();
        await loadPurchases();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to create PO', 'error');
    }
}