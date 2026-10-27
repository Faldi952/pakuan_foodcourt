@extends('landing.layout')
@section('title', 'Proposal & Kemitraan Tracker - Pakuan Food Court')

@section('content')
    @php
        $countBelum = $belumDiproses->count();
        $countSeleksi = $dalamSeleksi->count();
        $countSetuju = $disetujui->count();
        $countTolak = $ditolak->count();
        $totalProposal = $countBelum + $countSeleksi + $countSetuju + $countTolak;

        $noHp = '6281398082771';
        $pesanWa = 'Halo Admin, saya ingin menanyakan perihal syarat dan ketentuan pengajuan proposal tenant di Pakuan Food Court.';
        $linkWa = 'https://wa.me/' . $noHp . '?text=' . urlencode($pesanWa);
    @endphp

    <div class="proposal-showcase-page">
        {{-- ══════════════ HERO SHOWCASE BANNER ══════════════ --}}
        <section class="proposal-hero-section">
            <div class="proposal-hero-orb orb-1"></div>
            <div class="proposal-hero-orb orb-2"></div>
            <div class="container position-relative" style="z-index: 2;">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="proposal-hero-pill">
                            <span class="pulse-dot"></span>
                            <span>TRANSPARANSI SELEKSI KEMITRAAN</span>
                        </div>
                        <h1 class="proposal-hero-title">
                            Lacak Progres <span class="text-highlight-warm">Proposal Tenant</span> secara Real-Time
                        </h1>
                        <p class="proposal-hero-desc">
                            Pantau antrean evaluasi proposal kuliner Anda mulai dari tahap verifikasi berkas, kurasi manajemen, hingga persetujuan penempatan kios di Pakuan Food Court.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="{{ route('home') }}#form-proposal" class="btn-hero-primary">
                                <i class="bi bi-file-earmark-plus-fill me-2"></i> Ajukan Proposal Baru
                            </a>
                            <a href="{{ route('info.sewa') }}#denah-3d-section" class="btn-hero-outline">
                                <i class="bi bi-box-fill me-2"></i> Cek Kios di Denah 3D
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        {{-- Alur Seleksi Glass Card --}}
                        <div class="proposal-flow-card">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge rounded-pill px-3 py-2 fw-bold" style="background: rgba(255,255,255,0.16); color: #fff; font-size: 0.75rem;">
                                    <i class="bi bi-signpost-split-fill me-1"></i> Sistem Waiting List
                                </span>
                                <span class="text-white-50 small fw-semibold">3 Tahap Kurasi</span>
                            </div>
                            <div class="flow-step-item">
                                <div class="flow-step-num" style="background: rgba(56, 189, 248, 0.25); color: #7dd3fc;">1</div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-white" style="font-size: 0.92rem;">Registrasi & Antrean</h6>
                                    <small class="text-white-50">Proposal masuk ke daftar tunggu sesuai kategori & slot.</small>
                                </div>
                            </div>
                            <div class="flow-step-item">
                                <div class="flow-step-num" style="background: rgba(251, 191, 36, 0.25); color: #fde68a;">2</div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-white" style="font-size: 0.92rem;">Seleksi SPV, MO & GM</h6>
                                    <small class="text-white-50">Penilaian menu, keunikan konsep, dan kecocokan harga.</small>
                                </div>
                            </div>
                            <div class="flow-step-item mb-0">
                                <div class="flow-step-num" style="background: rgba(16, 185, 129, 0.28); color: #6ee7b7;">3</div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-white" style="font-size: 0.92rem;">Persetujuan & Kontrak</h6>
                                    <small class="text-white-50">Penjadwalan food testing & penempatan booth.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ══════════════ FLOATING SUMMARY DOCK ══════════════ --}}
        <div class="container proposal-dock-container">
            <div class="proposal-summary-dock">
                <button type="button" class="dock-stat-item active" onclick="switchStatusTab('all', this)">
                    <div class="dock-stat-icon" style="background: rgba(81, 22, 208, 0.1); color: #5116d0;">
                        <i class="bi bi-collection-fill"></i>
                    </div>
                    <div>
                        <div class="dock-stat-num">{{ $totalProposal }}</div>
                        <div class="dock-stat-label">Total Proposal</div>
                    </div>
                </button>

                <button type="button" class="dock-stat-item" onclick="switchStatusTab('belum', this)">
                    <div class="dock-stat-icon" style="background: rgba(2, 132, 199, 0.12); color: #0284c7;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <div class="dock-stat-num">{{ $countBelum }}</div>
                        <div class="dock-stat-label">Belum Diproses</div>
                    </div>
                </button>

                <button type="button" class="dock-stat-item" onclick="switchStatusTab('seleksi', this)">
                    <div class="dock-stat-icon" style="background: rgba(217, 119, 6, 0.12); color: #d97706;">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div>
                        <div class="dock-stat-num">{{ $countSeleksi }}</div>
                        <div class="dock-stat-label">Dalam Seleksi</div>
                    </div>
                </button>

                <button type="button" class="dock-stat-item" onclick="switchStatusTab('disetujui', this)">
                    <div class="dock-stat-icon" style="background: rgba(5, 150, 105, 0.12); color: #059669;">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                    <div>
                        <div class="dock-stat-num">{{ $countSetuju }}</div>
                        <div class="dock-stat-label">Disetujui</div>
                    </div>
                </button>

                <button type="button" class="dock-stat-item" onclick="switchStatusTab('ditolak', this)">
                    <div class="dock-stat-icon" style="background: rgba(220, 38, 38, 0.12); color: #dc2626;">
                        <i class="bi bi-x-octagon-fill"></i>
                    </div>
                    <div>
                        <div class="dock-stat-num">{{ $countTolak }}</div>
                        <div class="dock-stat-label">Ditolak</div>
                    </div>
                </button>
            </div>
        </div>

        <div class="container pb-5">
            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="alert border-0 shadow-sm p-4 rounded-4 mb-4" style="background: #ecfdf5; border-left: 5px solid #10b981 !important;">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-success fs-3"></i>
                        <div>
                            <h6 class="fw-bold mb-1 text-success">Proposal Berhasil Terkirim!</h6>
                            <p class="mb-0 small" style="color: #065f46;">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ══════════════ FILTER & SEARCH CONTROL BAR ══════════════ --}}
            <div class="proposal-control-card mb-4">
                <div class="proposal-control-heading">
                    <div>
                        <span class="proposal-eyebrow">TEMUKAN PROPOSAL</span>
                        <h2>Pelacakan status kemitraan</h2>
                        <p>Cari berdasarkan nama, brand, kategori usaha, atau lokasi kios.</p>
                    </div>
                    <div class="proposal-live-result" id="proposalLiveResult" aria-live="polite">
                        <i class="bi bi-list-check"></i>
                        <span><strong>{{ $totalProposal }}</strong> proposal ditampilkan</span>
                    </div>
                </div>
                <form action="" method="GET" id="proposalFilterForm" onsubmit="event.preventDefault(); filterProposals();">
                    <div class="row g-3 align-items-center">
                        {{-- Live Search --}}
                        <div class="col-lg-5">
                            <div class="prop-input-box">
                                <i class="bi bi-search prop-input-icon"></i>
                                <input type="text" name="search" id="proposalSearch" class="prop-input-field"
                                    placeholder="Cari nama brand, pengaju, kategori..."
                                    value="{{ request('search') }}" oninput="filterProposals()">
                                @if(request('search'))
                                    <button type="button" class="btn btn-sm text-muted border-0" onclick="document.getElementById('proposalSearch').value=''; filterProposals();">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                @endif
                            </div>
                        </div>

                        {{-- Filter Jenis Usaha --}}
                        <div class="col-md-4 col-lg-3">
                            <div class="prop-input-box">
                                <i class="bi bi-shop prop-input-icon"></i>
                                <select name="jenis" id="filterJenis" class="prop-input-field" onchange="filterProposals()">
                                    <option value="all">Semua Kategori Usaha</option>
                                    @foreach ($jenisUsahaList as $jenis)
                                        <option value="{{ strtolower($jenis) }}" {{ strtolower(request('jenis')) == strtolower($jenis) ? 'selected' : '' }}>
                                            {{ $jenis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Filter Lokasi --}}
                        <div class="col-md-4 col-lg-2">
                            <div class="prop-input-box">
                                <i class="bi bi-geo-alt-fill prop-input-icon"></i>
                                <select name="lokasi" id="filterLokasi" class="prop-input-field" onchange="filterProposals()">
                                    <option value="all">Semua Slot</option>
                                    @foreach ($lokasiList as $lokasi)
                                        <option value="{{ strtolower($lokasi) }}" {{ strtolower(request('lokasi')) == strtolower($lokasi) ? 'selected' : '' }}>
                                            {{ $lokasi }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Reset Button --}}
                        <div class="col-md-4 col-lg-2">
                            <button type="button" class="btn-prop-reset w-100" onclick="resetAllProposalFilters()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Interactive Status Tab Pills --}}
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3 pt-3 border-top" style="border-color: rgba(81,22,208,0.08) !important;">
                    <div class="d-flex align-items-center gap-2 flex-wrap" id="statusTabPills">
                        <button type="button" class="prop-tab-pill active" data-tab="all" onclick="switchStatusTab('all', this)">
                            Semua Status <span class="pill-count">{{ $totalProposal }}</span>
                        </button>
                        <button type="button" class="prop-tab-pill" data-tab="belum" onclick="switchStatusTab('belum', this)">
                            <span class="dot-indicator" style="background:#0284c7;"></span> Belum Diproses <span class="pill-count">{{ $countBelum }}</span>
                        </button>
                        <button type="button" class="prop-tab-pill" data-tab="seleksi" onclick="switchStatusTab('seleksi', this)">
                            <span class="dot-indicator" style="background:#d97706;"></span> Dalam Seleksi <span class="pill-count">{{ $countSeleksi }}</span>
                        </button>
                        <button type="button" class="prop-tab-pill" data-tab="disetujui" onclick="switchStatusTab('disetujui', this)">
                            <span class="dot-indicator" style="background:#059669;"></span> Disetujui <span class="pill-count">{{ $countSetuju }}</span>
                        </button>
                        <button type="button" class="prop-tab-pill" data-tab="ditolak" onclick="switchStatusTab('ditolak', this)">
                            <span class="dot-indicator" style="background:#dc2626;"></span> Ditolak <span class="pill-count">{{ $countTolak }}</span>
                        </button>
                    </div>
                    <span class="small text-muted">
                        <i class="bi bi-sort-down-alt me-1"></i> Diurutkan berdasarkan waktu antrean
                    </span>
                </div>
            </div>

            {{-- ══════════════ STATUS GROUPS SECTION VIEW ══════════════ --}}
            <div class="row g-4" id="proposalSectionsWrapper">
                {{-- SECTION: BELUM DIPROSES --}}
                <div class="col-12 proposal-status-section" id="sec-belum-diproses" data-status-group="belum">
                    <div class="prop-section-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="prop-sec-icon" style="background: rgba(2, 132, 199, 0.12); color: #0284c7;">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h5 class="fw-bold mb-0" style="color: #1e1b4b;">Antrean Belum Diproses</h5>
                                    <span class="prop-count-badge" style="background: rgba(2, 132, 199, 0.12); color: #0284c7;">{{ $countBelum }} Proposal</span>
                                </div>
                                <small class="text-muted">Proposal yang telah masuk sistem dan menunggu giliran kurasi awal.</small>
                            </div>
                        </div>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $belumDiproses, 'emptyText' => 'Belum ada proposal pada antrean awal saat ini.'])
                </div>

                {{-- SECTION: DALAM SELEKSI --}}
                <div class="col-12 proposal-status-section" id="sec-dalam-seleksi" data-status-group="seleksi">
                    <div class="prop-section-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="prop-sec-icon" style="background: rgba(217, 119, 6, 0.12); color: #d97706;">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h5 class="fw-bold mb-0" style="color: #1e1b4b;">Tahap Dalam Seleksi</h5>
                                    <span class="prop-count-badge" style="background: rgba(217, 119, 6, 0.12); color: #d97706;">{{ $countSeleksi }} Proposal</span>
                                </div>
                                <small class="text-muted">Proposal sedang ditinjau oleh tim Supervisor, Marketing Operational, dan General Manager.</small>
                            </div>
                        </div>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $dalamSeleksi, 'emptyText' => 'Belum ada proposal yang sedang dalam tahap seleksi aktif.'])
                </div>

                {{-- SECTION: DISETUJUI --}}
                <div class="col-12 proposal-status-section" id="sec-disetujui" data-status-group="disetujui">
                    <div class="prop-section-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="prop-sec-icon" style="background: rgba(5, 150, 105, 0.12); color: #059669;">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h5 class="fw-bold mb-0" style="color: #1e1b4b;">Proposal Disetujui (ACC)</h5>
                                    <span class="prop-count-badge" style="background: rgba(5, 150, 105, 0.12); color: #059669;">{{ $countSetuju }} Proposal</span>
                                </div>
                                <small class="text-muted">Proposal yang lolos kurasi dan siap melangkah ke tahap administrasi sewa kios.</small>
                            </div>
                        </div>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $disetujui, 'emptyText' => 'Belum ada daftar proposal yang disetujui pada periode ini.'])
                </div>

                {{-- SECTION: DITOLAK --}}
                <div class="col-12 proposal-status-section" id="sec-ditolak" data-status-group="ditolak">
                    <div class="prop-section-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="prop-sec-icon" style="background: rgba(220, 38, 38, 0.12); color: #dc2626;">
                                <i class="bi bi-x-octagon-fill"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h5 class="fw-bold mb-0" style="color: #1e1b4b;">Belum Lolos Kualifikasi</h5>
                                    <span class="prop-count-badge" style="background: rgba(220, 38, 38, 0.12); color: #dc2626;">{{ $countTolak }} Proposal</span>
                                </div>
                                <small class="text-muted">Proposal yang belum dapat diakomodasi karena kuota kategori penuh atau ketidaksesuaian kriteria.</small>
                            </div>
                        </div>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $ditolak, 'emptyText' => 'Tidak ada daftar proposal yang ditolak.'])
                </div>
            </div>

            {{-- ══════════════ BOTTOM CTA BANNER ══════════════ --}}
            <div class="proposal-cta-banner mt-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge rounded-pill px-3 py-1 mb-2 fw-bold" style="background: rgba(245, 158, 11, 0.2); color: #fbbf24; font-size: 0.78rem;">
                            <i class="bi bi-stars me-1"></i> PELUANG KEMITRAAN KULINER
                        </span>
                        <h3 class="fw-extrabold text-white mb-2" style="letter-spacing: -0.02em;">
                            Siap Membawa Brand Kuliner Anda ke Pakuan Food Court?
                        </h3>
                        <p class="text-white-50 mb-0" style="max-width: 620px;">
                            Kirimkan dokumen proposal usaha Anda secara online atau konsultasikan ketersediaan booth dan syarat kemitraan bersama tim admin kami.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                            <a href="{{ route('home') }}#form-proposal" class="btn-cta-gold">
                                <i class="bi bi-send-check-fill me-2"></i> Kirim Proposal
                            </a>
                            <a href="{{ $linkWa }}" target="_blank" class="btn-cta-wa">
                                <i class="bi bi-whatsapp me-2"></i> Tanya Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .proposal-showcase-page {
            background: #f8f7fc;
            min-height: 85vh;
        }

        /* Hero Banner */
        .proposal-hero-section {
            position: relative;
            overflow: hidden;
            padding: 3.5rem 0 5.5rem;
            background: linear-gradient(135deg, #231152 0%, #4316b0 55%, #0f4c5c 100%);
            color: #ffffff;
        }

        .proposal-hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
        }
        .proposal-hero-orb.orb-1 {
            width: 340px; height: 340px;
            background: rgba(245, 158, 11, 0.22);
            top: -100px; right: 8%;
        }
        .proposal-hero-orb.orb-2 {
            width: 300px; height: 300px;
            background: rgba(16, 185, 129, 0.2);
            bottom: -120px; left: 5%;
        }

        .proposal-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            margin-bottom: 16px;
            backdrop-filter: blur(8px);
        }

        .pulse-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 0 4px rgba(52, 211, 153, 0.25);
        }

        .proposal-hero-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(2rem, 4.2vw, 3.1rem);
            line-height: 1.18;
            letter-spacing: -0.025em;
            color: #ffffff !important;
            margin-bottom: 14px;
        }

        .text-highlight-warm {
            background: linear-gradient(135deg, #fde68a 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .proposal-hero-desc {
            color: rgba(255, 255, 255, 0.82);
            font-size: 1rem;
            line-height: 1.65;
            max-width: 580px;
            margin-bottom: 0;
        }

        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            padding: 13px 24px;
            border-radius: 14px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff !important;
            font-weight: 700;
            font-size: 0.92rem;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(245, 158, 11, 0.32);
            transition: all 0.25s ease;
        }
        .btn-hero-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(245, 158, 11, 0.45);
        }

        .btn-hero-outline {
            display: inline-flex;
            align-items: center;
            padding: 13px 22px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff !important;
            font-weight: 700;
            font-size: 0.92rem;
            text-decoration: none;
            backdrop-filter: blur(8px);
            transition: all 0.25s ease;
        }
        .btn-hero-outline:hover {
            background: rgba(255, 255, 255, 0.22);
            transform: translateY(-2px);
        }

        /* Hero Right Flow Card */
        .proposal-flow-card {
            background: rgba(15, 23, 42, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 24px;
            padding: 22px 24px;
            backdrop-filter: blur(16px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.22);
        }
        .flow-step-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 14px;
            padding-bottom: 14px;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.12);
        }
        .flow-step-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .flow-step-num {
            width: 34px; height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        /* Floating Summary Dock */
        .proposal-dock-container {
            margin-top: -2.6rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 5;
        }
        .proposal-summary-dock {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            background: #ffffff;
            padding: 14px;
            border-radius: 22px;
            border: 1px solid rgba(81, 22, 208, 0.1);
            box-shadow: 0 18px 40px rgba(30, 27, 75, 0.08);
        }
        @media (max-width: 991px) {
            .proposal-summary-dock {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 575px) {
            .proposal-summary-dock {
                grid-template-columns: 1fr 1fr;
            }
        }
        .dock-stat-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1.5px solid transparent;
            text-align: left;
            cursor: pointer;
            transition: all 0.22s ease;
        }
        .dock-stat-item:hover {
            background: #f1f5f9;
            transform: translateY(-2px);
        }
        .dock-stat-item.active {
            background: rgba(81, 22, 208, 0.06);
            border-color: rgba(81, 22, 208, 0.35);
            box-shadow: 0 6px 16px rgba(81, 22, 208, 0.08);
        }
        .dock-stat-icon {
            width: 44px; height: 44px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .dock-stat-num {
            font-size: 1.35rem;
            font-weight: 800;
            color: #1e1b4b;
            line-height: 1.1;
        }
        .dock-stat-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
        }

        /* Filter & Search Control Card */
        .proposal-control-card {
            background: #ffffff;
            border-radius: 22px;
            padding: 20px 22px;
            border: 1px solid rgba(81, 22, 208, 0.1);
            box-shadow: 0 10px 28px rgba(30, 27, 75, 0.05);
        }
        .proposal-control-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }
        .proposal-eyebrow {
            display: block;
            color: #5116d0;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            margin-bottom: 4px;
        }
        .proposal-control-heading h2 {
            color: #1e1b4b;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 0 0 3px;
        }
        .proposal-control-heading p {
            color: #64748b;
            font-size: 0.86rem;
            margin: 0;
        }
        .proposal-live-result {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border-radius: 12px;
            background: #f3f0ff;
            color: #5116d0;
            font-size: 0.8rem;
            white-space: nowrap;
        }
        .prop-input-box {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 4px 14px;
            transition: all 0.2s ease;
        }
        .prop-input-box:focus-within {
            background: #ffffff;
            border-color: #5116d0;
            box-shadow: 0 0 0 3px rgba(81, 22, 208, 0.12);
        }
        .prop-input-icon {
            color: #64748b;
            font-size: 0.95rem;
            margin-right: 10px;
        }
        .prop-input-field {
            width: 100%;
            border: none;
            background: transparent;
            padding: 9px 0;
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
            outline: none;
        }
        .btn-prop-reset {
            padding: 11px 16px;
            border-radius: 14px;
            background: rgba(81, 22, 208, 0.07);
            border: 1px solid rgba(81, 22, 208, 0.18);
            color: #5116d0;
            font-weight: 700;
            font-size: 0.86rem;
            transition: all 0.2s ease;
        }
        .btn-prop-reset:hover {
            background: #5116d0;
            color: #ffffff;
        }

        /* Status Tab Pills */
        .prop-tab-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 15px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .prop-tab-pill:hover {
            background: #e2e8f0;
            color: #1e293b;
        }
        .prop-tab-pill.active {
            background: #5116d0;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(81, 22, 208, 0.25);
        }
        .prop-tab-pill .pill-count {
            padding: 1px 8px;
            border-radius: 50px;
            font-size: 0.72rem;
            background: rgba(0, 0, 0, 0.08);
        }
        .prop-tab-pill.active .pill-count {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }
        .dot-indicator {
            width: 8px; height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        /* Section Header & Table Card */
        .prop-section-header {
            margin-bottom: 14px;
        }
        .prop-sec-icon {
            width: 44px; height: 44px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .prop-count-badge {
            padding: 4px 11px;
            border-radius: 50px;
            font-size: 0.74rem;
            font-weight: 800;
        }

        .prop-table-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid rgba(81, 22, 208, 0.1);
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(30, 27, 75, 0.05);
        }
        .prop-modern-table {
            width: 100%;
            border-collapse: collapse;
        }
        .prop-modern-table thead tr {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .prop-modern-table th {
            padding: 14px 20px;
            font-size: 0.76rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
        }
        .prop-modern-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .prop-modern-table tbody tr {
            transition: background 0.2s ease;
        }
        .prop-modern-table tbody tr:hover {
            background: rgba(81, 22, 208, 0.03);
        }
        .prop-modern-table tbody tr:last-child td {
            border-bottom: none;
        }

        .prop-date-main {
            font-weight: 700;
            font-size: 0.88rem;
            color: #1e293b;
        }
        .prop-date-sub {
            font-size: 0.76rem;
            color: #64748b;
            font-weight: 500;
        }
        .prop-avatar-circle {
            width: 40px; height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(81, 22, 208, 0.12) 0%, rgba(16, 185, 129, 0.12) 100%);
            color: #5116d0;
            font-weight: 800;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid rgba(81, 22, 208, 0.15);
        }
        .prop-title-text {
            display: block;
            font-weight: 700;
            font-size: 0.94rem;
            color: #1e1b4b;
            line-height: 1.3;
        }
        .prop-author-text {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
            margin-top: 2px;
        }
        .prop-pill-category {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 700;
            background: rgba(81, 22, 208, 0.07);
            color: #5116d0;
            border: 1px solid rgba(81, 22, 208, 0.14);
        }
        .prop-pill-location {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 700;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        /* Status Badges */
        .prop-status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.03em;
        }
        .p-status-submitted {
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }
        .p-status-process {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .p-status-approved {
            background: #d1fae5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .p-status-rejected {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* Mini Step Dots */
        .prop-mini-steps {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 3px;
        }
        .prop-mini-steps .step-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: #cbd5e1;
        }
        .prop-mini-steps .step-dot.active { background: #5116d0; }
        .prop-mini-steps .step-dot.approved { background: #10b981; }
        .prop-mini-steps .step-dot.rejected { background: #ef4444; }
        .prop-mini-steps .step-line {
            width: 14px; height: 2px;
            background: #e2e8f0;
        }
        .prop-mini-steps .step-line.active { background: #5116d0; }

        /* Empty State */
        .prop-empty-state {
            padding: 12px;
        }
        .prop-empty-icon {
            width: 52px; height: 52px;
            border-radius: 16px;
            background: rgba(81, 22, 208, 0.07);
            color: #5116d0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        /* Mobile Proposal Card */
        .prop-mobile-card {
            background: #ffffff;
            border: 1px solid rgba(81, 22, 208, 0.12);
            border-radius: 18px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 6px 18px rgba(30, 27, 75, 0.04);
        }

        /* Bottom CTA Banner */
        .proposal-cta-banner {
            background: linear-gradient(135deg, #1e1b4b 0%, #3b0764 55%, #064e3b 100%);
            border-radius: 26px;
            padding: 36px 40px;
            box-shadow: 0 20px 45px rgba(30, 27, 75, 0.18);
        }
        .btn-cta-gold {
            display: inline-flex;
            align-items: center;
            padding: 13px 24px;
            border-radius: 14px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff !important;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(245, 158, 11, 0.3);
            transition: all 0.25s ease;
        }
        .btn-cta-gold:hover {
            transform: translateY(-2px);
        }
        .btn-cta-wa {
            display: inline-flex;
            align-items: center;
            padding: 13px 22px;
            border-radius: 14px;
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.45);
            color: #6ee7b7 !important;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .btn-cta-wa:hover {
            background: #10b981;
            color: #ffffff !important;
            transform: translateY(-2px);
        }
        @media (max-width: 575px) {
            .proposal-hero-section { padding: 2.5rem 0 4.5rem; }
            .proposal-summary-dock {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                scrollbar-width: none;
                margin-inline: -12px;
                padding-inline: 12px;
                border-radius: 0;
                background: transparent;
                border: 0;
                box-shadow: none;
            }
            .proposal-summary-dock::-webkit-scrollbar { display: none; }
            .dock-stat-item {
                min-width: 168px;
                scroll-snap-align: start;
                background: #ffffff;
            }
            .proposal-control-card { padding: 18px 16px; border-radius: 18px; }
            .proposal-control-heading { align-items: flex-start; flex-direction: column; gap: 12px; }
            .proposal-live-result { width: 100%; justify-content: center; }
            .prop-section-header > div { align-items: flex-start !important; }
            .prop-section-header h5 { font-size: 1rem; }
        }
    </style>

    <script>
        let currentStatusTab = 'all';

        function switchStatusTab(tabKey, clickedEl) {
            currentStatusTab = tabKey;

            // Sync active state on tab pills
            document.querySelectorAll('.prop-tab-pill').forEach(btn => {
                btn.classList.toggle('active', btn.getAttribute('data-tab') === tabKey);
            });

            // Sync active state on summary dock cards
            const dockMap = ['all', 'belum', 'seleksi', 'disetujui', 'ditolak'];
            document.querySelectorAll('.dock-stat-item').forEach((card, idx) => {
                card.classList.toggle('active', dockMap[idx] === tabKey);
                card.setAttribute('aria-pressed', dockMap[idx] === tabKey ? 'true' : 'false');
            });

            // Show/hide status sections
            document.querySelectorAll('.proposal-status-section').forEach(sec => {
                const group = sec.getAttribute('data-status-group');
                if (tabKey === 'all' || group === tabKey) {
                    sec.style.display = '';
                } else {
                    sec.style.display = 'none';
                }
            });

            updateProposalResultCount();
        }

        function updateProposalResultCount() {
            const sectionSelector = currentStatusTab === 'all'
                ? '.proposal-status-section'
                : `.proposal-status-section[data-status-group="${currentStatusTab}"]`;
            const itemSelector = window.matchMedia('(max-width: 767.98px)').matches
                ? '.proposal-card-mobile'
                : '.proposal-row';
            let count = 0;

            document.querySelectorAll(sectionSelector).forEach(section => {
                section.querySelectorAll(itemSelector).forEach(item => {
                    if (item.style.display !== 'none') count++;
                });
            });

            const output = document.getElementById('proposalLiveResult');
            if (output) {
                output.innerHTML = `<i class="bi bi-list-check"></i><span><strong>${count}</strong> proposal ditampilkan</span>`;
            }
        }

        function filterProposals() {
            const term = (document.getElementById('proposalSearch')?.value || '').toLowerCase().trim();
            const jenisVal = (document.getElementById('filterJenis')?.value || 'all').toLowerCase();
            const lokasiVal = (document.getElementById('filterLokasi')?.value || 'all').toLowerCase();

            const sections = ['sec-belum-diproses', 'sec-dalam-seleksi', 'sec-disetujui', 'sec-ditolak'];

            sections.forEach(secId => {
                const container = document.getElementById(secId);
                if (!container) return;

                let visibleCount = 0;

                // Desktop rows filter
                const rows = container.querySelectorAll('.proposal-row');
                rows.forEach(row => {
                    const searchText = (row.getAttribute('data-search') || '').toLowerCase();
                    const rowJenis = (row.getAttribute('data-jenis') || '').toLowerCase();
                    const rowLokasi = (row.getAttribute('data-lokasi') || '').toLowerCase();

                    const matchTerm = !term || searchText.includes(term);
                    const matchJenis = jenisVal === 'all' || rowJenis === jenisVal;
                    const matchLokasi = lokasiVal === 'all' || rowLokasi === lokasiVal;

                    if (matchTerm && matchJenis && matchLokasi) {
                        row.style.setProperty('display', '', 'important');
                        visibleCount++;
                    } else {
                        row.style.setProperty('display', 'none', 'important');
                    }
                });

                // Mobile cards filter
                const cards = container.querySelectorAll('.proposal-card-mobile');
                cards.forEach(card => {
                    const searchText = (card.getAttribute('data-search') || '').toLowerCase();
                    const cardJenis = (card.getAttribute('data-jenis') || '').toLowerCase();
                    const cardLokasi = (card.getAttribute('data-lokasi') || '').toLowerCase();

                    const matchTerm = !term || searchText.includes(term);
                    const matchJenis = jenisVal === 'all' || cardJenis === jenisVal;
                    const matchLokasi = lokasiVal === 'all' || cardLokasi === lokasiVal;

                    if (matchTerm && matchJenis && matchLokasi) {
                        card.style.setProperty('display', '', 'important');
                        visibleCount++;
                    } else {
                        card.style.setProperty('display', 'none', 'important');
                    }
                });

                const isFiltering = term !== '' || jenisVal !== 'all' || lokasiVal !== 'all';

                // Desktop empty/no-results state
                const noResultsRow = container.querySelector('.no-results-row');
                const emptyRow = container.querySelector('.empty-row');
                if (noResultsRow) {
                    if (visibleCount === 0 && rows.length > 0 && isFiltering) {
                        noResultsRow.style.setProperty('display', '', 'important');
                        if (emptyRow) emptyRow.style.setProperty('display', 'none', 'important');
                    } else {
                        noResultsRow.style.setProperty('display', 'none', 'important');
                        if (emptyRow && !isFiltering) emptyRow.style.setProperty('display', '', 'important');
                    }
                }

                // Mobile empty/no-results state
                const noResultsMobile = container.querySelector('.no-results-mobile');
                if (noResultsMobile) {
                    if (visibleCount === 0 && cards.length > 0 && isFiltering) {
                        noResultsMobile.style.setProperty('display', '', 'important');
                    } else {
                        noResultsMobile.style.setProperty('display', 'none', 'important');
                    }
                }
            });

            updateProposalResultCount();
        }

        function resetAllProposalFilters() {
            const searchEl = document.getElementById('proposalSearch');
            const jenisEl = document.getElementById('filterJenis');
            const lokasiEl = document.getElementById('filterLokasi');

            if (searchEl) searchEl.value = '';
            if (jenisEl) jenisEl.value = 'all';
            if (lokasiEl) lokasiEl.value = 'all';

            switchStatusTab('all');
            filterProposals();
        }

        document.addEventListener('DOMContentLoaded', () => {
            filterProposals();
            window.addEventListener('resize', updateProposalResultCount);
        });
    </script>
@endsection
