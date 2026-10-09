<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — FoodCourt</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        // Immediatly set theme to avoid flickering
        (function() {
            const savedTheme = localStorage.getItem('admin-theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 272px;
            --accent: #6c47ff;
            --accent-light: #8b6dff;
            --accent-glow: rgba(108, 71, 255, 0.35);
            --neon-cyan: #00d8ff;
            --neon-green: #00ff94;
            
            /* Default Neon Dark */
            --bg-main: #0a0b14;
            --bg-surface: #111225;
            --bg-card: #161831;
            --border-main: rgba(108, 71, 255, 0.18);
            --text-main: #f0f0ff;
            --text-muted: #7b7ea8;
            --topbar-bg: rgba(10, 11, 20, 0.85);
        }

        /* Light Theme */
        [data-theme="light"] {
            --bg-main: #f1f5f9;
            --bg-surface: #ffffff;
            --bg-card: #ffffff;
            --border-main: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --topbar-bg: rgba(255, 255, 255, 0.9);
            --accent: #4f46e5;
            --accent-glow: rgba(79, 70, 229, 0.15);
        }

        /* Midnight Theme */
        [data-theme="midnight"] {
            --bg-main: #0f172a;
            --bg-surface: #1e293b;
            --bg-card: #334155;
            --border-main: rgba(255,255,255,0.06);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --topbar-bg: rgba(15, 23, 42, 0.9);
            --accent: #38bdf8;
            --accent-glow: rgba(56, 189, 248, 0.2);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { height: 100%; overflow: hidden; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-main);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            transition: background 0.3s, color 0.3s;
        }

        /* ═══════════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════════ */
        #sidebar {
            position: fixed;
            top: 0; bottom: 0; left: 0;
            width: var(--sidebar-w);
            display: flex;
            flex-direction: column;
            background: var(--bg-surface);
            border-right: 1px solid var(--border-main);
            z-index: 50;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            transform: translateX(calc(-1 * var(--sidebar-w)));

            /* 3D Depth Effect */
            box-shadow:
                4px 0 40px rgba(108, 71, 255, 0.08),
                inset -1px 0 0 rgba(255,255,255,0.04);
        }
        #sidebar.sidebar-open { transform: translateX(0); }

        /* Sidebar top aurora lines */
        #sidebar::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6c47ff, #00d8ff, #00ff94, #6c47ff);
            background-size: 200% 100%;
            animation: aurora-shift 5s linear infinite;
            border-radius: 0 0 4px 4px;
        }

        @keyframes aurora-shift {
            0%   { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        /* ── Logo ── */
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border-main);
        }
        .logo-icon {
            width: 42px; height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, #6c47ff, #00d8ff);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 24px var(--accent-glow), inset 0 1px 0 rgba(255,255,255,0.2);
            position: relative;
            flex-shrink: 0;
        }
        .logo-icon::after {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: 15px;
            background: linear-gradient(135deg, rgba(108,71,255,0.5), transparent);
            z-index: -1;
        }
        .logo-text h1 { font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 700; color: #fff; }
        .logo-text p { font-size: 9px; text-transform: uppercase; letter-spacing: 0.15em; color: var(--accent-light); font-weight: 600; margin-top: 1px; }

        /* ── AI Button ── */
        .ai-button {
            margin: 16px 14px 0;
            padding: 12px 14px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(108,71,255,0.2), rgba(0,216,255,0.1));
            border: 1px solid rgba(108,71,255,0.35);
            display: flex; align-items: center; gap: 10px;
            cursor: pointer;
            transition: all 0.25s ease;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }
        .ai-button::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(108,71,255,0.3), transparent);
            opacity: 0;
            transition: opacity 0.25s;
        }
        .ai-button:hover::before { opacity: 1; }
        .ai-button:hover { border-color: var(--accent); transform: translateY(-1px); box-shadow: 0 8px 24px var(--accent-glow); }
        .ai-icon { width: 32px; height: 32px; border-radius: 10px; background: var(--accent); display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 12px var(--accent-glow); }
        .ai-label p:first-child { font-size: 0.8rem; font-weight: 700; color: #fff; }
        .ai-label p:last-child { font-size: 10px; color: var(--neon-green); font-weight: 500; }
        .ai-pulse { width: 6px; height: 6px; border-radius: 50%; background: var(--neon-green); box-shadow: 0 0 8px var(--neon-green); animation: pulse-dot 2s infinite; }
        @keyframes pulse-dot { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(0.7); } }

        /* ── Nav ── */
        .nav-scroll {
            flex: 1;
            min-height: 0; /* Ensures flex container can scroll */
            overflow-y: auto;
            padding: 16px 12px 24px;
        }
        .nav-scroll::-webkit-scrollbar { width: 3px; }
        .nav-scroll::-webkit-scrollbar-thumb { background: rgba(108,71,255,0.3); border-radius: 999px; }
        .nav-scroll::-webkit-scrollbar-track { background: transparent; }

        .nav-section {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            color: var(--text-muted);
            font-weight: 700;
            padding: 18px 8px 8px;
        }

        .nav-link {
            display: flex; align-items: center;
            padding: 10px 12px;
            margin-bottom: 2px;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.85rem;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            position: relative;
            cursor: pointer;
        }
        .nav-link svg { flex-shrink: 0; }
        .nav-link:hover {
            background: rgba(108,71,255,0.12);
            color: #fff;
            border-color: rgba(108,71,255,0.2);
        }
        .nav-link.active {
            background: linear-gradient(135deg, rgba(108,71,255,0.3), rgba(0,216,255,0.15));
            color: #fff !important;
            border-color: rgba(108,71,255,0.4);
            box-shadow: 0 4px 16px var(--accent-glow), inset 0 1px 0 rgba(255,255,255,0.08);
            font-weight: 600;
        }
        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; bottom: 20%;
            width: 3px;
            background: linear-gradient(180deg, var(--accent), var(--neon-cyan));
            border-radius: 0 2px 2px 0;
            box-shadow: 0 0 8px var(--accent);
        }

        .submenu-item {
            padding-left: 3rem;
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        /* ═══════════════════════════════════════════
           TOPBAR
        ═══════════════════════════════════════════ */
        #topbar {
            position: sticky; top: 0;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px;
            background: var(--topbar-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-main);
            z-index: 20;
            flex-shrink: 0;
        }

        .topbar-toggle {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: rgba(108,71,255,0.05);
            border: 1px solid var(--border-main);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            color: var(--text-muted);
            transition: all 0.2s ease;
        }
        .topbar-toggle:hover { background: rgba(108,71,255,0.25); color: #fff; border-color: var(--accent); }

        .topbar-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1rem; font-weight: 600;
            color: var(--text-main);
            margin-left: 14px;
        }

        .topbar-avatar {
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 2px solid rgba(108,71,255,0.4);
            box-shadow: 0 4px 12px var(--accent-glow);
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .topbar-avatar:hover { border-color: var(--accent); transform: scale(1.05); }



        /* Theme Selector UI */
        .theme-switcher {
            display: flex;
            background: var(--bg-main);
            border: 1px solid var(--border-main);
            padding: 4px;
            border-radius: 12px;
            margin-right: 16px;
            gap: 4px;
        }
        .theme-opt {
            width: 28px; height: 28px;
            border-radius: 8px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
            border: 1px solid transparent;
        }
        .theme-opt:hover { background: rgba(108,71,255,0.1); }
        .theme-opt.active { background: var(--accent); border-color: rgba(255,255,255,0.2); box-shadow: 0 4px 10px var(--accent-glow); }
        .theme-opt.active svg { color: white !important; }
        .theme-opt svg { width: 14px; height: 14px; color: var(--text-muted); }

        /* ═══════════════════════════════════════════
           MAIN CONTENT
        ═══════════════════════════════════════════ */
        #app-shell {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }
        #main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: margin-left 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        #page-body {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 28px 28px;
        }
        #page-body::-webkit-scrollbar { width: 5px; }
        #page-body::-webkit-scrollbar-thumb { background: rgba(108,71,255,0.3); border-radius: 999px; }
        #page-body::-webkit-scrollbar-track { background: transparent; }

        /* ═══════════════════════════════════════════
           GLOBAL COMPONENT STYLES (3D Modern)
        ═══════════════════════════════════════════ */

        /* Cards */
        .card-3d {
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .card-3d::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(108,71,255,0.6), transparent);
        }
        .card-3d:hover {
            border-color: rgba(108,71,255,0.35);
            box-shadow: 0 20px 60px rgba(108,71,255,0.12), 0 0 0 1px rgba(108,71,255,0.1);
            transform: translateY(-3px);
        }

        /* Glass Card (light pages still referencing glass-card) */
        .glass-card {
            background: var(--bg-surface);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-main);
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .glass-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(108,71,255,0.5), transparent);
        }
        .glass-card:hover {
            border-color: rgba(108,71,255,0.35);
            box-shadow: 0 20px 60px rgba(108,71,255,0.1);
            transform: translateY(-2px);
        }

        /* Stat Glow Cards */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            border-radius: 20px;
            padding: 22px 24px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%; right: -20%;
            width: 120px; height: 120px;
            border-radius: 50%;
            opacity: 0.08;
            filter: blur(30px);
        }
        .stat-card:hover { transform: translateY(-4px); border-color: rgba(108,71,255,0.35); }

        /* Buttons */
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #6c47ff, #8b6dff);
            color: #fff; font-weight: 600; font-size: 0.875rem;
            border-radius: 12px; border: none; cursor: pointer;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 16px var(--accent-glow);
            position: relative; overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute; top: 0; left: -100%; right: 100%; bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: all 0.4s ease;
        }
        .btn-primary:hover::before { left: 100%; right: -100%; }
        .btn-primary:hover { box-shadow: 0 8px 28px var(--accent-glow); transform: translateY(-1px); }
        .btn-primary:active { transform: scale(0.97); }

        .btn-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px;
            background: rgba(108,71,255,0.1);
            color: #a89ce0; font-weight: 600; font-size: 0.875rem;
            border-radius: 12px;
            border: 1px solid rgba(108,71,255,0.25);
            cursor: pointer; text-decoration: none;
            transition: all 0.25s ease;
        }
        .btn-secondary:hover { background: rgba(108,71,255,0.2); color: #fff; border-color: rgba(108,71,255,0.5); }

        .btn-danger {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px;
            background: rgba(239,68,68,0.12);
            color: #f87171; font-weight: 600; font-size: 0.875rem;
            border-radius: 12px;
            border: 1px solid rgba(239,68,68,0.25);
            cursor: pointer; text-decoration: none;
            transition: all 0.25s ease;
        }
        .btn-danger:hover { background: rgba(239,68,68,0.25); color: #fff; border-color: rgba(239,68,68,0.5); }

        /* Tables */
        .table-3d {
            width: 100%; border-collapse: separate; border-spacing: 0 4px;
            font-size: 0.85rem;
        }
        .table-3d thead tr th {
            padding: 14px 18px;
            font-size: 9px; text-transform: uppercase; letter-spacing: 0.15em;
            color: var(--text-muted); font-weight: 700;
            background: rgba(108,71,255,0.06);
            border-top: 1px solid var(--border-main);
            border-bottom: 1px solid var(--border-main);
        }
        .table-3d thead tr th:first-child { border-left: 1px solid var(--border-main); border-radius: 10px 0 0 10px; }
        .table-3d thead tr th:last-child { border-right: 1px solid var(--border-main); border-radius: 0 10px 10px 0; }
        .table-3d tbody tr td {
            padding: 14px 18px;
            background: var(--bg-surface);
            border-top: 1px solid rgba(108,71,255,0.05);
            border-bottom: 1px solid rgba(108,71,255,0.05);
            color: var(--text-main);
            vertical-align: middle;
            transition: all 0.2s ease;
        }
        .table-3d tbody tr td:first-child { border-left: 1px solid rgba(108,71,255,0.05); border-radius: 12px 0 0 12px; }
        .table-3d tbody tr td:last-child { border-right: 1px solid rgba(108,71,255,0.05); border-radius: 0 12px 12px 0; }
        .table-3d tbody tr:hover td {
            background: rgba(108,71,255,0.1);
            border-color: rgba(108,71,255,0.2);
        }

        /* Badges */
        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 999px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; }
        .badge-success { background: rgba(0,255,148,0.12); color: #00ff94; border: 1px solid rgba(0,255,148,0.25); }
        .badge-warning { background: rgba(251,191,36,0.12); color: #fbbf24; border: 1px solid rgba(251,191,36,0.25); }
        .badge-danger  { background: rgba(239,68,68,0.12); color: #f87171; border: 1px solid rgba(239,68,68,0.25); }
        .badge-info    { background: rgba(0,216,255,0.12); color: #00d8ff; border: 1px solid rgba(0,216,255,0.25); }
        .badge-purple  { background: rgba(108,71,255,0.15); color: #a89ce0; border: 1px solid rgba(108,71,255,0.3); }

        /* Form inputs */
        .input-3d {
            width: 100%;
            padding: 11px 16px;
            background: var(--bg-main);
            border: 1px solid var(--border-main);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 0.875rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s ease;
            outline: none;
        }
        .input-3d::placeholder { color: var(--text-muted); }
        .input-3d:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
            background: rgba(10,11,20,0.8);
        }
        select.input-3d option { background: var(--dark-card); color: var(--text-primary); }

        /* Page Header */
        .page-header {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 16px; margin-bottom: 28px;
        }
        .page-header h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.6rem; font-weight: 700;
            color: var(--text-main); letter-spacing: -0.02em;
        }
        .page-header p { font-size: 0.82rem; color: var(--text-muted); margin-top: 2px; }

        /* Alert */
        .alert { padding: 14px 18px; border-radius: 14px; font-size: 0.875rem; font-weight: 500; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: rgba(0,255,148,0.1); border: 1px solid rgba(0,255,148,0.25); color: #00ff94; }
        .alert-error   { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.25); color: #f87171; }
        .alert-info    { background: rgba(0,216,255,0.1); border: 1px solid rgba(0,216,255,0.25); color: #00d8ff; }

        /* Action icon buttons */
        .icon-btn {
            width: 34px; height: 34px; border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid; cursor: pointer; transition: all 0.2s ease;
            text-decoration: none;
        }
        .icon-btn-blue   { background: rgba(96,165,250,0.1); color: #60a5fa; border-color: rgba(96,165,250,0.25); }
        .icon-btn-blue:hover   { background: rgba(96,165,250,0.25); box-shadow: 0 4px 12px rgba(96,165,250,0.25); }
        .icon-btn-amber  { background: rgba(251,191,36,0.1); color: #fbbf24; border-color: rgba(251,191,36,0.25); }
        .icon-btn-amber:hover  { background: rgba(251,191,36,0.25); box-shadow: 0 4px 12px rgba(251,191,36,0.25); }
        .icon-btn-red    { background: rgba(239,68,68,0.1); color: #f87171; border-color: rgba(239,68,68,0.25); }
        .icon-btn-red:hover    { background: rgba(239,68,68,0.25); box-shadow: 0 4px 12px rgba(239,68,68,0.25); }
        .icon-btn-purple { background: rgba(108,71,255,0.1); color: #a89ce0; border-color: rgba(108,71,255,0.25); }
        .icon-btn-purple:hover { background: rgba(108,71,255,0.25); box-shadow: 0 4px 12px var(--accent-glow); }
        .icon-btn-green  { background: rgba(0,255,148,0.1); color: #00ff94; border-color: rgba(0,255,148,0.25); }
        .icon-btn-green:hover  { background: rgba(0,255,148,0.25); box-shadow: 0 4px 12px rgba(0,255,148,0.25); }

        /* Filter tabs */
        .filter-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
        .filter-tab {
            padding: 7px 16px; border-radius: 10px;
            font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em;
            background: rgba(108,71,255,0.08); color: var(--text-muted);
            border: 1px solid var(--dark-border); cursor: pointer;
            transition: all 0.2s ease;
        }
        .filter-tab:hover { background: rgba(108,71,255,0.18); color: #fff; }
        .filter-tab.active { background: var(--accent); color: #fff; border-color: var(--accent); box-shadow: 0 4px 14px var(--accent-glow); }

        /* Glow divider */
        .glow-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(108,71,255,0.5), transparent);
            margin: 24px 0;
        }

        /* Backdrop mobile */
        #backdrop { position: fixed; inset: 0; z-index: 40; background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); opacity: 0; pointer-events: none; transition: opacity 0.3s; }
        #backdrop.visible { opacity: 1; pointer-events: auto; }

        /* Scrollbar global */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-thumb { background: rgba(108,71,255,0.3); border-radius: 999px; }
        ::-webkit-scrollbar-track { background: transparent; }

        /* ═══════════════════════════════════════════
           GLOBAL AUTO-DARK MODE FOR LEGACY PAGES
        ═══════════════════════════════════════════ */
        body:not(.force-light-theme) #main-content .bg-white {
            background: rgba(10, 11, 20, 0.4) !important;
            border: 1px solid var(--dark-border) !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.2) !important;
            color: var(--text-primary) !important;
        }
        body:not(.force-light-theme) #main-content .bg-gray-50, body:not(.force-light-theme) #main-content .bg-gray-100 {
            background: rgba(16, 18, 35, 0.5) !important;
            border-color: var(--dark-border) !important;
            color: var(--text-primary) !important;
        }
        body:not(.force-light-theme) #main-content .bg-red-50, body:not(.force-light-theme) #main-content .bg-red-100 {
            background: rgba(239, 68, 68, 0.1) !important;
            border-color: rgba(239, 68, 68, 0.3) !important;
            color: #fca5a5 !important;
        }
        body:not(.force-light-theme) #main-content .bg-blue-50, body:not(.force-light-theme) #main-content .bg-blue-100 {
            background: rgba(59, 130, 246, 0.1) !important;
            border-color: rgba(59, 130, 246, 0.3) !important;
            color: #93c5fd !important;
        }
        body:not(.force-light-theme) #main-content .bg-green-50, body:not(.force-light-theme) #main-content .bg-green-100 {
            background: rgba(16, 185, 129, 0.1) !important;
            border-color: rgba(16, 185, 129, 0.3) !important;
            color: #6ee7b7 !important;
        }
        body:not(.force-light-theme) #main-content .bg-yellow-50, body:not(.force-light-theme) #main-content .bg-yellow-100 {
            background: rgba(245, 158, 11, 0.1) !important;
            border-color: rgba(245, 158, 11, 0.3) !important;
            color: #fcd34d !important;
        }
        body:not(.force-light-theme) #main-content .text-gray-900, body:not(.force-light-theme) #main-content .text-gray-800, body:not(.force-light-theme) #main-content .text-black {
            color: #ffffff !important;
        }
        body:not(.force-light-theme) #main-content .text-gray-700, body:not(.force-light-theme) #main-content .text-gray-600, body:not(.force-light-theme) #main-content .text-gray-500 {
            color: var(--text-muted) !important;
        }
        body:not(.force-light-theme) #main-content input[type="text"], body:not(.force-light-theme) #main-content input[type="email"], body:not(.force-light-theme) #main-content input[type="password"], body:not(.force-light-theme) #main-content input[type="number"], body:not(.force-light-theme) #main-content input[type="date"], body:not(.force-light-theme) #main-content select, body:not(.force-light-theme) #main-content textarea {
            background: rgba(10, 11, 20, 0.6) !important;
            border: 1px solid var(--dark-border) !important;
            color: #ffffff !important;
        }
        body:not(.force-light-theme) #main-content table, body:not(.force-light-theme) #main-content th, body:not(.force-light-theme) #main-content td {
            border-color: var(--dark-border) !important;
        }
        body:not(.force-light-theme) #main-content th {
            background: rgba(108, 71, 255, 0.1) !important;
            color: var(--text-primary) !important;
        }
        body:not(.force-light-theme) #main-content tbody tr:hover {
            background: rgba(255, 255, 255, 0.05) !important;
        }
        body:not(.force-light-theme) #main-content .border-gray-200, body:not(.force-light-theme) #main-content .border-gray-300, body:not(.force-light-theme) #main-content .border-b, body:not(.force-light-theme) #main-content .border-t, body:not(.force-light-theme) #main-content .border, body:not(.force-light-theme) #main-content .border-l, body:not(.force-light-theme) #main-content .border-r {
            border-color: var(--dark-border) !important;
        }
        body:not(.force-light-theme) #main-content .shadow, body:not(.force-light-theme) #main-content .shadow-sm, body:not(.force-light-theme) #main-content .shadow-md, body:not(.force-light-theme) #main-content .shadow-lg {
            box-shadow: none !important;
        }
        body:not(.force-light-theme) #main-content .bg-blue-600, body:not(.force-light-theme) #main-content .bg-blue-500 {
            background: linear-gradient(135deg, #6c47ff, #8b6dff) !important;
            border: none !important;
            box-shadow: 0 4px 16px var(--accent-glow) !important;
        }
        body:not(.force-light-theme) #main-content .text-blue-600, body:not(.force-light-theme) #main-content .text-blue-500 {
            color: var(--accent-light) !important;
        }
        body:not(.force-light-theme) #main-content a.text-blue-600:hover {
            color: var(--neon-cyan) !important;
        }
        /* Hide old headers in legacy pages inside #page-body */
        body:not(.force-light-theme) #page-body > header.bg-white { display: none !important; }

        /* Responsive */
        @media (min-width: 1024px) {
            #sidebar { transform: translateX(0); }
            #main-content { margin-left: var(--sidebar-w); }
        }
        @media (max-width: 1023px) {
            #page-body { padding: 16px; }
        }
    </style>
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
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <div class="logo-text">
                <h1>FoodCourt</h1>
                <p>Admin Panel</p>
            </div>
        </div>

        <!-- AI Button -->
        @if(\App\Models\AppFeature::isActive('ai-chat'))
        <a href="{{ route('admin.ai.chat.view') }}" class="ai-button">
            <div class="ai-icon">
                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div class="ai-label flex-1">
                <p>AI Assistant</p>
                <p>Online & Ready</p>
            </div>
            <div class="ai-pulse"></div>
        </a>
        @endif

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
            <a href="{{ route('admin.denah.index') }}" class="nav-link {{ request()->routeIs('admin.denah.*') ? 'active' : '' }}" style="background: rgba(108, 71, 255, 0.15); border: 1px solid rgba(108, 71, 255, 0.35); margin: 6px 0; border-radius: 12px;">
                <svg style="width:18px;height:18px;margin-right:12px;color:#00ff94" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
                <span style="font-weight:700;color:#ffffff">🗺️ Denah 3D Builder</span>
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
                    <a href="{{ route('admin.denah.index') }}" class="nav-link submenu-item" style="color:#00ff94;font-weight:600">🗺️ Denah 3D Builder</a>
                    @if(\App\Models\AppFeature::isActive('tenant-menu'))
                    <a href="{{ route('admin.daftar-menu.index') }}" class="nav-link submenu-item">Daftar Menu</a>
                    @endif
                    @php
                        $sidebarPendingCount = 0;
                        if (\Illuminate\Support\Facades\Schema::hasTable('menu_submissions')) {
                            $sidebarPendingCount = \App\Models\MenuSubmission::where('status', 'pending')->count();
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
                    <a href="{{ route('admin.invoice.create.all') }}" class="nav-link submenu-item" style="color:#818cf8;font-weight:600">+ Buat Invoice Batch</a>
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
                    <a href="{{ route('admin.pengajuan-proposal.create') }}" class="nav-link submenu-item" style="color:#818cf8;font-weight:600">+ Buat Proposal Ke Keuangan</a>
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

            <div class="nav-section">Event</div>
            <a href="{{ route('admin.jadwal-event.index') }}" class="nav-link">
                <svg style="width:18px;height:18px;margin-right:12px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Jadwal Event
            </a>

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
                    <div class="theme-opt" id="theme-dark" onclick="setTheme('dark')" title="Neon Dark">
                        <svg fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    </div>
                    <div class="theme-opt" id="theme-light" onclick="setTheme('light')" title="Modern Light">
                        <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="theme-opt" id="theme-midnight" onclick="setTheme('midnight')" title="Midnight Blue">
                        <svg fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                    </div>
                </div>

                <div style="text-align:right;display:none" class="md-show">
                    <p style="font-size:0.8rem;font-weight:700;color:var(--text-main)">{{ Auth::user()->name }}</p>
                    <p style="font-size:9px;text-transform:uppercase;letter-spacing:0.1em;color:var(--text-muted)">{{ Auth::user()->role }}</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6c47ff&color=fff&bold=true" class="topbar-avatar" alt="Admin">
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
        localStorage.setItem('admin-theme', theme);
        
        // Update active class in switcher
        document.querySelectorAll('.theme-opt').forEach(opt => opt.classList.remove('active'));
        const activeOpt = document.getElementById('theme-' + theme);
        if (activeOpt) activeOpt.classList.add('active');
        
        // Custom adjustments if needed
        console.log('Theme set to:', theme);
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Restore theme
        const savedTheme = localStorage.getItem('admin-theme') || 'dark';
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
    window.Echo.channel('global-updates')
        .listen('.data.changed', (e) => {
            const tag = document.activeElement.tagName;
            if (tag !== 'INPUT' && tag !== 'TEXTAREA') {
                window.location.reload();
            }
        });
</script>
</body>
</html>
