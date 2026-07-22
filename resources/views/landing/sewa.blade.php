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
            const firstSlot = document.querySelector('.target-slot-available');
            if (firstSlot) {
                firstSlot.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                firstSlot.style.transition = "transform 0.3s, box-shadow 0.3s";
                firstSlot.style.transform = "scale(1.05)";
                firstSlot.style.boxShadow = "0 0 30px rgba(74, 222, 128, 0.5)";
                setTimeout(() => {
                    firstSlot.style.transform = "";
                    firstSlot.style.boxShadow = "";
                }, 1000);
            } else {
                alert("Maaf, saat ini semua slot sedang penuh.");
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

@endsection

<style>
    /* ========== HEADER 3D WITH VIBRANT GRADIENT & WHITE SCRIPT FONT ========== */
    .sewa-header-3d {
        padding: 4.5rem 0 5rem;
        background: linear-gradient(135deg, #5116d0 0%, #4e0ccc 45%, #006d37 100%);
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .header-grid-bg {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
        background-size: 50px 50px;
        mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
    }

    .header-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
    }

    .orb-s1 {
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.15);
        top: -200px;
        right: -100px;
    }

    .orb-s2 {
        width: 300px;
        height: 300px;
        background: rgba(245, 158, 11, 0.2);
        bottom: -150px;
        left: -100px;
    }

    .sewa-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 700;
        margin-bottom: 16px;
        backdrop-filter: blur(10px);
    }

    .sewa-title-script {
        font-family: 'Dancing Script', 'Caveat', cursive;
        font-weight: 700;
        font-size: clamp(3.2rem, 7vw, 4.8rem);
        line-height: 1.15;
        margin-bottom: 14px;
        color: #ffffff !important;
        letter-spacing: 0.01em;
        text-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    }

    .sewa-subtitle {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.95);
        font-weight: 500;
        max-width: 700px;
        margin: 0 auto;
    }

    /* ========== STATS 3D ========== */
    .stats-section-3d {
        margin-top: -4rem;
        position: relative;
        z-index: 10;
        margin-bottom: 2rem;
    }

    .stat-card-3d {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.14);
        border-radius: 24px;
        padding: 1.5rem;
        box-shadow: 0 16px 40px rgba(81, 22, 208, 0.08);
        height: 100%;
    }

    .highlight-card-3d {
        background: linear-gradient(135deg, var(--primary-dark) 0%, #312e81 100%);
        border: none;
        position: relative;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(var(--primary-rgb), 0.3);
    }

    .highlight-card-3d:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 50px rgba(var(--primary-rgb), 0.4);
    }

    .stat-bg-icon {
        position: absolute;
        right: -20px;
        top: -20px;
        font-size: 8rem;
        opacity: 0.08;
        color: white;
    }

    .stat-info h3 {
        font-size: 3rem;
        font-weight: 900;
        margin-bottom: 0;
        line-height: 1;
        color: white;
    }

    .stat-info p {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 1rem;
        color: rgba(255, 255, 255, 0.8);
    }

    .progress-bar-3d {
        height: 6px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill-3d {
        height: 100%;
        background: linear-gradient(90deg, #34d399, #4ade80);
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(52, 211, 153, 0.5);
    }

    .click-hint-3d {
        position: absolute;
        bottom: 10px;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 0.75rem;
        color: rgba(255, 255, 255, 0.6);
        font-weight: 600;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .highlight-card-3d:hover .click-hint-3d {
        opacity: 1;
    }

    .area-mini-stat-3d {
        padding: 0.75rem 1rem;
        border-radius: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid var(--border);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .area-mini-stat-3d:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .area-avail {
        background: rgba(16, 185, 129, 0.08);
        border-color: rgba(16, 185, 129, 0.2);
    }

    .area-full {
        background: rgba(239, 68, 68, 0.08);
        border-color: rgba(239, 68, 68, 0.15);
        opacity: 0.6;
    }

    .count-avail {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .count-full {
        background: rgba(148, 163, 184, 0.2);
        color: #94a3b8;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .hover-pointer {
        cursor: pointer;
    }

    .scroll-target {
        scroll-margin-top: 100px;
    }

    /* ========== RULES 3D ========== */
    .rules-section-3d {
        padding: 3rem 0 4rem;
        background: var(--bg-dark-2);
    }

    .rules-card-3d {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.14);
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 16px 40px rgba(81, 22, 208, 0.08);
    }

    .rules-title-3d {
        font-weight: 800;
        color: #000000 !important;
        margin-bottom: 2rem;
        font-size: 1.5rem;
    }

    .rules-list-3d {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .rules-list-3d li {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .rule-icon {
        font-size: 1.5rem;
        color: #5116d0;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .rules-list-3d li strong {
        display: block;
        font-size: 1rem;
        color: #000000 !important;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .rules-list-3d li p {
        color: #475569;
        margin: 0;
        line-height: 1.6;
        font-size: 0.9rem;
    }

    .btn-rules-3d {
        display: inline-flex;
        align-items: center;
        background: rgba(var(--primary-rgb), 0.1);
        border: 1px solid rgba(var(--primary-rgb), 0.3);
        color: var(--primary-light);
        padding: 12px 24px;
        border-radius: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-rules-3d:hover {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(var(--primary-rgb), 0.4);
    }

    /* Promo Card 3D */
    .promo-card-3d {
        background: linear-gradient(135deg, #ef4444 0%, #991b1b 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(239, 68, 68, 0.3);
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transform-style: preserve-3d;
    }

    .promo-card-3d:hover {
        box-shadow: 0 24px 60px rgba(239, 68, 68, 0.4);
    }

    .promo-badge-3d {
        position: absolute;
        top: 20px;
        right: -30px;
        background: #fbbf24;
        color: #78350f;
        padding: 5px 40px;
        transform: rotate(45deg);
        font-weight: 800;
        font-size: 0.8rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .promo-title-3d {
        font-size: 3rem;
        font-weight: 900;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .promo-desc-3d {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .promo-divider-3d {
        border-color: rgba(255, 255, 255, 0.2);
        margin: 1.5rem 0;
    }

    .promo-features-3d {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .promo-glow {
        position: absolute;
        bottom: -60px;
        left: 50%;
        transform: translateX(-50%);
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        filter: blur(40px);
    }

    /* ========== GALLERY 3D ========== */
    .gallery-section-3d {
        padding: 4rem 0 5rem;
        background: var(--bg-dark);
    }

    .gallery-card-3d {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.14);
        border-radius: 24px;
        box-shadow: 0 16px 40px rgba(81, 22, 208, 0.08);
        overflow: hidden;
        transition: all 0.4s ease;
        height: 100%;
        transform-style: preserve-3d;
    }

    .gallery-card-3d:hover {
        border-color: rgba(var(--primary-rgb), 0.3);
        box-shadow: var(--shadow-3d);
    }

    .gallery-img-3d {
        position: relative;
        height: 220px;
        overflow: hidden;
    }

    .gallery-img-3d img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-card-3d:hover .gallery-img-3d img {
        transform: scale(1.1);
    }

    .gallery-size-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 5px 12px;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        z-index: 2;
    }

    .gallery-overlay-3d {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 1.1rem;
        gap: 10px;
        opacity: 0;
        transition: opacity 0.3s ease;
        backdrop-filter: blur(4px);
    }

    .gallery-card-3d:hover .gallery-overlay-3d {
        opacity: 1;
    }

    .gallery-info-3d {
        padding: 1.5rem;
        text-align: center;
    }

    .gallery-info-3d h5 {
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .gallery-info-3d p {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin: 0;
    }

    /* ========== SLOT SECTION 3D ========== */
    .slot-section-3d {
        padding: 4rem 0 5rem;
        background: var(--bg-dark-2);
    }

    .legend-container-3d {
        display: inline-flex;
        gap: 2rem;
        padding: 1rem 2rem;
        background: rgba(30, 41, 59, 0.6);
        border-radius: 50px;
        border: 1px solid var(--border-light);
        backdrop-filter: blur(10px);
    }

    .legend-item-3d {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .legend-dot-avail {
        background: #34d399;
        box-shadow: 0 0 10px rgba(52, 211, 153, 0.5);
    }

    .legend-item-3d span {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.9rem;
    }

    .area-group-3d {
        margin-bottom: 4rem;
    }

    .area-header-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.75rem;
        background: linear-gradient(145deg, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.9) 100%);
        border: 1px solid var(--border-light);
        border-radius: 18px;
        margin-bottom: 2rem;
        backdrop-filter: blur(10px);
    }

    .area-info-3d {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .area-icon-3d {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.4rem;
        box-shadow: 0 4px 15px rgba(var(--primary-rgb), 0.3);
    }

    .area-title-3d {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .area-subtitle-3d {
        font-size: 0.85rem;
        margin: 0;
        color: var(--primary-light);
        font-weight: 600;
    }

    .area-price-tag-3d {
        background: rgba(var(--primary-rgb), 0.08);
        border: 1px solid rgba(var(--primary-rgb), 0.2);
        padding: 0.5rem 1rem;
        border-radius: 14px;
        text-align: right;
        display: flex;
        flex-direction: column;
        min-width: 120px;
        margin-left: auto;
    }

    .area-price-tag-3d small {
        color: var(--text-secondary);
        font-size: 0.7rem;
        text-transform: uppercase;
        font-weight: 600;
    }

    .price-amount-3d {
        color: var(--primary-light);
        font-size: 1.1rem;
        font-weight: 800;
    }

    /* Slot Card 3D */
    .slot-card-3d {
        background: linear-gradient(145deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.8) 100%);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        backdrop-filter: blur(10px);
        transform-style: preserve-3d;
    }

    .slot-card-3d:hover {
        border-color: rgba(16, 185, 129, 0.5);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4), 0 0 30px rgba(16, 185, 129, 0.1);
    }

    .available-icon-wrapper-3d {
        position: relative;
        padding: 2.5rem 0 1.5rem;
        display: flex;
        justify-content: center;
    }

    .available-icon-3d {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #059669, #10b981);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
        position: relative;
        z-index: 2;
        animation: bounce 2.5s ease-in-out infinite;
    }

    .icon-pulse-3d {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 70px;
        height: 70px;
        background: rgba(16, 185, 129, 0.15);
        border-radius: 50%;
        animation: pulse 2s ease-out infinite;
    }

    .price-bubble-3d {
        position: absolute;
        top: 15px;
        right: 20px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        font-weight: 700;
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 50px;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        transform: rotate(5deg);
        z-index: 5;
    }

    .slot-content-3d {
        padding: 1rem 1.25rem 1.5rem;
    }

    .available-title-3d {
        font-size: 1.1rem;
        font-weight: 700;
        color: #34d399;
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .available-code-3d {
        font-size: 0.85rem;
        color: var(--text-secondary);
        text-align: center;
        margin-bottom: 0.5rem;
    }

    .code-highlight-3d {
        font-weight: 700;
        color: var(--text-primary);
        background: rgba(var(--primary-rgb), 0.1);
        padding: 2px 8px;
        border-radius: 6px;
    }

    .available-text-3d {
        font-size: 0.8rem;
        color: var(--text-secondary);
        text-align: center;
        margin-bottom: 1.25rem;
    }

    .btn-slot-3d {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.875rem 1.5rem;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.9rem;
        border: none;
        text-decoration: none;
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: white;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        transition: all 0.3s ease;
    }

    .btn-slot-3d:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
        color: white;
    }

    .text-success {
        color: #34d399 !important;
    }

    /* Modal 3D */
    .modal-content-3d {
        border-radius: 20px;
        background: var(--bg-dark-2);
        border: 1px solid var(--border-light);
    }

    .modal-footer-3d {
        background: rgba(15, 23, 42, 0.9);
        padding: 12px 16px;
        border-top: 1px solid var(--border);
    }

    /* Animations */
    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-8px);
        }
    }

    @keyframes pulse {
        0% {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        100% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(1.5);
        }
    }

    @keyframes float3D {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-15px);
        }
    }

    /* Responsive */
    @media (max-width: 767.98px) {
        .area-header-3d {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 1rem;
        }

        .area-price-tag-3d {
            width: 100%;
            text-align: left;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem;
            margin-left: 0;
        }

        .sewa-title {
            font-size: 2rem;
        }
    }
    /* ========== MODERN EXPLORER CARDS UI ========== */
    .menu-dual-explorers {
        padding: 5rem 0;
        background: radial-gradient(circle at 50% -20%, rgba(99, 102, 241, 0.05) 0%, transparent 50%);
    }

    .explorer-card {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.14);
        border-radius: 28px;
        padding: 2.5rem;
        box-shadow: 0 16px 40px rgba(81, 22, 208, 0.08);
        position: relative;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        height: 100%;
        cursor: pointer;
    }

    .explorer-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(225deg, transparent 50%, rgba(255,255,255,0.03) 50%);
        opacity: 0;
        transition: opacity 0.5s;
    }

    .explorer-card:hover {
        transform: translateY(-12px) scale(1.02);
        border-color: rgba(255, 255, 255, 0.15);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
    }

    .explorer-card:hover::before {
        opacity: 1;
    }

    .explorer-active:hover {
        border-bottom: 4px solid var(--primary);
    }

    .explorer-recommended:hover {
        border-bottom: 4px solid #f59e0b;
    }

    .explorer-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        z-index: 2;
    }

    .explorer-icon {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        transition: transform 0.5s;
    }

    .explorer-card:hover .explorer-icon {
        transform: rotate(-10deg) scale(1.1);
    }

    .explorer-active .explorer-icon {
        background: linear-gradient(135deg, rgba(81, 22, 208, 0.2) 0%, rgba(204, 189, 255, 0.3) 100%);
        color: var(--primary-light);
        box-shadow: 0 10px 20px rgba(81, 22, 208, 0.1);
    }

    .explorer-recommended .explorer-icon {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.2) 0%, rgba(217, 119, 6, 0.3) 100%);
        color: #fbbf24;
        box-shadow: 0 10px 20px rgba(245, 158, 11, 0.1);
    }

    .explorer-body {
        z-index: 2;
    }

    .explorer-body h3 {
        font-size: 1.6rem;
        font-weight: 900;
        margin-bottom: 12px;
        color: white;
        letter-spacing: -0.02em;
    }

    .explorer-body p {
        font-size: 0.95rem;
        color: var(--text-secondary);
        margin-bottom: 0;
        line-height: 1.6;
    }

    .explorer-footer {
        margin-top: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 2;
    }

    .explorer-btn-text {
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: all 0.3s;
    }

    .explorer-card:hover .explorer-btn-text {
        letter-spacing: 3px;
    }

    .explorer-active .explorer-btn-text { color: var(--primary-light); }
    .explorer-recommended .explorer-btn-text { color: #fbbf24; }

    .explorer-count-badge {
        background: rgba(255, 255, 255, 0.05);
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 900;
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    @media (max-width: 768px) {
        .menu-dual-explorers { padding: 3rem 0; }
        .explorer-card { padding: 2rem; }
        .explorer-body h3 { font-size: 1.4rem; }
    }

    /* Modal Styling */
    .modal-content-3d {
        background: var(--bg-dark) !important;
        border: 1px solid var(--border) !important;
        box-shadow: 0 50px 100px rgba(0, 0, 0, 0.8) !important;
    }
    
    .modal-gallery-header {
        z-index: 10; 
        background: linear-gradient(180deg, var(--bg-dark) 0%, transparent 100%);
    }
    .modal-gallery-footer {
        background: var(--bg-dark);
    }

    .border-active { border-top: 6px solid var(--primary) !important; }
    .border-recommended { border-top: 6px solid #f59e0b !important; }

    /* Chips Grid */
    .menu-grid-reference {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 12px;
    }

    .reference-chip {
        padding: 14px;
        border-radius: 16px;
        font-size: 0.85rem;
        font-weight: 700;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255, 255, 255, 0.05);
        background: rgba(255, 255, 255, 0.02);
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 54px;
        line-height: 1.2;
    }

    .active-chip:hover {
        background: rgba(var(--primary-rgb), 0.1);
        color: var(--primary-light);
        border-color: rgba(var(--primary-rgb), 0.3);
        transform: scale(1.05);
    }

    .recommended-chip:hover {
        background: rgba(245, 158, 11, 0.1);
        color: #fbbf24;
        border-color: rgba(245, 158, 11, 0.3);
        transform: scale(1.05);
    }

    /* Search UI */
    .search-wrapper-3d {
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        transition: all 0.3s;
    }

    .search-wrapper-3d:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 20px rgba(var(--primary-rgb), 0.2);
        background: rgba(0, 0, 0, 0.5);
    }

    .search-amber:focus-within { border-color: #f59e0b; box-shadow: 0 0 20px rgba(245, 158, 11, 0.2); }

    .search-input-3d {
        background: none;
        border: none;
        color: var(--text-primary);
        width: 100%;
        margin-left: 12px;
        font-weight: 600;
        outline: none;
    }
    
    .search-input-3d::placeholder {
        color: var(--text-secondary);
        opacity: 0.7;
    }

    .reference-chip.hidden-item { display: none !important; }

    /* ========== CINEMATIC GALLERY UI ========== */
    .gallery-image-wrapper {
        position: relative;
        width: 100%;
        height: 550px;
        background-color: var(--bg-dark-2);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    
    .gallery-image-blur {
        position: absolute;
        top: -15%; 
        left: -15%; 
        width: 130%; 
        height: 130%;
        background-size: cover;
        background-position: center;
        filter: blur(30px) brightness(0.4);
        z-index: 1;
        opacity: 0.8;
    }

    .gallery-main-img {
        position: relative;
        z-index: 2;
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        box-shadow: 0 20px 50px rgba(0,0,0,0.6);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.05);
    }
    
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 3rem;
        height: 3rem;
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        background-size: 50%;
        backdrop-filter: blur(5px);
    }

    @media (max-width: 768px) {
        .gallery-image-wrapper {
            height: 350px;
        }
        .gallery-main-img {
            max-width: 95%;
            max-height: 95%;
            border-radius: 6px;
        }
    }

    @media (max-width: 480px) {
        .menu-grid-reference { grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .reference-chip { padding: 12px 8px; font-size: 0.75rem; min-height: 48px; }
    }

    /* ========== THEME SUPPORT FOR SEWA SPESIFIC ========== */
    html[data-theme='light'] .sewa-header-3d {
        background: radial-gradient(ellipse at 50% 30%, rgba(99, 102, 241, 0.05) 0%, transparent 50%), var(--bg-dark);
    }
    html[data-theme='light'] .header-grid-bg { opacity: 0.2; }
    
    html[data-theme='light'] .explorer-card, html[data-theme='dim'] .explorer-card {
        background: rgba(var(--bg-surface-rgb), 0.7);
    }
    
    html[data-theme='light'] .explorer-body h3, html[data-theme='dim'] .explorer-body h3 { color: var(--text-primary); }
    
    html[data-theme='light'] .reference-chip, html[data-theme='dim'] .reference-chip {
        background: var(--bg-dark);
        border: 1px solid var(--border-light);
    }
    
    html[data-theme='light'] .search-wrapper-3d, html[data-theme='dim'] .search-wrapper-3d {
        background: var(--bg-surface);
        border: 1px solid var(--border-light);
    }

    html[data-theme='light'] .modal-title.text-white { color: var(--text-primary) !important; }
    html[data-theme='light'] .btn-close-white, html[data-theme='dim'] .btn-close-white { filter: invert(0) !important; }
    html[data-theme='light'] .btn-close { filter: invert(0); }
    html[data-theme='dark'] .btn-close, html[data-theme='dim'] .btn-close { filter: invert(1); }

    html[data-theme='light'] .gallery-image-blur { opacity: 0.4; }
    html[data-theme='light'] .area-header-3d { background: var(--bg-surface); }
    html[data-theme='light'] .slot-card-3d { background: var(--bg-surface); border: 1px solid var(--border-light); }

</style>

<script>
    function filterMenus(input, gridId) {
        try {
            const filter = input.value.toLowerCase().trim();
            const grid = document.getElementById(gridId);
            if (!grid) return;
            
            const chips = grid.querySelectorAll('.reference-chip');

            chips.forEach(chip => {
                const text = chip.textContent.toLowerCase();
                if (text.includes(filter)) {
                    chip.classList.remove('hidden-item');
                } else {
                    chip.classList.add('hidden-item');
                }
            });
        } catch (e) {
            console.error('Search error:', e);
        }
    }
</script>
