<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
/* ── Toast Notification System ── */
#toast-container {
    position: fixed; bottom: 28px; right: 28px; z-index: 99999;
    display: flex; flex-direction: column; gap: 10px; pointer-events: none;
}
.toast {
    display: flex; align-items: flex-start; gap: 12px;
    background: #1a1a1a; color: #fff;
    padding: 14px 18px; border-radius: 10px;
    min-width: 300px; max-width: 380px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.28);
    pointer-events: all; cursor: pointer;
    animation: toastIn .35s cubic-bezier(.34,1.56,.64,1) both;
    border-left: 4px solid #EE4D2D;
}
.toast.success { border-left-color: #26AA99; }
.toast.error   { border-left-color: #E53935; }
.toast.warning { border-left-color: #f5a623; }
.toast-icon { font-size: 18px; flex-shrink: 0; margin-top: 1px; }
.toast-body { flex: 1; }
.toast-title { font-size: 13px; font-weight: 700; margin-bottom: 2px; }
.toast-msg   { font-size: 12px; color: rgba(255,255,255,.7); line-height: 1.4; }
.toast-close { background: none; border: none; color: rgba(255,255,255,.4); cursor: pointer; font-size: 16px; padding: 0; align-self: flex-start; }
.toast.hiding { animation: toastOut .3s ease forwards; }
@keyframes toastIn  { from { opacity:0; transform: translateX(60px) scale(.92); } to { opacity:1; transform: none; } }
@keyframes toastOut { to   { opacity:0; transform: translateX(60px) scale(.92); } }

/* ── Confirm Dialog ── */
#confirm-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,.55); backdrop-filter: blur(4px);
    align-items: center; justify-content: center; z-index: 99998;
}
#confirm-overlay.show { display: flex; }
.confirm-box {
    background: #fff; border-radius: 16px; padding: 36px 32px;
    max-width: 400px; width: 90%; text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,.2);
    animation: popIn .3s cubic-bezier(.34,1.56,.64,1) both;
}
.confirm-icon-wrap {
    width: 68px; height: 68px; border-radius: 50%;
    background: #fff5f3; display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
}
.confirm-box h3 { font-size: 20px; font-weight: 800; color: #1a1a1a; margin-bottom: 8px; }
.confirm-box p  { font-size: 14px; color: #757575; line-height: 1.6; margin-bottom: 28px; }
.confirm-actions { display: flex; gap: 12px; }
.confirm-actions button {
    flex: 1; padding: 13px; border-radius: 8px; font-size: 14px;
    font-weight: 700; cursor: pointer; border: none; transition: all .15s;
}
.btn-confirm-yes { background: #EE4D2D; color: #fff; }
.btn-confirm-yes:hover { background: #d44000; transform: translateY(-1px); }
.btn-confirm-no  { background: #f5f5f5; color: #444; }
.btn-confirm-no:hover  { background: #eee; }

/* ── Order Success Modal ── */
#orderSuccessModal {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,.6); backdrop-filter: blur(6px);
    align-items: center; justify-content: center; z-index: 99997;
}
#orderSuccessModal.show { display: flex; }
.order-success-box {
    background: #fff; border-radius: 20px;
    padding: 48px 40px; max-width: 440px; width: 90%;
    text-align: center; position: relative; overflow: hidden;
    box-shadow: 0 24px 80px rgba(0,0,0,.2);
    animation: popIn .4s cubic-bezier(.34,1.56,.64,1) both;
}
.order-success-box::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 5px;
    background: linear-gradient(90deg, #EE4D2D, #ff8c69, #26AA99);
}
.success-tick {
    width: 84px; height: 84px; border-radius: 50%;
    background: linear-gradient(135deg, #26AA99, #1d8a7b);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 24px; box-shadow: 0 8px 24px rgba(38,170,153,.35);
    animation: tickPop .5s cubic-bezier(.34,1.56,.64,1) .2s both;
}
.success-tick svg { width: 40px; height: 40px; color: #fff; stroke-width: 3; }
.order-success-box h2 { font-size: 26px; font-weight: 800; color: #1a1a1a; margin-bottom: 6px; }
.order-success-box .subtitle { font-size: 14px; color: #757575; margin-bottom: 20px; line-height: 1.6; }
.order-id-badge {
    display: inline-block; background: #fff5f3; border: 1px solid #ffd5cc;
    color: #EE4D2D; font-weight: 700; font-size: 13px;
    padding: 8px 18px; border-radius: 999px; margin-bottom: 28px;
    letter-spacing: .5px;
}
.order-success-actions { display: flex; gap: 10px; }
.order-success-actions a, .order-success-actions button {
    flex: 1; padding: 13px; border-radius: 8px; font-size: 14px; font-weight: 700;
    cursor: pointer; border: none; text-decoration: none; display: block; transition: all .15s;
}
.btn-shop-more    { background: #EE4D2D; color: #fff; }
.btn-shop-more:hover { background: #d44000; transform: translateY(-1px); }
.btn-my-purchases { background: #f5f5f5; color: #333; }
.btn-my-purchases:hover { background: #eee; }

@keyframes popIn { from { opacity:0; transform: scale(.85); } to { opacity:1; transform: scale(1); } }
@keyframes tickPop { from { opacity:0; transform: scale(0) rotate(-30deg); } to { opacity:1; transform: scale(1) rotate(0); } }

/* ── Address Warning Banner ── */
.addr-banner {
    background: linear-gradient(135deg, #fff8ee, #fff3e0);
    border: 1.5px solid #f5a623; border-radius: 10px;
    padding: 16px 20px; margin-bottom: 20px;
    display: flex; align-items: center; gap: 14px;
}
.addr-banner-icon {
    width: 42px; height: 42px; border-radius: 50%; background: #f5a623;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.addr-banner a { color: #EE4D2D; font-weight: 700; text-decoration: underline; }
</style>

<div id="toast-container"></div>

<!-- Confirm Dialog -->
<div id="confirm-overlay">
    <div class="confirm-box">
        <div class="confirm-icon-wrap">
            <i data-lucide="shopping-bag" style="width:32px;height:32px;color:#EE4D2D;"></i>
        </div>
        <h3>Place this order?</h3>
        <p id="confirm-details">Review your items before confirming. This action cannot be undone.</p>
        <div class="confirm-actions">
            <button class="btn-confirm-no"  onclick="confirmResolve(false)">Cancel</button>
            <button class="btn-confirm-yes" onclick="confirmResolve(true)">Place Order</button>
        </div>
    </div>
</div>

<!-- Order Success Modal -->
<div id="orderSuccessModal">
    <div class="order-success-box">
        <div class="success-tick">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h2>Order Placed! 🎉</h2>
        <p class="subtitle">Your order has been successfully placed.<br>Track it anytime under <strong>My Purchases</strong>.</p>
        <div class="order-id-badge" id="modal-order-id">ORD-XXXXXXXX</div>
        <div class="order-success-actions">
            <button class="btn-shop-more" onclick="window.location.href='<?= base_url('/') ?>'">Continue Shopping</button>
            <a href="<?= base_url('/account') ?>" class="btn-my-purchases">My Purchases</a>
        </div>
    </div>
</div>

<div style="max-width: 1200px; margin: 28px auto; padding: 0 20px; font-family: 'Plus Jakarta Sans', sans-serif;">
    <h2 style="font-size: 20px; font-weight: 700; color: #222; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i data-lucide="shopping-cart" style="color: var(--orange);"></i> My Shopping Cart
    </h2>

    <?php if(!($has_address ?? true)): ?>
    <div class="addr-banner">
        <div class="addr-banner-icon">
            <i data-lucide="map-pin" style="width:20px;height:20px;color:#fff;"></i>
        </div>
        <div>
            <strong style="font-size:14px;color:#7a4e00;display:block;margin-bottom:3px;">No delivery address found</strong>
            <span style="font-size:13px;color:#9a6200;">You need to add a delivery address before placing an order. 
            <a href="<?= base_url('/account') ?>">Add Address →</a></span>
        </div>
    </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 20px; align-items: start;">
        
        <div style="background: var(--white); border-radius: var(--radiusMd); box-shadow: var(--shadow); overflow: hidden;">
            <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 50px; padding: 15px 20px; border-bottom: 1px solid #eee; font-size: 13px; color: var(--grayText); font-weight: 600; text-transform: uppercase; letter-spacing: .4px;">
                <span>Product</span>
                <span style="text-align: center;">Unit Price</span>
                <span style="text-align: center;">Quantity</span>
                <span style="text-align: center;">Total Price</span>
                <span></span>
            </div>

            <?php if(empty($cart_items)): ?>
                <div style="padding: 80px 60px; text-align: center; color: var(--grayText);">
                    <i data-lucide="shopping-bag" style="width: 56px; height: 56px; margin-bottom: 14px; opacity: 0.2; display:block; margin-left:auto; margin-right:auto;"></i>
                    <p style="font-size:15px; font-weight:600; color:#bbb; margin-bottom:6px;">Your cart is empty</p>
                    <a href="<?= base_url('/') ?>" style="font-size:13px; color:var(--orange); font-weight:600;">Start Shopping →</a>
                </div>
            <?php else: foreach($cart_items as $item): 
                $item_total = $item['price'] * $item['quantity'];
            ?>
                <div class="cart-row" data-product-id="<?= $item['product_id'] ?>" data-price="<?= $item['price'] ?>" data-stock="<?= $item['stock'] ?>" style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 50px; padding: 20px; align-items: center; border-bottom: 1px solid #f5f5f5; transition: background .15s;">
                    
                    <div style="display: flex; gap: 14px; align-items: center;">
                        <img src="<?= base_url('uploads/products/' . $item['primary_img_url']) ?>" 
                             style="width: 72px; height: 72px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; flex-shrink:0;"
                             onerror="this.src='https://via.placeholder.com/80?text=No+Image'">
                        <span style="font-size: 14px; color: var(--text); font-weight:500; line-height:1.4;"><?= esc($item['name']) ?></span>
                    </div>

                    <div style="text-align: center; font-size: 14px; color: #555;">₱<?= number_format($item['price'], 2) ?></div>
                    
                    <div style="display: flex; justify-content: center;">
                        <div style="display: inline-flex; border: 1.5px solid #e0e0e0; border-radius: 6px; overflow:hidden;">
                            <button onclick="adjustQty(this, -1)" style="width: 30px; height: 30px; border: none; background: #fafafa; cursor: pointer; border-right: 1.5px solid #e0e0e0; display:flex;align-items:center;justify-content:center; transition:background .1s;" onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='#fafafa'">
                                <i data-lucide="minus" style="width: 13px;"></i>
                            </button>
                            <input type="text" value="<?= $item['quantity'] ?>" readonly style="width: 38px; height: 30px; text-align: center; border: none; font-size: 14px; color: #222; font-weight:600; background:#fff;">
                            <button onclick="adjustQty(this, 1)" style="width: 30px; height: 30px; border: none; background: #fafafa; cursor: pointer; border-left: 1.5px solid #e0e0e0; display:flex;align-items:center;justify-content:center; transition:background .1s;" onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='#fafafa'">
                                <i data-lucide="plus" style="width: 13px;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="item-total" style="text-align: center; color: var(--orange); font-weight: 700; font-size: 15px;">₱<?= number_format($item_total, 2) ?></div>
                    
                    <div style="text-align: center;">
                        <button onclick="removeItem(this, '<?= base_url('cart/delete/' . $item['product_id']) ?>')" 
                                style="background:none; border:none; cursor:pointer; color:#ccc; padding:6px; border-radius:6px; transition:all .15s;"
                                onmouseover="this.style.color='#E53935';this.style.background='#ffebee'"
                                onmouseout="this.style.color='#ccc';this.style.background='none'">
                            <i data-lucide="trash-2" style="width: 18px;"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        </div>

        <!-- Order Summary -->
        <div style="background: var(--white); border-radius: var(--radiusMd); padding: 24px; box-shadow: var(--shadow); position: sticky; top: 76px;">
            <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 20px; color: #222; display:flex;align-items:center;gap:8px;">
                <i data-lucide="receipt" style="width:18px;color:var(--orange);"></i> Order Summary
            </h3>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; color: var(--grayText);">
                <span>Subtotal</span>
                <span id="summary-subtotal" style="font-weight:600;color:#333;">₱<?= number_format($total_amount ?? 0, 2) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 18px; font-size: 14px; color: var(--grayText);">
                <span>Shipping Fee</span>
                <span style="color: #26AA99; font-weight: 700; background:#e8f8f6; padding:2px 10px; border-radius:20px; font-size:12px;">FREE</span>
            </div>
            <div style="border-top: 2px dashed #f0f0f0; padding-top: 16px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px;">
                <span style="font-weight: 700; font-size:15px;">Grand Total</span>
                <span id="summary-total" style="font-size: 24px; color: var(--orange); font-weight: 800;">₱<?= number_format($total_amount ?? 0, 2) ?></span>
            </div>

            <?php if($has_address ?? true): ?>
            <button onclick="handleCheckout()" id="checkout-btn"
                    style="width: 100%; background: linear-gradient(135deg, #EE4D2D, #ff6b47); color: white; border: none; padding: 15px; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; letter-spacing:.3px; box-shadow: 0 4px 14px rgba(238,77,45,.35); transition: all .2s;"
                    onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(238,77,45,.45)'"
                    onmouseout="this.style.transform='none';this.style.boxShadow='0 4px 14px rgba(238,77,45,.35)'">
                PROCEED TO CHECKOUT
            </button>
            <?php else: ?>
            <a href="<?= base_url('/account') ?>"
               style="display:flex; align-items:center; justify-content:center; gap:8px; width:100%; background:#f5a623; color:white; border:none; padding:15px; border-radius:8px; font-size:14px; font-weight:700; cursor:pointer; text-decoration:none; box-sizing:border-box;">
                <i data-lucide="map-pin" style="width:16px;"></i> Add Delivery Address First
            </a>
            <?php endif; ?>

            <p style="font-size:11px; color:#bbb; text-align:center; margin-top:12px; display:flex;align-items:center;justify-content:center;gap:4px;">
                <i data-lucide="shield-check" style="width:12px;color:#26AA99;"></i> Secure checkout · Verified buyers only
            </p>
        </div>
    </div>
</div>

<!-- Remove Item Confirm Dialog -->
<div id="remove-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); backdrop-filter:blur(4px); align-items:center; justify-content:center; z-index:99998;">
    <div class="confirm-box">
        <div class="confirm-icon-wrap" style="background:#ffebee;">
            <i data-lucide="trash-2" style="width:28px;height:28px;color:#E53935;"></i>
        </div>
        <h3>Remove item?</h3>
        <p>This item will be removed from your cart.</p>
        <div class="confirm-actions">
            <button class="btn-confirm-no" onclick="removeResolve(false)">Keep it</button>
            <button class="btn-confirm-yes" style="background:#E53935;" onclick="removeResolve(true)">Remove</button>
        </div>
    </div>
</div>

<script>
lucide.createIcons();

/* ── Toast System ── */
function showToast(type, title, msg) {
    const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
    const c = document.getElementById('toast-container');
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<span class="toast-icon">${icons[type]||'💬'}</span>
        <div class="toast-body"><div class="toast-title">${title}</div><div class="toast-msg">${msg}</div></div>
        <button class="toast-close" onclick="dismissToast(this.parentElement)">×</button>`;
    c.appendChild(t);
    t.onclick = () => dismissToast(t);
    setTimeout(() => dismissToast(t), 5000);
}
function dismissToast(t) {
    if (!t || t.classList.contains('hiding')) return;
    t.classList.add('hiding');
    setTimeout(() => t.remove(), 300);
}

/* ── Confirm Dialog ── */
let confirmResolve = null;
function showConfirm(details) {
    document.getElementById('confirm-details').textContent = details || 'Are you sure you want to place this order?';
    document.getElementById('confirm-overlay').classList.add('show');
    return new Promise(res => { confirmResolve = (v) => { document.getElementById('confirm-overlay').classList.remove('show'); res(v); }; });
}

/* ── Remove Item Confirm ── */
let removeResolve = null, pendingRemoveUrl = null;
function removeItem(btn, url) {
    pendingRemoveUrl = url;
    document.getElementById('remove-overlay').style.display = 'flex';
    removeResolve = (yes) => {
        document.getElementById('remove-overlay').style.display = 'none';
        if (yes) window.location.href = url;
    };
}

/* ── Qty Adjust ── */
function formatPHP(amount) { return '₱' + amount.toLocaleString('en-PH', {minimumFractionDigits: 2}); }

async function adjustQty(button, amt) {
    const row = button.closest('.cart-row');
    const input = row.querySelector('input');
    const maxStock = parseInt(row.getAttribute('data-stock'));
    let next = parseInt(input.value) + amt;
    if (next < 1) { showToast('warning', 'Minimum quantity', 'Quantity cannot be less than 1.'); return; }
    if (next > maxStock) { showToast('warning', 'Out of stock', `Only ${maxStock} unit(s) available.`); return; }
    input.value = next;
    try {
        await fetch('<?= base_url('api/cart/update') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ product_id: row.getAttribute('data-product-id'), quantity: next })
        });
        recalculatePageTotals();
    } catch (e) { window.location.reload(); }
}

function recalculatePageTotals() {
    let grandTotal = 0;
    document.querySelectorAll('.cart-row').forEach(row => {
        const rowTotal = parseFloat(row.getAttribute('data-price')) * parseInt(row.querySelector('input').value);
        row.querySelector('.item-total').innerText = formatPHP(rowTotal);
        grandTotal += rowTotal;
    });
    document.getElementById('summary-subtotal').innerText = formatPHP(grandTotal);
    document.getElementById('summary-total').innerText = formatPHP(grandTotal);
}

/* ── Checkout ── */
async function handleCheckout() {
    const totalText = document.getElementById('summary-total').innerText.replace(/[₱,]/g,'');
    const total = parseFloat(totalText);
    if (!total || total <= 0) { showToast('warning', 'Cart is empty', 'Add some items before checking out.'); return; }

    const itemCount = document.querySelectorAll('.cart-row').length;
    const confirmed = await showConfirm(`You have ${itemCount} item(s) totalling ${document.getElementById('summary-total').innerText}. This order will be placed immediately.`);
    if (!confirmed) return;

    const btn = document.getElementById('checkout-btn');
    btn.disabled = true;
    btn.innerHTML = '<span style="opacity:.7;">Processing...</span>';

    try {
        const response = await fetch('<?= base_url('cart/process-checkout') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await response.json();

        if (result.status === 'success') {
            document.getElementById('modal-order-id').textContent = 'ORD-' + String(result.order_id).padStart(6, '0');
            document.getElementById('orderSuccessModal').classList.add('show');
        } else {
            showToast('error', 'Checkout Failed', result.message || 'Something went wrong.');
            btn.disabled = false;
            btn.innerHTML = 'PROCEED TO CHECKOUT';
            if (result.redirect) setTimeout(() => window.location.href = result.redirect, 2500);
        }
    } catch (error) {
        showToast('error', 'Connection Error', 'Could not reach the server. Please try again.');
        btn.disabled = false;
        btn.innerHTML = 'PROCEED TO CHECKOUT';
    }
}
</script>

<?= $this->endSection() ?>