@extends('landing.layout')
@section('title', 'Daftar Tenant & Menu - Pakuan Food Court')

@section('content')

@php
    $totalTenants = $tenants->count();
    $openTenantsCount = $tenants->filter(fn($t) => $t->is_open ?? false)->count();
    $totalMenusCount = $tenants->sum(fn($t) => $t->menus ? $t->menus->count() : 0);
@endphp

<style>
    /* ========== CLEAN EDITORIAL DESIGN SYSTEM (DAFTAR TENANT & MENU) ========== */
    .tenants-page-wrapper {
        background: #f8fafc;
        color: #0f172a;
        padding-bottom: 4.5rem;
        min-height: calc(100vh - 80px);
        overflow-x: hidden;
    }

    /* 1. Editorial Header */
    .tenants-hero {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 2.75rem 0 2.25rem;
    }

    .tenants-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 6px 14px;
        border-radius: 999px;
        margin-bottom: 0.9rem;
    }

    .tenants-eyebrow-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
    }

    .tenants-headline {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: clamp(1.85rem, 3.8vw, 2.65rem);
        letter-spacing: -0.025em;
        color: #0f172a;
        line-height: 1.18;
        margin-bottom: 0.65rem;
    }

    .tenants-subheadline {
        color: #475569;
        font-size: 1rem;
        line-height: 1.6;
        max-width: 600px;
        margin-bottom: 0;
    }

    /* Quick Stats Strip */
    .tenants-stat-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: flex-start;
    }

    @media (min-width: 992px) {
        .tenants-stat-strip {
            justify-content: flex-end;
        }
    }

    .t-stat-pill {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .t-stat-num {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1;
    }

    .t-stat-label {
        font-size: 0.76rem;
        font-weight: 600;
        color: #64748b;
        line-height: 1.2;
    }

    /* 2. Search & Filter Toolbar */
    .tenants-Control-bar {
        margin-top: 1.75rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px;
    }

    .t-search-box {
        position: relative;
        display: flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 4px 6px 4px 14px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .t-search-box:focus-within {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.06);
    }

    .t-search-icon {
        color: #64748b;
        font-size: 1rem;
        margin-right: 10px;
        flex-shrink: 0;
    }

    .t-search-input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 0.9rem;
        color: #0f172a;
        padding: 7px 0;
    }

    .t-search-input::placeholder {
        color: #94a3b8;
    }

    .t-search-clear {
        background: transparent;
        border: none;
        color: #94a3b8;
        padding: 4px 8px;
        font-size: 0.9rem;
        cursor: pointer;
        display: none;
    }

    .t-search-clear:hover {
        color: #0f172a;
    }

    .t-search-btn {
        background: #0f172a;
        color: #ffffff;
        border: none;
        border-radius: 9px;
        padding: 8px 16px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s ease;
        flex-shrink: 0;
    }

    .t-search-btn:hover {
        background: #1e293b;
    }

    /* Filter Pills Scroll */
    .t-filter-scroll {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
        -webkit-overflow-scrolling: touch;
        padding-top: 12px;
    }

    .t-filter-scroll::-webkit-scrollbar {
        display: none;
    }

    .t-filter-pill {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .t-filter-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }

    .t-filter-pill.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    .t-filter-pill.pill-open-filter {
        background: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }

    .t-filter-pill.pill-open-filter.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    .open-dot-indicator {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10b981;
        display: inline-block;
    }

    .t-filter-pill.pill-open-filter.active .open-dot-indicator {
        background: #ffffff;
    }

    /* 3. Tenant Directory Grid */
    .tenants-grid-section {
        padding-top: 2rem;
    }

    .tenants-result-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 1.25rem;
    }

    .tenants-result-text {
        font-size: 0.86rem;
        color: #64748b;
        font-weight: 500;
        margin: 0;
    }

    /* Tenant Card */
    .tenant-card-modern {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        text-decoration: none;
        color: inherit;
    }

    .tenant-card-modern:hover {
        border-color: #94a3b8;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.07);
        transform: translateY(-3px);
        color: inherit;
    }

    .tenant-card-modern.is-closed-card .t-card-img-wrap img {
        filter: grayscale(85%);
        opacity: 0.72;
    }

    .tenant-card-modern.is-closed-card:hover .t-card-img-wrap img {
        filter: grayscale(20%);
        opacity: 0.95;
    }

    .t-card-img-wrap {
        position: relative;
        padding-top: 64%;
        background: #0f172a;
        overflow: hidden;
    }

    .t-card-img-wrap img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .tenant-card-modern:hover .t-card-img-wrap img {
        transform: scale(1.04);
    }

    .t-card-placeholder {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        padding: 12px;
        text-align: center;
    }

    .t-card-initials {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 1.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 6px;
    }

    .t-card-placeholder span {
        font-size: 0.72rem;
        color: #94a3b8;
    }

    /* Top Badges on Image */
    .t-status-pill {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 3;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .t-status-open {
        background: #059669;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(5, 150, 105, 0.3);
    }

    .t-status-closed {
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(6px);
        color: #f8fafc;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .t-stand-pill {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 3;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(6px);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.16);
        padding: 4px 9px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    /* Card Body */
    .t-card-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .t-card-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .t-card-tags {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 10px;
    }

    .t-cat-badge {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .t-menu-count-badge {
        background: #eef2ff;
        color: #4338ca;
        border: 1px solid #e0e7ff;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
    }

    .t-sample-menus {
        font-size: 0.78rem;
        color: #64748b;
        line-height: 1.45;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Matched Search Highlight Box */
    .menu-match-display {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        padding: 7px 10px;
        border-radius: 8px;
        margin-bottom: 10px;
        font-size: 0.75rem;
    }

    /* Card Footer */
    .t-card-footer {
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .t-btn-view {
        font-size: 0.8rem;
        font-weight: 700;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .tenant-card-modern:hover .t-btn-view {
        color: #4f46e5;
    }

    .t-btn-wa {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        text-decoration: none;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }

    .t-btn-wa:hover {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    .t-btn-wa.disabled-wa {
        background: #f1f5f9;
        color: #94a3b8;
        border-color: #e2e8f0;
    }

    /* Empty State */
    .t-empty-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 3.5rem 1.5rem;
        text-align: center;
    }

    .t-empty-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 1.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    /* ========== MOBILE RESPONSIVE (2-COLUMN COMPACT GRID) ========== */
    @media (max-width: 767.98px) {
        .tenants-hero {
            padding: 1.5rem 0 1.25rem;
        }
        .tenants-eyebrow {
            font-size: 0.68rem;
            padding: 4px 10px;
            margin-bottom: 0.65rem;
        }
        .tenants-headline {
            font-size: 1.55rem;
            margin-bottom: 0.45rem;
        }
        .tenants-subheadline {
            font-size: 0.88rem;
        }
        .tenants-stat-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            width: 100%;
        }
        .t-stat-pill {
            padding: 8px 10px;
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }
        .t-stat-num {
            font-size: 1.05rem;
        }
        .t-stat-label {
            font-size: 0.68rem;
        }
        .tenants-Control-bar {
            margin-top: 1.15rem;
            padding: 10px;
            border-radius: 14px;
        }
        .t-search-box {
            padding: 3px 5px 3px 10px;
            border-radius: 10px;
        }
        .t-search-input {
            font-size: 0.84rem;
            padding: 6px 0;
        }
        .t-search-btn {
            padding: 6px 12px;
            font-size: 0.78rem;
        }
        .t-filter-scroll {
            padding-top: 10px;
            gap: 6px;
        }
        .t-filter-pill {
            padding: 6px 11px;
            font-size: 0.74rem;
        }
        .tenants-grid-section {
            padding-top: 1.25rem;
        }

        /* Compact 2-Column Tenant Cards on Mobile */
        #tenantGrid {
            --bs-gutter-x: 0.65rem;
            --bs-gutter-y: 0.65rem;
        }
        .tenant-card-modern {
            border-radius: 13px;
        }
        .t-card-img-wrap {
            padding-top: 62%;
        }
        .t-status-pill {
            top: 7px;
            left: 7px;
            padding: 3px 7px;
            font-size: 0.6rem;
        }
        .t-stand-pill {
            top: 7px;
            right: 7px;
            padding: 2px 6px;
            font-size: 0.64rem;
            border-radius: 6px;
        }
        .t-card-body {
            padding: 10px;
        }
        .t-card-title {
            font-size: 0.88rem;
            margin-bottom: 5px;
        }
        .t-card-tags {
            gap: 4px;
            margin-bottom: 6px;
        }
        .t-cat-badge,
        .t-menu-count-badge {
            font-size: 0.64rem;
            padding: 2px 6px;
        }
        .t-sample-menus {
            font-size: 0.7rem;
            margin-bottom: 8px;
            -webkit-line-clamp: 1;
        }
        .t-card-footer {
            padding-top: 8px;
        }
        .t-btn-view {
            font-size: 0.72rem;
        }
        .t-btn-wa {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            font-size: 0.85rem;
        }
    }
</style>

<div class="tenants-page-wrapper">
    {{-- 1. HERO & RINGKASAN DIREKTORI TENANT --}}
    <header class="tenants-hero">
        <div class="container">
            <div class="row align-items-end g-3 g-lg-4">
                <div class="col-lg-7">
                    <div class="tenants-eyebrow">
                        <span class="tenants-eyebrow-dot"></span>
                        <span>Direktori Kuliner Resmi</span>
                    </div>
                    <h1 class="tenants-headline">Daftar Tenant & Menu Pakuan Food Court</h1>
                    <p class="tenants-subheadline">
                        Jelajahi aneka pilihan makanan berat, jajanan ringan, dan minuman segar dari mitra tenant kami. Klik tenant untuk melihat daftar menu lengkap beserta harganya.
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="tenants-stat-strip">
                        <div class="t-stat-pill">
                            <span class="t-stat-num">{{ $totalTenants }}</span>
                            <span class="t-stat-label">Total<br>Tenant</span>
                        </div>
                        <div class="t-stat-pill">
                            <span class="t-stat-num text-success">{{ $openTenantsCount }}</span>
                            <span class="t-stat-label">Sedang<br>Buka</span>
                        </div>
                        <div class="t-stat-pill">
                            <span class="t-stat-num">{{ $totalMenusCount }}</span>
                            <span class="t-stat-label">Pilihan<br>Menu</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Search & Filter Bar --}}
            <div class="tenants-Control-bar">
                <div class="t-search-box">
                    <i class="bi bi-search t-search-icon"></i>
                    <input type="text" class="t-search-input" id="searchInput"
                        placeholder="Cari nama tenant, nomor kios (TK 01), atau nama menu...">
                    <button type="button" class="t-search-clear" id="clearSearchBtn" onclick="clearTenantSearch()" title="Hapus pencarian">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                    <button type="button" class="t-search-btn" id="searchBtn" onclick="window.runTenantFilter()">
                        Cari
                    </button>
                </div>

                <div class="t-filter-scroll">
                    <button type="button" class="t-filter-pill active" onclick="setFilterCategory('all', this)">
                        <i class="bi bi-grid-fill"></i> Semua ({{ $totalTenants }})
                    </button>
                    <button type="button" class="t-filter-pill pill-open-filter" onclick="setFilterCategory('buka', this)">
                        <span class="open-dot-indicator"></span> Sedang Buka ({{ $openTenantsCount }})
                    </button>
                    <button type="button" class="t-filter-pill" onclick="setFilterCategory('makanan berat', this)">
                        <i class="bi bi-egg-fried"></i> Makanan Berat
                    </button>
                    <button type="button" class="t-filter-pill" onclick="setFilterCategory('minuman', this)">
                        <i class="bi bi-cup-straw"></i> Minuman
                    </button>
                    <button type="button" class="t-filter-pill" onclick="setFilterCategory('makanan ringan', this)">
                        <i class="bi bi-cookie"></i> Makanan Ringan / Snack
                    </button>
                </div>
            </div>
        </div>
    </header>

    {{-- 2. TENANT CARDS GRID --}}
    <section class="tenants-grid-section">
        <div class="container">
            <div class="tenants-result-bar">
                <p class="tenants-result-text" id="tenantResultCounter">
                    Menampilkan <strong>{{ $totalTenants }}</strong> tenant aktif
                </p>
                <a href="{{ route('info.sewa') }}#denah-3d-section" class="text-decoration-none small fw-bold text-dark d-inline-flex align-items-center gap-1">
                    <i class="bi bi-box text-primary"></i> Cek Posisi Booth di Denah 3D <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-3 g-md-4" id="tenantGrid">
                @forelse($tenants as $tenant)
                    @php
                        $menuNames = $tenant->menus->pluck('nama_menu');
                        $menuList = $menuNames->implode(', ');
                        $sampleMenus = $menuNames->take(3)->implode(', ');
                        $menuCount = $menuNames->count();

                        $allJenisMenu = $tenant->menus->pluck('jenis_menu')->filter()->unique()->implode(', ');
                        $allKategoriMenu = $tenant->menus->pluck('kategori_menu')->filter()->unique()->implode(', ');
                        $firstMenu = $tenant->menus->first();
                        $firstCategory = 'Kuliner';
                        if ($firstMenu) {
                            if (!empty($firstMenu->jenis_menu) && $firstMenu->jenis_menu !== '-') {
                                $firstCategory = $firstMenu->jenis_menu;
                            } elseif (!empty($firstMenu->kategori_menu) && $firstMenu->kategori_menu !== '-') {
                                $firstCategory = $firstMenu->kategori_menu;
                            }
                        }

                        $rawPhone = $tenant->no_whatsapp ?? '';
                        $phone = $rawPhone;
                        if (substr($rawPhone, 0, 1) == '0') {
                            $phone = '62' . substr($rawPhone, 1);
                        }
                        $isOpen = $tenant->is_open ?? false;
                        $isWaActive = $tenant->is_wa_active ?? true;

                        $words = preg_split('/\s+/', trim($tenant->nama_tenant ?? 'TN'));
                        $initials = count($words) >= 2
                            ? strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1))
                            : strtoupper(mb_substr($tenant->nama_tenant ?? 'TN', 0, 2));
                    @endphp

                    <div class="col-xl-3 col-lg-4 col-md-6 col-6 tenant-item"
                        data-name="{{ strtolower($tenant->nama_tenant) }}"
                        data-code="{{ strtolower($tenant->kode_tenant ?? '') }}"
                        data-menus="{{ strtolower($menuList) }}"
                        data-jenis="{{ strtolower($allJenisMenu) }}"
                        data-category="{{ strtolower($allKategoriMenu) }}"
                        data-phone="{{ $phone }}"
                        data-status="{{ $isOpen ? 'buka' : 'tutup' }}">

                        <a href="{{ route('tenant.show', $tenant->id) }}" class="tenant-card-modern {{ !$isOpen ? 'is-closed-card' : '' }}">
                            <div class="t-card-img-wrap">
                                @if ($tenant->foto_tenant_path)
                                    <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}"
                                        alt="{{ $tenant->nama_tenant }}" loading="lazy" decoding="async"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="t-card-placeholder" style="display: none;">
                                        <div class="t-card-initials">{{ $initials }}</div>
                                        <span>{{ $tenant->nama_tenant }}</span>
                                    </div>
                                @else
                                    <div class="t-card-placeholder">
                                        <div class="t-card-initials">{{ $initials }}</div>
                                        <span>Pakuan Food Court</span>
                                    </div>
                                @endif

                                <span class="t-status-pill {{ $isOpen ? 't-status-open' : 't-status-closed' }}">
                                    <i class="bi {{ $isOpen ? 'bi-check-circle-fill' : 'bi-lock-fill' }}"></i>
                                    {{ $isOpen ? 'Buka' : 'Tutup' }}
                                </span>

                                @if($tenant->kode_tenant)
                                    <span class="t-stand-pill">{{ $tenant->kode_tenant }}</span>
                                @endif
                            </div>

                            <div class="t-card-body">
                                <h2 class="t-card-title" title="{{ $tenant->nama_tenant }}">{{ $tenant->nama_tenant }}</h2>

                                <div class="t-card-tags">
                                    <span class="t-cat-badge">
                                        <i class="bi bi-tag-fill text-secondary"></i>
                                        {{ $firstCategory }}
                                    </span>
                                    <span class="t-menu-count-badge">
                                        {{ $menuCount }} Menu
                                    </span>
                                </div>

                                @if($sampleMenus)
                                    <div class="t-sample-menus">
                                        {{ $sampleMenus }}{{ $menuCount > 3 ? ', dll.' : '' }}
                                    </div>
                                @else
                                    <div class="t-sample-menus text-muted">
                                        Klik untuk melihat profil tenant
                                    </div>
                                @endif

                                <div class="menu-match-display" style="display: none;">
                                    <div class="fw-bold mb-0.5"><i class="bi bi-check2-circle me-1"></i>Menu cocok:</div>
                                    <div class="matched-items fw-semibold"></div>
                                </div>

                                <div class="t-card-footer">
                                    <span class="t-btn-view">
                                        <span>Lihat Menu</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </span>

                                    @if($phone && $isWaActive)
                                        <object class="wa-object">
                                            <a href="https://wa.me/{{ $phone }}?text={{ $isOpen ? 'Halo%20' . urlencode($tenant->nama_tenant) . ',%20saya%20ingin%20memesan%20menu' : 'Halo%20' . urlencode($tenant->nama_tenant) . ',%20apakah%20toko%20sudah%20buka?' }}"
                                                class="t-btn-wa wa-dynamic-link {{ !$isOpen ? 'disabled-wa' : '' }}"
                                                target="_blank"
                                                title="{{ $isOpen ? 'Chat WhatsApp Tenant' : 'Tenant Sedang Tutup' }}">
                                                <i class="bi bi-whatsapp"></i>
                                            </a>
                                        </object>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="t-empty-box">
                            <div class="t-empty-icon"><i class="bi bi-shop"></i></div>
                            <h4 class="fw-bold text-dark mb-1">Belum Ada Tenant Aktif</h4>
                            <p class="text-secondary small mb-0">Saat ini belum ada data tenant yang terdaftar.</p>
                        </div>
                    </div>
                @endforelse

                <div class="col-12" id="noResults" style="display: none;">
                    <div class="t-empty-box">
                        <div class="t-empty-icon"><i class="bi bi-search"></i></div>
                        <h5 class="fw-bold text-dark mb-1">Tenant atau Menu Tidak Ditemukan</h5>
                        <p class="text-secondary small mb-3">
                            Tidak ada hasil yang cocok untuk "<strong id="searchKeyword" class="text-dark"></strong>".
                        </p>
                        <button type="button" class="btn btn-dark btn-sm rounded-3 px-3 py-2 fw-semibold" onclick="resetAllTenantFilters()">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua Tenant
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    let selectedCategoryFilter = 'all';

    function setFilterCategory(cat, btn) {
        selectedCategoryFilter = cat;
        document.querySelectorAll('.t-filter-pill').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        window.runTenantFilter();
    }

    function clearTenantSearch() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.value = '';
            window.runTenantFilter();
            searchInput.focus();
        }
    }

    function resetAllTenantFilters() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.value = '';
        const firstPill = document.querySelector('.t-filter-pill');
        setFilterCategory('all', firstPill);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const clearBtn = document.getElementById('clearSearchBtn');
        const tenantItems = document.querySelectorAll('.tenant-item');
        const noResults = document.getElementById('noResults');
        const searchKeywordSpan = document.getElementById('searchKeyword');
        const resultCounter = document.getElementById('tenantResultCounter');

        window.runTenantFilter = function() {
            const query = (searchInput.value || '').toLowerCase().trim();
            if (clearBtn) {
                clearBtn.style.display = query.length > 0 ? 'inline-block' : 'none';
            }

            let visibleCount = 0;

            tenantItems.forEach(function(item) {
                const tenantName = item.getAttribute('data-name') || '';
                const tenantCode = item.getAttribute('data-code') || '';
                const menuList = item.getAttribute('data-menus') || '';
                const jenis = item.getAttribute('data-jenis') || '';
                const category = item.getAttribute('data-category') || '';
                const status = item.getAttribute('data-status') || '';
                const matchDisplay = item.querySelector('.menu-match-display');
                const matchContent = item.querySelector('.matched-items');

                const isNameMatch = tenantName.includes(query) || tenantCode.includes(query);
                const isMenuMatch = menuList.includes(query);
                const isQueryMatch = (query === '') || isNameMatch || isMenuMatch;

                let isCategoryMatch = false;
                if (selectedCategoryFilter === 'all') {
                    isCategoryMatch = true;
                } else if (selectedCategoryFilter === 'buka') {
                    isCategoryMatch = (status === 'buka');
                } else {
                    isCategoryMatch = jenis.includes(selectedCategoryFilter) ||
                                      category.includes(selectedCategoryFilter) ||
                                      menuList.includes(selectedCategoryFilter);
                }

                if (isQueryMatch && isCategoryMatch) {
                    item.style.display = '';
                    visibleCount++;

                    if (query !== '' && isMenuMatch) {
                        const menusArray = menuList.split(', ');
                        const matchedMenus = menusArray.filter(m => m.includes(query)).slice(0, 2);
                        if (matchedMenus.length > 0 && matchDisplay && matchContent) {
                            const formatted = matchedMenus
                                .map(m => m.replace(/\b\w/g, l => l.toUpperCase()))
                                .join(', ');
                            matchContent.textContent = formatted;
                            matchDisplay.style.display = 'block';
                        }
                    } else if (matchDisplay) {
                        matchDisplay.style.display = 'none';
                    }
                } else {
                    item.style.display = 'none';
                }
            });

            if (resultCounter) {
                resultCounter.innerHTML = `Menampilkan <strong>${visibleCount}</strong> dari {{ $totalTenants }} tenant`;
            }

            if (visibleCount === 0 && tenantItems.length > 0) {
                noResults.style.display = 'block';
                searchKeywordSpan.textContent = query || selectedCategoryFilter;
            } else {
                noResults.style.display = 'none';
            }
        };

        if (searchInput) {
            searchInput.addEventListener('input', window.runTenantFilter);
            searchInput.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') window.runTenantFilter();
            });
        }
    });
</script>

@endsection
