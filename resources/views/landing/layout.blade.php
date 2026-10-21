<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pakuan Food Court - Pusat Kuliner Modern')</title>

    <link rel="icon" href="{{ asset('images/Logo FC.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Dancing+Script:wght@700&family=Playball&family=Alex+Brush&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #5116d0;
            --primary-dark: #4e0ccc;
            --primary-light: #ccbdff;
            --primary-rgb: 81, 22, 208;
            --secondary: #006d37;
            --accent-green: #006d37;
            --accent-green-rgb: 0, 109, 55;
            --accent-yellow: #735c00;
            --accent-yellow-rgb: 115, 92, 0;
            --bg-dark: #f8f9fa;
            --bg-dark-rgb: 248, 249, 250;
            --bg-dark-2: #f3f4f5;
            --bg-surface: #ffffff;
            --bg-surface-rgb: 255, 255, 255;
            --bg-glass: rgba(255, 255, 255, 0.9);
            --text-primary: #191c1d;
            --text-secondary: #494455;
            --border: rgba(81, 22, 208, 0.08);
            --border-light: rgba(81, 22, 208, 0.14);
            --glow-primary: 0 12px 35px rgba(81, 22, 208, 0.18);
            --glow-green: 0 12px 35px rgba(0, 109, 55, 0.18);
            --shadow-3d: 0 20px 60px rgba(0, 0, 0, 0.05);
            --shadow-card: 0 10px 32px rgba(81, 22, 208, 0.06);
            --shadow-floating: 0 20px 45px rgba(81, 22, 208, 0.12);
        }

        html[data-theme='light'] {
            --primary: #5116d0;
            --primary-dark: #4e0ccc;
            --primary-light: #ccbdff;
            --primary-rgb: 81, 22, 208;
            --secondary: #006d37;
            --accent-green: #006d37;
            --accent-yellow: #735c00;
            --bg-dark: #f8f9fa;
            --bg-dark-rgb: 248, 249, 250;
            --bg-dark-2: #f3f4f5;
            --bg-surface: #ffffff;
            --bg-surface-rgb: 255, 255, 255;
            --bg-glass: rgba(255, 255, 255, 0.92);
            --text-primary: #191c1d;
            --text-secondary: #494455;
            --border: rgba(81, 22, 208, 0.08);
            --border-light: rgba(81, 22, 208, 0.14);
            --shadow-3d: 0 20px 60px rgba(0, 0, 0, 0.05);
            --shadow-card: 0 10px 32px rgba(81, 22, 208, 0.06);
        }

        html[data-theme='dim'] {
            --primary: #6d23f9;
            --primary-dark: #5300cd;
            --primary-light: #cfbdff;
            --primary-rgb: 109, 35, 249;
            --secondary: #334155;
            --accent: #e9c400;
            --accent-rgb: 233, 196, 0;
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
            background: var(--bg-dark);
            background-attachment: fixed;
            color: var(--text-primary);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-top: 80px;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
            position: relative;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand, .btn-hero-3d, .btn-primary-3d, .btn-outline-3d, .btn-cta-3d, .nav-link, .btn-buat-proposal-trigger, .btn-proposal-submit {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }

        /* 4-Color Brand Glow Orbs Backdrop (Ungu, Hijau, Kuning, Putih) */
        .brand-glow-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            pointer-events: none;
            z-index: 0;
            opacity: 0.55;
            animation: orbFloat 22s ease-in-out infinite alternate;
        }

        .orb-purple {
            width: 480px;
            height: 480px;
            background: radial-gradient(circle, rgba(81, 22, 208, 0.25) 0%, rgba(81, 22, 208, 0) 70%);
            top: -100px;
            left: -80px;
        }

        .orb-green {
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(0, 109, 55, 0.22) 0%, rgba(0, 109, 55, 0) 70%);
            top: 35%;
            right: -100px;
            animation-delay: -6s;
        }

        .orb-yellow {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(115, 92, 0, 0.22) 0%, rgba(115, 92, 0, 0) 70%);
            bottom: 10%;
            left: 10%;
            animation-delay: -12s;
        }

        .orb-white {
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.85) 0%, rgba(255, 255, 255, 0) 70%);
            top: 20%;
            left: 40%;
        }

        @keyframes orbFloat {
            0% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(35px, -25px) scale(1.08);
            }
            100% {
                transform: translate(-25px, 35px) scale(0.95);
            }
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

        .brand-text-script {
            font-family: 'Dancing Script', 'Caveat', cursive;
            font-size: 1.85rem;
            font-weight: 700;
            display: inline-flex;
            gap: 0.3rem;
            align-items: center;
            line-height: 1;
        }

        .brand-pakuan {
            color: #5116d0 !important;
            font-weight: 700;
        }

        .brand-food {
            color: #006d37 !important;
            font-weight: 700;
        }

        .brand-court {
            color: #735c00 !important;
            font-weight: 700;
        }

        /* Modern Typography & Nav Links */
        .nav-link {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            color: #0f172a !important;
            letter-spacing: 0.01em;
            padding: 0.65rem 1.1rem !important;
            border-radius: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
        }

        .nav-link i {
            font-size: 1.05rem;
            color: #5116d0;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: #5116d0 !important;
            background: rgba(81, 22, 208, 0.08);
            transform: translateY(-2px);
        }

        .nav-link:hover i {
            transform: scale(1.2) rotate(-5deg);
            color: #5116d0;
        }

        .nav-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #5116d0 0%, #4e0ccc 100%);
            font-weight: 800;
            box-shadow: 0 8px 25px rgba(81, 22, 208, 0.28);
        }

        .nav-link.active i {
            color: #ffffff !important;
        }

        /* Modern Animated Hamburger Button */
        .modern-hamburger-btn {
            border: 1.5px solid rgba(81, 22, 208, 0.25) !important;
            background: #ffffff !important;
            padding: 9px 12px !important;
            border-radius: 14px !important;
            box-shadow: 0 6px 20px rgba(81, 22, 208, 0.12) !important;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
            outline: none !important;
        }

        .modern-hamburger-btn:hover, .modern-hamburger-btn:focus {
            transform: scale(1.05);
            border-color: #5116d0 !important;
            box-shadow: 0 8px 25px rgba(81, 22, 208, 0.22) !important;
        }

        .hamburger-box {
            width: 22px;
            height: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .hamburger-line {
            width: 100%;
            height: 2.5px;
            background: linear-gradient(90deg, #5116d0 0%, #006d37 100%);
            border-radius: 4px;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: center;
        }

        .modern-hamburger-btn:not(.collapsed) .line-1 {
            transform: translateY(7.5px) rotate(45deg);
        }

        .modern-hamburger-btn:not(.collapsed) .line-2 {
            opacity: 0;
            transform: scaleX(0);
        }

        .modern-hamburger-btn:not(.collapsed) .line-3 {
            transform: translateY(-7.5px) rotate(-45deg);
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: #ffffff;
                border: 1px solid rgba(81, 22, 208, 0.15);
                border-radius: 24px;
                padding: 16px;
                margin-top: 14px;
                box-shadow: 0 20px 50px rgba(81, 22, 208, 0.15);
            }
            .navbar-nav .nav-link {
                padding: 12px 18px !important;
                border-radius: 14px;
                margin-bottom: 4px;
            }
        }

        @media (max-width: 576px) {
            .brand-text-script {
                font-size: 1.45rem !important;
            }
            .modern-hamburger-btn {
                padding: 7px 10px !important;
                border-radius: 12px !important;
            }
            .hamburger-box {
                width: 20px;
                height: 16px;
            }
        }

        /* Utility for Black Bold Font */
        .text-dark-bold, h1.text-dark-bold, h2.text-dark-bold, h3.text-dark-bold, h4.text-dark-bold, h5.text-dark-bold, h6.text-dark-bold {
            color: #000000 !important;
            font-weight: 800 !important;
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
            background: linear-gradient(145deg, rgba(var(--bg-surface-rgb), 0.9) 0%, rgba(var(--bg-dark-rgb), 0.95) 100%);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            backdrop-filter: blur(20px);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-card);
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
            box-shadow: 0 16px 36px rgba(var(--primary-rgb), 0.12);
            border-color: rgba(var(--primary-rgb), 0.3);
        }

        /* ========== FOOTER 3D MODERN ========== */
        footer {
            background: linear-gradient(135deg, #5116d0 0%, #4e0ccc 50%, #006d37 100%);
            color: #ffffff;
            margin-top: auto;
            position: relative;
            overflow: hidden;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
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

        /* Disable Reveal Animations on Mobile to prevent rendering flickering */
        @media (max-width: 767.98px) {
            .reveal, .reveal-3d {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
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

        /* ========== GLOBAL RESPONSIVE MEDIA QUERIES ========== */
        @media (max-width: 991.98px) {
            body {
                padding-top: 70px;
                padding-bottom: 55px;
            }
            .navbar-brand {
                font-size: 1.35rem;
            }
            .brand-icon {
                width: 38px;
                height: 38px;
                font-size: 1.2rem;
            }
            .navbar-collapse {
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(20px);
                border-radius: 18px;
                padding: 15px;
                margin-top: 10px;
                box-shadow: 0 15px 35px rgba(15, 23, 42, 0.1);
                border: 1px solid var(--border);
            }
            .nav-link {
                padding: 0.75rem 1rem !important;
            }
        }

        @media (max-width: 575.98px) {
            body {
                padding-top: 65px;
                padding-bottom: 60px;
            }
            .container {
                padding-left: 14px;
                padding-right: 14px;
            }
            .navbar-brand {
                font-size: 1.15rem;
                gap: 0.5rem;
            }
            .brand-icon {
                width: 34px;
                height: 34px;
                font-size: 1rem;
                border-radius: 10px;
            }
            .geo-accent {
                opacity: 0.35;
                transform: scale(0.65);
            }
            .levitate-product-container {
                padding: 10px 5px;
            }
            .levitate-img-box {
                min-height: 210px;
                padding: 25px 12px 15px;
            }
            .table-responsive {
                border-radius: 12px;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }

        /* ========== APP-LIKE MOBILE BOTTOM NAVIGATION BAR ========== */
        .app-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 64px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-top: 1px solid rgba(81, 22, 208, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 0 8px;
            z-index: 1040;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.06);
        }

        .bottom-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #64748b;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 6px 4px;
            border-radius: 14px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .bottom-nav-item .nav-icon-wrap {
            width: 38px;
            height: 28px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2px;
            transition: all 0.25s ease;
        }

        .bottom-nav-item i {
            font-size: 1.25rem;
            transition: transform 0.25s ease;
        }

        .bottom-nav-item:hover, .bottom-nav-item:active {
            color: var(--primary);
        }

        .bottom-nav-item.active {
            color: var(--primary);
            font-weight: 800;
        }

        .bottom-nav-item.active .nav-icon-wrap {
            background: linear-gradient(135deg, rgba(81, 22, 208, 0.14) 0%, rgba(0, 109, 55, 0.12) 100%);
            transform: translateY(-2px);
        }

        .bottom-nav-item.active i {
            color: var(--primary);
            transform: scale(1.1);
        }

        @media (max-width: 767.98px) {
            body {
                padding-bottom: 80px !important;
            }
        }
    </style>
</head>

<body>

    <!-- 4-Color Floating Glow Orbs Backdrop (Ungu, Hijau, Kuning, Putih) -->
    <div class="brand-glow-orb orb-purple"></div>
    <div class="brand-glow-orb orb-green"></div>
    <div class="brand-glow-orb orb-yellow"></div>
    <div class="brand-glow-orb orb-white"></div>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <div class="brand-icon">
                    <i class="bi bi-shop-window"></i>
                </div>
                <span class="brand-text-script">
                    <span class="brand-pakuan">Pakuan</span>
                    <span class="brand-food">Food</span>
                    <span class="brand-court">Court</span>
                </span>
            </a>

            <div class="d-flex align-items-center gap-1 ms-auto order-lg-last">
                <button class="navbar-toggler modern-hamburger-btn collapsed ms-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <div class="hamburger-box">
                        <span class="hamburger-line line-1"></span>
                        <span class="hamburger-line line-2"></span>
                        <span class="hamburger-line line-3"></span>
                    </div>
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
                        <a class="nav-link"
                            href="{{ route('info.sewa') }}#denah-3d-section">
                            <i class="bi bi-box-fill me-2"></i>Denah 3D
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

    {{-- APP-LIKE BOTTOM NAVIGATION BAR (Mobile Only) --}}
    <nav class="app-bottom-nav d-md-none" id="appBottomNav">
        <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <div class="nav-icon-wrap">
                <i class="bi bi-house{{ request()->routeIs('home') ? '-fill' : '' }}"></i>
            </div>
            <span>Home</span>
        </a>
        <a href="{{ route('daftar.tenant') }}" class="bottom-nav-item {{ (request()->routeIs('daftar.tenant') || request()->routeIs('tenant.show')) ? 'active' : '' }}">
            <div class="nav-icon-wrap">
                <i class="bi bi-shop{{ (request()->routeIs('daftar.tenant') || request()->routeIs('tenant.show')) ? '-window' : '' }}"></i>
            </div>
            <span>Tenant</span>
        </a>
        <a href="{{ route('info.sewa') }}" class="bottom-nav-item {{ request()->routeIs('info.sewa') ? 'active' : '' }}">
            <div class="nav-icon-wrap">
                <i class="bi bi-geo-alt{{ request()->routeIs('info.sewa') ? '-fill' : '' }}"></i>
            </div>
            <span>Info Sewa</span>
        </a>
        <a href="{{ route('info.sewa') }}#denah-3d-section" class="bottom-nav-item">
            <div class="nav-icon-wrap">
                <i class="bi bi-box-fill"></i>
            </div>
            <span>Denah 3D</span>
        </a>
        <a href="{{ route('saran.index') }}" class="bottom-nav-item {{ request()->routeIs('saran.index') ? 'active' : '' }}">
            <div class="nav-icon-wrap">
                <i class="bi bi-chat-heart{{ request()->routeIs('saran.index') ? '-fill' : '' }}"></i>
            </div>
            <span>Saran</span>
        </a>
    </nav>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const navbar = document.querySelector('.navbar');
        let lastScroll = 0;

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
