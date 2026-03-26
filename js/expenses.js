// ============================================================
//  js/expenses.js
// ============================================================
'use strict';

let allExpensesData = [];

async function loadExpenses() {
    const tbody = document.getElementById('expensesBody');
    if (tbody) tbody.innerHTML = '<tr class="loading-row"><td colspan="6"><div class="table-spinner"></div>Loading...</td></tr>';

    try {
        const res = await axios.get('api/expenses/index.php');
        const { data, summary } = res.data;
        allExpensesData = data || [];

        const fmt = n => '$' + parseFloat(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
        set('expTotal',    fmt(summary.total    || 0));
        set('expRent',     fmt((summary.Rent    || 0) + (summary.Utilities || 0)));
        set('expSalaries', fmt(summary.Salaries || 0));
        set('expOther',    fmt(summary.Other    || 0));

        if (!tbody) return;

        if (!allExpensesData.length) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:30px;color:var(--t3)">No expenses yet</td></tr>';
            return;
        }

        const catCls = { Rent: 'pill-i', Utilities: 'pill-w', Salaries: 'pill-p', Transport: 'pill-s', Other: 'pill-m' };
        tbody.innerHTML = allExpensesData.map(e => `
            <tr>
                <td><b>${e.title}</b></td>
                <td><span class="pill ${catCls[e.category] || 'pill-m'}">${e.category}</span></td>
                <td><b class="mono" style="color:var(--rd)">$${parseFloat(e.amount).toFixed(2)}</b></td>
                <td class="td-m">${e.payment_method}</td>
                <td class="td-m mono">${e.expense_date}</td>
                <td style="display:flex;gap:4px">
                    <button class="btn-ghost btn-sm" onclick="editExpense(${e.id})" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn-danger btn-sm" onclick="deleteExpense(${e.id})" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>`).join('');

    } catch (err) {
        console.error('Load expenses error:', err);
        toast('Failed to load expenses', 'error');
    }
}

// ── Edit expense ──────────────────────────────────────────────
function editExpense(id) {
    const e = allExpensesData.find(x => x.id == id);
    if (!e) { toast('Expense not found', 'error'); return; }

    let modalEl = document.getElementById('modalEditExpense');
    if (!modalEl) {
        modalEl = document.createElement('div');
        modalEl.id        = 'modalEditExpense';
        modalEl.className = 'modal fade modal-dark';
        modalEl.tabIndex  = -1;
        document.body.appendChild(modalEl);
    }

    modalEl.innerHTML = `
    <div class="modal-dialog"><div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-pencil me-2" style="color:var(--am)"></i>Edit Expense
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <input type="hidden" id="eeId" value="${e.id}">
          <div class="col-12">
            <label class="form-lbl">Title *</label>
            <input class="form-dark" id="eeTitle" value="${e.title}">
          </div>
          <div class="col-md-6">
            <label class="form-lbl">Amount *</label>
            <input class="form-dark" id="eeAmount" type="number" step="0.01" value="${e.amount}">
          </div>
          <div class="col-md-6">
            <label class="form-lbl">Category</label>
            <select class="form-dark" id="eeCategory">
              ${['Rent','Utilities','Salaries','Transport','Other'].map(c =>
                `<option value="${c}" ${c === e.category ? 'selected' : ''}>${c}</option>`
              ).join('')}
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-lbl">Payment Method</label>
            <select class="form-dark" id="eePayment">
              ${['cash','card','transfer'].map(m =>
                `<option value="${m}" ${m === e.payment_method ? 'selected' : ''}>${m.charAt(0).toUpperCase() + m.slice(1)}</option>`
              ).join('')}
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-lbl">Date</label>
            <input class="form-dark" id="eeDate" type="date" value="${e.expense_date}">
          </div>
          <div class="col-12">
            <label class="form-lbl">Notes</label>
            <textarea class="form-dark" id="eeNotes" rows="2">${e.notes || ''}</textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn-ghost" data-bs-dismiss="modal">Cancel</button>
        <button class="btn-accent" onclick="updateExpense()">
          <i class="bi bi-check-lg"></i> Save Changes
        </button>
      </div>
    </div></div>`;

    new bootstrap.Modal(modalEl).show();
}

// ── Update expense ────────────────────────────────────────────
async function updateExpense() {
    const payload = {
        id:             parseInt(document.getElementById('eeId').value),
        title:          document.getElementById('eeTitle').value.trim(),
        amount:         parseFloat(document.getElementById('eeAmount').value),
        category:       document.getElementById('eeCategory').value,
        payment_method: document.getElementById('eePayment').value,
        expense_date:   document.getElementById('eeDate').value,
        notes:          document.getElementById('eeNotes').value.trim(),
    };

    if (!payload.title || !payload.amount) {
        toast('Title and amount are required', 'error');
        return;
    }

    try {
        await axios.put('api/expenses/update.php', payload);
        toast('Expense updated!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalEditExpense'))?.hide();
        await loadExpenses();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to update expense', 'error');
    }
}

// ── Save new expense ──────────────────────────────────────────
async function saveExpense() {
    const payload = {
        title:          document.getElementById('exTitle').value.trim(),
        amount:         parseFloat(document.getElementById('exAmount').value),
        category:       document.getElementById('exCategory').value,
        payment_method: document.getElementById('exPayment').value,
        expense_date:   document.getElementById('exDate').value || new Date().toISOString().split('T')[0],
        notes:          document.getElementById('exNotes').value.trim(),
    };

    if (!payload.title || !payload.amount) {
        toast('Title and amount are required', 'error');
        return;
    }

    try {
        await axios.post('api/expenses/store.php', payload);
        toast('Expense saved!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalAddExpense'))?.hide();
        ['exTitle','exAmount','exNotes','exDate'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        await loadExpenses();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to save expense', 'error');
    }
}

// ── Delete expense ────────────────────────────────────────────
async function deleteExpense(id) {
    if (!confirm('Delete this expense? This cannot be undone.')) return;
    try {
        await axios.delete('api/expenses/delete.php', { data: { id } });
        toast('Expense deleted', 'success');
        await loadExpenses();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to delete expense', 'error');
    }
}

// ── Set today as default date when modal opens ────────────────
document.addEventListener('DOMContentLoaded', () => {
    const dateEl = document.getElementById('exDate');
    if (dateEl) dateEl.value = new Date().toISOString().split('T')[0];
});