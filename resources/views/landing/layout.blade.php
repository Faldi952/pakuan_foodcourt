<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pakuan Food Court - Pusat Kuliner Modern')</title>

    <link rel="icon" href="{{ asset('images/Logo FC.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #6366f1;
            --primary-rgb: 79, 70, 229;
            --secondary: #0f172a;
            --accent: #06b6d4;
            --accent-rgb: 6, 182, 212;
            --bg-dark: #ffffff;
            --bg-dark-rgb: 255, 255, 255;
            --bg-dark-2: #f8fafc;
            --bg-surface: #ffffff;
            --bg-surface-rgb: 255, 255, 255;
            --bg-glass: rgba(255, 255, 255, 0.85);
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --border: rgba(15, 23, 42, 0.07);
            --border-light: rgba(15, 23, 42, 0.12);
            --glow-primary: 0 10px 30px rgba(79, 70, 229, 0.15);
            --glow-accent: 0 10px 30px rgba(6, 182, 212, 0.15);
            --shadow-3d: 0 25px 60px rgba(15, 23, 42, 0.08);
            --shadow-card: 0 12px 32px rgba(15, 23, 42, 0.05);
        }

        html[data-theme='light'] {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #6366f1;
            --primary-rgb: 79, 70, 229;
            --secondary: #e2e8f0;
            --accent: #06b6d4;
            --accent-rgb: 6, 182, 212;
            --bg-dark: #ffffff;
            --bg-dark-rgb: 255, 255, 255;
            --bg-dark-2: #f8fafc;
            --bg-surface: #ffffff;
            --bg-surface-rgb: 255, 255, 255;
            --bg-glass: rgba(255, 255, 255, 0.9);
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --border: rgba(15, 23, 42, 0.08);
            --border-light: rgba(15, 23, 42, 0.12);
            --shadow-3d: 0 20px 60px rgba(0, 0, 0, 0.06);
            --shadow-card: 0 8px 32px rgba(0, 0, 0, 0.04);
        }

        html[data-theme='dim'] {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --primary-rgb: 99, 102, 241;
            --secondary: #334155;
            --accent: #f59e0b;
            --accent-rgb: 245, 158, 11;
            --bg-dark: #1e293b;
            --bg-dark-rgb: 30, 41, 59;
            --bg-dark-2: #334155;
            --bg-surface: #475569;
            --bg-surface-rgb: 71, 85, 105;
            --bg-glass: rgba(255, 255, 255, 0.05);
            --text-primary: #e2e8f0;
            --text-secondary: #94a3b8;
            --border: rgba(255, 255, 255, 0.08);
            --border-light: rgba(255, 255, 255, 0.12);
            --shadow-3d: 0 20px 60px rgba(0, 0, 0, 0.3);
            --shadow-card: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        /* ========== LEVITATION & 3D GEOMETRIC ANIMATIONS ========== */
        @keyframes floatLevitate {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-16px) rotate(1.2deg);
            }
        }

        @keyframes shadowScale {
            0%, 100% {
                transform: scale(1);
                opacity: 0.22;
            }
            50% {
                transform: scale(0.82);
                opacity: 0.1;
            }
        }

        @keyframes geoFloat {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-12px) rotate(180deg);
            }
        }

        .levitate-product-container {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .levitate-product-img {
            animation: floatLevitate 5s ease-in-out infinite;
            filter: drop-shadow(0 25px 35px rgba(15, 23, 42, 0.12));
            transition: all 0.5s ease;
            max-width: 100%;
            height: auto;
            border-radius: 20px;
        }

        .levitate-shadow {
            width: 65%;
            height: 20px;
            background: radial-gradient(ellipse at center, rgba(15, 23, 42, 0.35) 0%, transparent 70%);
            border-radius: 50%;
            margin-top: 18px;
            animation: shadowScale 5s ease-in-out infinite;
        }

        /* 3D Geometric Accents */
        .geo-accent {
            position: absolute;
            pointer-events: none;
            z-index: 2;
        }

        .geo-cube-accent {
            width: 44px;
            height: 44px;
            border: 1.5px solid rgba(79, 70, 229, 0.3);
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.8), rgba(79, 70, 229, 0.08));
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.12);
            animation: geoFloat 8s ease-in-out infinite;
        }

        .geo-sphere-accent {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #ffffff, rgba(6, 182, 212, 0.4));
            box-shadow: 0 8px 20px rgba(6, 182, 212, 0.2);
            animation: floatLevitate 6s ease-in-out infinite 1s;
        }

        .geo-ring-accent {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            border: 2px dashed rgba(79, 70, 229, 0.35);
            animation: geoFloat 12s linear infinite reverse;
        }

        /* Navbar dynamic for themes */

        html[data-theme='light'] .navbar {
            background: rgba(248, 250, 252, 0.75);
        }
        
        html[data-theme='light'] .navbar.scrolled {
            background: rgba(248, 250, 252, 0.95);
        }

        html[data-theme='light'] .navbar-toggler-icon {
            filter: none;
        }

        html[data-theme='light'] ::-webkit-scrollbar-track {
            background: var(--bg-dark-2);
        }

        html[data-theme='light'] .nav-link.active {
            color: var(--primary-dark) !important;
        }
        
        html[data-theme='light'] .card-3d {
             background: linear-gradient(145deg, rgba(255, 255, 255, 0.8) 0%, rgba(241, 245, 249, 0.9) 100%);
        }
        
        html[data-theme='light'] footer {
            background: linear-gradient(180deg, var(--bg-dark) 0%, #e9eff5 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text-primary);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-top: 80px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        /* ========== 3D PERSPECTIVE CONTAINER ========== */
        .perspective-container {
            perspective: 1200px;
            perspective-origin: 50% 50%;
        }

        /* ========== NAVBAR 3D GLASS ========== */
        .navbar {
            background: rgba(var(--bg-dark-rgb), 0.75);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 0.75rem 0;
            z-index: 1000;
        }

        .navbar.scrolled {
            background: rgba(var(--bg-dark-rgb), 0.95);
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.5);
            padding: 0.5rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--text-primary) !important;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: translateY(-2px) scale(1.02);
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: var(--glow-primary);
            transform: rotate(-5deg);
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover .brand-icon {
            transform: rotate(0deg) scale(1.1);
        }

        .brand-text {
            font-weight: 800;
        }

        .brand-text .highlight {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.925rem;
            color: var(--text-secondary) !important;
            padding: 0.625rem 1rem !important;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nav-link i {
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.15) 0%, rgba(var(--primary-rgb), 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 12px;
        }

        .nav-link:hover {
            color: var(--primary-light) !important;
            transform: translateY(-2px);
        }

        .nav-link:hover::before {
            opacity: 1;
        }

        .nav-link:hover i {
            transform: scale(1.15);
            color: var(--primary-light);
        }

        .nav-link.active {
            color: white !important;
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.25) 0%, rgba(var(--primary-rgb), 0.12) 100%);
            font-weight: 600;
            box-shadow: 0 0 20px rgba(var(--primary-rgb), 0.15);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
            border-radius: 10px 10px 0 0;
            box-shadow: 0 0 10px rgba(var(--primary-rgb), 0.5);
        }

        .navbar-toggler {
            border: 1px solid var(--border-light);
            padding: 0.5rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.25);
        }

        /* ========== UTILITIES ========== */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-primary-3d {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            padding: 0.8rem 1.75rem;
            font-weight: 600;
            border-radius: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(var(--primary-rgb), 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            color: white;
            position: relative;
            overflow: hidden;
            transform: translateZ(0);
        }

        .btn-primary-3d::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .btn-primary-3d:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 30px rgba(var(--primary-rgb), 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.3);
            color: white;
        }

        .btn-primary-3d:hover::before {
            opacity: 1;
        }

        .btn-primary-3d:active {
            transform: translateY(0) scale(0.98);
        }

        /* 3D Card Base */
        .card-3d {
            background: linear-gradient(145deg, rgba(var(--bg-surface-rgb), 0.8) 0%, rgba(var(--bg-dark-rgb), 0.9) 100%);
            border: 1px solid var(--border-light);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .card-3d::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(var(--primary-rgb), 0.5), transparent);
        }

        .card-3d:hover {
            transform: translateY(-8px) rotateX(2deg);
            box-shadow: var(--shadow-3d), 0 0 40px rgba(var(--primary-rgb), 0.1);
            border-color: rgba(var(--primary-rgb), 0.3);
        }

        /* ========== FOOTER 3D MODERN ========== */
        footer {
            background: linear-gradient(180deg, var(--bg-dark) 0%, #050810 100%);
            color: white;
            margin-top: auto;
            position: relative;
            overflow: hidden;
            border-top: 1px solid var(--border);
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(var(--primary-rgb), 0.5), rgba(var(--accent-rgb), 0.5), transparent);
        }

        footer::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(var(--primary-rgb), 0.05) 0%, transparent 70%);
            top: -250px;
            right: -100px;
            border-radius: 50%;
            pointer-events: none;
        }

        footer h5,
        footer h6 {
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 1.25rem;
        }

        footer h5 {
            font-size: 1.5rem;
        }

        footer h6 {
            font-size: 1rem;
            position: relative;
            display: inline-block;
            color: var(--text-primary);
        }

        footer h6::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 10px;
        }

        footer .brand-footer {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            margin-bottom: 1rem;
        }

        footer .brand-footer i {
            font-size: 1.5rem;
            color: var(--primary-light);
        }

        footer p {
            line-height: 1.8;
            opacity: 0.7;
            color: var(--text-secondary);
        }

        footer ul li {
            margin-bottom: 0.75rem;
        }

        footer a {
            transition: all 0.3s ease;
            display: inline-block;
            color: var(--text-secondary) !important;
        }

        footer a:hover {
            transform: translateX(5px);
            color: var(--primary-light) !important;
        }

        footer .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.875rem;
        }

        footer .contact-item i {
            color: var(--primary-light);
            font-size: 1.125rem;
            margin-top: 2px;
        }

        /* Social Buttons 3D */
        .social-links {
            display: flex;
            gap: 0.875rem;
        }

        .social-btn {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-light);
            border-radius: 14px;
            color: var(--text-secondary) !important;
            font-size: 1.25rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--bg-glass);
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .social-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .social-btn:hover {
            border-color: var(--primary);
            transform: translateY(-5px) scale(1.08) rotateZ(-3deg);
            box-shadow: var(--glow-primary);
            color: white !important;
        }

        .social-btn:hover::before {
            opacity: 1;
        }

        .social-btn i {
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }

        .social-btn:hover i {
            transform: scale(1.15);
        }

        footer hr {
            border-color: var(--border) !important;
            margin: 3rem 0 1.5rem;
        }

        footer .copyright {
            opacity: 0.5;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        /* ========== CUSTOM SCROLLBAR ========== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-dark);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        }

        /* ========== SCROLL REVEAL ANIMATIONS ========== */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-3d {
            opacity: 0;
            transform: perspective(800px) rotateX(15deg) translateY(60px);
            transition: all 0.9s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .reveal-3d.active {
            opacity: 1;
            transform: perspective(800px) rotateX(0deg) translateY(0);
        }

        /* ========== FLOATING PARTICLES ========== */
        .particle {
            position: fixed;
            width: 4px;
            height: 4px;
            background: rgba(var(--primary-rgb), 0.3);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                margin-top: 1rem;
                padding: 1.25rem;
                background: rgba(var(--bg-surface-rgb), 0.95);
                backdrop-filter: blur(20px);
                border-radius: 16px;
                box-shadow: var(--shadow-card);
                border: 1px solid var(--border);
            }

            .nav-link {
                margin-bottom: 0.5rem;
                padding: 0.75rem 1rem !important;
            }

            .navbar-brand {
                font-size: 1.25rem;
            }

            .brand-icon {
                width: 36px;
                height: 36px;
                font-size: 1.1rem;
            }
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: 70px;
            }

            footer h5 {
                font-size: 1.25rem;
            }

            .social-links {
                justify-content: center;
            }
        }

        /* ========== ANIMATIONS ========== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float3D {

            0%,
            100% {
                transform: translateY(0) rotateX(0) rotateY(0);
            }

            25% {
                transform: translateY(-10px) rotateX(3deg) rotateY(-3deg);
            }

            50% {
                transform: translateY(-20px) rotateX(0) rotateY(0);
            }

            75% {
                transform: translateY(-10px) rotateX(-3deg) rotateY(3deg);
            }
        }

        @keyframes glow-pulse {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(var(--primary-rgb), 0.2);
            }

            50% {
                box-shadow: 0 0 40px rgba(var(--primary-rgb), 0.4);
            }
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .slide-in-left {
            animation: slideInLeft 0.6s ease-out;
        }

        /* Smooth Page Transitions */
        main {
            animation: fadeInUp 0.5s ease-out;
        }

        /* Glow Orb Background */
        .glow-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: -1;
            opacity: 0.5;
        }

        .glow-orb-1 {
            width: 400px;
            height: 400px;
            background: rgba(var(--primary-rgb), 0.08);
            top: -100px;
            right: -100px;
            animation: float3D 12s ease-in-out infinite;
        }

        .glow-orb-2 {
            width: 350px;
            height: 350px;
            background: rgba(var(--accent-rgb), 0.06);
            bottom: -100px;
            left: -100px;
            animation: float3D 15s ease-in-out infinite reverse;
        }
    </style>
