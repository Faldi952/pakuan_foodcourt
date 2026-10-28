<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Mitra Tenant — Pakuan Food Court</title>

    <link rel="icon" href="{{ asset('images/Logo FC.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root { color-scheme: light; --accent: #20836b; --accent-light: #2e967e; --text-main: #243c34; --text-muted: #718078; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #fff; color: var(--text-main); min-height: 100vh; padding: 32px 6vw 22px; -webkit-font-smoothing: antialiased; }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
        button, a, input { -webkit-tap-highlight-color: transparent; }
        :focus-visible { outline: 3px solid #72b6a3; outline-offset: 4px; }
        .top-nav { max-width: 1180px; margin: 0 auto 40px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .back-home-link { display: inline-flex; align-items: center; gap: 9px; font-size: 12px; font-weight: 500; color: #67756f; padding: 10px 0; }
        .back-home-link:hover { color: var(--accent); }
        .top-badge { display: flex; align-items: center; gap: 8px; font-size: 11px; letter-spacing: .1em; text-transform: uppercase; color: #536e61; border: 1px solid #e3ece6; padding: 9px 14px; border-radius: 30px; }
        .pulse-dot { width: 6px; height: 6px; border-radius: 50%; background: #3c9c78; }
        .login-shell { max-width: 1120px; margin: auto; display: grid; grid-template-columns: 1fr 1.05fr; align-items: stretch; gap: 64px; }
        .form-pane { padding: 28px 8px 22px; max-width: 460px; width: 100%; margin: auto; }
        .brand-row { display: flex; align-items: center; gap: 11px; margin-bottom: 36px; }
        .brand-logo-box { width: 48px; height: 48px; padding: 5px; background: #fff; border: 1px solid #e5ece7; border-radius: 14px; box-shadow: 0 4px 12px #283c3408; flex-shrink: 0; }
        .brand-logo-box img { width: 100%; height: 100%; object-fit: contain; }
        .brand-meta span { display: block; font-size: 12px; font-weight: 700; letter-spacing: -.02em; }
        .brand-meta p { font-size: 10px; color: var(--text-muted); margin-top: 4px; }
        .welcome-label { display: inline-flex; gap: 7px; align-items: center; color: var(--accent); font-size: 10px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 13px; }
        h1 { font-family: 'Space Grotesk', 'Inter', sans-serif; font-size: clamp(30px, 3vw, 40px); letter-spacing: -.055em; line-height: 1.15; font-weight: 700; margin-bottom: 14px; }
        .subtitle { font-size: 13px; line-height: 1.85; color: var(--text-muted); margin-bottom: 30px; max-width: 380px; }
        .subtitle strong { color: #52635a; font-weight: 500; }
        .alert-box { padding: 13px 15px; border: 1px solid; border-radius: 12px; font-size: 12px; display: flex; align-items: flex-start; gap: 10px; line-height: 1.6; margin-bottom: 20px; }
        .alert-error { background: #fff5f4; border-color: #f3cec9; color: #aa4035; }
        .alert-success { background: #f0faf4; border-color: #cce9d8; color: #276c49; }
        .field-group { margin-bottom: 21px; position: relative; }
        .field-label { display: flex; align-items: center; justify-content: space-between; font-size: 12px; font-weight: 600; margin-bottom: 9px; gap: 8px; }
        .field-hint { font-size: 10px; font-weight: 400; color: var(--text-muted); }
        .input-wrap { position: relative; display: flex; align-items: center; }
        .input-icon { position: absolute; left: 15px; color: #8b9b92; pointer-events: none; }
        .input-3d { width: 100%; min-height: 52px; padding: 15px 44px; background: #fff; border: 1px solid #dfe7e1; border-radius: 11px; color: #243c34; font-size: 12px; transition: border-color .2s, box-shadow .2s; }
        .input-3d::placeholder { color: #98a49d; }
        .input-3d:focus { outline: none; border-color: #39977e; box-shadow: 0 0 0 4px #20836b0d; }
        .input-wrap:focus-within .input-icon { color: var(--accent); }
        .toggle-pass-btn { position: absolute; right: 9px; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; border: none; background: transparent; color: #87988d; cursor: pointer; border-radius: 7px; }
        .toggle-pass-btn:hover { background: #f0f6f2; color: var(--accent); }
        .tenant-suggestions { display: none; position: absolute; top: calc(100% + 6px); left: 0; right: 0; z-index: 50; max-height: 210px; overflow-y: auto; border: 1px solid #dfe7e1; border-radius: 12px; background: white; padding: 5px; box-shadow: 0 12px 30px #274d361a; }
        .tenant-suggestions.open { display: block; }
        .tenant-option { width: 100%; border: 0; background: white; text-align: left; padding: 11px 10px; display: flex; justify-content: space-between; align-items: center; gap: 10px; cursor: pointer; border-radius: 7px; font-size: 12px; color: #354b3e; }
        .tenant-option:hover, .tenant-option:focus-visible { background: #eff7f1; }
        .tenant-option-code { color: #277256; background: #edf5ef; padding: 3px 7px; border-radius: 4px; font-size: 10px; white-space: nowrap; }
        .form-options { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 4px 0 24px; font-size: 11px; }
        .checkbox-label { display: flex; align-items: center; gap: 7px; color: #6f7e75; cursor: pointer; }
        .checkbox-label input { width: 15px; height: 15px; accent-color: var(--accent); }
        .wa-help-link { color: var(--accent); font-size: 10px; font-weight: 600; text-align: right; }
        .wa-help-link:hover { text-decoration: underline; }
        .btn-submit { width: 100%; min-height: 52px; padding: 14px 20px; display: flex; align-items: center; justify-content: center; gap: 15px; border: 1px solid #24765f; background: var(--accent); color: white; border-radius: 11px; font-weight: 600; font-size: 12px; cursor: pointer; box-shadow: 0 5px 12px #20836b17, inset 0 1px 0 #ffffff21; transition: background .2s, transform .2s; }
        .btn-submit:hover { background: #196f5a; transform: translateY(-1px); }
        .btn-submit:disabled { opacity: .7; cursor: wait; transform: none; }
        .quick-links-box { border-top: 1px solid #edf0ec; margin-top: 28px; padding-top: 22px; }
        .menu-shortcut-btn { display: flex; align-items: center; justify-content: space-between; gap: 10px; border: 1px solid #e9eee8; background: #fbfcfa; border-radius: 12px; padding: 14px; }
        .menu-shortcut-btn:hover { background: #f1f7ef; border-color: #c6d9ca; }
        .shortcut-icon { display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; color: var(--accent); background: #edf4e8; border-radius: 9px; }
        .shortcut-title { font-size: 11px; font-weight: 600; color: #415747; }
        .shortcut-description { font-size: 10px; color: var(--text-muted); margin-top: 4px; line-height: 1.5; }
        .showcase-pane { position: relative; overflow: hidden; border-radius: 28px; background: #f5f8f2; border: 1px solid #eef2e9; padding: 32px 36px 27px; display: flex; flex-direction: column; justify-content: space-between; }
        .showcase-tag { display: inline-flex; align-items: center; gap: 7px; font-size: 9px; letter-spacing: .1em; text-transform: uppercase; color: #73886b; }
        .showcase-tag::before { content: ''; width: 15px; height: 1px; background: #8fa780; }
        .showcase-title { font-family: 'Space Grotesk', sans-serif; font-size: 30px; letter-spacing: -.045em; line-height: 1.2; font-weight: 600; margin: 15px 0 12px; }
        .showcase-title span { color: var(--accent); }
        .showcase-desc { color: #7c8877; font-size: 11px; line-height: 1.85; max-width: 330px; }
        .scene { position: relative; height: 263px; margin: 12px -10px 6px; perspective: 900px; isolation: isolate; }
        .scene-halo { position: absolute; width: 240px; height: 240px; left: 50%; top: 0; transform: translateX(-50%); border-radius: 50%; background: radial-gradient(circle, #e0ebd6, #eaf0e1 65%, transparent 66%); }
        .platform { position: absolute; width: 248px; height: 130px; left: 50%; bottom: 13px; background: linear-gradient(135deg, #fff, #e2e9db); transform: translateX(-50%) rotateX(62deg) rotateZ(-24deg); border-radius: 28px; box-shadow: 0 14px 0 #d4dec9, 0 32px 32px #85997626; }
        .shop { position: absolute; width: 177px; height: 173px; top: 31px; left: 50%; margin-left: -82px; transform: rotateY(-20deg) rotateX(5deg); transform-style: preserve-3d; }
        .shop-side { position: absolute; top: 24px; left: -27px; width: 30px; height: 145px; background: linear-gradient(90deg, #d6deca, #e9eddf); transform-origin: right; transform: skewY(-27deg); border-radius: 4px 0 0 4px; }
        .shop-front { position: absolute; inset: 25px 0 0; background: linear-gradient(130deg, #fffef7, #edeedc); border: 1px solid #e6e7d9; border-radius: 6px; box-shadow: 8px 12px 22px #536c4426; }
        .shop-sign { position: absolute; top: -6px; left: -6px; right: -6px; height: 34px; display: flex; align-items: center; justify-content: center; background: linear-gradient(#fffefa, #efeedf); border-radius: 7px; border: 1px solid white; box-shadow: 0 4px 8px #4c623c14; color: #477258; font-size: 11px; font-weight: 800; letter-spacing: .1em; }
        .awning { position: absolute; top: 30px; left: -10px; right: -10px; height: 37px; background: repeating-linear-gradient(90deg, #6e9c75 0 24px, #fffcef 24px 48px); transform: perspective(120px) rotateX(25deg); border-radius: 4px 4px 9px 9px; box-shadow: 0 7px 0 #536c4420, inset 0 -8px 9px #405c3322; z-index: 2; }
        .shop-window { position: absolute; left: 16px; right: 16px; top: 73px; height: 54px; background: linear-gradient(135deg, #b9cdc0, #dce5d8); border: 5px solid #fffef4; border-radius: 3px; box-shadow: inset 0 3px 9px #53694e21; }
        .shop-window::after { content: ''; position: absolute; left: 48%; height: 100%; width: 4px; background: #f9f9ed; }
        .counter { position: absolute; top: 124px; left: -5px; right: -5px; height: 12px; background: linear-gradient(#b49674, #9c7e5c); border-radius: 3px; box-shadow: 0 4px 7px #5c503d1a; }
        .shop-base { position: absolute; left: 14px; right: 14px; bottom: 7px; height: 25px; background: repeating-linear-gradient(90deg, #e4ddc8 0 2px, #f2ecd9 2px 12px); border-radius: 2px; }
        .plant { position: absolute; bottom: 37px; right: 45px; width: 28px; height: 35px; background: linear-gradient(90deg, #d6bb91, #f2dfbc, #cfb48b); border-radius: 3px 3px 11px 11px; box-shadow: 4px 6px 8px #7b835421; }
        .plant::before { content: ''; position: absolute; width: 41px; height: 56px; left: -7px; top: -44px; border-radius: 60% 40% 55% 45%; background: radial-gradient(ellipse at 30% 25%, #a8c98c, #6e9d64 70%); box-shadow: inset -6px -7px 10px #4f78452b; transform: rotate(-8deg); }
        .floating-card { position: absolute; z-index: 4; display: flex; align-items: center; gap: 8px; padding: 10px 12px; border: 1px solid #ffffff; background: #fffffff2; border-radius: 12px; box-shadow: 0 10px 25px #56794713; animation: float 6s ease-in-out infinite; }
        .floating-card strong { display: block; color: #4d6452; font-size: 10px; font-weight: 600; }
        .floating-card small { display: block; color: #8a9785; font-size: 8px; margin-top: 4px; }
        .float-menu { left: 0; top: 76px; transform: rotate(-6deg); }
        .float-invoice { right: -1px; bottom: 43px; transform: rotate(5deg); animation-delay: -3s; }
        .card-symbol { display: grid; place-items: center; width: 27px; height: 29px; border-radius: 7px; background: #edf6e6; color: #579169; font-size: 15px; }
        .orb { position: absolute; border-radius: 50%; background: radial-gradient(circle at 28% 25%, #fff, #dfe8cd 55%, #bdcba8); box-shadow: 3px 8px 14px #82916a14; }
        .orb-one { width: 25px; height: 25px; right: 25px; top: 19px; }
        .orb-two { width: 14px; height: 14px; left: 46px; bottom: 30px; }
        .feature-list { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; padding-top: 21px; border-top: 1px solid #e3e9dc; }
        .feature-item { text-align: center; }
        .feature-icon { display: grid; place-items: center; width: 31px; height: 31px; margin: 0 auto 9px; border: 1px solid #dce6d4; border-radius: 10px; color: #64865a; background: #ffffff8c; }
        .feature-text h3 { font-size: 10px; font-weight: 600; color: #5a7053; }
        .feature-text p { font-size: 9px; color: #8b9781; margin-top: 4px; line-height: 1.5; }
        .showcase-footer { margin-top: 25px; display: flex; align-items: center; justify-content: center; gap: 5px; font-size: 9px; color: #8a9681; }
        .showcase-footer a { color: #5d8053; font-weight: 600; }
        .page-copyright { max-width: 1120px; margin: 30px auto 0; border-top: 1px solid #f0f2ed; padding-top: 17px; font-size: 9px; color: #9aa49c; text-align: center; letter-spacing: .015em; }
        @keyframes float { 0%, 100% { translate: 0 0; } 50% { translate: 0 -7px; } }
        @media (min-width: 1500px) { body { padding-top: 6vh; } .top-nav { margin-bottom: 6vh; } }
        @media (max-width: 1000px) { body { padding: 24px 4vw; } .login-shell { gap: 32px; } .showcase-pane { padding: 28px 23px; } .showcase-title { font-size: 27px; } .form-pane { padding: 24px 0; } .float-menu { left: -7px; } .float-invoice { right: -7px; } }
        @media (max-width: 760px) { .top-nav { margin-bottom: 10px; } .login-shell { grid-template-columns: 1fr; gap: 30px; max-width: 460px; } .form-pane { padding: 23px 4px 0; } .brand-row { margin-bottom: 28px; } .showcase-pane { padding: 28px; } .showcase-title { max-width: 300px; } .scene { max-width: 360px; width: 100%; margin-inline: auto; } .page-copyright { line-height: 1.8; } }
        @media (max-width: 380px) { body { padding-inline: 18px; } .top-badge { font-size: 9px; padding: 8px 10px; } .back-home-link { font-size: 10px; } .field-label { font-size: 11px; } .form-options { gap: 8px; } .wa-help-link { max-width: 145px; } .showcase-pane { padding: 22px 18px; } .floating-card { padding: 8px; } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
    </style>
</head>
<body>


    <!-- Top Bar -->
    <div class="top-nav">
        <a href="{{ url('/') }}" class="back-home-link">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>
        <div class="top-badge">
            <span class="pulse-dot"></span>
            Mitra Portal
        </div>
    </div>

    <!-- Main Login Shell -->
    <main class="login-shell">

        <!-- Left: Login Form -->
        <div class="form-pane">
            <div class="brand-row">
                <div class="brand-logo-box">
                    <img src="{{ asset('images/Logo FC.png') }}" alt="Logo Pakuan Food Court">
                </div>
                <div class="brand-meta">
                    <span>Pakuan Food Court</span>
                    <p>Portal Mitra Tenant</p>
                </div>
            </div>

            <span class="welcome-label">Ruang untuk mitra bertumbuh</span>
            <h1>Selamat datang kembali.</h1>
            <p class="subtitle">
                Masuk menggunakan <strong>Nama Tenant</strong> atau <strong>Kode Stan</strong> Anda untuk memantau menu, inventaris, dan informasi sewa.
            </p>

            @if (session('status'))
                <div class="alert-box alert-success" role="status">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-box alert-error" role="alert">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('tenant.login.submit') }}" id="tenantLoginForm">
                @csrf

                <div class="field-group" id="tenantFieldGroup">
                    <label for="nama_tenant" class="field-label">
                        <span>Nama Tenant / Kode Stan <span style="color:#f87171">*</span></span>
                        @if(isset($activeTenants) && $activeTenants->count() > 0)
                            <span class="field-hint">{{ $activeTenants->count() }} tenant aktif</span>
                        @endif
                    </label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <input
                            type="text"
                            id="nama_tenant"
                            name="nama_tenant"
                            value="{{ old('nama_tenant') }}"
                            required
                            autocomplete="off"
                            class="input-3d"
                            placeholder="Nama tenant atau kode stan, contoh: TB 01"
                        >
                        @if(isset($activeTenants) && $activeTenants->count() > 0)
                            <button type="button" id="toggleTenantDropdown" class="toggle-pass-btn" title="Pilih dari daftar tenant">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        @endif
                    </div>

                    @if(isset($activeTenants) && $activeTenants->count() > 0)
                        <div id="tenantSuggestions" class="tenant-suggestions">
                            @foreach($activeTenants as $t)
                                <button type="button" class="tenant-option"
                                     data-nama="{{ $t->nama_tenant }}"
                                     data-kode="{{ $t->kode_tenant }}"
                                     onclick="selectTenantOption(this.dataset.nama)">
                                    <span class="tenant-option-name">{{ $t->nama_tenant }}</span>
                                    <span class="tenant-option-code">{{ $t->kode_tenant }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="field-group">
                    <label for="password" class="field-label">
                        <span>Password <span style="color:#f87171">*</span></span>
                    </label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="input-3d"
                            placeholder="Masukkan password akun tenant"
                        >
                        <button type="button" class="toggle-pass-btn" id="togglePasswordBtn" aria-label="Tampilkan password" aria-pressed="false" onclick="togglePasswordVisibility()" title="Tampilkan / Sembunyikan Password">
                            <svg id="eyeOpenIcon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eyeClosedIcon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label" for="remember">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat sesi saya</span>
                    </label>
                    <a href="https://wa.me/6281398082771?text=Halo%20Admin%20Pakuan%20Food%20Court,%20saya%20butuh%20bantuan%20login%20akun%20Tenant" target="_blank" rel="noopener noreferrer" class="wa-help-link">
                        Lupa password / Belum punya akun?
                    </a>
                </div>

                <button type="submit" id="submitLoginBtn" class="btn-submit">
                    <span id="submitLoginText">Masuk ke Dashboard Tenant</span>
                    <svg width="19" height="19" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>

            <div class="quick-links-box">
                <a href="{{ route('pengajuan-menu.index') }}" class="menu-shortcut-btn">
                    <div style="display:flex;align-items:center;gap:10px">
                        <span style="font-size:1.1rem">🍽️</span>
                        <div>
                            <div class="shortcut-title">Form Pengajuan / Update Menu</div>
                            <div class="shortcut-description">Ajukan perubahan menu & harga tanpa perlu login</div>
                        </div>
                    </div>
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Decorative storefront is made with CSS, so no image download is needed. -->
        <aside class="showcase-pane" aria-labelledby="showcase-title">
            <div class="showcase-content">
                <span class="showcase-tag">Bersama Pakuan Food Court</span>
                <h2 class="showcase-title" id="showcase-title">Bisnis kuliner Anda.<br><span>Lebih mudah dikelola.</span></h2>
                <p class="showcase-desc">Dari menu favorit hingga urusan sewa. Semua kebutuhan stan Anda, dalam satu tempat.</p>
                <div class="scene" aria-hidden="true">
                    <div class="scene-halo"></div>
                    <div class="orb orb-one"></div>
                    <div class="platform"></div>
                    <div class="shop">
                        <div class="shop-side"></div>
                        <div class="shop-front"></div>
                        <div class="shop-sign">PAKUAN &nbsp; FOOD</div>
                        <div class="awning"></div>
                        <div class="shop-window"></div>
                        <div class="counter"></div>
                        <div class="shop-base"></div>
                    </div>
                    <div class="plant"></div>
                    <div class="floating-card float-menu"><span class="card-symbol">&#9776;</span><div><strong>Menu digital</strong><small>Rapi &amp; mudah diperbarui</small></div></div>
                    <div class="floating-card float-invoice"><span class="card-symbol">&#10003;</span><div><strong>Tagihan &amp; sewa</strong><small>Pantau dalam satu portal</small></div></div>
                    <div class="orb orb-two"></div>
                </div>
                <div class="feature-list">
                    <div class="feature-item"><div class="feature-icon" aria-hidden="true">&#9776;</div><div class="feature-text"><h3>Menu digital</h3><p>Menu &amp; varian tenant</p></div></div>
                    <div class="feature-item"><div class="feature-icon" aria-hidden="true">&#10003;</div><div class="feature-text"><h3>Tagihan transparan</h3><p>Invoice &amp; pembayaran</p></div></div>
                    <div class="feature-item"><div class="feature-icon" aria-hidden="true">&#9638;</div><div class="feature-text"><h3>Stan terkelola</h3><p>Inventaris &amp; kontrak</p></div></div>
                </div>
            </div>
            <div class="showcase-footer"><span>Ada yang bisa kami bantu?</span><a href="https://wa.me/6281398082771" target="_blank" rel="noopener noreferrer">Hubungi admin &#8599;</a></div>
        </aside>
    </main>

    <div class="page-copyright">
        &copy; {{ date('Y') }} Pakuan Food Court Management System • All rights reserved.
    </div>

    <script>
        function togglePasswordVisibility() {
            const passInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpenIcon');
            const eyeClosed = document.getElementById('eyeClosedIcon');
            const toggle = document.getElementById('togglePasswordBtn');
            const showing = passInput.type === 'password';
            toggle.setAttribute('aria-pressed', String(showing));
            toggle.setAttribute('aria-label', showing ? 'Sembunyikan password' : 'Tampilkan password');

            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
            } else {
                passInput.type = 'password';
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
            }
        }

        // Autocomplete / Dropdown Pencarian Tenant
        const tenantInput = document.getElementById('nama_tenant');
        const suggestionsBox = document.getElementById('tenantSuggestions');
        const toggleBtn = document.getElementById('toggleTenantDropdown');
        const fieldGroup = document.getElementById('tenantFieldGroup');

        function filterTenantSuggestions(showAll = false) {
            if (!suggestionsBox) return;
            const term = (tenantInput.value || '').toLowerCase().trim();
            const options = suggestionsBox.querySelectorAll('.tenant-option');
            let visibleCount = 0;

            options.forEach(opt => {
                const nama = (opt.dataset.nama || '').toLowerCase();
                const kode = (opt.dataset.kode || '').toLowerCase();
                const match = showAll || !term || nama.includes(term) || kode.includes(term);
                opt.style.display = match ? 'flex' : 'none';
                if (match) visibleCount++;
            });

            if (visibleCount > 0) {
                suggestionsBox.classList.add('open');
            } else {
                suggestionsBox.classList.remove('open');
            }
        }

        window.selectTenantOption = function(nama) {
            if (tenantInput) {
                tenantInput.value = nama;
            }
            if (suggestionsBox) {
                suggestionsBox.classList.remove('open');
            }
            document.getElementById('password')?.focus();
        };

        if (tenantInput && suggestionsBox) {
            tenantInput.addEventListener('focus', () => filterTenantSuggestions(false));
            tenantInput.addEventListener('input', () => filterTenantSuggestions(false));
        }

        if (toggleBtn && suggestionsBox) {
            toggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (suggestionsBox.classList.contains('open')) {
                    suggestionsBox.classList.remove('open');
                } else {
                    tenantInput.focus();
                    filterTenantSuggestions(true);
                }
            });
        }

        fieldGroup?.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                suggestionsBox?.classList.remove('open');
                tenantInput.focus();
                suggestionsBox?.classList.remove('open');
            }
        });

        window.addEventListener('pageshow', () => {
            document.getElementById('submitLoginBtn').disabled = false;
            document.getElementById('submitLoginText').textContent = 'Masuk ke Dashboard Tenant';
        });

        document.addEventListener('click', (e) => {
            if (suggestionsBox && fieldGroup && !fieldGroup.contains(e.target)) {
                suggestionsBox.classList.remove('open');
            }
        });

        document.getElementById('tenantLoginForm')?.addEventListener('submit', function() {
            const btn = document.getElementById('submitLoginBtn');
            const txt = document.getElementById('submitLoginText');
            if (btn && txt) {
                btn.disabled = true;
                txt.textContent = 'Memverifikasi Akun...';
            }
        });
    </script>
</body>
</html>
