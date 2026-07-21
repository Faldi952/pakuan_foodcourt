@extends('layouts.app')
@section('title', $barang->nama_barang . ' — Lelang Aset')

@section('content')
    {{-- Alpine.js untuk fitur Lihat Foto --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════
           DESIGN SYSTEM — AUCTION DETAIL
           ═══════════════════════════════════════════ */
        :root {
            --bg: #F8F6F1;
            --bg-warm: #F2EDE4;
            --surface: #FFFFFF;
            --ink: #1B1918;
            --ink-soft: #44403C;
            --muted: #A8A29E;
            --accent: #C8963E;
            --accent-dark: #A67B2E;
            --accent-light: #E8D5AD;
            --accent-pale: #FDF8EE;
            --border: #E7E5E4;
            --border-light: #F0EEEC;
            --success-bg: #F0FDF4;
            --success-text: #166534;
            --success-border: #BBF7D0;
            --danger-bg: #FEF2F2;
            --danger-text: #991B1B;
            --danger-border: #FECACA;
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-full: 100px;
            --font-serif: 'Playfair Display', 'Georgia', serif;
            --font-sans: 'Inter', system-ui, sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        /* ── BASE ──────────────────────────────── */
        .sd-page {
            min-height: 100vh;
            background: var(--bg);
            font-family: var(--font-sans);
            color: var(--ink);
            padding: 40px 24px 100px;
        }

        .sd-container {
            max-width: 1140px;
            margin: 0 auto;
        }

        /* ── TOP NAV ───────────────────────────── */
        .sd-topnav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            animation: sdFadeIn 0.5s ease-out;
        }

        .sd-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--ink-soft);
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 10px 18px;
            border-radius: var(--radius-full);
            border: 1.5px solid var(--border);
            background: var(--surface);
            transition: all 0.3s ease;
        }

        .sd-back:hover {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
            transform: translateX(-4px);
        }

        .sd-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .sd-breadcrumb .sep {
            color: var(--border);
            font-size: 14px;
        }

        .sd-breadcrumb .current {
            color: var(--accent);
            font-weight: 700;
        }

        /* ── FLASH MESSAGES ────────────────────── */
        .sd-flash {
            max-width: 600px;
            margin: -16px auto 32px;
            padding: 16px 20px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: sdFadeIn 0.4s ease-out;
        }

        .sd-flash.success {
            background: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
        }

        .sd-flash.error {
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid var(--danger-border);
        }

        /* ── MAIN GRID ─────────────────────────── */
        .sd-grid {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 40px;
            align-items: start;
            animation: sdFadeIn 0.6s ease-out 0.1s both;
        }

        @media (max-width: 960px) {
            .sd-grid {
                grid-template-columns: 1fr;
            }

            .sd-sticky {
                position: static !important;
            }
        }

        @keyframes sdFadeIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── LEFT COLUMN ───────────────────────── */
        .sd-left {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        /* ── IMAGE BLOCK ───────────────────────── */
        .sd-image {
            position: relative;
            border-radius: var(--radius-lg);
            overflow: hidden;
            background: var(--ink);
            aspect-ratio: 4 / 3;
            box-shadow: 0 24px 64px rgba(27, 25, 24, 0.15);
            cursor: zoom-in;
        }

        .sd-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .sd-image:hover img {
            transform: scale(1.05);
        }

        .sd-image-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(200, 150, 62, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: var(--ink);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 7px 14px;
            border-radius: var(--radius-full);
            z-index: 5;
        }

        .sd-image-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ink);
            animation: pulseDot 2s infinite;
        }

        @keyframes pulseDot {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.8);
                opacity: 0;
            }
        }

        .sd-image-zoom {
            position: absolute;
            inset: 0;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.4s ease;
        }

        .sd-image:hover .sd-image-zoom {
            background: rgba(0, 0, 0, 0.2);
            opacity: 1;
        }

        .sd-image-zoom-icon {
            width: 52px;
            height: 52px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ink);
            transform: translateY(16px);
            transition: all 0.4s ease;
        }

        .sd-image:hover .sd-image-zoom-icon {
            transform: translateY(0);
        }

        /* ── PRODUCT CARD ──────────────────────── */
        .sd-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 32px;
        }

        .sd-product-header {
            padding-bottom: 24px;
            margin-bottom: 24px;
            border-bottom: 1px solid var(--border-light);
        }

        .sd-product-name {
            font-family: var(--font-serif);
            font-size: 30px;
            font-weight: 600;
            line-height: 1.25;
            color: var(--ink);
        }

        .sd-section-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 10px;
            display: block;
        }

        .sd-spec-block {
            background: var(--bg);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-sm);
            padding: 18px 20px;
            font-size: 14px;
            line-height: 1.8;
            color: var(--ink-soft);
            margin-bottom: 24px;
        }

        .sd-stat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .sd-stat-item {
            background: var(--bg);
            border: 1px solid var(--border-light);
            border-radius: 14px;
            padding: 18px 20px;
        }

        .sd-stat-item.highlight {
            background: var(--accent-pale);
            border-color: var(--accent-light);
        }

        .sd-stat-item-label {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .sd-stat-item-value {
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
        }

        /* ── BID HISTORY ───────────────────────── */
        .sd-card-title {
            font-family: var(--font-serif);
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sd-card-title .count-badge {
            font-family: var(--font-sans);
            font-size: 11px;
            font-weight: 700;
            background: var(--accent-pale);
            color: var(--accent-dark);
            padding: 3px 10px;
            border-radius: var(--radius-full);
        }

        .sd-bid-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: var(--bg);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-sm);
            margin-bottom: 8px;
            transition: all 0.2s ease;
        }

        .sd-bid-row:hover {
            border-color: var(--accent-light);
            background: var(--accent-pale);
        }

        .sd-bid-row.top {
            background: var(--accent-pale);
            border-color: var(--accent-light);
            box-shadow: 0 2px 12px rgba(200, 150, 62, 0.1);
        }

        .sd-bid-rank {
            font-weight: 700;
            color: var(--accent);
            min-width: 28px;
            font-size: 14px;
        }

        .sd-bid-info {
            flex: 1;
        }

        .sd-bid-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--ink);
        }

        .sd-bid-time {
            font-size: 11px;
            color: var(--muted);
            margin-top: 2px;
        }

        .sd-bid-amount {
            font-weight: 700;
            color: var(--ink);
            font-size: 14px;
        }

        .sd-bid-empty {
            text-align: center;
            padding: 32px;
            color: var(--muted);
            font-size: 14px;
        }

        /* ── RIGHT COLUMN — BID FORM ───────────── */
        .sd-sticky {
            position: sticky;
            top: 100px;
        }

        .sd-form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: 0 16px 48px rgba(27, 25, 24, 0.08);
        }

        .sd-form-hero {
            background: var(--ink);
            padding: 36px 32px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .sd-form-hero::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(200, 150, 62, 0.08);
        }

        .sd-form-hero::after {
            content: '';
            position: absolute;
            bottom: -40px;
            left: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(200, 150, 62, 0.06);
        }

        .sd-form-hero-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 8px;
            position: relative;
        }

        .sd-form-hero-price {
            font-family: var(--font-serif);
            font-size: 40px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--accent-light), var(--accent), #E8C46A);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }

        .sd-form-body {
            padding: 32px;
        }

        .sd-form-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px;
            display: block;
        }

        .sd-form-input {
            width: 100%;
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 14px 16px;
            font-family: var(--font-sans);
            font-size: 14px;
            color: var(--ink);
            outline: none;
            margin-bottom: 18px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .sd-form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200, 150, 62, 0.1);
        }

        .sd-form-input.price-input {
            font-size: 22px;
            font-weight: 700;
            color: var(--accent-dark);
            padding: 16px;
        }

        .sd-form-hint {
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
            margin-top: -12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .sd-form-submit {
            width: 100%;
            background: var(--ink);
            color: #fff;
            border: none;
            border-radius: 14px;
            padding: 18px;
            font-family: var(--font-sans);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .sd-form-submit:hover {
            background: var(--accent);
            color: var(--ink);
            box-shadow: 0 8px 24px rgba(200, 150, 62, 0.3);
            transform: translateY(-2px);
        }

        .sd-form-submit:active {
            transform: translateY(0);
        }

        /* ── FULLSCREEN MODAL ──────────────────── */
        .sd-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(27, 25, 24, 0.96);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .sd-modal img {
            max-width: 100%;
            max-height: 90vh;
            border-radius: var(--radius-md);
            box-shadow: 0 0 80px rgba(0, 0, 0, 0.4);
        }

        .sd-modal-close {
            position: absolute;
            top: 28px;
            right: 28px;
            background: var(--surface);
            border: none;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ink);
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }

        .sd-modal-close:hover {
            transform: rotate(90deg) scale(1.1);
        }

        /* ── RESPONSIVE ────────────────────────── */
        @media (max-width: 640px) {
            .sd-page {
                padding: 24px 16px 80px;
            }

            .sd-topnav {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }

            .sd-card {
                padding: 24px;
            }

            .sd-form-body {
                padding: 24px;
            }

            .sd-form-hero {
                padding: 28px 24px;
            }

            .sd-form-hero-price {
                font-size: 32px;
            }

            .sd-stat-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="sd-page" x-data="{ photoOpen: false }">
        <div class="sd-container">

            {{-- ═══ TOP NAVIGATION ═══ --}}
            <div class="sd-topnav">
                <a href="{{ route('public.lelang.index') }}" class="sd-back">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <path d="M19 12H5M12 19l-7-7 7-7" />
                    </svg>
                    Kembali
                </a>
                <div class="sd-breadcrumb">
                    <span>Lelang</span>
                    <span class="sep">/</span>
                    <span class="current">{{ $barang->nama_barang }}</span>
                </div>
            </div>

            {{-- ═══ FLASH MESSAGES ═══ --}}
            @if (session('success'))
                <div class="sd-flash success">✓ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="sd-flash error">✕ {{ session('error') }}</div>
            @endif

            {{-- ═══ MAIN GRID ═══ --}}
            <div class="sd-grid">

                {{-- ─── LEFT COLUMN ─── --}}
                <div class="sd-left">

                    {{-- Image Block --}}
                    <div class="sd-image" @click="photoOpen = true">
                        <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}">
                        <div class="sd-image-badge">Sedang Aktif</div>
                        <div class="sd-image-zoom">
                            <div class="sd-image-zoom-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                    <line x1="11" y1="8" x2="11" y2="14" />
                                    <line x1="8" y1="11" x2="14" y2="11" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Product Info --}}
                    <div class="sd-card">
                        <div class="sd-product-header">
                            <h1 class="sd-product-name">{{ $barang->nama_barang }}</h1>
                        </div>

                        <span class="sd-section-label">Deskripsi Aset</span>
                        <div class="sd-spec-block">
                            {!! nl2br(e($barang->spesifikasi)) !!}
                        </div>

                        <div class="sd-stat-grid">
                            <div class="sd-stat-item">
                                <div class="sd-stat-item-label">Harga Awal</div>
                                <div class="sd-stat-item-value">Rp {{ number_format($barang->harga_second, 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="sd-stat-item highlight">
                                <div class="sd-stat-item-label">Kondisi</div>
                                <div class="sd-stat-item-value">{{ $barang->kelayakan }}% Baik</div>
                            </div>
                        </div>
                    </div>

                    {{-- Bid History --}}
                    <div class="sd-card">
                        <h3 class="sd-card-title">
                            Riwayat Penawaran
                            <span class="count-badge">{{ $barang->tawarans->count() }}</span>
                        </h3>
                        <div class="sd-bids-list">
                            @forelse($barang->tawarans as $index => $t)
                                <div class="sd-bid-row {{ $index === 0 ? 'top' : '' }}">
                                    <div class="sd-bid-rank">#{{ $index + 1 }}</div>
                                    <div class="sd-bid-info">
                                        <div class="sd-bid-name">{{ $t->nama_penawar }}</div>
                                        <div class="sd-bid-time">{{ $t->created_at->diffForHumans() }}</div>
                                    </div>
                                    <div class="sd-bid-amount">Rp {{ number_format($t->nominal_tawaran, 0, ',', '.') }}
                                    </div>
                                </div>
                            @empty
                                <div class="sd-bid-empty">Belum ada penawaran untuk aset ini.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- ─── RIGHT COLUMN — BID FORM ─── --}}
                <div class="sd-sticky">
                    <div class="sd-form-card">
                        <div class="sd-form-hero">
                            <div class="sd-form-hero-label">Tawaran Tertinggi</div>
                            <div class="sd-form-hero-price">Rp {{ number_format($hargaSekarang, 0, ',', '.') }}</div>
                        </div>
                        <div class="sd-form-body">
                            <form action="{{ route('public.lelang.bid', $barang->id) }}" method="POST">
                                @csrf

                                <label class="sd-form-label">Nama Lengkap</label>
                                <input type="text" name="nama_penawar" required class="sd-form-input"
                                    placeholder="Masukkan nama Anda" value="{{ old('nama_penawar') }}">

                                <label class="sd-form-label">Nomor WhatsApp</label>
                                <input type="text" name="whatsapp" required class="sd-form-input"
                                    placeholder="08xxxxxxxxxx" value="{{ old('whatsapp') }}">

                                <label class="sd-form-label">Nominal Tawaran (Rp)</label>
                                <input type="number" name="nominal_tawaran" required class="sd-form-input price-input"
                                    min="{{ $hargaSekarang + 1000 }}" step="1000" value="{{ $hargaSekarang + 1000 }}">
                                <p class="sd-form-hint">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 16v-4M12 8h.01" />
                                    </svg>
                                    Kenaikan minimal adalah Rp 1.000
                                </p>

                                <button type="submit" class="sd-form-submit">Kirim Penawaran</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══ FULLSCREEN PHOTO MODAL ═══ --}}
        <div x-show="photoOpen" x-transition.opacity.duration.300ms x-cloak class="sd-modal"
            @keydown.escape.window="photoOpen = false">

            <button class="sd-modal-close" @click="photoOpen = false">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>

            <img src="{{ asset('storage/' . $barang->foto) }}" @click.away="photoOpen = false"
                alt="{{ $barang->nama_barang }}">
        </div>
    </div>

@endsection
