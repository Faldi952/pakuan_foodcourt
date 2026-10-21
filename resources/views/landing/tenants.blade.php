@extends('landing.layout')
@section('title', 'Jelajahi Tenant & Menu - Pakuan Food Court')

@section('content')

@php
    $totalTenants = $tenants->count();
    $openTenantsCount = $tenants->filter(fn($t) => $t->is_open ?? false)->count();
    $totalMenusCount = $tenants->sum(fn($t) => $t->menus ? $t->menus->count() : 0);
@endphp

<style>
    /* ========== MODERN CULINARY APP DESIGN SYSTEM (TENANTS DIRECTORY) ========== */
    .culinary-page-wrapper {
        background: linear-gradient(180deg, #faf8f5 0%, #f8fafc 45%, #f4f1fa 100%);
        color: #1e293b;
        padding-bottom: 5rem;
        min-height: calc(100vh - 80px);
        overflow-x: hidden;
    }

    /* 1. Warm & Lively Culinary Hero Banner */
    .culinary-hero {
        position: relative;
        background: linear-gradient(135deg, #2e1065 0%, #4c1d95 48%, #065f46 100%);
        padding: 3.25rem 0 4.5rem;
        overflow: hidden;
        color: #ffffff;
    }

    .culinary-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 18% 22%, rgba(251, 191, 36, 0.22) 0%, transparent 45%),
            radial-gradient(circle at 85% 75%, rgba(16, 185, 129, 0.28) 0%, transparent 50%),
            radial-gradient(circle at 55% 15%, rgba(167, 139, 250, 0.22) 0%, transparent 45%);
        pointer-events: none;
    }

    .culinary-hero-pattern {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px);
        background-size: 24px 24px;
        opacity: 0.55;
        pointer-events: none;
    }

    .culinary-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #fef3c7;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 6px 16px;
        border-radius: 999px;
        margin-bottom: 1rem;
    }

    .culinary-headline {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: clamp(2rem, 4.2vw, 3rem);
        letter-spacing: -0.025em;
        color: #ffffff;
        line-height: 1.16;
        margin-bottom: 0.75rem;
    }

    .culinary-headline-accent {
        color: #fde68a;
        position: relative;
        display: inline-block;
    }

    .culinary-subheadline {
        color: rgba(255, 255, 255, 0.86);
        font-size: 1.02rem;
        line-height: 1.65;
        max-width: 580px;
        margin-bottom: 0;
    }

    /* Glass Hero Stats */
    .hero-stats-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: flex-start;
    }

    @media (min-width: 992px) {
        .hero-stats-group {
            justify-content: flex-end;
        }
    }

    .hero-stat-card {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 16px;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 130px;
    }

    .hero-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .stat-icon-amber {
        background: rgba(251, 191, 36, 0.22);
        color: #fde68a;
    }

    .stat-icon-emerald {
        background: rgba(16, 185, 129, 0.25);
        color: #6ee7b7;
    }

    .stat-icon-purple {
        background: rgba(196, 181, 253, 0.22);
        color: #ddd6fe;
    }

    .hero-stat-num {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.35rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.05;
        display: block;
    }

    .hero-stat-label {
        font-size: 0.74rem;
        color: rgba(255, 255, 255, 0.78);
        font-weight: 600;
    }

    /* 2. Floating Search & Category Dock */
    .culinary-search-dock-wrap {
        margin-top: -2.35rem;
        position: relative;
        z-index: 15;
    }

    .culinary-search-dock {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.1);
        border-radius: 22px;
        padding: 16px 18px;
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.08), 0 4px 12px rgba(81, 22, 208, 0.04);
    }

    .culinary-search-bar {
        display: flex;
        align-items: center;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 5px 6px 5px 16px;
        transition: all 0.25s ease;
    }

    .culinary-search-bar:focus-within {
        background: #ffffff;
        border-color: #6d28d9;
        box-shadow: 0 0 0 4px rgba(109, 40, 217, 0.1);
    }

    .c-search-icon {
        color: #6d28d9;
        font-size: 1.1rem;
        margin-right: 10px;
        flex-shrink: 0;
    }

    .c-search-input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 0.94rem;
        font-weight: 500;
        color: #0f172a;
        padding: 7px 0;
    }

    .c-search-input::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .c-search-clear {
        background: transparent;
        border: none;
        color: #94a3b8;
        padding: 4px 10px;
        font-size: 1rem;
        cursor: pointer;
        display: none;
        transition: color 0.15s ease;
    }

    .c-search-clear:hover {
        color: #ef4444;
    }

    .c-search-btn {
        background: linear-gradient(135deg, #5b21b6 0%, #4c1d95 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 9px 20px;
        font-size: 0.86rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 6px 16px rgba(91, 33, 182, 0.25);
        flex-shrink: 0;
    }

    .c-search-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(91, 33, 182, 0.35);
    }

    /* Category Pills with Colorful Icons */
    .culinary-category-scroll {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
        -webkit-overflow-scrolling: touch;
        padding-top: 14px;
        padding-bottom: 2px;
    }

    .culinary-category-scroll::-webkit-scrollbar {
        display: none;
    }

    .c-cat-pill {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        color: #334155;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 7px 15px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
        flex-shrink: 0;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .c-cat-pill .pill-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        transition: all 0.2s ease;
    }

    .c-cat-pill:hover {
        background: #f3e8ff;
        border-color: #c4b5fd;
        color: #4c1d95;
        transform: translateY(-2px);
    }

    .c-cat-pill.active {
        background: linear-gradient(135deg, #5b21b6 0%, #4c1d95 100%);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 8px 20px rgba(91, 33, 182, 0.25);
        transform: translateY(-1px);
    }

    .c-cat-pill.active .pill-icon {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }

    .c-cat-pill.pill-open.active {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        box-shadow: 0 8px 20px rgba(5, 150, 105, 0.28);
    }

    .live-pulse-green {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6);
        animation: pulseGreenDot 2s infinite;
    }

    .c-cat-pill.pill-open.active .live-pulse-green {
        background: #ffffff;
    }

    @keyframes pulseGreenDot {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6); }
        70% { box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
        100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    /* 3. Tenant Cards Grid Section */
    .culinary-grid-section {
        padding-top: 2rem;
    }

    .culinary-info-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 1.35rem;
    }

    .btn-denah-shortcut {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #ffffff;
        color: #4c1d95;
        border: 1px solid #ddd6fe;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(91, 33, 182, 0.06);
        transition: all 0.2s ease;
    }

    .btn-denah-shortcut:hover {
        background: #4c1d95;
        color: #ffffff;
        border-color: #4c1d95;
        transform: translateY(-1px);
    }

    /* Appetizing Tenant Card (Inset Rounded Image + Warm Chips) */
    .culinary-tenant-card {
        background: #ffffff;
        border: 1px solid rgba(148, 163, 184, 0.22);
        border-radius: 22px;
        padding: 10px;
        height: 100%;
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.04);
        transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        position: relative;
    }

    .culinary-tenant-card:hover {
        transform: translateY(-6px);
        border-color: #c4b5fd;
        box-shadow: 0 20px 42px rgba(76, 29, 149, 0.12);
        color: inherit;
    }

    .culinary-tenant-card.is-closed .c-card-media img {
        filter: grayscale(80%);
        opacity: 0.75;
    }

    .culinary-tenant-card.is-closed:hover .c-card-media img {
        filter: grayscale(15%);
        opacity: 0.95;
    }

    /* Inset Rounded Photo Container */
    .c-card-media {
        position: relative;
        padding-top: 66%;
        border-radius: 16px;
        overflow: hidden;
        background: linear-gradient(135deg, #2e1065 0%, #1e293b 100%);
    }

    .c-card-media img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .culinary-tenant-card:hover .c-card-media img {
        transform: scale(1.07);
    }

    .c-media-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.25) 0%, transparent 40%, rgba(15, 23, 42, 0.72) 100%);
        pointer-events: none;
    }

    .c-media-fallback {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #4c1d95 0%, #065f46 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        padding: 12px;
        text-align: center;
    }

    .c-fallback-avatar {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 1.25rem;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 6px;
    }

    /* Floating Badges inside Media */
    .c-badge-status {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 3;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .c-badge-status.open {
        background: rgba(5, 150, 105, 0.95);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.35);
    }

    .c-badge-status.closed {
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(8px);
        color: #f1f5f9;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .c-badge-stand {
        position: absolute;
        bottom: 10px;
        left: 10px;
        z-index: 3;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(8px);
        color: #1e293b;
        padding: 3px 10px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
    }

    .c-badge-menu-count {
        position: absolute;
        bottom: 10px;
        right: 10px;
        z-index: 3;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(8px);
        color: #fde68a;
        border: 1px solid rgba(253, 230, 138, 0.3);
        padding: 3px 9px;
        border-radius: 8px;
        font-size: 0.7rem;
        font-weight: 700;
    }

    /* Card Content */
    .c-card-body {
        padding: 12px 6px 6px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .c-card-category {
        font-size: 0.72rem;
        font-weight: 700;
        color: #6d28d9;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .c-card-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.08rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 8px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Appetizing Menu Preview Chips */
    .c-menu-chips-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-bottom: 12px;
    }

    .c-menu-chip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 7px;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .c-menu-chip-more {
        background: #fef3c7;
        border: 1px solid #fde68a;
        color: #92400e;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 3px 7px;
        border-radius: 7px;
    }

    /* Search Match Highlight */
    .menu-match-display {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        padding: 7px 10px;
        border-radius: 10px;
        margin-bottom: 10px;
        font-size: 0.74rem;
    }

    /* Card Footer */
    .c-card-footer {
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .c-btn-explore {
        background: #f5f3ff;
        color: #5b21b6;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s ease;
    }

    .culinary-tenant-card:hover .c-btn-explore {
        background: #5b21b6;
        color: #ffffff;
    }

    .c-btn-wa {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        text-decoration: none;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);
        transition: transform 0.2s ease;
    }

    .c-btn-wa:hover {
        transform: scale(1.08);
        color: #ffffff;
    }

    .c-btn-wa.disabled-wa {
        background: #e2e8f0;
        color: #94a3b8;
        box-shadow: none;
    }

    /* Empty State */
    .c-empty-state {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 3.5rem 1.5rem;
        text-align: center;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.03);
    }

    /* ========== RESPONSIVE MOBILE (APP-LIKE 2-COLUMN GRID) ========== */
    @media (max-width: 767.98px) {
        .culinary-hero {
            padding: 1.75rem 0 3.5rem;
        }
        .culinary-eyebrow {
            font-size: 0.7rem;
            padding: 4px 12px;
            margin-bottom: 0.65rem;
        }
        .culinary-headline {
            font-size: 1.65rem;
            margin-bottom: 0.5rem;
        }
        .culinary-subheadline {
            font-size: 0.88rem;
            line-height: 1.5;
        }
        .hero-stats-group {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            width: 100%;
        }
        .hero-stat-card {
            min-width: 0;
            padding: 10px;
            border-radius: 13px;
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
        }
        .hero-stat-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        .hero-stat-num {
            font-size: 1.1rem;
        }
        .hero-stat-label {
            font-size: 0.66rem;
        }
        .culinary-search-dock-wrap {
            margin-top: -2rem;
        }
        .culinary-search-dock {
            padding: 12px;
            border-radius: 18px;
        }
        .culinary-search-bar {
            padding: 3px 5px 3px 12px;
            border-radius: 12px;
        }
        .c-search-input {
            font-size: 0.85rem;
            padding: 6px 0;
        }
        .c-search-btn {
            padding: 7px 14px;
            font-size: 0.8rem;
            border-radius: 10px;
        }
        .culinary-category-scroll {
            padding-top: 10px;
            gap: 6px;
        }
        .c-cat-pill {
            padding: 5px 11px;
            font-size: 0.75rem;
        }
        .c-cat-pill .pill-icon {
            width: 20px;
            height: 20px;
            font-size: 0.72rem;
        }

        /* Compact 2-Column App Cards on Mobile */
        #tenantGrid {
            --bs-gutter-x: 0.65rem;
            --bs-gutter-y: 0.75rem;
        }
        .culinary-tenant-card {
            padding: 7px;
            border-radius: 16px;
        }
        .c-card-media {
            border-radius: 12px;
            padding-top: 64%;
        }
        .c-badge-status {
            top: 6px;
            left: 6px;
            padding: 3px 7px;
            font-size: 0.58rem;
        }
        .c-badge-stand {
            bottom: 6px;
            left: 6px;
            padding: 2px 7px;
            font-size: 0.62rem;
            border-radius: 6px;
        }
        .c-badge-menu-count {
            bottom: 6px;
            right: 6px;
            padding: 2px 6px;
            font-size: 0.6rem;
            border-radius: 6px;
        }
        .c-card-body {
            padding: 8px 4px 4px;
        }
        .c-card-category {
            font-size: 0.62rem;
        }
        .c-card-title {
            font-size: 0.88rem;
            margin-bottom: 6px;
        }
        .c-menu-chips-wrap {
            gap: 4px;
            margin-bottom: 8px;
        }
        .c-menu-chip {
            font-size: 0.64rem;
            padding: 2px 6px;
        }
        .c-menu-chip:nth-child(2) {
            display: none;
        }
        .c-menu-chip-more {
            font-size: 0.62rem;
            padding: 2px 5px;
        }
        .c-card-footer {
            padding-top: 7px;
        }
        .c-btn-explore {
            padding: 5px 9px;
            font-size: 0.7rem;
            border-radius: 8px;
        }
        .c-btn-wa {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            font-size: 0.85rem;
        }
    }
