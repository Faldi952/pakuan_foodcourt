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
            --primary: #0F3E36;
            --primary-dark: #0A2E28;
            --accent-teal: #0D9488;
            --accent-teal-light: #2DD4BF;
            --accent-mint: #CCFBF1;
            --text-heading: #0F172A;
            --text-body: #475569;
            --text-muted: #64748B;
            --bg-page: #FAF9F6;
            --bg-card: #FFFFFF;
            --border-subtle: #E2E8F0;
            --border-focus: #0D9488;
            --focus-ring: rgba(13, 148, 136, 0.15);
            --shadow-card: 0 20px 45px -15px rgba(15, 62, 54, 0.08), 0 0 1px 1px rgba(15, 62, 54, 0.04);
            --shadow-button: 0 4px 14px rgba(13, 148, 136, 0.25);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-page);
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
            margin-bottom: 24px;
            padding: 0 8px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: var(--accent-teal);
        }

        .portal-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #FFFFFF;
            border: 1px solid var(--border-subtle);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--primary);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }

        /* Master Card Container */
        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 28px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.08fr;
            box-shadow: var(--shadow-card);
        }

        /* Left Side: Form */
        .form-panel {
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
        }

        .brand-logo-frame {
            width: 48px;
            height: 48px;
            background: #FAF9F6;
            border: 1px solid #E6ECE9;
            border-radius: 14px;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(15, 62, 54, 0.05);
        }

        .brand-logo-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-info h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.05rem;
            color: var(--primary);
            line-height: 1.2;
        }

        .brand-info span {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .form-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.025em;
            margin-bottom: 8px;
            line-height: 1.25;
        }

        .form-subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 28px;
        }

        /* Alerts */
        .alert-error-box {
            background: #FEF2F2;
            border: 1px solid #FEE2E2;
            border-left: 4px solid #EF4444;
            color: #991B1B;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .alert-error-box i {
            font-size: 1.1rem;
            color: #DC2626;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Form Inputs */
        .input-group-custom {
            margin-bottom: 20px;
        }

        .input-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .input-box-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-box-icon {
            position: absolute;
            left: 16px;
            color: #94A3B8;
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .custom-input {
            width: 100%;
            padding: 13px 44px 13px 44px;
            background: #FAF9F6;
            border: 1.5px solid var(--border-subtle);
            border-radius: 12px;
            font-size: 0.92rem;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
        }

        .custom-input::placeholder {
            color: #94A3B8;
            font-size: 0.88rem;
        }

        .custom-input:focus {
            background: #FFFFFF;
            border-color: var(--border-focus);
            box-shadow: 0 0 0 3px var(--focus-ring);
        }

        .input-box-wrapper:focus-within .input-box-icon {
            color: var(--accent-teal);
        }

        .btn-toggle-eye {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #94A3B8;
            font-size: 1.1rem;
            cursor: pointer;
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: color 0.2s, background 0.2s;
        }

        .btn-toggle-eye:hover {
            color: var(--accent-teal);
            background: #F1F5F9;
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
            margin-bottom: 26px;
            font-size: 0.84rem;
        }

        .remember-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--text-body);
            font-weight: 500;
            user-select: none;
        }

        .remember-checkbox input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--accent-teal);
            cursor: pointer;
            border-radius: 4px;
        }

        .support-link {
            color: var(--accent-teal);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.82rem;
            transition: text-decoration 0.2s;
        }

        .support-link:hover {
            text-decoration: underline;
        }

        /* Submit Button */
        .btn-login-submit {
            width: 100%;
            padding: 14px 24px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-teal) 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: var(--shadow-button);
            transition: all 0.25s ease;
        }

        .btn-login-submit:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 148, 136, 0.35);
        }

        .btn-login-submit:active {
            transform: translateY(0);
        }

        .btn-login-submit:disabled {
            opacity: 0.7;
            cursor: wait;
            transform: none;
        }

        /* Security Assurance Badge */
        .security-badge {
            margin-top: 32px;
            padding-top: 20px;
            border-top: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--text-muted);
            font-size: 0.76rem;
            font-weight: 600;
        }

        .security-badge i {
            color: #10B981;
            font-size: 0.95rem;
        }

        /* Right Side: Executive Showcase */
        .showcase-panel {
            background: linear-gradient(150deg, #0A2E28 0%, #0F3E36 50%, #115E59 100%);
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            color: #FFFFFF;
        }

        /* Subtle Pattern Backdrop */
        .showcase-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(45, 212, 191, 0.12) 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.45;
            pointer-events: none;
        }

        .showcase-glow-circle {
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(13, 148, 136, 0.35) 0%, transparent 70%);
            top: -80px;
            right: -80px;
            pointer-events: none;
        }

        .showcase-content {
            position: relative;
            z-index: 2;
        }

        .showcase-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: var(--accent-mint);
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .showcase-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.3;
            letter-spacing: -0.025em;
            margin-bottom: 12px;
            color: #FFFFFF;
        }

        .showcase-title span {
            color: var(--accent-teal-light);
        }

        .showcase-desc {
            font-size: 0.88rem;
            line-height: 1.7;
            color: #D1D5DB;
            margin-bottom: 32px;
        }

        /* 3 Feature Cards in Showcase */
        .feature-cards-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .feature-card-item {
            display: flex;
            align-items: center;
            gap: 14px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            padding: 14px 16px;
            backdrop-filter: blur(8px);
            transition: all 0.25s ease;
        }

        .feature-card-item:hover {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(255, 255, 255, 0.28);
            transform: translateX(4px);
        }

        .feature-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(45, 212, 191, 0.18);
            color: var(--accent-teal-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .feature-card-text h5 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            color: #FFFFFF;
            margin-bottom: 2px;
        }

        .feature-card-text p {
            font-size: 0.74rem;
            color: #94A3B8;
            line-height: 1.4;
            margin: 0;
        }

        /* Showcase Footer */
        .showcase-footer {
            position: relative;
            z-index: 2;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.76rem;
            color: #94A3B8;
        }

        .showcase-footer span {
            color: #FFFFFF;
            font-weight: 600;
        }

        /* Bottom Copyright */
        .page-footer-copyright {
            text-align: center;
            margin-top: 24px;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        /* Responsive Breakpoints */
        @media (max-width: 900px) {
            .login-card {
                grid-template-columns: 1fr;
                border-radius: 20px;
            }

            .showcase-panel {
                display: none;
            }

            .form-panel {
                padding: 36px 24px;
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
