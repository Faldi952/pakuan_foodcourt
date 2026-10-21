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

    $coverImgUrl = $tenant->foto_tenant_path ? asset('storage/' . $tenant->foto_tenant_path) : null;
@endphp

<style>
    /* ========== MODERN CULINARY APP DESIGN SYSTEM (STOREFRONT & MENU) ========== */
    .storefront-page-wrapper {
        background: linear-gradient(180deg, #faf8f5 0%, #f8fafc 45%, #f4f1fa 100%);
        color: #1e293b;
        padding: 1.5rem 0 5rem;
        min-height: calc(100vh - 80px);
        overflow-x: hidden;
    }

    /* 1. Storefront Showcase Hero Card */
    .storefront-hero-card {
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.2);
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.06), 0 4px 14px rgba(81, 22, 208, 0.04);
        margin-bottom: 2.25rem;
    }

    .storefront-banner {
        position: relative;
        height: 165px;
        background: linear-gradient(135deg, #2e1065 0%, #4c1d95 50%, #065f46 100%);
        overflow: hidden;
    }

    .storefront-banner-blur {
        position: absolute;
        inset: -20px;
        background-size: cover;
        background-position: center;
        filter: blur(22px) brightness(0.55) saturate(1.25);
        opacity: 0.7;
        pointer-events: none;
    }

    .storefront-banner-glow {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 20% 30%, rgba(251, 191, 36, 0.25) 0%, transparent 45%),
            radial-gradient(circle at 80% 70%, rgba(16, 185, 129, 0.3) 0%, transparent 50%),
            linear-gradient(180deg, rgba(15, 23, 42, 0.3) 0%, transparent 45%, rgba(15, 23, 42, 0.55) 100%);
        pointer-events: none;
    }

    .storefront-banner-pattern {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px);
        background-size: 20px 20px;
        opacity: 0.6;
        pointer-events: none;
    }

    /* Floating Top Bar Inside Banner */
    .storefront-topbar {
        position: relative;
        z-index: 5;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .btn-glass-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #0f172a !important;
        border: 1px solid rgba(255, 255, 255, 0.8);
        padding: 7px 16px;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.16);
        transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .btn-glass-back:hover {
        background: #ffffff;
        color: #5b21b6 !important;
        transform: translateY(-2px);
    }

    .storefront-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.18);
    }

    .storefront-status-pill.open {
        background: rgba(5, 150, 105, 0.95);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.35);
    }

    .storefront-status-pill.closed {
        background: rgba(220, 38, 38, 0.95);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.35);
    }

    .status-live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ffffff;
        animation: liveDotBlink 1.8s infinite;
    }

    @keyframes liveDotBlink {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(0.75); }
    }

    /* Storefront Body & Overlapping Avatar */
    .storefront-body {
        padding: 0 28px 26px;
        position: relative;
        z-index: 3;
    }

    .storefront-avatar-wrap {
        margin-top: -58px;
        margin-bottom: 12px;
        display: inline-block;
        position: relative;
    }

    .storefront-avatar-box {
        width: 124px;
        height: 124px;
        border-radius: 26px;
        background: #ffffff;
        padding: 5px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16);
        position: relative;
        cursor: pointer;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .storefront-avatar-box:hover {
        transform: translateY(-3px) scale(1.02);
    }

    .storefront-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 21px;
        overflow: hidden;
        position: relative;
        background: linear-gradient(135deg, #4c1d95 0%, #065f46 100%);
    }

    .storefront-avatar-inner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .storefront-avatar-fallback {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 2.2rem;
    }

    .avatar-zoom-pill {
        position: absolute;
        bottom: -6px;
        right: -6px;
        background: #0f172a;
        color: #ffffff;
        border: 2.5px solid #ffffff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .storefront-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: clamp(1.55rem, 3vw, 2.15rem);
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        margin: 0;
        line-height: 1.2;
    }

    .verified-partner-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #ede9fe;
        color: #5b21b6;
        border: 1px solid #ddd6fe;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
    }

    /* Warm Meta Chips */
    .storefront-chips-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 12px 0 14px;
    }

    .sf-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        transition: transform 0.15s ease;
    }

    .sf-chip:hover {
        transform: translateY(-1px);
    }

    .sf-chip-stand {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .sf-chip-owner {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .sf-chip-menus {
        background: #f3e8ff;
        color: #5b21b6;
        border: 1px solid #e9d5ff;
    }

    .storefront-bio {
        color: #475569;
        font-size: 0.92rem;
        line-height: 1.6;
        margin-bottom: 16px;
        max-width: 680px;
    }

    .storefront-cta-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn-sf-wa {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 14px;
        padding: 10px 20px;
        font-size: 0.86rem;
        font-weight: 700;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.28);
        transition: all 0.2s ease;
    }

    .btn-sf-wa:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(16, 185, 129, 0.38);
    }

    .btn-sf-3d {
        background: #f5f3ff;
        color: #5b21b6 !important;
        border: 1.5px solid #ddd6fe;
        border-radius: 14px;
        padding: 10px 18px;
        font-size: 0.86rem;
        font-weight: 700;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.2s ease;
    }

    .btn-sf-3d:hover {
        background: #5b21b6;
        color: #ffffff !important;
        border-color: #5b21b6;
        transform: translateY(-2px);
    }

    /* 2. Menu Search & Category Filter Dock */
    .menu-filter-dock {
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.2);
        border-radius: 20px;
        padding: 14px 16px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.03);
        margin-bottom: 1.5rem;
    }

    .menu-search-box {
        display: flex;
        align-items: center;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 13px;
        padding: 4px 12px;
        transition: all 0.2s ease;
    }

    .menu-search-box:focus-within {
        background: #ffffff;
        border-color: #6d28d9;
        box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.1);
    }

    .menu-search-input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 0.88rem;
        color: #0f172a;
        padding: 6px 8px;
    }

    .menu-filter-scroll {
        display: flex;
        align-items: center;
        gap: 7px;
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
        border: 1.5px solid #e2e8f0;
        padding: 7px 15px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .btn-menu-filter-pill:hover {
        background: #f3e8ff;
        border-color: #c4b5fd;
        color: #4c1d95;
    }

    .btn-menu-filter-pill.active {
        background: linear-gradient(135deg, #5b21b6 0%, #4c1d95 100%);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 6px 16px rgba(91, 33, 182, 0.25);
    }

    /* 3. Appetizing Desktop Menu Cards (Inset Rounded Photo) */
    .culinary-menu-card-desktop {
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.22);
        border-radius: 20px;
        padding: 12px;
        height: 100%;
        display: flex;
        gap: 16px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .culinary-menu-card-desktop:hover {
        transform: translateY(-4px);
        border-color: #c4b5fd;
        box-shadow: 0 16px 36px rgba(76, 29, 149, 0.1);
    }

    .culinary-menu-card-desktop.is-disabled {
        opacity: 0.72;
    }

    .m-inset-thumb {
        width: 140px;
        min-width: 140px;
        height: 140px;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        background: #f1f5f9;
        cursor: pointer;
        align-self: center;
    }

    .m-inset-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .culinary-menu-card-desktop:hover .m-inset-thumb img {
        transform: scale(1.08);
    }

    .m-zoom-badge {
        position: absolute;
        bottom: 6px;
        right: 6px;
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(4px);
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .m-no-photo {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #f5f3ff 0%, #ecfdf5 100%);
        color: #6d28d9;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .m-card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 0;
        padding: 2px 4px 2px 0;
    }

    .m-card-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.06rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.3;
    }

    .m-type-badge {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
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
        border-top: 1px dashed #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .m-price-display {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.12rem;
        font-weight: 800;
        color: #059669;
    }

    .btn-add-order {
        background: linear-gradient(135deg, #5b21b6 0%, #4c1d95 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 12px;
        padding: 8px 16px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        box-shadow: 0 5px 14px rgba(91, 33, 182, 0.22);
        transition: all 0.2s ease;
    }

    .btn-add-order:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(91, 33, 182, 0.32);
    }

    .btn-add-order.wa-order {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 5px 14px rgba(16, 185, 129, 0.24);
    }

    .btn-add-order.wa-order:hover {
        box-shadow: 0 8px 18px rgba(16, 185, 129, 0.35);
    }

    /* 4. Mobile App-Style Menu Cards */
    .menu-card-mobile-accordion {
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.22);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
        transition: all 0.2s ease;
    }

    .mobile-menu-header {
        padding: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        user-select: none;
        background: #ffffff;
    }

    .mobile-menu-thumb {
        width: 54px;
        height: 54px;
        border-radius: 12px;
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
        width: 54px;
        height: 54px;
        border-radius: 12px;
        background: linear-gradient(135deg, #f5f3ff 0%, #ecfdf5 100%);
        color: #5b21b6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .mobile-menu-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.94rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
    }

    .mobile-menu-sub {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 4px;
    }

    .badge-mobile-type {
        font-size: 0.65rem;
        font-weight: 700;
        color: #92400e;
        background: #fef3c7;
        padding: 2px 7px;
        border-radius: 6px;
    }

    .badge-mobile-variant {
        font-size: 0.66rem;
        font-weight: 700;
        color: #5b21b6;
        background: #ede9fe;
        padding: 2px 7px;
        border-radius: 6px;
    }

    .mobile-menu-price {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 0.92rem;
        color: #059669;
    }

    .mobile-chevron {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #f8fafc;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        color: #64748b;
        transition: transform 0.25s ease, background 0.2s ease;
    }

    .mobile-chevron.rotate {
        transform: rotate(180deg);
        background: #ede9fe;
        color: #5b21b6;
    }

    .mobile-menu-collapse {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        background: #faf8ff;
    }

    .mobile-menu-collapse.open {
        border-top: 1px dashed #e2e8f0;
    }

    .mobile-menu-body {
        padding: 14px;
    }

    .mobile-photo-preview {
        position: relative;
        width: 100%;
        height: 190px;
        border-radius: 14px;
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
        .storefront-page-wrapper {
            padding: 0.75rem 0 3.5rem;
        }
        .storefront-hero-card {
            border-radius: 20px;
            margin-bottom: 1.5rem;
        }
        .storefront-banner {
            height: 128px;
        }
        .storefront-topbar {
            padding: 12px 14px;
        }
        .btn-glass-back {
            padding: 6px 13px;
            font-size: 0.76rem;
        }
        .storefront-status-pill {
            padding: 5px 11px;
            font-size: 0.68rem;
        }
        .storefront-body {
            padding: 0 16px 18px;
        }
        .storefront-avatar-wrap {
            margin-top: -46px;
            margin-bottom: 8px;
        }
        .storefront-avatar-box {
            width: 96px;
            height: 96px;
            border-radius: 20px;
            padding: 4px;
        }
        .storefront-avatar-inner {
            border-radius: 16px;
        }
        .storefront-title {
            font-size: 1.38rem;
        }
        .storefront-chips-row {
            gap: 6px;
            margin: 10px 0;
        }
        .sf-chip {
            font-size: 0.73rem;
            padding: 5px 10px;
        }
        .storefront-bio {
            font-size: 0.85rem;
            margin-bottom: 12px;
        }
        .storefront-cta-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            width: 100%;
        }
        .btn-sf-wa,
        .btn-sf-3d {
            justify-content: center;
            padding: 9px 10px;
            font-size: 0.78rem;
            border-radius: 11px;
            width: 100%;
        }
    }
</style>

<div class="storefront-page-wrapper">
    <div class="container">

        {{-- 1. STOREFRONT SHOWCASE HERO CARD --}}
        <div class="storefront-hero-card">
            <div class="storefront-banner">
                @if($coverImgUrl)
                    <div class="storefront-banner-blur" style="background-image: url('{{ $coverImgUrl }}')"></div>
                @endif
                <div class="storefront-banner-glow"></div>
                <div class="storefront-banner-pattern"></div>

                <div class="storefront-topbar">
                    <a href="{{ route('daftar.tenant') }}" class="btn-glass-back" onclick="if (document.referrer && document.referrer.includes(window.location.host)) { history.back(); return false; }">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Daftar Tenant</span>
                    </a>

                    <span class="storefront-status-pill {{ $isOpen ? 'open' : 'closed' }}">
                        <span class="status-live-dot"></span>
                        <span>{{ $isOpen ? 'Sedang Buka' : 'Sedang Tutup' }}</span>
                    </span>
                </div>
            </div>

            <div class="storefront-body">
                <div class="row align-items-end g-3">
                    <div class="col-md-auto text-center text-md-start">
                        <div class="storefront-avatar-wrap">
                            @if ($coverImgUrl)
                                <div class="storefront-avatar-box" onclick="openPhotoPreview('{{ $coverImgUrl }}', '{{ addslashes($tenant->nama_tenant) }}', 'Foto Profil Tenant • Kios {{ addslashes($tenant->kode_tenant ?? '-') }}')">
                                    <div class="storefront-avatar-inner">
                                        <img src="{{ $coverImgUrl }}" alt="{{ $tenant->nama_tenant }}"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="storefront-avatar-fallback" style="display: none;">{{ $initials }}</div>
                                    </div>
                                    <span class="avatar-zoom-pill" title="Perbesar Foto"><i class="bi bi-arrows-fullscreen"></i></span>
                                </div>
                            @else
                                <div class="storefront-avatar-box" style="cursor: default;">
                                    <div class="storefront-avatar-inner">
                                        <div class="storefront-avatar-fallback">{{ $initials }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md text-center text-md-start">
                        <div class="d-flex align-items-center justify-content-center justify-content-md-start flex-wrap gap-2 mb-1">
                            <h1 class="storefront-title">{{ $tenant->nama_tenant }}</h1>
                            <span class="verified-partner-pill">
                                <i class="bi bi-patch-check-fill"></i> Mitra Resmi
                            </span>
                        </div>

                        <div class="storefront-chips-row justify-content-center justify-content-md-start">
                            @if($tenant->kode_tenant)
                                <a href="{{ route('info.sewa') }}#denah-3d-section" class="sf-chip sf-chip-stand" title="Lihat posisi di Denah 3D">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <span>Kios <strong>{{ $tenant->kode_tenant }}</strong></span>
                                </a>
                            @endif
                            @if($tenant->nama_pemilik)
                                <span class="sf-chip sf-chip-owner">
                                    <i class="bi bi-person-heart"></i>
                                    <span>{{ $tenant->nama_pemilik }}</span>
                                </span>
                            @endif
                            <span class="sf-chip sf-chip-menus">
                                <i class="bi bi-journal-richtext"></i>
                                <span><strong>{{ $tenant->menus->count() }}</strong> Hidangan</span>
                            </span>
                        </div>

                        <p class="storefront-bio mx-auto mx-md-0">
                            @if ($isOpen)
                                Menyajikan hidangan segar setiap hari di Pakuan Food Court. Pilih menu favorit Anda di bawah untuk memesan langsung via WhatsApp atau kunjungi Kios <strong>{{ $tenant->kode_tenant }}</strong>.
                            @else
                                <span class="text-danger fw-bold"><i class="bi bi-clock-history me-1"></i>Saat ini tenant sedang tutup.</span> Anda tetap dapat menjelajahi katalog menu dan harga di bawah ini.
                            @endif
                        </p>

                        <div class="storefront-cta-group justify-content-center justify-content-md-start">
                            @if($rawPhone && $isWaActive)
                                <a href="https://wa.me/{{ $phone }}?text=Halo%20{{ urlencode($tenant->nama_tenant) }},%20saya%20ingin%20tanya%20menu%20dan%20memesan"
                                    target="_blank" class="btn-sf-wa">
                                    <i class="bi bi-whatsapp"></i>
                                    <span>Chat &amp; Pesan via WA</span>
                                </a>
                            @endif

                            <a href="{{ route('info.sewa') }}#denah-3d-section" class="btn-sf-3d">
                                <i class="bi bi-box-fill"></i>
                                <span>Lokasi di Denah 3D</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. MENU SECTION & FILTER DOCK --}}
        <div class="menu-section-block">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h2 class="h4 fw-bold text-dark m-0" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                        <i class="bi bi-stars text-warning me-1"></i>Katalog Menu ({{ $tenant->menus->count() }})
                    </h2>
                    <p class="text-secondary small m-0">Ketuk foto menu untuk memperbesar tampilan atau pilih opsi varian untuk memesan.</p>
                </div>
            </div>

            @if($tenant->menus->count() > 0)
                <div class="menu-filter-dock">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="menu-search-box">
                                <i class="bi bi-search text-primary"></i>
                                <input type="text" id="tenantMenuSearch" class="menu-search-input"
                                    placeholder="Cari menu di {{ $tenant->nama_tenant }}..."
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

                        {{-- 1. DESKTOP VIEW: Inset Rounded Photo Card --}}
                        <div class="culinary-menu-card-desktop d-none d-md-flex {{ !$isOpen ? 'is-disabled' : '' }}">
                            <div class="m-inset-thumb"
                                @if($menuImgUrl)
                                    onclick="openPhotoPreview('{{ $menuImgUrl }}', '{{ addslashes($menu->nama_menu) }}', '{{ addslashes($menu->deskripsi ?? $tenant->nama_tenant) }}')"
                                @endif>
                                @if ($menuImgUrl)
                                    <img src="{{ $menuImgUrl }}" alt="{{ $menu->nama_menu }}"
                                        loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}"
                                        decoding="async">
                                    <span class="m-zoom-badge"><i class="bi bi-zoom-in"></i> Foto</span>
                                @else
                                    <div class="m-no-photo">
                                        <i class="bi bi-cup-hot-fill"></i>
                                        <span style="font-size: 0.68rem; font-weight: 700; margin-top: 4px;">Hidangan</span>
                                    </div>
                                @endif
                            </div>

                            <div class="m-card-body">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <h3 class="m-card-title">{{ $menu->nama_menu }}</h3>
                                        <span class="m-type-badge">{{ $menu->jenis_menu ?? 'Menu' }}</span>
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
                                                    <i class="bi bi-palette-fill me-1"></i>{{ $rasaVariants->count() }} Rasa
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
                                        {{ Str::limit($menu->deskripsi ?? 'Hidangan spesial dari ' . $tenant->nama_tenant, 72) }}
                                    </p>
                                </div>

                                <div class="m-card-footer">
                                    <div class="m-price-display">
                                        @if($hasVariants)
                                            @if($minHarga == $maxHarga)
                                                Rp {{ number_format($minHarga, 0, ',', '.') }}
                                            @else
                                                <span class="d-block text-muted fw-normal" style="font-size: 0.68rem; line-height: 1;">Mulai dari</span>
                                                Rp {{ number_format($minHarga, 0, ',', '.') }}
                                            @endif
                                        @else
                                            Rp {{ number_format($menu->harga_menu ?? 0, 0, ',', '.') }}
                                        @endif
                                    </div>

                                    @if ($isOpen)
                                        @if($hasVariants)
                                            <button type="button" class="btn-add-order" onclick="openVariantModal({{ json_encode($menu) }})">
                                                <i class="bi bi-sliders"></i>
                                                <span>Pilih Opsi</span>
                                            </button>
                                        @elseif($rawPhone && $isWaActive)
                                            <a href="{{ $linkWa }}" target="_blank" class="btn-add-order wa-order">
                                                <i class="bi bi-whatsapp"></i>
                                                <span>+ Pesan</span>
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

                        {{-- 2. MOBILE VIEW: App-Style Card --}}
                        <div class="menu-card-mobile-accordion d-md-none {{ !$isOpen ? 'is-disabled' : '' }}">
                            <div class="mobile-menu-header" onclick="toggleMobileMenu({{ $menu->id }})">
                                <div class="d-flex align-items-center gap-2.5 flex-grow-1 min-w-0">
                                    @if($menuImgUrl)
                                        <div class="mobile-menu-thumb">
                                            <img src="{{ $menuImgUrl }}" alt="{{ $menu->nama_menu }}"
                                                loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}"
                                                decoding="async">
                                        </div>
                                    @else
                                        <div class="mobile-menu-icon">
                                            <i class="bi bi-cup-hot-fill"></i>
                                        </div>
                                    @endif
                                    <div class="text-truncate ms-1">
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
                                    <span class="mobile-chevron" id="chevron-{{ $menu->id }}">
                                        <i class="bi bi-chevron-down"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="mobile-menu-collapse" id="collapse-menu-{{ $menu->id }}">
                                <div class="mobile-menu-body">
                                    @if($menuImgUrl)
                                        <div class="mobile-photo-preview mb-3" onclick="openPhotoPreview('{{ $menuImgUrl }}', '{{ addslashes($menu->nama_menu) }}', '{{ addslashes($menu->deskripsi ?? $tenant->nama_tenant) }}')">
                                            <img data-src="{{ $menuImgUrl }}" alt="{{ $menu->nama_menu }}" decoding="async">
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
                                                <button type="button" onclick="event.stopPropagation(); openVariantModal({{ json_encode($menu) }})" class="btn-add-order">
                                                    <i class="bi bi-sliders"></i>
                                                    <span>Pilih Opsi</span>
                                                </button>
                                            @elseif($rawPhone && $isWaActive)
                                                <a href="{{ $linkWa }}" target="_blank" onclick="event.stopPropagation();" class="btn-add-order wa-order">
                                                    <i class="bi bi-whatsapp"></i>
                                                    <span>+ Pesan via WA</span>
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
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 py-1 fw-bold text-dark d-inline-flex align-items-center gap-1 flex-shrink-0" data-bs-dismiss="modal">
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
                <button type="button" class="btn btn-dark btn-sm rounded-pill px-4 py-2 fw-bold flex-shrink-0" data-bs-dismiss="modal">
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
                <span class="badge px-2.5 py-1 rounded-pill mb-1" style="font-size: 0.68rem; background: #ede9fe; color: #5b21b6; font-weight: 700;">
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

            <div class="d-flex justify-content-between align-items-center mb-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 14px;">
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
                <span id="vmTotalPrice" class="fw-bold" style="font-size: 1.2rem; color: #059669; line-height: 1.2;">Rp 0</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-light border rounded-pill px-3 py-2 fw-semibold small text-secondary" onclick="closeVariantModal()">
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
        border-radius: 22px;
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
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .variant-option-card.selected,
    .rasa-option-card.selected,
    .topping-option-card.checked {
        border-color: #5b21b6;
        background: #f5f3ff;
    }
    .btn-qty {
        width: 32px;
        height: 32px;
        border-radius: 50%;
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
        background: #5b21b6;
        color: #ffffff;
        border-color: #5b21b6;
    }
    .variant-modal-footer {
        padding: 14px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-radius: 0 0 22px 22px;
    }
    .btn-pesan-variant {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        border: none;
        padding: 9px 18px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.86rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    @media (max-width: 575.98px) {
        .variant-modal-overlay {
            padding: 0;
            align-items: flex-end;
        }
        .variant-modal-content {
            border-radius: 22px 22px 0 0;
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
            // Muat foto di dalam accordion hanya saat dibuka agar loading halaman awal instan
            const deferredImg = collapse.querySelector('img[data-src]');
            if (deferredImg && !deferredImg.getAttribute('src')) {
                deferredImg.setAttribute('src', deferredImg.getAttribute('data-src'));
            }
            collapse.classList.add('open');
            collapse.style.maxHeight = (collapse.scrollHeight + 220) + 'px';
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
                        <input type="radio" name="rasa_choice" value="${r.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #5b21b6; width: 16px; height: 16px;">
                        <span class="fw-bold text-dark" style="font-size: 0.88rem;">${r.nama_varian}</span>
                    </div>
                    <span class="fw-bold" style="color: #5b21b6; font-size: 0.84rem;">${priceLabel}</span>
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
                        <input type="radio" name="ukuran_choice" value="${v.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #5b21b6; width: 16px; height: 16px;">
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
                        <input type="radio" name="ukuran_choice" value="${v.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #5b21b6; width: 16px; height: 16px;">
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
