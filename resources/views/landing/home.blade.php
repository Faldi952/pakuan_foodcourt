@extends('landing.layout')
@section('title', 'Pakuan Food Court - Pusat Kuliner Favorit di Bogor')

@section('content')

    {{-- 1. HERO SECTION (GROUNDED, WARM & EDITORIAL CULINARY) --}}
    <section class="culinary-hero-section">
        <div class="container position-relative">
            <div class="row align-items-center g-4 g-lg-5">

                {{-- Left: Text Content --}}
                <div class="col-lg-6 order-lg-1 order-2 text-center text-lg-start">
                    <div class="hero-content-wrap">

                        {{-- Location & Live Status Pill --}}
                        <div class="hero-location-pill mb-3">
                            <span class="pill-dot"></span>
                            <span class="fw-semibold text-dark">Kawasan Kampus Pakuan Bogor</span>
                            <span class="pill-sep">&bull;</span>
                            <span class="text-success fw-bold"><i class="bi bi-clock-fill me-1"></i> Buka Hari Ini</span>
                        </div>

                        {{-- Human-Crafted Headline --}}
                        <h1 class="hero-headline mb-3">
                            Pusat Kuliner Favorit & Tempat Kumpul Nyaman di Bogor
                        </h1>

                        {{-- Honest, Appetizing Subtitle --}}
                        <p class="hero-lead-text mb-4">
                            Nikmati puluhan stan makanan dan minuman pilihan khas nusantara hingga aneka jajanan kekinian.
                            Suasana bersih, area luas, dan harga ramah untuk mahasiswa, pekerja, hingga keluarga.
                        </p>

                        {{-- Action Buttons --}}
                        <div
                            class="hero-cta-group d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start mb-4">
                            <a href="{{ route('daftar.tenant') }}" class="btn-hero-primary">
                                <i class="bi bi-grid-fill me-2"></i>
                                <span>Jelajahi Stan & Menu</span>
                            </a>
                            <a href="{{ route('info.sewa') }}#denah-3d-section"
                                class="btn-hero-secondary text-decoration-none">
                                <i class="bi bi-box-fill me-2"></i>
                                <span>Denah 3D Interaktif</span>
                            </a>
                            <button type="button" class="btn-hero-secondary" data-bs-toggle="modal"
                                data-bs-target="#modalFormulirProposal">
                                <i class="bi bi-shop-window me-2"></i>
                                <span>Kemitraan Stan</span>
                            </button>
                        </div>

                        {{-- Facility Trust Indicators --}}
                        <div
                            class="hero-trust-bar d-flex align-items-center justify-content-center justify-content-lg-start flex-wrap gap-3">
                            <div class="trust-item">
                                <i class="bi bi-check2-circle text-success me-1"></i>
                                <span>Ragam Menu Lengkap</span>
                            </div>
                            <div class="trust-item">
                                <i class="bi bi-qr-code text-primary me-1"></i>
                                <span>QRIS & Tunai</span>
                            </div>
                            <div class="trust-item">
                                <i class="bi bi-wifi text-info me-1"></i>
                                <span>Wi-Fi & Parkir Luas</span>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Right: Video Showcase (Clean, Elevated Frame) --}}
                <div class="col-lg-6 order-lg-2 order-1">
                    <div class="hero-video-frame">
                        <div class="video-wrapper">
                            <video id="promoVideo" autoplay loop muted playsinline class="hero-video"
                                poster="{{ asset('images/FC 1.jpg') }}">
                                <source src="{{ asset('images/fcourt.mp4') }}" type="video/mp4">
                                Browser Anda tidak mendukung pemutaran video.
                            </video>

                            {{-- Sound Toggle Button --}}
                            <div class="video-sound-control">
                                <button class="btn-sound-toggle" onclick="toggleSound()" id="btnSound"
                                    title="Aktifkan / Mute Suara Video">
                                    <i class="bi bi-volume-mute-fill" id="soundIcon"></i>
                                    <span id="soundText">Suara</span>
                                </button>
                            </div>
                        </div>

                        {{-- Video Caption Bar --}}
                        <div class="video-caption-bar d-flex align-items-center justify-content-between px-3 py-2">
                            <span class="small text-muted"><i class="bi bi-camera-video me-1 text-danger"></i> Suasana &
                                Aktivitas Pakuan Food Court</span>
                            <span class="badge bg-light text-dark border fw-normal small">Bogor, Jawa Barat</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- VALUE HIGHLIGHTS STRIP --}}
    <section class="value-strip-section py-4">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="value-box">
                        <div class="value-icon"><i class="bi bi-egg-fried"></i></div>
                        <div>
                            <h6 class="value-title">Menu Beragam</h6>
                            <p class="value-desc">Makanan berat, aneka mie, camilan, & kopi</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="value-box">
                        <div class="value-icon"><i class="bi bi-wallet2"></i></div>
                        <div>
                            <h6 class="value-title">Harga Ramah</h6>
                            <p class="value-desc">Pilihan hemat bersahabat bagi kantong pelajar</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="value-box">
                        <div class="value-icon"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <h6 class="value-title">Area Nyaman</h6>
                            <p class="value-desc">Meja banyak, bersih, pas untuk kumpul santai</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="value-box">
                        <div class="value-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <h6 class="value-title">Lokasi Strategis</h6>
                            <p class="value-desc">Tepat di pusat aktivitas kampus Pakuan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2.5 KOMITMEN PELAYANAN & STATEMENT SPV PAKUAN FOOD COURT DAN PAKUAN MART --}}
    <section class="digital-mission-section py-5" id="tentang-kami">
        <div class="container py-3">

            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 text-center">

                    {{-- Header Kapsul --}}
                    <div class="d-inline-flex align-items-center gap-2 modern-capsule-badge mb-3">
                        <i class="bi bi-shield-check text-success"></i>
                        <span>KOMITMEN &amp; PELAYANAN KAMI</span>
                    </div>

                    <h2 class="modern-mission-title mb-4">
                        Suasana Nyaman, Kuliner Beragam &amp; <span class="gradient-text-modern">Pelayanan Ramah</span>
                    </h2>

                    {{-- FOTO MANAJEMEN / SPV FRAME BERSIH --}}
                    <div class="modern-photo-container mb-4">
                        <div class="modern-photo-frame">
                            <img src="{{ file_exists(public_path('images/spv-foodcourt.jpg.png')) ? asset('images/spv-foodcourt.jpg.png') : (file_exists(public_path('images/spv-pakuan.jpg')) ? asset('images/spv-pakuan.jpg') : asset('images/spv-foodcourt.jpg')) }}"
                                onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=SPV+Foodcourt+Mart&background=0F3E36&color=fff&size=512&font-size=0.28&bold=true';"
                                alt="Supervisor Pakuan Food Court dan Pakuan Mart" 
                                class="modern-photo-img">
                            <div class="modern-photo-pill">
                                <span class="pulse-indicator"></span>
                                <span>Faldi Suhandhani</span>
                            </div>
                        </div>
                    </div>

                    {{-- NAMA & PERNYATAAN DI BAWAH FOTO --}}
                    <div class="modern-statement-wrap">
                        <div class="modern-name-container mb-3">
                            <h3 class="modern-spv-name mb-0">
                                Supervisor Pakuan Food Court &amp; Pakuan Mart
                            </h3>
                        </div>

                        {{-- Kutipan Pernyataan (Modern Editorial Quote) --}}
                        <div class="modern-editorial-quote mx-auto mb-4 mb-md-5">
                            <div class="editorial-quote-mark">“</div>
                            <p class="editorial-quote-text">
                                Kami berkomitmen menghadirkan area kuliner yang bersih, nyaman, dan ramah untuk seluruh civitas akademika serta masyarakat luas. Dengan kemudahan informasi stan dan keterbukaan peluang kemitraan, kami berdedikasi menjaga kualitas rasa dan kepuasan pengunjung setiap hari.
                            </p>
                        </div>

                        {{-- 3 Feature Cards (Modern Interactive Grid) --}}
                        <div class="row g-3 justify-content-center text-start">
                            <div class="col-md-4 col-12">
                                <a href="{{ route('info.sewa') }}#denah-3d-section" class="modern-bento-card text-decoration-none h-100">
                                    <div class="bento-icon-box bento-teal">
                                        <i class="bi bi-map-fill"></i>
                                    </div>
                                    <div class="bento-content flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h6 class="bento-title mb-1">Denah Stan Interaktif</h6>
                                            <i class="bi bi-arrow-up-right bento-arrow"></i>
                                        </div>
                                        <p class="bento-desc mb-0">Cek posisi stan, ukuran &amp; ketersediaan tempat</p>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4 col-12">
                                <a href="{{ route('daftar.tenant') }}" class="modern-bento-card text-decoration-none h-100">
                                    <div class="bento-icon-box bento-green">
                                        <i class="bi bi-grid-fill"></i>
                                    </div>
                                    <div class="bento-content flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h6 class="bento-title mb-1">Menu &amp; Stan Lengkap</h6>
                                            <i class="bi bi-arrow-up-right bento-arrow"></i>
                                        </div>
                                        <p class="bento-desc mb-0">Eksplorasi hidangan lezat langsung dari HP</p>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-4 col-12">
                                <div class="modern-bento-card h-100">
                                    <div class="bento-icon-box bento-amber">
                                        <i class="bi bi-bag-check-fill"></i>
                                    </div>
                                    <div class="bento-content flex-grow-1">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h6 class="bento-title mb-1">Sinergi Pakuan Mart</h6>
                                            <span class="badge-bento-subtle">Terpadu</span>
                                        </div>
                                        <p class="bento-desc mb-0">Belanja ritel harian &amp; kuliner satu atap</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- 3. PENGAJUAN PROPOSAL KEMITRAAN (BUSINESS PARTNERSHIP) --}}
    <section id="form-proposal" class="proposal-partnership-section py-5">
        <div class="container py-3">

            {{-- Alert Messages --}}
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm p-4 rounded-4 mb-4"
                    style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid #10b981 !important;">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill fs-3" style="color: #10b981;"></i>
                        <div>
                            <h5 class="fw-bold mb-1" style="color: #059669;">Pengajuan Proposal Berhasil!</h5>
                            <p class="mb-0 text-secondary small">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm p-4 rounded-4 mb-4"
                    style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444 !important;">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-exclamation-triangle-fill fs-4 text-danger mt-1"></i>
                        <div>
                            <h5 class="fw-bold mb-1 text-danger">Terdapat Kesalahan Pengisian:</h5>
                            <ul class="mb-0 text-secondary small ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="partnership-card p-4 p-md-5 rounded-4">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="partnership-chip mb-2 d-inline-block">
                            <i class="bi bi-briefcase-fill me-1"></i> KEMITRAAN STAN
                        </span>
                        <h2 class="partnership-title mb-3">Buka Usaha Kuliner Anda di Pakuan Food Court</h2>
                        <p class="partnership-desc mb-4">
                            Dapatkan akses ke ribuan pengunjung potensial setiap hari di kawasan kampus Pakuan Bogor.
                            Fasilitas stan lengkap, tempat bersih, dan sistem manajemen kemitraan yang terpercaya.
                        </p>

                        <div class="partnership-steps d-flex flex-wrap gap-3 mb-4">
                            <div class="step-item">
                                <span class="step-num">1</span>
                                <div>
                                    <div class="step-title">Isi Formulir</div>
                                    <div class="step-sub">Kirim proposal & profil usaha</div>
                                </div>
                            </div>
                            <div class="step-item">
                                <span class="step-num">2</span>
                                <div>
                                    <div class="step-title">Kurasi Tim</div>
                                    <div class="step-sub">Verifikasi konsep & menu</div>
                                </div>
                            </div>
                            <div class="step-item">
                                <span class="step-num">3</span>
                                <div>
                                    <div class="step-title">Mulai Jualan</div>
                                    <div class="step-sub">Penempatan stan & buka usaha</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3">
                            <button type="button" class="btn-partnership-action" data-bs-toggle="modal"
                                data-bs-target="#modalFormulirProposal">
                                <i class="bi bi-file-earmark-plus me-2"></i> Ajukan Proposal Kemitraan
                            </button>
                            <a href="{{ route('info.sewa') }}#denah-3d-section"
                                class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center text-decoration-none">
                                <i class="bi bi-box-fill me-2"></i> Cek Slot di Denah 3D
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="partnership-highlight-box p-4 rounded-3">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-patch-check-fill text-primary me-2"></i>
                                Fasilitas Mitra Tenant:</h5>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-2 text-secondary small">
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Lokasi strategis dikelilingi
                                    mahasiswa & pekerja</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Fasilitas air, listrik, dan
                                    kebersihan terawat</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Terintegrasi dengan katalog
                                    menu digital online</li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i> Promosi berkala di kanal
                                    resmi food court</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- MODAL FORMULIR PENGAJUAN PROPOSAL --}}
    <div class="modal fade" id="modalFormulirProposal" tabindex="-1" aria-labelledby="modalFormulirProposalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

                {{-- Modal Header --}}
                <div class="modal-header px-4 py-3 border-bottom bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle p-2 d-flex align-items-center justify-content-center"
                            style="background: rgba(13, 148, 136, 0.12); color: #0D9488;">
                            <i class="bi bi-file-earmark-text-fill fs-5"></i>
                        </div>
                        <div>
                            <h4 class="modal-title fw-bold text-dark fs-5 mb-0" id="modalFormulirProposalLabel">Formulir
                                Pengajuan Kemitraan Stan</h4>
                            <p class="text-muted mb-0 small">Lengkapi data usaha Anda untuk pengajuan pembukaan stan di
                                Pakuan Food Court.</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Modal Body --}}
                <div class="modal-body p-4 bg-white">
                    <form action="{{ route('landing.store-proposal') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 py-2 px-3 mb-3 small">
                                <div class="fw-bold mb-1 d-flex align-items-center gap-1">
                                    <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                                    <span>Mohon periksa data pengajuan Anda:</span>
                                </div>
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Section 1: Data Pengaju --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <span class="badge rounded-circle p-2"
                                    style="background: rgba(15, 62, 54, 0.1); color: #0F3E36;">
                                    <i class="bi bi-person-fill"></i>
                                </span>
                                <h5 class="fw-bold mb-0 text-dark fs-6">1. DATA DIRI PENGAJU</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama_pengaju" class="form-label-clean">Nama Lengkap <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="nama_pengaju" id="nama_pengaju"
                                        class="form-control-clean" placeholder="Contoh: Budi Santoso"
                                        value="{{ old('nama_pengaju') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="email_pengaju" class="form-label-clean">Alamat Email <span
                                            class="text-danger">*</span></label>
                                    <input type="email" name="email_pengaju" id="email_pengaju"
                                        class="form-control-clean" placeholder="nama@email.com"
                                        value="{{ old('email_pengaju') }}" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="no_telepon" class="form-label-clean">Nomor WhatsApp / HP Aktif <span
                                            class="text-danger">*</span></label>
                                    <input type="tel" name="no_telepon" id="no_telepon" class="form-control-clean"
                                        placeholder="081234567890" value="{{ old('no_telepon') }}" required>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Detail Usaha & Lokasi --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <span class="badge rounded-circle p-2"
                                    style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                    <i class="bi bi-shop"></i>
                                </span>
                                <h5 class="fw-bold mb-0 text-dark fs-6">2. DETAIL USAHA & KATEGORI STAN</h5>
                            </div>

                            <div class="row g-3">
                                {{-- Kategori Proposal Dropdown --}}
                                <div class="col-md-6 position-relative">
                                    <label for="jenis_usaha_select" class="form-label-clean">Kategori Menu <span
                                            class="text-danger">*</span></label>
                                    <div class="search-select-box">
                                        <input type="text" id="categoryFilterInput" class="form-control-clean mb-1"
                                            style="font-size: 0.8rem;" placeholder="Cari kategori..." autocomplete="off"
                                            onkeyup="filterCategories()">
                                        <select name="jenis_usaha" id="jenis_usaha_select" class="form-select-clean"
                                            required>
                                            <option value="" disabled {{ old('jenis_usaha') ? '' : 'selected' }}>--
                                                Pilih Kategori --</option>
                                            <option value="Minuman"
                                                {{ old('jenis_usaha') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                            <option value="Makanan Ringan"
                                                {{ old('jenis_usaha') == 'Makanan Ringan' ? 'selected' : '' }}>Makanan
                                                Ringan</option>
                                            <option value="Makanan Berat"
                                                {{ old('jenis_usaha') == 'Makanan Berat' ? 'selected' : '' }}>Makanan Berat
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Lokasi Diinginkan Dropdown --}}
                                <div class="col-md-6 position-relative">
                                    <label for="lokasi_diinginkan_select" class="form-label-clean">Pilihan Tipe Stan /
                                        Lokasi <span class="text-danger">*</span></label>
                                    <div class="search-select-box">
                                        <input type="text" id="lokasiFilterInput" class="form-control-clean mb-1"
                                            style="font-size: 0.8rem;" placeholder="Cari lokasi stan..."
                                            autocomplete="off" onkeyup="filterLokasi()">
                                        <select name="lokasi_diinginkan" id="lokasi_diinginkan_select"
                                            class="form-select-clean" required>
                                            <option value="" disabled
                                                {{ old('lokasi_diinginkan') ? '' : 'selected' }}>-- Pilih Tipe Stan --
                                            </option>
                                            @if (isset($jenisTenants) && count($jenisTenants) > 0)
                                                @foreach ($jenisTenants as $jt)
                                                    <option value="{{ $jt->jenis_tenant }}"
                                                        {{ old('lokasi_diinginkan') == $jt->jenis_tenant ? 'selected' : '' }}>
                                                        {{ $jt->jenis_tenant }} @if (!empty($jt->harga_sewa))
                                                            (Rp {{ number_format($jt->harga_sewa, 0, ',', '.') }}/bln)
                                                        @endif
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                {{-- Judul Proposal & Estimasi Modal --}}
                                <div class="col-md-6">
                                    <label for="judul_proposal" class="form-label-clean">Nama Brand / Usaha Kuliner <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="judul_proposal" id="judul_proposal"
                                        class="form-control-clean" placeholder="Contoh: Kopi Nusantara Pakuan"
                                        value="{{ old('judul_proposal') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="modal_usaha" class="form-label-clean">Estimasi Modal Awal (Rp) <span
                                            class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="number" name="modal_usaha" id="modal_usaha" class="form-control-clean"
                                        placeholder="Misal: 15000000" value="{{ old('modal_usaha') }}" min="0">
                                </div>

                                <div class="col-md-12">
                                    <label for="deskripsi_usaha" class="form-label-clean">Deskripsi Singkat Usaha <span
                                            class="text-danger">*</span></label>
                                    <textarea name="deskripsi_usaha" id="deskripsi_usaha" rows="3" class="form-control-clean"
                                        placeholder="Jelaskan konsep menu, keunikan rasa, dan target pengunjung usaha Anda..." required>{{ old('deskripsi_usaha') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3: Menu & Lampiran --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <span class="badge rounded-circle p-2"
                                    style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                                    <i class="bi bi-card-checklist"></i>
                                </span>
                                <h5 class="fw-bold mb-0 text-dark fs-6">3. DAFTAR MENU & DOKUMEN PROPOSAL</h5>
                            </div>

                            {{-- Dynamic Menu Inputs --}}
                            <div class="mb-3">
                                <label class="form-label-clean">Daftar Menu Andalan <span
                                        class="text-danger">*</span></label>
                                <div id="menuContainer">
                                    <div class="row g-2 mb-2 menu-item-row">
                                        <div class="col-md-7">
                                            <input type="text" name="menu_names[]" class="form-control-clean"
                                                placeholder="Nama Menu (misal: Nasi Ayam Bakar Madu)" required>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="file" name="menu_photos[]" class="form-control-clean"
                                                accept="image/*">
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 mt-1"
                                    onclick="addMenuRow()">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Menu Lain
                                </button>
                            </div>

                            {{-- Proposal File Upload --}}
                            <div class="mb-3">
                                <label for="file_proposal" class="form-label-clean">Upload Berkas Proposal (PDF/DOC) <span
                                        class="text-muted fw-normal">(Opsional, Maks 10MB)</span></label>
                                <input type="file" name="file_proposal" id="file_proposal" class="form-control-clean"
                                    accept=".pdf,.doc,.docx">
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="text-center pt-3 border-top">
                            <button type="submit" class="btn-clean-submit">
                                <i class="bi bi-send-fill me-2"></i>
                                <span>Kirim Pengajuan Kemitraan</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. PARTNERS LOGO MARQUEE --}}
    @if (isset($mitras) && $mitras->count() > 0)
        <section class="partners-section">
            <div class="container">
                <div class="text-center mb-3">
                    <span class="small text-muted fw-semibold text-uppercase" style="letter-spacing: 1px;">Mitra Brand &
                        Tenant Pendukung</span>
                </div>
                <div class="partners-wrapper">
                    <div class="partners-track">
                        @foreach ($mitras as $mitra)
                            <div class="partner-item" title="{{ $mitra->nama_brand }}">
                                <img src="{{ asset('storage/' . $mitra->logo_path) }}" alt="{{ $mitra->nama_brand }}">
                            </div>
                        @endforeach
                        @foreach ($mitras as $mitra)
                            <div class="partner-item" title="{{ $mitra->nama_brand }}">
                                <img src="{{ asset('storage/' . $mitra->logo_path) }}" alt="{{ $mitra->nama_brand }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 5. ADVERTISING / SPONSORSHIP SECTION --}}
    <section id="advertising" class="cta-sponsor-section py-5">
        <div class="container">
            <div class="cta-sponsor-box p-4 p-md-5 rounded-4">
                <div class="row align-items-center">
                    <div class="col-lg-8 mb-3 mb-lg-0 text-center text-lg-start">
                        <span class="badge bg-white text-dark mb-2 px-3 py-1 rounded-pill small fw-bold">
                            <i class="bi bi-megaphone-fill text-danger me-1"></i> KERJASAMA & BRANDING
                        </span>
                        <h3 class="text-white fw-bold mb-2">Ingin Mempromosikan Brand Anda di Pakuan Food Court?</h3>
                        <p class="text-white-50 mb-0">Tersedia titik ruang promosi, sponsorship event, dan ruang display
                            strategis dengan ribuan pengunjung setiap minggu.</p>
                    </div>
                    <div class="col-lg-4 text-center text-lg-end">
                        <a href="https://wa.me/6281398082771?text=Halo%20Admin,%20Saya%20berminat%20pasang%20iklan/buka%20tenant"
                            target="_blank" class="btn btn-light px-4 py-3 fw-bold rounded-3 shadow-sm text-dark">
                            <i class="bi bi-whatsapp text-success me-2"></i> Hubungi Tim Kerjasama
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. GALERI FOTO SUASANA & KULINER --}}
    @if (isset($galleries) && $galleries->count() > 0)
        <section class="gallery-section py-5 bg-white">
            <div class="container">
                <div class="section-heading-clean text-center mb-5">
                    <span class="heading-chip">DOKUMENTASI</span>
                    <h2 class="section-title-main">Galeri Pakuan Food Court</h2>
                    <p class="section-desc-main mx-auto">
                        Potret suasana kumpul, fasilitas, dan kelezatan aneka kuliner di Pakuan Food Court.
                    </p>
                </div>

                <div class="gallery-slider-container position-relative">
                    <div class="gallery-slider-track" id="galleryTrack">
                        @foreach ($galleries as $gallery)
                            <div class="gallery-slider-item">
                                <div class="gallery-card h-100" data-bs-toggle="modal"
                                    data-bs-target="#galleryViewModal{{ $gallery->id }}">
                                    <div class="gallery-img-box">
                                        <img src="{{ asset('storage/' . $gallery->image_path) }}"
                                            alt="{{ $gallery->title }}" class="gallery-img">
                                    </div>
                                    @if ($gallery->title || $gallery->description)
                                        <div class="p-3 text-center">
                                            @if ($gallery->title)
                                                <h5 class="gallery-title-text mb-1">{{ $gallery->title }}</h5>
                                            @endif
                                            @if ($gallery->description)
                                                <p class="gallery-desc-text text-muted mb-0">{{ $gallery->description }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Navigation Buttons --}}
                    <button type="button" class="gallery-nav-btn prev" onclick="slidePrev()" aria-label="Sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="gallery-nav-btn next" onclick="slideNext()" aria-label="Selanjutnya">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            </div>

            {{-- Modals container --}}
            @foreach ($galleries as $gallery)
                <div class="modal fade" id="galleryViewModal{{ $gallery->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                            <div class="modal-header border-0 pb-0 position-absolute end-0 top-0 z-3">
                                <button type="button" class="btn-close bg-white p-2 rounded-circle shadow-sm"
                                    data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div
                                    class="gallery-modal-img-wrap bg-dark d-flex align-items-center justify-content-center">
                                    <img src="{{ asset('storage/' . $gallery->image_path) }}"
                                        alt="{{ $gallery->title }}" class="img-fluid"
                                        style="max-height: 70vh; object-fit: contain;">
                                </div>
                                <div class="p-4 bg-white">
                                    @if ($gallery->title)
                                        <h4 class="fw-bold text-dark mb-2">{{ $gallery->title }}</h4>
                                    @endif
                                    @if ($gallery->description)
                                        <p class="text-secondary mb-0">{{ $gallery->description }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    @endif

    {{-- FLOATING SOCIAL MEDIA --}}
    <div class="social-floats-wrapper">
        <a href="https://wa.me/6281398082771?text=Halo%20Admin%20Pakuan%20Food%20Court" target="_blank"
            class="social-float wa" title="Hubungi WhatsApp">
            <i class="bi bi-whatsapp"></i>
            <span class="social-tooltip">WhatsApp</span>
        </a>
        <a href="https://www.instagram.com/pakuan_foodcourt?igsh=MWw0MmwwMXRoOTdydQ==" target="_blank"
            class="social-float ig" title="Follow Instagram">
            <i class="bi bi-instagram"></i>
            <span class="social-tooltip">Instagram</span>
        </a>
        <a href="https://vt.tiktok.com/ZSQtdepSG/" target="_blank" class="social-float tt" title="Follow TikTok">
            <i class="bi bi-tiktok"></i>
            <span class="social-tooltip">TikTok</span>
        </a>
    </div>

    {{-- TV TICKER AT BOTTOM --}}
    <div class="bottom-news-ticker">
        <div class="ticker-badge">
            <span class="ticker-dot"></span> INFO
        </div>
        <div class="ticker-marquee-wrap">
            <div class="ticker-marquee-content">
                <span>
                    Selamat Datang di Pakuan Food Court! &nbsp;&bull;&nbsp;
                    Pusat jajanan dan kuliner dengan aneka pilihan makanan dan minuman favorit. &nbsp;&bull;&nbsp;
                    <strong>Food Court:</strong> Senin – Sabtu (07.00 – 18.00 WIB | Tgl Merah Libur) &nbsp;&bull;&nbsp;
                    <strong>Office Management:</strong> Senin – Jumat (08.00 – 17.00 WIB) &nbsp;&bull;&nbsp;
                    <strong>Kemitraan & Sewa:</strong> Hubungi WhatsApp 0813-9808-2771 &nbsp;&bull;&nbsp;
                    Area Luas, Bersih, dan Tersedia Free Wi-Fi.
                </span>
            </div>
        </div>
        <div class="ticker-clock d-none d-md-flex align-items-center">
            <i class="bi bi-clock me-1"></i> <span id="liveClock">00:00:00</span>
        </div>
    </div>

    {{-- STATUS MEJA TERSAMBUNG --}}
    @if (session('meja_aktif'))
        <div class="floating-meja-bar">
            <div class="meja-active-dot"></div>
            <span class="text-white fw-bold small">Meja Nomor {{ session('meja_aktif') }}</span>
            <div style="width: 1px; height: 18px; background: rgba(255,255,255,0.2);"></div>
            <form action="{{ route('dummy.order') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-bold"
                    style="font-size: 0.8rem;">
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
                }).catch(e => console.log('Presence update error'));
            }, 10000);
        </script>
    @endif

