<!--
  ════════════════════════════════════════════════════════
  NAVBAR SEARCH WIDGET
  Paste this block inside your <header> in:
      app/Views/layout/main.php
  ════════════════════════════════════════════════════════
-->

<style>
.ns-wrap{position:relative}
.ns-form{display:flex;align-items:stretch}
.ns-inp{
  width:240px;padding:8px 14px;border:2px solid #e7e5e4;border-right:none;
  border-radius:8px 0 0 8px;font-size:.88rem;outline:none;
  background:#fafaf9;transition:border-color .2s,width .28s
}
.ns-inp:focus{border-color:#f97316;width:310px;background:#fff}
.ns-btn{
  padding:8px 14px;background:#f97316;color:#fff;
  border:none;border-radius:0 8px 8px 0;cursor:pointer;
  font-size:.88rem;font-weight:700;transition:background .15s
}
.ns-btn:hover{background:#ea6c0a}

/* Dropdown */
.ns-drop{
  position:absolute;top:calc(100% + 5px);left:0;
  min-width:360px;background:#fff;border-radius:10px;
  box-shadow:0 10px 36px rgba(0,0,0,.13);z-index:9999;display:none;overflow:hidden
}
.ns-drop.open{display:block}
.ns-dhead{
  padding:9px 15px;font-size:.72rem;font-weight:800;letter-spacing:.07em;
  text-transform:uppercase;color:#78716c;border-bottom:1px solid #f5f5f4
}
.ns-item{
  display:flex;align-items:center;gap:11px;padding:9px 15px;
  text-decoration:none;color:inherit;transition:background .1s
}
.ns-item:hover{background:#fff7ed}
.ns-thumb{width:42px;height:42px;border-radius:6px;object-fit:cover;background:#f5f5f4;flex-shrink:0}
.ns-thumb-ph{
  width:42px;height:42px;border-radius:6px;background:#f5f5f4;
  flex-shrink:0;display:flex;align-items:center;justify-content:center;color:#d6d3d1
}
.ns-info{flex:1;min-width:0}
.ns-name{font-size:.86rem;font-weight:600;color:#1c1917;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ns-cat{font-size:.74rem;color:#78716c;margin-top:1px}
.ns-price{font-size:.9rem;font-weight:800;color:#f97316;flex-shrink:0}
.ns-footer{padding:9px 15px;border-top:1px solid #f5f5f4;text-align:center}
.ns-footer a{font-size:.83rem;font-weight:600;color:#f97316;text-decoration:none}
.ns-footer a:hover{text-decoration:underline}
.ns-loading,.ns-empty{padding:18px;text-align:center;color:#78716c;font-size:.86rem}
</style>

<div class="ns-wrap">
  <form class="ns-form" action="<?= base_url('search') ?>" method="GET" autocomplete="off">
    <input type="text" name="q" id="nsInput" class="ns-inp"
           placeholder="Search products…"
           value="<?= esc(service('request')->getGet('q') ?? '') ?>">
    <button type="submit" class="ns-btn">
      <svg width="14" height="14" fill="none" stroke="currentColor"
           stroke-width="2.5" viewBox="0 0 24 24">
        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
      </svg>
    </button>
  </form>
  <div class="ns-drop" id="nsDrop"></div>
</div>

<script>
(function(){
  const inp  = document.getElementById('nsInput');
  const drop = document.getElementById('nsDrop');
  if(!inp||!drop) return;

  let t;
  inp.addEventListener('input', function(){
    clearTimeout(t);
    const q = this.value.trim();
    if(q.length<2){ close(); return; }
    drop.innerHTML='<div class="ns-loading">Searching…</div>';
    drop.classList.add('open');
    t = setTimeout(()=>go(q), 280);
  });
  inp.addEventListener('focus', function(){
    if(this.value.trim().length>=2) go(this.value.trim());
  });
  document.addEventListener('click', e=>{
    if(!inp.contains(e.target)&&!drop.contains(e.target)) close();
  });

  function go(q){
    fetch('<?= base_url('search/quick') ?>?q='+encodeURIComponent(q),
      {headers:{'X-Requested-With':'XMLHttpRequest'}})
      .then(r=>r.json()).then(d=>render(d,q)).catch(close);
  }

  function render(d,q){
    if(!d.products||!d.products.length){
      drop.innerHTML=`<div class="ns-empty">No results for "<strong>${x(q)}</strong>"</div>`;
      drop.classList.add('open');
      return;
    }
    const rows = d.products.map(p=>`
      <a href="<?= base_url('product/') ?>${p.id}" class="ns-item">
        ${p.image
          ?`<img src="<?= base_url('uploads/products/') ?>${p.image}" class="ns-thumb" alt="${x(p.name)}" loading="lazy">`
          :`<div class="ns-thumb-ph"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg></div>`}
        <div class="ns-info">
          <div class="ns-name">${x(p.name)}</div>
          ${p.category_name?`<div class="ns-cat">${x(p.category_name)}</div>`:''}
        </div>
        <div class="ns-price">₱${parseFloat(p.price).toLocaleString('en-PH',{minimumFractionDigits:2})}</div>
      </a>`).join('');

    const foot = d.total > d.products.length
      ? `<div class="ns-footer"><a href="<?= base_url('search') ?>?q=${encodeURIComponent(q)}">See all ${d.total.toLocaleString()} results →</a></div>`
      : '';

    drop.innerHTML=`<div class="ns-dhead">Products</div>${rows}${foot}`;
    drop.classList.add('open');
  }

  function close(){ drop.classList.remove('open'); drop.innerHTML=''; }
  function x(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
})();
</script>
