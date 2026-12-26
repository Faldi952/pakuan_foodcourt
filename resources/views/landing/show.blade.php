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

    @push('styles')
    <style>
        /* ========== TACTILE SOFT-3D STOREFRONT & MENU CATALOG ========== */
        .storefront-page-wrapper {
            background: #F6F3EC;
            color: #1C1917;
            padding: 1.5rem 0 5rem;
            min-height: calc(100vh - 80px);
            overflow-x: hidden;
        }

        /* 1. Storefront Showcase Hero Card (Tactile 3D) */
        .storefront-hero-card {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border: 1px solid #E5DDD0;
            border-radius: 26px;
            overflow: hidden;
            box-shadow:
                0 20px 44px -16px rgba(19, 42, 36, 0.2),
                0 5px 0 #DFD6C5,
                inset 0 1.5px 0 #FFFFFF;
            margin-bottom: 2.2rem;
        }

        .storefront-banner {
            position: relative;
            height: 170px;
            background: linear-gradient(148deg, #132A24 0%, #1C3E35 58%, #10241F 100%);
            overflow: hidden;
        }

        .storefront-banner-blur {
            position: absolute;
            inset: -20px;
            background-size: cover;
            background-position: center;
            filter: blur(22px) brightness(0.45) saturate(1.1);
            opacity: 0.65;
            pointer-events: none;
        }

        .storefront-banner-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(19, 42, 36, 0.45) 0%, rgba(19, 42, 36, 0.25) 45%, rgba(19, 42, 36, 0.72) 100%);
            pointer-events: none;
        }

        .storefront-banner-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 253, 249, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 253, 249, 0.05) 1px, transparent 1px);
            background-size: 32px 32px;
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
            background: linear-gradient(180deg, #FFFDF9 0%, #F1EAE0 100%);
            color: #132A24 !important;
            border: 1px solid rgba(255, 255, 255, 0.85);
            padding: 7px 15px;
            border-radius: 999px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.81rem;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22), 0 3px 0 #D4C8B5, inset 0 1px 0 #FFFFFF;
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.18s ease;
        }
        .btn-glass-back:hover {
            transform: translateY(-2px);
            color: #C25E28 !important;
            box-shadow: 0 9px 20px rgba(0, 0, 0, 0.26), 0 4px 0 #D4C8B5;
        }
        .btn-glass-back:active {
            transform: translateY(1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18), 0 1px 0 #D4C8B5;
        }

        .storefront-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.73rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
        }
        .storefront-status-pill.open {
            background: linear-gradient(180deg, #1E925C 0%, #157347 100%);
            color: #FFFDF9;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .storefront-status-pill.closed {
            background: linear-gradient(180deg, #DC2626 0%, #B91C1C 100%);
            color: #FFFDF9;
            border: 1px solid rgba(255, 255, 255, 0.28);
        }

        .status-live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #FFFDF9;
            animation: liveDotBlink 1.8s infinite;
        }

        @keyframes liveDotBlink {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.75); }
        }

        /* Storefront Body & Overlapping Tactile 3D Avatar */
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
            background: linear-gradient(180deg, #FFFFFF 0%, #F1EAE0 100%);
            border: 1px solid #E5DDD0;
            padding: 5px;
            box-shadow:
                0 16px 32px -10px rgba(19, 42, 36, 0.32),
                0 4px 0 #D8CEBC,
                inset 0 1px 0 #FFFFFF;
            position: relative;
            cursor: pointer;
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .storefront-avatar-box:hover {
            transform: translateY(-3px) scale(1.02);
        }

        .storefront-avatar-inner {
            width: 100%;
            height: 100%;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(148deg, #132A24 0%, #214B40 100%);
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
            color: #FFFDF9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 2.15rem;
        }

        .avatar-zoom-pill {
            position: absolute;
            bottom: -6px;
            right: -6px;
            background: linear-gradient(180deg, #DC763D 0%, #C25E28 100%);
            color: #FFFDF9;
            border: 2.5px solid #FFFDF9;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            box-shadow: 0 4px 10px rgba(194, 94, 40, 0.4);
        }

        .storefront-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.55rem, 3vw, 2.15rem);
            font-weight: 800;
            color: #132A24;
            letter-spacing: -0.025em;
            margin: 0;
            line-height: 1.2;
        }

        .verified-partner-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: linear-gradient(180deg, #FFF7F2 0%, #FDEEE4 100%);
            color: #A64B1C;
            border: 1px solid #F3D4C0;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.73rem;
            font-weight: 800;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        /* Sculpted Meta Chips */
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
            font-size: 0.79rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 0 rgba(28, 25, 23, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.85);
            transition: transform 0.16s ease;
        }
        .sf-chip:hover {
            transform: translateY(-1px);
        }
        .sf-chip-stand {
            background: linear-gradient(180deg, #FFFBEB 0%, #FEF3C7 100%);
            color: #92400E;
            border: 1px solid #FDE68A;
        }
        .sf-chip-owner {
            background: linear-gradient(180deg, #ECFDF5 0%, #DCFCE7 100%);
            color: #065F46;
            border: 1px solid #A7F3D0;
        }
        .sf-chip-menus {
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE9DC 100%);
            color: #132A24;
            border: 1px solid #DDD4C3;
        }

        .storefront-bio {
            color: #57534E;
            font-size: 0.91rem;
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
            background: linear-gradient(180deg, #229A63 0%, #187C4E 100%);
            color: #FFFDF9 !important;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            padding: 10px 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 18px -6px rgba(24, 124, 78, 0.45), 0 4px 0 #105535, inset 0 1px 0 rgba(255, 255, 255, 0.28);
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.18s ease;
        }
        .btn-sf-wa:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px -6px rgba(24, 124, 78, 0.52), 0 5px 0 #105535;
        }
        .btn-sf-wa:active {
            transform: translateY(2px);
            box-shadow: 0 2px 6px rgba(24, 124, 78, 0.35), 0 1px 0 #105535;
        }

        .btn-sf-3d {
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE8DB 100%);
            color: #132A24 !important;
            border: 1px solid #D8CEBC;
            border-radius: 14px;
            padding: 10px 18px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 4px 0 #CFC4B0, inset 0 1px 0 #FFFFFF;
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
        }
        .btn-sf-3d:hover {
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            color: #FFFDF9 !important;
            border-color: #132A24;
            transform: translateY(-2px);
            box-shadow: 0 5px 0 #091814;
        }
        .btn-sf-3d:active {
            transform: translateY(2px);
            box-shadow: 0 1px 0 #091814;
        }

        /* 2. Menu Section Header & Tactile 3D Filter Dock */
        .menu-section-head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .menu-head-icon-3d {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(155deg, #FFFFFF 0%, #ECE4D6 100%);
            border: 1px solid #FFFFFF;
            box-shadow: 0 6px 12px -4px rgba(28, 25, 23, 0.18), 0 2.5px 0 #D5C9B6, inset 0 1px 1px #FFFFFF;
        }
        .menu-head-icon-3d svg {
            width: 26px;
            height: 26px;
            display: block;
        }

        .menu-section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.25rem, 2.2vw, 1.55rem);
            font-weight: 800;
            color: #132A24;
            margin: 0;
        }
        .menu-section-sub {
            font-size: 0.84rem;
            color: #6B655D;
            margin: 2px 0 0;
        }

        .menu-filter-dock {
            background: linear-gradient(180deg, #FFFDF9 0%, #F5EFE4 100%);
            border: 1px solid #E5DDD0;
            border-radius: 22px;
            padding: 14px 16px;
            box-shadow:
                0 12px 26px -12px rgba(19, 42, 36, 0.14),
                0 4px 0 #DDD4C3,
                inset 0 1.5px 0 #FFFFFF;
            margin-bottom: 1.5rem;
        }

        .menu-search-box {
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border: 1.5px solid #DED6C6;
            border-radius: 13px;
            padding: 4px 12px;
            box-shadow: inset 0 2px 4px rgba(28, 25, 23, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .menu-search-box:focus-within {
            border-color: #132A24;
            box-shadow: 0 0 0 3px rgba(19, 42, 36, 0.1);
        }
        .menu-search-box i {
            color: #C25E28;
        }

        .menu-search-input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            min-width: 0;
            font-size: 0.88rem;
            font-weight: 600;
            color: #1C1917;
            padding: 6px 8px;
        }

        .menu-filter-scroll {
            display: flex;
            align-items: center;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 4px;
        }
        .menu-filter-scroll::-webkit-scrollbar {
            display: none;
        }

        .btn-menu-filter-pill {
            background: linear-gradient(180deg, #FFFFFF 0%, #F4EFE5 100%);
            color: #44403C;
            border: 1px solid #DFD6C5;
            padding: 7px 14px;
            border-radius: 999px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.79rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            flex-shrink: 0;
            box-shadow: 0 3px 0 #D8CEBC, inset 0 1px 0 #FFFFFF;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease, color 0.16s ease;
        }
        .btn-menu-filter-pill:hover {
            transform: translateY(-2px);
            border-color: #CBBFA8;
            color: #132A24;
        }
        .btn-menu-filter-pill:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #D8CEBC;
        }
        .btn-menu-filter-pill.active {
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            color: #FFFDF9;
            border-color: #132A24;
            box-shadow: 0 3px 0 #091814, inset 0 1px 0 rgba(255, 255, 255, 0.24);
        }

        /* 3. Desktop Tactile 3D Menu Cards */
        .culinary-menu-card-desktop {
            background: linear-gradient(180deg, #FFFDF9 0%, #F8F3EA 100%);
            border: 1px solid #E5DDD0;
            border-radius: 20px;
            padding: 13px;
            height: 100%;
            display: flex;
            gap: 16px;
            box-shadow:
                0 12px 26px -14px rgba(19, 42, 36, 0.16),
                0 4px 0 #DDD4C3,
                inset 0 1.5px 0 #FFFFFF;
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.24s ease, border-color 0.22s ease;
        }
        .culinary-menu-card-desktop:hover {
            transform: translateY(-4px);
            border-color: #CFC3AF;
            box-shadow:
                0 20px 36px -14px rgba(19, 42, 36, 0.24),
                0 6px 0 #D3C8B5,
                inset 0 1.5px 0 #FFFFFF;
        }
        .culinary-menu-card-desktop.is-disabled {
            opacity: 0.75;
        }

        .m-inset-thumb {
            width: 140px;
            min-width: 140px;
            height: 140px;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            background: #EFE9DC;
            cursor: pointer;
            align-self: center;
            border: 1px solid #E4DCCD;
        }
        .m-inset-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .culinary-menu-card-desktop:hover .m-inset-thumb img {
            transform: scale(1.07);
        }

        .m-zoom-badge {
            position: absolute;
            bottom: 6px;
            right: 6px;
            background: rgba(19, 42, 36, 0.86);
            color: #FFFDF9;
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
            background: linear-gradient(148deg, #132A24 0%, #214B40 100%);
            color: #F4A26B;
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
            font-size: 1.05rem;
            font-weight: 800;
            color: #132A24;
            margin: 0;
            line-height: 1.3;
        }

        .m-type-badge {
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .m-var-badge {
            font-size: 0.67rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
        }
        .m-var-rasa { background: #FFF7ED; color: #A64B1C; border: 1px solid #F3D4C0; }
        .m-var-ukuran { background: #E0F2FE; color: #0369A1; border: 1px solid #BAE6FD; }
        .m-var-topping { background: #DCFCE7; color: #065F46; border: 1px solid #A7F3D0; }

        .m-desc-text {
            font-size: 0.82rem;
            color: #6B655D;
            line-height: 1.5;
            margin: 6px 0 10px;
        }

        .m-card-footer {
            padding-top: 10px;
            border-top: 1px dashed #DFD6C5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .m-price-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.12rem;
            font-weight: 800;
            color: #157347;
        }

        .btn-add-order {
            background: linear-gradient(180deg, #DC763D 0%, #C25E28 100%);
            color: #FFFDF9 !important;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 8px 15px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.79rem;
            font-weight: 700;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            box-shadow: 0 3px 0 #8E3F16, inset 0 1px 0 rgba(255, 255, 255, 0.28);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .btn-add-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 0 #8E3F16, inset 0 1px 0 rgba(255, 255, 255, 0.34);
        }
        .btn-add-order:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #8E3F16;
        }

        .btn-add-order.wa-order {
            background: linear-gradient(180deg, #229A63 0%, #187C4E 100%);
            box-shadow: 0 3px 0 #105535, inset 0 1px 0 rgba(255, 255, 255, 0.28);
        }
        .btn-add-order.wa-order:hover {
            box-shadow: 0 5px 0 #105535, inset 0 1px 0 rgba(255, 255, 255, 0.34);
        }
        .btn-add-order.wa-order:active {
            box-shadow: 0 1px 0 #105535;
        }

        /* 4. Mobile Tactile 3D Accordion Menu Cards */
        .menu-card-mobile-accordion {
            background: linear-gradient(180deg, #FFFDF9 0%, #F8F3EA 100%);
            border: 1px solid #E5DDD0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow:
                0 10px 22px -12px rgba(19, 42, 36, 0.16),
                0 3px 0 #DDD4C3,
                inset 0 1px 0 #FFFFFF;
        }

        .mobile-menu-header {
            padding: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            cursor: pointer;
            user-select: none;
            background: transparent;
        }

        .mobile-menu-thumb {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            background: #EFE9DC;
            border: 1px solid #DFD5C5;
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
            background: linear-gradient(148deg, #132A24 0%, #214B40 100%);
            color: #F4A26B;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            box-shadow: 0 3px 0 #091814;
        }

        .mobile-menu-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.93rem;
            font-weight: 800;
            color: #132A24;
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
            color: #92400E;
            background: #FEF3C7;
            padding: 2px 7px;
            border-radius: 6px;
        }

        .badge-mobile-variant {
            font-size: 0.65rem;
            font-weight: 700;
            color: #A64B1C;
            background: #FFF7ED;
            border: 1px solid #F3D4C0;
            padding: 2px 7px;
            border-radius: 6px;
        }

        .mobile-menu-price {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 0.91rem;
            color: #157347;
        }

        .mobile-chevron {
            width: 28px;
            height: 28px;
            border-radius: 9px;
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE9DC 100%);
            border: 1px solid #DFD5C5;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.76rem;
            color: #57534E;
            box-shadow: 0 2px 0 #D8CEBC;
            transition: transform 0.24s ease, background 0.2s ease, color 0.2s ease;
        }
        .mobile-chevron.rotate {
            transform: rotate(180deg);
            background: #132A24;
            border-color: #132A24;
            color: #FFFDF9;
            box-shadow: none;
        }

        .mobile-menu-collapse {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            background: #F4EFE6;
        }
        .mobile-menu-collapse.open {
            border-top: 1px dashed #DDD4C3;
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
            background: #132A24;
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
            background: rgba(19, 42, 36, 0.88);
            color: #FFFDF9;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* Empty Menu Card */
        .menu-empty-card {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border: 1px solid #E5DDD0;
            border-radius: 22px;
            padding: 3rem 1.5rem;
            text-align: center;
            box-shadow: 0 12px 26px -12px rgba(19, 42, 36, 0.14), 0 4px 0 #DDD4C3;
        }

        /* 5. Photo Preview Modal */
        #photoPreviewModal {
            z-index: 2150 !important;
        }
        .sf-photo-modal-content {
            border: 1px solid #E5DDD0;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(19, 42, 36, 0.28);
        }
        .sf-photo-modal-bar {
            background: #FAF6EE;
            border-color: #EAE2D4 !important;
        }
        .photo-modal-img-wrap {
            background: #132A24;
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

        /* 6. Tactile 3D Variant Customization Modal */
        .variant-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(12, 27, 23, 0.68);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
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
            background: #FFFDF9;
            border: 1px solid #E5DDD0;
            border-radius: 24px;
            width: 100%;
            max-width: 480px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 24px 60px rgba(10, 24, 20, 0.36);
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
            background: #FAF6EE;
            border-bottom: 1px solid #EAE2D4;
        }
        .vm-eyebrow-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 5px;
            font-size: 0.67rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            background: #FFF7ED;
            color: #A64B1C;
            border: 1px solid #F3D4C0;
        }
        .btn-close-modal {
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE9DC 100%);
            border: 1px solid #DFD5C5;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            font-size: 1.25rem;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #44403C;
            cursor: pointer;
            box-shadow: 0 2px 0 #D6CBB8;
        }
        .btn-close-modal:hover {
            background: #132A24;
            border-color: #132A24;
            color: #FFFDF9;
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
            border-radius: 13px;
            border: 1.5px solid #E3DACB;
            background: #FFFFFF;
            cursor: pointer;
            box-shadow: 0 2px 0 #E5DDD0;
            transition: border-color 0.15s ease, background 0.15s ease, transform 0.15s ease;
        }
        .variant-option-card.selected,
        .rasa-option-card.selected,
        .topping-option-card.checked {
            border-color: #C25E28;
            background: #FFF7ED;
            box-shadow: 0 2px 0 #E2B394;
        }
        .vm-qty-box {
            background: #F6F2E9;
            border: 1px solid #E3DACB;
            border-radius: 14px;
            padding: 10px 14px;
        }
        .btn-qty {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid #D8CEBC;
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE9DC 100%);
            font-weight: 800;
            font-size: 1rem;
            color: #132A24;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 0 #D2C6B2;
        }
        .btn-qty:hover {
            background: #132A24;
            color: #FFFDF9;
            border-color: #132A24;
        }
        .vm-notes-input {
            border-radius: 12px;
            padding: 9px 12px;
            font-size: 0.84rem;
            border: 1.5px solid #DED6C6;
            background: #FFFFFF;
            color: #1C1917;
        }
        .vm-notes-input:focus {
            border-color: #132A24;
            box-shadow: 0 0 0 3px rgba(19, 42, 36, 0.1);
        }
        .variant-modal-footer {
            padding: 14px 20px;
            background: #FAF6EE;
            border-top: 1px solid #EAE2D4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border-radius: 0 0 24px 24px;
        }
        .btn-pesan-variant {
            background: linear-gradient(180deg, #229A63 0%, #187C4E 100%);
            color: #FFFDF9;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 9px 18px;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            box-shadow: 0 3px 0 #105535, inset 0 1px 0 rgba(255, 255, 255, 0.26);
        }
        .btn-pesan-variant:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #105535;
        }

        @media (max-width: 767.98px) {
            .storefront-page-wrapper {
                padding: 0.85rem 0 3.5rem;
            }
            .storefront-hero-card {
                border-radius: 20px;
                margin-bottom: 1.5rem;
            }
            .storefront-banner {
                height: 132px;
            }
            .storefront-topbar {
                padding: 12px 14px;
            }
            .btn-glass-back {
                padding: 6px 12px;
                font-size: 0.75rem;
            }
            .storefront-status-pill {
                padding: 5px 11px;
                font-size: 0.67rem;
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
                font-size: 0.72rem;
                padding: 5px 10px;
            }
            .storefront-bio {
                font-size: 0.84rem;
                margin-bottom: 12px;
            }
            .storefront-cta-group {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                width: 100%;
            }
            .btn-sf-wa,
            .btn-sf-3d {
                justify-content: center;
                padding: 9px 10px;
                font-size: 0.77rem;
                border-radius: 12px;
                width: 100%;
                min-width: 0;
            }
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
    @endpush

    <div class="storefront-page-wrapper">
        <div class="container">

            {{-- 1. STOREFRONT SHOWCASE HERO CARD (TACTILE 3D) --}}
            <div class="storefront-hero-card">
                <div class="storefront-banner">
                    @if($coverImgUrl)
                        <div class="storefront-banner-blur" style="background-image: url('{{ $coverImgUrl }}')"></div>
                    @endif
                    <div class="storefront-banner-scrim"></div>
                    <div class="storefront-banner-grid"></div>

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
                                        target="_blank" rel="noopener noreferrer" class="btn-sf-wa">
                                        <i class="bi bi-whatsapp"></i>
                                        <span>Chat &amp; Pesan via WA</span>
                                    </a>
                                @endif

                                <a href="{{ route('info.sewa') }}#denah-3d-section" class="btn-sf-3d">
                                    <i class="bi bi-box-seam-fill"></i>
                                    <span>Lokasi di Denah 3D</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. MENU SECTION & FILTER DOCK --}}
            <div class="menu-section-block">
                <div class="menu-section-head">
                    <span class="menu-head-icon-3d">
                        <svg width="26" height="26" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="show3d-menu-dome" x1="5" y1="7" x2="23" y2="20" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#F5A36A"/>
                                    <stop offset="100%" stop-color="#C25E28"/>
                                </linearGradient>
                                <linearGradient id="show3d-menu-tray" x1="4" y1="19" x2="24" y2="23" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#214B40"/>
                                    <stop offset="100%" stop-color="#132A24"/>
                                </linearGradient>
                            </defs>
                            <circle cx="14" cy="7.2" r="2" fill="#132A24"/>
                            <path d="M5.5 19C5.5 13.5 9.2 9.2 14 9.2C18.8 9.2 22.5 13.5 22.5 19H5.5Z" fill="url(#show3d-menu-dome)"/>
                            <path d="M9.2 13.8C10.4 12.2 12.1 11.2 14 11.1" stroke="rgba(255,255,255,0.6)" stroke-width="1.3" stroke-linecap="round"/>
                            <rect x="3.8" y="19" width="20.4" height="3.2" rx="1.6" fill="url(#show3d-menu-tray)"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="menu-section-title">Katalog Menu ({{ $tenant->menus->count() }})</h2>
                        <p class="menu-section-sub">Ketuk foto menu untuk memperbesar tampilan atau pilih opsi varian untuk memesan.</p>
                    </div>
                </div>

                @if($tenant->menus->count() > 0)
                    <div class="menu-filter-dock">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-5">
                                <div class="menu-search-box">
                                    <i class="bi bi-search"></i>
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

                            {{-- 1. DESKTOP VIEW: Tactile 3D Inset Photo Card --}}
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
                                            <span style="font-size: 0.68rem; font-weight: 700; margin-top: 4px; color: #F4EFE6;">Hidangan</span>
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
                                                    <span class="m-var-badge m-var-rasa">
                                                        <i class="bi bi-palette-fill me-1"></i>{{ $rasaVariants->count() }} Rasa
                                                    </span>
                                                @endif
                                                @if($allUkuranVariants->count() > 0)
                                                    <span class="m-var-badge m-var-ukuran">
                                                        {{ $allUkuranVariants->count() }} Ukuran
                                                    </span>
                                                @endif
                                                @if($toppingVariants->count() > 0)
                                                    <span class="m-var-badge m-var-topping">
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
                                                <a href="{{ $linkWa }}" target="_blank" rel="noopener noreferrer" class="btn-add-order wa-order">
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

                            {{-- 2. MOBILE VIEW: Tactile 3D Accordion Card --}}
                            <div class="menu-card-mobile-accordion d-md-none {{ !$isOpen ? 'is-disabled' : '' }}">
                                <div class="mobile-menu-header" onclick="toggleMobileMenu({{ $menu->id }})">
                                    <div class="d-flex align-items-center gap-2 flex-grow-1 min-w-0">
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
                                            <p class="small mb-3" style="color: #57534E;">{{ $menu->deskripsi }}</p>
                                        @endif

                                        <div class="d-flex justify-content-between align-items-center pt-2" style="border-top: 1px dashed #D8CEBC;">
                                            <div>
                                                <span class="d-block" style="font-size: 0.7rem; color: #78716C;">{{ $hasVariants ? 'Rentang Harga' : 'Harga Porsi' }}</span>
                                                <strong style="font-size: 0.98rem; color: #157347;">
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
                                                    <a href="{{ $linkWa }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation();" class="btn-add-order wa-order">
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
                            <div class="menu-empty-card">
                                <i class="bi bi-journal-x fs-1" style="color: #8A8175;"></i>
                                <h5 class="fw-bold mt-2 mb-1" style="color: #132A24;">Belum Ada Menu</h5>
                                <p class="text-muted small mb-0">Tenant ini belum menambahkan daftar menu.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    {{-- MODAL PREVIEW FOTO --}}
    <div class="modal fade" id="photoPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content sf-photo-modal-content">
                <div class="modal-header sf-photo-modal-bar border-bottom px-3 px-sm-4 py-3 d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <button type="button" class="btn-glass-back flex-shrink-0" style="padding: 5px 12px; font-size: 0.76rem;" data-bs-dismiss="modal">
                            <i class="bi bi-arrow-left"></i> <span>Kembali</span>
                        </button>
                        <h5 class="modal-title fw-bold m-0 text-truncate" id="photoModalTitle" style="font-size: 1rem; color: #132A24;">Preview Foto</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="photo-modal-img-wrap">
                        <img id="photoModalImg" src="" alt="Preview Foto">
                    </div>
                </div>
                <div class="modal-footer sf-photo-modal-bar border-top px-3 px-sm-4 py-3 d-flex align-items-center justify-content-between gap-2">
                    <p id="photoModalDesc" class="m-0 small text-secondary text-truncate"></p>
                    <button type="button" class="btn-sf-3d flex-shrink-0" style="padding: 7px 16px; font-size: 0.78rem;" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> <span>Tutup Foto</span>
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
                    <span class="vm-eyebrow-badge">KUSTOMISASI PESANAN</span>
                    <h4 id="vmMenuName" style="font-weight: 800; font-size: 1.2rem; color: #132A24; margin: 0;"></h4>
                    <p id="vmMenuDesc" class="text-muted small mb-0" style="font-size: 0.8rem; margin-top: 2px;"></p>
                </div>
                <button type="button" class="btn-close-modal" onclick="closeVariantModal()" title="Tutup">&times;</button>
            </div>

            <div class="variant-modal-body">
                <div id="vmImageContainer" class="mb-3 rounded-3 overflow-hidden" style="max-height: 160px; display: none;">
                    <img id="vmMenuImage" src="" alt="Menu Foto" style="width: 100%; height: 160px; object-fit: cover;">
                </div>

                <div id="vmRasaSection" class="mb-3" style="display: none;">
                    <label class="fw-bold d-flex justify-content-between align-items-center mb-1.5" style="font-size: 0.86rem; color: #132A24;">
                        <span><i class="bi bi-palette-fill me-1" style="color: #C25E28;"></i> 1. Pilih Varian Rasa:</span>
                        <span class="text-danger small fw-bold">*Wajib</span>
                    </label>
                    <div id="vmRasaOptions" class="variant-options-list"></div>
                </div>

                <div id="vmUkuranSection" class="mb-3" style="display: none;">
                    <label class="fw-bold d-flex justify-content-between align-items-center mb-1.5" style="font-size: 0.86rem; color: #132A24;">
                        <span><i class="bi bi-aspect-ratio me-1" style="color: #0284C7;"></i> 2. Pilih Ukuran / Porsi:</span>
                        <span class="text-danger small fw-bold">*Wajib</span>
                    </label>
                    <div id="vmUkuranOptions" class="variant-options-list"></div>
                </div>

                <div id="vmToppingSection" class="mb-3" style="display: none;">
                    <label class="fw-bold d-flex justify-content-between align-items-center mb-1.5" style="font-size: 0.86rem; color: #132A24;">
                        <span><i class="bi bi-plus-square-dotted me-1" style="color: #157347;"></i> 3. Topping Tambahan:</span>
                        <span class="text-muted small fw-normal">(Opsional)</span>
                    </label>
                    <div id="vmToppingOptions" class="variant-options-list"></div>
                </div>

                <div class="vm-qty-box d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="fw-bold d-block" style="font-size: 0.86rem; color: #132A24;">Jumlah Porsi</span>
                        <span class="small" style="font-size: 0.74rem; color: #6B655D;">Sesuaikan kuantitas</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn-qty" onclick="changeQty(-1)">-</button>
                        <span id="vmQtyDisplay" class="fw-bold" style="font-size: 1.05rem; min-width: 24px; text-align: center; color: #132A24;">1</span>
                        <button type="button" class="btn-qty" onclick="changeQty(1)">+</button>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="vmNotes" class="fw-bold d-block mb-1" style="font-size: 0.85rem; color: #132A24;">
                        Catatan Khusus (Opsional):
                    </label>
                    <input type="text" id="vmNotes" class="form-control form-control-sm vm-notes-input" placeholder="Contoh: Jangan pedas, es sedikit, kuah dipisah...">
                </div>
            </div>

            <div class="variant-modal-footer">
                <div>
                    <span class="d-block" style="font-size: 0.73rem; line-height: 1; color: #78716C;">Total Estimasi:</span>
                    <span id="vmTotalPrice" class="fw-bold" style="font-size: 1.2rem; color: #157347; line-height: 1.2;">Rp 0</span>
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
                        <button type="button" disabled class="btn-pesan-variant" style="background: #94a3b8; box-shadow: none; cursor: not-allowed;">
                            WA Nonaktif
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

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
                            <input type="radio" name="rasa_choice" value="${r.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #C25E28; width: 16px; height: 16px;">
                            <span class="fw-bold" style="font-size: 0.88rem; color: #132A24;">${r.nama_varian}</span>
                        </div>
                        <span class="fw-bold" style="color: #C25E28; font-size: 0.84rem;">${priceLabel}</span>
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
                            <input type="checkbox" id="chk-top-${t.id}" value="${t.id}" style="accent-color: #157347; width: 16px; height: 16px;">
                            <span class="fw-bold" style="font-size: 0.88rem; color: #132A24;">${t.nama_varian}</span>
                        </div>
                        <span class="fw-bold" style="font-size: 0.86rem; color: #157347;">+Rp ${new Intl.NumberFormat('id-ID').format(t.harga)}</span>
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
                            <input type="radio" name="ukuran_choice" value="${v.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #C25E28; width: 16px; height: 16px;">
                            <span class="fw-bold" style="font-size: 0.88rem; color: #132A24;">${v.nama_varian}</span>
                        </div>
                        <span class="fw-bold" style="font-size: 0.88rem; color: #157347;">Rp ${new Intl.NumberFormat('id-ID').format(v.harga)}</span>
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
                            <input type="radio" name="ukuran_choice" value="${v.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #C25E28; width: 16px; height: 16px;">
                            <span class="fw-bold" style="font-size: 0.88rem; color: #132A24;">${v.nama_varian}</span>
                        </div>
                        <span class="fw-bold" style="font-size: 0.88rem; color: #157347;">Rp ${new Intl.NumberFormat('id-ID').format(v.harga)}</span>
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
