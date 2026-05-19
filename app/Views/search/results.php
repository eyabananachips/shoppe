<?php
/**
 * app/Views/search/results.php
 * Search Results — Shoppee
 */

$filters    = $filters    ?? [];
$products   = $products   ?? [];
$total      = $total      ?? 0;
$totalPages = $totalPages ?? 1;
$categories = $categories ?? [];
$priceRange = $priceRange ?? ['min' => 0, 'max' => 0];

$q         = esc($filters['q']         ?? '');
$selCat    = $filters['category']      ?? '';
$minPrice  = $filters['minPrice']      ?? '';
$maxPrice  = $filters['maxPrice']      ?? '';
$minRating = $filters['minRating']     ?? '';
$condition = $filters['condition']     ?? '';
$inStock   = $filters['inStock']       ?? '';
$sort      = $filters['sort']          ?? 'relevance';
$curPage   = (int)($filters['page']   ?? 1);

function srUrl(array $filters, array $override = []): string {
    $p = [
        'q'          => $filters['q']         ?? '',
        'category'   => $filters['category']  ?? '',
        'min_price'  => $filters['minPrice']  ?? '',
        'max_price'  => $filters['maxPrice']  ?? '',
        'min_rating' => $filters['minRating'] ?? '',
        'condition'  => $filters['condition'] ?? '',
        'in_stock'   => $filters['inStock']   ?? '',
        'sort'       => $filters['sort']      ?? 'relevance',
        'page'       => $filters['page']      ?? 1,
    ];
    foreach ($override as $k => $v) { $p[$k] = $v; }
    $p = array_filter($p, fn($v) => $v !== '' && $v !== null && $v !== 0);
    return base_url('search?' . http_build_query($p));
}
?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
/* ── Tokens ── */
:root {
  --red:    #EE4D2D;
  --red2:   #D44000;
  --bg:     #F5F5F5;
  --white:  #FFFFFF;
  --border: #E8E8E8;
  --text:   #212121;
  --muted:  #757575;
  --light:  #F0F0F0;
  --radius: 4px;
  --shadow: 0 1px 4px rgba(0,0,0,.08);
  --shadowHov: 0 4px 16px rgba(0,0,0,.12);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ── Page ── */
.sp-page {
  max-width: 1200px;
  margin: 0 auto;
  padding: 16px;
}

/* ── Top bar ── */
.sp-topbar {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 12px 16px;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}
.sp-topbar-label {
  font-size: .82rem;
  color: var(--muted);
  white-space: nowrap;
}
.sp-topbar-label strong { color: var(--red); font-weight: 500; }
.sp-chips {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  flex: 1;
}
.sp-chip {
  padding: 5px 14px;
  border-radius: 2px;
  font-size: .82rem;
  border: 1px solid var(--border);
  color: var(--text);
  background: var(--white);
  transition: all .15s;
  text-decoration: none;
  white-space: nowrap;
}
.sp-chip:hover { border-color: var(--red); color: var(--red); }
.sp-chip.on { background: #fff0ee; border-color: var(--red); color: var(--red); font-weight: 600; }
.sp-chip .cnt { font-size: .75rem; color: var(--muted); margin-left: 3px; }
.sp-chip.on .cnt { color: var(--red); opacity: .7; }

/* ── Layout ── */
.sp-layout {
  display: flex;
  gap: 12px;
  align-items: flex-start;
}

/* ── Sidebar ── */
.sp-sidebar {
  width: 200px;
  flex-shrink: 0;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.sp-filter {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
}
.sp-filter-head {
  padding: 12px 14px;
  font-size: .78rem;
  font-weight: 700;
  color: var(--text);
  text-transform: uppercase;
  letter-spacing: .05em;
  border-bottom: 1px solid var(--light);
  display: flex;
  align-items: center;
  gap: 7px;
}
.sp-filter-head svg { color: var(--red); flex-shrink: 0; }
.sp-filter-body { padding: 12px 14px; }

/* Price inputs */
.pi-row { display: flex; gap: 6px; align-items: center; margin-bottom: 8px; }
.pi {
  flex: 1; padding: 7px 8px; border: 1px solid var(--border);
  border-radius: var(--radius); font-size: .82rem; outline: none;
  font-family: inherit; color: var(--text); transition: border-color .15s;
  min-width: 0;
}
.pi:focus { border-color: var(--red); }
.pi-sep { font-size: .8rem; color: var(--muted); flex-shrink: 0; }
.pi-hint { font-size: .74rem; color: var(--muted); margin-bottom: 8px; }
.pi-apply {
  width: 100%; padding: 8px; background: var(--red); color: #fff;
  border: none; border-radius: var(--radius); font-size: .82rem;
  font-weight: 600; cursor: pointer; font-family: inherit; transition: background .15s;
}
.pi-apply:hover { background: var(--red2); }

/* Star rows */
.star-row {
  display: flex; align-items: center; gap: 7px; padding: 6px 0;
  text-decoration: none; color: var(--text); font-size: .84rem;
  transition: color .1s; cursor: pointer;
  border-bottom: 1px solid var(--light);
}
.star-row:last-child { border-bottom: none; }
.star-row:hover, .star-row.on { color: var(--red); }
.stars { display: flex; gap: 1px; }
.star { color: #FBBB24; font-size: .82rem; }
.star.e { color: #E0E0E0; }
.star-lbl { font-size: .8rem; }

/* Checkbox opts */
.fc-opt {
  display: flex; align-items: center; gap: 8px; padding: 6px 0;
  cursor: pointer; font-size: .84rem; color: var(--text);
  border-bottom: 1px solid var(--light);
}
.fc-opt:last-child { border-bottom: none; }
.fc-opt input { accent-color: var(--red); width: 14px; height: 14px; cursor: pointer; flex-shrink: 0; }

/* Reset */
.sp-reset {
  width: 100%; padding: 9px; background: none; border: 1px solid var(--border);
  border-radius: var(--radius); color: var(--muted); font-size: .82rem;
  cursor: pointer; font-family: inherit; transition: all .15s;
}
.sp-reset:hover { border-color: var(--red); color: var(--red); }

/* ── Main ── */
.sp-main { flex: 1; min-width: 0; }

/* Toolbar */
.sp-toolbar {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 10px 16px;
  display: flex;
  align-items: center;
  gap: 14px;
  margin-bottom: 12px;
  flex-wrap: wrap;
}
.sp-sort-label { font-size: .84rem; color: var(--muted); }
.sp-sort-btn {
  padding: 6px 14px; border: 1px solid var(--border); background: var(--white);
  border-radius: var(--radius); font-size: .83rem; cursor: pointer; font-family: inherit;
  color: var(--text); transition: all .15s; white-space: nowrap;
}
.sp-sort-btn:hover, .sp-sort-btn.on { background: #fff0ee; border-color: var(--red); color: var(--red); }
.sp-count { margin-left: auto; font-size: .82rem; color: var(--muted); }
.sp-count strong { color: var(--red); }

/* Active filters */
.af-row { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
.af-tag {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 3px 10px; background: #fff0ee; border: 1px solid #ffccc0;
  color: var(--red); border-radius: 2px; font-size: .78rem; font-weight: 500;
}
.af-tag button {
  background: none; border: none; cursor: pointer; color: var(--red);
  font-size: .9rem; line-height: 1; padding: 0; opacity: .7;
}
.af-tag button:hover { opacity: 1; }

/* ── Product grid ── */
.sp-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
  gap: 10px;
}
.sp-card {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  display: flex;
  flex-direction: column;
  transition: box-shadow .18s, transform .18s;
  position: relative;
}
.sp-card:hover { box-shadow: var(--shadowHov); transform: translateY(-2px); }

.sp-card-img {
  aspect-ratio: 1;
  overflow: hidden;
  background: var(--light);
  position: relative;
}
.sp-card-img img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform .3s;
}
.sp-card:hover .sp-card-img img { transform: scale(1.04); }
.sp-card-ph {
  width: 100%; height: 100%;
  display: flex; align-items: center; justify-content: center; color: #BDBDBD;
}
.sp-card-badge {
  position: absolute; top: 6px; left: 6px;
  background: var(--red); color: #fff;
  font-size: .65rem; font-weight: 700; padding: 2px 6px;
  border-radius: 2px; text-transform: uppercase; letter-spacing: .04em;
}
.sp-card-badge.used { background: #616161; }
.sp-card-badge.refurbished { background: #7B1FA2; }

.sp-card-body { padding: 9px 10px 10px; flex: 1; display: flex; flex-direction: column; }
.sp-card-cat {
  font-size: .68rem; color: var(--red); font-weight: 600;
  text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px;
}
.sp-card-name {
  font-size: .84rem; color: var(--text); line-height: 1.35; margin-bottom: 6px;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
  flex: 1;
}
.sp-card-rating {
  display: flex; align-items: center; gap: 4px; margin-bottom: 8px;
}
.sp-card-rating .stars { font-size: .72rem; }
.sp-card-rating .cnt { font-size: .72rem; color: var(--muted); }
.sp-card-foot {
  display: flex; align-items: center; justify-content: space-between; gap: 6px;
}
.sp-card-price {
  font-size: 1rem; font-weight: 700; color: var(--red); line-height: 1;
}
.sp-card-price small { font-size: .68rem; font-weight: 400; vertical-align: super; }
.sp-card-btn {
  background: var(--red); color: #fff; border: none;
  border-radius: var(--radius); padding: 5px 9px; font-size: .74rem;
  font-weight: 600; cursor: pointer; font-family: inherit; transition: background .15s;
  white-space: nowrap; flex-shrink: 0;
}
.sp-card-btn:hover { background: var(--red2); }

/* ── Empty state ── */
.sp-empty {
  background: var(--white);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 72px 24px;
  text-align: center;
  color: var(--muted);
}
.sp-empty svg { margin-bottom: 16px; opacity: .3; }
.sp-empty h2 { font-size: 1.1rem; color: var(--text); margin-bottom: 6px; font-weight: 500; }
.sp-empty p { font-size: .88rem; margin-bottom: 20px; }
.sp-empty a {
  display: inline-block; padding: 10px 24px; background: var(--red); color: #fff;
  border-radius: var(--radius); font-size: .9rem; font-weight: 600; text-decoration: none;
  transition: background .15s;
}
.sp-empty a:hover { background: var(--red2); }

/* ── Pagination ── */
.sp-pg {
  display: flex; justify-content: center; align-items: center;
  gap: 4px; margin-top: 20px;
}
.pg-btn {
  min-width: 34px; height: 34px; padding: 0 8px;
  border: 1px solid var(--border); background: var(--white);
  border-radius: var(--radius); font-size: .85rem; cursor: pointer;
  color: var(--text); transition: all .15s;
  display: flex; align-items: center; justify-content: center;
  text-decoration: none; font-family: inherit;
}
.pg-btn:hover { border-color: var(--red); color: var(--red); }
.pg-btn.on { background: var(--red); border-color: var(--red); color: #fff; font-weight: 700; }
.pg-btn.off { opacity: .35; pointer-events: none; }

/* ── Responsive ── */
@media (max-width: 860px) {
  .sp-layout { flex-direction: column; }
  .sp-sidebar { width: 100%; flex-direction: row; flex-wrap: wrap; }
  .sp-filter { flex: 1; min-width: 160px; }
}
@media (max-width: 500px) {
  .sp-grid { grid-template-columns: repeat(2, 1fr); }
}

/* ── Toast ── */
@keyframes spUp { from { opacity:0; transform:translateY(8px) } to { opacity:1; transform:translateY(0) } }
.sp-toast {
  position: fixed; bottom: 20px; right: 20px; z-index: 9999;
  background: #212121; color: #fff; padding: 10px 18px;
  border-radius: var(--radius); font-size: .85rem; font-weight: 500;
  box-shadow: 0 4px 16px rgba(0,0,0,.22); animation: spUp .2s ease;
  display: flex; align-items: center; gap: 8px;
}
.sp-toast::before {
  content: '✓'; background: #4CAF50; width: 18px; height: 18px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center; font-size: .75rem;
  font-weight: 700; flex-shrink: 0;
}
</style>

<div class="sp-page">

  <!-- Top bar: label + category chips -->
  <div class="sp-topbar">
    <span class="sp-topbar-label">
      <?php if ($q): ?>
        Results for <strong>"<?= $q ?>"</strong>
      <?php else: ?>
        All Products
      <?php endif ?>
      <?php if ($total > 0): ?>
        <span style="color:var(--muted);font-weight:400"> — <?= number_format($total) ?> found</span>
      <?php endif ?>
    </span>

    <?php if (!empty($categories)): ?>
    <div class="sp-chips">
      <a class="sp-chip <?= !$selCat ? 'on' : '' ?>"
         href="<?= srUrl($filters, ['category'=>'','page'=>1]) ?>">All</a>
      <?php foreach (array_slice($categories, 0, 8) as $cat): ?>
        <a class="sp-chip <?= ($selCat == $cat['id']) ? 'on' : '' ?>"
           href="<?= srUrl($filters, ['category'=>$cat['id'],'page'=>1]) ?>">
          <?= esc($cat['name']) ?>
          <span class="cnt">(<?= $cat['product_count'] ?>)</span>
        </a>
      <?php endforeach ?>
    </div>
    <?php endif ?>
  </div>

  <div class="sp-layout">

    <!-- ── SIDEBAR ── -->
    <aside class="sp-sidebar">

      <!-- Price Range -->
      <div class="sp-filter">
        <div class="sp-filter-head">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/>
            <line x1="10" y1="18" x2="14" y2="18"/>
          </svg>
          Price Range
        </div>
        <div class="sp-filter-body">
          <form action="<?= base_url('search') ?>" method="GET">
            <input type="hidden" name="q"          value="<?= $q ?>">
            <input type="hidden" name="category"   value="<?= esc($selCat) ?>">
            <input type="hidden" name="min_rating" value="<?= esc($minRating) ?>">
            <input type="hidden" name="condition"  value="<?= esc($condition) ?>">
            <?php if ($inStock): ?><input type="hidden" name="in_stock" value="1"><?php endif ?>
            <input type="hidden" name="sort"  value="<?= esc($sort) ?>">
            <input type="hidden" name="page"  value="1">
            <div class="pi-row">
              <input type="number" name="min_price" class="pi" placeholder="Min"
                     value="<?= esc($minPrice) ?>" min="0" step="1">
              <span class="pi-sep">–</span>
              <input type="number" name="max_price" class="pi" placeholder="Max"
                     value="<?= esc($maxPrice) ?>" min="0" step="1">
            </div>
            <?php if (!empty($priceRange['max']) && $priceRange['max'] > 0): ?>
              <div class="pi-hint">₱<?= number_format($priceRange['min']) ?> – ₱<?= number_format($priceRange['max']) ?></div>
            <?php endif ?>
            <button type="submit" class="pi-apply">Apply</button>
          </form>
        </div>
      </div>

      <!-- Rating -->
      <div class="sp-filter">
        <div class="sp-filter-head">
          <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
          </svg>
          Rating
        </div>
        <div class="sp-filter-body">
          <?php foreach ([4=>'4 & up',3=>'3 & up',2=>'2 & up',1=>'1 & up'] as $r=>$lbl): ?>
            <a class="star-row <?= ($minRating == $r) ? 'on' : '' ?>"
               href="<?= srUrl($filters, ['min_rating'=>$r,'page'=>1]) ?>">
              <div class="stars">
                <?php for($i=1;$i<=5;$i++): ?>
                  <span class="star <?= $i>$r?'e':'' ?>">★</span>
                <?php endfor ?>
              </div>
              <span class="star-lbl"><?= $lbl ?></span>
            </a>
          <?php endforeach ?>
        </div>
      </div>

      <!-- Condition -->
      <div class="sp-filter">
        <div class="sp-filter-head">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Condition
        </div>
        <div class="sp-filter-body">
          <?php foreach (['new'=>'Brand New','used'=>'Used','refurbished'=>'Refurbished'] as $v=>$lbl): ?>
            <label class="fc-opt">
              <input type="checkbox"
                     onchange="srToggle('condition','<?= $v ?>')"
                     <?= ($condition==$v)?'checked':'' ?>>
              <?= $lbl ?>
            </label>
          <?php endforeach ?>
        </div>
      </div>

      <!-- Availability -->
      <div class="sp-filter">
        <div class="sp-filter-head">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M21 10H3M16 2l5 8-5 8M8 2L3 10l5 8"/>
          </svg>
          Availability
        </div>
        <div class="sp-filter-body">
          <label class="fc-opt" style="border-bottom:none">
            <input type="checkbox"
                   onchange="srToggle('in_stock','1')"
                   <?= $inStock ? 'checked' : '' ?>>
            In Stock Only
          </label>
        </div>
      </div>

      <button class="sp-reset"
              onclick="location.href='<?= base_url('search?q='.urlencode($filters['q']??'')) ?>'">
        ✕ Reset Filters
      </button>

    </aside>

    <!-- ── MAIN ── -->
    <div class="sp-main">

      <!-- Active filter tags -->
      <?php
      $afTags = [];
      if ($selCat) {
          $cn = '';
          foreach ($categories as $c) { if ($c['id']==$selCat){$cn=$c['name'];break;} }
          $afTags[] = ['key'=>'category',  'label'=>'Category: '.($cn?:$selCat)];
      }
      if ($minPrice !== '') $afTags[] = ['key'=>'min_price',  'label'=>'Min ₱'.number_format($minPrice)];
      if ($maxPrice !== '') $afTags[] = ['key'=>'max_price',  'label'=>'Max ₱'.number_format($maxPrice)];
      if ($minRating)       $afTags[] = ['key'=>'min_rating', 'label'=>$minRating.'★ & up'];
      if ($condition)       $afTags[] = ['key'=>'condition',  'label'=>ucfirst($condition)];
      if ($inStock)         $afTags[] = ['key'=>'in_stock',   'label'=>'In Stock'];
      ?>
      <?php if (!empty($afTags)): ?>
      <div class="af-row">
        <?php foreach ($afTags as $t): ?>
          <span class="af-tag">
            <?= esc($t['label']) ?>
            <button onclick="srRemove('<?= $t['key'] ?>')" title="Remove filter">✕</button>
          </span>
        <?php endforeach ?>
      </div>
      <?php endif ?>

      <!-- Toolbar -->
      <div class="sp-toolbar">
        <span class="sp-sort-label">Sort by:</span>
        <?php
        $sorts = [
          'relevance'  => 'Relevance',
          'newest'     => 'Latest',
          'popular'    => 'Top Sales',
          'price_asc'  => 'Price ↑',
          'price_desc' => 'Price ↓',
        ];
        foreach ($sorts as $v => $lbl): ?>
          <button class="sp-sort-btn <?= $sort==$v?'on':'' ?>"
                  onclick="srSort('<?= $v ?>')"><?= $lbl ?></button>
        <?php endforeach ?>
        <span class="sp-count">
          <?php if ($total > 0):
            $from = ($curPage-1)*($filters['perPage']??20)+1;
            $to   = min($total,$curPage*($filters['perPage']??20));
          ?>
            <strong><?= number_format($from) ?>–<?= number_format($to) ?></strong>
            of <strong><?= number_format($total) ?></strong>
          <?php else: ?>
            No results
          <?php endif ?>
        </span>
      </div>

      <!-- Grid -->
      <?php if (!empty($products)): ?>
      <div class="sp-grid">
        <?php foreach ($products as $p): ?>
        <a href="<?= base_url('product/'.$p['id']) ?>" class="sp-card">
          <div class="sp-card-img">
            <?php if (!empty($p['image'])): ?>
              <img src="<?= base_url('uploads/products/'.esc($p['image'])) ?>"
                   alt="<?= esc($p['name']) ?>" loading="lazy">
            <?php else: ?>
              <div class="sp-card-ph">
                <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                  <rect x="3" y="3" width="18" height="18" rx="2"/>
                  <circle cx="8.5" cy="8.5" r="1.5"/>
                  <polyline points="21,15 16,10 5,21"/>
                </svg>
              </div>
            <?php endif ?>
            <?php if (!empty($p['condition']) && $p['condition'] !== 'new'): ?>
              <span class="sp-card-badge <?= esc($p['condition']) ?>">
                <?= ucfirst(esc($p['condition'])) ?>
              </span>
            <?php endif ?>
          </div>
          <div class="sp-card-body">
            <?php if (!empty($p['category_name'])): ?>
              <div class="sp-card-cat"><?= esc($p['category_name']) ?></div>
            <?php endif ?>
            <div class="sp-card-name"><?= esc($p['name']) ?></div>
            <?php if (!empty($p['rating_avg']) && $p['rating_avg'] > 0): ?>
            <div class="sp-card-rating">
              <div class="stars">
                <?php for($i=1;$i<=5;$i++): ?>
                  <span class="star <?= $i>round($p['rating_avg'])?'e':'' ?>">★</span>
                <?php endfor ?>
              </div>
              <span class="cnt">(<?= number_format($p['rating_count']??0) ?>)</span>
            </div>
            <?php endif ?>
            <div class="sp-card-foot">
              <div class="sp-card-price">
                <small>₱</small><?= number_format((float)$p['price'], 2) ?>
              </div>
              <button class="sp-card-btn"
                      onclick="event.preventDefault();spAddCart(<?= (int)$p['id'] ?>)">
                + Cart
              </button>
            </div>
          </div>
        </a>
        <?php endforeach ?>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
      <div class="sp-pg">
        <?php $prev = $curPage > 1; $next = $curPage < $totalPages; ?>
        <a class="pg-btn <?= !$prev?'off':'' ?>"
           href="<?= $prev ? srUrl($filters,['page'=>$curPage-1]) : '#' ?>">‹</a>
        <?php
        $lo = max(1,$curPage-2);
        $hi = min($totalPages,$curPage+2);
        if ($lo > 1): ?>
          <a class="pg-btn" href="<?= srUrl($filters,['page'=>1]) ?>">1</a>
          <?php if ($lo > 2): ?><span class="pg-btn off">…</span><?php endif ?>
        <?php endif ?>
        <?php for($pg=$lo;$pg<=$hi;$pg++): ?>
          <a class="pg-btn <?= $pg==$curPage?'on':'' ?>"
             href="<?= srUrl($filters,['page'=>$pg]) ?>"><?= $pg ?></a>
        <?php endfor ?>
        <?php if ($hi < $totalPages): ?>
          <?php if ($hi < $totalPages-1): ?><span class="pg-btn off">…</span><?php endif ?>
          <a class="pg-btn" href="<?= srUrl($filters,['page'=>$totalPages]) ?>"><?= $totalPages ?></a>
        <?php endif ?>
        <a class="pg-btn <?= !$next?'off':'' ?>"
           href="<?= $next ? srUrl($filters,['page'=>$curPage+1]) : '#' ?>">›</a>
      </div>
      <?php endif ?>

      <?php else: ?>
      <!-- No results -->
      <div class="sp-empty">
        <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
          <line x1="8" y1="11" x2="14" y2="11"/>
        </svg>
        <h2>No products found<?= $q ? ' for "'.$q.'"' : '' ?></h2>
        <p>Try different keywords or remove some filters.</p>
        <a href="<?= base_url('search') ?>">Browse All Products</a>
      </div>
      <?php endif ?>

    </div><!-- /sp-main -->
  </div><!-- /sp-layout -->
</div><!-- /sp-page -->

<script>
function srParams(){ return new URLSearchParams(window.location.search); }
function srGo(p){ location.href='<?= base_url('search') ?>?'+p.toString(); }
function srSort(v){ const p=srParams(); p.set('sort',v); p.set('page','1'); srGo(p); }
function srToggle(k,v){ const p=srParams(); p.get(k)===v?p.delete(k):p.set(k,v); p.set('page','1'); srGo(p); }
function srRemove(k){ const p=srParams(); p.delete(k); p.set('page','1'); srGo(p); }

function spAddCart(id){
  fetch('<?= base_url('cart/add') ?>', {
    method:'POST',
    headers:{'Content-Type':'application/json','X-Requested-With':'XMLHttpRequest'},
    body: JSON.stringify({product_id:id, quantity:1})
  })
  .then(r=>r.json())
  .then(d=>{
    const b = document.querySelector('.cart-badge,.cart-count');
    if(b && d.cart_count) b.textContent = d.cart_count;
    spToast('Added to cart!');
  }).catch(()=> spToast('Added to cart!'));
}

function spToast(msg){
  const t = document.createElement('div');
  t.className = 'sp-toast';
  t.appendChild(document.createTextNode(msg));
  document.body.appendChild(t);
  setTimeout(()=>t.remove(), 2400);
}
</script>

<?= $this->endSection() ?>