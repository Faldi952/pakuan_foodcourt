@extends('landing.layout')
@section('title', 'Jelajahi Tenant & Menu - Pakuan Food Court')

@section('content')
    @php
        $totalTenants = $tenants->count();
        $openTenantsCount = $tenants->filter(fn($t) => $t->is_open ?? false)->count();
        $totalMenusCount = $tenants->sum(fn($t) => $t->menus ? $t->menus->count() : 0);
    @endphp

    @push('styles')
    <style>
        /* ========== TACTILE SOFT-3D CULINARY DIRECTORY (TENANTS & MENU) ========== */
        .culinary-page-wrapper {
            background: #F6F3EC;
            color: #1C1917;
            padding-bottom: 5rem;
            min-height: calc(100vh - 80px);
            overflow-x: hidden;
        }

        /* 1. Warm Architectural Emerald Hero */
        .culinary-hero {
            position: relative;
            background: linear-gradient(148deg, #132A24 0%, #1C3E35 58%, #10241F 100%);
            padding: 3.1rem 0 5rem;
            overflow: hidden;
            color: #FFFDF9;
            border-bottom: 1px solid rgba(255, 253, 249, 0.08);
        }

        .culinary-hero-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 253, 249, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 253, 249, 0.04) 1px, transparent 1px);
            background-size: 36px 36px;
            mask-image: radial-gradient(ellipse at 72% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse at 72% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            pointer-events: none;
        }

        .culinary-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 253, 249, 0.1);
            border: 1px solid rgba(255, 253, 249, 0.18);
            color: #F4EFE6;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            padding: 6px 15px;
            border-radius: 999px;
            margin-bottom: 1rem;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }

        .culinary-eyebrow-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #F5A36A;
            box-shadow: 0 0 0 4px rgba(245, 163, 106, 0.25);
        }

        .culinary-headline {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(1.9rem, 4vw, 2.9rem);
            letter-spacing: -0.028em;
            color: #FFFDF9 !important;
            line-height: 1.16;
            margin-bottom: 0.75rem;
        }

        .culinary-headline-accent {
            color: #F4A26B;
        }

        .culinary-subheadline {
            color: rgba(246, 243, 236, 0.82);
            font-size: 0.98rem;
            line-height: 1.65;
            max-width: 575px;
            margin-bottom: 0;
        }

        /* Tactile 3D Hero Stats */
        .hero-stats-group {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            width: 100%;
        }

        .hero-stat-card {
            min-width: 0;
            width: 100%;
            background: linear-gradient(165deg, rgba(255, 253, 249, 0.14) 0%, rgba(12, 29, 24, 0.65) 100%);
            border: 1px solid rgba(255, 253, 249, 0.18);
            border-radius: 18px;
            padding: 14px 14px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 9px;
            box-shadow:
                0 14px 26px -12px rgba(4, 14, 11, 0.6),
                0 4px 0 rgba(8, 22, 18, 0.65),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.22);
            transition: transform 0.22s ease;
        }
        .hero-stat-card:hover {
            transform: translateY(-2px);
        }

        .hero-stat-icon-3d {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(155deg, rgba(255, 253, 249, 0.2) 0%, rgba(255, 253, 249, 0.08) 100%);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow:
                0 5px 10px -4px rgba(0, 0, 0, 0.35),
                0 2px 0 rgba(6, 17, 14, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }
        .hero-stat-icon-3d svg {
            width: 24px;
            height: 24px;
            display: block;
            filter: drop-shadow(0 1.5px 2px rgba(0, 0, 0, 0.28));
        }

        .hero-stat-num {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.38rem;
            font-weight: 800;
            color: #FFFDF9;
            line-height: 1.05;
            display: block;
        }

        .hero-stat-label {
            font-size: 0.72rem;
            color: rgba(246, 243, 236, 0.78);
            font-weight: 700;
            display: block;
            margin-top: 2px;
        }

        /* 2. Floating Tactile 3D Search & Category Dock */
        .culinary-search-dock-wrap {
            margin-top: -2.7rem;
            position: relative;
            z-index: 15;
        }

        .culinary-search-dock {
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.98) 0%, rgba(243, 237, 226, 0.98) 100%);
            border: 1px solid rgba(255, 255, 255, 0.92);
            border-radius: 24px;
            padding: 16px 18px;
            box-shadow:
                0 20px 42px -14px rgba(19, 42, 36, 0.2),
                0 5px 0 #DDD4C3,
                inset 0 1.5px 0 #FFFFFF;
        }

        .culinary-search-bar {
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border: 1.5px solid #DED6C6;
            border-radius: 16px;
            padding: 5px 6px 5px 16px;
            box-shadow: inset 0 2px 4px rgba(28, 25, 23, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .culinary-search-bar:focus-within {
            border-color: #132A24;
            box-shadow: 0 0 0 3px rgba(19, 42, 36, 0.1), inset 0 1px 2px rgba(28, 25, 23, 0.03);
        }

        .c-search-icon {
            color: #C25E28;
            font-size: 1.05rem;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .c-search-input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            min-width: 0;
            font-size: 0.92rem;
            font-weight: 600;
            color: #1C1917;
            padding: 7px 0;
        }

        .c-search-input::placeholder {
            color: #8A8175;
            font-weight: 500;
        }

        .c-search-clear {
            background: transparent;
            border: none;
            color: #8A8175;
            padding: 4px 10px;
            font-size: 1rem;
            cursor: pointer;
            display: none;
            transition: color 0.15s ease;
        }
        .c-search-clear:hover {
            color: #DC2626;
        }

        .c-search-btn {
            background: linear-gradient(180deg, #DC763D 0%, #C25E28 100%);
            color: #FFFDF9;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 9px 18px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 3px 0 #8E3F16, inset 0 1px 0 rgba(255, 255, 255, 0.3);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
            flex-shrink: 0;
        }
        .c-search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 0 #8E3F16, inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .c-search-btn:active {
            transform: translateY(2px);
            box-shadow: 0 1px 0 #8E3F16;
        }

        /* Tactile 3D Category Pills */
        .culinary-category-scroll {
            display: flex;
            align-items: center;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            padding-top: 14px;
            padding-bottom: 5px;
        }
        .culinary-category-scroll::-webkit-scrollbar {
            display: none;
        }

        .c-cat-pill {
            background: linear-gradient(180deg, #FFFFFF 0%, #F4EFE5 100%);
            border: 1px solid #DFD6C5;
            color: #44403C;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.81rem;
            font-weight: 700;
            padding: 7px 14px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
            flex-shrink: 0;
            cursor: pointer;
            box-shadow: 0 3px 0 #D8CEBC, inset 0 1px 0 #FFFFFF;
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.18s ease, background 0.18s ease, color 0.18s ease;
        }

        .c-cat-pill .pill-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
        }
        .pill-icon-all { background: #EFE9DC; color: #132A24; }
        .pill-icon-heavy { background: #FEF3C7; color: #B45309; }
        .pill-icon-drink { background: #E0F2FE; color: #0369A1; }
        .pill-icon-snack { background: #FFEDD5; color: #C25E28; }

        .c-cat-pill:hover {
            transform: translateY(-2px);
            border-color: #CBBFA8;
            color: #132A24;
            box-shadow: 0 5px 0 #D2C6B2, inset 0 1px 0 #FFFFFF;
        }
        .c-cat-pill:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #D8CEBC;
        }

        .c-cat-pill.active {
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            color: #FFFDF9;
            border-color: rgba(255, 255, 255, 0.18);
            box-shadow: 0 3px 0 #091814, inset 0 1px 0 rgba(255, 255, 255, 0.25);
            transform: translateY(-1px);
        }
        .c-cat-pill.active .pill-icon {
            background: rgba(255, 253, 249, 0.18);
            color: #FFFDF9;
        }

        .c-cat-pill.pill-open.active {
            background: linear-gradient(180deg, #1E925C 0%, #157347 100%);
            box-shadow: 0 3px 0 #0D4B2E, inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }

        .live-pulse-green {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.24);
        }
        .c-cat-pill.pill-open.active .live-pulse-green {
            background: #FFFDF9;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.28);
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

        .tenant-counter-text {
            margin: 0;
            font-size: 0.86rem;
            font-weight: 600;
            color: #6B655D;
        }
        .tenant-counter-text strong {
            color: #132A24;
        }

        .btn-denah-shortcut {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: linear-gradient(180deg, #FFFDF9 0%, #F1EAE0 100%);
            color: #132A24 !important;
            border: 1px solid #DDD4C3;
            padding: 8px 15px;
            border-radius: 999px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.79rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 3px 0 #D5C9B6, inset 0 1px 0 #FFFFFF;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease, color 0.18s ease;
        }
        .btn-denah-shortcut:hover {
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            color: #FFFDF9 !important;
            border-color: #132A24;
            transform: translateY(-2px);
            box-shadow: 0 4px 0 #091814;
        }
        .btn-denah-shortcut:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #091814;
        }

        /* Tactile 3D Culinary Tenant Card */
        .culinary-tenant-card {
            background: linear-gradient(180deg, #FFFDF9 0%, #F8F3EA 100%);
            border: 1px solid #E5DDD0;
            border-radius: 22px;
            padding: 10px;
            height: 100%;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
            box-shadow:
                0 14px 28px -14px rgba(19, 42, 36, 0.16),
                0 4px 0 #DDD4C3,
                inset 0 1.5px 0 #FFFFFF;
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.24s ease, border-color 0.22s ease;
            position: relative;
        }
        .culinary-tenant-card:hover {
            transform: translateY(-5px);
            border-color: #CFC3AF;
            box-shadow:
                0 22px 38px -14px rgba(19, 42, 36, 0.24),
                0 6px 0 #D3C8B5,
                inset 0 1.5px 0 #FFFFFF;
            color: inherit;
        }

        .culinary-tenant-card.is-closed .c-card-media img {
            filter: grayscale(78%);
            opacity: 0.78;
        }
        .culinary-tenant-card.is-closed:hover .c-card-media img {
            filter: grayscale(15%);
            opacity: 0.96;
        }

        /* Inset Rounded Photo Container */
        .c-card-media {
            position: relative;
            padding-top: 66%;
            border-radius: 15px;
            overflow: hidden;
            background: linear-gradient(148deg, #132A24 0%, #1F453B 100%);
        }

        .c-card-media img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .culinary-tenant-card:hover .c-card-media img {
            transform: scale(1.06);
        }

        .c-media-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(19, 42, 36, 0.26) 0%, transparent 42%, rgba(19, 42, 36, 0.76) 100%);
            pointer-events: none;
        }

        .c-media-fallback {
            position: absolute;
            inset: 0;
            background: linear-gradient(148deg, #132A24 0%, #214B40 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #FFFDF9;
            padding: 12px;
            text-align: center;
        }

        .c-fallback-avatar {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: rgba(255, 253, 249, 0.16);
            border: 1px solid rgba(255, 253, 249, 0.28);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            color: #FFFDF9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 6px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.28);
        }

        /* Floating Badges inside Media */
        .c-badge-status {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 3;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.67rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .c-badge-status.open {
            background: linear-gradient(180deg, #1E925C 0%, #157347 100%);
            color: #FFFDF9;
            box-shadow: 0 4px 10px rgba(21, 115, 71, 0.42);
        }
        .c-badge-status.closed {
            background: rgba(28, 25, 23, 0.85);
            color: #F4EFE6;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .c-badge-stand {
            position: absolute;
            bottom: 10px;
            left: 10px;
            z-index: 3;
            background: rgba(255, 253, 249, 0.94);
            color: #132A24;
            padding: 3px 9px;
            border-radius: 8px;
            font-size: 0.71rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18);
        }
        .c-badge-stand i {
            color: #C25E28;
        }

        .c-badge-menu-count {
            position: absolute;
            bottom: 10px;
            right: 10px;
            z-index: 3;
            background: rgba(19, 42, 36, 0.86);
            color: #F8C49E;
            border: 1px solid rgba(244, 162, 107, 0.34);
            padding: 3px 9px;
            border-radius: 8px;
            font-size: 0.69rem;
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
            font-size: 0.7rem;
            font-weight: 800;
            color: #C25E28;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 3px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .c-card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.05rem;
            font-weight: 800;
            color: #132A24;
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
            background: #FFFFFF;
            border: 1px solid #E4DCCD;
            color: #44403C;
            font-size: 0.71rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 7px;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .c-menu-chip-more {
            background: #FFF7ED;
            border: 1px solid #FED7AA;
            color: #9A3412;
            font-size: 0.69rem;
            font-weight: 700;
            padding: 3px 7px;
            border-radius: 7px;
        }

        /* Search Match Highlight */
        .menu-match-display {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
            padding: 7px 10px;
            border-radius: 10px;
            margin-bottom: 10px;
            font-size: 0.74rem;
        }

        /* Card Footer */
        .c-card-footer {
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px dashed #DFD6C5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .c-btn-explore {
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE9DC 100%);
            border: 1px solid #DDD4C3;
            color: #132A24;
            padding: 6px 12px;
            border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.76rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 2px 0 #D4C8B5;
            transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .culinary-tenant-card:hover .c-btn-explore {
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            border-color: #132A24;
            color: #FFFDF9;
            box-shadow: 0 2px 0 #091814;
        }

        .c-btn-wa {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(180deg, #229A63 0%, #187C4E 100%);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #FFFDF9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.96rem;
            text-decoration: none;
            box-shadow: 0 3px 0 #105535, inset 0 1px 0 rgba(255, 255, 255, 0.25);
            transition: transform 0.18s ease;
        }
        .c-btn-wa:hover {
            transform: translateY(-1px) scale(1.04);
            color: #FFFDF9;
        }
        .c-btn-wa.disabled-wa {
            background: #E7E1D6;
            border-color: #D6CEC0;
            color: #8A8175;
            box-shadow: 0 2px 0 #CFC6B6;
        }

        /* Empty State */
        .c-empty-state {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border: 1px solid #E5DDD0;
            border-radius: 22px;
            padding: 3.2rem 1.5rem;
            text-align: center;
            box-shadow: 0 12px 26px -12px rgba(19, 42, 36, 0.14), 0 4px 0 #DDD4C3;
        }
        .c-empty-icon-3d {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            margin: 0 auto 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #132A24;
            background: linear-gradient(155deg, #FFFFFF 0%, #ECE4D6 100%);
            border: 1px solid #DFD5C5;
            box-shadow: 0 4px 0 #D4C8B5;
        }

        .btn-reset-tenant-3d {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 12px;
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            color: #FFFDF9;
            border: 1px solid rgba(255, 255, 255, 0.18);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            box-shadow: 0 3px 0 #091814;
        }

        /* ========== RESPONSIVE MOBILE (APP-LIKE 2-COLUMN TACTILE GRID) ========== */
        @media (max-width: 767.98px) {
            .culinary-hero {
                padding: 2rem 0 4rem;
            }
            .culinary-eyebrow {
                font-size: 0.66rem;
                padding: 5px 12px;
                margin-bottom: 0.7rem;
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
                gap: 8px;
            }
            .hero-stat-card {
                padding: 10px 9px;
                border-radius: 14px;
                gap: 6px;
            }
            .hero-stat-icon-3d {
                width: 32px;
                height: 32px;
                border-radius: 9px;
            }
            .hero-stat-icon-3d svg {
                width: 20px;
                height: 20px;
            }
            .hero-stat-num {
                font-size: 1.12rem;
            }
            .hero-stat-label {
                font-size: 0.65rem;
            }
            .culinary-search-dock-wrap {
                margin-top: -2.2rem;
            }
            .culinary-search-dock {
                padding: 12px;
                border-radius: 19px;
            }
            .culinary-search-bar {
                padding: 3px 5px 3px 12px;
                border-radius: 13px;
            }
            .c-search-input {
                font-size: 0.84rem;
                padding: 6px 0;
            }
            .c-search-btn {
                padding: 7px 13px;
                font-size: 0.78rem;
                border-radius: 10px;
            }
            .culinary-category-scroll {
                padding-top: 10px;
                gap: 6px;
            }
            .c-cat-pill {
                padding: 6px 11px;
                font-size: 0.74rem;
            }
            .c-cat-pill .pill-icon {
                width: 20px;
                height: 20px;
                font-size: 0.7rem;
            }

            /* Compact 2-Column Tactile Cards on Mobile */
            #tenantGrid {
                --bs-gutter-x: 0.65rem;
                --bs-gutter-y: 0.8rem;
            }
            .culinary-tenant-card {
                padding: 7px;
                border-radius: 16px;
            }
            .c-card-media {
                border-radius: 11px;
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
                font-size: 0.61rem;
            }
            .c-card-title {
                font-size: 0.87rem;
                margin-bottom: 6px;
            }
            .c-menu-chips-wrap {
                gap: 4px;
                margin-bottom: 8px;
            }
            .c-menu-chip {
                font-size: 0.63rem;
                padding: 2px 6px;
            }
            .c-menu-chip:nth-child(2) {
                display: none;
            }
            .c-menu-chip-more {
                font-size: 0.61rem;
                padding: 2px 5px;
            }
            .c-card-footer {
                padding-top: 7px;
            }
            .c-btn-explore {
                padding: 5px 8px;
                font-size: 0.69rem;
                border-radius: 8px;
            }
            .c-btn-wa {
                width: 28px;
                height: 28px;
                border-radius: 8px;
                font-size: 0.84rem;
            }
        }
    </style>
    @endpush

    <div class="culinary-page-wrapper">
        {{-- 1. WARM ARCHITECTURAL EMERALD HERO BANNER --}}
        <header class="culinary-hero">
            <div class="culinary-hero-grid-bg" aria-hidden="true"></div>
            <div class="container position-relative" style="z-index: 2;">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="culinary-eyebrow">
                            <span class="culinary-eyebrow-dot"></span>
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
                            {{-- Stat 1: Tenant Aktif --}}
                            <div class="hero-stat-card">
                                <span class="hero-stat-icon-3d">
                                    <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="tenant3d-stall-top" x1="3" y1="4" x2="25" y2="13" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#F5A36A"/>
                                                <stop offset="100%" stop-color="#C25E28"/>
                                            </linearGradient>
                                            <linearGradient id="tenant3d-stall-body" x1="5" y1="12" x2="23" y2="25" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#FFFDF9"/>
                                                <stop offset="100%" stop-color="#DDD2BF"/>
                                            </linearGradient>
                                        </defs>
                                        <rect x="5.5" y="12" width="17" height="12" rx="2.5" fill="url(#tenant3d-stall-body)"/>
                                        <rect x="8.8" y="15.5" width="10.4" height="4.8" rx="1.4" fill="#132A24"/>
                                        <path d="M4.2 10.8L6.2 5.4C6.5 4.6 7.2 4 8.1 4H19.9C20.8 4 21.5 4.6 21.8 5.4L23.8 10.8C24.2 12 23.3 13.2 22 13.2H6C4.7 13.2 3.8 12 4.2 10.8Z" fill="url(#tenant3d-stall-top)"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="hero-stat-num">{{ $totalTenants }}</span>
                                    <span class="hero-stat-label">Tenant Aktif</span>
                                </div>
                            </div>

                            {{-- Stat 2: Sedang Buka --}}
                            <div class="hero-stat-card">
                                <span class="hero-stat-icon-3d">
                                    <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="tenant3d-open-orb" x1="4" y1="4" x2="24" y2="24" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#6EE7B7"/>
                                                <stop offset="100%" stop-color="#059669"/>
                                            </linearGradient>
                                        </defs>
                                        <circle cx="14" cy="14" r="10" fill="url(#tenant3d-open-orb)"/>
                                        <path d="M10 14.3L12.7 17L18.4 11.2" stroke="#FFFDF9" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.5 8.5C10 7 12 6.2 14.2 6.2" stroke="rgba(255,255,255,0.6)" stroke-width="1.2" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="hero-stat-num">{{ $openTenantsCount }}</span>
                                    <span class="hero-stat-label">Sedang Buka</span>
                                </div>
                            </div>

                            {{-- Stat 3: Pilihan Menu --}}
                            <div class="hero-stat-card">
                                <span class="hero-stat-icon-3d">
                                    <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="tenant3d-menu-dome" x1="5" y1="7" x2="23" y2="20" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#FCD34D"/>
                                                <stop offset="100%" stop-color="#D97706"/>
                                            </linearGradient>
                                        </defs>
                                        <circle cx="14" cy="7.5" r="2" fill="#F5A36A"/>
                                        <path d="M5.5 19C5.5 13.6 9.2 9.5 14 9.5C18.8 9.5 22.5 13.6 22.5 19H5.5Z" fill="url(#tenant3d-menu-dome)"/>
                                        <rect x="4" y="19" width="20" height="3.2" rx="1.6" fill="#FFFDF9"/>
                                    </svg>
                                </span>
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

        {{-- 2. FLOATING TACTILE 3D SEARCH & CATEGORY FILTER DOCK --}}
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
                        <span class="pill-icon pill-icon-all"><i class="bi bi-grid-fill"></i></span>
                        <span>Semua Tenant ({{ $totalTenants }})</span>
                    </button>
                    <button type="button" class="c-cat-pill pill-open" onclick="setFilterCategory('buka', this)">
                        <span class="live-pulse-green"></span>
                        <span>Sedang Buka ({{ $openTenantsCount }})</span>
                    </button>
                    <button type="button" class="c-cat-pill" onclick="setFilterCategory('makanan berat', this)">
                        <span class="pill-icon pill-icon-heavy"><i class="bi bi-egg-fried"></i></span>
                        <span>Makanan Berat</span>
                    </button>
                    <button type="button" class="c-cat-pill" onclick="setFilterCategory('minuman', this)">
                        <span class="pill-icon pill-icon-drink"><i class="bi bi-cup-straw"></i></span>
                        <span>Minuman Segar</span>
                    </button>
                    <button type="button" class="c-cat-pill" onclick="setFilterCategory('makanan ringan', this)">
                        <span class="pill-icon pill-icon-snack"><i class="bi bi-cookie"></i></span>
                        <span>Camilan &amp; Snack</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- 3. TENANT CARDS GRID --}}
        <section class="culinary-grid-section">
            <div class="container">
                <div class="culinary-info-bar">
                    <p class="tenant-counter-text" id="tenantResultCounter">
                        Menampilkan <strong>{{ $totalTenants }}</strong> tenant pilihan
                    </p>
                    <a href="{{ route('info.sewa') }}#denah-3d-section" class="btn-denah-shortcut">
                        <i class="bi bi-box-seam-fill"></i>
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
                                            <i class="bi bi-geo-alt-fill"></i> {{ $tenant->kode_tenant }}
                                        </span>
                                    @endif

                                    <span class="c-badge-menu-count">
                                        <i class="bi bi-journal-richtext me-1"></i>{{ $menuCount }} Menu
                                    </span>
                                </div>

                                <div class="c-card-body">
                                    <div class="c-card-category">
                                        <i class="bi bi-bookmark-star-fill"></i>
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
                                                    rel="noopener noreferrer"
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
                                <div class="c-empty-icon-3d">
                                    <i class="bi bi-shop"></i>
                                </div>
                                <h4 class="fw-bold mb-1" style="color: #132A24;">Belum Ada Tenant Aktif</h4>
                                <p class="text-secondary small mb-0">Saat ini belum ada data tenant yang terdaftar.</p>
                            </div>
                        </div>
                    @endforelse

                    <div class="col-12" id="noResults" style="display: none;">
                        <div class="c-empty-state">
                            <div class="c-empty-icon-3d">
                                <i class="bi bi-search"></i>
                            </div>
                            <h5 class="fw-bold mb-1" style="color: #132A24;">Menu atau Tenant Tidak Ditemukan</h5>
                            <p class="text-secondary small mb-3">
                                Tidak ada hasil yang cocok untuk "<strong id="searchKeyword" style="color: #132A24;"></strong>".
                            </p>
                            <button type="button" class="btn-reset-tenant-3d" onclick="resetAllTenantFilters()">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                <span>Tampilkan Semua Tenant</span>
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
                    resultCounter.innerHTML = `Menampilkan <strong>${visibleCount}</strong> dari {{ $totalTenants }} tenant pilihan`;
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
