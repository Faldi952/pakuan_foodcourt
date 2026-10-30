<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard {{ $tenant->nama_tenant }} — Portal Mitra Pakuan Food Court</title>

    <link rel="icon" href="{{ asset('images/Logo FC.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 265px;
            --header-h: 64px;
            --bg-body: #f6f8f5;
            --bg-sidebar: #ffffff;
            --bg-card: #ffffff;
            --bg-input: #fbfcfa;
            --border: #e3eae2;
            --primary: #20836b;
            --primary-hover: #196b57;
            --emerald: #20836b;
            --amber: #f59e0b;
            --danger: #ef4444;
            --text-main: #293f34;
            --text-muted: #738176;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* OVERLAY MOBILE */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 90;
            backdrop-filter: blur(2px);
        }
        .sidebar-overlay.show { display: block; }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-w);
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease;
        }

        body.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
        }

        .sidebar-brand {
            height: var(--header-h);
            padding: 0 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        .brand-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(99, 102, 241, 0.15);
            border: 1px solid rgba(99, 102, 241, 0.35);
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sidebar-user {
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.02);
        }

        .sidebar-user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            overflow: hidden;
            background: #edf3e9;
            border: 1px solid rgba(99, 102, 241, 0.4);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-nav {
            flex: 1;
            padding: 14px 12px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-group-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 10px 10px 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: none;
            background: transparent;
            color: #526559;
            font-size: 0.85rem;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-main);
        }

        .nav-link.active {
            background: var(--primary);
            color: var(--text-main);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .nav-link-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid var(--border);
        }

        /* MAIN WRAPPER (HEADER + CONTENT + FOOTER) */
        .layout-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        body.sidebar-collapsed .layout-main {
            margin-left: 0;
        }

        /* HEADER / TOPBAR */
        .app-header {
            position: sticky;
            top: 0;
            z-index: 80;
            height: var(--header-h);
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 0 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        /* TOMBOL GARIS 3 HAMBURGER */
        .hamburger-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--text-main);
            cursor: pointer;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: background 0.15s;
        }

        .hamburger-btn:hover {
            background: #334155;
        }

        .hamburger-line {
            width: 18px;
            height: 2px;
            background: #466451;
            border-radius: 2px;
        }

        .header-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* CONTENT AREA */
        .app-content {
            flex: 1;
            padding: 24px 22px;
            max-width: 1180px;
            width: 100%;
            margin: 0 auto;
        }

        /* FOOTER */
        .app-footer {
            background: var(--bg-sidebar);
            border-top: 1px solid var(--border);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        /* CARDS & COMPONENTS */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }

        .card-head h2 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-box {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
        }

        .stat-box .label {
            font-size: 0.72rem;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .stat-box .val {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-main);
        }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 9px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: opacity 0.15s;
        }
        .btn:hover { opacity: 0.92; }
        .btn-primary { background: var(--primary); color: var(--text-main); }
        .btn-emerald { background: var(--emerald); color: var(--text-main); }
        .btn-amber { background: rgba(245, 158, 11, 0.18); color: #94691d; border: 1px solid rgba(245, 158, 11, 0.4); }
        .btn-danger { background: rgba(239, 68, 68, 0.18); color: #bc4545; border: 1px solid rgba(239, 68, 68, 0.4); }
        .btn-outline { background: rgba(255, 255, 255, 0.05); color: #526559; border: 1px solid var(--border); }

        /* FORMS */
        .form-group { margin-bottom: 14px; }
        .form-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #526559;
            margin-bottom: 6px;
        }
        .form-input {
            width: 100%;
            background: var(--bg-input);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 9px 12px;
            color: var(--text-main);
            font-size: 0.85rem;
            outline: none;
        }
        .form-input:focus { border-color: var(--primary); }
        .grid-2 { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr); gap: 20px; }
        .grid-2 > * { min-width: 0; overflow-wrap: anywhere; }

        /* MENU LIST */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 14px;
        }

        .menu-item-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* BADGES */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 99px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        .badge-green { background: rgba(16, 185, 129, 0.16); color: #238568; }
        .badge-amber { background: rgba(245, 158, 11, 0.16); color: #94691d; }
        .badge-purple { background: rgba(168, 85, 247, 0.2); color: #8358ad; }
        .badge-red { background: rgba(239, 68, 68, 0.16); color: #bc4545; }
        .badge-blue { background: rgba(59, 130, 246, 0.16); color: #3975a5; }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .alert-ok { background: rgba(16, 185, 129, 0.16); border: 1px solid rgba(16, 185, 129, 0.4); color: #287956; }
        .alert-err { background: rgba(239, 68, 68, 0.16); border: 1px solid rgba(239, 68, 68, 0.4); color: #bc4545; }

        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            body.sidebar-mobile-open .sidebar { transform: translateX(0); }
            .layout-main { margin-left: 0 !important; }
            .grid-2 { grid-template-columns: 1fr; }
        }

        /* White and sage tenant workspace. */
        :root { color-scheme: light; --sidebar-w: 256px; --header-h: 76px; }
        body { -webkit-font-smoothing: antialiased; }
        button, input, select, textarea { font-family: inherit; }
        :focus-visible { outline: 3px solid #6cac93; outline-offset: 3px; }
        .sidebar { box-shadow: 5px 0 30px #294f3103; }
        .sidebar-brand { padding-inline: 24px; }
        .brand-logo { background: #f6f9f1; border-color: #e1e9d9; border-radius: 12px; width: 40px; height: 40px; }
        .sidebar-user { margin: 20px 14px 10px; border: 1px solid var(--border); border-radius: 15px; padding: 14px 12px; background: linear-gradient(135deg, #fff, #f4f8ee); }
        .sidebar-user-avatar { background: #edf3e7; border-color: #dae6d2; border-radius: 13px; }
        .sidebar-nav { padding: 4px 14px 16px; gap: 6px; }
        .nav-group-label { color: #879582; font-size: 10px; letter-spacing: .12em; padding: 19px 12px 7px; }
        .nav-link { padding: 12px; font-size: 12px; color: #70806f; font-weight: 500; border-radius: 12px; }
        .nav-link:hover { background: #f0f5ec; color: #327155; }
        .nav-link.active { background: #eaf3e5; color: #2d7459; box-shadow: inset 3px 0 0 #3e8c6b; font-weight: 700; }
        .nav-link-left > span:first-child { display: grid; place-items: center; width: 25px; height: 25px; border-radius: 7px; background: #ffffff88; }
        .sidebar-footer { padding: 18px; }
        .app-header { padding-inline: 32px; }
        .header-title { font-size: 14px; letter-spacing: -.025em; }
        .hamburger-btn { border-radius: 12px; background: #fff; }
        .hamburger-btn:hover { background: #edf4e8; }
        .hamburger-line { background: #56705c; }
        .app-content { max-width: 1360px; padding: 30px 32px; }
        .dashboard-welcome { position: relative; display: grid; grid-template-columns: 1.2fr 1fr; align-items: center; gap: 20px; min-height: 270px; margin-bottom: 26px; padding: 32px 36px; border: 1px solid #e0e9d9; border-radius: 24px; background: linear-gradient(115deg, #f1f7eb, #f9fbf4); overflow: hidden; }
        .welcome-copy { position: relative; z-index: 2; }
        .welcome-eyebrow { display: flex; align-items: center; gap: 8px; color: #6c8861; font-size: 9px; letter-spacing: .14em; font-weight: 700; }
        .welcome-eyebrow > span { height: 6px; width: 6px; background: #6d9e56; border-radius: 50%; }
        .welcome-copy h2 { margin: 16px 0 12px; font: 600 clamp(23px, 2.5vw, 35px)/1.22 'Space Grotesk', sans-serif; letter-spacing: -.045em; overflow-wrap: anywhere; }
        .welcome-copy h2 em { font-style: normal; color: #3d8162; }
        .welcome-copy p { max-width: 390px; font-size: 12px; line-height: 1.85; color: #7c8a74; }
        .welcome-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 16px; margin-top: 22px; }
        .welcome-unit { font-size: 10px; color: #7f8d74; }
        .hero-visual { height: 240px; position: relative; max-width: 360px; width: 100%; margin: auto; perspective: 900px; }
        .scene-halo { position: absolute; width: 230px; height: 230px; left: 50%; top: 0; translate: -50% 0; background: radial-gradient(circle, #dde9cf, #eaf1df 65%, transparent 66%); border-radius: 50%; }
        .platform { position: absolute; width: 237px; height: 130px; left: 50%; bottom: 8px; transform: translateX(-50%) rotateX(62deg) rotateZ(-24deg); border-radius: 25px; background: linear-gradient(135deg,#fff,#e0e7d6); box-shadow: 0 13px 0 #d1dcc2, 0 30px 28px #607c4126; }
        .shop { position: absolute; width: 177px; height: 173px; top: 19px; left: 50%; margin-left: -82px; transform: rotateY(-20deg) rotateX(5deg); transform-style: preserve-3d; }
        .shop-side { position: absolute; top: 24px; left: -27px; width: 30px; height: 145px; background: linear-gradient(90deg,#d6deca,#e9eddf); transform-origin: right; transform: skewY(-27deg); border-radius: 4px 0 0 4px; }
        .shop-front { position: absolute; inset: 25px 0 0; background: linear-gradient(130deg,#fffef7,#edeedc); border: 1px solid #e6e7d9; border-radius: 6px; box-shadow: 8px 12px 22px #536c4426; }
        .shop-sign { position: absolute; top: -6px; left: -6px; right: -6px; height: 34px; display: grid; place-items: center; background: linear-gradient(#fffefa,#efeedf); border-radius: 7px; border: 1px solid white; box-shadow: 0 4px 8px #4c623c14; color: #477258; font-size: 11px; font-weight: 800; letter-spacing: .1em; }
        .awning { position: absolute; top: 30px; left: -10px; right: -10px; height: 37px; background: repeating-linear-gradient(90deg,#6e9c75 0 24px,#fffcef 24px 48px); transform: perspective(120px) rotateX(25deg); border-radius: 4px 4px 9px 9px; box-shadow: 0 7px 0 #536c4420, inset 0 -8px 9px #405c3322; z-index: 2; }
        .shop-window { position: absolute; left: 16px; right: 16px; top: 73px; height: 54px; background: linear-gradient(135deg,#b9cdc0,#dce5d8); border: 5px solid #fffef4; border-radius: 3px; box-shadow: inset 0 3px 9px #53694e21; }
        .shop-window::after { content: ''; position: absolute; left: 48%; height: 100%; width: 4px; background: #f9f9ed; }
        .counter { position: absolute; top: 124px; left: -5px; right: -5px; height: 12px; background: linear-gradient(#b49674,#9c7e5c); border-radius: 3px; }
        .shop-base { position: absolute; left: 14px; right: 14px; bottom: 7px; height: 25px; background: repeating-linear-gradient(90deg,#e4ddc8 0 2px,#f2ecd9 2px 12px); }
        .plant { position: absolute; bottom: 25px; right: 36px; width: 28px; height: 35px; background: linear-gradient(90deg,#d6bb91,#f2dfbc,#cfb48b); border-radius: 3px 3px 11px 11px; }
        .plant::before { content: ''; position: absolute; width: 41px; height: 56px; left: -7px; top: -44px; border-radius: 60% 40% 55% 45%; background: radial-gradient(ellipse at 30% 25%,#a8c98c,#6e9d64 70%); box-shadow: inset -6px -7px 10px #4f78452b; }
        .floating-card { position: absolute; bottom: 21px; left: 0; display: flex; gap: 8px; align-items: center; border: 1px solid #fff; border-radius: 12px; padding: 12px; background: #ffffffee; box-shadow: 0 8px 22px #426b3520; font-size: 10px; color: #607553; transform: rotate(-5deg); animation: levitate 6s ease-in-out infinite; }
        .floating-card span { background: #e9f3df; border-radius: 7px; padding: 5px 8px; color: #498757; }
        .orb { position: absolute; border-radius: 50%; background: radial-gradient(circle at 28% 25%,#fff,#dfe8cd 55%,#bdcba8); box-shadow: 3px 8px 14px #82916a14; }
        .orb-one { width: 24px; height: 24px; right: 12px; top: 17px; }
        .orb-two { width: 14px; height: 14px; left: 22px; top: 45px; }
        .stats-row { gap: 20px; margin-bottom: 26px; }
        .stat-box { position: relative; padding: 23px 20px; padding-right: 72px; border-radius: 18px; box-shadow: 0 5px 0 #e9eee5, 0 12px 22px #3a513908; background: linear-gradient(125deg,#fff,#fcfdfb); }
        .stat-box .label { text-transform: none; font-size: 11px; font-weight: 500; margin-bottom: 10px; }
        .stat-box .val { font-family: 'Space Grotesk', sans-serif; font-size: 24px; font-weight: 600; letter-spacing: -.04em; }
        .stat-icon { position: absolute; right: 20px; top: 25px; width: 39px; height: 39px; display: grid; place-items: center; border-radius: 13px; font-size: 20px; transform: rotate(-8deg); border: 1px solid #ffffff; }
        .stat-mint { background: linear-gradient(135deg,#edf7e6,#d6eac9); color: #638b51; box-shadow: 2px 4px 0 #c7dab9; }
        .stat-peach { background: linear-gradient(135deg,#fff4e2,#f3dfc2); color: #b98e51; box-shadow: 2px 4px 0 #e8d1ac; }
        .stat-blue { background: linear-gradient(135deg,#edf6fa,#d2e7ee); color: #628d9d; box-shadow: 2px 4px 0 #bed6df; }
        .card { border-radius: 20px; padding: 24px; box-shadow: 0 8px 28px #2a4b3005; }
        .card-head { padding-bottom: 18px; margin-bottom: 22px; }
        .card-head h2 { font-size: 15px; letter-spacing: -.025em; }
        .btn { border-radius: 10px; padding: 11px 15px; font-size: 12px; min-height: 40px; }
        .btn-primary, .btn-emerald { color: #fff; background: #20836b; box-shadow: 0 3px 0 #176b55, 0 5px 10px #20836b14; }
        .btn-primary:hover, .btn-emerald:hover { background: #1b755f; opacity: 1; }
        .btn-amber { background: #fff7e8; border-color: #efdfbe; color: #94702d; }
        .btn-danger { background: #fff3f1; border-color: #f1d8d3; color: #b45d51; }
        .btn-outline { background: #fff; color: #5d775d; border-color: var(--border); }
        .form-label { color: #566b59; line-height: 1.5; }
        .form-input { padding: 11px 13px; color: #2f4738; background: #fcfdfb; border-radius: 10px; min-height: 42px; }
        .form-input:focus { outline: none; box-shadow: 0 0 0 3px #20836b10; }
        .form-input::file-selector-button { background: #edf4e7; color: #4d7850; border: 1px solid #d9e6d0; border-radius: 6px; padding: 5px 8px; margin-right: 8px; cursor: pointer; }
        .menu-grid { grid-template-columns: repeat(auto-fill,minmax(min(100%,290px),1fr)); gap: 20px; }
        .menu-item-card { border-radius: 17px; padding: 18px; box-shadow: 0 4px 0 #eef2e9; }
        .badge { font-size: 10px; padding: 5px 9px; }
        .badge-green { background: #edf5e8; color: #4e8151; }
        .badge-amber { background: #fcf2df; color: #98702d; }
        .badge-blue { background: #eaf2f6; color: #4e7f96; }
        .badge-purple { background: #f1eaf7; color: #895da2; }
        .badge-red { background: #fbecea; color: #ad5c51; }
        .alert-ok { color: #31754d; background: #eff7eb; border-color: #d4e7c7; }
        .alert-err { color: #a65044; background: #fff3ee; border-color: #efd5cd; }
        .app-footer { background: transparent; font-size: 10px; padding: 20px 32px; color: #8b9785; }
        @keyframes levitate { 0%,100% { translate: 0 0; } 50% { translate: 0 -6px; } }
        @media (min-width: 901px) { .layout-main { min-width: 0; } }
        @media (max-width: 1150px) { .dashboard-welcome { padding: 28px; grid-template-columns: 1.25fr 1fr; gap: 10px; } .stat-box { padding-right: 60px; } .stat-icon { right: 14px; width: 32px; height: 32px; } .stat-box .val { font-size: 21px; } }
        @media (max-width: 650px) { .app-header { padding: 0 16px; gap: 8px; } .header-left { gap: 9px; min-width: 0; } .header-title { font-size: 12px; } .header-right .btn { font-size: 10px; padding: 8px; } .app-content { padding: 20px 16px; } .dashboard-welcome { grid-template-columns: 1fr; padding: 25px; gap: 10px; } .welcome-copy h2 { font-size: 29px; } .hero-visual { height: 225px; max-width: 310px; } .stats-row { grid-template-columns: 1fr; gap: 15px; } .stat-box { padding: 20px; } .stat-box .val { font-size: 25px; } .stat-icon { width: 39px; height: 39px; top: 22px; right: 22px; } .card { padding: 19px; border-radius: 17px; } .app-footer { padding: 18px; line-height: 1.8; } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }

        [hidden] { display: none !important; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
        .finance-overview { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 16px; margin-bottom: 24px; }
        .finance-tile { padding: 19px; border: 1px solid var(--border); border-radius: 16px; text-align: left; background: #fff; color: var(--text-main); cursor: pointer; box-shadow: 0 4px 0 #e8eee3; }
        .finance-tile span { display: block; font-size: 11px; color: var(--text-muted); margin-bottom: 9px; }
        .finance-tile strong { display: block; font: 600 clamp(18px,2vw,25px)/1.4 'Space Grotesk',sans-serif; overflow-wrap: anywhere; }
        .finance-tile small { font-size: 10px; color: var(--text-muted); display: block; margin-top: 6px; }
        .finance-tile:hover { border-color: #91b69a; }
        .amount-due { color: #a86d30; }.amount-paid { color: #20836b; }
        .muted-copy { color: var(--text-muted); font-size: 11px; line-height: 1.7; margin: 7px 0; overflow-wrap: anywhere; }
        .finance-row { padding: 16px 0; border-bottom: 1px solid var(--border); font-size: 12px; }
        .finance-row-heading { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; overflow-wrap: anywhere; }
        .finance-values { display: flex; flex-wrap: wrap; gap: 12px 22px; margin-top: 12px; font-size: 10px; color: var(--text-muted); }
        .finance-values strong { display: block; font-size: 12px; margin-top: 4px; color: var(--text-main); }.finance-values .amount-due { color: #a86d30; }
        .empty-state { padding: 25px 0; color: var(--text-muted); font-size: 12px; text-align: center; }
        .list-pagination { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 18px; color: var(--text-muted); font-size: 10px; }
        .list-pagination > div { display: flex; gap: 8px; }.list-pagination .btn { font-size: 10px; padding: 8px 10px; min-height: 36px; }
        .btn:disabled { opacity: .45; cursor: default; }
        .menu-toolbar { display: flex; align-items: center; gap: 14px; margin-bottom: 12px; font-size: 11px; }.menu-toolbar .form-input { max-width: 370px; }
        .menu-grid { display: grid; grid-template-columns: 1fr; gap: 0; }
        .menu-item-card { display: grid; grid-template-columns: minmax(0,1fr) auto; align-items: center; padding: 12px 0; border: 0; border-bottom: 1px solid var(--border); border-radius: 0; box-shadow: none; background: transparent; }
        .menu-row-main { min-width: 0; }.menu-row-main > div:last-child { overflow-wrap: anywhere; }
        .menu-editor summary { cursor: pointer; padding: 8px 14px; border: 1px solid #dce7d7; border-radius: 8px; background: #f3f8ee; color: #397858; font-size: 11px; list-style: none; }.menu-editor summary::-webkit-details-marker { display: none; }
        .menu-editor[open] { grid-column: 1/-1; background: #f9fbf6; padding: 14px; border-radius: 12px; }.menu-editor[open] summary { width: fit-content; margin: 0 0 14px auto; }
        .relocation-card { max-width: 720px; }.relocation-card form > .btn { margin-top: 12px; }
        @media(max-width:650px) { .finance-overview { grid-template-columns: 1fr; gap: 12px; }.finance-tile { padding: 15px 18px; }.finance-tile strong { font-size: 23px; }.menu-toolbar { flex-direction: column; align-items: stretch; gap: 6px; }.menu-toolbar .form-input { max-width: none; }.menu-row-main { gap: 9px !important; }.menu-row-main > div:last-child > div:first-child { font-size: 12px !important; }.menu-row-main > div:last-child > div:nth-child(2) { font-size: 10px !important; }.menu-row-main > div:last-child > div:last-child { font-size: 13px !important; }.menu-editor summary { padding: 9px 10px; } }
    </style>
</head>
<body>

    @php
        $pendingSubCount = isset($submissions) ? $submissions->whereIn('status', ['pending', 'test_food'])->count() : 0;
    @endphp

    <!-- OVERLAY MOBILE -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar" id="appSidebar">
        <div class="sidebar-brand">
            <div class="brand-info">
                <div class="brand-logo">
                    <img src="{{ asset('images/Logo FC.png') }}" alt="Logo">
                </div>
                <div>
                    <div style="font-weight:800;font-size:0.9rem;color:var(--text-main)">Portal Tenant</div>
                    <div style="font-size:0.7rem;color:var(--text-muted)">Pakuan Food Court</div>
                </div>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                @if($tenant->foto_tenant_path)
                    <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}" alt="{{ $tenant->nama_tenant }}">
                @else
                    <span>🏪</span>
                @endif
            </div>
            <div style="min-width:0">
                <div style="font-weight:700;font-size:0.86rem;color:var(--text-main);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ $tenant->nama_tenant }}
                </div>
                <div style="font-size:0.72rem;color:#2e7e83;font-family:monospace">
                    Unit: {{ $tenant->kode_tenant }}
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-group-label">Ruang Mitra</div>
            <button type="button" class="nav-link active" id="nav-profil" onclick="openPage('profil', 'Profil & Foto Tenant')">
                <span class="nav-link-left"><span>🏠</span> <span>Dashboard & Foto Stan</span></span>
            </button>
            <button type="button" class="nav-link" id="nav-info-menu" onclick="openPage('info-menu', 'Info Menu Tenant')">
                <span class="nav-link-left"><span>🍽️</span> <span>Info Menu Tenant</span></span>
                <span class="badge badge-green">{{ $tenant->menus->count() }}</span>
            </button>

            <div class="nav-group-label">Pengajuan Tenant</div>
            <button type="button" class="nav-link" id="nav-tambah-menu" onclick="openPage('tambah-menu', 'Ajukan Tambah Menu')">
                <span class="nav-link-left"><span>➕</span> <span>Tambah Menu</span></span>
            </button>
            <button type="button" class="nav-link" id="nav-ganti-menu" onclick="openPage('ganti-menu', 'Ajukan Ganti Menu')">
                <span class="nav-link-left"><span>🔄</span> <span>Ganti Menu</span></span>
            </button>
            <button type="button" class="nav-link" id="nav-hapus-menu" onclick="openPage('hapus-menu', 'Ajukan Hapus Menu')">
                <span class="nav-link-left"><span>🗑️</span> <span>Hapus Menu</span></span>
            </button>
            <button type="button" class="nav-link" id="nav-pindah-lokasi" onclick="openPage('pindah-lokasi', 'Pengajuan Pindah Lokasi Sewa')">
                <span class="nav-link-left"><span>&#128205;</span> <span>Pindah Lokasi Sewa</span></span>
            </button>
            <button type="button" class="nav-link" id="nav-status-pengajuan" onclick="openPage('status-pengajuan', 'Status Pengajuan Admin')">
                <span class="nav-link-left"><span>📋</span> <span>Status Pengajuan</span></span>
                @if($pendingSubCount > 0)
                    <span class="badge badge-amber">{{ $pendingSubCount }}</span>
                @endif
            </button>

            <div class="nav-group-label">Administrasi</div>
            <button type="button" class="nav-link" id="nav-tagihan" onclick="openPage('tagihan', 'Piutang & Inventaris')">
                <span class="nav-link-left"><span>🧾</span> <span>Piutang & Inventaris</span></span>
            </button>
            <button type="button" class="nav-link" id="nav-pembayaran" onclick="openPage('pembayaran', 'Riwayat Pembayaran')">
                <span class="nav-link-left"><span>&#128205;</span> <span>Riwayat Pembayaran</span></span>
            </button>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('tenant.logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger" style="width:100%">
                    🚪 Keluar dari Portal
                </button>
            </form>
        </div>
    </aside>

    <!-- ==================== MAIN LAYOUT ==================== -->
    <div class="layout-main">

        <!-- HEADER DENGAN TOMBOL GARIS 3 HAMBURGER -->
        <header class="app-header">
            <div class="header-left">
                <button type="button" class="hamburger-btn" onclick="toggleSidebar()" title="Buka/Tutup Sidebar">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
                <h1 class="header-title" id="pageHeaderTitle">Dashboard & Foto Stan</h1>
            </div>

            <div class="header-right">
                <a href="{{ url('/tenants/' . $tenant->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                    🌐 Lihat Stan Publik
                </a>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="app-content">

            @if(session('success'))
                <div class="alert alert-ok">✅ {{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-err">
                    <strong>⚠️ Periksa kembali input Anda:</strong>
                    <ul style="margin-top:4px;padding-left:18px;font-weight:400">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 1. PAGE: PROFIL & EDIT FOTO TENANT -->
            <div id="page-profil" class="page-panel">
                <section class="dashboard-welcome" aria-labelledby="welcome-title">
                    <div class="welcome-copy">
                        <span class="welcome-eyebrow"><span></span> RUANG MITRA PAKUAN</span>
                        <h2 id="welcome-title">Halo, {{ $tenant->nama_tenant }}.<br><em>Siap bertumbuh hari ini?</em></h2>
                        <p>Kelola menu, pantau pengajuan, dan lihat informasi stan Anda. Semua lebih mudah dari satu tempat.</p>
                        <div class="welcome-actions">
                            <button type="button" class="btn btn-primary" onclick="openPage('info-menu', 'Info Menu Tenant')">Kelola menu <span aria-hidden="true">&#8599;</span></button>
                            <span class="welcome-unit">Unit {{ $tenant->kode_tenant }} &middot; Pakuan Food Court</span>
                        </div>
                    </div>
                    <div class="hero-visual" aria-hidden="true">
                        <div class="scene-halo"></div><div class="orb orb-one"></div><div class="platform"></div>
                        <div class="shop"><div class="shop-side"></div><div class="shop-front"></div><div class="shop-sign">PAKUAN &nbsp; FOOD</div><div class="awning"></div><div class="shop-window"></div><div class="counter"></div><div class="shop-base"></div></div>
                        <div class="plant"></div><div class="floating-card"><span>&#10003;</span> Satu portal, lebih praktis.</div><div class="orb orb-two"></div>
                    </div>
                </section>

                @include('tenant.partials.finance-summary')
                <div class="stats-row">
                    <div class="stat-box">
                        <span class="stat-icon stat-mint" aria-hidden="true">&#9776;</span><div class="label">Menu aktif</div>
                        <div class="val" style="color:#2e7e83">{{ $tenant->menus->count() }} Menu</div>
                    </div>
                    <div class="stat-box">
                        <span class="stat-icon stat-peach" aria-hidden="true">&#9201;</span><div class="label">Pengajuan diproses</div>
                        <div class="val" style="color:#a17427">{{ $pendingSubCount }} Pengajuan</div>
                    </div>
                    <div class="stat-box">
                        <span class="stat-icon stat-blue" aria-hidden="true">&#9889;</span><div class="label">Daya peralatan</div>
                        <div class="val" style="color:#238568">{{ number_format($tenant->barangs->sum('listrik'), 0, ',', '.') }} W</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-head">
                        <h2>📸 Profil & Edit Foto Tenant (Tanpa ACC Admin)</h2>
                        <span class="badge badge-green">⚡ Langsung Aktif</span>
                    </div>
                    <div class="grid-2" style="align-items:center">
                        <div style="display:flex;align-items:center;gap:16px">
                            <div style="width:110px;height:110px;border-radius:14px;overflow:hidden;background:#f1f5ee;border:2px solid var(--border);flex-shrink:0;display:flex;align-items:center;justify-content:center">
                                @if($tenant->foto_tenant_path)
                                    <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}" alt="{{ $tenant->nama_tenant }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                    <span style="font-size:2rem">🏪</span>
                                @endif
                            </div>
                            <div>
                                <div style="font-size:1.15rem;font-weight:800;color:var(--text-main)">{{ $tenant->nama_tenant }}</div>
                                <div style="font-size:0.82rem;color:var(--text-muted);margin-top:4px">
                                    Kode Unit: <strong style="color:var(--text-main)">{{ $tenant->kode_tenant }}</strong><br>
                                    Pemilik: <strong style="color:var(--text-main)">{{ $tenant->nama_pemilik }}</strong><br>
                                    WhatsApp: <strong style="color:var(--text-main)">{{ $tenant->no_whatsapp ?: '-' }}</strong>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('tenant.update-foto') }}" method="POST" enctype="multipart/form-data" style="background:#f7faf4;padding:16px;border-radius:12px;border:1px solid var(--border)">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Upload Foto Gerai / Tenant Baru (JPG, PNG, WEBP)</label>
                                <input type="file" name="foto_tenant" accept="image/jpeg,image/png,image/webp" required class="form-input">
                            </div>
                            <button type="submit" class="btn btn-emerald" style="width:100%">
                                💾 Simpan Foto Tenant (Langsung Aktif)
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- 2. PAGE: INFO MENU TENANT (EDIT FOTO & HARGA TANPA ACC) -->
            <div id="page-info-menu" class="page-panel" style="display:none">
                <div class="card">
                    <div class="card-head">
                        <div>
                            <h2>Menu tenant <span class="badge badge-green">{{ $tenant->menus->count() }}</span></h2>
                            <p style="font-size:0.78rem;color:var(--text-muted);margin-top:2px">
                                Cari menu, lalu pilih Edit untuk mengubah harga atau foto.
                            </p>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="openPage('tambah-menu', 'Ajukan Tambah Menu')">
                            ➕ Ajukan Tambah Menu
                        </button>
                    </div>

                    @if($tenant->menus->count() > 0)
                        <div class="menu-toolbar"><label for="menuSearch">Cari menu</label><input type="search" id="menuSearch" class="form-input" placeholder="Nama atau kategori menu..." autocomplete="off"></div>
                        <div class="menu-grid" id="compactMenuList">
                            @foreach($tenant->menus as $menu)
                                <div class="menu-item-card" data-search="{{ $menu->nama_menu }} {{ $menu->jenis_menu }} {{ $menu->kategori_menu }}">
                                    <div class="menu-row-main" style="display:flex;gap:12px;align-items:center">
                                        <div style="width:48px;height:48px;border-radius:10px;overflow:hidden;background:#f1f5ee;border:1px solid var(--border);flex-shrink:0;display:flex;align-items:center;justify-content:center">
                                            @if($menu->foto_menu_path)
                                                <img src="{{ asset('storage/' . $menu->foto_menu_path) }}" alt="{{ $menu->nama_menu }}" style="width:100%;height:100%;object-fit:cover">
                                            @else
                                                <span style="font-size:1.5rem">🍲</span>
                                            @endif
                                        </div>
                                        <div style="min-width:0;flex:1">
                                            <div style="font-weight:700;font-size:0.92rem;color:var(--text-main)">{{ $menu->nama_menu }}</div>
                                            <div style="font-size:0.74rem;color:var(--text-muted)">{{ $menu->jenis_menu ?: 'Umum' }} • {{ $menu->kategori_menu ?: '-' }}</div>
                                            <div style="font-weight:800;font-size:1rem;color:#a17427;margin-top:4px">
                                                Rp {{ number_format($menu->harga_menu ?? 0, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>

                                    <details class="menu-editor">
                                        <summary>Edit <span class="sr-only">{{ $menu->nama_menu }}</span></summary>
                                    <!-- Form Edit Langsung Harga & Foto Menu -->
                                    <form action="{{ route('tenant.menu.quick-update', $menu->id) }}" method="POST" enctype="multipart/form-data"
                                        style="background:rgba(255,255,255,0.02);padding:12px;border-radius:10px;border:1px solid var(--border)">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group" style="margin-bottom:8px">
                                            <label class="form-label" style="font-size:0.72rem">Ubah Harga Menu (Rp)</label>
                                            <input type="number" name="harga_menu" value="{{ (int) $menu->harga_menu }}" min="0" required class="form-input" style="padding:7px 10px">
                                        </div>
                                        <div class="form-group" style="margin-bottom:10px">
                                            <label class="form-label" style="font-size:0.72rem">Ganti Foto Menu (Opsional)</label>
                                            <input type="file" name="foto_menu" accept="image/jpeg,image/png,image/webp" class="form-input" style="padding:5px 8px;font-size:0.75rem">
                                        </div>

                                        @if($menu->variants && $menu->variants->count() > 0)
                                            <div style="margin-bottom:10px">
                                                <div style="font-size:0.7rem;color:#94a3b8;margin-bottom:4px;font-weight:600">Harga Varian/Topping:</div>
                                                @foreach($menu->variants as $v)
                                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:4px">
                                                        <span style="font-size:0.74rem;color:#526559">{{ $v->nama_varian }}</span>
                                                        <input type="number" name="variant_prices[{{ $v->id }}]" value="{{ (int) $v->harga }}" min="0" class="form-input" style="width:105px;padding:4px 8px;font-size:0.75rem">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        <button type="submit" class="btn btn-emerald" style="width:100%;padding:8px">
                                            💾 Simpan Harga & Foto
                                        </button>
                                    </form>

                                    <div style="display:flex;gap:8px">
                                        <button type="button" class="btn btn-amber" style="flex:1;padding:7px" onclick="shortcutGantiMenu({{ $menu->id }})">
                                            🔄 Ganti Menu
                                        </button>
                                        <button type="button" class="btn btn-danger" style="flex:1;padding:7px" onclick="shortcutHapusMenu({{ $menu->id }})">
                                            🗑️ Hapus Menu
                                        </button>
                                    </div>
                                    </details>
                                </div>
                            @endforeach
                        </div>
                        <p id="menuEmpty" class="empty-state" hidden>Tidak ada menu yang cocok.</p>
                        <div class="list-pagination"><span id="menuPageLabel" aria-live="polite"></span><div><button type="button" class="btn btn-outline" id="menuPrev">Sebelumnya</button><button type="button" class="btn btn-outline" id="menuNext">Berikutnya</button></div></div>
                    @else
                        <p style="text-align:center;color:var(--text-muted);padding:30px 0">Belum ada menu aktif.</p>
                    @endif
                </div>
            </div>

            <!-- 3. PAGE: TAMBAH MENU BARU (PERLU ACC ADMIN) -->
            <div id="page-tambah-menu" class="page-panel" style="display:none">
                <div class="card">
                    <div class="card-head">
                        <h2>➕ Pengajuan Tambah Menu Baru</h2>
                        <span class="badge badge-amber">🔒 Menunggu Persetujuan Admin</span>
                    </div>

                    <form action="{{ route('tenant.menu.submit-request') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="action_type" value="tambah_menu">

                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Nama Menu Baru *</label>
                                <input type="text" name="nama_menu" required placeholder="Contoh: Nasi Goreng Spesial" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Harga Menu (Rp) *</label>
                                <input type="number" name="harga_menu" required min="0" placeholder="Contoh: 20000" class="form-input">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Jenis Menu</label>
                                <select name="jenis_menu" required class="form-input">
                                    <option value="">-- Pilih Jenis Menu --</option>
                                    @php
                                        $defaultJenisList = ['Makanan Berat', 'Makanan Ringan', 'Minuman'];
                                        $dbJenisList = isset($jenisMenus) ? $jenisMenus->pluck('jenis_menu')->filter()->toArray() : [];
                                        $allJenisList = array_values(array_unique(array_merge($defaultJenisList, $dbJenisList)));
                                    @endphp
                                    @foreach($allJenisList as $jm)
                                        <option value="{{ $jm }}" {{ old('jenis_menu') == $jm ? 'selected' : '' }}>{{ $jm }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kategori Menu</label>
                                <input type="text" name="kategori_menu" placeholder="Contoh: Nasi / Ayam / Kopi" class="form-input">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Foto Menu</label>
                                <input type="file" name="foto_menu" accept="image/jpeg,image/png,image/webp" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Catatan untuk Admin (Opsional)</label>
                                <input type="text" name="catatan_tenant" placeholder="Contoh: Siap untuk jadwal Test Food" class="form-input">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;margin-top:6px">
                            🚀 Kirim Pengajuan Tambah Menu ke Admin
                        </button>
                    </form>
                </div>
            </div>

            <!-- 4. PAGE: GANTI MENU (PERLU ACC ADMIN) -->
            <div id="page-ganti-menu" class="page-panel" style="display:none">
                <div class="card">
                    <div class="card-head">
                        <h2>🔄 Pengajuan Ganti Menu</h2>
                        <span class="badge badge-amber">🔒 Menunggu Persetujuan Admin</span>
                    </div>

                    <form action="{{ route('tenant.menu.submit-request') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="action_type" value="ganti_menu">

                        <div class="form-group">
                            <label class="form-label">Pilih Menu Lama yang Akan Diganti *</label>
                            <select name="target_menu_id" id="selectGantiMenu" required class="form-input" onchange="autoFillGanti(this)">
                                <option value="">-- Pilih Menu Lama --</option>
                                @foreach($tenant->menus as $m)
                                    <option value="{{ $m->id }}"
                                        data-nama="{{ $m->nama_menu }}"
                                        data-harga="{{ (int) $m->harga_menu }}"
                                        data-jenis="{{ $m->jenis_menu }}"
                                        data-kategori="{{ $m->kategori_menu }}">
                                        {{ $m->nama_menu }} (Rp {{ number_format($m->harga_menu ?? 0, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Nama Menu Pengganti (Menu Baru) *</label>
                                <input type="text" name="nama_menu" id="gantiNama" required placeholder="Masukkan nama menu baru" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Harga Menu Baru (Rp) *</label>
                                <input type="number" name="harga_menu" id="gantiHarga" required min="0" class="form-input">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Jenis Menu</label>
                                <select name="jenis_menu" id="gantiJenis" required class="form-input">
                                    <option value="">-- Pilih Jenis Menu --</option>
                                    @foreach($allJenisList as $jm)
                                        <option value="{{ $jm }}">{{ $jm }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kategori Menu</label>
                                <input type="text" name="kategori_menu" id="gantiKategori" class="form-input">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">Foto Menu Baru (Opsional)</label>
                                <input type="file" name="foto_menu" accept="image/jpeg,image/png,image/webp" class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Alasan Ganti Menu untuk Admin</label>
                                <input type="text" name="catatan_tenant" placeholder="Contoh: Ganti varian menu baru" class="form-input">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;margin-top:6px">
                            🔄 Kirim Pengajuan Ganti Menu ke Admin
                        </button>
                    </form>
                </div>
            </div>

            <!-- 5. PAGE: HAPUS MENU (PERLU ACC ADMIN) -->
            <div id="page-hapus-menu" class="page-panel" style="display:none">
                <div class="card">
                    <div class="card-head">
                        <h2>🗑️ Pengajuan Hapus Menu</h2>
                        <span class="badge badge-amber">🔒 Menunggu Persetujuan Admin</span>
                    </div>

                    <form action="{{ route('tenant.menu.submit-request') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action_type" value="hapus_menu">

                        <div class="form-group">
                            <label class="form-label">Pilih Menu yang Ingin Dihapus *</label>
                            <select name="target_menu_id" id="selectHapusMenu" required class="form-input">
                                <option value="">-- Pilih Menu --</option>
                                @foreach($tenant->menus as $m)
                                    <option value="{{ $m->id }}">{{ $m->nama_menu }} — Rp {{ number_format($m->harga_menu ?? 0, 0, ',', '.') }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Alasan Penghapusan Menu *</label>
                            <textarea name="catatan_tenant" rows="3" required placeholder="Jelaskan alasan menu ini dihapus..." class="form-input"></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger" style="width:100%;padding:12px;background:#b94e48;color:#fff">
                            🗑️ Kirim Pengajuan Hapus Menu ke Admin
                        </button>
                    </form>
                </div>
            </div>

            <div id="page-pindah-lokasi" class="page-panel" style="display:none">
                <div class="card relocation-card">
                    <div class="card-head"><div><h2>Pengajuan pindah lokasi sewa</h2><p class="muted-copy">Pilih jenis tenant tujuan. Admin akan meninjau ketersediaan dan penempatan unit.</p></div><span class="badge badge-amber">Persetujuan admin</span></div>
                    <form method="POST" action="{{ route('tenant.relocation.submit') }}">
                        <input type="hidden" name="return_panel" value="pindah-lokasi">
                        @csrf
                        <div class="form-group"><label for="jenisTenantTujuan" class="form-label">Jenis tenant tujuan *</label>
                            <select id="jenisTenantTujuan" name="jenis_tenant_id" class="form-input" required>
                                <option value="">Pilih jenis tenant</option>
                                @foreach($jenisTenants as $jenis)
                                    <option value="{{ $jenis->id }}" @selected(old('jenis_tenant_id') == $jenis->id)>{{ $jenis->jenis_tenant }} ? Rp {{ number_format($jenis->harga_sewa, 0, ',', '.') }} / bulan</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group"><label for="alasanPindah" class="form-label">Alasan pindah lokasi *</label><textarea id="alasanPindah" name="catatan_tenant" class="form-input" rows="3" maxlength="500" required placeholder="Jelaskan kebutuhan lokasi sewa Anda">{{ old('catatan_tenant') }}</textarea></div>
                        <p class="muted-copy">Lokasi saat ini: <strong>{{ $tenant->kode_tenant }}</strong>. Pengajuan belum mengubah lokasi, kontrak, atau tagihan. Penempatan akhir dikonfirmasi admin.</p>
                        <button type="submit" class="btn btn-primary" @disabled($jenisTenants->isEmpty())>Kirim pengajuan pindah lokasi</button>
                        @if($jenisTenants->isEmpty())<p class="muted-copy">Pilihan jenis tenant belum tersedia. Hubungi admin.</p>@endif
                    </form>
                </div>
            </div>

            <!-- 6. PAGE: STATUS PENGAJUAN ADMIN (PENDING, TEST FOOD, ACC, TIDAK ACC) -->
            <div id="page-status-pengajuan" class="page-panel" style="display:none">
                <div class="card">
                    <div class="card-head">
                        <h2>Status pengajuan ke admin</h2>
                    </div>

                    @forelse($submissions as $sub)
                        @php
                            $items = is_array($sub->payload_json) ? $sub->payload_json : [];
                            $first = $items[0] ?? [];
                            $act = $first['action_type'] ?? 'full_sync';
                        @endphp
                        <div style="padding:14px;border-radius:12px;background:#f7faf4;border:1px solid var(--border);margin-bottom:12px">
                            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:8px">
                                <div style="display:flex;align-items:center;gap:8px">
                                    @if($act === 'pindah_lokasi')
                                        <span class="badge badge-purple">&#128205; Pindah Lokasi</span>
                                    @elseif($act === 'tambah_menu')
                                        <span class="badge badge-green">+ Tambah Menu</span>
                                    @elseif($act === 'ganti_menu')
                                        <span class="badge badge-blue">🔄 Ganti Menu</span>
                                    @elseif($act === 'hapus_menu')
                                        <span class="badge badge-red">🗑️ Hapus Menu</span>
                                    @else
                                        <span class="badge badge-blue">📦 Paket Menu</span>
                                    @endif
                                    <strong style="font-size:0.9rem;color:var(--text-main)">{{ $act === 'pindah_lokasi' ? ($first['jenis_tenant'] ?? 'Jenis tenant tujuan') : ($first['nama_menu'] ?? 'Pengajuan Menu') }}</strong>
                                    <span style="font-size:0.75rem;color:var(--text-muted)">• {{ $sub->created_at->format('d M Y H:i') }}</span>
                                </div>

                                <div>
                                    @if($sub->status === 'pending')
                                        <span class="badge badge-amber">⏳ PENDING</span>
                                    @elseif($sub->status === 'test_food')
                                        <span class="badge badge-purple">🍽️ TEST FOOD</span>
                                    @elseif($sub->status === 'approved')
                                        <span class="badge badge-green">✅ DI-ACC ADMIN</span>
                                    @else
                                        <span class="badge badge-red">❌ TIDAK ACC</span>
                                    @endif
                                </div>
                            </div>

                            @if($sub->catatan_tenant)
                                <div style="font-size:0.8rem;color:#526559">Catatan Anda: {{ $sub->catatan_tenant }}</div>
                            @endif

                            @if($sub->catatan_admin || $sub->status === 'test_food')
                                <div style="margin-top:8px;padding:8px 12px;border-radius:8px;background:rgba(255,255,255,0.04);font-size:0.8rem;color:#94691d">
                                    <strong>Respon Admin:</strong> {{ $sub->catatan_admin ?: 'Silakan siapkan sampel menu untuk Test Food bersama Admin.' }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p style="text-align:center;color:var(--text-muted);padding:24px 0">Belum ada riwayat pengajuan menu.</p>
                    @endforelse
                </div>
            </div>

            <!-- 7. PAGE: TAGIHAN & INVENTARIS -->
            <div id="page-tagihan" class="page-panel" style="display:none">
                @include('tenant.partials.finance-summary')
                <div class="grid-2">
                    <div class="card">
                        <div class="card-head"><h2>Piutang &amp; invoice</h2></div>
                        @forelse($invoices as $inv)
                            @php($remaining = $finance->remaining($inv))
                            <div class="finance-row">
                                <div class="finance-row-heading"><strong>{{ $inv->kode_invoice ?? ('INV-'.$inv->id) }}</strong><span class="badge {{ $remaining <= 0 ? 'badge-green' : 'badge-amber' }}">{{ $remaining <= 0 ? 'Lunas' : 'Belum lunas' }}</span></div>
                                <div class="finance-values"><span>Tagihan <strong>Rp {{ number_format($inv->jumlah_tagihan, 0, ',', '.') }}</strong></span><span>Dibayar <strong>Rp {{ number_format($inv->pembayarans_sum_jumlah_dibayar ?? 0, 0, ',', '.') }}</strong></span><span>Sisa piutang <strong class="amount-due">Rp {{ number_format($remaining, 0, ',', '.') }}</strong></span></div>
                                <p class="muted-copy">Jatuh tempo: {{ $inv->tanggal_jatuh_tempo?->format('d M Y') ?? 'Belum ditentukan' }} @if($remaining > 0 && $inv->tanggal_jatuh_tempo?->lt(today()))<span class="badge badge-red">Lewat jatuh tempo</span>@endif</p>
                            </div>
                        @empty
                            <p class="empty-state">Belum ada tagihan.</p>
                        @endforelse
                        @include('tenant.partials.pagination', ['paginator' => $invoices])
                    </div>

                    <div class="card">
                        <div class="card-head"><h2>🔌 Inventaris & Listrik</h2></div>
                        @forelse($tenant->barangs as $brg)
                            <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border)">
                                <div>
                                    <div style="font-weight:600;font-size:0.85rem">{{ $brg->nama_barang }}</div>
                                    <div style="font-size:0.75rem;color:var(--text-muted)">{{ $brg->jumlah_barang }} unit</div>
                                </div>
                                <span style="font-weight:700;color:#238568;font-size:0.82rem">{{ $brg->listrik ?? 0 }} W</span>
                            </div>
                        @empty
                            <p style="color:var(--text-muted);font-size:0.84rem">Belum ada data inventaris.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div id="page-pembayaran" class="page-panel" style="display:none">
                <div class="card">
                    <div class="card-head"><div><h2>Riwayat pembayaran</h2><p class="muted-copy">Pembayaran yang sudah dicatat admin, dari yang terbaru.</p></div><span class="badge badge-green">{{ $pembayarans->total() }} catatan</span></div>
                    @forelse($pembayarans as $bayar)
                        <div class="finance-row">
                            <div class="finance-row-heading"><strong>{{ $bayar->kode_pembayaran ?: 'Pembayaran #'.$bayar->id }}</strong><strong class="amount-paid">Rp {{ number_format($bayar->jumlah_dibayar, 0, ',', '.') }}</strong></div>
                            <p class="muted-copy">{{ $bayar->tanggal_pembayaran?->format('d M Y') ?? '-' }} &middot; {{ $bayar->metode_pembayaran ?: 'Metode belum dicatat' }} &middot; {{ $bayar->invoice->kode_invoice ?? 'Tanpa invoice' }}</p>
                            @if($bayar->keterangan)<p class="muted-copy">{{ $bayar->keterangan }}</p>@endif
                        </div>
                    @empty<p class="empty-state">Belum ada riwayat pembayaran.</p>@endforelse
                    @include('tenant.partials.pagination', ['paginator' => $pembayarans])
                </div>
            </div>

        </main>

        <!-- FOOTER -->
        <footer class="app-footer">
            <div>&copy; {{ date('Y') }} <strong>Pakuan Food Court</strong> — Portal Mitra Tenant</div>
            <div>Unit: <strong>{{ $tenant->nama_tenant }} ({{ $tenant->kode_tenant }})</strong></div>
        </footer>

    </div>

    <script>
        function toggleSidebar() {
            const isMobile = window.innerWidth <= 900;
            const overlay = document.getElementById('sidebarOverlay');
            if (isMobile) {
                document.body.classList.toggle('sidebar-mobile-open');
                overlay.classList.toggle('show', document.body.classList.contains('sidebar-mobile-open'));
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }
        }

        function openPage(pageId, title) {
            document.querySelectorAll('.page-panel').forEach(p => p.style.display = 'none');
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));

            const target = document.getElementById('page-' + pageId);
            if (target) target.style.display = 'block';

            const navBtn = document.getElementById('nav-' + pageId);
            if (navBtn) navBtn.classList.add('active');

            document.getElementById('pageHeaderTitle').textContent = title;
            const url = new URL(window.location.href);
            url.searchParams.set('panel', pageId);
            window.history.replaceState(null, '', url);

            if (window.innerWidth <= 900) {
                document.body.classList.remove('sidebar-mobile-open');
                document.getElementById('sidebarOverlay').classList.remove('show');
            }
        }

        function shortcutGantiMenu(menuId) {
            openPage('ganti-menu', 'Ajukan Ganti Menu');
            const sel = document.getElementById('selectGantiMenu');
            if (sel) {
                sel.value = String(menuId);
                autoFillGanti(sel);
            }
        }

        function shortcutHapusMenu(menuId) {
            openPage('hapus-menu', 'Ajukan Hapus Menu');
            const sel = document.getElementById('selectHapusMenu');
            if (sel) sel.value = String(menuId);
        }

        function autoFillGanti(sel) {
            const opt = sel.options[sel.selectedIndex];
            if (!opt || !opt.value) return;
            document.getElementById('gantiNama').value = opt.dataset.nama || '';
            document.getElementById('gantiHarga').value = opt.dataset.harga || '';
            const gantiJenis = document.getElementById('gantiJenis');
            if (gantiJenis) {
                const targetJenis = (opt.dataset.jenis || '').trim();
                let found = false;
                for (let i = 0; i < gantiJenis.options.length; i++) {
                    if (gantiJenis.options[i].value.toLowerCase() === targetJenis.toLowerCase()) {
                        gantiJenis.selectedIndex = i;
                        found = true;
                        break;
                    }
                }
                if (!found && targetJenis) {
                    const newOpt = new Option(targetJenis, targetJenis, true, true);
                    gantiJenis.add(newOpt);
                }
            }
            document.getElementById('gantiKategori').value = opt.dataset.kategori || '';
        }

        // Search and paginate compact menu rows, keeping only one editor expanded.
        const menuRows = Array.from(document.querySelectorAll('#compactMenuList .menu-item-card'));
        let menuPage = 1;
        function renderMenuRows() {
            if (!menuRows.length) return;
            const term = (document.getElementById('menuSearch').value || '').toLocaleLowerCase('id').trim();
            const filtered = menuRows.filter(row => row.dataset.search.toLocaleLowerCase('id').includes(term));
            const size = 5;
            const pages = Math.max(1, Math.ceil(filtered.length / size));
            menuPage = Math.max(1, Math.min(menuPage, pages));
            const visible = new Set(filtered.slice((menuPage - 1) * size, menuPage * size));
            menuRows.forEach(row => { row.hidden = !visible.has(row); if (row.hidden) row.querySelector('details').open = false; });
            document.getElementById('menuEmpty').hidden = filtered.length > 0;
            document.getElementById('menuPageLabel').textContent = filtered.length ? `${(menuPage - 1) * size + 1} - ${Math.min(menuPage * size, filtered.length)} dari ${filtered.length} menu` : '0 menu';
            document.getElementById('menuPrev').disabled = menuPage <= 1;
            document.getElementById('menuNext').disabled = menuPage >= pages;
        }
        document.getElementById('menuSearch')?.addEventListener('input', () => { menuPage = 1; renderMenuRows(); });
        document.getElementById('menuPrev')?.addEventListener('click', () => { menuPage--; renderMenuRows(); });
        document.getElementById('menuNext')?.addEventListener('click', () => { menuPage++; renderMenuRows(); });
        document.querySelectorAll('.menu-editor').forEach(editor => editor.addEventListener('toggle', () => {
            if (editor.open) document.querySelectorAll('.menu-editor').forEach(other => { if (other !== editor) other.open = false; });
        }));
        renderMenuRows();
        const panelTitles = { profil: 'Dashboard & Foto Stan', 'info-menu': 'Info Menu Tenant', 'tambah-menu': 'Ajukan Tambah Menu', 'ganti-menu': 'Ajukan Ganti Menu', 'hapus-menu': 'Ajukan Hapus Menu', 'pindah-lokasi': 'Pengajuan Pindah Lokasi Sewa', 'status-pengajuan': 'Status Pengajuan', tagihan: 'Piutang & Inventaris', pembayaran: 'Riwayat Pembayaran' };
        @php($initialPanel = $errors->any() && old('return_panel') === 'pindah-lokasi' ? 'pindah-lokasi' : request('panel', 'profil'))
        const initialPanel = @json($initialPanel);
        if (Object.hasOwn(panelTitles, initialPanel)) openPage(initialPanel, panelTitles[initialPanel]);
    </script>
</body>
</html>
