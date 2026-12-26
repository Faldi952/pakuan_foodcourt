@extends('landing.layout')
@section('title', 'Pakuan Food Court — Denah 3D Interaktif & Kegiatan di Bogor')

@section('content')
@php
    $eventsList = $upcomingEvents ?? collect([]);
@endphp

    {{-- =====================================================================
         1. DENAH 3D INTERAKTIF (IDENTIK DENGAN HALAMAN INFO SEWA)
         ===================================================================== --}}
    @include('landing.partials.denah_3d_viewer', [
        'mapSlotsData' => $mapSlotsData ?? [],
        'floorPlanData' => $floorPlanData ?? [],
        'totalAvailable' => $totalAvailable ?? 0,
        'openProposalModal' => true,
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
         5. KEMITRAAN STAN & KERJASAMA BRAND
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
         MODAL FORMULIR PENGAJUAN PROPOSAL (DENGAN PENGAMAN ANTI-SPAM)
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
                        {{-- Anti-Bot Honeypot & Timestamp Token --}}
                        <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                            <label for="proposal_website_url">Website</label>
                            <input type="text" name="website_url" id="proposal_website_url" tabindex="-1" autocomplete="off" value="">
                        </div>
                        <input type="hidden" name="_form_started_at" value="{{ $proposalGuard['started_at'] ?? '' }}">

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
                                <label for="file_proposal" class="form-label-clean">Upload Berkas Proposal (PDF/DOC) <span class="text-muted fw-normal">(Opsional, Maks 5MB)</span></label>
                                <input type="file" name="file_proposal" id="file_proposal" class="form-control-clean" accept=".pdf,.doc,.docx">
                            </div>
                        </div>

                        {{-- Section 4: Verifikasi Keamanan Anti-Spam --}}
                        <div class="mb-4 p-3 rounded-3" style="background: #FAF8F4; border: 1px solid #E4DDD0;">
                            <div class="row align-items-center g-2">
                                <div class="col-md-7">
                                    <label for="proposal_captcha_answer" class="form-label-clean mb-1">
                                        <i class="bi bi-shield-lock-fill me-1" style="color: #132A24;"></i>
                                        Verifikasi Keamanan: Berapa hasil <strong>{{ $proposalGuard['question'] ?? '3 + 4' }}</strong>? <span class="text-danger">*</span>
                                    </label>
                                    <small class="text-muted d-block">Untuk mencegah pengiriman otomatis (spam bot).</small>
                                </div>
                                <div class="col-md-5">
                                    <input type="number" name="captcha_answer" id="proposal_captcha_answer"
                                        class="form-control-clean" placeholder="Masukkan angka hasil"
                                        inputmode="numeric" autocomplete="off" required>
                                </div>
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

        /* 5. KEMITRAAN & KERJASAMA */
        .fc-partner-cta-section { background: var(--fc-ground); }

        .fc-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 12px;
            font-size: 0.88rem;
        }

        .fc-alert-success { background: #EAF6F0; border: 1px solid #B6E1CC; color: #14533C; }
        .fc-alert-danger { background: #FDF0EE; border: 1px solid #F5C2BA; color: #991B1B; }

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

        .fc-btn-terracotta:hover { background: var(--fc-terracotta-dark); transform: translateY(-1px); }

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

        .fc-wa-inline-link:hover { color: #FFFDF9 !important; }

        /* Modal Form */
        .fc-modal-content { border-radius: 16px !important; }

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

        @media (max-width: 991.98px) {
            .fc-dark-band { padding: 28px 24px; }
        }

        @media (max-width: 767.98px) {
            .fc-section { padding: 48px 0; }
            .fc-info-row { grid-template-columns: 1fr; gap: 2px; }
            .fc-wa-float {
                right: 16px;
                bottom: calc(164px + env(safe-area-inset-bottom, 0px));
                width: 44px;
                height: 44px;
                font-size: 1.2rem;
            }
            .floating-meja-bar { bottom: calc(92px + env(safe-area-inset-bottom, 0px)); }
        }
    </style>
    @endpush

    <script>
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
