@extends('landing.layout')
@section('title', 'Info Sewa Kios - Pakuan Food Court')

@section('content')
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
                'harga' => $area['harga'] ?? 0,
            ];

            $areaNameLower = strtolower($area['nama_area']);
            if (str_contains($areaNameLower, 'kecil')) {
                $hargaKecil = $area['harga'];
            } elseif (str_contains($areaNameLower, 'sedang') || str_contains($areaNameLower, 'booth sedang')) {
                $hargaSedang = $area['harga'];
            } elseif (str_contains($areaNameLower, 'besar') || str_contains($areaNameLower, 'booth besar')) {
                $hargaBesar = $area['harga'];
            }
        }

        // Mapping koordinat titik booth untuk Denah 3D Interaktif
        $slotCoordinates = [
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

            'TB 01' => ['x' => 19.8, 'y' => 46.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 02' => ['x' => 19.8, 'y' => 54.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 03' => ['x' => 19.8, 'y' => 61.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 04' => ['x' => 51.5, 'y' => 64.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 05' => ['x' => 51.5, 'y' => 26.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 06' => ['x' => 55.5, 'y' => 77.2, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 07' => ['x' => 51.5, 'y' => 58.0, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 08' => ['x' => 51.5, 'y' => 35.8, 'type' => 'besar', 'size' => '3 x 3 m'],
        ];

        $mapSlotsData = [];
        foreach ($occupancyData as $area) {
            foreach ($area['slots'] as $s) {
                $code = trim($s['kode_slot']);
                $coords = $slotCoordinates[$code] ?? null;
                $mapSlotsData[$code] = [
                    'kode'      => $code,
                    'status'    => $s['status'],
                    'nama_area' => $area['nama_area'],
                    'harga'     => $s['harga'] ?? ($area['harga'] ?? 0),
                    'tenant'    => $s['tenant'] ?? null,
                    'desc'      => $s['desc'] ?? null,
                    'x'         => $coords ? $coords['x'] : 50,
                    'y'         => $coords ? $coords['y'] : 50,
                    'type'      => $coords ? $coords['type'] : 'sedang',
                    'size'      => $s['size'] ?? ($coords ? $coords['size'] : '2.5 x 2.5 m'),
                ];
            }
        }
    @endphp

    <div class="sewa-page-wrapper">
        {{-- ══════════════ 1. HERO BANNER (WARM ARCHITECTURAL EMERALD) ══════════════ --}}
        <header class="sewa-hero">
            <div class="sewa-hero-grid-bg" aria-hidden="true"></div>
            <div class="container position-relative" style="z-index: 2;">
                <div class="row align-items-end g-4">
                    <div class="col-lg-8">
                        <div class="sewa-eyebrow">
                            <span class="sewa-eyebrow-dot"></span>
                            <span>INFORMASI KEMITRAAN &amp; KETERSEDIAAN KIOS</span>
                        </div>
                        <h1 class="sewa-headline">
                            Sewa Kios &amp; <span class="sewa-headline-accent">Denah 3D</span> Pakuan Food Court
                        </h1>
                        <p class="sewa-subheadline">
                            Pantau posisi booth yang masih kosong lewat denah 3D interaktif, bandingkan ukuran serta harga sewa bulanan, lalu ajukan kemitraan langsung dari halaman ini.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="d-inline-flex flex-wrap gap-2 hero-cta-group">
                            <a href="#denah-3d-section" class="btn-sewa-3d-primary">
                                <i class="bi bi-box-seam-fill"></i>
                                <span>Buka Denah 3D</span>
                            </a>
                            <a href="{{ route('home') }}#form-proposal" class="btn-sewa-3d-secondary">
                                <i class="bi bi-file-earmark-text"></i>
                                <span>Formulir Proposal</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- ══════════════ FLOATING TACTILE 3D METRIC DOCK ══════════════ --}}
        <div class="container sewa-summary-dock-wrap">
            <div class="sewa-summary-grid">
                {{-- Card 1: Total Kios Kosong --}}
                <button type="button" class="summary-metric-card primary-metric" onclick="scrollToFirstAvailable()">
                    <div class="summary-metric-top">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <span class="sewa-metric-icon-3d icon-on-dark">
                                <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="sewa3d-avail-roof" x1="4" y1="5" x2="28" y2="15" gradientUnits="userSpaceOnUse">
                                            <stop offset="0%" stop-color="#F5A36A"/>
                                            <stop offset="100%" stop-color="#C25E28"/>
                                        </linearGradient>
                                        <linearGradient id="sewa3d-avail-body" x1="6" y1="13" x2="26" y2="28" gradientUnits="userSpaceOnUse">
                                            <stop offset="0%" stop-color="#FFFDF9"/>
                                            <stop offset="100%" stop-color="#DDD2BF"/>
                                        </linearGradient>
                                    </defs>
                                    <rect x="6.5" y="13.5" width="19" height="13.5" rx="3" fill="url(#sewa3d-avail-body)"/>
                                    <rect x="10" y="17.5" width="12" height="5.5" rx="1.6" fill="#132A24"/>
                                    <path d="M5 12L7.3 6.2C7.6 5.4 8.4 4.8 9.3 4.8H22.7C23.6 4.8 24.4 5.4 24.7 6.2L27 12C27.5 13.3 26.5 14.8 25 14.8H7C5.5 14.8 4.5 13.3 5 12Z" fill="url(#sewa3d-avail-roof)"/>
                                    <path d="M12.2 5L11.4 14.5M19.8 5L20.6 14.5" stroke="rgba(255,255,255,0.45)" stroke-width="1.3"/>
                                </svg>
                            </span>
                            <span class="summary-metric-label mb-0">Total Kios Kosong</span>
                        </div>
                        <span class="summary-metric-badge badge-avail-soft">Siap Disewa</span>
                    </div>
                    <div class="summary-metric-value">
                        {{ $totalAvailable }} <span class="metric-value-unit">/ {{ $totalAllSlots }} Slot</span>
                    </div>
                    <div class="summary-metric-sub">
                        <span>Filter slot kosong di Denah 3D</span>
                        <i class="bi bi-arrow-down-right"></i>
                    </div>
                </button>

                {{-- Area Cards (TK / TS / TB) --}}
                @foreach ($areaStats as $idx => $stat)
                    @php
                        $areaLower = strtolower($stat['name']);
                        $svgVariant = str_contains($areaLower, 'kecil') ? 'kecil' : (str_contains($areaLower, 'besar') ? 'besar' : 'sedang');
                    @endphp
                    <button type="button" class="summary-metric-card" onclick="scrollToArea('area-{{ $stat['index'] }}')">
                        <div class="summary-metric-top">
                            <span class="sewa-metric-icon-3d">
                                @if($svgVariant === 'kecil')
                                    {{-- 3D Drink Cup (TK) --}}
                                    <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="sewa3d-tk-cup-{{ $idx }}" x1="8" y1="10" x2="24" y2="27" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#F5A36A"/>
                                                <stop offset="100%" stop-color="#C25E28"/>
                                            </linearGradient>
                                            <linearGradient id="sewa3d-tk-lid-{{ $idx }}" x1="7" y1="8" x2="25" y2="13" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#FFFDF9"/>
                                                <stop offset="100%" stop-color="#DDD2BF"/>
                                            </linearGradient>
                                        </defs>
                                        <path d="M18.5 4.8L16.8 10.5" stroke="#132A24" stroke-width="2.2" stroke-linecap="round"/>
                                        <path d="M9.5 12H22.5L20.8 25.6C20.7 26.5 19.9 27.2 19 27.2H13C12.1 27.2 11.3 26.5 11.2 25.6L9.5 12Z" fill="url(#sewa3d-tk-cup-{{ $idx }})"/>
                                        <rect x="8" y="9.2" width="16" height="3.6" rx="1.8" fill="url(#sewa3d-tk-lid-{{ $idx }})" stroke="#CBBFA8" stroke-width="0.8"/>
                                        <rect x="11.2" y="16.5" width="9.6" height="4.2" rx="1.4" fill="rgba(255,253,249,0.82)"/>
                                    </svg>
                                @elseif($svgVariant === 'besar')
                                    {{-- 3D Island Pavilion (TB) --}}
                                    <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="sewa3d-tb-top-{{ $idx }}" x1="4" y1="6" x2="28" y2="16" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#34D399"/>
                                                <stop offset="100%" stop-color="#059669"/>
                                            </linearGradient>
                                            <linearGradient id="sewa3d-tb-base-{{ $idx }}" x1="6" y1="14" x2="26" y2="27" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#214B40"/>
                                                <stop offset="100%" stop-color="#132A24"/>
                                            </linearGradient>
                                        </defs>
                                        <rect x="5.5" y="14" width="21" height="12.5" rx="3" fill="url(#sewa3d-tb-base-{{ $idx }})"/>
                                        <rect x="9" y="17.5" width="14" height="5.5" rx="1.6" fill="#F6F3EC"/>
                                        <path d="M4 12.2L16 5.5L28 12.2C28.8 12.7 28.4 14 27.4 14H4.6C3.6 14 3.2 12.7 4 12.2Z" fill="url(#sewa3d-tb-top-{{ $idx }})"/>
                                        <path d="M16 6.8L24.5 11.6" stroke="rgba(255,255,255,0.5)" stroke-width="1.2" stroke-linecap="round"/>
                                    </svg>
                                @else
                                    {{-- 3D Culinary Bowl / Cloche (TS) --}}
                                    <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="sewa3d-ts-dome-{{ $idx }}" x1="6" y1="8" x2="26" y2="23" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#FCD34D"/>
                                                <stop offset="100%" stop-color="#D97706"/>
                                            </linearGradient>
                                            <linearGradient id="sewa3d-ts-tray-{{ $idx }}" x1="4" y1="21" x2="28" y2="27" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#214B40"/>
                                                <stop offset="100%" stop-color="#132A24"/>
                                            </linearGradient>
                                        </defs>
                                        <circle cx="16" cy="8.5" r="2.2" fill="#C25E28"/>
                                        <path d="M6.5 21.5C6.5 15.2 10.7 10.5 16 10.5C21.3 10.5 25.5 15.2 25.5 21.5H6.5Z" fill="url(#sewa3d-ts-dome-{{ $idx }})"/>
                                        <path d="M10.2 15.6C11.5 13.7 13.6 12.6 16 12.5" stroke="rgba(255,255,255,0.6)" stroke-width="1.4" stroke-linecap="round"/>
                                        <rect x="4.5" y="21.5" width="23" height="3.6" rx="1.8" fill="url(#sewa3d-ts-tray-{{ $idx }})"/>
                                    </svg>
                                @endif
                            </span>
                            <span class="summary-metric-badge {{ $stat['available'] > 0 ? 'badge-avail-soft' : 'badge-full-soft' }}">
                                {{ $stat['available'] }} Kosong
                            </span>
                        </div>
                        <div class="summary-metric-label">{{ $stat['name'] }}</div>
                        <div class="summary-metric-value">
                            @if($stat['harga'] >= 1000000)
                                @php
                                    $juta = $stat['harga'] / 1000000;
                                    $formattedJuta = ($juta == floor($juta)) ? number_format($juta, 0, ',', '.') : number_format($juta, 1, ',', '.');
                                @endphp
                                Rp {{ $formattedJuta }} Jt
                            @elseif($stat['harga'] > 0)
                                Rp {{ number_format($stat['harga'] / 1000, 0, ',', '.') }} Rb
                            @else
                                -
                            @endif
                        </div>
                        <div class="summary-metric-sub">
                            <span>Tarif sewa / bulan</span>
                            <i class="bi bi-chevron-right"></i>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- ══════════════ 2. DENAH 3D INTERAKTIF (SINGLE SOURCE OF TRUTH) ══════════════ --}}
        @include('landing.partials.denah_3d_viewer', [
            'mapSlotsData' => $mapSlotsData,
            'floorPlanData' => $floorPlanData ?? [],
            'totalAvailable' => $totalAvailable,
            'openProposalModal' => false,
            'headingTag' => 'h2',
            'denahTitle' => 'Denah 3D Interaktif',
            'denahSubtitle' => 'Putar 360°, perbesar ke layar penuh, dan ketuk booth untuk melihat ukuran, harga sewa bulanan, atau tenant yang sedang aktif.',
            'showTenantLink' => false,
            'embedded' => true,
        ])

        {{-- ══════════════ 3. DAFTAR SLOT KOSONG PER AREA (TACTILE 3D) ══════════════ --}}
        <section class="sewa-section-block">
            <div class="container">
                <div class="sewa-section-header">
                    <div>
                        <span class="sewa-section-kicker"><i class="bi bi-pin-map-fill"></i> Unit Siap Pakai</span>
                        <h2 class="sewa-section-title">Daftar Kios yang Tersedia</h2>
                        <p class="sewa-section-desc">Pilih nomor slot yang diinginkan untuk melihat posisinya langsung di Denah 3D atau menghubungi pengelola via WhatsApp.</p>
                    </div>
                </div>

                @foreach ($occupancyData as $index => $area)
                    @php
                        $currentAreaStat = collect($areaStats)->firstWhere('name', $area['nama_area']);
                    @endphp

                    @if ($currentAreaStat && $currentAreaStat['available'] > 0)
                        <div class="area-group-block" id="area-{{ $index }}">
                            <div class="area-header-bar">
                                <div class="area-title-wrap">
                                    <div class="area-badge-icon-3d">
                                        <i class="bi bi-shop"></i>
                                    </div>
                                    <div>
                                        <h3 class="area-group-title m-0">{{ $area['nama_area'] }}</h3>
                                        <span class="area-avail-label">
                                            <i class="bi bi-check-circle-fill me-1"></i>{{ $currentAreaStat['available'] }} dari {{ $currentAreaStat['total'] }} slot tersedia
                                        </span>
                                    </div>
                                </div>
                                <div class="area-rate-box text-md-end">
                                    <small class="d-block">Tarif Sewa Dasar</small>
                                    <span class="area-rate-value">Rp {{ number_format($area['harga'] ?? 0, 0, ',', '.') }}</span>
                                    <small>/ bulan</small>
                                </div>
                            </div>

                            <div class="row g-3">
                                @foreach ($area['slots'] as $slot)
                                    @if ($slot['status'] != 'Terisi')
                                        @php
                                            $slotHarga = $slot['harga'] ?? ($area['harga'] ?? 0);
                                            $noHp = '6281398082771';
                                            $pesan = 'Halo Admin, saya tertarik menyewa slot ' . $slot['kode_slot'] . ' di area ' . $area['nama_area'] . '. Mohon informasinya.';
                                            $linkWa = 'https://wa.me/' . $noHp . '?text=' . urlencode($pesan);
                                        @endphp
                                        <div class="col-xl-3 col-lg-4 col-md-6">
                                            <div class="slot-item-card target-slot-available">
                                                <div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <span class="slot-code-pill">
                                                            <i class="bi bi-geo-alt-fill"></i> {{ $slot['kode_slot'] }}
                                                        </span>
                                                        <span class="slot-status-tag">
                                                            <span class="slot-live-dot"></span> Kosong
                                                        </span>
                                                    </div>
                                                    <p class="slot-meta-line mb-2">
                                                        <i class="bi bi-aspect-ratio me-1"></i>{{ $area['nama_area'] }} • {{ $slot['size'] ?? 'Standar' }}
                                                    </p>
                                                    <div class="slot-price-display mb-3">
                                                        Rp {{ number_format($slotHarga, 0, ',', '.') }}
                                                        <span class="slot-price-unit">/ bln</span>
                                                    </div>
                                                </div>

                                                <div class="slot-action-grid">
                                                    <button type="button" class="btn-slot-map-3d" onclick="locateBoothOn3DMap('{{ $slot['kode_slot'] }}')">
                                                        <i class="bi bi-box-seam-fill"></i>
                                                        <span>Lihat di 3D</span>
                                                    </button>
                                                    <a href="{{ $linkWa }}" target="_blank" rel="noopener noreferrer" class="btn-slot-wa-3d">
                                                        <i class="bi bi-whatsapp"></i>
                                                        <span>Sewa WA</span>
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
                    <div class="area-group-block text-center py-5">
                        <div class="sewa-empty-icon-3d mb-3">
                            <i class="bi bi-calendar-x"></i>
                        </div>
                        <h4 class="fw-bold mb-1" style="color: #132A24;">Seluruh Slot Sedang Terisi</h4>
                        <p class="text-muted mb-0">Saat ini seluruh kios tenant telah terisi. Anda tetap dapat memantau posisi tenant melalui Denah 3D di atas.</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- ══════════════ 4. SPESIFIKASI & GALERI KATEGORI KIOS (TACTILE 3D) ══════════════ --}}
        <section class="sewa-section-block">
            <div class="container">
                <div class="sewa-section-header">
                    <div>
                        <span class="sewa-section-kicker"><i class="bi bi-images"></i> Spesifikasi &amp; Dokumentasi Unit</span>
                        <h2 class="sewa-section-title">Tipe &amp; Ukuran Kios</h2>
                        <p class="sewa-section-desc">Ketuk kartu tipe kios untuk membuka galeri dokumentasi foto unit secara lengkap.</p>
                    </div>
                </div>

                <div class="row g-4">
                    {{-- TK --}}
                    <div class="col-md-4">
                        <div class="tier-card-3d" role="button" tabindex="0" onclick="openGallery('kecil')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openGallery('kecil');}">
                            <div class="tier-img-wrap">
                                <img src="{{ asset('images/tk/tk1.jpeg') }}" alt="Tenant Kecil" loading="lazy" decoding="async">
                                <span class="tier-size-pill">Kode TK • 2 x 2 m</span>
                                <span class="tier-photo-btn"><i class="bi bi-images"></i> 5 Foto</span>
                            </div>
                            <div class="tier-body">
                                <h5 class="tier-title">Tenant Kecil (TK)</h5>
                                <p class="tier-desc">Ideal untuk usaha minuman segar, kopi, dessert, dan jajanan ringan.</p>
                                <ul class="tier-spec-list">
                                    <li><i class="bi bi-check-circle-fill"></i><span>Meja saji &amp; kabinet bawah</span></li>
                                    <li><i class="bi bi-check-circle-fill"></i><span>Wastafel pencuci piring</span></li>
                                    <li><i class="bi bi-check-circle-fill"></i><span>Termasuk air, listrik, Wi-Fi &amp; kebersihan</span></li>
                                </ul>
                                <div class="tier-price-row">
                                    <span class="tier-price-label">Harga Sewa</span>
                                    <span class="tier-price-val">
                                        @if($hargaKecil)
                                            Rp {{ number_format($hargaKecil, 0, ',', '.') }}<small> /bln</small>
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TS --}}
                    <div class="col-md-4">
                        <div class="tier-card-3d" role="button" tabindex="0" onclick="openGallery('sedang')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openGallery('sedang');}">
                            <div class="tier-img-wrap">
                                <img src="{{ asset('images/ts/ts7.jpg') }}" alt="Tenant Sedang" loading="lazy" decoding="async">
                                <span class="tier-size-pill">Kode TS • 2.5 x 2.5 m</span>
                                <span class="tier-photo-btn"><i class="bi bi-images"></i> 7 Foto</span>
                            </div>
                            <div class="tier-body">
                                <h5 class="tier-title">Tenant Sedang (TS)</h5>
                                <p class="tier-desc">Dirancang untuk hidangan utama dan masakan dengan kompor.</p>
                                <ul class="tier-spec-list">
                                    <li><i class="bi bi-check-circle-fill"></i><span>Meja tenant &amp; meja kompor</span></li>
                                    <li><i class="bi bi-check-circle-fill"></i><span>Wastafel pencuci piring</span></li>
                                    <li><i class="bi bi-check-circle-fill"></i><span>Termasuk air, listrik, Wi-Fi &amp; kebersihan</span></li>
                                </ul>
                                <div class="tier-price-row">
                                    <span class="tier-price-label">Harga Sewa</span>
                                    <span class="tier-price-val">
                                        @if($hargaSedang)
                                            Rp {{ number_format($hargaSedang, 0, ',', '.') }}<small> /bln</small>
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TB --}}
                    <div class="col-md-4">
                        <div class="tier-card-3d" role="button" tabindex="0" onclick="openGallery('besar')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openGallery('besar');}">
                            <div class="tier-img-wrap">
                                <img src="{{ asset('images/tb/tb9.jpg') }}" alt="Tenant Besar" loading="lazy" decoding="async">
                                <span class="tier-size-pill">Kode TB • 3 x 3 m</span>
                                <span class="tier-photo-btn"><i class="bi bi-images"></i> 9 Foto</span>
                            </div>
                            <div class="tier-body">
                                <h5 class="tier-title">Tenant Besar (TB)</h5>
                                <p class="tier-desc">Kapasitas ruang produksi maksimal di area tengah (island).</p>
                                <ul class="tier-spec-list">
                                    <li><i class="bi bi-check-circle-fill"></i><span>Area persiapan &amp; meja kompor luas</span></li>
                                    <li><i class="bi bi-check-circle-fill"></i><span>Wastafel pencuci piring</span></li>
                                    <li><i class="bi bi-check-circle-fill"></i><span>Termasuk air, listrik, Wi-Fi &amp; kebersihan</span></li>
                                </ul>
                                <div class="tier-price-row">
                                    <span class="tier-price-label">Harga Sewa</span>
                                    <span class="tier-price-val">
                                        @if($hargaBesar)
                                            Rp {{ number_format($hargaBesar, 0, ',', '.') }}<small> /bln</small>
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
        </section>

        {{-- ══════════════ 5. SYARAT KETENTUAN, POTONGAN & REFERENSI MENU ══════════════ --}}
        <section class="sewa-section-block">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="info-panel-card-3d h-100">
                            <span class="sewa-section-kicker mb-2"><i class="bi bi-shield-check"></i> Prosedur Kemitraan</span>
                            <h3 class="info-panel-title">Syarat &amp; Ketentuan Penyewaan</h3>
                            <ul class="rules-3d-list">
                                <li>
                                    <span class="rule-puck-3d puck-r1">1</span>
                                    <div>
                                        <strong>Mengisi Formulir Proposal</strong>
                                        <span>Calon mitra wajib melengkapi formulir pengajuan beserta profil konsep kuliner yang ditawarkan.</span>
                                    </div>
                                </li>
                                <li>
                                    <span class="rule-puck-3d puck-r2">2</span>
                                    <div>
                                        <strong>Menu Tidak Bentrok dengan Tenant Aktif</strong>
                                        <span>Untuk menjaga persaingan sehat, menu utama yang diajukan tidak boleh sama dengan tenant yang sedang beroperasi.</span>
                                    </div>
                                </li>
                                <li>
                                    <span class="rule-puck-3d puck-r3">3</span>
                                    <div>
                                        <strong>Pemisahan Kategori Makanan &amp; Minuman</strong>
                                        <span>Setiap kios difokuskan pada satu kategori (khusus makanan atau khusus minuman).</span>
                                    </div>
                                </li>
                                <li>
                                    <span class="rule-puck-3d puck-r4">4</span>
                                    <div>
                                        <strong>Ketentuan Deposit Awal</strong>
                                        <span>Pembayaran deposit di awal masa sewa sebesar 2 kali tarif sewa bulanan.</span>
                                    </div>
                                </li>
                            </ul>
                            <a href="{{ route('home') }}#form-proposal" class="btn-sewa-3d-primary mt-2">
                                <i class="bi bi-file-earmark-text"></i>
                                <span>Isi Formulir Pengajuan</span>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5 d-flex flex-column gap-4">
                        <div class="discount-banner-card-3d">
                            <div>
                                <span class="discount-eyebrow-pill">
                                    <i class="bi bi-percent me-1"></i> Keringanan Tarif Mitra
                                </span>
                                <h3 class="discount-title">Potongan Sewa 25%</h3>
                                <p class="discount-desc">
                                    Berlaku khusus selama periode libur semester mahasiswa dan bulan Ramadhan untuk membantu efisiensi biaya operasional mitra.
                                </p>
                            </div>
                            <div class="discount-perks-row">
                                <span><i class="bi bi-check2-circle"></i> Beban Operasional Ringan</span>
                                <span><i class="bi bi-check2-circle"></i> Kontrak Transparan</span>
                            </div>
                        </div>

                        <div class="row g-3 flex-grow-1">
                            <div class="col-sm-6">
                                <button type="button" class="catalog-trigger-card-3d h-100 w-100" data-bs-toggle="modal" data-bs-target="#activeMenuModal">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="catalog-icon-3d">
                                            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                                <defs>
                                                    <linearGradient id="sewa3d-menu-doc" x1="5" y1="4" x2="23" y2="24" gradientUnits="userSpaceOnUse">
                                                        <stop offset="0%" stop-color="#214B40"/>
                                                        <stop offset="100%" stop-color="#132A24"/>
                                                    </linearGradient>
                                                </defs>
                                                <rect x="5.5" y="4" width="17" height="20" rx="3.5" fill="url(#sewa3d-menu-doc)"/>
                                                <rect x="9" y="9" width="10" height="2.2" rx="1.1" fill="#F4A26B"/>
                                                <rect x="9" y="13.5" width="8" height="2" rx="1" fill="#FFFDF9" opacity="0.85"/>
                                                <rect x="9" y="17.5" width="6" height="2" rx="1" fill="#FFFDF9" opacity="0.65"/>
                                            </svg>
                                        </span>
                                        <span class="catalog-count-pill pill-emerald">{{ count($activeMenus) }} Menu</span>
                                    </div>
                                    <h6>Menu Tenant Aktif</h6>
                                    <p>Cek daftar menu yang sudah ada agar proposal Anda tidak bentrok.</p>
                                    <span class="catalog-open-link">Lihat daftar <i class="bi bi-arrow-up-right"></i></span>
                                </button>
                            </div>

                            <div class="col-sm-6">
                                <button type="button" class="catalog-trigger-card-3d h-100 w-100" data-bs-toggle="modal" data-bs-target="#recommendedMenuModal">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="catalog-icon-3d">
                                            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                                <defs>
                                                    <linearGradient id="sewa3d-idea-bulb" x1="7" y1="3" x2="21" y2="21" gradientUnits="userSpaceOnUse">
                                                        <stop offset="0%" stop-color="#FCD34D"/>
                                                        <stop offset="100%" stop-color="#C25E28"/>
                                                    </linearGradient>
                                                </defs>
                                                <path d="M14 3.8C9.8 3.8 6.5 7 6.5 11.1C6.5 13.7 7.9 15.9 10 17.2V19.2C10 20 10.6 20.6 11.4 20.6H16.6C17.4 20.6 18 20 18 19.2V17.2C20.1 15.9 21.5 13.7 21.5 11.1C21.5 7 18.2 3.8 14 3.8Z" fill="url(#sewa3d-idea-bulb)"/>
                                                <rect x="10.8" y="22" width="6.4" height="2.4" rx="1.2" fill="#132A24"/>
                                                <path d="M10.4 8.2C11.3 7 12.6 6.3 14.1 6.2" stroke="rgba(255,255,255,0.65)" stroke-width="1.3" stroke-linecap="round"/>
                                            </svg>
                                        </span>
                                        <span class="catalog-count-pill pill-warm">{{ count($recommendedMenus) }} Ide</span>
                                    </div>
                                    <h6>Menu Rekomendasi</h6>
                                    <p>Referensi menu yang diminati pengunjung dan belum terisi kembali.</p>
                                    <span class="catalog-open-link">Lihat ide <i class="bi bi-arrow-up-right"></i></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- MODAL 1: ACTIVE MENUS --}}
    <div class="modal fade" id="activeMenuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content sewa-modal-content">
                <div class="modal-header sewa-modal-header">
                    <div class="flex-grow-1">
                        <h5 class="modal-title fw-bold mb-0" style="color: #132A24;">Daftar Menu Tenant Aktif</h5>
                        <p class="text-muted small mb-0">Total {{ count($activeMenus) }} menu yang saat ini dijual oleh tenant aktif</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('download.menu.aktif') }}" class="btn-modal-pdf">
                            <i class="bi bi-download me-1"></i> Unduh PDF
                        </a>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="px-4 pt-3 pb-2" style="background: #FFFDF9;">
                    <div class="sewa-modal-search">
                        <i class="bi bi-search"></i>
                        <input type="text" placeholder="Cari nama menu aktif..." onkeyup="filterMenus(this, 'active-list')">
                    </div>
                </div>
                <div class="modal-body p-4" style="background: #FFFDF9;">
                    <div class="menu-grid-reference" id="active-list">
                        @forelse($activeMenus as $name)
                            <div class="reference-chip active-chip">{{ $name }}</div>
                        @empty
                            <div class="text-center py-5 text-muted">Tidak ada menu aktif yang terekam.</div>
                        @endforelse
                    </div>
                </div>
                <div class="modal-footer sewa-modal-footer">
                    <button type="button" class="btn-slot-map-3d px-4" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left"></i> <span>Kembali</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL 2: RECOMMENDED MENUS --}}
    <div class="modal fade" id="recommendedMenuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content sewa-modal-content">
                <div class="modal-header sewa-modal-header">
                    <div class="flex-grow-1">
                        <h5 class="modal-title fw-bold mb-0" style="color: #132A24;">Referensi Menu Rekomendasi</h5>
                        <p class="text-muted small mb-0">Daftar {{ count($recommendedMenus) }} menu potensial untuk pengajuan proposal baru</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('download.menu.rekomendasi') }}" class="btn-modal-pdf">
                            <i class="bi bi-download me-1"></i> Unduh PDF
                        </a>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="px-4 pt-3 pb-2" style="background: #FFFDF9;">
                    <div class="sewa-modal-search">
                        <i class="bi bi-search"></i>
                        <input type="text" placeholder="Cari menu rekomendasi..." onkeyup="filterMenus(this, 'recommended-list')">
                    </div>
                </div>
                <div class="modal-body p-4" style="background: #FFFDF9;">
                    <div class="sewa-modal-notice mb-3">
                        <i class="bi bi-info-circle-fill me-1"></i> Daftar ini berisi menu yang banyak dicari pelanggan namun saat ini belum ada tenant yang menjualnya.
                    </div>
                    <div class="menu-grid-reference" id="recommended-list">
                        @forelse($recommendedMenus as $name)
                            <div class="reference-chip recommended-chip">{{ $name }}</div>
                        @empty
                            <div class="text-center py-5 text-muted">Belum ada menu rekomendasi.</div>
                        @endforelse
                    </div>
                </div>
                <div class="modal-footer sewa-modal-footer">
                    <button type="button" class="btn-slot-map-3d px-4" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left"></i> <span>Kembali</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL 3: GALERI FOTO TIPE KIOS --}}
    <div class="modal fade" id="tenantGalleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content sewa-modal-content">
                <div class="modal-header sewa-modal-header px-3 px-sm-4 py-3 d-flex align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <button type="button" class="btn-modal-pdf flex-shrink-0" data-bs-dismiss="modal">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </button>
                        <h5 class="modal-title fw-bold m-0 text-truncate" id="galleryTitle" style="font-size: 1rem; color: #132A24;">Detail Tenant</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <span class="badge rounded-pill px-2.5 py-1" id="galleryCounter" style="background: #132A24; color: #FFFDF9;">1 / 1</span>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body p-0">
                    <div id="carouselTenant" class="carousel slide" data-bs-ride="false">
                        <div class="carousel-inner" id="carouselInner"></div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselTenant" data-bs-slide="prev" style="z-index: 11; width: 12%;">
                            <span class="carousel-control-prev-icon bg-dark bg-opacity-75 rounded-circle p-3" aria-hidden="true" style="background-size: 55%;"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselTenant" data-bs-slide="next" style="z-index: 11; width: 12%;">
                            <span class="carousel-control-next-icon bg-dark bg-opacity-75 rounded-circle p-3" aria-hidden="true" style="background-size: 55%;"></span>
                        </button>
                    </div>
                </div>
                <div class="modal-footer sewa-modal-footer px-3 px-sm-4 py-3 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                    <p id="galleryDesc" class="m-0 small text-secondary text-center text-sm-start">Keterangan foto</p>
                    <div class="d-flex align-items-center gap-2 justify-content-center flex-wrap">
                        <button type="button" class="btn-modal-pdf" data-bs-target="#carouselTenant" data-bs-slide="prev">
                            <i class="bi bi-chevron-left"></i> Sebelumnya
                        </button>
                        <button type="button" class="btn-modal-pdf" data-bs-target="#carouselTenant" data-bs-slide="next">
                            Berikutnya <i class="bi bi-chevron-right"></i>
                        </button>
                        <button type="button" class="btn-slot-map-3d px-3" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg"></i> <span>Tutup</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .sewa-page-wrapper {
            background: #F6F3EC;
            color: #1C1917;
            padding-bottom: 4.5rem;
            overflow-x: hidden;
        }

        /* ══════════════ 1. HERO SHOWCASE (WARM ARCHITECTURAL EMERALD) ══════════════ */
        .sewa-hero {
            position: relative;
            background: linear-gradient(148deg, #132A24 0%, #1C3E35 58%, #10241F 100%);
            padding: 3.1rem 0 5.1rem;
            overflow: hidden;
            color: #FFFDF9;
            border-bottom: 1px solid rgba(255, 253, 249, 0.08);
        }

        .sewa-hero-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 253, 249, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 253, 249, 0.04) 1px, transparent 1px);
            background-size: 36px 36px;
            mask-image: radial-gradient(ellipse at 72% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse at 72% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            pointer-events: none;
        }

        .sewa-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.09em;
            color: #F4EFE6;
            background: rgba(255, 253, 249, 0.1);
            border: 1px solid rgba(255, 253, 249, 0.18);
            padding: 6px 15px;
            border-radius: 999px;
            margin-bottom: 1rem;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }

        .sewa-eyebrow-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #F5A36A;
            box-shadow: 0 0 0 4px rgba(245, 163, 106, 0.25);
        }

        .sewa-headline {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(1.9rem, 3.8vw, 2.85rem);
            letter-spacing: -0.028em;
            color: #FFFDF9 !important;
            line-height: 1.16;
            margin-bottom: 0.75rem;
        }

        .sewa-headline-accent {
            color: #F4A26B;
        }

        .sewa-subheadline {
            color: rgba(246, 243, 236, 0.82);
            font-size: 0.98rem;
            line-height: 1.65;
            max-width: 610px;
            margin-bottom: 0;
        }

        /* Tactile 3D Hero Buttons */
        .btn-sewa-3d-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 21px;
            border-radius: 14px;
            background: linear-gradient(180deg, #DC763D 0%, #C25E28 100%);
            color: #FFFDF9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.89rem;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow:
                0 10px 22px -6px rgba(194, 94, 40, 0.55),
                0 4px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.32);
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.18s ease;
        }
        .btn-sewa-3d-primary:hover {
            transform: translateY(-2px);
            box-shadow:
                0 14px 26px -6px rgba(194, 94, 40, 0.62),
                0 6px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.36);
        }
        .btn-sewa-3d-primary:active {
            transform: translateY(2px);
            box-shadow: 0 4px 10px -4px rgba(194, 94, 40, 0.45), 0 1px 0 #8E3F16;
        }

        .btn-sewa-3d-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 19px;
            border-radius: 14px;
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.16) 0%, rgba(255, 253, 249, 0.08) 100%);
            border: 1px solid rgba(255, 253, 249, 0.24);
            color: #FFFDF9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.89rem;
            text-decoration: none;
            box-shadow:
                0 8px 18px -6px rgba(0, 0, 0, 0.28),
                0 4px 0 rgba(8, 22, 18, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.25);
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.2s ease;
        }
        .btn-sewa-3d-secondary:hover {
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.24) 0%, rgba(255, 253, 249, 0.12) 100%);
            transform: translateY(-2px);
        }
        .btn-sewa-3d-secondary:active {
            transform: translateY(2px);
        }

        /* ══════════════ FLOATING TACTILE 3D METRIC DOCK ══════════════ */
        .sewa-summary-dock-wrap {
            margin-top: -2.8rem;
            position: relative;
            z-index: 15;
        }

        .sewa-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(205px, 1fr));
            gap: 14px;
            width: 100%;
        }

        .summary-metric-card {
            min-width: 0;
            width: 100%;
            background: linear-gradient(180deg, #FFFDF9 0%, #F4EFE5 100%);
            border: 1px solid #E5DDD0;
            border-radius: 20px;
            padding: 18px 19px;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: space-between;
            cursor: pointer;
            text-align: left;
            box-shadow:
                0 14px 30px -12px rgba(19, 42, 36, 0.18),
                0 4px 0 #DDD4C3,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.96);
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .summary-metric-card:hover {
            transform: translateY(-4px);
            border-color: #CFC3AF;
            box-shadow:
                0 20px 36px -14px rgba(19, 42, 36, 0.24),
                0 6px 0 #D3C8B5,
                inset 0 1.5px 0 #FFFFFF;
        }
        .summary-metric-card:active {
            transform: translateY(2px);
            box-shadow: 0 4px 10px -4px rgba(19, 42, 36, 0.16), 0 1px 0 #DDD4C3;
        }

        .summary-metric-card.primary-metric {
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            border-color: rgba(255, 255, 255, 0.2);
            color: #FFFDF9;
            box-shadow:
                0 16px 34px -10px rgba(19, 42, 36, 0.44),
                0 4px 0 #091814,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.25);
        }
        .summary-metric-card.primary-metric:hover {
            box-shadow:
                0 22px 40px -12px rgba(19, 42, 36, 0.52),
                0 6px 0 #091814,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.3);
        }

        .summary-metric-top {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 11px;
        }

        .sewa-metric-icon-3d {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(155deg, #FFFFFF 0%, #ECE4D6 100%);
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow:
                0 5px 10px -4px rgba(28, 25, 23, 0.16),
                0 2px 0 #D5C9B6,
                inset 0 1px 1px #FFFFFF;
        }
        .sewa-metric-icon-3d svg {
            width: 26px;
            height: 26px;
            display: block;
            filter: drop-shadow(0 1.5px 1.5px rgba(28, 25, 23, 0.14));
        }
        .sewa-metric-icon-3d.icon-on-dark {
            background: linear-gradient(155deg, rgba(255, 253, 249, 0.2) 0%, rgba(255, 253, 249, 0.08) 100%);
            border-color: rgba(255, 255, 255, 0.24);
            box-shadow: 0 6px 12px -4px rgba(0, 0, 0, 0.32), 0 2px 0 rgba(6, 17, 14, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .summary-metric-label {
            font-size: 0.79rem;
            font-weight: 800;
            letter-spacing: 0.01em;
            color: #57534E;
            margin-bottom: 4px;
            line-height: 1.25;
        }
        .summary-metric-card.primary-metric .summary-metric-label {
            color: #F4EFE6;
            font-size: 0.84rem;
        }

        .summary-metric-value {
            width: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.68rem;
            font-weight: 800;
            line-height: 1.12;
            color: #132A24;
        }
        .metric-value-unit {
            font-size: 0.88rem;
            font-weight: 600;
            opacity: 0.78;
        }
        .summary-metric-card.primary-metric .summary-metric-value {
            color: #FFFDF9;
        }

        .summary-metric-badge {
            font-size: 0.69rem;
            font-weight: 800;
            padding: 4px 9px;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .badge-avail-soft {
            background: #DCFCE7;
            color: #065F46;
            border: 1px solid #86EFAC;
        }
        .summary-metric-card.primary-metric .badge-avail-soft {
            background: rgba(244, 162, 107, 0.22);
            color: #FDE2CC;
            border-color: rgba(244, 162, 107, 0.4);
        }
        .badge-full-soft {
            background: #EFE9DC;
            color: #6B655D;
            border: 1px solid #DDD4C3;
        }

        .summary-metric-sub {
            width: 100%;
            font-size: 0.76rem;
            font-weight: 600;
            color: #6B655D;
            margin-top: 10px;
            padding-top: 9px;
            border-top: 1px dashed #DFD6C5;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .summary-metric-card.primary-metric .summary-metric-sub {
            color: rgba(246, 243, 236, 0.8);
            border-top-color: rgba(255, 253, 249, 0.18);
        }

        /* ══════════════ SECTION HEADINGS ══════════════ */
        .sewa-section-block {
            padding: 3.1rem 0 0;
        }

        .sewa-section-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 1.5rem;
        }

        .sewa-section-kicker {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #A64B1C;
            background: linear-gradient(180deg, #FFF7F2 0%, #FDECE0 100%);
            border: 1px solid #F2D2BC;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 8px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .sewa-section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(1.42rem, 2.5vw, 1.88rem);
            font-weight: 800;
            color: #132A24;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .sewa-section-desc {
            color: #6B655D;
            font-size: 0.91rem;
            margin: 4px 0 0;
        }

        /* ══════════════ 3. DAFTAR SLOT KOSONG PER AREA ══════════════ */
        .area-group-block {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border: 1px solid #E5DDD0;
            border-radius: 24px;
            padding: 22px 24px;
            margin-bottom: 22px;
            box-shadow:
                0 14px 30px -14px rgba(19, 42, 36, 0.14),
                0 4px 0 #DFD6C5,
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        .area-header-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid #EAE2D4;
        }

        .area-title-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .area-badge-icon-3d {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            color: #FFFDF9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: 0 7px 14px -5px rgba(19, 42, 36, 0.4), 0 3px 0 #091814, inset 0 1.5px 0 rgba(255, 255, 255, 0.28);
        }

        .area-group-title {
            font-size: 1.12rem;
            font-weight: 800;
            color: #132A24;
        }

        .area-avail-label {
            font-size: 0.8rem;
            font-weight: 700;
            color: #059669;
        }

        .area-rate-box small {
            color: #78716C;
            font-size: 0.76rem;
            font-weight: 600;
        }
        .area-rate-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.2rem;
            font-weight: 800;
            color: #132A24;
        }

        .slot-item-card {
            background: linear-gradient(180deg, #FFFFFF 0%, #F5F0E6 100%);
            border: 1px solid #E3DACB;
            border-radius: 18px;
            padding: 16px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow:
                0 8px 18px -10px rgba(19, 42, 36, 0.16),
                0 3px 0 #DCD2C1,
                inset 0 1.5px 0 #FFFFFF;
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .slot-item-card:hover {
            transform: translateY(-3px);
            border-color: #CBBFA8;
            box-shadow:
                0 14px 24px -10px rgba(19, 42, 36, 0.22),
                0 5px 0 #D2C7B4,
                inset 0 1.5px 0 #FFFFFF;
        }

        .slot-code-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 11px;
            border-radius: 10px;
            background: linear-gradient(180deg, #FFF7F2 0%, #FDEEE4 100%);
            border: 1px solid #F3D4C0;
            color: #A64B1C;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 0.86rem;
        }

        .slot-status-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #DCFCE7;
            border: 1px solid #86EFAC;
            color: #065F46;
            font-size: 0.72rem;
            font-weight: 800;
        }

        .slot-live-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #10B981;
        }

        .slot-meta-line {
            font-size: 0.8rem;
            font-weight: 600;
            color: #6B655D;
        }

        .slot-price-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.15rem;
            font-weight: 800;
            color: #132A24;
        }
        .slot-price-unit {
            font-size: 0.78rem;
            font-weight: 600;
            color: #78716C;
        }

        .slot-action-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .btn-slot-map-3d {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 10px;
            border-radius: 11px;
            background: linear-gradient(180deg, #214B40 0%, #132A24 100%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #FFFDF9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 3px 0 #091814, inset 0 1px 0 rgba(255, 255, 255, 0.24);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .btn-slot-map-3d:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 0 #091814, inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }
        .btn-slot-map-3d:active {
            transform: translateY(2px);
            box-shadow: 0 1px 0 #091814;
        }

        .btn-slot-wa-3d {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 10px;
            border-radius: 11px;
            background: linear-gradient(180deg, #229A63 0%, #187C4E 100%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #FFFDF9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 3px 0 #105535, inset 0 1px 0 rgba(255, 255, 255, 0.24);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .btn-slot-wa-3d:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 0 #105535, inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }
        .btn-slot-wa-3d:active {
            transform: translateY(2px);
            box-shadow: 0 1px 0 #105535;
        }

        .sewa-empty-icon-3d {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #132A24;
            background: linear-gradient(155deg, #FFFFFF 0%, #ECE4D6 100%);
            border: 1px solid #DFD5C5;
            box-shadow: 0 4px 0 #D4C8B5, inset 0 1px 0 #FFFFFF;
        }

        /* ══════════════ 4. TIPE & UKURAN KIOS (3D SHOWCASE CARDS) ══════════════ */
        .tier-card-3d {
            background: linear-gradient(180deg, #FFFDF9 0%, #F7F2E9 100%);
            border: 1px solid #E5DDD0;
            border-radius: 22px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            cursor: pointer;
            box-shadow:
                0 14px 30px -14px rgba(19, 42, 36, 0.16),
                0 4px 0 #DDD4C3,
                inset 0 1px 0 #FFFFFF;
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.24s ease;
        }
        .tier-card-3d:hover {
            transform: translateY(-5px);
            box-shadow:
                0 22px 38px -14px rgba(19, 42, 36, 0.24),
                0 6px 0 #D3C8B5,
                inset 0 1px 0 #FFFFFF;
        }

        .tier-img-wrap {
            position: relative;
            height: 205px;
            overflow: hidden;
            background: #132A24;
        }
        .tier-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .tier-card-3d:hover .tier-img-wrap img {
            transform: scale(1.05);
        }

        .tier-size-pill {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 5px 11px;
            border-radius: 999px;
            background: rgba(19, 42, 36, 0.88);
            backdrop-filter: blur(8px);
            color: #FFFDF9;
            font-size: 0.72rem;
            font-weight: 800;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .tier-photo-btn {
            position: absolute;
            bottom: 12px;
            right: 12px;
            padding: 5px 11px;
            border-radius: 10px;
            background: rgba(255, 253, 249, 0.94);
            color: #132A24;
            font-size: 0.73rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.22);
        }

        .tier-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .tier-title {
            font-weight: 800;
            color: #132A24;
            margin-bottom: 5px;
        }
        .tier-desc {
            font-size: 0.84rem;
            color: #6B655D;
            margin-bottom: 14px;
        }

        .tier-spec-list {
            list-style: none;
            padding: 0;
            margin: 0 0 16px;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }
        .tier-spec-list li {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #44403C;
        }
        .tier-spec-list li i {
            color: #059669;
            font-size: 0.9rem;
        }

        .tier-price-row {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px dashed #DFD6C5;
            display: flex;
            align-items: baseline;
            justify-content: space-between;
        }
        .tier-price-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #78716C;
        }
        .tier-price-val {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.2rem;
            font-weight: 800;
            color: #132A24;
        }
        .tier-price-val small {
            font-size: 0.76rem;
            font-weight: 600;
            color: #78716C;
        }

        /* ══════════════ 5. SYARAT, DISKON & REFERENSI MENU ══════════════ */
        .info-panel-card-3d {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border: 1px solid #E5DDD0;
            border-radius: 24px;
            padding: 26px 28px;
            box-shadow:
                0 14px 30px -14px rgba(19, 42, 36, 0.14),
                0 4px 0 #DFD6C5,
                inset 0 1px 0 #FFFFFF;
        }

        .info-panel-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #132A24;
            margin-bottom: 20px;
        }

        .rules-3d-list {
            list-style: none;
            padding: 0;
            margin: 0 0 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .rules-3d-list li {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 12px 14px;
            border-radius: 15px;
            background: #FFFFFF;
            border: 1px solid #EAE2D4;
            box-shadow: 0 2px 0 #E5DDD0;
        }
        .rules-3d-list li strong {
            display: block;
            color: #132A24;
            font-size: 0.92rem;
            margin-bottom: 2px;
        }
        .rules-3d-list li span {
            display: block;
            font-size: 0.82rem;
            color: #6B655D;
            line-height: 1.48;
        }

        .rule-puck-3d {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 0.88rem;
            color: #FFFDF9;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow: inset 0 1.5px 0 rgba(255, 255, 255, 0.35);
        }
        .puck-r1 { background: linear-gradient(155deg, #214B40 0%, #132A24 100%); box-shadow: 0 3px 0 #091814; }
        .puck-r2 { background: linear-gradient(155deg, #E07A42 0%, #C25E28 100%); box-shadow: 0 3px 0 #8E3F16; }
        .puck-r3 { background: linear-gradient(155deg, #34D399 0%, #059669 100%); box-shadow: 0 3px 0 #065F46; }
        .puck-r4 { background: linear-gradient(155deg, #38BDF8 0%, #0284C7 100%); box-shadow: 0 3px 0 #075985; }

        .discount-banner-card-3d {
            background: linear-gradient(148deg, #132A24 0%, #1E443A 62%, #10241F 100%);
            border: 1px solid rgba(255, 253, 249, 0.16);
            border-radius: 24px;
            padding: 24px 26px;
            color: #FFFDF9;
            box-shadow:
                0 18px 36px -14px rgba(19, 42, 36, 0.36),
                0 4px 0 #0A1A16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.18);
        }

        .discount-eyebrow-pill {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(244, 162, 107, 0.2);
            border: 1px solid rgba(244, 162, 107, 0.36);
            color: #F8C49E;
            font-size: 0.73rem;
            font-weight: 800;
            margin-bottom: 10px;
        }
        .discount-title {
            color: #FFFDF9 !important;
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .discount-desc {
            color: rgba(246, 243, 236, 0.8);
            font-size: 0.85rem;
            line-height: 1.55;
            margin-bottom: 14px;
        }
        .discount-perks-row {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 253, 249, 0.16);
            font-size: 0.78rem;
            font-weight: 700;
            color: #F4EFE6;
        }
        .discount-perks-row i {
            color: #F4A26B;
            margin-right: 4px;
        }

        .catalog-trigger-card-3d {
            background: linear-gradient(180deg, #FFFDF9 0%, #F4EFE5 100%);
            border: 1px solid #E5DDD0;
            border-radius: 20px;
            padding: 18px;
            text-align: left;
            display: flex;
            flex-direction: column;
            cursor: pointer;
            box-shadow:
                0 12px 24px -12px rgba(19, 42, 36, 0.16),
                0 4px 0 #DDD4C3,
                inset 0 1.5px 0 #FFFFFF;
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease;
        }
        .catalog-trigger-card-3d:hover {
            transform: translateY(-4px);
            box-shadow:
                0 18px 30px -12px rgba(19, 42, 36, 0.22),
                0 6px 0 #D3C8B5,
                inset 0 1.5px 0 #FFFFFF;
        }
        .catalog-trigger-card-3d:active {
            transform: translateY(2px);
            box-shadow: 0 3px 8px rgba(19, 42, 36, 0.14), 0 1px 0 #DDD4C3;
        }

        .catalog-icon-3d {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(155deg, #FFFFFF 0%, #ECE4D6 100%);
            border: 1px solid #FFFFFF;
            box-shadow: 0 4px 8px -3px rgba(28, 25, 23, 0.16), 0 2px 0 #D6CBB8;
        }
        .catalog-icon-3d svg {
            width: 24px;
            height: 24px;
            display: block;
        }

        .catalog-count-pill {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
        }
        .pill-emerald {
            background: #DCFCE7;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }
        .pill-warm {
            background: #FEF3C7;
            color: #B45309;
            border: 1px solid #FDE68A;
        }

        .catalog-trigger-card-3d h6 {
            font-weight: 800;
            color: #132A24;
            margin-bottom: 5px;
        }
        .catalog-trigger-card-3d p {
            font-size: 0.8rem;
            color: #6B655D;
            line-height: 1.48;
            margin-bottom: 12px;
        }
        .catalog-open-link {
            margin-top: auto;
            font-size: 0.78rem;
            font-weight: 800;
            color: #C25E28;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        /* ══════════════ MODALS & GALLERY ══════════════ */
        .sewa-modal-content {
            border: 1px solid #E5DDD0;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(19, 42, 36, 0.24);
        }
        .sewa-modal-header {
            background: #FAF6EE;
            border-bottom: 1px solid #EAE2D4;
            padding: 18px 24px;
        }
        .sewa-modal-footer {
            background: #FAF6EE;
            border-top: 1px solid #EAE2D4;
            padding: 14px 24px;
        }

        .btn-modal-pdf {
            display: inline-flex;
            align-items: center;
            padding: 6px 13px;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1px solid #D8CEBC;
            color: #132A24 !important;
            font-size: 0.78rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 0 #DDD4C3;
            transition: background 0.16s ease, color 0.16s ease;
        }
        .btn-modal-pdf:hover {
            background: #132A24;
            border-color: #132A24;
            color: #FFFDF9 !important;
        }

        .sewa-modal-search {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #FFFFFF;
            border: 1.5px solid #DFD6C5;
            border-radius: 13px;
            padding: 8px 14px;
        }
        .sewa-modal-search i { color: #8A8175; }
        .sewa-modal-search input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 0.88rem;
            font-weight: 600;
            color: #1C1917;
        }

        .sewa-modal-notice {
            background: #FEF3C7;
            border: 1px solid #FDE68A;
            color: #92400E;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .menu-grid-reference {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .reference-chip {
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            border: 1px solid transparent;
        }
        .active-chip {
            background: #F4EFE5;
            color: #132A24;
            border-color: #DFD5C5;
        }
        .recommended-chip {
            background: #FFF7ED;
            color: #9A3412;
            border-color: #FED7AA;
        }

        .gallery-image-wrapper {
            position: relative;
            height: 430px;
            background: #132A24;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .gallery-image-blur {
            position: absolute;
            inset: -20px;
            background-size: cover;
            background-position: center;
            filter: blur(22px) brightness(0.45);
            transform: scale(1.1);
        }
        .gallery-main-img {
            position: relative;
            z-index: 2;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        @media (max-width: 767.98px) {
            .sewa-hero {
                padding: 2.3rem 0 4.3rem;
            }
            .sewa-summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
            .summary-metric-card.primary-metric {
                grid-column: span 2;
            }
            .summary-metric-card {
                padding: 13px 12px;
                border-radius: 17px;
            }
            .summary-metric-top {
                margin-bottom: 9px;
            }
            .summary-metric-label {
                font-size: 0.74rem;
            }
            .summary-metric-value {
                font-size: 1.3rem;
            }
            .summary-metric-badge {
                font-size: 0.65rem;
                padding: 3px 8px;
            }
            .summary-metric-sub {
                font-size: 0.7rem;
                margin-top: 8px;
                padding-top: 7px;
            }
            .sewa-metric-icon-3d {
                width: 34px;
                height: 34px;
                border-radius: 10px;
            }
            .sewa-metric-icon-3d svg {
                width: 21px;
                height: 21px;
            }
            .area-group-block {
                padding: 16px;
                border-radius: 18px;
            }
            .info-panel-card-3d,
            .discount-banner-card-3d {
                padding: 20px;
                border-radius: 19px;
            }
            .gallery-image-wrapper {
                height: 280px;
            }
        }
    </style>
    @endpush

    <script>
        function filterMenus(inputEl, listId) {
            const q = (inputEl.value || '').toLowerCase().trim();
            const containerEl = document.getElementById(listId);
            if (!containerEl) return;
            containerEl.querySelectorAll('.reference-chip').forEach(chip => {
                const text = (chip.textContent || '').toLowerCase();
                chip.style.display = text.includes(q) ? '' : 'none';
            });
        }

        function scrollToFirstAvailable() {
            const mapSection = document.getElementById('denah-3d-section');
            if (mapSection) {
                mapSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                const filterKosongBtn = document.querySelector('.filter-avail-btn');
                if (filterKosongBtn && typeof set3DFilter === 'function') {
                    set3DFilter('kosong', filterKosongBtn);
                }
            }
        }

        function scrollToArea(elementId) {
            const element = document.getElementById(elementId);
            if (element) {
                const y = element.getBoundingClientRect().top + window.scrollY - 90;
                window.scrollTo({ top: y, behavior: 'smooth' });
            }
        }

        const galleryData = {
            'kecil': {
                title: "Galeri Tipe Kecil (2 x 2 m)",
                desc: "Contoh unit untuk kategori minuman, kopi, dan jajanan ringan.",
                images: [
                    "{{ asset('images/tk/tk1.jpeg') }}",
                    "{{ asset('images/tk/tk2.jpeg') }}",
                    "{{ asset('images/tk/tk3.jpeg') }}",
                    "{{ asset('images/tk/tk4.jpeg') }}",
                    "{{ asset('images/tk/tk5.jpeg') }}",
                ]
            },
            'sedang': {
                title: "Galeri Tipe Sedang (2.5 x 2.5 m)",
                desc: "Unit kios dengan area meja kompor dan persiapan makanan.",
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
                title: "Galeri Tipe Besar (3 x 3 m)",
                desc: "Unit kios kapasitas besar untuk operasional dapur penuh.",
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
            const counterEl = document.getElementById('galleryCounter');
            if (counterEl) {
                counterEl.innerText = `1 / ${data.images.length}`;
            }
            const carouselInner = document.getElementById('carouselInner');
            carouselInner.innerHTML = '';
            data.images.forEach((imgUrl, index) => {
                const isActive = index === 0 ? 'active' : '';
                carouselInner.innerHTML += `
                <div class="carousel-item ${isActive}" data-index="${index + 1}" data-total="${data.images.length}">
                    <div class="gallery-image-wrapper">
                        <div class="gallery-image-blur" style="background-image: url('${imgUrl}')"></div>
                        <img src="${imgUrl}" class="gallery-main-img" alt="Foto Tenant">
                    </div>
                </div>
            `;
            });
            const carouselEl = document.getElementById('carouselTenant');
            if (carouselEl && !carouselEl.dataset.counterBound) {
                carouselEl.addEventListener('slid.bs.carousel', function (event) {
                    const item = event.relatedTarget;
                    if (item && counterEl) {
                        counterEl.innerText = `${item.getAttribute('data-index')} / ${item.getAttribute('data-total')}`;
                    }
                });
                carouselEl.dataset.counterBound = '1';
            }
            const modalEl = document.getElementById('tenantGalleryModal');
            const myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
            myModal.show();
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.location.hash === '#denah-3d-section') {
                const mapSection = document.getElementById('denah-3d-section');
                if (mapSection) {
                    setTimeout(() => mapSection.scrollIntoView({ behavior: 'smooth', block: 'start' }), 150);
                }
            }
        });
    </script>
@endsection