</style>

<div class="culinary-page-wrapper">
    {{-- 1. WARM CULINARY HERO BANNER --}}
    <header class="culinary-hero">
        <div class="culinary-hero-pattern"></div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-3 g-lg-4">
                <div class="col-lg-7">
                    <div class="culinary-eyebrow">
                        <i class="bi bi-stars"></i>
                        <span>Eksplorasi Kuliner Pakuan Food Court</span>
                    </div>
                    <h1 class="culinary-headline">
                        Temukan <span class="culinary-headline-accent">Tenant &amp; Hidangan</span> Favoritmu
                    </h1>
                    <p class="culinary-subheadline">
                        Dari makanan berat yang mengenyangkan, jajanan hangat, hingga minuman segar—pilih tenant di bawah untuk melihat daftar menu lengkap dan pesan langsung.
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-stats-group">
                        <div class="hero-stat-card">
                            <div class="hero-stat-icon stat-icon-amber">
                                <i class="bi bi-shop"></i>
                            </div>
                            <div>
                                <span class="hero-stat-num">{{ $totalTenants }}</span>
                                <span class="hero-stat-label">Tenant Aktif</span>
                            </div>
                        </div>
                        <div class="hero-stat-card">
                            <div class="hero-stat-icon stat-icon-emerald">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>
                            <div>
                                <span class="hero-stat-num">{{ $openTenantsCount }}</span>
                                <span class="hero-stat-label">Sedang Buka</span>
                            </div>
                        </div>
                        <div class="hero-stat-card">
                            <div class="hero-stat-icon stat-icon-purple">
                                <i class="bi bi-cup-hot-fill"></i>
                            </div>
                            <div>
                                <span class="hero-stat-num">{{ $totalMenusCount }}+</span>
                                <span class="hero-stat-label">Pilihan Menu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- 2. FLOATING SEARCH & CATEGORY FILTER DOCK --}}
    <div class="container culinary-search-dock-wrap">
        <div class="culinary-search-dock">
            <div class="culinary-search-bar">
                <i class="bi bi-search c-search-icon"></i>
                <input type="text" class="c-search-input" id="searchInput"
                    placeholder="Lagi pengen makan apa hari ini? Cari menu atau nama tenant...">
                <button type="button" class="c-search-clear" id="clearSearchBtn" onclick="clearTenantSearch()" title="Hapus pencarian">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
                <button type="button" class="c-search-btn" id="searchBtn" onclick="window.runTenantFilter()">
                    <span>Cari</span>
                    <i class="bi bi-arrow-right d-none d-sm-inline"></i>
                </button>
            </div>

            <div class="culinary-category-scroll">
                <button type="button" class="c-cat-pill active" onclick="setFilterCategory('all', this)">
                    <span class="pill-icon" style="background: #ede9fe; color: #5b21b6;"><i class="bi bi-grid-fill"></i></span>
                    <span>Semua Tenant ({{ $totalTenants }})</span>
                </button>
                <button type="button" class="c-cat-pill pill-open" onclick="setFilterCategory('buka', this)">
                    <span class="live-pulse-green"></span>
                    <span>Sedang Buka ({{ $openTenantsCount }})</span>
                </button>
                <button type="button" class="c-cat-pill" onclick="setFilterCategory('makanan berat', this)">
                    <span class="pill-icon" style="background: #fef3c7; color: #d97706;"><i class="bi bi-egg-fried"></i></span>
                    <span>Makanan Berat</span>
                </button>
                <button type="button" class="c-cat-pill" onclick="setFilterCategory('minuman', this)">
                    <span class="pill-icon" style="background: #e0f2fe; color: #0284c7;"><i class="bi bi-cup-straw"></i></span>
                    <span>Minuman Segar</span>
                </button>
                <button type="button" class="c-cat-pill" onclick="setFilterCategory('makanan ringan', this)">
                    <span class="pill-icon" style="background: #fce7f3; color: #db2777;"><i class="bi bi-cookie"></i></span>
                    <span>Camilan &amp; Snack</span>
                </button>
            </div>
        </div>
    </div>

    {{-- 3. TENANT CARDS GRID --}}
    <section class="culinary-grid-section">
        <div class="container">
            <div class="culinary-info-bar">
                <p class="m-0 small text-secondary fw-semibold" id="tenantResultCounter">
                    Menampilkan <strong class="text-dark">{{ $totalTenants }}</strong> tenant pilihan
                </p>
                <a href="{{ route('info.sewa') }}#denah-3d-section" class="btn-denah-shortcut">
                    <i class="bi bi-box-fill"></i>
                    <span>Lihat Posisi Kios di Denah 3D</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="row g-3 g-md-4" id="tenantGrid">
                @forelse($tenants as $tenant)
                    @php
                        $menuNames = $tenant->menus->pluck('nama_menu');
                        $menuList = $menuNames->implode(', ');
                        $topMenus = $menuNames->take(2);
                        $menuCount = $menuNames->count();
                        $extraMenuCount = max(0, $menuCount - 2);

                        $allJenisMenu = $tenant->menus->pluck('jenis_menu')->filter()->unique()->implode(', ');
                        $allKategoriMenu = $tenant->menus->pluck('kategori_menu')->filter()->unique()->implode(', ');
                        $firstMenu = $tenant->menus->first();
                        $firstCategory = 'Kuliner Pilihan';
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

                        <a href="{{ route('tenant.show', $tenant->id) }}" class="culinary-tenant-card {{ !$isOpen ? 'is-closed' : '' }}">
                            <div class="c-card-media">
                                @if ($tenant->foto_tenant_path)
                                    <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}"
                                        alt="{{ $tenant->nama_tenant }}"
                                        loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}"
                                        fetchpriority="{{ $loop->index < 4 ? 'high' : 'auto' }}"
                                        decoding="async"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="c-media-fallback" style="display: none;">
                                        <div class="c-fallback-avatar">{{ $initials }}</div>
                                        <span class="small opacity-75">{{ $tenant->nama_tenant }}</span>
                                    </div>
                                @else
                                    <div class="c-media-fallback">
                                        <div class="c-fallback-avatar">{{ $initials }}</div>
                                        <span class="small opacity-75">Pakuan Food Court</span>
                                    </div>
                                @endif
                                <div class="c-media-scrim"></div>

                                <span class="c-badge-status {{ $isOpen ? 'open' : 'closed' }}">
                                    <i class="bi {{ $isOpen ? 'bi-check-circle-fill' : 'bi-clock-fill' }}"></i>
                                    {{ $isOpen ? 'Buka' : 'Tutup' }}
                                </span>

                                @if($tenant->kode_tenant)
                                    <span class="c-badge-stand">
                                        <i class="bi bi-geo-alt-fill text-danger"></i> {{ $tenant->kode_tenant }}
                                    </span>
                                @endif

                                <span class="c-badge-menu-count">
                                    <i class="bi bi-journal-richtext me-1"></i>{{ $menuCount }} Menu
                                </span>
                            </div>

                            <div class="c-card-body">
                                <div class="c-card-category">
                                    <i class="bi bi-stars"></i>
                                    <span>{{ $firstCategory }}</span>
                                </div>

                                <h2 class="c-card-title" title="{{ $tenant->nama_tenant }}">{{ $tenant->nama_tenant }}</h2>

                                {{-- Appetizing Menu Chips --}}
                                <div class="c-menu-chips-wrap">
                                    @forelse($topMenus as $mName)
                                        <span class="c-menu-chip">{{ Str::limit($mName, 18) }}</span>
                                    @empty
                                        <span class="c-menu-chip text-muted">Klik untuk lihat katalog</span>
                                    @endforelse
                                    @if($extraMenuCount > 0)
                                        <span class="c-menu-chip-more">+{{ $extraMenuCount }} lainnya</span>
                                    @endif
                                </div>

                                <div class="menu-match-display" style="display: none;">
                                    <div class="fw-bold mb-0.5"><i class="bi bi-check2-circle me-1"></i>Tersedia di sini:</div>
                                    <div class="matched-items fw-semibold"></div>
                                </div>

                                <div class="c-card-footer">
                                    <span class="c-btn-explore">
                                        <span>Lihat Menu</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </span>

                                    @if($phone && $isWaActive)
                                        <object class="wa-object">
                                            <a href="https://wa.me/{{ $phone }}?text={{ $isOpen ? 'Halo%20' . urlencode($tenant->nama_tenant) . ',%20saya%20ingin%20memesan%20menu' : 'Halo%20' . urlencode($tenant->nama_tenant) . ',%20apakah%20toko%20sudah%20buka?' }}"
                                                class="c-btn-wa wa-dynamic-link {{ !$isOpen ? 'disabled-wa' : '' }}"
                                                target="_blank"
                                                title="{{ $isOpen ? 'Pesan via WhatsApp' : 'Tenant Sedang Tutup' }}">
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
                        <div class="c-empty-state">
                            <i class="bi bi-shop fs-1 text-secondary"></i>
                            <h4 class="fw-bold text-dark mt-2 mb-1">Belum Ada Tenant Aktif</h4>
                            <p class="text-secondary small mb-0">Saat ini belum ada data tenant yang terdaftar.</p>
                        </div>
                    </div>
                @endforelse

                <div class="col-12" id="noResults" style="display: none;">
                    <div class="c-empty-state">
                        <i class="bi bi-search fs-1 text-secondary"></i>
                        <h5 class="fw-bold text-dark mt-2 mb-1">Menu atau Tenant Tidak Ditemukan</h5>
                        <p class="text-secondary small mb-3">
                            Tidak ada hasil yang cocok untuk "<strong id="searchKeyword" class="text-dark"></strong>".
                        </p>
                        <button type="button" class="btn btn-dark btn-sm rounded-pill px-4 py-2 fw-bold" onclick="resetAllTenantFilters()">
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
        document.querySelectorAll('.c-cat-pill').forEach(b => b.classList.remove('active'));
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
        const firstPill = document.querySelector('.c-cat-pill');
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
                resultCounter.innerHTML = `Menampilkan <strong class="text-dark">${visibleCount}</strong> dari {{ $totalTenants }} tenant pilihan`;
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
