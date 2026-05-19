<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div style="max-width: 1200px; margin: 0 auto; padding: 24px 20px;">
    
    <div style="background: linear-gradient(120deg, #EE4D2D, #FF7043); border-radius: 3px; padding: 20px 32px; margin-bottom: 24px; color: #fff; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <p style="font-size: 11px; opacity: .85; margin-bottom: 4px; letter-spacing: 1px;">SHOPPEE FLASH SALE</p>
            <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 4px;">Up to 70% Off</h2>
            <p style="font-size: 13px; opacity: .9;">Limited time deals on top products</p>
        </div>
        <div style="font-size: 40px;">🛍️</div>
    </div>

    <h3 style="font-size: 16px; font-weight: 700; color: #212121; margin-bottom: 16px;">All Products</h3>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 12px;">
        
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $p): ?>
                <a href="<?= base_url('product/' . $p['product_id']) ?>" 
                   style="background: #fff; border-radius: 3px; overflow: hidden; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.08); display: block; color: inherit; text-decoration: none; transition: transform .2s;">
                    
                    <div style="position: relative; overflow: hidden;">
                        <img src="<?= base_url('uploads/products/' . $p['primary_img_url']) ?>" 
                             style="width: 100%; height: 185px; object-fit: cover; display: block;"
                             onerror="this.src='https://via.placeholder.com/200?text=No+Image'">
                        
                        <span style="position: absolute; top: 8px; left: 8px; background: #EE4D2D; color: #fff; fontSize: 9px; font-weight: 700; padding: 2px 6px; border-radius: 2px;">VERIFIED</span>
                    </div>

                    <div style="padding: 10px 12px 14px;">
                        <p style="font-size: 13px; color: #212121; margin-bottom: 5px; height: 36px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.4;">
                            <?= esc($p['name']) ?>
                        </p>
                        
                        <p style="font-size: 16px; font-weight: 700; color: #EE4D2D; margin-bottom: 5px;">
                            ₱<?= number_format($p['price'], 2) ?>
                        </p>
                        
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <div style="display: flex; gap: 1px;">
                                <?php for($i=0; $i<5; $i++): ?>
                                    <i data-lucide="star" style="width: 10px; height: 10px; color: #FFAA00; fill: #FFAA00;"></i>
                                <?php endfor; ?>
                            </div>
                            <span style="font-size: 11px; color: #757575;"><?= esc($p['orders_count'] ?? 0) ?> sold</span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #757575;">
                <p>No products found in the database.</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
    // Re-initialize icons for the newly loaded cards
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>

<?= $this->endSection() ?>