<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Center Login - Shoppee</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root { --orange: #EE4D2D; --white: #FFFFFF; --border: #E8E8E8; --grayText: #757575; --text: #212121; --blue: #2563EB; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(145deg, var(--orange) 0%, #FF7043 50%, #FFF3F0 100%); min-height: 100vh; display: flex; flex-direction: column; color: var(--text); }
        .top-bar { background: var(--orange); padding: 0 24px; height: 50px; display: flex; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
        .wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .card { background: var(--white); border-radius: 6px; box-shadow: 0 8px 40px rgba(0,0,0,.16); width: 100%; max-width: 680px; overflow: hidden; }
        .card-header { background: var(--orange); padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .grid-layout { display: grid; grid-template-columns: 1fr 1fr; }
        .left-col { padding: 28px 24px; border-right: 1px solid var(--border); }
        .right-col { padding: 28px 24px; background: #FAFAFA; }
        input { width: 100%; border: 1.5px solid var(--border); border-radius: 3px; padding: 9px 12px; font-size: 14px; outline: none; font-family: inherit; margin-bottom: 16px; margin-top: 5px; }
        input:focus { border-color: var(--orange); }
        button.btn { width: 100%; background: var(--orange); color: var(--white); border: none; padding: 12px; border-radius: 3px; font-weight: 600; cursor: pointer; }
        .error { color: #C62828; font-size: 12px; display: block; margin-top: -12px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="top-bar">
        <div style="width:28px;height:28px;background:var(--white);border-radius:4px;display:flex;align-items:center;justify-content:center;color:var(--orange);font-weight:900;">S</div>
        <span style="color:var(--white);font-weight:800;font-size:18px;">Shoppee</span>
        <span style="color:rgba(255,255,255,.7);font-size:14px;margin-left:4px;">Seller Center</span>
    </div>

    <div class="wrapper">
        <div class="card">
            <div class="card-header">
                <span style="color:var(--white);font-weight:700;">Shoppee Seller Center</span>
                <a href="<?= base_url('/seller/apply') ?>" style="color:var(--white);text-decoration:none;font-size:13px;border:1px solid rgba(255,255,255,.4);padding:5px 14px;border-radius:3px;">Apply to Sell</a>
            </div>

            <div class="grid-layout">
                <div class="left-col">
                    <h2 style="font-size:18px;margin-bottom:4px;">Seller Center Login</h2>
                    <p style="font-size:12px;color:var(--grayText);margin-bottom:20px;">Manage your shop seamlessly</p>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div style="background:#FFEBEE;color:#C62828;padding:10px;font-size:12px;margin-bottom:16px;"><?= session()->getFlashdata('error') ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('/seller/login') ?>" method="post">
                        <?= csrf_field() ?>
                        <label style="font-size:13px;color:var(--grayText);font-weight:500;">Email Address</label>
                        <input type="email" name="email" value="<?= set_value('email') ?>" required>
                        <?php if(isset($validation) && $validation->getError('email')): ?><span class="error"><?= $validation->getError('email') ?></span><?php endif; ?>

                        <label style="font-size:13px;color:var(--grayText);font-weight:500;">Password</label>
                        <input type="password" name="password" required>

                        <button type="submit" class="btn">LOGIN TO SELLER CENTER</button>
                    </form>
                    
                    <p style="text-align:center;font-size:12px;color:var(--grayText);margin-top:16px;">
                        Not a Seller yet? <a href="<?= base_url('/seller/apply') ?>" style="color:var(--orange);font-weight:600;text-decoration:none;">Apply to become one</a>
                    </p>
                </div>
                
                <div class="right-col">
                    <h3 style="font-size:16px;margin-bottom:18px;">Verified Seller Benefits</h3>
                    <div style="font-size:13px;margin-bottom:12px;"><span style="color:var(--orange);">•</span> High-visibility 'Verified Seller' Badge</div>
                    <div style="font-size:13px;margin-bottom:12px;"><span style="color:var(--orange);">•</span> Access to advanced seller analytics</div>
                    <div style="font-size:13px;margin-bottom:12px;"><span style="color:var(--orange);">•</span> Priority support</div>
                    
                    <div style="margin-top:24px;padding:14px;background:var(--white);border:1px solid var(--border);border-radius:6px;display:flex;align-items:center;gap:10px;">
                        <i data-lucide="shield" style="color:var(--blue);width:28px;height:28px;"></i>
                        <div>
                            <p style="font-size:11px;color:var(--grayText);">Seller Center via:</p>
                            <p style="font-size:12px;font-weight:700;color:var(--blue);">SELLER VERIFICATION BADGE</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="background:#F0F0F0;padding:12px 24px;border-top:1px solid var(--border);text-align:right;">
                <a href="<?= base_url('/login') ?>" style="color:var(--grayText);font-size:12px;text-decoration:none;">&larr; Back to Buyer Login</a>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>