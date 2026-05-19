<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply — Shoppee Seller Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --orange:       #EE4D2D;
            --orange-dark:  #D44000;
            --orange-light: #FFF3F0;
            --orange-mid:   #FFCBB8;
            --white:        #FFFFFF;
            --bg:           #F7F4F2;
            --border:       #E8E4E0;
            --grayText:     #757575;
            --text:         #1A1A1A;
            --green:        #26AA99;
            --shadow:       0 2px 12px rgba(0,0,0,.08);
            --shadow-lg:    0 12px 48px rgba(0,0,0,.14);
            --radius:       6px;
            --radius-lg:    12px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Top Bar ── */
        .topbar {
            background: var(--orange);
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            box-shadow: 0 2px 8px rgba(238,77,45,.3);
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-logo { font-size: 20px; font-weight: 800; color: #fff; letter-spacing: -.5px; }
        .topbar-sub  { font-size: 12px; color: rgba(255,255,255,.75); margin-left: 10px; font-weight: 500; }
        .topbar-login {
            font-size: 12px; color: #fff; font-weight: 600;
            border: 1px solid rgba(255,255,255,.4); padding: 6px 14px;
            border-radius: var(--radius); text-decoration: none; transition: background .2s;
        }
        .topbar-login:hover { background: rgba(255,255,255,.15); }

        /* ── Page Layout ── */
        .page {
            max-width: 860px;
            margin: 0 auto;
            padding: 36px 20px 60px;
        }

        /* ── Hero Banner ── */
        .hero {
            background: linear-gradient(130deg, var(--orange) 0%, #FF7043 60%, #FF9966 100%);
            border-radius: var(--radius-lg);
            padding: 32px 36px;
            color: #fff;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 28px;
        }
        .hero::before {
            content: '';
            position: absolute;
            right: -40px; top: -60px;
            width: 260px; height: 260px;
            background: rgba(255,255,255,.07);
            border-radius: 50%;
        }
        .hero::after {
            content: '';
            position: absolute;
            right: 40px; bottom: -80px;
            width: 180px; height: 180px;
            background: rgba(255,255,255,.05);
            border-radius: 50%;
        }
        .hero-icon {
            width: 64px; height: 64px;
            background: rgba(255,255,255,.18);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            backdrop-filter: blur(4px);
        }
        .hero-icon svg { width: 32px; height: 32px; color: #fff; }
        .hero-text h1 { font-size: 22px; font-weight: 800; margin-bottom: 6px; }
        .hero-text p  { font-size: 13px; opacity: .85; line-height: 1.6; max-width: 480px; }
        .hero-perks {
            display: flex; gap: 20px; margin-top: 14px;
        }
        .perk {
            display: flex; align-items: center; gap: 6px;
            font-size: 12px; font-weight: 600;
            background: rgba(255,255,255,.15);
            padding: 5px 12px; border-radius: 20px;
            backdrop-filter: blur(4px);
        }
        .perk svg { width: 12px; height: 12px; }

        /* ── Stepper ── */
        .stepper {
            display: flex;
            align-items: center;
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: 24px 32px;
            margin-bottom: 24px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            flex: 1;
            position: relative;
        }
        /* Connector line sits between steps, centered on the dots row */
        .step-connector {
            flex: 1;
            height: 2px;
            background: var(--border);
            align-self: flex-start;
            margin-top: 17px; /* half of 36px dot = 18px - 1px border */
            transition: background .4s;
            min-width: 20px;
        }
        .step-connector.done { background: var(--orange); }
        .step-dot {
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 2px solid var(--border);
            background: var(--white);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700;
            color: var(--grayText);
            flex-shrink: 0;
            transition: all .3s;
            position: relative;
            z-index: 1;
        }
        .step.active .step-dot {
            border-color: var(--orange);
            background: var(--orange);
            color: #fff;
            box-shadow: 0 0 0 4px var(--orange-light);
        }
        .step.done .step-dot {
            border-color: var(--orange);
            background: var(--orange);
            color: #fff;
        }
        .step-label { font-size: 11px; font-weight: 600; color: var(--grayText); white-space: nowrap; text-align: center; }
        .step.active .step-label { color: var(--orange); }
        .step.done .step-label   { color: var(--text); }

        /* ── Form Card ── */
        .form-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        /* ── Step Panels ── */
        .step-panel {
            display: none;
            padding: 32px 36px;
            animation: fadeSlide .3s ease both;
        }
        .step-panel.active { display: block; }

        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Section Label ── */
        .section-label {
            display: flex; align-items: center; gap: 10px;
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .8px;
            color: var(--orange);
            border-bottom: 1px solid var(--border);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .section-label svg { width: 14px; height: 14px; }

        /* ── Grid ── */
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        .full  { grid-column: 1 / -1; }

        /* ── Form Controls ── */
        .field { display: flex; flex-direction: column; gap: 5px; }
        .field label {
            font-size: 12px; font-weight: 600; color: var(--text);
        }
        .field label .req { color: var(--orange); margin-left: 2px; }
        .field input,
        .field select,
        .field textarea {
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            padding: 9px 12px;
            font-size: 13px;
            font-family: inherit;
            outline: none;
            background: var(--white);
            transition: border-color .15s, box-shadow .15s;
            color: var(--text);
        }
        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(238,77,45,.1);
        }
        .field textarea { resize: vertical; min-height: 88px; }
        .field .hint { font-size: 11px; color: var(--grayText); }

        /* ── Upload Box ── */
        .upload-box {
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 20px 16px;
            text-align: center;
            cursor: pointer;
            transition: all .2s;
            position: relative;
            background: #FAFAFA;
        }
        .upload-box:hover { border-color: var(--orange); background: var(--orange-light); }
        .upload-box.has-file { border-color: var(--green); background: #F0FBF9; border-style: solid; }
        .upload-box input[type="file"] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer;
            width: 100%; height: 100%;
        }
        .upload-box svg { width: 26px; height: 26px; color: var(--grayText); margin-bottom: 6px; }
        .upload-box.has-file svg { color: var(--green); }
        .upload-label { font-size: 12px; font-weight: 600; color: var(--grayText); }
        .upload-label strong { color: var(--orange); }
        .upload-box.has-file .upload-label { color: var(--green); }
        .upload-hint { font-size: 10px; color: #aaa; margin-top: 3px; }
        .preview-img {
            width: 64px; height: 64px; object-fit: cover;
            border-radius: var(--radius); border: 2px solid var(--green);
            margin: 8px auto 0; display: block;
        }

        /* ── Navigation Buttons ── */
        .step-nav {
            padding: 18px 36px;
            border-top: 1px solid var(--border);
            background: #FAFAFA;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .btn-back {
            padding: 10px 22px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            background: var(--white);
            font-size: 13px; font-weight: 600;
            cursor: pointer; font-family: inherit;
            color: var(--text);
            display: flex; align-items: center; gap: 7px;
            transition: all .15s;
        }
        .btn-back:hover { border-color: #bbb; }
        .btn-next {
            padding: 10px 26px;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: var(--radius);
            font-size: 13px; font-weight: 700;
            cursor: pointer; font-family: inherit;
            display: flex; align-items: center; gap: 7px;
            transition: opacity .2s;
        }
        .btn-next:hover { opacity: .88; }
        .btn-next svg, .btn-back svg { width: 15px; height: 15px; }

        /* ── Progress ── */
        .progress-bar {
            height: 3px;
            background: var(--orange-light);
        }
        .progress-fill {
            height: 100%;
            background: var(--orange);
            transition: width .4s ease;
            border-radius: 0 3px 3px 0;
        }

        /* ── Terms ── */
        .terms-box {
            display: flex; align-items: flex-start; gap: 10px;
            background: var(--orange-light);
            border: 1.5px solid var(--orange-mid);
            border-radius: var(--radius);
            padding: 14px 16px;
            margin-top: 20px;
            cursor: pointer;
        }
        .terms-box input[type="checkbox"] {
            width: 17px; height: 17px; margin-top: 1px;
            accent-color: var(--orange); flex-shrink: 0; cursor: pointer;
        }
        .terms-box span {
            font-size: 12px; line-height: 1.6; color: var(--text);
        }
        .terms-box a { color: var(--orange); font-weight: 600; }

        /* ── Review Summary (step 4) ── */
        .review-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 12px;
        }
        .review-item {
            background: #FAFAFA; border: 1px solid var(--border);
            border-radius: var(--radius); padding: 12px 14px;
        }
        .review-item .r-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--grayText); margin-bottom: 3px; }
        .review-item .r-value { font-size: 13px; font-weight: 600; }
        .review-docs { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px; }
        .doc-badge {
            display: flex; align-items: center; gap: 6px;
            background: #E8F5E9; border: 1px solid #A5D6A7;
            border-radius: 20px; padding: 4px 12px;
            font-size: 11px; font-weight: 700; color: #2E7D32;
        }
        .doc-badge svg { width: 12px; height: 12px; }

        /* ── Email Auto-Check ── */
        .email-check-wrap { position: relative; }
        .email-spinner {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            width: 16px; height: 16px;
            border: 2px solid var(--border);
            border-top-color: var(--orange);
            border-radius: 50%;
            animation: spin .6s linear infinite;
            display: none;
        }
        @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }
        .verify-status {
            font-size: 12px; font-weight: 600;
            display: flex; align-items: center; gap: 6px;
            margin-top: 5px; min-height: 18px;
        }
        .verify-status.ok      { color: var(--green); }
        .verify-status.err     { color: #C62828; }
        .verify-status.checking{ color: var(--grayText); }

        /* ── Toast Popup ── */
        .toast {
            position: fixed; bottom: 28px; left: 50%; transform: translateX(-50%) translateY(20px);
            background: #1A1A1A; color: #fff;
            padding: 13px 20px; border-radius: 10px;
            font-size: 13px; font-weight: 600;
            display: flex; align-items: center; gap: 10px;
            box-shadow: 0 8px 32px rgba(0,0,0,.22);
            opacity: 0; pointer-events: none;
            transition: opacity .25s, transform .25s;
            z-index: 9999; max-width: 420px; text-align: center;
            white-space: nowrap;
        }
        .toast.show { opacity: 1; transform: translateX(-50%) translateY(0); pointer-events: auto; }
        .toast.toast-err  { background: #C62828; }
        .toast.toast-ok   { background: #1B7A6E; }
        .toast.toast-warn { background: #B35F00; }
        .toast svg { flex-shrink: 0; width: 16px; height: 16px; }

        /* ── Error Modal ── */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,.55);
            display: flex; align-items: center; justify-content: center;
            z-index: 1000; backdrop-filter: blur(3px);
        }
        .modal-box {
            background: var(--white); border-radius: var(--radius-lg);
            padding: 32px 28px; width: 90%; max-width: 400px;
            box-shadow: var(--shadow-lg); text-align: center;
        }
        .modal-icon {
            width: 60px; height: 60px;
            background: #FFEBEE; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }
        .modal-icon svg { width: 28px; height: 28px; color: #C62828; }

        /* Responsive */
        @media (max-width: 600px) {
            .grid2, .grid3 { grid-template-columns: 1fr; }
            .hero-perks { flex-wrap: wrap; }
            .step-panel { padding: 22px 20px; }
            .step-nav   { padding: 14px 20px; }
            .hero { padding: 22px 20px; }
            .step-label { display: none; }
        }
    </style>
</head>
<body>

<?php if(session()->getFlashdata('error')): ?>
<div class="modal-overlay" id="errorModal">
    <div class="modal-box">
        <div class="modal-icon"><i data-lucide="alert-triangle"></i></div>
        <h3 style="font-size:17px;font-weight:800;margin-bottom:8px;">Action Required</h3>
        <p style="font-size:13px;color:var(--grayText);line-height:1.6;margin-bottom:22px;"><?= session()->getFlashdata('error') ?></p>
        <div style="display:flex;gap:10px;justify-content:center;">
            <button onclick="document.getElementById('errorModal').style.display='none'"
                style="padding:9px 18px;border:1.5px solid var(--border);background:var(--white);border-radius:var(--radius);cursor:pointer;font-weight:600;font-family:inherit;font-size:13px;">
                Close
            </button>
            <a href="<?= base_url('/register') ?>"
                style="padding:9px 18px;background:var(--orange);color:#fff;border-radius:var(--radius);text-decoration:none;font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:6px;">
                <i data-lucide="user-plus" style="width:13px;height:13px;"></i> Create Account
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Top Bar -->
<div class="topbar">
    <div style="display:flex;align-items:center;">
        <span class="topbar-logo">Shoppee</span>
        <span class="topbar-sub">Seller Center</span>
    </div>
    <a href="<?= base_url('/seller/login') ?>" class="topbar-login">
        Already a seller? Login
    </a>
</div>

<div class="page">

    <!-- Hero -->
    <div class="hero">
        <div class="hero-icon">
            <i data-lucide="store"></i>
        </div>
        <div class="hero-text">
            <h1>Become a Shoppee Seller</h1>
            <p>Start selling to millions of buyers. Fill out the form — our team reviews applications in 1–3 business days.</p>
            <div class="hero-perks">
                <span class="perk"><i data-lucide="zap"></i> Fast Approval</span>
                <span class="perk"><i data-lucide="shield-check"></i> Secure</span>
                <span class="perk"><i data-lucide="trending-up"></i> Grow Your Business</span>
            </div>
        </div>
    </div>

    <!-- Stepper -->
    <div class="stepper" id="stepper">
        <div class="step active" id="s1">
            <div class="step-dot" id="dot1">1</div>
            <div class="step-label">Personal Info</div>
        </div>
        <div class="step-connector" id="con1"></div>
        <div class="step" id="s2">
            <div class="step-dot" id="dot2">2</div>
            <div class="step-label">Valid ID</div>
        </div>
        <div class="step-connector" id="con2"></div>
        <div class="step" id="s3">
            <div class="step-dot" id="dot3">3</div>
            <div class="step-label">Shop & GCash</div>
        </div>
        <div class="step-connector" id="con3"></div>
        <div class="step" id="s4">
            <div class="step-dot" id="dot4">
                <i data-lucide="check" style="width:14px;height:14px;"></i>
            </div>
            <div class="step-label">Review</div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">

        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="progress-fill" id="progressFill" style="width:25%"></div>
        </div>

        <form action="<?= base_url('/seller/apply') ?>" method="post" enctype="multipart/form-data" id="applyForm" novalidate>
            <?= csrf_field() ?>

            <!-- ── STEP 1: Personal Info ── -->
            <div class="step-panel active" id="panel1">
                <div class="section-label">
                    <i data-lucide="user"></i> Personal Information
                </div>
                <div class="grid2">
                    <div class="field">
                        <label>Full Name <span class="req">*</span></label>
                        <input type="text" name="fullName" value="<?= set_value('fullName') ?>" placeholder="Juan Dela Cruz" required>
                    </div>
                    <div class="field">
                        <label>Email Address <span class="req">*</span></label>
                        <div class="email-check-wrap">
                            <input type="email" name="email" id="emailInput"
                                   value="<?= set_value('email') ?>"
                                   placeholder="juan@email.com"
                                   autocomplete="email"
                                   style="padding-right: 36px; width: 100%;">
                            <div class="email-spinner" id="emailSpinner"></div>
                        </div>
                        <div class="verify-status" id="verifyStatus"></div>
                        <input type="hidden" name="email_verified" id="emailVerifiedFlag" value="">
                    </div>
                    <div class="field">
                        <label>Phone Number <span class="req">*</span></label>
                        <input type="text" name="phone" value="<?= set_value('phone') ?>" placeholder="09XXXXXXXXX" required>
                    </div>
                    <div class="field">
                        <label>Birthday <span class="req">*</span></label>
                        <input type="date" name="birthday" value="<?= set_value('birthday') ?>" required>
                    </div>
                    <div class="field full">
                        <label>Gender <span class="req">*</span></label>
                        <select name="gender" required>
                            <option value="">— Select gender —</option>
                            <option value="male"   <?= set_select('gender','male') ?>>Male</option>
                            <option value="female" <?= set_select('gender','female') ?>>Female</option>
                            <option value="other"  <?= set_select('gender','other') ?>>Prefer not to say</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- ── STEP 2: Valid ID ── -->
            <div class="step-panel" id="panel2">
                <div class="section-label">
                    <i data-lucide="credit-card"></i> Valid Government ID
                </div>
                <div class="grid2">
                    <div class="field full">
                        <label>ID Type <span class="req">*</span></label>
                        <select name="id_type" required>
                            <option value="">— Select ID type —</option>
                            <option value="PhilSys">PhilSys (National ID)</option>
                            <option value="Passport">Passport</option>
                            <option value="Driver's License">Driver's License</option>
                            <option value="SSS">SSS ID</option>
                            <option value="GSIS">GSIS ID</option>
                            <option value="Voter's ID">Voter's ID</option>
                            <option value="PRC ID">PRC ID</option>
                            <option value="Postal ID">Postal ID</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>ID Front Photo <span class="req">*</span></label>
                        <div class="upload-box" id="box_id_front">
                            <input type="file" name="id_front" accept="image/*" required
                                   onchange="handleUpload(this,'box_id_front','prev_id_front')">
                            <i data-lucide="camera"></i>
                            <div class="upload-label">
                                <strong>Upload front</strong> of your ID
                            </div>
                            <div class="upload-hint">JPG, PNG up to 5MB</div>
                            <img id="prev_id_front" class="preview-img" style="display:none;">
                        </div>
                    </div>
                    <div class="field">
                        <label>ID Back Photo <span class="req">*</span></label>
                        <div class="upload-box" id="box_id_back">
                            <input type="file" name="id_back" accept="image/*" required
                                   onchange="handleUpload(this,'box_id_back','prev_id_back')">
                            <i data-lucide="camera"></i>
                            <div class="upload-label">
                                <strong>Upload back</strong> of your ID
                            </div>
                            <div class="upload-hint">JPG, PNG up to 5MB</div>
                            <img id="prev_id_back" class="preview-img" style="display:none;">
                        </div>
                    </div>
                    <div class="field full">
                        <label>Selfie Holding Your ID <span class="req">*</span></label>
                        <div class="upload-box" id="box_selfie" style="max-width:360px;">
                            <input type="file" name="selfie_with_id" accept="image/*" required
                                   onchange="handleUpload(this,'box_selfie','prev_selfie')">
                            <i data-lucide="scan-face"></i>
                            <div class="upload-label">
                                <strong>Upload selfie</strong> with your ID visible
                            </div>
                            <div class="upload-hint">Face and ID must both be clearly visible</div>
                            <img id="prev_selfie" class="preview-img" style="display:none;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── STEP 3: Shop & GCash ── -->
            <div class="step-panel" id="panel3">
                <div class="section-label">
                    <i data-lucide="store"></i> Shop Information
                </div>
                <div class="grid2" style="margin-bottom:24px;">
                    <div class="field">
                        <label>Shop Name <span class="req">*</span></label>
                        <input type="text" name="shopName" value="<?= set_value('shopName') ?>" placeholder="My Awesome Store" required>
                    </div>
                    <div class="field">
                        <label>Main Product Category <span class="req">*</span></label>
                        <select name="category" required>
                            <option value="">— Select category —</option>
                            <option value="Electronics" <?= set_select('category','Electronics') ?>>Electronics</option>
                            <option value="Fashion"     <?= set_select('category','Fashion') ?>>Fashion</option>
                            <option value="Home & Living" <?= set_select('category','Home & Living') ?>>Home & Living</option>
                        </select>
                    </div>
                    <div class="field full">
                        <label>Shop Description</label>
                        <textarea name="shop_description" placeholder="Briefly describe what you plan to sell, your story, or what makes your shop unique..."><?= set_value('shop_description') ?></textarea>
                        <span class="hint">Optional — helps buyers understand your brand</span>
                    </div>
                </div>

                <div class="section-label">
                    <i data-lucide="smartphone"></i> GCash Payment Details
                </div>
                <div class="grid2">
                    <div class="field">
                        <label>GCash Number <span class="req">*</span></label>
                        <input type="text" name="gcash_number" value="<?= set_value('gcash_number') ?>" placeholder="09XXXXXXXXX" required>
                        <span class="hint">Your GCash-registered mobile number</span>
                    </div>
                    <div class="field">
                        <label>GCash QR Code <span class="req">*</span></label>
                        <div class="upload-box" id="box_gcash">
                            <input type="file" name="gcash_qr" accept="image/*" required
                                   onchange="handleUpload(this,'box_gcash','prev_gcash')">
                            <i data-lucide="qr-code"></i>
                            <div class="upload-label">
                                <strong>Upload QR</strong> screenshot from GCash app
                            </div>
                            <div class="upload-hint">JPG, PNG up to 5MB</div>
                            <img id="prev_gcash" class="preview-img" style="display:none;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── STEP 4: Review & Submit ── -->
            <div class="step-panel" id="panel4">
                <div class="section-label">
                    <i data-lucide="clipboard-check"></i> Review Your Application
                </div>

                <p style="font-size:13px;color:var(--grayText);margin-bottom:18px;line-height:1.6;">
                    Please double-check everything before submitting. Our team will contact you via email within 1–3 business days.
                </p>

                <div class="review-grid" id="reviewSummary">
                    <!-- Filled by JS -->
                </div>

                <div style="margin-top:18px;">
                    <div class="section-label" style="margin-bottom:12px;">
                        <i data-lucide="paperclip"></i> Uploaded Documents
                    </div>
                    <div class="review-docs" id="reviewDocs">
                        <!-- Filled by JS -->
                    </div>
                </div>

                <div class="terms-box">
                    <input type="checkbox" name="terms" id="termsCheck" required>
                    <span>I agree to the <a href="#">Seller Terms of Service</a> and confirm all information and documents submitted are accurate and authentic. I understand that falsified information will result in permanent account suspension.</span>
                </div>
            </div>

            <!-- Navigation -->
            <div class="step-nav">
                <button type="button" class="btn-back" id="backBtn" onclick="goBack()" style="visibility:hidden;">
                    <i data-lucide="arrow-left"></i> Back
                </button>
                <div style="display:flex;align-items:center;gap:10px;">
                    <span style="font-size:12px;color:var(--grayText);font-weight:600;" id="stepCounter">Step 1 of 4</span>
                    <button type="button" class="btn-next" id="nextBtn" onclick="goNext()">
                        Next <i data-lucide="arrow-right"></i>
                    </button>
                </div>
            </div>

        </form>
    </div><!-- /form-card -->

</div><!-- /page -->

<!-- Toast notification -->
<div class="toast" id="toast">
    <i data-lucide="alert-circle" id="toastIcon" style="width:16px;height:16px;"></i>
    <span id="toastMsg"></span>
</div>

<script>
    lucide.createIcons();

    let currentStep = 1;
    const totalSteps = 4;

    const stepEls    = document.querySelectorAll('.step');
    const panelEls   = document.querySelectorAll('.step-panel');
    const progress   = document.getElementById('progressFill');
    const backBtn    = document.getElementById('backBtn');
    const nextBtn    = document.getElementById('nextBtn');
    const counter    = document.getElementById('stepCounter');

    // Track file names for review
    const uploadedFiles = { id_front: null, id_back: null, selfie_with_id: null, gcash_qr: null };

    function updateStepper() {
        stepEls.forEach((s, i) => {
            s.classList.remove('active', 'done');
            const dot = s.querySelector('.step-dot');
            if (i + 1 < currentStep) {
                s.classList.add('done');
                dot.innerHTML = '<i data-lucide="check" style="width:14px;height:14px;"></i>';
            } else if (i + 1 === currentStep) {
                s.classList.add('active');
                // restore number for steps 1-3, keep check icon for step 4
                if (i + 1 < 4) dot.innerHTML = (i + 1).toString();
            } else {
                // upcoming — restore number or check icon
                if (i + 1 < 4) dot.innerHTML = (i + 1).toString();
                else dot.innerHTML = '<i data-lucide="check" style="width:14px;height:14px;"></i>';
            }
        });

        // Update connectors
        for (let i = 1; i <= 3; i++) {
            const con = document.getElementById('con' + i);
            if (con) con.classList.toggle('done', i < currentStep);
        }

        panelEls.forEach((p, i) => {
            p.classList.toggle('active', i + 1 === currentStep);
        });
        progress.style.width = (currentStep / totalSteps * 100) + '%';
        backBtn.style.visibility = currentStep > 1 ? 'visible' : 'hidden';
        counter.textContent = `Step ${currentStep} of ${totalSteps}`;

        if (currentStep === totalSteps) {
            nextBtn.innerHTML = '<i data-lucide="send" style="width:15px;height:15px;"></i> Submit Application';
            nextBtn.onclick = submitForm;
            buildReview();
        } else {
            nextBtn.innerHTML = 'Next <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>';
            nextBtn.onclick = goNext;
        }
        lucide.createIcons();
    }

    // ── Toast ───────────────────────────────────────────────────────────
    let toastTimer;
    function showToast(msg, type = 'err', duration = 4000) {
        const toast   = document.getElementById('toast');
        const toastMsg  = document.getElementById('toastMsg');
        const toastIcon = document.getElementById('toastIcon');

        const icons = { err: 'alert-circle', ok: 'check-circle', warn: 'alert-triangle' };
        toastIcon.setAttribute('data-lucide', icons[type] || 'alert-circle');
        toastMsg.textContent = msg;

        toast.className = 'toast toast-' + type + ' show';
        lucide.createIcons();

        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), duration);
    }

    // ── Email Auto-Check ────────────────────────────────────────────────
    let emailVerified  = false;
    let emailDebounce;
    let lastCheckedEmail = '';

    const emailInput   = document.getElementById('emailInput');
    const emailSpinner = document.getElementById('emailSpinner');
    const verifyStatus = document.getElementById('verifyStatus');

    emailInput.addEventListener('input', () => {
        clearTimeout(emailDebounce);
        const email = emailInput.value.trim();

        // Reset immediately on change
        emailVerified = false;
        document.getElementById('emailVerifiedFlag').value = '';
        verifyStatus.className = 'verify-status';
        verifyStatus.innerHTML = '';
        emailInput.style.borderColor = '';
        emailInput.style.boxShadow   = '';

        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return;

        // Debounce 800ms after user stops typing
        emailDebounce = setTimeout(() => checkEmail(email), 800);
    });

    // Also check on blur (when they tab/click away)
    emailInput.addEventListener('blur', () => {
        clearTimeout(emailDebounce);
        const email = emailInput.value.trim();
        if (email && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) && email !== lastCheckedEmail) {
            checkEmail(email);
        }
    });

    async function checkEmail(email) {
        if (email === lastCheckedEmail && emailVerified) return; // already good
        lastCheckedEmail = email;

        // Show spinner
        emailSpinner.style.display = 'block';
        verifyStatus.className = 'verify-status checking';
        verifyStatus.innerHTML = 'Checking…';

        try {
            const fd = new FormData();
            fd.append('email', email);

            const res = await fetch('<?= base_url('seller/check-email') ?>', {
                method : 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body   : fd
            });

            if (!res.ok) {
                throw new Error('HTTP ' + res.status);
            }
            const data = await res.json();

            emailSpinner.style.display = 'none';

            const msgs = {
                ok:             { text: '✓ Account found and verified.',                     type: 'ok',   border: '#26AA99', shadow: 'rgba(38,170,153,.12)' },
                not_found:      { text: 'No Shoppee account with that email. Register first.', type: 'err',  border: '#C62828', shadow: 'rgba(198,40,40,.1)'   },
                not_verified:   { text: 'Email not verified. Please verify your email.',         type: 'warn', border: '#C62828', shadow: 'rgba(198,40,40,.1)'   },
                already_seller: { text: 'This account is already a seller.',                   type: 'warn', border: '#C62828', shadow: 'rgba(198,40,40,.1)'   },
                error:          { text: 'Something went wrong. Try again.',                    type: 'err',  border: '#C62828', shadow: 'rgba(198,40,40,.1)'   },
            };

            const m = msgs[data.status] || msgs.error;

            emailInput.style.borderColor = m.border;
            emailInput.style.boxShadow   = `0 0 0 3px ${m.shadow}`;

            if (data.status === 'ok') {
                emailVerified = true;
                document.getElementById('emailVerifiedFlag').value = '1';
                verifyStatus.className = 'verify-status ok';
                verifyStatus.innerHTML = '<i data-lucide="check-circle" style="width:13px;height:13px;"></i> Account found and verified — you can proceed.';
            } else {
                emailVerified = false;
                verifyStatus.className = 'verify-status err';

                const links = {
                    not_found:      ` <a href="<?= base_url('/register') ?>" style="color:var(--orange);font-weight:700;">Register →</a>`,
                    already_seller: ` <a href="<?= base_url('/seller/login') ?>" style="color:var(--orange);font-weight:700;">Log in →</a>`,
                };
                verifyStatus.innerHTML = m.text + (links[data.status] || '');

                // Show toast popup for errors
                showToast(m.text, m.type);
            }

            lucide.createIcons();

        } catch (e) {
            emailSpinner.style.display = 'none';
            verifyStatus.className = 'verify-status err';
            verifyStatus.innerHTML = 'Check failed (' + e.message + '). See browser console.';
            showToast('Email check failed: ' + e.message, 'err');
            console.error('checkEmail error:', e);
        }
    }
    // ───────────────────────────────────────────────────────────────────

    function validateStep(step) {
        const panel = document.getElementById('panel' + step);
        const required = panel.querySelectorAll('[required]');
        let valid = true;
        required.forEach(el => {
            el.style.borderColor = '';
            if (el.type === 'checkbox') {
                if (!el.checked) valid = false;
            } else if (!el.value.trim()) {
                el.style.borderColor = '#C62828';
                el.style.boxShadow = '0 0 0 3px rgba(198,40,40,.1)';
                valid = false;
            }
        });
        // File inputs in upload boxes
        const fileInputs = panel.querySelectorAll('input[type="file"][required]');
        fileInputs.forEach(fi => {
            if (!fi.files || !fi.files.length) {
                fi.closest('.upload-box').style.borderColor = '#C62828';
                valid = false;
            }
        });

        // Step 1 extra: email must be verified
        if (step === 1 && !emailVerified) {
            const emailInput = document.getElementById('emailInput');
            const statusEl   = document.getElementById('verifyStatus');
            emailInput.style.borderColor = '#C62828';
            emailInput.style.boxShadow   = '0 0 0 3px rgba(198,40,40,.1)';
            if (!statusEl.textContent.trim()) {
                statusEl.className = 'verify-status err';
                statusEl.innerHTML = 'Please enter and verify your email before continuing.';
            }
            showToast('Please verify your email address before continuing.', 'err');
            lucide.createIcons();
            valid = false;
        }

        return valid;
    }

    function goNext() {
        if (!validateStep(currentStep)) {
            shakeCard();
            return;
        }
        if (currentStep < totalSteps) {
            currentStep++;
            updateStepper();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function goBack() {
        if (currentStep > 1) {
            currentStep--;
            updateStepper();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function submitForm() {
        const termsCheck = document.getElementById('termsCheck');
        if (!termsCheck.checked) {
            termsCheck.closest('.terms-box').style.borderColor = '#C62828';
            return;
        }
        document.getElementById('applyForm').submit();
    }

    function shakeCard() {
        const card = document.querySelector('.form-card');
        card.style.animation = 'none';
        card.offsetHeight; // reflow
        card.style.animation = 'shake .35s ease';
        setTimeout(() => card.style.animation = '', 400);
    }

    // Upload handler — preview + mark box as done
    function handleUpload(input, boxId, prevId) {
        const box  = document.getElementById(boxId);
        const prev = document.getElementById(prevId);
        const file = input.files[0];
        if (!file) return;

        uploadedFiles[input.name] = file.name;
        box.classList.add('has-file');
        box.style.borderColor = '';

        const reader = new FileReader();
        reader.onload = e => {
            prev.src = e.target.result;
            prev.style.display = 'block';
        };
        reader.readAsDataURL(file);
        lucide.createIcons();
    }

    // Build review summary
    function buildReview() {
        const get = name => {
            const el = document.querySelector(`[name="${name}"]`);
            return el ? el.value : '—';
        };

        const fields = [
            { label: 'Full Name',    value: get('fullName') },
            { label: 'Email',        value: get('email') },
            { label: 'Phone',        value: get('phone') },
            { label: 'Birthday',     value: get('birthday') },
            { label: 'Gender',       value: get('gender') },
            { label: 'ID Type',      value: get('id_type') },
            { label: 'Shop Name',    value: get('shopName') },
            { label: 'Category',     value: get('category') },
            { label: 'GCash Number', value: get('gcash_number') },
            { label: 'Shop Description', value: get('shop_description') || '—' },
        ];

        const grid = document.getElementById('reviewSummary');
        grid.innerHTML = fields.map(f => `
            <div class="review-item">
                <div class="r-label">${f.label}</div>
                <div class="r-value">${f.value || '—'}</div>
            </div>
        `).join('');

        const docLabels = {
            id_front: 'ID Front', id_back: 'ID Back',
            selfie_with_id: 'Selfie with ID', gcash_qr: 'GCash QR'
        };
        const docsEl = document.getElementById('reviewDocs');
        docsEl.innerHTML = '';
        Object.entries(uploadedFiles).forEach(([key, name]) => {
            if (name) {
                const el = document.createElement('span');
                el.className = 'doc-badge';
                el.innerHTML = `<i data-lucide="check-circle" style="width:12px;height:12px;"></i> ${docLabels[key]}`;
                docsEl.appendChild(el);
            } else {
                const el = document.createElement('span');
                el.className = 'doc-badge';
                el.style.background = '#FFEBEE';
                el.style.borderColor = '#EF9A9A';
                el.style.color = '#C62828';
                el.innerHTML = `<i data-lucide="alert-circle" style="width:12px;height:12px;"></i> ${docLabels[key]} missing`;
                docsEl.appendChild(el);
            }
        });
        lucide.createIcons();
    }

    // Clear red borders on focus
    document.querySelectorAll('input, select, textarea').forEach(el => {
        el.addEventListener('focus', () => {
            el.style.borderColor = '';
            el.style.boxShadow = '';
        });
    });
</script>

<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        20%       { transform: translateX(-6px); }
        40%       { transform: translateX(6px); }
        60%       { transform: translateX(-4px); }
        80%       { transform: translateX(4px); }
    }
</style>

</body>
</html>

<?php
/*
 * ─────────────────────────────────────────────────────────────────────────────
 *  ADD THIS METHOD to your Seller (or Auth) Controller
 *  Route: POST /seller/check-email
 * ─────────────────────────────────────────────────────────────────────────────
 *
 *  public function checkEmail()
 *  {
 *      if (! $this->request->isAJAX()) {
 *          return $this->response->setStatusCode(403);
 *      }
 *
 *      $email = trim($this->request->getJSON(true)['email'] ?? '');
 *
 *      if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
 *          return $this->response->setJSON(['status' => 'error']);
 *      }
 *
 *      $userModel = new \App\Models\UserModel();
 *      $user = $userModel->where('email', $email)->first();
 *
 *      if (! $user) {
 *          // No account exists with this email
 *          return $this->response->setJSON(['status' => 'not_found']);
 *      }
 *
 *      if (! $user['email_verified_at'] && ! $user['is_verified']) {
 *          // Account exists but email not verified
 *          return $this->response->setJSON(['status' => 'not_verified']);
 *      }
 *
 *      $sellerModel = new \App\Models\SellerModel();
 *      $existing = $sellerModel->where('user_id', $user['id'])->first();
 *      if ($existing) {
 *          // Already has a seller account
 *          return $this->response->setJSON(['status' => 'already_seller']);
 *      }
 *
 *      // All good — account exists, verified, no seller profile yet
 *      return $this->response->setJSON(['status' => 'ok']);
 *  }
 *
 * ─────────────────────────────────────────────────────────────────────────────
 *  Also add the route in app/Config/Routes.php:
 *
 *  $routes->post('seller/check-email', 'SellerController::checkEmail');
 *
 * ─────────────────────────────────────────────────────────────────────────────
 *  And in your apply() POST handler, re-validate server-side:
 *
 *  $email = $this->request->getPost('email');
 *  $user  = $userModel->where('email', $email)->first();
 *
 *  if (! $user) {
 *      return redirect()->back()->withInput()
 *          ->with('error', 'No account found with that email. Please register first.');
 *  }
 *  if (! $user['email_verified_at'] && ! $user['is_verified']) {
 *      return redirect()->back()->withInput()
 *          ->with('error', 'Your email is not verified. Please verify it before applying.');
 *  }
 *  $existing = $sellerModel->where('user_id', $user['id'])->first();
 *  if ($existing) {
 *      return redirect()->back()->withInput()
 *          ->with('error', 'This account already has a seller profile.');
 *  }
 * ─────────────────────────────────────────────────────────────────────────────
 */
?>