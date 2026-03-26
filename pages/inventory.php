<?php // pages/inventory.php ?>

<div class="sec-header">
  <div><h4><?= __('inventory') ?></h4><p><?= isRTL() ? 'إدارة المنتجات ومستويات المخزون' : 'Manage products and stock levels' ?></p></div>
  <div class="d-flex gap-2">
    <button class="btn-ghost" onclick="exportInventoryCSV()"><i class="bi bi-download"></i> <?= __('export') ?> CSV</button>
    <button class="btn-accent" onclick="openModal('modalAddProduct')"><i class="bi bi-plus-lg"></i> <?= __('add_product') ?></button>
  </div>
</div>

<div class="c-card mb-3">
  <div class="c-card-b" style="padding:12px 16px">
    <div class="row g-2 align-items-center">
      <div class="col-md-4">
        <div class="search-wrap" style="width:100%">
          <i class="bi bi-search"></i>
          <input type="text" placeholder="<?= isRTL() ? 'بحث في المنتجات...' : 'Search products, SKU...' ?>" id="invSearch" oninput="renderInventory()">
        </div>
      </div>
      <div class="col-md-2">
        <select class="form-dark" id="invCat" onchange="renderInventory()">
          <option value=""><?= __('all_categories') ?></option>
        </select>
      </div>
      <div class="col-md-2">
        <select class="form-dark" id="invStat" onchange="renderInventory()">
          <option value=""><?= __('all_status') ?></option>
          <option value="in"><?= __('in_stock') ?></option>
          <option value="low"><?= __('low_stock') ?></option>
          <option value="out"><?= __('out_of_stock') ?></option>
        </select>
      </div>
      <div class="col-md-2">
        <select class="form-dark" id="invSort" onchange="renderInventory()">
          <option value="name"><?= isRTL() ? 'الاسم أ-ي' : 'Name A-Z' ?></option>
          <option value="price_high"><?= isRTL() ? 'السعر الأعلى' : 'Price High' ?></option>
          <option value="stock_low"><?= isRTL() ? 'مخزون منخفض' : 'Stock Low' ?></option>
        </select>
      </div>
    </div>
  </div>
</div>

<div class="prod-grid" id="productGrid">
  <div class="empty-state" style="grid-column:1/-1">
    <div class="table-spinner" style="margin:0 auto 10px"></div>
    <p><?= isRTL() ? 'جاري التحميل...' : 'Loading products...' ?></p>
  </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade modal-dark" id="modalAddProduct" tabindex="-1">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title"><i class="bi bi-box-seam me-2" style="color:var(--acc)"></i><?= __('add_product') ?></h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body"><div class="row g-3">
      <div class="col-md-6"><label class="form-lbl"><?= __('product_name') ?> *</label><input class="form-dark" id="pName"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('sku') ?> *</label><input class="form-dark" id="pSku" placeholder="PRD-001"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('barcode') ?></label><input class="form-dark" id="pBarcode"></div>
      <div class="col-md-4"><label class="form-lbl"><?= __('category') ?></label><select class="form-dark" id="pCategory"><option value=""><?= isRTL() ? 'اختر الفئة...' : 'Select category...' ?></option></select></div>
      <div class="col-md-4"><label class="form-lbl"><?= __('supplier') ?></label><select class="form-dark" id="pSupplier"><option value=""><?= isRTL() ? 'اختر المورد...' : 'Select supplier...' ?></option></select></div>
      <div class="col-md-4"><label class="form-lbl"><?= __('unit') ?></label>
        <select class="form-dark" id="pUnit">
          <option><?= isRTL() ? 'قطعة' : 'piece' ?></option>
          <option>kg</option><option><?= isRTL() ? 'لتر' : 'litre' ?></option>
          <option><?= isRTL() ? 'صندوق' : 'box' ?></option><option><?= isRTL() ? 'حزمة' : 'pack' ?></option>
        </select>
      </div>
      <div class="col-md-3"><label class="form-lbl"><?= __('purchase_price') ?> *</label><input class="form-dark" id="pCost" type="number" placeholder="0.00" step="0.01"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('selling_price') ?> *</label><input class="form-dark" id="pPrice" type="number" placeholder="0.00" step="0.01"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('stock_qty') ?></label><input class="form-dark" id="pStock" type="number" placeholder="0"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('low_stock_alert') ?></label><input class="form-dark" id="pLow" type="number" placeholder="5"></div>
      <div class="col-12"><label class="form-lbl"><?= __('description') ?></label><textarea class="form-dark" id="pDesc" rows="2"></textarea></div>
    </div></div>
    <div class="modal-footer">
      <button class="btn-ghost" data-bs-dismiss="modal"><?= __('cancel') ?></button>
      <button class="btn-accent" onclick="saveProduct()">
        <div class="btn-spinner" id="saveProdSpinner"></div>
        <i class="bi bi-check-lg" id="saveProdIco"></i>
        <span id="saveProdTxt"><?= __('add_product') ?></span>
      </button>
    </div>
  </div></div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade modal-dark" id="modalEditProduct" tabindex="-1">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title"><i class="bi bi-pencil me-2" style="color:var(--am)"></i><?= __('edit', 'Edit Product') ?></h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body"><div class="row g-3">
      <input type="hidden" id="epId">
      <div class="col-md-6"><label class="form-lbl"><?= __('product_name') ?> *</label><input class="form-dark" id="epName"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('sku') ?> *</label><input class="form-dark" id="epSku"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('barcode') ?></label><input class="form-dark" id="epBarcode"></div>
      <div class="col-md-4"><label class="form-lbl"><?= __('category') ?></label><select class="form-dark" id="epCategory"></select></div>
      <div class="col-md-4"><label class="form-lbl"><?= __('supplier') ?></label><select class="form-dark" id="epSupplier"></select></div>
      <div class="col-md-4"><label class="form-lbl"><?= __('unit') ?></label><select class="form-dark" id="epUnit"><option>piece</option><option>kg</option><option>litre</option><option>box</option><option>pack</option></select></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('purchase_price') ?> *</label><input class="form-dark" id="epCost" type="number" step="0.01"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('selling_price') ?> *</label><input class="form-dark" id="epPrice" type="number" step="0.01"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('stock_qty') ?></label><input class="form-dark" id="epStock" type="number"></div>
      <div class="col-md-3"><label class="form-lbl"><?= __('low_stock_alert') ?></label><input class="form-dark" id="epLow" type="number"></div>
      <div class="col-12"><label class="form-lbl"><?= __('description') ?></label><textarea class="form-dark" id="epDesc" rows="2"></textarea></div>
    </div></div>
    <div class="modal-footer">
      <button class="btn-ghost" data-bs-dismiss="modal"><?= __('cancel') ?></button>
      <button class="btn-accent" onclick="updateProduct()"><i class="bi bi-check-lg"></i> <?= __('save_changes') ?></button>
    </div>
  </div></div>
</div>
