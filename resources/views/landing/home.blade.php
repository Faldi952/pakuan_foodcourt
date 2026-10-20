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
                            <span>#PakuanFoodCourt #PusatKulinerModern</span>
                        </div>

                        <h1 class="hero-title reveal" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(2.4rem, 6vw, 3.8rem);">
                            Pakuan <span class="font-accent-display inline-block ml-2" style="font-family: 'Playball', cursive; font-size: clamp(3rem, 7.5vw, 4.6rem); font-weight: normal; color: var(--primary);">Food Court</span>
                        </h1>

                        <p class="hero-subtitle reveal">
                            Pusat jajanan dan kuliner favorit dengan sajian rasa lezat, suasana <span class="font-accent-display text-secondary inline-block mx-1" style="font-family: 'Playball', cursive; font-size: 1.8rem; font-weight: normal;">nyaman</span> & pilihan tenant terlengkap untuk Anda dan keluarga.
                        </p>

                        <div class="hero-actions justify-content-center justify-content-lg-start reveal">
                            <a href="{{ route('daftar.tenant') }}" class="btn-hero-3d">
                                <span>Jelajahi Tenant & Menu</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                            <button type="button" class="btn-outline-3d" data-bs-toggle="modal" data-bs-target="#modalFormulirProposal">
                                <i class="bi bi-pencil-square me-2"></i> Ajukan Proposal
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Hero Video Visual --}}
                <div class="col-lg-6 order-lg-2 order-1">
                    <div class="hero-media-wrapper reveal-3d">
                        <div class="media-card-3d tilt-card shadow-2xl">
                            <div class="media-glow"></div>

                            <div class="video-container shadow-lg">
                                <video id="promoVideo" autoplay loop muted playsinline class="w-100 h-100 object-cover" poster="{{ asset('images/FC 1.jpg') }}">
                                    <source src="{{ asset('images/fcourt.mp4') }}" type="video/mp4">
                                    Browser Anda tidak mendukung HTML5 video.
                                </video>

                                {{-- Video Mute/Unmute Control Button --}}
                                <div class="media-control-3d">
                                    <button class="sound-toggle-3d" onclick="toggleSound()" id="btnSound" title="Aktifkan / Mute Suara Video">
                                        <i class="bi bi-volume-mute-fill" id="soundIcon"></i>
                                        <span id="soundText">Suara</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Floating 3D Badges --}}
                            <div class="floating-3d float-1" title="Pakuan Food Court Video">
                                <i class="bi bi-play-btn-fill text-danger"></i>
                            </div>
                            <div class="floating-3d float-2" title="Kuliner Pilihan">
                                <i class="bi bi-award-fill text-warning"></i>
                            </div>
                            <div class="floating-3d float-3" title="Suasana Nyaman">
                                <i class="bi bi-shop text-success"></i>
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

    {{-- 2. SECTION TENANT & MENU POPULER --}}
    @if(isset($featuredTenants) && $featuredTenants->count() > 0)
    <section class="featured-tenants-section py-5" style="background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%); position: relative; z-index: 2;">
        <div class="container py-3">
            <div class="text-center mb-5 reveal">
                <span class="badge" style="background: rgba(81, 22, 208, 0.08); border: 1px solid rgba(81, 22, 208, 0.15); padding: 6px 18px; border-radius: 50px; color: var(--primary); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 12px;">
                    <i class="bi bi-shop me-1"></i> KULINER PILIHAN
                </span>
                <h2 class="section-title-3d" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(2rem, 4vw, 2.8rem); color: #0f172a;">
                    Tenant & Menu Favorit
                </h2>
                <div class="title-line-3d mx-auto mb-3" style="width: 80px; height: 4px; background: linear-gradient(90deg, #5116d0, #006d37); border-radius: 10px;"></div>
                <p class="text-secondary max-w-600 mx-auto" style="font-size: 0.95rem;">
                    Nikmati sajian kuliner lezat dari tenant terbaik di Pakuan Food Court. Klik untuk melihat daftar menu lengkap.
                </p>
            </div>

            <div class="row g-4">
                @foreach($featuredTenants as $tenant)
                    @php
                        $firstCategory = $tenant->menus->first()->kategori ?? 'Kuliner';
                        $rawPhone = $tenant->no_whatsapp ?? '';
                        $phone = $rawPhone;
                        if (substr($rawPhone, 0, 1) == '0') {
                            $phone = '62' . substr($rawPhone, 1);
                        }
                        $isOpen = $tenant->is_open ?? false;
                        $isWaActive = $tenant->is_wa_active ?? true;
                    @endphp

                    <div class="col-xl-4 col-md-6 reveal-3d">
                        <div class="tenant-home-card h-100 shadow-sm" style="background: #ffffff; border: 1px solid rgba(81, 22, 208, 0.12); border-radius: 20px; overflow: hidden; display: flex; flex-direction: column; transition: all 0.35s ease;">
                            
                            {{-- Foto Tenant --}}
                            <div style="position: relative; height: 210px; width: 100%; overflow: hidden; background: #e2e8f0;">
                                @if($tenant->foto_tenant_path)
                                    <img src="{{ asset('storage/' . $tenant->foto_tenant_path) }}" alt="{{ $tenant->nama_tenant }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none'); this.nextElementSibling.classList.add('d-flex');">
                                    <div class="w-100 h-100 d-none flex-column align-items-center justify-content-center text-muted" style="background: #f1f5f9;">
                                        <i class="bi bi-shop fs-1 text-secondary opacity-50 mb-1"></i>
                                        <span style="font-size: 0.8rem;">{{ $tenant->nama_tenant }}</span>
                                    </div>
                                @else
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted" style="background: #f1f5f9;">
                                        <i class="bi bi-shop fs-1 text-secondary opacity-50 mb-1"></i>
                                        <span style="font-size: 0.8rem;">Foto Belum Tersedia</span>
                                    </div>
                                @endif

                                {{-- Status Buka / Tutup --}}
                                <span class="badge position-absolute top-3 end-3 px-3 py-2 rounded-pill shadow-sm" style="top: 14px; right: 14px; font-size: 0.75rem; font-weight: 700; background: {{ $isOpen ? 'rgba(0, 109, 55, 0.92)' : 'rgba(239, 68, 68, 0.92)' }}; color: #ffffff; backdrop-filter: blur(8px);">
                                    <i class="bi {{ $isOpen ? 'bi-check-circle-fill' : 'bi-lock-fill' }} me-1"></i>
                                    {{ $isOpen ? 'BUKA' : 'TUTUP' }}
                                </span>

                                {{-- Kode Tenant Badge --}}
                                <span class="badge position-absolute top-3 start-3 px-2.5 py-1.5 rounded-3 shadow-sm" style="top: 14px; left: 14px; font-size: 0.72rem; font-weight: 800; background: rgba(15, 23, 42, 0.85); color: #ffffff; backdrop-filter: blur(8px); letter-spacing: 0.5px;">
                                    {{ $tenant->kode_tenant }}
                                </span>
                            </div>

                            {{-- Tenant Body --}}
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-bottom: 0;">
                                        {{ $tenant->nama_tenant }}
                                    </h3>
                                    <span class="badge rounded-pill text-muted" style="background: #f1f5f9; font-size: 0.75rem; padding: 5px 12px;">
                                        {{ $firstCategory }}
                                    </span>
                                </div>

                                <p class="text-secondary small mb-3">
                                    <i class="bi bi-person-fill me-1 text-primary"></i> Pemilik: <span class="fw-semibold text-dark">{{ $tenant->nama_pemilik }}</span>
                                </p>

                                {{-- Preview Menu Terbaru --}}
                                @if($tenant->menus->count() > 0)
                                    <div class="mb-3 pt-2 border-top">
                                        <p class="small text-muted fw-bold mb-2" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                            <i class="bi bi-card-list me-1 text-success"></i> Menu Unggulan:
                                        </p>
                                        <div class="d-flex flex-column gap-2">
                                            @foreach($tenant->menus->take(2) as $m)
                                                <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                                    <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                                                        @if($m->foto_menu_path)
                                                            <img src="{{ asset('storage/' . $m->foto_menu_path) }}" alt="{{ $m->nama_menu }}" style="width: 36px; height: 36px; border-radius: 8px; object-fit: cover; flex-shrink: 0;">
                                                        @else
                                                            <div style="width: 36px; height: 36px; border-radius: 8px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                                                <i class="bi bi-cup-hot text-secondary" style="font-size: 0.9rem;"></i>
                                                            </div>
                                                        @endif
                                                        <span class="text-truncate fw-semibold" style="font-size: 0.85rem; color: #1e293b;">{{ $m->nama_menu }}</span>
                                                    </div>
                                                    <span class="fw-bold text-nowrap ms-2" style="font-size: 0.85rem; color: var(--primary);">
                                                        Rp {{ number_format($m->harga_menu, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Action Button --}}
                                <div class="mt-auto pt-3 d-flex gap-2">
                                    <a href="{{ route('tenant.show', $tenant->id) }}" class="btn btn-sm w-100 fw-bold py-2 rounded-3" style="background: linear-gradient(135deg, #5116d0, #4e0ccc); color: #ffffff; font-size: 0.85rem;">
                                        Lihat Menu Lengkap <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                    @if($rawPhone && $isWaActive)
                                        <a href="https://wa.me/{{ $phone }}?text=Halo%20{{ urlencode($tenant->nama_tenant) }},%20saya%20ingin%20tanya%20menu" target="_blank" class="btn btn-sm btn-outline-success px-3 rounded-3 d-flex align-items-center justify-content-center" title="Hubungi Penjual via WhatsApp">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('daftar.tenant') }}" class="btn-hero-3d px-5 py-3 shadow-md" style="font-size: 1rem;">
                    <span>Lihat Semua Tenant & Menu</span>
                    <i class="bi bi-grid-fill ms-2"></i>
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- 3. PENGAJUAN PROPOSAL SHOWCASE BANNER & MODAL FORM --}}
    <section id="form-proposal" class="proposal-section py-5">
        <div class="container py-4">
            <div class="text-center mb-4 reveal">
                <span class="section-badge"><i class="bi bi-file-earmark-text-fill me-1"></i> REGISTRASI KEMITRAAN TENANT</span>
                <h2 class="section-title-3d">Kemitraan Pakuan Food Court</h2>
                <div class="title-line-3d mx-auto mb-3"></div>
                <p class="text-secondary max-w-600 mx-auto">Ingin membuka usaha kuliner atau bisnis retail di Pakuan Food Court? Ajukan proposal usaha Anda secara mudah, cepat & praktis.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7 reveal-3d">

                    {{-- Alert Messages --}}
                    @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm p-4 rounded-4 mb-4" style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid #10b981 !important;">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-check-circle-fill fs-3" style="color: #10b981;"></i>
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: #059669;">Pengajuan Proposal Berhasil!</h5>
                                    <p class="mb-0 text-secondary small">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm p-4 rounded-4 mb-4" style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444 !important;">
                            <div class="d-flex align-items-start gap-3">
                                <i class="bi bi-exclamation-triangle-fill fs-4 text-danger mt-1"></i>
                                <div>
                                    <h5 class="fw-bold mb-1 text-danger">Terdapat Kesalahan Pengisian:</h5>
                                    <ul class="mb-0 text-secondary small ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Beautiful Call-to-Action Card --}}
                    <div class="proposal-banner-card text-center p-5 rounded-4 shadow-lg border">
                        <div class="proposal-banner-icon mx-auto mb-3">
                            <i class="bi bi-journal-plus"></i>
                        </div>
                        <h3 class="fw-extrabold text-primary-dark mb-2">Ingin Menjadi Tenant Kami?</h3>
                        <p class="text-secondary mb-4 mx-auto" style="max-width: 480px; font-size: 0.95rem;">
                            Klik tombol di bawah ini untuk mengisi formulir pendaftaran proposal online dan kirimkan konsep usaha Anda kepada tim kami.
                        </p>

                        <button type="button" class="btn-buat-proposal-trigger" data-bs-toggle="modal" data-bs-target="#modalFormulirProposal">
                            <i class="bi bi-pencil-square fs-5 me-2"></i> Buat Proposal / Isi Formulir
                        </button>

                        <div class="d-flex justify-content-center flex-wrap gap-4 mt-4 pt-2 text-muted small">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-lightning-charge-fill text-warning"></i>
                                <span>Proses Pengajuan 24 Jam</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-shield-check text-success"></i>
                                <span>Verifikasi Admin Online</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-shop text-primary"></i>
                                <span>Pilihan Kios Sesuai DB</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- MODAL FORMULIR PENGAJUAN PROPOSAL --}}
    <div class="modal fade" id="modalFormulirProposal" tabindex="-1" aria-labelledby="modalFormulirProposalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 shadow-2xl overflow-hidden">

                {{-- Modal Header --}}
                <div class="modal-header px-4 py-3 border-bottom position-relative" style="background: linear-gradient(135deg, #5116d0 0%, #4e0ccc 100%);">
                    <div class="d-flex align-items-center gap-3 text-white">
                        <div class="modal-header-icon bg-white bg-opacity-20 rounded-circle p-2 d-flex align-items-center justify-center">
                            <i class="bi bi-file-earmark-text-fill fs-4 text-white"></i>
                        </div>
                        <div>
                            <h4 class="modal-title fw-bold text-white fs-5 mb-0" id="modalFormulirProposalLabel">Formulir Pengajuan Proposal</h4>
                            <p class="text-white-50 mb-0 small">Isi data permohonan kemitraan Anda di bawah ini secara akurat.</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Modal Body --}}
                <div class="modal-body p-4 bg-white">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm p-3 rounded-4 mb-4" style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid #ef4444 !important;">
                            <div class="d-flex align-items-start gap-2 text-danger">
                                <i class="bi bi-exclamation-triangle-fill fs-5 mt-1" style="color: #ef4444;"></i>
                                <div>
                                    <h6 class="fw-bold mb-1" style="color: #ef4444;">Terdapat Kesalahan Pengisian:</h6>
                                    <ul class="mb-0 ps-3" style="font-size: 0.85rem; color: #b91c1c;">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('landing.store-proposal') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Section 1: Data Pengaju --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <span class="badge rounded-circle p-2" style="background: rgba(81, 22, 208, 0.1); color: #5116d0;">
                                    <i class="bi bi-person-badge-fill"></i>
                                </span>
                                <h5 class="fw-bold mb-0 text-primary-dark fs-6">1. DATA DIRI PENGAJU</h5>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama_pengaju" class="form-label-modern">Nama Lengkap Pengaju <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_pengaju" id="nama_pengaju" class="form-control-modern"
                                        placeholder="Contoh: Budi Santoso" value="{{ old('nama_pengaju') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="email_pengaju" class="form-label-modern">Alamat Email Aktif <span class="text-danger">*</span></label>
                                    <input type="email" name="email_pengaju" id="email_pengaju" class="form-control-modern"
                                        placeholder="nama@email.com" value="{{ old('email_pengaju') }}" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="no_telepon" class="form-label-modern">Nomor WhatsApp / HP <span class="text-danger">*</span></label>
                                    <input type="tel" name="no_telepon" id="no_telepon" class="form-control-modern"
                                        placeholder="081234567890" value="{{ old('no_telepon') }}" required>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Detail Usaha & Lokasi --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <span class="badge rounded-circle p-2" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                    <i class="bi bi-shop"></i>
                                </span>
                                <h5 class="fw-bold mb-0 text-primary-dark fs-6">2. KATEGORI PROPOSAL & LOKASI DIINGINKAN</h5>
                            </div>

                            <div class="row g-3">
                                {{-- Kategori Proposal Dropdown --}}
                                <div class="col-md-6 position-relative">
                                    <label for="jenis_usaha_select" class="form-label-modern">Kategori Proposal <span class="text-danger">*</span></label>
                                    <div class="search-select-box">
                                        <input type="text" id="categoryFilterInput" class="form-control-modern mb-1 text-sm"
                                            placeholder="🔍 Filter kategori proposal..." autocomplete="off" onkeyup="filterCategories()">
                                        <select name="jenis_usaha" id="jenis_usaha_select" class="form-select-modern" required>
                                            <option value="" disabled {{ old('jenis_usaha') ? '' : 'selected' }}>-- Pilih Kategori Proposal --</option>
                                            <option value="Minuman" {{ old('jenis_usaha') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                                            <option value="Makanan Ringan" {{ old('jenis_usaha') == 'Makanan Ringan' ? 'selected' : '' }}>Makanan Ringan</option>
                                            <option value="Makanan Berat" {{ old('jenis_usaha') == 'Makanan Berat' ? 'selected' : '' }}>Makanan Berat</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Lokasi Diinginkan Dropdown (Filtered by Jenis Tenant in DB) --}}
                                <div class="col-md-6 position-relative">
                                    <label for="lokasi_diinginkan_select" class="form-label-modern">Lokasi Diinginkan / Jenis Tenant <span class="text-danger">*</span></label>
                                    <div class="search-select-box">
                                        <input type="text" id="lokasiFilterInput" class="form-control-modern mb-1 text-sm"
                                            placeholder="🔍 Filter lokasi / jenis tenant..." autocomplete="off" onkeyup="filterLokasi()">
                                        <select name="lokasi_diinginkan" id="lokasi_diinginkan_select" class="form-select-modern" required>
                                            <option value="" disabled {{ old('lokasi_diinginkan') ? '' : 'selected' }}>-- Pilih Lokasi / Jenis Tenant --</option>
                                            @if(isset($jenisTenants) && count($jenisTenants) > 0)
                                                @foreach($jenisTenants as $jt)
                                                    <option value="{{ $jt->jenis_tenant }}" {{ old('lokasi_diinginkan') == $jt->jenis_tenant ? 'selected' : '' }}>
                                                        {{ $jt->jenis_tenant }} @if(!empty($jt->harga_sewa))(Rp {{ number_format($jt->harga_sewa, 0, ',', '.') }}/bln)@endif
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                {{-- Judul Proposal & Estimasi Modal --}}
                                <div class="col-md-6">
                                    <label for="judul_proposal" class="form-label-modern">Judul Proposal / Brand Usaha <span class="text-danger">*</span></label>
                                    <input type="text" name="judul_proposal" id="judul_proposal" class="form-control-modern"
                                        placeholder="Contoh: Kemitraan Kopi Nusantara" value="{{ old('judul_proposal') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="modal_usaha" class="form-label-modern">Estimasi Modal Usaha (Rp) <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="number" name="modal_usaha" id="modal_usaha" class="form-control-modern"
                                        placeholder="Misal: 15000000" value="{{ old('modal_usaha') }}" min="0">
                                </div>

                                <div class="col-md-12">
                                    <label for="deskripsi_usaha" class="form-label-modern">Deskripsi Singkat Usaha <span class="text-danger">*</span></label>
                                    <textarea name="deskripsi_usaha" id="deskripsi_usaha" rows="3" class="form-control-modern"
                                        placeholder="Jelaskan konsep usaha, keunggulan menu, dan target pasar Anda secara ringkas..." required>{{ old('deskripsi_usaha') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3: Menu & Lampiran --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                                <span class="badge rounded-circle p-2" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                                    <i class="bi bi-file-earmark-arrow-up-fill"></i>
                                </span>
                                <h5 class="fw-bold mb-0 text-primary-dark fs-6">3. DAFTAR MENU & DOKUMEN PROPOSAL</h5>
                            </div>

                            {{-- Dynamic Menu Inputs --}}
                            <div class="mb-3">
                                <label class="form-label-modern">Daftar Menu Unggulan <span class="text-danger">*</span></label>
                                <div id="menuContainer">
                                    <div class="row g-2 mb-2 menu-item-row">
                                        <div class="col-md-7">
                                            <input type="text" name="menu_names[]" class="form-control-modern" placeholder="Nama Menu (misal: Nasi Goreng Spesial)" required>
                                        </div>
                                        <div class="col-md-5">
                                            <input type="file" name="menu_photos[]" class="form-control-modern" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 mt-1" onclick="addMenuRow()">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Menu Lainnya
                                </button>
                            </div>

                            {{-- Proposal File Upload --}}
                            <div class="mb-3">
                                <label for="file_proposal" class="form-label-modern">Upload File Dokumen Proposal (PDF/DOC) <span class="text-muted fw-normal">(Opsional, Maks 10MB)</span></label>
                                <input type="file" name="file_proposal" id="file_proposal" class="form-control-modern" accept=".pdf,.doc,.docx">
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="text-center pt-3 border-top">
                            <button type="submit" class="btn-proposal-submit">
                                <span>Kirim Proposal Kemitraan</span>
                                <i class="bi bi-send-fill"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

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

    {{-- 5. GALERI PAKUAN FOOD COURT (ROTATING SLIDER) --}}
    @if(isset($galleries) && $galleries->count() > 0)
    <section class="gallery-section py-5" style="background: #f8fafc; position: relative; overflow: hidden;">
        <style>
            .gallery-slider-container {
                position: relative;
                overflow: hidden;
                width: 100%;
            }
            .gallery-slider-track {
                display: flex;
                transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
                gap: 24px;
            }
            .gallery-slider-item {
                flex: 0 0 calc(33.333% - 16px);
                min-width: 280px;
                box-sizing: border-box;
                padding: 10px 5px;
            }
            @media (max-width: 991px) {
                .gallery-slider-item {
                    flex: 0 0 calc(50% - 12px);
                }
            }
            @media (max-width: 576px) {
                .gallery-slider-item {
                    flex: 0 0 100%;
                }
            }
        </style>

        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="badge" style="background: rgba(81, 22, 208, 0.08); border: 1px solid rgba(81, 22, 208, 0.15); padding: 6px 16px; border-radius: 50px; color: #5116d0; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; display: inline-block;">Galeri Foto</span>
                <h2 class="mb-2" style="font-family: 'Playball', 'Dancing Script', cursive; font-size: 3.8rem; color: #000000; font-weight: normal; line-height: 1.2;">Galeri Pakuan Food Court</h2>
                <p class="text-muted" style="max-width: 600px; margin: 0 auto; font-size: 0.95rem; color: #475569 !important;">Dokumentasi kegiatan, kuliner lezat, fasilitas premium, dan keseruan pengunjung di area food court kami.</p>
            </div>

            <div class="gallery-slider-container reveal">
                <div class="gallery-slider-track" id="galleryTrack">
                    @foreach($galleries as $gallery)
                    <div class="gallery-slider-item">
                        <div class="gallery-card shadow-lg" style="background: #ffffff; border: 1px solid rgba(0,0,0,0.06); border-radius: 16px; padding: 12px 12px 24px; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 10px 25px rgba(0,0,0,0.05); height: 100%;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 20px 35px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.05)';" data-bs-toggle="modal" data-bs-target="#galleryViewModal{{ $gallery->id }}">

                            <div style="width: 100%; height: 240px; overflow: hidden; border-radius: 10px; background: #eaeaea; position: relative;">
                                <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;" onmouseover="this.style.transform='scale(1.08)';" onmouseout="this.style.transform='scale(1)';">
                            </div>

                            @if($gallery->title || $gallery->description)
                            <div style="margin-top: 15px; text-align: center; padding: 0 8px;">
                                @if($gallery->title)
                                    <h4 style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 6px; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $gallery->title }}</h4>
                                @endif
                                @if($gallery->description)
                                    <p style="font-size: 0.82rem; color: #64748b; margin-bottom: 0; line-height: 1.4; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">{{ $gallery->description }}</p>
                                @endif
                            </div>
                            @endif

                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Navigation Buttons --}}
                <button onclick="slidePrev()" style="position: absolute; top: 50%; left: 10px; transform: translateY(-50%); width: 44px; height: 44px; border-radius: 50%; background: #ffffff; border: 1px solid rgba(0,0,0,0.1); box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10; color: #000; font-size: 1.2rem; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'; this.style.transform='translateY(-50%) scale(1.05)';" onmouseout="this.style.background='#ffffff'; this.style.transform='translateY(-50%) scale(1)';">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button onclick="slideNext()" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); width: 44px; height: 44px; border-radius: 50%; background: #ffffff; border: 1px solid rgba(0,0,0,0.1); box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 10; color: #000; font-size: 1.2rem; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'; this.style.transform='translateY(-50%) scale(1.05)';" onmouseout="this.style.background='#ffffff'; this.style.transform='translateY(-50%) scale(1)';">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>

        {{-- Modals container --}}
        @foreach($galleries as $gallery)
        <div class="modal fade" id="galleryViewModal{{ $gallery->id }}" tabindex="-1" aria-hidden="true" style="backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content" style="background: #ffffff; border: none; border-radius: 24px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
                    <div class="modal-header border-0 pb-0" style="position: absolute; top: 15px; right: 15px; z-index: 10;">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="background-color: rgba(255,255,255,0.9); padding: 10px; border-radius: 50%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); opacity: 1;"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div style="width: 100%; max-height: 70vh; background: #f1f5f9; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                            <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" style="max-width: 100%; max-height: 70vh; object-fit: contain;">
                        </div>
                        <div style="padding: 24px; background: #ffffff; border-top: 1px solid rgba(0,0,0,0.05); color: #000;">
                            @if($gallery->title)
                                <h3 style="font-size: 1.4rem; font-weight: 800; color: #0f172a; margin-bottom: 8px;">{{ $gallery->title }}</h3>
                            @endif
                            @if($gallery->description)
                                <p style="font-size: 0.95rem; color: #475569; line-height: 1.6; margin-bottom: 0;">{{ $gallery->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </section>

    <script>
        let currentIndex = 0;
        const track = document.getElementById('galleryTrack');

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
            const gap = 24; // gap width
            const itemsPerView = getItemsPerView();
            const maxIndex = Math.max(0, track.children.length - itemsPerView);

            if (currentIndex > maxIndex) {
                currentIndex = 0;
            }
            if (currentIndex < 0) {
                currentIndex = maxIndex;
            }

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

        // Auto slide rotation every 4 seconds
        let autoSlideInterval = setInterval(slideNext, 4000);

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            autoSlideInterval = setInterval(slideNext, 4000);
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateSlider();

            // Reset interval when user clicks arrows
            document.querySelectorAll('.gallery-slider-container button').forEach(btn => {
                btn.addEventListener('click', resetAutoSlide);
            });
        });

        window.addEventListener('resize', updateSlider);
    </script>
    @endif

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
        --hero-gradient-1: #5116d0;
        --hero-gradient-2: #006d37;
    }

    /* ========== PROPOSAL FORM STYLES ========== */
    .proposal-section {
        background: linear-gradient(180deg, var(--bg-dark) 0%, #f8fafc 100%);
        position: relative;
    }

    /* ========== PROPOSAL BANNER CARD & TRIGGER BUTTON ========== */
    .proposal-banner-card {
        background: #ffffff;
        border: 1px solid rgba(81, 22, 208, 0.16);
        border-radius: 24px;
        box-shadow: var(--shadow-card);
        position: relative;
        overflow: hidden;
        margin: 0 auto;
        transition: all 0.35s ease;
    }

    .proposal-banner-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #5116d0 0%, #006d37 50%, #735c00 100%);
    }

    .proposal-banner-icon {
        width: 70px;
        height: 70px;
        border-radius: 22px;
        background: linear-gradient(135deg, rgba(81, 22, 208, 0.1) 0%, rgba(0, 109, 55, 0.1) 100%);
        color: #5116d0;
        font-size: 2.2rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-buat-proposal-trigger {
        background: linear-gradient(135deg, #5116d0 0%, #006d37 100%);
        color: #ffffff;
        padding: 16px 40px;
        border-radius: 9999px;
        font-weight: 700;
        font-size: 1.05rem;
        border: none;
        box-shadow: 0 8px 25px rgba(81, 22, 208, 0.28);
        transition: all 0.35s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .btn-buat-proposal-trigger:hover {
        transform: translateY(-4px) scale(1.03);
        box-shadow: 0 12px 35px rgba(81, 22, 208, 0.42);
        color: #ffffff;
    }

    .form-control-modern, .form-select-modern {
        background: #F1F3F5;
        border: 1.5px solid transparent;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 0.95rem;
        color: #191c1d;
        transition: all 0.3s ease;
        width: 100%;
    }

    .form-control-modern:focus, .form-select-modern:focus {
        background: #ffffff;
        border-color: #5116d0;
        box-shadow: 0 0 0 3px rgba(81, 22, 208, 0.18);
        outline: none;
    }

    .form-label-modern {
        font-size: 0.82rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
        display: block;
    }

    .btn-proposal-submit {
        background: linear-gradient(135deg, #5116d0 0%, #006d37 100%);
        color: white;
        padding: 14px 36px;
        border-radius: 9999px;
        font-weight: 700;
        font-size: 1rem;
        border: none;
        box-shadow: 0 8px 25px rgba(81, 22, 208, 0.25);
        transition: all 0.35s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .btn-proposal-submit:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 12px 35px rgba(81, 22, 208, 0.35);
        color: white;
    }

    @media (max-width: 768px) {
        .proposal-card-modern {
            padding: 24px 18px;
            border-radius: 20px;
        }
        .btn-proposal-submit {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        .proposal-banner-card {
            padding: 28px 18px !important;
            border-radius: 22px !important;
        }
        .btn-buat-proposal-trigger {
            width: 100%;
            justify-content: center;
            padding: 14px 20px;
            font-size: 0.95rem;
        }
        .hero-script-brand {
            font-size: clamp(2.3rem, 8.5vw, 3.5rem);
            flex-wrap: wrap;
            justify-content: center;
        }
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

    .hero-script-brand {
        font-family: 'Dancing Script', 'Caveat', cursive;
        font-weight: 700;
        font-size: clamp(3rem, 7.5vw, 5.2rem);
        line-height: 1.15;
        display: inline-flex;
        gap: 0.45rem;
        align-items: center;
        margin-bottom: 6px;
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
        background: var(--primary);
        color: white;
        padding: 16px 32px;
        border-radius: 16px;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 12px 24px -8px rgba(81, 22, 208, 0.3);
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
        transform: translateY(-4px);
        box-shadow: 0 20px 30px -8px rgba(81, 22, 208, 0.4);
        color: white;
    }

    .btn-outline-3d {
        padding: 16px 32px;
        border: 2px solid var(--secondary);
        background: #ffffff;
        color: var(--secondary) !important;
        border-radius: 16px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .btn-outline-3d:hover {
        background: rgba(0, 109, 55, 0.08);
        transform: translateY(-4px);
    }

    /* Media Card 3D & Hardware-Accelerated Video Rendering */
    .hero-media-wrapper {
        position: relative;
        z-index: 2;
        contain: layout style;
    }

    .media-card-3d {
        background: rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 16px;
        border-radius: 40px;
        border: 1px solid rgba(255, 255, 255, 0.6);
        position: relative;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.1);
        transform: translateZ(0);
        will-change: transform;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
    }

    .media-glow {
        position: absolute;
        inset: -2px;
        background: linear-gradient(135deg, rgba(81, 22, 208, 0.15) 0%, transparent 50%, rgba(0, 109, 55, 0.15) 100%);
        border-radius: 40px;
        z-index: -1;
        pointer-events: none;
    }

    .video-container {
        position: relative;
        border-radius: 32px;
        overflow: hidden;
        aspect-ratio: 16/9;
        background: #0f172a;
        transform: translateZ(0);
        will-change: transform;
        contain: strict;
    }

    .video-container video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: translateZ(0);
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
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
        background: white;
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

        .media-card-3d {
            padding: 8px;
            border-radius: 24px;
        }

        .video-container {
            border-radius: 18px;
            aspect-ratio: 4/3; /* Lebih tinggi di mobile agar video terlihat lebih besar */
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

    function addMenuRow() {
        const container = document.getElementById('menuContainer');
        const newRow = document.createElement('div');
        newRow.className = 'row g-2 mb-2 menu-item-row';
        newRow.innerHTML = `
            <div class="col-md-7">
                <input type="text" name="menu_names[]" class="form-control-modern" placeholder="Nama Menu Lainnya" required>
            </div>
            <div class="col-md-4">
                <input type="file" name="menu_photos[]" class="form-control-modern" accept="image/*">
            </div>
            <div class="col-md-1 d-flex align-items-center">
                <button type="button" class="btn btn-sm btn-outline-danger w-100 h-100 rounded-3" onclick="this.closest('.menu-item-row').remove()">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(newRow);
    }

    function filterCategories() {
        const filter = document.getElementById('categoryFilterInput').value.toLowerCase();
        const select = document.getElementById('jenis_usaha_select');
        const options = select.getElementsByTagName('option');

        for (let i = 0; i < options.length; i++) {
            if (i === 0) continue; // skip header option
            const txtValue = options[i].textContent || options[i].innerText;
            if (txtValue.toLowerCase().indexOf(filter) > -1) {
                options[i].style.display = "";
            } else {
                options[i].style.display = "none";
            }
        }
    }

    function filterLokasi() {
        const filter = document.getElementById('lokasiFilterInput').value.toLowerCase();
        const select = document.getElementById('lokasi_diinginkan_select');
        const options = select.getElementsByTagName('option');

        for (let i = 0; i < options.length; i++) {
            if (i === 0) continue; // skip header option
            const txtValue = options[i].textContent || options[i].innerText;
            if (txtValue.toLowerCase().indexOf(filter) > -1) {
                options[i].style.display = "";
            } else {
                options[i].style.display = "none";
            }
        }
    }

    @if($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        var proposalModalElement = document.getElementById('modalFormulirProposal');
        if (proposalModalElement) {
            var proposalModal = new bootstrap.Modal(proposalModalElement);
            proposalModal.show();
        }
    });
    @endif
</script>
