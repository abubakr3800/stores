// @ts-nocheck
// ============================================================
//  js/products.js
//  Inventory grid, product CRUD, POS grid + cart logic
// ============================================================

'use strict';

let allProducts  = [];
let allCategories = [];
let allSuppliers  = [];
let cart          = {};
let posPayMethod  = 'cash';

// ── Load products from API ───────────────────────────────────
async function loadProducts() {
    try {
        const params = new URLSearchParams();
        const q    = document.getElementById('invSearch')?.value?.trim();
        const cat  = document.getElementById('invCat')?.value;
        const stat = document.getElementById('invStat')?.value;
        const sort = document.getElementById('invSort')?.value;
        if (q)    params.set('search', q);
        if (cat)  params.set('category_id', cat);
        if (stat) params.set('status', stat);
        if (sort) params.set('sort', sort);

        const res     = await axios.get('api/products/index.php?' + params.toString());
        allProducts   = res.data.data || [];
        renderInventory();
    } catch (err) {
        console.error('Load products error:', err);
        toast('Failed to load products', 'error');
    }
}

// ── Load categories + suppliers for dropdowns ────────────────
async function loadMeta() {
    try {
        const [catRes, supRes] = await Promise.all([
            axios.get('api/products/categories.php'),
            axios.get('api/suppliers/index.php')
        ]);
        allCategories = catRes.data.data || [];
        allSuppliers  = supRes.data.data || [];
        populateCategoryDropdowns();
        populateSupplierDropdowns();
    } catch (err) {
        console.error('Load meta error:', err);
    }
}

function populateCategoryDropdowns() {
    const opts = allCategories.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
    // Filter dropdown
    const filterEl = document.getElementById('invCat');
    if (filterEl) filterEl.innerHTML = '<option value="">All Categories</option>' + opts;
    // Add product modal
    const addEl = document.getElementById('pCategory');
    if (addEl)  addEl.innerHTML = '<option value="">Select category...</option>' + opts;
    // Edit product modal
    const editEl = document.getElementById('epCategory');
    if (editEl) editEl.innerHTML = '<option value="">Select category...</option>' + opts;
}

function populateSupplierDropdowns() {
    const opts = allSuppliers.map(s => `<option value="${s.id}">${s.company_name}</option>`).join('');
    ['pSupplier','epSupplier','poSupplier'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.innerHTML = '<option value="">Select supplier...</option>' + opts;
    });
}

// ── Render inventory grid ─────────────────────────────────────
function renderInventory() {
    const grid = document.getElementById('productGrid');
    if (!grid) return;

    if (!allProducts.length) {
        grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1">
            <i class="bi bi-box-seam"></i><h5>No products found</h5>
            <p>Add your first product or adjust your filters</p></div>`;
        return;
    }

    grid.innerHTML = allProducts.map((p, i) => {
        const stock  = parseInt(p.stock_quantity);
        const low    = parseInt(p.low_stock_alert);
        const col    = stock === 0 ? 'var(--rd)' : stock <= low ? 'var(--am)' : 'var(--acc)';
        const pill   = stock === 0
            ? '<span class="pill pill-d">Out</span>'
            : stock <= low
            ? '<span class="pill pill-w">Low</span>'
            : '<span class="pill pill-s">OK</span>';
        const pct    = Math.min(Math.round(stock / (low * 4) * 100), 100);
        const imgEl  = p.image_path
            ? `<img src="uploads/${p.image_path}" alt="${p.name}">`
            : (p.icon_emoji || '📦');

        return `<div class="prod-card" style="animation-delay:${i * 0.04}s">
            <div class="prod-img">${imgEl}</div>
            <div class="prod-sku">${p.sku}</div>
            <div class="prod-name" title="${p.name}">${p.name}</div>
            <div class="prod-price">$${parseFloat(p.selling_price).toFixed(2)}</div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:5px">
                ${pill}
                <span class="mono" style="font-size:11px;color:${col}">${stock} units</span>
            </div>
            <div class="stock-bar"><div class="stock-fill" style="width:${pct}%;background:${col}"></div></div>
            <div style="display:flex;gap:6px;margin-top:10px">
                <button class="btn-accent" style="flex:1;padding:5px 8px;font-size:11px;justify-content:center"
                    onclick="openEditProduct(${p.id})">
                    <i class="bi bi-pencil"></i> Edit
                </button>
                <button class="btn-ghost" style="padding:5px 8px"
                    onclick="deleteProduct(${p.id},'${p.name.replace(/'/g,"\\'")}')">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>`;
    }).join('');
}

