<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
/* ── Toast ── */
#toast-container {
    position:fixed; bottom:28px; right:28px; z-index:99999;
    display:flex; flex-direction:column; gap:10px; pointer-events:none;
}
.toast {
    display:flex; align-items:flex-start; gap:12px;
    background:#1a1a1a; color:#fff;
    padding:14px 18px; border-radius:10px;
    min-width:300px; max-width:380px;
    box-shadow:0 8px 32px rgba(0,0,0,.28);
    pointer-events:all; cursor:pointer;
    animation:toastIn .35s cubic-bezier(.34,1.56,.64,1) both;
    border-left:4px solid #EE4D2D;
}
.toast.success { border-left-color:#26AA99; }
.toast.error   { border-left-color:#E53935; }
.toast.warning { border-left-color:#f5a623; }
.toast-icon  { font-size:18px; flex-shrink:0; margin-top:1px; }
.toast-body  { flex:1; }
.toast-title { font-size:13px; font-weight:700; margin-bottom:2px; }
.toast-msg   { font-size:12px; color:rgba(255,255,255,.7); line-height:1.4; }
.toast-close { background:none; border:none; color:rgba(255,255,255,.4); cursor:pointer; font-size:16px; padding:0; align-self:flex-start; }
.toast.hiding { animation:toastOut .3s ease forwards; }
@keyframes toastIn  { from{opacity:0;transform:translateX(60px) scale(.92)} to{opacity:1;transform:none} }
@keyframes toastOut { to{opacity:0;transform:translateX(60px) scale(.92)} }

/* ── Order Status Badge ── */
.status-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700;
    text-transform:uppercase; letter-spacing:.6px;
}
.status-Delivered  { background:#e8f8f6; color:#26AA99; }
.status-Pending    { background:#fff8e1; color:#f59e0b; }
.status-Processing { background:#e3f2fd; color:#2563EB; }
.status-Shipped    { background:#f3e8ff; color:#7c3aed; }
.status-Cancelled  { background:#ffebee; color:#E53935; }

/* ── Review Modal ── */
#reviewModal {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,.6); backdrop-filter:blur(6px);
    align-items:center; justify-content:center; z-index:9999;
}
#reviewModal.show { display:flex; }
.review-modal-box {
    background:#fff; width:480px; max-height:92vh; overflow-y:auto;
    border-radius:18px; box-shadow:0 24px 80px rgba(0,0,0,.22);
    animation:popIn .35s cubic-bezier(.34,1.56,.64,1) both;
    overflow:hidden;
}
.review-modal-header {
    background:linear-gradient(135deg,#EE4D2D,#ff7a57);
    padding:24px 28px 20px; color:#fff; position:relative;
}
.review-modal-header h3 { font-size:20px; font-weight:800; margin-bottom:4px; }
.review-modal-header p  { font-size:13px; opacity:.85; }
.review-modal-close {
    position:absolute; top:16px; right:18px;
    background:rgba(255,255,255,.2); border:none; color:#fff;
    width:30px; height:30px; border-radius:50%; cursor:pointer;
    font-size:16px; display:flex; align-items:center; justify-content:center;
    transition:background .15s;
}
.review-modal-close:hover { background:rgba(255,255,255,.35); }
.review-modal-body { padding:24px 28px; }

/* ── Star Picker ── */
.star-picker { display:flex; gap:6px; margin-bottom:6px; }
.star-picker input[type=radio] { display:none; }
.star-picker label {
    font-size:32px; cursor:pointer; color:#ddd;
    transition:transform .1s, color .15s;
    line-height:1;
}
.star-picker:hover label               { color:#fbbf24; }
.star-picker label:hover ~ label       { color:#ddd; }
.star-picker input:checked ~ label     { color:#ddd; }
.star-picker label:hover,
.star-picker label:hover ~ label + label + label + label,
.star-picker input:checked + label     { color:#fbbf24; }
/* Simpler reverse approach */
.star-row { display:flex; flex-direction:row-reverse; gap:4px; width:fit-content; }
.star-row input { display:none; }
.star-row label { font-size:34px; cursor:pointer; color:#e0e0e0; transition:color .1s; }
.star-row label:hover,
.star-row label:hover ~ label,
.star-row input:checked ~ label { color:#fbbf24; }
.star-label { font-size:13px; color:#888; margin-top:4px; min-height:18px; }

/* ── Proof Upload ── */
.proof-zone {
    border:2px dashed #ffd5cc; border-radius:10px;
    padding:18px; text-align:center; background:#fff9f8;
    transition:border-color .2s, background .2s; cursor:pointer;
}
.proof-zone:hover { border-color:#EE4D2D; background:#fff5f3; }
.proof-zone.optional { border-color:#e0e0e0; background:#fafafa; }
.proof-zone.optional:hover { border-color:#aaa; background:#f5f5f5; }
.proof-zone input[type=file] { display:none; }
.proof-zone-icon { font-size:28px; margin-bottom:6px; }
.proof-zone p { font-size:13px; color:#888; margin:0; line-height:1.5; }
.proof-zone strong { color:#EE4D2D; }
.proof-zone.optional strong { color:#555; }

/* ── Submit Button ── */
.btn-submit-review {
    width:100%; background:linear-gradient(135deg,#EE4D2D,#ff6b47);
    color:#fff; border:none; padding:14px; border-radius:8px;
    font-size:15px; font-weight:700; cursor:pointer;
    box-shadow:0 4px 14px rgba(238,77,45,.3);
    transition:all .2s; letter-spacing:.3px;
}
.btn-submit-review:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(238,77,45,.4); }
.btn-cancel-review {
    width:100%; background:#f5f5f5; color:#555; border:none;
    padding:13px; border-radius:8px; font-size:14px; font-weight:600;
    cursor:pointer; transition:background .15s;
}
.btn-cancel-review:hover { background:#eee; }

/* ── Review Success Overlay ── */
#reviewSuccess {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,.6); backdrop-filter:blur(6px);
    align-items:center; justify-content:center; z-index:99999;
}
#reviewSuccess.show { display:flex; }
.review-success-box {
    background:#fff; border-radius:18px; padding:44px 36px;
    max-width:380px; width:90%; text-align:center;
    box-shadow:0 24px 80px rgba(0,0,0,.2);
    animation:popIn .35s cubic-bezier(.34,1.56,.64,1) both;
}
.review-tick {
    width:72px; height:72px; border-radius:50%;
    background:linear-gradient(135deg,#26AA99,#1d8a7b);
    display:flex; align-items:center; justify-content:center;
    margin:0 auto 20px; box-shadow:0 8px 24px rgba(38,170,153,.3);
}
.review-tick svg { width:36px; height:36px; color:#fff; stroke-width:3; }

@keyframes popIn { from{opacity:0;transform:scale(.85)} to{opacity:1;transform:scale(1)} }

/* ── Cancel Order Modal ── */
#cancelModal {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,.6); backdrop-filter:blur(6px);
    align-items:center; justify-content:center; z-index:9999;
}
#cancelModal.show { display:flex; }
.cancel-modal-box {
    background:#fff; width:460px; max-width:94vw;
    border-radius:18px; padding:36px 32px;
    box-shadow:0 24px 80px rgba(0,0,0,.22);
    animation:popIn .35s cubic-bezier(.34,1.56,.64,1) both;
    position:relative;
}
.cancel-reason-select {
    width:100%; border:1.5px solid #e0e0e0; border-radius:8px;
    padding:11px 14px; font-size:13px; color:#333;
    font-family:inherit; outline:none; background:#fafafa;
    margin-bottom:14px; cursor:pointer; appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23999' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 14px center;
    padding-right:36px;
}
.cancel-reason-select:focus { border-color:#EE4D2D; }
.cancel-other-textarea {
    width:100%; border:1.5px solid #e0e0e0; border-radius:8px;
    padding:11px 14px; font-size:13px; font-family:inherit;
    resize:vertical; outline:none; box-sizing:border-box; min-height:80px;
}
.cancel-other-textarea:focus { border-color:#EE4D2D; }
.btn-cancel-confirm {
    flex:1; padding:13px; border-radius:8px; font-size:14px;
    font-weight:700; cursor:pointer; border:none;
    background:#E53935; color:#fff; transition:all .15s;
}
.btn-cancel-confirm:hover { background:#c62828; }
.btn-cancel-keep {
    flex:1; padding:13px; border-radius:8px; font-size:14px;
    font-weight:700; cursor:pointer; border:1.5px solid #e0e0e0;
    background:#f5f5f5; color:#555; transition:all .15s;
}
.btn-cancel-keep:hover { background:#eee; }

/* ── Order Cards ── */
.order-card {
    background:#fff; margin-bottom:16px; border-radius:10px;
    box-shadow:0 2px 12px rgba(0,0,0,.07); overflow:hidden;
    border:1px solid #f0f0f0;
}
.order-card-header {
    padding:14px 20px; border-bottom:1px solid #f5f5f5;
    display:flex; justify-content:space-between; align-items:center;
    background:#fafafa;
}
.order-item-row {
    padding:16px 20px; display:flex; gap:16px; align-items:center;
    border-bottom:1px solid #f9f9f9; transition:background .15s;
}
.order-item-row:hover { background:#fffaf9; }
.order-item-row:last-child { border-bottom:none; }
.reviewed-badge {
    display:inline-flex; align-items:center; gap:5px;
    background:#e8f8f6; color:#26AA99; font-size:12px; font-weight:700;
    padding:6px 12px; border-radius:999px;
}
.rate-btn {
    background:linear-gradient(135deg,#EE4D2D,#ff6b47); color:#fff;
    border:none; padding:8px 16px; border-radius:6px;
    font-size:13px; font-weight:700; cursor:pointer;
    box-shadow:0 3px 10px rgba(238,77,45,.25);
    transition:all .15s; display:inline-flex; align-items:center; gap:6px;
    white-space:nowrap;
}
.rate-btn:hover { transform:translateY(-1px); box-shadow:0 5px 14px rgba(238,77,45,.35); }
</style>

<div id="toast-container"></div>

<!-- Review Modal -->
<div id="reviewModal">
    <div class="review-modal-box">
        <div class="review-modal-header">
            <button class="review-modal-close" onclick="closeReviewModal()">×</button>
            <h3>Rate This Product</h3>
            <p>Only verified buyers who received this order can review.</p>
        </div>
        <div class="review-modal-body">
            <form action="<?= base_url('/account/submit-review') ?>" method="POST" enctype="multipart/form-data" id="reviewForm">
                <input type="hidden" name="product_id" id="modal_product_id">
                <input type="hidden" name="order_id"   id="modal_order_id">

                <!-- Star Rating -->
                <div style="margin-bottom:20px;">
                    <label style="display:block; margin-bottom:10px; font-weight:700; font-size:14px; color:#333;">Your Rating</label>
                    <div class="star-row" id="starRow">
                        <input type="radio" name="rating" id="s5" value="5" checked>
                        <label for="s5" title="Excellent">★</label>
                        <input type="radio" name="rating" id="s4" value="4">
                        <label for="s4" title="Good">★</label>
                        <input type="radio" name="rating" id="s3" value="3">
                        <label for="s3" title="Fair">★</label>
                        <input type="radio" name="rating" id="s2" value="2">
                        <label for="s2" title="Poor">★</label>
                        <input type="radio" name="rating" id="s1" value="1">
                        <label for="s1" title="Terrible">★</label>
                    </div>
                    <p class="star-label" id="starLabel">⭐ Excellent — You loved it!</p>
                </div>

                <!-- Comment -->
                <div style="margin-bottom:20px;">
                    <label style="display:block; margin-bottom:8px; font-weight:700; font-size:14px; color:#333;">Your Review</label>
                    <textarea name="comment" id="reviewComment" rows="3"
                        style="width:100%; padding:12px 14px; border:1.5px solid #e8e8e8; border-radius:8px; font-size:14px; font-family:inherit; resize:vertical; outline:none; transition:border .2s; line-height:1.5;"
                        placeholder="What did you think about this product? Be honest and helpful!"
                        onfocus="this.style.borderColor='#EE4D2D'"
                        onblur="this.style.borderColor='#e8e8e8'"></textarea>
                    <p style="font-size:11px; color:#bbb; margin-top:4px; text-align:right;"><span id="charCount">0</span> characters</p>
                </div>

                <!-- Photo / Video Proof -->
                <div style="margin-bottom:22px;">
                    <label style="display:block; margin-bottom:8px; font-weight:700; font-size:14px; color:#333;" id="proofLabel">
                        📷 Photo / Video Proof <span id="proofRequired" style="color:#EE4D2D; font-size:12px; font-weight:600;">*Required for 5-star</span>
                    </label>
                    <div class="proof-zone" id="proofZone" onclick="document.getElementById('review_media').click()">
                        <div class="proof-zone-icon">📸</div>
                        <p><strong>Click to upload</strong> or drag & drop here</p>
                        <p style="margin-top:4px;">Photo or video of the item you received</p>
                        <p style="margin-top:4px; font-size:11px; color:#ccc;">JPG, PNG, GIF, MP4 · Max 10MB each</p>
                        <input type="file" name="review_media[]" id="review_media" accept="image/*,video/*" multiple onchange="handleFileSelect(this)">
                    </div>
                    <div id="filePreview" style="display:none; margin-top:10px; display:flex; gap:8px; flex-wrap:wrap;"></div>
                </div>

                <div style="display:flex; flex-direction:column; gap:10px;">
                    <button type="submit" class="btn-submit-review">Submit Verified Review</button>
                    <button type="button" class="btn-cancel-review" onclick="closeReviewModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Review Submitted Success -->
<div id="reviewSuccess">
    <div class="review-success-box">
        <div class="review-tick">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h2 style="font-size:22px; font-weight:800; margin-bottom:8px;">Review Submitted!</h2>
        <p style="font-size:14px; color:#757575; line-height:1.6; margin-bottom:24px;">Thank you for your verified review. It helps other buyers make better decisions.</p>
        <button onclick="document.getElementById('reviewSuccess').classList.remove('show'); window.location.reload();"
                style="background:linear-gradient(135deg,#EE4D2D,#ff6b47); color:#fff; border:none; padding:12px 32px; border-radius:8px; font-weight:700; cursor:pointer; font-size:14px;">
            Done
        </button>
    </div>
</div>

<!-- Cancel Order Modal -->
<div id="cancelModal">
    <div class="cancel-modal-box">
        <button onclick="closeCancelModal()" style="position:absolute;top:14px;right:16px;background:none;border:none;font-size:22px;color:#bbb;cursor:pointer;line-height:1;">×</button>

        <div style="width:60px;height:60px;border-radius:50%;background:#ffebee;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <i data-lucide="x-circle" style="width:28px;height:28px;color:#E53935;"></i>
        </div>

        <h3 style="font-size:20px;font-weight:800;color:#1a1a1a;text-align:center;margin-bottom:6px;">Cancel This Order?</h3>
        <p style="font-size:13px;color:#888;text-align:center;margin-bottom:24px;line-height:1.6;">This cannot be undone. Please tell us why you're cancelling.</p>

        <input type="hidden" id="cancel_order_id">

        <label style="font-size:13px;font-weight:700;color:#444;display:block;margin-bottom:8px;">
            Reason for cancellation <span style="color:#E53935;">*</span>
        </label>
        <select id="cancel-reason-select" class="cancel-reason-select">
            <option value="">— Select a reason —</option>
            <option value="I changed my mind">🙅 I changed my mind</option>
            <option value="I ordered by mistake">😬 I ordered by mistake</option>
            <option value="Found a better price elsewhere">💸 Found a better price elsewhere</option>
            <option value="Delivery time is too long">🕐 Delivery time is too long</option>
            <option value="Incorrect item ordered">📦 Incorrect item ordered</option>
            <option value="Payment issue">💳 Payment issue</option>
            <option value="Other">✏️ Other (please describe)</option>
        </select>

        <div id="cancel-other-wrap" style="display:none;margin-bottom:14px;">
            <label style="font-size:13px;font-weight:700;color:#444;display:block;margin-bottom:6px;">Please describe your reason</label>
            <textarea id="cancel-other-text" class="cancel-other-textarea" maxlength="300" placeholder="Tell us more..."></textarea>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px;">
            <button class="btn-cancel-keep" onclick="closeCancelModal()">Keep Order</button>
            <button class="btn-cancel-confirm" id="cancel-submit-btn" onclick="submitCancelOrder()">Confirm Cancellation</button>
        </div>
    </div>
</div>

<div style="max-width:1000px; margin:28px auto; padding:0 20px; font-family:'Plus Jakarta Sans',sans-serif;">

    <!-- Flash Messages -->
    <?php if(session()->getFlashdata('success')): ?>
    <div style="background:#e8f8f6; border:1.5px solid #26AA99; border-radius:10px; padding:14px 18px; margin-bottom:20px; display:flex; align-items:center; gap:10px; color:#1d8a7b; font-size:14px; font-weight:600;">
        <i data-lucide="check-circle" style="width:18px;flex-shrink:0;"></i>
        <?= session()->getFlashdata('success') ?>
    </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
    <div style="background:#ffebee; border:1.5px solid #E53935; border-radius:10px; padding:14px 18px; margin-bottom:20px; display:flex; align-items:center; gap:10px; color:#C62828; font-size:14px; font-weight:600;">
        <i data-lucide="alert-circle" style="width:18px;flex-shrink:0;"></i>
        <?= session()->getFlashdata('error') ?>
    </div>
    <?php endif; ?>

    <h2 style="font-size:20px; font-weight:700; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
        <i data-lucide="package" style="color:var(--orange); width:22px;"></i> My Purchases
    </h2>

    <?php if(empty($purchase_groups)): ?>
        <div style="background:#fff; padding:80px 60px; text-align:center; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,.07);">
            <i data-lucide="shopping-bag" style="width:56px;height:56px;margin-bottom:16px;opacity:.15;display:block;margin-left:auto;margin-right:auto;"></i>
            <p style="font-size:15px; font-weight:600; color:#bbb; margin-bottom:6px;">No orders yet</p>
            <a href="<?= base_url('/') ?>" style="font-size:13px; color:var(--orange); font-weight:700;">Start Shopping →</a>
        </div>
    <?php else: foreach($purchase_groups as $orderId => $group): 
        $status = $group['info']['status'];
    ?>
        <div class="order-card">
            <div class="order-card-header">
                <div style="display:flex; align-items:center; gap:10px;">
                    <i data-lucide="receipt" style="width:15px; color:#aaa;"></i>
                    <span style="font-size:13px; font-weight:700; color:#555;">Order</span>
                    <span style="font-size:13px; font-weight:800; color:#222;">#<?= str_pad($orderId, 6, '0', STR_PAD_LEFT) ?></span>
                    <span style="font-size:12px; color:#bbb;">·</span>
                    <span style="font-size:12px; color:#aaa;"><?= date('M d, Y', strtotime($group['info']['date'])) ?></span>
                </div>
                <span class="status-badge status-<?= $status ?>">
                    <?php
                    $icons = ['Delivered'=>'✓','Pending'=>'⏳','Processing'=>'⚙️','Shipped'=>'🚚','Cancelled'=>'✕'];
                    echo ($icons[$status] ?? '•') . ' ' . $status;
                    ?>
                </span>
            </div>

            <?php foreach($group['items'] as $item): ?>
                <div class="order-item-row">
                    <img src="<?= base_url('uploads/products/'.$item['primary_img_url']) ?>"
                         style="width:72px; height:72px; object-fit:cover; border-radius:8px; border:1px solid #eee; flex-shrink:0;"
                         onerror="this.src='https://via.placeholder.com/72?text=?'">
                    <div style="flex:1; min-width:0;">
                        <p style="font-size:14px; color:#222; font-weight:600; margin-bottom:5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= esc($item['name']) ?></p>
                        <p style="font-size:14px; color:var(--orange); font-weight:700;">₱<?= number_format($item['price'], 2) ?></p>
                    </div>
                    
                    <?php if($status === 'Delivered'): ?>
                        <?php if($item['has_reviewed']): ?>
                            <span class="reviewed-badge">
                                <i data-lucide="star" style="width:12px;fill:#26AA99;stroke:#26AA99;"></i> Reviewed
                            </span>
                        <?php else: ?>
                            <button class="rate-btn" onclick="openReviewModal(<?= $item['product_id'] ?>, <?= $orderId ?>)">
                                <i data-lucide="star" style="width:13px;"></i> Rate Product
                            </button>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div style="padding:12px 20px; background:#fafafa; display:flex; justify-content:space-between; align-items:center;">
                <div style="display:flex; align-items:center; gap:12px;">
                    <span style="font-size:12px; color:#aaa;">
                        <?= count($group['items']) ?> item(s)
                    </span>
                    <?php if(in_array($status, ['Pending', 'Processing'])): ?>
                        <button onclick="openCancelModal(<?= $orderId ?>)"
                            style="background:none;border:1.5px solid #E53935;color:#E53935;padding:5px 12px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:all .15s;"
                            onmouseover="this.style.background='#ffebee'" onmouseout="this.style.background='none'">
                            <i data-lucide="x-circle" style="width:13px;"></i> Cancel Order
                        </button>
                    <?php elseif($status === 'Cancelled' && !empty($group['info']['cancel_reason'])): ?>
                        <span style="font-size:12px;color:#E53935;display:inline-flex;align-items:center;gap:4px;">
                            <i data-lucide="info" style="width:12px;"></i>
                            Reason: <em><?= esc($group['info']['cancel_reason']) ?></em>
                        </span>
                    <?php endif; ?>
                </div>
                <span style="font-size:14px; font-weight:800; color:#333;">
                    Total: <span style="color:var(--orange);">₱<?= number_format($group['info']['total'], 2) ?></span>
                </span>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>

<script>
lucide.createIcons();

/* ── Toast ── */
function showToast(type, title, msg) {
    const icons = {success:'✅',error:'❌',warning:'⚠️',info:'ℹ️'};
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

/* ── Star Labels ── */
const starLabels = {5:'⭐ Excellent — You loved it!', 4:'👍 Good — Worth it!', 3:'😐 Fair — It was okay.', 2:'👎 Poor — Disappointed.', 1:'😡 Terrible — Very bad.'};
document.querySelectorAll('.star-row input').forEach(inp => {
    inp.addEventListener('change', () => {
        const v = parseInt(inp.value);
        document.getElementById('starLabel').textContent = starLabels[v] || '';
        toggleProofField(v);
    });
});

function toggleProofField(rating) {
    const zone = document.getElementById('proofZone');
    const req  = document.getElementById('proofRequired');
    if (parseInt(rating) === 5) {
        zone.classList.remove('optional');
        req.style.display = 'inline';
    } else {
        zone.classList.add('optional');
        req.style.display = 'none';
        document.getElementById('proofRequired').previousSibling && null;
    }
    // update label
    const lbl = document.getElementById('proofLabel');
    if (parseInt(rating) === 5) {
        lbl.childNodes[0].textContent = '📷 Photo / Video Proof ';
    } else {
        lbl.childNodes[0].textContent = '📷 Add Photo / Video ';
        req.textContent = '(Optional)';
        req.style.color = '#aaa';
    }
    // reset required tag on switch back to 5
    if (parseInt(rating) === 5) { req.textContent = '*Required for 5-star'; req.style.color = '#EE4D2D'; }
}

/* ── Char Counter ── */
document.getElementById('reviewComment').addEventListener('input', function() {
    document.getElementById('charCount').textContent = this.value.length;
});

/* ── File Preview ── */
function handleFileSelect(input) {
    const preview = document.getElementById('filePreview');
    preview.innerHTML = '';
    if (!input.files.length) { preview.style.display = 'none'; return; }
    preview.style.display = 'flex';
    Array.from(input.files).forEach(file => {
        const wrap = document.createElement('div');
        wrap.style.cssText = 'width:64px;height:64px;border-radius:8px;overflow:hidden;border:2px solid #ffd5cc;position:relative;flex-shrink:0;';
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
            img.src = URL.createObjectURL(file);
            wrap.appendChild(img);
        } else {
            wrap.innerHTML = '<div style="width:100%;height:100%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:22px;">🎬</div>';
        }
        preview.appendChild(wrap);
    });
}

/* ── Review Modal ── */
function openReviewModal(prodId, ordId) {
    document.getElementById('modal_product_id').value = prodId;
    document.getElementById('modal_order_id').value   = ordId;
    document.getElementById('reviewComment').value    = '';
    document.getElementById('charCount').textContent  = '0';
    document.getElementById('filePreview').innerHTML  = '';
    document.getElementById('filePreview').style.display = 'none';
    document.getElementById('s5').checked = true;
    document.getElementById('starLabel').textContent  = starLabels[5];
    toggleProofField(5);
    document.getElementById('reviewModal').classList.add('show');
}
function closeReviewModal() {
    document.getElementById('reviewModal').classList.remove('show');
}
/* ── Cancel Order ── */
function openCancelModal(orderId) {
    document.getElementById('cancel_order_id').value = orderId;
    document.getElementById('cancel-reason-select').value = '';
    document.getElementById('cancel-other-wrap').style.display = 'none';
    document.getElementById('cancel-other-text').value = '';
    const btn = document.getElementById('cancel-submit-btn');
    btn.disabled = false;
    btn.textContent = 'Confirm Cancellation';
    document.getElementById('cancelModal').classList.add('show');
}
function closeCancelModal() {
    document.getElementById('cancelModal').classList.remove('show');
}
document.getElementById('cancelModal').addEventListener('click', function(e) {
    if (e.target === this) closeCancelModal();
});
document.getElementById('cancel-reason-select').addEventListener('change', function() {
    document.getElementById('cancel-other-wrap').style.display = this.value === 'Other' ? 'block' : 'none';
});
async function submitCancelOrder() {
    const orderId   = document.getElementById('cancel_order_id').value;
    const selectVal = document.getElementById('cancel-reason-select').value;
    const otherVal  = document.getElementById('cancel-other-text').value.trim();

    if (!selectVal) { showToast('warning', 'Select a reason', 'Please choose why you want to cancel.'); return; }
    if (selectVal === 'Other' && !otherVal) { showToast('warning', 'Describe reason', 'Please describe your reason.'); return; }

    const reason = selectVal === 'Other' ? otherVal : selectVal;
    const btn = document.getElementById('cancel-submit-btn');
    btn.disabled = true;
    btn.textContent = 'Cancelling...';

    try {
        const res  = await fetch('<?= base_url('account/cancel-order') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ order_id: orderId, reason: reason })
        });
        const data = await res.json();
        if (data.status === 'success') {
            closeCancelModal();
            showToast('success', 'Order Cancelled', 'Your order has been cancelled successfully.');
            setTimeout(() => location.reload(), 1800);
        } else {
            showToast('error', 'Could Not Cancel', data.message || 'Something went wrong.');
            btn.disabled = false;
            btn.textContent = 'Confirm Cancellation';
        }
    } catch(e) {
        showToast('error', 'Connection Error', 'Could not reach the server. Try again.');
        btn.disabled = false;
        btn.textContent = 'Confirm Cancellation';
    }
}

// Close on backdrop click
document.getElementById('reviewModal').addEventListener('click', function(e) {
    if (e.target === this) closeReviewModal();
});
</script>

<?= $this->endSection() ?>