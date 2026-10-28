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
            --bg-main: #090b16;
            --bg-surface: #111428;
            --bg-card: #161932;
            --border-main: rgba(108, 71, 255, 0.2);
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
            z-index: 40;
            background: rgba(11, 14, 28, 0.88);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border-main);
            padding: 14px 24px;
        }

        .topbar-inner {
            max-width: 1200px;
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
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 20px 60px;
        }

        .hero-banner {
            background: linear-gradient(135deg, rgba(108, 71, 255, 0.22) 0%, rgba(0, 216, 255, 0.1) 100%);
            border: 1px solid rgba(108, 71, 255, 0.35);
            border-radius: 22px;
            padding: 28px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .kode-badge {
            display: inline-block;
            font-family: monospace;
            font-size: 0.78rem;
            font-weight: 800;
            color: var(--cyan);
            background: rgba(0, 216, 255, 0.12);
            border: 1px solid rgba(0, 216, 255, 0.3);
            padding: 4px 12px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 12px;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #4f46e5);
            color: #fff;
            box-shadow: 0 6px 20px var(--accent-glow);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.24);
            color: #fff;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            border-radius: 18px;
            padding: 20px;
        }

        .stat-label {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .stat-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: #fff;
        }

        .section-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 22px;
        }

        .card-panel {
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            border-radius: 20px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }

        .card-header h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .menu-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            margin-bottom: 10px;
            gap: 12px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-paid { background: rgba(0, 229, 153, 0.14); color: #34d399; border: 1px solid rgba(0, 229, 153, 0.3); }
        .badge-unpaid { background: rgba(251, 191, 36, 0.14); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); }

        @media (max-width: 900px) {
            .section-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand-flex">
                <div class="brand-logo">
                    <img src="{{ asset('images/Logo FC.png') }}" alt="Logo">
                </div>
                <div>
                    <div style="font-weight:800;font-size:0.95rem;color:#fff">Portal Mitra Tenant</div>
                    <div style="font-size:0.75rem;color:var(--text-muted)">Pakuan Food Court</div>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('pengajuan-menu.index') }}" class="btn-action btn-primary">
                    🍽️ Ajukan / Update Menu
                </a>
                <form method="POST" action="{{ route('tenant.logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn-action btn-logout">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="hero-banner">
            <div>
                <span class="kode-badge">UNIT: {{ $tenant->kode_tenant }}</span>
                <h1 style="font-family:'Space Grotesk',sans-serif;font-size:1.75rem;font-weight:700;margin-bottom:4px">
                    {{ $tenant->nama_tenant }}
                </h1>
                <p style="color:var(--text-muted);font-size:0.88rem">
                    Pemilik: <strong style="color:#fff">{{ $tenant->nama_pemilik }}</strong> •
                    Mulai Sewa: <strong style="color:#fff">{{ \Carbon\Carbon::parse($tenant->tanggal_sewa)->translatedFormat('d F Y') }}</strong>
                </p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <a href="{{ url('/tenants/' . $tenant->id) }}" target="_blank" class="btn-action" style="background:rgba(255,255,255,0.07);color:#fff;border:1px solid rgba(255,255,255,0.14)">
                    🌐 Lihat Halaman Publik Stan
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Menu Aktif</div>
                <div class="stat-value" style="color:var(--cyan)">{{ $tenant->menus->count() }} Menu</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Inventaris Barang</div>
                <div class="stat-value" style="color:var(--emerald)">{{ $tenant->barangs->count() }} Item</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Daya Listrik</div>
                <div class="stat-value" style="color:var(--gold)">{{ number_format($tenant->barangs->sum('listrik'), 0, ',', '.') }} W</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Riwayat Invoice</div>
                <div class="stat-value">{{ isset($invoices) ? $invoices->count() : 0 }} Tagihan</div>
            </div>
        </div>

        <div class="section-grid">
            <div>
                <div class="card-panel">
                    <div class="card-header">
                        <h3>🍽️ Daftar Menu Anda ({{ $tenant->menus->count() }})</h3>
                        <a href="{{ route('pengajuan-menu.index') }}" style="font-size:0.8rem;color:var(--cyan);text-decoration:none;font-weight:700">+ Tambah / Edit Menu</a>
                    </div>
                    @forelse($tenant->menus as $menu)
                        <div class="menu-item-row">
                            <div>
                                <div style="font-weight:700;color:#fff;font-size:0.92rem">{{ $menu->nama_menu }}</div>
                                <div style="font-size:0.76rem;color:var(--text-muted);margin-top:2px">
                                    {{ $menu->jenis_menu }} • {{ $menu->kategori_menu }}
                                    @if($menu->variants && $menu->variants->count() > 0)
                                        • <span style="color:#c084fc">{{ $menu->variants->count() }} varian/opsi</span>
                                    @endif
                                </div>
                            </div>
                            <div style="font-weight:800;color:var(--gold);font-size:0.9rem;white-space:nowrap">
                                Rp {{ number_format($menu->harga_menu ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <p style="color:var(--text-muted);font-size:0.86rem;text-align:center;padding:24px 0">
                            Belum ada data menu. Klik tombol <strong>Ajukan / Update Menu</strong> untuk menambahkan.
                        </p>
                    @endforelse
                </div>
            </div>

            <div>
                <div class="card-panel">
                    <div class="card-header">
                        <h3>🧾 Tagihan / Invoice Terbaru</h3>
                    </div>
                    @if(isset($invoices) && $invoices->count() > 0)
                        @foreach($invoices as $inv)
                            <div class="menu-item-row">
                                <div>
                                    <div style="font-weight:700;color:#fff;font-size:0.86rem">{{ $inv->nomor_invoice ?? ('INV-' . $inv->id) }}</div>
                                    <div style="font-size:0.75rem;color:var(--text-muted)">
                                        Rp {{ number_format($inv->jumlah_tagihan ?? $inv->total_tagihan ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>
                                <span class="badge {{ strtolower($inv->status ?? '') === 'lunas' ? 'badge-paid' : 'badge-unpaid' }}">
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
                        <h3>🔌 Inventaris & Peralatan ({{ $tenant->barangs->count() }})</h3>
                    </div>
                    @forelse($tenant->barangs as $brg)
                        <div class="menu-item-row">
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
        </div>
    </main>

</body>
</html>
