<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard {{ $tenant->nama_tenant }} — Portal Mitra Pakuan Food Court</title>

    <link rel="icon" href="{{ asset('images/Logo FC.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --accent: #6c47ff;
            --accent-glow: rgba(108, 71, 255, 0.3);
            --emerald: #00e599;
            --cyan: #00d8ff;
            --gold: #fbbf24;
            --danger: #f43f5e;
            --bg-main: #090b16;
            --bg-surface: #111428;
            --bg-card: #161932;
            --border-main: rgba(108, 71, 255, 0.22);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-main);
            color: var(--text-main);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(11, 14, 28, 0.9);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border-main);
            padding: 14px 24px;
        }

        .topbar-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand-flex {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(108, 71, 255, 0.2);
            border: 1px solid rgba(108, 71, 255, 0.4);
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 26px 20px 70px;
        }

        /* Alerts */
        .alert-box {
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 0.88rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #6ee7b7;
        }
        .alert-error {
            background: rgba(244, 63, 94, 0.14);
            border: 1px solid rgba(244, 63, 94, 0.4);
            color: #fda4af;
        }

        /* Hero Banner with Foto Tenant */
        .hero-banner {
            background: linear-gradient(135deg, rgba(108, 71, 255, 0.22) 0%, rgba(0, 216, 255, 0.09) 100%);
            border: 1px solid rgba(108, 71, 255, 0.35);
            border-radius: 22px;
            padding: 24px;
            margin-bottom: 24px;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 22px;
        }

        .tenant-photo-box {
            width: 118px;
            height: 118px;
            border-radius: 18px;
            overflow: hidden;
            border: 2px solid rgba(0, 216, 255, 0.4);
            background: rgba(15, 23, 42, 0.8);
            position: relative;
            flex-shrink: 0;
        }

        .tenant-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .kode-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: monospace;
            font-size: 0.76rem;
            font-weight: 800;
            color: var(--cyan);
            background: rgba(0, 216, 255, 0.12);
            border: 1px solid rgba(0, 216, 255, 0.3);
            padding: 4px 12px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        /* Buttons */
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 11px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            color: #fff;
            box-shadow: 0 6px 18px var(--accent-glow);
        }
        .btn-primary:hover { transform: translateY(-1px); }

        .btn-emerald {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.25);
        }
        .btn-emerald:hover { transform: translateY(-1px); }

        .btn-amber {
            background: rgba(245, 158, 11, 0.16);
            color: #fcd34d;
            border: 1px solid rgba(245, 158, 11, 0.35);
        }
        .btn-amber:hover { background: rgba(245, 158, 11, 0.26); }

        .btn-danger {
            background: rgba(244, 63, 94, 0.14);
            color: #fda4af;
            border: 1px solid rgba(244, 63, 94, 0.35);
        }
        .btn-danger:hover { background: rgba(244, 63, 94, 0.26); color: #fff; }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.06);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }
        .btn-ghost:hover { background: rgba(255, 255, 255, 0.12); }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            border-radius: 16px;
            padding: 18px 20px;
        }

        .stat-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            font-weight: 700;
            margin-bottom: 6px;
        }

        .stat-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.55rem;
            font-weight: 700;
            color: #fff;
        }

        /* Navigation Pills */
        .nav-tabs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 14px;
        }

        .nav-tab-btn {
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-muted);
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-tab-btn.active {
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 4px 16px var(--accent-glow);
        }

        /* Card Panel */
        .card-panel {
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 24px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding-bottom: 14px;
            margin-bottom: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }

        .card-header h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.12rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Menu Cards Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 18px;
        }

        .menu-card {
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: border-color 0.2s;
        }

        .menu-card:hover {
            border-color: rgba(108, 71, 255, 0.45);
        }

        .menu-card-top {
            display: flex;
            gap: 14px;
            padding: 16px;
            align-items: flex-start;
        }

        .menu-thumb {
            width: 82px;
            height: 82px;
            border-radius: 12px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .menu-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-card-actions {
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.02);
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: auto;
        }

        .quick-edit-drawer {
            display: none;
            padding: 16px;
            background: rgba(108, 71, 255, 0.08);
            border-top: 1px dashed rgba(108, 71, 255, 0.35);
        }

        .quick-edit-drawer.open {
            display: block;
        }

        /* Form Controls */
        .form-label {
            display: block;
            font-size: 0.76rem;
            font-weight: 700;
            color: #cbd5e1;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .form-control {
            width: 100%;
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 10px;
            padding: 10px 13px;
            color: #fff;
            font-size: 0.86rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: var(--cyan);
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.71rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .badge-instant { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.35); }
        .badge-moderated { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.35); }
        .badge-pending { background: rgba(245, 158, 11, 0.16); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.4); }
        .badge-testfood { background: rgba(168, 85, 247, 0.18); color: #d8b4fe; border: 1px solid rgba(168, 85, 247, 0.45); }
        .badge-approved { background: rgba(16, 185, 129, 0.16); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.4); }
        .badge-rejected { background: rgba(244, 63, 94, 0.16); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.4); }

        /* Action Sub-tabs for Pengajuan */
        .action-type-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .action-type-card {
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.2);
            background: rgba(15, 23, 42, 0.55);
            cursor: pointer;
            text-align: left;
            transition: all 0.2s;
            color: var(--text-main);
        }

        .action-type-card.active {
            border-color: var(--cyan);
            background: rgba(0, 216, 255, 0.1);
            box-shadow: 0 0 0 1px var(--cyan);
        }

        /* Submission History Row */
        .submission-item {
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(148, 163, 184, 0.15);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 12px;
        }

        @media (max-width: 860px) {
            .hero-banner {
                grid-template-columns: 1fr;
                text-align: left;
            }
            .form-grid-2, .action-type-selector {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand-flex">
                <div class="brand-logo">
                    <img src="{{ asset('images/Logo FC.png') }}" alt="Logo">
                </div>
                <div>
                    <div style="font-weight:800;font-size:0.95rem;color:#fff">Portal Mitra Tenant</div>
                    <div style="font-size:0.75rem;color:var(--text-muted)">{{ $tenant->nama_tenant }} ({{ $tenant->kode_tenant }})</div>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <a href="{{ url('/tenants/' . $tenant->id) }}" target="_blank" class="btn-action btn-ghost">
                    🌐 Lihat Halaman Publik
                </a>
                <form method="POST" action="{{ route('tenant.logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn-action btn-danger">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- FLASH MESSAGES -->
        @if(session('success'))
            <div class="alert-box alert-success">
                <span>✅ {{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-box alert-error">
                <div>
                    <strong>⚠️ Mohon periksa kembali input Anda:</strong>
                    <ul style="margin-top:4px;padding-left:18px;font-weight:500;font-size:0.82rem">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- HERO BANNER + EDIT FOTO TENANT (TANPA ACC ADMIN) -->
        <div class="hero-banner">
            <div class="tenant-photo-box">
                @if($tenant->foto_tenant_path)
                    <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}" alt="{{ $tenant->nama_tenant }}" id="heroTenantPhoto">
                @else
                    <div style="width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;color:var(--text-muted);font-size:0.72rem;text-align:center;padding:8px">
                        <span style="font-size:1.8rem;margin-bottom:4px">🏪</span>
                        Belum Ada Foto
                    </div>
                @endif
            </div>

            <div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px">
                    <span class="kode-badge" style="margin-bottom:0">UNIT: {{ $tenant->kode_tenant }}</span>
                    <span class="badge badge-instant">⚡ Foto Gerai & Harga Menu Tanpa ACC Admin</span>
                </div>
                <h1 style="font-family:'Space Grotesk',sans-serif;font-size:1.7rem;font-weight:700;margin-bottom:4px">
                    {{ $tenant->nama_tenant }}
                </h1>
                <p style="color:var(--text-muted);font-size:0.86rem">
                    Pemilik: <strong style="color:#fff">{{ $tenant->nama_pemilik }}</strong> •
                    WhatsApp: <strong style="color:#fff">{{ $tenant->no_whatsapp ?: '-' }}</strong> •
                    Mulai Sewa: <strong style="color:#fff">{{ \Carbon\Carbon::parse($tenant->tanggal_sewa)->translatedFormat('d M Y') }}</strong>
                </p>
            </div>

            <!-- Form Edit Foto Tenant Langsung -->
            <div style="background:rgba(15,23,42,0.72);border:1px solid rgba(0,216,255,0.28);padding:14px 16px;border-radius:16px;min-width:270px">
                <div style="font-size:0.75rem;font-weight:800;color:var(--cyan);text-transform:uppercase;margin-bottom:6px;display:flex;align-items:center;justify-content:space-between">
                    <span>📸 Edit Foto Tenant / Gerai</span>
                    <span style="font-size:0.65rem;color:#34d399;background:rgba(16,185,129,0.15);padding:2px 6px;border-radius:4px">Tanpa ACC</span>
                </div>
                <form action="{{ route('tenant.update-foto') }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:8px">
                    @csrf
                    <input type="file" name="foto_tenant" accept="image/jpeg,image/png,image/webp" required
                        class="form-control" style="padding:6px 8px;font-size:0.76rem">
                    <button type="submit" class="btn-action btn-emerald" style="width:100%;padding:8px 12px;font-size:0.78rem">
                        💾 Simpan Foto Gerai Sekarang
                    </button>
                </form>
            </div>
        </div>

        <!-- SUMMARY STATS -->
        @php
            $pendingSubCount = isset($submissions) ? $submissions->whereIn('status', ['pending', 'test_food'])->count() : 0;
            $testFoodSubCount = isset($submissions) ? $submissions->where('status', 'test_food')->count() : 0;
        @endphp
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Menu Aktif Saat Ini</div>
                <div class="stat-value" style="color:var(--cyan)">{{ $tenant->menus->count() }} Menu</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pengajuan Menu (Proses Admin)</div>
                <div class="stat-value" style="color:var(--gold)">
                    {{ $pendingSubCount }} Pengajuan
                    @if($testFoodSubCount > 0)
                        <span style="font-size:0.78rem;color:#d8b4fe;display:block;margin-top:2px">🍽️ {{ $testFoodSubCount }} Jadwal Test Food!</span>
                    @endif
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Inventaris & Beban Listrik</div>
                <div class="stat-value" style="color:var(--emerald)">
                    {{ $tenant->barangs->count() }} Alat ({{ number_format($tenant->barangs->sum('listrik'), 0, ',', '.') }} W)
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Tagihan / Invoice</div>
                <div class="stat-value">{{ isset($invoices) ? $invoices->count() : 0 }} Invoice</div>
            </div>
        </div>

        <!-- NAVIGATION TABS -->
        <div class="nav-tabs">
            <button type="button" class="nav-tab-btn active" onclick="switchMainSection('info-menu', this)">
                🍽️ Info Menu Tenant ({{ $tenant->menus->count() }})
            </button>
            <button type="button" class="nav-tab-btn" id="tabBtnPengajuan" onclick="switchMainSection('pengajuan-admin', this)">
                📝 Tambah / Ganti / Hapus Menu (Perlu ACC Admin)
            </button>
            <button type="button" class="nav-tab-btn" onclick="switchMainSection('riwayat-pengajuan', this)">
                📊 Status Pengajuan Admin
                @if($pendingSubCount > 0)
                    <span style="background:#f59e0b;color:#000;padding:1px 7px;border-radius:999px;font-size:0.7rem;font-weight:800">{{ $pendingSubCount }}</span>
                @endif
            </button>
            <button type="button" class="nav-tab-btn" onclick="switchMainSection('tagihan-inventaris', this)">
                🧾 Tagihan & Inventaris
            </button>
        </div>

        <!-- ========================================================================= -->
        <!-- SECTION 1: INFO MENU TENANT (EDIT FOTO & HARGA LANGSUNG TANPA ACC ADMIN) -->
        <!-- ========================================================================= -->
        <section id="section-info-menu" class="main-section">
            <div class="card-panel">
                <div class="card-header">
                    <div>
                        <h3>
                            🍽️ Info Menu Tenant Aktif
                            <span class="badge badge-instant">⚡ Edit Foto & Harga Langsung Aktif</span>
                        </h3>
                        <p style="font-size:0.8rem;color:var(--text-muted);margin-top:4px">
                            Anda dapat mengubah <strong>Foto Menu</strong> dan <strong>Harga Menu / Varian</strong> secara langsung tanpa menunggu ACC Admin. Untuk <strong>Tambah, Ganti, atau Hapus Menu</strong>, gunakan tombol pengajuan ke Admin.
                        </p>
                    </div>
                    <button type="button" class="btn-action btn-primary" onclick="openMenuRequestForm('tambah_menu')">
                        ➕ Ajukan Tambah Menu Baru
                    </button>
                </div>

                @if($tenant->menus->count() > 0)
                    <div class="menu-grid">
                        @foreach($tenant->menus as $menu)
                            <div class="menu-card">
                                <div class="menu-card-top">
                                    <div class="menu-thumb">
                                        @if($menu->foto_menu_path)
                                            <img src="{{ asset('storage/' . $menu->foto_menu_path) }}" alt="{{ $menu->nama_menu }}">
                                        @else
                                            <span style="font-size:1.6rem">🍲</span>
                                        @endif
                                    </div>
                                    <div style="flex:1;min-width:0">
                                        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px">
                                            <h4 style="font-size:0.98rem;font-weight:700;color:#fff;line-height:1.3">{{ $menu->nama_menu }}</h4>
                                        </div>
                                        <div style="font-size:0.75rem;color:var(--text-muted);margin-top:3px">
                                            {{ $menu->jenis_menu ?: 'Umum' }} • {{ $menu->kategori_menu ?: '-' }}
                                        </div>
                                        <div style="font-family:'Space Grotesk',sans-serif;font-size:1.15rem;font-weight:700;color:var(--gold);margin-top:6px">
                                            Rp {{ number_format($menu->harga_menu ?? 0, 0, ',', '.') }}
                                        </div>

                                        @if($menu->variants && $menu->variants->count() > 0)
                                            <div style="margin-top:8px;display:flex;flex-wrap:wrap;gap:4px">
                                                @foreach($menu->variants as $v)
                                                    <span style="font-size:0.68rem;padding:2px 7px;border-radius:6px;background:rgba(255,255,255,0.06);color:#cbd5e1;border:1px solid rgba(255,255,255,0.08)">
                                                        {{ $v->nama_varian }}: Rp {{ number_format($v->harga ?? 0, 0, ',', '.') }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Quick Action Bar on Each Menu Card -->
                                <div class="menu-card-actions">
                                    <button type="button" class="btn-action btn-emerald" style="flex:1;padding:8px 10px;font-size:0.76rem"
                                        onclick="toggleQuickEdit({{ $menu->id }})">
                                        ⚡ Edit Foto & Harga
                                    </button>
                                    <button type="button" class="btn-action btn-amber" style="padding:8px 10px;font-size:0.75rem"
                                        onclick="openMenuRequestForm('ganti_menu', {{ $menu->id }})" title="Ajukan Ganti Menu ke Admin">
                                        🔄 Ganti
                                    </button>
                                    <button type="button" class="btn-action btn-danger" style="padding:8px 10px;font-size:0.75rem"
                                        onclick="openMenuRequestForm('hapus_menu', {{ $menu->id }})" title="Ajukan Hapus Menu ke Admin">
                                        🗑️ Hapus
                                    </button>
                                </div>

                                <!-- Collapsible Direct Edit Form (Tanpa ACC Admin) -->
                                <div id="quick-edit-{{ $menu->id }}" class="quick-edit-drawer">
                                    <div style="font-size:0.75rem;font-weight:800;color:#34d399;margin-bottom:10px;display:flex;align-items:center;justify-content:space-between">
                                        <span>⚡ EDIT LANGSUNG (TANPA ACC ADMIN)</span>
                                        <button type="button" onclick="toggleQuickEdit({{ $menu->id }})" style="background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:0.8rem">✕ Tutup</button>
                                    </div>
                                    <form action="{{ route('tenant.menu.quick-update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div style="margin-bottom:10px">
                                            <label class="form-label">Harga Dasar Menu (Rp)</label>
                                            <input type="number" name="harga_menu" value="{{ (int) $menu->harga_menu }}" min="0" required class="form-control">
                                        </div>

                                        <div style="margin-bottom:10px">
                                            <label class="form-label">Ganti Foto Menu (Opsional)</label>
                                            <input type="file" name="foto_menu" accept="image/jpeg,image/png,image/webp" class="form-control" style="padding:6px 8px;font-size:0.76rem">
                                        </div>

                                        @if($menu->variants && $menu->variants->count() > 0)
                                            <div style="margin-bottom:12px;padding:10px;border-radius:10px;background:rgba(15,23,42,0.6);border:1px solid rgba(255,255,255,0.08)">
                                                <div style="font-size:0.72rem;font-weight:700;color:#c084fc;margin-bottom:8px;text-transform:uppercase">
                                                    Harga Varian / Ukuran / Topping (Rp)
                                                </div>
                                                @foreach($menu->variants as $v)
                                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px">
                                                        <span style="font-size:0.76rem;color:#cbd5e1;flex:1">{{ $v->nama_varian }} <small style="color:var(--text-muted)">({{ $v->tipe }})</small></span>
                                                        <input type="number" name="variant_prices[{{ $v->id }}]" value="{{ (int) $v->harga }}" min="0"
                                                            class="form-control" style="width:120px;padding:6px 8px;font-size:0.78rem">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        <button type="submit" class="btn-action btn-emerald" style="width:100%">
                                            💾 Simpan Perubahan Harga & Foto
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:40px 20px;color:var(--text-muted)">
                        <div style="font-size:2.4rem;margin-bottom:8px">🍽️</div>
                        <p style="font-size:0.92rem;margin-bottom:14px">Belum ada menu aktif yang terdaftar pada unit tenant Anda.</p>
                        <button type="button" class="btn-action btn-primary" onclick="openMenuRequestForm('tambah_menu')">
                            ➕ Ajukan Tambah Menu Pertama Anda
                        </button>
                    </div>
                @endif
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECTION 2: PENGAJUAN TAMBAH / GANTI / HAPUS MENU (PERLU ACC ADMIN)       -->
        <!-- ========================================================================= -->
        <section id="section-pengajuan-admin" class="main-section" style="display:none">
            <div class="card-panel">
                <div class="card-header">
                    <div>
                        <h3>
                            📝 Form Pengajuan Menu ke Admin
                            <span class="badge badge-moderated">🔒 Wajib Persetujuan Admin</span>
                        </h3>
                        <p style="font-size:0.8rem;color:var(--text-muted);margin-top:4px">
                            Pengajuan <strong>Tambah Menu</strong>, <strong>Ganti Menu</strong>, atau <strong>Hapus Menu</strong> akan langsung masuk ke halaman <strong>Pengajuan Menu Admin</strong> dengan status: <em>Pending</em>, <em>Test Food</em>, <em>Di-ACC</em>, atau <em>Tidak ACC</em>.
                        </p>
                    </div>
                </div>

                <!-- Pilihan Jenis Pengajuan -->
                <div class="action-type-selector">
                    <button type="button" class="action-type-card active" id="card-tambah_menu" onclick="selectActionType('tambah_menu')">
                        <div style="font-weight:800;font-size:0.92rem;color:#34d399;margin-bottom:4px">➕ Tambah Menu Baru</div>
                        <div style="font-size:0.75rem;color:var(--text-muted)">Ajukan penambahan item menu baru beserta foto, harga & varian.</div>
                    </button>
                    <button type="button" class="action-type-card" id="card-ganti_menu" onclick="selectActionType('ganti_menu')">
                        <div style="font-weight:800;font-size:0.92rem;color:#60a5fa;margin-bottom:4px">🔄 Ganti Menu Lama</div>
                        <div style="font-size:0.75rem;color:var(--text-muted)">Ganti nama/item menu yang sudah ada dengan menu baru.</div>
                    </button>
                    <button type="button" class="action-type-card" id="card-hapus_menu" onclick="selectActionType('hapus_menu')">
                        <div style="font-weight:800;font-size:0.92rem;color:#fb7185;margin-bottom:4px">🗑️ Hapus Menu</div>
                        <div style="font-size:0.75rem;color:var(--text-muted)">Ajukan penghapusan menu yang sudah tidak dijual lagi.</div>
                    </button>
                </div>

                <!-- FORM 1 & 2: TAMBAH MENU / GANTI MENU -->
                <form id="formTambahAtauGanti" action="{{ route('tenant.menu.submit-request') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="action_type" id="inputActionType" value="tambah_menu">

                    <!-- Pilihan Menu Lama (Hanya tampil saat Ganti Menu) -->
                    <div id="targetMenuContainer" style="display:none;margin-bottom:18px;padding:16px;border-radius:14px;background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.35)">
                        <label class="form-label" style="color:#93c5fd">🔄 Pilih Menu Lama yang Ingin Diganti *</label>
                        <select name="target_menu_id" id="selectTargetMenuGanti" class="form-control" onchange="prefillFromExistingMenu(this.value)">
                            <option value="">-- Pilih Menu yang Akan Diganti --</option>
                            @foreach($tenant->menus as $m)
                                <option value="{{ $m->id }}"
                                    data-nama="{{ $m->nama_menu }}"
                                    data-harga="{{ (int) $m->harga_menu }}"
                                    data-jenis="{{ $m->jenis_menu }}"
                                    data-kategori="{{ $m->kategori_menu }}">
                                    {{ $m->nama_menu }} — Rp {{ number_format($m->harga_menu ?? 0, 0, ',', '.') }} ({{ $m->jenis_menu }})
                                </option>
                            @endforeach
                        </select>
                        <p style="font-size:0.74rem;color:#93c5fd;margin-top:6px">
                            💡 Saat disetujui (ACC) oleh Admin, menu lama di atas akan otomatis digantikan dengan detail menu baru di bawah ini.
                        </p>
                    </div>

                    <div class="form-grid-2" style="margin-bottom:14px">
                        <div>
                            <label class="form-label" id="labelNamaMenu">Nama Menu Baru *</label>
                            <input type="text" name="nama_menu" id="inputNamaMenu" required placeholder="Contoh: Ayam Geprek Mozzarella" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Harga Dasar Menu (Rp) *</label>
                            <input type="number" name="harga_menu" id="inputHargaMenu" required min="0" placeholder="Contoh: 22000" class="form-control">
                        </div>
                    </div>

                    <div class="form-grid-2" style="margin-bottom:14px">
                        <div>
                            <label class="form-label">Jenis Menu</label>
                            <input type="text" name="jenis_menu" id="inputJenisMenu" list="jenisMenuList" placeholder="Contoh: Makanan Berat / Minuman" class="form-control">
                            <datalist id="jenisMenuList">
                                @if(isset($jenisMenus))
                                    @foreach($jenisMenus as $jm)
                                        <option value="{{ $jm->jenis_menu }}">
                                    @endforeach
                                @endif
                            </datalist>
                        </div>
                        <div>
                            <label class="form-label">Kategori Menu</label>
                            <input type="text" name="kategori_menu" id="inputKategoriMenu" placeholder="Contoh: Ayam / Kopi / Snack" class="form-control">
                        </div>
                    </div>

                    <div class="form-grid-2" style="margin-bottom:16px">
                        <div>
                            <label class="form-label">Foto Menu (JPG/PNG/WEBP, Maks 3MB)</label>
                            <input type="file" name="foto_menu" accept="image/jpeg,image/png,image/webp" class="form-control" style="padding:8px">
                        </div>
                        <div>
                            <label class="form-label">Catatan / Alasan Pengajuan untuk Admin</label>
                            <input type="text" name="catatan_tenant" placeholder="Contoh: Menu baru spesial bulan ini, siap untuk Test Food" class="form-control">
                        </div>
                    </div>

                    <!-- Opsional: Varian & Topping -->
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px">
                        <!-- Varian Rasa -->
                        <div style="padding:14px;border-radius:14px;background:rgba(15,23,42,0.55);border:1px solid rgba(255,255,255,0.08)">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
                                <span style="font-size:0.78rem;font-weight:700;color:#c084fc">✨ Opsi Varian Rasa (Opsional)</span>
                                <button type="button" onclick="addVariantField()" class="btn-action btn-ghost" style="padding:4px 10px;font-size:0.72rem">+ Tambah Varian</button>
                            </div>
                            <div id="variantsWrapper"></div>
                        </div>

                        <!-- Topping Ekstra -->
                        <div style="padding:14px;border-radius:14px;background:rgba(15,23,42,0.55);border:1px solid rgba(255,255,255,0.08)">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
                                <span style="font-size:0.78rem;font-weight:700;color:#fbbf24">🧀 Opsi Topping / Add-on (Opsional)</span>
                                <button type="button" onclick="addToppingField()" class="btn-action btn-ghost" style="padding:4px 10px;font-size:0.72rem">+ Tambah Topping</button>
                            </div>
                            <div id="toppingsWrapper"></div>
                        </div>
                    </div>

                    <button type="submit" id="btnSubmitTambahGanti" class="btn-action btn-primary" style="width:100%;padding:13px;font-size:0.9rem">
                        🚀 Kirim Pengajuan Menu ke Admin
                    </button>
                </form>

                <!-- FORM 3: HAPUS MENU -->
                <form id="formHapusMenu" action="{{ route('tenant.menu.submit-request') }}" method="POST" style="display:none">
                    @csrf
                    <input type="hidden" name="action_type" value="hapus_menu">

                    <div style="padding:18px;border-radius:14px;background:rgba(244,63,94,0.08);border:1px solid rgba(244,63,94,0.3);margin-bottom:16px">
                        <div style="margin-bottom:14px">
                            <label class="form-label" style="color:#fda4af">🗑️ Pilih Menu yang Ingin Diajukan Hapus *</label>
                            <select name="target_menu_id" id="selectTargetMenuHapus" required class="form-control">
                                <option value="">-- Pilih Menu yang Akan Dihapus --</option>
                                @foreach($tenant->menus as $m)
                                    <option value="{{ $m->id }}">
                                        {{ $m->nama_menu }} — Rp {{ number_format($m->harga_menu ?? 0, 0, ',', '.') }} ({{ $m->jenis_menu }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-label" style="color:#fda4af">Alasan Penghapusan Menu (Wajib Diisi) *</label>
                            <textarea name="catatan_tenant" rows="3" required placeholder="Contoh: Bahan baku sudah tidak diproduksi / menu kurang diminati pelanggan." class="form-control"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn-action btn-danger" style="width:100%;padding:13px;font-size:0.9rem;background:#e11d48;color:#fff">
                        🗑️ Kirim Pengajuan Hapus Menu ke Admin
                    </button>
                </form>
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECTION 3: STATUS & RIWAYAT PENGAJUAN MENU (SINKRON DENGAN ADMIN)        -->
        <!-- ========================================================================= -->
        <section id="section-riwayat-pengajuan" class="main-section" style="display:none">
            <div class="card-panel">
                <div class="card-header">
                    <div>
                        <h3>📊 Status & Riwayat Pengajuan Menu ke Admin</h3>
                        <p style="font-size:0.8rem;color:var(--text-muted);margin-top:4px">
                            Pantau status pengajuan menu Anda secara real-time: <strong>Pending</strong>, <strong>Test Food</strong>, <strong>Di-ACC</strong>, atau <strong>Tidak ACC</strong> beserta catatan dari Admin.
                        </p>
                    </div>
                    <button type="button" class="btn-action btn-primary" onclick="openMenuRequestForm('tambah_menu')">
                        ➕ Buat Pengajuan Baru
                    </button>
                </div>

                @if(isset($submissions) && $submissions->count() > 0)
                    @foreach($submissions as $sub)
                        @php
                            $items = is_array($sub->payload_json) ? $sub->payload_json : [];
                            $firstItem = $items[0] ?? [];
                            $actType = $firstItem['action_type'] ?? 'full_sync';
                        @endphp
                        <div class="submission-item">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:10px">
                                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                                    <span style="font-family:monospace;font-size:0.78rem;color:var(--text-muted)">#SUB-{{ $sub->id }}</span>
                                    @if($actType === 'tambah_menu')
                                        <span class="badge" style="background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.3)">➕ Tambah Menu</span>
                                    @elseif($actType === 'ganti_menu')
                                        <span class="badge" style="background:rgba(59,130,246,0.15);color:#60a5fa;border:1px solid rgba(59,130,246,0.3)">🔄 Ganti Menu</span>
                                    @elseif($actType === 'hapus_menu')
                                        <span class="badge" style="background:rgba(244,63,94,0.15);color:#fb7185;border:1px solid rgba(244,63,94,0.3)">🗑️ Hapus Menu</span>
                                    @else
                                        <span class="badge" style="background:rgba(148,163,184,0.15);color:#cbd5e1">📦 Paket Menu ({{ count($items) }} item)</span>
                                    @endif

                                    <span style="font-size:0.76rem;color:var(--text-muted)">
                                        • Diajukan {{ $sub->created_at->diffForHumans() }} ({{ $sub->created_at->format('d M Y, H:i') }})
                                    </span>
                                </div>

                                <!-- Status Badge dari Admin -->
                                <div>
                                    @if($sub->status === 'pending')
                                        <span class="badge badge-pending">⏳ PENDING (Menunggu Admin)</span>
                                    @elseif($sub->status === 'test_food')
                                        <span class="badge badge-testfood">🍽️ TEST FOOD (Uji Coba Menu dengan Admin)</span>
                                    @elseif($sub->status === 'approved')
                                        <span class="badge badge-approved">✅ DI-ACC (Sudah Aktif)</span>
                                    @else
                                        <span class="badge badge-rejected">❌ TIDAK ACC (Ditolak)</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Detail Item yang Diajukan -->
                            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:10px;margin-bottom:10px">
                                @foreach($items as $it)
                                    <div style="display:flex;align-items:center;gap:10px;padding:10px;border-radius:10px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06)">
                                        @if(!empty($it['foto_path']))
                                            <img src="{{ asset('storage/' . $it['foto_path']) }}" alt="" style="width:46px;height:46px;border-radius:8px;object-fit:cover">
                                        @endif
                                        <div style="min-width:0">
                                            @if(($it['action_type'] ?? '') === 'ganti_menu' && !empty($it['old_nama_menu']))
                                                <div style="font-size:0.7rem;color:#93c5fd">Ganti dari: <s style="color:#64748b">{{ $it['old_nama_menu'] }}</s></div>
                                            @endif
                                            <div style="font-weight:700;font-size:0.86rem;color:#fff">{{ $it['nama_menu'] ?? '-' }}</div>
                                            <div style="font-size:0.76rem;color:var(--gold);font-weight:700">
                                                Rp {{ number_format($it['harga_menu'] ?? 0, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if($sub->catatan_tenant)
                                <div style="font-size:0.78rem;color:#cbd5e1;margin-top:6px">
                                    <strong style="color:var(--text-muted)">Catatan Anda:</strong> {{ $sub->catatan_tenant }}
                                </div>
                            @endif

                            @if($sub->catatan_admin || $sub->status === 'test_food')
                                <div style="margin-top:10px;padding:10px 14px;border-radius:10px;background:{{ $sub->status === 'test_food' ? 'rgba(168,85,247,0.14)' : 'rgba(255,255,255,0.05)' }};border-left:3px solid {{ $sub->status === 'test_food' ? '#c084fc' : ($sub->status === 'approved' ? '#10b981' : '#f43f5e') }}">
                                    <div style="font-size:0.72rem;font-weight:800;text-transform:uppercase;color:{{ $sub->status === 'test_food' ? '#d8b4fe' : '#e2e8f0' }};margin-bottom:2px">
                                        💬 Respon / Instruksi Admin Food Court:
                                    </div>
                                    <div style="font-size:0.82rem;color:#fff">
                                        {{ $sub->catatan_admin ?: ($sub->status === 'test_food' ? 'Silakan siapkan sampel menu untuk sesi Test Food bersama Admin.' : '-') }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p style="text-align:center;padding:30px 0;color:var(--text-muted);font-size:0.88rem">
                        Belum ada riwayat pengajuan tambah/ganti/hapus menu ke Admin.
                    </p>
                @endif
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECTION 4: TAGIHAN, PEMBAYARAN & INVENTARIS                              -->
        <!-- ========================================================================= -->
        <section id="section-tagihan-inventaris" class="main-section" style="display:none">
            <div class="form-grid-2">
                <div class="card-panel">
                    <div class="card-header">
                        <h3>🧾 Tagihan / Invoice Terbaru</h3>
                    </div>
                    @if(isset($invoices) && $invoices->count() > 0)
                        @foreach($invoices as $inv)
                            <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border-radius:12px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);margin-bottom:10px">
                                <div>
                                    <div style="font-weight:700;color:#fff;font-size:0.86rem">{{ $inv->kode_invoice ?? ('INV-' . $inv->id) }}</div>
                                    <div style="font-size:0.75rem;color:var(--text-muted)">
                                        Rp {{ number_format($inv->jumlah_tagihan ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>
                                <span class="badge {{ strtolower($inv->status ?? '') === 'lunas' ? 'badge-approved' : 'badge-pending' }}">
                                    {{ ucfirst($inv->status ?? 'Pending') }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <p style="color:var(--text-muted);font-size:0.85rem;text-align:center;padding:20px 0">
                            Belum ada riwayat tagihan.
                        </p>
                    @endif
                </div>

                <div class="card-panel">
                    <div class="card-header">
                        <h3>🔌 Inventaris & Peralatan Listrik ({{ $tenant->barangs->count() }})</h3>
                    </div>
                    @forelse($tenant->barangs as $brg)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border-radius:12px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);margin-bottom:10px">
                            <div>
                                <div style="font-weight:600;color:#fff;font-size:0.86rem">{{ $brg->nama_barang }}</div>
                                <div style="font-size:0.74rem;color:var(--text-muted)">Jumlah: {{ $brg->jumlah_barang }} unit</div>
                            </div>
                            <div style="font-size:0.8rem;font-weight:700;color:var(--emerald)">
                                {{ $brg->listrik ?? 0 }} Watt
                            </div>
                        </div>
                    @empty
                        <p style="color:var(--text-muted);font-size:0.85rem;text-align:center;padding:20px 0">
                            Belum ada data inventaris barang.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

    </main>

    <script>
        function switchMainSection(sectionKey, btnEl) {
            document.querySelectorAll('.main-section').forEach(el => {
                el.style.display = 'none';
            });
            document.querySelectorAll('.nav-tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            const target = document.getElementById('section-' + sectionKey);
            if (target) target.style.display = 'block';
            if (btnEl) btnEl.classList.add('active');
        }

        function toggleQuickEdit(menuId) {
            const drawer = document.getElementById('quick-edit-' + menuId);
            if (drawer) {
                drawer.classList.toggle('open');
            }
        }

        function selectActionType(type) {
            ['tambah_menu', 'ganti_menu', 'hapus_menu'].forEach(t => {
                const c = document.getElementById('card-' + t);
                if (c) c.classList.toggle('active', t === type);
            });

            const formTG = document.getElementById('formTambahAtauGanti');
            const formHapus = document.getElementById('formHapusMenu');
            const targetContainer = document.getElementById('targetMenuContainer');
            const selectGanti = document.getElementById('selectTargetMenuGanti');
            const inputAction = document.getElementById('inputActionType');
            const labelNama = document.getElementById('labelNamaMenu');
            const btnSubmit = document.getElementById('btnSubmitTambahGanti');

            if (type === 'hapus_menu') {
                formTG.style.display = 'none';
                formHapus.style.display = 'block';
            } else {
                formTG.style.display = 'block';
                formHapus.style.display = 'none';
                inputAction.value = type;

                if (type === 'ganti_menu') {
                    targetContainer.style.display = 'block';
                    selectGanti.setAttribute('required', 'required');
                    labelNama.textContent = 'Nama Menu Pengganti (Menu Baru) *';
                    btnSubmit.textContent = '🔄 Kirim Pengajuan Ganti Menu ke Admin';
                } else {
                    targetContainer.style.display = 'none';
                    selectGanti.removeAttribute('required');
                    labelNama.textContent = 'Nama Menu Baru *';
                    btnSubmit.textContent = '➕ Kirim Pengajuan Tambah Menu ke Admin';
                }
            }
        }

        function openMenuRequestForm(actionType, menuId = null) {
            const tabBtn = document.getElementById('tabBtnPengajuan');
            switchMainSection('pengajuan-admin', tabBtn);
            selectActionType(actionType);

            if (menuId) {
                if (actionType === 'ganti_menu') {
                    const sel = document.getElementById('selectTargetMenuGanti');
                    if (sel) {
                        sel.value = String(menuId);
                        prefillFromExistingMenu(menuId);
                    }
                } else if (actionType === 'hapus_menu') {
                    const selHapus = document.getElementById('selectTargetMenuHapus');
                    if (selHapus) selHapus.value = String(menuId);
                }
            }
            window.scrollTo({ top: 180, behavior: 'smooth' });
        }

        function prefillFromExistingMenu(menuId) {
            const sel = document.getElementById('selectTargetMenuGanti');
            if (!sel) return;
            const opt = sel.options[sel.selectedIndex];
            if (!opt || !opt.value) return;

            document.getElementById('inputNamaMenu').value = opt.dataset.nama || '';
            document.getElementById('inputHargaMenu').value = opt.dataset.harga || '';
            document.getElementById('inputJenisMenu').value = opt.dataset.jenis || '';
            document.getElementById('inputKategoriMenu').value = opt.dataset.kategori || '';
        }

        let variantCounter = 0;
        function addVariantField() {
            const wrapper = document.getElementById('variantsWrapper');
            const idx = variantCounter++;
            const row = document.createElement('div');
            row.style.cssText = 'display:grid;grid-template-columns:1fr 110px auto;gap:8px;margin-bottom:8px;align-items:center';
            row.innerHTML = `
                <input type="text" name="varian_nama[${idx}]" placeholder="Nama Varian (cth: Pedas)" class="form-control" style="padding:7px 10px;font-size:0.78rem">
                <input type="number" name="varian_harga[${idx}]" placeholder="Harga (Rp)" min="0" value="0" class="form-control" style="padding:7px 10px;font-size:0.78rem">
                <button type="button" onclick="this.parentElement.remove()" class="btn-action btn-danger" style="padding:6px 9px;font-size:0.74rem">✕</button>
            `;
            wrapper.appendChild(row);
        }

        let toppingCounter = 0;
        function addToppingField() {
            const wrapper = document.getElementById('toppingsWrapper');
            const idx = toppingCounter++;
            const row = document.createElement('div');
            row.style.cssText = 'display:grid;grid-template-columns:1fr 110px auto;gap:8px;margin-bottom:8px;align-items:center';
            row.innerHTML = `
                <input type="text" name="topping_nama[${idx}]" placeholder="Nama Topping (cth: Keju)" class="form-control" style="padding:7px 10px;font-size:0.78rem">
                <input type="number" name="topping_harga[${idx}]" placeholder="+Harga (Rp)" min="0" value="0" class="form-control" style="padding:7px 10px;font-size:0.78rem">
                <button type="button" onclick="this.parentElement.remove()" class="btn-action btn-danger" style="padding:6px 9px;font-size:0.74rem">✕</button>
            `;
            wrapper.appendChild(row);
        }
    </script>
</body>
</html>
