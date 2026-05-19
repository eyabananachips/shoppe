<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Shoppee</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --orange: #EE4D2D; --orangeHov: #D44000; --white: #FFFFFF;
            --border: #E8E8E8; --grayText: #757575; --text: #212121;
            --radius: 3px; --radiusMd: 6px; --shadowLg: 0 8px 40px rgba(0,0,0,0.16);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(145deg, var(--orange) 0%, #FF7043 50%, #FFF3F0 100%);
            min-height: 100vh; display: flex; flex-direction: column; color: var(--text);
        }
        
        .auth-header { background: var(--orange); padding: 0 24px; height: 50px; display: flex; align-items: center; gap: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .logo-box { width: 28px; height: 28px; background: var(--white); border-radius: 4px; display: flex; align-items: center; justify-content: center; }
        .logo-box span { color: var(--orange); font-weight: 900; font-size: 15px; }
        .brand-text { color: var(--white); font-weight: 800; font-size: 20px; }

        .auth-container { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .auth-card { background: var(--white); border-radius: var(--radiusMd); box-shadow: var(--shadowLg); width: 100%; max-width: 440px; overflow: hidden; }
        
        .auth-tabs { display: flex; border-bottom: 1px solid var(--border); }
        .tab { flex: 1; padding: 16px 0; background: none; border: none; font-weight: 700; font-size: 15px; text-align: center; font-family: inherit; color: var(--grayText); text-decoration: none; border-bottom: 2.5px solid transparent; }
        .tab.active { color: var(--orange); border-bottom-color: var(--orange); }

        .auth-body { padding: 28px 32px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; color: var(--grayText); margin-bottom: 5px; font-weight: 500; }
        input { width: 100%; border: 1.5px solid var(--border); border-radius: var(--radius); padding: 9px 12px; font-size: 14px; outline: none; font-family: inherit; color: var(--text); }
        input:focus { border-color: var(--orange); }
        
        .btn-submit { display: flex; align-items: center; justify-content: center; width: 100%; background: var(--orange); color: var(--white); border: none; border-radius: var(--radius); padding: 13px 32px; font-size: 15px; font-weight: 600; cursor: pointer; transition: background 0.15s; margin-top: 10px; }
        .btn-submit:hover { background: var(--orangeHov); }

        .field-error { color: #C62828; font-size: 11px; margin-top: 4px; display: block; }
        
        .terms-checkbox { display: flex; align-items: flex-start; gap: 8px; font-size: 12px; color: var(--grayText); margin-bottom: 18px; cursor: pointer; line-height: 1.5; }
        .terms-checkbox input { width: 14px; height: 14px; margin-top: 2px; accent-color: var(--orange); }
        
        .card-footer { border-top: 1px solid var(--border); padding: 14px 32px; background: #F0F0F0; display: flex; align-items: center; justify-content: space-between; }
        .btn-seller { background: var(--orange); border-radius: var(--radius); padding: 7px 16px; color: var(--white); font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: background 0.15s; }
        .btn-seller:hover { background: var(--orangeHov); }
    </style>
</head>
<body>

    <header class="auth-header">
        <a href="<?= base_url('/') ?>" style="display: flex; align-items: center; gap: 8px; text-decoration: none;">
            <div class="logo-box"><span>S</span></div>
            <span class="brand-text">Shoppee</span>
        </a>
    </header>

    <div class="auth-container">
        <div class="auth-card">
            
            <div class="auth-tabs">
                <a href="<?= base_url('/login') ?>" class="tab">Welcome Back</a>
                <a href="<?= base_url('/register') ?>" class="tab active">Join Shoppee Today</a>
            </div>

            <div class="auth-body">
                
                <form action="<?= base_url('/register') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="<?= set_value('username') ?>" placeholder="Choose a username" required>
                        <?php if(isset($validation) && $validation->getError('username')): ?>
                            <span class="field-error"><?= $validation->getError('username') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?= set_value('email') ?>" placeholder="you@email.com" required>
                        <?php if(isset($validation) && $validation->getError('email')): ?>
                            <span class="field-error"><?= $validation->getError('email') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Minimum 6 characters" required>
                        <?php if(isset($validation) && $validation->getError('password')): ?>
                            <span class="field-error"><?= $validation->getError('password') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" placeholder="Repeat your password" required>
                        <?php if(isset($validation) && $validation->getError('confirm_password')): ?>
                            <span class="field-error"><?= $validation->getError('confirm_password') ?></span>
                        <?php endif; ?>
                    </div>

                    <label class="terms-checkbox">
                        <input type="checkbox" required>
                        <span>I agree to the <span style="color: var(--orange);">Terms of Service</span> and <span style="color: var(--orange);">Privacy Policy</span></span>
                    </label>

                    <button type="submit" class="btn-submit">SIGN UP</button>
                </form>

            </div>
            
            <div class="card-footer">
                <span style="font-size: 11px; color: var(--grayText); display: inline-flex; align-items: center; gap: 3px;">
                    <i data-lucide="shield" style="width: 11px; height: 11px; color: var(--orange);"></i> 
                    <span style="color: var(--orange); font-weight: 700;">SELLER VERIFICATION BADGE</span>
                </span>
                <a href="<?= base_url('/seller/login') ?>" class="btn-seller">
                    🏪 Seller Center Login
                </a>
            </div>
            
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>