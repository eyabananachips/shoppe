<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Shoppee</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root { --orange: #EE4D2D; --bg: #F5F5F5; --white: #FFFFFF; --border: #E8E8E8; --text: #212121; --grayText: #757575; --green: #26AA99; --red: #E53935; }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); display: flex; min-height: 100vh; color: var(--text); }
        
        /* Dark Admin Sidebar */
        .sidebar { width: 260px; background: #1C2434; color: #fff; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px 24px; font-size: 20px; font-weight: 800; display: flex; align-items: center; gap: 10px; background: rgba(0,0,0,0.2); }
        .nav-item { padding: 16px 24px; color: #A0AEC0; text-decoration: none; display: flex; align-items: center; gap: 12px; font-weight: 500; border-left: 3px solid transparent; transition: all 0.2s; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.05); color: #fff; border-left-color: var(--orange); }
        
        /* Main Area */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .header { background: var(--white); height: 70px; display: flex; align-items: center; justify-content: flex-end; padding: 0 32px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); }
        .content-area { padding: 32px; overflow-y: auto; }
        
        /* Cards & Tables */
        .card { background: var(--white); border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); padding: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 14px; }
        th { text-align: left; padding: 12px 16px; color: var(--grayText); font-weight: 600; border-bottom: 2px solid var(--border); }
        td { padding: 16px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        
        /* Buttons */
        .btn { padding: 8px 16px; border-radius: 4px; font-weight: 600; font-size: 13px; cursor: pointer; text-decoration: none; border: none; display: inline-flex; align-items: center; gap: 6px; }
        .btn-approve { background: rgba(38, 170, 153, 0.1); color: var(--green); }
        .btn-approve:hover { background: var(--green); color: #fff; }
        .btn-reject { background: rgba(229, 57, 53, 0.1); color: var(--red); }
        .btn-reject:hover { background: var(--red); color: #fff; }
        
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .alert-success { background: #E8F5E9; color: var(--green); border: 1px solid #C8E6C9; }
        .alert-error { background: #FFEBEE; color: var(--red); border: 1px solid #FFCDD2; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <div style="width:28px;height:28px;background:var(--orange);border-radius:4px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;">S</div>
            Admin Portal
        </div>
        <div style="padding: 20px 0;">
            <a href="#" class="nav-item active"><i data-lucide="users"></i> Seller Applications</a>
            <a href="#" class="nav-item"><i data-lucide="package"></i> Manage Products</a>
            <a href="#" class="nav-item"><i data-lucide="settings"></i> System Settings</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="header">
            <div style="display:flex;align-items:center;gap:12px;">
                <span style="font-weight:600;color:var(--text);">SuperAdmin</span>
                <a href="<?= base_url('/logout') ?>" style="color:var(--red);text-decoration:none;font-weight:600;font-size:14px;">Logout</a>
            </div>
        </header>

        <div class="content-area">
            <h1 style="font-size: 24px; font-weight: 800; margin-bottom: 8px;">Seller Applications</h1>
            <p style="color: var(--grayText); margin-bottom: 24px;">Review and approve users requesting Seller Verification Badges.</p>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><i data-lucide="check-circle" style="width:16px;height:16px;vertical-align:middle;margin-right:4px;"></i> <?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-error"><i data-lucide="alert-circle" style="width:16px;height:16px;vertical-align:middle;margin-right:4px;"></i> <?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div class="card">
                <?php if(empty($applications)): ?>
                    <div style="text-align: center; padding: 40px 0; color: var(--grayText);">
                        <i data-lucide="inbox" style="width: 48px; height: 48px; color: var(--border); margin-bottom: 12px;"></i>
                        <p>No pending applications to review.</p>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Applicant Details</th>
                                <th>Shop Name & Category</th>
                                <th>Contact Info</th>
                                <th>Date Applied</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
    <?php foreach($applications as $app): ?>
        <tr>
            <td>
                <div style="font-weight:700;color:var(--text);"><?= esc($app['full_name']) ?></div>
                <div style="font-size:12px;color:var(--grayText); margin-bottom: 8px;">ID: #<?= $app['id'] ?></div>
                
                <div style="font-size: 12px; line-height: 1.6;">
                    <strong>DOB:</strong> <?= date('M d, Y', strtotime($app['birthday'])) ?><br>
                    <strong>Gender:</strong> <?= ucfirst($app['gender']) ?><br>
                    <strong>ID Type:</strong> <?= esc($app['id_type']) ?>
                </div>

                <div style="margin-top: 10px; display: flex; flex-wrap: wrap; gap: 6px;">
                    <?php if($app['id_front']): ?>
                        <a href="<?= base_url('uploads/seller_docs/' . $app['id_front']) ?>" target="_blank" style="font-size:10px; color:var(--orange); text-decoration:none; border: 1px solid var(--orange); padding: 2px 5px; border-radius:3px;">Front ID</a>
                    <?php endif; ?>
                    <?php if($app['id_back']): ?>
                        <a href="<?= base_url('uploads/seller_docs/' . $app['id_back']) ?>" target="_blank" style="font-size:10px; color:var(--orange); text-decoration:none; border: 1px solid var(--orange); padding: 2px 5px; border-radius:3px;">Back ID</a>
                    <?php endif; ?>
                    <?php if($app['selfie_with_id']): ?>
                        <a href="<?= base_url('uploads/seller_docs/' . $app['selfie_with_id']) ?>" target="_blank" style="font-size:10px; color:var(--orange); text-decoration:none; border: 1px solid var(--orange); padding: 2px 5px; border-radius:3px;">Selfie</a>
                    <?php endif; ?>
                </div>
            </td>
            <td>
                <div style="font-weight:600;"><?= esc($app['shop_name']) ?></div>
                <div style="font-size:12px;display:inline-block;padding:2px 8px;background:#F0F0F0;border-radius:10px;margin-top:4px;"><?= esc($app['category']) ?></div>
            </td>
            <td>
                <div><?= esc($app['email']) ?></div>
                <div style="color:var(--grayText);font-size:12px;"><?= esc($app['phone']) ?></div>
                <div style="margin-top:8px; font-size:12px;">
                    <strong>GCash:</strong> <?= esc($app['gcash_number']) ?>
                    <?php if($app['gcash_qr']): ?>
                        <a href="<?= base_url('uploads/seller_docs/' . $app['gcash_qr']) ?>" target="_blank" style="display:block; color:var(--green); text-decoration:underline; font-size:11px;">View QR Code</a>
                    <?php endif; ?>
                </div>
            </td>
            <td style="color:var(--grayText);">
                <?= date('M d, Y', strtotime($app['created_at'])) ?>
            </td>
            <td>
                <div style="display:flex;gap:8px;">
                    <a href="<?= base_url('admin/approve/'.$app['id']) ?>" class="btn btn-approve"><i data-lucide="check" style="width:14px;height:14px;"></i> Approve</a>
                    <a href="<?= base_url('admin/reject/'.$app['id']) ?>" class="btn btn-reject"><i data-lucide="x" style="width:14px;height:14px;"></i> Reject</a>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>