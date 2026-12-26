<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pakuan Food Court - Pusat Kuliner Modern')</title>

    <link rel="icon" href="{{ asset('images/Logo FC.png') }}">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@0,700;1,700&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #0F3E36;
            --primary-dark: #0A2E28;
            --primary-light: #2DD4BF;
            --primary-rgb: 15, 62, 54;
            --accent-tosca: #0D9488;
            --accent-tosca-rgb: 13, 148, 136;
            --accent-tosca-light: #CCFBF1;
            --secondary: #115E59;
            --accent-green: #059669;
            --accent-green-rgb: 5, 150, 105;
            --accent-amber: #E88B2A;
            --accent-amber-rgb: 232, 139, 42;
            --bg-dark: #FAF9F6;
            --bg-dark-rgb: 250, 249, 246;
            --bg-dark-2: #F0FDF4;
            --bg-surface: #ffffff;
            --bg-surface-rgb: 255, 255, 255;
            --bg-glass: rgba(255, 255, 255, 0.92);
            --text-primary: #1C1917;
            --text-secondary: #475569;
            --border: rgba(15, 62, 54, 0.08);
            --border-light: rgba(13, 148, 136, 0.16);
            --glow-primary: 0 10px 25px rgba(13, 148, 136, 0.16);
            --glow-green: 0 10px 25px rgba(5, 150, 105, 0.16);
            --shadow-3d: 0 16px 40px rgba(15, 62, 54, 0.06);
            --shadow-card: 0 8px 24px rgba(15, 62, 54, 0.05);
            --shadow-floating: 0 16px 36px rgba(13, 148, 136, 0.12);
        }

        html[data-theme='light'] {
            --primary: #0F3E36;
            --primary-dark: #0A2E28;
            --primary-light: #2DD4BF;
            --primary-rgb: 15, 62, 54;
            --accent-tosca: #0D9488;
            --accent-amber: #E88B2A;
            --bg-dark: #FAF9F6;
            --bg-dark-rgb: 250, 249, 246;
            --bg-dark-2: #F0FDF4;
            --bg-surface: #ffffff;
            --bg-surface-rgb: 255, 255, 255;
            --bg-glass: rgba(255, 255, 255, 0.94);
            --text-primary: #1C1917;
            --text-secondary: #475569;
            --border: rgba(15, 62, 54, 0.08);
            --border-light: rgba(13, 148, 136, 0.16);
            --shadow-3d: 0 16px 40px rgba(15, 62, 54, 0.06);
            --shadow-card: 0 8px 24px rgba(15, 62, 54, 0.05);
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

        /* Theme overrides for scrollbar and legacy cards */
        html[data-theme='light'] ::-webkit-scrollbar-track {
            background: var(--bg-dark-2);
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

        /* Subtle Botanical Pattern Backdrop (Clean & Grounded) */
        .brand-glow-orb {
            display: none !important;
        }

        /* ========== 3D PERSPECTIVE CONTAINER ========== */
        .perspective-container {
            perspective: 1200px;
            perspective-origin: 50% 50%;
        }

        /* ========== MODERN WARM CULINARY HEADER ========== */
        .navbar {
            background: rgba(246, 243, 236, 0.9);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(28, 25, 23, 0.08);
            box-shadow: 0 1px 0 rgba(255, 255, 255, 0.7);
            transition: background 0.25s ease, box-shadow 0.25s ease, padding 0.25s ease;
            padding: 0.65rem 0;
            z-index: 1000;
        }

        .navbar.scrolled {
            background: rgba(255, 253, 249, 0.96);
            box-shadow: 0 10px 28px -16px rgba(28, 25, 23, 0.22);
            padding: 0.5rem 0;
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0;
            text-decoration: none;
            transition: transform 0.2s ease;
        }

        .navbar-brand:hover {
            transform: translateY(-1px);
        }

        .brand-logo-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, #ffffff 0%, #faf6ee 100%);
            border: 1px solid rgba(28, 25, 23, 0.09);
            border-radius: 12px;
            padding: 5px 12px;
            box-shadow:
                0 3px 10px -4px rgba(28, 25, 23, 0.14),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        .brand-logo-img {
            height: 36px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .brand-sub-pill {
            display: none;
            font-size: 0.72rem;
            font-weight: 700;
            color: #6B655D;
            letter-spacing: 0.02em;
            padding-left: 0.65rem;
            border-left: 1px solid #DDD6C7;
            line-height: 1.25;
        }

        @media (min-width: 1200px) {
            .brand-sub-pill {
                display: inline-block;
            }
        }

        /* Clean Editorial Nav Links */
        .navbar-nav {
            align-items: center;
        }

        .nav-link {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif !important;
            font-weight: 700;
            font-size: 0.88rem;
            color: #44403C !important;
            letter-spacing: -0.005em;
            padding: 0.52rem 0.95rem !important;
            border-radius: 10px;
            transition: background 0.18s ease, color 0.18s ease;
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .nav-link:hover {
            color: #132A24 !important;
            background: rgba(19, 42, 36, 0.06);
        }

        .nav-link.active {
            color: #FFFDF9 !important;
            background: #132A24;
            box-shadow:
                0 4px 12px -4px rgba(19, 42, 36, 0.35),
                inset 0 1px 0 rgba(255, 255, 255, 0.18);
        }

        .nav-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0.56rem 1.1rem;
            margin-left: 0.5rem;
            border-radius: 10px;
            background: linear-gradient(180deg, #D06B34 0%, #B85420 100%);
            color: #FFFDF9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow:
                0 6px 14px -5px rgba(194, 94, 40, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.28);
            transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
            white-space: nowrap;
        }

        .nav-cta-btn:hover {
            transform: translateY(-1px);
            background: linear-gradient(180deg, #C25E28 0%, #9E4518 100%);
            box-shadow:
                0 8px 18px -5px rgba(194, 94, 40, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.28);
        }

        /* Tactile Hamburger Button */
        .modern-hamburger-btn {
            border: 1px solid #DDD6C7 !important;
            background: linear-gradient(180deg, #FFFDF9 0%, #F2ECE1 100%) !important;
            padding: 8px 11px !important;
            border-radius: 11px !important;
            box-shadow:
                0 3px 8px -3px rgba(28, 25, 23, 0.14),
                inset 0 1px 0 rgba(255, 255, 255, 0.9) !important;
            transition: transform 0.18s ease, border-color 0.18s ease !important;
            outline: none !important;
        }

        .modern-hamburger-btn:hover, .modern-hamburger-btn:focus {
            border-color: #132A24 !important;
            box-shadow: 0 4px 12px -4px rgba(19, 42, 36, 0.2) !important;
        }

        .hamburger-box {
            width: 20px;
            height: 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .hamburger-line {
            width: 100%;
            height: 2.2px;
            background: #132A24;
            border-radius: 4px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: center;
        }

        .modern-hamburger-btn:not(.collapsed) .line-1 {
            transform: translateY(6.4px) rotate(45deg);
        }

        .modern-hamburger-btn:not(.collapsed) .line-2 {
            opacity: 0;
            transform: scaleX(0);
        }

        .modern-hamburger-btn:not(.collapsed) .line-3 {
            transform: translateY(-6.4px) rotate(-45deg);
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: #FFFDF9;
                border: 1px solid #E4DDD0;
                border-radius: 18px;
                padding: 14px;
                margin-top: 12px;
                box-shadow: 0 18px 40px -14px rgba(28, 25, 23, 0.22);
            }
            .navbar-nav {
                align-items: stretch;
            }
            .navbar-nav .nav-link {
                padding: 11px 14px !important;
                border-radius: 11px;
                margin-bottom: 4px;
            }
            .nav-cta-btn {
                margin-left: 0;
                margin-top: 8px;
                width: 100%;
                padding: 11px 16px;
            }
        }

        @media (max-width: 576px) {
            .brand-logo-badge {
                padding: 4px 9px;
                border-radius: 10px;
            }
            .brand-logo-img {
                height: 31px;
            }
            .modern-hamburger-btn {
                padding: 7px 10px !important;
                border-radius: 10px !important;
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

        /* ========== FOOTER BOTANICAL TEAL ========== */
        footer {
            background: linear-gradient(135deg, #0A2E28 0%, #0F3E36 50%, #115E59 100%);
            color: #ffffff;
            margin-top: auto;
            position: relative;
            overflow: hidden;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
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
            opacity: 1;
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
                padding-top: 72px;
                padding-bottom: 60px;
            }
        }

        @media (max-width: 575.98px) {
            body {
                padding-top: 66px;
                padding-bottom: 92px;
            }
            .container {
                padding-left: 14px;
                padding-right: 14px;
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

        /* ========== FLOATING TACTILE 3D MOBILE BOTTOM DOCK ========== */
        .app-bottom-nav {
            position: fixed;
            bottom: calc(10px + env(safe-area-inset-bottom, 0px));
            left: 12px;
            right: 12px;
            height: 66px;
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.96) 0%, rgba(243, 237, 227, 0.96) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: space-around;
            padding: 0 6px;
            z-index: 1040;
            box-shadow:
                0 14px 32px -8px rgba(19, 42, 36, 0.24),
                0 4px 12px -2px rgba(28, 25, 23, 0.1),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.95),
                inset 0 -2px 5px rgba(28, 25, 23, 0.06);
        }

        .bottom-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #6B655D;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            padding: 4px 2px;
            position: relative;
            -webkit-tap-highlight-color: transparent;
            transition: color 0.22s ease;
        }

        .bottom-nav-item .nav-icon-3d {
            width: 38px;
            height: 36px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 3px;
            background: linear-gradient(155deg, #ffffff 0%, #ede6d9 100%);
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow:
                0 4px 8px -3px rgba(28, 25, 23, 0.16),
                0 1.5px 0 rgba(206, 196, 180, 0.85),
                inset 0 1px 1px rgba(255, 255, 255, 1);
            transition: transform 0.26s cubic-bezier(0.34, 1.56, 0.64, 1),
                        box-shadow 0.24s ease,
                        background 0.24s ease;
        }

        .bottom-nav-item .nav-icon-3d svg {
            width: 22px;
            height: 22px;
            display: block;
            filter: drop-shadow(0 1.5px 1.5px rgba(28, 25, 23, 0.14));
            transition: transform 0.25s ease;
        }

        .bottom-nav-item:active .nav-icon-3d {
            transform: translateY(1px) scale(0.93);
            box-shadow:
                0 1px 3px rgba(28, 25, 23, 0.14),
                inset 0 2px 4px rgba(28, 25, 23, 0.08);
        }

        .bottom-nav-item.active {
            color: #132A24;
            font-weight: 800;
        }

        .bottom-nav-item.active .nav-icon-3d {
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            border-color: rgba(255, 255, 255, 0.24);
            transform: translateY(-7px) scale(1.06);
            box-shadow:
                0 10px 18px -4px rgba(19, 42, 36, 0.45),
                0 3px 0 #0B1B17,
                inset 0 1.5px 1px rgba(255, 255, 255, 0.28);
        }

        .bottom-nav-item.active .nav-icon-3d svg {
            transform: scale(1.06);
            filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.28));
        }

        .bottom-nav-item.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            width: 14px;
            height: 3px;
            border-radius: 99px;
            background: #C25E28;
        }

        @media (max-width: 767.98px) {
            body {
                padding-bottom: 92px !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}" aria-label="Pakuan Food Court">
                <span class="brand-logo-badge">
                    <img src="{{ asset('images/Logo FC.png') }}" alt="Pakuan Food Court" class="brand-logo-img">
                </span>
                <span class="brand-sub-pill">Kampus Pakuan<br>Bogor</span>
            </a>

            <div class="d-flex align-items-center gap-2 ms-auto order-lg-last">
                <button class="navbar-toggler modern-hamburger-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <div class="hamburger-box">
                        <span class="hamburger-line line-1"></span>
                        <span class="hamburger-line line-2"></span>
                        <span class="hamburger-line line-3"></span>
                    </div>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ (request()->routeIs('daftar.tenant') || request()->routeIs('tenant.show')) ? 'active' : '' }}"
                            href="{{ route('daftar.tenant') }}">
                            Tenant &amp; Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('info.sewa') ? 'active' : '' }}"
                            href="{{ route('info.sewa') }}">
                            Info Sewa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('info.proposal') ? 'active' : '' }}"
                            href="{{ route('info.proposal') }}">
                            Proposal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('saran.index') ? 'active' : '' }}"
                            href="{{ route('saran.index') }}">
                            Saran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-cta-btn" href="{{ route('home') }}#form-proposal">
                            <span>Ajukan Stan</span>
                            <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- FLOATING TACTILE 3D MOBILE BOTTOM DOCK (Mobile Only) --}}
    <nav class="app-bottom-nav d-md-none" id="appBottomNav" aria-label="Navigasi Mobile">
        @php
            $isHome = request()->routeIs('home');
            $isTenant = request()->routeIs('daftar.tenant') || request()->routeIs('tenant.show');
            $isSewa = request()->routeIs('info.sewa');
            $isProposal = request()->routeIs('info.proposal');
            $isSaran = request()->routeIs('saran.index');
        @endphp

        {{-- 1. HOME (3D Miniature House) --}}
        <a href="{{ route('home') }}" class="bottom-nav-item {{ $isHome ? 'active' : '' }}">
            <span class="nav-icon-3d">
                <svg width="22" height="22" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="nav3d-home-roof" x1="4" y1="3" x2="24" y2="15" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="{{ $isHome ? '#F5A36A' : '#E0824B' }}"/>
                            <stop offset="100%" stop-color="{{ $isHome ? '#C25E28' : '#A64A1C' }}"/>
                        </linearGradient>
                        <linearGradient id="nav3d-home-wall" x1="6" y1="12" x2="22" y2="25" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="{{ $isHome ? '#FFFDF9' : '#64748B' }}"/>
                            <stop offset="100%" stop-color="{{ $isHome ? '#DDD3C2' : '#334155' }}"/>
                        </linearGradient>
                    </defs>
                    <path d="M6.5 13.5L14 7.5L21.5 13.5V22.5C21.5 23.6 20.6 24.5 19.5 24.5H8.5C7.4 24.5 6.5 23.6 6.5 22.5V13.5Z" fill="url(#nav3d-home-wall)"/>
                    <path d="M11.5 24.5V17.8C11.5 16.9 12.2 16.2 13.1 16.2H14.9C15.8 16.2 16.5 16.9 16.5 17.8V24.5H11.5Z" fill="{{ $isHome ? '#132A24' : '#E2E8F0' }}"/>
                    <path d="M3.4 13.6L12.8 5.2C13.5 4.6 14.5 4.6 15.2 5.2L24.6 13.6C25.3 14.2 24.9 15.3 24 15.3H22.2L14 8.2L5.8 15.3H4C3.1 15.3 2.7 14.2 3.4 13.6Z" fill="url(#nav3d-home-roof)"/>
                    <path d="M14 5.5L22.5 13" stroke="rgba(255,255,255,0.45)" stroke-width="1.1" stroke-linecap="round"/>
                </svg>
            </span>
            <span>Home</span>
        </a>

        {{-- 2. TENANT (3D Food Stall Awning) --}}
        <a href="{{ route('daftar.tenant') }}" class="bottom-nav-item {{ $isTenant ? 'active' : '' }}">
            <span class="nav-icon-3d">
                <svg width="22" height="22" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="nav3d-stall-top" x1="3" y1="4" x2="25" y2="13" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="{{ $isTenant ? '#F5A36A' : '#E0824B' }}"/>
                            <stop offset="100%" stop-color="{{ $isTenant ? '#C25E28' : '#A64A1C' }}"/>
                        </linearGradient>
                        <linearGradient id="nav3d-stall-body" x1="5" y1="12" x2="23" y2="25" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="{{ $isTenant ? '#FFFDF9' : '#64748B' }}"/>
                            <stop offset="100%" stop-color="{{ $isTenant ? '#D8CEBC' : '#334155' }}"/>
                        </linearGradient>
                    </defs>
                    <rect x="5.5" y="12" width="17" height="12" rx="2.5" fill="url(#nav3d-stall-body)"/>
                    <rect x="8.5" y="15.5" width="11" height="5" rx="1.5" fill="{{ $isTenant ? '#132A24' : '#E2E8F0' }}"/>
                    <path d="M4.2 10.8L6.2 5.4C6.5 4.6 7.2 4 8.1 4H19.9C20.8 4 21.5 4.6 21.8 5.4L23.8 10.8C24.2 12 23.3 13.2 22 13.2H6C4.7 13.2 3.8 12 4.2 10.8Z" fill="url(#nav3d-stall-top)"/>
                    <path d="M10.5 4.2L9.8 13M17.5 4.2L18.2 13" stroke="rgba(255,255,255,0.45)" stroke-width="1.3"/>
                    <rect x="4.5" y="22.5" width="19" height="2" rx="1" fill="{{ $isTenant ? '#E8A674' : '#1E293B' }}"/>
                </svg>
            </span>
            <span>Tenant</span>
        </a>

        {{-- 3. INFO SEWA (3D Isometric Map Pin + Base) --}}
        <a href="{{ route('info.sewa') }}" class="bottom-nav-item {{ $isSewa ? 'active' : '' }}">
            <span class="nav-icon-3d">
                <svg width="22" height="22" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="nav3d-pin-grad" x1="8" y1="3" x2="20" y2="20" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="{{ $isSewa ? '#6EE7B7' : '#2D8A6B' }}"/>
                            <stop offset="100%" stop-color="{{ $isSewa ? '#10B981' : '#134E3C' }}"/>
                        </linearGradient>
                        <linearGradient id="nav3d-map-base" x1="4" y1="18" x2="24" y2="26" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="{{ $isSewa ? '#FFFDF9' : '#94A3B8' }}"/>
                            <stop offset="100%" stop-color="{{ $isSewa ? '#D6CBB8' : '#475569' }}"/>
                        </linearGradient>
                    </defs>
                    <path d="M4.5 21.2L14 17.5L23.5 21.2L14 25L4.5 21.2Z" fill="url(#nav3d-map-base)"/>
                    <path d="M14 3.5C9.9 3.5 6.8 6.6 6.8 10.6C6.8 15.2 12.6 20.1 13.5 20.9C13.8 21.1 14.2 21.1 14.5 20.9C15.4 20.1 21.2 15.2 21.2 10.6C21.2 6.6 18.1 3.5 14 3.5Z" fill="url(#nav3d-pin-grad)"/>
                    <circle cx="14" cy="10.4" r="3" fill="{{ $isSewa ? '#132A24' : '#FFFDF9' }}"/>
                    <path d="M10.2 7.2C11 6.1 12.3 5.4 13.7 5.3" stroke="rgba(255,255,255,0.55)" stroke-width="1.2" stroke-linecap="round"/>
                </svg>
            </span>
            <span>Info Sewa</span>
        </a>

        {{-- 4. PROPOSAL (3D Layered Document + Seal) --}}
        <a href="{{ route('info.proposal') }}" class="bottom-nav-item {{ $isProposal ? 'active' : '' }}">
            <span class="nav-icon-3d">
                <svg width="22" height="22" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="nav3d-doc-front" x1="5" y1="4" x2="22" y2="24" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="{{ $isProposal ? '#FFFDF9' : '#64748B' }}"/>
                            <stop offset="100%" stop-color="{{ $isProposal ? '#DDD3C2' : '#334155' }}"/>
                        </linearGradient>
                        <linearGradient id="nav3d-doc-seal" x1="15" y1="15" x2="24" y2="24" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#F5A36A"/>
                            <stop offset="100%" stop-color="#C25E28"/>
                        </linearGradient>
                    </defs>
                    <rect x="8" y="3.2" width="14.5" height="18.5" rx="3" fill="{{ $isProposal ? 'rgba(255,253,249,0.35)' : '#CBD5E1' }}"/>
                    <rect x="5.5" y="5.5" width="14.5" height="19" rx="3" fill="url(#nav3d-doc-front)"/>
                    <rect x="8.5" y="10" width="8.5" height="2" rx="1" fill="{{ $isProposal ? '#132A24' : '#E2E8F0' }}"/>
                    <rect x="8.5" y="14" width="6.5" height="2" rx="1" fill="{{ $isProposal ? '#132A24' : '#E2E8F0' }}" opacity="0.75"/>
                    <circle cx="19.5" cy="19.8" r="4.5" fill="url(#nav3d-doc-seal)"/>
                    <path d="M17.8 19.8L19.1 21.1L21.5 18.6" stroke="#FFFDF9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span>Proposal</span>
        </a>

        {{-- 5. SARAN (3D Glossy Chat Bubble + Heart) --}}
        <a href="{{ route('saran.index') }}" class="bottom-nav-item {{ $isSaran ? 'active' : '' }}">
            <span class="nav-icon-3d">
                <svg width="22" height="22" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="nav3d-chat-body" x1="4" y1="4" x2="24" y2="23" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="{{ $isSaran ? '#FFFDF9' : '#64748B' }}"/>
                            <stop offset="100%" stop-color="{{ $isSaran ? '#DDD3C2' : '#334155' }}"/>
                        </linearGradient>
                        <linearGradient id="nav3d-heart" x1="10" y1="9" x2="18" y2="18" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#F59E6C"/>
                            <stop offset="100%" stop-color="#C25E28"/>
                        </linearGradient>
                    </defs>
                    <path d="M14 4.2C8.3 4.2 3.8 8.2 3.8 13.2C3.8 15.8 5 18.1 7 19.8L5.8 23.6C5.6 24.2 6.2 24.7 6.8 24.4L11.2 22.1C12.1 22.3 13 22.4 14 22.4C19.7 22.4 24.2 18.3 24.2 13.3C24.2 8.2 19.7 4.2 14 4.2Z" fill="url(#nav3d-chat-body)"/>
                    <path d="M14 17.5C14 17.5 9.8 14.9 9.8 12.2C9.8 10.9 10.8 10 12 10C12.9 10 13.6 10.5 14 11.2C14.4 10.5 15.1 10 16 10C17.2 10 18.2 10.9 18.2 12.2C18.2 14.9 14 17.5 14 17.5Z" fill="url(#nav3d-heart)"/>
                    <path d="M7.6 8.2C9.1 6.8 11.3 6 13.8 6" stroke="rgba(255,255,255,0.55)" stroke-width="1.2" stroke-linecap="round"/>
                </svg>
            </span>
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

    {{-- PakuBot AI Concierge Floating Widget (Landing Page) --}}
    @include('landing.partials.chatbot_widget')
</body>

</html>