</head>

<body>

    <!-- Glow Orbs Background -->
    <div class="glow-orb glow-orb-1"></div>
    <div class="glow-orb glow-orb-2"></div>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <div class="brand-icon">
                    <i class="bi bi-shop-window"></i>
                </div>
                <span class="brand-text">
                    <span class="highlight">Pakuan</span> FoodCourt
                </span>
            </a>

            <div class="d-flex align-items-center gap-1 ms-auto order-lg-last">
                <a class="nav-link px-2" href="#" id="network-indicator" title="Mengecek koneksi...">
                    <i class="bi bi-wifi me-md-1"></i><span id="network-text" class="d-none d-md-inline">Mengecek...</span>
                </a>
                <a class="nav-link px-2" href="#" id="theme-toggler" title="Ubah Tema">
                    <i class="bi bi-moon-stars-fill"></i>
                </a>
                <button class="navbar-toggler ms-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-1 me-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house-door-fill me-2"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('daftar.tenant') ? 'active' : '' }}"
                            href="{{ route('daftar.tenant') }}">
                            <i class="bi bi-basket-fill me-2"></i>Tenant & Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('info.sewa') ? 'active' : '' }}"
                            href="{{ route('info.sewa') }}">
                            <i class="bi bi-geo-alt-fill me-2"></i>Info Sewa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('info.proposal') ? 'active' : '' }}"
                            href="{{ route('info.proposal') }}">
                            <i class="bi bi-file-earmark-text-fill me-2"></i>Proposal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('info.event') ? 'active' : '' }}"
                            href="{{ route('info.event') }}">
                            <i class="bi bi-calendar-event-fill me-2"></i>Event
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('saran.index') ? 'active' : '' }}"
                            href="{{ route('saran.index') }}">
                            <i class="bi bi-chat-heart-fill me-2"></i>Saran
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const navbar = document.querySelector('.navbar');
        let lastScroll = 0;

        // THEME LOGIC
        const themeToggler = document.getElementById('theme-toggler');
        const themeIcon = themeToggler.querySelector('i');
        const themes = ['light', 'dark', 'dim'];
        let currentTheme = localStorage.getItem('theme') || 'light';

        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
            if (theme === 'light') {
                themeIcon.className = 'bi bi-sun-fill text-warning';
                themeToggler.setAttribute('title', 'Beralih ke Tema Gelap');
            } else if (theme === 'dim') {
                themeIcon.className = 'bi bi-moon-fill text-info';
                themeToggler.setAttribute('title', 'Beralih ke Tema Terang');
            } else {
                themeIcon.className = 'bi bi-moon-stars-fill text-primary';
                themeToggler.setAttribute('title', 'Beralih ke Tema Lembut');
            }
        }

        applyTheme(currentTheme);

        themeToggler.addEventListener('click', (e) => {
            e.preventDefault();
            let currentIndex = themes.indexOf(currentTheme);
            currentTheme = themes[(currentIndex + 1) % themes.length];
            applyTheme(currentTheme);
        });

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            lastScroll = currentScroll;
        });

        // Close mobile menu when clicking a link
        const navLinks = document.querySelectorAll('.nav-link');
        const navbarCollapse = document.querySelector('.navbar-collapse');

        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 992 && navbarCollapse.classList.contains('show')) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                    bsCollapse.hide();
                }
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href !== '#navbarNav') {
                    const target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });

        // Scroll Reveal Animation
        function revealOnScroll() {
            const reveals = document.querySelectorAll('.reveal, .reveal-3d');
            reveals.forEach(el => {
                const windowHeight = window.innerHeight;
                const elementTop = el.getBoundingClientRect().top;
                const revealPoint = 120;
                if (elementTop < windowHeight - revealPoint) {
                    el.classList.add('active');
                }
            });
        }

        window.addEventListener('scroll', revealOnScroll);
        window.addEventListener('load', () => {
            revealOnScroll();
            document.body.style.opacity = '1';
        });

        // Network Signal Indicator Logic
        function updateNetworkSignal() {
            const networkIcon = document.querySelector('#network-indicator i');
            const networkLink = document.getElementById('network-indicator');
            const networkText = document.getElementById('network-text');
            
            if (!networkIcon || !networkLink || !networkText) return;

            if (!navigator.onLine) {
                networkIcon.className = 'bi bi-wifi-off me-md-1 text-danger';
                networkLink.setAttribute('title', 'Tidak ada koneksi internet');
                networkText.textContent = 'Offline';
                networkText.className = 'd-none d-md-inline text-danger';
                return;
            }

            if (navigator.connection) {
                const downlink = navigator.connection.downlink;
                if (downlink >= 3) {
                    // Kuat
                    networkIcon.className = 'bi bi-wifi me-md-1 text-success';
                    networkLink.setAttribute('title', 'Sinyal Kuat (' + downlink + ' Mbps)');
                    networkText.textContent = 'Kuat';
                    networkText.className = 'd-none d-md-inline text-success';
                } else if (downlink >= 1) {
                    // Sedang
                    networkIcon.className = 'bi bi-wifi me-md-1 text-warning';
                    networkLink.setAttribute('title', 'Sinyal Sedang (' + downlink + ' Mbps)');
                    networkText.textContent = 'Sedang';
                    networkText.className = 'd-none d-md-inline text-warning';
                } else {
                    // Lemah
                    networkIcon.className = 'bi bi-wifi me-md-1 text-danger';
                    networkLink.setAttribute('title', 'Sinyal Lemah (' + downlink + ' Mbps)');
                    networkText.textContent = 'Lemah';
                    networkText.className = 'd-none d-md-inline text-danger';
                }
            } else {
                // Fallback jika navigator.connection tidak didukung
                networkIcon.className = 'bi bi-wifi me-md-1 text-success';
                networkLink.setAttribute('title', 'Koneksi Internet Stabil');
                networkText.textContent = 'Stabil';
                networkText.className = 'd-none d-md-inline text-success';
            }
        }

        window.addEventListener('online', updateNetworkSignal);
        window.addEventListener('offline', updateNetworkSignal);
        
        if (navigator.connection) {
            navigator.connection.addEventListener('change', updateNetworkSignal);
        }
        
        // Initial check
        updateNetworkSignal();

        // 3D Tilt Effect for cards
        function initTiltEffect() {
            document.querySelectorAll('.tilt-card').forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    const rotateX = (y - centerY) / 15;
                    const rotateY = -(x - centerX) / 15;
                    card.style.transform =
                        `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
                    card.style.transition = 'transform 0.5s ease';
                });

                card.addEventListener('mouseenter', () => {
                    card.style.transition = 'none';
                });
            });
        }

        document.addEventListener('DOMContentLoaded', initTiltEffect);
    </script>
</body>

</html>
