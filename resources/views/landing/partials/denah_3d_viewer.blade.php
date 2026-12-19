{{-- =====================================================================
     DENAH 3D INTERAKTIF (IDENTIK DENGAN HALAMAN INFO SEWA)
     ===================================================================== --}}
@php
    $denahMapSlots = $mapSlotsData ?? [];
    $denahFloorPlan = $floorPlanData ?? [];
    $denahTotalAvailable = $totalAvailable ?? 0;
    $denahOpenProposalModal = $openProposalModal ?? false;
@endphp

<section class="section-block home-denah-section" id="denah-3d-section">
    <div class="container">
        <div class="section-header-bar">
            <div>
                <span class="section-kicker"><i class="bi bi-box-fill"></i> Visualisasi Tata Letak</span>
                <h1 class="section-title">Denah 3D Interaktif</h1>
                <p class="section-desc">Putar 360°, perbesar tampilan ke layar penuh (mobile &amp; desktop), dan ketuk booth untuk melihat detail ketersediaan atau tenant aktif.</p>
            </div>
            <div class="denah-header-actions">
                <span class="sync-badge-pill" id="liveSyncBadge">
                    <span class="avail-pulse-dot flex-shrink-0"></span>
                    <span>Sinkron Live 3D Builder Admin</span>
                </span>
                <button type="button" class="btn-expand-3d" onclick="toggle3DFullscreen()" id="btnHeaderFullscreen">
                    <i class="bi bi-arrows-fullscreen" id="iconHeaderFullscreen"></i>
                    <span id="textHeaderFullscreen">Perbesar Layar</span>
                </button>
            </div>
        </div>

        <div class="map-card-shell">
            <!-- Toolbar Kontrol Peta -->
            <div class="map-toolbar-card">
                <div class="row g-2 align-items-center justify-content-between">
                    <!-- Filter Status & Kategori -->
                    <div class="col-lg-7">
                        <div class="map-filter-scroll">
                            <button type="button" class="map-filter-btn active" data-filter-cat="all" onclick="set3DFilter('all', this)">
                                <i class="bi bi-grid-fill"></i> Semua Booth
                            </button>
                            <button type="button" class="map-filter-btn filter-avail-btn" data-filter-cat="kosong" onclick="set3DFilter('kosong', this)">
                                <span class="avail-pulse-dot"></span> Hanya Kosong ({{ $denahTotalAvailable }})
                            </button>
                            <button type="button" class="map-filter-btn" data-filter-cat="kecil" onclick="set3DFilter('kecil', this)">
                                <i class="bi bi-cup-straw text-warning"></i> TK (Kecil)
                            </button>
                            <button type="button" class="map-filter-btn" data-filter-cat="sedang" onclick="set3DFilter('sedang', this)">
                                <i class="bi bi-egg-fried text-primary"></i> TS (Sedang)
                            </button>
                            <button type="button" class="map-filter-btn" data-filter-cat="besar" onclick="set3DFilter('besar', this)">
                                <i class="bi bi-stars text-success"></i> TB (Besar)
                            </button>
                        </div>
                    </div>

                    <!-- Quick Search Slot, Theme Switcher & Sync -->
                    <div class="col-lg-5">
                        <div class="d-flex flex-wrap flex-sm-nowrap gap-2 align-items-center">
                            <div class="input-group input-group-sm map-search-box flex-grow-1">
                                <span class="input-group-text bg-transparent border-0 text-primary"><i class="bi bi-search"></i></span>
                                <input type="text" id="slotSearchInput" class="form-control" placeholder="Cari tenant atau kode booth (misal: Geprek, TK 01)..." onkeyup="handleSlotSearch(event)">
                                <button class="btn-map-search-go" type="button" onclick="executeSlotSearch()">Cari</button>
                            </div>
                            <div class="theme-switch-3d" title="Pilih Tema Warna Denah 3D">
                                <button type="button" class="theme-switch-btn active" data-theme-3d="light" onclick="set3DMapTheme('light')">
                                    <i class="bi bi-sun-fill text-warning"></i> <span>Terang</span>
                                </button>
                                <button type="button" class="theme-switch-btn" data-theme-3d="dark" onclick="set3DMapTheme('dark')">
                                    <i class="bi bi-moon-stars-fill text-info"></i> <span>Gelap</span>
                                </button>
                            </div>
                            <button class="btn-sync-3d" type="button" onclick="syncLiveFloorPlan(true)" id="btnRefresh3DMap" title="Muat ulang tata letak dari Denah 3D Builder Admin">
                                <i class="bi bi-arrow-clockwise"></i> <span class="d-none d-xl-inline">Sync</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3D WebGL Canvas Container -->
            <div class="map-viewer-wrapper" id="mapViewerContainer">

                <!-- Top Bar saat Mode Layar Penuh (Fullscreen Mobile & Desktop) -->
                <div class="map-fullscreen-topbar">
                    <div class="fs-bar-card">
                        <strong class="small d-none d-md-inline"><i class="bi bi-box me-1"></i>Denah 3D Pakuan Food Court</strong>
                        <div class="d-flex flex-nowrap gap-1">
                            <button type="button" class="fs-filter-chip active" data-filter-cat="all" onclick="set3DFilter('all', this)">Semua</button>
                            <button type="button" class="fs-filter-chip" data-filter-cat="kosong" onclick="set3DFilter('kosong', this)">Kosong</button>
                            <button type="button" class="fs-filter-chip" data-filter-cat="kecil" onclick="set3DFilter('kecil', this)">TK</button>
                            <button type="button" class="fs-filter-chip" data-filter-cat="sedang" onclick="set3DFilter('sedang', this)">TS</button>
                            <button type="button" class="fs-filter-chip" data-filter-cat="besar" onclick="set3DFilter('besar', this)">TB</button>
                        </div>
                    </div>
                    <button type="button" class="btn-exit-fullscreen" onclick="toggle3DFullscreen()">
                        <i class="bi bi-fullscreen-exit"></i>
                        <span class="d-none d-sm-inline">Tutup Layar Penuh</span>
                        <span class="d-inline d-sm-none">Tutup</span>
                    </button>
                </div>

                <!-- Floating 3D Preset Camera & Navigation Controls -->
                <div class="map-floating-controls">
                    <!-- Fullscreen Toggle & Theme Toggle Button -->
                    <div class="control-group-3d">
                        <button type="button" class="ctrl-btn ctrl-btn-fullscreen" id="btnCanvasFullscreen" title="Perbesar / Layar Penuh" onclick="toggle3DFullscreen()">
                            <i class="bi bi-arrows-fullscreen" id="iconCanvasFullscreen"></i>
                            <span id="textCanvasFullscreen">FULL</span>
                        </button>
                        <button type="button" class="ctrl-btn" id="btnCanvasThemeToggle" title="Ganti Tema Terang / Gelap" onclick="toggle3DMapTheme()">
                            <i class="bi bi-moon-stars-fill text-warning" id="iconCanvasTheme"></i>
                            <span id="textCanvasTheme">GELAP</span>
                        </button>
                    </div>

                    <!-- Camera Angle Presets -->
                    <div class="control-group-3d">
                        <button type="button" class="ctrl-btn active" id="btnViewIso" title="Sudut Isometrik 3D" onclick="setCameraView('iso', this)">
                            <i class="bi bi-box"></i> <span>3D</span>
                        </button>
                        <button type="button" class="ctrl-btn" id="btnViewTop" title="Sudut Atas (Top-Down)" onclick="setCameraView('top', this)">
                            <i class="bi bi-grid-3x3"></i> <span>ATAS</span>
                        </button>
                        <button type="button" class="ctrl-btn" id="btnViewFront" title="Sudut Pintu Masuk" onclick="setCameraView('front', this)">
                            <i class="bi bi-door-open"></i> <span>DEPAN</span>
                        </button>
                    </div>

                    <!-- Rotate, Pedestrians & Reset -->
                    <div class="control-group-3d">
                        <button type="button" class="ctrl-btn active" id="btnTogglePedestrians" title="Tampilkan / Sembunyikan Animasi Orang Berjalan" onclick="togglePublicPedestrians(this)">
                            <i class="bi bi-person-walking"></i> <span>ORANG</span>
                        </button>
                        <button type="button" class="ctrl-btn" id="btnAutoRotate" title="Putar Otomatis 360°" onclick="toggleAutoRotate(this)">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                        <button type="button" class="ctrl-btn" title="Reset Pandangan Kamera" onclick="reset3DCamera()">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </button>
                    </div>

                    <!-- Zoom Controls -->
                    <div class="control-group-3d">
                        <button type="button" class="ctrl-btn" title="Perbesar (Zoom In)" onclick="zoom3D(-8)">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                        <button type="button" class="ctrl-btn" title="Perkecil (Zoom Out)" onclick="zoom3D(8)">
                            <i class="bi bi-dash-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Petunjuk Gesture -->
                <div class="map-gesture-hint">
                    <i class="bi bi-hand-index-thumb me-1 text-warning"></i>
                    <span class="d-none d-sm-inline">Geser untuk putar 360° • Cubit / scroll untuk zoom • Ketuk booth untuk detail</span>
                    <span class="d-inline d-sm-none">Geser putar 360° • Cubit zoom • Ketuk booth</span>
                </div>

                <!-- 3D Canvas Element -->
                <div class="webgl-canvas-container" id="webglContainer">
                    <canvas id="threeDCanvas"></canvas>
                </div>

                <!-- Bottom Legend On Map -->
                <div class="map-overlay-legend">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-indicator legend-green"></span>
                                <span class="small fw-semibold text-white">Hijau = Kosong (Siap Sewa)</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-indicator legend-purple"></span>
                                <span class="small fw-semibold text-white">Ungu / Cokelat = Terisi</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-indicator" style="background: #ea580c; border: 1px solid #fdba74;"></span>
                                <span class="small fw-semibold text-white">🚬 Oranye = Smoking Area</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-indicator" style="background: #0d9488; border: 1px solid #5eead4;"></span>
                                <span class="small fw-semibold text-white">🚭 Teal = Non-Smoking</span>
                            </div>
                        </div>
                        <div class="d-none d-xl-block text-white-50 small">
                            Pilih tema <strong>Terang / Gelap</strong> atau klik <strong>FULL</strong> di kanan atas
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MODAL DETAIL BOOTH DARI DENAH 3D -->
<div class="modal fade" id="slotDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="modal-header border-0 text-white p-4" id="slotModalHeader" style="background: #059669;">
                <div>
                    <span class="badge bg-white text-success fw-bold px-3 py-1 rounded-pill mb-2" id="slotModalBadge">
                        <i class="bi bi-check-circle-fill me-1"></i>SLOT TERSEDIA
                    </span>
                    <h3 class="modal-title fw-bold m-0" id="slotModalCode">TK 01</h3>
                    <p class="m-0 small text-white-50" id="slotModalArea">Tenant Kecil - Pakuan Food Court</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="slot-preview-img-box mb-3 rounded-3 overflow-hidden position-relative" style="height: 180px; background: #0f172a;">
                    <img id="slotModalImg" src="{{ asset('images/tk/tk1.jpeg') }}" alt="Preview Tenant" style="width: 100%; height: 100%; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 p-2">
                        <span class="badge bg-dark bg-opacity-75 text-white" id="slotModalSize">Ukuran 2 x 2 m</span>
                    </div>
                </div>

                <div id="slotModalTenantBox" class="p-3 rounded-3 mb-3 d-none" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <small class="text-muted d-block fw-semibold"><i class="bi bi-shop me-1 text-primary"></i>Ditempati Oleh Tenant:</small>
                            <h6 class="fw-bold m-0 text-dark" id="slotModalTenantName">-</h6>
                            <small class="text-muted" id="slotModalOwnerName"></small>
                        </div>
                        <span class="badge rounded-pill px-2 py-1" id="slotModalOpenBadge">Buka</span>
                    </div>
                </div>

                <div id="slotModalDescBox" class="p-3 rounded-3 mb-3 d-none" style="background: #fffbeb; border: 1px solid #fde68a;">
                    <small class="fw-bold d-block text-warning-emphasis mb-1"><i class="bi bi-info-circle-fill me-1"></i>Keterangan Booth:</small>
                    <p class="m-0 small text-dark" id="slotModalDescText"></p>
                </div>

                <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">Harga Sewa Bulanan</small>
                            <span class="h4 fw-bold text-dark m-0" id="slotModalPrice">Rp 2.000.000</span>
                            <small class="text-muted"> / bulan</small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 rounded">Termasuk Listrik &amp; Air</span>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2 text-dark small">Fasilitas Standar:</h6>
                    <div class="row g-2 small text-secondary" id="slotModalFacilities">
                        <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Listrik &amp; Air Bersih</div>
                        <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Meja &amp; Wastafel</div>
                        <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Kebersihan &amp; Sampah</div>
                        <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Wi-Fi Area Food Court</div>
                    </div>
                </div>

                <div class="d-grid gap-2" id="slotModalActions">
                    <a href="#" id="slotModalTenantMenuBtn" class="btn btn-dark py-2 fw-bold d-none align-items-center justify-content-center gap-2 rounded-3">
                        <i class="bi bi-cup-hot-fill"></i> Lihat Menu Tenant Ini
                    </a>
                    <a href="#" id="slotModalWaBtn" target="_blank" class="btn btn-success py-2 fw-bold d-flex align-items-center justify-content-center gap-2 rounded-3">
                        <i class="bi bi-whatsapp"></i> Tanya &amp; Sewa via WhatsApp
                    </a>
                    @if ($denahOpenProposalModal)
                        <button type="button" id="slotModalProposalBtn" onclick="openProposalFromSlotModal()" class="btn btn-outline-secondary py-2 fw-semibold rounded-3">
                            <i class="bi bi-file-earmark-text me-1"></i> Ajukan Proposal Kemitraan
                        </button>
                    @else
                        <a href="{{ route('home') }}#form-proposal" id="slotModalProposalBtn" class="btn btn-outline-secondary py-2 fw-semibold rounded-3">
                            <i class="bi bi-file-earmark-text me-1"></i> Ajukan Proposal Kemitraan
                        </a>
                    @endif
                    <button type="button" class="btn btn-light border py-2 fw-semibold rounded-3 text-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Denah
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .home-denah-section {
        padding: 2rem 0 3.25rem;
        background: linear-gradient(180deg, #fdfbf7 0%, #f8fafc 100%);
        border-bottom: 1px solid #e4ddd0;
    }

    .section-header-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 1.5rem;
    }

    .section-kicker {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #5b21b6;
        background: #f3e8ff;
        border: 1px solid #e9d5ff;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 8px;
    }

    .section-title {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        font-size: clamp(1.45rem, 2.6vw, 1.95rem);
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        margin: 0;
    }

    .section-desc {
        color: #64748b;
        font-size: 0.92rem;
        margin: 4px 0 0;
    }

    .denah-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .sync-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 0.78rem;
        font-weight: 700;
        line-height: 1.3;
    }

    .map-card-shell {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.12);
        border-radius: 26px;
        padding: 18px;
        box-shadow: 0 20px 50px rgba(30, 27, 75, 0.08);
    }

    .map-toolbar-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f5f3ff 100%);
        border: 1px solid #e9d5ff;
        border-radius: 18px;
        padding: 12px 16px;
        margin-bottom: 16px;
    }

    .map-filter-scroll {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .map-filter-btn {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        transition: all 0.2s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .map-filter-btn:hover {
        background: #f5f3ff;
        color: #5b21b6;
        border-color: #c4b5fd;
        transform: translateY(-1px);
    }

    .map-filter-btn.active {
        background: linear-gradient(135deg, #5116d0 0%, #3b0ca3 100%);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 6px 16px rgba(81, 22, 208, 0.25);
    }

    .filter-avail-btn {
        background: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }

    .filter-avail-btn:hover {
        background: #d1fae5;
        color: #065f46;
        border-color: #6ee7b7;
    }

    .filter-avail-btn.active {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.28);
    }

    .avail-pulse-dot {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .filter-avail-btn.active .avail-pulse-dot {
        background: #ffffff;
    }

    .map-search-box {
        background: #ffffff;
        border: 1.5px solid #ddd6fe;
        border-radius: 999px;
        overflow: hidden;
        padding: 2px 4px 2px 8px;
    }

    .map-search-box input {
        box-shadow: none !important;
        background: transparent;
        font-size: 0.84rem;
        border: none;
        font-weight: 500;
    }

    .btn-map-search-go {
        background: linear-gradient(135deg, #5116d0 0%, #3b0ca3 100%);
        color: #ffffff;
        border: none;
        border-radius: 999px !important;
        padding: 5px 14px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .btn-map-search-go:hover {
        color: #ffffff;
        opacity: 0.92;
    }

    .btn-sync-3d {
        background: #ffffff;
        color: #4c1d95;
        border: 1.5px solid #ddd6fe;
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .btn-sync-3d:hover {
        background: #f5f3ff;
        border-color: #a78bfa;
        color: #3b0ca3;
    }

    .theme-switch-3d {
        display: inline-flex;
        align-items: center;
        background: #ffffff;
        border: 1.5px solid #ddd6fe;
        border-radius: 999px;
        padding: 3px;
        gap: 2px;
        flex-shrink: 0;
    }

    .theme-switch-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 0.76rem;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .theme-switch-btn.active {
        background: linear-gradient(135deg, #5116d0 0%, #3b0ca3 100%);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(81, 22, 208, 0.25);
    }

    .btn-expand-3d {
        background: linear-gradient(135deg, #5116d0 0%, #059669 100%);
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 9px 18px;
        font-size: 0.82rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.2s ease;
        white-space: nowrap;
        box-shadow: 0 8px 20px rgba(81, 22, 208, 0.22);
    }

    .btn-expand-3d:hover {
        transform: translateY(-2px);
        color: #ffffff;
        box-shadow: 0 12px 24px rgba(81, 22, 208, 0.32);
    }

    .map-viewer-wrapper {
        position: relative;
        width: 100%;
        height: 620px;
        background: #f0edf7;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(81, 22, 208, 0.14);
        transition: border-radius 0.2s ease;
    }

    body.map-fullscreen-open {
        overflow: hidden !important;
    }

    .map-viewer-wrapper.is-fullscreen {
        position: fixed !important;
        inset: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        height: 100dvh !important;
        z-index: 2050 !important;
        border-radius: 0 !important;
        border: none !important;
        margin: 0 !important;
    }

    .modal,
    #slotDetailModal {
        z-index: 2100 !important;
    }

    .modal-backdrop {
        z-index: 2090 !important;
    }

    .map-fullscreen-topbar {
        position: absolute;
        top: 14px;
        left: 14px;
        right: 72px;
        z-index: 60;
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        pointer-events: none;
    }

    .map-viewer-wrapper.is-fullscreen .map-fullscreen-topbar {
        display: flex;
    }

    .map-viewer-wrapper.is-fullscreen .map-gesture-hint {
        display: none;
    }

    .fs-bar-card {
        background: rgba(30, 27, 75, 0.88);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        padding: 8px 14px;
        border-radius: 999px;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 10px;
        pointer-events: auto;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22);
    }

    .fs-filter-chip {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #f8fafc;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .fs-filter-chip:hover,
    .fs-filter-chip.active {
        background: #10b981;
        border-color: #10b981;
        color: #ffffff;
    }

    .btn-exit-fullscreen {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
        border: none;
        padding: 7px 16px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        pointer-events: auto;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.35);
    }

    .btn-exit-fullscreen:hover {
        background: #b91c1c;
    }

    .webgl-canvas-container {
        width: 100%;
        height: 100%;
        position: relative;
        overflow: hidden;
        cursor: grab;
        touch-action: none;
    }

    .webgl-canvas-container:active {
        cursor: grabbing;
    }

    #threeDCanvas {
        width: 100% !important;
        height: 100% !important;
        display: block;
        outline: none;
    }

    .map-floating-controls {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 55;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .control-group-3d {
        background: rgba(30, 27, 75, 0.86);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 14px;
        padding: 4px;
        display: flex;
        flex-direction: column;
        gap: 3px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.25);
    }

    .ctrl-btn {
        background: transparent;
        border: none;
        color: #f8fafc;
        min-width: 42px;
        height: 36px;
        padding: 0 9px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .ctrl-btn:hover {
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff;
    }

    .ctrl-btn.active {
        background: linear-gradient(135deg, #6d28d9 0%, #4f46e5 100%);
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(109, 40, 217, 0.35);
    }

    .ctrl-btn-fullscreen {
        background: rgba(16, 185, 129, 0.22);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.4);
    }

    .ctrl-btn-fullscreen:hover {
        background: #059669;
        color: #ffffff;
    }

    .map-gesture-hint {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(30, 27, 75, 0.82);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #f8fafc;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        pointer-events: none;
        z-index: 40;
    }

    .map-overlay-legend {
        position: absolute;
        bottom: 12px;
        left: 12px;
        right: 12px;
        background: rgba(30, 27, 75, 0.88);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 16px;
        padding: 10px 18px;
        z-index: 40;
        pointer-events: none;
    }

    .legend-indicator {
        width: 11px;
        height: 11px;
        border-radius: 4px;
        display: inline-block;
    }

    .legend-green { background: #10b981; box-shadow: 0 0 8px rgba(16, 185, 129, 0.6); }
    .legend-purple { background: #8b5cf6; box-shadow: 0 0 8px rgba(139, 92, 246, 0.5); }

    @media (max-width: 767.98px) {
        .home-denah-section {
            padding: 1.25rem 0 2.25rem;
        }
        .section-header-bar {
            gap: 12px;
            margin-bottom: 1rem;
        }
        .section-title {
            font-size: 1.35rem;
        }
        .section-desc {
            font-size: 0.84rem;
        }
        .denah-header-actions {
            width: 100%;
            justify-content: space-between;
            gap: 8px;
        }
        .sync-badge-pill {
            font-size: 0.72rem;
            padding: 6px 10px;
            flex: 1 1 auto;
            min-width: 0;
        }
        .btn-expand-3d {
            padding: 7px 14px;
            font-size: 0.76rem;
            flex-shrink: 0;
        }
        .map-card-shell {
            padding: 10px;
            border-radius: 20px;
        }
        .map-toolbar-card {
            padding: 10px;
            border-radius: 14px;
            margin-bottom: 10px;
        }
        .map-filter-scroll {
            flex-wrap: nowrap;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 2px;
        }
        .map-filter-scroll::-webkit-scrollbar {
            display: none;
        }
        .map-filter-btn {
            padding: 6px 12px;
            font-size: 0.75rem;
        }
        .map-viewer-wrapper {
            height: 430px;
            border-radius: 14px;
        }
        .map-floating-controls {
            top: 10px;
            right: 10px;
            gap: 6px;
        }
        .control-group-3d {
            padding: 3px;
            border-radius: 10px;
        }
        .ctrl-btn {
            min-width: 34px;
            height: 32px;
            font-size: 0.7rem;
            padding: 0 6px;
        }
        .control-group-3d:not(:first-child) .ctrl-btn span {
            display: none;
        }
        .map-fullscreen-topbar {
            top: 10px;
            left: 10px;
            right: 60px;
            gap: 6px;
        }
        .fs-bar-card {
            padding: 6px 8px;
            border-radius: 12px;
            max-width: 100%;
            overflow-x: auto;
            scrollbar-width: none;
        }
        .fs-bar-card::-webkit-scrollbar {
            display: none;
        }
        .fs-filter-chip {
            padding: 4px 9px;
            font-size: 0.72rem;
            white-space: nowrap;
        }
        .btn-exit-fullscreen {
            padding: 6px 10px;
            font-size: 0.73rem;
        }
        .map-gesture-hint {
            top: 10px;
            left: 10px;
            font-size: 0.68rem;
            padding: 5px 10px;
            max-width: calc(100% - 70px);
            line-height: 1.35;
        }
        .map-overlay-legend {
            padding: 7px 10px;
            bottom: 8px;
            left: 8px;
            right: 8px;
            border-radius: 12px;
        }
        .map-overlay-legend .small {
            font-size: 0.72rem;
        }
    }
</style>

{{-- THREE.JS & CONTROLS BUNDLE --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

<script>
    // =========================================================================
    // DYNAMIC 3D WEBGL ENGINE - PAKUAN FOOD COURT (IDENTIK DENGAN INFO SEWA)
    // =========================================================================
    const mapData = @json($denahMapSlots);
    let floorPlanConfig = @json($denahFloorPlan);

    let scene, camera, renderer, controls, worldGroup;
    let boothMeshes = {};
    let floatingDiamonds = [];
    let raycaster, mouse;
    let hoveredBooth = null;
    let isAutoRotating = false;
    let current3DFilter = 'all';
    let current3DTheme = 'light';
    let showPublicPedestrians = true;
    let publicPedestrians = [];
    let publicPedestrianGroup = null;
    let publicLastFrameTime = performance.now();
    let sceneAmbientLight = null, sceneSunLight = null, sceneFillLight = null;
    let lastOpenedSlotMeta = { code: '', areaName: '' };

    function togglePublicPedestrians(btnEl) {
        showPublicPedestrians = !showPublicPedestrians;
        if (btnEl) {
            btnEl.classList.toggle('active', showPublicPedestrians);
        }
        if (publicPedestrianGroup) {
            publicPedestrianGroup.visible = showPublicPedestrians;
        }
    }

    function createStylizedVisitorMesh(shirtColor, pantsColor = 0x1e293b) {
        const person = new THREE.Group();
        const mat = (c, r = 0.65) => new THREE.MeshStandardMaterial({ color: c, roughness: r });

        const head = new THREE.Mesh(new THREE.SphereGeometry(0.18, 12, 10), mat(0xfde68a, 0.5));
        head.position.y = 1.18;
        head.castShadow = true;
        person.add(head);

        const hair = new THREE.Mesh(new THREE.SphereGeometry(0.185, 12, 10, 0, Math.PI * 2, 0, Math.PI * 0.55), mat(0x1f2937, 0.8));
        hair.position.y = 1.20;
        person.add(hair);

        const torso = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.46, 0.22), mat(shirtColor, 0.55));
        torso.position.y = 0.76;
        torso.castShadow = true;
        person.add(torso);

        const leftLegPivot = new THREE.Group();
        leftLegPivot.position.set(-0.09, 0.52, 0);
        const leftLeg = new THREE.Mesh(new THREE.BoxGeometry(0.13, 0.48, 0.14), mat(pantsColor, 0.7));
        leftLeg.position.y = -0.24;
        leftLeg.castShadow = true;
        leftLegPivot.add(leftLeg);
        person.add(leftLegPivot);

        const rightLegPivot = new THREE.Group();
        rightLegPivot.position.set(0.09, 0.52, 0);
        const rightLeg = new THREE.Mesh(new THREE.BoxGeometry(0.13, 0.48, 0.14), mat(pantsColor, 0.7));
        rightLeg.position.y = -0.24;
        rightLeg.castShadow = true;
        rightLegPivot.add(rightLeg);
        person.add(rightLegPivot);

        const leftArmPivot = new THREE.Group();
        leftArmPivot.position.set(-0.24, 0.94, 0);
        const leftArm = new THREE.Mesh(new THREE.BoxGeometry(0.10, 0.38, 0.10), mat(shirtColor, 0.6));
        leftArm.position.y = -0.17;
        leftArmPivot.add(leftArm);
        person.add(leftArmPivot);

        const rightArmPivot = new THREE.Group();
        rightArmPivot.position.set(0.24, 0.94, 0);
        const rightArm = new THREE.Mesh(new THREE.BoxGeometry(0.10, 0.38, 0.10), mat(shirtColor, 0.6));
        rightArm.position.y = -0.17;
        rightArmPivot.add(rightArm);
        person.add(rightArmPivot);

        person.userData = { leftLegPivot, rightLegPivot, leftArmPivot, rightArmPivot };
        return person;
    }

    function spawnPublicWalkingPedestrians(parentGroup, walkableTiles, worldPosFn) {
        publicPedestrians = [];
        publicPedestrianGroup = new THREE.Group();
        publicPedestrianGroup.visible = showPublicPedestrians;
        parentGroup.add(publicPedestrianGroup);

        if (!walkableTiles || walkableTiles.length < 2) return;

        const tileMap = new Map();
        walkableTiles.forEach(t => tileMap.set(`${t.x}_${t.y}`, t));

        const getNeighbors = (tile) => {
            const dirs = [[1, 0], [-1, 0], [0, 1], [0, -1]];
            const res = [];
            dirs.forEach(([dx, dy]) => {
                const nb = tileMap.get(`${tile.x + dx}_${tile.y + dy}`);
                if (nb) res.push(nb);
            });
            return res;
        };

        const shirtColors = [0xef4444, 0x3b82f6, 0x10b981, 0xf59e0b, 0x8b5cf6, 0xec4899, 0x06b6d4, 0xf97316, 0x14b8a6];
        const targetCount = Math.min(14, Math.max(4, Math.floor(walkableTiles.length / 4)));

        for (let i = 0; i < targetCount; i++) {
            const startTile = walkableTiles[(i * 5) % walkableTiles.length];
            const neighbors = getNeighbors(startTile);
            const nextTile = neighbors.length > 0 ? neighbors[i % neighbors.length] : startTile;

            const mesh = createStylizedVisitorMesh(shirtColors[i % shirtColors.length]);
            const laneOffset = ((i % 2 === 0) ? 1 : -1) * 0.28;
            const startP = worldPosFn(startTile);
            mesh.position.set(startP.x + laneOffset, 0.05, startP.z + laneOffset);
            publicPedestrianGroup.add(mesh);

            publicPedestrians.push({
                mesh,
                currentTile: startTile,
                targetTile: nextTile,
                prevTile: null,
                progress: (i * 0.23) % 0.9,
                speed: 0.65 + (i % 4) * 0.12,
                phaseOffset: i * 1.7,
                laneOffset,
                getNeighbors,
                worldPosFn
            });
        }
    }

    function updatePublicWalkingPedestrians(dt, elapsed) {
        publicPedestrians.forEach(p => {
            p.progress += dt * p.speed;
            if (p.progress >= 1.0) {
                p.progress = 0;
                p.prevTile = p.currentTile;
                p.currentTile = p.targetTile;
                const nbs = p.getNeighbors(p.currentTile);
                if (nbs.length > 1 && p.prevTile) {
                    const forward = nbs.filter(n => !(n.x === p.prevTile.x && n.y === p.prevTile.y));
                    p.targetTile = forward[Math.floor(Math.random() * forward.length)];
                } else if (nbs.length === 1) {
                    p.targetTile = nbs[0];
                } else {
                    p.targetTile = p.currentTile;
                }
            }

            const posA = p.worldPosFn(p.currentTile);
            const posB = p.worldPosFn(p.targetTile);
            const x = posA.x + (posB.x - posA.x) * p.progress + p.laneOffset;
            const z = posA.z + (posB.z - posA.z) * p.progress + p.laneOffset;

            const walkCycle = (elapsed * p.speed * 8.5) + p.phaseOffset;
            const swing = Math.sin(walkCycle) * 0.55;
            const bob = Math.abs(Math.sin(walkCycle)) * 0.04;

            p.mesh.position.set(x, 0.04 + bob, z);

            const dx = posB.x - posA.x;
            const dz = posB.z - posA.z;
            if (Math.abs(dx) > 0.001 || Math.abs(dz) > 0.001) {
                p.mesh.rotation.y = Math.atan2(dx, dz);
            }

            const limbs = p.mesh.userData;
            if (limbs && limbs.leftLegPivot) {
                limbs.leftLegPivot.rotation.x = swing;
                limbs.rightLegPivot.rotation.x = -swing;
                limbs.leftArmPivot.rotation.x = -swing * 0.75;
                limbs.rightArmPivot.rotation.x = swing * 0.75;
            }
        });
    }

    function set3DMapTheme(theme) {
        current3DTheme = (theme === 'dark') ? 'dark' : 'light';

        document.querySelectorAll('.theme-switch-btn').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-theme-3d') === current3DTheme);
        });

        const iconEl = document.getElementById('iconCanvasTheme');
        const textEl = document.getElementById('textCanvasTheme');
        if (iconEl && textEl) {
            if (current3DTheme === 'dark') {
                iconEl.className = 'bi bi-sun-fill text-warning';
                textEl.textContent = 'TERANG';
            } else {
                iconEl.className = 'bi bi-moon-stars-fill text-warning';
                textEl.textContent = 'GELAP';
            }
        }

        buildDynamicFoodCourt3D();
    }

    function toggle3DMapTheme() {
        set3DMapTheme(current3DTheme === 'light' ? 'dark' : 'light');
    }

    let container = null;
    let canvas = null;

    const activeTweens = [];
    function smoothTween(obj, targetProps, duration = 400, onComplete = null) {
        const startProps = {};
        for (let k in targetProps) {
            startProps[k] = (obj[k] !== undefined) ? obj[k] : 0;
        }
        const startTime = performance.now();
        const tween = {
            update(now) {
                const elapsed = now - startTime;
                const t = Math.min(elapsed / Math.max(duration, 1), 1.0);
                const ease = 1 - Math.pow(1 - t, 3);
                for (let k in targetProps) {
                    obj[k] = startProps[k] + (targetProps[k] - startProps[k]) * ease;
                }
                if (t >= 1.0) {
                    if (onComplete) onComplete();
                    return true;
                }
                return false;
            }
        };
        activeTweens.push(tween);
        return tween;
    }

    function updateActiveTweens() {
        const now = performance.now();
        for (let i = activeTweens.length - 1; i >= 0; i--) {
            if (activeTweens[i].update(now)) {
                activeTweens.splice(i, 1);
            }
        }
    }

    function initThreeDWorld() {
        container = document.getElementById('webglContainer');
        canvas = document.getElementById('threeDCanvas');
        if (!container || !canvas || typeof THREE === 'undefined') return;

        const width = container.clientWidth || 900;
        const height = container.clientHeight || 640;

        scene = new THREE.Scene();
        scene.background = new THREE.Color(0x0a0f1d);
        scene.fog = new THREE.FogExp2(0x0a0f1d, 0.012);

        const aspect = width / height;
        const portraitScale = aspect < 1 ? Math.min(1.5, 1 / Math.max(aspect, 0.58)) : 1;
        camera = new THREE.PerspectiveCamera(40, aspect, 0.5, 600);
        camera.position.set(0, 38 * portraitScale, 48 * portraitScale);

        renderer = new THREE.WebGLRenderer({
            canvas: canvas,
            antialias: true,
            alpha: false,
            powerPreference: 'high-performance'
        });
        renderer.setSize(width, height);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;

        if (typeof THREE.OrbitControls !== 'undefined') {
            controls = new THREE.OrbitControls(camera, renderer.domElement);
            controls.enableDamping = true;
            controls.dampingFactor = 0.08;
            controls.maxPolarAngle = Math.PI / 2.05;
            controls.minDistance = 10;
            controls.maxDistance = 140;
            controls.target.set(0, 0, 0);
        }

        sceneAmbientLight = new THREE.HemisphereLight(0xffffff, 0x94a3b8, 0.72);
        scene.add(sceneAmbientLight);

        sceneSunLight = new THREE.DirectionalLight(0xfffbeb, 0.85);
        sceneSunLight.position.set(26, 46, 26);
        sceneSunLight.castShadow = true;
        sceneSunLight.shadow.mapSize.width = 1024;
        sceneSunLight.shadow.mapSize.height = 1024;
        scene.add(sceneSunLight);

        sceneFillLight = new THREE.DirectionalLight(0xe0e7ff, 0.35);
        sceneFillLight.position.set(-24, 28, -20);
        scene.add(sceneFillLight);

        raycaster = new THREE.Raycaster();
        mouse = new THREE.Vector2();

        buildDynamicFoodCourt3D();

        container.addEventListener('pointermove', onPointerMove, false);
        container.addEventListener('pointerdown', onPointerDown, false);
        container.addEventListener('pointerup', onPointerUp, false);
        window.addEventListener('resize', onWindowResize, false);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const viewer = document.getElementById('mapViewerContainer');
                if (viewer && viewer.classList.contains('is-fullscreen')) {
                    toggle3DFullscreen(false);
                }
            }
        });

        animate();
    }

    function getDefaultBlueprintTiles() {
        const tiles = [];
        tiles.push({ x: 11, y: 15, type: 'entrance', label: 'Pintu Masuk Utama' });
        tiles.push({ x: 12, y: 15, type: 'entrance', label: 'Pintu Masuk Utama' });

        for (let y = 1; y <= 14; y++) {
            tiles.push({ x: 11, y: y, type: 'road' });
            tiles.push({ x: 12, y: y, type: 'road' });
        }
        for (let x = 2; x <= 21; x++) {
            if (x !== 11 && x !== 12) {
                tiles.push({ x: x, y: 2, type: 'road' });
                tiles.push({ x: x, y: 13, type: 'road' });
            }
        }
        for (let y = 3; y <= 12; y++) {
            tiles.push({ x: 2, y: y, type: 'road' });
            tiles.push({ x: 21, y: y, type: 'road' });
        }

        for (let y = 1; y <= 14; y++) {
            const code = 'TK ' + String(y).padStart(2, '0');
            const slot = mapData[code] || {};
            tiles.push({
                x: 22, y: y, type: 'booth', booth_type: 'small',
                code: code, label: code,
                status: slot.status || 'Kosong',
                size: '2 x 2 m', price: slot.harga || 2000000
            });
        }
        const leftTK = [
            { x: 1, y: 1, code: 'TK 15' },
            { x: 1, y: 3, code: 'TK 16' },
            { x: 1, y: 11, code: 'TK 17' },
            { x: 1, y: 13, code: 'TK 18' }
        ];
        leftTK.forEach(t => {
            const slot = mapData[t.code] || {};
            tiles.push({
                x: t.x, y: t.y, type: 'booth', booth_type: 'small',
                code: t.code, label: t.code,
                status: slot.status || 'Kosong',
                size: '2 x 2 m', price: slot.harga || 2000000
            });
        });

        let tsIdx = 1;
        for (let x = 4; x <= 9; x++) {
            const code = 'TS ' + String(tsIdx++).padStart(2, '0');
            const slot = mapData[code] || {};
            tiles.push({
                x: x, y: 1, type: 'booth', booth_type: 'medium',
                code: code, label: code,
                status: slot.status || 'Kosong',
                size: '2.5 x 2.5 m', price: slot.harga || 2500000
            });
        }
        for (let x = 14; x <= 19; x++) {
            const code = 'TS ' + String(tsIdx++).padStart(2, '0');
            const slot = mapData[code] || {};
            tiles.push({
                x: x, y: 1, type: 'booth', booth_type: 'medium',
                code: code, label: code,
                status: slot.status || 'Kosong',
                size: '2.5 x 2.5 m', price: slot.harga || 2500000
            });
        }
        [{ x: 4, y: 14, code: 'TS 13' }, { x: 5, y: 14, code: 'TS 14' }].forEach(t => {
            const slot = mapData[t.code] || {};
            tiles.push({
                x: t.x, y: t.y, type: 'booth', booth_type: 'medium',
                code: t.code, label: t.code,
                status: slot.status || 'Kosong',
                size: '2.5 x 2.5 m', price: slot.harga || 2500000
            });
        });

        const tbCoords = [
            { x: 5, y: 5, code: 'TB 01' }, { x: 5, y: 7, code: 'TB 02' },
            { x: 5, y: 9, code: 'TB 03' }, { x: 5, y: 11, code: 'TB 04' },
            { x: 18, y: 5, code: 'TB 05' }, { x: 18, y: 7, code: 'TB 06' },
            { x: 18, y: 9, code: 'TB 07' }, { x: 18, y: 11, code: 'TB 08' }
        ];
        tbCoords.forEach(t => {
            const slot = mapData[t.code] || {};
            tiles.push({
                x: t.x, y: t.y, type: 'booth', booth_type: 'large',
                code: t.code, label: t.code,
                status: slot.status || 'Kosong',
                size: '3 x 3 m', price: slot.harga || 3500000
            });
        });

        const dCoords = [
            { x: 8, y: 5 }, { x: 9, y: 5 }, { x: 14, y: 5 }, { x: 15, y: 5 },
            { x: 8, y: 7 }, { x: 9, y: 7 }, { x: 14, y: 7 }, { x: 15, y: 7 },
            { x: 8, y: 9 }, { x: 9, y: 9 }, { x: 14, y: 9 }, { x: 15, y: 9 },
            { x: 8, y: 11 }, { x: 9, y: 11 }, { x: 14, y: 11 }, { x: 15, y: 11 }
        ];
        dCoords.forEach(d => tiles.push({ x: d.x, y: d.y, type: 'dining_table' }));

        tiles.push({ x: 11, y: 0, type: 'stage' }, { x: 12, y: 0, type: 'stage' });
        tiles.push({ x: 0, y: 6, type: 'toilet' }, { x: 0, y: 7, type: 'toilet' }, { x: 0, y: 8, type: 'wastafel' });
        tiles.push({ x: 9, y: 14, type: 'cashier' });

        return tiles;
    }

    function buildDynamicFoodCourt3D() {
        if (!scene) return;
        if (worldGroup) {
            scene.remove(worldGroup);
        }
        worldGroup = new THREE.Group();
        scene.add(worldGroup);
        boothMeshes = {};
        hoveredBooth = null;

        let tiles = (floorPlanConfig && Array.isArray(floorPlanConfig.tiles) && floorPlanConfig.tiles.length > 0)
            ? floorPlanConfig.tiles
            : getDefaultBlueprintTiles();

        const gridWidth = (floorPlanConfig && floorPlanConfig.grid_width) ? floorPlanConfig.grid_width : 24;
        const gridHeight = (floorPlanConfig && floorPlanConfig.grid_height) ? floorPlanConfig.grid_height : 16;
        const tileSize = 2.4;
        const offsetX = (gridWidth * tileSize) / 2;
        const offsetZ = (gridHeight * tileSize) / 2;
        const worldW = gridWidth * tileSize;
        const worldD = gridHeight * tileSize;

        const isDark = (current3DTheme === 'dark');

        const palette = isDark ? {
            bg: 0x0f172a,
            plinthBottom: 0x090d16,
            plinthMid: 0x1e293b,
            floorMain: 0x1e2638,
            gridCenter: 0x475569,
            gridLine: 0x334155,
            wallBody: 0x334155,
            wallCap: 0x94a3b8,
            roadCurb: 0x6366f1,
            roadSurface: 0x3b4c6b,
            arrowColor: 0x34d399,
            tableTop: 0xc27838,
            tableLeg: 0x94a3b8,
            chairColor: 0x9a5b25,
            planterBox: 0x475569
        } : {
            bg: 0xd4deec,
            plinthBottom: 0x64748b,
            plinthMid: 0x94a3b8,
            floorMain: 0xe3d5c1,
            gridCenter: 0x9c8b75,
            gridLine: 0xbab0a0,
            wallBody: 0xb8c4d4,
            wallCap: 0x475569,
            roadCurb: 0x334155,
            roadSurface: 0x526071,
            arrowColor: 0xfef08a,
            tableTop: 0x9a5822,
            tableLeg: 0x334155,
            chairColor: 0x78350f,
            planterBox: 0x8c7a65
        };

        scene.background = new THREE.Color(palette.bg);
        scene.fog = new THREE.Fog(palette.bg, 105, 210);

        if (sceneAmbientLight) sceneAmbientLight.intensity = isDark ? 0.82 : 0.68;
        if (sceneSunLight) sceneSunLight.intensity = isDark ? 0.95 : 0.78;
        if (sceneFillLight) sceneFillLight.intensity = isDark ? 0.45 : 0.3;

        const mat = (color, roughness = 0.78, metalness = 0) =>
            new THREE.MeshStandardMaterial({ color, roughness, metalness });
        const addBox = (parent, w, h, d, color, x, y, z, opts = {}) => {
            const mesh = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), mat(color, opts.roughness ?? 0.78, opts.metalness ?? 0));
            mesh.position.set(x, y, z);
            mesh.castShadow = opts.castShadow !== false;
            mesh.receiveShadow = true;
            parent.add(mesh);
            return mesh;
        };
        const worldPos = (t) => ({
            x: (t.x * tileSize) - offsetX + (tileSize / 2),
            z: (t.y * tileSize) - offsetZ + (tileSize / 2)
        });

        const occupiedSet = new Set();
        tiles.forEach(t => occupiedSet.add(`${t.x}_${t.y}`));

        const base = addBox(worldGroup, worldW + 3.2, 0.65, worldD + 3.2, palette.plinthBottom, 0, -0.62, 0);
        base.material.roughness = 0.65;
        addBox(worldGroup, worldW + 2.5, 0.18, worldD + 2.5, palette.plinthMid, 0, -0.22, 0);
        addBox(worldGroup, worldW, 0.12, worldD, palette.floorMain, 0, -0.08, 0);

        const tileGrid = new THREE.GridHelper(worldW, gridWidth, palette.gridCenter, palette.gridLine);
        tileGrid.position.y = 0.005;
        tileGrid.scale.z = worldD / worldW;
        worldGroup.add(tileGrid);

        const wallH = 3.8;
        const wallT = 0.36;
        addBox(worldGroup, worldW, wallH, wallT, palette.wallBody, 0, wallH / 2 - 0.02, -worldD / 2, { roughness: 0.85 });
        addBox(worldGroup, wallT, wallH, worldD, palette.wallBody, -worldW / 2, wallH / 2 - 0.02, 0, { roughness: 0.85 });
        addBox(worldGroup, wallT, wallH, worldD, palette.wallBody, worldW / 2, wallH / 2 - 0.02, 0, { roughness: 0.85 });

        addBox(worldGroup, worldW + 0.35, 0.22, wallT + 0.14, palette.wallCap, 0, wallH + 0.02, -worldD / 2, { roughness: 0.4 });
        addBox(worldGroup, wallT + 0.14, 0.22, worldD + 0.35, palette.wallCap, -worldW / 2, wallH + 0.02, 0, { roughness: 0.4 });
        addBox(worldGroup, wallT + 0.14, 0.22, worldD + 0.35, palette.wallCap, worldW / 2, wallH + 0.02, 0, { roughness: 0.4 });

        const routeCurbMat = mat(palette.roadCurb, 0.75);
        const routeMat = mat(palette.roadSurface, 0.65);
        tiles.filter(t => t.type === 'road').forEach(t => {
            const p = worldPos(t);
            const curb = new THREE.Mesh(new THREE.BoxGeometry(tileSize * 0.99, 0.04, tileSize * 0.99), routeCurbMat);
            curb.position.set(p.x, 0.02, p.z);
            curb.receiveShadow = true;
            worldGroup.add(curb);

            const road = new THREE.Mesh(new THREE.BoxGeometry(tileSize * 0.91, 0.06, tileSize * 0.91), routeMat);
            road.position.set(p.x, 0.035, p.z);
            road.receiveShadow = true;
            worldGroup.add(road);
        });

        function addArrow(x, z, rotation = 0) {
            const group = new THREE.Group();
            const arrowMat = new THREE.MeshStandardMaterial({
                color: palette.arrowColor,
                emissive: palette.arrowColor,
                emissiveIntensity: 0.28,
                roughness: 0.4
            });
            const shaft = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.05, 0.82), arrowMat);
            shaft.position.z = 0.14;
            group.add(shaft);
            const head = new THREE.Mesh(new THREE.ConeGeometry(0.32, 0.48, 3), arrowMat);
            head.rotation.x = Math.PI / 2;
            head.position.z = -0.36;
            group.add(head);
            group.position.set(x, 0.085, z);
            group.rotation.y = rotation;
            worldGroup.add(group);
        }
        for (let y = 3; y <= 12; y += 3) {
            if (occupiedSet.has(`11_${y}`) || occupiedSet.has(`12_${y}`)) {
                const p = worldPos({ x: 11.5, y });
                addArrow(p.x, p.z, 0);
            }
        }

        const addSign = (text, x, y, z, bg, border = '#ffffff', scaleX = 4.2, scaleY = 1.05) => {
            const sign = createTextSprite(text, '#ffffff', bg, border);
            sign.position.set(x, y, z);
            sign.scale.set(scaleX, scaleY, 1);
            worldGroup.add(sign);
            return sign;
        };

        const entranceTiles = tiles.filter(t => t.type === 'entrance');
        if (entranceTiles.length > 0) {
            let sumX = 0, sumZ = 0, label = 'PINTU MASUK UTAMA';
            entranceTiles.forEach(et => {
                const ep = worldPos(et);
                sumX += ep.x;
                sumZ += ep.z;
                if (et.label) label = et.label.toUpperCase();
                addBox(worldGroup, tileSize * 0.98, 0.07, tileSize * 0.98, 0x6d28d9, ep.x, 0.035, ep.z);
            });
            const avgX = sumX / entranceTiles.length;
            const avgZ = sumZ / entranceTiles.length;
            const gateSpan = Math.max(2.4, entranceTiles.length * 1.3);
            [-gateSpan, gateSpan].forEach(dx => {
                addBox(worldGroup, 0.32, 2.7, 0.32, 0x4c1d95, avgX + dx, 1.35, avgZ + 0.55);
            });
            addBox(worldGroup, gateSpan * 2 + 0.45, 0.3, 0.32, 0x5b21b6, avgX, 2.6, avgZ + 0.55);
            addSign(label, avgX, 3.4, avgZ + 0.55, '#4c1d95', '#fde68a', 5.6, 1.15);
        } else {
            const entranceZ = worldD / 2 + 0.55;
            [-2.4, 2.4].forEach(x => {
                addBox(worldGroup, 0.32, 2.7, 0.32, 0x4c1d95, x, 1.35, entranceZ);
            });
            addBox(worldGroup, 5.0, 0.3, 0.32, 0x5b21b6, 0, 2.6, entranceZ);
            addSign('PINTU MASUK UTAMA', 0, 3.4, entranceZ, '#4c1d95', '#fde68a', 5.6, 1.15);
        }

        function buildDiningTable(x, z, chairColor = palette.chairColor, topColor = palette.tableTop) {
            const group = new THREE.Group();
            addBox(group, 1.48, 0.15, 1.12, topColor, 0, 0.88, 0, { roughness: 0.42 });
            addBox(group, 0.15, 0.82, 0.15, palette.tableLeg, 0, 0.42, 0);
            const chairPositions = [[-1.0, 0], [1.0, 0], [0, -0.85], [0, 0.85]];
            chairPositions.forEach(([cx, cz]) => {
                addBox(group, 0.54, 0.14, 0.5, chairColor, cx, 0.44, cz);
                addBox(group, 0.54, 0.48, 0.11, chairColor, cx, 0.69, cz + (cz >= 0 ? 0.2 : -0.2));
            });
            group.position.set(x, 0, z);
            worldGroup.add(group);
        }

        function build3DStairs(x, z, labelText) {
            const group = new THREE.Group();
            const steps = 6;
            const stepW = tileSize * 0.78;
            const stepD = (tileSize * 0.88) / steps;
            for (let i = 0; i < steps; i++) {
                const h = (i + 1) * 0.34;
                const sz = (tileSize * 0.42) - (i * stepD) - stepD / 2;
                addBox(group, stepW, h, stepD * 0.96, i % 2 === 0 ? 0x64748b : 0x475569, 0, h / 2, sz, { roughness: 0.5 });
                addBox(group, stepW * 0.92, 0.03, 0.04, 0xfacc15, 0, h + 0.01, sz + stepD * 0.44);
            }
            [-stepW / 2 - 0.06, stepW / 2 + 0.06].forEach(rx => {
                addBox(group, 0.08, 2.3, tileSize * 0.88, 0x94a3b8, rx, 1.15, 0, { metalness: 0.4, roughness: 0.35 });
            });
            group.position.set(x, 0, z);
            worldGroup.add(group);
            addSign(`🪜 ${(labelText || 'TANGGA').toUpperCase()}`, x, 2.75, z, '#334155', '#cbd5e1', 3.1, 0.82);
        }

        function build3DElevator(x, z, labelText) {
            const group = new THREE.Group();
            const w = tileSize * 0.88, d = tileSize * 0.88, h = 2.85;
            addBox(group, w, h, d, 0x334155, 0, h / 2, 0, { metalness: 0.35, roughness: 0.4 });
            addBox(group, w * 0.92, h * 0.82, d * 0.82, 0x0891b2, 0, h * 0.52, -0.02, { roughness: 0.25 });
            addBox(group, w * 0.36, 1.95, 0.08, 0xcbd5e1, -w * 0.19, 0.98, d / 2 + 0.03, { metalness: 0.6, roughness: 0.25 });
            addBox(group, w * 0.36, 1.95, 0.08, 0xcbd5e1, w * 0.19, 0.98, d / 2 + 0.03, { metalness: 0.6, roughness: 0.25 });
            addBox(group, w * 0.5, 0.16, 0.1, 0x22d3ee, 0, 2.15, d / 2 + 0.04);
            group.position.set(x, 0, z);
            worldGroup.add(group);
            addSign(`🛗 ${(labelText || 'LIFT').toUpperCase()}`, x, 3.25, z, '#0e7490', '#67e8f9', 2.9, 0.82);
        }

        function build3DMinimarket(x, z, labelText) {
            const group = new THREE.Group();
            const w = tileSize * 0.95, d = tileSize * 0.95, h = 2.35;
            addBox(group, w, h, d, 0xf8fafc, 0, h / 2, 0, { roughness: 0.5 });
            addBox(group, w * 1.04, 0.22, d * 1.04, 0x1d4ed8, 0, h - 0.05, 0);
            addBox(group, w * 1.05, 0.14, d * 1.05, 0xdc2626, 0, h - 0.23, 0);
            addBox(group, w * 1.05, 0.10, d * 1.05, 0xfacc15, 0, h - 0.35, 0);
            addBox(group, w * 0.78, 1.4, 0.08, 0x38bdf8, 0, 0.75, d / 2 + 0.02, { roughness: 0.2 });
            addBox(group, w * 0.86, 0.14, 0.45, 0x2563eb, 0, 1.55, d / 2 + 0.18);
            group.position.set(x, 0, z);
            worldGroup.add(group);
            addSign(`🛒 ${(labelText || 'MINIMARKET').toUpperCase()}`, x, 2.85, z, '#1d4ed8', '#93c5fd', 3.6, 0.88);
        }

        function build3DWarehouse(x, z, labelText) {
            const group = new THREE.Group();
            const w = tileSize * 0.94, d = tileSize * 0.94, h = 2.45;
            addBox(group, w, h, d, 0x57534e, 0, h / 2, 0, { roughness: 0.8 });
            addBox(group, w * 1.04, 0.18, d * 1.04, 0x44403c, 0, h + 0.05, 0);
            addBox(group, w * 0.64, 1.75, 0.08, 0xa8a29e, -0.12, 0.88, d / 2 + 0.02, { metalness: 0.4, roughness: 0.5 });
            addBox(group, 0.46, 0.46, 0.46, 0xb45309, w * 0.28, 0.23, d / 2 + 0.18);
            addBox(group, 0.38, 0.38, 0.38, 0xd97706, w * 0.26, 0.65, d / 2 + 0.16);
            group.position.set(x, 0, z);
            worldGroup.add(group);
            addSign(`📦 ${(labelText || 'GUDANG').toUpperCase()}`, x, 2.95, z, '#78350f', '#fcd34d', 3.2, 0.85);
        }

        function addPlanter(x, z, scale = 1) {
            addBox(worldGroup, 1.05 * scale, 0.38 * scale, 1.05 * scale, palette.planterBox, x, 0.19 * scale, z);
            const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.07 * scale, 0.11 * scale, 0.8 * scale, 8), mat(0x6b4423));
            trunk.position.set(x, 0.75 * scale, z);
            worldGroup.add(trunk);
            const foliage = new THREE.Mesh(new THREE.SphereGeometry(0.48 * scale, 12, 10), mat(0x16a34a));
            foliage.position.set(x, 1.18 * scale, z);
            foliage.scale.y = 1.22;
            foliage.castShadow = true;
            worldGroup.add(foliage);
        }

        const smokingTiles = [];
        const nonSmokingTiles = [];
        const walkableTiles = tiles.filter(t => t.type === 'road' || t.type === 'entrance');

        tiles.forEach(t => {
            const p = worldPos(t);
            if (t.type === 'entrance') {
                // Rendered in entrance group above
            } else if (t.type === 'dining_table') {
                buildDiningTable(p.x, p.z);
            } else if (t.type === 'smoking_area') {
                smokingTiles.push({ t, p });
                addBox(worldGroup, tileSize * 0.99, 0.045, tileSize * 0.99, 0xea580c, p.x, 0.022, p.z, { roughness: 0.6 });
                addBox(worldGroup, tileSize * 0.90, 0.065, tileSize * 0.90, isDark ? 0x7c2d12 : 0xfed7aa, p.x, 0.038, p.z, { roughness: 0.7 });
                buildDiningTable(p.x, p.z, 0xc2410c, 0x9a3412);
            } else if (t.type === 'non_smoking_area') {
                nonSmokingTiles.push({ t, p });
                addBox(worldGroup, tileSize * 0.99, 0.045, tileSize * 0.99, 0x059669, p.x, 0.022, p.z, { roughness: 0.6 });
                addBox(worldGroup, tileSize * 0.90, 0.065, tileSize * 0.90, isDark ? 0x064e3b : 0xa7f3d0, p.x, 0.038, p.z, { roughness: 0.7 });
                buildDiningTable(p.x, p.z, 0x047857, 0x065f46);
            } else if (t.type === 'stage') {
                addBox(worldGroup, tileSize * 0.96, 0.45, tileSize * 0.92, 0xb9a2dc, p.x, 0.22, p.z);
                if (t.label) addSign(t.label.toUpperCase(), p.x, 1.35, p.z, '#be185d', '#fbcfe8', 3.4, 0.85);
            } else if (t.type === 'toilet') {
                addBox(worldGroup, tileSize * 0.92, 2.5, tileSize * 0.92, 0xd6dce6, p.x, 1.25, p.z);
                addBox(worldGroup, tileSize * 0.30, 1.6, 0.08, 0x0284c7, p.x - 0.42, 0.8, p.z + tileSize * 0.47);
                addBox(worldGroup, tileSize * 0.30, 1.6, 0.08, 0xdb2777, p.x + 0.42, 0.8, p.z + tileSize * 0.47);
                addSign(`🚻 ${(t.label || 'TOILET').toUpperCase()}`, p.x, 2.85, p.z, '#0e7490', '#a5f3fc', 3.0, 0.82);
            } else if (t.type === 'wastafel') {
                addBox(worldGroup, tileSize * 0.72, 1.0, tileSize * 0.72, 0xa7c6d8, p.x, 0.5, p.z);
                addBox(worldGroup, tileSize * 0.8, 0.12, tileSize * 0.8, 0xe8f5fb, p.x, 1.05, p.z);
                addSign(`🚰 ${(t.label || 'WASTAFEL').toUpperCase()}`, p.x, 1.75, p.z, '#0369a1', '#bae6fd', 3.0, 0.8);
            } else if (t.type === 'stairs') {
                build3DStairs(p.x, p.z, t.label);
            } else if (t.type === 'elevator') {
                build3DElevator(p.x, p.z, t.label);
            } else if (t.type === 'minimarket') {
                build3DMinimarket(p.x, p.z, t.label);
            } else if (t.type === 'warehouse') {
                build3DWarehouse(p.x, p.z, t.label);
            } else if (t.type === 'cashier') {
                addBox(worldGroup, tileSize * 0.9, 1.3, tileSize * 0.9, 0x5b2bbd, p.x, 0.65, p.z);
                addSign(`💳 ${(t.label || 'KASIR / INFO').toUpperCase()}`, p.x, 1.75, p.z, '#4f25a8', '#c4b5fd', 3.6, 0.95);
            } else if (t.type === 'booth' || (t.type && t.type.startsWith('booth_'))) {
                const code = (t.code || t.label || 'BOOTH').trim();
                const slotFallback = mapData[code] || {};
                const status = t.status || slotFallback.status || 'Kosong';
                const isAvail = status === 'Kosong';

                let boothType = 'kecil';
                let defaultAreaName = 'Tenant Kecil';
                let defaultPrice = 2000000;
                let defaultSize = '2 x 2 m';
                let width = tileSize * 0.92, depth = tileSize * 0.92, height = 1.8;
                let theme = 0x7041c9;

                if (t.booth_type === 'medium' || t.type === 'booth_medium' || code.toUpperCase().startsWith('TS')) {
                    boothType = 'sedang';
                    defaultAreaName = 'Tenant Sedang';
                    defaultPrice = 2500000;
                    defaultSize = '2.5 x 2.5 m';
                    width = tileSize * 0.94; depth = tileSize * 0.94; height = 2.0; theme = 0x6540b5;
                } else if (t.booth_type === 'large' || t.type === 'booth_large' || code.toUpperCase().startsWith('TB')) {
                    boothType = 'besar';
                    defaultAreaName = 'Tenant Besar';
                    defaultPrice = 3500000;
                    defaultSize = '3 x 3 m';
                    width = tileSize * 0.96; depth = tileSize * 0.96; height = 2.2; theme = 0x9a6a28;
                }

                const fallbackTenant = slotFallback.tenant || null;
                const boothGroup = new THREE.Group();
                boothGroup.userData = {
                    code,
                    type: boothType,
                    status: status,
                    price: (t.price && Number(t.price) > 0) ? Number(t.price) : (slotFallback.harga || defaultPrice),
                    size: t.size || slotFallback.size || defaultSize,
                    desc: t.desc || slotFallback.desc || '',
                    area_name: slotFallback.nama_area || defaultAreaName,
                    tenant_id: t.tenant_id || (fallbackTenant ? fallbackTenant.id : null),
                    tenant_name: t.tenant_name || (fallbackTenant ? fallbackTenant.nama_tenant : null),
                    tenant_photo: t.tenant_photo || (fallbackTenant ? fallbackTenant.foto_tenant : null),
                    owner_name: t.owner_name || (fallbackTenant ? fallbackTenant.nama_pemilik : null),
                    is_open: t.is_open !== undefined ? t.is_open : (fallbackTenant ? fallbackTenant.is_buka : null),
                    origY: 0
                };

                const bodyMat = mat(isAvail ? 0x16835c : theme, 0.55);
                const body = new THREE.Mesh(new THREE.BoxGeometry(width, height, depth), bodyMat);
                body.position.y = height / 2;
                body.castShadow = true; body.receiveShadow = true;
                boothGroup.add(body);

                const frontPanel = new THREE.Mesh(
                    new THREE.BoxGeometry(width * 0.78, height * 0.38, 0.07),
                    mat(isAvail ? 0xc8f5dd : 0xf4e5cc, 0.45)
                );
                frontPanel.position.set(0, height * 0.38, depth / 2 + 0.04);
                boothGroup.add(frontPanel);

                const top = new THREE.Mesh(
                    new THREE.BoxGeometry(width * 1.06, 0.15, depth * 1.06),
                    mat(0x5c4436, 0.32)
                );
                top.position.y = height + 0.07;
                top.castShadow = true;
                boothGroup.add(top);

                const backboard = new THREE.Mesh(
                    new THREE.BoxGeometry(width * 0.88, 0.55, 0.12),
                    mat(isAvail ? 0x128257 : 0x342744, 0.4)
                );
                backboard.position.set(0, height + 0.52, -depth * 0.34);
                boothGroup.add(backboard);

                const tName = (boothGroup.userData.tenant_name || '').trim();
                const signText = isAvail
                    ? `${code} • KOSONG`
                    : (tName !== '' ? tName : `${code} • TERISI`);

                const sign = createTextSprite(signText, '#ffffff',
                    isAvail ? '#078451' : '#5426a8', isAvail ? '#a7f3d0' : '#d9c8ff');
                sign.position.set(0, height + 0.55, depth * 0.34);
                sign.scale.set(3.4, 0.92, 1);
                boothGroup.add(sign);

                const trim = new THREE.Mesh(
                    new THREE.BoxGeometry(width * 1.02, 0.055, 0.06),
                    mat(isAvail ? 0x43d69a : 0xf0c778, 0.3, 0.1)
                );
                trim.position.set(0, height * 0.58, depth / 2 + 0.075);
                boothGroup.add(trim);

                if (isAvail) {
                    const beacon = new THREE.Mesh(
                        new THREE.SphereGeometry(0.22, 12, 10),
                        new THREE.MeshStandardMaterial({ color: 0x20c783, emissive: 0x0c9f62, emissiveIntensity: 0.65 })
                    );
                    beacon.position.set(width * 0.38, height + 0.72, depth * 0.35);
                    boothGroup.add(beacon);
                }

                boothGroup.position.set(p.x, 0, p.z);
                worldGroup.add(boothGroup);
                boothMeshes[code] = boothGroup;
            }
        });

        if (smokingTiles.length > 0) {
            const avgX = smokingTiles.reduce((s, item) => s + item.p.x, 0) / smokingTiles.length;
            const avgZ = smokingTiles.reduce((s, item) => s + item.p.z, 0) / smokingTiles.length;
            addSign('🚬 SMOKING AREA', avgX, 2.05, avgZ, '#c2410c', '#fde68a', 3.8, 0.92);
        }
        if (nonSmokingTiles.length > 0) {
            const avgX = nonSmokingTiles.reduce((s, item) => s + item.p.x, 0) / nonSmokingTiles.length;
            const avgZ = nonSmokingTiles.reduce((s, item) => s + item.p.z, 0) / nonSmokingTiles.length;
            addSign('🚭 NON-SMOKING AREA', avgX, 2.05, avgZ, '#047857', '#6ee7b7', 4.1, 0.92);
        }

        [
            { x: 7, y: 4 }, { x: 10, y: 6 }, { x: 13, y: 6 },
            { x: 7, y: 10 }, { x: 16, y: 10 }, { x: 13, y: 12 }
        ].forEach(v => {
            if (!occupiedSet.has(`${v.x}_${v.y}`)) {
                const p = worldPos(v);
                addPlanter(p.x, p.z, 0.82);
            }
        });

        addSign('PAKUAN FOOD COURT', 0, 5.15, -1.5, '#4f25a8', '#d9c8ff', 5.2, 1.1);

        spawnPublicWalkingPedestrians(worldGroup, walkableTiles, worldPos);

        if (current3DFilter !== 'all') {
            const activeBtn = document.querySelector('.map-filter-btn.active');
            set3DFilter(current3DFilter, activeBtn);
        }
    }

    const textSpriteCache = {};
    function createTextSprite(text, textColor, bgColor, borderColor) {
        const cleanText = (text || '').trim();
        const cacheKey = `${cleanText}_${textColor}_${bgColor}_${borderColor}`;
        if (textSpriteCache[cacheKey]) {
            return new THREE.Sprite(textSpriteCache[cacheKey].clone());
        }

        const cv = document.createElement('canvas');
        cv.width = 512;
        cv.height = 128;
        const ctx = cv.getContext('2d', { alpha: true });

        ctx.fillStyle = bgColor || '#1e293b';
        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(8, 8, 496, 112, 24);
        } else {
            ctx.rect(8, 8, 496, 112);
        }
        ctx.fill();

        ctx.lineWidth = 6;
        ctx.strokeStyle = borderColor || '#ffffff';
        ctx.stroke();

        let fontSize = 38;
        ctx.font = `bold ${fontSize}px "Plus Jakarta Sans", sans-serif`;
        const maxTextWidth = 460;
        while (ctx.measureText(cleanText).width > maxTextWidth && fontSize > 20) {
            fontSize -= 2;
            ctx.font = `bold ${fontSize}px "Plus Jakarta Sans", sans-serif`;
        }

        let displayText = cleanText;
        if (ctx.measureText(displayText).width > maxTextWidth) {
            while (displayText.length > 3 && ctx.measureText(displayText + '…').width > maxTextWidth) {
                displayText = displayText.slice(0, -1);
            }
            displayText += '…';
        }

        ctx.fillStyle = textColor || '#ffffff';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(displayText, 256, 64);

        const texture = new THREE.CanvasTexture(cv);
        texture.minFilter = THREE.LinearFilter;
        const spriteMat = new THREE.SpriteMaterial({ map: texture, transparent: true });
        textSpriteCache[cacheKey] = spriteMat;
        return new THREE.Sprite(spriteMat);
    }

    let pointerDownPos = { x: 0, y: 0, time: 0 };

    function getRaycasterHitBooth(clientX, clientY) {
        if (!container || !raycaster || !camera) return null;
        const rect = container.getBoundingClientRect();
        if (!rect.width || !rect.height) return null;

        mouse.x = ((clientX - rect.left) / rect.width) * 2 - 1;
        mouse.y = -((clientY - rect.top) / rect.height) * 2 + 1;

        raycaster.setFromCamera(mouse, camera);

        const allMeshes = [];
        Object.values(boothMeshes).forEach(group => {
            group.traverse(child => {
                if (child.isMesh) {
                    child.userData.parentGroup = group;
                    allMeshes.push(child);
                }
            });
        });

        const intersects = raycaster.intersectObjects(allMeshes);
        return intersects.length > 0 ? intersects[0].object.userData.parentGroup : null;
    }

    function onPointerMove(e) {
        if (e.pointerType === 'touch') return;
        const group = getRaycasterHitBooth(e.clientX, e.clientY);

        if (group) {
            if (group !== hoveredBooth) {
                if (hoveredBooth) resetBoothHover(hoveredBooth);
                hoveredBooth = group;
                applyBoothHover(hoveredBooth);
                container.style.cursor = 'pointer';
            }
        } else {
            if (hoveredBooth) {
                resetBoothHover(hoveredBooth);
                hoveredBooth = null;
            }
            container.style.cursor = 'grab';
        }
    }

    function onPointerDown(e) {
        pointerDownPos = { x: e.clientX, y: e.clientY, time: performance.now() };
    }

    function onPointerUp(e) {
        const dx = Math.abs(e.clientX - pointerDownPos.x);
        const dy = Math.abs(e.clientY - pointerDownPos.y);
        const dt = performance.now() - pointerDownPos.time;

        if (dx < 10 && dy < 10 && dt < 450) {
            const hitGroup = getRaycasterHitBooth(e.clientX, e.clientY) || hoveredBooth;
            if (hitGroup && hitGroup.userData && hitGroup.userData.code) {
                const code = hitGroup.userData.code;
                focusOnBooth(code);
                openSlotDetail(code);
            }
        }
    }

    function toggle3DFullscreen(forceState = null) {
        const viewer = document.getElementById('mapViewerContainer');
        if (!viewer) return;

        const isCurrentlyFull = viewer.classList.contains('is-fullscreen');
        const nextState = (forceState !== null) ? forceState : !isCurrentlyFull;

        viewer.classList.toggle('is-fullscreen', nextState);
        document.body.classList.toggle('map-fullscreen-open', nextState);

        const iconCanvas = document.getElementById('iconCanvasFullscreen');
        const textCanvas = document.getElementById('textCanvasFullscreen');
        const iconHeader = document.getElementById('iconHeaderFullscreen');
        const textHeader = document.getElementById('textHeaderFullscreen');

        if (iconCanvas) iconCanvas.className = nextState ? 'bi bi-fullscreen-exit' : 'bi bi-arrows-fullscreen';
        if (textCanvas) textCanvas.innerText = nextState ? 'EXIT' : 'FULL';
        if (iconHeader) iconHeader.className = nextState ? 'bi bi-fullscreen-exit' : 'bi bi-arrows-fullscreen';
        if (textHeader) textHeader.innerText = nextState ? 'Kecilkan Layar' : 'Perbesar Layar';

        setTimeout(() => {
            onWindowResize();
        }, 60);
    }

    function applyBoothHover(group) {
        smoothTween(group.position, { y: 0.6 }, 180);
    }

    function resetBoothHover(group) {
        smoothTween(group.position, { y: group.userData.origY || 0 }, 180);
    }

    function focusOnBooth(code) {
        const group = boothMeshes[code];
        if (!group || !controls) return;

        const targetPos = new THREE.Vector3(group.position.x, 1.5, group.position.z);
        const cameraOffset = new THREE.Vector3(group.position.x + 8, 14, group.position.z + 14);

        smoothTween(camera.position, { x: cameraOffset.x, y: cameraOffset.y, z: cameraOffset.z }, 700);
        smoothTween(controls.target, { x: targetPos.x, y: targetPos.y, z: targetPos.z }, 700);
    }

    function setCameraView(type, btn) {
        document.querySelectorAll('#btnViewIso, #btnViewTop, #btnViewFront').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        if (!controls) return;

        const aspect = (container && container.clientHeight) ? (container.clientWidth / container.clientHeight) : 1.4;
        const portraitScale = aspect < 1 ? Math.min(1.5, 1 / Math.max(aspect, 0.58)) : 1;

        let targetCam = { x: 0, y: 38 * portraitScale, z: 48 * portraitScale };
        let targetLook = { x: 0, y: 0, z: 0 };

        if (type === 'iso') {
            targetCam = { x: 0, y: 38 * portraitScale, z: 48 * portraitScale };
            targetLook = { x: 0, y: 0, z: 0 };
        } else if (type === 'top') {
            targetCam = { x: 0.01, y: 65 * portraitScale, z: 0.01 };
            targetLook = { x: 0, y: 0, z: 0 };
        } else if (type === 'front') {
            targetCam = { x: 0, y: 10 * portraitScale, z: 32 * portraitScale };
            targetLook = { x: 0, y: 2, z: 0 };
        }

        smoothTween(camera.position, targetCam, 700);
        smoothTween(controls.target, targetLook, 700);
    }

    function toggleAutoRotate(btn) {
        if (!controls) return;
        isAutoRotating = !isAutoRotating;
        controls.autoRotate = isAutoRotating;
        controls.autoRotateSpeed = 1.2;
        if (btn) btn.classList.toggle('active', isAutoRotating);
    }

    function reset3DCamera() {
        setCameraView('iso', document.getElementById('btnViewIso'));
        if (isAutoRotating) toggleAutoRotate(document.getElementById('btnAutoRotate'));
    }

    function zoom3D(delta) {
        if (!camera) return;
        const factor = delta > 0 ? 1.15 : 0.85;
        const dir = new THREE.Vector3().subVectors(camera.position, controls ? controls.target : new THREE.Vector3());
        dir.multiplyScalar(factor);
        if (controls) {
            camera.position.copy(controls.target).add(dir);
        }
    }

    function set3DFilter(category, btn) {
        current3DFilter = category;
        document.querySelectorAll('.map-filter-btn, .fs-filter-chip').forEach(b => {
            if (b.getAttribute('data-filter-cat') === category) {
                b.classList.add('active');
            } else {
                b.classList.remove('active');
            }
        });

        Object.keys(boothMeshes).forEach(code => {
            const group = boothMeshes[code];
            const status = group.userData.status;
            const type = group.userData.type;

            let show = false;
            if (category === 'all') {
                show = true;
            } else if (category === 'kosong') {
                show = (status === 'Kosong');
            } else if (category === 'kecil' && type === 'kecil') {
                show = true;
            } else if (category === 'sedang' && type === 'sedang') {
                show = true;
            } else if (category === 'besar' && type === 'besar') {
                show = true;
            }

            group.traverse(child => {
                if (child.isMesh || child.isSprite) {
                    child.material.transparent = true;
                    smoothTween(child.material, { opacity: show ? 1.0 : 0.12 }, 250);
                }
            });
        });
    }

    function handleSlotSearch(e) {
        if (e.key === 'Enter') executeSlotSearch();
    }

    function executeSlotSearch() {
        const rawQuery = (document.getElementById('slotSearchInput').value || '').trim();
        if (!rawQuery) return;
        const qClean = rawQuery.replace(/\s+/g, '').toUpperCase();

        const matchedKey = Object.keys(boothMeshes).find(k => {
            const group = boothMeshes[k];
            const uData = group ? group.userData : {};
            const kClean = k.replace(/\s+/g, '').toUpperCase();
            if (kClean === qClean || kClean.includes(qClean)) return true;
            const tenantName = (uData.tenant_name || '').replace(/\s+/g, '').toUpperCase();
            return tenantName.includes(qClean);
        });

        if (matchedKey) {
            focusOnBooth(matchedKey);
            openSlotDetail(matchedKey);
        } else {
            alert('Slot atau tenant "' + rawQuery + '" tidak ditemukan di denah 3D.');
        }
    }

    function openSlotDetail(code) {
        const slot = mapData[code] || {};
        const boothGroup = boothMeshes[code];
        const uData = boothGroup ? boothGroup.userData : {};

        const isAvail = uData.status ? (uData.status === 'Kosong') : (slot.status === 'Kosong');
        const areaName = uData.area_name || slot.nama_area || (code.toUpperCase().startsWith('TK') ? 'Tenant Kecil' : (code.toUpperCase().startsWith('TS') ? 'Tenant Sedang' : 'Tenant Besar'));
        const boothSize = uData.size || slot.size || '2 x 2 m';
        const boothPrice = uData.price || slot.harga || 2000000;
        const boothDesc = uData.desc || slot.desc || '';

        lastOpenedSlotMeta = { code, areaName };

        document.getElementById('slotModalCode').innerText = code;
        document.getElementById('slotModalArea').innerText = areaName + ' - Pakuan Food Court';
        document.getElementById('slotModalSize').innerText = 'Ukuran: ' + boothSize;

        const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(boothPrice);
        document.getElementById('slotModalPrice').innerText = formattedPrice;

        const descBox = document.getElementById('slotModalDescBox');
        const descText = document.getElementById('slotModalDescText');
        if (descBox && descText) {
            if (boothDesc && boothDesc.trim() !== '') {
                descText.innerText = boothDesc;
                descBox.classList.remove('d-none');
            } else {
                descBox.classList.add('d-none');
            }
        }

        const tenantBox = document.getElementById('slotModalTenantBox');
        const tenantMenuBtn = document.getElementById('slotModalTenantMenuBtn');
        const tenantName = uData.tenant_name || (slot.tenant ? slot.tenant.nama_tenant : null);
        const tenantId = uData.tenant_id || (slot.tenant ? slot.tenant.id : null);
        const ownerName = uData.owner_name || (slot.tenant ? slot.tenant.nama_pemilik : null);
        const isOpen = uData.is_open !== undefined && uData.is_open !== null ? uData.is_open : (slot.tenant ? slot.tenant.is_buka : true);
        const tenantPhoto = uData.tenant_photo || (slot.tenant ? slot.tenant.foto_tenant : null);

        const imgElem = document.getElementById('slotModalImg');
        if (!isAvail && tenantPhoto) {
            const photoSrc = String(tenantPhoto).includes('/')
                ? ("{{ asset('storage') }}/" + String(tenantPhoto).replace(/^\/+/, ''))
                : ("{{ asset('storage/foto_tenant') }}/" + tenantPhoto);
            imgElem.src = photoSrc;
            imgElem.onerror = function() {
                this.src = code.toUpperCase().startsWith('TK') ? "{{ asset('images/tk/tk1.jpeg') }}" : (code.toUpperCase().startsWith('TS') ? "{{ asset('images/ts/ts7.jpg') }}" : "{{ asset('images/tb/tb9.jpg') }}");
            };
        } else if (code.toUpperCase().startsWith('TK') || uData.type === 'kecil') {
            imgElem.src = "{{ asset('images/tk/tk1.jpeg') }}";
        } else if (code.toUpperCase().startsWith('TS') || uData.type === 'sedang') {
            imgElem.src = "{{ asset('images/ts/ts7.jpg') }}";
        } else {
            imgElem.src = "{{ asset('images/tb/tb9.jpg') }}";
        }

        const badgeElem = document.getElementById('slotModalBadge');
        const headerElem = document.getElementById('slotModalHeader');
        const waBtn = document.getElementById('slotModalWaBtn');
        const proposalBtn = document.getElementById('slotModalProposalBtn');

        if (isAvail) {
            badgeElem.className = 'badge bg-white text-success fw-bold px-3 py-1 rounded-pill mb-2';
            badgeElem.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>SLOT TERSEDIA (SIAP DISEWA)';
            headerElem.style.background = 'linear-gradient(135deg, #059669 0%, #10b981 100%)';

            const waMessage = encodeURIComponent(`Halo Admin Pakuan Food Court, saya tertarik untuk menyewa Slot ${code} (${areaName}). Apakah slot ini masih tersedia?`);
            waBtn.href = `https://wa.me/6281398082771?text=${waMessage}`;
            waBtn.style.display = 'flex';
            if (proposalBtn) proposalBtn.style.display = 'block';
            if (tenantBox) tenantBox.classList.add('d-none');
            if (tenantMenuBtn) {
                tenantMenuBtn.classList.add('d-none');
                tenantMenuBtn.classList.remove('d-flex');
            }
        } else {
            badgeElem.className = 'badge bg-secondary text-white fw-bold px-3 py-1 rounded-pill mb-2';
            badgeElem.innerHTML = '<i class="bi bi-lock-fill me-1"></i>SLOT SUDAH TERISI';
            headerElem.style.background = 'linear-gradient(135deg, #475569 0%, #334155 100%)';
            waBtn.style.display = 'none';

            if (tenantName && tenantBox) {
                document.getElementById('slotModalTenantName').innerText = tenantName;
                document.getElementById('slotModalOwnerName').innerText = ownerName ? ('Pemilik: ' + ownerName) : '';
                const openBadge = document.getElementById('slotModalOpenBadge');
                if (openBadge) {
                    openBadge.className = isOpen ? 'badge bg-success rounded-pill px-2 py-1' : 'badge bg-danger rounded-pill px-2 py-1';
                    openBadge.innerText = isOpen ? 'Sedang Buka' : 'Tutup';
                }
                tenantBox.classList.remove('d-none');
            } else if (tenantBox) {
                tenantBox.classList.add('d-none');
            }

            if (tenantId && tenantMenuBtn) {
                tenantMenuBtn.href = "{{ url('/tenant') }}/" + tenantId;
                tenantMenuBtn.classList.remove('d-none');
                tenantMenuBtn.classList.add('d-flex');
            } else if (tenantMenuBtn) {
                tenantMenuBtn.classList.add('d-none');
                tenantMenuBtn.classList.remove('d-flex');
            }
        }

        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('slotDetailModal'));
        modal.show();
    }

    function openProposalFromSlotModal() {
        const slotModalEl = document.getElementById('slotDetailModal');
        if (slotModalEl && typeof bootstrap !== 'undefined') {
            const inst = bootstrap.Modal.getInstance(slotModalEl);
            if (inst) inst.hide();
        }
        const select = document.getElementById('lokasi_diinginkan_select');
        if (select && lastOpenedSlotMeta) {
            const prefix = (lastOpenedSlotMeta.code || '').split(' ')[0].toUpperCase();
            const areaLower = (lastOpenedSlotMeta.areaName || '').toLowerCase();
            for (let i = 0; i < select.options.length; i++) {
                const opt = select.options[i];
                if ((opt.dataset.kode && opt.dataset.kode === prefix) ||
                    (areaLower && opt.value.toLowerCase().includes(areaLower))) {
                    select.selectedIndex = i;
                    break;
                }
            }
        }
        setTimeout(() => {
            const proposalModalEl = document.getElementById('modalFormulirProposal');
            if (proposalModalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(proposalModalEl).show();
            }
        }, 220);
    }

    async function syncLiveFloorPlan(manual = false) {
        const btn = document.getElementById('btnRefresh3DMap');
        const badge = document.getElementById('liveSyncBadge');
        if (manual && btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        }
        try {
            const res = await fetch("{{ route('api.denah.layout') }}", {
                headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' }
            });
            const json = await res.json();
            if (json && json.status === 'success' && json.data) {
                const prevUpdatedAt = floorPlanConfig ? floorPlanConfig.updated_at : null;
                floorPlanConfig = json.data;
                if (manual || prevUpdatedAt !== json.data.updated_at) {
                    buildDynamicFoodCourt3D();
                }
                if (badge) {
                    badge.innerHTML = '<span class="avail-pulse-dot flex-shrink-0"></span><span>Sinkron Live 3D Builder Admin</span>';
                }
            }
        } catch (err) {
            console.warn('Live sync denah 3D gagal:', err);
        } finally {
            if (manual && btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> <span class="d-none d-xl-inline">Sync</span>';
            }
        }
    }

    function onWindowResize() {
        if (!container || !renderer || !camera) return;
        const width = container.clientWidth || 900;
        const height = container.clientHeight || 640;
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize(width, height);
    }

    function animate(time) {
        requestAnimationFrame(animate);

        const now = time || performance.now();
        const dt = Math.min((now - publicLastFrameTime) / 1000, 0.1);
        publicLastFrameTime = now;

        updateActiveTweens();
        if (showPublicPedestrians && publicPedestrians.length > 0) {
            updatePublicWalkingPedestrians(dt, now * 0.001);
        }
        if (controls) controls.update();

        const elapsedTime = now * 0.003;
        floatingDiamonds.forEach((crystal, idx) => {
            crystal.rotation.y = elapsedTime + idx;
            crystal.position.y = 2.8 + Math.sin(elapsedTime * 2 + idx) * 0.2;
        });

        if (renderer && scene && camera) {
            renderer.render(scene, camera);
        }
    }

    function startThreeEngine() {
        if (typeof THREE !== 'undefined' && document.getElementById('threeDCanvas')) {
            initThreeDWorld();
            setInterval(() => syncLiveFloorPlan(false), 20000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) syncLiveFloorPlan(false);
            });
        } else {
            setTimeout(startThreeEngine, 40);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startThreeEngine);
    } else {
        startThreeEngine();
    }
</script>
