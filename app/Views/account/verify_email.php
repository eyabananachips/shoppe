<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div style="min-height: 80vh; display: flex; align-items: center; justify-content: center; background: #f5f5f5; padding: 20px;">
    
    <div style="background: #fff; width: 100%; max-width: 480px; border-radius: 6px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
        
        <div style="background: #EE4D2D; padding: 20px; text-align: center; color: white;">
            <i data-lucide="shield-check" style="width: 48px; height: 48px; margin-bottom: 10px;"></i>
            <h2 style="font-size: 20px; font-weight: 600; margin: 0;">Verify Your Email</h2>
            <p style="font-size: 13px; opacity: 0.9; margin-top: 5px;">Almost there! Confirm your details to secure your account.</p>
        </div>

        <div style="padding: 30px;">
            
            <?php if(session()->getFlashdata('error')): ?>
                <div style="background:#FFEBEE; color:#C62828; padding:12px; margin-bottom:20px; border-radius:4px; border: 1px solid #EF9A9A; font-size: 13px;">
                    <i data-lucide="alert-circle" style="width: 14px; display: inline-block; vertical-align: middle;"></i> 
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>
                <div style="background:#E8F5E9; color:#2E7D32; padding:12px; margin-bottom:20px; border-radius:4px; border: 1px solid #A5D6A7; font-size: 13px;">
                    <i data-lucide="info" style="width: 14px; display: inline-block; vertical-align: middle;"></i> 
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <div style="text-align: center; margin-bottom: 25px;">
                <p style="font-size: 13px; color: #757575;">Verifying email address for:</p>
                <strong style="font-size: 16px; color: #222;"><?= esc($user['email']) ?></strong>
            </div>

           <form action="<?= base_url('/account/process-verification') ?>" method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= esc($token ?? '') ?>">
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; color: #555; margin-bottom: 8px; font-weight: 500;">Please enter your password</label>
                    <input type="password" name="password" required placeholder="Enter password to confirm it's you" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 4px; outline: none; font-family: inherit; font-size: 14px;">
                </div>

                <div style="margin-bottom: 25px; padding: 15px; background: #fafafa; border: 1px solid #eee; border-radius: 4px;">
                    <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="terms" value="1" required style="margin-top: 3px; accent-color: #EE4D2D;">
                        <span style="font-size: 13px; color: #555; line-height: 1.5;">
                            I accept the <strong>Shoppee Terms of Service</strong> and <strong>Privacy Policy</strong>. I confirm that I am a human user and not an automated bot or AI script.
                        </span>
                    </label>
                </div>

                <button type="submit" style="width: 100%; background: #EE4D2D; color: white; border: none; padding: 14px; font-size: 15px; font-weight: 600; border-radius: 4px; cursor: pointer; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                    Verify Account
                </button>
            </form>
            
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>

<?= $this->endSection() ?>