<?php // pages/pos.php ?>
<div class="pos-layout">
  <div class="pos-left">
    <div class="search-wrap" style="width:100%;height:38px">
      <i class="bi bi-search"></i>
      <input type="text" placeholder="<?= isRTL() ? 'بحث أو مسح الباركود...' : 'Search products or scan barcode...' ?>" id="posSearch" oninput="filterPosProducts()">
    </div>
    <div class="prod-grid" id="posGrid">
      <div class="empty-state" style="grid-column:1/-1"><div class="table-spinner" style="margin:0 auto 10px"></div></div>
    </div>
  </div>
  <div class="pos-right">
    <div class="pos-cart-header">
      <span><i class="bi bi-cart3 me-2" style="color:var(--acc)"></i><?= __('current_order') ?></span>
      <div class="d-flex gap-2 align-items-center">
        <select class="form-dark" id="posCustomer" style="width:130px;height:28px;padding:0 8px;font-size:11px">
          <option value=""><?= __('walk_in') ?></option>
        </select>
        <button class="btn-ghost btn-sm" style="color:var(--rd);border-color:var(--rd-d)" onclick="clearCart()"><i class="bi bi-trash"></i></button>
      </div>
    </div>
    <div class="cart-items" id="cartItems">
      <div class="cart-empty">
        <i class="bi bi-bag"></i>
        <div style="font-size:13px"><?= __('cart_empty') ?></div>
        <div style="font-size:11px;margin-top:3px"><?= isRTL() ? 'اضغط على المنتجات لإضافتها' : 'Click products to add them' ?></div>
      </div>
    </div>
    <div class="pos-footer">
      <div class="tot-row"><span><?= __('subtotal') ?></span><span class="mono" id="posSubtotal">$0.00</span></div>
      <div class="tot-row">
        <span><?= __('discount') ?></span>
        <div style="display:flex;align-items:center;gap:5px">
          <input type="number" class="form-dark" id="posDiscount" style="width:60px;height:24px;padding:0 6px;font-size:11px;text-align:right" value="0" min="0" oninput="updateTotals()">
          <span style="font-size:11px;color:var(--t3)">%</span>
        </div>
      </div>
      <div class="tot-row"><span><?= __('tax') ?> (14%)</span><span class="mono" id="posTax">$0.00</span></div>
      <div class="tot-row grand"><span><?= __('total') ?></span><span class="grand-amt" id="posTotal">$0.00</span></div>
      <div class="row g-2 mt-1">
        <div class="col-4"><button class="btn-ghost w-100 justify-content-center" style="font-size:11px;padding:7px 4px" id="payBtn-cash" onclick="setPayMethod('cash')"><i class="bi bi-cash"></i> <?= __('cash') ?></button></div>
        <div class="col-4"><button class="btn-ghost w-100 justify-content-center" style="font-size:11px;padding:7px 4px" id="payBtn-card" onclick="setPayMethod('card')"><i class="bi bi-credit-card"></i> <?= __('card') ?></button></div>
        <div class="col-4"><button class="btn-ghost w-100 justify-content-center" style="font-size:11px;padding:7px 4px" id="payBtn-transfer" onclick="setPayMethod('transfer')"><i class="bi bi-phone"></i> <?= __('transfer') ?></button></div>
      </div>
      <button class="checkout-btn" id="checkoutBtn" onclick="checkout()">
        <i class="bi bi-bag-check-fill"></i> <?= __('complete_sale') ?> — <span id="posTotalBtn">$0.00</span>
      </button>
    </div>
  </div>
</div>
