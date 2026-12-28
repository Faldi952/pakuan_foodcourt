<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — Pakuan Food Court</title>
    <link rel="icon" href="{{ asset('images/Logo FC.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        // Immediately set theme to avoid flickering (default: Warm Tactile 3D 'light')
        (function() {
            const savedTheme = localStorage.getItem('admin-theme-v2') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <!-- Fonts (Seragam dengan Landing Page Tactile Soft-3D) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════════════════════════════
           PAKUAN ADMIN — TACTILE SOFT-3D DESIGN SYSTEM
           Default: Warm Alabaster + Architectural Emerald + Terracotta 3D
        ═══════════════════════════════════════════════════════════════════ */
        :root,
        [data-theme="light"] {
            --sidebar-w: 274px;
            --font-display: 'Plus Jakarta Sans', 'Inter', sans-serif;
            --font-sans: 'Inter', system-ui, -apple-system, sans-serif;

            /* Brand Accents */
            --accent: #C25E28;
            --accent-light: #DF763D;
            --accent-lip: #8E3F16;
            --accent-glow: rgba(194, 94, 40, 0.24);
            --emerald: #132A24;
            --emerald-mid: #1D3F36;
            --emerald-lip: #091814;
            --neon-cyan: #0D9488;
            --neon-green: #10B981;

            /* Warm Tactile Surfaces */
            --bg-main: #F6F3EC;
            --bg-surface: #FFFDF9;
            --bg-card: linear-gradient(180deg, #FFFDF9 0%, #F7F2E8 100%);
            --bg-card-solid: #FFFDF9;
            --bg-subtle: #F1ECE0;
            --bg-input: #FFFFFF;
            --border-main: #E3DAC9;
            --card-lip: #DDD3C1;
            --card-highlight: rgba(255, 255, 255, 0.92);
            --card-shadow: rgba(19, 42, 36, 0.13);

            /* Typography */
            --text-main: #132A24;
            --text-secondary: #3F3B36;
            --text-muted: #6B655D;

            /* Topbar & Sidebar */
            --topbar-bg: rgba(255, 253, 249, 0.92);
            --sidebar-bg: linear-gradient(180deg, #132A24 0%, #0D201B 100%);
            --sidebar-border: rgba(244, 162, 107, 0.18);
            --sidebar-text: rgba(246, 243, 236, 0.76);
            --sidebar-muted: rgba(244, 162, 107, 0.72);
            --table-head-bg: #EFE9DC;
            --table-row-hover: #FBF7EF;

            /* Backward-compatibility aliases (fix 26 legacy admin views) */
            --dark-card: #FFFDF9;
            --dark-border: #E3DAC9;
            --text-primary: #132A24;
        }

        /* Dark Emerald 3D Theme */
        [data-theme="dark"] {
            --accent: #E07A42;
            --accent-light: #F4A26B;
            --accent-lip: #8E3F16;
            --accent-glow: rgba(224, 122, 66, 0.28);
            --emerald: #10B981;
            --emerald-mid: #1F453B;
            --emerald-lip: #06120E;
            --neon-cyan: #2DD4BF;
            --neon-green: #34D399;

            --bg-main: #0D1A16;
            --bg-surface: #132520;
            --bg-card: linear-gradient(180deg, #182F29 0%, #12241F 100%);
            --bg-card-solid: #152923;
            --bg-subtle: #1A332C;
            --bg-input: #0F1F1B;
            --border-main: rgba(244, 162, 107, 0.16);
            --card-lip: #07110E;
            --card-highlight: rgba(255, 253, 249, 0.08);
            --card-shadow: rgba(0, 0, 0, 0.42);

            --text-main: #F6F3EC;
            --text-secondary: #D9D4C9;
            --text-muted: #98ADA6;

            --topbar-bg: rgba(15, 31, 27, 0.9);
            --sidebar-bg: linear-gradient(180deg, #0A1613 0%, #07100E 100%);
            --sidebar-border: rgba(244, 162, 107, 0.14);
            --sidebar-text: rgba(246, 243, 236, 0.74);
            --sidebar-muted: rgba(244, 162, 107, 0.68);
            --table-head-bg: rgba(244, 162, 107, 0.09);
            --table-row-hover: rgba(244, 162, 107, 0.08);

            --dark-card: #152923;
            --dark-border: rgba(244, 162, 107, 0.16);
            --text-primary: #F6F3EC;
        }

        /* Midnight Forest Slate 3D Theme */
        [data-theme="midnight"] {
            --accent: #10B981;
            --accent-light: #34D399;
            --accent-lip: #047857;
            --accent-glow: rgba(16, 185, 129, 0.28);
            --emerald: #34D399;
            --emerald-mid: #1E3A4C;
            --emerald-lip: #08131B;
            --neon-cyan: #38BDF8;
            --neon-green: #34D399;

            --bg-main: #0F1A24;
            --bg-surface: #162533;
            --bg-card: linear-gradient(180deg, #1B2E3F 0%, #152432 100%);
            --bg-card-solid: #182938;
            --bg-subtle: #1E3346;
            --bg-input: #111F2B;
            --border-main: rgba(148, 163, 184, 0.18);
            --card-lip: #09121A;
            --card-highlight: rgba(255, 255, 255, 0.08);
            --card-shadow: rgba(0, 0, 0, 0.42);

            --text-main: #F8FAFC;
            --text-secondary: #CBD5E1;
            --text-muted: #94A3B8;

            --topbar-bg: rgba(18, 31, 43, 0.9);
            --sidebar-bg: linear-gradient(180deg, #0B151E 0%, #081018 100%);
            --sidebar-border: rgba(148, 163, 184, 0.14);
            --sidebar-text: rgba(241, 245, 249, 0.76);
            --sidebar-muted: rgba(52, 211, 153, 0.72);
            --table-head-bg: rgba(52, 211, 153, 0.08);
            --table-row-hover: rgba(52, 211, 153, 0.07);

            --dark-card: #182938;
            --dark-border: rgba(148, 163, 184, 0.18);
            --text-primary: #F8FAFC;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { height: 100%; overflow: hidden; }

        body {
            font-family: var(--font-sans);
            background: var(--bg-main);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            transition: background 0.25s ease, color 0.25s ease;
        }

        /* ═══════════════════════════════════════════
           SIDEBAR — ARCHITECTURAL EMERALD 3D
        ═══════════════════════════════════════════ */
        #sidebar {
            position: fixed;
            top: 0; bottom: 0; left: 0;
            width: var(--sidebar-w);
            display: flex;
            flex-direction: column;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            z-index: 50;
            transition: transform 0.36s cubic-bezier(0.16, 1, 0.3, 1);
            transform: translateX(calc(-1 * var(--sidebar-w)));
            box-shadow:
                6px 0 32px rgba(9, 24, 20, 0.22),
                inset -1px 0 0 rgba(255, 253, 249, 0.06);
        }
        #sidebar.sidebar-open { transform: translateX(0); }

        /* Warm Terracotta–Emerald Top Ribbon */
        #sidebar::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3.5px;
            background: linear-gradient(90deg, #C25E28 0%, #F4A26B 50%, #10B981 100%);
            z-index: 2;
        }

        /* ── Logo ── */
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 18px 18px;
            border-bottom: 1px solid rgba(255, 253, 249, 0.08);
        }
        .logo-icon {
            width: 44px; height: 44px;
            border-radius: 14px;
            background: linear-gradient(180deg, #FFFDF9 0%, #EFE8DB 100%);
            border: 1px solid rgba(255, 255, 255, 0.65);
            display: flex; align-items: center; justify-content: center;
            padding: 5px;
            box-shadow: 0 3.5px 0 rgba(7, 18, 15, 0.55), 0 8px 18px rgba(0, 0, 0, 0.24), inset 0 1px 0 #FFFFFF;
            position: relative;
            flex-shrink: 0;
        }
        .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .logo-text h1 {
            font-family: var(--font-display);
            font-size: 1.05rem;
            font-weight: 800;
            color: #FFFDF9;
            letter-spacing: -0.02em;
            line-height: 1.15;
        }
        .logo-text p {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: #F4A26B;
            font-weight: 700;
            margin-top: 2px;
        }

        /* ── AI Button (Tactile 3D Pill) ── */
        .ai-button {
            margin: 14px 14px 4px;
            padding: 11px 13px;
            border-radius: 15px;
            background: linear-gradient(155deg, rgba(255, 253, 249, 0.12) 0%, rgba(255, 253, 249, 0.05) 100%);
            border: 1px solid rgba(244, 162, 107, 0.28);
            display: flex; align-items: center; gap: 10px;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            box-shadow: 0 3.5px 0 rgba(6, 17, 14, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.14);
        }
        .ai-button:hover {
            border-color: rgba(244, 162, 107, 0.55);
            transform: translateY(-1.5px);
            box-shadow: 0 5px 0 rgba(6, 17, 14, 0.6), 0 10px 20px rgba(0, 0, 0, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }
        .ai-button:active {
            transform: translateY(1.5px);
            box-shadow: 0 1.5px 0 rgba(6, 17, 14, 0.55);
        }
        .ai-icon {
            width: 34px; height: 34px;
            border-radius: 11px;
            background: linear-gradient(155deg, #DF763D 0%, #C25E28 100%);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2.5px 0 #8E3F16, inset 0 1px 0 rgba(255, 255, 255, 0.28);
        }
        .ai-label p:first-child { font-family: var(--font-display); font-size: 0.82rem; font-weight: 700; color: #FFFDF9; }
        .ai-label p:last-child { font-size: 10px; color: #6EE7B7; font-weight: 600; }
        .ai-pulse { width: 7px; height: 7px; border-radius: 50%; background: #34D399; box-shadow: 0 0 8px rgba(52, 211, 153, 0.7); animation: pulse-dot 2s infinite; }
        @keyframes pulse-dot { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.55; transform: scale(0.78); } }

        /* ── Nav ── */
        .nav-scroll {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 12px 12px 24px;
        }
        .nav-scroll::-webkit-scrollbar { width: 4px; }
        .nav-scroll::-webkit-scrollbar-thumb { background: rgba(244, 162, 107, 0.28); border-radius: 999px; }
        .nav-scroll::-webkit-scrollbar-track { background: transparent; }

        .nav-section {
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--sidebar-muted);
            font-weight: 800;
            padding: 16px 10px 6px;
        }

        .nav-link {
            display: flex; align-items: center;
            padding: 9.5px 12px;
            margin-bottom: 3px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.84rem;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: background 0.18s ease, color 0.18s ease, transform 0.16s ease, box-shadow 0.18s ease;
            border: 1px solid transparent;
            position: relative;
            cursor: pointer;
        }
        .nav-link svg { flex-shrink: 0; }
        .nav-link:hover {
            background: rgba(255, 253, 249, 0.08);
            color: #FFFDF9;
            border-color: rgba(255, 253, 249, 0.1);
            transform: translateX(2px);
        }
        .nav-link.active {
            background: linear-gradient(155deg, #DF763D 0%, #C25E28 100%) !important;
            color: #FFFDF9 !important;
            border-color: rgba(255, 255, 255, 0.22) !important;
            box-shadow: 0 3px 0 #8E3F16, 0 8px 18px -6px rgba(194, 94, 40, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.28);
            font-weight: 700;
        }
        .nav-link.active svg { color: #FFFDF9 !important; }

        .nav-denah-featured {
            background: linear-gradient(155deg, rgba(16, 185, 129, 0.22) 0%, rgba(16, 185, 129, 0.1) 100%) !important;
            border: 1px solid rgba(52, 211, 153, 0.32) !important;
            color: #ECFDF5 !important;
            margin: 6px 0 !important;
            border-radius: 13px !important;
            box-shadow: 0 3px 0 rgba(6, 40, 30, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.12);
        }
        .nav-denah-featured:hover {
            border-color: rgba(52, 211, 153, 0.6) !important;
            transform: translateY(-1px);
        }

        .submenu-item {
            padding-left: 2.75rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: rgba(246, 243, 236, 0.66);
        }
        .submenu-item:hover { color: #FFFDF9; }

        /* ═══════════════════════════════════════════
           TOPBAR — TACTILE CERAMIC BAR
        ═══════════════════════════════════════════ */
        #topbar {
            position: sticky; top: 0;
            height: 66px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px;
            background: var(--topbar-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-main);
            box-shadow: 0 3px 0 var(--card-lip), 0 8px 20px -14px var(--card-shadow);
            z-index: 20;
            flex-shrink: 0;
        }

        .topbar-toggle {
            width: 40px; height: 40px;
            border-radius: 12px;
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            box-shadow: 0 2.5px 0 var(--card-lip), inset 0 1px 0 var(--card-highlight);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--text-main);
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }
        .topbar-toggle:hover {
            border-color: var(--accent);
            color: var(--accent);
            transform: translateY(-1px);
        }
        .topbar-toggle:active {
            transform: translateY(1.5px);
            box-shadow: 0 1px 0 var(--card-lip);
        }

        .topbar-title {
            font-family: var(--font-display);
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.02em;
            margin-left: 14px;
        }

        .topbar-avatar {
            width: 40px; height: 40px;
            border-radius: 12px;
            border: 2px solid var(--border-main);
            box-shadow: 0 3px 0 var(--card-lip);
            transition: transform 0.18s ease, border-color 0.18s ease;
            cursor: pointer;
        }
        .topbar-avatar:hover { border-color: var(--accent); transform: translateY(-1px); }

        /* Theme Selector UI (Tactile 3D Dock) */
        .theme-switcher {
            display: flex;
            background: var(--bg-subtle);
            border: 1px solid var(--border-main);
            padding: 4px;
            border-radius: 13px;
            margin-right: 10px;
            gap: 4px;
            box-shadow: inset 0 2px 4px rgba(19, 42, 36, 0.08);
        }
        .theme-opt {
            width: 30px; height: 30px;
            border-radius: 9px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.18s ease;
            border: 1px solid transparent;
        }
        .theme-opt:hover { background: rgba(194, 94, 40, 0.12); }
        .theme-opt.active {
            background: linear-gradient(155deg, var(--accent-light) 0%, var(--accent) 100%);
            border-color: rgba(255, 255, 255, 0.25);
            box-shadow: 0 2.5px 0 var(--accent-lip), inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }
        .theme-opt.active svg { color: #FFFDF9 !important; }
        .theme-opt svg { width: 14px; height: 14px; color: var(--text-muted); }

        /* ═══════════════════════════════════════════
           MAIN CONTENT SHELL
        ═══════════════════════════════════════════ */
        #app-shell {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        #main-content {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: margin-left 0.36s cubic-bezier(0.16, 1, 0.3, 1);
        }
        #page-body {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 26px 28px 40px;
            background: var(--bg-main);
        }
        #page-body::-webkit-scrollbar { width: 6px; }
        #page-body::-webkit-scrollbar-thumb { background: rgba(194, 94, 40, 0.3); border-radius: 999px; }
        #page-body::-webkit-scrollbar-track { background: transparent; }

        /* ═══════════════════════════════════════════
           GLOBAL TACTILE SOFT-3D COMPONENTS
        ═══════════════════════════════════════════ */

        /* Cards */
        .card-3d,
        .glass-card {
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            box-shadow:
                0 4px 0 var(--card-lip),
                0 14px 28px -16px var(--card-shadow),
                inset 0 1.5px 0 var(--card-highlight);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .card-3d:hover,
        .glass-card:hover {
            border-color: rgba(194, 94, 40, 0.35);
            box-shadow:
                0 5px 0 var(--card-lip),
                0 18px 34px -16px var(--card-shadow),
                inset 0 1.5px 0 var(--card-highlight);
        }

        /* Stat Tactile Cards */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            border-radius: 20px;
            padding: 22px 24px;
            position: relative;
            overflow: hidden;
            box-shadow:
                0 4px 0 var(--card-lip),
                0 14px 28px -16px var(--card-shadow),
                inset 0 1.5px 0 var(--card-highlight);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(194, 94, 40, 0.42);
            box-shadow:
                0 6px 0 var(--card-lip),
                0 20px 34px -16px var(--card-shadow),
                inset 0 1.5px 0 var(--card-highlight);
        }

        /* Tactile 3D Buttons */
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(155deg, var(--accent-light) 0%, var(--accent) 100%);
            color: #FFFDF9 !important;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.86rem;
            border-radius: 13px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.16s ease, box-shadow 0.16s ease, filter 0.16s ease;
            box-shadow:
                0 3.5px 0 var(--accent-lip),
                0 10px 20px -8px var(--accent-glow),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.28);
            position: relative;
        }
        .btn-primary:hover {
            transform: translateY(-1.5px);
            filter: brightness(1.03);
            box-shadow:
                0 5px 0 var(--accent-lip),
                0 14px 24px -8px var(--accent-glow),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.34);
        }
        .btn-primary:active {
            transform: translateY(2px);
            box-shadow: 0 1.5px 0 var(--accent-lip);
        }

        .btn-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 18px;
            background: var(--bg-card);
            color: var(--text-main) !important;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.85rem;
            border-radius: 13px;
            border: 1px solid var(--border-main);
            box-shadow: 0 3px 0 var(--card-lip), inset 0 1px 0 var(--card-highlight);
            cursor: pointer; text-decoration: none;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }
        .btn-secondary:hover {
            border-color: var(--accent);
            color: var(--accent) !important;
            transform: translateY(-1.5px);
            box-shadow: 0 4.5px 0 var(--card-lip), inset 0 1px 0 var(--card-highlight);
        }
        .btn-secondary:active {
            transform: translateY(1.5px);
            box-shadow: 0 1px 0 var(--card-lip);
        }

        .btn-danger {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 18px;
            background: linear-gradient(180deg, #FEF2F2 0%, #FEE2E2 100%);
            color: #B91C1C !important;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.85rem;
            border-radius: 13px;
            border: 1px solid #FECACA;
            box-shadow: 0 3px 0 #F5B5B5, inset 0 1px 0 #FFFFFF;
            cursor: pointer; text-decoration: none;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }
        .btn-danger:hover {
            background: linear-gradient(155deg, #EF4444 0%, #DC2626 100%);
            color: #FFFFFF !important;
            border-color: #DC2626;
            box-shadow: 0 4px 0 #991B1B;
            transform: translateY(-1.5px);
        }
        .btn-danger:active { transform: translateY(1.5px); box-shadow: 0 1px 0 #991B1B; }
        [data-theme="dark"] .btn-danger,
        [data-theme="midnight"] .btn-danger {
            background: rgba(239, 68, 68, 0.14);
            color: #FCA5A5 !important;
            border-color: rgba(239, 68, 68, 0.32);
            box-shadow: 0 3px 0 rgba(127, 29, 29, 0.6);
        }

        /* Tables — Floating Tactile Rows */
        .table-3d {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 6px;
            font-size: 0.85rem;
        }
        .table-3d thead tr th {
            padding: 12px 16px;
            font-family: var(--font-display);
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--text-muted);
            font-weight: 800;
            background: var(--table-head-bg);
            border-top: 1px solid var(--border-main);
            border-bottom: 1px solid var(--border-main);
            text-align: left;
        }
        .table-3d thead tr th:first-child { border-left: 1px solid var(--border-main); border-radius: 12px 0 0 12px; }
        .table-3d thead tr th:last-child { border-right: 1px solid var(--border-main); border-radius: 0 12px 12px 0; }
        .table-3d tbody tr td {
            padding: 13px 16px;
            background: var(--bg-surface);
            border-top: 1px solid var(--border-main);
            border-bottom: 2.5px solid var(--card-lip);
            color: var(--text-main);
            vertical-align: middle;
            transition: background 0.16s ease, border-color 0.16s ease;
        }
        .table-3d tbody tr td:first-child { border-left: 1px solid var(--border-main); border-radius: 12px 0 0 12px; }
        .table-3d tbody tr td:last-child { border-right: 1px solid var(--border-main); border-radius: 0 12px 12px 0; }
        .table-3d tbody tr:hover td {
            background: var(--table-row-hover);
            border-color: rgba(194, 94, 40, 0.35);
        }

        /* Badges — High Contrast Both Modes */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 11px;
            border-radius: 999px;
            font-family: var(--font-display);
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .badge-success { background: #E6F8EE; color: #067647; border: 1px solid #ABEFC6; }
        .badge-warning { background: #FEF6E4; color: #B45309; border: 1px solid #FDE68A; }
        .badge-danger  { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }
        .badge-info    { background: #E0F2FE; color: #0369A1; border: 1px solid #BAE6FD; }
        .badge-purple  { background: #FCEEE6; color: #A64D1E; border: 1px solid #F4C8AE; }

        [data-theme="dark"] .badge-success, [data-theme="midnight"] .badge-success { background: rgba(16,185,129,0.16); color: #6EE7B7; border-color: rgba(16,185,129,0.32); }
        [data-theme="dark"] .badge-warning, [data-theme="midnight"] .badge-warning { background: rgba(245,158,11,0.16); color: #FCD34D; border-color: rgba(245,158,11,0.32); }
        [data-theme="dark"] .badge-danger,  [data-theme="midnight"] .badge-danger  { background: rgba(239,68,68,0.16);  color: #FCA5A5; border-color: rgba(239,68,68,0.32); }
        [data-theme="dark"] .badge-info,    [data-theme="midnight"] .badge-info    { background: rgba(14,165,233,0.16); color: #7DD3FC; border-color: rgba(14,165,233,0.32); }
        [data-theme="dark"] .badge-purple,  [data-theme="midnight"] .badge-purple  { background: rgba(224,122,66,0.18); color: #F4A26B; border-color: rgba(224,122,66,0.35); }

        /* Form Inputs (Recessed Ceramic) */
        .input-3d {
            width: 100%;
            padding: 10px 14px;
            background: var(--bg-input);
            border: 1.5px solid var(--border-main);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 0.875rem;
            font-family: var(--font-sans);
            font-weight: 500;
            box-shadow: inset 0 2px 4px rgba(19, 42, 36, 0.05);
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
            outline: none;
        }
        .input-3d::placeholder { color: var(--text-muted); }
        .input-3d:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow), inset 0 1px 2px rgba(19, 42, 36, 0.04);
        }
        select.input-3d option { background: var(--bg-card-solid); color: var(--text-main); }

        /* Page Header */
        .page-header {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 16px; margin-bottom: 24px;
        }
        .page-header h1 {
            font-family: var(--font-display);
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.025em;
        }
        .page-header p { font-size: 0.84rem; color: var(--text-muted); margin-top: 3px; }

        /* Alerts (Tactile 3D Strips) */
        .alert {
            padding: 13px 18px;
            border-radius: 15px;
            font-size: 0.86rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
            box-shadow: 0 3px 0 rgba(19, 42, 36, 0.08);
        }
        .alert-success { background: #E9FBF1; border: 1px solid #A7F3D0; color: #065F46; }
        .alert-error   { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; }
        .alert-info    { background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E40AF; }
        [data-theme="dark"] .alert-success, [data-theme="midnight"] .alert-success { background: rgba(16,185,129,0.14); border-color: rgba(16,185,129,0.3); color: #6EE7B7; }
        [data-theme="dark"] .alert-error,   [data-theme="midnight"] .alert-error   { background: rgba(239,68,68,0.14);  border-color: rgba(239,68,68,0.3);  color: #FCA5A5; }
        [data-theme="dark"] .alert-info,    [data-theme="midnight"] .alert-info    { background: rgba(14,165,233,0.14); border-color: rgba(14,165,233,0.3); color: #7DD3FC; }

        /* Action Icon Buttons (Tactile 3D Keys) */
        .icon-btn {
            width: 34px; height: 34px;
            border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
            text-decoration: none;
        }
        .icon-btn:hover { transform: translateY(-1.5px); }
        .icon-btn:active { transform: translateY(1px); }

        .icon-btn-blue   { background: #EFF6FF; color: #1D4ED8; border-color: #BFDBFE; box-shadow: 0 2.5px 0 #BFDBFE; }
        .icon-btn-blue:hover   { background: #DBEAFE; }
        .icon-btn-amber  { background: #FFFBEB; color: #B45309; border-color: #FDE68A; box-shadow: 0 2.5px 0 #FCD34D; }
        .icon-btn-amber:hover  { background: #FEF3C7; }
        .icon-btn-red    { background: #FEF2F2; color: #B91C1C; border-color: #FECACA; box-shadow: 0 2.5px 0 #FCA5A5; }
        .icon-btn-red:hover    { background: #FEE2E2; }
        .icon-btn-purple { background: #FCEEE6; color: #A64D1E; border-color: #F4C8AE; box-shadow: 0 2.5px 0 #EAB697; }
        .icon-btn-purple:hover { background: #F9DFCF; }
        .icon-btn-green  { background: #ECFDF5; color: #047857; border-color: #A7F3D0; box-shadow: 0 2.5px 0 #6EE7B7; }
        .icon-btn-green:hover  { background: #D1FAE5; }

        [data-theme="dark"] .icon-btn-blue,   [data-theme="midnight"] .icon-btn-blue   { background: rgba(59,130,246,0.14); color: #93C5FD; border-color: rgba(59,130,246,0.3);  box-shadow: 0 2.5px 0 rgba(30,58,138,0.5); }
        [data-theme="dark"] .icon-btn-amber,  [data-theme="midnight"] .icon-btn-amber  { background: rgba(245,158,11,0.14); color: #FCD34D; border-color: rgba(245,158,11,0.3);  box-shadow: 0 2.5px 0 rgba(120,53,15,0.5); }
        [data-theme="dark"] .icon-btn-red,    [data-theme="midnight"] .icon-btn-red    { background: rgba(239,68,68,0.14);  color: #FCA5A5; border-color: rgba(239,68,68,0.3);   box-shadow: 0 2.5px 0 rgba(127,29,29,0.5); }
        [data-theme="dark"] .icon-btn-purple, [data-theme="midnight"] .icon-btn-purple { background: rgba(224,122,66,0.16); color: #F4A26B; border-color: rgba(224,122,66,0.32); box-shadow: 0 2.5px 0 rgba(122,50,14,0.5); }
        [data-theme="dark"] .icon-btn-green,  [data-theme="midnight"] .icon-btn-green  { background: rgba(16,185,129,0.14); color: #6EE7B7; border-color: rgba(16,185,129,0.3);  box-shadow: 0 2.5px 0 rgba(6,78,59,0.5); }

        /* Filter Tabs (Tactile 3D Pills) */
        .filter-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
        .filter-tab {
            padding: 7px 15px;
            border-radius: 11px;
            font-family: var(--font-display);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: var(--bg-surface);
            color: var(--text-muted);
            border: 1px solid var(--border-main);
            box-shadow: 0 2.5px 0 var(--card-lip);
            cursor: pointer;
            transition: transform 0.15s ease, background 0.15s ease, color 0.15s ease;
        }
        .filter-tab:hover { color: var(--text-main); border-color: var(--accent); transform: translateY(-1px); }
        .filter-tab.active {
            background: linear-gradient(155deg, #1E443A 0%, #132A24 100%);
            color: #FFFDF9 !important;
            border-color: rgba(255, 255, 255, 0.18);
            box-shadow: 0 2.5px 0 #091814;
        }

        /* Glow Divider */
        .glow-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(244, 162, 107, 0.32), transparent);
            margin: 18px 0;
        }

        /* Backdrop Mobile */
        #backdrop { position: fixed; inset: 0; z-index: 40; background: rgba(9, 24, 20, 0.62); backdrop-filter: blur(4px); opacity: 0; pointer-events: none; transition: opacity 0.28s; }
        #backdrop.visible { opacity: 1; pointer-events: auto; }

        /* Scrollbar Global */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-thumb { background: rgba(194, 94, 40, 0.3); border-radius: 999px; }
        ::-webkit-scrollbar-track { background: transparent; }

        /* ═══════════════════════════════════════════════════════════════════
           AUTOMATIC TACTILE 3D UPGRADE FOR ALL 57 LEGACY TAILWIND PAGES
        ═══════════════════════════════════════════════════════════════════ */
        [data-theme="light"] #main-content .bg-white {
            background: linear-gradient(180deg, #FFFDF9 0%, #F8F3EA 100%) !important;
            border: 1px solid #E3DAC9 !important;
            box-shadow: 0 3.5px 0 #DDD3C1, 0 12px 24px -16px rgba(19, 42, 36, 0.14), inset 0 1px 0 #FFFFFF !important;
            color: #132A24 !important;
        }
        [data-theme="light"] #main-content .bg-gray-50,
        [data-theme="light"] #main-content .bg-gray-100 {
            background: #F2EDE2 !important;
            border-color: #E3DAC9 !important;
            color: #132A24 !important;
        }
        [data-theme="light"] #main-content .bg-blue-600,
        [data-theme="light"] #main-content .bg-blue-500,
        [data-theme="light"] #main-content .bg-indigo-600,
        [data-theme="light"] #main-content .bg-indigo-500 {
            background: linear-gradient(155deg, #DF763D 0%, #C25E28 100%) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: #FFFDF9 !important;
            box-shadow: 0 3px 0 #8E3F16, 0 8px 16px -6px rgba(194, 94, 40, 0.35) !important;
        }
        [data-theme="light"] #main-content .bg-green-600,
        [data-theme="light"] #main-content .bg-emerald-600 {
            background: linear-gradient(155deg, #1E443A 0%, #132A24 100%) !important;
            border: 1px solid rgba(255, 255, 255, 0.16) !important;
            color: #FFFDF9 !important;
            box-shadow: 0 3px 0 #091814 !important;
        }
        [data-theme="light"] #main-content table:not(.table-3d) th {
            background: #EFE9DC !important;
            color: #132A24 !important;
            border-color: #E3DAC9 !important;
        }
        [data-theme="light"] #main-content table:not(.table-3d) td {
            border-color: #EAE2D3 !important;
        }
        [data-theme="light"] #main-content input[type="text"]:not(.input-3d),
        [data-theme="light"] #main-content input[type="email"]:not(.input-3d),
        [data-theme="light"] #main-content input[type="password"]:not(.input-3d),
        [data-theme="light"] #main-content input[type="number"]:not(.input-3d),
        [data-theme="light"] #main-content input[type="date"]:not(.input-3d),
        [data-theme="light"] #main-content select:not(.input-3d),
        [data-theme="light"] #main-content textarea:not(.input-3d) {
            background: #FFFFFF !important;
            border: 1.5px solid #DED5C5 !important;
            color: #132A24 !important;
            border-radius: 11px;
            box-shadow: inset 0 2px 4px rgba(19, 42, 36, 0.04);
        }

        /* Smart Contrast Safeguards for Legacy Dark-Inline Pages in Light Theme */
        [data-theme="light"] #page-body .table-3d td[style*="color:#fff"],
        [data-theme="light"] #page-body .table-3d td[style*="color: #fff"],
        [data-theme="light"] #page-body .table-3d td [style*="color:#fff"],
        [data-theme="light"] #page-body .table-3d td [style*="color: #fff"],
        [data-theme="light"] #page-body .card-3d :is(h1,h2,h3,h4,h5,p,span,div,label,strong,td,th)[style*="color:#fff"],
        [data-theme="light"] #page-body .card-3d :is(h1,h2,h3,h4,h5,p,span,div,label,strong,td,th)[style*="color: #fff"],
        [data-theme="light"] #page-body .tenant-row :is(h1,h2,h3,h4,p,span,div)[style*="color:#fff"],
        [data-theme="light"] #page-body .tenant-row :is(h1,h2,h3,h4,p,span,div)[style*="color: #fff"],
        [data-theme="light"] #page-body [style*="background:var(--dark-card)"] :is(h1,h2,h3,h4,p,span,div,label,strong)[style*="color:#fff"],
        [data-theme="light"] #page-body [style*="background: var(--dark-card)"] :is(h1,h2,h3,h4,p,span,div,label,strong)[style*="color:#fff"] {
            color: #132A24 !important;
        }
        [data-theme="light"] #page-body .fc-surface-dark,
        [data-theme="light"] #page-body .fc-surface-dark *,
        [data-theme="light"] #page-body .btn-primary,
        [data-theme="light"] #page-body .btn-primary * {
            color: inherit;
        }
        [data-theme="light"] #page-body [style*="color:#cccde8"],
        [data-theme="light"] #page-body [style*="color: #cccde8"] {
            color: #4A463F !important;
        }
        [data-theme="light"] #page-body [style*="color:#818cf8"],
        [data-theme="light"] #page-body [style*="color: #818cf8"] {
            color: #C25E28 !important;
        }
        [data-theme="light"] #page-body [style*="background:rgba(22,24,49"],
        [data-theme="light"] #page-body [style*="background: rgba(22, 24, 49"] {
            background: linear-gradient(180deg, #FFFDF9 0%, #F5EFE4 100%) !important;
            border-color: #E3DAC9 !important;
            box-shadow: 0 3px 0 #DDD3C1 !important;
            color: #132A24 !important;
        }
        [data-theme="light"] #page-body [style*="background:rgba(108,71,255"],
        [data-theme="light"] #page-body [style*="background: rgba(108, 71, 255"] {
            background: rgba(19, 42, 36, 0.05) !important;
            border-color: rgba(19, 42, 36, 0.14) !important;
        }
        [data-theme="light"] #page-body option[style*="background:#161831"],
        [data-theme="light"] #page-body option[style*="background: #161831"] {
            background: #FFFDF9 !important;
            color: #132A24 !important;
        }

        /* Dark & Midnight Auto-Adaptation for Legacy Tailwind Pages */
        [data-theme="dark"] #main-content .bg-white,
        [data-theme="midnight"] #main-content .bg-white {
            background: var(--bg-card) !important;
            border: 1px solid var(--border-main) !important;
            box-shadow: 0 4px 0 var(--card-lip), 0 12px 24px -14px rgba(0, 0, 0, 0.45) !important;
            color: var(--text-main) !important;
        }
        [data-theme="dark"] #main-content .bg-gray-50,
        [data-theme="dark"] #main-content .bg-gray-100,
        [data-theme="midnight"] #main-content .bg-gray-50,
        [data-theme="midnight"] #main-content .bg-gray-100 {
            background: var(--bg-subtle) !important;
            border-color: var(--border-main) !important;
            color: var(--text-main) !important;
        }
        [data-theme="dark"] #main-content .text-gray-900,
        [data-theme="dark"] #main-content .text-gray-800,
        [data-theme="dark"] #main-content .text-black,
        [data-theme="midnight"] #main-content .text-gray-900,
        [data-theme="midnight"] #main-content .text-gray-800,
        [data-theme="midnight"] #main-content .text-black {
            color: var(--text-main) !important;
        }
        [data-theme="dark"] #main-content .text-gray-700,
        [data-theme="dark"] #main-content .text-gray-600,
        [data-theme="dark"] #main-content .text-gray-500,
        [data-theme="midnight"] #main-content .text-gray-700,
        [data-theme="midnight"] #main-content .text-gray-600,
        [data-theme="midnight"] #main-content .text-gray-500 {
            color: var(--text-muted) !important;
        }
        [data-theme="dark"] #main-content input[type="text"],
        [data-theme="dark"] #main-content input[type="email"],
        [data-theme="dark"] #main-content input[type="password"],
        [data-theme="dark"] #main-content input[type="number"],
        [data-theme="dark"] #main-content input[type="date"],
        [data-theme="dark"] #main-content select,
        [data-theme="dark"] #main-content textarea,
        [data-theme="midnight"] #main-content input[type="text"],
        [data-theme="midnight"] #main-content input[type="email"],
        [data-theme="midnight"] #main-content input[type="password"],
        [data-theme="midnight"] #main-content input[type="number"],
        [data-theme="midnight"] #main-content input[type="date"],
        [data-theme="midnight"] #main-content select,
        [data-theme="midnight"] #main-content textarea {
            background: var(--bg-input) !important;
            border: 1px solid var(--border-main) !important;
            color: var(--text-main) !important;
        }
        [data-theme="dark"] #main-content th,
        [data-theme="midnight"] #main-content th {
            background: var(--table-head-bg) !important;
            color: var(--text-main) !important;
        }
        [data-theme="dark"] #main-content .border-gray-200,
        [data-theme="dark"] #main-content .border-gray-300,
        [data-theme="midnight"] #main-content .border-gray-200,
        [data-theme="midnight"] #main-content .border-gray-300 {
            border-color: var(--border-main) !important;
        }
        [data-theme="dark"] #main-content .bg-blue-600,
        [data-theme="dark"] #main-content .bg-blue-500,
        [data-theme="midnight"] #main-content .bg-blue-600,
        [data-theme="midnight"] #main-content .bg-blue-500 {
            background: linear-gradient(155deg, var(--accent-light) 0%, var(--accent) 100%) !important;
            border: none !important;
            box-shadow: 0 3px 0 var(--accent-lip) !important;
        }

        /* Hide old headers in legacy pages inside #page-body */
        #page-body > header.bg-white { display: none !important; }

        /* Responsive */
        @media (min-width: 1024px) {
            #sidebar { transform: translateX(0); }
            #main-content { margin-left: var(--sidebar-w); }
        }
        @media (max-width: 1023px) {
            #page-body { padding: 16px 14px 32px; }
            #topbar { padding: 0 14px; }
            .topbar-title { font-size: 0.92rem; margin-left: 10px; }
            .theme-switcher { margin-right: 4px; }
        }
    </style>
    @stack('styles')
</head>
<body class="@yield('body_class')">

@if(session('magic_isolated'))
<style>
    /* MODE KIOSK / ISOLASI: SEMBUNYIKAN SIDEBAR DAN NAVIGASI */
    #sidebar { display: none !important; }
    #topbar { display: none !important; }
    #main-content { margin-left: 0 !important; width: 100% !important; padding-top: 0 !important; }
    #page-body { padding-top: 20px !important; }
    .page-header { margin-top: 0 !important; }
</style>
<div style="background: linear-gradient(90deg, #10b981, #059669); color: white; padding: 12px; text-align: center; font-weight: bold; font-size: 13.5px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border-bottom: 2px solid #047857; z-index: 9999; position: relative;">
    🛡️ MODE TERISOLASI (Halaman Akses Jalur Cepat)
    <span style="font-weight: normal; margin-left: 5px;">Sistem Navigasi Admin sengaja dinonaktifkan untuk keamanaan.</span>
    <a href="{{ route('magic.exit') }}" style="text-decoration: underline; margin-left: 15px; color: #ffeb3b; padding: 4px 8px; border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 4px; display: inline-block;">❌ Keluar Mode Pekerja</a>
</div>
@endif

<div id="app-shell">
    <!-- BACKDROP (mobile) -->
    <div id="backdrop" onclick="closeMobileSidebar()"></div>

    <!-- ══════════════ SIDEBAR ══════════════ -->
    <aside id="sidebar">
        <!-- Logo -->
        <div class="sidebar-logo">
            <div class="logo-icon">
                <img src="{{ asset('images/Logo FC.png') }}" alt="Pakuan Food Court">
            </div>
            <div class="logo-text">
                <h1>Pakuan Food Court</h1>
                <p>Admin Console 3D</p>
            </div>
        </div>

        <!-- AI Button -->
        <a href="{{ route('admin.ai.chat.view') }}" class="ai-button">
            <div class="ai-icon">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div class="ai-label flex-1">
                <p>AI Assistant</p>
                <p>Online &amp; Ready</p>
            </div>
            <div class="ai-pulse"></div>
        </a>

        <!-- Navigation -->
        <nav class="nav-scroll">

            @if(\App\Models\AppFeature::isActive('dashboard-main'))
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <svg class="w-4.5 h-4.5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:18px;height:18px;margin-right:12px">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                Dashboard
            </a>
            @endif

            <!-- Denah 3D Builder (Prominent Direct Link) -->
            <a href="{{ route('admin.denah.index') }}" class="nav-link nav-denah-featured {{ request()->routeIs('admin.denah.*') ? 'active' : '' }}">
                <svg style="width:18px;height:18px;margin-right:12px;color:#34D399" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
                <span style="font-weight:700;color:#FFFDF9">Denah 3D Builder</span>
            </a>

            @php
                $showMasterData = \App\Models\AppFeature::isActive('md-jenis-tenant') || 
                                 \App\Models\AppFeature::isActive('md-jenis-menu') || 
                                 \App\Models\AppFeature::isActive('md-jenis-ba') || 
                                 \App\Models\AppFeature::isActive('md-nama-surat') ||
                                 \App\Models\AppFeature::isActive('md-galeri');
            @endphp
            @if($showMasterData)
            <div class="nav-section">Main Data</div>
            <!-- Master Data -->
            <div>
                <button onclick="toggleMenu('master')" class="nav-link w-full" style="justify-content:space-between;background:none;border:1px solid transparent;">
                    <div style="display:flex;align-items:center;">
                        <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Master Data
                    </div>
                    <svg id="arrow-master" style="width:14px;height:14px;transition:transform 0.3s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="menu-master" class="hidden" style="margin-top:2px">
                    @if(\App\Models\AppFeature::isActive('md-jenis-tenant'))
                    <a href="{{ route('admin.jenis-tenant') }}" class="nav-link submenu-item">Jenis Tenant</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('md-jenis-menu'))
                    <a href="{{ route('admin.jenis-menu.index') }}" class="nav-link submenu-item">Jenis Menu</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('md-jenis-ba'))
                    <a href="{{ route('admin.jenis-berita-acara.index') }}" class="nav-link submenu-item">Jenis Berita Acara</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('md-nama-surat'))
                    <a href="{{ route('admin.jenis-surat.index') }}" class="nav-link submenu-item">Nama Surat</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('md-galeri'))
                    <a href="{{ route('admin.gallery.index') }}" class="nav-link submenu-item">Galeri Foto</a>
                    @endif
                </div>
            </div>
            @endif

            @php
                $showTenant = \App\Models\AppFeature::isActive('tenant-masuk') || 
                              \App\Models\AppFeature::isActive('tenant-keluar') || 
                              \App\Models\AppFeature::isActive('tenant-history') || 
                              \App\Models\AppFeature::isActive('tenant-kontrak') || 
                              \App\Models\AppFeature::isActive('tenant-occupancy') || 
                              \App\Models\AppFeature::isActive('tenant-menu');
            @endphp
            <!-- Manajemen Tenant -->
            @if($showTenant)
            <div>
                <button onclick="toggleMenu('tenant')" class="nav-link w-full" style="justify-content:space-between;background:none;border:1px solid transparent;">
                    <div style="display:flex;align-items:center;">
                        <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Manajemen Tenant
                    </div>
                    <svg id="arrow-tenant" style="width:14px;height:14px;transition:transform 0.3s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="menu-tenant" class="hidden" style="margin-top:2px">
                    @if(\App\Models\AppFeature::isActive('tenant-masuk'))
                    <a href="{{ route('admin.tenant-masuk.index') }}" class="nav-link submenu-item">Tenant Masuk</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('tenant-keluar'))
                    <a href="{{ route('admin.tenant-keluar.index') }}" class="nav-link submenu-item">Tenant Keluar</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('tenant-history'))
                    <a href="{{ route('admin.history-tenant.index') }}" class="nav-link submenu-item">History Tenant</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('tenant-kontrak'))
                    <a href="{{ route('admin.kontrak-sewa.index') }}" class="nav-link submenu-item">Kontrak Sewa</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('tenant-occupancy'))
                    <a href="{{ route('admin.occupancy-monitoring.index') }}" class="nav-link submenu-item">Occupancy Monitoring</a>
                    @endif
                    <a href="{{ route('admin.denah.index') }}" class="nav-link submenu-item" style="color:#34D399;font-weight:600">Denah 3D Builder</a>
                    @if(\App\Models\AppFeature::isActive('tenant-menu'))
                    <a href="{{ route('admin.daftar-menu.index') }}" class="nav-link submenu-item">Daftar Menu</a>
                    @endif
                    @php
                        $sidebarPendingCount = 0;
                        if (\Illuminate\Support\Facades\Schema::hasTable('menu_submissions')) {
                            $sidebarPendingCount = \App\Models\MenuSubmission::whereIn('status', ['pending', 'test_food'])->count();
                        }
                    @endphp
                    <a href="{{ route('admin.pengajuan-menu.index') }}" class="nav-link submenu-item" style="display:flex;justify-content:space-between;align-items:center">
                        <span>Pengajuan Menu</span>
                        @if($sidebarPendingCount > 0)
                            <span class="badge" style="background:rgba(245,158,11,0.25);color:#fbbf24;font-size:0.65rem;padding:2px 7px;border-radius:10px;font-weight:700">
                                {{ $sidebarPendingCount }}
                            </span>
                        @endif
                    </a>
                    @if(\App\Models\AppFeature::isActive('tenant-menu-rekomendasi'))
                    <a href="{{ route('admin.menu-rekomendasi.index') }}" class="nav-link submenu-item">Menu Rekomendasi</a>
                    @endif
                </div>
            </div>
            @endif

            @if(\App\Models\AppFeature::isActive('ana-tren-bayar'))
            <div class="nav-section">Analytics</div>
            <a href="{{ route('admin.analysis.payment') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Tren Pembayaran
            </a>
            @endif

            @php
                $showFinance = \App\Models\AppFeature::isActive('fin-invoice') || 
                               \App\Models\AppFeature::isActive('fin-batch-invoice') || 
                               \App\Models\AppFeature::isActive('fin-pembayaran') || 
                               \App\Models\AppFeature::isActive('fin-piutang') || 
                               \App\Models\AppFeature::isActive('fin-reminder') || 
                               \App\Models\AppFeature::isActive('fin-dep-masuk') || 
                               \App\Models\AppFeature::isActive('fin-dep-keluar') || 
                               \App\Models\AppFeature::isActive('fin-mon-deposit');
            @endphp
            @if($showFinance)
            <div class="nav-section">Finance</div>
            <div>
                <button onclick="toggleMenu('finance')" class="nav-link w-full" style="justify-content:space-between;background:none;border:1px solid transparent;">
                    <div style="display:flex;align-items:center;">
                        <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Keuangan & Invoice
                    </div>
                    <svg id="arrow-finance" style="width:14px;height:14px;transition:transform 0.3s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="menu-finance" class="hidden" style="margin-top:2px">
                    @if(\App\Models\AppFeature::isActive('fin-invoice'))
                    <a href="{{ route('admin.invoice.index') }}" class="nav-link submenu-item">Invoice Tagihan</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('fin-batch-invoice'))
                    <a href="{{ route('admin.invoice.create.all') }}" class="nav-link submenu-item" style="color:#F4A26B;font-weight:600">+ Buat Invoice Batch</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('fin-pembayaran'))
                    <a href="{{ route('admin.pembayaran.index') }}" class="nav-link submenu-item">Data Pembayaran</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('fin-piutang'))
                    <a href="{{ route('admin.monitoring-pembayaran.index') }}" class="nav-link submenu-item">Monitoring Piutang</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('fin-reminder'))
                    <a href="{{ route('admin.monitoring.reminder_page') }}" class="nav-link submenu-item" style="color:#f87171">Reminder Tagihan</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('fin-dep-masuk'))
                    <a href="{{ route('admin.deposit-masuk.index') }}" class="nav-link submenu-item">Deposit Masuk</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('fin-dep-keluar'))
                    <a href="{{ route('admin.deposit-keluar.index') }}" class="nav-link submenu-item">Deposit Keluar</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('fin-mon-deposit'))
                    <a href="{{ route('admin.monitoring-deposit.index') }}" class="nav-link submenu-item">Monitoring Deposit</a>
                    @endif
                </div>
            </div>
            @endif

            @php
                $showProposal = \App\Models\AppFeature::isActive('prop-masuk') || 
                                 \App\Models\AppFeature::isActive('prop-seleksi') || 
                                 \App\Models\AppFeature::isActive('prop-tambah') || 
                                 \App\Models\AppFeature::isActive('prop-mon') ||
                                 \App\Models\AppFeature::isActive('prop-pengajuan-lihat') ||
                                 \App\Models\AppFeature::isActive('prop-pengajuan-buat') ||
                                 \App\Models\AppFeature::isActive('prop-acc-lihat') ||
                                 \App\Models\AppFeature::isActive('prop-acc-buat') ||
                                 \App\Models\AppFeature::isActive('prop-landing');
            @endphp
            @if($showProposal)
            <div class="nav-section">Administrasi</div>
            <div>
                <button onclick="toggleMenu('proposal')" class="nav-link w-full" style="justify-content:space-between;background:none;border:1px solid transparent;">
                    <div style="display:flex;align-items:center;">
                        <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Proposal
                    </div>
                    <svg id="arrow-proposal" style="width:14px;height:14px;transition:transform 0.3s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="menu-proposal" class="hidden" style="margin-top:2px">
                    @if(\App\Models\AppFeature::isActive('prop-masuk'))
                    <a href="{{ route('admin.proposal.index') }}" class="nav-link submenu-item">Proposal Masuk</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('prop-landing'))
                    <a href="{{ route('admin.proposal-landing.index') }}" class="nav-link submenu-item">Proposal Landing</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('prop-seleksi'))
                    <a href="{{ route('admin.seleksi-proposal.index') }}" class="nav-link submenu-item">Seleksi Proposal</a>
                    @endif
                    @if(in_array(Auth::user()->role, ['admin', 'spv']))
                        @if(\App\Models\AppFeature::isActive('prop-tambah'))
                        <a href="{{ route('admin.seleksi-proposal.create') }}" class="nav-link submenu-item">+ Tambah Proposal</a>
                        @endif
                    @endif
                    @if(\App\Models\AppFeature::isActive('prop-mon'))
                    <a href="{{ route('admin.monitoring-proposal.index') }}" class="nav-link submenu-item">Monitoring Proposal</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('prop-pengajuan-lihat'))
                    <a href="{{ route('admin.pengajuan-proposal.index') }}" class="nav-link submenu-item">Pengajuan Proposal Ke Keuangan</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('prop-pengajuan-buat'))
                    <a href="{{ route('admin.pengajuan-proposal.create') }}" class="nav-link submenu-item" style="color:#F4A26B;font-weight:600">+ Buat Proposal Ke Keuangan</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('prop-acc-lihat'))
                    <a href="{{ route('admin.proposal-acc.index') }}" class="nav-link submenu-item">Lihat Proposal ACC</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('prop-acc-buat'))
                    <a href="{{ route('admin.proposal-acc.create') }}" class="nav-link submenu-item" style="color:#10b981;font-weight:600">+ ACC Proposal</a>
                    @endif
                </div>
            </div>
            @endif

            @if(\App\Models\AppFeature::isActive('ba-main'))
            <a href="{{ route('admin.berita-acara.index') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                Berita Acara
            </a>
            @endif
            @if(\App\Models\AppFeature::isActive('kerusakan-main'))
            <a href="{{ route('admin.laporan-kerusakan.index') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Laporan Kerusakan
            </a>
            @endif
            @if(\App\Models\AppFeature::isActive('komplain-main'))
            <a href="{{ route('admin.komplain.index') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                Pengelolaan Komplain
            </a>
            @endif
            @if(\App\Models\AppFeature::isActive('saran-main'))
            <a href="{{ route('admin.saran.index') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Saran & Kritik Public
            </a>
            @endif

            <div class="nav-section">Website</div>
            <a href="{{ route('admin.mitra.index') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Mitra Brand
            </a>

            @php
                $showOperasional = \App\Models\AppFeature::isActive('ops-meja') || 
                                   \App\Models\AppFeature::isActive('ops-log-scan') || 
                                   \App\Models\AppFeature::isActive('lelang-main');
            @endphp
            @if($showOperasional)
            <div class="nav-section">Operasional</div>
            @if(\App\Models\AppFeature::isActive('ops-meja'))
            <a href="{{ route('admin.monitoring-meja') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                Monitoring Meja (QR)
            </a>
            @endif
            @if(\App\Models\AppFeature::isActive('ops-log-scan'))
            <a href="{{ route('admin.log-pengunjung-meja') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                Log Scan Pelanggan
            </a>
            @endif
            @if(\App\Models\AppFeature::isActive('lelang-main'))
            <a href="{{ route('admin.barang-lelang.index') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                Barang Lelang
            </a>
            @endif
            @endif

            @php
                $showSurat = \App\Models\AppFeature::isActive('surat-daftar') || 
                             \App\Models\AppFeature::isActive('surat-buat');
            @endphp
            @if($showSurat)
            <div class="nav-section">Persuratan</div>
            <div>
                <button onclick="toggleMenu('surat')" class="nav-link w-full" style="justify-content:space-between;background:none;border:1px solid transparent;">
                    <div style="display:flex;align-items:center;">
                        <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Pembuatan Surat
                    </div>
                    <svg id="arrow-surat" style="width:14px;height:14px;transition:transform 0.3s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="menu-surat" class="hidden" style="margin-top:2px">
                    @if(\App\Models\AppFeature::isActive('surat-daftar'))
                    <a href="{{ route('admin.surat.index') }}" class="nav-link submenu-item">Daftar Surat</a>
                    @endif
                    @if(\App\Models\AppFeature::isActive('surat-buat'))
                    <a href="{{ route('admin.surat.create') }}" class="nav-link submenu-item">+ Buat Surat Baru</a>
                    @endif
                    <a href="{{ route('admin.surat-keputusan.index') }}" class="nav-link submenu-item">Surat Keputusan (Keluar)</a>
                </div>
            </div>
            @endif

            @if(\App\Models\AppFeature::isActive('sys-mgmt'))
            <div class="nav-section">System</div>
            <div>
                <button onclick="toggleMenu('system')" class="nav-link w-full" style="justify-content:space-between;background:none;border:1px solid transparent;">
                    <div style="display:flex;align-items:center;">
                        <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Pengaturan
                    </div>
                    <svg id="arrow-system" style="width:14px;height:14px;transition:transform 0.3s" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div id="menu-system" class="hidden" style="margin-top:2px">
                    <a href="{{ route('admin.users.index') }}" class="nav-link submenu-item">Manajemen Sistem</a>
                </div>
            </div>
            @endif

            @php
                $showTools = \App\Models\AppFeature::isActive('tools-akun-tenant') || 
                             \App\Models\AppFeature::isActive('sys-magic-links') || true;
            @endphp
            @if($showTools)
            <div class="nav-section">Tools</div>
            @if(\App\Models\AppFeature::isActive('tools-akun-tenant'))
            <a href="{{ route('admin.tenant-accounts.index') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Akun Tenant
            </a>
            @endif

            @if(\App\Models\AppFeature::isActive('sys-magic-links'))
            <a href="{{ route('admin.magic-links.index') }}" class="nav-link" style="color: #10b981;">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                Manajer Link & QR Code
            </a>
            @endif

            <a href="{{ route('admin.barcode-generator.index') }}" class="nav-link" style="color: #0ea5e9;">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                Pembuat Barcode / QR
            </a>
            @endif

            <div class="glow-divider"></div>

            <form action="{{ route('admin.logout') }}" method="POST" id="logout-form" style="display: none;">
                @csrf
            </form>
            <a href="#" class="nav-link" style="color: #f87171;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Logout
            </a>
        </nav>
    </aside>

    <!-- ══════════════ MAIN ══════════════ -->
    <div id="main-content">

        <!-- Topbar -->
        <header id="topbar">
            <div style="display:flex;align-items:center">
                <button class="topbar-toggle" onclick="toggleSidebar()" id="toggleBtn">
                    <svg width="18" height="18" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                </button>
                <span class="topbar-title">@yield('title')</span>
            </div>

            <div style="display:flex;align-items:center;gap:12px">
                <!-- Theme Switcher -->
                <div class="theme-switcher">
                    <div class="theme-opt" id="theme-light" onclick="setTheme('light')" title="Warm Tactile 3D (Default)">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="theme-opt" id="theme-dark" onclick="setTheme('dark')" title="Dark Emerald 3D">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    </div>
                    <div class="theme-opt" id="theme-midnight" onclick="setTheme('midnight')" title="Midnight Slate 3D">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                    </div>
                </div>

                <div style="text-align:right;display:none" class="md-show">
                    <p style="font-size:0.8rem;font-weight:700;color:var(--text-main)">{{ Auth::user()->name }}</p>
                    <p style="font-size:9px;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted)">{{ Auth::user()->role }}</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=132A24&color=FFFDF9&bold=true" class="topbar-avatar" alt="Admin">
            </div>
        </header>

        <!-- Page Content -->
        <main id="page-body">
            @yield('content')
        </main>

    </div><!-- /main-content -->
