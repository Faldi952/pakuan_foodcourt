@extends('layouts.app')
@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --cream: #FAF8F4;
            --ink: #1A1714;
            --ink-soft: #3D3830;
            --muted: #9B9389;
            --gold: #C9A96E;
            --gold-light: #F0E4CB;
            --gold-pale: #FAF4E8;
            --border: #E8E2D9;
            --white: #FFFFFF;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
        }

        .page-wrapper {
            min-height: 100vh;
            background: var(--cream);
            padding: 64px 24px 96px;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
        }

        /* HERO HEADER */
        .page-hero {
            text-align: center;
            margin-bottom: 72px;
            position: relative;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--gold-pale);
            border: 1px solid var(--gold-light);
            color: #8B6914;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            padding: 6px 18px;
            border-radius: 100px;
            margin-bottom: 24px;
        }

        .hero-eyebrow .pulse {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #C9A96E;
            position: relative;
        }

        .hero-eyebrow .pulse::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            background: rgba(201, 169, 110, 0.3);
            animation: pulse 2s ease infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.6);
                opacity: 0;
            }
        }

        .hero-title {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(36px, 5vw, 60px);
            line-height: 1.1;
            color: var(--ink);
            margin-bottom: 20px;
            letter-spacing: -0.02em;
        }

        .hero-title em {
            font-style: italic;
            color: var(--gold);
        }

        .hero-desc {
            font-size: 15px;
            color: var(--muted);
            max-width: 520px;
            margin: 0 auto;
            line-height: 1.7;
            font-weight: 400;
        }

        /* BARU: FILTER KATEGORI STYLE */
        .category-filters {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 48px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 24px;
            border-radius: 100px;
            background: var(--white);
            border: 1px solid var(--border);
            color: var(--ink-soft);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .filter-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .filter-btn.active {
            background: var(--ink);
            color: var(--white);
            border-color: var(--ink);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* STATS BAR */
        .stats-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            max-width: 540px;
            margin: 36px auto 0;
        }

        .stat-cell {
            flex: 1;
            padding: 14px 20px;
            text-align: center;
            border-right: 1px solid var(--border);
        }

        .stat-cell:last-child {
            border-right: none;
        }

        .stat-cell-label {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--muted);
            display: block;
            margin-bottom: 4px;
        }

        .stat-cell-value {
            font-family: 'DM Serif Display', serif;
            font-size: 20px;
            color: var(--ink);
            line-height: 1;
        }

        .stat-cell-value.gold {
            color: var(--gold);
        }

        /* GRID & CARD */
        .items-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        @media (max-width: 960px) {
            .items-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .items-grid {
                grid-template-columns: 1fr;
            }
        }

        .item-card {
            position: relative;
            cursor: pointer;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            opacity: 0;
            animation: cardFade 0.5s ease forwards;
        }

        @keyframes cardFade {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 24px 56px rgba(26, 23, 20, 0.12);
            border-color: var(--gold-light);
        }

        .card-image {
            height: 220px;
            overflow: hidden;
            position: relative;
            background: #EDE8E0;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .item-card:hover .card-image img {
            transform: scale(1.06);
        }

        .live-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            display: flex;
            align-items: center;
            gap: 6px;
            background: var(--ink);
            color: var(--white);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 100px;
            z-index: 5;
        }

        .card-lot-number {
            position: absolute;
            top: 16px;
            right: 16px;
            background: var(--white);
            border: 1px solid var(--gold-light);
            color: var(--gold);
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-family: 'DM Serif Display', serif;
            font-size: 14px;
            font-weight: 700;
            z-index: 5;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        /* BARU: STYLE LABEL KATEGORI DI CARD */
        .card-category {
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--gold);
            letter-spacing: 0.15em;
            margin-bottom: 8px;
        }

        .card-body {
            padding: 24px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-name {
            font-family: 'DM Serif Display', serif;
            font-size: 20px;
            color: var(--ink);
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .price-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            background: var(--cream);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 16px;
        }

        .price-label {
            font-size: 9px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            display: block;
            margin-bottom: 4px;
        }

        .price-value {
            font-size: 17px;
            font-weight: 800;
            color: var(--ink);
        }

        .card-cta {
            display: block;
            text-align: center;
            padding: 13px;
            background: var(--ink);
            color: var(--white);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 12px;
            transition: 0.2s;
        }

        .card-cta::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 10;
        }

        .item-card:hover .card-cta {
            background: var(--gold);
            color: var(--ink);
        }

        /* PAGINATION */
        .pagination-container {
            margin-top: 60px;
            display: flex;
            justify-content: center;
        }

        .pagination-container .pagination {
            display: flex;
            gap: 10px;
            list-style: none;
            padding: 0;
            align-items: center;
        }

        .pagination-container .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background-color: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--ink-soft);
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .pagination-container .page-item.active .page-link {
            background-color: var(--ink);
            border-color: var(--ink);
            color: var(--white);
        }
    </style>

    <div class="page-wrapper">
        <div class="container">

            <div class="page-hero">
                <div class="hero-eyebrow">
                    <div class="pulse"></div>
                    Sesi Lelang Aktif
                </div>
                <h1 class="hero-title">
                    Penawaran<br><em>Terbuka</em>
                </h1>
                <p class="hero-desc">
                    Pilih unit aset di bawah untuk melihat detail kondisi dan mengajukan penawaran harga secara langsung.
                </p>

                {{-- BARU: BAGIAN FILTER KATEGORI --}}
                <div class="category-filters">
                    <a href="{{ route('public.lelang.index') }}"
                        class="filter-btn {{ !request('category') ? 'active' : '' }}">Semua</a>

                    @php
                        $categories = \App\Models\BarangLelang::where('status', 'lelang')
                            ->distinct()
                            ->pluck('kategori')
                            ->filter();
                    @endphp

                    @foreach ($categories as $cat)
                        <a href="{{ route('public.lelang.index', ['category' => $cat]) }}"
                            class="filter-btn {{ request('category') == $cat ? 'active' : '' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                <div class="stats-bar">
                    <div class="stat-cell">
                        <span class="stat-cell-label">Total Aset</span>
                        <div class="stat-cell-value">{{ $items->total() }}</div>
                    </div>
                    <div class="stat-cell">
                        <span class="stat-cell-label">Total Penawaran</span>
                        <div class="stat-cell-value">{{ $items->sum(fn($i) => $i->tawarans->count()) }}</div>
                    </div>
                    <div class="stat-cell">
                        <span class="stat-cell-label">Status</span>
                        <div class="stat-cell-value gold">Live</div>
                    </div>
                </div>
            </div>

            <div class="items-grid">
                @forelse($items as $item)
                    <div class="item-card">
                        <div class="card-lot-number">
                            {{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}
                        </div>

                        <div class="card-image">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}">
                            @endif
                            <div class="live-badge">
                                <div class="live-dot"></div>
                                Live Auction
                            </div>
                            <div class="condition-tag" style="z-index: 5;">{{ $item->kelayakan }}% Baik</div>
                        </div>

                        <div class="card-body">
                            {{-- BARU: TAMPILAN KATEGORI --}}
                            @if ($item->kategori)
                                <div class="card-category">{{ $item->kategori }}</div>
                            @endif

                            <div class="card-name" title="{{ $item->nama_barang }}">{{ $item->nama_barang }}</div>
                            <div class="price-row">
                                <div class="price-col">
                                    <span class="price-label">Tawaran Tertinggi</span>
                                    <div class="price-value">
                                        Rp
                                        {{ number_format($item->tawarans->max('nominal_tawaran') ?? $item->harga_second, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('public.lelang.show', $item->id) }}" class="card-cta">Lihat & Tawar</a>
                        </div>
                    </div>
                @empty
                    <div class="empty-state" style="grid-column: span 3; text-align: center; padding: 60px 0;">
                        <div class="empty-icon" style="font-size: 3rem; margin-bottom: 1rem;">🔔</div>
                        <div class="empty-title" style="font-family: 'DM Serif Display', serif; font-size: 1.5rem;">Unit
                            Tidak Tersedia</div>
                        <p class="empty-desc">Saat ini tidak ada aset dalam kategori ini. Silakan cek kembali nanti.</p>
                    </div>
                @endforelse
            </div>

            @if ($items->hasPages())
                <div class="pagination-container">
                    {{ $items->links('pagination::bootstrap-4') }}
                </div>
            @endif

        </div>
    </div>
@endsection
