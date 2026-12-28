<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Manajemen Admin — Pakuan Food Court</title>

    <link rel="icon" href="{{ asset('images/Logo FC.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #132A24;
            --primary-mid: #1D3F36;
            --primary-dark: #091814;
            --accent: #C25E28;
            --accent-light: #DF763D;
            --accent-lip: #8E3F16;
            --accent-peach: #F4A26B;
            --text-heading: #132A24;
            --text-body: #44403C;
            --text-muted: #6B655D;
            --bg-page: #F6F3EC;
            --bg-card: #FFFDF9;
            --border-subtle: #E3DAC9;
            --card-lip: #DDD3C1;
            --border-focus: #132A24;
            --focus-ring: rgba(19, 42, 36, 0.12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at 12% 10%, rgba(194, 94, 40, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 88% 88%, rgba(19, 42, 36, 0.09) 0%, transparent 45%),
                var(--bg-page);
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1060px;
            margin: auto;
        }

        /* Top Header Nav */
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
            padding: 0 4px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.83rem;
            font-weight: 700;
            padding: 8px 14px;
            border-radius: 12px;
            background: linear-gradient(180deg, #FFFDF9 0%, #F3EDE0 100%);
            border: 1px solid var(--border-subtle);
            box-shadow: 0 3px 0 var(--card-lip), inset 0 1px 0 #FFFFFF;
            transition: transform 0.16s ease, box-shadow 0.16s ease, color 0.16s ease;
        }

        .back-link:hover {
            color: var(--accent);
            transform: translateY(-1.5px);
            box-shadow: 0 4.5px 0 var(--card-lip), inset 0 1px 0 #FFFFFF;
        }

        .back-link:active {
            transform: translateY(1.5px);
            box-shadow: 0 1px 0 var(--card-lip);
        }

        .portal-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(180deg, #FFFDF9 0%, #F3EDE0 100%);
            border: 1px solid var(--border-subtle);
            padding: 7px 14px;
            border-radius: 999px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.76rem;
            font-weight: 800;
            color: var(--primary);
            box-shadow: 0 3px 0 var(--card-lip), inset 0 1px 0 #FFFFFF;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        }

        /* Master Card Container (Sculpted Tactile 3D) */
        .login-card {
            background: linear-gradient(180deg, #FFFDF9 0%, #F8F3EA 100%);
            border: 1px solid var(--border-subtle);
            border-radius: 28px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.06fr;
            box-shadow:
                0 6px 0 var(--card-lip),
                0 28px 60px -18px rgba(19, 42, 36, 0.2),
                inset 0 1.5px 0 #FFFFFF;
        }

        /* Left Side: Form */
        .form-panel {
            padding: 46px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 28px;
        }

        .brand-logo-frame {
            width: 52px;
            height: 52px;
            background: linear-gradient(180deg, #FFFFFF 0%, #F2ECE0 100%);
            border: 1px solid var(--border-subtle);
            border-radius: 15px;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 3.5px 0 var(--card-lip), inset 0 1.5px 0 #FFFFFF;
        }

        .brand-logo-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-info h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.08rem;
            color: var(--primary);
            line-height: 1.2;
        }

        .brand-info span {
            font-size: 0.7rem;
            color: var(--accent);
            font-weight: 800;
            letter-spacing: 0.08em;
        }

        .form-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.028em;
            margin-bottom: 6px;
            line-height: 1.22;
        }

        .form-subtitle {
            font-size: 0.88rem;
            color: var(--text-muted);
            line-height: 1.55;
            margin-bottom: 26px;
        }

        /* Alerts */
        .alert-error-box {
            background: linear-gradient(180deg, #FEF2F2 0%, #FEE2E2 100%);
            border: 1px solid #FECACA;
            border-left: 4px solid #DC2626;
            color: #991B1B;
            padding: 12px 15px;
            border-radius: 13px;
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 22px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.45;
            box-shadow: 0 2.5px 0 #FCA5A5;
        }

        .alert-error-box i {
            font-size: 1.08rem;
            color: #DC2626;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Form Inputs */
        .input-group-custom {
            margin-bottom: 18px;
        }

        .input-label {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 7px;
        }

        .input-box-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-box-icon {
            position: absolute;
            left: 15px;
            color: #9A8F7E;
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.18s ease;
        }

        .custom-input {
            width: 100%;
            padding: 12.5px 44px 12.5px 44px;
            background: #FFFFFF;
            border: 1.5px solid #DED6C6;
            border-radius: 13px;
            font-size: 0.91rem;
            font-weight: 600;
            color: var(--text-heading);
            box-shadow: inset 0 2px 4px rgba(19, 42, 36, 0.05);
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .custom-input::placeholder {
            color: #A19787;
            font-weight: 500;
            font-size: 0.87rem;
        }

        .custom-input:focus {
            background: #FFFFFF;
            border-color: var(--accent);
            box-shadow: 0 0 0 3.5px rgba(194, 94, 40, 0.16), inset 0 1px 2px rgba(19, 42, 36, 0.04);
        }

        .input-box-wrapper:focus-within .input-box-icon {
            color: var(--accent);
        }

        .btn-toggle-eye {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            color: #9A8F7E;
            font-size: 1.08rem;
            cursor: pointer;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            transition: color 0.18s, background 0.18s;
        }

        .btn-toggle-eye:hover {
            color: var(--accent);
            background: #F4EFE5;
        }

        .field-error-text {
            color: #DC2626;
            font-size: 0.78rem;
            font-weight: 600;
            margin-top: 6px;
        }

        /* Checkbox & Options */
        .form-options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            font-size: 0.84rem;
        }

        .remember-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--text-body);
            font-weight: 600;
            user-select: none;
        }

        .remember-checkbox input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--accent);
            cursor: pointer;
            border-radius: 4px;
        }

        .support-link {
            color: var(--accent);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.82rem;
            transition: color 0.18s;
        }

        .support-link:hover {
            color: var(--accent-lip);
            text-decoration: underline;
        }

        /* Submit Button (Terracotta Tactile 3D) */
        .btn-login-submit {
            width: 100%;
            padding: 14px 24px;
            background: linear-gradient(155deg, var(--accent-light) 0%, var(--accent) 100%);
            color: #FFFDF9;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 0.94rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow:
                0 4px 0 var(--accent-lip),
                0 14px 26px -10px rgba(194, 94, 40, 0.48),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.3);
            transition: transform 0.16s ease, box-shadow 0.16s ease, filter 0.16s ease;
        }

        .btn-login-submit:hover {
            filter: brightness(1.03);
            transform: translateY(-1.5px);
            box-shadow:
                0 5.5px 0 var(--accent-lip),
                0 18px 30px -10px rgba(194, 94, 40, 0.55),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.34);
        }

        .btn-login-submit:active {
            transform: translateY(2px);
            box-shadow: 0 1.5px 0 var(--accent-lip);
        }

        .btn-login-submit:disabled {
            opacity: 0.72;
            cursor: wait;
            transform: none;
        }

        /* Security Assurance Badge */
        .security-badge {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--text-muted);
            font-size: 0.75rem;
            font-weight: 600;
        }

        .security-badge i {
            color: #059669;
            font-size: 0.95rem;
        }

        /* Right Side: Architectural Emerald 3D Showcase */
        .showcase-panel {
            background:
                radial-gradient(circle at 86% 14%, rgba(244, 162, 107, 0.22) 0%, transparent 45%),
                linear-gradient(150deg, #0E221D 0%, #132A24 52%, #1D3F36 100%);
            padding: 46px 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            color: #FFFDF9;
        }

        /* Subtle Architectural Dot Grid */
        .showcase-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(244, 162, 107, 0.16) 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.45;
            pointer-events: none;
        }

        .showcase-glow-circle {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.22) 0%, transparent 70%);
            bottom: -90px;
            right: -70px;
            pointer-events: none;
        }

        .showcase-content {
            position: relative;
            z-index: 2;
        }

        .showcase-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 253, 249, 0.11);
            border: 1px solid rgba(244, 162, 107, 0.32);
            color: var(--accent-peach);
            padding: 6px 14px;
            border-radius: 999px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 20px;
            box-shadow: 0 3px 0 rgba(7, 18, 15, 0.45);
        }

        .showcase-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.28;
            letter-spacing: -0.025em;
            margin-bottom: 12px;
            color: #FFFDF9;
        }

        .showcase-title span {
            color: var(--accent-peach);
        }

        .showcase-desc {
            font-size: 0.87rem;
            line-height: 1.65;
            color: rgba(246, 243, 236, 0.78);
            margin-bottom: 28px;
        }

        /* 3 Tactile 3D Feature Cards in Showcase */
        .feature-cards-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .feature-card-item {
            display: flex;
            align-items: center;
            gap: 14px;
            background: linear-gradient(155deg, rgba(255, 253, 249, 0.11) 0%, rgba(255, 253, 249, 0.05) 100%);
            border: 1px solid rgba(255, 253, 249, 0.15);
            border-radius: 16px;
            padding: 14px 16px;
            box-shadow: 0 3.5px 0 rgba(7, 18, 15, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.14);
            transition: transform 0.18s ease, border-color 0.18s ease;
        }

        .feature-card-item:hover {
            border-color: rgba(244, 162, 107, 0.42);
            transform: translateY(-2px);
        }

        .feature-card-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(155deg, #DF763D 0%, #C25E28 100%);
            color: #FFFDF9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.12rem;
            flex-shrink: 0;
            box-shadow: 0 3px 0 #8E3F16, inset 0 1px 0 rgba(255, 255, 255, 0.28);
        }

        .feature-card-text h5 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.89rem;
            font-weight: 800;
            color: #FFFDF9;
            margin-bottom: 2px;
        }

        .feature-card-text p {
            font-size: 0.74rem;
            color: rgba(246, 243, 236, 0.72);
            line-height: 1.4;
            margin: 0;
        }

        /* Showcase Footer */
        .showcase-footer {
            position: relative;
            z-index: 2;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 253, 249, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.76rem;
            color: rgba(246, 243, 236, 0.68);
        }

        .showcase-footer span {
            color: #6EE7B7;
            font-weight: 700;
        }

        /* Bottom Copyright */
        .page-footer-copyright {
            text-align: center;
            margin-top: 22px;
            font-size: 0.77rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* Responsive Breakpoints */
        @media (max-width: 900px) {
            .login-card {
                grid-template-columns: 1fr;
                border-radius: 22px;
            }

            .showcase-panel {
                display: none;
            }

            .form-panel {
                padding: 34px 22px;
            }

            .form-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">

        <!-- Top Navigation -->
        <div class="top-nav">
            <a href="{{ url('/') }}" class="back-link">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="portal-indicator">
                <span class="pulse-dot"></span>
                <span>Portal Resmi Pengelola</span>
            </div>
        </div>

        <!-- Master Card -->
        <div class="login-card">

            <!-- Left: Form Panel -->
            <div class="form-panel">
                <div class="brand-header">
                    <div class="brand-logo-frame">
                        <img src="{{ asset('images/Logo FC.png') }}" alt="Logo Pakuan Food Court">
                    </div>
                    <div class="brand-info">
                        <h4>Pakuan Food Court</h4>
                        <span>SISTEM INFORMASI MANAJEMEN</span>
                    </div>
                </div>

                <h1 class="form-title">Masuk Portal Admin</h1>
                <p class="form-subtitle">Silakan masukkan kredensial resmi Anda untuk mengakses dashboard manajemen operasional.</p>

                {{-- Alert Error Notification --}}
                @if(session('error'))
                    <div class="alert-error-box" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif

                @if($errors->has('role'))
                    <div class="alert-error-box" role="alert">
                        <i class="bi bi-shield-x"></i>
                        <div>{{ $errors->first('role') }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login') }}" id="adminLoginForm">
                    @csrf

                    <!-- Email Field -->
                    <div class="input-group-custom">
                        <label for="email" class="input-label">Alamat Email Resmi</label>
                        <div class="input-box-wrapper">
                            <i class="bi bi-envelope-fill input-box-icon"></i>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                class="custom-input"
                                placeholder="nama@pakuan.com"
                            >
                        </div>
                        @error('email')
                            <p class="field-error-text"><i class="bi bi-x-circle me-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="input-group-custom">
                        <label for="password" class="input-label">Kata Sandi</label>
                        <div class="input-box-wrapper">
                            <i class="bi bi-lock-fill input-box-icon"></i>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                required
                                autocomplete="current-password"
                                class="custom-input"
                                placeholder="Masukkan kata sandi"
                            >
                            <button
                                type="button"
                                id="btnTogglePassword"
                                class="btn-toggle-eye"
                                aria-label="Lihat / Sembunyikan Password"
                                title="Lihat / Sembunyikan Password"
                                onclick="togglePasswordVisibility()"
                            >
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="field-error-text"><i class="bi bi-x-circle me-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Options -->
                    <div class="form-options-row">
                        <label class="remember-checkbox" for="remember">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>Ingat sesi saya</span>
                        </label>
                        <a href="https://wa.me/6281398082771?text=Halo%20Admin%20Pusat,%20saya%20butuh%20bantuan%20reset%20password%20portal%20admin" target="_blank" class="support-link">
                            Bantuan Akun?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-login-submit" id="btnSubmit">
                        <span id="btnSubmitText">Masuk ke Dashboard</span>
                        <i class="bi bi-arrow-right" id="btnSubmitIcon"></i>
                    </button>
                </form>

                <!-- Security Assurance -->
                <div class="security-badge">
                    <i class="bi bi-shield-check"></i>
                    <span>Terenkripsi SSL 256-Bit • Khusus Akses Internal Manajemen</span>
                </div>
            </div>

            <!-- Right: Executive Showcase Panel -->
            <div class="showcase-panel">
                <div class="showcase-glow-circle"></div>

                <div class="showcase-content">
                    <div class="showcase-chip">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span>Pusat Kendali Terpadu</span>
                    </div>

                    <h2 class="showcase-title">
                        Kelola Operasional dengan <span>Akurasi &amp; Efisiensi</span>
                    </h2>

                    <p class="showcase-desc">
                        Platform manajemen terpusat untuk memantau aktivitas stan, kurasi menu, dan verifikasi keuangan secara transparan.
                    </p>

                    <!-- 3 Feature Highlight Cards -->
                    <div class="feature-cards-grid">
                        <div class="feature-card-item">
                            <div class="feature-card-icon">
                                <i class="bi bi-box-fill"></i>
                            </div>
                            <div class="feature-card-text">
                                <h5>Denah &amp; Kemitraan Stan</h5>
                                <p>Monitoring okupansi denah 3D dan ketersediaan lokasi sewa</p>
                            </div>
                        </div>

                        <div class="feature-card-item">
                            <div class="feature-card-icon">
                                <i class="bi bi-journal-check"></i>
                            </div>
                            <div class="feature-card-text">
                                <h5>Kurasi Menu &amp; Tenant</h5>
                                <p>Verifikasi pengajuan menu baru dan integrasi katalog digital</p>
                            </div>
                        </div>

                        <div class="feature-card-item">
                            <div class="feature-card-icon">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <div class="feature-card-text">
                                <h5>Rekapitulasi Keuangan</h5>
                                <p>Pencatatan invoice, sewa stan, dan laporan kas terpadu</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="showcase-footer">
                    <div>Status Server: <span>Aktif &amp; Terlindungi</span></div>
                    <div>Pakuan Food Court &amp; Mart</div>
                </div>
            </div>

        </div>

        <!-- Page Footer Copyright -->
        <div class="page-footer-copyright">
            &copy; {{ date('Y') }} Pakuan Food Court &amp; Pakuan Mart Bogor. Seluruh hak cipta dilindungi.
        </div>

    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (!passwordInput || !eyeIcon) return;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }

        document.getElementById('adminLoginForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmit');
            const btnText = document.getElementById('btnSubmitText');
            const btnIcon = document.getElementById('btnSubmitIcon');

            if (btn && btnText) {
                btn.disabled = true;
                btnText.innerText = 'Memverifikasi...';
                if (btnIcon) {
                    btnIcon.className = 'spinner-border spinner-border-sm';
                }
            }
        });
    </script>
</body>
</html>
