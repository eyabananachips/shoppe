<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoppee</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --orange: #EE4D2D; --orangeHov: #D44000; --bg: #F5F5F5; --white: #FFFFFF;
            --border: #E8E8E8; --grayLight: #F0F0F0; --grayMid: #BDBDBD; --grayText: #757575;
            --text: #212121; --green: #26AA99; --blue: #2563EB; --red: #E53935;
            --shadow: 0 2px 8px rgba(0,0,0,0.08); --shadowMd: 0 4px 20px rgba(0,0,0,0.12);
            --shadowLg: 0 8px 40px rgba(0,0,0,0.16); --radius: 3px; --radiusMd: 6px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); -webkit-font-smoothing: antialiased; }
        a { text-decoration: none; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border: none; border-radius: var(--radius); cursor: pointer; font-family: inherit; font-weight: 600; font-size: 14px; padding: 10px 22px; transition: all .15s; text-decoration: none; }
        .btn-primary { background: var(--orange); color: var(--white); }
        .btn-primary:hover { background: var(--orangeHov); }
        .btn-outline { background: var(--white); color: var(--orange); border: 1.5px solid var(--orange); }
    </style>
</head>
<body>

    <header style="background: var(--orange); position: sticky; top: 0; z-index: 200; box-shadow: 0 2px 8px rgba(238,77,45,.3);">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px; height: 56px; display: flex; align-items: center; gap: 16px;">
            
            <a href="<?= base_url('/') ?>" style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                <div style="width: 30px; height: 30px; background: var(--white); border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                    <span style="color: var(--orange); font-weight: 900; font-size: 17px;">S</span>
                </div>
                <span style="color: var(--white); font-weight: 800; font-size: 22px; letter-spacing: -0.5px;">Shoppee</span>
            </a>

            <!-- ══════════════ LIVE SEARCH DROPDOWN ══════════════ -->
            <div style="flex: 1; position: relative;" id="ns-wrap">
                <form action="<?= base_url('search') ?>" method="GET" autocomplete="off"
                      style="display:flex; background:var(--white); border-radius:var(--radius); overflow:visible;">
                    <input
                        type="text"
                        name="q"
                        id="nsInput"
                        placeholder="Search products…"
                        value="<?= esc(service('request')->getGet('q') ?? '') ?>"
                        style="flex:1; border:none; outline:none; padding:9px 14px; font-size:14px;
                               color:var(--text); font-family:inherit; border-radius:var(--radius) 0 0 var(--radius);"
                    >
                    <button type="submit"
                            style="background:var(--orange); border:none; padding:0 18px; cursor:pointer;
                                   color:var(--white); display:flex; align-items:center;
                                   border-radius:0 var(--radius) var(--radius) 0; flex-shrink:0;">
                        <i data-lucide="search" style="width:17px;height:17px;"></i>
                    </button>
                </form>

                <!-- Dropdown results -->
                <div id="nsDrop" style="
                    display:none; position:absolute; top:calc(100% + 6px); left:0; right:0;
                    background:#fff; border-radius:6px;
                    box-shadow:0 10px 36px rgba(0,0,0,.15); z-index:9999; overflow:hidden;
                    border:1px solid #e8e8e8; min-width:340px;">
                </div>
            </div>

            <style>
            .ns-item{display:flex;align-items:center;gap:11px;padding:9px 14px;
                     text-decoration:none;color:inherit;transition:background .1s;border-bottom:1px solid #f5f5f4;}
            .ns-item:last-of-type{border-bottom:none;}
            .ns-item:hover{background:#fff4f0;}
            .ns-thumb{width:44px;height:44px;border-radius:4px;object-fit:cover;background:#f5f5f4;flex-shrink:0;}
            .ns-thumb-ph{width:44px;height:44px;border-radius:4px;background:#f5f5f4;
                         flex-shrink:0;display:flex;align-items:center;justify-content:center;color:#ccc;}
            .ns-info{flex:1;min-width:0;}
            .ns-name{font-size:.85rem;font-weight:600;color:#212121;
                     white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
            .ns-cat{font-size:.73rem;color:#9e9e9e;margin-top:2px;}
            .ns-price{font-size:.9rem;font-weight:800;color:#EE4D2D;flex-shrink:0;}
            .ns-head{padding:7px 14px;font-size:.7rem;font-weight:800;letter-spacing:.06em;
                     text-transform:uppercase;color:#9e9e9e;background:#fafafa;border-bottom:1px solid #f0f0f0;}
            .ns-foot{padding:9px 14px;text-align:center;border-top:1px solid #f0f0f0;}
            .ns-foot a{font-size:.82rem;font-weight:700;color:#EE4D2D;text-decoration:none;}
            .ns-foot a:hover{text-decoration:underline;}
            .ns-msg{padding:18px;text-align:center;color:#9e9e9e;font-size:.85rem;}
            </style>

            <script>
            (function(){
                const inp  = document.getElementById('nsInput');
                const drop = document.getElementById('nsDrop');
                if(!inp || !drop) return;

                let timer;

                inp.addEventListener('input', function(){
                    clearTimeout(timer);
                    const q = this.value.trim();
                    if(q.length < 2){ closeDrop(); return; }
                    drop.innerHTML = '<div class="ns-msg">Searching…</div>';
                    drop.style.display = 'block';
                    timer = setTimeout(() => fetchResults(q), 280);
                });

                inp.addEventListener('focus', function(){
                    if(this.value.trim().length >= 2) fetchResults(this.value.trim());
                });

                document.addEventListener('click', function(e){
                    if(!document.getElementById('ns-wrap').contains(e.target)) closeDrop();
                });

                function fetchResults(q){
                    fetch('<?= base_url('search/quick') ?>?q=' + encodeURIComponent(q),
                        { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(r => r.json())
                    .then(d => render(d, q))
                    .catch(closeDrop);
                }

                function render(d, q){
                    if(!d.products || !d.products.length){
                        drop.innerHTML = `<div class="ns-msg">No results for "<strong>${x(q)}</strong>"</div>`;
                        drop.style.display = 'block';
                        return;
                    }

                    const rows = d.products.map(p => `
                        <a href="<?= base_url('product/') ?>${p.id}" class="ns-item">
                            ${p.image
                                ? `<img src="<?= base_url('uploads/products/') ?>${p.image}" class="ns-thumb" alt="${x(p.name)}" loading="lazy">`
                                : `<div class="ns-thumb-ph">
                                       <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                           <rect x="3" y="3" width="18" height="18" rx="2"/>
                                           <circle cx="8.5" cy="8.5" r="1.5"/>
                                           <polyline points="21,15 16,10 5,21"/>
                                       </svg>
                                   </div>`
                            }
                            <div class="ns-info">
                                <div class="ns-name">${x(p.name)}</div>
                                ${p.category_name ? `<div class="ns-cat">${x(p.category_name)}</div>` : ''}
                            </div>
                            <div class="ns-price">₱${parseFloat(p.price).toLocaleString('en-PH',{minimumFractionDigits:2})}</div>
                        </a>`).join('');

                    const foot = d.total > d.products.length
                        ? `<div class="ns-foot"><a href="<?= base_url('search') ?>?q=${encodeURIComponent(q)}">See all ${d.total.toLocaleString()} results →</a></div>`
                        : '';

                    drop.innerHTML = `<div class="ns-head">Products</div>${rows}${foot}`;
                    drop.style.display = 'block';
                }

                function closeDrop(){ drop.style.display = 'none'; drop.innerHTML = ''; }
                function x(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
            })();
            </script>
            <!-- ══════════════ END LIVE SEARCH ══════════════ -->

            <div style="display: flex; align-items: center; gap: 16px; margin-left: auto;">
                <?php if (session()->get('isLoggedIn')): ?>
                    <a href="<?= base_url('/cart') ?>" style="color: var(--white); position: relative; padding: 4px 6px;">
                        <i data-lucide="shopping-cart"></i>
                    </a>

                    <div style="position: relative;">
                        <button onclick="document.getElementById('profile-menu').classList.toggle('show')" style="background: none; border: none; cursor: pointer; color: var(--white); display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 500;">
                            <div style="width: 28px; height: 28px; border-radius: 50%; background: rgba(255,255,255,.25); display: flex; align-items: center; justify-content: center;">
                                <i data-lucide="user" style="width: 16px; height: 16px;"></i>
                            </div>
                            <span><?= session()->get('username') ?? 'Profile' ?></span>
                            <i data-lucide="chevron-down" style="width: 14px; height: 14px;"></i>
                        </button>
                        
                        <div id="profile-menu" style="display: none; position: absolute; right: 0; top: calc(100% + 6px); background: var(--white); border-radius: var(--radiusMd); box-shadow: var(--shadowMd); min-width: 150px; z-index: 300; overflow: hidden; border: 1px solid var(--border);">
                            <a href="<?= base_url('/account') ?>" style="display: block; width: 100%; padding: 10px 16px; color: var(--text); font-size: 13px; border-bottom: 1px solid var(--grayLight);">My Account</a>
                            <a href="<?= base_url('/logout') ?>" style="display: block; width: 100%; padding: 10px 16px; color: var(--text); font-size: 13px;">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= base_url('/login') ?>" style="background: none; border: 1.5px solid var(--white); color: var(--white); padding: 7px 18px; border-radius: var(--radius); font-size: 14px; font-weight: 700;">Login</a>
                    <a href="<?= base_url('/register') ?>" style="background: var(--white); color: var(--orange); border: 1.5px solid var(--white); padding: 7px 18px; border-radius: var(--radius); font-size: 14px; font-weight: 700; box-shadow: var(--shadow);">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main style="min-height: 100vh; width: 100%;">
        <?= $this->renderSection('content') ?>
    </main>

    <script>
        lucide.createIcons();
        // Toggle Dropdown logic
        window.onclick = function(event) {
            if (!event.target.closest('button')) {
                var dropdowns = document.getElementsByClassName("show");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.style.display === 'block') {
                        openDropdown.style.display = 'none';
                    }
                }
            }
        }
        const profileMenuBtn = document.querySelector('button[onclick*="profile-menu"]');
        if(profileMenuBtn) {
            profileMenuBtn.onclick = function(e) {
                e.stopPropagation();
                const menu = document.getElementById('profile-menu');
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            }
        }
    </script>
</body>
</html>