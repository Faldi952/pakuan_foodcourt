@extends('landing.layout')
@section('title', 'Pakuan Food Court — Eksplorasi Kuliner & Denah 3D Interaktif di Bogor')

@section('content')
@php
    $stats = $homeStats ?? [
        'active_tenants' => isset($featuredTenants) ? $featuredTenants->count() : 0,
        'open_tenants' => 0,
        'available_slots' => 0,
        'total_menus' => 0,
        'min_price' => null,
        'is_open_now' => false,
    ];
    $floorData = $floorPlanData ?? [
        'name' => 'Denah Utama Pakuan Food Court',
        'grid_width' => 24,
        'grid_height' => 16,
        'tiles' => [],
    ];
    $boothsJson = $boothDetails ?? [];
@endphp

    {{-- =====================================================================
         1. INTERACTIVE 3D DIORAMA HERO
         ===================================================================== --}}
    <section id="foodcourt-3d-hero" class="fc3d-hero">
        <div class="container">

            {{-- Editorial Top Bar: Single H1, Honest Status, Mode Switch --}}
            <div class="fc3d-header">
                <div class="fc3d-header-copy">
                    <div class="fc3d-meta-line">
                        <span class="fc3d-status-text {{ !empty($stats['is_open_now']) ? 'is-open' : 'is-closed' }}">
                            {{ !empty($stats['is_open_now']) ? 'Sedang Buka' : 'Tutup Sementara' }}
                        </span>
                        <span class="fc3d-meta-sep">/</span>
                        <span>Kawasan Kampus Pakuan, Bogor</span>
                        <span class="fc3d-meta-sep d-none d-sm-inline">/</span>
                        <span class="d-none d-sm-inline">Senin–Sabtu, 07.00–18.00 WIB</span>
                    </div>
                    <h1 class="fc3d-title">
                        Jelajahi Pakuan Food Court dalam&nbsp;3D.
                    </h1>
                    <p class="fc3d-subtitle">
                        Ketuk stan pada maket di bawah untuk melihat menu, harga, posisi area duduk, atau cek slot kosong untuk membuka usaha.
                    </p>
                </div>

                {{-- Mode Switcher: Cari Makan vs Sewa Stan --}}
                <div class="fc3d-header-controls">
                    <div class="fc3d-mode-switch" role="tablist" aria-label="Mode Eksplorasi 3D">
                        <button type="button" class="fc3d-mode-btn active" id="btnModeMakan"
                            role="tab" aria-selected="true" onclick="setHome3DMode('makan')">
                            <i class="bi bi-cup-hot"></i>
                            <span>Cari Makan</span>
                        </button>
                        <button type="button" class="fc3d-mode-btn" id="btnModeSewa"
                            role="tab" aria-selected="false" onclick="setHome3DMode('sewa')">
                            <i class="bi bi-shop"></i>
                            <span>Sewa Stan</span>
                        </button>
                    </div>
                    <a href="{{ route('daftar.tenant') }}" class="fc3d-text-link">
                        Lihat daftar menu lengkap <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Main 3D Workbench: Architectural Diorama Canvas + Live Inspector --}}
            <div class="fc3d-stage-grid" id="fc3dStageWrapper">

                {{-- LEFT: 3D Diorama Viewport --}}
                <div class="fc3d-viewport" id="fc3dViewport">
                    <canvas id="homeFoodCourt3DCanvas" aria-label="Maket 3D Interaktif Pakuan Food Court"></canvas>

                    {{-- Subtle Loading Veil (removed once WebGL initializes) --}}
                    <div class="fc3d-loader" id="fc3dLoader">
                        <div class="fc3d-loader-ring"></div>
                        <span>Menyiapkan maket 3D…</span>
                    </div>

                    {{-- Top-Left Quiet Context Legend --}}
                    <div class="fc3d-canvas-legend" id="fc3dCanvasLegend">
                        <span class="legend-chip"><i class="swatch swatch-food"></i> Stan Kuliner</span>
                        <span class="legend-chip"><i class="swatch swatch-open"></i> Slot Kosong</span>
                        <span class="legend-chip d-none d-sm-inline-flex"><i class="swatch swatch-smoke"></i> Smoking</span>
                        <span class="legend-chip d-none d-sm-inline-flex"><i class="swatch swatch-nonsmoke"></i> Non-Smoking</span>
                    </div>

                    {{-- Mobile Scroll Guard Overlay (tap to interact so vertical scroll stays smooth) --}}
                    <button type="button" class="fc3d-touch-guard" id="fc3dTouchGuard" onclick="enableMobile3DInteract()">
                        <i class="bi bi-hand-index-thumb"></i>
                        <span>Ketuk untuk putar &amp; pilih stan 3D</span>
                    </button>

                    {{-- Bottom Minimal Camera Controls --}}
                    <div class="fc3d-controls-bar">
                        <div class="fc3d-ctrl-group">
                            <button type="button" class="fc3d-ctrl-btn active" id="homeCamIso"
                                onclick="setHomeCamera('iso', this)" title="Sudut Isometrik">Isometrik</button>
                            <button type="button" class="fc3d-ctrl-btn" id="homeCamTop"
                                onclick="setHomeCamera('top', this)" title="Tampak Atas">Atas</button>
                            <button type="button" class="fc3d-ctrl-btn" id="homeCamFront"
                                onclick="setHomeCamera('front', this)" title="Tampak Pintu Masuk">Pintu Masuk</button>
                        </div>
                        <div class="fc3d-ctrl-group">
                            <button type="button" class="fc3d-ctrl-btn icon-only" onclick="zoomHome3D(-1)" title="Perbesar">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                            <button type="button" class="fc3d-ctrl-btn icon-only" onclick="zoomHome3D(1)" title="Perkecil">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                            <button type="button" class="fc3d-ctrl-btn icon-only" onclick="resetHome3D()" title="Reset Kamera">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </button>
                            <button type="button" class="fc3d-ctrl-btn icon-only d-none d-md-inline-flex" id="btnHomeFullscreen"
                                onclick="toggleHome3DFullscreen()" title="Layar Penuh">
                                <i class="bi bi-arrows-fullscreen" id="iconHomeFullscreen"></i>
                            </button>
                            <button type="button" class="fc3d-ctrl-btn fc3d-done-touch d-none" id="btnExitTouch3D"
                                onclick="disableMobile3DInteract()">
                                Selesai
                            </button>
                        </div>
                    </div>
                </div>

                {{-- RIGHT: Clean Architectural Inspector Drawer --}}
                <aside class="fc3d-inspector" id="fc3dInspector" aria-live="polite">
                    {{-- Default Overview View --}}
                    <div id="inspectorOverview" class="fc3d-inspector-inner">
                        <div class="inspector-eyebrow" id="inspectorModeLabel">Ringkasan Maket</div>
                        <h2 class="inspector-heading" id="inspectorModeHeading">Pilih stan langsung di maket 3D</h2>
                        <p class="inspector-copy" id="inspectorModeCopy">
                            Geser untuk memutar sudut pandang, lalu klik booth mana saja untuk melihat menu andalan dan lokasinya.
                        </p>

                        {{-- Real Live Counters (only grounded DB figures) --}}
                        <div class="inspector-metrics">
                            <div class="metric-cell">
                                <span class="metric-value">{{ $stats['active_tenants'] }}</span>
                                <span class="metric-label">Stan Aktif</span>
                            </div>
                            <div class="metric-cell">
                                <span class="metric-value">{{ $stats['available_slots'] }}</span>
                                <span class="metric-label">Slot Kosong</span>
                            </div>
                            <div class="metric-cell">
                                <span class="metric-value">
                                    @if (!empty($stats['min_price']))
                                        {{ number_format($stats['min_price'] / 1000, 0) }}rb
                                    @else
                                        {{ $stats['total_menus'] }}
                                    @endif
                                </span>
                                <span class="metric-label">
                                    {{ !empty($stats['min_price']) ? 'Menu Mulai' : 'Total Menu' }}
                                </span>
                            </div>
                        </div>

                        {{-- Quick Jump List (dynamically populated by mode from real floor plan + DB) --}}
                        <div class="inspector-list-header">
                            <span id="quickListTitle">Loncat ke stan</span>
                            <span class="inspector-list-hint">Klik untuk fokus kamera</span>
                        </div>
                        <div class="inspector-quick-list" id="inspectorQuickList">
                            {{-- Populated by JS from live floorPlanData + boothDetails --}}
                        </div>

                        <div class="inspector-footer-actions">
                            <a href="{{ route('info.sewa') }}#denah-3d-section" class="fc3d-btn-outline w-100">
                                <i class="bi bi-arrows-angle-expand me-2"></i> Buka Denah 3D Penuh
                            </a>
                        </div>
                    </div>

                    {{-- Selected Booth Detail View (populated on click) --}}
                    <div id="inspectorDetail" class="fc3d-inspector-inner d-none">
                        <div class="inspector-detail-top">
                            <button type="button" class="inspector-back-btn" onclick="clearSelectedBooth()">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </button>
                            <span class="inspector-code-tag" id="detailBoothCode">TK 01</span>
                        </div>

                        <div id="detailContentBody" class="inspector-detail-body">
                            {{-- Rendered cleanly via JS --}}
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    {{-- =====================================================================
         2. STAN & KULINER PILIHAN (REAL FOOD & TENANTS — SYNCED WITH 3D)
         ===================================================================== --}}
    @if (isset($featuredTenants) && $featuredTenants->count() > 0)
        <section id="stan-pilihan" class="fc-section fc-tenants-section">
            <div class="container">
                <div class="fc-section-head">
                    <div>
                        <p class="fc-kicker">Kuliner Hari Ini</p>
                        <h2 class="fc-heading">Stan &amp; Menu di Pakuan Food Court</h2>
                    </div>
                    <a href="{{ route('daftar.tenant') }}" class="fc-head-link">
                        Semua stan &amp; menu <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="row g-4">
                    @foreach ($featuredTenants as $tenant)
                        @php
                            $kodeNorm = strtoupper(preg_replace('/\s+/', ' ', trim($tenant->kode_tenant ?? '')));
                            $isTenantOpen = (bool) $tenant->is_open;
                            $previewMenus = $tenant->menus->take(3);
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <article class="fc-tenant-card h-100">
                                <div class="fc-tenant-media">
                                    @if (!empty($tenant->foto_tenant_path))
                                        <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}"
                                            alt="{{ $tenant->nama_tenant }}" loading="lazy">
                                    @else
                                        <div class="fc-tenant-placeholder">
                                            <i class="bi bi-shop-window"></i>
                                        </div>
                                    @endif

                                    <div class="fc-tenant-media-top">
                                        @if ($kodeNorm !== '')
                                            <span class="fc-booth-tag">{{ $kodeNorm }}</span>
                                        @endif
                                        <span class="fc-open-tag {{ $isTenantOpen ? 'open' : 'closed' }}">
                                            {{ $isTenantOpen ? 'Buka' : 'Tutup' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="fc-tenant-body">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                        <div>
                                            <h3 class="fc-tenant-name">{{ $tenant->nama_tenant }}</h3>
                                            <p class="fc-tenant-meta mb-0">
                                                {{ $tenant->menus->count() }} menu terdaftar
                                            </p>
                                        </div>
                                        @if ($kodeNorm !== '')
                                            <button type="button" class="fc-locate-3d-btn"
                                                onclick="locateBoothFromCard('{{ addslashes($kodeNorm) }}')"
                                                title="Lihat posisi stan di maket 3D">
                                                <i class="bi bi-box"></i> 3D
                                            </button>
                                        @endif
                                    </div>

                                    @if ($previewMenus->count() > 0)
                                        <ul class="fc-menu-preview-list">
                                            @foreach ($previewMenus as $menu)
                                                <li>
                                                    <span class="fc-menu-item-name">{{ $menu->nama_menu }}</span>
                                                    @if (is_numeric($menu->harga_menu) && $menu->harga_menu > 0)
                                                        <span class="fc-menu-item-price">
                                                            Rp{{ number_format($menu->harga_menu, 0, ',', '.') }}
                                                        </span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    <div class="fc-tenant-actions mt-auto pt-3">
                                        <a href="{{ route('tenant.show', $tenant->id) }}" class="fc-btn-card">
                                            Lihat Menu <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         3. SUASANA ASLI & INFORMASI KUNJUNGAN (REAL VIDEO + HONEST INFO)
         ===================================================================== --}}
    <section class="fc-section fc-atmosphere-section">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-7">
                    <div class="fc-video-frame">
                        <div class="fc-video-ratio">
                            <video id="promoVideo" autoplay loop muted playsinline class="fc-video-el"
                                poster="{{ asset('images/FC 1.jpg') }}">
                                <source src="{{ asset('images/fcourt.mp4') }}" type="video/mp4">
                                Browser Anda tidak mendukung pemutaran video.
                            </video>
                            <button type="button" class="fc-sound-btn" onclick="toggleSound()" id="btnSound"
                                title="Aktifkan atau matikan suara video">
                                <i class="bi bi-volume-mute-fill" id="soundIcon"></i>
                                <span id="soundText">Suara</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <p class="fc-kicker">Suasana &amp; Lokasi</p>
                    <h2 class="fc-heading mb-3">Tempat makan &amp; kumpul harian di kawasan Kampus Pakuan.</h2>
                    <p class="fc-body-copy mb-4">
                        Dari sarapan sebelum kuliah, makan siang bareng teman, sampai cari kopi sore—area duduk tersedia terpisah untuk ruang bebas asap rokok dan area smoking.
                    </p>

                    <dl class="fc-info-list">
                        <div class="fc-info-row">
                            <dt>Food Court</dt>
                            <dd>Senin – Sabtu, 07.00 – 18.00 WIB (Tanggal merah libur)</dd>
                        </div>
                        <div class="fc-info-row">
                            <dt>Kantor Pengelola</dt>
                            <dd>Senin – Jumat, 08.00 – 17.00 WIB</dd>
                        </div>
                        <div class="fc-info-row">
                            <dt>Pembayaran &amp; Area</dt>
                            <dd>QRIS &amp; Tunai · Free Wi-Fi · Area Smoking &amp; Non-Smoking</dd>
                        </div>
                        <div class="fc-info-row">
                            <dt>Lokasi</dt>
                            <dd>Kawasan Universitas Pakuan, Bogor, Jawa Barat</dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Galeri Foto Asli (if available) --}}
            @if (isset($galleries) && $galleries->count() > 0)
                <div class="fc-gallery-wrap mt-5 pt-4">
                    <div class="fc-section-head mb-4">
                        <div>
                            <p class="fc-kicker">Dokumentasi</p>
                            <h2 class="fc-heading-sm">Potret Suasana Food Court</h2>
                        </div>
                        <div class="fc-gallery-nav-group">
                            <button type="button" class="fc-circle-nav" onclick="slidePrev()" aria-label="Sebelumnya">
                                <i class="bi bi-arrow-left"></i>
                            </button>
                            <button type="button" class="fc-circle-nav" onclick="slideNext()" aria-label="Selanjutnya">
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="fc-gallery-track" id="galleryTrack">
                        @foreach ($galleries as $gallery)
                            <div class="fc-gallery-item">
                                <button type="button" class="fc-gallery-card" data-bs-toggle="modal"
                                    data-bs-target="#galleryViewModal{{ $gallery->id }}">
                                    <div class="fc-gallery-img-wrap">
                                        <img src="{{ asset('storage/' . $gallery->image_path) }}"
                                            alt="{{ $gallery->title ?: 'Suasana Pakuan Food Court' }}" loading="lazy">
                                    </div>
                                    @if ($gallery->title || $gallery->description)
                                        <div class="fc-gallery-caption">
                                            @if ($gallery->title)
                                                <div class="fc-gallery-title">{{ $gallery->title }}</div>
                                            @endif
                                            @if ($gallery->description)
                                                <div class="fc-gallery-desc">{{ $gallery->description }}</div>
                                            @endif
                                        </div>
                                    @endif
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Gallery Lightbox Modals --}}
                @foreach ($galleries as $gallery)
                    <div class="modal fade" id="galleryViewModal{{ $gallery->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                                <div class="modal-header border-0 pb-0 position-absolute end-0 top-0 z-3">
                                    <button type="button" class="btn-close bg-white p-2 rounded-circle shadow-sm"
                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div class="bg-dark d-flex align-items-center justify-content-center" style="min-height: 280px;">
                                        <img src="{{ asset('storage/' . $gallery->image_path) }}"
                                            alt="{{ $gallery->title }}" class="img-fluid"
                                            style="max-height: 72vh; object-fit: contain;">
                                    </div>
                                    @if ($gallery->title || $gallery->description)
                                        <div class="p-4 bg-white">
                                            @if ($gallery->title)
                                                <h4 class="fw-bold text-dark mb-1">{{ $gallery->title }}</h4>
                                            @endif
                                            @if ($gallery->description)
                                                <p class="text-secondary mb-0">{{ $gallery->description }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </section>

    {{-- =====================================================================
         4. MITRA BRAND (UNDERSTATED MARQUEE)
         ===================================================================== --}}
    @if (isset($mitras) && $mitras->count() > 0)
        <section class="fc-partners-band">
            <div class="container">
                <p class="fc-partners-label">Mitra Brand &amp; Tenant Pendukung</p>
                <div class="fc-partners-mask">
                    <div class="fc-partners-track">
                        @foreach ($mitras as $mitra)
                            <div class="fc-partner-logo" title="{{ $mitra->nama_brand }}">
                                <img src="{{ asset('storage/' . $mitra->logo_path) }}" alt="{{ $mitra->nama_brand }}" loading="lazy">
                            </div>
                        @endforeach
                        @foreach ($mitras as $mitra)
                            <div class="fc-partner-logo" title="{{ $mitra->nama_brand }}" aria-hidden="true">
                                <img src="{{ asset('storage/' . $mitra->logo_path) }}" alt="" loading="lazy">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- =====================================================================
         5. KEMITRAAN STAN & KERJASAMA BRAND (UNIFIED, DIRECT, NO FLUFF)
         ===================================================================== --}}
    <section id="form-proposal" class="fc-section fc-partner-cta-section">
        <div class="container">

            {{-- Session Alerts --}}
            @if (session('success'))
                <div class="fc-alert fc-alert-success mb-4">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>
                        <strong>Pengajuan Proposal Berhasil</strong>
                        <p class="mb-0">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="fc-alert fc-alert-danger mb-4">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Periksa kembali data pengajuan Anda:</strong>
                        <ul class="mb-0 ps-3 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="fc-dark-band">
                <div class="row g-4 g-lg-5 align-items-stretch">
                    {{-- Left: Kemitraan Buka Stan --}}
                    <div class="col-lg-7 d-flex flex-column justify-content-between">
                        <div>
                            <p class="fc-kicker fc-kicker-light">Kemitraan Stan</p>
                            <h2 class="fc-dark-heading">Ingin membuka usaha kuliner di Pakuan Food Court?</h2>
                            <p class="fc-dark-copy">
                                Ajukan profil usaha beserta daftar menu andalan Anda secara langsung. Tim pengelola akan meninjau kesesuaian kategori menu dan posisi stan yang tersedia.
                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <button type="button" class="fc-btn-terracotta" data-bs-toggle="modal"
                                data-bs-target="#modalFormulirProposal">
                                Ajukan Proposal Stan
                            </button>
                            <a href="{{ route('info.sewa') }}#denah-3d-section" class="fc-btn-ghost-light">
                                Cek Rincian Sewa &amp; Slot
                            </a>
                        </div>
                    </div>

                    {{-- Right: Advertising & Branding --}}
                    <div class="col-lg-5" id="advertising">
                        <div class="fc-sponsor-panel h-100">
                            <p class="fc-kicker fc-kicker-light mb-2">Branding &amp; Event</p>
                            <h3 class="fc-sponsor-title">Ruang Promosi &amp; Sponsorship</h3>
                            <p class="fc-sponsor-copy">
                                Tersedia titik media promosi, booth pop-up, dan kolaborasi event kampus di area Pakuan Food Court.
                            </p>
                            <a href="https://wa.me/6281398082771?text=Halo%20Admin,%20Saya%20berminat%20pasang%20iklan/kerjasama%20brand%20di%20Pakuan%20Food%20Court"
                                target="_blank" rel="noopener noreferrer" class="fc-wa-inline-link">
                                <i class="bi bi-whatsapp"></i>
                                <span>Hubungi Tim Kerjasama (0813-9808-2771)</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- =====================================================================
         MODAL FORMULIR PENGAJUAN PROPOSAL (ALL EXISTING FIELDS PRESERVED)
         ===================================================================== --}}
    <div class="modal fade" id="modalFormulirProposal" tabindex="-1" aria-labelledby="modalFormulirProposalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content fc-modal-content border-0 shadow-lg overflow-hidden">

                <div class="modal-header px-4 py-3 border-bottom bg-white">
                    <div>
                        <h4 class="modal-title fw-bold text-dark fs-5 mb-0" id="modalFormulirProposalLabel">
                            Formulir Pengajuan Kemitraan Stan
                        </h4>
                        <p class="text-muted mb-0 small">
                            Lengkapi profil usaha dan daftar menu untuk pengajuan stan di Pakuan Food Court.
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 bg-white">
                    <form action="{{ route('landing.store-proposal') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 py-2 px-3 mb-3 small">
                                <div class="fw-bold mb-1">Mohon periksa data pengajuan Anda:</div>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Section 1: Data Pengaju --}}
                        <div class="mb-4">
                            <h5 class="fc-form-section-title">1. Data Diri Pengaju</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama_pengaju" class="form-label-clean">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_pengaju" id="nama_pengaju"
                                        class="form-control-clean" placeholder="Contoh: Budi Santoso"
                                        value="{{ old('nama_pengaju') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email_pengaju" class="form-label-clean">Alamat Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email_pengaju" id="email_pengaju"
                                        class="form-control-clean" placeholder="nama@email.com"
                                        value="{{ old('email_pengaju') }}" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="no_telepon" class="form-label-clean">Nomor WhatsApp / HP Aktif <span class="text-danger">*</span></label>
                                    <input type="tel" name="no_telepon" id="no_telepon" class="form-control-clean"
                                        placeholder="081234567890" value="{{ old('no_telepon') }}" required>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Detail Usaha & Lokasi --}}
                        <div class="mb-4">
                            <h5 class="fc-form-section-title">2. Detail Usaha &amp; Pilihan Stan</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="jenis_usaha_select" class="form-label-clean">Kategori Menu <span class="text-danger">*</span></label>
                                    <input type="text" id="categoryFilterInput" class="form-control-clean mb-1"
                                        style="font-size: 0.8rem;" placeholder="Cari kategori..." autocomplete="off"
                                        onkeyup="filterCategories()">
                                    <select name="jenis_usaha" id="jenis_usaha_select" class="form-select-clean" required>
                                        <option value="" disabled {{ old('jenis_usaha') ? '' : 'selected' }}>-- Pilih Kategori --</option>
                                        <option value="Minuman" {{ old('jenis_usaha') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                        <option value="Makanan Ringan" {{ old('jenis_usaha') == 'Makanan Ringan' ? 'selected' : '' }}>Makanan Ringan</option>
                                        <option value="Makanan Berat" {{ old('jenis_usaha') == 'Makanan Berat' ? 'selected' : '' }}>Makanan Berat</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="lokasi_diinginkan_select" class="form-label-clean">Pilihan Tipe Stan / Lokasi <span class="text-danger">*</span></label>
                                    <input type="text" id="lokasiFilterInput" class="form-control-clean mb-1"
                                        style="font-size: 0.8rem;" placeholder="Cari tipe stan..." autocomplete="off"
                                        onkeyup="filterLokasi()">
                                    <select name="lokasi_diinginkan" id="lokasi_diinginkan_select" class="form-select-clean" required>
                                        <option value="" disabled {{ old('lokasi_diinginkan') ? '' : 'selected' }}>-- Pilih Tipe Stan --</option>
                                        @if (isset($jenisTenants) && count($jenisTenants) > 0)
                                            @foreach ($jenisTenants as $jt)
                                                <option value="{{ $jt->jenis_tenant }}"
                                                    data-kode="{{ strtoupper(trim($jt->kode_tenant ?? '')) }}"
                                                    {{ old('lokasi_diinginkan') == $jt->jenis_tenant ? 'selected' : '' }}>
                                                    {{ $jt->jenis_tenant }}@if (!empty($jt->harga_sewa)) (Rp {{ number_format($jt->harga_sewa, 0, ',', '.') }}/bln)@endif
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="judul_proposal" class="form-label-clean">Nama Brand / Usaha Kuliner <span class="text-danger">*</span></label>
                                    <input type="text" name="judul_proposal" id="judul_proposal"
                                        class="form-control-clean" placeholder="Contoh: Kopi Nusantara Pakuan"
                                        value="{{ old('judul_proposal') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="modal_usaha" class="form-label-clean">Estimasi Modal Awal (Rp) <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="number" name="modal_usaha" id="modal_usaha" class="form-control-clean"
                                        placeholder="Misal: 15000000" value="{{ old('modal_usaha') }}" min="0">
                                </div>

                                <div class="col-md-12">
                                    <label for="deskripsi_usaha" class="form-label-clean">Deskripsi Singkat Usaha <span class="text-danger">*</span></label>
                                    <textarea name="deskripsi_usaha" id="deskripsi_usaha" rows="3" class="form-control-clean"
                                        placeholder="Jelaskan konsep menu, kisaran harga, dan rencana operasional usaha Anda..." required>{{ old('deskripsi_usaha') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3: Menu & Lampiran --}}
                        <div class="mb-4">
                            <h5 class="fc-form-section-title">3. Daftar Menu &amp; Dokumen Proposal</h5>

                            <div class="mb-3">
                                <label class="form-label-clean">Daftar Menu Andalan <span class="text-danger">*</span></label>
                                <div id="menuContainer">
                                    <div class="row g-2 mb-2 menu-item-row">
                                        <div class="col-md-7">
                                            <input type="text" name="menu_names[]" class="form-control-clean"
                                                placeholder="Nama Menu (misal: Nasi Ayam Bakar Madu)" required>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="file" name="menu_photos[]" class="form-control-clean" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 mt-1" onclick="addMenuRow()">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Menu Lain
                                </button>
                            </div>

                            <div class="mb-3">
                                <label for="file_proposal" class="form-label-clean">Upload Berkas Proposal (PDF/DOC) <span class="text-muted fw-normal">(Opsional, Maks 10MB)</span></label>
                                <input type="file" name="file_proposal" id="file_proposal" class="form-control-clean" accept=".pdf,.doc,.docx">
                            </div>
                        </div>

                        <div class="text-end pt-3 border-top">
                            <button type="submit" class="fc-btn-terracotta">
                                <i class="bi bi-send-fill me-2"></i> Kirim Pengajuan Kemitraan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SINGLE CLEAN FLOATING WHATSAPP BUTTON (positioned cleanly above PakuBot) --}}
    <a href="https://wa.me/6281398082771?text=Halo%20Admin%20Pakuan%20Food%20Court" target="_blank"
        rel="noopener noreferrer" class="fc-wa-float" title="Hubungi Admin via WhatsApp" aria-label="Hubungi WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    {{-- STATUS MEJA TERSAMBUNG (PRESERVED) --}}
    @if (session('meja_aktif'))
        <div class="floating-meja-bar">
            <div class="meja-active-dot"></div>
            <span class="text-white fw-bold small">Meja Nomor {{ session('meja_aktif') }}</span>
            <div style="width: 1px; height: 18px; background: rgba(255,255,255,0.2);"></div>
            <form action="{{ route('dummy.order') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-bold" style="font-size: 0.8rem;">
                    Kirim Pesanan
                </button>
            </form>
        </div>

        <script>
            setInterval(function() {
                fetch('{{ route('ping.meja') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).catch(function() {});
            }, 10000);
        </script>
    @endif

@endsection

<style>
    :root {
        --fc-ground: #F6F3EC;
        --fc-surface: #FFFDF9;
        --fc-surface-muted: #EFEAE0;
        --fc-ink: #1C1917;
        --fc-ink-soft: #57524B;
        --fc-border: #E4DDD0;
        --fc-espresso: #132A24;
        --fc-espresso-soft: #1E3D35;
        --fc-terracotta: #C25E28;
        --fc-terracotta-dark: #A14A1C;
        --fc-sage: #1F7A5C;
        --fc-serif: 'Playfair Display', Georgia, serif;
        --fc-sans: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    body {
        background-color: var(--fc-ground) !important;
        color: var(--fc-ink);
    }

    /* =====================================================================
       1. INTERACTIVE 3D DIORAMA HERO
       ===================================================================== */
    .fc3d-hero {
        padding: 32px 0 48px;
        background: var(--fc-ground);
        border-bottom: 1px solid var(--fc-border);
    }

    .fc3d-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .fc3d-header-copy {
        max-width: 640px;
    }

    .fc3d-meta-line {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--fc-ink-soft);
        margin-bottom: 10px;
    }

    .fc3d-status-text {
        font-weight: 700;
        letter-spacing: 0.01em;
    }

    .fc3d-status-text.is-open {
        color: var(--fc-sage);
    }

    .fc3d-status-text.is-closed {
        color: var(--fc-terracotta);
    }

    .fc3d-meta-sep {
        color: #C4BBA9;
    }

    .fc3d-title {
        font-family: var(--fc-serif) !important;
        font-weight: 700;
        font-size: clamp(2rem, 3.6vw, 3rem);
        line-height: 1.12;
        letter-spacing: -0.02em;
        color: var(--fc-ink);
        margin-bottom: 10px;
    }

    .fc3d-subtitle {
        font-size: 0.96rem;
        line-height: 1.6;
        color: var(--fc-ink-soft);
        margin-bottom: 0;
    }

    .fc3d-header-controls {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    .fc3d-mode-switch {
        display: inline-flex;
        padding: 4px;
        background: var(--fc-surface-muted);
        border: 1px solid var(--fc-border);
        border-radius: 12px;
        gap: 4px;
    }

    .fc3d-mode-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border: none;
        background: transparent;
        color: var(--fc-ink-soft);
        font-family: var(--fc-sans);
        font-size: 0.86rem;
        font-weight: 700;
        padding: 9px 18px;
        border-radius: 9px;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
    }

    .fc3d-mode-btn.active {
        background: var(--fc-espresso);
        color: #FFFDF9;
        box-shadow: 0 4px 12px rgba(19, 42, 36, 0.16);
    }

    .fc3d-mode-btn:not(.active):hover {
        color: var(--fc-ink);
        background: rgba(255, 253, 249, 0.65);
    }

    .fc3d-text-link {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--fc-espresso);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s ease, gap 0.2s ease;
    }

    .fc3d-text-link:hover {
        color: var(--fc-terracotta);
        gap: 9px;
    }

    /* 3D Workbench Grid */
    .fc3d-stage-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.85fr) minmax(300px, 1fr);
        gap: 20px;
        align-items: stretch;
    }

    .fc3d-stage-grid.is-fullscreen {
        position: fixed;
        inset: 0;
        z-index: 1090;
        background: var(--fc-ground);
        padding: 18px;
        grid-template-columns: minmax(0, 2.2fr) 360px;
    }

    .fc3d-stage-grid.is-fullscreen .fc3d-viewport {
        height: calc(100vh - 36px);
        min-height: 0;
    }

    .fc3d-stage-grid.is-fullscreen .fc3d-inspector {
        max-height: calc(100vh - 36px);
    }

    /* 3D Viewport */
    .fc3d-viewport {
        position: relative;
        height: 560px;
        background: #EAE3D5;
        border: 1px solid var(--fc-border);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 18px 42px -20px rgba(28, 25, 23, 0.18);
    }

    #homeFoodCourt3DCanvas {
        width: 100%;
        height: 100%;
        display: block;
        cursor: grab;
    }

    #homeFoodCourt3DCanvas:active {
        cursor: grabbing;
    }

    .fc3d-loader {
        position: absolute;
        inset: 0;
        background: #EAE3D5;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        z-index: 6;
        font-size: 0.86rem;
        font-weight: 600;
        color: var(--fc-ink-soft);
        transition: opacity 0.35s ease;
    }

    .fc3d-loader.hidden {
        opacity: 0;
        pointer-events: none;
    }

    .fc3d-loader-ring {
        width: 30px;
        height: 30px;
        border: 2.5px solid #D4CBB9;
        border-top-color: var(--fc-espresso);
        border-radius: 50%;
        animation: fcSpin 0.8s linear infinite;
    }

    @keyframes fcSpin {
        to { transform: rotate(360deg); }
    }

    .fc3d-canvas-legend {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 4;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        pointer-events: none;
    }

    .legend-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        background: rgba(255, 253, 249, 0.9);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(28, 25, 23, 0.08);
        border-radius: 8px;
        font-size: 0.74rem;
        font-weight: 600;
        color: var(--fc-ink);
    }

    .swatch {
        width: 9px;
        height: 9px;
        border-radius: 3px;
        display: inline-block;
    }

    .swatch-food { background: #B85627; }
    .swatch-open { background: #1F7A5C; }
    .swatch-smoke { background: #D97706; }
    .swatch-nonsmoke { background: #2E7D65; }

    /* Minimal Camera Controls */
    .fc3d-controls-bar {
        position: absolute;
        left: 14px;
        right: 14px;
        bottom: 14px;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        pointer-events: none;
    }

    .fc3d-ctrl-group {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px;
        background: rgba(255, 253, 249, 0.92);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(28, 25, 23, 0.1);
        border-radius: 10px;
        pointer-events: auto;
        box-shadow: 0 6px 18px rgba(28, 25, 23, 0.08);
    }

    .fc3d-ctrl-btn {
        border: none;
        background: transparent;
        color: var(--fc-ink-soft);
        font-family: var(--fc-sans);
        font-size: 0.76rem;
        font-weight: 700;
        padding: 6px 11px;
        border-radius: 7px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.18s ease, color 0.18s ease;
    }

    .fc3d-ctrl-btn.icon-only {
        width: 30px;
        height: 30px;
        padding: 0;
        font-size: 0.86rem;
    }

    .fc3d-ctrl-btn:hover {
        background: var(--fc-surface-muted);
        color: var(--fc-ink);
    }

    .fc3d-ctrl-btn.active {
        background: var(--fc-espresso);
        color: #FFFDF9;
    }

    .fc3d-done-touch {
        background: var(--fc-terracotta) !important;
        color: #fff !important;
    }

    /* Mobile Touch Guard (Hidden on desktop fine pointers) */
    .fc3d-touch-guard {
        display: none;
    }

    @media (hover: none) and (pointer: coarse) {
        .fc3d-touch-guard {
            position: absolute;
            inset: 0;
            z-index: 4;
            border: none;
            background: rgba(28, 25, 23, 0.12);
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 62px;
            cursor: pointer;
            transition: opacity 0.25s ease;
        }

        .fc3d-touch-guard span,
        .fc3d-touch-guard i {
            background: rgba(19, 42, 36, 0.92);
            color: #FFFDF9;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .fc3d-touch-guard {
            gap: 0;
        }

        .fc3d-touch-guard i {
            padding: 8px 6px 8px 14px;
            border-radius: 999px 0 0 999px;
        }

        .fc3d-touch-guard span {
            padding: 8px 14px 8px 4px;
            border-radius: 0 999px 999px 0;
        }

        .fc3d-touch-guard.unlocked {
            display: none;
        }
    }

    /* Right Inspector Panel */
    .fc3d-inspector {
        background: var(--fc-surface);
        border: 1px solid var(--fc-border);
        border-radius: 18px;
        display: flex;
        flex-direction: column;
        height: 560px;
        overflow: hidden;
    }

    .fc3d-inspector-inner {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 22px;
        overflow-y: auto;
    }

    .inspector-eyebrow {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--fc-terracotta);
        margin-bottom: 6px;
    }

    .inspector-heading {
        font-family: var(--fc-serif) !important;
        font-size: 1.38rem;
        font-weight: 700;
        line-height: 1.25;
        color: var(--fc-ink);
        margin-bottom: 8px;
    }

    .inspector-copy {
        font-size: 0.85rem;
        line-height: 1.55;
        color: var(--fc-ink-soft);
        margin-bottom: 16px;
    }

    .inspector-metrics {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        border-top: 1px solid var(--fc-border);
        border-bottom: 1px solid var(--fc-border);
        padding: 12px 0;
        margin-bottom: 16px;
        gap: 8px;
    }

    .metric-cell {
        display: flex;
        flex-direction: column;
    }

    .metric-value {
        font-size: 1.22rem;
        font-weight: 800;
        color: var(--fc-ink);
        line-height: 1.2;
    }

    .metric-label {
        font-size: 0.72rem;
        color: var(--fc-ink-soft);
        font-weight: 600;
    }

    .inspector-list-header {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--fc-ink);
        margin-bottom: 8px;
    }

    .inspector-list-hint {
        font-size: 0.71rem;
        font-weight: 500;
        color: var(--fc-ink-soft);
    }

    .inspector-quick-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
        overflow-y: auto;
        padding-right: 2px;
        margin-bottom: 14px;
    }

    .quick-booth-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        text-align: left;
        padding: 9px 11px;
        background: var(--fc-ground);
        border: 1px solid transparent;
        border-radius: 10px;
        cursor: pointer;
        transition: border-color 0.18s ease, background 0.18s ease;
    }

    .quick-booth-row:hover {
        border-color: var(--fc-border);
        background: #F1ECE1;
    }

    .quick-booth-main {
        min-width: 0;
    }

    .quick-booth-name {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--fc-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .quick-booth-sub {
        font-size: 0.73rem;
        color: var(--fc-ink-soft);
    }

    .quick-booth-code {
        flex-shrink: 0;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        background: var(--fc-surface);
        border: 1px solid var(--fc-border);
        color: var(--fc-espresso);
    }

    .quick-booth-code.is-vacant {
        color: var(--fc-sage);
        border-color: rgba(31, 122, 92, 0.28);
        background: rgba(31, 122, 92, 0.06);
    }

    .inspector-footer-actions {
        margin-top: auto;
        padding-top: 8px;
    }

    .fc3d-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid var(--fc-border);
        background: transparent;
        color: var(--fc-ink) !important;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.18s ease, border-color 0.18s ease;
    }

    .fc3d-btn-outline:hover {
        background: var(--fc-ground);
        border-color: #CFC6B4;
    }

    /* Selected Booth Detail State */
    .inspector-detail-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 12px;
        margin-bottom: 14px;
        border-bottom: 1px solid var(--fc-border);
    }

    .inspector-back-btn {
        border: none;
        background: transparent;
        padding: 4px 0;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--fc-ink-soft);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .inspector-back-btn:hover {
        color: var(--fc-ink);
    }

    .inspector-code-tag {
        font-size: 0.75rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        background: var(--fc-espresso);
        color: #FFFDF9;
        letter-spacing: 0.03em;
    }

    .inspector-detail-body {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .detail-photo {
        width: 100%;
        height: 140px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 14px;
        border: 1px solid var(--fc-border);
    }

    .detail-status-line {
        font-size: 0.76rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .detail-status-line.open { color: var(--fc-sage); }
    .detail-status-line.closed { color: #B45309; }
    .detail-status-line.vacant { color: var(--fc-sage); }

    .detail-title {
        font-family: var(--fc-serif) !important;
        font-size: 1.32rem;
        font-weight: 700;
        color: var(--fc-ink);
        margin-bottom: 4px;
    }

    .detail-sub {
        font-size: 0.82rem;
        color: var(--fc-ink-soft);
        margin-bottom: 14px;
    }

    .detail-menu-list {
        list-style: none;
        padding: 0;
        margin: 0 0 16px;
        border-top: 1px solid var(--fc-border);
    }

    .detail-menu-list li {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px solid #EFEAE0;
        font-size: 0.83rem;
    }

    .detail-menu-price {
        font-weight: 700;
        color: var(--fc-espresso);
        white-space: nowrap;
    }

    .detail-spec-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 14px;
    }

    .detail-spec-box {
        background: var(--fc-ground);
        border: 1px solid var(--fc-border);
        border-radius: 10px;
        padding: 10px 12px;
    }

    .detail-spec-label {
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--fc-ink-soft);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .detail-spec-val {
        font-size: 0.92rem;
        font-weight: 800;
        color: var(--fc-ink);
        margin-top: 2px;
    }

    .detail-actions {
        margin-top: auto;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    /* =====================================================================
       SHARED EDITORIAL SECTION STYLING
       ===================================================================== */
    .fc-section {
        padding: 68px 0;
    }

    .fc-section-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 32px;
    }

    .fc-kicker {
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.09em;
        color: var(--fc-terracotta);
        margin-bottom: 6px;
    }

    .fc-kicker-light {
        color: #E8A674;
    }

    .fc-heading {
        font-family: var(--fc-serif) !important;
        font-weight: 700;
        font-size: clamp(1.65rem, 2.8vw, 2.25rem);
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: var(--fc-ink);
        margin-bottom: 0;
    }

    .fc-heading-sm {
        font-family: var(--fc-serif) !important;
        font-weight: 700;
        font-size: clamp(1.35rem, 2.2vw, 1.75rem);
        color: var(--fc-ink);
        margin-bottom: 0;
    }

    .fc-head-link {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--fc-espresso);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding-bottom: 2px;
        border-bottom: 1.5px solid var(--fc-espresso);
        transition: color 0.18s ease, border-color 0.18s ease;
    }

    .fc-head-link:hover {
        color: var(--fc-terracotta);
        border-color: var(--fc-terracotta);
    }

    /* =====================================================================
       2. STAN & KULINER PILIHAN
       ===================================================================== */
    .fc-tenants-section {
        background: var(--fc-surface);
        border-bottom: 1px solid var(--fc-border);
    }

    .fc-tenant-card {
        background: var(--fc-ground);
        border: 1px solid var(--fc-border);
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .fc-tenant-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px -16px rgba(28, 25, 23, 0.18);
    }

    .fc-tenant-media {
        position: relative;
        height: 196px;
        background: var(--fc-surface-muted);
        overflow: hidden;
    }

    .fc-tenant-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }

    .fc-tenant-card:hover .fc-tenant-media img {
        transform: scale(1.04);
    }

    .fc-tenant-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        color: #A89F91;
    }

    .fc-tenant-media-top {
        position: absolute;
        top: 12px;
        left: 12px;
        right: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .fc-booth-tag {
        background: rgba(28, 25, 23, 0.84);
        color: #FFFDF9;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 6px;
        letter-spacing: 0.03em;
    }

    .fc-open-tag {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 6px;
    }

    .fc-open-tag.open {
        background: rgba(31, 122, 92, 0.92);
        color: #FFFDF9;
    }

    .fc-open-tag.closed {
        background: rgba(120, 113, 108, 0.9);
        color: #FFFDF9;
    }

    .fc-tenant-body {
        padding: 18px 20px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .fc-tenant-name {
        font-family: var(--fc-sans) !important;
        font-size: 1.06rem;
        font-weight: 800;
        color: var(--fc-ink);
        margin-bottom: 2px;
        line-height: 1.3;
    }

    .fc-tenant-meta {
        font-size: 0.78rem;
        color: var(--fc-ink-soft);
    }

    .fc-locate-3d-btn {
        flex-shrink: 0;
        border: 1px solid var(--fc-border);
        background: var(--fc-surface);
        color: var(--fc-espresso);
        font-size: 0.74rem;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .fc-locate-3d-btn:hover {
        background: var(--fc-espresso);
        color: #FFFDF9;
        border-color: var(--fc-espresso);
    }

    .fc-menu-preview-list {
        list-style: none;
        padding: 0;
        margin: 10px 0 0;
        border-top: 1px solid var(--fc-border);
    }

    .fc-menu-preview-list li {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 10px;
        padding: 7px 0;
        border-bottom: 1px solid #EBE4D8;
        font-size: 0.82rem;
    }

    .fc-menu-item-name {
        color: var(--fc-ink);
        font-weight: 500;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fc-menu-item-price {
        color: var(--fc-espresso);
        font-weight: 700;
        flex-shrink: 0;
    }

    .fc-btn-card {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 10px 14px;
        border-radius: 10px;
        background: var(--fc-espresso);
        color: #FFFDF9 !important;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.18s ease;
    }

    .fc-btn-card:hover {
        background: var(--fc-terracotta);
    }

    /* =====================================================================
       3. SUASANA ASLI, INFO & GALERI
       ===================================================================== */
    .fc-atmosphere-section {
        background: var(--fc-ground);
        border-bottom: 1px solid var(--fc-border);
    }

    .fc-video-frame {
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid var(--fc-border);
        background: #1C1917;
        box-shadow: 0 18px 36px -22px rgba(28, 25, 23, 0.25);
    }

    .fc-video-ratio {
        position: relative;
        aspect-ratio: 16 / 10;
    }

    .fc-video-el {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .fc-sound-btn {
        position: absolute;
        right: 14px;
        bottom: 14px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        background: rgba(28, 25, 23, 0.72);
        backdrop-filter: blur(8px);
        color: #FFFDF9;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }

    .fc-sound-btn:hover {
        background: rgba(28, 25, 23, 0.9);
    }

    .fc-body-copy {
        font-size: 0.95rem;
        line-height: 1.65;
        color: var(--fc-ink-soft);
    }

    .fc-info-list {
        margin: 0;
        border-top: 1px solid var(--fc-border);
    }

    .fc-info-row {
        display: grid;
        grid-template-columns: 138px 1fr;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--fc-border);
        font-size: 0.86rem;
    }

    .fc-info-row dt {
        font-weight: 700;
        color: var(--fc-ink);
    }

    .fc-info-row dd {
        margin: 0;
        color: var(--fc-ink-soft);
    }

    /* Gallery Strip */
    .fc-gallery-wrap {
        border-top: 1px solid var(--fc-border);
    }

    .fc-gallery-nav-group {
        display: inline-flex;
        gap: 8px;
    }

    .fc-circle-nav {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1px solid var(--fc-border);
        background: var(--fc-surface);
        color: var(--fc-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .fc-circle-nav:hover {
        background: var(--fc-espresso);
        border-color: var(--fc-espresso);
        color: #FFFDF9;
    }

    .fc-gallery-track {
        display: flex;
        gap: 18px;
        overflow-x: auto;
        scroll-behavior: smooth;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
        padding-bottom: 6px;
    }

    .fc-gallery-track::-webkit-scrollbar {
        display: none;
    }

    .fc-gallery-item {
        flex: 0 0 calc(33.333% - 12px);
        scroll-snap-align: start;
    }

    .fc-gallery-card {
        width: 100%;
        padding: 0;
        border: 1px solid var(--fc-border);
        border-radius: 14px;
        overflow: hidden;
        background: var(--fc-surface);
        text-align: left;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .fc-gallery-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px -14px rgba(28, 25, 23, 0.2);
    }

    .fc-gallery-img-wrap {
        aspect-ratio: 4 / 3;
        overflow: hidden;
        background: var(--fc-surface-muted);
    }

    .fc-gallery-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .fc-gallery-caption {
        padding: 12px 14px;
    }

    .fc-gallery-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--fc-ink);
    }

    .fc-gallery-desc {
        font-size: 0.78rem;
        color: var(--fc-ink-soft);
        margin-top: 2px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* =====================================================================
       4. MITRA BRAND
       ===================================================================== */
    .fc-partners-band {
        padding: 36px 0;
        background: var(--fc-surface);
        border-bottom: 1px solid var(--fc-border);
        overflow: hidden;
    }

    .fc-partners-label {
        text-align: center;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--fc-ink-soft);
        margin-bottom: 18px;
    }

    .fc-partners-mask {
        overflow: hidden;
        mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
        -webkit-mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
    }

    .fc-partners-track {
        display: flex;
        align-items: center;
        gap: 3.2rem;
        width: max-content;
        animation: fcPartnerScroll 30s linear infinite;
    }

    .fc-partners-track:hover {
        animation-play-state: paused;
    }

    .fc-partner-logo img {
        height: 36px;
        width: auto;
        object-fit: contain;
        filter: grayscale(100%);
        opacity: 0.68;
        transition: filter 0.2s ease, opacity 0.2s ease;
    }

    .fc-partner-logo:hover img {
        filter: grayscale(0%);
        opacity: 1;
    }

    @keyframes fcPartnerScroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    /* =====================================================================
       5. KEMITRAAN & KERJASAMA (DARK ARCHITECTURAL BAND)
       ===================================================================== */
    .fc-partner-cta-section {
        background: var(--fc-ground);
    }

    .fc-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 20px;
        border-radius: 12px;
        font-size: 0.88rem;
    }

    .fc-alert-success {
        background: #EAF6F0;
        border: 1px solid #B6E1CC;
        color: #14533C;
    }

    .fc-alert-danger {
        background: #FDF0EE;
        border: 1px solid #F5C2BA;
        color: #991B1B;
    }

    .fc-dark-band {
        background: var(--fc-espresso);
        color: #FFFDF9;
        border-radius: 20px;
        padding: 44px;
    }

    .fc-dark-heading {
        font-family: var(--fc-serif) !important;
        font-size: clamp(1.7rem, 2.8vw, 2.35rem);
        font-weight: 700;
        line-height: 1.2;
        color: #FFFDF9;
        margin-bottom: 14px;
    }

    .fc-dark-copy {
        font-size: 0.95rem;
        line-height: 1.65;
        color: rgba(255, 253, 249, 0.78);
        max-width: 520px;
        margin-bottom: 0;
    }

    .fc-btn-terracotta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        background: var(--fc-terracotta);
        color: #FFFDF9 !important;
        font-family: var(--fc-sans);
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.18s ease, transform 0.18s ease;
    }

    .fc-btn-terracotta:hover {
        background: var(--fc-terracotta-dark);
        transform: translateY(-1px);
    }

    .fc-btn-ghost-light {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 22px;
        border-radius: 10px;
        border: 1px solid rgba(255, 253, 249, 0.28);
        background: transparent;
        color: #FFFDF9 !important;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.18s ease, border-color 0.18s ease;
    }

    .fc-btn-ghost-light:hover {
        background: rgba(255, 253, 249, 0.1);
        border-color: rgba(255, 253, 249, 0.55);
    }

    .fc-sponsor-panel {
        background: rgba(255, 253, 249, 0.06);
        border: 1px solid rgba(255, 253, 249, 0.14);
        border-radius: 14px;
        padding: 26px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .fc-sponsor-title {
        font-family: var(--fc-sans) !important;
        font-size: 1.15rem;
        font-weight: 800;
        color: #FFFDF9;
        margin-bottom: 8px;
    }

    .fc-sponsor-copy {
        font-size: 0.88rem;
        line-height: 1.6;
        color: rgba(255, 253, 249, 0.76);
        margin-bottom: 18px;
    }

    .fc-wa-inline-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 0.86rem;
        font-weight: 700;
        color: #8CE2C0 !important;
        text-decoration: none;
    }

    .fc-wa-inline-link:hover {
        color: #FFFDF9 !important;
    }

    /* =====================================================================
       MODAL FORM STYLING
       ===================================================================== */
    .fc-modal-content {
        border-radius: 16px !important;
    }

    .fc-form-section-title {
        font-size: 0.86rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--fc-espresso);
        padding-bottom: 8px;
        margin-bottom: 14px;
        border-bottom: 1px solid var(--fc-border);
    }

    .form-label-clean {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--fc-ink);
        margin-bottom: 5px;
        display: block;
    }

    .form-control-clean,
    .form-select-clean {
        width: 100%;
        padding: 10px 13px;
        background: #FAF8F4;
        border: 1px solid #DDD6C7;
        border-radius: 10px;
        font-size: 0.88rem;
        color: var(--fc-ink);
        transition: border-color 0.18s ease, background 0.18s ease;
    }

    .form-control-clean:focus,
    .form-select-clean:focus {
        outline: none;
        border-color: var(--fc-espresso);
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(19, 42, 36, 0.08);
    }

    /* =====================================================================
       SINGLE FLOATING WHATSAPP BUTTON & MEJA BAR
       ===================================================================== */
    .fc-wa-float {
        position: fixed;
        right: 24px;
        bottom: 96px;
        z-index: 980;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #1E8E5A;
        color: #FFFFFF !important;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(30, 142, 90, 0.32);
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .fc-wa-float:hover {
        background: #167347;
        transform: translateY(-2px);
    }

    .floating-meja-bar {
        position: fixed;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%);
        background: #1C1917;
        padding: 8px 18px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 1020;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.28);
    }

    .meja-active-dot {
        width: 9px;
        height: 9px;
        background: #10B981;
        border-radius: 50%;
    }

    /* =====================================================================
       RESPONSIVE BREAKPOINTS
       ===================================================================== */
    @media (max-width: 991.98px) {
        .fc3d-header {
            align-items: flex-start;
        }

        .fc3d-header-controls {
            align-items: flex-start;
        }

        .fc3d-stage-grid {
            grid-template-columns: 1fr;
        }

        .fc3d-viewport {
            height: 410px;
        }

        .fc3d-inspector {
            height: auto;
            max-height: none;
        }

        .inspector-quick-list {
            max-height: 240px;
        }

        .fc-gallery-item {
            flex: 0 0 calc(50% - 9px);
        }

        .fc-dark-band {
            padding: 28px 24px;
        }
    }

    @media (max-width: 767.98px) {
        .fc3d-hero {
            padding: 18px 0 34px;
        }

        .fc3d-viewport {
            height: 360px;
            border-radius: 14px;
        }

        .fc3d-controls-bar {
            left: 10px;
            right: 10px;
            bottom: 10px;
        }

        .fc3d-ctrl-btn {
            font-size: 0.72rem;
            padding: 5px 8px;
        }

        .fc-section {
            padding: 48px 0;
        }

        .fc-gallery-item {
            flex: 0 0 82%;
        }

        .fc-info-row {
            grid-template-columns: 1fr;
            gap: 2px;
        }

        .fc-wa-float {
            right: 16px;
            bottom: 146px;
            width: 44px;
            height: 44px;
            font-size: 1.2rem;
        }

        .floating-meja-bar {
            bottom: 84px;
        }
    }
