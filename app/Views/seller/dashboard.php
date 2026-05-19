<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Centre — Shoppee</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/lucide@latest/dist/lucide.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --brand:       #EE4D2D;
            --brand-dark:  #C73A1E;
            --brand-pale:  #FFF0ED;
            --brand-soft:  #FDE0D9;
            --ink:         #1A1A1A;
            --ink-2:       #4A4A4A;
            --ink-3:       #878787;
            --line:        #EBEBEB;
            --line-soft:   #F4F4F4;
            --surface:     #FFFFFF;
            --canvas:      #F7F6F4;
            --green:       #16A34A;
            --green-pale:  #DCFCE7;
            --amber:       #D97706;
            --amber-pale:  #FEF3C7;
            --red:         #DC2626;
            --red-pale:    #FEE2E2;
            --blue:        #2563EB;
            --blue-pale:   #DBEAFE;
            --r:           6px;
            --r-lg:        10px;
            --r-xl:        16px;
            --shadow-sm:   0 1px 3px rgba(0,0,0,.07), 0 1px 2px rgba(0,0,0,.04);
            --shadow:      0 4px 12px rgba(0,0,0,.08), 0 1px 4px rgba(0,0,0,.04);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 14px; }
        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            background: var(--canvas);
            color: var(--ink);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* ━━━━━━━━━━━━ TOP NAV ━━━━━━━━━━━━ */
        .topnav {
            background: var(--brand);
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topnav-left { display: flex; align-items: center; gap: 14px; }
        .logo {
            font-size: 19px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -.4px;
        }
        .pipe { width: 1px; height: 18px; background: rgba(255,255,255,.3); }
        .topnav-sub { font-size: 12.5px; font-weight: 500; color: rgba(255,255,255,.8); letter-spacing: .3px; }
        .topnav-right { display: flex; align-items: center; gap: 12px; }
        .seller-pill {
            font-size: 12.5px;
            font-weight: 600;
            color: rgba(255,255,255,.92);
            background: rgba(255,255,255,.15);
            padding: 5px 12px;
            border-radius: 20px;
        }
        .logout-link {
            font-size: 12px;
            color: rgba(255,255,255,.75);
            text-decoration: none;
            padding: 5px 10px;
            border-radius: var(--r);
            border: 1px solid rgba(255,255,255,.3);
            transition: all .15s;
        }
        .logout-link:hover { background: rgba(255,255,255,.15); color: #fff; }

        /* ━━━━━━━━━━━━ LAYOUT ━━━━━━━━━━━━ */
        .layout { display: flex; min-height: calc(100vh - 54px); }

        /* ━━━━━━━━━━━━ SIDEBAR ━━━━━━━━━━━━ */
        .sidebar {
            width: 228px;
            background: var(--surface);
            border-right: 1px solid var(--line);
            padding: 20px 12px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .sidebar-group { margin-bottom: 20px; }
        .sidebar-heading {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--ink-3);
            padding: 0 10px;
            margin-bottom: 6px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8.5px 10px;
            border-radius: var(--r);
            font-size: 13.5px;
            font-weight: 500;
            color: var(--ink-2);
            text-decoration: none;
            cursor: pointer;
            transition: all .14s;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-family: inherit;
        }
        .nav-item i { width: 16px; height: 16px; opacity: .7; }
        .nav-item:hover { background: var(--line-soft); color: var(--ink); }
        .nav-item.active { background: var(--brand-pale); color: var(--brand); font-weight: 600; }
        .nav-item.active i { opacity: 1; }

        /* ━━━━━━━━━━━━ MAIN ━━━━━━━━━━━━ */
        .main { flex: 1; padding: 28px 30px; overflow-x: auto; }

        /* ━━━━━━━━━━━━ PAGE HEADER ━━━━━━━━━━━━ */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 22px;
        }
        .page-title { font-size: 20px; font-weight: 700; letter-spacing: -.3px; }
        .page-sub { font-size: 13px; color: var(--ink-3); margin-top: 3px; }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--brand);
            color: #fff;
            border: none;
            padding: 9px 18px;
            border-radius: var(--r);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: background .15s, transform .1s;
        }
        .btn-primary:hover { background: var(--brand-dark); }
        .btn-primary:active { transform: scale(.98); }
        .btn-primary svg { width: 15px; height: 15px; }

        /* ━━━━━━━━━━━━ FLASH ━━━━━━━━━━━━ */
        .flash {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px 14px;
            border-radius: var(--r);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
        }
        .flash svg { width: 16px; height: 16px; flex-shrink: 0; }
        .flash-success { background: var(--green-pale); color: #15803D; border: 1px solid #BBF7D0; }
        .flash-error   { background: var(--red-pale);   color: #B91C1C; border: 1px solid #FECACA; }

        /* ━━━━━━━━━━━━ STATS GRID ━━━━━━━━━━━━ */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            padding: 18px 20px;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--brand);
            opacity: 0;
            transition: opacity .2s;
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-icon {
            width: 34px;
            height: 34px;
            border-radius: var(--r);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
        .stat-icon svg { width: 17px; height: 17px; }
        .stat-icon.orange { background: var(--brand-pale); color: var(--brand); }
        .stat-icon.green  { background: var(--green-pale); color: var(--green); }
        .stat-icon.amber  { background: var(--amber-pale); color: var(--amber); }
        .stat-icon.blue   { background: var(--blue-pale);  color: var(--blue); }
        .stat-label { font-size: 11.5px; font-weight: 600; color: var(--ink-3); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 6px; }
        .stat-value { font-size: 28px; font-weight: 700; letter-spacing: -.5px; line-height: 1; }
        .stat-note { font-size: 11.5px; color: var(--ink-3); margin-top: 5px; }
        .stat-note.good { color: var(--green); }
        .stat-note.warn { color: var(--amber); }
        .stat-note.bad  { color: var(--red); }

        /* ━━━━━━━━━━━━ TABLE CARD ━━━━━━━━━━━━ */
        .tcard {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--r-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 24px;
        }
        .tcard-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border-bottom: 1px solid var(--line);
        }
        .tcard-title {
            font-size: 14.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tcard-title svg { width: 16px; height: 16px; opacity: .5; }
        .tcount {
            font-size: 11px;
            font-weight: 700;
            background: var(--line-soft);
            color: var(--ink-3);
            padding: 2px 7px;
            border-radius: 20px;
        }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 10px 16px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--ink-3);
            background: var(--line-soft);
            border-bottom: 1px solid var(--line);
            text-align: left;
        }
        thead th:last-child { text-align: center; }
        tbody tr { border-bottom: 1px solid var(--line); transition: background .1s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #FAFAF9; }
        tbody td { padding: 12px 16px; font-size: 13px; vertical-align: middle; }

        /* ━━━━━━━━━━━━ PRODUCT ROW ━━━━━━━━━━━━ */
        .prod-cell { display: flex; align-items: center; gap: 11px; }
        .prod-thumb {
            width: 42px;
            height: 42px;
            border-radius: var(--r);
            object-fit: cover;
            border: 1px solid var(--line);
            background: var(--line-soft);
            flex-shrink: 0;
        }
        .prod-placeholder {
            width: 42px; height: 42px;
            border-radius: var(--r);
            background: var(--line-soft);
            border: 1px solid var(--line);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .prod-placeholder svg { width: 18px; height: 18px; color: var(--ink-3); }
        .prod-name { font-weight: 600; font-size: 13px; color: var(--ink); }
        .prod-desc { font-size: 11.5px; color: var(--ink-3); margin-top: 1px; max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .price { font-weight: 700; font-variant-numeric: tabular-nums; color: var(--ink); }
        .stock-val { font-weight: 600; }

        /* ━━━━━━━━━━━━ BADGES ━━━━━━━━━━━━ */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }
        .badge svg { width: 10px; height: 10px; }
        .badge-green  { background: var(--green-pale); color: #15803D; }
        .badge-amber  { background: var(--amber-pale); color: #B45309; }
        .badge-red    { background: var(--red-pale);   color: #B91C1C; }
        .badge-blue   { background: var(--blue-pale);  color: #1D4ED8; }
        .badge-gray   { background: var(--line-soft);  color: var(--ink-3); }

        /* ━━━━━━━━━━━━ ACTION BUTTONS ━━━━━━━━━━━━ */
        .acts { display: flex; align-items: center; gap: 5px; justify-content: center; }
        .act-btn {
            padding: 5px 11px;
            border-radius: var(--r);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--ink-2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all .14s;
        }
        .act-btn svg { width: 12px; height: 12px; }
        .act-btn:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-pale); }
        .act-btn.danger:hover { border-color: var(--red); color: var(--red); background: var(--red-pale); }

        /* ━━━━━━━━━━━━ STAR RATING ━━━━━━━━━━━━ */
        .stars { color: #F59E0B; font-size: 12px; letter-spacing: 1px; }

        /* ━━━━━━━━━━━━ EMPTY STATE ━━━━━━━━━━━━ */
        .empty {
            text-align: center;
            padding: 56px 24px;
        }
        .empty-icon {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: var(--line-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
        }
        .empty-icon svg { width: 24px; height: 24px; color: var(--ink-3); }
        .empty-title { font-size: 14px; font-weight: 600; margin-bottom: 5px; }
        .empty-sub { font-size: 13px; color: var(--ink-3); }

        /* ━━━━━━━━━━━━ OVERLAY / MODAL ━━━━━━━━━━━━ */
        .overlay {
            position: fixed; inset: 0;
            background: rgba(15,15,15,.5);
            backdrop-filter: blur(2px);
            display: flex; align-items: center; justify-content: center;
            z-index: 200; padding: 20px;
            opacity: 0; visibility: hidden;
            transition: opacity .2s, visibility .2s;
        }
        .overlay.open { opacity: 1; visibility: visible; }
        .modal {
            background: var(--surface);
            border-radius: var(--r-xl);
            width: 100%;
            max-width: 680px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
            transform: translateY(16px) scale(.98);
            transition: transform .2s;
        }
        .overlay.open .modal { transform: translateY(0) scale(1); }
        .modal-sm { max-width: 440px; }
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 22px;
            border-bottom: 1px solid var(--line);
            position: sticky; top: 0;
            background: var(--surface);
            z-index: 1;
        }
        .modal-title {
            font-size: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .modal-title svg { width: 17px; height: 17px; opacity: .6; }
        .modal-close {
            width: 30px; height: 30px;
            border-radius: 50%;
            border: none; background: var(--line-soft);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: background .15s;
            color: var(--ink-2);
        }
        .modal-close:hover { background: var(--line); }
        .modal-close svg { width: 15px; height: 15px; }
        .modal-body { padding: 22px; }
        .modal-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            padding: 14px 22px;
            border-top: 1px solid var(--line);
            background: var(--line-soft);
            border-radius: 0 0 var(--r-xl) var(--r-xl);
        }

        /* ━━━━━━━━━━━━ FORM ━━━━━━━━━━━━ */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-full { grid-column: 1 / -1; }
        .form-section {
            grid-column: 1 / -1;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--ink-3);
            border-bottom: 1px solid var(--line);
            padding-bottom: 8px;
            margin-top: 4px;
        }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 6px;
        }
        .form-label span { color: var(--brand); }
        .form-input, .form-select, .form-textarea {
            width: 100%;
            border: 1.5px solid var(--line);
            border-radius: var(--r);
            padding: 8.5px 11px;
            font-size: 13px;
            font-family: inherit;
            outline: none;
            background: var(--surface);
            color: var(--ink);
            transition: border-color .15s, box-shadow .15s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(238,77,45,.1);
        }
        .form-textarea { resize: vertical; min-height: 78px; }
        .form-hint { font-size: 11px; color: var(--ink-3); margin-top: 4px; }

        /* Upload zone */
        .upload-zone {
            border: 2px dashed var(--line);
            border-radius: var(--r-lg);
            padding: 22px;
            text-align: center;
            cursor: pointer;
            position: relative;
            transition: all .15s;
        }
        .upload-zone:hover { border-color: var(--brand); background: var(--brand-pale); }
        .upload-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
        .upload-zone svg { width: 28px; height: 28px; color: var(--ink-3); margin-bottom: 8px; }
        .upload-text { font-size: 13px; color: var(--ink-3); }
        .upload-text strong { color: var(--brand); }
        .img-previews { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
        .img-thumb { width: 68px; height: 68px; border-radius: var(--r); object-fit: cover; border: 1px solid var(--line); }

        /* Tags */
        .tags-wrap {
            display: flex; flex-wrap: wrap; gap: 5px;
            border: 1.5px solid var(--line); border-radius: var(--r);
            padding: 6px 9px; min-height: 38px; cursor: text; align-items: center;
            transition: border-color .15s;
        }
        .tags-wrap:focus-within { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(238,77,45,.1); }
        .tag {
            display: flex; align-items: center; gap: 4px;
            background: var(--brand-pale); color: var(--brand);
            padding: 3px 8px; border-radius: 20px; font-size: 11.5px; font-weight: 700;
        }
        .tag button { background: none; border: none; cursor: pointer; color: var(--brand); font-size: 14px; line-height: 1; padding: 0; }
        .tags-input { border: none; outline: none; font-size: 12.5px; font-family: inherit; min-width: 80px; flex: 1; background: transparent; color: var(--ink); }

        /* Buttons */
        .btn-cancel {
            padding: 8.5px 18px;
            border: 1.5px solid var(--line);
            border-radius: var(--r);
            background: var(--surface);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            color: var(--ink-2);
            transition: all .15s;
        }
        .btn-cancel:hover { border-color: #ccc; background: var(--line-soft); }
        .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8.5px 22px;
            background: var(--brand);
            color: #fff;
            border: none;
            border-radius: var(--r);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background .15s, transform .1s;
        }
        .btn-submit:hover { background: var(--brand-dark); }
        .btn-submit svg { width: 14px; height: 14px; }
        .btn-submit:disabled { opacity: .45; cursor: not-allowed; }

        /* ━━━━━━━━━━━━ STAR PICKER ━━━━━━━━━━━━ */
        .star-picker { display: flex; justify-content: center; gap: 6px; margin: 16px 0; }
        .star-btn {
            font-size: 38px;
            background: none; border: none; cursor: pointer;
            color: var(--line);
            line-height: 1;
            transition: color .12s, transform .12s;
        }
        .star-btn:hover { transform: scale(1.15); }

        /* ━━━━━━━━━━━━ ORDER ID ━━━━━━━━━━━━ */
        .order-id {
            font-size: 12px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            color: var(--brand);
            background: var(--brand-pale);
            padding: 2px 7px;
            border-radius: 4px;
        }

        /* ━━━━━━━━━━━━ PROCESS BUTTONS ━━━━━━━━━━━━ */
        .proc-btn {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 5px 11px; border-radius: var(--r);
            font-size: 12px; font-weight: 700; cursor: pointer;
            font-family: inherit; border: 1px solid;
            transition: all .14s;
        }
        .proc-btn svg { width: 12px; height: 12px; }
        .proc-btn.process { background: #FFF7ED; color: #B45309; border-color: #FED7AA; }
        .proc-btn.process:hover { background: #FFEDD5; }
        .proc-btn.ship    { background: #EFF6FF; color: #1D4ED8; border-color: #BFDBFE; }
        .proc-btn.ship:hover    { background: #DBEAFE; }
        .proc-btn.deliver { background: var(--green-pale); color: #15803D; border-color: #BBF7D0; }
        .proc-btn.deliver:hover { background: #BBFFD0; }
    </style>
</head>
<body>

<!-- ━━━ TOP NAV ━━━ -->
<nav class="topnav">
    <div class="topnav-left">
        <span class="logo">Shoppee</span>
        <div class="pipe"></div>
        <span class="topnav-sub">Seller Centre</span>
    </div>
    <div class="topnav-right">
        <span class="seller-pill">👋 <?= esc(session()->get('username')) ?></span>
        <a href="<?= base_url('seller/logout') ?>" class="logout-link">Log out</a>
    </div>
</nav>

<!-- ━━━ EDIT PRODUCT MODAL ━━━ -->
<div class="overlay" id="editModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">
                <i data-lucide="pencil"></i> Edit Product
            </span>
            <button class="modal-close" onclick="closeEditModal()"><i data-lucide="x"></i></button>
        </div>
        <form id="editForm" action="" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-section">Basic Information</div>
                    <div class="form-full">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" id="edit_name" class="form-input" required>
                    </div>
                    <div class="form-full">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="edit_description" class="form-textarea" required></textarea>
                    </div>
                    <div>
                        <label class="form-label">Category</label>
                        <select name="category_id" id="edit_category" class="form-select" required>
                            <option value="1">Fashion</option>
                            <option value="2">Electronics</option>
                            <option value="3">Home & Living</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Price (₱)</label>
                        <input type="number" name="price" id="edit_price" class="form-input" step="0.01" required>
                    </div>
                    <div class="form-section" style="margin-top:0">Inventory & Variants</div>
                    <div>
                        <label class="form-label">Stock Qty</label>
                        <input type="number" name="stock" id="edit_stock" class="form-input" required>
                    </div>
                    <div></div>
                    <div>
                        <label class="form-label">Colors</label>
                        <div class="tags-wrap" id="editColorsContainer" onclick="document.getElementById('editColorsInput').focus()">
                            <input type="hidden" name="colors" id="editColorsHidden">
                            <input class="tags-input" id="editColorsInput" placeholder="Type & press Enter"
                                   onkeydown="addTag(event,'editColorsContainer','editColorsHidden')">
                        </div>
                        <div class="form-hint">e.g. Red, Blue, Black</div>
                    </div>
                    <div>
                        <label class="form-label">Sizes</label>
                        <div class="tags-wrap" id="editSizesContainer" onclick="document.getElementById('editSizesInput').focus()">
                            <input type="hidden" name="sizes" id="editSizesHidden">
                            <input class="tags-input" id="editSizesInput" placeholder="Type & press Enter"
                                   onkeydown="addTag(event,'editSizesContainer','editSizesHidden')">
                        </div>
                        <div class="form-hint">e.g. S, M, L, XL</div>
                    </div>
                    <div class="form-section" style="margin-top:0">Product Image</div>
                    <div class="form-full">
                        <label class="form-label">Update Image <span style="font-weight:400;color:var(--ink-3)">(leave blank to keep current)</span></label>
                        <input type="file" name="primary_img" class="form-input" onchange="previewImage(this,'editPreview')">
                        <div class="img-previews" id="editPreview"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn-submit"><i data-lucide="save"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- ━━━ ADD PRODUCT MODAL ━━━ -->
<div class="overlay" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <span class="modal-title">
                <i data-lucide="package-plus"></i> New Product Listing
            </span>
            <button class="modal-close" onclick="closeModal()"><i data-lucide="x"></i></button>
        </div>
        <form action="<?= base_url('seller/add-product') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-section">Basic Information</div>
                    <div class="form-full">
                        <label class="form-label">Product Name <span>*</span></label>
                        <input type="text" name="name" class="form-input" placeholder="e.g. Wireless Bluetooth Headphones" required>
                    </div>
                    <div class="form-full">
                        <label class="form-label">Description <span>*</span></label>
                        <textarea name="description" class="form-textarea" placeholder="Describe your product in detail..." required></textarea>
                    </div>
                    <div>
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">— Select Category —</option>
                            <option value="1">Electronics</option>
                            <option value="2">Fashion</option>
                            <option value="3">Home</option>
                        </select>
                    </div>
                    <div></div>
                    <div class="form-section" style="margin-top:0">Pricing & Inventory</div>
                    <div>
                        <label class="form-label">Price (₱) <span>*</span></label>
                        <input type="number" name="price" class="form-input" placeholder="0.00" min="0" step="0.01" required>
                    </div>
                    <div>
                        <label class="form-label">Stock Quantity <span>*</span></label>
                        <input type="number" name="stock" class="form-input" placeholder="0" min="0" required>
                    </div>
                    <div class="form-section" style="margin-top:0">Variants <span style="text-transform:none;letter-spacing:0;font-weight:400;font-size:11px;">(optional)</span></div>
                    <div>
                        <label class="form-label">Colors</label>
                        <div class="tags-wrap" id="colorsContainer" onclick="document.getElementById('colorsInput').focus()">
                            <input type="hidden" name="colors" id="colorsHidden">
                            <input class="tags-input" id="colorsInput" placeholder="Type & press Enter"
                                   onkeydown="addTag(event,'colorsContainer','colorsHidden')">
                        </div>
                        <div class="form-hint">e.g. Red, Blue, Black</div>
                    </div>
                    <div>
                        <label class="form-label">Sizes</label>
                        <div class="tags-wrap" id="sizesContainer" onclick="document.getElementById('sizesInput').focus()">
                            <input type="hidden" name="sizes" id="sizesHidden">
                            <input class="tags-input" id="sizesInput" placeholder="Type & press Enter"
                                   onkeydown="addTag(event,'sizesContainer','sizesHidden')">
                        </div>
                        <div class="form-hint">e.g. S, M, L, XL</div>
                    </div>
                    <div class="form-section" style="margin-top:0">Product Images</div>
                    <div class="form-full">
                        <label class="form-label">Primary Image <span>*</span></label>
                        <div class="upload-zone">
                            <input type="file" name="primary_img" accept="image/*" required onchange="previewImage(this,'primaryPreview')">
                            <i data-lucide="upload-cloud"></i>
                            <div class="upload-text"><strong>Click to upload</strong> or drag & drop<br><span style="font-size:11px">PNG, JPG, WEBP up to 5MB</span></div>
                            <div class="img-previews" id="primaryPreview"></div>
                        </div>
                    </div>
                    <div class="form-full">
                        <label class="form-label">Gallery Images <span style="color:var(--ink-3);font-weight:400;">(optional, max 5)</span></label>
                        <div class="upload-zone">
                            <input type="file" name="gallery_imgs[]" accept="image/*" multiple onchange="previewMultiple(this,'galleryPreview')">
                            <i data-lucide="images"></i>
                            <div class="upload-text"><strong>Click to upload</strong> multiple images</div>
                            <div class="img-previews" id="galleryPreview"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-submit"><i data-lucide="check"></i> List Product</button>
            </div>
        </form>
    </div>
</div>

<!-- ━━━ RATING MODAL ━━━ -->
<div class="overlay" id="ratingModal">
    <div class="modal modal-sm">
        <div class="modal-header">
            <span class="modal-title"><i data-lucide="star"></i> Rate This Product</span>
            <button class="modal-close" onclick="closeRatingModal()"><i data-lucide="x"></i></button>
        </div>
        <form id="ratingForm" action="" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" id="rating_product_id">
            <div class="modal-body" style="text-align:center;padding:28px 24px;">
                <p id="ratingProductName" style="font-weight:700;font-size:14px;margin-bottom:4px;color:var(--ink);"></p>
                <p style="font-size:12px;color:var(--ink-3);margin-bottom:4px;">How was this product?</p>
                <div class="star-picker">
                    <?php for($i=1;$i<=5;$i++): ?>
                    <button type="button" class="star-btn" data-star="<?= $i ?>" onclick="setRating(<?= $i ?>)">&#9734;</button>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="rating" id="ratingValue" required>
                <p id="ratingLabel" style="font-size:13px;color:var(--ink-3);min-height:20px;margin-bottom:20px;font-weight:500;"></p>
                <div style="text-align:left;">
                    <label class="form-label">Review <span style="font-weight:400;color:var(--ink-3)">(optional)</span></label>
                    <textarea name="review" class="form-textarea" rows="3" placeholder="Share your experience with this product..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeRatingModal()">Cancel</button>
                <button type="submit" id="ratingSubmitBtn" class="btn-submit" disabled><i data-lucide="check"></i> Submit Rating</button>
            </div>
        </form>
    </div>
</div>

<!-- ━━━ LAYOUT ━━━ -->
<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-group">
            <div class="sidebar-heading">Shop</div>
            <a class="nav-item active" href="#">
                <i data-lucide="layout-dashboard"></i> Dashboard
            </a>
            <button class="nav-item" onclick="openModal()">
                <i data-lucide="plus-circle"></i> Add Product
            </button>
            <a class="nav-item" href="#">
                <i data-lucide="package"></i> My Products
            </a>
            <a class="nav-item" href="#">
                <i data-lucide="shopping-bag"></i> Orders
            </a>
        </div>
        <div class="sidebar-group">
            <div class="sidebar-heading">Account</div>
            <a class="nav-item" href="#">
                <i data-lucide="user"></i> Profile
            </a>
            <a class="nav-item" href="<?= base_url('seller/logout') ?>">
                <i data-lucide="log-out"></i> Log Out
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main">

        <!-- Flash -->
        <?php if(session()->getFlashdata('success')): ?>
        <div class="flash flash-success">
            <i data-lucide="check-circle"></i>
            <?= session()->getFlashdata('success') ?>
        </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
        <div class="flash flash-error">
            <i data-lucide="alert-circle"></i>
            <?= session()->getFlashdata('error') ?>
        </div>
        <?php endif; ?>

        <!-- Page Header -->
        <div class="page-header">
            <div>
                <div class="page-title">My Seller Dashboard</div>
                <div class="page-sub">Manage your listings, orders, and shop performance</div>
            </div>
            <button class="btn-primary" onclick="openModal()">
                <i data-lucide="plus"></i> Add New Product
            </button>
        </div>

        <!-- Stats -->
        <?php
            $totalProducts = count($products);
            $inStock  = count(array_filter($products, fn($p) => $p['stock'] > 10));
            $lowStock = count(array_filter($products, fn($p) => $p['stock'] > 0 && $p['stock'] <= 10));
            $outStock = count(array_filter($products, fn($p) => $p['stock'] == 0));
            $totalOrders = count($orders);
        ?>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon orange"><i data-lucide="package"></i></div>
                <div class="stat-label">Total Listings</div>
                <div class="stat-value"><?= $totalProducts ?></div>
                <div class="stat-note">Products listed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i data-lucide="circle-check"></i></div>
                <div class="stat-label">In Stock</div>
                <div class="stat-value"><?= $inStock ?></div>
                <div class="stat-note good"><?= $lowStock ?> low stock</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber"><i data-lucide="alert-triangle"></i></div>
                <div class="stat-label">Out of Stock</div>
                <div class="stat-value" style="color:var(--red)"><?= $outStock ?></div>
                <div class="stat-note <?= $outStock > 0 ? 'bad' : '' ?>">
                    <?= $outStock > 0 ? 'Needs restocking' : 'All good!' ?>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i data-lucide="shopping-cart"></i></div>
                <div class="stat-label">Total Orders</div>
                <div class="stat-value"><?= $totalOrders ?></div>
                <div class="stat-note">All time</div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="tcard">
            <div class="tcard-head">
                <div class="tcard-title">
                    <i data-lucide="package"></i>
                    Product Listings
                    <span class="tcount"><?= $totalProducts ?></span>
                </div>
                <button class="btn-primary" style="font-size:12px;padding:7px 13px;" onclick="openModal()">
                    <i data-lucide="plus"></i> Add
                </button>
            </div>

            <?php if(empty($products)): ?>
            <div class="empty">
                <div class="empty-icon"><i data-lucide="package-open"></i></div>
                <div class="empty-title">No products listed yet</div>
                <div class="empty-sub">Click <strong>Add New Product</strong> to start selling.</div>
            </div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Orders</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th style="text-align:center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($products as $product): ?>
                <?php
                    $productOrders = 0;
                    foreach($orders as $o) {
                        if($o['product_id'] == $product['product_id']) {
                            $productOrders += $o['quantity'];
                        }
                    }
                    $stock = (int)$product['stock'];
                ?>
                <tr>
                    <td>
                        <div class="prod-cell">
                            <?php if($product['primary_img_url']): ?>
                                <img class="prod-thumb"
                                     src="<?= base_url('uploads/products/' . esc($product['primary_img_url'])) ?>"
                                     alt="<?= esc($product['name']) ?>">
                            <?php else: ?>
                                <div class="prod-placeholder"><i data-lucide="image"></i></div>
                            <?php endif; ?>
                            <div>
                                <div class="prod-name"><?= esc($product['name']) ?></div>
                                <div class="prod-desc"><?= esc($product['description']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="price">₱<?= number_format($product['price'], 2) ?></span></td>
                    <td><span class="stock-val"><?= $stock ?></span></td>
                    <td><span style="font-weight:600"><?= $productOrders ?></span></td>
                    <td>
                        <span class="stars">
                            <?php
                                $r = round($product['ratings']);
                                for($s=1;$s<=5;$s++) echo $s<=$r ? '★' : '☆';
                            ?>
                        </span>
                        <span style="font-size:11.5px;color:var(--ink-3);margin-left:3px;"><?= number_format($product['ratings'],1) ?></span>
                    </td>
                    <td>
                        <?php if($stock > 10): ?>
                            <span class="badge badge-green">In Stock</span>
                        <?php elseif($stock > 0): ?>
                            <span class="badge badge-amber">Low Stock</span>
                        <?php else: ?>
                            <span class="badge badge-red">Out of Stock</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="acts">
                            <button class="act-btn" onclick="openEditModal(<?= htmlspecialchars(json_encode([
                                'product_id'      => $product['product_id'],
                                'name'            => $product['name'],
                                'description'     => $product['description'],
                                'category_id'     => $product['category_id'],
                                'price'           => $product['price'],
                                'stock'           => $product['stock'],
                                'primary_img_url' => $product['primary_img_url'],
                                'colors'          => $product['colors'] ?? null,
                                'sizes'           => $product['sizes'] ?? null,
                            ]), ENT_QUOTES) ?>)">
                                <i data-lucide="pencil"></i> Edit
                            </button>
                            <a href="<?= base_url('seller/delete-product/' . $product['product_id']) ?>"
                               class="act-btn danger"
                               onclick="return confirm('Delete \'<?= esc(addslashes($product['name'])) ?>\'? This cannot be undone.')">
                               <i data-lucide="trash-2"></i> Delete
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <!-- Orders Table -->
        <div class="tcard">
            <div class="tcard-head">
                <div class="tcard-title">
                    <i data-lucide="shopping-bag"></i>
                    Orders for My Products
                    <span class="tcount"><?= $totalOrders ?></span>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Buyer</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Rating</th>
                        <th style="text-align:center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($orders)): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty">
                            <div class="empty-icon"><i data-lucide="shopping-bag"></i></div>
                            <div class="empty-title">No orders yet</div>
                            <div class="empty-sub">Orders for your products will appear here.</div>
                        </div>
                    </td>
                </tr>
                <?php else: foreach($orders as $o): ?>
                <?php
                    $st = $o['status'];
                    $bc = match($st) {
                        'Delivered'  => 'badge-green',
                        'Shipped'    => 'badge-blue',
                        'Processing' => 'badge-amber',
                        'Cancelled'  => 'badge-red',
                        default      => 'badge-gray'
                    };
                ?>
                <tr>
                    <td><span class="order-id">#<?= esc($o['order_id']) ?></span></td>
                    <td>
                        <div style="font-weight:600;font-size:13px;"><?= esc($o['buyer_name']) ?></div>
                        <div style="font-size:11.5px;color:var(--ink-3);"><?= esc($o['buyer_email'] ?? '') ?></div>
                    </td>
                    <td style="max-width:140px;">
                        <div class="prod-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px;">
                            <?= esc($o['product_name']) ?>
                        </div>
                    </td>
                    <td style="text-align:center;font-weight:600;"><?= esc($o['quantity']) ?></td>
                    <td><span class="price">₱<?= number_format($o['price'] * $o['quantity'], 2) ?></span></td>
                    <td><span class="badge <?= $bc ?>"><?= esc($st) ?></span></td>
                    <td>
                        <?php if(!empty($o['rating'])): ?>
                            <span class="stars" style="font-size:13px;">
                                <?php for($i=1;$i<=5;$i++) echo $i<=(int)$o['rating']?'★':'☆'; ?>
                            </span>
                        <?php elseif($st === 'Delivered'): ?>
                            <button class="act-btn"
                                onclick="openRatingModal(<?= (int)$o['order_id'] ?>,'<?= esc(addslashes($o['product_name'])) ?>',<?= (int)$o['product_id'] ?>)"
                                style="font-size:11.5px;">
                                <i data-lucide="star"></i> Rate
                            </button>
                        <?php else: ?>
                            <span style="color:var(--line);font-size:13px;">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center;">
                        <?php if($st === 'Pending'): ?>
                            <form action="<?= base_url('seller/update-order-status/'.$o['order_id']) ?>" method="post" style="display:inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="Processing">
                                <button type="submit" class="proc-btn process"><i data-lucide="play"></i> Process</button>
                            </form>
                        <?php elseif($st === 'Processing'): ?>
                            <form action="<?= base_url('seller/update-order-status/'.$o['order_id']) ?>" method="post" style="display:inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="Shipped">
                                <button type="submit" class="proc-btn ship"><i data-lucide="truck"></i> Ship</button>
                            </form>
                        <?php elseif($st === 'Shipped'): ?>
                            <form action="<?= base_url('seller/update-order-status/'.$o['order_id']) ?>" method="post" style="display:inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="status" value="Delivered">
                                <button type="submit" class="proc-btn deliver"
                                    onclick="return confirm('Mark order #<?= $o['order_id'] ?> as Delivered?')">
                                    <i data-lucide="package-check"></i> Delivered
                                </button>
                            </form>
                        <?php elseif($st === 'Delivered'): ?>
                            <span style="color:var(--green);font-size:12px;font-weight:700;">✓ Done</span>
                        <?php elseif($st === 'Cancelled'): ?>
                            <span style="color:var(--red);font-size:12px;font-weight:700;">Cancelled</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

<script>
lucide.createIcons();

// ── Modals ──
function openModal() {
    document.getElementById('addModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeModal() {
    document.getElementById('addModal').classList.remove('open');
    document.body.style.overflow = '';
}
document.getElementById('addModal').addEventListener('click', e => { if(e.target === document.getElementById('addModal')) closeModal(); });

function openEditModal(product) {
    const form = document.getElementById('editForm');
    form.action = "<?= base_url('seller/update-product/') ?>/" + product.product_id;
    document.getElementById('edit_name').value = product.name;
    document.getElementById('edit_description').value = product.description;
    document.getElementById('edit_category').value = product.category_id;
    document.getElementById('edit_price').value = product.price;
    document.getElementById('edit_stock').value = product.stock;

    let cols = [], szs = [];
    try { cols = product.colors ? JSON.parse(product.colors) : []; } catch(e) {}
    try { szs  = product.sizes  ? JSON.parse(product.sizes)  : []; } catch(e) {}
    loadTags('editColorsContainer', 'editColorsHidden', cols);
    loadTags('editSizesContainer',  'editSizesHidden',  szs);

    const preview = document.getElementById('editPreview');
    preview.innerHTML = product.primary_img_url
        ? `<img src="<?= base_url('uploads/products/') ?>/${product.primary_img_url}" class="img-thumb">`
        : '';

    document.getElementById('editModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeEditModal() {
    document.getElementById('editModal').classList.remove('open');
    document.body.style.overflow = '';
}
document.getElementById('editModal').addEventListener('click', e => { if(e.target === document.getElementById('editModal')) closeEditModal(); });

// ── Rating Modal ──
const ratingLabels = ['', 'Terrible 😞', 'Bad 😕', 'Okay 😐', 'Good 😊', 'Excellent! 🤩'];
function openRatingModal(orderId, productName, productId) {
    document.getElementById('ratingForm').action = '<?= base_url("seller/submit-rating") ?>/' + orderId;
    document.getElementById('rating_product_id').value = productId;
    document.getElementById('ratingProductName').textContent = productName;
    document.getElementById('ratingValue').value = '';
    document.getElementById('ratingLabel').textContent = 'Tap a star to rate';
    document.getElementById('ratingSubmitBtn').disabled = true;
    document.querySelectorAll('.star-btn').forEach(b => {
        b.textContent = '☆';
        b.style.color = 'var(--line)';
        b.style.transform = 'scale(1)';
    });
    document.getElementById('ratingModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeRatingModal() {
    document.getElementById('ratingModal').classList.remove('open');
    document.body.style.overflow = '';
}
function setRating(val) {
    document.getElementById('ratingValue').value = val;
    document.getElementById('ratingLabel').textContent = ratingLabels[val];
    document.getElementById('ratingSubmitBtn').disabled = false;
    document.querySelectorAll('.star-btn').forEach(b => {
        const s = parseInt(b.dataset.star);
        b.textContent = s <= val ? '★' : '☆';
        b.style.color  = s <= val ? '#F59E0B' : 'var(--line)';
        b.style.transform = s === val ? 'scale(1.2)' : 'scale(1)';
    });
}
document.getElementById('ratingModal').addEventListener('click', e => { if(e.target === document.getElementById('ratingModal')) closeRatingModal(); });

// ── Image Previews ──
function previewImage(input, previewId) {
    const p = document.getElementById(previewId); p.innerHTML = '';
    if(input.files && input.files[0]) {
        const r = new FileReader();
        r.onload = e => { const img = document.createElement('img'); img.src = e.target.result; img.className = 'img-thumb'; p.appendChild(img); };
        r.readAsDataURL(input.files[0]);
    }
}
function previewMultiple(input, previewId) {
    const p = document.getElementById(previewId); p.innerHTML = '';
    Array.from(input.files).slice(0, 5).forEach(file => {
        const r = new FileReader();
        r.onload = e => { const img = document.createElement('img'); img.src = e.target.result; img.className = 'img-thumb'; p.appendChild(img); };
        r.readAsDataURL(file);
    });
}

// ── Tags ──
const tagData = { colorsContainer: [], sizesContainer: [], editColorsContainer: [], editSizesContainer: [] };

function loadTags(containerId, hiddenId, values) {
    const container = document.getElementById(containerId);
    const inputEl = document.getElementById(containerId.replace('Container', 'Input'));
    Array.from(container.children).forEach(child => { if(child !== inputEl && child.tagName !== 'INPUT') child.remove(); });
    tagData[containerId] = [];
    document.getElementById(hiddenId).value = '';
    if(!values || !Array.isArray(values)) return;
    values.forEach(val => {
        tagData[containerId].push(val);
        const tag = document.createElement('div'); tag.className = 'tag';
        tag.innerHTML = val + ' <button type="button" onclick="removeTag(this,' + JSON.stringify(containerId) + ',' + JSON.stringify(hiddenId) + ')">×</button>';
        container.insertBefore(tag, inputEl);
    });
    document.getElementById(hiddenId).value = JSON.stringify(tagData[containerId]);
}
function addTag(e, containerId, hiddenId) {
    if(e.key !== 'Enter' && e.key !== ',') return;
    e.preventDefault();
    const input = e.target;
    const raw = input.value.trim().replace(',', '');
    const val = raw.charAt(0).toUpperCase() + raw.slice(1);
    if(!val) return;
    tagData[containerId].push(val);
    document.getElementById(hiddenId).value = JSON.stringify(tagData[containerId]);
    const tag = document.createElement('div'); tag.className = 'tag';
    tag.innerHTML = `${val} <button type="button" onclick="removeTag(this,'${containerId}','${hiddenId}')">×</button>`;
    document.getElementById(containerId).insertBefore(tag, input);
    input.value = '';
}
function removeTag(btn, containerId, hiddenId) {
    const tag = btn.parentElement;
    const val = tag.textContent.replace('×', '').trim();
    tagData[containerId] = tagData[containerId].filter(t => t !== val);
    document.getElementById(hiddenId).value = JSON.stringify(tagData[containerId]);
    tag.remove();
}
</script>
</body>
</html>