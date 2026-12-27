@extends('landing.layout')
@section('title', 'Pakuan Food Court — Denah 3D Interaktif & Kegiatan di Bogor')

@section('content')
@php
    $eventsList = $upcomingEvents ?? collect([]);
@endphp

    {{-- =====================================================================
         0. PAPAN DIREKTORI TUJUAN 3D ("MAU KE MANA HARI INI?")
         ===================================================================== --}}
    <section id="wayfinding-home" class="fc-wayfinding-section">
        <div class="fc-way-hero">
            <div class="fc-way-grid-bg" aria-hidden="true"></div>
            <div class="container position-relative" style="z-index: 2;">
                <div class="fc-way-hero-inner">
                    <div>
                        <div class="fc-way-eyebrow">
                            <span class="fc-way-dot"></span>
                            <span>PAKUAN FOOD COURT · UNIVERSITAS PAKUAN</span>
                        </div>
                        <h1 class="fc-way-title">
                            Mau ke mana <span class="fc-way-accent">hari ini?</span>
                        </h1>
                        <p class="fc-way-sub">
                            Pilih tujuan Anda di bawah untuk langsung menuju layanan, atau gulir ke Denah 3D interaktif.
                        </p>
                    </div>
                    <a href="#denah-3d-section" class="fc-way-jump-btn">
                        <i class="bi bi-box-seam-fill"></i>
                        <span>Langsung ke Denah 3D</span>
                        <i class="bi bi-arrow-down-short fs-5"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="container fc-way-dock-wrap">
            <div class="fc-way-grid">
                {{-- 1. Tenant & Menu --}}
                <a href="{{ route('daftar.tenant') }}" class="fc-way-card">
                    <div class="fc-way-card-top">
                        <span class="fc-way-icon-3d">
                            <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="way3d-stall-top" x1="4" y1="5" x2="28" y2="15" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#F5A36A"/>
                                        <stop offset="100%" stop-color="#C25E28"/>
                                    </linearGradient>
                                    <linearGradient id="way3d-stall-body" x1="6" y1="13" x2="26" y2="27" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#214B40"/>
                                        <stop offset="100%" stop-color="#132A24"/>
                                    </linearGradient>
                                </defs>
                                <rect x="6.5" y="13.5" width="19" height="13.5" rx="3" fill="url(#way3d-stall-body)"/>
                                <rect x="10" y="17.5" width="12" height="5.5" rx="1.6" fill="#F6F3EC"/>
                                <path d="M5 12L7.3 6.2C7.6 5.4 8.4 4.8 9.3 4.8H22.7C23.6 4.8 24.4 5.4 24.7 6.2L27 12C27.5 13.3 26.5 14.8 25 14.8H7C5.5 14.8 4.5 13.3 5 12Z" fill="url(#way3d-stall-top)"/>
                                <path d="M12.2 5L11.4 14.5M19.8 5L20.6 14.5" stroke="rgba(255,255,255,0.45)" stroke-width="1.3"/>
                            </svg>
                        </span>
                        <span class="fc-way-badge badge-emerald">Kuliner</span>
                    </div>
                    <h2 class="fc-way-card-title">Tenant &amp; Menu</h2>
                    <p class="fc-way-card-desc">Cari makanan, minuman, &amp; pesan via WA.</p>
                    <span class="fc-way-card-cta">Lihat daftar menu <i class="bi bi-arrow-right"></i></span>
                </a>

                {{-- 2. Info Sewa & Kios --}}
                <a href="{{ route('info.sewa') }}" class="fc-way-card">
                    <div class="fc-way-card-top">
                        <span class="fc-way-icon-3d">
                            <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="way3d-pin-grad" x1="8" y1="3" x2="24" y2="23" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#34D399"/>
                                        <stop offset="100%" stop-color="#059669"/>
                                    </linearGradient>
                                    <linearGradient id="way3d-map-base" x1="4" y1="20" x2="28" y2="29" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#214B40"/>
                                        <stop offset="100%" stop-color="#132A24"/>
                                    </linearGradient>
                                </defs>
                                <path d="M5 24.2L16 19.8L27 24.2L16 28.5L5 24.2Z" fill="url(#way3d-map-base)"/>
                                <path d="M16 4C11.3 4 7.8 7.5 7.8 12.1C7.8 17.4 14.4 23 15.4 23.9C15.8 24.2 16.2 24.2 16.6 23.9C17.6 23 24.2 17.4 24.2 12.1C24.2 7.5 20.7 4 16 4Z" fill="url(#way3d-pin-grad)"/>
                                <circle cx="16" cy="11.9" r="3.4" fill="#FFFDF9"/>
                            </svg>
                        </span>
                        <span class="fc-way-badge {{ ($totalAvailable ?? 0) > 0 ? 'badge-emerald' : 'badge-sand' }}">
                            {{ $totalAvailable ?? 0 }} Kosong
                        </span>
                    </div>
                    <h2 class="fc-way-card-title">Info Sewa &amp; Kios</h2>
                    <p class="fc-way-card-desc">Cek ukuran stan, tarif bulanan, &amp; syarat.</p>
                    <span class="fc-way-card-cta">Cek harga sewa <i class="bi bi-arrow-right"></i></span>
                </a>

                {{-- 3. Ajukan Proposal (Langsung Buka Formulir!) --}}
                <button type="button" class="fc-way-card fc-way-card-featured" data-bs-toggle="modal" data-bs-target="#modalFormulirProposal">
                    <div class="fc-way-card-top">
                        <span class="fc-way-icon-3d icon-featured">
                            <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="way3d-doc-front" x1="6" y1="5" x2="24" y2="27" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#FFFDF9"/>
                                        <stop offset="100%" stop-color="#F6D7C0"/>
                                    </linearGradient>
                                    <linearGradient id="way3d-doc-seal" x1="17" y1="17" x2="27" y2="27" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#34D399"/>
                                        <stop offset="100%" stop-color="#059669"/>
                                    </linearGradient>
                                </defs>
                                <rect x="6.5" y="5.5" width="16.5" height="21.5" rx="3.5" fill="url(#way3d-doc-front)"/>
                                <rect x="10" y="10.8" width="9.5" height="2.2" rx="1.1" fill="#C25E28"/>
                                <rect x="10" y="15.2" width="7" height="2.2" rx="1.1" fill="#C25E28" opacity="0.7"/>
                                <circle cx="22" cy="22" r="5" fill="url(#way3d-doc-seal)"/>
                                <path d="M20 22L21.4 23.4L24.2 20.5" stroke="#FFFDF9" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span class="fc-way-badge badge-featured">Daftar Mitra</span>
                    </div>
                    <h2 class="fc-way-card-title">Ajukan Proposal</h2>
                    <p class="fc-way-card-desc">Buka stan kuliner baru di food court.</p>
                    <span class="fc-way-card-cta">Isi formulir sekarang <i class="bi bi-arrow-up-right"></i></span>
                </button>

                {{-- 4. Lacak Status Proposal --}}
                <a href="{{ route('info.proposal') }}" class="fc-way-card">
                    <div class="fc-way-card-top">
                        <span class="fc-way-icon-3d">
                            <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="way3d-track-ring" x1="5" y1="5" x2="27" y2="27" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#60A5FA"/>
                                        <stop offset="100%" stop-color="#0284C7"/>
                                    </linearGradient>
                                </defs>
                                <circle cx="16" cy="16" r="11" fill="url(#way3d-track-ring)"/>
                                <circle cx="16" cy="16" r="7.8" fill="#FFFDF9"/>
                                <path d="M16 11.4V16.4L19.5 18.4" stroke="#0369A1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="16" cy="16" r="1.4" fill="#132A24"/>
                            </svg>
                        </span>
                        <span class="fc-way-badge badge-sky">Real-Time</span>
                    </div>
                    <h2 class="fc-way-card-title">Lacak Proposal</h2>
                    <p class="fc-way-card-desc">Pantau antrean &amp; hasil kurasi proposal.</p>
                    <span class="fc-way-card-cta">Pantau status <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>

            {{-- Baris Pintasan Tambahan (Saran & Kritik) --}}
            <div class="fc-way-subbar">
                <span>Punya kritik, saran, atau pertanyaan operasional?</span>
                <a href="{{ route('saran.index') }}" class="fc-way-saran-link">
                    <i class="bi bi-chat-heart-fill"></i>
                    <span>Kirim Saran &amp; Masukan</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         1. DENAH 3D INTERAKTIF (IDENTIK DENGAN HALAMAN INFO SEWA)
         ===================================================================== --}}
    @include('landing.partials.denah_3d_viewer', [
        'mapSlotsData' => $mapSlotsData ?? [],
        'floorPlanData' => $floorPlanData ?? [],
        'totalAvailable' => $totalAvailable ?? 0,
        'openProposalModal' => true,
        'headingTag' => 'h2',
    ])

    {{-- =====================================================================
         2. KEGIATAN PAKUAN FOOD COURT
         ===================================================================== --}}
    <section id="kegiatan-pakuan" class="fc-section fc-activities-section">
        <div class="container">
            <div class="fc-section-head">
                <div>
                    <p class="fc-kicker">Agenda &amp; Aktivitas</p>
                    <h2 class="fc-heading">Kegiatan Pakuan Food Court</h2>
                </div>
                <a href="https://wa.me/6281398082771?text=Halo%20Admin,%20Saya%20ingin%20berkoordinasi%20untuk%20mengadakan%20kegiatan/event%20di%20Pakuan%20Food%20Court"
                    target="_blank" rel="noopener noreferrer" class="fc-head-link">
                    Ajukan kegiatan atau event <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            {{-- 3 Highlight Program & Aktivitas Rutin --}}
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <article class="fc-activity-card h-100">
                        <div class="fc-activity-media">
                            <img src="{{ asset('images/FC 1.jpg') }}" alt="Live Music dan Akustik Kampus di Pakuan Food Court" loading="lazy">
                            <span class="fc-activity-tag">Hiburan Kampus</span>
                        </div>
                        <div class="fc-activity-body">
                            <h3 class="fc-activity-title">Live Music &amp; Akustik Mahasiswa</h3>
                            <p class="fc-activity-desc mb-0">
                                Penampilan musik akustik dari UKM dan musisi kampus yang menemani waktu istirahat siang hingga sore di panggung utama food court.
                            </p>
                        </div>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="fc-activity-card h-100">
                        <div class="fc-activity-media">
                            <img src="{{ asset('images/fc2.jpg') }}" alt="Bazar UMKM dan Pop-Up Komunitas di Pakuan Food Court" loading="lazy">
                            <span class="fc-activity-tag">Kolaborasi &amp; Bazar</span>
                        </div>
                        <div class="fc-activity-body">
                            <h3 class="fc-activity-title">Bazar UMKM &amp; Pop-Up Komunitas</h3>
                            <p class="fc-activity-desc mb-0">
                                Ruang terbuka untuk pameran karya mahasiswa, bazar fakultas, serta aktivasi brand lokal Bogor yang berinteraksi langsung dengan pengunjung.
                            </p>
                        </div>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="fc-activity-card h-100">
                        <div class="fc-activity-media">
                            <img src="{{ asset('images/FC 3.jpg') }}" alt="Kumpul Organisasi dan Diskusi di Pakuan Food Court" loading="lazy">
                            <span class="fc-activity-tag">Ruang Komunitas</span>
                        </div>
                        <div class="fc-activity-body">
                            <h3 class="fc-activity-title">Kumpul Organisasi, Diskusi &amp; Nobar</h3>
                            <p class="fc-activity-desc mb-0">
                                Area duduk luas untuk rapat himpunan, diskusi santai, kerja kelompok, hingga nonton bareng civitas akademika Universitas Pakuan.
                            </p>
                        </div>
                    </article>
                </div>
            </div>

            {{-- Jadwal Kegiatan Mendatang (Otomatis dari Database JadwalEvent jika tersedia) --}}
            @if ($eventsList->count() > 0)
                <div class="fc-schedule-wrap mt-5">
                    <div class="fc-schedule-head">
                        <h3 class="fc-schedule-title">Jadwal Kegiatan Mendatang</h3>
                        <span class="fc-schedule-count">{{ $eventsList->count() }} agenda terjadwal</span>
                    </div>
                    <div class="row g-3">
                        @foreach ($eventsList as $ev)
                            <div class="col-md-6 col-lg-4">
                                <div class="fc-schedule-card h-100">
                                    <div class="fc-schedule-date">
                                        <span class="fc-schedule-day">{{ \Carbon\Carbon::parse($ev->tanggal_event)->format('d') }}</span>
                                        <span class="fc-schedule-month">{{ \Carbon\Carbon::parse($ev->tanggal_event)->translatedFormat('M Y') }}</span>
                                    </div>
                                    <div class="fc-schedule-info">
                                        <div class="fc-schedule-origin">{{ $ev->asal_event }}</div>
                                        <div class="fc-schedule-name">{{ $ev->nama_event }}</div>
                                        <div class="fc-schedule-time">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ \Carbon\Carbon::parse($ev->jam_mulai)->format('H:i') }} – {{ \Carbon\Carbon::parse($ev->jam_selesai)->format('H:i') }} WIB
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- =====================================================================
         3. SUASANA ASLI & INFORMASI KUNJUNGAN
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
         5. KEMITRAAN STAN & KERJASAMA BRAND (TACTILE SOFT-3D)
         ===================================================================== --}}
    <section id="form-proposal" class="fc-section fc-partner-cta-section">
        <div class="container">

            {{-- Session Alerts --}}
            @if (session('success'))
                <div class="fc-alert fc-alert-success mb-4">
                    <span class="fc-alert-puck fc-alert-puck-ok"><i class="bi bi-check-circle-fill"></i></span>
                    <div>
                        <strong>Pengajuan Proposal Berhasil</strong>
                        <p class="mb-0">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="fc-alert fc-alert-danger mb-4">
                    <span class="fc-alert-puck fc-alert-puck-err"><i class="bi bi-exclamation-triangle-fill"></i></span>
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
                <div class="fc-dark-grid-bg" aria-hidden="true"></div>
                <div class="row g-4 g-lg-5 align-items-stretch position-relative" style="z-index: 2;">
                    {{-- Left: Kemitraan Buka Stan --}}
                    <div class="col-lg-7 d-flex flex-column justify-content-between">
                        <div>
                            <div class="fc-dark-eyebrow">
                                <span class="fc-dark-eyebrow-dot"></span>
                                <span>KEMITRAAN STAN KULINER</span>
                            </div>
                            <h2 class="fc-dark-heading">
                                Ingin membuka usaha kuliner di <span class="fc-dark-accent">Pakuan Food Court?</span>
                            </h2>
                            <p class="fc-dark-copy">
                                Ajukan profil usaha beserta daftar menu andalan Anda secara langsung. Tim pengelola akan meninjau kesesuaian kategori menu dan posisi stan yang tersedia.
                            </p>

                            <div class="fc-mini-flow-pills mt-3">
                                <span class="fc-mini-pill"><span class="mini-num">1</span> Isi Profil &amp; Menu</span>
                                <span class="fc-mini-pill"><span class="mini-num">2</span> Kurasi Manajemen</span>
                                <span class="fc-mini-pill"><span class="mini-num">3</span> Penempatan Stan</span>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <button type="button" class="fc-btn-terracotta" data-bs-toggle="modal"
                                data-bs-target="#modalFormulirProposal">
                                <svg width="20" height="20" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="home3d-prop-doc" x1="5" y1="4" x2="22" y2="24" gradientUnits="userSpaceOnUse">
                                            <stop offset="0%" stop-color="#FFFDF9"/>
                                            <stop offset="100%" stop-color="#F6D5BE"/>
                                        </linearGradient>
                                    </defs>
                                    <rect x="6" y="4.5" width="15" height="19.5" rx="3.2" fill="url(#home3d-prop-doc)"/>
                                    <rect x="9.2" y="9.2" width="8.5" height="2" rx="1" fill="#C25E28"/>
                                    <rect x="9.2" y="13.2" width="6.5" height="2" rx="1" fill="#C25E28" opacity="0.7"/>
                                    <circle cx="19.8" cy="19.5" r="4.6" fill="#132A24"/>
                                    <path d="M18.1 19.5L19.4 20.8L21.7 18.3" stroke="#FFFDF9" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Ajukan Proposal Stan</span>
                            </button>
                            <a href="{{ route('info.sewa') }}#denah-3d-section" class="fc-btn-ghost-light">
                                <i class="bi bi-box-seam-fill"></i>
                                <span>Cek Rincian Sewa &amp; Slot</span>
                            </a>
                        </div>
                    </div>

                    {{-- Right: Advertising & Branding --}}
                    <div class="col-lg-5" id="advertising">
                        <div class="fc-sponsor-panel h-100">
                            <div>
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                    <span class="fc-sponsor-badge">Branding &amp; Event</span>
                                    <span class="fc-sponsor-icon-3d">
                                        <svg width="24" height="24" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                            <defs>
                                                <linearGradient id="home3d-promo-cone" x1="4" y1="6" x2="24" y2="21" gradientUnits="userSpaceOnUse">
                                                    <stop offset="0%" stop-color="#FCD34D"/>
                                                    <stop offset="100%" stop-color="#C25E28"/>
                                                </linearGradient>
                                            </defs>
                                            <path d="M21.8 6.4L10.5 10.6H6.2C5.1 10.6 4.2 11.5 4.2 12.6V15.4C4.2 16.5 5.1 17.4 6.2 17.4H10.5L21.8 21.6C22.6 21.9 23.5 21.3 23.5 20.4V7.6C23.5 6.7 22.6 6.1 21.8 6.4Z" fill="url(#home3d-promo-cone)"/>
                                            <rect x="7.5" y="17.2" width="3.4" height="5.4" rx="1.4" fill="#FFFDF9"/>
                                        </svg>
                                    </span>
                                </div>
                                <h3 class="fc-sponsor-title">Ruang Promosi &amp; Sponsorship</h3>
                                <p class="fc-sponsor-copy">
                                    Tersedia titik media promosi, booth pop-up, dan kolaborasi event kampus di area Pakuan Food Court.
                                </p>
                            </div>
                            <a href="https://wa.me/6281398082771?text=Halo%20Admin,%20Saya%20berminat%20pasang%20iklan/kerjasama%20brand%20di%20Pakuan%20Food%20Court"
                                target="_blank" rel="noopener noreferrer" class="fc-btn-wa-3d">
                                <i class="bi bi-whatsapp"></i>
                                <span>Hubungi Tim Kerjasama</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- =====================================================================
         MODAL FORMULIR PENGAJUAN PROPOSAL (TACTILE SOFT-3D + ANTI-SPAM)
         ===================================================================== --}}
    <div class="modal fade" id="modalFormulirProposal" tabindex="-1" aria-labelledby="modalFormulirProposalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content fc-modal-content overflow-hidden">

                <div class="modal-header fc-modal-header-3d">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <span class="fc-modal-icon-3d">
                            <svg width="26" height="26" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="home3d-modal-back" x1="6" y1="3" x2="22" y2="23" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#F5A36A"/>
                                        <stop offset="100%" stop-color="#C25E28"/>
                                    </linearGradient>
                                    <linearGradient id="home3d-modal-front" x1="4" y1="6" x2="20" y2="25" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#FFFDF9"/>
                                        <stop offset="100%" stop-color="#DFD5C3"/>
                                    </linearGradient>
                                </defs>
                                <rect x="8.5" y="3.5" width="14" height="18.5" rx="3.2" fill="url(#home3d-modal-back)"/>
                                <rect x="5.5" y="6" width="14" height="18.5" rx="3.2" fill="url(#home3d-modal-front)"/>
                                <rect x="8.5" y="10.5" width="8" height="2" rx="1" fill="#132A24"/>
                                <rect x="8.5" y="14.5" width="6" height="2" rx="1" fill="#132A24" opacity="0.65"/>
                                <rect x="8.5" y="18.5" width="4.5" height="2" rx="1" fill="#C25E28"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <span class="fc-modal-eyebrow">FORMULIR RESMI KEMITRAAN</span>
                            <h4 class="modal-title fw-bold mb-0 text-white" id="modalFormulirProposalLabel" style="font-size: 1.15rem;">
                                Pengajuan Proposal Stan
                            </h4>
                            <p class="mb-0 small" style="color: rgba(246, 243, 236, 0.78); font-size: 0.78rem;">
                                Lengkapi profil usaha &amp; daftar menu untuk kurasi Pakuan Food Court.
                            </p>
                        </div>
                    </div>
                    <button type="button" class="fc-modal-close-3d" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="modal-body fc-modal-body-3d">
                    <form action="{{ route('landing.store-proposal') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        {{-- Anti-Bot Honeypot & Timestamp Token --}}
                        <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                            <label for="proposal_website_url">Website</label>
                            <input type="text" name="website_url" id="proposal_website_url" tabindex="-1" autocomplete="off" value="">
                        </div>
                        <input type="hidden" name="_form_started_at" value="{{ $proposalGuard['started_at'] ?? '' }}">

                        @if ($errors->any())
                            <div class="fc-alert fc-alert-danger py-2 px-3 mb-3 small">
                                <span class="fc-alert-puck fc-alert-puck-err" style="width:32px;height:32px;font-size:0.95rem;"><i class="bi bi-exclamation-triangle-fill"></i></span>
                                <div>
                                    <div class="fw-bold mb-1">Mohon periksa data pengajuan Anda:</div>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        {{-- Section 1: Data Pengaju --}}
                        <div class="fc-form-step-card mb-3">
                            <div class="fc-step-card-head">
                                <span class="fc-step-puck fc-puck-1">1</span>
                                <div>
                                    <h5 class="fc-form-section-title mb-0">Data Diri Pengaju</h5>
                                    <small class="fc-step-sub">Kontak aktif untuk koordinasi jadwal kurasi &amp; hasil seleksi.</small>
                                </div>
                            </div>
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
                        <div class="fc-form-step-card mb-3">
                            <div class="fc-step-card-head">
                                <span class="fc-step-puck fc-puck-2">2</span>
                                <div>
                                    <h5 class="fc-form-section-title mb-0">Detail Usaha &amp; Pilihan Stan</h5>
                                    <small class="fc-step-sub">Pilih kategori menu, ukuran stan yang diminati, dan profil brand Anda.</small>
                                </div>
                            </div>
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
                        <div class="fc-form-step-card mb-3">
                            <div class="fc-step-card-head">
                                <span class="fc-step-puck fc-puck-3">3</span>
                                <div>
                                    <h5 class="fc-form-section-title mb-0">Daftar Menu &amp; Dokumen Proposal</h5>
                                    <small class="fc-step-sub">Cantumkan menu andalan beserta foto atau dokumen proposal (opsional).</small>
                                </div>
                            </div>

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
                                <button type="button" class="fc-btn-add-menu-3d mt-1" onclick="addMenuRow()">
                                    <i class="bi bi-plus-circle-fill"></i>
                                    <span>Tambah Menu Lain</span>
                                </button>
                            </div>

                            <div>
                                <label for="file_proposal" class="form-label-clean">Upload Berkas Proposal (PDF/DOC) <span class="text-muted fw-normal">(Opsional, Maks 5MB)</span></label>
                                <input type="file" name="file_proposal" id="file_proposal" class="form-control-clean" accept=".pdf,.doc,.docx">
                            </div>
                        </div>

                        {{-- Section 4: Verifikasi Keamanan Anti-Spam --}}
                        <div class="fc-security-card-3d mb-4">
                            <div class="row align-items-center g-3">
                                <div class="col-md-7">
                                    <div class="d-flex align-items-start gap-2.5">
                                        <span class="fc-step-puck fc-puck-sec"><i class="bi bi-shield-lock-fill"></i></span>
                                        <div>
                                            <label for="proposal_captcha_answer" class="form-label-clean mb-1">
                                                Verifikasi Keamanan: Berapa hasil <strong>{{ $proposalGuard['question'] ?? '3 + 4' }}</strong>? <span class="text-danger">*</span>
                                            </label>
                                            <small class="d-block" style="color: #6B655D; font-size: 0.76rem;">Untuk mencegah pengiriman otomatis (spam bot).</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <input type="number" name="captcha_answer" id="proposal_captcha_answer"
                                        class="form-control-clean" placeholder="Masukkan angka hasil"
                                        inputmode="numeric" autocomplete="off" required>
                                </div>
                            </div>
                        </div>

                        <div class="fc-modal-footer-bar">
                            <button type="button" class="fc-btn-cancel-3d" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="fc-btn-terracotta">
                                <i class="bi bi-send-fill"></i>
                                <span>Kirim Pengajuan Kemitraan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- =====================================================================
         OPSI B: MODAL SAMBUTAN PILIHAN TUJUAN (1X PER SESI KUNJUNGAN)
         ===================================================================== --}}
    <div class="modal fade" id="welcomeIntentModal" tabindex="-1" aria-labelledby="welcomeIntentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered fc-welcome-dialog">
            <div class="modal-content fc-modal-content fc-welcome-modal overflow-hidden">
                <div class="fc-welcome-header">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <span class="fc-welcome-brand-chip">
                            <img src="{{ asset('images/Logo FC.png') }}" alt="Pakuan Food Court">
                        </span>
                        <button type="button" class="fc-modal-close-3d" data-bs-dismiss="modal" aria-label="Tutup sambutan" onclick="markWelcomeIntentSeen()">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <span class="fc-modal-eyebrow">SELAMAT DATANG DI PAKUAN FOOD COURT</span>
                    <h4 class="fc-welcome-title mb-1" id="welcomeIntentModalLabel">
                        Mau ke mana <span class="fc-dark-accent">hari ini?</span>
                    </h4>
                    <p class="fc-welcome-sub mb-0">
                        Pilih tujuan Anda agar kami langsung mengarahkan ke halaman yang tepat.
                    </p>
                </div>

                <div class="fc-welcome-body">
                    <div class="fc-welcome-grid">
                        {{-- 1. Tenant & Menu --}}
                        <a href="{{ route('daftar.tenant') }}" class="fc-wel-tile" onclick="markWelcomeIntentSeen()">
                            <div class="fc-wel-top">
                                <span class="fc-wel-icon">
                                    <svg width="24" height="24" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="wel3d-stall-top" x1="4" y1="5" x2="28" y2="15" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#F5A36A"/>
                                                <stop offset="100%" stop-color="#C25E28"/>
                                            </linearGradient>
                                            <linearGradient id="wel3d-stall-body" x1="6" y1="13" x2="26" y2="27" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#214B40"/>
                                                <stop offset="100%" stop-color="#132A24"/>
                                            </linearGradient>
                                        </defs>
                                        <rect x="6.5" y="13.5" width="19" height="13.5" rx="3" fill="url(#wel3d-stall-body)"/>
                                        <rect x="10" y="17.5" width="12" height="5.5" rx="1.6" fill="#F6F3EC"/>
                                        <path d="M5 12L7.3 6.2C7.6 5.4 8.4 4.8 9.3 4.8H22.7C23.6 4.8 24.4 5.4 24.7 6.2L27 12C27.5 13.3 26.5 14.8 25 14.8H7C5.5 14.8 4.5 13.3 5 12Z" fill="url(#wel3d-stall-top)"/>
                                    </svg>
                                </span>
                                <i class="bi bi-arrow-right fc-wel-arrow"></i>
                            </div>
                            <span class="fc-wel-title">Tenant &amp; Menu</span>
                            <span class="fc-wel-desc">Cari makanan &amp; minuman</span>
                        </a>

                        {{-- 2. Info Sewa & Kios --}}
                        <a href="{{ route('info.sewa') }}" class="fc-wel-tile" onclick="markWelcomeIntentSeen()">
                            <div class="fc-wel-top">
                                <span class="fc-wel-icon">
                                    <svg width="24" height="24" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="wel3d-pin-grad" x1="8" y1="3" x2="24" y2="23" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#34D399"/>
                                                <stop offset="100%" stop-color="#059669"/>
                                            </linearGradient>
                                        </defs>
                                        <path d="M5 24.2L16 19.8L27 24.2L16 28.5L5 24.2Z" fill="#132A24"/>
                                        <path d="M16 4C11.3 4 7.8 7.5 7.8 12.1C7.8 17.4 14.4 23 15.4 23.9C15.8 24.2 16.2 24.2 16.6 23.9C17.6 23 24.2 17.4 24.2 12.1C24.2 7.5 20.7 4 16 4Z" fill="url(#wel3d-pin-grad)"/>
                                        <circle cx="16" cy="11.9" r="3.4" fill="#FFFDF9"/>
                                    </svg>
                                </span>
                                <span class="fc-way-badge {{ ($totalAvailable ?? 0) > 0 ? 'badge-emerald' : 'badge-sand' }}">{{ $totalAvailable ?? 0 }} Kosong</span>
                            </div>
                            <span class="fc-wel-title">Info Sewa</span>
                            <span class="fc-wel-desc">Tarif &amp; slot kios</span>
                        </a>

                        {{-- 3. Ajukan Proposal Stan --}}
                        <button type="button" class="fc-wel-tile fc-wel-featured" onclick="openProposalFromWelcome()">
                            <div class="fc-wel-top">
                                <span class="fc-wel-icon icon-featured">
                                    <svg width="24" height="24" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="wel3d-doc-front" x1="6" y1="5" x2="24" y2="27" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#FFFDF9"/>
                                                <stop offset="100%" stop-color="#F6D7C0"/>
                                            </linearGradient>
                                        </defs>
                                        <rect x="6.5" y="5.5" width="16.5" height="21.5" rx="3.5" fill="url(#wel3d-doc-front)"/>
                                        <rect x="10" y="10.8" width="9.5" height="2.2" rx="1.1" fill="#C25E28"/>
                                        <rect x="10" y="15.2" width="7" height="2.2" rx="1.1" fill="#C25E28" opacity="0.7"/>
                                        <circle cx="22" cy="22" r="5" fill="#132A24"/>
                                        <path d="M20 22L21.4 23.4L24.2 20.5" stroke="#FFFDF9" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <i class="bi bi-arrow-up-right fc-wel-arrow"></i>
                            </div>
                            <span class="fc-wel-title">Ajukan Proposal</span>
                            <span class="fc-wel-desc">Buka stan kuliner baru</span>
                        </button>

                        {{-- 4. Lacak Proposal --}}
                        <a href="{{ route('info.proposal') }}" class="fc-wel-tile" onclick="markWelcomeIntentSeen()">
                            <div class="fc-wel-top">
                                <span class="fc-wel-icon">
                                    <svg width="24" height="24" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="wel3d-track-ring" x1="5" y1="5" x2="27" y2="27" gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#60A5FA"/>
                                                <stop offset="100%" stop-color="#0284C7"/>
                                            </linearGradient>
                                        </defs>
                                        <circle cx="16" cy="16" r="11" fill="url(#wel3d-track-ring)"/>
                                        <circle cx="16" cy="16" r="7.8" fill="#FFFDF9"/>
                                        <path d="M16 11.4V16.4L19.5 18.4" stroke="#0369A1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="16" cy="16" r="1.4" fill="#132A24"/>
                                    </svg>
                                </span>
                                <i class="bi bi-arrow-right fc-wel-arrow"></i>
                            </div>
                            <span class="fc-wel-title">Lacak Proposal</span>
                            <span class="fc-wel-desc">Cek status &amp; antrean</span>
                        </a>
                    </div>

                    {{-- 5. Kirim Saran & Masukan --}}
                    <a href="{{ route('saran.index') }}" class="fc-wel-saran-row" onclick="markWelcomeIntentSeen()">
                        <span class="d-flex align-items-center gap-2 min-w-0">
                            <i class="bi bi-chat-heart-fill" style="color: #C25E28; font-size: 1rem;"></i>
                            <span>Kirim Saran, Kritik, atau Masukan</span>
                        </span>
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <button type="button" class="fc-wel-skip-btn" data-bs-dismiss="modal" onclick="markWelcomeIntentSeen()">
                        <i class="bi bi-box-seam-fill"></i>
                        <span>Jelajahi Beranda &amp; Denah 3D</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- SINGLE CLEAN FLOATING WHATSAPP BUTTON --}}
    <a href="https://wa.me/6281398082771?text=Halo%20Admin%20Pakuan%20Food%20Court" target="_blank"
        rel="noopener noreferrer" class="fc-wa-float" title="Hubungi Admin via WhatsApp" aria-label="Hubungi WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    {{-- STATUS MEJA TERSAMBUNG --}}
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

    @push('styles')
    <style>
        :root {
            --fc-ground: #F6F3EC;
            --fc-surface: #FFFDF9;
            --fc-surface-muted: #EFEAE0;
            --fc-ink: #1C1917;
            --fc-ink-soft: #57524B;
            --fc-border: #E4DDD0;
            --fc-espresso: #132A24;
            --fc-terracotta: #C25E28;
            --fc-terracotta-dark: #A14A1C;
            --fc-serif: 'Playfair Display', Georgia, serif;
            --fc-sans: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background-color: var(--fc-ground) !important;
            color: var(--fc-ink);
        }

        /* 0. PAPAN DIREKTORI TUJUAN 3D ("MAU KE MANA HARI INI?") */
        .fc-wayfinding-section {
            background: var(--fc-ground);
            padding-bottom: 12px;
        }

        .fc-way-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(148deg, #132A24 0%, #1C3E35 58%, #10241F 100%);
            padding: 2.1rem 0 4.2rem;
            color: #FFFDF9;
            border-bottom: 1px solid rgba(255, 253, 249, 0.08);
        }

        .fc-way-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 253, 249, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 253, 249, 0.04) 1px, transparent 1px);
            background-size: 34px 34px;
            mask-image: radial-gradient(ellipse at 70% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse at 70% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            pointer-events: none;
        }

        .fc-way-hero-inner {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .fc-way-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 13px;
            border-radius: 999px;
            background: rgba(255, 253, 249, 0.1);
            border: 1px solid rgba(255, 253, 249, 0.18);
            font-size: 0.69rem;
            font-weight: 800;
            letter-spacing: 0.09em;
            color: #F4EFE6;
            margin-bottom: 10px;
        }

        .fc-way-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #F5A36A;
            box-shadow: 0 0 0 4px rgba(245, 163, 106, 0.24);
        }

        .fc-way-title {
            font-family: var(--fc-sans) !important;
            font-size: clamp(1.65rem, 3.4vw, 2.45rem);
            font-weight: 800;
            letter-spacing: -0.028em;
            line-height: 1.15;
            color: #FFFDF9 !important;
            margin: 0 0 6px;
        }

        .fc-way-accent { color: #F4A26B; }

        .fc-way-sub {
            color: rgba(246, 243, 236, 0.82);
            font-size: 0.92rem;
            line-height: 1.55;
            margin: 0;
            max-width: 560px;
        }

        .fc-way-jump-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 13px;
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.16) 0%, rgba(255, 253, 249, 0.08) 100%);
            border: 1px solid rgba(255, 253, 249, 0.24);
            color: #FFFDF9 !important;
            font-family: var(--fc-sans);
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 6px 16px -6px rgba(0, 0, 0, 0.28), 0 3px 0 rgba(8, 22, 18, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.24);
            transition: transform 0.18s ease, background 0.18s ease;
            white-space: nowrap;
        }
        .fc-way-jump-btn:hover {
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.24) 0%, rgba(255, 253, 249, 0.12) 100%);
            transform: translateY(-2px);
        }

        .fc-way-dock-wrap {
            margin-top: -2.7rem;
            position: relative;
            z-index: 10;
        }

        .fc-way-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            width: 100%;
        }

        .fc-way-card {
            min-width: 0;
            width: 100%;
            background: linear-gradient(180deg, #FFFDF9 0%, #F4EFE5 100%);
            border: 1px solid #E5DDD0;
            border-radius: 20px;
            padding: 16px 17px;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            text-align: left;
            text-decoration: none !important;
            color: inherit;
            cursor: pointer;
            box-shadow:
                0 14px 30px -14px rgba(19, 42, 36, 0.2),
                0 4px 0 #DDD4C3,
                inset 0 1.5px 0 #FFFFFF;
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .fc-way-card:hover {
            transform: translateY(-4px);
            border-color: #CFC3AF;
            box-shadow:
                0 20px 36px -14px rgba(19, 42, 36, 0.26),
                0 6px 0 #D3C8B5,
                inset 0 1.5px 0 #FFFFFF;
            color: inherit;
        }
        .fc-way-card:active {
            transform: translateY(2px);
            box-shadow: 0 4px 10px -4px rgba(19, 42, 36, 0.16), 0 1px 0 #DDD4C3;
        }

        .fc-way-card-featured {
            background: linear-gradient(155deg, #DC763D 0%, #C25E28 100%);
            border-color: rgba(255, 255, 255, 0.24);
            color: #FFFDF9 !important;
            box-shadow:
                0 16px 34px -10px rgba(194, 94, 40, 0.45),
                0 4px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.32);
        }
        .fc-way-card-featured:hover {
            border-color: rgba(255, 255, 255, 0.36);
            box-shadow:
                0 22px 40px -12px rgba(194, 94, 40, 0.55),
                0 6px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.38);
            color: #FFFDF9 !important;
        }
        .fc-way-card-featured:active {
            box-shadow: 0 4px 10px -4px rgba(194, 94, 40, 0.45), 0 1px 0 #8E3F16;
        }

        .fc-way-card-top {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 12px;
        }

        .fc-way-icon-3d {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(155deg, #FFFFFF 0%, #ECE4D6 100%);
            border: 1px solid #FFFFFF;
            box-shadow: 0 5px 10px -4px rgba(28, 25, 23, 0.16), 0 2px 0 #D5C9B6, inset 0 1px 1px #FFFFFF;
        }
        .fc-way-icon-3d svg {
            width: 26px;
            height: 26px;
            display: block;
            filter: drop-shadow(0 1.5px 1.5px rgba(28, 25, 23, 0.14));
        }
        .fc-way-icon-3d.icon-featured {
            background: linear-gradient(155deg, rgba(255, 253, 249, 0.24) 0%, rgba(255, 253, 249, 0.1) 100%);
            border-color: rgba(255, 255, 255, 0.28);
            box-shadow: 0 5px 10px -4px rgba(100, 38, 10, 0.35), 0 2px 0 rgba(112, 46, 14, 0.55);
        }

        .fc-way-badge {
            font-size: 0.67rem;
            font-weight: 800;
            padding: 4px 9px;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .fc-way-badge.badge-emerald { background: #DCFCE7; color: #065F46; border: 1px solid #A7F3D0; }
        .fc-way-badge.badge-sand { background: #EFE9DC; color: #57534E; border: 1px solid #DDD4C3; }
        .fc-way-badge.badge-sky { background: #E0F2FE; color: #0369A1; border: 1px solid #BAE6FD; }
        .fc-way-badge.badge-featured { background: rgba(255, 253, 249, 0.22); color: #FFFDF9; border: 1px solid rgba(255, 253, 249, 0.34); }

        .fc-way-card-title {
            font-family: var(--fc-sans) !important;
            font-size: 1.02rem;
            font-weight: 800;
            color: #132A24;
            margin: 0 0 4px;
            line-height: 1.25;
        }
        .fc-way-card-featured .fc-way-card-title { color: #FFFDF9 !important; }

        .fc-way-card-desc {
            font-size: 0.79rem;
            color: #6B655D;
            line-height: 1.45;
            margin: 0 0 12px;
        }
        .fc-way-card-featured .fc-way-card-desc { color: rgba(255, 253, 249, 0.88); }

        .fc-way-card-cta {
            margin-top: auto;
            width: 100%;
            padding-top: 9px;
            border-top: 1px dashed #DFD6C5;
            font-family: var(--fc-sans);
            font-size: 0.77rem;
            font-weight: 800;
            color: #C25E28;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .fc-way-card-featured .fc-way-card-cta {
            border-top-color: rgba(255, 253, 249, 0.28);
            color: #FFFDF9;
        }

        .fc-way-subbar {
            margin-top: 14px;
            padding: 10px 16px;
            border-radius: 14px;
            background: rgba(255, 253, 249, 0.82);
            border: 1px solid #E5DDD0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #6B655D;
        }
        .fc-way-saran-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: var(--fc-sans);
            font-weight: 800;
            color: #132A24 !important;
            text-decoration: none;
        }
        .fc-way-saran-link i:first-child { color: #C25E28; }
        .fc-way-saran-link:hover { color: #C25E28 !important; }

        @media (max-width: 991.98px) {
            .fc-way-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }
        }

        @media (max-width: 575.98px) {
            .fc-way-hero {
                padding: 1.5rem 0 3.6rem;
            }
            .fc-way-jump-btn {
                display: none;
            }
            .fc-way-dock-wrap {
                margin-top: -2.4rem;
            }
            .fc-way-card {
                padding: 13px 12px;
                border-radius: 17px;
            }
            .fc-way-card-top {
                margin-bottom: 9px;
            }
            .fc-way-icon-3d {
                width: 36px;
                height: 36px;
                border-radius: 11px;
            }
            .fc-way-icon-3d svg {
                width: 22px;
                height: 22px;
            }
            .fc-way-badge {
                font-size: 0.62rem;
                padding: 3px 7px;
            }
            .fc-way-card-title {
                font-size: 0.9rem;
            }
            .fc-way-card-desc {
                font-size: 0.72rem;
                margin-bottom: 9px;
            }
            .fc-way-card-cta {
                font-size: 0.7rem;
                padding-top: 7px;
            }
            .fc-way-subbar {
                padding: 9px 12px;
                font-size: 0.74rem;
            }
        }

        .fc-section { padding: 68px 0; }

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

        .fc-kicker-light { color: #E8A674; }

        .fc-heading {
            font-family: var(--fc-serif) !important;
            font-weight: 700;
            font-size: clamp(1.65rem, 2.8vw, 2.25rem);
            line-height: 1.2;
            letter-spacing: -0.02em;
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

        /* 2. KEGIATAN PAKUAN FOOD COURT */
        .fc-activities-section {
            background: var(--fc-surface);
            border-bottom: 1px solid var(--fc-border);
        }

        .fc-activity-card {
            background: var(--fc-ground);
            border: 1px solid var(--fc-border);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .fc-activity-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 30px -16px rgba(28, 25, 23, 0.18);
        }

        .fc-activity-media {
            position: relative;
            aspect-ratio: 16 / 10;
            overflow: hidden;
            background: var(--fc-surface-muted);
        }

        .fc-activity-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }

        .fc-activity-card:hover .fc-activity-media img {
            transform: scale(1.04);
        }

        .fc-activity-tag {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(19, 42, 36, 0.88);
            color: #FFFDF9;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.02em;
        }

        .fc-activity-body { padding: 20px 22px 22px; }

        .fc-activity-title {
            font-family: var(--fc-serif) !important;
            font-size: 1.24rem;
            font-weight: 700;
            color: var(--fc-ink);
            line-height: 1.3;
            margin-bottom: 8px;
        }

        .fc-activity-desc {
            font-size: 0.88rem;
            line-height: 1.6;
            color: var(--fc-ink-soft);
        }

        .fc-schedule-wrap {
            padding-top: 28px;
            border-top: 1px solid var(--fc-border);
        }

        .fc-schedule-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .fc-schedule-title {
            font-family: var(--fc-serif) !important;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--fc-ink);
            margin: 0;
        }

        .fc-schedule-count {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--fc-ink-soft);
        }

        .fc-schedule-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            background: var(--fc-ground);
            border: 1px solid var(--fc-border);
            border-radius: 14px;
        }

        .fc-schedule-date {
            flex-shrink: 0;
            width: 64px;
            padding: 10px 6px;
            text-align: center;
            background: var(--fc-espresso);
            color: #FFFDF9;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
        }

        .fc-schedule-day { font-size: 1.25rem; font-weight: 800; line-height: 1.1; }
        .fc-schedule-month { font-size: 0.68rem; font-weight: 600; opacity: 0.85; margin-top: 2px; }
        .fc-schedule-info { min-width: 0; }
        .fc-schedule-origin { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--fc-terracotta); }
        .fc-schedule-name { font-size: 0.94rem; font-weight: 800; color: var(--fc-ink); margin: 2px 0 3px; }
        .fc-schedule-time { font-size: 0.78rem; color: var(--fc-ink-soft); }

        /* 3. SUASANA ASLI & INFORMASI KUNJUNGAN */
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

        .fc-video-ratio { position: relative; aspect-ratio: 16 / 10; }
        .fc-video-el { width: 100%; height: 100%; object-fit: cover; display: block; }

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

        .fc-sound-btn:hover { background: rgba(28, 25, 23, 0.9); }

        .fc-body-copy { font-size: 0.95rem; line-height: 1.65; color: var(--fc-ink-soft); }
        .fc-info-list { margin: 0; border-top: 1px solid var(--fc-border); }

        .fc-info-row {
            display: grid;
            grid-template-columns: 138px 1fr;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--fc-border);
            font-size: 0.86rem;
        }

        .fc-info-row dt { font-weight: 700; color: var(--fc-ink); }
        .fc-info-row dd { margin: 0; color: var(--fc-ink-soft); }

        /* 4. MITRA BRAND */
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

        .fc-partners-track:hover { animation-play-state: paused; }

        .fc-partner-logo img {
            height: 36px;
            width: auto;
            object-fit: contain;
            filter: grayscale(100%);
            opacity: 0.68;
            transition: filter 0.2s ease, opacity 0.2s ease;
        }

        .fc-partner-logo:hover img { filter: grayscale(0%); opacity: 1; }

        @keyframes fcPartnerScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* 5. KEMITRAAN & KERJASAMA (TACTILE SOFT-3D) */
        .fc-partner-cta-section { background: var(--fc-ground); }

        .fc-alert {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px 20px;
            border-radius: 18px;
            font-size: 0.88rem;
        }
        .fc-alert-success {
            background: linear-gradient(180deg, #F0FDF4 0%, #DCFCE7 100%);
            border: 1px solid #86EFAC;
            color: #14533C;
            box-shadow: 0 10px 22px -12px rgba(5, 150, 105, 0.25), 0 3px 0 #86EFAC;
        }
        .fc-alert-danger {
            background: linear-gradient(180deg, #FEF2F2 0%, #FEE2E2 100%);
            border: 1px solid #FECACA;
            color: #991B1B;
            box-shadow: 0 10px 22px -12px rgba(220, 38, 38, 0.22), 0 3px 0 #FCA5A5;
        }
        .fc-alert-puck {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            color: #FFFDF9;
            flex-shrink: 0;
        }
        .fc-alert-puck-ok { background: linear-gradient(155deg, #34D399 0%, #059669 100%); box-shadow: 0 3px 0 #065F46; }
        .fc-alert-puck-err { background: linear-gradient(155deg, #F87171 0%, #DC2626 100%); box-shadow: 0 3px 0 #991B1B; }

        .fc-dark-band {
            position: relative;
            overflow: hidden;
            background: linear-gradient(148deg, #132A24 0%, #1C3E35 58%, #10241F 100%);
            color: #FFFDF9;
            border: 1px solid rgba(255, 253, 249, 0.14);
            border-radius: 26px;
            padding: 40px 42px;
            box-shadow:
                0 24px 48px -18px rgba(19, 42, 36, 0.42),
                0 6px 0 #0A1A16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.16);
        }

        .fc-dark-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 253, 249, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 253, 249, 0.04) 1px, transparent 1px);
            background-size: 34px 34px;
            mask-image: radial-gradient(ellipse at 70% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse at 70% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            pointer-events: none;
        }

        .fc-dark-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 253, 249, 0.1);
            border: 1px solid rgba(255, 253, 249, 0.18);
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.09em;
            color: #F4EFE6;
            margin-bottom: 14px;
        }
        .fc-dark-eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #F5A36A;
            box-shadow: 0 0 0 4px rgba(245, 163, 106, 0.24);
        }

        .fc-dark-heading {
            font-family: var(--fc-sans) !important;
            font-size: clamp(1.65rem, 2.9vw, 2.3rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.18;
            color: #FFFDF9 !important;
            margin-bottom: 12px;
        }
        .fc-dark-accent { color: #F4A26B; }

        .fc-dark-copy {
            font-size: 0.94rem;
            line-height: 1.65;
            color: rgba(246, 243, 236, 0.82);
            max-width: 530px;
            margin-bottom: 0;
        }

        .fc-mini-flow-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .fc-mini-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px 5px 6px;
            border-radius: 999px;
            background: rgba(255, 253, 249, 0.08);
            border: 1px solid rgba(255, 253, 249, 0.15);
            font-size: 0.74rem;
            font-weight: 700;
            color: #F4EFE6;
        }
        .fc-mini-pill .mini-num {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: linear-gradient(155deg, #F5A36A 0%, #C25E28 100%);
            color: #FFFDF9;
            font-size: 0.68rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 0 #8E3F16;
        }

        .fc-btn-terracotta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 22px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 14px;
            background: linear-gradient(180deg, #DC763D 0%, #C25E28 100%);
            color: #FFFDF9 !important;
            font-family: var(--fc-sans);
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow:
                0 10px 22px -6px rgba(194, 94, 40, 0.55),
                0 4px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.32);
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.18s ease;
        }
        .fc-btn-terracotta:hover {
            transform: translateY(-2px);
            box-shadow:
                0 14px 26px -6px rgba(194, 94, 40, 0.62),
                0 6px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.36);
        }
        .fc-btn-terracotta:active {
            transform: translateY(2px);
            box-shadow: 0 4px 10px -4px rgba(194, 94, 40, 0.45), 0 1px 0 #8E3F16;
        }

        .fc-btn-ghost-light {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 14px;
            border: 1px solid rgba(255, 253, 249, 0.24);
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.16) 0%, rgba(255, 253, 249, 0.08) 100%);
            color: #FFFDF9 !important;
            font-family: var(--fc-sans);
            font-size: 0.89rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow:
                0 8px 18px -6px rgba(0, 0, 0, 0.28),
                0 4px 0 rgba(8, 22, 18, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.24);
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.18s ease;
        }
        .fc-btn-ghost-light:hover {
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.24) 0%, rgba(255, 253, 249, 0.12) 100%);
            transform: translateY(-2px);
        }
        .fc-btn-ghost-light:active {
            transform: translateY(2px);
        }

        .fc-sponsor-panel {
            background: linear-gradient(165deg, rgba(255, 253, 249, 0.12) 0%, rgba(12, 29, 24, 0.62) 100%);
            border: 1px solid rgba(255, 253, 249, 0.18);
            border-radius: 20px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow:
                0 16px 32px -14px rgba(5, 16, 13, 0.55),
                0 5px 0 rgba(8, 22, 18, 0.6),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.2);
        }
        .fc-sponsor-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(244, 162, 107, 0.18);
            border: 1px solid rgba(244, 162, 107, 0.34);
            color: #F8C49E;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.07em;
            text-transform: uppercase;
        }
        .fc-sponsor-icon-3d {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(155deg, rgba(255, 253, 249, 0.18) 0%, rgba(255, 253, 249, 0.08) 100%);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow: 0 5px 10px -4px rgba(0, 0, 0, 0.35), 0 2px 0 rgba(6, 17, 14, 0.5);
        }

        .fc-sponsor-title {
            font-family: var(--fc-sans) !important;
            font-size: 1.18rem;
            font-weight: 800;
            color: #FFFDF9 !important;
            margin-bottom: 8px;
        }

        .fc-sponsor-copy {
            font-size: 0.87rem;
            line-height: 1.6;
            color: rgba(246, 243, 236, 0.78);
            margin-bottom: 18px;
        }

        .fc-btn-wa-3d {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 13px;
            background: linear-gradient(180deg, #229A63 0%, #187C4E 100%);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #FFFDF9 !important;
            font-family: var(--fc-sans);
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 8px 18px -6px rgba(24, 124, 78, 0.45), 0 3.5px 0 #105535, inset 0 1px 0 rgba(255, 255, 255, 0.28);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .fc-btn-wa-3d:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px -6px rgba(24, 124, 78, 0.55), 0 5px 0 #105535;
        }
        .fc-btn-wa-3d:active {
            transform: translateY(1px);
            box-shadow: 0 2px 6px rgba(24, 124, 78, 0.4), 0 1px 0 #105535;
        }

        /* ══════════════ MODAL FORMULIR PROPOSAL (TACTILE SOFT-3D) ══════════════ */
        .fc-modal-content {
            border-radius: 24px !important;
            border: 1px solid #DFD6C5 !important;
            background: #F6F3EC;
            box-shadow: 0 28px 64px -16px rgba(10, 26, 22, 0.45);
        }

        .fc-modal-header-3d {
            background: linear-gradient(148deg, #132A24 0%, #1C3E35 100%);
            border-bottom: 1px solid rgba(255, 253, 249, 0.12);
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .fc-modal-icon-3d {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(155deg, rgba(255, 253, 249, 0.2) 0%, rgba(255, 253, 249, 0.08) 100%);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow: 0 6px 14px -4px rgba(0, 0, 0, 0.35), 0 2px 0 rgba(6, 17, 14, 0.5);
        }

        .fc-modal-eyebrow {
            display: block;
            color: #F4A26B;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.11em;
            margin-bottom: 2px;
        }

        .fc-modal-close-3d {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: rgba(255, 253, 249, 0.12);
            border: 1px solid rgba(255, 253, 249, 0.22);
            color: #FFFDF9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            cursor: pointer;
            transition: background 0.16s ease, transform 0.16s ease;
        }
        .fc-modal-close-3d:hover {
            background: rgba(255, 253, 249, 0.24);
            transform: scale(1.04);
        }

        .fc-modal-body-3d {
            padding: 20px 22px 22px;
            background: #F6F3EC;
        }

        .fc-form-step-card {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border: 1px solid #E5DDD0;
            border-radius: 19px;
            padding: 18px 20px;
            box-shadow:
                0 10px 22px -12px rgba(19, 42, 36, 0.14),
                0 3px 0 #DFD6C5,
                inset 0 1.5px 0 #FFFFFF;
        }

        .fc-step-card-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 1px solid #EAE2D4;
        }

        .fc-step-puck {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: var(--fc-sans);
            font-weight: 800;
            font-size: 0.88rem;
            color: #FFFDF9;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow: inset 0 1.5px 0 rgba(255, 255, 255, 0.35);
        }
        .fc-puck-1 { background: linear-gradient(155deg, #214B40 0%, #132A24 100%); box-shadow: 0 3px 0 #091814; }
        .fc-puck-2 { background: linear-gradient(155deg, #E07A42 0%, #C25E28 100%); box-shadow: 0 3px 0 #8E3F16; }
        .fc-puck-3 { background: linear-gradient(155deg, #34D399 0%, #059669 100%); box-shadow: 0 3px 0 #065F46; }
        .fc-puck-sec { background: linear-gradient(155deg, #214B40 0%, #132A24 100%); box-shadow: 0 3px 0 #091814; font-size: 0.95rem; }

        .fc-form-section-title {
            font-family: var(--fc-sans);
            font-size: 0.92rem;
            font-weight: 800;
            color: #132A24;
            letter-spacing: -0.01em;
        }
        .fc-step-sub {
            display: block;
            font-size: 0.76rem;
            color: #6B655D;
        }

        .form-label-clean {
            font-size: 0.81rem;
            font-weight: 700;
            color: #292524;
            margin-bottom: 5px;
            display: block;
        }

        .form-control-clean,
        .form-select-clean {
            width: 100%;
            padding: 10px 13px;
            background: #FFFFFF;
            border: 1.5px solid #DED6C6;
            border-radius: 12px;
            font-size: 0.87rem;
            font-weight: 600;
            color: #1C1917;
            box-shadow: inset 0 2px 4px rgba(28, 25, 23, 0.04);
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .form-control-clean:focus,
        .form-select-clean:focus {
            outline: none;
            border-color: #132A24;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(19, 42, 36, 0.1);
        }

        .fc-btn-add-menu-3d {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 10px;
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE9DC 100%);
            border: 1px solid #D8CEBC;
            color: #132A24;
            font-family: var(--fc-sans);
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 2.5px 0 #CFC4B0, inset 0 1px 0 #FFFFFF;
            transition: transform 0.15s ease, background 0.15s ease, color 0.15s ease;
        }
        .fc-btn-add-menu-3d:hover {
            background: #132A24;
            border-color: #132A24;
            color: #FFFDF9;
            transform: translateY(-1px);
        }
        .fc-btn-add-menu-3d:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #CFC4B0;
        }

        .fc-security-card-3d {
            background: linear-gradient(180deg, #F0FDF4 0%, #E7F7EE 100%);
            border: 1px solid #B7E4C7;
            border-radius: 18px;
            padding: 15px 18px;
            box-shadow: 0 3px 0 #B7E4C7, inset 0 1px 0 #FFFFFF;
        }

        .fc-modal-footer-bar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid #E4DCCD;
        }

        .fc-btn-cancel-3d {
            padding: 11px 18px;
            border-radius: 13px;
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE9DC 100%);
            border: 1px solid #D8CEBC;
            color: #44403C;
            font-family: var(--fc-sans);
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 3px 0 #CFC4B0, inset 0 1px 0 #FFFFFF;
            transition: transform 0.15s ease;
        }
        .fc-btn-cancel-3d:hover {
            transform: translateY(-1px);
            color: #132A24;
        }
        .fc-btn-cancel-3d:active {
            transform: translateY(1px);
        }

        /* Single Floating WhatsApp Button & Meja Bar */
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

        .fc-wa-float:hover { background: #167347; transform: translateY(-2px); }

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

        .meja-active-dot { width: 9px; height: 9px; background: #10B981; border-radius: 50%; }

        /* =====================================================================
           OPSI B: MODAL SAMBUTAN PILIHAN TUJUAN (TACTILE SOFT-3D)
           ===================================================================== */
        .fc-welcome-dialog {
            max-width: 500px;
        }

        .fc-welcome-modal {
            border-radius: 26px !important;
            border: 1px solid rgba(19, 42, 36, 0.14) !important;
            box-shadow: 0 28px 60px -16px rgba(10, 24, 20, 0.45), 0 5px 0 #CFC4B0 !important;
        }

        .fc-welcome-header {
            position: relative;
            padding: 20px 22px 18px;
            background:
                radial-gradient(circle at 88% 12%, rgba(244, 162, 107, 0.24) 0%, transparent 48%),
                linear-gradient(148deg, #132A24 0%, #1C3E35 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .fc-welcome-brand-chip {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 999px;
            background: linear-gradient(180deg, #FFFDF9 0%, #F3EDE0 100%);
            border: 1px solid rgba(255, 255, 255, 0.65);
            box-shadow: 0 3px 0 rgba(9, 24, 20, 0.45), inset 0 1px 0 #FFFFFF;
        }

        .fc-welcome-brand-chip img {
            height: 25px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .fc-welcome-title {
            font-family: var(--fc-sans);
            font-size: clamp(1.26rem, 3vw, 1.5rem);
            font-weight: 800;
            color: #FFFDF9;
            letter-spacing: -0.025em;
            line-height: 1.2;
        }

        .fc-welcome-sub {
            font-size: 0.83rem;
            color: rgba(246, 243, 236, 0.82);
            line-height: 1.45;
        }

        .fc-welcome-body {
            background: #F6F3EC;
            padding: 18px 20px 20px;
        }

        .fc-welcome-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            width: 100%;
        }

        .fc-wel-tile {
            min-width: 0;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            text-align: left;
            padding: 13px 14px;
            border-radius: 17px;
            background: linear-gradient(180deg, #FFFDF9 0%, #F4EFE5 100%);
            border: 1px solid #E2D9C8;
            box-shadow:
                0 3.5px 0 #DDD4C3,
                0 10px 18px -12px rgba(19, 42, 36, 0.16),
                inset 0 1.5px 0 #FFFFFF;
            text-decoration: none !important;
            color: #132A24;
            cursor: pointer;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }

        .fc-wel-tile:hover {
            transform: translateY(-2px);
            border-color: #C9BDAA;
            color: #132A24;
            box-shadow:
                0 5.5px 0 #D5CBB7,
                0 14px 22px -12px rgba(19, 42, 36, 0.22),
                inset 0 1.5px 0 #FFFFFF;
        }

        .fc-wel-tile:active {
            transform: translateY(1.5px);
            box-shadow: 0 1.5px 0 #DDD4C3, inset 0 1px 0 #FFFFFF;
        }

        .fc-wel-tile.fc-wel-featured {
            background: linear-gradient(155deg, #DF763D 0%, #C25E28 100%);
            border-color: rgba(255, 255, 255, 0.24);
            color: #FFFDF9;
            box-shadow:
                0 3.5px 0 #8E3F16,
                0 12px 22px -10px rgba(194, 94, 40, 0.42),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.28);
        }

        .fc-wel-tile.fc-wel-featured:hover {
            color: #FFFDF9;
            border-color: rgba(255, 255, 255, 0.36);
            box-shadow:
                0 5.5px 0 #8E3F16,
                0 16px 26px -10px rgba(194, 94, 40, 0.5),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.32);
        }

        .fc-wel-tile.fc-wel-featured:active {
            transform: translateY(1.5px);
            box-shadow: 0 1.5px 0 #8E3F16, inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .fc-wel-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin-bottom: 10px;
            min-width: 0;
        }

        .fc-wel-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE8DB 100%);
            border: 1px solid #E3DAC9;
            box-shadow: 0 2.5px 0 #D9CEBA, inset 0 1px 0 #FFFFFF;
        }

        .fc-wel-icon.icon-featured {
            background: rgba(255, 253, 249, 0.18);
            border-color: rgba(255, 255, 255, 0.28);
            box-shadow: 0 2.5px 0 rgba(122, 50, 14, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .fc-wel-arrow {
            color: #9A8F7E;
            font-size: 0.92rem;
            flex-shrink: 0;
            transition: transform 0.16s ease, color 0.16s ease;
        }

        .fc-wel-tile:hover .fc-wel-arrow {
            transform: translateX(2px);
            color: #132A24;
        }

        .fc-wel-featured .fc-wel-arrow {
            color: rgba(255, 253, 249, 0.86);
        }

        .fc-wel-featured:hover .fc-wel-arrow {
            color: #FFFDF9;
            transform: translate(2px, -2px);
        }

        .fc-wel-title {
            display: block;
            font-family: var(--fc-sans);
            font-size: 0.9rem;
            font-weight: 800;
            color: #132A24;
            line-height: 1.25;
            margin-bottom: 2px;
            overflow-wrap: anywhere;
        }

        .fc-wel-featured .fc-wel-title {
            color: #FFFDF9;
        }

        .fc-wel-desc {
            display: block;
            font-size: 0.74rem;
            font-weight: 600;
            color: #6B655D;
            line-height: 1.3;
        }

        .fc-wel-featured .fc-wel-desc {
            color: rgba(255, 247, 239, 0.88);
        }

        .fc-wel-saran-row {
            margin-top: 10px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 14px;
            background: linear-gradient(180deg, #FFFDF9 0%, #F4EFE5 100%);
            border: 1px solid #E2D9C8;
            box-shadow: 0 2.5px 0 #DDD4C3, inset 0 1px 0 #FFFFFF;
            color: #132A24;
            font-family: var(--fc-sans);
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none !important;
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .fc-wel-saran-row:hover {
            transform: translateY(-1.5px);
            border-color: #C9BDAA;
            color: #132A24;
            box-shadow: 0 4px 0 #D5CBB7, inset 0 1px 0 #FFFFFF;
        }

        .fc-wel-saran-row:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #DDD4C3;
        }

        .fc-wel-skip-btn {
            margin-top: 10px;
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 14px;
            background: linear-gradient(155deg, #1E443A 0%, #132A24 100%);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow:
                0 3px 0 #091814,
                0 10px 18px -10px rgba(19, 42, 36, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.18);
            color: #FFFDF9;
            font-family: var(--fc-sans);
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .fc-wel-skip-btn:hover {
            transform: translateY(-1.5px);
            box-shadow:
                0 4.5px 0 #091814,
                0 14px 22px -10px rgba(19, 42, 36, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .fc-wel-skip-btn:active {
            transform: translateY(1.5px);
            box-shadow: 0 1.5px 0 #091814;
        }

        @media (max-width: 991.98px) {
            .fc-dark-band { padding: 28px 24px; }
        }

        @media (max-width: 767.98px) {
            .fc-section { padding: 48px 0; }
            .fc-info-row { grid-template-columns: 1fr; gap: 2px; }
            .fc-dark-band { padding: 24px 18px; border-radius: 20px; }
            .fc-sponsor-panel { padding: 18px; border-radius: 16px; }
            .fc-modal-header-3d { padding: 14px 16px; }
            .fc-modal-body-3d { padding: 14px 14px 18px; }
            .fc-form-step-card { padding: 15px 14px; border-radius: 16px; }
            .fc-modal-footer-bar { justify-content: stretch; }
            .fc-modal-footer-bar > button { flex: 1 1 auto; }
            .fc-wa-float {
                right: 16px;
                bottom: calc(164px + env(safe-area-inset-bottom, 0px));
                width: 44px;
                height: 44px;
                font-size: 1.2rem;
            }
            .floating-meja-bar { bottom: calc(92px + env(safe-area-inset-bottom, 0px)); }
        }

        @media (max-width: 575.98px) {
            .fc-welcome-dialog { margin: 0.75rem auto; max-width: calc(100% - 1.5rem); }
            .fc-welcome-header { padding: 16px 16px 14px; }
            .fc-welcome-body { padding: 14px 14px 16px; }
            .fc-welcome-grid { gap: 8px; }
            .fc-wel-tile { padding: 11px 11px; border-radius: 15px; }
            .fc-wel-icon { width: 35px; height: 35px; border-radius: 10px; }
            .fc-wel-icon svg { width: 20px; height: 20px; }
            .fc-wel-top { margin-bottom: 8px; }
            .fc-wel-title { font-size: 0.84rem; }
            .fc-wel-desc { font-size: 0.71rem; }
            .fc-wel-saran-row { padding: 10px 12px; font-size: 0.78rem; }
            .fc-wel-skip-btn { padding: 10px 14px; font-size: 0.8rem; }
        }
    </style>
    @endpush

    <script>
        const WELCOME_INTENT_KEY = 'pfc_welcome_intent_seen';

        function markWelcomeIntentSeen() {
            try {
                sessionStorage.setItem(WELCOME_INTENT_KEY, '1');
            } catch (e) {}
        }

        function openProposalFromWelcome() {
            markWelcomeIntentSeen();
            const welcomeEl = document.getElementById('welcomeIntentModal');
            const proposalEl = document.getElementById('modalFormulirProposal');
            if (welcomeEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(welcomeEl).hide();
            }
            if (proposalEl && typeof bootstrap !== 'undefined') {
                setTimeout(function() {
                    bootstrap.Modal.getOrCreateInstance(proposalEl).show();
                }, 240);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const welcomeEl = document.getElementById('welcomeIntentModal');
            if (welcomeEl) {
                welcomeEl.addEventListener('hidden.bs.modal', markWelcomeIntentSeen);
            }

            @if (!session('success') && !$errors->any())
                let hasSeenWelcome = false;
                try {
                    hasSeenWelcome = sessionStorage.getItem(WELCOME_INTENT_KEY) === '1';
                } catch (e) {}

                const skipWelcomeHashes = ['#form-proposal', '#denah-3d-section', '#advertising'];
                if (welcomeEl && !hasSeenWelcome && !skipWelcomeHashes.includes(window.location.hash) && typeof bootstrap !== 'undefined') {
                    setTimeout(function() {
                        bootstrap.Modal.getOrCreateInstance(welcomeEl).show();
                    }, 350);
                }
            @endif
        });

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
@endsection