</style>

{{-- Three.js + OrbitControls --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

<script>
    /* =====================================================================
       LIVE DATA FROM LARAVEL CONTROLLER
       ===================================================================== */
    const HOME_FLOOR_PLAN = @json($floorData);
    const HOME_BOOTH_DETAILS = @json($boothsJson);
    const HOME_INFO_SEWA_URL = @json(route('info.sewa'));

    /* =====================================================================
       INTERACTIVE 3D ARCHITECTURAL DIORAMA ENGINE
       ===================================================================== */
    (function() {
        let scene, camera, renderer, controls, raycaster, mouse;
        let worldGroup = null;
        let boothMeshes = {};
        let hoveredBooth = null;
        let selectedBoothCode = null;
        let currentMode = 'makan'; // 'makan' | 'sewa'
        let pedestrians = [];
        let animClock = null;
        let isViewportVisible = true;
        let rafId = null;
        let activeTweens = [];

        const viewport = document.getElementById('fc3dViewport');
        const canvas = document.getElementById('homeFoodCourt3DCanvas');
        const loader = document.getElementById('fc3dLoader');

        function normalizeCode(code) {
            return String(code || '').trim().replace(/\s+/g, ' ').toUpperCase();
        }

        function formatRupiah(num) {
            const n = Number(num || 0);
            if (!n) return 'Hubungi Admin';
            return 'Rp ' + n.toLocaleString('id-ID');
        }

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function smoothTween(target, toProps, duration) {
            const start = performance.now();
            const fromProps = {};
            Object.keys(toProps).forEach(k => { fromProps[k] = target[k]; });
            activeTweens.push({ target, fromProps, toProps, start, duration });
        }

        function updateTweens(now) {
            if (!activeTweens.length) return;
            activeTweens = activeTweens.filter(tw => {
                const t = Math.min(1, (now - tw.start) / tw.duration);
                const ease = 1 - Math.pow(1 - t, 3);
                Object.keys(tw.toProps).forEach(k => {
                    tw.target[k] = tw.fromProps[k] + (tw.toProps[k] - tw.fromProps[k]) * ease;
                });
                return t < 1;
            });
        }

        function getDefaultTiles() {
            const tiles = [];
            tiles.push({ x: 11, y: 15, type: 'entrance', label: 'Pintu Masuk' });
            tiles.push({ x: 12, y: 15, type: 'entrance', label: 'Pintu Masuk' });
            for (let y = 1; y <= 14; y++) {
                tiles.push({ x: 11, y, type: 'road' }, { x: 12, y, type: 'road' });
            }
            for (let x = 2; x <= 21; x++) {
                if (x !== 11 && x !== 12) {
                    tiles.push({ x, y: 2, type: 'road' }, { x, y: 13, type: 'road' });
                }
            }
            for (let y = 3; y <= 12; y++) {
                tiles.push({ x: 2, y, type: 'road' }, { x: 21, y, type: 'road' });
            }
            for (let y = 1; y <= 14; y++) {
                const code = 'TK ' + String(y).padStart(2, '0');
                tiles.push({ x: 22, y, type: 'booth', booth_type: 'small', code, status: 'Kosong', size: '2 x 2 m', price: 2000000 });
            }
            let ts = 1;
            for (let x = 4; x <= 9; x++) {
                const code = 'TS ' + String(ts++).padStart(2, '0');
                tiles.push({ x, y: 1, type: 'booth', booth_type: 'medium', code, status: 'Kosong', size: '2.5 x 2.5 m', price: 2500000 });
            }
            for (let x = 14; x <= 19; x++) {
                const code = 'TS ' + String(ts++).padStart(2, '0');
                tiles.push({ x, y: 1, type: 'booth', booth_type: 'medium', code, status: 'Kosong', size: '2.5 x 2.5 m', price: 2500000 });
            }
            [
                { x: 5, y: 5, code: 'TB 01' }, { x: 5, y: 8, code: 'TB 02' }, { x: 5, y: 11, code: 'TB 03' },
                { x: 18, y: 5, code: 'TB 04' }, { x: 18, y: 8, code: 'TB 05' }, { x: 18, y: 11, code: 'TB 06' }
            ].forEach(tb => {
                tiles.push({ x: tb.x, y: tb.y, type: 'booth', booth_type: 'large', code: tb.code, status: 'Kosong', size: '3 x 3 m', price: 3500000 });
            });
            [
                { x: 8, y: 5, type: 'non_smoking_area' }, { x: 9, y: 5, type: 'non_smoking_area' },
                { x: 8, y: 8, type: 'non_smoking_area' }, { x: 9, y: 8, type: 'non_smoking_area' },
                { x: 14, y: 5, type: 'smoking_area' }, { x: 15, y: 5, type: 'smoking_area' },
                { x: 14, y: 8, type: 'smoking_area' }, { x: 15, y: 8, type: 'smoking_area' }
            ].forEach(d => tiles.push(d));
            return tiles;
        }

        const spriteCache = {};
        function createCleanSign(text, bgColor, textColor, borderColor) {
            const label = String(text || '').trim();
            const key = label + '|' + bgColor + '|' + textColor + '|' + borderColor;
            if (spriteCache[key]) {
                return new THREE.Sprite(spriteCache[key].clone());
            }

            const cv = document.createElement('canvas');
            cv.width = 512;
            cv.height = 128;
            const ctx = cv.getContext('2d', { alpha: true });

            ctx.fillStyle = bgColor;
            ctx.beginPath();
            if (ctx.roundRect) {
                ctx.roundRect(10, 12, 492, 104, 22);
            } else {
                ctx.rect(10, 12, 492, 104);
            }
            ctx.fill();

            ctx.lineWidth = 5;
            ctx.strokeStyle = borderColor;
            ctx.stroke();

            let fontSize = 36;
            ctx.font = `700 ${fontSize}px "Plus Jakarta Sans", sans-serif`;
            while (ctx.measureText(label).width > 448 && fontSize > 21) {
                fontSize -= 2;
                ctx.font = `700 ${fontSize}px "Plus Jakarta Sans", sans-serif`;
            }

            let out = label;
            if (ctx.measureText(out).width > 448) {
                while (out.length > 3 && ctx.measureText(out + '…').width > 448) {
                    out = out.slice(0, -1);
                }
                out += '…';
            }

            ctx.fillStyle = textColor;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(out, 256, 64);

            const tex = new THREE.CanvasTexture(cv);
            tex.minFilter = THREE.LinearFilter;
            const sm = new THREE.SpriteMaterial({ map: tex, transparent: true });
            spriteCache[key] = sm;
            return new THREE.Sprite(sm);
        }

        function buildWarmDiorama() {
            if (worldGroup) scene.remove(worldGroup);
            worldGroup = new THREE.Group();
            scene.add(worldGroup);
            boothMeshes = {};
            pedestrians = [];

            const rawTiles = (HOME_FLOOR_PLAN && Array.isArray(HOME_FLOOR_PLAN.tiles) && HOME_FLOOR_PLAN.tiles.length > 0)
                ? HOME_FLOOR_PLAN.tiles
                : getDefaultTiles();

            const gridW = (HOME_FLOOR_PLAN && HOME_FLOOR_PLAN.grid_width) ? HOME_FLOOR_PLAN.grid_width : 24;
            const gridH = (HOME_FLOOR_PLAN && HOME_FLOOR_PLAN.grid_height) ? HOME_FLOOR_PLAN.grid_height : 16;
            const tileSize = 2.4;
            const worldW = gridW * tileSize;
            const worldD = gridH * tileSize;
            const offsetX = worldW / 2;
            const offsetZ = worldD / 2;

            const worldPos = (t) => ({
                x: (t.x * tileSize) - offsetX + tileSize / 2,
                z: (t.y * tileSize) - offsetZ + tileSize / 2
            });

            const mat = (color, roughness = 0.78, metalness = 0.02) =>
                new THREE.MeshStandardMaterial({ color, roughness, metalness });

            const addBox = (parent, w, h, d, color, x, y, z, opts = {}) => {
                const m = new THREE.Mesh(
                    new THREE.BoxGeometry(w, h, d),
                    mat(color, opts.roughness ?? 0.78, opts.metalness ?? 0.02)
                );
                m.position.set(x, y, z);
                m.castShadow = opts.castShadow !== false;
                m.receiveShadow = opts.receiveShadow !== false;
                parent.add(m);
                return m;
            };

            const occupiedCoords = new Set();
            rawTiles.forEach(t => occupiedCoords.add(t.x + '_' + t.y));

            // Warm Architectural Timber & Travertine Base Plinth
            addBox(worldGroup, worldW + 2.8, 0.8, worldD + 2.8, 0x2B241E, 0, -0.58, 0, { roughness: 0.72 });
            addBox(worldGroup, worldW + 2.2, 0.2, worldD + 2.2, 0xCBBFA8, 0, -0.14, 0, { roughness: 0.85 });
            addBox(worldGroup, worldW, 0.12, worldD, 0xEFE7D8, 0, -0.02, 0, { roughness: 0.9, castShadow: false });

            // Subtle architectural floor joints
            const gridHelper = new THREE.GridHelper(worldW, gridW, 0xD8CEBC, 0xE2D9C8);
            gridHelper.position.y = 0.045;
            gridHelper.scale.z = worldD / worldW;
            worldGroup.add(gridHelper);

            // Cutaway Warm Plaster Walls (Back + Left + Right) with Walnut Top Trim
            const wallH = 3.2;
            const wallT = 0.34;
            addBox(worldGroup, worldW, wallH, wallT, 0xDDD3C2, 0, wallH / 2, -worldD / 2, { roughness: 0.88 });
            addBox(worldGroup, wallT, wallH, worldD, 0xDDD3C2, -worldW / 2, wallH / 2, 0, { roughness: 0.88 });
            addBox(worldGroup, wallT, wallH, worldD, 0xDDD3C2, worldW / 2, wallH / 2, 0, { roughness: 0.88 });

            addBox(worldGroup, worldW + 0.36, 0.18, wallT + 0.14, 0x4E3A2C, 0, wallH + 0.08, -worldD / 2, { roughness: 0.55 });
            addBox(worldGroup, wallT + 0.14, 0.18, worldD + 0.36, 0x4E3A2C, -worldW / 2, wallH + 0.08, 0, { roughness: 0.55 });
            addBox(worldGroup, wallT + 0.14, 0.18, worldD + 0.36, 0x4E3A2C, worldW / 2, wallH + 0.08, 0, { roughness: 0.55 });

            // Walkways (Warm Stone Pavers)
            const roadMat = mat(0xCFC5B4, 0.85, 0);
            const roadGeom = new THREE.BoxGeometry(tileSize * 0.93, 0.05, tileSize * 0.93);
            rawTiles.filter(t => t.type === 'road').forEach(t => {
                const p = worldPos(t);
                const r = new THREE.Mesh(roadGeom, roadMat);
                r.position.set(p.x, 0.055, p.z);
                r.receiveShadow = true;
                worldGroup.add(r);
            });

            // Entrance Timber Arch
            const entranceTiles = rawTiles.filter(t => t.type === 'entrance');
            if (entranceTiles.length > 0) {
                let sx = 0, sz = 0, entLabel = 'PINTU MASUK';
                entranceTiles.forEach(et => {
                    const ep = worldPos(et);
                    sx += ep.x; sz += ep.z;
                    if (et.label) entLabel = et.label.toUpperCase();
                    addBox(worldGroup, tileSize * 0.94, 0.06, tileSize * 0.94, 0xB85627, ep.x, 0.055, ep.z, { castShadow: false });
                });
                const ax = sx / entranceTiles.length;
                const az = sz / entranceTiles.length;
                const span = Math.max(2.2, entranceTiles.length * 1.25);
                [-span, span].forEach(dx => addBox(worldGroup, 0.28, 2.5, 0.28, 0x132A24, ax + dx, 1.25, az + 0.45));
                addBox(worldGroup, span * 2 + 0.4, 0.28, 0.32, 0x132A24, ax, 2.42, az + 0.45);
                const s = createCleanSign(entLabel, '#132A24', '#FFFDF9', '#D9B88F');
                s.position.set(ax, 3.15, az + 0.45);
                s.scale.set(4.5, 1.0, 1);
                worldGroup.add(s);
            }

            // Furniture & Facility Helpers
            function buildDiningTable(x, z, chairCol = 0x5C4030, topCol = 0x9C6334) {
                const g = new THREE.Group();
                addBox(g, 1.44, 0.12, 1.08, topCol, 0, 0.86, 0, { roughness: 0.5 });
                addBox(g, 0.14, 0.8, 0.14, 0x3D352E, 0, 0.4, 0);
                [[-0.95, 0], [0.95, 0], [0, -0.8], [0, 0.8]].forEach(([cx, cz]) => {
                    addBox(g, 0.48, 0.12, 0.46, chairCol, cx, 0.44, cz);
                    addBox(g, 0.48, 0.42, 0.09, chairCol, cx, 0.66, cz + (cz >= 0 ? 0.18 : -0.18));
                });
                g.position.set(x, 0, z);
                worldGroup.add(g);
            }

            function addPlanter(x, z, scale = 0.85) {
                addBox(worldGroup, 0.96 * scale, 0.36 * scale, 0.96 * scale, 0x9C6B4B, x, 0.18 * scale, z);
                const trunk = new THREE.Mesh(
                    new THREE.CylinderGeometry(0.06 * scale, 0.09 * scale, 0.72 * scale, 7),
                    mat(0x5E3E26)
                );
                trunk.position.set(x, 0.68 * scale, z);
                worldGroup.add(trunk);
                const crown = new THREE.Mesh(
                    new THREE.DodecahedronGeometry(0.46 * scale, 1),
                    mat(0x3B7A57, 0.85)
                );
                crown.position.set(x, 1.15 * scale, z);
                crown.scale.y = 1.15;
                crown.castShadow = true;
                worldGroup.add(crown);
            }

            const smokingPts = [];
            const nonSmokingPts = [];
            const walkableTiles = rawTiles.filter(t => t.type === 'road' || t.type === 'entrance');

            rawTiles.forEach(t => {
                const p = worldPos(t);
                if (t.type === 'dining_table') {
                    buildDiningTable(p.x, p.z);
                } else if (t.type === 'smoking_area') {
                    smokingPts.push(p);
                    addBox(worldGroup, tileSize * 0.94, 0.05, tileSize * 0.94, 0xF3DFC8, p.x, 0.055, p.z, { castShadow: false });
                    buildDiningTable(p.x, p.z, 0xB45309, 0x92400E);
                } else if (t.type === 'non_smoking_area') {
                    nonSmokingPts.push(p);
                    addBox(worldGroup, tileSize * 0.94, 0.05, tileSize * 0.94, 0xDCECE5, p.x, 0.055, p.z, { castShadow: false });
                    buildDiningTable(p.x, p.z, 0x1F6E56, 0x265848);
                } else if (t.type === 'stage') {
                    addBox(worldGroup, tileSize * 0.95, 0.42, tileSize * 0.9, 0x5C4738, p.x, 0.21, p.z);
                } else if (t.type === 'toilet') {
                    addBox(worldGroup, tileSize * 0.88, 2.2, tileSize * 0.88, 0xD8D2C7, p.x, 1.1, p.z);
                    const s = createCleanSign(t.label || 'TOILET', '#44403C', '#FFFDF9', '#D6CFC2');
                    s.position.set(p.x, 2.65, p.z); s.scale.set(2.5, 0.65, 1); worldGroup.add(s);
                } else if (t.type === 'wastafel') {
                    addBox(worldGroup, tileSize * 0.68, 0.95, tileSize * 0.68, 0xCFC8BC, p.x, 0.48, p.z);
                    addBox(worldGroup, tileSize * 0.74, 0.1, tileSize * 0.74, 0xF5F2EC, p.x, 1.0, p.z);
                } else if (t.type === 'stairs') {
                    for (let i = 0; i < 5; i++) {
                        addBox(worldGroup, tileSize * 0.76, (i + 1) * 0.34, 0.36, 0x8C8275, p.x, ((i + 1) * 0.34) / 2, p.z + 0.7 - i * 0.36);
                    }
                } else if (t.type === 'elevator') {
                    addBox(worldGroup, tileSize * 0.86, 2.6, tileSize * 0.86, 0x475569, p.x, 1.3, p.z);
                    const s = createCleanSign(t.label || 'LIFT', '#334155', '#FFFDF9', '#94A3B8');
                    s.position.set(p.x, 3.0, p.z); s.scale.set(2.2, 0.65, 1); worldGroup.add(s);
                } else if (t.type === 'minimarket') {
                    addBox(worldGroup, tileSize * 0.94, 2.2, tileSize * 0.94, 0xFFFDF9, p.x, 1.1, p.z);
                    addBox(worldGroup, tileSize * 0.98, 0.24, tileSize * 0.98, 0x132A24, p.x, 2.15, p.z);
                    const s = createCleanSign(t.label || 'PAKUAN MART', '#132A24', '#FFFDF9', '#E8A674');
                    s.position.set(p.x, 2.75, p.z); s.scale.set(3.2, 0.78, 1); worldGroup.add(s);
                } else if (t.type === 'warehouse') {
                    addBox(worldGroup, tileSize * 0.9, 2.2, tileSize * 0.9, 0x78716C, p.x, 1.1, p.z);
                } else if (t.type === 'cashier') {
                    addBox(worldGroup, tileSize * 0.88, 1.25, tileSize * 0.88, 0x132A24, p.x, 0.63, p.z);
                    const s = createCleanSign(t.label || 'KASIR', '#132A24', '#FFFDF9', '#E8A674');
                    s.position.set(p.x, 1.75, p.z); s.scale.set(2.4, 0.65, 1); worldGroup.add(s);
                } else if (t.type === 'booth' || (t.type && t.type.startsWith('booth_'))) {
                    const code = normalizeCode(t.code || t.label || 'BOOTH');
                    const compactCode = code.replace(/\s+/g, '');
                    const dbDetail = HOME_BOOTH_DETAILS[code]
                        || Object.values(HOME_BOOTH_DETAILS).find(item => normalizeCode(item.code).replace(/\s+/g, '') === compactCode)
                        || null;
                    const isOccupied = Boolean(dbDetail || t.status === 'Terisi');
                    const boothSizeType = t.booth_type || (code.startsWith('TB') ? 'large' : (code.startsWith('TS') ? 'medium' : 'small'));

                    let w = tileSize * 0.9, d = tileSize * 0.9, h = 1.75;
                    let defaultSize = '2 x 2 m';
                    let defaultArea = 'Tenant Kecil';
                    let occupiedColor = 0xB85627; // Warm Terracotta

                    if (boothSizeType === 'medium') {
                        w = tileSize * 0.93; d = tileSize * 0.93; h = 1.95;
                        defaultSize = '2.5 x 2.5 m';
                        defaultArea = 'Tenant Sedang';
                        occupiedColor = 0x1B4D42; // Deep Forest Culinary
                    } else if (boothSizeType === 'large') {
                        w = tileSize * 0.96; d = tileSize * 0.96; h = 2.15;
                        defaultSize = '3 x 3 m';
                        defaultArea = 'Tenant Besar';
                        occupiedColor = 0x9A5B25; // Roasted Caramel Wood
                    }

                    const boothGroup = new THREE.Group();
                    const tenantName = (dbDetail && dbDetail.nama_tenant) || t.tenant_name || null;

                    boothGroup.userData = {
                        code,
                        status: isOccupied ? 'Terisi' : 'Kosong',
                        isOccupied,
                        boothSizeType,
                        area_name: t.area_name || defaultArea,
                        size: t.size || defaultSize,
                        price: Number(t.price || 0),
                        desc: t.desc || '',
                        tenantName,
                        dbDetail,
                        occupiedColor,
                        origY: 0
                    };

                    // Architectural Kiosk Body (Warm Ivory Plaster Lower + Signature Color Accent)
                    const bodyMat = mat(isOccupied ? occupiedColor : 0xD2C9B8, 0.62);
                    const body = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), bodyMat);
                    body.position.y = h / 2;
                    body.castShadow = true;
                    body.receiveShadow = true;
                    body.userData.role = 'body';
                    boothGroup.add(body);

                    // Service Counter Window & Warm Wood Ledge
                    const counterPanel = new THREE.Mesh(
                        new THREE.BoxGeometry(w * 0.78, h * 0.36, 0.08),
                        mat(0xFFF9EE, 0.45)
                    );
                    counterPanel.position.set(0, h * 0.46, d / 2 + 0.04);
                    boothGroup.add(counterPanel);

                    const counterLedge = new THREE.Mesh(
                        new THREE.BoxGeometry(w * 1.06, 0.13, d * 1.06),
                        mat(0x5A3F2E, 0.4)
                    );
                    counterLedge.position.y = h + 0.06;
                    counterLedge.castShadow = true;
                    boothGroup.add(counterLedge);

                    // Miniature Architectural Awning Canopy
                    const awningMat = mat(isOccupied ? 0xC25E28 : 0x1F7A5C, 0.55);
                    const awning = new THREE.Mesh(new THREE.BoxGeometry(w * 1.04, 0.12, 0.56), awningMat);
                    awning.position.set(0, h + 0.02, d / 2 + 0.18);
                    awning.rotation.x = 0.24;
                    awning.castShadow = true;
                    awning.userData.role = 'awning';
                    boothGroup.add(awning);

                    // Crisp Overhead Nameplate
                    const labelText = isOccupied
                        ? (tenantName || code)
                        : (code + ' · Kosong');
                    const sign = createCleanSign(
                        labelText,
                        isOccupied ? '#1C1917' : '#1F7A5C',
                        '#FFFDF9',
                        isOccupied ? '#E8C5A0' : '#A7E3CE'
                    );
                    sign.position.set(0, h + 0.65, 0);
                    sign.scale.set(3.2, 0.82, 1);
                    sign.userData.role = 'sign';
                    boothGroup.add(sign);

                    // Subtle Vacant Beacon (only shown prominently in Sewa mode)
                    if (!isOccupied) {
                        const ring = new THREE.Mesh(
                            new THREE.RingGeometry(0.45, 0.62, 24),
                            new THREE.MeshBasicMaterial({ color: 0x1F7A5C, side: THREE.DoubleSide, transparent: true, opacity: 0.75 })
                        );
                        ring.rotation.x = -Math.PI / 2;
                        ring.position.set(0, 0.1, 0);
                        ring.userData.role = 'vacantRing';
                        boothGroup.add(ring);
                    }

                    boothGroup.position.set(p.x, 0, p.z);
                    worldGroup.add(boothGroup);
                    boothMeshes[code] = boothGroup;
                }
            });

            // Zone Markers
            if (smokingPts.length > 0) {
                const ax = smokingPts.reduce((s, p) => s + p.x, 0) / smokingPts.length;
                const az = smokingPts.reduce((s, p) => s + p.z, 0) / smokingPts.length;
                const s = createCleanSign('SMOKING AREA', '#9A3412', '#FFFDF9', '#FDBA74');
                s.position.set(ax, 1.9, az); s.scale.set(3.2, 0.75, 1); worldGroup.add(s);
            }
            if (nonSmokingPts.length > 0) {
                const ax = nonSmokingPts.reduce((s, p) => s + p.x, 0) / nonSmokingPts.length;
                const az = nonSmokingPts.reduce((s, p) => s + p.z, 0) / nonSmokingPts.length;
                const s = createCleanSign('NON-SMOKING', '#1F6E56', '#FFFDF9', '#A7F3D0');
                s.position.set(ax, 1.9, az); s.scale.set(3.2, 0.75, 1); worldGroup.add(s);
            }

            // Indoor Potted Plants in open corners
            [{ x: 7, y: 4 }, { x: 10, y: 6 }, { x: 13, y: 6 }, { x: 16, y: 10 }].forEach(v => {
                if (!occupiedCoords.has(v.x + '_' + v.y)) {
                    const p = worldPos(v);
                    addPlanter(p.x, p.z, 0.85);
                }
            });

            // Lightweight Living Miniature Visitors
            if (walkableTiles.length > 4) {
                const outfits = [0xC25E28, 0x1E3A5F, 0x2F6F5E, 0x7C3AED, 0xB45309, 0x334155];
                const count = Math.min(8, Math.max(4, Math.floor(walkableTiles.length / 8)));
                for (let i = 0; i < count; i++) {
                    const startTile = walkableTiles[Math.floor((i * walkableTiles.length) / count)];
                    const sp = worldPos(startTile);
                    const person = new THREE.Group();
                    const torso = new THREE.Mesh(
                        new THREE.CylinderGeometry(0.16, 0.19, 0.56, 8),
                        mat(outfits[i % outfits.length], 0.7)
                    );
                    torso.position.y = 0.42;
                    torso.castShadow = true;
                    person.add(torso);
                    const head = new THREE.Mesh(new THREE.SphereGeometry(0.15, 10, 8), mat(0xE8C2A0, 0.6));
                    head.position.y = 0.84;
                    head.castShadow = true;
                    person.add(head);
                    person.position.set(sp.x, 0.06, sp.z);
                    worldGroup.add(person);

                    const nextTile = walkableTiles[Math.floor(Math.random() * walkableTiles.length)];
                    pedestrians.push({
                        mesh: person,
                        target: worldPos(nextTile),
                        speed: 1.3 + Math.random() * 0.7,
                        phase: Math.random() * Math.PI * 2,
                        walkables: walkableTiles,
                        worldPos
                    });
                }
            }

            applyModeVisuals(currentMode);
            renderQuickBoothList();
        }

        function applyModeVisuals(mode) {
            Object.values(boothMeshes).forEach(group => {
                const u = group.userData;
                const isHighlight = (mode === 'makan') ? u.isOccupied : !u.isOccupied;

                group.traverse(child => {
                    if (child.userData.role === 'body' && child.material) {
                        const targetHex = u.isOccupied
                            ? (mode === 'makan' ? u.occupiedColor : 0xB8AFA0)
                            : (mode === 'sewa' ? 0x1F7A5C : 0xD2C9B8);
                        child.material.color.setHex(targetHex);
                    }
                    if (child.userData.role === 'vacantRing') {
                        child.visible = (mode === 'sewa');
                    }
                    if (child.isMesh || child.isSprite) {
                        child.material.transparent = true;
                        const targetOpacity = isHighlight ? 1.0 : (mode === 'sewa' ? 0.34 : 0.65);
                        smoothTween(child.material, { opacity: targetOpacity }, 240);
                    }
                });
            });
        }

        function renderQuickBoothList() {
            const listEl = document.getElementById('inspectorQuickList');
            const titleEl = document.getElementById('quickListTitle');
            const modeLabel = document.getElementById('inspectorModeLabel');
            const modeHeading = document.getElementById('inspectorModeHeading');
            const modeCopy = document.getElementById('inspectorModeCopy');
            if (!listEl) return;

            const allBooths = Object.values(boothMeshes).map(g => g.userData);
            const filtered = (currentMode === 'makan')
                ? allBooths.filter(b => b.isOccupied)
                : allBooths.filter(b => !b.isOccupied);

            if (currentMode === 'makan') {
                if (modeLabel) modeLabel.textContent = 'Mode Cari Makan';
                if (modeHeading) modeHeading.textContent = 'Pilih stan kuliner di maket 3D';
                if (modeCopy) modeCopy.textContent = 'Ketuk booth berwarna terakota/hijau tua untuk melihat daftar menu dan harga terkini.';
                if (titleEl) titleEl.textContent = filtered.length ? 'Stan kuliner aktif' : 'Belum ada stan terisi';
            } else {
                if (modeLabel) modeLabel.textContent = 'Mode Sewa Stan';
                if (modeHeading) modeHeading.textContent = 'Cek posisi slot yang masih kosong';
                if (modeCopy) modeCopy.textContent = 'Booth hijau yang disorot adalah unit tersedia. Klik untuk melihat ukuran dan tarif bulanan.';
                if (titleEl) titleEl.textContent = filtered.length ? 'Slot siap disewa' : 'Semua slot terisi';
            }

            if (!filtered.length) {
                listEl.innerHTML = '<div class="text-muted small py-2">Belum ada data pada mode ini. Coba ganti mode di atas.</div>';
                return;
            }

            listEl.innerHTML = filtered.slice(0, 12).map(b => {
                if (b.isOccupied) {
                    const name = escapeHtml(b.tenantName || ('Stan ' + b.code));
                    const menuCount = b.dbDetail ? (b.dbDetail.menu_count + ' menu') : b.area_name;
                    const statusTxt = (b.dbDetail && b.dbDetail.is_open) ? 'Buka' : 'Tutup';
                    return `<button type="button" class="quick-booth-row" onclick="window.selectHomeBooth('${escapeHtml(b.code)}')">
                        <div class="quick-booth-main">
                            <div class="quick-booth-name">${name}</div>
                            <div class="quick-booth-sub">${escapeHtml(statusTxt)} · ${escapeHtml(menuCount)}</div>
                        </div>
                        <span class="quick-booth-code">${escapeHtml(b.code)}</span>
                    </button>`;
                } else {
                    return `<button type="button" class="quick-booth-row" onclick="window.selectHomeBooth('${escapeHtml(b.code)}')">
                        <div class="quick-booth-main">
                            <div class="quick-booth-name">${escapeHtml(b.area_name)} · ${escapeHtml(b.size)}</div>
                            <div class="quick-booth-sub">${escapeHtml(formatRupiah(b.price))}/bln</div>
                        </div>
                        <span class="quick-booth-code is-vacant">${escapeHtml(b.code)}</span>
                    </button>`;
                }
            }).join('');
        }

        function openBoothInspector(code) {
            const group = boothMeshes[code];
            if (!group) return;
            selectedBoothCode = code;
            const u = group.userData;

            const overview = document.getElementById('inspectorOverview');
            const detail = document.getElementById('inspectorDetail');
            const codeEl = document.getElementById('detailBoothCode');
            const bodyEl = document.getElementById('detailContentBody');
            if (!overview || !detail || !bodyEl) return;

            overview.classList.add('d-none');
            detail.classList.remove('d-none');
            if (codeEl) codeEl.textContent = u.code;

            if (u.isOccupied) {
                const db = u.dbDetail;
                const title = escapeHtml((db && db.nama_tenant) || u.tenantName || ('Stan ' + u.code));
                const isOpen = db ? db.is_open : true;
                let html = '';
                if (db && db.foto) {
                    html += `<img src="${escapeHtml(db.foto)}" alt="${title}" class="detail-photo">`;
                }
                html += `<div class="detail-status-line ${isOpen ? 'open' : 'closed'}">${isOpen ? 'Sedang Buka' : 'Sedang Tutup'} · ${escapeHtml(u.area_name)}</div>`;
                html += `<h3 class="detail-title">${title}</h3>`;
                html += `<p class="detail-sub">${db ? (db.menu_count + ' menu tersedia') : ('Ukuran ' + escapeHtml(u.size))}</p>`;

                if (db && Array.isArray(db.menus) && db.menus.length > 0) {
                    html += `<ul class="detail-menu-list">`;
                    db.menus.forEach(m => {
                        const pr = m.harga ? ('Rp' + Number(m.harga).toLocaleString('id-ID')) : '-';
                        html += `<li><span>${escapeHtml(m.nama)}</span><span class="detail-menu-price">${pr}</span></li>`;
                    });
                    html += `</ul>`;
                }

                html += `<div class="detail-actions">`;
                if (db && db.detail_url) {
                    html += `<a href="${escapeHtml(db.detail_url)}" class="fc-btn-card">Buka Semua Menu Stan <i class="bi bi-arrow-right ms-1"></i></a>`;
                }
                if (db && db.wa_url) {
                    html += `<a href="${escapeHtml(db.wa_url)}" target="_blank" rel="noopener noreferrer" class="fc3d-btn-outline"><i class="bi bi-whatsapp me-2 text-success"></i>Chat Stan via WhatsApp</a>`;
                }
                html += `</div>`;
                bodyEl.innerHTML = html;
            } else {
                const areaEsc = escapeHtml(u.area_name);
                let html = `<div class="detail-status-line vacant">Slot Kosong · Siap Disewa</div>`;
                html += `<h3 class="detail-title">${areaEsc}</h3>`;
                html += `<p class="detail-sub">${escapeHtml(u.desc || 'Lokasi strategis di dalam area Pakuan Food Court, sudah dilengkapi fasilitas dasar air, listrik, dan katalog digital.')}</p>`;
                html += `<div class="detail-spec-grid">
                    <div class="detail-spec-box">
                        <div class="detail-spec-label">Ukuran</div>
                        <div class="detail-spec-val">${escapeHtml(u.size)}</div>
                    </div>
                    <div class="detail-spec-box">
                        <div class="detail-spec-label">Tarif / Bulan</div>
                        <div class="detail-spec-val">${escapeHtml(formatRupiah(u.price))}</div>
                    </div>
                </div>`;
                html += `<div class="detail-actions">
                    <button type="button" class="fc-btn-terracotta w-100" onclick="window.applyForBooth('${escapeHtml(u.code)}', '${areaEsc}')">
                        Ajukan Proposal untuk ${escapeHtml(u.code)}
                    </button>
                    <a href="${escapeHtml(HOME_INFO_SEWA_URL)}#denah-3d-section" class="fc3d-btn-outline w-100">
                        Lihat Detail Syarat Sewa
                    </a>
                </div>`;
                bodyEl.innerHTML = html;
            }
        }

        function focusCameraOnBooth(code) {
            const group = boothMeshes[code];
            if (!group || !controls || !camera) return;

            // Reset previous elevated booth
            Object.values(boothMeshes).forEach(g => {
                if (g !== group && g.position.y !== 0) {
                    smoothTween(g.position, { y: 0 }, 200);
                }
            });
            smoothTween(group.position, { y: 0.45 }, 220);

            smoothTween(camera.position, {
                x: group.position.x + 9,
                y: 15,
                z: group.position.z + 15
            }, 650);
            smoothTween(controls.target, {
                x: group.position.x,
                y: 1.2,
                z: group.position.z
            }, 650);
        }

        function getHitBooth(clientX, clientY) {
            if (!viewport || !raycaster || !camera) return null;
            const rect = viewport.getBoundingClientRect();
            if (!rect.width || !rect.height) return null;
            mouse.x = ((clientX - rect.left) / rect.width) * 2 - 1;
            mouse.y = -((clientY - rect.top) / rect.height) * 2 + 1;
            raycaster.setFromCamera(mouse, camera);

            const targets = [];
            Object.values(boothMeshes).forEach(group => {
                group.traverse(c => {
                    if (c.isMesh) {
                        c.userData.parentBooth = group;
                        targets.push(c);
                    }
                });
            });
            const hits = raycaster.intersectObjects(targets);
            return hits.length ? hits[0].object.userData.parentBooth : null;
        }

        function onResize() {
            if (!viewport || !camera || !renderer) return;
            const w = viewport.clientWidth || 720;
            const h = viewport.clientHeight || 480;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        }

        function animate(now) {
            rafId = requestAnimationFrame(animate);
            if (!isViewportVisible) return;

            const delta = Math.min(0.05, animClock.getDelta());
            updateTweens(now || performance.now());

            // Subtle living visitors stroll
            for (let i = 0; i < pedestrians.length; i++) {
                const p = pedestrians[i];
                const dx = p.target.x - p.mesh.position.x;
                const dz = p.target.z - p.mesh.position.z;
                const dist = Math.hypot(dx, dz);
                if (dist < 0.35) {
                    const nxt = p.walkables[Math.floor(Math.random() * p.walkables.length)];
                    p.target = p.worldPos(nxt);
                } else {
                    const step = p.speed * delta;
                    p.mesh.position.x += (dx / dist) * step;
                    p.mesh.position.z += (dz / dist) * step;
                    p.mesh.position.y = 0.06 + Math.abs(Math.sin((now * 0.006) + p.phase)) * 0.06;
                }
            }

            if (controls) controls.update();
            renderer.render(scene, camera);
        }

        function initHome3D() {
            if (!viewport || !canvas || typeof THREE === 'undefined') {
                if (loader) loader.innerHTML = '<span>Pratinjau 3D tidak tersedia di browser ini.</span>';
                return;
            }

            const w = viewport.clientWidth || 800;
            const h = viewport.clientHeight || 560;
            const aspect = w / h;
            const portraitScale = aspect < 1 ? Math.min(1.45, 1 / Math.max(aspect, 0.62)) : 1;

            scene = new THREE.Scene();
            scene.background = new THREE.Color(0xEAE3D5);
            scene.fog = new THREE.Fog(0xEAE3D5, 95, 195);

            camera = new THREE.PerspectiveCamera(38, aspect, 0.5, 400);
            camera.position.set(22 * portraitScale, 34 * portraitScale, 42 * portraitScale);

            renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
            renderer.setSize(w, h, false);
            renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;

            // Warm Architectural Daylight Lighting
            const hemi = new THREE.HemisphereLight(0xFFFBF2, 0xB8AD9E, 0.85);
            scene.add(hemi);

            const sun = new THREE.DirectionalLight(0xFFF4DC, 0.92);
            sun.position.set(28, 48, 26);
            sun.castShadow = true;
            sun.shadow.mapSize.width = 1024;
            sun.shadow.mapSize.height = 1024;
            sun.shadow.camera.near = 10;
            sun.shadow.camera.far = 140;
            sun.shadow.camera.left = -38;
            sun.shadow.camera.right = 38;
            sun.shadow.camera.top = 38;
            sun.shadow.camera.bottom = -38;
            scene.add(sun);

            const fill = new THREE.DirectionalLight(0xDCE8E4, 0.32);
            fill.position.set(-24, 24, -18);
            scene.add(fill);

            if (typeof THREE.OrbitControls !== 'undefined') {
                controls = new THREE.OrbitControls(camera, renderer.domElement);
                controls.enableDamping = true;
                controls.dampingFactor = 0.08;
                controls.maxPolarAngle = Math.PI / 2.08;
                controls.minDistance = 12;
                controls.maxDistance = 115;
                // Keep page scroll smooth — zoom via +/- buttons or fullscreen
                controls.enableZoom = false;
                controls.target.set(0, 0, 0);
            }

            raycaster = new THREE.Raycaster();
            mouse = new THREE.Vector2();
            animClock = new THREE.Clock();

            buildWarmDiorama();

            let downPt = { x: 0, y: 0, t: 0 };
            canvas.addEventListener('pointermove', (e) => {
                if (e.pointerType === 'touch') return;
                const hit = getHitBooth(e.clientX, e.clientY);
                if (hit !== hoveredBooth) {
                    if (hoveredBooth && hoveredBooth.userData.code !== selectedBoothCode) {
                        smoothTween(hoveredBooth.position, { y: 0 }, 160);
                    }
                    hoveredBooth = hit;
                    if (hoveredBooth) {
                        smoothTween(hoveredBooth.position, { y: 0.45 }, 160);
                        canvas.style.cursor = 'pointer';
                    } else {
                        canvas.style.cursor = 'grab';
                    }
                }
            });

            canvas.addEventListener('pointerdown', (e) => {
                downPt = { x: e.clientX, y: e.clientY, t: performance.now() };
            });

            canvas.addEventListener('pointerup', (e) => {
                const dist = Math.hypot(e.clientX - downPt.x, e.clientY - downPt.y);
                const dt = performance.now() - downPt.t;
                if (dist < 10 && dt < 450) {
                    const hit = getHitBooth(e.clientX, e.clientY) || hoveredBooth;
                    if (hit && hit.userData && hit.userData.code) {
                        window.selectHomeBooth(hit.userData.code);
                    }
                }
            });

            if (typeof ResizeObserver !== 'undefined') {
                new ResizeObserver(onResize).observe(viewport);
            } else {
                window.addEventListener('resize', onResize);
            }

            if (typeof IntersectionObserver !== 'undefined') {
                new IntersectionObserver((entries) => {
                    isViewportVisible = entries[0] ? entries[0].isIntersecting : true;
                }, { threshold: 0.05 }).observe(viewport);
            }

            if (loader) loader.classList.add('hidden');
            animate(performance.now());
        }

        /* Public UI Hooks */
        window.setHome3DMode = function(mode) {
            currentMode = mode;
            const btnMakan = document.getElementById('btnModeMakan');
            const btnSewa = document.getElementById('btnModeSewa');
            if (btnMakan) {
                btnMakan.classList.toggle('active', mode === 'makan');
                btnMakan.setAttribute('aria-selected', mode === 'makan' ? 'true' : 'false');
            }
            if (btnSewa) {
                btnSewa.classList.toggle('active', mode === 'sewa');
                btnSewa.setAttribute('aria-selected', mode === 'sewa' ? 'true' : 'false');
            }
            window.clearSelectedBooth();
            applyModeVisuals(mode);
            renderQuickBoothList();
        };

        window.selectHomeBooth = function(code) {
            const norm = normalizeCode(code);
            const compact = norm.replace(/\s+/g, '');
            const matchedKey = boothMeshes[norm]
                ? norm
                : Object.keys(boothMeshes).find(k => k.replace(/\s+/g, '') === compact);
            if (!matchedKey) return;
            applyModeVisuals(currentMode);
            boothMeshes[matchedKey].traverse(child => {
                if (child.isMesh || child.isSprite) {
                    child.material.transparent = true;
                    smoothTween(child.material, { opacity: 1.0 }, 200);
                }
            });
            focusCameraOnBooth(matchedKey);
            openBoothInspector(matchedKey);
        };

        window.clearSelectedBooth = function() {
            if (selectedBoothCode && boothMeshes[selectedBoothCode]) {
                smoothTween(boothMeshes[selectedBoothCode].position, { y: 0 }, 200);
            }
            selectedBoothCode = null;
            applyModeVisuals(currentMode);
            const overview = document.getElementById('inspectorOverview');
            const detail = document.getElementById('inspectorDetail');
            if (overview) overview.classList.remove('d-none');
            if (detail) detail.classList.add('d-none');
        };

        window.setHomeCamera = function(preset, btn) {
            document.querySelectorAll('#homeCamIso, #homeCamTop, #homeCamFront').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            if (!camera || !controls) return;

            const aspect = (viewport && viewport.clientHeight) ? (viewport.clientWidth / viewport.clientHeight) : 1.4;
            const ps = aspect < 1 ? Math.min(1.45, 1 / Math.max(aspect, 0.62)) : 1;

            let cam = { x: 22 * ps, y: 34 * ps, z: 42 * ps };
            let look = { x: 0, y: 0, z: 0 };
            if (preset === 'top') {
                cam = { x: 0.01, y: 62 * ps, z: 0.01 };
            } else if (preset === 'front') {
                cam = { x: 0, y: 12 * ps, z: 36 * ps };
                look = { x: 0, y: 1.5, z: 0 };
            }
            smoothTween(camera.position, cam, 650);
            smoothTween(controls.target, look, 650);
        };

        window.zoomHome3D = function(dir) {
            if (!camera || !controls) return;
            const factor = dir > 0 ? 1.18 : 0.84;
            const vec = new THREE.Vector3().subVectors(camera.position, controls.target);
            const nextLen = Math.max(controls.minDistance, Math.min(controls.maxDistance, vec.length() * factor));
            vec.setLength(nextLen);
            const targetCam = new THREE.Vector3().copy(controls.target).add(vec);
            smoothTween(camera.position, { x: targetCam.x, y: targetCam.y, z: targetCam.z }, 280);
        };

        window.resetHome3D = function() {
            window.clearSelectedBooth();
            window.setHomeCamera('iso', document.getElementById('homeCamIso'));
        };

        window.toggleHome3DFullscreen = function() {
            const wrap = document.getElementById('fc3dStageWrapper');
            const icon = document.getElementById('iconHomeFullscreen');
            if (!wrap) return;
            const isFull = wrap.classList.toggle('is-fullscreen');
            document.body.style.overflow = isFull ? 'hidden' : '';
            if (controls) controls.enableZoom = isFull;
            if (icon) icon.className = isFull ? 'bi bi-fullscreen-exit' : 'bi bi-arrows-fullscreen';
            setTimeout(onResize, 60);
        };

        window.enableMobile3DInteract = function() {
            const guard = document.getElementById('fc3dTouchGuard');
            const exitBtn = document.getElementById('btnExitTouch3D');
            if (guard) guard.classList.add('unlocked');
            if (exitBtn) exitBtn.classList.remove('d-none');
            if (controls) controls.enableZoom = true;
        };

        window.disableMobile3DInteract = function() {
            const guard = document.getElementById('fc3dTouchGuard');
            const exitBtn = document.getElementById('btnExitTouch3D');
            if (guard) guard.classList.remove('unlocked');
            if (exitBtn) exitBtn.classList.add('d-none');
            if (controls) controls.enableZoom = false;
        };

        window.locateBoothFromCard = function(code) {
            const hero = document.getElementById('foodcourt-3d-hero');
            if (hero) hero.scrollIntoView({ behavior: 'smooth', block: 'start' });
            if (currentMode !== 'makan') window.setHome3DMode('makan');
            setTimeout(() => window.selectHomeBooth(code), 380);
        };

        window.applyForBooth = function(code, areaName) {
            const select = document.getElementById('lokasi_diinginkan_select');
            if (select) {
                const prefix = code.split(' ')[0];
                for (let i = 0; i < select.options.length; i++) {
                    const opt = select.options[i];
                    if ((opt.dataset.kode && opt.dataset.kode === prefix) ||
                        (areaName && opt.value.toLowerCase().includes(areaName.toLowerCase()))) {
                        select.selectedIndex = i;
                        break;
                    }
                }
            }
            const modalEl = document.getElementById('modalFormulirProposal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        };

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const wrap = document.getElementById('fc3dStageWrapper');
                if (wrap && wrap.classList.contains('is-fullscreen')) {
                    window.toggleHome3DFullscreen();
                }
            }
        });

        document.addEventListener('DOMContentLoaded', initHome3D);
    })();

    /* =====================================================================
       EXISTING PAGE INTERACTIONS (VIDEO, GALLERY, PROPOSAL FORM)
       ===================================================================== */
    function toggleSound() {
        const video = document.getElementById('promoVideo');
        const icon = document.getElementById('soundIcon');
        const text = document.getElementById('soundText');
        if (!video) return;
        if (video.muted) {
            video.muted = false;
            if (icon) icon.className = 'bi bi-volume-up-fill';
            if (text) text.textContent = 'Mute';
        } else {
            video.muted = true;
            if (icon) icon.className = 'bi bi-volume-mute-fill';
            if (text) text.textContent = 'Suara';
        }
    }

    function slideNext() {
        const track = document.getElementById('galleryTrack');
        if (!track) return;
        const item = track.querySelector('.fc-gallery-item');
        const step = item ? item.offsetWidth + 18 : 340;
        track.scrollBy({ left: step, behavior: 'smooth' });
    }

    function slidePrev() {
        const track = document.getElementById('galleryTrack');
        if (!track) return;
        const item = track.querySelector('.fc-gallery-item');
        const step = item ? item.offsetWidth + 18 : 340;
        track.scrollBy({ left: -step, behavior: 'smooth' });
    }

    function addMenuRow() {
        const container = document.getElementById('menuContainer');
        if (!container) return;
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 menu-item-row align-items-center';
        row.innerHTML = `
            <div class="col-md-6">
                <input type="text" name="menu_names[]" class="form-control-clean" placeholder="Nama Menu Lainnya" required>
            </div>
            <div class="col-md-5">
                <input type="file" name="menu_photos[]" class="form-control-clean" accept="image/*">
            </div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger rounded-2" onclick="this.closest('.menu-item-row').remove()" aria-label="Hapus baris">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(row);
    }

    function filterCategories() {
        const input = document.getElementById('categoryFilterInput');
        const select = document.getElementById('jenis_usaha_select');
        if (!input || !select) return;
        const q = input.value.toLowerCase();
        for (let i = 0; i < select.options.length; i++) {
            const opt = select.options[i];
            if (opt.disabled) continue;
            opt.style.display = opt.text.toLowerCase().includes(q) ? '' : 'none';
        }
    }

    function filterLokasi() {
        const input = document.getElementById('lokasiFilterInput');
        const select = document.getElementById('lokasi_diinginkan_select');
        if (!input || !select) return;
        const q = input.value.toLowerCase();
        for (let i = 0; i < select.options.length; i++) {
            const opt = select.options[i];
            if (opt.disabled) continue;
            opt.style.display = opt.text.toLowerCase().includes(q) ? '' : 'none';
        }
    }

    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            const modalEl = document.getElementById('modalFormulirProposal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    @endif
</script>
