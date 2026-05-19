<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Submitted</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #EE4D2D; min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .card { background: #fff; padding: 50px 32px; border-radius: 6px; box-shadow: 0 8px 40px rgba(0,0,0,.16); max-width: 480px; width: 100%; text-align: center; }
        .circle { width: 80px; height: 80px; background: #E8F5E9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .info-box { background: #F0F0F0; padding: 16px 20px; border-radius: 6px; text-align: left; margin: 0 auto 24px; max-width: 340px; font-size: 13px; }
        .btn { background: #EE4D2D; color: #fff; text-decoration: none; padding: 12px 24px; border-radius: 3px; font-weight: 600; display: inline-block; }
    </style>
</head>
<body>
    <div class="card">
        <div class="circle"><i data-lucide="check-circle" style="color:#26AA99;width:44px;height:44px;"></i></div>
        <h2 style="margin-bottom:10px;color:#212121;">Application Submitted! 🎉</h2>
        <p style="font-size:14px;color:#757575;line-height:1.8;margin-bottom:16px;">
            Thank you, <strong><?= esc($appData['fullName']) ?></strong>! Your application for <strong><?= esc($appData['shopName']) ?></strong> has been received.
        </p>

        <div class="info-box">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;"><span style="color:#757575;">Email</span><strong><?= esc($appData['email']) ?></strong></div>
            <div style="display:flex;justify-content:space-between;margin-bottom:8px;"><span style="color:#757575;">Category</span><strong><?= esc($appData['category']) ?></strong></div>
            <div style="display:flex;justify-content:space-between;margin-top:12px;border-top:1px solid #ddd;padding-top:12px;"><span style="color:#757575;">Status</span><strong style="color:#EE4D2D;">Under Review</strong></div>
        </div>

        <a href="<?= base_url('/seller/login') ?>" class="btn">Go to Seller Login</a>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>