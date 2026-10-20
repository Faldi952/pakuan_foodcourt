@extends('landing.layout')
@section('title', $tenant->nama_tenant . ' - Menu')

@section('content')

    {{-- 1. LIBRARY LIGHTBOX --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox-plus-jquery.min.js"></script>

    @php
        $rawPhone = $tenant->no_whatsapp ?? '';
        $phone = $rawPhone;
        if (substr($rawPhone, 0, 1) == '0') {
            $phone = '62' . substr($rawPhone, 1);
        }
        $isOpen = $tenant->is_open ?? false;
        $isWaActive = $tenant->is_wa_active ?? true;

        // Inisial avatar cadangan jika foto tidak ada / gagal load
        $tenantName = trim($tenant->nama_tenant ?? 'Tenant');
        $words = preg_split('/\s+/', $tenantName);
        if (count($words) >= 2) {
            $initials = strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
        } else {
            $initials = strtoupper(mb_substr($tenantName, 0, 2));
        }
    @endphp

    <div class="tenant-detail-page-3d">
        <div class="container">

            <!-- Breadcrumb Modern (Desktop) -->
            <nav aria-label="breadcrumb" class="breadcrumb-3d reveal d-none d-md-block">
                <ol class="breadcrumb-list-3d">
                    <li class="breadcrumb-item-3d">
                        <a href="{{ route('daftar.tenant') }}">
                            <i class="bi bi-house-door me-1"></i> Tenant
                        </a>
                    </li>
                    <li class="breadcrumb-sep-3d"><i class="bi bi-chevron-right"></i></li>
                    <li class="breadcrumb-item-3d active">{{ $tenant->nama_tenant }}</li>
                </ol>
            </nav>

            <!-- Tenant Hero Showcase Card (Modern Redesign) -->
            <div class="tenant-hero-card {{ !$isOpen ? 'is-closed' : '' }} reveal-3d">

                <!-- 1. Hero Cover Banner with Mesh Gradient -->
                <div class="tenant-cover-banner">
                    <div class="cover-mesh-bg"></div>
                    <div class="cover-pattern-grid"></div>
                    <div class="cover-gradient-overlay"></div>

                    <!-- Top Navigation Bar inside Cover -->
                    <div class="cover-top-bar">
                        <a href="{{ route('daftar.tenant') }}" class="glass-nav-btn" onclick="if (document.referrer && document.referrer.includes(window.location.host)) { history.back(); return false; }" title="Kembali ke Daftar Tenant">
                            <i class="bi bi-chevron-left"></i>
                            <span>Kembali</span>
                        </a>

                        <div class="d-flex align-items-center gap-2">
                            <span class="status-badge-glass {{ $isOpen ? 'is-open' : 'is-closed' }}">
                                <span class="status-pulse-dot"></span>
                                <span>{{ $isOpen ? 'BUKA' : 'TUTUP' }}</span>
                            </span>

                            @if($rawPhone && $isWaActive)
                                <a href="https://wa.me/{{ $phone }}?text=Halo%20{{ urlencode($tenant->nama_tenant) }},%20apakah%20toko%20sudah%20buka?" target="_blank" class="glass-nav-btn wa-glass-btn" title="Chat WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 2. Profile Content Area -->
                <div class="tenant-profile-content">
                    <div class="row align-items-center">

                        <!-- Left: Avatar Column -->
                        <div class="col-md-auto text-center">
                            <div class="tenant-avatar-wrapper">
                                <div class="tenant-avatar-frame">
                                    @if ($tenant->foto_tenant_path)
                                        <a href="{{ asset('storage/' . $tenant->foto_tenant_path) }}"
                                            data-lightbox="tenant-gallery" data-title="{{ $tenant->nama_tenant }}" class="tenant-avatar-link">
                                            <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}"
                                                alt="{{ $tenant->nama_tenant }}"
                                                class="tenant-avatar-img"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div class="tenant-avatar-fallback" style="display: none;">
                                                <span class="fallback-initials">{{ $initials }}</span>
                                                <i class="bi bi-shop fallback-subicon"></i>
                                            </div>
                                        </a>
                                    @else
                                        <div class="tenant-avatar-fallback">
                                            <span class="fallback-initials">{{ $initials }}</span>
                                            <i class="bi bi-shop fallback-subicon"></i>
                                        </div>
                                    @endif
                                    <span class="avatar-status-dot {{ $isOpen ? 'online' : 'offline' }}" title="{{ $isOpen ? 'Tenant Sedang Buka' : 'Tenant Sedang Tutup' }}"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Identity & Meta Column -->
                        <div class="col-md text-center text-md-start">
                            <div class="tenant-heading-wrap d-flex align-items-center justify-content-center justify-content-md-start gap-2 flex-wrap mb-2">
                                <h1 class="tenant-name-heading mb-0">{{ $tenant->nama_tenant }}</h1>
                                <span class="badge-verified" title="Tenant Resmi Pakuan Food Court">
                                    <i class="bi bi-patch-check-fill text-primary"></i>
                                    <span class="d-none d-sm-inline">Resmi</span>
                                </span>
                                <span class="status-pill-desktop d-none d-md-inline-flex {{ $isOpen ? 'pill-open' : 'pill-closed' }}">
                                    <i class="bi {{ $isOpen ? 'bi-shop' : 'bi-lock-fill' }}"></i>
                                    {{ $isOpen ? 'Buka Sekarang' : 'Sedang Tutup' }}
                                </span>
                            </div>

                            <!-- Meta Chips Strip -->
                            <div class="tenant-meta-strip d-flex align-items-center justify-content-center justify-content-md-start flex-wrap gap-2 mb-3">
                                <span class="meta-chip chip-stand">
                                    <i class="bi bi-tag-fill"></i>
                                    <span>Stand <strong>{{ $tenant->kode_tenant }}</strong></span>
                                </span>
                                @if($tenant->nama_pemilik)
                                    <span class="meta-chip chip-owner">
                                        <i class="bi bi-person-fill"></i>
                                        <span>{{ $tenant->nama_pemilik }}</span>
                                    </span>
                                @endif
                                <span class="meta-chip chip-rating">
                                    <i class="bi bi-star-fill text-warning"></i>
                                    <span>4.8 Rating</span>
                                </span>
                                <span class="meta-chip chip-location d-none d-sm-inline-flex">
                                    <i class="bi bi-geo-alt-fill text-danger"></i>
                                    <span>Pakuan Food Court</span>
                                </span>
                            </div>

                            <!-- Bio Description -->
                            <p class="tenant-bio-text mx-auto mx-md-0 mb-3">
                                @if ($isOpen)
                                    Menyajikan aneka menu andalan berkualitas dengan bahan-bahan segar setiap hari. Pesan sekarang melalui WhatsApp atau nikmati langsung di tempat!
                                @else
                                    <span class="text-danger fw-bold"><i class="bi bi-door-closed-fill me-1"></i> Saat ini tenant sedang tutup.</span> Silakan hubungi pemilik untuk info jam operasional atau jadwal buka selanjutnya.
                                @endif
                            </p>

                            <!-- CTA Buttons Row -->
                            <div class="tenant-cta-row d-flex align-items-center justify-content-center justify-content-md-start flex-wrap gap-2 pt-1">
                                @if($rawPhone && $isWaActive)
                                    <a href="https://wa.me/{{ $phone }}?text=Halo%20{{ urlencode($tenant->nama_tenant) }},%20saya%20ingin%20tanya%20menu%20dan%20memesan"
                                        target="_blank" class="btn-cta-wa">
                                        <i class="bi bi-whatsapp"></i>
                                        <span>Hubungi Penjual</span>
                                    </a>
                                @endif

                                <a href="#menuCardsContainer" class="btn-cta-menu" onclick="event.preventDefault(); document.getElementById('menuCardsContainer').scrollIntoView({ behavior: 'smooth' });">
                                    <i class="bi bi-book-half"></i>
                                    <span>Lihat Menu ({{ $tenant->menus->count() }})</span>
                                </a>

                                <a href="{{ route('daftar.tenant') }}" class="btn-cta-back d-none d-md-inline-flex" onclick="if (document.referrer && document.referrer.includes(window.location.host)) { history.back(); return false; }">
                                    <i class="bi bi-arrow-left"></i>
                                    <span>Kembali</span>
                                </a>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <!-- Menu Section -->
            <div class="menu-section-3d">
                <div class="section-header-3d reveal">
                    <div class="section-title-group-3d">
                        <div class="section-icon-3d {{ !$isOpen ? 'grayscale' : '' }}">
                            <i class="bi bi-card-list"></i>
                        </div>
                        <h2 class="section-title-text-3d">Daftar Menu</h2>
                    </div>
                    <div class="section-line-3d"></div>
                </div>

                @php
                    $tenantJenisList = $tenant->menus->pluck('jenis_menu')->filter(function($val) {
                        return !empty($val) && $val !== '-';
                    })->unique()->values();
                @endphp

                @if($tenantJenisList->count() > 1)
                    <div class="category-filter-scroll-container mb-4">
                        <button type="button" class="btn-menu-filter-pill active" onclick="filterMenuByJenis('all', this)">
                            <i class="bi bi-grid-fill me-1"></i> Semua Menu
                        </button>
                        @foreach($tenantJenisList as $jName)
                            <button type="button" class="btn-menu-filter-pill" onclick="filterMenuByJenis('{{ strtolower($jName) }}', this)">
                                @if(stripos($jName, 'minum') !== false)
                                    <i class="bi bi-cup-straw me-1"></i>
                                @elseif(stripos($jName, 'berat') !== false)
                                    <i class="bi bi-egg-fried me-1"></i>
                                @elseif(stripos($jName, 'ringan') !== false || stripos($jName, 'snack') !== false)
                                    <i class="bi bi-cookie me-1"></i>
                                @else
                                    <i class="bi bi-tag-fill me-1"></i>
                                @endif
                                {{ $jName }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="row g-4" id="menuCardsContainer">
                    @forelse($tenant->menus as $menu)
                        @php
                            $hasVariants = $menu->variants && $menu->variants->isNotEmpty();
                            
                            // Hitung harga valid: anak ukuran (parent_id tidak null), atau varian mandiri (tanpa anak dan harga > 0), atau harga_menu
                            if ($hasVariants) {
                                $childPrices = $menu->variants->where('tipe', '===', 'ukuran')->whereNotNull('parent_id')->pluck('harga');
                                if ($childPrices->isEmpty()) {
                                    $standalonePrices = $menu->variants->filter(fn($v) => $v->tipe !== 'addon' && $v->harga > 0)->pluck('harga');
                                    $validPrices = $standalonePrices->isNotEmpty() ? $standalonePrices : collect([$menu->harga_menu ?? 0]);
                                } else {
                                    $validPrices = $childPrices;
                                }
                                $minHarga = $validPrices->min() ?? ($menu->harga_menu ?? 0);
                                $maxHarga = $validPrices->max() ?? ($menu->harga_menu ?? 0);
                            } else {
                                $minHarga = $menu->harga_menu ?? 0;
                                $maxHarga = $menu->harga_menu ?? 0;
                            }

                            $pesan = 'Halo ' . $tenant->nama_tenant . ', saya ingin pesan menu: *' . $menu->nama_menu . '*';
                            $linkWa = 'https://wa.me/' . $phone . '?text=' . rawurlencode($pesan);
                        @endphp

                        <div class="col-lg-6 reveal menu-item-col" data-jenis="{{ strtolower($menu->jenis_menu ?? '') }}" data-kategori="{{ strtolower($menu->kategori_menu ?? '') }}" style="transition-delay: {{ $loop->index * 0.05 }}s;">
                            <div class="menu-card-3d">
                                
                                {{-- 1. DESKTOP VIEW: Card Horizontal Lengkap --}}
                                <div class="menu-card-inner-3d d-none d-md-flex {{ !$isOpen ? 'menu-disabled-3d' : '' }}">
                                    <!-- Menu Image -->
                                    <div class="menu-image-3d">
                                        @if ($menu->foto_menu_path)
                                            <a href="{{ asset('storage/' . $menu->foto_menu_path) }}"
                                                data-lightbox="menu-gallery" data-title="{{ $menu->nama_menu }}">
                                                <img src="{{ asset('storage/' . $menu->foto_menu_path) }}"
                                                    alt="{{ $menu->nama_menu }}" loading="lazy" decoding="async">
                                                <div class="menu-img-overlay-3d">
                                                    <i class="bi bi-zoom-in text-white fs-1"></i>
                                                </div>
                                            </a>
                                        @else
                                            <div class="menu-img-placeholder-3d">
                                                <i class="bi bi-cup-straw"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Menu Content -->
                                    <div class="menu-content-3d">
                                        <div class="menu-info-3d">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <h5 class="menu-name-3d">{{ $menu->nama_menu }}</h5>
                                                <span class="menu-type-badge-3d">
                                                    {{ $menu->jenis_menu ?? 'Makanan' }}
                                                </span>
                                            </div>

                                            @if($hasVariants)
                                                @php
                                                    $rasaVariants = $menu->variants->filter(fn($v) => ($v->tipe === 'varian' || (!$v->tipe && $v->tipe !== 'addon' && $v->tipe !== 'ukuran')) && empty($v->parent_id));
                                                    $allUkuranVariants = $menu->variants->where('tipe', '===', 'ukuran');
                                                    $toppingVariants = $menu->variants->where('tipe', '===', 'addon');
                                                @endphp
                                                <div class="d-flex align-items-center flex-wrap gap-1.5 mt-1 mb-1">
                                                    @if($rasaVariants->count() > 0)
                                                        <span class="badge rounded-pill px-2 py-0.5" style="font-size: 0.7rem; font-weight: 700; background: rgba(168,85,247,0.15); color: #c084fc; border: 1px solid rgba(168,85,247,0.3);">
                                                            <i class="bi bi-palette-fill me-1"></i> {{ $rasaVariants->count() }} Rasa
                                                        </span>
                                                    @endif
                                                    @if($allUkuranVariants->count() > 0)
                                                        <span class="badge rounded-pill px-2 py-0.5" style="font-size: 0.7rem; font-weight: 700; background: rgba(6,182,212,0.15); color: #06b6d4; border: 1px solid rgba(6,182,212,0.3);">
                                                            <i class="bi bi-aspect-ratio me-1"></i> {{ $allUkuranVariants->count() }} Pilihan Ukuran
                                                        </span>
                                                    @endif
                                                    @if($toppingVariants->count() > 0)
                                                        <span class="badge rounded-pill px-2 py-0.5" style="font-size: 0.7rem; font-weight: 700; background: rgba(16,185,129,0.15); color: #10b981; border: 1px solid rgba(16,185,129,0.3);">
                                                            <i class="bi bi-plus-square-dotted me-1"></i> {{ $toppingVariants->count() }} Topping
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif

                                            <p class="menu-desc-3d">
                                                {{ Str::limit($menu->deskripsi ?? 'Menu lezat yang wajib dicoba!', 60) }}
                                            </p>
                                        </div>

                                        <!-- Footer: Harga & Tombol WA / Varian -->
                                        <div class="menu-footer-3d">
                                            <span class="menu-price-3d {{ !$isOpen ? 'text-muted' : '' }}">
                                                @if($hasVariants)
                                                    @if($minHarga == $maxHarga)
                                                        Rp {{ number_format($minHarga, 0, ',', '.') }}
                                                    @else
                                                        <span style="font-size:0.75rem; font-weight:normal; display:block; color:var(--text-muted); line-height:1">Mulai dari</span>
                                                        Rp {{ number_format($minHarga, 0, ',', '.') }}
                                                    @endif
                                                @else
                                                    Rp {{ number_format($menu->harga_menu ?? 0, 0, ',', '.') }}
                                                @endif
                                            </span>

                                            @if ($isOpen)
                                                @if($hasVariants)
                                                    <button type="button" class="btn-order-3d" onclick="openVariantModal({{ json_encode($menu) }})">
                                                        <i class="bi bi-sliders"></i>
                                                        <span>Pilih Opsi</span>
                                                    </button>
                                                @elseif($rawPhone && $isWaActive)
                                                    <a href="{{ $linkWa }}" target="_blank" class="btn-order-3d">
                                                        <i class="bi bi-whatsapp"></i>
                                                        <span>Pesan</span>
                                                    </a>
                                                @else
                                                    <span class="badge bg-secondary rounded-pill px-3 py-1.5" style="font-size: 0.75rem;">
                                                        <i class="bi bi-slash-circle me-1"></i> WA Nonaktif
                                                    </span>
                                                @endif
                                            @else
                                                <button disabled class="btn-closed-3d">
                                                    <i class="bi bi-lock-fill"></i>
                                                    <span>Tutup</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- 2. MOBILE VIEW: Accordion / Dropdown Ringkas (Hemat Scroll) --}}
                                <div class="menu-card-mobile-accordion d-md-none {{ !$isOpen ? 'menu-disabled-3d' : '' }}">
                                    <div class="mobile-menu-header" onclick="toggleMobileMenu({{ $menu->id }})">
                                        <div class="d-flex align-items-center gap-2.5 flex-grow-1" style="min-width: 0;">
                                            @if($menu->foto_menu_path)
                                                <div class="mobile-menu-thumb">
                                                    <img src="{{ asset('storage/' . $menu->foto_menu_path) }}" alt="{{ $menu->nama_menu }}" loading="lazy">
                                                </div>
                                            @else
                                                <div class="mobile-menu-icon">
                                                    @if(stripos($menu->jenis_menu ?? '', 'minum') !== false)
                                                        <i class="bi bi-cup-straw"></i>
                                                    @elseif(stripos($menu->jenis_menu ?? '', 'berat') !== false)
                                                        <i class="bi bi-egg-fried"></i>
                                                    @elseif(stripos($menu->jenis_menu ?? '', 'snack') !== false || stripos($menu->jenis_menu ?? '', 'ringan') !== false)
                                                        <i class="bi bi-cookie"></i>
                                                    @else
                                                        <i class="bi bi-cup-hot-fill"></i>
                                                    @endif
                                                </div>
                                            @endif
                                            <div class="text-truncate">
                                                <div class="mobile-menu-title text-truncate">{{ $menu->nama_menu }}</div>
                                                <div class="mobile-menu-sub">
                                                    <span class="badge-mobile-type">{{ $menu->jenis_menu ?? 'Menu' }}</span>
                                                    @if($hasVariants)
                                                        @php
                                                            $countRasa = $menu->variants->filter(fn($v) => ($v->tipe === 'varian' || (!$v->tipe && $v->tipe !== 'addon' && $v->tipe !== 'ukuran')) && empty($v->parent_id))->count();
                                                        @endphp
                                                        @if($countRasa > 0)
                                                            <span class="badge-mobile-variant">&bull; {{ $countRasa }} Pilihan Rasa</span>
                                                        @else
                                                            <span class="badge-mobile-variant">&bull; {{ $menu->variants->count() }} Pilihan</span>
                                                        @endif
                                                    @elseif($menu->kategori_menu && $menu->kategori_menu != '-')
                                                        <span class="text-muted" style="font-size: 0.72rem;">&bull; {{ $menu->kategori_menu }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                            <span class="mobile-menu-price">
                                                @if($hasVariants)
                                                    @if($minHarga == $maxHarga)
                                                        Rp {{ number_format($minHarga, 0, ',', '.') }}
                                                    @else
                                                        <span style="font-size:0.68rem; font-weight:normal; color:#94a3b8">Mulai</span> Rp {{ number_format($minHarga, 0, ',', '.') }}
                                                    @endif
                                                @else
                                                    Rp {{ number_format($menu->harga_menu ?? 0, 0, ',', '.') }}
                                                @endif
                                            </span>
                                            <i class="bi bi-chevron-down mobile-chevron" id="chevron-{{ $menu->id }}"></i>
                                        </div>
                                    </div>

                                    {{-- Konten Dropdown (Terbuka saat diklik) --}}
                                    <div class="mobile-menu-collapse" id="collapse-menu-{{ $menu->id }}">
                                        <div class="mobile-menu-body">
                                            @if($menu->foto_menu_path)
                                                <div class="mobile-photo-preview mb-3">
                                                    <a href="{{ asset('storage/' . $menu->foto_menu_path) }}" data-lightbox="menu-gallery-mobile" data-title="{{ $menu->nama_menu }}">
                                                        <img src="{{ asset('storage/' . $menu->foto_menu_path) }}" alt="{{ $menu->nama_menu }}">
                                                        <div class="mobile-photo-tag">
                                                            <i class="bi bi-zoom-in"></i> Klik untuk memperbesar
                                                        </div>
                                                    </a>
                                                </div>
                                            @else
                                                <div class="mobile-no-photo-badge mb-2">
                                                    <i class="bi bi-image text-muted"></i> <span>Foto belum tersedia untuk menu ini</span>
                                                </div>
                                            @endif

                                            @if($menu->deskripsi)
                                                <p class="mobile-menu-desc mb-3">{{ $menu->deskripsi }}</p>
                                            @endif

                                            @if($hasVariants)
                                                @php
                                                    $mRasa = $menu->variants->filter(fn($v) => ($v->tipe === 'varian' || (!$v->tipe && $v->tipe !== 'addon' && $v->tipe !== 'ukuran')) && empty($v->parent_id));
                                                    $mTopping = $menu->variants->where('tipe', '===', 'addon');
                                                    $mAllUkuran = $menu->variants->where('tipe', '===', 'ukuran');
                                                @endphp
                                                <div class="mb-3 p-3 rounded-3" style="background: #ffffff; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                                                    @if($mRasa->isNotEmpty())
                                                        <div>
                                                            <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                                                <span class="small fw-bold" style="font-size: 0.76rem; color: #7c3aed;">
                                                                    <i class="bi bi-palette-fill me-1"></i> Pilihan Rasa & Ukuran:
                                                                </span>
                                                                <span class="text-muted" style="font-size: 0.68rem;">{{ $mRasa->count() }} Varian</span>
                                                            </div>
                                                            <div class="d-flex flex-column gap-2">
                                                                @foreach($mRasa as $r)
                                                                    @php
                                                                        $rUkurans = $menu->variants->where('parent_id', '===', $r->id);
                                                                    @endphp
                                                                    <div class="p-2 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                                                        <div class="d-flex align-items-center justify-content-between mb-1.5">
                                                                            <span class="fw-bold text-dark" style="font-size: 0.82rem;">
                                                                                <i class="bi bi-check2-circle text-primary me-1" style="font-size: 0.78rem;"></i>{{ $r->nama_varian }}
                                                                            </span>
                                                                            @if($rUkurans->isEmpty() && $r->harga > 0)
                                                                                <span class="fw-bold text-success" style="font-size: 0.78rem;">Rp {{ number_format($r->harga, 0, ',', '.') }}</span>
                                                                            @endif
                                                                        </div>
                                                                        @if($rUkurans->isNotEmpty())
                                                                            <div class="d-flex flex-wrap gap-1.5">
                                                                                @foreach($rUkurans as $u)
                                                                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill" style="font-size: 0.7rem; font-weight: 600; background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b;">
                                                                                        <span class="badge rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width: 14px; height: 14px; background: rgba(6,182,212,0.15); color: #0891b2; font-size: 0.6rem;">{{ substr($u->nama_varian, 0, 1) }}</span>
                                                                                        <span>{{ $u->nama_varian }}</span>
                                                                                        <span class="fw-bold" style="color: #059669;">Rp {{ number_format($u->harga, 0, ',', '.') }}</span>
                                                                                    </span>
                                                                                @endforeach
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @elseif($mAllUkuran->isNotEmpty())
                                                        <div>
                                                            <div class="d-flex align-items-center justify-content-between mb-2 pb-1 border-bottom">
                                                                <span class="small fw-bold text-info" style="font-size: 0.76rem;">
                                                                    <i class="bi bi-aspect-ratio me-1"></i> Pilihan Ukuran:
                                                                </span>
                                                            </div>
                                                            <div class="d-flex flex-wrap gap-1.5">
                                                                @foreach($mAllUkuran as $v)
                                                                    <span class="d-inline-flex align-items-center gap-1 px-2.5 py-1 rounded-pill" style="font-size: 0.72rem; font-weight: 600; background: #f8fafc; border: 1px solid #cbd5e1; color: #1e293b;">
                                                                        <span>{{ $v->nama_varian }}</span>
                                                                        <span class="fw-bold" style="color: #059669;">Rp {{ number_format($v->harga, 0, ',', '.') }}</span>
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if($mTopping->isNotEmpty())
                                                        <div class="mt-2.5 pt-2 border-top">
                                                            <span class="d-block small fw-bold text-success mb-1.5" style="font-size: 0.74rem;">
                                                                <i class="bi bi-plus-square-dotted me-1"></i> Pilihan Topping Ekstra:
                                                            </span>
                                                            <div class="d-flex flex-wrap gap-1.5">
                                                                @foreach($mTopping as $v)
                                                                    <span class="d-inline-flex align-items-center gap-1 px-2 py-0.5 rounded-pill" style="font-size: 0.7rem; font-weight: 600; background: rgba(16,185,129,0.08); color: #065f46; border: 1px solid rgba(16,185,129,0.2);">
                                                                        +{{ $v->nama_varian }} <span class="fw-bold">Rp {{ number_format($v->harga, 0, ',', '.') }}</span>
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif

                                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                                <div>
                                                    <span class="text-muted small" style="font-size: 0.72rem;">{{ $hasVariants ? 'Rentang Harga:' : 'Harga Satuan:' }}</span>
                                                    <div class="fw-bold" style="color: #059669; font-size: 1.05rem;">
                                                        @if($hasVariants)
                                                            @if($minHarga == $maxHarga)
                                                                Rp {{ number_format($minHarga, 0, ',', '.') }}
                                                            @else
                                                                Rp {{ number_format($minHarga, 0, ',', '.') }} - {{ number_format($maxHarga, 0, ',', '.') }}
                                                            @endif
                                                        @else
                                                            Rp {{ number_format($menu->harga_menu ?? 0, 0, ',', '.') }}
                                                        @endif
                                                    </div>
                                                </div>
                                                @if ($isOpen)
                                                    @if($hasVariants)
                                                        <button type="button" onclick="event.stopPropagation(); openVariantModal({{ json_encode($menu) }})" class="btn-pilih-opsi-mobile">
                                                            <i class="bi bi-sliders"></i>
                                                            <span>{{ ($rawPhone && $isWaActive) ? 'Pilih Opsi & Pesan' : 'Pilih Opsi' }}</span>
                                                        </button>
                                                    @elseif($rawPhone && $isWaActive)
                                                        <a href="{{ $linkWa }}" target="_blank" onclick="event.stopPropagation();" class="btn btn-sm btn-success rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1.5 shadow-sm" style="font-size: 0.85rem; background: linear-gradient(135deg, #25d366, #128c7e); border: none;">
                                                            <i class="bi bi-whatsapp"></i> Pesan
                                                        </a>
                                                    @else
                                                        <span class="badge bg-secondary rounded-pill px-3 py-1.5" style="font-size: 0.72rem;">
                                                            <i class="bi bi-slash-circle me-1"></i> WA Nonaktif
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="badge bg-secondary rounded-pill px-3 py-1.5">Tenant Tutup</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="empty-menu-3d">
                                <div class="empty-menu-icon-3d">
                                    <i class="bi bi-exclamation-octagon"></i>
                                </div>
                                <h4 class="empty-menu-title-3d">Belum Ada Menu</h4>
                                <p class="empty-menu-text-3d">Tenant ini belum menginput daftar menu.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

@endsection

<style>
    .tenant-detail-page-3d {
        padding: 2rem 0 5rem;
        background: radial-gradient(ellipse at 30% 20%, rgba(99, 102, 241, 0.05) 0%, transparent 50%),
            var(--bg-dark);
        min-height: calc(100vh - 80px);
    }

    /* Breadcrumb */
    .breadcrumb-3d {
        margin-bottom: 2rem;
    }

    .breadcrumb-list-3d {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        list-style: none;
        background: rgba(30, 41, 59, 0.6);
        padding: 0.875rem 1.5rem;
        border-radius: 14px;
        border: 1px solid var(--border);
        margin: 0;
        backdrop-filter: blur(10px);
    }

    .breadcrumb-item-3d {
        font-size: 0.9rem;
        font-weight: 500;
    }

    .breadcrumb-item-3d a {
        color: var(--text-secondary);
        text-decoration: none;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
    }

    .breadcrumb-item-3d a:hover {
        color: var(--primary-light);
    }

    .breadcrumb-item-3d.active {
        color: var(--text-primary);
        font-weight: 600;
    }

    .breadcrumb-sep-3d {
        color: var(--text-secondary);
        font-size: 0.7rem;
        opacity: 0.5;
    }

    /* ========================================================
       MODERN TENANT HERO CARD & PROFILE SECTION (NEW DESIGN)
       ======================================================== */
    .tenant-detail-page-3d {
        padding: 2rem 0 5rem;
        background: #f8fafc;
        min-height: 100vh;
    }

    .tenant-hero-card {
        background: #ffffff;
        border-radius: 26px;
        border: 1px solid rgba(81, 22, 208, 0.12);
        box-shadow: 0 16px 45px rgba(81, 22, 208, 0.08), 0 4px 16px rgba(0, 0, 0, 0.03);
        overflow: hidden;
        margin-bottom: 3rem;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .tenant-hero-card:hover {
        box-shadow: 0 22px 55px rgba(81, 22, 208, 0.13), 0 6px 20px rgba(0, 0, 0, 0.04);
    }

    /* 1. Hero Cover Banner */
    .tenant-cover-banner {
        height: 145px;
        position: relative;
        background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 30%, #5116d0 60%, #059669 100%);
        overflow: hidden;
    }

    .cover-mesh-bg {
        position: absolute;
        inset: 0;
        background: 
            radial-gradient(circle at 15% 25%, rgba(255, 255, 255, 0.18) 0%, transparent 45%),
            radial-gradient(circle at 85% 75%, rgba(16, 185, 129, 0.35) 0%, transparent 50%),
            radial-gradient(circle at 60% 20%, rgba(168, 85, 247, 0.35) 0%, transparent 45%);
        filter: blur(14px);
        pointer-events: none;
    }

    .cover-pattern-grid {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.15) 1px, transparent 1px);
        background-size: 18px 18px;
        opacity: 0.6;
        pointer-events: none;
    }

    .cover-gradient-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.22) 0%, transparent 40%, rgba(0, 0, 0, 0.4) 100%);
        pointer-events: none;
    }

    /* Floating Top Navigation Bar inside Cover */
    .cover-top-bar {
        position: relative;
        z-index: 5;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .glass-nav-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 16px;
        border-radius: 50px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        color: #0f172a !important;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.16);
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .glass-nav-btn:hover {
        background: #ffffff;
        color: #5116d0 !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.22);
    }

    .glass-nav-btn:active {
        transform: scale(0.95);
    }

    .glass-nav-btn.wa-glass-btn {
        width: 38px;
        height: 38px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #25D366;
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, 0.5);
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.45);
        font-size: 1.15rem;
    }

    .glass-nav-btn.wa-glass-btn:hover {
        background: #20ba59;
        color: #ffffff !important;
        transform: scale(1.08);
    }

    .status-badge-glass {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.6px;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
        text-transform: uppercase;
    }

    .status-badge-glass.is-open {
        background: rgba(16, 185, 129, 0.95);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .status-badge-glass.is-closed {
        background: rgba(239, 68, 68, 0.95);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.5);
    }

    .status-pulse-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 0 8px #ffffff;
        animation: statusPulseAnim 1.8s infinite;
    }

    @keyframes statusPulseAnim {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(0.7); }
    }

    /* 2. Profile Content Area */
    .tenant-profile-content {
        padding: 0 2rem 2rem;
        position: relative;
        z-index: 2;
    }

    /* Avatar Section */
    .tenant-avatar-wrapper {
        position: relative;
        margin-top: -60px;
        margin-bottom: 0.75rem;
        display: inline-block;
    }

    .tenant-avatar-frame {
        width: 118px;
        height: 118px;
        border-radius: 50%;
        background: #ffffff;
        padding: 4px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.14), 0 0 0 1px rgba(0, 0, 0, 0.05);
        position: relative;
        transition: transform 0.3s ease;
    }

    .tenant-avatar-link {
        display: block;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        overflow: hidden;
        position: relative;
    }

    .tenant-avatar-img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        display: block;
        background: #f1f5f9;
    }

    .tenant-avatar-fallback {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: linear-gradient(135deg, #5116d0 0%, #7c3aed 50%, #006d37 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        box-shadow: inset 0 2px 8px rgba(255, 255, 255, 0.35);
        user-select: none;
    }

    .fallback-initials {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: 0.5px;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
        font-family: 'Plus Jakarta Sans', var(--bs-font-sans-serif);
    }

    .fallback-subicon {
        font-size: 0.9rem;
        opacity: 0.85;
        margin-top: 2px;
    }

    .avatar-status-dot {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 3px solid #ffffff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
    }

    .avatar-status-dot.online {
        background: #10b981;
    }

    .avatar-status-dot.offline {
        background: #ef4444;
    }

    /* Headings & Badges */
    .tenant-name-heading {
        font-size: 1.75rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        line-height: 1.25;
    }

    .badge-verified {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #2563eb;
        background: rgba(37, 99, 235, 0.08);
        padding: 3px 9px;
        border-radius: 50px;
        border: 1px solid rgba(37, 99, 235, 0.2);
    }

    .status-pill-desktop {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 13px;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .status-pill-desktop.pill-open {
        background: rgba(16, 185, 129, 0.12);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }

    .status-pill-desktop.pill-closed {
        background: rgba(239, 68, 68, 0.12);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.25);
    }

    /* Meta Chips */
    .tenant-meta-strip {
        gap: 8px;
    }

    .meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .meta-chip.chip-stand {
        background: rgba(81, 22, 208, 0.08);
        color: #5116d0;
        border: 1px solid rgba(81, 22, 208, 0.18);
    }

    .meta-chip.chip-owner {
        background: rgba(16, 185, 129, 0.08);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .meta-chip.chip-rating {
        background: rgba(245, 158, 11, 0.1);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.22);
    }

    .meta-chip.chip-location {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .meta-chip:hover {
        transform: translateY(-2px);
    }

    /* Bio Text */
    .tenant-bio-text {
        font-size: 0.94rem;
        line-height: 1.65;
        color: #475569;
        max-width: 680px;
    }

    /* Action CTA Buttons */
    .tenant-cta-row {
        gap: 10px;
    }

    .btn-cta-wa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 24px;
        background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
        color: #ffffff !important;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none !important;
        box-shadow: 0 4px 16px rgba(37, 211, 102, 0.35);
        transition: all 0.25s ease;
    }

    .btn-cta-wa i {
        font-size: 1.2rem;
    }

    .btn-cta-wa:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(37, 211, 102, 0.45);
        filter: brightness(1.05);
    }

    .btn-cta-wa:active {
        transform: scale(0.97);
    }

    .btn-cta-menu {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        background: #ffffff;
        color: #1e293b !important;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.9rem;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
    }

    .btn-cta-menu:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .btn-cta-menu:active {
        transform: scale(0.97);
    }

    .btn-cta-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 11px 18px;
        background: #f1f5f9;
        color: #475569 !important;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .btn-cta-back:hover {
        background: #e2e8f0;
        color: #0f172a !important;
        transform: translateY(-2px);
    }

    /* Closed Mode Modifier */
    .tenant-hero-card.is-closed .tenant-avatar-img {
        filter: grayscale(100%);
        opacity: 0.75;
    }

    .tenant-hero-card.is-closed .tenant-cover-banner {
        filter: saturate(0.7);
    }

    /* Menu Section */
    .menu-section-3d {
        margin-top: 1rem;
    }

    .section-header-3d {
        margin-bottom: 2rem;
    }

    .section-title-group-3d {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .section-icon-3d {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #5116d0 0%, #006d37 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.4rem;
        box-shadow: 0 8px 25px rgba(81, 22, 208, 0.28);
    }

    .section-icon-3d.grayscale {
        filter: grayscale(100%);
        opacity: 0.5;
    }

    .section-title-text-3d {
        font-size: 1.75rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.02em;
    }

    .section-line-3d {
        height: 4px;
        max-width: 150px;
        border-radius: 10px;
        background: linear-gradient(90deg, #5116d0 0%, #006d37 50%, #735c00 100%);
        box-shadow: 0 0 15px rgba(81, 22, 208, 0.25);
    }

    /* Menu Card */
    .menu-card-3d {
        height: 100%;
    }

    .menu-card-inner-3d {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.14);
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        box-shadow: 0 14px 35px rgba(81, 22, 208, 0.07);
    }

    .menu-card-inner-3d:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow: 0 20px 50px rgba(81, 22, 208, 0.18);
        border-color: #5116d0;
    }

    .menu-disabled-3d {
        opacity: 0.7;
    }

    .menu-disabled-3d .menu-image-3d img {
        filter: grayscale(100%);
        opacity: 0.6;
    }

    .menu-image-3d {
        width: 35%;
        min-width: 160px;
        position: relative;
        overflow: hidden;
        background: rgba(30, 41, 59, 0.5);
    }

    .menu-image-3d img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .menu-card-inner-3d:hover .menu-image-3d img {
        transform: scale(1.15);
    }

    .menu-img-overlay-3d {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(2px);
        opacity: 0;
        transition: opacity 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 5;
    }

    .menu-card-inner-3d:hover .menu-img-overlay-3d {
        opacity: 1;
    }

    .menu-img-placeholder-3d {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: var(--text-secondary);
    }

    .menu-content-3d {
        flex: 1;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .menu-info-3d {
        margin-bottom: 1rem;
    }

    .menu-name-3d {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.2rem;
    }

    .menu-type-badge-3d {
        font-size: 0.7rem;
        padding: 4px 10px;
        background: rgba(var(--primary-rgb), 0.1);
        color: var(--primary-light);
        border-radius: 8px;
        font-weight: 600;
        white-space: nowrap;
    }

    .menu-desc-3d {
        font-size: 0.85rem;
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0.5rem 0 0;
    }

    .menu-footer-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid var(--border);
    }

    .menu-price-3d {
        color: var(--primary-light);
        font-size: 1.2rem;
        font-weight: 800;
    }

    .btn-order-3d {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, #25D366, #128C7E);
        color: white !important;
        padding: 8px 18px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
    }

    .btn-order-3d:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
        color: white;
    }

    .btn-closed-3d {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(148, 163, 184, 0.2);
        color: var(--text-secondary);
        padding: 8px 18px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.85rem;
        border: 1px solid var(--border);
        cursor: not-allowed;
    }

    /* Empty State */
    .empty-menu-3d {
        text-align: center;
        padding: 4rem 2rem;
        background: rgba(30, 41, 59, 0.5);
        border: 1px solid var(--border);
        border-radius: 20px;
    }

    .empty-menu-icon-3d {
        width: 80px;
        height: 80px;
        background: rgba(30, 41, 59, 0.8);
        border: 1px solid var(--border-light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .empty-menu-icon-3d i {
        font-size: 2rem;
        color: var(--text-secondary);
    }

    .empty-menu-title-3d {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
    }

    .empty-menu-text-3d {
        font-size: 1rem;
        color: var(--text-secondary);
        margin: 0;
    }

    /* Responsive */
    @media (min-width: 768px) {
        .tenant-cover-banner {
            height: 175px;
        }

        .cover-top-bar {
            padding: 18px 24px;
        }

        .tenant-profile-content {
            padding: 0 2.5rem 2.25rem;
        }

        .tenant-avatar-wrapper {
            margin-top: -70px;
            margin-bottom: 0;
        }

        .tenant-avatar-frame {
            width: 130px;
            height: 130px;
            padding: 5px;
        }

        .fallback-initials {
            font-size: 2.5rem;
        }

        .fallback-subicon {
            font-size: 1rem;
        }

        .tenant-name-heading {
            font-size: 2rem;
        }
    }

    @media (max-width: 991.98px) {
        .menu-image-3d {
            width: 40%;
        }
    }

    @media (max-width: 767.98px) {
        .tenant-detail-page-3d {
            padding: 1rem 0 3rem;
        }

        .tenant-hero-card {
            border-radius: 20px;
            margin-bottom: 1.5rem;
        }

        .tenant-cover-banner {
            height: 130px;
        }

        .cover-top-bar {
            padding: 12px 14px;
        }

        .glass-nav-btn {
            padding: 6px 12px;
            font-size: 0.78rem;
        }

        .glass-nav-btn.wa-glass-btn {
            width: 34px;
            height: 34px;
            font-size: 1rem;
        }

        .status-badge-glass {
            padding: 5px 11px;
            font-size: 0.72rem;
        }

        .tenant-profile-content {
            padding: 0 1.25rem 1.5rem;
        }

        .tenant-avatar-wrapper {
            margin-top: -50px;
        }

        .tenant-avatar-frame {
            width: 100px;
            height: 100px;
        }

        .fallback-initials {
            font-size: 1.85rem;
        }

        .tenant-name-heading {
            font-size: 1.45rem;
        }

        .meta-chip {
            padding: 5px 11px;
            font-size: 0.76rem;
        }

        .tenant-bio-text {
            font-size: 0.88rem;
            line-height: 1.5;
        }

        .btn-cta-wa {
            width: 100%;
            padding: 11px 18px;
            font-size: 0.88rem;
        }

        .btn-cta-menu {
            width: 100%;
            padding: 10px 18px;
            font-size: 0.85rem;
        }

        .section-header-3d {
            margin-bottom: 1.25rem;
        }

        .section-icon-3d {
            width: 38px;
            height: 38px;
            font-size: 1.1rem;
            border-radius: 12px;
        }

        .section-title-text-3d {
            font-size: 1.25rem;
        }

        .menu-card-inner-3d {
            flex-direction: column;
        }

        .menu-image-3d {
            width: 100%;
            min-height: 200px;
        }

        .menu-content-3d {
            padding: 1.25rem;
        }
    }

    /* lightbox dark mode override */
    .lb-data .lb-caption {
        color: var(--text-primary) !important;
    }

    /* ========== MOBILE MENU ACCORDION / DROPDOWN ========== */
    .menu-card-mobile-accordion {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.12);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(81, 22, 208, 0.05);
        transition: all 0.3s ease;
    }

    .mobile-menu-header {
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        user-select: none;
        background: #ffffff;
        transition: background 0.2s ease;
    }

    .mobile-menu-header:active {
        background: rgba(81, 22, 208, 0.04);
    }

    .mobile-menu-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(81, 22, 208, 0.1) 0%, rgba(0, 109, 55, 0.1) 100%);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .mobile-menu-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }

    .mobile-menu-sub {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 2px;
    }

    .badge-mobile-type {
        font-size: 0.68rem;
        font-weight: 700;
        color: var(--primary);
        background: rgba(81, 22, 208, 0.08);
        padding: 2px 8px;
        border-radius: 6px;
    }

    .badge-mobile-variant {
        font-size: 0.7rem;
        font-weight: 700;
        color: #7c3aed;
        background: rgba(124, 58, 237, 0.1);
        padding: 2px 8px;
        border-radius: 6px;
    }

    .btn-pilih-opsi-mobile {
        background: linear-gradient(135deg, #6c47ff, #00d8ff);
        color: #ffffff;
        border: none;
        padding: 7px 14px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(108, 71, 255, 0.28);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-pilih-opsi-mobile:active {
        transform: scale(0.96);
    }

    .mobile-menu-price {
        font-weight: 800;
        font-size: 0.92rem;
        color: #059669;
    }

    .mobile-chevron {
        font-size: 0.9rem;
        color: #94a3b8;
        transition: transform 0.3s ease, color 0.3s ease;
    }

    .mobile-chevron.rotate {
        transform: rotate(180deg);
        color: var(--primary);
    }

    .mobile-menu-collapse {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: #f8fafc;
        border-top: 1px solid transparent;
    }

    .mobile-menu-collapse.open {
        border-top-color: rgba(81, 22, 208, 0.08);
    }

    .mobile-menu-body {
        padding: 16px;
    }

    .mobile-photo-preview {
        position: relative;
        width: 100%;
        height: 190px;
        border-radius: 14px;
        overflow: hidden;
        background: #e2e8f0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .mobile-photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mobile-photo-tag {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(15, 23, 42, 0.78);
        backdrop-filter: blur(6px);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 30px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .mobile-no-photo-badge {
        padding: 12px;
        background: #f1f5f9;
        border-radius: 10px;
        font-size: 0.8rem;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .mobile-menu-desc {
        font-size: 0.84rem;
        color: #475569;
        line-height: 1.5;
    }
</style>

<script>
    function toggleMobileMenu(menuId) {
        const collapse = document.getElementById('collapse-menu-' + menuId);
        const chevron = document.getElementById('chevron-' + menuId);
        if (!collapse) return;

        if (collapse.classList.contains('open')) {
            collapse.style.maxHeight = '0px';
            collapse.classList.remove('open');
            if (chevron) chevron.classList.remove('rotate');
        } else {
            collapse.classList.add('open');
            collapse.style.maxHeight = collapse.scrollHeight + 'px';
            if (chevron) chevron.classList.add('rotate');
        }
    }
</script>

{{-- MODAL PILIH VARIAN RASA / PORSI --}}
<div id="variantModalOverlay" class="variant-modal-overlay" onclick="handleVariantModalOverlayClick(event)">
    <div class="variant-modal-content">
        <div class="variant-modal-header">
            <div>
                <span class="badge px-2.5 py-1 rounded-pill mb-1" style="font-size: 0.7rem; background: rgba(108,71,255,0.12); color: #6c47ff; font-weight: 700;">
                    PILIH VARIAN
                </span>
                <h4 id="vmMenuName" style="font-weight: 800; font-size: 1.25rem; color: #0f172a; margin: 0;"></h4>
                <p id="vmMenuDesc" class="text-muted small mb-0" style="font-size: 0.82rem; margin-top: 2px;"></p>
            </div>
            <button type="button" class="btn-close-modal" onclick="closeVariantModal()">&times;</button>
        </div>

        <div class="variant-modal-body">
            {{-- Foto Menu di Modal (jika ada) --}}
            <div id="vmImageContainer" class="mb-3 rounded-3 overflow-hidden" style="max-height: 160px; display: none;">
                <img id="vmMenuImage" src="" alt="Menu Foto" style="width: 100%; height: 160px; object-fit: cover;">
            </div>

            {{-- 1. Pilihan Varian Rasa / Jenis (Radio - Opsional jika ada) --}}
            <div id="vmRasaSection" class="mb-3" style="display: none;">
                <label class="fw-bold text-dark d-flex justify-content-between align-items-center mb-1.5" style="font-size: 0.88rem;">
                    <span><i class="bi bi-palette-fill text-purple me-1" style="color: #a855f7;"></i> 1. Pilih Varian Rasa:</span>
                    <span class="text-danger small fw-bold">*Wajib pilih</span>
                </label>
                <div id="vmRasaOptions" class="variant-options-list">
                    <!-- Rasa Radio Options inserted dynamically -->
                </div>
            </div>

            {{-- 2. Pilihan Ukuran / Porsi (Radio - Ditampilkan sesuai Varian Rasa terpilih) --}}
            <div id="vmUkuranSection" class="mb-3" style="display: none;">
                <label class="fw-bold text-dark d-flex justify-content-between align-items-center mb-1.5" style="font-size: 0.88rem;">
                    <span><i class="bi bi-aspect-ratio text-info me-1"></i> 2. Pilih Ukuran / Porsi:</span>
                    <span class="text-danger small fw-bold">*Wajib pilih</span>
                </label>
                <div id="vmUkuranOptions" class="variant-options-list">
                    <!-- Ukuran Radio Options inserted dynamically -->
                </div>
            </div>

            {{-- 3. Pilihan Topping / Tambahan (Checkbox - Opsional jika ada) --}}
            <div id="vmToppingSection" class="mb-3" style="display: none;">
                <label class="fw-bold text-dark d-flex justify-content-between align-items-center mb-1.5" style="font-size: 0.88rem;">
                    <span><i class="bi bi-plus-square-dotted text-success me-1"></i> 3. Pilihan Topping / Tambahan:</span>
                    <span class="text-muted small fw-normal">(Bisa pilih lebih dari 1)</span>
                </label>
                <div id="vmToppingOptions" class="variant-options-list">
                    <!-- Topping Checkbox Options inserted dynamically -->
                </div>
            </div>

            {{-- Jumlah Porsi --}}
            <div class="d-flex justify-content-between align-items-center mb-3 p-2.5 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                <div>
                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;">Jumlah Porsi</span>
                    <span class="text-muted small" style="font-size: 0.75rem;">Sesuaikan kuantitas pesanan</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-qty" onclick="changeQty(-1)">-</button>
                    <span id="vmQtyDisplay" class="fw-bold" style="font-size: 1.05rem; min-width: 24px; text-align: center;">1</span>
                    <button type="button" class="btn-qty" onclick="changeQty(1)">+</button>
                </div>
            </div>

            {{-- Catatan Pesanan --}}
            <div class="mb-3">
                <label for="vmNotes" class="fw-bold text-dark d-block mb-1" style="font-size: 0.88rem;">
                    Catatan Khusus (Opsional):
                </label>
                <input type="text" id="vmNotes" class="form-control form-control-sm" placeholder="Contoh: Jangan pedas, es sedikit, kuah dipisah..." style="border-radius: 10px; padding: 9px 12px; font-size: 0.85rem; border: 1px solid #cbd5e1;">
            </div>
        </div>

        <div class="variant-modal-footer">
            <div>
                <span class="text-muted small d-block" style="font-size: 0.75rem; line-height: 1;">Total Harga:</span>
                <span id="vmTotalPrice" class="fw-bold" style="font-size: 1.25rem; color: #059669; line-height: 1.2;">Rp 0</span>
            </div>
            @if($rawPhone && $isWaActive)
                <button type="button" id="vmBtnPesan" onclick="submitVariantOrder()" class="btn-pesan-variant">
                    <i class="bi bi-whatsapp"></i> Pesan Sekarang
                </button>
            @else
                <button type="button" disabled class="btn-pesan-variant" style="background: #94a3b8; cursor: not-allowed; opacity: 0.7;">
                    <i class="bi bi-slash-circle"></i> WA Nonaktif
                </button>
            @endif
        </div>
    </div>
</div>

<style>
    .variant-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.68);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.22s ease, visibility 0.22s ease;
    }
    .variant-modal-overlay.active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }
    .variant-modal-content {
        background: #ffffff;
        border-radius: 22px;
        width: 100%;
        max-width: 480px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        border: 1px solid rgba(255,255,255,0.8);
        display: flex;
        flex-direction: column;
        transform: scale(0.95);
        transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .variant-modal-overlay.active .variant-modal-content {
        transform: scale(1);
    }
    .variant-modal-header {
        padding: 20px 24px 14px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        border-bottom: 1px solid #f1f5f9;
    }
    .btn-close-modal {
        background: #f1f5f9;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        font-size: 1.25rem;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-close-modal:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .variant-modal-body {
        padding: 20px 24px;
        overflow-y: auto;
    }
    .variant-options-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .variant-option-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .variant-option-card:hover {
        border-color: #06b6d4;
        background: rgba(6,182,212,0.03);
    }
    .variant-option-card.selected {
        border-color: #0891b2;
        background: rgba(6,182,212,0.08);
        box-shadow: 0 0 0 1px #0891b2;
    }
    .rasa-option-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .rasa-option-card:hover {
        border-color: #c084fc;
        background: rgba(168,85,247,0.03);
    }
    .rasa-option-card.selected {
        border-color: #a855f7;
        background: rgba(168,85,247,0.08);
        box-shadow: 0 0 0 1px #a855f7;
    }
    .topping-option-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .topping-option-card:hover {
        border-color: #10b981;
        background: rgba(16,185,129,0.03);
    }
    .topping-option-card.checked {
        border-color: #10b981;
        background: rgba(16,185,129,0.08);
        box-shadow: 0 0 0 1px #10b981;
    }
    .btn-qty {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-weight: 700;
        font-size: 1.1rem;
        color: #334155;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }
    .btn-qty:hover {
        background: #6c47ff;
        color: #ffffff;
        border-color: #6c47ff;
    }
    .variant-modal-footer {
        padding: 16px 24px;
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-radius: 0 0 22px 22px;
    }
    .btn-pesan-variant {
        background: linear-gradient(135deg, #25D366, #128C7E);
        color: #ffffff;
        border: none;
        padding: 10px 22px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(37, 211, 102, 0.35);
        cursor: pointer;
        transition: all 0.25s;
    }
    .btn-pesan-variant:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 211, 102, 0.45);
        filter: brightness(1.05);
    }

    /* Mobile App-like Circle Button */
    .mobile-app-circle-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        font-size: 1.1rem;
        text-decoration: none;
        box-shadow: 0 3px 10px rgba(0,0,0,0.06);
        transition: all 0.2s ease;
    }
    .mobile-app-circle-btn:active {
        transform: scale(0.92);
        background: #f1f5f9;
    }
    .mobile-app-circle-btn.whatsapp {
        background: #25D366;
        color: #ffffff;
        border: none;
        box-shadow: 0 3px 12px rgba(37, 211, 102, 0.4);
    }

    /* Mobile Menu Thumbnail */
    .mobile-menu-thumb {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        overflow: hidden;
        flex-shrink: 0;
        background: #f1f5f9;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .mobile-menu-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Mobile App-like Modal Bottom Sheet on screens <= 576px */
    @media (max-width: 575.98px) {
        .variant-modal-overlay {
            padding: 0;
            align-items: flex-end;
        }
        .variant-modal-content {
            border-radius: 24px 24px 0 0;
            max-height: 85vh;
            max-width: 100%;
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .variant-modal-overlay.active .variant-modal-content {
            transform: translateY(0);
        }
        .variant-modal-header {
            padding: 16px 20px 12px;
            position: relative;
        }
        .variant-modal-header::before {
            content: '';
            position: absolute;
            top: 6px;
            left: 50%;
            transform: translateX(-50%);
            width: 36px;
            height: 4px;
            border-radius: 4px;
            background: #cbd5e1;
        }
        .variant-modal-body {
            padding: 16px 20px;
        }
        .variant-modal-footer {
            padding: 14px 20px;
            border-radius: 0;
        }
    }
</style>

<script>
    let currentModalMenu = null;
    let selectedUkuran = null;
    let selectedRasa = null;
    let selectedToppings = [];
    let orderQty = 1;
    let allVariants = [];
    let rasaList = [];
    let standaloneUkuranList = [];
    let toppingList = [];
    const tenantWhatsApp = "{{ $phone }}";
    const tenantWaActive = {{ ($rawPhone && $isWaActive) ? 'true' : 'false' }};
    const tenantName = "{{ $tenant->nama_tenant }}";

    function openVariantModal(menu) {
        currentModalMenu = menu;
        orderQty = 1;
        selectedUkuran = null;
        selectedRasa = null;
        selectedToppings = [];
        document.getElementById('vmQtyDisplay').innerText = orderQty;
        document.getElementById('vmNotes').value = '';

        document.getElementById('vmMenuName').innerText = menu.nama_menu;
        document.getElementById('vmMenuDesc').innerText = menu.deskripsi || 'Silakan tentukan pilihan Anda:';

        // Set foto jika ada
        const imgContainer = document.getElementById('vmImageContainer');
        const imgElement = document.getElementById('vmMenuImage');
        if (menu.foto_menu_path) {
            imgElement.src = "{{ asset('storage') }}/" + menu.foto_menu_path;
            imgContainer.style.display = 'block';
        } else {
            imgContainer.style.display = 'none';
        }

        allVariants = menu.variants || [];
        
        // Group variants
        // 1. Rasa: tipe === 'varian' and parent_id is null/empty
        rasaList = allVariants.filter(v => (v.tipe === 'varian' || (!v.tipe && v.tipe !== 'addon' && v.tipe !== 'ukuran')) && !v.parent_id);
        
        // 2. Standalone Ukuran (jika menu tdk punya varian rasa, hanya ukuran)
        standaloneUkuranList = allVariants.filter(v => v.tipe === 'ukuran' && !v.parent_id);
        
        // 3. Topping (tipe === 'addon')
        toppingList = allVariants.filter(v => v.tipe === 'addon');

        // Render Varian Rasa (Radio)
        const containerRasa = document.getElementById('vmRasaOptions');
        const sectionRasa = document.getElementById('vmRasaSection');
        containerRasa.innerHTML = '';

        if (rasaList.length > 0) {
            sectionRasa.style.display = 'block';
            rasaList.forEach((r, idx) => {
                // Find how many ukurans this flavor has
                const ukurans = allVariants.filter(u => u.parent_id == r.id && u.tipe === 'ukuran');
                r.ukurans = ukurans;

                const opt = document.createElement('div');
                opt.className = 'rasa-option-card' + (idx === 0 ? ' selected' : '');
                opt.id = `r-opt-${r.id}`;
                opt.onclick = () => selectRasaOption(r);

                let priceLabel = '';
                if (ukurans.length > 0) {
                    const minP = Math.min(...ukurans.map(u => u.harga || 0));
                    priceLabel = `Mulai Rp ${new Intl.NumberFormat('id-ID').format(minP)}`;
                } else if (r.harga > 0) {
                    priceLabel = `Rp ${new Intl.NumberFormat('id-ID').format(r.harga)}`;
                } else {
                    priceLabel = 'Standar';
                }

                opt.innerHTML = `
                    <div class="d-flex align-items-center gap-2.5">
                        <input type="radio" name="rasa_choice" value="${r.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #a855f7; width: 16px; height: 16px;">
                        <span class="fw-bold text-dark" style="font-size: 0.92rem;">${r.nama_varian}</span>
                    </div>
                    <span class="fw-bold" style="color: #a855f7; font-size: 0.88rem;">
                        ${priceLabel}
                    </span>
                `;
                containerRasa.appendChild(opt);
            });
            selectedRasa = rasaList[0];
            renderUkuranForRasa(selectedRasa);
        } else {
            sectionRasa.style.display = 'none';
            selectedRasa = null;
            // Jika tidak ada varian rasa, cek apakah ada ukuran langsung
            renderStandaloneUkuran();
        }

        // Render Topping / Ekstra (Checkbox)
        const containerTopping = document.getElementById('vmToppingOptions');
        const sectionTopping = document.getElementById('vmToppingSection');
        containerTopping.innerHTML = '';

        if (toppingList.length > 0) {
            sectionTopping.style.display = 'block';
            toppingList.forEach((t) => {
                const opt = document.createElement('div');
                opt.className = 'topping-option-card';
                opt.id = `t-opt-${t.id}`;
                opt.onclick = (e) => toggleToppingOption(t, e);
                opt.innerHTML = `
                    <div class="d-flex align-items-center gap-2.5">
                        <input type="checkbox" id="chk-top-${t.id}" value="${t.id}" style="accent-color: #10b981; width: 16px; height: 16px;">
                        <span class="fw-bold text-dark" style="font-size: 0.9rem;">${t.nama_varian}</span>
                    </div>
                    <span class="fw-bold" style="color: #059669; font-size: 0.9rem;">
                        +Rp ${new Intl.NumberFormat('id-ID').format(t.harga)}
                    </span>
                `;
                containerTopping.appendChild(opt);
            });
        } else {
            sectionTopping.style.display = 'none';
        }

        updateModalTotalPrice();

        const overlay = document.getElementById('variantModalOverlay');
        requestAnimationFrame(() => {
            overlay.classList.add('active');
        });
        document.body.style.overflow = 'hidden';
    }

    function renderUkuranForRasa(rasa) {
        const containerUkuran = document.getElementById('vmUkuranOptions');
        const sectionUkuran = document.getElementById('vmUkuranSection');
        containerUkuran.innerHTML = '';

        const ukurans = rasa && rasa.id ? allVariants.filter(u => u.parent_id == rasa.id && u.tipe === 'ukuran') : [];

        if (ukurans.length > 0) {
            sectionUkuran.style.display = 'block';
            ukurans.forEach((v, idx) => {
                const opt = document.createElement('div');
                opt.className = 'variant-option-card' + (idx === 0 ? ' selected' : '');
                opt.id = `u-opt-${v.id}`;
                opt.onclick = () => selectUkuranOption(v);
                opt.innerHTML = `
                    <div class="d-flex align-items-center gap-2.5">
                        <input type="radio" name="ukuran_choice" value="${v.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #0891b2; width: 16px; height: 16px;">
                        <span class="fw-bold text-dark" style="font-size: 0.92rem;">${v.nama_varian}</span>
                    </div>
                    <span class="fw-bold" style="color: #0891b2; font-size: 0.92rem;">
                        Rp ${new Intl.NumberFormat('id-ID').format(v.harga)}
                    </span>
                `;
                containerUkuran.appendChild(opt);
            });
            selectedUkuran = ukurans[0];
        } else {
            sectionUkuran.style.display = 'none';
            // Fallback: harga rasa jika ada, atau harga_menu
            selectedUkuran = {
                nama_varian: '',
                harga: (rasa && rasa.harga > 0) ? rasa.harga : (currentModalMenu.harga_menu || 0)
            };
        }
    }

    function renderStandaloneUkuran() {
        const containerUkuran = document.getElementById('vmUkuranOptions');
        const sectionUkuran = document.getElementById('vmUkuranSection');
        containerUkuran.innerHTML = '';

        if (standaloneUkuranList.length > 0) {
            sectionUkuran.style.display = 'block';
            standaloneUkuranList.forEach((v, idx) => {
                const opt = document.createElement('div');
                opt.className = 'variant-option-card' + (idx === 0 ? ' selected' : '');
                opt.id = `u-opt-${v.id}`;
                opt.onclick = () => selectUkuranOption(v);
                opt.innerHTML = `
                    <div class="d-flex align-items-center gap-2.5">
                        <input type="radio" name="ukuran_choice" value="${v.id}" ${idx === 0 ? 'checked' : ''} style="accent-color: #0891b2; width: 16px; height: 16px;">
                        <span class="fw-bold text-dark" style="font-size: 0.92rem;">${v.nama_varian}</span>
                    </div>
                    <span class="fw-bold" style="color: #0891b2; font-size: 0.92rem;">
                        Rp ${new Intl.NumberFormat('id-ID').format(v.harga)}
                    </span>
                `;
                containerUkuran.appendChild(opt);
            });
            selectedUkuran = standaloneUkuranList[0];
        } else {
            sectionUkuran.style.display = 'none';
            selectedUkuran = {
                nama_varian: '',
                harga: currentModalMenu ? (currentModalMenu.harga_menu || 0) : 0
            };
        }
    }

    function selectRasaOption(rasa) {
        selectedRasa = rasa;
        document.querySelectorAll('.rasa-option-card').forEach(el => el.classList.remove('selected'));
        const activeCard = document.getElementById(`r-opt-${rasa.id}`);
        if (activeCard) {
            activeCard.classList.add('selected');
            const radio = activeCard.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }
        // Dynamically update sizes for this flavor
        renderUkuranForRasa(rasa);
        updateModalTotalPrice();
    }

    function selectUkuranOption(ukuran) {
        selectedUkuran = ukuran;
        document.querySelectorAll('.variant-option-card').forEach(el => el.classList.remove('selected'));
        const activeCard = document.getElementById(`u-opt-${ukuran.id}`);
        if (activeCard) {
            activeCard.classList.add('selected');
            const radio = activeCard.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }
        updateModalTotalPrice();
    }

    function toggleToppingOption(topping, e) {
        const chk = document.getElementById(`chk-top-${topping.id}`);
        const card = document.getElementById(`t-opt-${topping.id}`);
        
        if (e.target !== chk) {
            chk.checked = !chk.checked;
        }

        if (chk.checked) {
            card.classList.add('checked');
            if (!selectedToppings.find(t => t.id === topping.id)) {
                selectedToppings.push(topping);
            }
        } else {
            card.classList.remove('checked');
            selectedToppings = selectedToppings.filter(t => t.id !== topping.id);
        }

        updateModalTotalPrice();
    }

    function changeQty(delta) {
        orderQty = Math.max(1, orderQty + delta);
        document.getElementById('vmQtyDisplay').innerText = orderQty;
        updateModalTotalPrice();
    }

    function updateModalTotalPrice() {
        let basePrice = 0;
        if (selectedUkuran && selectedUkuran.harga !== undefined) {
            basePrice = selectedUkuran.harga;
        } else if (selectedRasa && selectedRasa.harga > 0) {
            basePrice = selectedRasa.harga;
        } else if (currentModalMenu) {
            basePrice = currentModalMenu.harga_menu || 0;
        }

        const toppingsTotal = selectedToppings.reduce((sum, t) => sum + (t.harga || 0), 0);
        const total = (basePrice + toppingsTotal) * orderQty;

        document.getElementById('vmTotalPrice').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    function closeVariantModal() {
        const overlay = document.getElementById('variantModalOverlay');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    function handleVariantModalOverlayClick(e) {
        if (e.target.id === 'variantModalOverlay') {
            closeVariantModal();
        }
    }

    function submitVariantOrder() {
        if (!currentModalMenu) return;

        if (!tenantWaActive || !tenantWhatsApp) {
            alert('Layanan pemesanan via WhatsApp untuk tenant ini sedang tidak aktif.');
            return;
        }

        const notes = document.getElementById('vmNotes').value.trim();
        let basePrice = 0;
        if (selectedUkuran && selectedUkuran.harga !== undefined) {
            basePrice = selectedUkuran.harga;
        } else if (selectedRasa && selectedRasa.harga > 0) {
            basePrice = selectedRasa.harga;
        } else {
            basePrice = currentModalMenu.harga_menu || 0;
        }

        const toppingsTotal = selectedToppings.reduce((sum, t) => sum + (t.harga || 0), 0);
        const total = (basePrice + toppingsTotal) * orderQty;

        let pesan = `Halo ${tenantName}, saya ingin pesan menu:\n\n`;
        pesan += `*${currentModalMenu.nama_menu}*\n`;
        
        if (selectedRasa && selectedRasa.nama_varian) {
            pesan += `- Varian Rasa: *${selectedRasa.nama_varian}*\n`;
        }

        if (selectedUkuran && selectedUkuran.nama_varian) {
            pesan += `- Ukuran: *${selectedUkuran.nama_varian}* (Rp ${new Intl.NumberFormat('id-ID').format(selectedUkuran.harga)})\n`;
        }
        
        if (selectedToppings.length > 0) {
            const toppingListStr = selectedToppings.map(t => `${t.nama_varian} (+Rp ${new Intl.NumberFormat('id-ID').format(t.harga)})`).join(', ');
            pesan += `- Topping Tambahan: *${toppingListStr}*\n`;
        }

        pesan += `- Jumlah: *${orderQty} porsi*\n`;
        if (notes) {
            pesan += `- Catatan: _${notes}_\n`;
        }
        pesan += `\n*Total Harga: Rp ${new Intl.NumberFormat('id-ID').format(total)}*`;

        const waUrl = `https://wa.me/${tenantWhatsApp}?text=${encodeURIComponent(pesan)}`;
        window.open(waUrl, '_blank');
        closeVariantModal();
    }

    function filterMenuByJenis(cat, btn) {
        document.querySelectorAll('.btn-menu-filter-pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const items = document.querySelectorAll('.menu-item-col');
        items.forEach(item => {
            const itemJenis = item.getAttribute('data-jenis') || '';
            const itemKategori = item.getAttribute('data-kategori') || '';

            if (cat === 'all' || itemJenis.includes(cat) || itemKategori.includes(cat)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>

<style>
    .btn-menu-filter-pill {
        background: #ffffff;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        transition: all 0.25s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }
    .btn-menu-filter-pill:hover {
        border-color: #6c47ff;
        color: #6c47ff;
        background: rgba(108,71,255,0.04);
        transform: translateY(-1px);
    }
    .btn-menu-filter-pill.active {
        background: linear-gradient(135deg, #6c47ff, #00d8ff);
        color: #ffffff;
        border-color: transparent;
        box-shadow: 0 4px 14px rgba(108,71,255,0.35);
        transform: translateY(-1px);
    }
    .category-filter-scroll-container {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 6px;
        scrollbar-width: none; /* Firefox */
        justify-content: center;
    }
    .category-filter-scroll-container::-webkit-scrollbar {
        display: none; /* Safari and Chrome */
    }
    @media (max-width: 767.98px) {
        .category-filter-scroll-container {
            justify-content: flex-start;
            padding-left: 2px;
            padding-right: 2px;
        }
        .btn-menu-filter-pill {
            white-space: nowrap;
            flex-shrink: 0;
            padding: 7px 14px;
            font-size: 0.78rem;
        }
    }
</style>

