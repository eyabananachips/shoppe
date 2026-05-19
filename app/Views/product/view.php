<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
    :root {
        --orange: #EE4D2D; --orangeHov: #D44000; --bg: #F5F5F5; --white: #FFFFFF;
        --border: #E8E8E8; --grayLight: #F0F0F0; --grayMid: #BDBDBD; --grayText: #757575;
        --text: #212121; --shadow: 0 2px 8px rgba(0,0,0,0.08); --radiusMd: 6px;
    }
    .qty-btn { width: 34px; height: 34px; background: var(--grayLight); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; }
    .action-btn { font-weight: 600; font-size: 14px; padding: 10px 22px; cursor: pointer; transition: all .15s; border-radius: 3px; display: inline-flex; align-items: center; gap: 8px; }
    .btn-primary { background: var(--orange); color: white; border: none; }
    .btn-outline { background: white; color: var(--orange); border: 1.5px solid var(--orange); }
    .variant-btn {
        padding: 6px 16px; border: 1.5px solid var(--border); background: var(--white);
        border-radius: 3px; font-size: 13px; cursor: pointer; font-family: inherit;
        color: var(--text); transition: all .15s; font-weight: 500;
    }
    .variant-btn:hover { border-color: var(--orange); color: var(--orange); }
    .variant-btn-active { border-color: var(--orange) !important; color: var(--orange) !important; background: #fff0ee !important; font-weight: 700 !important; }
</style>

<div style="min-height: 100vh; background: var(--bg); width: 100%; padding-top: 1px;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 16px 20px;">
        
        <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--grayText); margin-bottom: 14px;">
            <a href="<?= base_url('/') ?>" style="color: var(--orange); text-decoration: none; display: flex; align-items: center; gap: 3px;">
                <i data-lucide="arrow-left" style="width: 13px;"></i> Home
            </a>
            <i data-lucide="chevron-right" style="width: 12px;"></i>
            <span>Product</span>
            <i data-lucide="chevron-right" style="width: 12px;"></i>
            <span style="color: var(--text);"><?= esc($product['name']) ?></span>
        </div>

        <div style="background: var(--white); border-radius: var(--radiusMd); padding: 24px 28px; box-shadow: var(--shadow); display: grid; grid-template-columns: 320px 1fr 260px; gap: 28px;">
            
            <div>
                <div style="border-radius: var(--radiusMd); overflow: hidden; margin-bottom: 10px; border: 1px solid var(--border);">
                    <img id="mainImg" src="<?= base_url('uploads/products/' . $product['primary_img_url']) ?>" 
                         style="width: 100%; aspect-ratio: 1/1; object-fit: cover; display: block;"
                         onerror="this.src='https://via.placeholder.com/400?text=No+Image'">
                </div>
                <?php
                    $galleryImgs = [];
                    if (!empty($product['gallery_imgs'])) {
                        $decoded = json_decode($product['gallery_imgs'], true);
                        if (is_array($decoded)) $galleryImgs = $decoded;
                    }
                ?>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;" class="img-thumb-row">
                    <!-- Primary image thumbnail -->
                    <img src="<?= base_url('uploads/products/' . $product['primary_img_url']) ?>" 
                         onclick="switchMainImg(this)"
                         style="width: 64px; height: 64px; object-fit: cover; border-radius: 3px; cursor: pointer; border: 2px solid var(--orange);"
                         onmouseover="highlightThumb(this)" onmouseout="unhighlightThumb(this)">
                    <!-- Gallery image thumbnails -->
                    <?php foreach ($galleryImgs as $gImg): ?>
                    <img src="<?= base_url('uploads/products/' . esc($gImg)) ?>"
                         onclick="switchMainImg(this)"
                         style="width: 64px; height: 64px; object-fit: cover; border-radius: 3px; cursor: pointer; border: 2px solid var(--border);"
                         onmouseover="highlightThumb(this)" onmouseout="unhighlightThumb(this)"
                         onerror="this.style.display='none'">
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <div style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 8px;">
                    <h1 style="fontSize: 20px; font-weight: 700; color: var(--text); flex: 1; line-height: 1.3; margin: 0;">
                        <?= esc($product['name']) ?>
                    </h1>
                    <?php if ($product['is_verified_seller']): ?>
                        <span style="display: inline-flex; align-items: center; gap: 4px; background: #E8F5E9; color: #26AA99; font-size: 10px; fontWeight: 700; padding: 2px 7px; border-radius: 3px; letter-spacing: .3; white-space: nowrap;">
                            <i data-lucide="check-circle" style="width: 10px;"></i> VERIFIED SELLER
                        </span>
                    <?php endif; ?>
                </div>

                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 14px;">
                    <div style="display: inline-flex; gap: 3px; color: #FFAA00;">
                        <?php 
                            $ratingVal = round($product['ratings']);
                            for($i=1; $i<=5; $i++): 
                        ?>
                            <i data-lucide="star" style="width: 12px; fill: <?= $i <= $ratingVal ? '#FFAA00' : 'none' ?>; color: <?= $i <= $ratingVal ? '#FFAA00' : '#DDD' ?>;"></i>
                        <?php endfor; ?>
                        <span style="font-size: 12px; color: var(--grayText); margin-left: 4px;"><?= number_format($product['ratings'], 1) ?></span>
                    </div>
                    <span style="color: var(--border);">|</span>
                    <span style="font-size: 13px; color: var(--grayText);"><?= esc($product['actual_sold'] ?? 0) ?> Sold</span>
                </div>

                <div style="background: var(--grayLight); border-radius: 3px; padding: 12px 16px; margin-bottom: 18px;">
                    <span style="font-size: 28px; font-weight: 800; color: var(--orange);">₱<?= number_format($product['price'], 2) ?></span>
                </div>

                <p style="font-size: 13px; color: var(--grayText); margin-bottom: 16px; line-height: 1.7;">
                    <?= esc($product['description']) ?>
                </p>

                <?php
                    $productColors = [];
                    $productSizes  = [];
                    if (!empty($product['colors'])) {
                        $dec = json_decode($product['colors'], true);
                        if (is_array($dec)) $productColors = $dec;
                    }
                    if (!empty($product['sizes'])) {
                        $dec = json_decode($product['sizes'], true);
                        if (is_array($dec)) $productSizes = $dec;
                    }
                ?>

                <?php if (!empty($productColors)): ?>
                <div style="margin-bottom: 16px;">
                    <p style="font-size: 13px; color: var(--grayText); margin-bottom: 8px; font-weight: 500;">Color</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <?php foreach ($productColors as $i => $color): ?>
                            <button
                                class="variant-btn <?= $i === 0 ? 'variant-btn-active' : '' ?>"
                                onclick="selectVariant(this, 'color')"
                                data-value="<?= esc($color) ?>">
                                <?= esc($color) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($productSizes)): ?>
                <div style="margin-bottom: 16px;">
                    <p style="font-size: 13px; color: var(--grayText); margin-bottom: 8px; font-weight: 500;">Size</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <?php foreach ($productSizes as $i => $size): ?>
                            <button
                                class="variant-btn <?= $i === 0 ? 'variant-btn-active' : '' ?>"
                                onclick="selectVariant(this, 'size')"
                                data-value="<?= esc($size) ?>">
                                <?= esc($size) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (empty($productColors) && empty($productSizes)): ?>
                <div style="margin-bottom: 16px;">
                    <p style="font-size: 13px; color: var(--grayText); margin-bottom: 8px; font-weight: 500;">Variation</p>
                    <div style="display: flex; gap: 8px;">
                        <button class="variant-btn variant-btn-active">Standard</button>
                    </div>
                </div>
                <?php endif; ?>

                <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 22px;">
                    <p style="font-size: 13px; color: var(--grayText); font-weight: 500;">Quantity</p>
                    <div style="display: flex; align-items: center; border: 1.5px solid var(--border); border-radius: 3px; overflow: hidden;">
                        <button onclick="changeQty(-1)" class="qty-btn"><i data-lucide="minus" style="width: 14px;"></i></button>
                        <span id="qty-display" style="width: 44px; text-align: center; font-size: 14px; font-weight: 600;">1</span>
                        <button onclick="changeQty(1)" class="qty-btn"><i data-lucide="plus" style="width: 14px;"></i></button>
                    </div>
                    <span style="font-size: 12px; color: var(--grayText);"><?= esc($product['stock']) ?> available</span>
                </div>

               

                <div style="margin-top: 22px; padding: 14px 16px; border: 1px solid var(--border); border-radius: var(--radiusMd); display: flex; align-items: center; gap: 12px;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: var(--grayLight); display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="user" style="width: 20px; color: var(--grayText);"></i>
                    </div>
                    <div>
                        <p style="font-size: 14px; font-weight: 600; color: var(--text); margin: 0;"><?= esc($product['shop_display_name'] ?? 'Official Store') ?></p>
                        <?php if ($product['is_verified_seller']): ?>
                            <span style="color: #26AA99; font-size: 10px; font-weight: 700; display: flex; align-items: center; gap: 3px;">
                                <i data-lucide="check-circle" style="width: 10px;"></i> VERIFIED SHOP
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div>
                <div style="border: 1px solid var(--border); border-radius: var(--radiusMd); padding: 18px; box-shadow: var(--shadow); background: white;">
                    <h3 style="font-size: 14px; font-weight: 700; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--border);">Order Summary</h3>
                    
                    <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 10px; color: var(--grayText);">
                        <span>Subtotal</span>
                        <span id="subtotal" style="color: var(--text);">₱<?= number_format($product['price'], 2) ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 10px; color: var(--grayText);">
                        <span>Shipping</span>
                        <span style="color: #26AA99; font-weight: 600;">FREE</span>
                    </div>

                    <div style="border-top: 1px solid var(--border); paddingTop: 12px; margin-top: 12px;">
                        <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 15px; margin-bottom: 4px;">
                            <span>Total</span>
                            <span id="total-price" style="color: var(--orange);">₱<?= number_format($product['price'], 2) ?></span>
                        </div>
                    </div>
                    
                    <?php if ($isOwnProduct ?? false): ?>
                        <div style="margin-top: 14px; padding: 12px 14px; background: #FFF3E0; border: 1.5px solid #FFB74D; border-radius: 3px; text-align: center; font-size: 13px; color: #E65100; font-weight: 600;">
                            <i data-lucide="store" style="width: 13px; vertical-align: middle;"></i>
                            This is your product listing.
                        </div>
                    <?php else: ?>
                        <button id="add-btn" onclick="handleCartSubmit()" class="btn-primary" style="width: 100%; margin-top: 14px; padding: 12px; border-radius: 3px; cursor: pointer; font-family: inherit; font-weight: 700;">ADD TO CART</button>
                        <button id="buy-now-btn" onclick="handleBuyNow()" class="btn-outline" style="width: 100%; margin-top: 8px; padding: 12px; border-radius: 3px; cursor: pointer; font-family: inherit; font-weight: 700;">BUY NOW</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div style="background: var(--white); padding: 24px 32px; border-radius: var(--radiusMd); box-shadow: var(--shadow); margin-top: 20px;">
            <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 20px; color: var(--text);">Product Ratings</h3>

            <?php if(empty($reviews)): ?>
                <div style="text-align: center; padding: 40px 0; color: var(--grayText);">
                    <i data-lucide="message-square" style="width: 48px; height: 48px; opacity: 0.3; margin-bottom: 10px; display: block; margin-left: auto; margin-right: auto;"></i>
                    <p style="font-size: 14px;">No reviews yet. Be the first to buy and rate this product!</p>
                </div>
            <?php else: ?>
                <?php foreach($reviews as $review): ?>
                    <div style="display: flex; gap: 15px; border-bottom: 1px solid var(--border); padding-bottom: 20px; margin-bottom: 20px;">
                        
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--grayLight); overflow: hidden; flex-shrink: 0; border: 1px solid var(--border);">
                            <img src="<?= base_url('uploads/avatars/' . ($review['avatar'] ?? 'default_avatar.jpg')) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        
                        <div style="flex: 1;">
                            <div style="font-size: 12px; font-weight: 600; color: var(--text); margin-bottom: 4px;">
                                <?= esc($review['username']) ?>
                            </div>
                            
                            <div style="color: #EE4D2D; font-size: 12px; margin-bottom: 6px; letter-spacing: 2px;">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <?= $i <= $review['rating'] ? '★' : '<span style="color:#ddd;">★</span>' ?>
                                <?php endfor; ?>
                            </div>

                            <div style="font-size: 11px; color: var(--grayText); margin-bottom: 12px;">
                                <?= date('Y-m-d H:i', strtotime($review['created_at'])) ?>
                            </div>

                            <div style="font-size: 14px; color: var(--text); line-height: 1.5; margin-bottom: 10px;">
                                <?= esc($review['comment']) ?>
                            </div>

                            <?php
                                $mediaFiles = [];
                                if (!empty($review['media_files'])) {
                                    $decoded = json_decode($review['media_files'], true);
                                    if (is_array($decoded)) $mediaFiles = $decoded;
                                }
                            ?>
                            <?php if (!empty($mediaFiles)): ?>
                            <div style="display:flex; flex-wrap:wrap; gap:8px; margin-top:8px;">
                                <?php foreach($mediaFiles as $file):
                                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                    $isVideo = in_array($ext, ['mp4','mov','webm','avi']);
                                    $fileUrl = base_url('uploads/reviews/' . $file);
                                ?>
                                <?php if($isVideo): ?>
                                    <video src="<?= $fileUrl ?>" controls
                                        style="width:120px; height:120px; object-fit:cover; border-radius:6px; border:1px solid var(--border); cursor:pointer; background:#000;">
                                    </video>
                                <?php else: ?>
                                    <img src="<?= $fileUrl ?>"
                                        onclick="openReviewLightbox('<?= $fileUrl ?>')"
                                        style="width:120px; height:120px; object-fit:cover; border-radius:6px; border:1px solid var(--border); cursor:zoom-in; transition:opacity .15s;"
                                        onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'"
                                        onerror="this.style.display='none'">
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <div style="margin-top:6px; display:inline-flex; align-items:center; gap:4px; background:#fff8e1; border:1px solid #ffd54f; border-radius:4px; padding:3px 9px; font-size:10.5px; color:#795548; font-weight:600;">
                                📷 Verified Purchase Photo
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</div>

