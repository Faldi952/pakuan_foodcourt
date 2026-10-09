@extends('landing.layout')
@section('title', 'Info Sewa Kios - Pakuan Food Court')

@section('content')

    {{-- 1. LOGIC PENGHITUNG --}}
    @php
        $totalAllSlots = 0;
        $totalAvailable = 0;
        $areaStats = [];

        $hargaKecil = null;
        $hargaSedang = null;
        $hargaBesar = null;

        foreach ($occupancyData as $index => $area) {
            $availableInArea = collect($area['slots'])->where('status', 'Kosong')->count();
            $totalInArea = count($area['slots']);
            $totalAllSlots += $totalInArea;
            $totalAvailable += $availableInArea;

            $areaStats[] = [
                'index' => $index,
                'name' => $area['nama_area'],
                'available' => $availableInArea,
                'total' => $totalInArea,
            ];

            // Extract price for each tenant type
            $areaNameLower = strtolower($area['nama_area']);
            if (str_contains($areaNameLower, 'kecil')) {
                $hargaKecil = $area['harga'];
            } elseif (str_contains($areaNameLower, 'sedang') || str_contains($areaNameLower, 'booth sedang')) {
                $hargaSedang = $area['harga'];
            } elseif (str_contains($areaNameLower, 'besar') || str_contains($areaNameLower, 'booth besar')) {
                $hargaBesar = $area['harga'];
            }
        }
    @endphp

    <!-- Header Section 3D -->
    <div class="sewa-header-3d">
        <div class="header-grid-bg"></div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="header-content text-center reveal">
                <span class="sewa-badge">
                    <i class="bi bi-map me-2"></i>Denah Slot Real-Time
                </span>
                <h1 class="sewa-title-script" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(3rem, 7vw, 4.8rem);">
                    Info <span style="font-family: 'Playfair Display', serif; font-style: italic; font-weight: 500; color: #ffe084; text-transform: none;">Sewa</span>
                </h1>
                <p class="sewa-subtitle">
                    Cek status ketersediaan kios dan stand secara real-time. Klik statistik di bawah untuk langsung menuju
                    lokasi.
                </p>
            </div>
        </div>
        <div class="header-orb orb-s1"></div>
        <div class="header-orb orb-s2"></div>
    </div>

    <!-- 2. STATS SECTION 3D -->
    <div class="stats-section-3d">
        <div class="container">
            <div class="row g-4 justify-content-center">

                <div class="col-md-4 reveal-3d">
                    <div class="stat-card-3d highlight-card-3d hover-pointer" onclick="scrollToFirstAvailable()">
                        <div class="stat-bg-icon"><i class="bi bi-shop-window"></i></div>
                        <div class="stat-info">
                            <h3>{{ $totalAvailable }}</h3>
                            <p>Slot Masih Kosong <i class="bi bi-arrow-down-circle ms-2" style="font-size: 0.8em"></i></p>
                        </div>
                        <div class="progress-bar-3d">
                            <div class="progress-fill-3d"
                                style="width: {{ ($totalAvailable / ($totalAllSlots > 0 ? $totalAllSlots : 1)) * 100 }}%">
                            </div>
                        </div>
                        <div class="click-hint-3d">Klik untuk lihat slot</div>
                    </div>
                </div>

                <div class="col-md-8 reveal-3d" style="transition-delay: 0.15s;">
                    <div class="stat-card-3d detail-card-3d">
                        <h5 class="mb-3 fw-bold text-dark-bold"><i class="bi bi-geo-alt-fill me-2"
                                style="color: #5116d0;"></i>Pilih Area:</h5>
                        <div class="row g-3">
                            @foreach ($areaStats as $stat)
                                <div class="col-sm-6">
                                    <div class="area-mini-stat-3d hover-pointer {{ $stat['available'] > 0 ? 'area-avail' : 'area-full' }}"
                                        onclick="scrollToArea('area-{{ $stat['index'] }}')">
                                        <span class="fw-bold text-dark-bold">{{ $stat['name'] }}</span>
                                        <span
                                            class="area-count-badge {{ $stat['available'] > 0 ? 'count-avail' : 'count-full' }}">
                                            {{ $stat['available'] }} Kosong
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 🗺️ 3. PETA DENAH 3D INTERAKTIF PAKUAN FOOD COURT                        --}}
    {{-- ========================================================================= --}}
    @php
        // Mapping koordinat titik booth (%) di atas gambar denah
        $slotCoordinates = [
            // Tenant Kecil (TK 01 - 18)
            'TK 01' => ['x' => 66.8, 'y' => 15.2, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 02' => ['x' => 66.8, 'y' => 20.6, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 03' => ['x' => 66.8, 'y' => 26.0, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 04' => ['x' => 66.8, 'y' => 31.4, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 05' => ['x' => 66.8, 'y' => 36.8, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 06' => ['x' => 66.8, 'y' => 42.2, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 07' => ['x' => 66.8, 'y' => 47.6, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 08' => ['x' => 66.8, 'y' => 53.0, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 09' => ['x' => 66.8, 'y' => 58.4, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 10' => ['x' => 66.8, 'y' => 63.8, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 11' => ['x' => 66.8, 'y' => 69.2, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 12' => ['x' => 66.8, 'y' => 74.6, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 13' => ['x' => 66.8, 'y' => 75.2, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 14' => ['x' => 66.8, 'y' => 80.6, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 15' => ['x' => 8.5,  'y' => 67.5, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 16' => ['x' => 8.5,  'y' => 58.5, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 17' => ['x' => 8.5,  'y' => 35.5, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 18' => ['x' => 8.5,  'y' => 26.5, 'type' => 'kecil', 'size' => '2 x 2 m'],

            // Tenant Sedang (TS 01 - 14)
            'TS 01' => ['x' => 50.0, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 02' => ['x' => 44.6, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 03' => ['x' => 39.2, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 04' => ['x' => 33.8, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 05' => ['x' => 28.4, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 06' => ['x' => 23.0, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 07' => ['x' => 55.5, 'y' => 77.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 08' => ['x' => 50.5, 'y' => 77.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 09' => ['x' => 42.6, 'y' => 67.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 10' => ['x' => 36.8, 'y' => 67.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 11' => ['x' => 31.0, 'y' => 67.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 12' => ['x' => 25.2, 'y' => 67.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 13' => ['x' => 18.5, 'y' => 77.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 14' => ['x' => 12.8, 'y' => 77.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],

            // Tenant Besar (TB 01 - 08)
            'TB 01' => ['x' => 19.8, 'y' => 46.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 02' => ['x' => 19.8, 'y' => 54.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 03' => ['x' => 19.8, 'y' => 61.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 04' => ['x' => 51.5, 'y' => 64.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 05' => ['x' => 51.5, 'y' => 26.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 06' => ['x' => 55.5, 'y' => 77.2, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 07' => ['x' => 51.5, 'y' => 58.0, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 08' => ['x' => 51.5, 'y' => 35.8, 'type' => 'besar', 'size' => '3 x 3 m'],
        ];

        // Sinkronisasi data real-time dari database ke map
        $mapSlotsData = [];
        foreach ($occupancyData as $area) {
            foreach ($area['slots'] as $s) {
                $code = trim($s['kode_slot']);
                $coords = $slotCoordinates[$code] ?? null;
                $mapSlotsData[$code] = [
                    'kode'      => $code,
                    'status'    => $s['status'], // 'Kosong' atau 'Terisi'
                    'nama_area' => $area['nama_area'],
                    'harga'     => $area['harga'] ?? 0,
                    'tenant'    => $s['tenant'] ?? null,
                    'x'         => $coords ? $coords['x'] : 50,
                    'y'         => $coords ? $coords['y'] : 50,
                    'type'      => $coords ? $coords['type'] : 'sedang',
                    'size'      => $coords ? $coords['size'] : '2.5 x 2.5 m',
                ];
            }
        }
    @endphp

    <div class="interactive-map-section py-5 position-relative" id="denah-3d-section">
        <div class="container">
            <div class="text-center mb-4 reveal">
                <span class="sewa-badge">
                    <i class="bi bi-box-fill me-2"></i>Full 3D Real-Time World
                </span>
                <h2 class="fw-bold text-dark-bold mb-2">Denah 3D Interaktif Pakuan Food Court</h2>
                <p class="text-muted" style="max-width: 680px; margin: 0 auto;">
                    Eksplorasi miniatur 3D Pakuan Food Court secara bebas <strong>360 derajat</strong>. Anda bisa <strong>memutar kamera</strong>, <strong>zoom dekat</strong>, dan <strong>klik kios yang menyala hijau</strong> untuk informasi sewa.
                </p>
            </div>

            <!-- Toolbar Kontrol Peta -->
            <div class="map-toolbar-card mb-3 p-3 reveal-3d">
                <div class="row g-3 align-items-center justify-content-between">
                    <!-- Filter Status & Kategori -->
                    <div class="col-lg-7">
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <span class="small fw-bold text-muted me-1"><i class="bi bi-funnel-fill me-1"></i>Filter:</span>
                            <button type="button" class="map-filter-btn active" onclick="set3DFilter('all', this)">
                                Semua Booth
                            </button>
                            <button type="button" class="map-filter-btn filter-avail-btn" onclick="set3DFilter('kosong', this)">
                                <span class="avail-pulse-dot"></span> Hanya Yang Kosong
                            </button>
                            <button type="button" class="map-filter-btn" onclick="set3DFilter('kecil', this)">
                                TK (Kecil)
                            </button>
                            <button type="button" class="map-filter-btn" onclick="set3DFilter('sedang', this)">
                                TS (Sedang)
                            </button>
                            <button type="button" class="map-filter-btn" onclick="set3DFilter('besar', this)">
                                TB (Besar)
                            </button>
                        </div>
                    </div>

                    <!-- Quick Search Slot -->
                    <div class="col-lg-5">
                        <div class="d-flex gap-2">
                            <div class="input-group input-group-sm map-search-box">
                                <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                                <input type="text" id="slotSearchInput" class="form-control border-start-0" placeholder="Cari kode slot (misal: TK 05)..." onkeyup="handleSlotSearch(event)">
                                <button class="btn btn-primary btn-sm px-3" type="button" onclick="executeSlotSearch()">Cari</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3D WebGL Canvas Container -->
            <div class="map-viewer-wrapper reveal-3d" id="mapViewerContainer">
                
                <!-- Floating 3D Preset Camera & Navigation Controls -->
                <div class="map-floating-controls">
                    <!-- Camera Angle Presets -->
                    <div class="control-group-3d">
                        <button type="button" class="ctrl-btn active" id="btnViewIso" title="Sudut Isometrik 3D" onclick="setCameraView('iso', this)">
                            <i class="bi bi-box"></i> <span>3D</span>
                        </button>
                        <button type="button" class="ctrl-btn" id="btnViewTop" title="Sudut Atas (Top-Down)" onclick="setCameraView('top', this)">
                            <i class="bi bi-grid-3x3"></i> <span>TOP</span>
                        </button>
                        <button type="button" class="ctrl-btn" id="btnViewFront" title="Sudut Pintu Masuk" onclick="setCameraView('front', this)">
                            <i class="bi bi-door-open"></i> <span>DOOR</span>
                        </button>
                    </div>

                    <!-- Rotate & Auto-Tour -->
                    <div class="control-group-3d">
                        <button type="button" class="ctrl-btn" id="btnAutoRotate" title="Putar Otomatis 360°" onclick="toggleAutoRotate(this)">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                        <button type="button" class="ctrl-btn" title="Reset Pandangan" onclick="reset3DCamera()">
                            <i class="bi bi-arrows-fullscreen"></i>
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
                    <i class="bi bi-mouse me-1"></i> Klik & seret mouse untuk putar 360° • Scroll untuk zoom • Klik booth untuk detail sewa
                </div>

                <!-- 3D Canvas Element -->
                <div class="webgl-canvas-container" id="webglContainer">
                    <canvas id="threeDCanvas"></canvas>
                </div>

                <!-- Bottom Legend On Map -->
                <div class="map-overlay-legend">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="d-flex align-items-center gap-1">
                            <span class="legend-indicator legend-green"></span>
                            <span class="small fw-semibold text-white">Menyala Hijau = KOSONG (Siap Disewa)</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <span class="legend-indicator legend-gray"></span>
                            <span class="small fw-semibold text-white">Kayu / Gelap = TERISI</span>
                        </div>
                        <div class="ms-auto d-none d-md-block text-white-50 small">
                            <i class="bi bi-cursor me-1"></i>Klik booth mana saja untuk inspeksi dekat
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL BOOTH DARI DENAH 3D -->
    <div class="modal fade" id="slotDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-3d border-0 overflow-hidden shadow-2xl">
                <div class="modal-header border-0 text-white p-4" id="slotModalHeader" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                    <div>
                        <span class="badge bg-white text-success fw-bold px-3 py-1 rounded-pill mb-2" id="slotModalBadge">
                            <i class="bi bi-check-circle-fill me-1"></i>SLOT TERSEDIA
                        </span>
                        <h3 class="modal-title fw-black m-0" id="slotModalCode">TK 01</h3>
                        <p class="m-0 small text-white-50" id="slotModalArea">Tenant Kecil - Pakuan Food Court</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Foto Preview Kategori -->
                    <div class="slot-preview-img-box mb-3 rounded-3 overflow-hidden position-relative" style="height: 180px; background: #0f172a;">
                        <img id="slotModalImg" src="{{ asset('images/tk/tk1.jpeg') }}" alt="Preview Tenant" style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="slot-preview-overlay">
                            <span class="badge bg-dark bg-opacity-75 text-white" id="slotModalSize">Ukuran 2 x 2 m</span>
                        </div>
                    </div>

                    <!-- Pricing Box -->
                    <div class="p-3 rounded-3 mb-3" style="background: rgba(16, 185, 129, 0.08); border: 1px dashed rgba(16, 185, 129, 0.3);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Harga Sewa Bulanan</small>
                                <span class="h4 fw-bold text-success m-0" id="slotModalPrice">Rp 2.000.000</span>
                                <small class="text-muted"> / bulan</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success bg-opacity-25 text-success px-2 py-1 rounded">Termasuk Listrik & Air</span>
                            </div>
                        </div>
                    </div>

                    <!-- Fasilitas List -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2 text-dark-bold small"><i class="bi bi-stars text-warning me-1"></i> Fasilitas Termasuk:</h6>
                        <div class="row g-2 small" id="slotModalFacilities">
                            <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Listrik & Air Bersih</div>
                            <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Meja & Wastafel</div>
                            <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Kebersihan & Sampah</div>
                            <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Fasilitas WiFi Gratis</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2" id="slotModalActions">
                        <a href="#" id="slotModalWaBtn" target="_blank" class="btn btn-success py-2 fw-bold d-flex align-items-center justify-content-center gap-2 rounded-pill shadow">
                            <i class="bi bi-whatsapp"></i> Ajukan Sewa via WhatsApp
                        </a>
                        <a href="{{ route('home') }}#form-proposal" class="btn btn-outline-primary py-2 fw-semibold rounded-pill">
                            <i class="bi bi-file-earmark-text me-1"></i> Isi Formulir Proposal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. GALERI FOTO TENANT 3D (Kategori Tenant) -->
    <div class="gallery-section-3d">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="sewa-badge"><i class="bi bi-images me-2"></i>Galeri</span>
                <h2 class="fw-bold text-dark-bold">Kategori Tenant</h2>
                <p class="text-muted">Klik pada kategori tenant untuk melihat galeri foto detail.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 reveal-3d">
                    <div class="gallery-card-3d hover-pointer tilt-card" onclick="openGallery('kecil')">
                        <div class="gallery-img-3d">
                            <img src="{{ asset('images/tk/tk1.jpeg') }}" alt="Tenant Kecil">
                            <div class="gallery-size-badge bg-info">Kecil (2x2m)</div>
                            <div class="gallery-overlay-3d">
                                <i class="bi bi-images"></i> Lihat Galeri
                            </div>
                        </div>
                        <div class="gallery-info-3d">
                            <h5 class="fw-bold text-dark-bold">Tenant KECIL</h5>
                            <p class="mb-3 text-muted small">Dikhususkan untuk minuman atau snack ringan.</p>
                            
                            <!-- Spesifikasi -->
                            <div class="tenant-specs text-start mb-3" style="font-size: 0.85rem; border-top: 1px solid rgba(81,22,208,0.1); padding-top: 10px; display: flex; flex-direction: column; gap: 4px;">
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Tersedia meja tenant</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Wastafel pencuci piring</div>
                                <div class="spec-item fw-bold" style="color: #5116d0 !important;"><i class="bi bi-plus-circle-fill me-1" style="color: #5116d0 !important;"></i> Include: Air, listrik, wifi, sampah</div>
                            </div>

                            <div class="mt-2 pt-2" style="border-top: 1px solid rgba(81, 22, 208, 0.1);">
                                <span class="d-block text-muted small uppercase tracking-wider mb-1" style="font-size: 0.75rem; font-weight: 700;">Harga Sewa</span>
                                <span class="fw-bold" style="font-size: 1.25rem; color: #059669; font-family: 'Space Grotesk', sans-serif;">
                                    @if($hargaKecil)
                                        Rp {{ number_format($hargaKecil, 0, ',', '.') }}<span style="font-size: 0.75rem; color: #475569; font-weight: normal;"> / bln</span>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 reveal-3d" style="transition-delay: 0.15s;">
                    <div class="gallery-card-3d hover-pointer tilt-card" onclick="openGallery('sedang')">
                        <div class="gallery-img-3d">
                            <img src="{{ asset('images/ts/ts7.jpg') }}" alt="Tenant Sedang">
                            <div class="gallery-size-badge" style="background: #5116d0;">Sedang (2.5x2.5m)</div>
                            <div class="gallery-overlay-3d">
                                <i class="bi bi-images"></i> Lihat Galeri
                            </div>
                        </div>
                        <div class="gallery-info-3d">
                            <h5 class="fw-bold text-dark-bold">Tenant Sedang / Booth</h5>
                            <p class="mb-3 text-muted small">Dikhususkan untuk makanan berat.</p>
                            
                            <!-- Spesifikasi -->
                            <div class="tenant-specs text-start mb-3" style="font-size: 0.85rem; border-top: 1px solid rgba(81,22,208,0.1); padding-top: 10px; display: flex; flex-direction: column; gap: 4px;">
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Tersedia meja tenant</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Wastafel pencuci piring</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Meja kompor</div>
                                <div class="spec-item fw-bold" style="color: #5116d0 !important;"><i class="bi bi-plus-circle-fill me-1" style="color: #5116d0 !important;"></i> Include: Air, listrik, wifi, sampah</div>
                            </div>

                            <div class="mt-2 pt-2" style="border-top: 1px solid rgba(81, 22, 208, 0.1);">
                                <span class="d-block text-muted small uppercase tracking-wider mb-1" style="font-size: 0.75rem; font-weight: 700;">Harga Sewa</span>
                                <span class="fw-bold" style="font-size: 1.25rem; color: #059669; font-family: 'Space Grotesk', sans-serif;">
                                    @if($hargaSedang)
                                        Rp {{ number_format($hargaSedang, 0, ',', '.') }}<span style="font-size: 0.75rem; color: #475569; font-weight: normal;"> / bln</span>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 reveal-3d" style="transition-delay: 0.3s;">
                    <div class="gallery-card-3d hover-pointer tilt-card" onclick="openGallery('besar')">
                        <div class="gallery-img-3d">
                            <img src="{{ asset('images/tb/tb9.jpg') }}" alt="Tenant Besar">
                            <div class="gallery-size-badge" style="background: #f59e0b;">Besar (3x3m)</div>
                            <div class="gallery-overlay-3d">
                                <i class="bi bi-images"></i> Lihat Galeri
                            </div>
                        </div>
                        <div class="gallery-info-3d">
                            <h5 class="fw-bold text-dark-bold">Tenant Besar / Booth</h5>
                            <p class="mb-3 text-muted small">Space luas untuk operasional penuh.</p>
                            
                            <!-- Spesifikasi -->
                            <div class="tenant-specs text-start mb-3" style="font-size: 0.85rem; border-top: 1px solid rgba(81,22,208,0.1); padding-top: 10px; display: flex; flex-direction: column; gap: 4px;">
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Tersedia meja tenant</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Wastafel pencuci piring</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Meja kompor</div>
                                <div class="spec-item fw-bold" style="color: #5116d0 !important;"><i class="bi bi-plus-circle-fill me-1" style="color: #5116d0 !important;"></i> Include: Air, listrik, wifi, sampah</div>
                            </div>

                            <div class="mt-2 pt-2" style="border-top: 1px solid rgba(81, 22, 208, 0.1);">
                                <span class="d-block text-muted small uppercase tracking-wider mb-1" style="font-size: 0.75rem; font-weight: 700;">Harga Sewa</span>
                                <span class="fw-bold" style="font-size: 1.25rem; color: #059669; font-family: 'Space Grotesk', sans-serif;">
                                    @if($hargaBesar)
                                        Rp {{ number_format($hargaBesar, 0, ',', '.') }}<span style="font-size: 0.75rem; color: #475569; font-weight: normal;"> / bln</span>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. RULES & PROMO 3D -->
    <div class="rules-section-3d">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7 reveal-3d">
                    <div class="rules-card-3d">
                        <h3 class="rules-title-3d"><i class="bi bi-clipboard-check me-2"
                                style="color: var(--primary-light);"></i>Syarat & Ketentuan Sewa</h3>
                        <ul class="rules-list-3d">
                            <li>
                                <div class="rule-icon"><i class="bi bi-1-circle-fill"></i></div>
                                <div><strong>Mengisi Formulir Proposal</strong>
                                    <p>Calon penyewa wajib mengisi formulir proposal secara lengkap dan benar.</p>
                                </div>
                            </li>
                            <li>
                                <div class="rule-icon"><i class="bi bi-2-circle-fill"></i></div>
                                <div><strong>Menu Unik & Berbeda</strong>
                                    <p>Menu tidak boleh sama dengan yang sudah ada di Pakuan Food Court.</p>
                                </div>
                            </li>
                            <li>
                                <div class="rule-icon"><i class="bi bi-3-circle-fill"></i></div>
                                <div><strong>Pemisahan Menu</strong>
                                    <p>Dalam satu tenant, makanan dan minuman wajib terjual terpisah.</p>
                                </div>
                            </li>
                            <li>
                                <div class="rule-icon"><i class="bi bi-4-circle-fill"></i></div>
                                <div><strong>Pembayaran Deposit</strong>
                                    <p>Pembayaran deposit wajib sebesar 2 kali harga sewa di awal sewa.</p>
                                </div>
                            </li>
                        </ul>
                        <a href="{{ route('home') }}#form-proposal" class="btn-rules-3d">
                            <i class="bi bi-file-earmark-text me-2"></i>Kirim Proposal Sekarang
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 reveal-3d" style="transition-delay: 0.15s;">
                    <div class="promo-card-3d tilt-card">
                        <div class="promo-badge-3d">HOT DEAL</div>
                        <div class="promo-content-3d">
                            <h2 class="promo-title-3d">Diskon 25%</h2>
                            <p class="promo-desc-3d">Libur mahasiswa & Bulan Puasa</p>
                            <hr class="promo-divider-3d">
                            <div class="promo-features-3d">
                                <span><i class="bi bi-check-lg"></i> Hemat Operasional</span>
                                <span><i class="bi bi-check-lg"></i> Modal Ringan</span>
                            </div>
                        </div>
                        <div class="promo-glow"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TRIGGER SECTION: DUAL EXPLORERS -->
    <div class="menu-dual-explorers py-5">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <!-- EXPLORER 1: ACTIVE MENUS -->
                <div class="col-md-6 reveal-3d">
                    <div class="explorer-card explorer-active" data-bs-toggle="modal" data-bs-target="#activeMenuModal">
                        <div class="explorer-header">
                            <div class="explorer-icon"><i class="bi bi-shop"></i></div>
                            <div class="explorer-count-badge">{{ count($activeMenus) }} Menu</div>
                        </div>
                        <div class="explorer-body">
                            <h3>Menu Tenant Aktif</h3>
                            <p>Data inventori kuliner yang saat ini mengisi slot di Pakuan Food Court. Cek kesini agar menu Anda tidak bentrok dengan tenant lain.</p>
                        </div>
                        <div class="explorer-footer">
                            <span class="explorer-btn-text">Eksplorasi Katalog</span>
                            <i class="bi bi-arrow-right-short text-main"></i>
                        </div>
                    </div>
                </div>

                <!-- EXPLORER 2: RECOMMENDED MENUS -->
                <div class="col-md-6 reveal-3d" style="transition-delay: 0.15s;">
                    <div class="explorer-card explorer-recommended" data-bs-toggle="modal" data-bs-target="#recommendedMenuModal">
                        <div class="explorer-header">
                            <div class="explorer-icon"><i class="bi bi-lightning-charge"></i></div>
                            <div class="explorer-count-badge">{{ count($recommendedMenus) }} Menu</div>
                        </div>
                        <div class="explorer-body">
                            <h3>Menu Rekomendasi</h3>
                            <p>Kumpulan menu legendaris dari mantan tenant yang sukses. Referensi tepat untuk Anda yang ingin menghidupkan kembali menu favorit pelanggan.</p>
                        </div>
                        <div class="explorer-footer">
                            <span class="explorer-btn-text">Lihat Pilihan</span>
                            <i class="bi bi-arrow-right-short text-main"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <div class="d-inline-block p-3 rounded-pill glass-card border-none px-4">
                    <p class="mb-0 text-muted small"><i class="bi bi-info-circle me-2 text-primary"></i> <strong>Tips:</strong> Proposal dengan menu unik memiliki peluang persetujuan 90% lebih tinggi.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 1: ACTIVE MENUS -->
    <div class="modal fade" id="activeMenuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-3d border-0 overflow-hidden border-active">
                <div class="modal-header border-0 p-4">
                    <div class="flex-grow-1">
                        <h4 class="modal-title fw-black text-white uppercase tracking-tighter">Menu Saat Ini</h4>
                        <p class="text-muted small mb-0">Total {{ count($activeMenus) }} menu dipegang oleh tenant aktif</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('download.menu.aktif') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 py-2" style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
                            <i class="bi bi-download me-1"></i> PDF
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="px-4 mb-3">
                    <div class="search-wrapper-3d">
                        <i class="bi bi-search search-icon-3d"></i>
                        <input type="text" class="search-input-3d" placeholder="Cari nama menu aktif..." onkeyup="filterMenus(this, 'active-list')">
                    </div>
                </div>
                <div class="modal-body p-4 pt-0">
                    <div class="menu-grid-reference" id="active-list">
                        @forelse($activeMenus as $name)
                            <div class="reference-chip active-chip">
                                {{ $name }}
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted italic">Tidak ada menu aktif yang terekam.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: RECOMMENDED MENUS -->
    <div class="modal fade" id="recommendedMenuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-3d border-0 overflow-hidden border-recommended">
                <div class="modal-header border-0 p-4">
                    <div class="flex-grow-1">
                        <h4 class="modal-title fw-black text-warning uppercase tracking-tighter">Ide Menu Rekomendasi</h4>
                        <p class="text-muted small mb-0">Referensi {{ count($recommendedMenus) }} menu potensial</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('download.menu.rekomendasi') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 py-2" style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
                            <i class="bi bi-download me-1"></i> PDF
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="px-4 mb-3">
                    <div class="search-wrapper-3d search-amber">
                        <i class="bi bi-search search-icon-3d"></i>
                        <input type="text" class="search-input-3d" placeholder="Cari ide menu rekomendasi..." onkeyup="filterMenus(this, 'recommended-list')">
                    </div>
                </div>
                <div class="modal-body p-4 pt-0">
                    <div class="alert alert-warning bg-warning bg-opacity-10 border-warning border-opacity-20 text-warning-light small mb-4">
                        <i class="bi bi-star-fill me-2"></i> <strong>Peluang Emas:</strong> Daftar ini berisi menu yang pernah sukses namun tenantnya sudah keluar. Sangat disarankan untuk diajukan kembali dalam proposal Anda!
                    </div>
                    <div class="menu-grid-reference" id="recommended-list">
                        @forelse($recommendedMenus as $name)
                            <div class="reference-chip recommended-chip">
                                {{ $name }}
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted italic">Belum ada menu rekomendasi.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- 4. SLOT GRID SECTION 3D -->
    <div class="slot-section-3d">
        <div class="container">
            <div class="d-flex justify-content-center mb-5 reveal">
                <div class="legend-container-3d">
                    <div class="legend-item-3d">
                        <div class="legend-dot legend-dot-avail"></div>
                        <span>Tersedia</span>
                    </div>
                </div>
            </div>

            @foreach ($occupancyData as $index => $area)
                @php
                    $currentAreaStat = collect($areaStats)->firstWhere('name', $area['nama_area']);
                @endphp

                @if ($currentAreaStat['available'] > 0)
                    <div class="area-group-3d scroll-target reveal" id="area-{{ $index }}">
                        <div class="area-header-3d">
                            <div class="area-info-3d">
                                <div class="area-icon-3d">
                                    <i class="bi bi-building"></i>
                                </div>
                                <div>
                                    <h3 class="area-title-3d">{{ $area['nama_area'] }}</h3>
                                    <p class="area-subtitle-3d">{{ $currentAreaStat['available'] }} Slot Siap Disewa</p>
                                </div>
                            </div>
                            <div class="area-price-tag-3d">
                                <small>Harga Sewa</small>
                                <span class="price-amount-3d">Rp
                                    {{ number_format($area['harga'] ?? 0, 0, ',', '.') }}</span>
                                <small>/ Bulan</small>
                            </div>
                        </div>

                        <div class="row g-4">
                            @foreach ($area['slots'] as $slotIndex => $slot)
                                @if ($slot['status'] != 'Terisi')
                                    <div class="col-xl-3 col-lg-4 col-md-6">
                                        <div class="slot-card-3d target-slot-available tilt-card">
                                            <div class="available-icon-wrapper-3d">
                                                <div class="available-icon-3d"><i class="bi bi-shop-window"></i></div>
                                                <div class="icon-pulse-3d"></div>
                                                <div class="price-bubble-3d">
                                                    Rp {{ number_format(($area['harga'] ?? 0) / 1000, 0) }}rb
                                                </div>
                                            </div>

                                            <div class="slot-content-3d">
                                                <h5 class="available-title-3d">Siap Disewa</h5>
                                                <p class="available-code-3d">
                                                    Kode: <span class="code-highlight-3d">{{ $slot['kode_slot'] }}</span>
                                                </p>
                                                <p class="available-text-3d">
                                                    Posisi strategis di {{ $area['nama_area'] }}<br>
                                                    <span class="text-success fw-bold">Rp
                                                        {{ number_format($area['harga'] ?? 0, 0, ',', '.') }} /bln</span>
                                                </p>

                                                @php
                                                    $noHp = '6281398082771';
                                                    $pesan =
                                                        'Halo Admin, saya tertarik sewa slot ' .
                                                        $slot['kode_slot'] .
                                                        ' di area ' .
                                                        $area['nama_area'] .
                                                        '. Mohon infonya.';
                                                    $linkWa = 'https://wa.me/' . $noHp . '?text=' . urlencode($pesan);
                                                @endphp

                                                <a href="{{ $linkWa }}" target="_blank" class="btn-slot-3d">
                                                    <i class="bi bi-whatsapp"></i>
                                                    <span>Pilih Area</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            @if ($totalAvailable == 0)
                <div class="text-center py-5 reveal">
                    <i class="bi bi-calendar-x" style="font-size: 4rem; color: var(--text-secondary);"></i>
                    <h3 class="mt-3 text-muted">Mohon Maaf</h3>
                    <p class="text-muted">Saat ini seluruh slot tenant sedang penuh.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL GALERI FOTO -->
    <div class="modal fade" id="tenantGalleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-content-3d overflow-hidden border-0">
                <div class="modal-header border-0 position-absolute w-100 modal-gallery-header">
                    <h5 class="modal-title fw-bold" id="galleryTitle">Detail Tenant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="carouselTenant" class="carousel slide" data-bs-ride="false">
                        <div class="carousel-inner" id="carouselInner"></div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselTenant"
                            data-bs-slide="prev" style="z-index: 11; width: 10%;">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselTenant"
                            data-bs-slide="next" style="z-index: 11; width: 10%;">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-3 pb-4 d-flex justify-content-center modal-gallery-footer">
                    <p id="galleryDesc" class="m-0 small text-center">Keterangan foto</p>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPTS --}}
    <script>
        function scrollToFirstAvailable() {
            const mapSection = document.getElementById('denah-3d-section');
            if (mapSection) {
                mapSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                const filterKosongBtn = document.querySelector('.filter-avail-btn');
                if (filterKosongBtn) {
                    set3DFilter('kosong', filterKosongBtn);
                }
            } else {
                const firstSlot = document.querySelector('.target-slot-available');
                if (firstSlot) {
                    firstSlot.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                } else {
                    alert("Maaf, saat ini semua slot sedang penuh.");
                }
            }
        }

        function scrollToArea(elementId) {
            const element = document.getElementById(elementId);
            if (element) {
                const y = element.getBoundingClientRect().top + window.scrollY - 100;
                window.scrollTo({
                    top: y,
                    behavior: 'smooth'
                });
            }
        }

        const galleryData = {
            'kecil': {
                title: "Galeri Tipe Kecil (2x2m)",
                desc: "Contoh setup untuk booth minuman dan snack ringan.",
                images: [
                    "{{ asset('images/tk/tk1.jpeg') }}",
                    "{{ asset('images/tk/tk2.jpeg') }}",
                    "{{ asset('images/tk/tk3.jpeg') }}",
                    "{{ asset('images/tk/tk4.jpeg') }}",
                    "{{ asset('images/tk/tk5.jpeg') }}",
                ]
            },
            'sedang': {
                title: "Galeri Tipe Sedang (2.5x2.5m)",
                desc: "Area cukup luas untuk kompor dan persiapan makanan.",
                images: [
                    "{{ asset('images/ts/ts1.jpeg') }}",
                    "{{ asset('images/ts/ts2.jpg') }}",
                    "{{ asset('images/ts/ts3.jpeg') }}",
                    "{{ asset('images/ts/ts4.jpeg') }}",
                    "{{ asset('images/ts/ts5.jpeg') }}",
                    "{{ asset('images/ts/ts6.jpeg') }}",
                    "{{ asset('images/ts/ts7.jpg') }}",
                ]
            },
            'besar': {
                title: "Galeri Tipe Besar (3x3m)",
                desc: "Space maksimal untuk operasional kitchen penuh.",
                images: [
                    "{{ asset('images/tb/tb1.jpeg') }}",
                    "{{ asset('images/tb/tb2.jpeg') }}",
                    "{{ asset('images/tb/tb3.jpeg') }}",
                    "{{ asset('images/tb/tb4.jpeg') }}",
                    "{{ asset('images/tb/tb5.jpg') }}",
                    "{{ asset('images/tb/tb6.jpg') }}",
                    "{{ asset('images/tb/tb7.jpg') }}",
                    "{{ asset('images/tb/tb8.jpg') }}",
                    "{{ asset('images/tb/tb9.jpg') }}",
                ]
            }
        };

        function openGallery(type) {
            const data = galleryData[type];
            if (!data) return;
            document.getElementById('galleryTitle').innerText = data.title;
            document.getElementById('galleryDesc').innerText = data.desc;
            const carouselInner = document.getElementById('carouselInner');
            carouselInner.innerHTML = '';
            data.images.forEach((imgUrl, index) => {
                const isActive = index === 0 ? 'active' : '';
                carouselInner.innerHTML += `
                <div class="carousel-item ${isActive}">
                    <div class="gallery-image-wrapper">
                        <!-- Latar belakang yang diblur untuk efek sinematik elegan -->
                        <div class="gallery-image-blur" style="background-image: url('${imgUrl}')"></div>
                        <!-- Gambar aslinya -->
                        <img src="${imgUrl}" class="gallery-main-img" alt="Foto Tenant">
                    </div>
                </div>
            `;
            });
            const myModal = new bootstrap.Modal(document.getElementById('tenantGalleryModal'));
            myModal.show();
        }
    </script>

    {{-- THREE.JS & CONTROLS BUNDLE --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

    <script>
        // =========================================================================
        // 🚀 DYNAMIC 3D WEBGL ENGINE - PAKUAN FOOD COURT (ADMIN MAP SYNC)
        // =========================================================================
        const mapData = @json($mapSlotsData);
        const floorPlanConfig = @json($floorPlanData ?? []);

        let scene, camera, renderer, controls;
        let boothMeshes = {};
        let floatingDiamonds = [];
        let raycaster, mouse;
        let hoveredBooth = null;
        let isAutoRotating = false;

        const container = document.getElementById('webglContainer');
        const canvas = document.getElementById('threeDCanvas');

        // Smooth tween engine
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
            if (!container || !canvas || typeof THREE === 'undefined') return;

            const width = container.clientWidth || 900;
            const height = container.clientHeight || 640;

            // 1. Scene
            scene = new THREE.Scene();
            scene.background = new THREE.Color(0x0a0f1d);
            scene.fog = new THREE.FogExp2(0x0a0f1d, 0.012);

            // 2. Camera
            camera = new THREE.PerspectiveCamera(40, width / height, 0.5, 600);
            camera.position.set(0, 38, 48);

            // 3. High-Performance Renderer
            renderer = new THREE.WebGLRenderer({
                canvas: canvas,
                antialias: true,
                alpha: false,
                powerPreference: "high-performance"
            });
            renderer.setSize(width, height);
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;

            // 4. OrbitControls
            if (typeof THREE.OrbitControls !== 'undefined') {
                controls = new THREE.OrbitControls(camera, renderer.domElement);
                controls.enableDamping = true;
                controls.dampingFactor = 0.08;
                controls.maxPolarAngle = Math.PI / 2.05;
                controls.minDistance = 10;
                controls.maxDistance = 140;
                controls.target.set(0, 0, 0);
            }

            // 5. Lighting Setup
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.85);
            scene.add(ambientLight);

            const sunLight = new THREE.DirectionalLight(0xffffff, 1.2);
            sunLight.position.set(25, 45, 25);
            sunLight.castShadow = true;
            sunLight.shadow.mapSize.width = 1024;
            sunLight.shadow.mapSize.height = 1024;
            scene.add(sunLight);

            const purpleLight = new THREE.PointLight(0x6c47ff, 2, 70);
            purpleLight.position.set(-20, 15, -15);
            scene.add(purpleLight);

            const cyanLight = new THREE.PointLight(0x00d8ff, 1.8, 70);
            cyanLight.position.set(20, 15, 15);
            scene.add(cyanLight);

            // 6. Raycaster
            raycaster = new THREE.Raycaster();
            mouse = new THREE.Vector2();

            // 7. Build Dynamic World from Admin Floor Plan Layout
            buildDynamicFoodCourt3D();

            // 8. Listeners
            container.addEventListener('mousemove', onPointerMove, false);
            container.addEventListener('click', onPointerClick, false);
            window.addEventListener('resize', onWindowResize, false);

            animate();
        }

        function buildDynamicFoodCourt3D() {
            const gridWidth = (floorPlanConfig && floorPlanConfig.grid_width) ? floorPlanConfig.grid_width : 24;
            const gridHeight = (floorPlanConfig && floorPlanConfig.grid_height) ? floorPlanConfig.grid_height : 16;
            const tiles = (floorPlanConfig && Array.isArray(floorPlanConfig.tiles)) ? floorPlanConfig.tiles : [];

            const tileSize = 2.4;
            const offsetX = (gridWidth * tileSize) / 2;
            const offsetZ = (gridHeight * tileSize) / 2;

            // 1. Base Ground Floor & Border
            const floorGeo = new THREE.PlaneGeometry(gridWidth * tileSize + 10, gridHeight * tileSize + 10);
            const floorMat = new THREE.MeshStandardMaterial({
                color: 0x0f172a,
                roughness: 0.7,
                metalness: 0.2
            });
            const floor = new THREE.Mesh(floorGeo, floorMat);
            floor.rotation.x = -Math.PI / 2;
            floor.position.y = -0.02;
            floor.receiveShadow = true;
            scene.add(floor);

            // Decorative Boundary Frame
            const frameGeo = new THREE.BoxGeometry(gridWidth * tileSize + 10.5, 0.4, gridHeight * tileSize + 10.5);
            const frameMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.5 });
            const frame = new THREE.Mesh(frameGeo, frameMat);
            frame.position.y = -0.22;
            scene.add(frame);

            // Grid Lines Accent
            const gridHelper = new THREE.GridHelper(gridWidth * tileSize + 4, gridWidth, 0x5116d0, 0x1e293b);
            gridHelper.position.y = 0.01;
            scene.add(gridHelper);

            // 2. Shared Materials & Geometries
            const roadGeo = new THREE.BoxGeometry(tileSize * 0.96, 0.06, tileSize * 0.96);
            const roadMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.5 });

            const boothSmallGeo = new THREE.BoxGeometry(tileSize * 0.92, 1.8, tileSize * 0.92);
            const boothMedGeo = new THREE.BoxGeometry(tileSize * 0.94, 2.0, tileSize * 0.94);
            const boothLrgGeo = new THREE.BoxGeometry(tileSize * 0.96, 2.2, tileSize * 0.96);

            const tableGeo = new THREE.CylinderGeometry(0.65, 0.65, 0.7, 16);
            const tableMat = new THREE.MeshStandardMaterial({ color: 0x78350f, roughness: 0.6 });

            const stageGeo = new THREE.BoxGeometry(tileSize * 0.98, 0.5, tileSize * 0.98);
            const stageMat = new THREE.MeshStandardMaterial({ color: 0x9d174d, roughness: 0.4 });

            // 3. Render each tile from Admin Layout
            tiles.forEach(t => {
                const posX = (t.x * tileSize) - offsetX + (tileSize / 2);
                const posZ = (t.y * tileSize) - offsetZ + (tileSize / 2);

                if (t.type === 'road') {
                    const road = new THREE.Mesh(roadGeo, roadMat);
                    road.position.set(posX, 0.03, posZ);
                    road.receiveShadow = true;
                    scene.add(road);
                } else if (t.type === 'entrance') {
                    // Arch Gate
                    const gateGeo = new THREE.BoxGeometry(tileSize * 0.96, 2.6, 0.4);
                    const gateMat = new THREE.MeshStandardMaterial({ color: 0x059669, roughness: 0.3, emissive: 0x059669, emissiveIntensity: 0.2 });
                    const gate = new THREE.Mesh(gateGeo, gateMat);
                    gate.position.set(posX, 1.3, posZ);
                    gate.castShadow = true;
                    scene.add(gate);

                    const gateSign = createTextSprite("PINTU MASUK", "#ffffff", "#059669", "#34d399");
                    gateSign.position.set(posX, 2.9, posZ);
                    gateSign.scale.set(4, 1.2, 1);
                    scene.add(gateSign);
                } else if (t.type === 'dining_table') {
                    const tableGroup = new THREE.Group();
                    const table = new THREE.Mesh(tableGeo, tableMat);
                    table.position.y = 0.35;
                    table.castShadow = true;
                    tableGroup.add(table);

                    // 4 small chair seats
                    const chairGeo = new THREE.CylinderGeometry(0.22, 0.22, 0.35, 8);
                    const chairMat = new THREE.MeshStandardMaterial({ color: 0xb45309 });
                    const chairOffsets = [
                        { x: 0.7, z: 0 }, { x: -0.7, z: 0 },
                        { x: 0, z: 0.7 }, { x: 0, z: -0.7 }
                    ];
                    chairOffsets.forEach(c => {
                        const ch = new THREE.Mesh(chairGeo, chairMat);
                        ch.position.set(c.x, 0.18, c.z);
                        ch.castShadow = true;
                        tableGroup.add(ch);
                    });

                    tableGroup.position.set(posX, 0, posZ);
                    scene.add(tableGroup);
                } else if (t.type === 'stage') {
                    const stage = new THREE.Mesh(stageGeo, stageMat);
                    stage.position.set(posX, 0.25, posZ);
                    stage.castShadow = true;
                    scene.add(stage);
                } else if (t.type === 'toilet') {
                    const toiletGeo = new THREE.BoxGeometry(tileSize * 0.94, 2.0, tileSize * 0.94);
                    const toiletMat = new THREE.MeshStandardMaterial({ color: 0x115e59, roughness: 0.5 });
                    const toilet = new THREE.Mesh(toiletGeo, toiletMat);
                    toilet.position.set(posX, 1.0, posZ);
                    toilet.castShadow = true;
                    scene.add(toilet);

                    const sign = createTextSprite("TOILET", "#ffffff", "#0f766e");
                    sign.position.set(posX, 2.3, posZ);
                    sign.scale.set(3, 1, 1);
                    scene.add(sign);
                } else if (t.type === 'wastafel') {
                    const sinkGeo = new THREE.BoxGeometry(tileSize * 0.8, 1.2, tileSize * 0.8);
                    const sinkMat = new THREE.MeshStandardMaterial({ color: 0x1e40af, roughness: 0.3 });
                    const sink = new THREE.Mesh(sinkGeo, sinkMat);
                    sink.position.set(posX, 0.6, posZ);
                    sink.castShadow = true;
                    scene.add(sink);
                } else if (t.type === 'cashier') {
                    const csGeo = new THREE.BoxGeometry(tileSize * 0.92, 1.4, tileSize * 0.92);
                    const csMat = new THREE.MeshStandardMaterial({ color: 0x4338ca, roughness: 0.4 });
                    const cs = new THREE.Mesh(csGeo, csMat);
                    cs.position.set(posX, 0.7, posZ);
                    cs.castShadow = true;
                    scene.add(cs);

                    const sign = createTextSprite("KASIR / INFO", "#ffffff", "#3730a3");
                    sign.position.set(posX, 1.8, posZ);
                    sign.scale.set(3.5, 1, 1);
                    scene.add(sign);
                } else if (t.type === 'booth' || t.type.startsWith('booth_')) {
                    // BOOTH STALL 3D
                    const code = (t.code || t.label || 'BOOTH').trim();
                    const isAvail = (t.status === 'Kosong');

                    let boothType = 'kecil';
                    let geo = boothSmallGeo;
                    let baseThemeColor = 0x0284c7;

                    if (t.booth_type === 'medium' || t.type === 'booth_medium' || code.startsWith('TS')) {
                        boothType = 'sedang';
                        geo = boothMedGeo;
                        baseThemeColor = 0x6c47ff;
                    } else if (t.booth_type === 'large' || t.type === 'booth_large' || code.startsWith('TB')) {
                        boothType = 'besar';
                        geo = boothLrgGeo;
                        baseThemeColor = 0xf59e0b;
                    }

                    const boothGroup = new THREE.Group();
                    boothGroup.userData = {
                        code: code,
                        type: boothType,
                        status: t.status || 'Kosong',
                        price: t.price || 0,
                        size: t.size || '2 x 2 m',
                        origY: 0
                    };

                    // Stall Base
                    const stallMat = new THREE.MeshStandardMaterial({
                        color: isAvail ? 0x065f46 : 0x1e293b,
                        emissive: isAvail ? 0x047857 : 0x000000,
                        emissiveIntensity: isAvail ? 0.35 : 0,
                        roughness: 0.4
                    });
                    const stall = new THREE.Mesh(geo, stallMat);
                    stall.position.y = geo.parameters.height / 2;
                    stall.castShadow = true;
                    stall.receiveShadow = true;
                    boothGroup.add(stall);

                    // Countertop
                    const topGeo = new THREE.BoxGeometry(geo.parameters.width * 1.04, 0.12, geo.parameters.depth * 1.04);
                    const topMat = new THREE.MeshStandardMaterial({
                        color: isAvail ? 0x34d399 : 0xe2e8f0,
                        roughness: 0.2
                    });
                    const top = new THREE.Mesh(topGeo, topMat);
                    top.position.y = geo.parameters.height + 0.06;
                    boothGroup.add(top);

                    // Canopy Roof
                    const roofGeo = new THREE.ConeGeometry(tileSize * 0.72, 0.65, 4);
                    const roofMat = new THREE.MeshStandardMaterial({
                        color: isAvail ? 0x10b981 : baseThemeColor,
                        emissive: isAvail ? 0x059669 : 0x000000,
                        emissiveIntensity: isAvail ? 0.45 : 0,
                        roughness: 0.3
                    });
                    const roof = new THREE.Mesh(roofGeo, roofMat);
                    roof.rotation.y = Math.PI / 4;
                    roof.position.y = geo.parameters.height + 0.45;
                    roof.castShadow = true;
                    boothGroup.add(roof);

                    // Code Badge Sign
                    const badgeBg = isAvail ? "#059669" : "#1e293b";
                    const badgeBorder = isAvail ? "#34d399" : "#475569";
                    const sign = createTextSprite(code + (isAvail ? " • KOSONG" : ""), "#ffffff", badgeBg, badgeBorder);
                    sign.position.set(0, geo.parameters.height + 1.2, 0);
                    sign.scale.set(3.8, 1.2, 1);
                    boothGroup.add(sign);

                    // If Available: Add Glowing Floating Beacon
                    if (isAvail) {
                        const crystalGeo = new THREE.OctahedronGeometry(0.55, 0);
                        const crystalMat = new THREE.MeshStandardMaterial({
                            color: 0x34d399,
                            emissive: 0x10b981,
                            emissiveIntensity: 1.2,
                            roughness: 0.1,
                            metalness: 0.9
                        });
                        const crystal = new THREE.Mesh(crystalGeo, crystalMat);
                        crystal.position.set(0, geo.parameters.height + 2.1, 0);
                        boothGroup.add(crystal);
                        floatingDiamonds.push(crystal);

                        const pLight = new THREE.PointLight(0x10b981, 1.2, 7);
                        pLight.position.set(0, geo.parameters.height + 1.0, 0);
                        boothGroup.add(pLight);
                    }

                    boothGroup.position.set(posX, 0, posZ);
                    scene.add(boothGroup);

                    boothMeshes[code] = boothGroup;
                }
            });
        }

        // Text Sprite Helper
        const textSpriteCache = {};
        function createTextSprite(text, textColor, bgColor, borderColor) {
            const cacheKey = `${text}_${textColor}_${bgColor}_${borderColor}`;
            if (textSpriteCache[cacheKey]) {
                return new THREE.Sprite(textSpriteCache[cacheKey].clone());
            }

            const cv = document.createElement('canvas');
            cv.width = 256;
            cv.height = 64;
            const ctx = cv.getContext('2d', { alpha: true });

            ctx.fillStyle = bgColor || '#1e293b';
            ctx.beginPath();
            if (ctx.roundRect) {
                ctx.roundRect(4, 4, 248, 56, 12);
            } else {
                ctx.rect(4, 4, 248, 56);
            }
            ctx.fill();

            ctx.lineWidth = 4;
            ctx.strokeStyle = borderColor || '#ffffff';
            ctx.stroke();

            ctx.fillStyle = textColor || '#ffffff';
            ctx.font = 'bold 22px "Plus Jakarta Sans", sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(text, 128, 32);

            const texture = new THREE.CanvasTexture(cv);
            texture.minFilter = THREE.LinearFilter;
            const spriteMat = new THREE.SpriteMaterial({ map: texture, transparent: true });
            textSpriteCache[cacheKey] = spriteMat;
            return new THREE.Sprite(spriteMat);
        }

        // Interaction & Raycasting
        function onPointerMove(e) {
            const rect = container.getBoundingClientRect();
            mouse.x = ((e.clientX - rect.left) / container.clientWidth) * 2 - 1;
            mouse.y = -((e.clientY - rect.top) / container.clientHeight) * 2 + 1;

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

            if (intersects.length > 0) {
                const group = intersects[0].object.userData.parentGroup;
                if (group && group !== hoveredBooth) {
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

        function onPointerClick(e) {
            if (hoveredBooth) {
                const code = hoveredBooth.userData.code;
                focusOnBooth(code);
                openSlotDetail(code);
            }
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
            document.querySelectorAll('.ctrl-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            if (!controls) return;

            let targetCam = { x: 0, y: 38, z: 48 };
            let targetLook = { x: 0, y: 0, z: 0 };

            if (type === 'iso') {
                targetCam = { x: 0, y: 38, z: 48 };
                targetLook = { x: 0, y: 0, z: 0 };
            } else if (type === 'top') {
                targetCam = { x: 0.01, y: 65, z: 0.01 };
                targetLook = { x: 0, y: 0, z: 0 };
            } else if (type === 'front') {
                targetCam = { x: 0, y: 10, z: 32 };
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
            document.querySelectorAll('.map-filter-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');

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
            const query = (document.getElementById('slotSearchInput').value || '').trim().toUpperCase();
            if (!query) return;

            const matchedKey = Object.keys(boothMeshes).find(k => k.replace(/\s+/g, '') === query.replace(/\s+/g, ''));

            if (matchedKey) {
                focusOnBooth(matchedKey);
                openSlotDetail(matchedKey);
            } else {
                alert('Kode slot "' + query + '" tidak ditemukan di denah 3D.');
            }
        }

        function openSlotDetail(code) {
            const slot = mapData[code] || {};
            const boothGroup = boothMeshes[code];
            const isAvail = boothGroup ? (boothGroup.userData.status === 'Kosong') : (slot.status === 'Kosong');
            
            const areaName = slot.nama_area || (code.startsWith('TK') ? 'Tenant Kecil' : (code.startsWith('TS') ? 'Tenant Sedang' : 'Tenant Besar'));
            const boothSize = slot.size || (boothGroup ? boothGroup.userData.size : '2 x 2 m');
            const boothPrice = slot.harga || (boothGroup ? boothGroup.userData.price : 2000000);

            document.getElementById('slotModalCode').innerText = code;
            document.getElementById('slotModalArea').innerText = areaName + ' - Pakuan Food Court';
            document.getElementById('slotModalSize').innerText = 'Ukuran: ' + boothSize;
            
            const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(boothPrice);
            document.getElementById('slotModalPrice').innerText = formattedPrice;

            const imgElem = document.getElementById('slotModalImg');
            if (code.startsWith('TK')) {
                imgElem.src = "{{ asset('images/tk/tk1.jpeg') }}";
            } else if (code.startsWith('TS')) {
                imgElem.src = "{{ asset('images/ts/ts7.jpg') }}";
            } else {
                imgElem.src = "{{ asset('images/tb/tb9.jpg') }}";
            }

            const badgeElem = document.getElementById('slotModalBadge');
            const headerElem = document.getElementById('slotModalHeader');
            const waBtn = document.getElementById('slotModalWaBtn');

            if (isAvail) {
                badgeElem.className = 'badge bg-white text-success fw-bold px-3 py-1 rounded-pill mb-2';
                badgeElem.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>SLOT TERSEDIA (SIAP DISEWA)';
                headerElem.style.background = 'linear-gradient(135deg, #059669 0%, #10b981 100%)';
                
                const waMessage = encodeURIComponent(`Halo Admin Pakuan Food Court, saya tertarik untuk menyewa Slot ${code} (${areaName}). Apakah slot ini masih tersedia?`);
                waBtn.href = `https://wa.me/6281398082771?text=${waMessage}`;
                waBtn.style.display = 'flex';
            } else {
                badgeElem.className = 'badge bg-secondary text-white fw-bold px-3 py-1 rounded-pill mb-2';
                badgeElem.innerHTML = '<i class="bi bi-lock-fill me-1"></i>SLOT SUDAH TERISI';
                headerElem.style.background = 'linear-gradient(135deg, #475569 0%, #334155 100%)';
                waBtn.style.display = 'none';
            }

            const modal = new bootstrap.Modal(document.getElementById('slotDetailModal'));
            modal.show();
        }

        function onWindowResize() {
            if (!container || !renderer || !camera) return;
            const width = container.clientWidth;
            const height = container.clientHeight;
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
            renderer.setSize(width, height);
        }

        function animate(time) {
            requestAnimationFrame(animate);

            updateActiveTweens();
            if (controls) controls.update();

            const elapsedTime = (time || 0) * 0.003;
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

@endsection
