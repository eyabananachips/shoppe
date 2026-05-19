<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<style>
    /* Tab Transitions */
    .tab-content { display: none; animation: fadeIn 0.3s ease; }
    .tab-content.active { display: block; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    
    /* Sidebar Styling */
    .sidebar-btn { background: none; border: none; cursor: pointer; font-size: 13px; color: var(--grayText); padding: 5px 0 5px 22px; display: block; width: 100%; text-align: left; border-left: 2.5px solid transparent; font-family: inherit; transition: all 0.2s; }
    .sidebar-btn:hover { color: var(--orange); }
    .sidebar-btn.active { color: var(--orange); border-left-color: var(--orange); font-weight: 600; }
    
    /* Profile Form Grid */
    .form-grid { display: grid; grid-template-columns: 130px 1fr; align-items: center; gap: 16px; margin-bottom: 16px; }
    .form-label { font-size: 13px; color: var(--grayText); text-align: right; }
    .form-input { border: 1.5px solid var(--border); border-radius: 4px; padding: 10px 12px; font-size: 13px; outline: none; font-family: inherit; color: var(--text); width: 100%; }
    .form-input:focus { border-color: var(--orange); }
    
    /* Age Badges */
    .age-badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 700; margin-left: 10px; }
    .badge-18 { background: #E3F2FD; color: #1565C0; }
    .badge-16 { background: #FFF3E0; color: #E65100; }

    /* ADDRESS UI */
    .new-address-box { background: #fff; border: 1px solid #ffdbd4; border-radius: 4px; padding: 24px; margin-bottom: 30px; }
    .new-address-title { color: #ee4d2d; font-size: 16px; font-weight: 500; margin-bottom: 20px; }
    .field-label { font-size: 13px; color: #757575; margin-bottom: 8px; display: block; }
    .address-display-card { border: 1px solid #efefef; padding: 20px; border-radius: 4px; display: flex; justify-content: space-between; margin-bottom: 15px; }
    .default-badge { font-size: 10px; color: #888; border: 1px solid #888; padding: 1px 5px; border-radius: 2px; margin-top: 8px; display: inline-block; }
</style>

<?php 
    $age = 0; $ageBadge = "";
    if (!empty($user['birth_date'])) {
        $birthDate = new DateTime($user['birth_date']);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
        if ($age >= 18) { $ageBadge = '<span class="age-badge badge-18">Verified 18+</span>'; } 
        elseif ($age >= 16) { $ageBadge = '<span class="age-badge badge-16">Verified 16+</span>'; }
    }

    $bDay = $bMonth = $bYear = "";
    if (!empty($user['birth_date'])) {
        $dateParts = explode('-', $user['birth_date']);
        if(count($dateParts) == 3) {
            $bYear = $dateParts[0]; $bMonth = $dateParts[1]; $bDay = $dateParts[2];
        }
    }
?>

<div style="max-width: 1000px; margin: 0 auto; padding: 24px 20px; display: flex; gap: 18px; align-items: flex-start;">
    
    <aside style="width: 215px; flex-shrink: 0;">
        <div style="background: var(--white); border-radius: var(--radiusMd); padding: 16px 14px 14px; box-shadow: var(--shadow); margin-bottom: 8px;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px solid var(--border);">
                <div style="width: 46px; height: 46px; border-radius: 50%; background: var(--grayLight); overflow:hidden; border: 2px solid var(--border); display: flex; align-items: center; justify-content: center;">
                    <?php if (!empty($user['avatar']) && $user['avatar'] !== 'default_avatar.jpg'): ?>
                        <img src="<?= base_url('uploads/avatars/'.$user['avatar']) ?>" style="width:100%; height:100%; object-fit:cover;">
                    <?php else: ?>
                        <i data-lucide="user" style="color: var(--grayText);"></i>
                    <?php endif; ?>
                </div>
                <div style="overflow: hidden;">
                    <p style="font-weight: 600; font-size: 14px; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        <?= esc($user['username']) ?>
                    </p>
                    <button onclick="switchTab('profile')" style="background:none; border:none; cursor:pointer; font-size:12px; color:var(--grayText); display:flex; align-items:center; gap:3px;">
                        <i data-lucide="edit-2" style="width:11px;"></i> Edit Profile
                    </button>
                </div>
            </div>
            <button onclick="switchTab('profile')" class="sidebar-btn active" id="btn-profile">Profile</button>
            <button onclick="switchTab('addresses')" class="sidebar-btn" id="btn-addresses">Addresses</button>
            <button onclick="switchTab('password')" class="sidebar-btn" id="btn-password">Change Password</button>
            <button onclick="switchTab('privacy')" class="sidebar-btn" id="btn-privacy">Privacy Settings</button>
        </div>
        
        <div style="background: var(--white); border-radius: var(--radiusMd); padding: 10px 14px; box-shadow: var(--shadow); ">
            <button onclick="switchTab('purchases')" class="sidebar-btn" id="btn-purchases" style="padding-left: 0; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="package" style="width: 15px;"></i> My Purchase
            </button>
            <div style="font-size: 13px; color: var(--grayText); padding: 8px 0; border-bottom: 1px solid var(--grayLight); display: flex; align-items: center; gap: 8px;"><i data-lucide="bell" style="width: 15px;"></i> Notifications</div>
            <div style="font-size: 13px; color: var(--grayText); padding: 8px 0; border-bottom: 1px solid var(--grayLight); display: flex; align-items: center; gap: 8px;"><i data-lucide="tag" style="width: 15px;"></i> My Vouchers</div>
            <div style="font-size: 13px; color: var(--grayText); padding: 8px 0; display: flex; align-items: center; gap: 8px;"><i data-lucide="coins" style="width: 15px;"></i> My Shoppee Coins</div>
        </div>
    </aside>

    <div style="flex: 1; background: var(--white); border-radius: var(--radiusMd); padding: 28px 32px; box-shadow: var(--shadow); min-height: 400px;">
        
        <?php if(session()->getFlashdata('success')): ?>
            <div style="background:#E8F5E9; color:#2E7D32; padding:12px; margin-bottom:20px; border-radius:4px; border: 1px solid #A5D6A7;">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div style="background:#FFEBEE; color:#C62828; padding:12px; margin-bottom:20px; border-radius:4px; border: 1px solid #EF9A9A;">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div id="tab-profile" class="tab-content active">
            <h2 style="font-size: 18px; font-weight: 500; color: #333; margin-bottom: 4px;">My Profile <?= $ageBadge ?></h2>
            <p style="font-size: 14px; color: #555; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #efefef;">Manage and protect your account</p>
            
            <form action="<?= base_url('/account/update') ?>" method="POST" id="profile-form" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div style="display: grid; grid-template-columns: 1fr 200px; gap: 40px;">
                    <div>
                        <div class="form-grid"><label class="form-label">Username</label><input type="text" name="username" class="form-input" value="<?= esc($user['username']) ?>" required></div>
                        <div class="form-grid"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-input" value="<?= esc($user['full_name'] ?? '') ?>" required></div>
                        <div class="form-grid"><label class="form-label">Email</label><input type="email" name="email" class="form-input" value="<?= esc($user['email']) ?>" required></div>
                        <div class="form-grid"><label class="form-label">Phone</label><input type="text" name="phone" class="form-input" value="<?= esc($user['phone'] ?? '') ?>"></div>
                        
                        <div class="form-grid">
                            <label class="form-label">Gender</label>
                            <div style="display: flex; gap: 20px;">
                                <label style="display: flex; align-items: center; gap: 6px; font-size: 14px; cursor: pointer;"><input type="radio" name="gender" value="male" style="accent-color: #ee4d2d;" <?= ($user['gender'] ?? '') == 'male' ? 'checked' : '' ?>> Male</label>
                                <label style="display: flex; align-items: center; gap: 6px; font-size: 14px; cursor: pointer;"><input type="radio" name="gender" value="female" style="accent-color: #ee4d2d;" <?= ($user['gender'] ?? '') == 'female' ? 'checked' : '' ?>> Female</label>
                                <label style="display: flex; align-items: center; gap: 6px; font-size: 14px; cursor: pointer;"><input type="radio" name="gender" value="other" style="accent-color: #ee4d2d;" <?= ($user['gender'] ?? '') == 'other' ? 'checked' : '' ?>> Other</label>
                            </div>
                        </div>

                        <div class="form-grid">
                            <label class="form-label">Date of Birth</label>
                            <div style="display: flex; gap: 10px;">
                                <select name="dobDay" class="form-input" style="width: 80px;"><?php for($i=1; $i<=31; $i++): $v=sprintf('%02d',$i); ?><option value="<?= $v ?>" <?= $bDay == $v ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select>
                                <select name="dobMonth" class="form-input" style="width: 110px;"><?php $ms=["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]; foreach($ms as $idx=>$m): $v=sprintf('%02d',$idx+1); ?><option value="<?= $v ?>" <?= $bMonth == $v ? 'selected' : '' ?>><?= $m ?></option><?php endforeach; ?></select>
                                <select name="dobYear" class="form-input" style="width: 100px;"><?php for($i=date('Y'); $i>=1920; $i--): ?><option value="<?= $i ?>" <?= $bYear == $i ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select>
                            </div>
                        </div>

                        <div class="form-grid" style="margin-top: 30px;"><div></div><button type="submit" style="background: #ee4d2d; border:none; color:#fff; padding: 10px 25px; cursor: pointer; border-radius: 4px;">Save changes</button></div>
                    </div>
                    
                    <div style="text-align: center; border-left: 1px solid #efefef; padding-left: 20px;">
                        <div style="width: 100px; height: 100px; border-radius: 50%; background: #f5f5f5; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; overflow:hidden;">
                            <?php if (!empty($user['avatar']) && $user['avatar'] !== 'default_avatar.jpg'): ?>
                                <img src="<?= base_url('uploads/avatars/'.$user['avatar']) ?>" id="avatar-preview" style="width:100%; height:100%; object-fit:cover;">
                            <?php else: ?>
                                <i data-lucide="user" id="avatar-icon" style="color: #ccc; width: 50px; height: 50px;"></i>
                            <?php endif; ?>
                        </div>
                        <input type="file" name="avatar" id="avatar-input" style="display:none;" accept="image/*">
                        <button type="button" onclick="document.getElementById('avatar-input').click()" style="background: #fff; border: 1px solid #ddd; padding: 8px 12px; cursor: pointer; font-size: 14px;">Select Image</button>
                    </div>
                </div>
            </form>
        </div>

        <div id="tab-addresses" class="tab-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="font-size: 18px; font-weight: 500;">My Addresses</h2>
                <button class="btn btn-primary" style="background: #ee4d2d; border:none; color:#fff; padding: 10px 20px; cursor: pointer; border-radius: 4px;" onclick="showAddForm()">+ Add Address</button>
            </div>

            <div id="new-address-form" class="new-address-box" style="display: none;">
                <div class="new-address-title">New Address</div>
                <form action="<?= base_url('/account/add-address') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                        <div style="flex: 1;"><label class="field-label">Full Name</label><input type="text" name="delivery_name" class="form-input" required></div>
                        <div style="flex: 1;"><label class="field-label">Phone Number</label><input type="text" name="delivery_phone" class="form-input" required></div>
                    </div>
                    <div style="margin-bottom: 20px;"><label class="field-label">Street / Barangay</label><input type="text" name="street" class="form-input" required></div>
                    <div style="margin-bottom: 25px;"><label class="field-label">City / Province / ZIP</label><input type="text" name="city_prov" class="form-input" required></div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" style="background: #ee4d2d; color:#fff; border:none; padding: 10px 20px; cursor: pointer; border-radius: 4px;">Save Address</button>
                        <button type="button" onclick="document.getElementById('new-address-form').style.display='none'" style="background: #fff; border:1px solid #ddd; padding: 10px 20px; cursor: pointer; border-radius: 4px;">Cancel</button>
                    </div>
                </form>
            </div>

            <div id="edit-address-form" class="new-address-box" style="display: none; border-color: #ee4d2d;">
                <div class="new-address-title" style="color: #0f0e0e;">Edit Address</div>
                <form id="edit-form-action" method="POST">
                    <?= csrf_field() ?>
                    <div style="display: flex; gap: 15px; margin-bottom: 20px;">
                        <div style="flex: 1;"><label class="field-label">Full Name</label><input type="text" name="delivery_name" id="edit_name" class="form-input" required></div>
                        <div style="flex: 1;"><label class="field-label">Phone Number</label><input type="text" name="delivery_phone" id="edit_phone" class="form-input" required></div>
                    </div>
                    <div style="margin-bottom: 20px;"><label class="field-label">Street / Barangay</label><input type="text" name="street" id="edit_street" class="form-input" required></div>
                    <div style="margin-bottom: 25px;"><label class="field-label">City / Province / ZIP</label><input type="text" name="city_prov" id="edit_city" class="form-input" required></div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" style="background: #ee4d2d; color:#fff; border:none; padding: 10px 20px; cursor: pointer; border-radius: 4px;">Update Address</button>
                        <button type="button" onclick="closeEditForm()" style="background: #fff; border:1px solid #ddd; padding: 10px 20px; cursor: pointer; border-radius: 4px;">Cancel</button>
                    </div>
                </form>
            </div>

            <div id="address-list">
                <div style="font-size: 14px; color: #757575; margin-bottom: 15px; border-bottom: 1px solid #efefef; padding-bottom: 10px;">Address</div>
                <?php 
                    $addrModel = new \App\Models\AddressModel();
                    $addresses = $addrModel->where('user_id', $user['user_id'])->findAll();
                    if (empty($addresses)): 
                ?>
                    <p style="text-align: center; color: #999; padding: 40px;">No saved addresses.</p>
                <?php else: foreach($addresses as $addr): ?>
                    <div class="address-display-card">
                        <div>
                            <div style="font-weight: 500; font-size: 15px;"><?= esc($addr['delivery_name']) ?> | <span style="color: #757575; font-weight: 400;"><?= esc($addr['delivery_phone']) ?></span></div>
                            <div style="font-size: 14px; color: #757575; margin-top: 5px;"><?= esc($addr['street']) ?>, <?= esc($addr['city_prov']) ?></div>
                            <?php if($addr['is_default']): ?><span class="default-badge">Default</span><?php endif; ?>
                        </div>
                        <button onclick='openEditForm(<?= json_encode($addr) ?>)' style="background: none; border: none; color: #05a; cursor: pointer; font-size: 14px;">Edit</button>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <div id="tab-purchases" class="tab-content">
            <style>
                /* ── Order Tracker ── */
                .order-tracker { display:flex; align-items:center; padding:16px 20px 14px; gap:0; position:relative; }
                .tracker-step { display:flex; flex-direction:column; align-items:center; flex:1; position:relative; z-index:1; }
                .tracker-line { flex:1; height:3px; margin-top:-22px; position:relative; z-index:0; }
                .tracker-line.done  { background:#ee4d2d; }
                .tracker-line.pending { background:#e0e0e0; }
                .tracker-dot {
                    width:38px; height:38px; border-radius:50%;
                    display:flex; align-items:center; justify-content:center;
                    font-size:14px; margin-bottom:6px; border:2.5px solid #e0e0e0;
                    background:#fff; transition:all .3s;
                }
                .tracker-dot.done    { background:#ee4d2d; border-color:#ee4d2d; color:#fff; }
                .tracker-dot.active  { background:#fff; border-color:#ee4d2d; color:#ee4d2d; box-shadow:0 0 0 4px rgba(238,77,45,.15); }
                .tracker-dot.waiting { background:#fff; border-color:#e0e0e0; color:#bbb; }
                .tracker-dot.cancelled { background:#ffebee; border-color:#E53935; color:#E53935; }
                .tracker-label { font-size:10.5px; font-weight:600; color:#999; text-align:center; line-height:1.3; }
                .tracker-label.done   { color:#ee4d2d; }
                .tracker-label.active { color:#ee4d2d; font-weight:700; }
                .tracker-label.cancelled { color:#E53935; }

                /* ── Order Card ── */
                .order-card-new {
                    background:#fff; margin-bottom:20px; border-radius:8px;
                    border:1px solid #efefef; box-shadow:0 1px 6px rgba(0,0,0,.04);
                    overflow:hidden;
                }
                .order-card-head {
                    padding:12px 20px; border-bottom:1px solid #f5f5f5;
                    display:flex; justify-content:space-between; align-items:center;
                    background:#fafafa;
                }
                .order-status-pill {
                    display:inline-flex; align-items:center; gap:5px;
                    padding:3px 12px; border-radius:20px; font-size:11px; font-weight:700;
                    text-transform:uppercase; letter-spacing:.5px;
                }
                .pill-Pending    { background:#fff8e1; color:#f59e0b; }
                .pill-Processing { background:#e3f2fd; color:#2563EB; }
                .pill-Shipped    { background:#f3e8ff; color:#7c3aed; }
                .pill-Delivered  { background:#e8f8f6; color:#26AA99; }
                .pill-Cancelled  { background:#ffebee; color:#E53935; }

                /* ── Review Modal Styles ── */
                #reviewModal { display:none; position:fixed; inset:0; background:rgba(0,0,0,.6); backdrop-filter:blur(4px); align-items:center; justify-content:center; z-index:9999; }
                #reviewModal.open { display:flex; }
                .review-modal-box { background:#fff; width:480px; max-width:95vw; max-height:92vh; overflow-y:auto; border-radius:14px; box-shadow:0 24px 60px rgba(0,0,0,.2); }
                .review-modal-header { background:linear-gradient(135deg,#ee4d2d,#ff7043); padding:22px 26px 18px; color:#fff; position:relative; border-radius:14px 14px 0 0; }
                .review-modal-header h3 { font-size:18px; font-weight:800; margin-bottom:2px; }
                .review-modal-header p  { font-size:12px; opacity:.85; }
                .review-modal-close { position:absolute; top:14px; right:16px; background:rgba(255,255,255,.2); border:none; color:#fff; width:28px; height:28px; border-radius:50%; cursor:pointer; font-size:16px; display:flex; align-items:center; justify-content:center; }
                .review-modal-body { padding:22px 26px; }
                .review-section-label { font-size:12px; font-weight:700; color:#444; margin-bottom:8px; display:block; }

                /* Star row */
                .star-row-rev { display:flex; flex-direction:row-reverse; gap:3px; width:fit-content; margin-bottom:4px; }
                .star-row-rev input { display:none; }
                .star-row-rev label { font-size:32px; cursor:pointer; color:#e0e0e0; transition:color .1s; line-height:1; }
                .star-row-rev label:hover,
                .star-row-rev label:hover ~ label,
                .star-row-rev input:checked ~ label { color:#fbbf24; }
                .star-hint { font-size:12px; color:#999; min-height:16px; margin-bottom:14px; }

                /* Proof upload */
                .proof-zone { border:2px dashed #ffd5cc; border-radius:8px; padding:16px; text-align:center; background:#fff9f8; cursor:pointer; transition:all .2s; }
                .proof-zone:hover { border-color:#ee4d2d; background:#fff4f2; }
                .proof-zone.optional { border-color:#e0e0e0; background:#fafafa; }
                .proof-zone input { display:none; }
                .proof-zone p { font-size:12px; color:#999; margin:0; }
                .proof-zone strong { color:#ee4d2d; }
                .proof-zone.optional strong { color:#555; }
                .anti-fake-badge { display:inline-flex; align-items:center; gap:6px; background:#fff8e1; border:1px solid #ffd54f; border-radius:6px; padding:8px 12px; font-size:11.5px; color:#795548; margin-bottom:14px; line-height:1.5; }

                /* Verified badge on submitted reviews */
                .verified-review-badge { display:inline-flex; align-items:center; gap:4px; background:#e8f8f6; color:#26AA99; font-size:11px; font-weight:700; padding:5px 11px; border-radius:20px; }
            </style>

            <h2 style="font-size:18px; font-weight:500; color:#333; margin-bottom:4px;">My Purchases</h2>
            <p style="font-size:14px; color:#555; margin-bottom:25px; padding-bottom:20px; border-bottom:1px solid #efefef;">Track your orders from payment to doorstep</p>

            <div id="purchases-list">
                <?php if(empty($purchase_groups)): ?>
                    <div style="text-align:center; padding:50px; color:#999;">
                        <i data-lucide="shopping-bag" style="width:48px; height:48px; color:#ddd; margin-bottom:10px; display:block; margin-left:auto; margin-right:auto;"></i>
                        <p style="font-size:14px; font-weight:600;">No orders yet.</p>
                        <a href="<?= base_url('/') ?>" style="font-size:13px; color:#ee4d2d; font-weight:700; margin-top:8px; display:inline-block;">Start Shopping →</a>
                    </div>
                <?php else: foreach($purchase_groups as $orderId => $group):
                    $status = $group['info']['status'];

                    /* ── Tracker step states ── */
                    $steps = [
                        ['key'=>'Pending',    'icon'=>'⏳', 'label'=>'Order Placed'],
                        ['key'=>'Processing', 'icon'=>'⚙️',  'label'=>'Processing'],
                        ['key'=>'Shipped',    'icon'=>'🚚', 'label'=>'Shipped'],
                        ['key'=>'Delivered',  'icon'=>'🏠', 'label'=>'Delivered'],
                    ];
                    $order_chain = ['Pending','Processing','Shipped','Delivered'];
                    $currentIdx  = array_search($status, $order_chain);
                    $isCancelled = ($status === 'Cancelled');
                ?>
                <div class="order-card-new">
                    <!-- Header -->
                    <div class="order-card-head">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <i data-lucide="receipt" style="width:14px; color:#bbb;"></i>
                            <span style="font-size:13px; color:#555; font-weight:600;">Order</span>
                            <span style="font-size:13px; font-weight:800; color:#222;">#<?= str_pad($orderId, 6, '0', STR_PAD_LEFT) ?></span>
                            <span style="font-size:11px; color:#bbb;">·</span>
                            <span style="font-size:11.5px; color:#aaa;"><?= date('M d, Y', strtotime($group['info']['date'])) ?></span>
                        </div>
                        <span class="order-status-pill pill-<?= $status ?>">
                            <?php
                            $statusIcons = ['Delivered'=>'✓','Pending'=>'⏳','Processing'=>'⚙️','Shipped'=>'🚚','Cancelled'=>'✕'];
                            echo ($statusIcons[$status] ?? '•') . ' ' . $status;
                            ?>
                        </span>
                    </div>

                    <!-- ── ORDER TRACKER ── -->
                    <?php if(!$isCancelled): ?>
                    <div class="order-tracker">
                        <?php foreach($steps as $i => $step):
                            if ($currentIdx === false) { $dotClass = 'waiting'; $lblClass = ''; }
                            elseif ($i < $currentIdx)  { $dotClass = 'done';    $lblClass = 'done'; }
                            elseif ($i === $currentIdx){ $dotClass = 'active';  $lblClass = 'active'; }
                            else                        { $dotClass = 'waiting'; $lblClass = ''; }
                        ?>
                            <div class="tracker-step">
                                <div class="tracker-dot <?= $dotClass ?>">
                                    <?php if($i < $currentIdx): ?>✓<?php else: ?><?= $step['icon'] ?><?php endif; ?>
                                </div>
                                <div class="tracker-label <?= $lblClass ?>"><?= $step['label'] ?></div>
                            </div>
                            <?php if($i < count($steps)-1): ?>
                                <div class="tracker-line <?= ($currentIdx !== false && $i < $currentIdx) ? 'done' : 'pending' ?>"></div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div style="padding:14px 20px; background:#fff5f5; border-bottom:1px solid #fce4e4; display:flex; align-items:center; gap:10px;">
                        <span style="font-size:18px;">❌</span>
                        <div>
                            <span style="font-size:13px; font-weight:700; color:#E53935;">Order Cancelled</span>
                            <?php if(!empty($group['info']['cancel_reason'])): ?>
                                <span style="font-size:12px; color:#999; margin-left:8px;">Reason: <em><?= esc($group['info']['cancel_reason']) ?></em></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Items -->
                    <?php foreach($group['items'] as $item): ?>
                    <div style="padding:14px 20px; display:flex; gap:14px; align-items:center; border-bottom:1px solid #f9f9f9;">
                        <img src="<?= base_url('uploads/products/'.$item['primary_img_url']) ?>"
                             style="width:72px; height:72px; object-fit:cover; border:1px solid #eee; border-radius:6px; flex-shrink:0;"
                             onerror="this.src='https://via.placeholder.com/72?text=?'">
                        <div style="flex:1; min-width:0;">
                            <p style="font-size:14px; color:#222; font-weight:600; margin-bottom:4px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= esc($item['name']) ?></p>
                            <p style="font-size:14px; color:#ee4d2d; font-weight:700;">₱<?= number_format($item['price'], 2) ?></p>
                        </div>
                        <?php if($status === 'Delivered'): ?>
                            <?php if($item['has_reviewed']): ?>
                                <span class="verified-review-badge">
                                    <i data-lucide="star" style="width:11px; fill:#26AA99; stroke:#26AA99;"></i> Reviewed
                                </span>
                            <?php else: ?>
                                <button onclick="openReviewModal(<?= $item['product_id'] ?>, <?= $orderId ?>, '<?= esc(addslashes($item['name'])) ?>')"
                                    style="background:#ee4d2d; color:#fff; border:none; padding:8px 16px; border-radius:6px; cursor:pointer; font-size:13px; font-weight:700; flex-shrink:0; display:inline-flex; align-items:center; gap:5px; white-space:nowrap;">
                                    <i data-lucide="star" style="width:13px;"></i> Rate Product
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>

                    <!-- Footer -->
                    <div style="padding:12px 20px; background:#fafafa; display:flex; justify-content:space-between; align-items:center; border-top:1px solid #f0f0f0;">
                        <div>
                            <?php if($status === 'Pending'): ?>
                                <button onclick="openCancelModal(<?= $orderId ?>)"
                                    style="background:none; border:1.5px solid #E53935; color:#E53935; padding:6px 13px; border-radius:5px; font-size:12px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:4px;"
                                    onmouseover="this.style.background='#ffebee'" onmouseout="this.style.background='none'">
                                    ✕ Cancel Order
                                </button>
                            <?php else: ?>
                                <span style="font-size:12px; color:#bbb;"><?= count($group['items']) ?> item(s)</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span style="font-size:13px; color:#555;">Total: </span>
                            <span style="font-size:18px; color:#ee4d2d; font-weight:700;">₱<?= number_format($group['info']['total'], 2) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <div id="tab-password" class="tab-content">
            <h2 style="font-size: 18px; font-weight: 500; color: #333; margin-bottom: 4px;">Change Password</h2>
            <p style="font-size: 14px; color: #555; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #efefef;">Keep your account secure by using a strong password.</p>

            <?php if(session()->getFlashdata('pw_success')): ?>
                <div style="background:#E8F5E9; color:#2E7D32; padding:12px; margin-bottom:20px; border-radius:4px; border: 1px solid #A5D6A7;">
                    <?= session()->getFlashdata('pw_success') ?>
                </div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('pw_error')): ?>
                <div style="background:#FFEBEE; color:#C62828; padding:12px; margin-bottom:20px; border-radius:4px; border: 1px solid #EF9A9A;">
                    <?= session()->getFlashdata('pw_error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/account/change-password') ?>" method="POST" style="max-width: 460px;">
                <?= csrf_field() ?>

                <div class="form-grid">
                    <label class="form-label">Current Password</label>
                    <div style="position:relative;">
                        <input type="password" name="current_password" id="pw_current" class="form-input" required placeholder="Enter current password" style="padding-right:38px;">
                        <button type="button" onclick="togglePw('pw_current','eye_current')" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#aaa;padding:0;">
                            <i data-lucide="eye" id="eye_current" style="width:16px;"></i>
                        </button>
                    </div>
                </div>

                <div class="form-grid">
                    <label class="form-label">New Password</label>
                    <div style="position:relative;">
                        <input type="password" name="new_password" id="pw_new" class="form-input" required placeholder="At least 8 characters" style="padding-right:38px;" oninput="checkPwStrength(this.value)">
                        <button type="button" onclick="togglePw('pw_new','eye_new')" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#aaa;padding:0;">
                            <i data-lucide="eye" id="eye_new" style="width:16px;"></i>
                        </button>
                    </div>
                </div>

                <!-- Password strength bar -->
                <div class="form-grid" style="margin-top:-8px;">
                    <div></div>
                    <div>
                        <div style="display:flex;gap:4px;margin-bottom:4px;">
                            <div id="pwbar1" style="flex:1;height:4px;border-radius:2px;background:#e0e0e0;transition:background .3s;"></div>
                            <div id="pwbar2" style="flex:1;height:4px;border-radius:2px;background:#e0e0e0;transition:background .3s;"></div>
                            <div id="pwbar3" style="flex:1;height:4px;border-radius:2px;background:#e0e0e0;transition:background .3s;"></div>
                            <div id="pwbar4" style="flex:1;height:4px;border-radius:2px;background:#e0e0e0;transition:background .3s;"></div>
                        </div>
                        <p id="pwStrengthLabel" style="font-size:11px;color:#aaa;margin:0;"></p>
                    </div>
                </div>

                <div class="form-grid">
                    <label class="form-label">Confirm New Password</label>
                    <div style="position:relative;">
                        <input type="password" name="confirm_password" id="pw_confirm" class="form-input" required placeholder="Re-enter new password" style="padding-right:38px;" oninput="checkPwMatch()">
                        <button type="button" onclick="togglePw('pw_confirm','eye_confirm')" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#aaa;padding:0;">
                            <i data-lucide="eye" id="eye_confirm" style="width:16px;"></i>
                        </button>
                    </div>
                </div>
                <div class="form-grid" style="margin-top:-8px;">
                    <div></div>
                    <p id="pwMatchLabel" style="font-size:11px;color:#aaa;margin:0;min-height:16px;"></p>
                </div>

                <div class="form-grid" style="margin-top:20px;">
                    <div></div>
                    <button type="submit" style="background:#ee4d2d;border:none;color:#fff;padding:10px 25px;cursor:pointer;border-radius:4px;font-size:14px;font-weight:600;">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

        <div id="tab-privacy" class="tab-content">
            <h2 style="font-size: 18px; font-weight: 500; color: #333; margin-bottom: 4px;">Privacy & Security</h2>
            <p style="font-size: 14px; color: #555; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #efefef;">Manage your data, verify your identity, and control your account.</p>

            <div style="background: #fff; border: 1px solid #e0e0e0; border-radius: 4px; padding: 24px; margin-bottom: 24px; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 8px; display: flex; align-items: center; gap: 8px; color: #333;">
                    <i data-lucide="shield-check" style="color: #26AA99; width: 20px;"></i> Account Verification
                </h3>
                <p style="font-size: 13px; color: #757575; margin-bottom: 16px; line-height: 1.5;">Verify your email address to secure your account, recover passwords easily, and prove you are a real user (Not a bot/AI).</p>
                
                <?php if($user['is_email_verified'] == 1): ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; background: #e8f5e9; padding: 14px 18px; border-radius: 4px; border: 1px solid #c8e6c9;">
                        <div>
                            <span style="font-size: 12px; color: #2e7d32; text-transform: uppercase; letter-spacing: 0.5px;">Registered Email</span><br>
                            <strong style="font-size: 14px; color: #1b5e20;"><?= esc($user['email']) ?></strong>
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px; color: #2e7d32; font-weight: 600; font-size: 14px;">
                            <i data-lucide="check-circle" style="width: 20px;"></i> Verified Account
                        </div>
                    </div>
                <?php else: ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; background: #fafafa; padding: 14px 18px; border-radius: 4px; border: 1px solid #f0f0f0;">
                        <div>
                            <span style="font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">Registered Email</span><br>
                            <strong style="font-size: 14px; color: #222;"><?= esc($user['email']) ?></strong>
                        </div>
                        <form action="<?= base_url('/account/verify-email') ?>" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" style="background: #fff; border: 1px solid #26AA99; color: #26AA99; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-size: 13px; font-weight: 600; transition: all 0.2s;" onmouseover="this.style.background='#f0fbf9'" onmouseout="this.style.background='#fff'">
                                Send Verification Link
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <div style="background: #fff; border: 1px solid #ffcdd2; border-radius: 4px; padding: 24px; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 8px; color: #d32f2f; display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="alert-triangle" style="width: 20px;"></i> Danger Zone: Delete Account
                </h3>
                <p style="font-size: 13px; color: #757575; margin-bottom: 16px; line-height: 1.5;">Permanently delete your account and all associated data (orders, addresses, reviews). <strong>This action cannot be undone.</strong></p>
                
                <form action="<?= base_url('/account/delete-account') ?>" method="POST" onsubmit="return confirm('Are you absolutely sure you want to PERMANENTLY delete your account? You will lose all your data and order history.');">
                    <?= csrf_field() ?>
                    <button type="submit" style="background: #d32f2f; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-size: 13px; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#b71c1c'" onmouseout="this.style.background='#d32f2f'">
                        Delete My Account
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- ── REVIEW MODAL (Anti-Fake Verified Buyer System) ── -->
<div id="reviewModal">
    <div class="review-modal-box">
        <div class="review-modal-header">
            <button class="review-modal-close" onclick="closeReviewModal()">×</button>
            <h3>Rate This Product</h3>
            <p id="review-product-name" style="opacity:.85; font-size:12px; margin-top:2px;"></p>
        </div>
        <div class="review-modal-body">
            <form action="<?= base_url('/account/submit-review') ?>" method="POST" enctype="multipart/form-data" id="reviewForm">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" id="modal_product_id">
                <input type="hidden" name="order_id"   id="modal_order_id">

                <!-- Anti-fake notice -->
                <div class="anti-fake-badge">
                    🛡️ <span><strong>Verified Buyer Review</strong> — Only confirmed deliveries can review. Fake reviews are automatically rejected by the system.</span>
                </div>

                <!-- Star Rating -->
                <span class="review-section-label">Your Rating <span style="color:#ee4d2d;">*</span></span>
                <div class="star-row-rev" id="starRow">
                    <input type="radio" name="rating" id="rev5" value="5" checked>
                    <label for="rev5" title="Excellent">★</label>
                    <input type="radio" name="rating" id="rev4" value="4">
                    <label for="rev4" title="Good">★</label>
                    <input type="radio" name="rating" id="rev3" value="3">
                    <label for="rev3" title="Fair">★</label>
                    <input type="radio" name="rating" id="rev2" value="2">
                    <label for="rev2" title="Poor">★</label>
                    <input type="radio" name="rating" id="rev1" value="1">
                    <label for="rev1" title="Terrible">★</label>
                </div>
                <p class="star-hint" id="starHint">⭐ Excellent — You loved it!</p>

                <!-- Comment -->
                <span class="review-section-label">Your Review</span>
                <textarea name="comment" id="reviewComment" rows="3"
                    style="width:100%; padding:10px 12px; border:1.5px solid #e8e8e8; border-radius:6px; font-size:13px; font-family:inherit; resize:vertical; outline:none; margin-bottom:4px;"
                    placeholder="Share your honest experience with this product..."
                    onfocus="this.style.borderColor='#ee4d2d'" onblur="this.style.borderColor='#e8e8e8'"></textarea>
                <p style="font-size:11px; color:#ccc; text-align:right; margin-bottom:16px;"><span id="charCount">0</span> characters</p>

                <!-- Photo/Video Proof -->
                <span class="review-section-label" id="proofLabel">
                    📷 Photo / Video Proof
                    <span id="proofRequired" style="color:#ee4d2d; font-size:11px; font-weight:600; margin-left:4px;">*Required for 5-star</span>
                </span>
                <div class="proof-zone" id="proofZone" onclick="document.getElementById('review_media').click()">
                    <div style="font-size:24px; margin-bottom:4px;">📸</div>
                    <p><strong>Click to upload</strong> photo or video of the item you received</p>
                    <p style="font-size:11px; color:#ccc; margin-top:3px;">JPG, PNG, GIF, MP4 · Max 10MB each</p>
                    <input type="file" name="review_media[]" id="review_media" accept="image/*,video/*" multiple onchange="handleProofSelect(this)">
                </div>
                <div id="proofPreview" style="display:none; margin-top:8px; display:flex; gap:7px; flex-wrap:wrap;"></div>

                <div style="display:flex; flex-direction:column; gap:8px; margin-top:18px;">
                    <button type="submit" style="width:100%; background:linear-gradient(135deg,#ee4d2d,#ff6b47); color:#fff; border:none; padding:13px; border-radius:7px; font-size:14px; font-weight:700; cursor:pointer; box-shadow:0 4px 14px rgba(238,77,45,.3);">
                        Submit Verified Review
                    </button>
                    <button type="button" onclick="closeReviewModal()" style="width:100%; background:#f5f5f5; color:#555; border:none; padding:12px; border-radius:7px; font-size:13px; font-weight:600; cursor:pointer;">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cancel Order Modal -->
<div id="cancelModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); align-items:center; justify-content:center; z-index:9999;">
    <div style="background:#fff; width:460px; max-width:94vw; border-radius:12px; padding:36px 32px; box-shadow:0 24px 80px rgba(0,0,0,.22); position:relative;">
        <button onclick="closeCancelModal()" style="position:absolute;top:14px;right:16px;background:none;border:none;font-size:22px;color:#bbb;cursor:pointer;line-height:1;">×</button>

        <div style="width:56px;height:56px;border-radius:50%;background:#ffebee;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <span style="font-size:24px;">✕</span>
        </div>

        <h3 style="font-size:19px;font-weight:800;color:#1a1a1a;text-align:center;margin-bottom:6px;">Cancel This Order?</h3>
        <p style="font-size:13px;color:#888;text-align:center;margin-bottom:24px;line-height:1.6;">This cannot be undone. Please tell us why you're cancelling.</p>

        <input type="hidden" id="cancel_order_id">

        <label style="font-size:13px;font-weight:700;color:#444;display:block;margin-bottom:8px;">
            Reason for cancellation <span style="color:#E53935;">*</span>
        </label>
        <select id="cancel-reason-select" onchange="document.getElementById('cancel-other-wrap').style.display=this.value==='Other'?'block':'none'"
            style="width:100%;border:1.5px solid #e0e0e0;border-radius:6px;padding:10px 14px;font-size:13px;color:#333;font-family:inherit;outline:none;background:#fafafa;margin-bottom:14px;cursor:pointer;">
            <option value="">— Select a reason —</option>
            <option value="I changed my mind">🙅 I changed my mind</option>
            <option value="I ordered by mistake">😬 I ordered by mistake</option>
            <option value="Found a better price elsewhere">💸 Found a better price elsewhere</option>
            <option value="Delivery time is too long">🕐 Delivery time is too long</option>
            <option value="Incorrect item ordered">📦 Incorrect item ordered</option>
            <option value="Payment issue">💳 Payment issue</option>
            <option value="Other">✏️ Other (please describe)</option>
        </select>

        <div id="cancel-other-wrap" style="display:none;margin-bottom:14px;">
            <label style="font-size:13px;font-weight:700;color:#444;display:block;margin-bottom:6px;">Please describe your reason</label>
            <textarea id="cancel-other-text" maxlength="300" placeholder="Tell us more..."
                style="width:100%;border:1.5px solid #e0e0e0;border-radius:6px;padding:10px 14px;font-size:13px;font-family:inherit;resize:vertical;outline:none;box-sizing:border-box;min-height:80px;"></textarea>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px;">
            <button onclick="closeCancelModal()" style="flex:1;padding:12px;border-radius:6px;font-size:14px;font-weight:700;cursor:pointer;border:1.5px solid #e0e0e0;background:#f5f5f5;color:#555;">Keep Order</button>
            <button id="cancel-submit-btn" onclick="submitCancelOrder()" style="flex:1;padding:12px;border-radius:6px;font-size:14px;font-weight:700;cursor:pointer;border:none;background:#E53935;color:#fff;">Confirm Cancellation</button>
        </div>
    </div>
</div>

<!-- Toast container for cancel notifications -->
<div id="cancel-toast-container" style="position:fixed;bottom:28px;right:28px;z-index:99999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>

<script>
    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.sidebar-btn').forEach(el => el.classList.remove('active'));
        
        document.getElementById('tab-' + tabId).classList.add('active');
        const btn = document.getElementById('btn-' + tabId);
        if(btn) btn.classList.add('active');
    }

    // Auto-open tab from URL param (e.g. ?tab=password)
    (function() {
        const params = new URLSearchParams(window.location.search);
        const tab = params.get('tab');
        if (tab && document.getElementById('tab-' + tab)) {
            switchTab(tab);
        }
    })();

    function togglePw(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            input.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        lucide.createIcons();
    }

    function checkPwStrength(val) {
        const bars   = [document.getElementById('pwbar1'),document.getElementById('pwbar2'),document.getElementById('pwbar3'),document.getElementById('pwbar4')];
        const label  = document.getElementById('pwStrengthLabel');
        let score = 0;
        if (val.length >= 8)                          score++;
        if (/[A-Z]/.test(val) && /[a-z]/.test(val))  score++;
        if (/[0-9]/.test(val))                        score++;
        if (/[^A-Za-z0-9]/.test(val))                score++;
        const colors  = ['#e53935','#fb8c00','#fdd835','#43a047'];
        const labels  = ['Weak','Fair','Good','Strong'];
        bars.forEach((b,i) => { b.style.background = i < score ? colors[score-1] : '#e0e0e0'; });
        label.textContent = val.length ? labels[score-1] || '' : '';
        label.style.color = score > 0 ? colors[score-1] : '#aaa';
    }

    function checkPwMatch() {
        const a = document.getElementById('pw_new').value;
        const b = document.getElementById('pw_confirm').value;
        const lbl = document.getElementById('pwMatchLabel');
        if (!b) { lbl.textContent = ''; return; }
        if (a === b) { lbl.textContent = '✓ Passwords match'; lbl.style.color = '#43a047'; }
        else         { lbl.textContent = '✗ Passwords do not match'; lbl.style.color = '#e53935'; }
    }

    function openReviewModal(prodId, ordId, productName) {
        document.getElementById('modal_product_id').value = prodId;
        document.getElementById('modal_order_id').value   = ordId;
        document.getElementById('review-product-name').textContent = productName || '';
        document.getElementById('reviewComment').value = '';
        document.getElementById('charCount').textContent = '0';
        document.getElementById('proofPreview').innerHTML = '';
        document.getElementById('proofPreview').style.display = 'none';
        document.getElementById('rev5').checked = true;
        updateStarHint(5);
        updateProofZone(5);
        document.getElementById('reviewModal').classList.add('open');
    }
    function closeReviewModal() {
        document.getElementById('reviewModal').classList.remove('open');
    }
    document.getElementById('reviewModal').addEventListener('click', function(e) {
        if (e.target === this) closeReviewModal();
    });

    const starHints = {5:'⭐ Excellent — You loved it!', 4:'👍 Good — Worth it!', 3:'😐 Fair — It was okay.', 2:'👎 Poor — Disappointed.', 1:'😡 Terrible — Very bad.'};
    function updateStarHint(v) {
        document.getElementById('starHint').textContent = starHints[v] || '';
    }
    function updateProofZone(v) {
        const zone = document.getElementById('proofZone');
        const req  = document.getElementById('proofRequired');
        if (parseInt(v) === 5) {
            zone.classList.remove('optional');
            req.style.display = 'inline';
            req.textContent   = '*Required for 5-star';
            req.style.color   = '#ee4d2d';
        } else {
            zone.classList.add('optional');
            req.textContent = '(Optional)';
            req.style.color = '#aaa';
        }
    }
    document.querySelectorAll('.star-row-rev input').forEach(inp => {
        inp.addEventListener('change', () => {
            updateStarHint(parseInt(inp.value));
            updateProofZone(parseInt(inp.value));
        });
    });
    document.getElementById('reviewComment').addEventListener('input', function() {
        document.getElementById('charCount').textContent = this.value.length;
    });
    function handleProofSelect(input) {
        const preview = document.getElementById('proofPreview');
        preview.innerHTML = '';
        if (!input.files.length) { preview.style.display = 'none'; return; }
        preview.style.display = 'flex';
        Array.from(input.files).forEach(file => {
            const wrap = document.createElement('div');
            wrap.style.cssText = 'width:60px;height:60px;border-radius:7px;overflow:hidden;border:2px solid #ffd5cc;flex-shrink:0;';
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
                img.src = URL.createObjectURL(file);
                wrap.appendChild(img);
            } else {
                wrap.innerHTML = '<div style="width:100%;height:100%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:20px;">🎬</div>';
            }
            preview.appendChild(wrap);
        });
    }

    function showAddForm() {
        document.getElementById('edit-address-form').style.display = 'none';
        document.getElementById('new-address-form').style.display = 'block';
    }

    function openEditForm(address) {
        document.getElementById('new-address-form').style.display = 'none';
        document.getElementById('edit_name').value = address.delivery_name;
        document.getElementById('edit_phone').value = address.delivery_phone;
        document.getElementById('edit_street').value = address.street;
        document.getElementById('edit_city').value = address.city_prov;
        document.getElementById('edit-form-action').action = "<?= base_url('/account/update-address/') ?>" + address.id;
        document.getElementById('edit-address-form').style.display = 'block';
        document.getElementById('edit-address-form').scrollIntoView({ behavior: 'smooth' });
    }

    function closeEditForm() {
        document.getElementById('edit-address-form').style.display = 'none';
    }

    document.getElementById('avatar-input').addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                const icon = document.getElementById('avatar-icon');
                if(icon) icon.style.display = 'none';
                let preview = document.getElementById('avatar-preview');
                if(!preview) {
                    preview = document.createElement('img');
                    preview.id = 'avatar-preview';
                    preview.style.width = '100%'; preview.style.height = '100%'; preview.style.objectFit = 'cover';
                    document.getElementById('avatar-icon').parentNode.appendChild(preview);
                }
                preview.src = e.target.result;
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    function openCancelModal(orderId) {
        document.getElementById('cancel_order_id').value = orderId;
        document.getElementById('cancel-reason-select').value = '';
        document.getElementById('cancel-other-wrap').style.display = 'none';
        document.getElementById('cancel-other-text').value = '';
        const btn = document.getElementById('cancel-submit-btn');
        btn.disabled = false;
        btn.textContent = 'Confirm Cancellation';
        document.getElementById('cancelModal').style.display = 'flex';
    }
    function closeCancelModal() {
        document.getElementById('cancelModal').style.display = 'none';
    }
    document.getElementById('cancelModal').addEventListener('click', function(e) {
        if (e.target === this) closeCancelModal();
    });

    function showCancelToast(type, title, msg) {
        const c = document.getElementById('cancel-toast-container');
        const t = document.createElement('div');
        const colors = {success:'#26AA99', error:'#E53935', warning:'#f5a623'};
        t.style.cssText = `background:#1a1a1a;color:#fff;padding:14px 18px;border-radius:10px;min-width:280px;max-width:360px;box-shadow:0 8px 32px rgba(0,0,0,.28);pointer-events:all;border-left:4px solid ${colors[type]||'#aaa'};`;
        t.innerHTML = `<div style="font-size:13px;font-weight:700;margin-bottom:2px;">${title}</div><div style="font-size:12px;opacity:.75;">${msg}</div>`;
        c.appendChild(t);
        setTimeout(() => { t.style.opacity='0'; t.style.transition='opacity .3s'; setTimeout(()=>t.remove(),300); }, 4000);
    }

    async function submitCancelOrder() {
        const orderId   = document.getElementById('cancel_order_id').value;
        const selectVal = document.getElementById('cancel-reason-select').value;
        const otherVal  = document.getElementById('cancel-other-text').value.trim();

        if (!selectVal) { showCancelToast('warning', 'Select a reason', 'Please choose why you want to cancel.'); return; }
        if (selectVal === 'Other' && !otherVal) { showCancelToast('warning', 'Describe reason', 'Please describe your reason.'); return; }

        const reason = selectVal === 'Other' ? otherVal : selectVal;
        const btn = document.getElementById('cancel-submit-btn');
        btn.disabled = true;
        btn.textContent = 'Cancelling...';

        try {
            const res  = await fetch('<?= base_url('account/cancel-order') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ order_id: orderId, reason: reason })
            });
            const data = await res.json();
            if (data.status === 'success') {
                closeCancelModal();
                showCancelToast('success', 'Order Cancelled', 'Your order has been cancelled successfully.');
                setTimeout(() => location.reload(), 1800);
            } else {
                showCancelToast('error', 'Could Not Cancel', data.message || 'Something went wrong.');
                btn.disabled = false;
                btn.textContent = 'Confirm Cancellation';
            }
        } catch(e) {
            showCancelToast('error', 'Connection Error', 'Could not reach the server. Try again.');
            btn.disabled = false;
            btn.textContent = 'Confirm Cancellation';
        }
    }

    lucide.createIcons();
</script>

<?= $this->endSection() ?>