// alias used by filter inputs in HTML
function renderInventory() {
    const grid = document.getElementById('productGrid');
    if (!grid) return;
    // Re-apply client-side filters on already loaded data
    const q    = (document.getElementById('invSearch')?.value || '').toLowerCase();
    const cat  = document.getElementById('invCat')?.value || '';
    const stat = document.getElementById('invStat')?.value || '';
    const sort = document.getElementById('invSort')?.value || 'name';

    let filtered = allProducts.filter(p => {
        const mq  = !q || p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q);
        const mc  = !cat || String(p.category_id) === cat;
        const ms  = !stat
            || (stat === 'in'  && parseInt(p.stock_quantity) > parseInt(p.low_stock_alert))
            || (stat === 'low' && parseInt(p.stock_quantity) > 0 && parseInt(p.stock_quantity) <= parseInt(p.low_stock_alert))
            || (stat === 'out' && parseInt(p.stock_quantity) === 0);
        return mq && mc && ms;
    });

    filtered.sort((a, b) => {
        if (sort === 'price_high')  return parseFloat(b.selling_price) - parseFloat(a.selling_price);
        if (sort === 'stock_low')   return parseInt(a.stock_quantity)  - parseInt(b.stock_quantity);
        return a.name.localeCompare(b.name);
    });

    if (!filtered.length) {
        grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1">
            <i class="bi bi-search"></i><h5>No products found</h5><p>Try adjusting your filters</p></div>`;
        return;
    }

    grid.innerHTML = filtered.map((p, i) => {
        const stock = parseInt(p.stock_quantity);
        const low   = parseInt(p.low_stock_alert);
        const col   = stock === 0 ? 'var(--rd)' : stock <= low ? 'var(--am)' : 'var(--acc)';
        const pill  = stock === 0 ? '<span class="pill pill-d">Out</span>' : stock <= low ? '<span class="pill pill-w">Low</span>' : '<span class="pill pill-s">OK</span>';
        const pct   = Math.min(Math.round(stock / ((low || 1) * 4) * 100), 100);
        const imgEl = p.image_path ? `<img src="uploads/${p.image_path}" alt="${p.name}">` : (p.icon_emoji || '📦');
        return `<div class="prod-card" style="animation-delay:${i * 0.04}s">
            <div class="prod-img">${imgEl}</div>
            <div class="prod-sku">${p.sku}</div>
            <div class="prod-name" title="${p.name}">${p.name}</div>
            <div class="prod-price">$${parseFloat(p.selling_price).toFixed(2)}</div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:5px">
                ${pill}<span class="mono" style="font-size:11px;color:${col}">${stock} units</span>
            </div>
            <div class="stock-bar"><div class="stock-fill" style="width:${pct}%;background:${col}"></div></div>
            <div style="display:flex;gap:6px;margin-top:10px">
                <button class="btn-accent" style="flex:1;padding:5px 8px;font-size:11px;justify-content:center" onclick="openEditProduct(${p.id})">
                    <i class="bi bi-pencil"></i> Edit</button>
                <button class="btn-ghost" style="padding:5px 8px" onclick="deleteProduct(${p.id},'${p.name.replace(/'/g,"\\'")}')">
                    <i class="bi bi-trash"></i></button>
            </div>
        </div>`;
    }).join('');
}

// ── Save new product ─────────────────────────────────────────
async function saveProduct() {
    const btn = document.getElementById('saveProdTxt');
    const spinner = document.getElementById('saveProdSpinner');
    const ico = document.getElementById('saveProdIco');

    const payload = {
        name:            document.getElementById('pName').value.trim(),
        sku:             document.getElementById('pSku').value.trim(),
        barcode:         document.getElementById('pBarcode').value.trim(),
        category_id:     document.getElementById('pCategory').value || null,
        supplier_id:     document.getElementById('pSupplier').value || null,
        unit:            document.getElementById('pUnit').value,
        purchase_price:  parseFloat(document.getElementById('pCost').value) || 0,
        selling_price:   parseFloat(document.getElementById('pPrice').value) || 0,
        stock_quantity:  parseInt(document.getElementById('pStock').value) || 0,
        low_stock_alert: parseInt(document.getElementById('pLow').value) || 5,
        description:     document.getElementById('pDesc').value.trim(),
    };

    if (!payload.name || !payload.sku || !payload.selling_price) {
        toast('Name, SKU and selling price are required', 'error'); return;
    }

    btn.textContent = 'Saving...';
    if (spinner) { spinner.style.display = 'inline-block'; ico.style.display = 'none'; }

    try {
        await axios.post('api/products/store.php', payload);
        toast('Product added successfully!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalAddProduct'))?.hide();
        document.getElementById('modalAddProduct').querySelectorAll('input,textarea,select').forEach(el => {
            if (el.tagName === 'SELECT') el.selectedIndex = 0; else el.value = '';
        });
        await loadProducts();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to save product', 'error');
    } finally {
        btn.textContent = 'Add Product';
        if (spinner) { spinner.style.display = 'none'; ico.style.display = ''; }
    }
}

// ── Open edit modal ──────────────────────────────────────────
function openEditProduct(id) {
    const p = allProducts.find(x => x.id == id);
    if (!p) return;
    document.getElementById('epId').value     = p.id;
    document.getElementById('epName').value   = p.name;
    document.getElementById('epSku').value    = p.sku;
    document.getElementById('epBarcode').value = p.barcode || '';
    document.getElementById('epCost').value   = p.purchase_price;
    document.getElementById('epPrice').value  = p.selling_price;
    document.getElementById('epStock').value  = p.stock_quantity;
    document.getElementById('epLow').value    = p.low_stock_alert;
    document.getElementById('epDesc').value   = p.description || '';
    // Set selects
    const catEl = document.getElementById('epCategory');
    if (catEl) catEl.value = p.category_id || '';
    const supEl = document.getElementById('epSupplier');
    if (supEl) supEl.value = p.supplier_id || '';
    const unitEl = document.getElementById('epUnit');
    if (unitEl) unitEl.value = p.unit || 'piece';
    openModal('modalEditProduct');
}

// ── Update product ───────────────────────────────────────────
async function updateProduct() {
    const payload = {
        id:              parseInt(document.getElementById('epId').value),
        name:            document.getElementById('epName').value.trim(),
        sku:             document.getElementById('epSku').value.trim(),
        barcode:         document.getElementById('epBarcode').value.trim(),
        category_id:     document.getElementById('epCategory').value || null,
        supplier_id:     document.getElementById('epSupplier').value || null,
        unit:            document.getElementById('epUnit').value,
        purchase_price:  parseFloat(document.getElementById('epCost').value) || 0,
        selling_price:   parseFloat(document.getElementById('epPrice').value) || 0,
        stock_quantity:  parseInt(document.getElementById('epStock').value) || 0,
        low_stock_alert: parseInt(document.getElementById('epLow').value) || 5,
        description:     document.getElementById('epDesc').value.trim(),
    };
    try {
        await axios.put('api/products/update.php', payload);
        toast('Product updated!', 'success');
        bootstrap.Modal.getInstance(document.getElementById('modalEditProduct'))?.hide();
        await loadProducts();
    } catch (err) {
        toast(err.response?.data?.error || 'Failed to update product', 'error');
    }
}

// ── Delete product ───────────────────────────────────────────
async function deleteProduct(id, name) {
    if (!confirm(`Delete "${name}"? This cannot be undone.`)) return;
    try {
        await axios.delete('api/products/delete.php', { data: { id } });
        toast('Product deleted', 'success');
        await loadProducts();
    } catch (err) {
        toast('Failed to delete product', 'error');
    }
}

// ── Export inventory CSV ─────────────────────────────────────
function exportInventoryCSV() {
    window.open(exportUrl('api/exports/inventory_csv.php'), '_blank');
}

// ═══════════════════════════════════════════════════
//  POS
// ═══════════════════════════════════════════════════

function renderPosGrid() {
    const q    = (document.getElementById('posSearch')?.value || '').toLowerCase();
    const list = allProducts.filter(p =>
        !q || p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q)
    );
    const grid = document.getElementById('posGrid');
    if (!grid) return;
    grid.innerHTML = list.map((p, i) => {
        const stock  = parseInt(p.stock_quantity);
        const imgEl  = p.image_path ? `<img src="uploads/${p.image_path}" alt="${p.name}">` : (p.icon_emoji || '📦');
        const outOfStock = stock === 0;
        return `<div class="prod-card" style="animation-delay:${i * 0.03}s;${outOfStock ? 'opacity:.45;pointer-events:none' : ''}"
                onclick="addToCart(${p.id})">
            <div class="prod-img" style="font-size:26px">${imgEl}</div>
            <div class="prod-sku">${p.sku}</div>
            <div class="prod-name">${p.name}</div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:5px">
                <span class="prod-price">$${parseFloat(p.selling_price).toFixed(2)}</span>
                ${outOfStock
                    ? '<span class="pill pill-d" style="font-size:9px">Out</span>'
                    : `<span class="pill pill-m" style="font-size:9px">${stock}</span>`}
            </div>
        </div>`;
    }).join('');
}

function filterPosProducts() { renderPosGrid(); }

function addToCart(id) {
    const p = allProducts.find(x => x.id == id);
    if (!p || parseInt(p.stock_quantity) === 0) return;
    if (cart[id]) {
        if (cart[id].qty >= parseInt(p.stock_quantity)) {
            toast('Max stock reached', 'warning'); return;
        }
        cart[id].qty++;
    } else {
        cart[id] = { ...p, qty: 1 };
    }
    renderCart();
    toast(p.name + ' added', 'success');
}

function changeQty(id, delta) {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) delete cart[id];
    renderCart();
}

function clearCart() {
    cart = {};
    posPayMethod = 'cash';
    document.getElementById('posDiscount').value = 0;
    ['cash','card','transfer'].forEach(m => {
        const b = document.getElementById('payBtn-' + m);
        if (b) b.classList.remove('btn-accent');
        if (b) b.classList.add('btn-ghost');
    });
    renderCart();
}

function setPayMethod(method) {
    posPayMethod = method;
    ['cash','card','transfer'].forEach(m => {
        const b = document.getElementById('payBtn-' + m);
        if (!b) return;
        if (m === method) { b.classList.add('btn-accent'); b.classList.remove('btn-ghost'); }
        else              { b.classList.remove('btn-accent'); b.classList.add('btn-ghost'); }
    });
}

function renderCart() {
    const items = Object.values(cart);
    const el    = document.getElementById('cartItems');
    if (!el) return;

    if (!items.length) {
        el.innerHTML = `<div class="cart-empty"><i class="bi bi-bag"></i>
            <div style="font-size:13px">Cart is empty</div>
            <div style="font-size:11px;margin-top:3px">Click products to add them</div></div>`;
        updateTotals();
        return;
    }

    el.innerHTML = items.map(p => {
        const imgEl = p.image_path ? `<img src="uploads/${p.image_path}" alt="${p.name}">` : (p.icon_emoji || '📦');
        return `<div class="cart-item">
            <div class="cart-ico">${imgEl}</div>
            <div style="flex:1;min-width:0">
                <div class="cart-nm">${p.name}</div>
                <div class="cart-pr">$${(parseFloat(p.selling_price) * p.qty).toFixed(2)}</div>
            </div>
            <div class="cart-qty">
                <button class="qty-btn" onclick="changeQty(${p.id},-1)">−</button>
                <span class="qty-num">${p.qty}</span>
                <button class="qty-btn" onclick="changeQty(${p.id},+1)">+</button>
            </div>
        </div>`;
    }).join('');

    const sub = items.reduce((s, p) => s + parseFloat(p.selling_price) * p.qty, 0);
    updateTotals();
}

function updateTotals() {
    const items     = Object.values(cart);
    const sub       = items.reduce((s, p) => s + parseFloat(p.selling_price) * p.qty, 0);
    const discPct   = parseFloat(document.getElementById('posDiscount')?.value || 0);
    const afterDisc = sub * (1 - discPct / 100);
    const tax       = afterDisc * 0.14;
    const total     = afterDisc + tax;

    const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
    set('posSubtotal', '$' + sub.toFixed(2));
    set('posTax',      '$' + tax.toFixed(2));
    set('posTotal',    '$' + total.toFixed(2));
    set('posTotalBtn', '$' + total.toFixed(2));
}

async function checkout() {
    const items = Object.values(cart);
    if (!items.length) { toast('Cart is empty', 'error'); return; }

    const btn        = document.getElementById('checkoutBtn');
    const btnDefault = '<i class="bi bi-bag-check-fill"></i> Complete Sale — <span id="posTotalBtn">$0.00</span>';

    function setBtnLoading() {
        if (!btn) return;
        btn.disabled  = true;
        btn.innerHTML = '<span style="display:inline-block;width:14px;height:14px;border:2px solid rgba(0,0,0,.2);border-top-color:#000;border-radius:50%;animation:spin .6s linear infinite;margin-right:6px;vertical-align:middle"></span> Processing...';
    }
    function setBtnReady() {
        if (!btn) return;
        btn.disabled  = false;
        btn.innerHTML = btnDefault;
        updateTotals();
    }

    setBtnLoading();

    const sub        = items.reduce((s, p) => s + parseFloat(p.selling_price) * p.qty, 0);
    const discPct    = parseFloat(document.getElementById('posDiscount')?.value || 0);
    const customerId = document.getElementById('posCustomer')?.value || null;
    const afterDisc  = sub * (1 - discPct / 100);
    const total      = afterDisc * 1.14;

    const payload = {
        items:          items.map(p => ({ product_id: p.id, quantity: p.qty, discount_pct: 0 })),
        customer_id:    customerId || null,
        discount_pct:   discPct,
        payment_method: posPayMethod || 'cash',
        amount_paid:    total,
    };

    try {
        const res = await axios.post('api/sales/store.php', payload);
        const inv = res.data.invoice_number || '';
        toast('Sale complete! Invoice: ' + inv, 'success');
        await loadProducts();
        renderPosGrid();
        clearCart();
        setBtnReady();
    } catch (err) {
        const msg = err.response?.data?.error
                 || err.response?.data?.message
                 || err.message
                 || 'Checkout failed — check console for details';
        console.error('Checkout error full response:', err.response?.data || err);
        toast(msg, 'error');
        setBtnReady();
    }
}

// ── Load customers into POS select ───────────────────────────
async function loadPosCustomers() {
    try {
        const res  = await axios.get('api/customers/index.php');
        const opts = res.data.data.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
        const el   = document.getElementById('posCustomer');
        if (el) el.innerHTML = '<option value="">Walk-in</option>' + opts;
    } catch (e) {}
}

// ── Page init entry point ─────────────────────────────────────
async function initProducts() {
    await Promise.all([loadProducts(), loadMeta()]);
}

document.addEventListener('DOMContentLoaded', async () => {
    await initProducts();
    await loadPosCustomers();
});