@endsection

{{-- ========================================================
     CSS: HUMAN-CRAFTED, AUTHENTIC, CLEAN F&B STYLING
     (NO AI SLOP, NO FLOATING CUBES, NO NEON BLOBS)
     ======================================================== --}}
<style>
    /* 1. HERO SECTION */
    .culinary-hero-section {
        padding: 50px 0 60px;
        background: #fbfbf9;
        border-bottom: 1px solid #f0eee9;
    }

    .hero-location-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e7e5e4;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.84rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }

    .pill-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .pill-sep {
        color: #d6d3d1;
    }

    .hero-headline {
        font-family: 'Plus Jakarta Sans', var(--bs-font-sans-serif);
        font-weight: 800;
        font-size: clamp(2.1rem, 4.2vw, 3.2rem);
        color: #1c1917;
        line-height: 1.2;
        letter-spacing: -0.025em;
    }

    .hero-lead-text {
        font-size: 1.05rem;
        line-height: 1.65;
        color: #57534e;
        max-width: 540px;
    }

    .btn-hero-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 28px;
        background: linear-gradient(135deg, #0F3E36 0%, #0D9488 100%);
        color: #ffffff !important;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        text-decoration: none !important;
        box-shadow: 0 4px 14px rgba(13, 148, 136, 0.25);
        transition: all 0.2s ease;
    }

    .btn-hero-primary:hover {
        background: linear-gradient(135deg, #0A2E28 0%, #0F3E36 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(13, 148, 136, 0.35);
    }

    .btn-hero-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 24px;
        background: #ffffff;
        color: #292524 !important;
        border: 1px solid #d6d3d1;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
    }

    .btn-hero-secondary:hover {
        background: #f5f5f4;
        border-color: #a8a29e;
        color: #0c0a09 !important;
        transform: translateY(-2px);
    }

    .hero-trust-bar {
        font-size: 0.86rem;
        color: #57534e;
    }

    .trust-item {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.7);
        border: 1px solid #e7e5e4;
        padding: 4px 12px;
        border-radius: 6px;
    }

    /* Video Frame */
    .hero-video-frame {
        background: #ffffff;
        border: 1px solid #e7e5e4;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .video-wrapper {
        position: relative;
        aspect-ratio: 16/9;
        background: #1c1917;
        overflow: hidden;
    }

    .hero-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .video-sound-control {
        position: absolute;
        bottom: 12px;
        right: 12px;
        z-index: 5;
    }

    .btn-sound-toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: rgba(0, 0, 0, 0.65);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        backdrop-filter: blur(8px);
        transition: background 0.2s ease;
    }

    .btn-sound-toggle:hover {
        background: rgba(0, 0, 0, 0.85);
    }

    .video-caption-bar {
        background: #fdfbf7;
        border-top: 1px solid #f0eee9;
    }

    /* 2. VALUE HIGHLIGHT STRIP */
    .value-strip-section {
        background: #ffffff;
        border-bottom: 1px solid #f0eee9;
    }

    .value-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px;
        border-radius: 12px;
        background: #fafaf9;
        border: 1px solid #f0eee9;
        height: 100%;
    }

    .value-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0D9488;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .value-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1c1917;
        margin-bottom: 2px;
    }

    .value-desc {
        font-size: 0.76rem;
        color: #78716c;
        margin-bottom: 0;
        line-height: 1.35;
    }

    /* 3. FEATURED TENANTS */
    .featured-tenants-section {
        background: #fafaf9;
    }

    .section-heading-clean .heading-chip {
        display: inline-block;
        background: rgba(13, 148, 136, 0.08);
        border: 1px solid rgba(13, 148, 136, 0.18);
        color: #0D9488;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .section-title-main {
        font-family: 'Plus Jakarta Sans', var(--bs-font-sans-serif);
        font-weight: 800;
        font-size: clamp(1.8rem, 3.5vw, 2.4rem);
        color: #1c1917;
        margin-bottom: 10px;
        letter-spacing: -0.02em;
    }

    .section-desc-main {
        font-size: 0.95rem;
        color: #78716c;
        max-width: 560px;
        line-height: 1.6;
    }

    .tenant-clean-card {
        background: #ffffff;
        border: 1px solid #e7e5e4;
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .tenant-clean-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.08);
        border-color: #d6d3d1;
    }

    .tenant-img-frame {
        position: relative;
        height: 190px;
        width: 100%;
        overflow: hidden;
        background: #f5f5f4;
    }

    .tenant-cover-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .tenant-clean-card:hover .tenant-cover-img {
        transform: scale(1.05);
    }

    .tenant-img-fallback {
        width: 100%;
        height: 100%;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f5f5f4;
    }

    .badge-status-clean {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    .badge-status-clean.status-open {
        background: #10b981;
        color: #ffffff;
    }

    .badge-status-clean.status-closed {
        background: #ef4444;
        color: #ffffff;
    }

    .badge-booth-clean {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 4px 10px;
        border-radius: 6px;
        background: rgba(28, 25, 23, 0.85);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .tenant-name-clean {
        font-size: 1.18rem;
        font-weight: 800;
        color: #1c1917;
        line-height: 1.3;
    }

    .badge-category-clean {
        background: #f5f5f4;
        color: #57534e;
        border: 1px solid #e7e5e4;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 600;
    }

    .tenant-owner-text {
        font-size: 0.82rem;
        color: #78716c;
    }

    .preview-box-label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #78716c;
    }

    .menu-preview-row {
        background: #fafaf9;
        border: 1px solid #f0eee9;
    }

    .menu-thumb-img {
        width: 34px;
        height: 34px;
        border-radius: 6px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .menu-thumb-placeholder {
        width: 34px;
        height: 34px;
        border-radius: 6px;
        background: #e7e5e4;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .menu-thumb-name {
        font-size: 0.82rem;
        font-weight: 600;
        color: #292524;
    }

    .menu-thumb-price {
        font-size: 0.82rem;
        font-weight: 700;
        color: #0D9488;
    }

    .btn-card-menu {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 16px;
        background: #0D9488;
        color: #ffffff !important;
        border-radius: 10px;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none !important;
        transition: background 0.2s ease;
    }

    .btn-card-menu:hover {
        background: #0F3E36;
    }

    .btn-card-wa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        background: #f0fdf4;
        color: #16a34a !important;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        font-size: 1.1rem;
        text-decoration: none !important;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .btn-card-wa:hover {
        background: #16a34a;
        color: #ffffff !important;
    }

    .btn-explore-all {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 32px;
        background: #ffffff;
        color: #1c1917 !important;
        border: 1px solid #d6d3d1;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.92rem;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
    }

    .btn-explore-all:hover {
        background: #f5f5f4;
        border-color: #a8a29e;
        transform: translateY(-2px);
    }

    /* 4. PROPOSAL & PARTNERSHIP SECTION */
    .proposal-partnership-section {
        background: #ffffff;
        border-top: 1px solid #f0eee9;
    }

    .partnership-card {
        background: #fbfbf9;
        border: 1px solid #e7e5e4;
    }

    .partnership-chip {
        background: rgba(13, 148, 136, 0.08);
        color: #0D9488;
        border: 1px solid rgba(13, 148, 136, 0.2);
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .partnership-title {
        font-family: 'Plus Jakarta Sans', var(--bs-font-sans-serif);
        font-weight: 800;
        font-size: clamp(1.6rem, 3vw, 2.1rem);
        color: #1c1917;
        line-height: 1.25;
    }

    .partnership-desc {
        font-size: 0.95rem;
        line-height: 1.65;
        color: #57534e;
    }

    .step-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .step-num {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #0D9488;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    .step-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: #1c1917;
    }

    .step-sub {
        font-size: 0.72rem;
        color: #78716c;
    }

    .btn-partnership-action {
        display: inline-flex;
        align-items: center;
        padding: 12px 28px;
        background: linear-gradient(135deg, #0F3E36 0%, #0D9488 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.92rem;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .btn-partnership-action:hover {
        background: linear-gradient(135deg, #0A2E28 0%, #0F3E36 100%);
        transform: translateY(-2px);
    }

    .partnership-highlight-box {
        background: #ffffff;
        border: 1px solid #e7e5e4;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
    }

    /* Modal Form Inputs */
    .form-control-clean,
    .form-select-clean {
        background: #fafaf9;
        border: 1px solid #d6d3d1;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 0.9rem;
        color: #1c1917;
        width: 100%;
        transition: all 0.2s ease;
    }

    .form-control-clean:focus,
    .form-select-clean:focus {
        background: #ffffff;
        border-color: #0D9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.14);
        outline: none;
    }

    .form-label-clean {
        font-size: 0.8rem;
        font-weight: 700;
        color: #44403c;
        margin-bottom: 6px;
        display: block;
    }

    .btn-clean-submit {
        background: linear-gradient(135deg, #0F3E36 0%, #0D9488 100%);
        color: #ffffff;
        padding: 12px 32px;
        border-radius: 10px;
        border: none;
        font-weight: 700;
        font-size: 0.92rem;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-clean-submit:hover {
        background: linear-gradient(135deg, #0A2E28 0%, #0F3E36 100%);
    }

    /* 5. PARTNERS MARQUEE */
    .partners-section {
        padding: 35px 0;
        background: #ffffff;
        border-top: 1px solid #f0eee9;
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
        gap: 50px;
        width: max-content;
        animation: scrollMarquee 35s linear infinite;
    }

    .partner-item {
        height: 38px;
        opacity: 0.65;
        transition: opacity 0.2s ease;
        display: flex;
        align-items: center;
    }

    .partner-item:hover {
        opacity: 1;
    }

    .partner-item img {
        height: 100%;
        width: auto;
        object-fit: contain;
    }

    @keyframes scrollMarquee {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(calc(-50% - 25px));
        }
    }

    /* 6. SPONSOR BOX */
    .cta-sponsor-section {
        background: #fbfbf9;
        border-top: 1px solid #f0eee9;
    }

    .cta-sponsor-box {
        background: linear-gradient(135deg, #0A2E28 0%, #0F3E36 50%, #115E59 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    /* 7. GALLERY SECTION */
    .gallery-slider-container {
        overflow: hidden;
        width: 100%;
        position: relative;
    }

    .gallery-slider-track {
        display: flex;
        transition: transform 0.5s ease;
        gap: 20px;
    }

    .gallery-slider-item {
        flex: 0 0 calc(33.333% - 14px);
        min-width: 270px;
        box-sizing: border-box;
    }

    @media (max-width: 991px) {
        .gallery-slider-item {
            flex: 0 0 calc(50% - 10px);
        }
    }

    @media (max-width: 576px) {
        .gallery-slider-item {
            flex: 0 0 100%;
        }
    }

    .gallery-card {
        background: #ffffff;
        border: 1px solid #e7e5e4;
        border-radius: 14px;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .gallery-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }

    .gallery-img-box {
        height: 220px;
        width: 100%;
        overflow: hidden;
        background: #f5f5f4;
    }

    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .gallery-card:hover .gallery-img {
        transform: scale(1.05);
    }

    .gallery-title-text {
        font-size: 1rem;
        font-weight: 700;
        color: #1c1917;
    }

    .gallery-desc-text {
        font-size: 0.8rem;
        line-height: 1.4;
    }

    .gallery-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #d6d3d1;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1c1917;
        font-size: 1.1rem;
        cursor: pointer;
        z-index: 10;
        transition: background 0.2s ease;
    }

    .gallery-nav-btn:hover {
        background: #f5f5f4;
    }

    .gallery-nav-btn.prev {
        left: 10px;
    }

    .gallery-nav-btn.next {
        right: 10px;
    }

    /* 8. FLOATING SOCIALS */
    .social-floats-wrapper {
        position: fixed;
        bottom: 60px;
        right: 24px;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: flex-end;
    }

    .social-float {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        text-decoration: none !important;
        font-size: 22px;
        position: relative;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        transition: transform 0.2s ease;
    }

    .social-float:hover {
        transform: scale(1.08);
        color: #ffffff;
    }

    .social-float.wa {
        background: #25d366;
    }

    .social-float.ig {
        background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
    }

    .social-float.tt {
        background: #1c1917;
    }

    .social-tooltip {
        position: absolute;
        right: 60px;
        background: #1c1917;
        color: #ffffff;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease;
        pointer-events: none;
    }

    .social-float:hover .social-tooltip {
        opacity: 1;
        visibility: visible;
    }

    /* 9. BOTTOM NEWS TICKER */
    .bottom-news-ticker {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 38px;
        background: #ffffff;
        border-top: 1px solid #e7e5e4;
        display: flex;
        align-items: center;
        z-index: 999;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.03);
    }

    .ticker-badge {
        background: #0F3E36;
        color: #ffffff;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 16px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.5px;
        flex-shrink: 0;
        gap: 6px;
    }

    .ticker-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #22c55e;
    }

    .ticker-marquee-wrap {
        flex-grow: 1;
        overflow: hidden;
        white-space: nowrap;
    }

    .ticker-marquee-content {
        display: inline-block;
        padding-left: 100%;
        animation: marquee 30s linear infinite;
        font-size: 12.5px;
        font-weight: 500;
        color: #57534e;
    }

    .ticker-clock {
        padding: 0 16px;
        font-size: 12px;
        font-weight: 700;
        color: #78716c;
        border-left: 1px solid #e7e5e4;
        flex-shrink: 0;
    }

    @keyframes marquee {
        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(-100%, 0);
        }
    }

    /* 10. FLOATING MEJA BAR */
    .floating-meja-bar {
        position: fixed;
        bottom: 50px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 9999;
        background: rgba(28, 25, 23, 0.95);
        backdrop-filter: blur(8px);
        padding: 8px 20px;
        border-radius: 50px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
    }

    .meja-active-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .culinary-hero-section {
            padding: 35px 0 45px;
        }

        .btn-hero-primary,
        .btn-hero-secondary {
            width: 100%;
        }

        .hero-cta-group {
            flex-direction: column;
            width: 100%;
        }

        .hero-headline {
            font-size: 1.85rem;
        }

        .hero-lead-text {
            font-size: 0.95rem;
        }

        .social-floats-wrapper {
            bottom: 46px;
            right: 14px;
            gap: 8px;
        }

        .social-float {
            width: 42px;
            height: 42px;
            font-size: 19px;
            border-radius: 12px;
        }
    }

    /* 2.5 MODERN SPV & COMMITMENT SHOWCASE */
    .digital-mission-section {
        background: linear-gradient(180deg, #F0FDF4 0%, #FAF9F6 100%);
        border-top: 1px solid #E6ECE9;
        border-bottom: 1px solid #E6ECE9;
        position: relative;
        overflow: hidden;
    }

    .modern-capsule-badge {
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        box-shadow: 0 2px 8px rgba(13, 148, 136, 0.06);
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: #0D9488;
    }

    .modern-mission-title {
        font-family: 'Plus Jakarta Sans', var(--bs-font-sans-serif);
        font-weight: 800;
        font-size: clamp(2rem, 3.5vw, 2.75rem);
        color: #0f172a;
        letter-spacing: -0.03em;
        line-height: 1.2;
    }

    .gradient-text-modern {
        background: linear-gradient(135deg, #0F3E36 0%, #0D9488 50%, #059669 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Clean Photo Container */
    .modern-photo-container {
        position: relative;
        display: inline-block;
        margin: 0 auto;
    }

    .modern-photo-container::before {
        content: '';
        position: absolute;
        inset: -6px;
        background: rgba(13, 148, 136, 0.12);
        border-radius: 32px;
        filter: blur(12px);
        opacity: 0.6;
        z-index: 0;
        transition: opacity 0.3s ease;
    }

    .modern-photo-container:hover::before {
        opacity: 0.85;
    }

    .modern-photo-frame {
        position: relative;
        z-index: 1;
        width: 340px;
        height: 400px;
        border-radius: 24px;
        overflow: hidden;
        border: 4px solid #ffffff;
        box-shadow: 0 16px 36px -10px rgba(15, 62, 54, 0.15);
        background: #f8fafc;
    }

    .modern-photo-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
        transition: transform 0.4s ease;
    }

    .modern-photo-frame:hover .modern-photo-img {
        transform: scale(1.04);
    }

    .modern-photo-pill {
        position: absolute;
        bottom: 16px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(15, 62, 54, 0.85);
        backdrop-filter: blur(10px);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 6px 16px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.18);
    }

    .modern-photo-pill .pulse-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.4);
    }

    /* Statement & Quote */
    .modern-statement-wrap {
        max-width: 760px;
        margin: 0 auto;
    }

    .modern-spv-name {
        font-family: 'Plus Jakarta Sans', var(--bs-font-sans-serif);
        font-weight: 800;
        font-size: 1.45rem;
        color: #0f172a;
    }

    .modern-editorial-quote {
        position: relative;
        background: #ffffff;
        border: 1px solid #E6ECE9;
        border-radius: 20px;
        padding: 28px 34px;
        box-shadow: 0 6px 24px rgba(15, 62, 54, 0.04);
    }

    .editorial-quote-mark {
        font-size: 54px;
        line-height: 0.5;
        font-family: Georgia, serif;
        color: #0D9488;
        opacity: 0.35;
        margin-bottom: 12px;
    }

    .editorial-quote-text {
        font-family: 'Plus Jakarta Sans', var(--bs-font-sans-serif);
        font-size: 1.08rem;
        line-height: 1.7;
        font-weight: 500;
        color: #1c1917;
        margin-bottom: 0;
    }

    /* Feature Cards */
    .modern-bento-card {
        background: #ffffff;
        border: 1px solid #E6ECE9;
        border-radius: 18px;
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 14px rgba(15, 62, 54, 0.03);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
    }

    .modern-bento-card:hover {
        transform: translateY(-4px);
        border-color: #0D9488;
        box-shadow: 0 12px 28px rgba(13, 148, 136, 0.12);
    }

    .bento-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 14px;
        transition: transform 0.25s ease;
    }

    .modern-bento-card:hover .bento-icon-box {
        transform: scale(1.08);
    }

    .bento-teal    { background: #F0FDFA; color: #0D9488; }
    .bento-green   { background: #ECFDF5; color: #059669; }
    .bento-amber   { background: #FFFBEB; color: #D97706; }

    .bento-title {
        font-family: 'Plus Jakarta Sans', var(--bs-font-sans-serif);
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
    }

    .bento-arrow {
        font-size: 0.85rem;
        color: #94a3b8;
        transition: all 0.2s ease;
    }

    .modern-bento-card:hover .bento-arrow {
        color: #0D9488;
        transform: translate(2px, -2px);
    }

    .bento-desc {
        font-size: 0.82rem;
        line-height: 1.5;
        color: #64748b;
    }

    .badge-bento-subtle {
        background: #F0FDFA;
        color: #0D9488;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
    }

    @media (max-width: 767.98px) {
        .digital-mission-section {
            padding-top: 2.2rem !important;
            padding-bottom: 2.2rem !important;
        }

        .modern-capsule-badge {
            font-size: 0.72rem;
            padding: 5px 14px;
        }

        .modern-mission-title {
            font-size: 1.6rem;
            margin-bottom: 1.25rem !important;
        }

        .modern-photo-container {
            margin-bottom: 1.25rem !important;
        }

        .modern-photo-container::before {
            inset: -4px;
            filter: blur(12px);
            opacity: 0.45;
        }

        .modern-photo-frame {
            width: min(80vw, 270px);
            height: min(96vw, 325px);
            border-radius: 22px;
            border-width: 4px;
        }

        .modern-photo-pill {
            bottom: 12px;
            font-size: 0.72rem;
            padding: 4px 12px;
            gap: 6px;
            max-width: 90%;
        }

        .modern-photo-pill .pulse-indicator {
            width: 6px;
            height: 6px;
            flex-shrink: 0;
        }

        .modern-spv-name {
            font-size: 1.15rem;
            line-height: 1.35;
        }

        .modern-editorial-quote {
            padding: 16px 18px;
            border-radius: 16px;
            margin-bottom: 1.75rem !important;
        }

        .editorial-quote-mark {
            font-size: 38px;
            line-height: 0.3;
            margin-bottom: 8px;
        }

        .editorial-quote-text {
            font-size: 0.92rem;
            line-height: 1.6;
        }

        /* Bento cards: horizontal sleek list on mobile */
        .modern-bento-card {
            flex-direction: row;
            align-items: center;
            padding: 12px 14px;
            gap: 12px;
            border-radius: 14px;
        }

        .bento-icon-box {
            width: 40px;
            height: 40px;
            font-size: 18px;
            margin-bottom: 0;
            border-radius: 10px;
        }

        .bento-title {
            font-size: 0.88rem;
            margin-bottom: 2px !important;
        }

        .bento-desc {
            font-size: 0.76rem;
            line-height: 1.35;
        }

        .bento-arrow {
            font-size: 0.85rem;
        }
    }
</style>

{{-- --- JAVASCRIPT --- --}}
<script>
    function toggleSound() {
        const video = document.getElementById("promoVideo");
        const icon = document.getElementById("soundIcon");
        const text = document.getElementById("soundText");

        if (!video) return;

        if (video.muted) {
            video.muted = false;
            if (icon) icon.classList.replace('bi-volume-mute-fill', 'bi-volume-up-fill');
            if (text) text.innerText = "Mute";
        } else {
            video.muted = true;
            if (icon) icon.classList.replace('bi-volume-up-fill', 'bi-volume-mute-fill');
            if (text) text.innerText = "Suara";
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById("promoVideo");
        if (video) {
            video.play().catch(() => console.log("Autoplay waiting for interaction"));
        }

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

    function addMenuRow() {
        const container = document.getElementById('menuContainer');
        if (!container) return;
        const newRow = document.createElement('div');
        newRow.className = 'row g-2 mb-2 menu-item-row';
        newRow.innerHTML = `
            <div class="col-md-7">
                <input type="text" name="menu_names[]" class="form-control-clean" placeholder="Nama Menu Lainnya" required>
            </div>
            <div class="col-md-4">
                <input type="file" name="menu_photos[]" class="form-control-clean" accept="image/*">
            </div>
            <div class="col-md-1 d-flex align-items-center">
                <button type="button" class="btn btn-sm btn-outline-danger w-100 h-100 rounded-2" onclick="this.closest('.menu-item-row').remove()" title="Hapus baris">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(newRow);
    }

    function filterCategories() {
        const input = document.getElementById('categoryFilterInput');
        if (!input) return;
        const filter = input.value.toLowerCase();
        const select = document.getElementById('jenis_usaha_select');
        const options = select.getElementsByTagName('option');

        for (let i = 0; i < options.length; i++) {
            if (i === 0) continue;
            const txtValue = options[i].textContent || options[i].innerText;
            if (txtValue.toLowerCase().indexOf(filter) > -1) {
                options[i].style.display = "";
            } else {
                options[i].style.display = "none";
            }
        }
    }

    function filterLokasi() {
        const input = document.getElementById('lokasiFilterInput');
        if (!input) return;
        const filter = input.value.toLowerCase();
        const select = document.getElementById('lokasi_diinginkan_select');
        const options = select.getElementsByTagName('option');

        for (let i = 0; i < options.length; i++) {
            if (i === 0) continue;
            const txtValue = options[i].textContent || options[i].innerText;
            if (txtValue.toLowerCase().indexOf(filter) > -1) {
                options[i].style.display = "";
            } else {
                options[i].style.display = "none";
            }
        }
    }

    // Gallery Slider
    let currentIndex = 0;

    function getItemsPerView() {
        if (window.innerWidth <= 576) return 1;
        if (window.innerWidth <= 991) return 2;
        return 3;
    }

    function updateSlider() {
        const track = document.getElementById('galleryTrack');
        const item = document.querySelector('.gallery-slider-item');
        if (!item || !track) return;

        const itemWidth = item.offsetWidth;
        const gap = 20;
        const itemsPerView = getItemsPerView();
        const maxIndex = Math.max(0, track.children.length - itemsPerView);

        if (currentIndex > maxIndex) currentIndex = 0;
        if (currentIndex < 0) currentIndex = maxIndex;

        const offset = -currentIndex * (itemWidth + gap);
        track.style.transform = `translateX(${offset}px)`;
    }

    function slideNext() {
        currentIndex++;
        updateSlider();
    }

    function slidePrev() {
        currentIndex--;
        updateSlider();
    }

    let autoSlideInterval = setInterval(slideNext, 4500);

    document.addEventListener('DOMContentLoaded', () => {
        updateSlider();
        document.querySelectorAll('.gallery-nav-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                clearInterval(autoSlideInterval);
                autoSlideInterval = setInterval(slideNext, 4500);
            });
        });
    });

    window.addEventListener('resize', updateSlider);

    @if ($errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            var proposalModalElement = document.getElementById('modalFormulirProposal');
            if (proposalModalElement) {
                var proposalModal = new bootstrap.Modal(proposalModalElement);
                proposalModal.show();
            }
        });
    @endif
</script>
