@extends('landing.layout')
@section('title', 'Daftar Tenant - Pakuan Food Court')

@section('content')

    <!-- Header Section 3D -->
    <div class="tenant-header-3d">
        <div class="tenant-grid-bg"></div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="reveal">
                        <span class="tenant-badge-3d">
                            <i class="bi bi-shop me-2"></i>Tenant Terpilih
                        </span>
                        <h1 class="tenant-title-script" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(3rem, 7vw, 4.8rem);">
                            Temukan <span style="font-family: 'Playball', cursive; font-weight: normal; color: #6bfe9c; text-transform: none; font-size: clamp(3.2rem, 7.5vw, 5.2rem);">Tenant & Menu</span>
                        </h1>
                        <p class="tenant-subtitle-3d">
                            Telusuri dan temukan hidangan favorit Anda. Setiap tenant menawarkan keunikan rasa yang siap
                            memanjakan lidah.
                        </p>
                    </div>

                    <div class="search-container-3d reveal" style="transition-delay: 0.2s;">
                        <div class="search-wrapper-3d">
                            <i class="bi bi-search search-icon-3d"></i>
                            <input type="text" class="search-input-3d"
                                placeholder="Cari tenant atau menu favorit..." id="searchInput">
                            <button class="search-btn-3d" type="button" id="searchBtn">
                                <span>Cari</span>
                                <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Quick Category Filter Pills (App-Style Horizontal Scroll) --}}
                    <div class="tenant-category-scroll-wrapper mt-3 mt-md-4 reveal" style="transition-delay: 0.3s;">
                        <div class="category-filter-pills d-flex flex-nowrap align-items-center gap-2">
                            <button type="button" class="btn-filter-pill active" onclick="setFilterCategory('all', this)">
                                <i class="bi bi-grid-fill me-1"></i> Semua
                            </button>
                            <button type="button" class="btn-filter-pill" onclick="setFilterCategory('minuman', this)">
                                <i class="bi bi-cup-straw me-1"></i> Minuman
                            </button>
                            <button type="button" class="btn-filter-pill" onclick="setFilterCategory('makanan berat', this)">
                                <i class="bi bi-egg-fried me-1"></i> Makanan Berat
                            </button>
                            <button type="button" class="btn-filter-pill" onclick="setFilterCategory('makanan ringan', this)">
                                <i class="bi bi-cookie me-1"></i> Makanan Ringan
                            </button>
                            <button type="button" class="btn-filter-pill" onclick="setFilterCategory('buka', this)">
                                <i class="bi bi-shop me-1"></i> Sedang Buka
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="t-header-orb t-orb-1"></div>
        <div class="t-header-orb t-orb-2"></div>
    </div>

    <!-- Tenant Grid Section 3D -->
    <div class="tenant-section-3d">
        <div class="container">
            <div class="row g-4" id="tenantGrid">
                @forelse($tenants as $tenant)
                    @php
                        $menuList = $tenant->menus->pluck('nama_menu')->implode(', ');
                        $allJenisMenu = $tenant->menus->pluck('jenis_menu')->filter()->unique()->implode(', ');
                        $allKategoriMenu = $tenant->menus->pluck('kategori_menu')->filter()->unique()->implode(', ');
                        $firstCategory = $tenant->menus->first()->kategori_menu ?? ($tenant->menus->first()->jenis_menu ?? 'Kuliner');
                        $rawPhone = $tenant->no_whatsapp ?? '';
                        $phone = $rawPhone;
                        if (substr($rawPhone, 0, 1) == '0') {
                            $phone = '62' . substr($rawPhone, 1);
                        }
                        $isOpen = $tenant->is_open ?? false;
                        $isWaActive = $tenant->is_wa_active ?? true;
                    @endphp

                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 tenant-item reveal"
                        data-name="{{ strtolower($tenant->nama_tenant) }}" 
                        data-menus="{{ strtolower($menuList) }}"
                        data-jenis="{{ strtolower($allJenisMenu) }}"
                        data-category="{{ strtolower($allKategoriMenu) }}"
                        data-phone="{{ $phone }}" 
                        data-status="{{ $isOpen ? 'buka' : 'tutup' }}">

                        <a href="{{ route('tenant.show', $tenant->id) }}" class="tenant-card-link-3d">
                            <div class="tenant-card-3d tilt-card {{ !$isOpen ? 'closed-mode-3d' : '' }}">

                                <div class="tenant-image-3d">
                                    @if ($tenant->foto_tenant_path)
                                        <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}"
                                            alt="{{ $tenant->nama_tenant }}" loading="lazy" decoding="async"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='none'; this.nextElementSibling.nextElementSibling.style.display='flex';">
                                        <div class="image-overlay-3d"></div>
                                        <div class="image-placeholder-3d" style="display: none;">
                                            <i class="bi bi-shop"></i>
                                            <span>{{ $tenant->nama_tenant }}</span>
                                        </div>
                                    @else
                                        <div class="image-placeholder-3d">
                                            <i class="bi bi-shop"></i>
                                            <span>Foto tidak tersedia</span>
                                        </div>
                                    @endif

                                    <div class="status-badge-tenant {{ $isOpen ? 'badge-open' : 'badge-closed' }}">
                                        <i class="bi {{ $isOpen ? 'bi-shop' : 'bi-lock-fill' }} me-1"></i>
                                        {{ $isOpen ? 'BUKA' : 'TUTUP' }}
                                    </div>

                                    <div class="rating-badge-3d">
                                        <i class="bi bi-star-fill"></i>
                                        <span>5.0</span>
                                    </div>
                                </div>

                                <div class="tenant-content-3d">
                                    <h5 class="tenant-name-3d">{{ $tenant->nama_tenant }}</h5>

                                    <div class="tenant-meta-3d">
                                        <span class="category-badge-3d">
                                            <i class="bi bi-tag-fill"></i>
                                            {{ $tenant->menus->first()->kategori ?? 'Kuliner' }}
                                        </span>
                                        <span class="tenant-code-3d">{{ $tenant->kode_tenant }}</span>
                                    </div>

                                    <div class="menu-match-display" style="display: none; margin-bottom: 10px;">
                                        <small class="fw-bold" style="font-size: 0.75rem; color: var(--primary-light);">
                                            <i class="bi bi-check-circle-fill me-1"></i>Tersedia:
                                        </small>
                                        <div class="matched-items text-muted" style="font-size: 0.75rem; line-height: 1.2;">
                                        </div>
                                    </div>

                                    <div class="tenant-footer-3d">
                                        @if($phone && $isWaActive)
                                            <object class="wa-object">
                                                <a href="https://wa.me/{{ $phone }}?text={{ $isOpen ? 'Halo,%20saya%20ingin%20memesan' : 'Halo,%20apakah%20toko%20sudah%20buka?' }}"
                                                    class="btn-wa-3d wa-dynamic-link {{ !$isOpen ? 'disabled-wa-3d' : '' }}"
                                                    target="_blank"
                                                    title="{{ $isOpen ? 'Pesan via WhatsApp' : 'Toko Sedang Tutup' }}">
                                                    <i class="bi bi-whatsapp"></i>
                                                </a>
                                            </object>
                                        @endif

                                        <div class="footer-stats-3d">
                                            <span class="stat-item-3d {{ $isOpen ? 'text-emerald' : 'text-rose' }} fw-bold"
                                                style="font-size: 0.75rem;">
                                                <i class="bi bi-clock-history"></i>
                                                {{ $isOpen ? 'Sedang Melayani' : 'Toko Tutup' }}
                                            </span>
                                        </div>

                                        <div class="view-menu-3d">
                                            <i class="bi bi-arrow-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state-3d">
                            <div class="empty-icon-3d"><i class="bi bi-box-seam"></i></div>
                            <h4 class="empty-title-3d">Tenant Kosong</h4>
                            <p class="empty-text-3d">Belum ada tenant yang terdaftar.</p>
                        </div>
                    </div>
                @endforelse

                <div class="col-12" id="noResults" style="display: none;">
                    <div class="empty-state-3d">
                        <div class="empty-icon-3d"><i class="bi bi-search"></i></div>
                        <h4 class="empty-title-3d">Tidak Ditemukan</h4>
                        <p class="empty-text-3d">Tidak ada tenant atau menu yang cocok dengan "<span id="searchKeyword"
                                class="fw-bold text-gradient"></span>".</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT PENCARIAN & FILTER KATEGORI --}}
    <script>
        let selectedCategoryFilter = 'all';

        function setFilterCategory(cat, btn) {
            selectedCategoryFilter = cat;
            document.querySelectorAll('.btn-filter-pill').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            window.runTenantFilter();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const tenantItems = document.querySelectorAll('.tenant-item');
            const noResults = document.getElementById('noResults');
            const searchKeywordSpan = document.getElementById('searchKeyword');

            window.runTenantFilter = function() {
                const query = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;

                tenantItems.forEach(function(item) {
                    const tenantName = item.getAttribute('data-name') || '';
                    const menuList = item.getAttribute('data-menus') || '';
                    const jenis = item.getAttribute('data-jenis') || '';
                    const category = item.getAttribute('data-category') || '';
                    const status = item.getAttribute('data-status') || '';
                    const phone = item.getAttribute('data-phone') || '';
                    const matchDisplay = item.querySelector('.menu-match-display');
                    const matchContent = item.querySelector('.matched-items');
                    const waLink = item.querySelector('.wa-dynamic-link');

                    const isNameMatch = tenantName.includes(query);
                    const isMenuMatch = menuList.includes(query);
                    const isQueryMatch = (query === "") || isNameMatch || isMenuMatch;

                    let isCategoryMatch = false;
                    if (selectedCategoryFilter === 'all') {
                        isCategoryMatch = true;
                    } else if (selectedCategoryFilter === 'buka') {
                        isCategoryMatch = (status === 'buka');
                    } else {
                        // Mencocokkan dengan Jenis Menu (Makanan Berat, Minuman, Makanan Ringan), Kategori Menu, atau Nama Menu
                        isCategoryMatch = jenis.includes(selectedCategoryFilter) || 
                                          category.includes(selectedCategoryFilter) || 
                                          menuList.includes(selectedCategoryFilter);
                    }

                    if (isQueryMatch && isCategoryMatch) {
                        item.style.display = '';
                        visibleCount++;

                        if (query !== "" && isMenuMatch) {
                            const menusArray = menuList.split(', ');
                            const matchedMenu = menusArray.find(m => m.includes(query));
                            if (matchedMenu && matchDisplay && matchContent) {
                                const formattedMenu = matchedMenu.replace(/\b\w/g, l => l.toUpperCase());
                                matchContent.textContent = formattedMenu;
                                matchDisplay.style.display = 'block';
                            }
                        } else if (matchDisplay) {
                            matchDisplay.style.display = 'none';
                        }
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (visibleCount === 0 && tenantItems.length > 0) {
                    noResults.style.display = 'block';
                    searchKeywordSpan.textContent = query || selectedCategoryFilter;
                } else {
                    noResults.style.display = 'none';
                }
            };

            searchInput.addEventListener('keyup', window.runTenantFilter);
        });
    </script>
@endsection

<style>
    /* CSS Menu Match */
    .menu-match-display {
        background: rgba(var(--primary-rgb), 0.08);
        border: 1px dashed rgba(var(--primary-rgb), 0.2);
        padding: 6px 10px;
        border-radius: 10px;
        animation: fadeIn3D 0.3s ease;
    }

    @keyframes fadeIn3D {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* WA Object */
    .wa-object {
        position: relative;
        z-index: 10;
    }

    .btn-wa-3d {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
        color: white;
        width: 36px;
        height: 36px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
    }

    .btn-wa-3d:hover {
        transform: scale(1.15);
        color: white;
        box-shadow: 0 6px 18px rgba(37, 211, 102, 0.4);
    }

    .btn-wa-3d i {
        font-size: 1.1rem;
    }

    @keyframes pulse-green {
        0% {
            box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
        }

        70% {
            box-shadow: 0 0 0 10px rgba(37, 211, 102, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
        }
    }

    .pulse-active {
        animation: pulse-green 2s infinite;
    }

    .disabled-wa-3d {
        background: rgba(148, 163, 184, 0.3);
        box-shadow: none;
    }

    .disabled-wa-3d:hover {
        transform: none;
        background: rgba(148, 163, 184, 0.4);
    }

    /* ========== HEADER 3D WITH VIBRANT GRADIENT & WHITE SCRIPT FONT ========== */
    .tenant-header-3d {
        padding: 4.5rem 0 3.5rem;
        background: linear-gradient(135deg, #5116d0 0%, #4e0ccc 45%, #006d37 100%);
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .tenant-grid-bg {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
        background-size: 50px 50px;
        mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
    }

    .t-header-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
    }

    .t-orb-1 {
        width: 380px;
        height: 380px;
        background: rgba(255, 255, 255, 0.15);
        top: -120px;
        right: -60px;
    }

    .t-orb-2 {
        width: 300px;
        height: 300px;
        background: rgba(245, 158, 11, 0.2);
        bottom: -80px;
        left: -40px;
    }

    .tenant-badge-3d {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 8px 20px;
        border-radius: 50px;
        margin-bottom: 16px;
        backdrop-filter: blur(10px);
    }

    .tenant-title-script {
        font-family: 'Dancing Script', 'Caveat', cursive;
        font-weight: 700;
        font-size: clamp(3.2rem, 7vw, 4.8rem);
        line-height: 1.15;
        margin-bottom: 14px;
        color: #ffffff !important;
        letter-spacing: 0.01em;
        text-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    }

    .tenant-subtitle-3d {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.95);
        font-weight: 500;
        margin-bottom: 2.2rem;
        line-height: 1.7;
    }

    /* ========== SEARCH 3D ========== */
    .search-wrapper-3d {
        position: relative;
        max-width: 650px;
        margin: 0 auto;
        background: rgba(30, 41, 59, 0.7);
        border: 1px solid var(--border-light);
        border-radius: 18px;
        display: flex;
        align-items: center;
        padding: 0.5rem;
        transition: all 0.3s ease;
        backdrop-filter: blur(20px);
    }

    .search-wrapper-3d:focus-within {
        border-color: rgba(var(--primary-rgb), 0.4);
        box-shadow: 0 0 30px rgba(var(--primary-rgb), 0.15);
        transform: translateY(-2px);
    }

    .search-icon-3d {
        position: absolute;
        left: 1.5rem;
        font-size: 1.2rem;
        color: var(--text-secondary);
        pointer-events: none;
        transition: color 0.3s;
    }

    .search-wrapper-3d:focus-within .search-icon-3d {
        color: var(--primary-light);
    }

    .search-input-3d {
        flex: 1;
        border: none;
        outline: none;
        padding: 1rem 1rem 1rem 3.5rem;
        font-size: 1rem;
        color: #ffffff !important;
        background: transparent;
    }

    .search-input-3d::placeholder {
        color: rgba(255, 255, 255, 0.65);
    }

    .search-btn-3d {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        border: none;
        color: white;
        padding: 0.875rem 2rem;
        border-radius: 14px;
        font-weight: 700;
        font-size: 0.925rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        white-space: nowrap;
        box-shadow: 0 4px 15px rgba(var(--primary-rgb), 0.3);
    }

    .search-btn-3d:hover {
        transform: translateX(3px);
        box-shadow: 0 8px 25px rgba(var(--primary-rgb), 0.4);
    }

    /* Filter Pills */
    .btn-filter-pill {
        background: #ffffff;
        border: 1.5px solid rgba(81, 22, 208, 0.18);
        color: #475569;
        font-weight: 600;
        font-size: 0.875rem;
        padding: 8px 20px;
        border-radius: 50px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(81, 22, 208, 0.06);
        cursor: pointer;
    }
    .btn-filter-pill:hover {
        background: rgba(81, 22, 208, 0.08);
        color: #5116d0;
        transform: translateY(-2px);
    }
    .btn-filter-pill.active {
        background: linear-gradient(135deg, #5116d0 0%, #4e0ccc 100%);
        color: #ffffff;
        border-color: #5116d0;
        font-weight: 700;
        box-shadow: 0 6px 20px rgba(81, 22, 208, 0.28);
    }

    /* ========== TENANT SECTION 3D WITH RICH BACKGROUND PATTERN ========== */
    .tenant-section-3d {
        padding: 4rem 0 5rem;
        background: linear-gradient(180deg, #f1f5f9 0%, #f8fafc 40%, #faf5ff 100%);
        position: relative;
    }

    .tenant-section-3d::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: 
            radial-gradient(rgba(81, 22, 208, 0.08) 1.5px, transparent 1.5px),
            radial-gradient(rgba(0, 109, 55, 0.07) 1.5px, transparent 1.5px);
        background-size: 36px 36px;
        background-position: 0 0, 18px 18px;
        pointer-events: none;
    }

    .tenant-card-link-3d {
        text-decoration: none;
        display: block;
        height: 100%;
    }

    .tenant-card-3d {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.14);
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        transform-style: preserve-3d;
        box-shadow: 0 16px 40px rgba(81, 22, 208, 0.08);
    }

    .tenant-card-3d::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #5116d0 0%, #006d37 50%, #735c00 100%);
    }

    .tenant-card-3d:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: #5116d0;
        box-shadow: 0 24px 60px rgba(81, 22, 208, 0.22);
    }

    .tenant-image-3d {
        position: relative;
        padding-top: 65%;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
    }

    .tenant-image-3d img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .tenant-card-3d:hover .tenant-image-3d img {
        transform: scale(1.1);
    }

    .image-overlay-3d {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.3) 100%);
        opacity: 0;
        transition: opacity 0.4s;
    }

    .tenant-card-3d:hover .image-overlay-3d {
        opacity: 1;
    }

    .image-placeholder-3d {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        gap: 0.75rem;
    }

    .image-placeholder-3d i {
        font-size: 3rem;
    }

    .image-placeholder-3d span {
        font-size: 0.85rem;
    }

    /* Status Badge */
    .status-badge-tenant {
        position: absolute;
        top: 1rem;
        left: 1rem;
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        color: white;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        z-index: 5;
        display: flex;
        align-items: center;
        backdrop-filter: blur(8px);
    }

    .badge-open {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.9) 0%, rgba(5, 150, 105, 0.9) 100%);
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        animation: pulse-badge-3d 2s infinite;
    }

    .badge-closed {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.9) 0%, rgba(220, 38, 38, 0.9) 100%);
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    @keyframes pulse-badge-3d {
        0% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4);
        }

        70% {
            box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    /* Closed Mode */
    .closed-mode-3d .tenant-image-3d img {
        filter: grayscale(100%);
        opacity: 0.6;
    }

    .closed-mode-3d:hover .tenant-image-3d img {
        filter: grayscale(0%);
        opacity: 1;
    }

    /* Rating Badge */
    .rating-badge-3d {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(10px);
        padding: 0.5rem 0.8rem;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-weight: 600;
        font-size: 0.8rem;
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .rating-badge-3d i {
        color: #fbbf24;
        font-size: 0.8rem;
    }

    /* Content */
    .tenant-content-3d {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .tenant-name-3d {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.875rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .tenant-meta-3d {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .category-badge-3d {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        background: rgba(var(--primary-rgb), 0.1);
        border: 1px solid rgba(var(--primary-rgb), 0.15);
        color: var(--primary-light);
        padding: 0.375rem 0.8rem;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .category-badge-3d i {
        font-size: 0.7rem;
    }

    .tenant-code-3d {
        font-size: 0.78rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    /* Footer */
    .tenant-footer-3d {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1rem;
        margin-top: auto;
        border-top: 1px solid var(--border);
    }

    .footer-stats-3d {
        display: flex;
        gap: 0.75rem;
    }

    .stat-item-3d {
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-size: 0.78rem;
    }

    .text-emerald {
        color: #34d399 !important;
    }

    .text-rose {
        color: #f87171 !important;
    }

    .view-menu-3d {
        display: flex;
        align-items: center;
        color: var(--primary-light);
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }

    .tenant-card-3d:hover .view-menu-3d i {
        transform: translateX(5px);
    }

    .view-menu-3d i {
        transition: transform 0.3s ease;
    }

    /* ========== EMPTY STATE 3D ========== */
    .empty-state-3d {
        text-align: center;
        padding: 5rem 2rem;
    }

    .empty-icon-3d {
        width: 100px;
        height: 100px;
        background: rgba(30, 41, 59, 0.8);
        border: 1px solid var(--border-light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        box-shadow: var(--shadow-card);
    }

    .empty-icon-3d i {
        font-size: 2.5rem;
        color: var(--text-secondary);
    }

    .empty-title-3d {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.875rem;
    }

    .empty-text-3d {
        font-size: 1rem;
        color: var(--text-secondary);
        max-width: 500px;
        margin: 0 auto;
    }

    /* ========== RESPONSIVE MOBILE APP POLISH ========== */
    .tenant-category-scroll-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding-bottom: 6px;
    }
    .tenant-category-scroll-wrapper::-webkit-scrollbar {
        display: none;
    }
    .category-filter-pills {
        justify-content: center;
    }

    @media (max-width: 991.98px) {
        .tenant-header-3d {
            padding: 2.5rem 0 2rem;
        }

        .tenant-title-script {
            font-size: 2.2rem;
            margin-bottom: 8px;
        }

        .tenant-subtitle-3d {
            font-size: 0.92rem;
            margin-bottom: 1.5rem;
        }
    }

    @media (max-width: 767.98px) {
        .tenant-header-3d {
            padding: 1.75rem 0 1.5rem;
        }

        .tenant-badge-3d {
            font-size: 0.75rem;
            padding: 5px 14px;
            margin-bottom: 10px;
        }

        .tenant-title-script {
            font-size: 1.9rem;
            line-height: 1.2;
            margin-bottom: 6px;
        }

        .tenant-subtitle-3d {
            font-size: 0.85rem;
            line-height: 1.45;
            margin-bottom: 1.25rem;
        }

        /* Mobile App Search Input Bar (One Row, Floating) */
        .search-wrapper-3d {
            flex-direction: row;
            padding: 5px 6px 5px 14px;
            border-radius: 50px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            border: 1px solid rgba(81, 22, 208, 0.15);
        }

        .search-icon-3d {
            position: static;
            font-size: 1.05rem;
            color: #5116d0;
            margin: 0;
        }

        .search-input-3d {
            padding: 0.5rem 0.75rem;
            color: #0f172a !important;
            font-size: 0.88rem;
            text-align: left;
        }

        .search-input-3d::placeholder {
            color: #94a3b8;
            font-size: 0.82rem;
        }

        .search-btn-3d {
            width: auto;
            margin-top: 0;
            padding: 0.5rem 1.1rem;
            font-size: 0.82rem;
            border-radius: 50px;
            box-shadow: 0 3px 10px rgba(81, 22, 208, 0.25);
        }

        /* Swipeable Pills on Mobile */
        .category-filter-pills {
            justify-content: flex-start;
            padding: 2px 4px;
        }

        .btn-filter-pill {
            white-space: nowrap;
            flex-shrink: 0;
            padding: 6px 14px;
            font-size: 0.78rem;
            border-radius: 50px;
        }

        /* Section grid */
        .tenant-section-3d {
            padding: 1.5rem 0 3.5rem;
        }

        /* Mobile App Tenant Card */
        .tenant-card-3d {
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(81, 22, 208, 0.06);
        }

        .tenant-image-3d {
            padding-top: 52%;
        }

        .status-badge-tenant {
            top: 0.65rem;
            left: 0.65rem;
            padding: 0.28rem 0.65rem;
            font-size: 0.65rem;
        }

        .rating-badge-3d {
            top: 0.65rem;
            right: 0.65rem;
            padding: 0.28rem 0.6rem;
            font-size: 0.72rem;
        }

        .tenant-content-3d {
            padding: 1rem;
        }

        .tenant-name-3d {
            font-size: 1.05rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .tenant-meta-3d {
            gap: 0.4rem;
            margin-bottom: 0.75rem;
        }

        .category-badge-3d {
            padding: 0.25rem 0.65rem;
            font-size: 0.72rem;
        }

        .tenant-code-3d {
            font-size: 0.72rem;
        }

        .tenant-footer-3d {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            padding-top: 0.75rem;
            margin-top: 0.25rem;
        }

        .btn-wa-3d {
            width: 32px;
            height: 32px;
            border-radius: 10px;
        }

        .btn-wa-3d i {
            font-size: 0.95rem;
        }

        .stat-item-3d {
            font-size: 0.72rem;
        }

        .view-menu-3d {
            font-size: 0.78rem;
            align-self: center;
        }
    }
</style>
