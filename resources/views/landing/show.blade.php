@extends('landing.layout')
@section('title', $tenant->nama_tenant . ' - Menu & Profil Tenant')

@section('content')

@php
    $rawPhone = $tenant->no_whatsapp ?? '';
    $phone = $rawPhone;
    if (substr($rawPhone, 0, 1) == '0') {
        $phone = '62' . substr($rawPhone, 1);
    }
    $isOpen = $tenant->is_open ?? false;
    $isWaActive = $tenant->is_wa_active ?? true;

    $tenantName = trim($tenant->nama_tenant ?? 'Tenant');
    $words = preg_split('/\s+/', $tenantName);
    if (count($words) >= 2) {
        $initials = strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
    } else {
        $initials = strtoupper(mb_substr($tenantName, 0, 2));
    }

    $tenantJenisList = $tenant->menus->pluck('jenis_menu')->filter(function($val) {
        return !empty($val) && $val !== '-';
    })->unique()->values();
@endphp

<style>
    /* ========== CLEAN EDITORIAL DESIGN SYSTEM (DETAIL TENANT & MENU) ========== */
    .tenant-detail-wrapper {
        background: #f8fafc;
        color: #0f172a;
        padding: 1.75rem 0 4.5rem;
        min-height: calc(100vh - 80px);
        overflow-x: hidden;
    }

    /* Top Back Navigation Bar */
    .detail-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 1.25rem;
    }

    .btn-back-directory {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #ffffff;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .btn-back-directory:hover {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    .detail-breadcrumb-trail {
        font-size: 0.82rem;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .detail-breadcrumb-trail a {
        color: #64748b;
        text-decoration: none;
        font-weight: 600;
    }

    .detail-breadcrumb-trail a:hover {
        color: #0f172a;
    }

    /* 1. Tenant Editorial Profile Card */
    .tenant-profile-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.04);
        margin-bottom: 2rem;
    }

    .t-profile-photo-box {
        width: 120px;
        height: 120px;
        border-radius: 16px;
        overflow: hidden;
        background: #0f172a;
        border: 1px solid #e2e8f0;
        position: relative;
        flex-shrink: 0;
        cursor: pointer;
    }

    .t-profile-photo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.25s ease;
    }

    .t-profile-photo-box:hover img {
        transform: scale(1.05);
    }

    .t-profile-zoom-tag {
        position: absolute;
        bottom: 6px;
        right: 6px;
        background: rgba(15, 23, 42, 0.82);
        color: #ffffff;
        border-radius: 6px;
        padding: 2px 6px;
        font-size: 0.65rem;
        font-weight: 700;
        pointer-events: none;
    }

    .t-profile-fallback {
        width: 100%;
        height: 100%;
        background: #0f172a;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 2rem;
    }

    .t-profile-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: clamp(1.45rem, 2.8vw, 2rem);
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        margin: 0;
        line-height: 1.2;
    }

    .t-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .t-status-badge.open {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .t-status-badge.closed {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .t-meta-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 12px 0;
    }

    .t-meta-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        border-radius: 8px;
        padding: 5px 11px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    a.t-meta-item:hover {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    .t-bio-desc {
        color: #475569;
        font-size: 0.9rem;
        line-height: 1.6;
        margin-bottom: 14px;
        max-width: 680px;
    }

    .t-profile-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .btn-profile-wa {
        background: #059669;
        color: #ffffff;
        border: 1px solid #059669;
        border-radius: 10px;
        padding: 9px 18px;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background 0.15s ease;
    }

    .btn-profile-wa:hover {
        background: #047857;
        color: #ffffff;
    }

    .btn-profile-secondary {
        background: #f8fafc;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 9px 16px;
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }

    .btn-profile-secondary:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }

    /* 2. Menu Toolbar (Search + Category Filter) */
    .menu-toolbar-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 16px;
        margin-bottom: 1.5rem;
    }

    .menu-search-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 4px 10px;
    }

    .menu-search-input-wrap:focus-within {
        background: #ffffff;
        border-color: #0f172a;
    }

    .menu-search-input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 0.86rem;
        color: #0f172a;
        padding: 5px 8px;
    }

    .menu-filter-scroll {
        display: flex;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }

    .menu-filter-scroll::-webkit-scrollbar {
        display: none;
    }

    .btn-menu-filter-pill {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #cbd5e1;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .btn-menu-filter-pill:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .btn-menu-filter-pill.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    /* 3. Desktop Menu Cards (High Contrast & Clean) */
    .menu-card-desktop {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        display: flex;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .menu-card-desktop:hover {
        border-color: #94a3b8;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        transform: translateY(-2px);
    }

    .menu-card-desktop.is-disabled {
        opacity: 0.72;
    }

    .m-card-thumb {
        width: 155px;
        min-width: 155px;
        background: #f1f5f9;
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .m-card-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .menu-card-desktop:hover .m-card-thumb img {
        transform: scale(1.05);
    }

    .m-thumb-zoom-hint {
        position: absolute;
        bottom: 8px;
        left: 8px;
        background: rgba(15, 23, 42, 0.8);
        color: #ffffff;
        font-size: 0.68rem;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .m-card-no-img {
        width: 100%;
        height: 100%;
        min-height: 150px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        background: #f8fafc;
        border-right: 1px solid #f1f5f9;
        font-size: 1.75rem;
    }

    .m-card-content {
        padding: 16px 18px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 0;
    }

    .m-card-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.02rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.3;
    }

    .m-type-pill {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .m-desc-text {
        font-size: 0.82rem;
        color: #64748b;
        line-height: 1.5;
        margin: 6px 0 10px;
    }

    .m-card-footer {
        padding-top: 10px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .m-price-tag {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.08rem;
        font-weight: 800;
        color: #047857;
    }

    .btn-order-menu {
        background: #0f172a;
        color: #ffffff !important;
        border: 1px solid #0f172a;
        border-radius: 9px;
        padding: 7px 14px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-order-menu:hover {
        background: #1e293b;
        color: #ffffff !important;
    }

    .btn-order-menu.wa-direct {
        background: #059669;
        border-color: #059669;
    }

    .btn-order-menu.wa-direct:hover {
        background: #047857;
    }

    /* 4. Mobile Menu Accordion Cards */
    .menu-card-mobile-accordion {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        transition: border-color 0.2s ease;
    }

    .mobile-menu-header {
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        user-select: none;
        background: #ffffff;
    }

    .mobile-menu-thumb {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        overflow: hidden;
        flex-shrink: 0;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .mobile-menu-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mobile-menu-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .mobile-menu-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.92rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
    }

    .mobile-menu-sub {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 3px;
    }

    .badge-mobile-type {
        font-size: 0.66rem;
        font-weight: 700;
        color: #334155;
        background: #f1f5f9;
        padding: 2px 7px;
        border-radius: 5px;
    }

    .badge-mobile-variant {
        font-size: 0.68rem;
        font-weight: 700;
        color: #4338ca;
        background: #eef2ff;
        padding: 2px 7px;
        border-radius: 5px;
    }

    .mobile-menu-price {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 0.9rem;
        color: #047857;
    }

    .mobile-chevron {
        font-size: 0.85rem;
        color: #64748b;
        transition: transform 0.25s ease;
    }

    .mobile-chevron.rotate {
        transform: rotate(180deg);
        color: #0f172a;
    }

    .mobile-menu-collapse {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        background: #f8fafc;
    }

    .mobile-menu-collapse.open {
        border-top: 1px solid #e2e8f0;
    }

    .mobile-menu-body {
        padding: 14px;
    }

    .mobile-photo-preview {
        position: relative;
        width: 100%;
        height: 185px;
        border-radius: 12px;
        overflow: hidden;
        background: #0f172a;
        cursor: pointer;
    }

    .mobile-photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mobile-photo-tag {
        position: absolute;
        bottom: 8px;
        right: 8px;
        background: rgba(15, 23, 42, 0.85);
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* 5. Photo Preview Modal (With Explicit Back/Close Buttons) */
    #photoPreviewModal {
        z-index: 2150 !important;
    }

    .photo-modal-img-wrap {
        background: #0f172a;
        min-height: 280px;
        max-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .photo-modal-img-wrap img {
        max-width: 100%;
        max-height: 70vh;
        object-fit: contain;
    }

    @media (max-width: 767.98px) {
        .tenant-detail-wrapper {
            padding: 1rem 0 3.5rem;
        }
        .tenant-profile-card {
            padding: 16px;
            border-radius: 16px;
            margin-bottom: 1.25rem;
        }
        .t-profile-photo-box {
            width: 84px;
            height: 84px;
            border-radius: 14px;
        }
        .t-profile-title {
            font-size: 1.3rem;
        }
        .t-meta-pills {
            gap: 6px;
            margin: 10px 0;
        }
        .t-meta-item {
            font-size: 0.74rem;
            padding: 4px 9px;
        }
        .t-bio-desc {
            font-size: 0.84rem;
            margin-bottom: 12px;
        }
        .t-profile-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            width: 100%;
        }
        .btn-profile-wa,
        .btn-profile-secondary {
            justify-content: center;
            padding: 8px 10px;
            font-size: 0.78rem;
            width: 100%;
        }
    }
</style>

<div class="tenant-detail-wrapper">
    <div class="container">

        {{-- Top Navigation Bar --}}
        <div class="detail-topbar">
            <a href="{{ route('daftar.tenant') }}" class="btn-back-directory" onclick="if (document.referrer && document.referrer.includes(window.location.host)) { history.back(); return false; }">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Tenant</span>
            </a>

            <div class="detail-breadcrumb-trail d-none d-sm-flex">
                <a href="{{ route('home') }}">Home</a>
                <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                <a href="{{ route('daftar.tenant') }}">Tenant & Menu</a>
                <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                <span class="text-dark fw-semibold">{{ $tenant->nama_tenant }}</span>
            </div>
        </div>

        {{-- 1. TENANT PROFILE CARD --}}
        <div class="tenant-profile-card">
            <div class="d-flex flex-column flex-md-row align-items-start gap-3 gap-md-4">
                {{-- Tenant Photo --}}
                <div class="d-flex align-items-center gap-3 w-100 w-md-auto" style="width: auto;">
                    @if ($tenant->foto_tenant_path)
                        <div class="t-profile-photo-box" onclick="openPhotoPreview('{{ asset('storage/' . $tenant->foto_tenant_path) }}', '{{ addslashes($tenant->nama_tenant) }}', 'Foto Profil Tenant • Stand {{ addslashes($tenant->kode_tenant ?? '-') }}')">
                            <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}"
                                alt="{{ $tenant->nama_tenant }}"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="t-profile-fallback" style="display: none;">{{ $initials }}</div>
                            <span class="t-profile-zoom-tag"><i class="bi bi-arrows-fullscreen"></i></span>
                        </div>
                    @else
                        <div class="t-profile-photo-box" style="cursor: default;">
                            <div class="t-profile-fallback">{{ $initials }}</div>
                        </div>
                    @endif

                    {{-- Mobile Title & Status Next to Avatar --}}
                    <div class="d-md-none flex-grow-1 min-w-0">
                        <div class="mb-1">
                            <span class="t-status-badge {{ $isOpen ? 'open' : 'closed' }}">
                                <i class="bi {{ $isOpen ? 'bi-check-circle-fill' : 'bi-lock-fill' }}"></i>
                                {{ $isOpen ? 'Sedang Buka' : 'Sedang Tutup' }}
                            </span>
                        </div>
                        <h1 class="t-profile-title text-break">{{ $tenant->nama_tenant }}</h1>
                    </div>
                </div>

                {{-- Tenant Info & Actions --}}
                <div class="flex-grow-1 w-100">
                    <div class="d-none d-md-flex align-items-center justify-content-between flex-wrap gap-2 mb-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h1 class="t-profile-title">{{ $tenant->nama_tenant }}</h1>
                            <span class="badge bg-light text-primary border px-2 py-1 rounded-pill" style="font-size: 0.72rem;">
                                <i class="bi bi-patch-check-fill me-1"></i>Mitra Resmi
                            </span>
                        </div>
                        <span class="t-status-badge {{ $isOpen ? 'open' : 'closed' }}">
                            <i class="bi {{ $isOpen ? 'bi-check-circle-fill' : 'bi-lock-fill' }}"></i>
                            {{ $isOpen ? 'Sedang Buka' : 'Sedang Tutup' }}
                        </span>
                    </div>

                    <div class="t-meta-pills">
                        @if($tenant->kode_tenant)
                            <a href="{{ route('info.sewa') }}#denah-3d-section" class="t-meta-item" title="Lihat posisi kios di Denah 3D">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                                <span>Kios <strong>{{ $tenant->kode_tenant }}</strong></span>
                            </a>
                        @endif
                        @if($tenant->nama_pemilik)
                            <span class="t-meta-item">
                                <i class="bi bi-person-fill text-secondary"></i>
                                <span>{{ $tenant->nama_pemilik }}</span>
                            </span>
                        @endif
                        <span class="t-meta-item">
                            <i class="bi bi-journal-text text-primary"></i>
                            <span><strong>{{ $tenant->menus->count() }}</strong> Menu Tersedia</span>
                        </span>
                    </div>

                    <p class="t-bio-desc">
                        @if ($isOpen)
                            Menyajikan aneka menu pilihan di Pakuan Food Court. Pilih menu di bawah untuk memesan langsung via WhatsApp atau kunjungi Kios <strong>{{ $tenant->kode_tenant }}</strong>.
                        @else
                            <span class="text-danger fw-semibold"><i class="bi bi-info-circle-fill me-1"></i>Saat ini tenant sedang tutup.</span> Anda tetap dapat melihat katalog menu dan harga di bawah ini.
                        @endif
                    </p>

                    <div class="t-profile-actions">
                        @if($rawPhone && $isWaActive)
                            <a href="https://wa.me/{{ $phone }}?text=Halo%20{{ urlencode($tenant->nama_tenant) }},%20saya%20ingin%20tanya%20menu%20dan%20memesan"
                                target="_blank" class="btn-profile-wa">
                                <i class="bi bi-whatsapp"></i>
                                <span>Chat Penjual</span>
                            </a>
                        @endif

                        <a href="{{ route('info.sewa') }}#denah-3d-section" class="btn-profile-secondary">
                            <i class="bi bi-box"></i>
                            <span>Lokasi di Denah 3D</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. DAFTAR MENU & FILTER --}}
        <div class="menu-section-block">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="h4 fw-bold text-dark m-0" style="font-family: 'Plus Jakarta Sans', sans-serif;">Daftar Menu ({{ $tenant->menus->count() }})</h2>
                    <p class="text-secondary small m-0">Klik foto menu untuk memperbesar atau pilih opsi varian untuk memesan.</p>
                </div>
            </div>

            @if($tenant->menus->count() > 0)
                <div class="menu-toolbar-card">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="menu-search-input-wrap">
                                <i class="bi bi-search text-secondary ms-1"></i>
                                <input type="text" id="tenantMenuSearch" class="menu-search-input"
                                    placeholder="Cari nama menu di {{ $tenant->nama_tenant }}..."
                                    oninput="filterTenantMenus()">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="menu-filter-scroll">
                                <button type="button" class="btn-menu-filter-pill active" onclick="filterMenuByJenis('all', this)">
                                    <i class="bi bi-grid-fill"></i> Semua ({{ $tenant->menus->count() }})
                                </button>
                                @foreach($tenantJenisList as $jName)
                                    <button type="button" class="btn-menu-filter-pill" onclick="filterMenuByJenis('{{ strtolower($jName) }}', this)">
                                        @if(stripos($jName, 'minum') !== false)
                                            <i class="bi bi-cup-straw"></i>
                                        @elseif(stripos($jName, 'berat') !== false)
                                            <i class="bi bi-egg-fried"></i>
                                        @elseif(stripos($jName, 'ringan') !== false || stripos($jName, 'snack') !== false)
                                            <i class="bi bi-cookie"></i>
                                        @else
                                            <i class="bi bi-tag-fill"></i>
                                        @endif
                                        {{ $jName }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row g-3" id="menuCardsContainer">
                @forelse($tenant->menus as $menu)
                    @php
                        $hasVariants = $menu->variants && $menu->variants->isNotEmpty();

                        if ($hasVariants) {
                            $childPrices = $menu->variants->where('tipe', '===', 'ukuran')->whereNotNull('parent_id')->pluck('harga');
                            if ($childPrices->isEmpty()) {
                                $standalonePrices = $menu->variants->filter(fn($v) => $v->tipe !== 'addon' && $v->harga > 0)->pluck('harga');
                                $validPrices = $standalonePrices->isNotEmpty() ? $standalonePrices : collect([$menu->harga_menu ?? 0]);
                            } else {
                                $validPrices = $childPrices;
                            }
                            $minHarga = $validPrices->min() ?? ($menu->harga_menu ?? 0);
                            $maxHarga = $validPrices->max() ?? ($menu->harga_menu ?? 0);
                        } else {
                            $minHarga = $menu->harga_menu ?? 0;
                            $maxHarga = $menu->harga_menu ?? 0;
                        }

                        $pesan = 'Halo ' . $tenant->nama_tenant . ', saya ingin pesan menu: *' . $menu->nama_menu . '*';
                        $linkWa = 'https://wa.me/' . $phone . '?text=' . rawurlencode($pesan);
                        $menuImgUrl = $menu->foto_menu_path ? asset('storage/' . $menu->foto_menu_path) : null;
                    @endphp

                    <div class="col-lg-6 menu-item-col"
                        data-name="{{ strtolower($menu->nama_menu ?? '') }}"
                        data-jenis="{{ strtolower($menu->jenis_menu ?? '') }}"
                        data-kategori="{{ strtolower($menu->kategori_menu ?? '') }}">

                        {{-- 1. DESKTOP CARD --}}
                        <div class="menu-card-desktop d-none d-md-flex {{ !$isOpen ? 'is-disabled' : '' }}">
                            <div class="m-card-thumb"
                                @if($menuImgUrl)
                                    onclick="openPhotoPreview('{{ $menuImgUrl }}', '{{ addslashes($menu->nama_menu) }}', '{{ addslashes($menu->deskripsi ?? $tenant->nama_tenant) }}')"
                                @endif>
                                @if ($menuImgUrl)
                                    <img src="{{ $menuImgUrl }}" alt="{{ $menu->nama_menu }}" loading="lazy" decoding="async">
                                    <span class="m-thumb-zoom-hint"><i class="bi bi-zoom-in"></i> Perbesar</span>
                                @else
                                    <div class="m-card-no-img">
                                        <i class="bi bi-cup-hot"></i>
                                        <span style="font-size: 0.7rem; margin-top: 4px;">Tanpa Foto</span>
                                    </div>
                                @endif
                            </div>

                            <div class="m-card-content">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <h3 class="m-card-title">{{ $menu->nama_menu }}</h3>
                                        <span class="m-type-pill">{{ $menu->jenis_menu ?? 'Menu' }}</span>
                                    </div>

                                    @if($hasVariants)
                                        @php
                                            $rasaVariants = $menu->variants->filter(fn($v) => ($v->tipe === 'varian' || (!$v->tipe && $v->tipe !== 'addon' && $v->tipe !== 'ukuran')) && empty($v->parent_id));
                                            $allUkuranVariants = $menu->variants->where('tipe', '===', 'ukuran');
                                            $toppingVariants = $menu->variants->where('tipe', '===', 'addon');
                                        @endphp
                                        <div class="d-flex align-items-center flex-wrap gap-1 mt-1 mb-1">
                                            @if($rasaVariants->count() > 0)
                                                <span class="badge rounded-pill px-2 py-1" style="font-size: 0.68rem; font-weight: 700; background: #f3e8ff; color: #6b21a8; border: 1px solid #e9d5ff;">
                                                    {{ $rasaVariants->count() }} Rasa
                                                </span>
                                            @endif
                                            @if($allUkuranVariants->count() > 0)
                                                <span class="badge rounded-pill px-2 py-1" style="font-size: 0.68rem; font-weight: 700; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                                                    {{ $allUkuranVariants->count() }} Ukuran
                                                </span>
                                            @endif
                                            @if($toppingVariants->count() > 0)
                                                <span class="badge rounded-pill px-2 py-1" style="font-size: 0.68rem; font-weight: 700; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                                                    +{{ $toppingVariants->count() }} Topping
                                                </span>
                                            @endif
                                        </div>
                                    @endif

                                    <p class="m-desc-text">
                                        {{ Str::limit($menu->deskripsi ?? 'Tersedia di ' . $tenant->nama_tenant, 70) }}
                                    </p>
                                </div>

                                <div class="m-card-footer">
                                    <div class="m-price-tag">
                                        @if($hasVariants)
                                            @if($minHarga == $maxHarga)
                                                Rp {{ number_format($minHarga, 0, ',', '.') }}
                                            @else
                                                <span class="d-block text-muted fw-normal" style="font-size: 0.7rem; line-height: 1;">Mulai dari</span>
                                                Rp {{ number_format($minHarga, 0, ',', '.') }}
                                            @endif
                                        @else
                                            Rp {{ number_format($menu->harga_menu ?? 0, 0, ',', '.') }}
                                        @endif
                                    </div>

                                    @if ($isOpen)
                                        @if($hasVariants)
                                            <button type="button" class="btn-order-menu" onclick="openVariantModal({{ json_encode($menu) }})">
                                                <i class="bi bi-sliders"></i>
                                                <span>Pilih Opsi</span>
                                            </button>
                                        @elseif($rawPhone && $isWaActive)
                                            <a href="{{ $linkWa }}" target="_blank" class="btn-order-menu wa-direct">
                                                <i class="bi bi-whatsapp"></i>
                                                <span>Pesan</span>
                                            </a>
                                        @else
                                            <span class="badge bg-light text-secondary border px-2 py-1">WA Nonaktif</span>
                                        @endif
                                    @else
                                        <span class="badge bg-light text-secondary border px-2 py-1">
                                            <i class="bi bi-lock-fill me-1"></i>Tutup
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- 2. MOBILE VIEW: Ringkas & Mudah Dibuka --}}
                        <div class="menu-card-mobile-accordion d-md-none {{ !$isOpen ? 'is-disabled' : '' }}">
                            <div class="mobile-menu-header" onclick="toggleMobileMenu({{ $menu->id }})">
                                <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
                                    @if($menuImgUrl)
                                        <div class="mobile-menu-thumb">
                                            <img src="{{ $menuImgUrl }}" alt="{{ $menu->nama_menu }}" loading="lazy">
                                        </div>
                                    @else
                                        <div class="mobile-menu-icon">
                                            <i class="bi bi-cup-hot"></i>
                                        </div>
                                    @endif
                                    <div class="text-truncate">
                                        <div class="mobile-menu-title text-truncate">{{ $menu->nama_menu }}</div>
                                        <div class="mobile-menu-sub">
                                            <span class="badge-mobile-type">{{ $menu->jenis_menu ?? 'Menu' }}</span>
                                            @if($hasVariants)
                                                @php
                                                    $countRasa = $menu->variants->filter(fn($v) => ($v->tipe === 'varian' || (!$v->tipe && $v->tipe !== 'addon' && $v->tipe !== 'ukuran')) && empty($v->parent_id))->count();
                                                @endphp
                                                <span class="badge-mobile-variant">
                                                    {{ $countRasa > 0 ? $countRasa . ' Rasa' : $menu->variants->count() . ' Opsi' }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <span class="mobile-menu-price">
                                        @if($hasVariants && $minHarga != $maxHarga)
                                            <small class="text-muted fw-normal" style="font-size: 0.65rem;">Mulai</small>
                                        @endif
                                        Rp {{ number_format($minHarga, 0, ',', '.') }}
                                    </span>
                                    <i class="bi bi-chevron-down mobile-chevron" id="chevron-{{ $menu->id }}"></i>
                                </div>
                            </div>

                            <div class="mobile-menu-collapse" id="collapse-menu-{{ $menu->id }}">
                                <div class="mobile-menu-body">
                                    @if($menuImgUrl)
                                        <div class="mobile-photo-preview mb-3" onclick="openPhotoPreview('{{ $menuImgUrl }}', '{{ addslashes($menu->nama_menu) }}', '{{ addslashes($menu->deskripsi ?? $tenant->nama_tenant) }}')">
                                            <img src="{{ $menuImgUrl }}" alt="{{ $menu->nama_menu }}">
                                            <div class="mobile-photo-tag">
                                                <i class="bi bi-zoom-in"></i> Ketuk untuk perbesar foto
                                            </div>
                                        </div>
                                    @endif

                                    @if($menu->deskripsi)
                                        <p class="small text-secondary mb-3">{{ $menu->deskripsi }}</p>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <div>
                                            <span class="text-muted d-block" style="font-size: 0.7rem;">{{ $hasVariants ? 'Rentang Harga' : 'Harga Porsi' }}</span>
                                            <strong class="text-success" style="font-size: 0.98rem;">
                                                @if($hasVariants && $minHarga != $maxHarga)
                                                    Rp {{ number_format($minHarga, 0, ',', '.') }} - {{ number_format($maxHarga, 0, ',', '.') }}
                                                @else
                                                    Rp {{ number_format($minHarga, 0, ',', '.') }}
                                                @endif
                                            </strong>
                                        </div>

                                        @if ($isOpen)
                                            @if($hasVariants)
                                                <button type="button" onclick="event.stopPropagation(); openVariantModal({{ json_encode($menu) }})" class="btn-order-menu">
                                                    <i class="bi bi-sliders"></i>
                                                    <span>Pilih Opsi</span>
                                                </button>
                                            @elseif($rawPhone && $isWaActive)
                                                <a href="{{ $linkWa }}" target="_blank" onclick="event.stopPropagation();" class="btn-order-menu wa-direct">
                                                    <i class="bi bi-whatsapp"></i>
                                                    <span>Pesan via WA</span>
                                                </a>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary rounded-pill px-3 py-1">Tenant Tutup</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white border rounded-4 p-5 text-center">
                            <i class="bi bi-journal-x fs-1 text-secondary"></i>
                            <h5 class="fw-bold text-dark mt-2 mb-1">Belum Ada Menu</h5>
                            <p class="text-muted small mb-0">Tenant ini belum menambahkan daftar menu.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

{{-- MODAL PREVIEW FOTO (DENGAN TOMBOL KEMBALI & TUTUP YANG JELAS) --}}
<div class="modal fade" id="photoPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="modal-header border-bottom bg-white px-3 px-sm-4 py-3 d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button type="button" class="btn btn-sm btn-light border rounded-3 px-2 py-1 fw-semibold text-dark d-inline-flex align-items-center gap-1 flex-shrink-0" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left"></i> <span>Kembali</span>
                    </button>
                    <h5 class="modal-title fw-bold text-dark m-0 text-truncate" id="photoModalTitle" style="font-size: 1rem;">Preview Foto</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="photo-modal-img-wrap">
                    <img id="photoModalImg" src="" alt="Preview Foto">
                </div>
            </div>
            <div class="modal-footer border-top bg-white px-3 px-sm-4 py-3 d-flex align-items-center justify-content-between gap-2">
                <p id="photoModalDesc" class="m-0 small text-secondary text-truncate"></p>
                <button type="button" class="btn btn-dark btn-sm rounded-3 px-4 py-2 fw-bold flex-shrink-0" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Tutup Foto
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL PILIH VARIAN RASA / PORSI --}}
<div id="variantModalOverlay" class="variant-modal-overlay" onclick="handleVariantModalOverlayClick(event)">
    <div class="variant-modal-content">
        <div class="variant-modal-header">
            <div>
                <span class="badge px-2 py-1 rounded-pill mb-1" style="font-size: 0.68rem; background: #f1f5f9; color: #0f172a; border: 1px solid #cbd5e1; font-weight: 700;">
                    KUSTOMISASI PESANAN
                </span>
                <h4 id="vmMenuName" style="font-weight: 800; font-size: 1.2rem; color: #0f172a; margin: 0;"></h4>
                <p id="vmMenuDesc" class="text-muted small mb-0" style="font-size: 0.8rem; margin-top: 2px;"></p>
            </div>
            <button type="button" class="btn-close-modal" onclick="closeVariantModal()" title="Tutup">&times;</button>
        </div>

        <div class="variant-modal-body">
            <div id="vmImageContainer" class="mb-3 rounded-3 overflow-hidden" style="max-height: 160px; display: none;">
                <img id="vmMenuImage" src="" alt="Menu Foto" style="width: 100%; height: 160px; object-fit: cover;">
            </div>

            <div id="vmRasaSection" class="mb-3" style="display: none;">
                <label class="fw-bold text-dark d-flex justify-content-between align-items-center mb-1.5" style="font-size: 0.86rem;">
                    <span><i class="bi bi-palette-fill text-primary me-1"></i> 1. Pilih Varian Rasa:</span>
                    <span class="text-danger small fw-bold">*Wajib</span>
                </label>
                <div id="vmRasaOptions" class="variant-options-list"></div>
            </div>

            <div id="vmUkuranSection" class="mb-3" style="display: none;">
                <label class="fw-bold text-dark d-flex justify-content-between align-items-center mb-1.5" style="font-size: 0.86rem;">
                    <span><i class="bi bi-aspect-ratio text-info me-1"></i> 2. Pilih Ukuran / Porsi:</span>
                    <span class="text-danger small fw-bold">*Wajib</span>
                </label>
                <div id="vmUkuranOptions" class="variant-options-list"></div>
            </div>

            <div id="vmToppingSection" class="mb-3" style="display: none;">
                <label class="fw-bold text-dark d-flex justify-content-between align-items-center mb-1.5" style="font-size: 0.86rem;">
                    <span><i class="bi bi-plus-square-dotted text-success me-1"></i> 3. Topping Tambahan:</span>
                    <span class="text-muted small fw-normal">(Opsional)</span>
                </label>
                <div id="vmToppingOptions" class="variant-options-list"></div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3 p-2.5 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 14px;">
                <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.86rem;">Jumlah Porsi</span>
                    <span class="text-muted small" style="font-size: 0.74rem;">Sesuaikan kuantitas</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-qty" onclick="changeQty(-1)">-</button>
                    <span id="vmQtyDisplay" class="fw-bold" style="font-size: 1.05rem; min-width: 24px; text-align: center;">1</span>
                    <button type="button" class="btn-qty" onclick="changeQty(1)">+</button>
                </div>
            </div>

            <div class="mb-2">
                <label for="vmNotes" class="fw-bold text-dark d-block mb-1" style="font-size: 0.85rem;">
                    Catatan Khusus (Opsional):
                </label>
                <input type="text" id="vmNotes" class="form-control form-control-sm" placeholder="Contoh: Jangan pedas, es sedikit, kuah dipisah..." style="border-radius: 10px; padding: 9px 12px; font-size: 0.84rem; border: 1px solid #cbd5e1;">
            </div>
        </div>

        <div class="variant-modal-footer">
            <div>
                <span class="text-muted small d-block" style="font-size: 0.74rem; line-height: 1;">Total Estimasi:</span>
                <span id="vmTotalPrice" class="fw-bold" style="font-size: 1.2rem; color: #047857; line-height: 1.2;">Rp 0</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-light border rounded-3 px-3 py-2 fw-semibold small text-secondary" onclick="closeVariantModal()">
                    Batal
                </button>
                @if($rawPhone && $isWaActive)
                    <button type="button" id="vmBtnPesan" onclick="submitVariantOrder()" class="btn-pesan-variant">
                        <i class="bi bi-whatsapp"></i> Pesan via WA
                    </button>
                @else
                    <button type="button" disabled class="btn-pesan-variant" style="background: #94a3b8; cursor: not-allowed;">
                        WA Nonaktif
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .variant-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }
    .variant-modal-overlay.active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }
    .variant-modal-content {
        background: #ffffff;
        border-radius: 20px;
        width: 100%;
        max-width: 480px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        display: flex;
        flex-direction: column;
        transform: scale(0.96);
        transition: transform 0.2s ease;
    }
    .variant-modal-overlay.active .variant-modal-content {
        transform: scale(1);
    }
    .variant-modal-header {
        padding: 18px 20px 14px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 1px solid #f1f5f9;
    }
    .btn-close-modal {
        background: #f1f5f9;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        font-size: 1.25rem;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        cursor: pointer;
    }
    .btn-close-modal:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .variant-modal-body {
        padding: 18px 20px;
        overflow-y: auto;
    }
    .variant-options-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .variant-option-card,
    .rasa-option-card,
    .topping-option-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 14px;
        border-radius: 11px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .variant-option-card.selected,
    .rasa-option-card.selected,
    .topping-option-card.checked {
        border-color: #0f172a;
        background: #f8fafc;
    }
    .btn-qty {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-weight: 700;
        font-size: 1rem;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-qty:hover {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .variant-modal-footer {
        padding: 14px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-radius: 0 0 20px 20px;
    }
    .btn-pesan-variant {
        background: #059669;
        color: #ffffff;
        border: none;
        padding: 9px 18px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.86rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }
    .btn-pesan-variant:hover {
        background: #047857;
    }

    @media (max-width: 575.98px) {
        .variant-modal-overlay {
            padding: 0;
            align-items: flex-end;
        }
        .variant-modal-content {
            border-radius: 20px 20px 0 0;
            max-height: 86vh;
            max-width: 100%;
        }
        .variant-modal-footer {
            border-radius: 0;
        }
    }
</style>

<script>
    let currentJenisFilter = 'all';

    function openPhotoPreview(imgUrl, title, desc) {
        const imgEl = document.getElementById('photoModalImg');
        const titleEl = document.getElementById('photoModalTitle');
        const descEl = document.getElementById('photoModalDesc');
        if (imgEl) imgEl.src = imgUrl;
        if (titleEl) titleEl.innerText = title || 'Preview Foto';
        if (descEl) descEl.innerText = desc || '';

        const modalEl = document.getElementById('photoPreviewModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }
    }

    function toggleMobileMenu(menuId) {
        const collapse = document.getElementById('collapse-menu-' + menuId);
        const chevron = document.getElementById('chevron-' + menuId);
        if (!collapse) return;

        if (collapse.classList.contains('open')) {
            collapse.style.maxHeight = '0px';
            collapse.classList.remove('open');
            if (chevron) chevron.classList.remove('rotate');
        } else {
            collapse.classList.add('open');
            collapse.style.maxHeight = collapse.scrollHeight + 'px';
            if (chevron) chevron.classList.add('rotate');
        }
    }

    function filterMenuByJenis(cat, btn) {
        currentJenisFilter = cat;
        document.querySelectorAll('.btn-menu-filter-pill').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        filterTenantMenus();
    }

    function filterTenantMenus() {
        const searchInput = document.getElementById('tenantMenuSearch');
        const query = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const items = document.querySelectorAll('.menu-item-col');

        items.forEach(item => {
            const itemName = item.getAttribute('data-name') || '';
            const itemJenis = item.getAttribute('data-jenis') || '';
            const itemKategori = item.getAttribute('data-kategori') || '';

            const matchCat = (currentJenisFilter === 'all') ||
                             itemJenis.includes(currentJenisFilter) ||
                             itemKategori.includes(currentJenisFilter);
            const matchQuery = (query === '') || itemName.includes(query);

            item.style.display = (matchCat && matchQuery) ? '' : 'none';
        });
    }

    // Variant Modal Engine
    let currentModalMenu = null;
    let selectedUkuran = null;
    let selectedRasa = null;
    let selectedToppings = [];
    let orderQty = 1;
    let allVariants = [];
    let rasaList = [];
    let standaloneUkuranList = [];
    let toppingList = [];
    const tenantWhatsApp = "{{ $phone }}";
    const tenantWaActive = {{ ($rawPhone && $isWaActive) ? 'true' : 'false' }};
    const tenantName = "{{ addslashes($tenant->nama_tenant) }}";

    function openVariantModal(menu) {
        currentModalMenu = menu;
        orderQty = 1;
        selectedUkuran = null;
        selectedRasa = null;
        selectedToppings = [];
        document.getElementById('vmQtyDisplay').innerText = orderQty;
        document.getElementById('vmNotes').value = '';

        document.getElementById('vmMenuName').innerText = menu.nama_menu;
        document.getElementById('vmMenuDesc').innerText = menu.deskripsi || 'Silakan tentukan pilihan Anda:';

        const imgContainer = document.getElementById('vmImageContainer');
        const imgElement = document.getElementById('vmMenuImage');
        if (menu.foto_menu_path) {
            imgElement.src = "{{ asset('storage') }}/" + menu.foto_menu_path;
            imgContainer.style.display = 'block';
        } else {
            imgContainer.style.display = 'none';
        }

        allVariants = menu.variants || [];
        rasaList = allVariants.filter(v => (v.tipe === 'varian' || (!v.tipe && v.tipe !== 'addon' && v.tipe !== 'ukuran')) && !v.parent_id);
        standaloneUkuranList = allVariants.filter(v => v.tipe === 'ukuran' && !v.parent_id);
        toppingList = allVariants.filter(v => v.tipe === 'addon');

        const containerRasa = document.getElementById('vmRasaOptions');
        const sectionRasa = document.getElementById('vmRasaSection');
        containerRasa.innerHTML = '';

        if (rasaList.length > 0) {
            sectionRasa.style.display = 'block';
            rasaList.forEach((r, idx) => {
                const ukurans = allVariants.filter(u => u.parent_id == r.id && u.tipe === 'ukuran');
                r.ukurans = ukurans;

                const opt = document.createElement('div');
                opt.className = 'rasa-option-card' + (idx === 0 ? ' selected' : '');
                opt.id = `r-opt-${r.id}`;
                opt.onclick = () => selectRasaOption(r);

                let priceLabel = '';
                if (ukurans.length > 0) {
                    const minP = Math.min(...ukurans.map(u => u.harga || 0));
                    priceLabel = `Mulai Rp ${new Intl.NumberFormat('id-ID').format(minP)}`;
                } else if (r.harga > 0) {
                    priceLabel = `Rp ${new Intl.NumberFormat('id-ID').format(r.harga)}`;
                } else {
                    priceLabel = 'Standar';
                }

                opt.innerHTML = `
                    <div class="d-flex align-items-center gap-2">
                        <input type="radio" name="rasa_choice" value="${r.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #0f172a; width: 16px; height: 16px;">
                        <span class="fw-bold text-dark" style="font-size: 0.88rem;">${r.nama_varian}</span>
                    </div>
                    <span class="fw-bold text-secondary" style="font-size: 0.84rem;">${priceLabel}</span>
                `;
                containerRasa.appendChild(opt);
            });
            selectedRasa = rasaList[0];
            renderUkuranForRasa(selectedRasa);
        } else {
            sectionRasa.style.display = 'none';
            selectedRasa = null;
            renderStandaloneUkuran();
        }

        const containerTopping = document.getElementById('vmToppingOptions');
        const sectionTopping = document.getElementById('vmToppingSection');
        containerTopping.innerHTML = '';

        if (toppingList.length > 0) {
            sectionTopping.style.display = 'block';
            toppingList.forEach((t) => {
                const opt = document.createElement('div');
                opt.className = 'topping-option-card';
                opt.id = `t-opt-${t.id}`;
                opt.onclick = (e) => toggleToppingOption(t, e);
                opt.innerHTML = `
                    <div class="d-flex align-items-center gap-2">
                        <input type="checkbox" id="chk-top-${t.id}" value="${t.id}" style="accent-color: #059669; width: 16px; height: 16px;">
                        <span class="fw-bold text-dark" style="font-size: 0.88rem;">${t.nama_varian}</span>
                    </div>
                    <span class="fw-bold text-success" style="font-size: 0.86rem;">+Rp ${new Intl.NumberFormat('id-ID').format(t.harga)}</span>
                `;
                containerTopping.appendChild(opt);
            });
        } else {
            sectionTopping.style.display = 'none';
        }

        updateModalTotalPrice();

        const overlay = document.getElementById('variantModalOverlay');
        requestAnimationFrame(() => {
            overlay.classList.add('active');
        });
        document.body.style.overflow = 'hidden';
    }

    function renderUkuranForRasa(rasa) {
        const containerUkuran = document.getElementById('vmUkuranOptions');
        const sectionUkuran = document.getElementById('vmUkuranSection');
        containerUkuran.innerHTML = '';

        const ukurans = rasa && rasa.id ? allVariants.filter(u => u.parent_id == rasa.id && u.tipe === 'ukuran') : [];

        if (ukurans.length > 0) {
            sectionUkuran.style.display = 'block';
            ukurans.forEach((v, idx) => {
                const opt = document.createElement('div');
                opt.className = 'variant-option-card' + (idx === 0 ? ' selected' : '');
                opt.id = `u-opt-${v.id}`;
                opt.onclick = () => selectUkuranOption(v);
                opt.innerHTML = `
                    <div class="d-flex align-items-center gap-2">
                        <input type="radio" name="ukuran_choice" value="${v.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #0f172a; width: 16px; height: 16px;">
                        <span class="fw-bold text-dark" style="font-size: 0.88rem;">${v.nama_varian}</span>
                    </div>
                    <span class="fw-bold text-success" style="font-size: 0.88rem;">Rp ${new Intl.NumberFormat('id-ID').format(v.harga)}</span>
                `;
                containerUkuran.appendChild(opt);
            });
            selectedUkuran = ukurans[0];
        } else {
            sectionUkuran.style.display = 'none';
            selectedUkuran = {
                nama_varian: '',
                harga: (rasa && rasa.harga > 0) ? rasa.harga : (currentModalMenu.harga_menu || 0)
            };
        }
    }

    function renderStandaloneUkuran() {
        const containerUkuran = document.getElementById('vmUkuranOptions');
        const sectionUkuran = document.getElementById('vmUkuranSection');
        containerUkuran.innerHTML = '';

        if (standaloneUkuranList.length > 0) {
            sectionUkuran.style.display = 'block';
            standaloneUkuranList.forEach((v, idx) => {
                const opt = document.createElement('div');
                opt.className = 'variant-option-card' + (idx === 0 ? ' selected' : '');
                opt.id = `u-opt-${v.id}`;
                opt.onclick = () => selectUkuranOption(v);
                opt.innerHTML = `
                    <div class="d-flex align-items-center gap-2">
                        <input type="radio" name="ukuran_choice" value="${v.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #0f172a; width: 16px; height: 16px;">
                        <span class="fw-bold text-dark" style="font-size: 0.88rem;">${v.nama_varian}</span>
                    </div>
                    <span class="fw-bold text-success" style="font-size: 0.88rem;">Rp ${new Intl.NumberFormat('id-ID').format(v.harga)}</span>
                `;
                containerUkuran.appendChild(opt);
            });
            selectedUkuran = standaloneUkuranList[0];
        } else {
            sectionUkuran.style.display = 'none';
            selectedUkuran = {
                nama_varian: '',
                harga: currentModalMenu ? (currentModalMenu.harga_menu || 0) : 0
            };
        }
    }

    function selectRasaOption(rasa) {
        selectedRasa = rasa;
        document.querySelectorAll('.rasa-option-card').forEach(el => el.classList.remove('selected'));
        const activeCard = document.getElementById(`r-opt-${rasa.id}`);
        if (activeCard) {
            activeCard.classList.add('selected');
            const radio = activeCard.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }
        renderUkuranForRasa(rasa);
        updateModalTotalPrice();
    }

    function selectUkuranOption(ukuran) {
        selectedUkuran = ukuran;
        document.querySelectorAll('.variant-option-card').forEach(el => el.classList.remove('selected'));
        const activeCard = document.getElementById(`u-opt-${ukuran.id}`);
        if (activeCard) {
            activeCard.classList.add('selected');
            const radio = activeCard.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }
        updateModalTotalPrice();
    }

    function toggleToppingOption(topping, e) {
        const chk = document.getElementById(`chk-top-${topping.id}`);
        const card = document.getElementById(`t-opt-${topping.id}`);

        if (e.target !== chk) {
            chk.checked = !chk.checked;
        }

        if (chk.checked) {
            card.classList.add('checked');
            if (!selectedToppings.find(t => t.id === topping.id)) {
                selectedToppings.push(topping);
            }
        } else {
            card.classList.remove('checked');
            selectedToppings = selectedToppings.filter(t => t.id !== topping.id);
        }

        updateModalTotalPrice();
    }

    function changeQty(delta) {
        orderQty = Math.max(1, orderQty + delta);
        document.getElementById('vmQtyDisplay').innerText = orderQty;
        updateModalTotalPrice();
    }

    function updateModalTotalPrice() {
        let basePrice = 0;
        if (selectedUkuran && selectedUkuran.harga !== undefined) {
            basePrice = selectedUkuran.harga;
        } else if (selectedRasa && selectedRasa.harga > 0) {
            basePrice = selectedRasa.harga;
        } else if (currentModalMenu) {
            basePrice = currentModalMenu.harga_menu || 0;
        }

        const toppingsTotal = selectedToppings.reduce((sum, t) => sum + (t.harga || 0), 0);
        const total = (basePrice + toppingsTotal) * orderQty;

        document.getElementById('vmTotalPrice').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    function closeVariantModal() {
        const overlay = document.getElementById('variantModalOverlay');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    function handleVariantModalOverlayClick(e) {
        if (e.target.id === 'variantModalOverlay') {
            closeVariantModal();
        }
    }

    function submitVariantOrder() {
        if (!currentModalMenu) return;

        if (!tenantWaActive || !tenantWhatsApp) {
            alert('Layanan pemesanan via WhatsApp untuk tenant ini sedang tidak aktif.');
            return;
        }

        const notes = document.getElementById('vmNotes').value.trim();
        let basePrice = 0;
        if (selectedUkuran && selectedUkuran.harga !== undefined) {
            basePrice = selectedUkuran.harga;
        } else if (selectedRasa && selectedRasa.harga > 0) {
            basePrice = selectedRasa.harga;
        } else {
            basePrice = currentModalMenu.harga_menu || 0;
        }

        const toppingsTotal = selectedToppings.reduce((sum, t) => sum + (t.harga || 0), 0);
        const total = (basePrice + toppingsTotal) * orderQty;

        let pesan = `Halo ${tenantName}, saya ingin pesan menu:\n\n`;
        pesan += `*${currentModalMenu.nama_menu}*\n`;

        if (selectedRasa && selectedRasa.nama_varian) {
            pesan += `- Varian Rasa: *${selectedRasa.nama_varian}*\n`;
        }

        if (selectedUkuran && selectedUkuran.nama_varian) {
            pesan += `- Ukuran: *${selectedUkuran.nama_varian}* (Rp ${new Intl.NumberFormat('id-ID').format(selectedUkuran.harga)})\n`;
        }

        if (selectedToppings.length > 0) {
            const toppingListStr = selectedToppings.map(t => `${t.nama_varian} (+Rp ${new Intl.NumberFormat('id-ID').format(t.harga)})`).join(', ');
            pesan += `- Topping Tambahan: *${toppingListStr}*\n`;
        }

        pesan += `- Jumlah: *${orderQty} porsi*\n`;
        if (notes) {
            pesan += `- Catatan: _${notes}_\n`;
        }
        pesan += `\n*Total Harga: Rp ${new Intl.NumberFormat('id-ID').format(total)}*`;

        const waUrl = `https://wa.me/${tenantWhatsApp}?text=${encodeURIComponent(pesan)}`;
        window.open(waUrl, '_blank');
        closeVariantModal();
    }
</script>

@endsection