<style>
#toast-container{position:fixed;bottom:28px;right:28px;z-index:99999;display:flex;flex-direction:column;gap:10px;pointer-events:none;}
.toast{display:flex;align-items:flex-start;gap:12px;background:#1a1a1a;color:#fff;padding:14px 18px;border-radius:10px;min-width:280px;max-width:360px;box-shadow:0 8px 32px rgba(0,0,0,.28);pointer-events:all;cursor:pointer;animation:toastIn .35s cubic-bezier(.34,1.56,.64,1) both;border-left:4px solid #EE4D2D;}
.toast.success{border-left-color:#26AA99;}.toast.error{border-left-color:#E53935;}.toast.warning{border-left-color:#f5a623;}
.toast-icon{font-size:18px;flex-shrink:0;margin-top:1px;}.toast-body{flex:1;}
.toast-title{font-size:13px;font-weight:700;margin-bottom:2px;}.toast-msg{font-size:12px;color:rgba(255,255,255,.7);line-height:1.4;}
.toast-close{background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer;font-size:16px;padding:0;align-self:flex-start;}
.toast.hiding{animation:toastOut .3s ease forwards;}
@keyframes toastIn{from{opacity:0;transform:translateX(60px) scale(.92)}to{opacity:1;transform:none}}
@keyframes toastOut{to{opacity:0;transform:translateX(60px) scale(.92)}}
</style>
<div id="toast-container"></div>

<!-- Review Image Lightbox -->
<div id="review-lightbox" onclick="closeReviewLightbox()"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.88); backdrop-filter:blur(6px); z-index:99999; align-items:center; justify-content:center; cursor:zoom-out;">
    <button onclick="closeReviewLightbox()" style="position:fixed; top:18px; right:22px; width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,.12); border:1.5px solid rgba(255,255,255,.22); color:#fff; font-size:18px; cursor:pointer; display:flex; align-items:center; justify-content:center;">×</button>
    <img id="review-lightbox-img" src="" onclick="event.stopPropagation()"
        style="max-width:92vw; max-height:90vh; border-radius:12px; box-shadow:0 24px 80px rgba(0,0,0,.6); object-fit:contain;">
</div>

<script>
    function switchMainImg(thumb) {
        document.getElementById('mainImg').src = thumb.src;
        // Update border highlight — active thumb gets orange border
        document.querySelectorAll('.img-thumb-row img').forEach(t => t.style.borderColor = 'var(--border)');
        thumb.style.borderColor = 'var(--orange)';
    }
    function highlightThumb(el) { el.style.opacity = '0.8'; }
    function unhighlightThumb(el) { el.style.opacity = '1'; }

    lucide.createIcons();
    
    function openReviewLightbox(src) {
        document.getElementById('review-lightbox-img').src = src;
        const lb = document.getElementById('review-lightbox');
        lb.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closeReviewLightbox() {
        document.getElementById('review-lightbox').style.display = 'none';
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', e => { if(e.key === 'Escape') closeReviewLightbox(); });
    
    let currentQty = 1;
    const unitPrice = <?= (float)$product['price'] ?>;
    const maxStock = <?= (int)$product['stock'] ?>;

    function changeQty(amt) {
        let next = currentQty + amt;
        if (next >= 1 && next <= maxStock) {
            currentQty = next;
            updateUI();
        }
    }

    function updateUI() {
        document.getElementById('qty-display').innerText = currentQty;
        const total = (unitPrice * currentQty).toLocaleString(undefined, {minimumFractionDigits: 2});
        document.getElementById('subtotal').innerText = '₱' + total;
        document.getElementById('total-price').innerText = '₱' + total;
    }

    async function handleCartSubmit() {
        <?php if (!session()->get('user_id')): ?>
        window.location.href = '<?= base_url('login') ?>';
        return;
        <?php endif; ?>
        <?php if ($isOwnProduct ?? false): ?>
        showToast('error', 'Not Allowed', 'You cannot add your own product to your cart.');
        return;
        <?php endif; ?>
        const btn = document.getElementById('add-btn');
        btn.disabled = true;
        btn.innerText = 'ADDING...';

        try {
            const response = await fetch('<?= base_url('api/cart/add') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ product_id: <?= $product['product_id'] ?>, quantity: currentQty })
            });
            const result = await response.json();
            if (result.status === 'success') {
                showToast('success', 'Added to Cart!', 'Item has been added to your cart.');
                if(document.getElementById('cart-badge')) document.getElementById('cart-badge').innerText = result.cart_count;
            } else {
                showToast('error', 'Could Not Add', result.message || 'Error adding to cart');
            }
        } catch (e) { 
            console.error(e); 
        } finally { 
            btn.disabled = false; 
            btn.innerText = 'ADD TO CART'; 
        }
    }

    // New Buy Now functionality
    async function handleBuyNow() {
        <?php if (!session()->get('user_id')): ?>
        window.location.href = '<?= base_url('login') ?>';
        return;
        <?php endif; ?>
        <?php if ($isOwnProduct ?? false): ?>
        showToast('error', 'Not Allowed', 'You cannot purchase your own product.');
        return;
        <?php endif; ?>
        const btn = document.getElementById('buy-now-btn');
        btn.disabled = true;
        btn.innerText = 'PROCESSING...';

        try {
            // First, add the item to the cart
            const response = await fetch('<?= base_url('api/cart/add') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ product_id: <?= $product['product_id'] ?>, quantity: currentQty })
            });
            const result = await response.json();
            
            if (result.status === 'success') {
                // Immediately redirect the user to the cart page to checkout
                window.location.href = '<?= base_url('cart') ?>';
            } else {
                showToast('error', 'Buy Now Failed', result.message || 'Could not process Buy Now');
                btn.disabled = false;
                btn.innerText = 'BUY NOW';
            }
        } catch (e) { 
            console.error(e); 
            btn.disabled = false; 
            btn.innerText = 'BUY NOW'; 
        }
    }

function showToast(type, title, msg) {
    const icons = {success:'✅',error:'❌',warning:'⚠️'};
    const c = document.getElementById('toast-container');
    const t = document.createElement('div');
    t.className = 'toast ' + type;
    t.innerHTML = '<span class="toast-icon">'+(icons[type]||'💬')+'</span><div class="toast-body"><div class="toast-title">'+title+'</div><div class="toast-msg">'+msg+'</div></div><button class="toast-close" onclick="event.stopPropagation();dismissToast(this.parentElement)">×</button>';
    c.appendChild(t);
    t.onclick = () => dismissToast(t);
    setTimeout(() => dismissToast(t), 4500);
}
function dismissToast(t) {
    if (!t || t.classList.contains('hiding')) return;
    t.classList.add('hiding');
    setTimeout(() => t.remove(), 300);
}

// Variant selection
const selectedVariants = { color: null, size: null };
function selectVariant(btn, type) {
    // Deactivate siblings of the same type
    btn.closest('div').querySelectorAll('.variant-btn').forEach(b => b.classList.remove('variant-btn-active'));
    btn.classList.add('variant-btn-active');
    selectedVariants[type] = btn.dataset.value;
}
// Init selected values from first buttons
document.querySelectorAll('.variant-btn-active').forEach(btn => {
    const row = btn.closest('div[style*="margin-bottom: 16px"]');
    if (row) {
        const label = row.querySelector('p')?.innerText?.toLowerCase();
        if (label?.includes('color')) selectedVariants.color = btn.dataset.value;
        if (label?.includes('size'))  selectedVariants.size  = btn.dataset.value;
    }
});

</script>

<?= $this->endSection() ?>