</div><!-- /app-shell -->

<style>
    @media (min-width: 768px) {
        .md-show { display: block !important; }
    }
</style>

<script>
    const sidebar   = document.getElementById('sidebar');
    const main      = document.getElementById('main-content');
    const backdrop  = document.getElementById('backdrop');
    const sidebarW  = getComputedStyle(document.documentElement).getPropertyValue('--sidebar-w').trim();

    function toggleSidebar() {
        if (window.innerWidth >= 1024) {
            const open = sidebar.classList.contains('sidebar-open') || sidebar.getBoundingClientRect().left === 0;
            if (open) {
                sidebar.style.transform = 'translateX(calc(-1 * ' + sidebarW + '))';
                main.style.marginLeft = '0';
                localStorage.setItem('sidebarState','closed');
            } else {
                sidebar.style.transform = 'translateX(0)';
                main.style.marginLeft = sidebarW;
                localStorage.setItem('sidebarState','open');
            }
            setTimeout(() => window.dispatchEvent(new Event('resize')), 350);
        } else {
            openMobileSidebar();
        }
    }

    function openMobileSidebar() {
        sidebar.style.transform = 'translateX(0)';
        backdrop.classList.add('visible');
    }
    function closeMobileSidebar() {
        sidebar.style.transform = 'translateX(calc(-1 * ' + sidebarW + '))';
        backdrop.classList.remove('visible');
    }

    function toggleMenu(id) {
        const menu  = document.getElementById('menu-' + id);
        const arrow = document.getElementById('arrow-' + id);
        if (!menu) return;
        menu.classList.toggle('hidden');
        if (arrow) arrow.style.transform = menu.classList.contains('hidden') ? '' : 'rotate(180deg)';
    }

    function setTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('admin-theme-v2', theme);
        
        // Update active class in switcher
        document.querySelectorAll('.theme-opt').forEach(opt => opt.classList.remove('active'));
        const activeOpt = document.getElementById('theme-' + theme);
        if (activeOpt) activeOpt.classList.add('active');

        window.dispatchEvent(new CustomEvent('admin-theme-changed', { detail: { theme } }));
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Restore theme (default: Warm Tactile 3D 'light')
        const savedTheme = localStorage.getItem('admin-theme-v2') || 'light';
        setTheme(savedTheme);

        // Restore sidebar state
        if (window.innerWidth >= 1024) {
            const state = localStorage.getItem('sidebarState');
            if (state === 'closed') {
                sidebar.style.transform = 'translateX(calc(-1 * ' + sidebarW + '))';
                main.style.marginLeft = '0';
            } else {
                sidebar.style.transform = 'translateX(0)';
                main.style.marginLeft = sidebarW;
            }
        }

        // Active link
        const currentUrl = window.location.href;
        document.querySelectorAll('a.nav-link').forEach(link => {
            if (link.href === currentUrl || currentUrl.startsWith(link.href + '/')) {
                link.classList.add('active');
                const parentMenu = link.closest('[id^="menu-"]');
                if (parentMenu) {
                    parentMenu.classList.remove('hidden');
                    const key = parentMenu.id.replace('menu-','');
                    const arrow = document.getElementById('arrow-' + key);
                    if (arrow) arrow.style.transform = 'rotate(180deg)';
                }
            }
        });
    });
</script>

<!-- Real-time Refresh -->
<script type="module">
    if (window.Echo && typeof window.Echo.channel === 'function') {
        window.Echo.channel('global-updates')
            .listen('.data.changed', (e) => {
                const tag = document.activeElement ? document.activeElement.tagName : '';
                if (tag !== 'INPUT' && tag !== 'TEXTAREA' && tag !== 'SELECT') {
                    window.location.reload();
                }
            });
    }
</script>

{{-- PakuBot AI Concierge Floating Widget (Admin Test Mode) --}}
@include('landing.partials.chatbot_widget')
@stack('scripts')
</body>
</html>
