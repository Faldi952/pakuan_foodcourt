@extends('landing.layout')
@section('title', 'Home - Pakuan Food Court')

@section('content')

    {{-- 1. HERO SECTION 3D LEVITATION --}}
    <section class="hero-section position-relative overflow-hidden">
        <div class="hero-grid-bg"></div>
        
        {{-- Subtle 3D Geometric Accents Floating Backdrop --}}
        <div class="geo-accent geo-cube-accent" style="top: 12%; left: 6%;"></div>
        <div class="geo-accent geo-sphere-accent" style="top: 28%; right: 10%;"></div>
        <div class="geo-accent geo-ring-accent" style="bottom: 15%; left: 12%;"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-4 g-lg-5">

                {{-- Text Content --}}
                <div class="col-lg-6 order-lg-1 order-2 text-center text-lg-start">
                    <div class="hero-content">
                        <div class="hero-badge reveal">
                            <span class="badge-dot"></span>
                            <span>#AntigravityKuliner #MinimalistRender</span>
                        </div>

                        <h1 class="hero-title reveal">
                            Sensasi Levitasi Rasa <br>
                            <span class="gradient-text-hero">Pakuan Food Court</span>
                        </h1>

                        <p class="hero-subtitle reveal">
                            Pengalaman kuliner modern berkonsep antigravity dengan sajian terbaik, desain minimalist clean render, dan aksen geometri 3D yang presisi.
                        </p>

                        <div class="hero-actions justify-content-center justify-content-lg-start reveal">
                            <a href="{{ route('daftar.tenant') }}" class="btn-hero-3d">
                                <span>Jelajahi Kuliner Levitasi</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="#levitate-showcase" class="btn-outline-3d">
                                <i class="bi bi-box-seam me-2"></i> Showcase Produk
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Levitating Hero Visual --}}
                <div class="col-lg-6 order-lg-2 order-1">
                    <div class="hero-media-wrapper reveal-3d">
                        <div class="levitate-product-container tilt-card">
                            <div class="media-glow"></div>
                            
                            {{-- Sleek Levitating Product Render against Pure White Background --}}
                            <img src="{{ asset('images/antigravity_hero.png') }}" 
                                 alt="Sleek Levitating Product Render" 
                                 class="levitate-product-img img-fluid">

                            {{-- Floating Soft Ground Shadow --}}
                            <div class="levitate-shadow"></div>

                            {{-- Floating 3D Geometric Badges --}}
                            <div class="floating-3d float-1" title="Pure White Background">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <div class="floating-3d float-2" title="Zero Gravity Physics">
                                <i class="bi bi-feather"></i>
                            </div>
                            <div class="floating-3d float-3" title="Clean 3D Render">
                                <i class="bi bi-stars"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="hero-orb orb-1"></div>
        <div class="hero-orb orb-2"></div>
        <div class="hero-orb orb-3"></div>
    </section>

    {{-- 2. LEVITATING PRODUCT SHOWCASE SECTION --}}
    <section id="levitate-showcase" class="levitate-showcase-section py-5">
        <div class="container py-4">
            <div class="text-center mb-5 reveal">
                <span class="section-badge"><i class="bi bi-layers-half me-1"></i> ANTIGRAVITY SHOWCASE</span>
                <h2 class="section-title-3d">Koleksi Produk Levitasi Minimalis</h2>
                <div class="title-line-3d mx-auto mb-3"></div>
                <p class="text-secondary max-w-600 mx-auto">Render produk sleek berkonsep antigravity dengan aksen geometri 3D dalam latar belakang pure white yang bersih.</p>
            </div>

            <div class="row g-4 justify-content-center">
                {{-- Product Dish Card --}}
                <div class="col-lg-5 col-md-6 reveal-3d">
                    <div class="levitate-card-3d tilt-card">
                        <div class="levitate-card-badge">Zero Gravity Dish</div>
                        <div class="levitate-img-box">
                            <img src="{{ asset('images/antigravity_dish.png') }}" alt="Levitating Gourmet Dish" class="levitate-product-img">
                            <div class="levitate-shadow"></div>
                            <div class="geo-accent geo-cube-accent" style="top: 15px; right: 20px; transform: scale(0.65);"></div>
                        </div>
                        <div class="levitate-card-body p-4 text-center">
                            <h4 class="fw-bold mb-2 text-primary-dark">Artisan Culinary Bowl</h4>
                            <p class="text-secondary small mb-3">Sajian kuliner pilihan dengan cita rasa lezat dan estetika penyajian melayang berkonsep minimalist clean render.</p>
                            <a href="{{ route('daftar.tenant') }}" class="btn-sm-levitate">Jelajahi Menu <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>

                {{-- Product Drink Card --}}
                <div class="col-lg-5 col-md-6 reveal-3d" style="transition-delay: 0.15s;">
                    <div class="levitate-card-3d tilt-card">
                        <div class="levitate-card-badge">Antigravity Brew</div>
                        <div class="levitate-img-box">
                            <img src="{{ asset('images/antigravity_drink.png') }}" alt="Levitating Artisan Drink" class="levitate-product-img" style="animation-delay: 1.5s;">
                            <div class="levitate-shadow" style="animation-delay: 1.5s;"></div>
                            <div class="geo-accent geo-sphere-accent" style="bottom: 25px; left: 20px; transform: scale(0.75);"></div>
                        </div>
                        <div class="levitate-card-body p-4 text-center">
                            <h4 class="fw-bold mb-2 text-primary-dark">Signature Levitating Coffee</h4>
                            <p class="text-secondary small mb-3">Racikan kopi premium dan minuman segar visual modern yang disajikan dengan konsep antigravity minimalist.</p>
                            <a href="{{ route('daftar.tenant') }}" class="btn-sm-levitate">Jelajahi Menu <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PARTNERS LOGO MARQUEE --}}
    @if($mitras->count() > 0)
    <section class="partners-section">
        <div class="container">
            <div class="partners-wrapper reveal">
                <div class="partners-track">
                    @foreach($mitras as $mitra)
                    <div class="partner-item" title="{{ $mitra->nama_brand }}">
                        <img src="{{ asset('storage/' . $mitra->logo_path) }}" alt="{{ $mitra->nama_brand }}">
                    </div>
                    @endforeach
                    @foreach($mitras as $mitra)
                    <div class="partner-item" title="{{ $mitra->nama_brand }}">
                        <img src="{{ asset('storage/' . $mitra->logo_path) }}" alt="{{ $mitra->nama_brand }}">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- 4. ADVERTISING / CTA SECTION 3D --}}
    <section id="advertising" class="cta-section">
        <div class="container">
            <div class="cta-box-3d reveal-3d">
                <div class="cta-particles"></div>
                <div class="row align-items-center text-center text-lg-start">
                    <div class="col-lg-8 mb-4 mb-lg-0">
                        <span class="cta-badge">
                            <i class="bi bi-megaphone-fill me-1"></i> SPACE IKLAN & BRANDING TERSEDIA
                        </span>
                        <h2 class="text-white fw-bold mb-2 fs-3 fs-lg-2">Ingin Brand Anda Dilihat Ribuan Pengunjung?</h2>
                        <p class="text-white-50 mb-0 small-on-mobile">Bergabunglah menjadi mitra brand kami di Pakuan Food Court berkonsep modern & sleek layout.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="https://wa.me/6281398082771?text=Halo%20Admin,%20Saya%20berminat%20pasang%20iklan/buka%20tenant"
                            target="_blank" class="btn-cta-3d">
                            <i class="bi bi-whatsapp"></i> Hubungi Admin
                        </a>
                    </div>
                </div>
                <div class="cta-bg-icon"><i class="bi bi-shop"></i></div>
            </div>
        </div>
    </section>

    {{-- ======================================================= --}}
    {{-- WHATSAPP FLOAT & TV TICKER --}}
    {{-- ======================================================= --}}

    {{-- SOCIAL MEDIA FLOATING --}}
    <div class="social-floats-wrapper">
        {{-- WhatsApp --}}
        <a href="https://wa.me/6281398082771?text=Halo%20Admin%20Pakuan%20Food%20Court" target="_blank"
            class="social-float wa" title="Hubungi WhatsApp">
            <i class="bi bi-whatsapp"></i>
            <span class="social-tooltip">WhatsApp Kami</span>
            <div class="social-pulse wa-pulse"></div>
        </a>

        {{-- Instagram --}}
        <a href="https://www.instagram.com/pakuan_foodcourt?igsh=MWw0MmwwMXRoOTdydQ==" target="_blank"
            class="social-float ig" title="Follow Instagram">
            <i class="bi bi-instagram"></i>
            <span class="social-tooltip">Instagram</span>
        </a>

        {{-- TikTok --}}
        <a href="https://vt.tiktok.com/ZSQtdepSG/" target="_blank"
            class="social-float tt" title="Follow TikTok">
            <i class="bi bi-tiktok"></i>
            <span class="social-tooltip">TikTok</span>
        </a>
    </div>

    <div class="tv-news-bar-3d">
        <div class="news-label-3d">
            <span class="blink-dot"></span> INFO
        </div>

        <div class="news-marquee-wrapper">
            <div class="news-marquee-content">
                <span>
                    Selamat Datang di Pakuan Food Court! &nbsp;&bull;&nbsp;
                    <span class="text-accent fw-bold">:</span> Pusat jajanan dan kuliner dengan berbagai pilihan makanan
                    dan minuman favorit.Tersedia Pakuan Mart serta beragam tenant dan layanan lainnya untuk memenuhi
                    kebutuhan Anda. &nbsp;&bull;&nbsp;
                    <span class="text-accent fw-bold">Jam Operasional:</span> Senin – Sabtu | 07.00 – 18.00 WIB
                    &nbsp;&bull;&nbsp;
                    <span class="text-info fw-bold">SPACE IKLAN:</span> Hubungi 0813-9808-2771 &nbsp;&bull;&nbsp;
                    Parkir Luas & Gratis WiFi
                </span>
            </div>
        </div>

        <div class="news-clock-3d">
            <i class="bi bi-clock"></i> <span id="liveClock">00:00:00</span>
        </div>
    </div>

    {{-- STATUS MEJA TERSAMBUNG --}}
    @if(session('meja_aktif'))
    <div style="position: fixed; bottom: 60px; left: 50%; transform: translateX(-50%); z-index: 9999; background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); padding: 12px 24px; border-radius: 50px; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 10px 40px rgba(0,0,0,0.5); display: flex; align-items: center; gap: 15px; width: max-content; max-width: 90vw;">
        <div style="width: 10px; height: 10px; flex-shrink: 0; background: #00ff94; border-radius: 50%; box-shadow: 0 0 12px #00ff94; animation: wa-pulse-anim 2s infinite;"></div>
        <span style="color: #f8fafc; font-weight: 600; font-size: 0.95rem; letter-spacing: 0.3px;">Meja Nomer {{ session('meja_aktif') }}</span>
        
        <div style="width: 1px; height: 20px; background: rgba(255,255,255,0.2);"></div>

        <form action="{{ route('dummy.order') }}" method="POST" class="mb-0">
            @csrf
            <button type="submit" style="background: linear-gradient(135deg, #6c47ff, #00d8ff); color: white; border: none; padding: 6px 18px; border-radius: 50px; font-weight: 700; font-size: 0.85rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(108,71,255,0.4);" onmouseover="this.style.filter='brightness(1.1)'; this.style.transform='translateY(-1px)'" onmouseout="this.style.filter='brightness(1)'; this.style.transform='translateY(0)'">
                Kirim Pesanan
            </button>
        </form>
    </div>
    
    <!-- Heartbeat Script for Presence Tracking -->
    <script>
        setInterval(function() {
            fetch('{{ route('ping.meja') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).catch(e => console.log('Presence update error'));
        }, 10000); // 10 detik sekali lapor aktif
    </script>
    @endif

@endsection


{{-- --- CSS 3D MODERN & RESPONSIVE --- --}}
<style>
    :root {
        --hero-gradient-1: #7c3aed;
        --hero-gradient-2: #10b981;
    }

    /* ========== LEVITATE SHOWCASE CARDS ========== */
    .levitate-showcase-section {
        background: linear-gradient(180deg, var(--bg-dark) 0%, #f8fafc 100%);
        position: relative;
    }

    .levitate-card-3d {
        background: #ffffff;
        border: 1px solid rgba(124, 58, 237, 0.12);
        border-radius: 28px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 18px 45px rgba(124, 58, 237, 0.08);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .levitate-card-3d:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 25px 60px rgba(124, 58, 237, 0.16), 0 0 35px rgba(16, 185, 129, 0.14);
        border-color: rgba(124, 58, 237, 0.3);
    }

    .levitate-card-badge {
        position: absolute;
        top: 18px;
        left: 18px;
        background: rgba(124, 58, 237, 0.08);
        border: 1px solid rgba(124, 58, 237, 0.2);
        color: var(--primary-dark);
        font-weight: 700;
        font-size: 0.75rem;
        padding: 5px 14px;
        border-radius: 50px;
        z-index: 5;
        backdrop-filter: blur(10px);
    }

    .levitate-img-box {
        background: radial-gradient(circle at 50% 40%, #ffffff 35%, #f5f3ff 100%);
        padding: 40px 20px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 280px;
        position: relative;
        border-bottom: 1px solid rgba(124, 58, 237, 0.06);
    }

    .btn-sm-levitate {
        display: inline-flex;
        align-items: center;
        background: linear-gradient(135deg, var(--primary) 0%, var(--accent-green) 100%);
        color: white;
        padding: 9px 22px;
        border-radius: 14px;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(124, 58, 237, 0.22);
    }

    .btn-sm-levitate:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(124, 58, 237, 0.38);
    }

    /* ========== HERO 3D ========== */
    .hero-section {
        padding: 60px 0 100px;
        position: relative;
        background: radial-gradient(ellipse at 30% 40%, rgba(79, 70, 229, 0.05) 0%, transparent 60%),
            radial-gradient(ellipse at 80% 80%, rgba(6, 182, 212, 0.05) 0%, transparent 60%),
            var(--bg-dark);
        overflow: hidden;
        min-height: 80vh;
        display: flex;
        align-items: center;
    }

    .hero-grid-bg {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
        background-size: 60px 60px;
        mask-image: radial-gradient(ellipse at center, black 30%, transparent 70%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 30%, transparent 70%);
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.2);
        padding: 8px 18px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--primary-light);
        margin-bottom: 24px;
        backdrop-filter: blur(10px);
    }

    .badge-dot {
        width: 8px;
        height: 8px;
        background: var(--accent);
        border-radius: 50%;
        animation: glow-pulse 2s infinite;
    }

    .hero-title {
        font-size: clamp(2.2rem, 5vw, 4rem);
        font-weight: 900;
        line-height: 1.1;
        color: var(--text-primary);
        margin-bottom: 20px;
        letter-spacing: -0.03em;
    }

    .gradient-text-hero {
        background: linear-gradient(135deg, var(--hero-gradient-1), var(--hero-gradient-2), var(--accent));
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: gradientShift 4s ease infinite;
    }

    .hero-subtitle {
        font-size: 1.1rem;
        color: var(--text-secondary);
        max-width: 520px;
        margin-bottom: 32px;
        line-height: 1.7;
    }

    .hero-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    .btn-hero-3d {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        padding: 14px 28px;
        border-radius: 14px;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 30px rgba(var(--primary-rgb), 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.2);
        font-size: 0.95rem;
        position: relative;
        overflow: hidden;
    }

    .btn-hero-3d::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.6s ease;
    }

    .btn-hero-3d:hover::before {
        left: 100%;
    }

    .btn-hero-3d:hover {
        transform: translateY(-4px) scale(1.03);
        box-shadow: 0 16px 40px rgba(var(--primary-rgb), 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.3);
        color: white;
    }

    .btn-outline-3d {
        padding: 14px 28px;
        border: 1px solid var(--border-light);
        background: rgba(255, 255, 255, 0.03);
        color: var(--text-primary);
        border-radius: 14px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.4s ease;
        font-size: 0.95rem;
        backdrop-filter: blur(10px);
    }

    .btn-outline-3d:hover {
        background: rgba(var(--primary-rgb), 0.1);
        border-color: rgba(var(--primary-rgb), 0.3);
        color: var(--primary-light);
        transform: translateY(-3px);
    }

    /* Media Card 3D */
    .hero-media-wrapper {
        position: relative;
        z-index: 2;
        perspective: 1000px;
    }

    .media-card-3d {
        background: rgba(30, 41, 59, 0.6);
        padding: 8px;
        border-radius: 24px;
        border: 1px solid var(--border-light);
        position: relative;
        overflow: hidden;
        transform-style: preserve-3d;
    }

    .media-glow {
        position: absolute;
        inset: -2px;
        background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.3) 0%, transparent 50%, rgba(var(--accent-rgb), 0.2) 100%);
        border-radius: 24px;
        z-index: -1;
        filter: blur(15px);
    }

    .video-container {
        position: relative;
        border-radius: 18px;
        overflow: hidden;
        aspect-ratio: 16/10;
        background: #000;
    }

    .video-container video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .media-control-3d {
        position: absolute;
        bottom: 15px;
        right: 15px;
        padding: 8px 16px;
        border-radius: 50px;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: white;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        transition: all 0.3s ease;
        z-index: 5;
        cursor: pointer;
    }

    .media-control-3d.active {
        background: var(--primary);
        box-shadow: var(--glow-primary);
    }

    /* 3D Floating Icons */
    .floating-3d {
        position: absolute;
        width: 55px;
        height: 55px;
        background: rgba(30, 41, 59, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        display: grid;
        place-items: center;
        font-size: 1.3rem;
        box-shadow: var(--shadow-card);
        z-index: 3;
        animation: float3D 6s ease-in-out infinite;
        transform-style: preserve-3d;
    }

    .float-1 {
        top: -15px;
        right: 15px;
        color: var(--accent);
        animation-delay: 0s;
    }

    .float-2 {
        bottom: 30px;
        left: -20px;
        color: var(--primary-light);
        animation-delay: 1.5s;
    }

    .float-3 {
        top: 40%;
        left: -15px;
        color: #a78bfa;
        animation-delay: 3s;
    }

    /* Hero Orbs */
    .hero-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(100px);
        pointer-events: none;
    }

    .orb-1 {
        width: 400px;
        height: 400px;
        background: rgba(var(--primary-rgb), 0.12);
        top: -100px;
        right: -50px;
    }

    .orb-2 {
        width: 300px;
        height: 300px;
        background: rgba(var(--accent-rgb), 0.08);
        bottom: -50px;
        left: -50px;
    }

    .orb-3 {
        width: 200px;
        height: 200px;
        background: rgba(168, 85, 247, 0.1);
        top: 50%;
        left: 30%;
    }

    /* ========== FEATURES 3D ========== */
    .features-section {
        padding: 80px 0;
        background: radial-gradient(ellipse at 50% 0%, rgba(var(--primary-rgb), 0.05) 0%, transparent 50%),
            var(--bg-dark-2);
        position: relative;
    }

    .section-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(var(--primary-rgb), 0.1);
        border: 1px solid rgba(var(--primary-rgb), 0.2);
        color: var(--primary-light);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 16px;
    }

    .section-title-3d {
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 12px;
        letter-spacing: -0.02em;
    }

    .title-line-3d {
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--accent));
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(var(--primary-rgb), 0.4);
    }

    .feature-card-3d {
        padding: 35px 30px;
        border-radius: 24px;
        background: linear-gradient(145deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.8) 100%);
        border: 1px solid var(--border);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        height: 100%;
        transform-style: preserve-3d;
        backdrop-filter: blur(10px);
    }

    .feature-card-3d::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(var(--primary-rgb), 0.4), transparent);
    }

    .feature-card-3d:hover {
        border-color: rgba(var(--primary-rgb), 0.3);
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4), 0 0 40px rgba(var(--primary-rgb), 0.1);
    }

    .feature-glow {
        position: absolute;
        bottom: -50px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(var(--primary-rgb), 0.1);
        border-radius: 50%;
        filter: blur(40px);
        pointer-events: none;
    }

    .feature-glow.glow-green {
        background: rgba(16, 185, 129, 0.1);
    }

    .feature-glow.glow-amber {
        background: rgba(245, 158, 11, 0.1);
    }

    .feature-icon-3d {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: grid;
        place-items: center;
        font-size: 1.5rem;
        margin-bottom: 24px;
        position: relative;
    }

    .icon-indigo {
        background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.2) 0%, rgba(var(--primary-rgb), 0.05) 100%);
        color: var(--primary-light);
        box-shadow: 0 0 20px rgba(var(--primary-rgb), 0.15);
    }

    .icon-emerald {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(16, 185, 129, 0.05) 100%);
        color: #34d399;
        box-shadow: 0 0 20px rgba(16, 185, 129, 0.15);
    }

    .icon-amber {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(245, 158, 11, 0.05) 100%);
        color: #fbbf24;
        box-shadow: 0 0 20px rgba(245, 158, 11, 0.15);
    }

    .feature-title {
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: var(--text-primary);
    }

    .feature-text {
        font-size: 0.95rem;
        color: var(--text-secondary);
        margin-bottom: 0;
        line-height: 1.7;
    }

    .location-link-3d {
        display: inline-flex;
        align-items: center;
        font-weight: 600;
        color: #fbbf24;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .location-link-3d:hover {
        color: var(--accent);
        transform: translateX(5px);
    }

    /* ========== CTA 3D ========== */
    .cta-section {
        padding: 0 0 100px;
    }

    .cta-box-3d {
        background: linear-gradient(135deg, var(--primary-dark) 0%, #312e81 50%, var(--primary) 100%);
        background-size: 200% auto;
        animation: gradientShift 6s ease infinite;
        border-radius: 28px;
        padding: 50px 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(var(--primary-rgb), 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .cta-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        color: white;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
        margin-bottom: 16px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-cta-3d {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: white;
        color: var(--primary-dark);
        padding: 14px 28px;
        border-radius: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.4s ease;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
    }

    .btn-cta-3d:hover {
        transform: translateY(-4px) scale(1.03);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.3);
        color: var(--primary-dark);
    }

    .btn-cta-3d i {
        color: #25d366;
        font-size: 1.1rem;
    }

    .cta-bg-icon {
        position: absolute;
        bottom: -30px;
        right: -30px;
        font-size: 12rem;
        color: rgba(255, 255, 255, 0.05);
        transform: rotate(-15deg);
        pointer-events: none;
    }

    .cta-particles {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 20% 30%, rgba(255, 255, 255, 0.05) 1px, transparent 1px),
            radial-gradient(circle at 80% 70%, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        background-size: 40px 40px;
    }

    /* ========== WHATSAPP 3D ========== */
    .whatsapp-float-3d {
        position: fixed;
        bottom: 70px;
        right: 20px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #25d366 0%, #128C7E 100%);
        color: white;
        border-radius: 18px;
        text-align: center;
        font-size: 28px;
        box-shadow: 0 8px 30px rgba(37, 211, 102, 0.4);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        transform: rotate(-5deg);
    }

    .social-floats-wrapper {
        position: fixed;
        bottom: 70px;
        right: 30px;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        gap: 15px;
        align-items: flex-end;
    }

    .social-float {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        font-size: 24px;
        position: relative;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .social-float.wa { background: linear-gradient(135deg, #25d366 0%, #128c7e 100%); }
    .social-float.ig { background: linear-gradient(135deg, #833ab4 0%, #fd1d1d 50%, #fcb045 100%); }
    .social-float.tt { background: linear-gradient(135deg, #000000 0%, #333333 100%); border: 1px solid rgba(255,255,255,0.1); }

    .social-float:hover {
        transform: translateY(-5px) scale(1.1) rotate(5deg);
        color: white;
    }

    .social-float.wa:hover { box-shadow: 0 12px 30px rgba(37, 211, 102, 0.4); }
    .social-float.ig:hover { box-shadow: 0 12px 30px rgba(253, 29, 29, 0.4); }
    .social-float.tt:hover { box-shadow: 0 12px 30px rgba(0, 0, 0, 0.6); }

    .wa-pulse {
        position: absolute;
        inset: -4px;
        border: 2px solid rgba(37, 211, 102, 0.4);
        border-radius: 22px;
        animation: wa-pulse-anim 2s infinite;
    }

    @keyframes wa-pulse-anim {
        0% { transform: scale(1); opacity: 1; }
        100% { transform: scale(1.3); opacity: 0; }
    }

    .social-tooltip {
        position: absolute;
        right: 75px;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(10px);
        color: white;
        padding: 6px 15px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.1);
        pointer-events: none;
    }

    .social-float:hover .social-tooltip {
        opacity: 1;
        visibility: visible;
        right: 80px;
    }

    @media (max-width: 768px) {
        .social-floats-wrapper {
            right: 20px;
            bottom: 60px;
            gap: 12px;
        }
        .social-float {
            width: 48px;
            height: 48px;
            font-size: 20px;
            border-radius: 14px;
        }
    }

    /* ========== TV TICKER 3D ========== */
    .tv-news-bar-3d {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 42px;
        background: rgba(10, 14, 26, 0.95);
        backdrop-filter: blur(20px);
        display: flex;
        align-items: center;
        z-index: 999;
        color: white;
        border-top: 1px solid var(--border);
    }

    .news-label-3d {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 18px;
        font-weight: 700;
        font-size: 12px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        flex-shrink: 0;
        position: relative;
        padding-right: 28px;
        clip-path: polygon(0 0, 100% 0, 90% 100%, 0% 100%);
        z-index: 2;
        gap: 8px;
    }

    .blink-dot {
        width: 6px;
        height: 6px;
        background: white;
        border-radius: 50%;
        animation: blink 1.5s infinite;
    }

    .text-accent {
        color: var(--accent) !important;
    }

    .news-marquee-wrapper {
        flex-grow: 1;
        overflow: hidden;
        white-space: nowrap;
        mask-image: linear-gradient(to right, transparent, black 10px, black 95%, transparent);
    }

    .news-marquee-content {
        display: inline-block;
        padding-left: 100%;
        animation: marquee 28s linear infinite;
        font-size: 13px;
        font-weight: 500;
        line-height: 42px;
        color: var(--text-secondary);
    }

    .news-clock-3d {
        background: rgba(5, 8, 16, 0.8);
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 20px;
        font-weight: 700;
        font-family: 'Courier New', monospace;
        color: var(--primary-light);
        flex-shrink: 0;
        font-size: 14px;
        border-left: 1px solid var(--border);
        z-index: 2;
        gap: 8px;
    }

    @keyframes marquee {
        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(-100%, 0);
        }
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.3;
        }
    }

    /* ========== MOBILE OVERRIDES ========== */
    /* ========== MOBILE & TABLET RESPONSIVE OVERRIDES ========== */
    @media (max-width: 991.98px) {
        .hero-section {
            padding: 40px 0 60px;
            min-height: auto;
        }
        .hero-title {
            font-size: clamp(1.8rem, 5vw, 2.8rem);
        }
        .hero-subtitle {
            font-size: 1rem;
            max-width: 100%;
        }
        .levitate-product-container {
            margin-bottom: 20px;
        }
    }

    @media (max-width: 768px) {
        .floating-3d {
            display: none;
        }

        .btn-hero-3d,
        .btn-outline-3d {
            width: 100%;
            justify-content: center;
            margin-bottom: 8px;
        }

        .hero-actions {
            display: flex;
            flex-direction: column;
            width: 100%;
            gap: 10px;
        }

        .feature-card-3d {
            padding: 24px 20px;
            text-align: center;
        }

        .feature-icon-3d {
            margin: 0 auto 20px;
        }

        .cta-box-3d {
            padding: 28px 20px;
            text-align: center;
        }

        .cta-bg-icon {
            font-size: 7rem;
            opacity: 0.03;
        }

        .small-on-mobile {
            font-size: 0.875rem;
        }

        .social-floats-wrapper {
            right: 14px;
            bottom: 50px;
            gap: 10px;
        }

        .social-float {
            width: 44px;
            height: 44px;
            font-size: 18px;
            border-radius: 12px;
        }

        .tv-news-bar-3d {
            height: 36px;
        }

        .news-label-3d {
            padding: 0 10px;
            font-size: 10px;
            padding-right: 18px;
        }

        .news-marquee-content {
            font-size: 11.5px;
            line-height: 36px;
        }

        .news-clock-3d {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .hero-badge {
            font-size: 0.8rem;
            padding: 6px 14px;
        }
        .levitate-card-3d {
            border-radius: 18px;
        }
        .levitate-product-img {
            max-height: 220px;
            object-fit: contain;
        }
        .levitate-shadow {
            width: 80%;
            height: 14px;
            margin-top: 10px;
        }
    }

    /* ========== PARTNERS MARQUEE ========== */
    .partners-section {
        padding: 40px 0;
        background: rgba(var(--accent-rgb), 0.02);
        border-bottom: 1px solid var(--border-light);
        overflow: hidden;
    }

    .partners-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
        mask-image: linear-gradient(to right, transparent, black 15%, black 85%, transparent);
        -webkit-mask-image: linear-gradient(to right, transparent, black 15%, black 85%, transparent);
    }

    .partners-track {
        display: flex;
        align-items: center;
        gap: 60px;
        width: max-content;
        animation: scrollMarquee 40s linear infinite;
    }

    .partner-item {
        height: 40px;
        opacity: 0.6;
        transition: all 0.4s ease;
        filter: grayscale(1);
        display: flex;
        align-items: center;
    }

    [data-theme="dark"] .partner-item, [data-theme="dim"] .partner-item {
        filter: grayscale(1) brightness(2);
    }

    .partner-item:hover {
        opacity: 1;
        filter: grayscale(0) brightness(1) !important;
        transform: scale(1.1);
    }

    .partner-item img {
        height: 100%;
        width: auto;
        object-fit: contain;
    }

    @keyframes scrollMarquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-50% - 30px)); }
    }
</style>

{{-- --- JAVASCRIPT --- --}}
<script>
    function toggleSound() {
        const video = document.getElementById("promoVideo");
        const icon = document.getElementById("soundIcon");
        const text = document.getElementById("soundText");
        const btn = document.getElementById("btnSound");

        if (video.muted) {
            video.muted = false;
            icon.classList.replace('bi-volume-mute-fill', 'bi-volume-up-fill');
            text.innerText = "Mute";
            btn.classList.add('active');
        } else {
            video.muted = true;
            icon.classList.replace('bi-volume-up-fill', 'bi-volume-mute-fill');
            text.innerText = "Suara";
            btn.classList.remove('active');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById("promoVideo");
        video.play().catch(() => console.log("Autoplay waiting"));

        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }).replace(/\./g, ':');
            const clockEl = document.getElementById('liveClock');
            if (clockEl) clockEl.innerText = timeString;
        }
        setInterval(updateClock, 1000);
        updateClock();
    });
</script>
