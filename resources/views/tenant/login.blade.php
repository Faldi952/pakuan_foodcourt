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
        :root {
            --accent: #6c47ff;
            --accent-light: #8b6dff;
            --accent-glow: rgba(108, 71, 255, 0.38);
            --emerald: #00e599;
            --emerald-glow: rgba(0, 229, 153, 0.28);
            --cyan: #00d8ff;
            --gold: #fbbf24;
            --dark-bg: #080913;
            --dark-surface: #111327;
            --dark-card: rgba(19, 22, 44, 0.78);
            --dark-border: rgba(108, 71, 255, 0.22);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Ambient Orbs & Perspective Grid */
        .bg-orb-1 {
            position: fixed;
            top: -12%;
            left: -8%;
            width: 52vw;
            height: 52vw;
            background: radial-gradient(circle, rgba(108, 71, 255, 0.18) 0%, transparent 65%);
            z-index: 0;
            pointer-events: none;
        }

        .bg-orb-2 {
            position: fixed;
            bottom: -18%;
            right: -10%;
            width: 55vw;
            height: 55vw;
            background: radial-gradient(circle, rgba(0, 229, 153, 0.12) 0%, transparent 65%);
            z-index: 0;
            pointer-events: none;
        }

        .grid-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            opacity: 0.14;
            pointer-events: none;
            background-image:
                linear-gradient(var(--dark-border) 1px, transparent 1px),
                linear-gradient(90deg, var(--dark-border) 1px, transparent 1px);
            background-size: 44px 44px;
            transform: perspective(550px) rotateX(58deg) translateY(-80px) translateZ(-180px);
            animation: gridMove 22s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: perspective(550px) rotateX(58deg) translateY(0) translateZ(-180px); }
            100% { transform: perspective(550px) rotateX(58deg) translateY(44px) translateZ(-180px); }
        }

        /* Top Navigation Bar */
        .top-nav {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 980px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 12px;
        }

        .back-home-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.25s ease;
        }

        .back-home-link:hover {
            color: #fff;
            background: rgba(108, 71, 255, 0.15);
            border-color: rgba(108, 71, 255, 0.35);
            transform: translateX(-2px);
        }

        .top-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--emerald);
            background: rgba(0, 229, 153, 0.1);
            border: 1px solid rgba(0, 229, 153, 0.25);
            padding: 6px 14px;
            border-radius: 999px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--emerald);
            box-shadow: 0 0 8px var(--emerald);
            animation: pulseDot 2s infinite;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(0.75); }
        }

        /* Main Card Container */
        .login-shell {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 1.08fr 0.92fr;
            border-radius: 28px;
            overflow: hidden;
            background: var(--dark-card);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--dark-border);
            box-shadow:
                0 28px 90px rgba(0, 0, 0, 0.6),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .login-shell::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--cyan), var(--emerald), var(--accent));
            background-size: 200% 100%;
            animation: auroraBar 5s linear infinite;
        }

        @keyframes auroraBar {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        /* Left Column: Form */
        .form-pane {
            padding: 44px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 26px;
        }

        .brand-logo-box {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(108, 71, 255, 0.25), rgba(0, 216, 255, 0.15));
            border: 1px solid rgba(108, 71, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            box-shadow: 0 8px 24px var(--accent-glow);
            flex-shrink: 0;
        }

        .brand-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-meta span {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--cyan);
            margin-bottom: 2px;
        }

        .brand-meta h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.55;
            margin-bottom: 26px;
        }

        /* Alerts */
        .alert-box {
            padding: 13px 16px;
            border-radius: 14px;
            font-size: 0.84rem;
            margin-bottom: 22px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.45;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(0, 229, 153, 0.12);
            border: 1px solid rgba(0, 229, 153, 0.35);
            color: #6ee7b7;
        }

        /* Form Controls */
        .field-group {
            margin-bottom: 20px;
            position: relative;
        }

        .field-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.78rem;
            font-weight: 700;
            color: #cbd5e1;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .field-hint {
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: none;
            letter-spacing: 0;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            color: #64748b;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-3d {
            width: 100%;
            padding: 14px 44px 14px 44px;
            background: rgba(8, 9, 19, 0.65);
            border: 1.5px solid rgba(108, 71, 255, 0.22);
            border-radius: 14px;
            color: #fff;
            font-size: 0.94rem;
            font-family: inherit;
            outline: none;
            transition: all 0.25s ease;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.25);
        }

        .input-3d::placeholder {
            color: #64748b;
        }

        .input-3d:focus {
            border-color: var(--accent);
            background: rgba(8, 9, 19, 0.9);
            box-shadow: 0 0 0 3.5px var(--accent-glow), inset 0 2px 4px rgba(0, 0, 0, 0.25);
        }

        .input-wrap:focus-within .input-icon {
            color: var(--cyan);
        }

        .toggle-pass-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 6px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .toggle-pass-btn:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
        }

        /* Tenant Quick Picker Dropdown */
        .tenant-suggestions {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #141730;
            border: 1px solid rgba(108, 71, 255, 0.38);
            border-radius: 14px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.65);
            max-height: 210px;
            overflow-y: auto;
            z-index: 50;
            display: none;
        }

        .tenant-suggestions.open {
            display: block;
        }

        .tenant-option {
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            transition: background 0.15s ease;
            font-size: 0.86rem;
        }

        .tenant-option:last-child {
            border-bottom: none;
        }

        .tenant-option:hover {
            background: rgba(108, 71, 255, 0.2);
        }

        .tenant-option-name {
            font-weight: 600;
            color: #f8fafc;
        }

        .tenant-option-code {
            font-size: 0.72rem;
            font-weight: 700;
            font-family: monospace;
            color: var(--cyan);
            background: rgba(0, 216, 255, 0.12);
            border: 1px solid rgba(0, 216, 255, 0.25);
            padding: 2px 8px;
            border-radius: 6px;
        }

        /* Options Row */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 0.84rem;
        }

        .checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #cbd5e1;
            cursor: pointer;
            user-select: none;
        }

        .checkbox-label input {
            appearance: none;
            width: 18px;
            height: 18px;
            border: 1.5px solid rgba(108, 71, 255, 0.4);
            border-radius: 6px;
            background: rgba(8, 9, 19, 0.6);
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .checkbox-label input:checked {
            background: var(--accent);
            border-color: var(--accent);
        }

        .checkbox-label input:checked::after {
            content: '✓';
            position: absolute;
            color: #fff;
            font-size: 12px;
            left: 3px;
            top: -1px;
            font-weight: 800;
        }

        .wa-help-link {
            color: var(--cyan);
            text-decoration: none;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .wa-help-link:hover {
            text-decoration: underline;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 15px 20px;
            background: linear-gradient(135deg, var(--accent) 0%, #4f46e5 55%, #0ea5e9 100%);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.96rem;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 10px 28px var(--accent-glow);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 36px var(--accent-glow);
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Quick Action Footer inside Form */
        .quick-links-box {
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .menu-shortcut-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 15px;
            border-radius: 12px;
            background: rgba(0, 229, 153, 0.08);
            border: 1px solid rgba(0, 229, 153, 0.24);
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .menu-shortcut-btn:hover {
            background: rgba(0, 229, 153, 0.16);
            border-color: rgba(0, 229, 153, 0.45);
            color: #fff;
            transform: translateY(-1px);
        }

        /* Right Column: Visual Showcase */
        .showcase-pane {
            background: linear-gradient(155deg, rgba(108, 71, 255, 0.16) 0%, rgba(11, 15, 32, 0.92) 100%);
            border-left: 1px solid var(--dark-border);
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .showcase-pane::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: var(--accent);
            opacity: 0.14;
            filter: blur(65px);
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .showcase-content {
            position: relative;
            z-index: 2;
        }

        .showcase-tag {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--gold);
            background: rgba(251, 191, 36, 0.12);
            border: 1px solid rgba(251, 191, 36, 0.28);
            padding: 5px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .showcase-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .showcase-desc {
            color: var(--text-muted);
            font-size: 0.88rem;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        /* 3D Feature Cards */
        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            position: relative;
            z-index: 2;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(15, 18, 38, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .feature-item:hover {
            transform: translateX(4px);
            border-color: rgba(108, 71, 255, 0.4);
        }

        .feature-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.1rem;
        }

        .feature-text h4 {
            font-size: 0.88rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 3px;
        }

        .feature-text p {
            font-size: 0.78rem;
            color: var(--text-muted);
            line-height: 1.45;
        }

        .showcase-footer {
            position: relative;
            z-index: 2;
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .page-copyright {
            position: relative;
            z-index: 10;
            margin-top: 20px;
            text-align: center;
            color: #64748b;
            font-size: 0.78rem;
        }

        @media (max-width: 860px) {
            .login-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
            }
            .top-nav {
                max-width: 480px;
            }
            .showcase-pane {
                border-left: none;
                border-top: 1px solid var(--dark-border);
                padding: 32px 28px;
            }
            .form-pane {
                padding: 34px 26px;
            }
        }
    </style>
</head>
<body>

    <div class="bg-orb-1"></div>
    <div class="bg-orb-2"></div>
    <div class="grid-bg"></div>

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
    <div class="login-shell">

        <!-- Left: Login Form -->
        <div class="form-pane">
            <div class="brand-row">
                <div class="brand-logo-box">
                    <img src="{{ asset('images/Logo FC.png') }}" alt="Logo Pakuan Food Court">
                </div>
                <div class="brand-meta">
                    <span>Pakuan Food Court</span>
                    <h1>Login Mitra Tenant</h1>
                </div>
            </div>

            <p class="subtitle">
                Masuk menggunakan <strong>Nama Tenant</strong> atau <strong>Kode Stan</strong> Anda untuk memantau menu, inventaris, dan informasi sewa.
            </p>

            @if (session('status'))
                <div class="alert-box alert-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-box alert-error">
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
                            placeholder="Ketik nama tenant atau kode stan (misal: TB 01)..."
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
                                <div class="tenant-option"
                                     data-nama="{{ $t->nama_tenant }}"
                                     data-kode="{{ $t->kode_tenant }}"
                                     onclick="selectTenantOption('{{ addslashes($t->nama_tenant) }}')">
                                    <span class="tenant-option-name">{{ $t->nama_tenant }}</span>
                                    <span class="tenant-option-code">{{ $t->kode_tenant }}</span>
                                </div>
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
                        <button type="button" class="toggle-pass-btn" onclick="togglePasswordVisibility()" title="Tampilkan / Sembunyikan Password">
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
                    <a href="https://wa.me/6281398082771?text=Halo%20Admin%20Pakuan%20Food%20Court,%20saya%20butuh%20bantuan%20login%20akun%20Tenant" target="_blank" class="wa-help-link">
                        Lupa Password / Belum Punya Akun?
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
                            <div style="font-weight:700;color:#fff">Form Pengajuan / Update Menu</div>
                            <div style="font-size:0.73rem;color:var(--text-muted)">Ajukan perubahan menu & harga tanpa perlu login</div>
                        </div>
                    </div>
                    <svg width="16" height="16" fill="none" stroke="#00e599" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Right: Information & Benefits -->
        <div class="showcase-pane">
            <div class="showcase-content">
                <span class="showcase-tag">✨ Ekosistem Digital Mitra</span>
                <h2 class="showcase-title">Kelola Stan Kuliner Lebih Praktis</h2>
                <p class="showcase-desc">
                    Portal resmi mitra penyewa Pakuan Food Court untuk memantau informasi unit, katalog menu digital, hingga status tagihan bulanan secara transparan.
                </p>

                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-icon" style="background:rgba(108,71,255,0.18);color:#a78bfa;border:1px solid rgba(108,71,255,0.35)">
                            📋
                        </div>
                        <div class="feature-text">
                            <h4>Katalog Menu & Varian Real-Time</h4>
                            <p>Lihat daftar menu aktif, varian rasa, ukuran, dan ekstra topping yang tampil di halaman publik.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon" style="background:rgba(0,216,255,0.14);color:#38bdf8;border:1px solid rgba(0,216,255,0.3)">
                            🧾
                        </div>
                        <div class="feature-text">
                            <h4>Transparansi Tagihan & Pembayaran</h4>
                            <p>Cek riwayat invoice sewa dan status pembayaran unit Anda kapan saja dengan mudah.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon" style="background:rgba(0,229,153,0.14);color:#34d399;border:1px solid rgba(0,229,153,0.3)">
                            ⚡
                        </div>
                        <div class="feature-text">
                            <h4>Data Inventaris & Kontrak Sewa</h4>
                            <p>Informasi daya listrik peralatan, daftar inventaris stan, dan masa berlaku sewa tercatat rapi.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="showcase-footer">
                <span>Butuh bantuan manajemen?</span>
                <a href="https://wa.me/6281398082771" target="_blank" style="color:#00e599;font-weight:700;text-decoration:none">
                    💬 Hubungi Admin Food Court
                </a>
            </div>
        </div>

    </div>

    <div class="page-copyright">
        &copy; {{ date('Y') }} Pakuan Food Court Management System • All rights reserved.
    </div>

    <script>
        function togglePasswordVisibility() {
            const passInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpenIcon');
            const eyeClosed = document.getElementById('eyeClosedIcon');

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
                    filterTenantSuggestions(true);
                    tenantInput.focus();
                }
            });
        }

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
