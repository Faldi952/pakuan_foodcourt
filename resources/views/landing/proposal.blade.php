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
        {{-- ══════════════ HERO SHOWCASE BANNER (WARM ARCHITECTURAL 3D) ══════════════ --}}
        <section class="proposal-hero-section">
            <div class="proposal-hero-grid-bg" aria-hidden="true"></div>
            <div class="container position-relative" style="z-index: 2;">
                <div class="row align-items-center g-4 g-lg-5">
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
                            <a href="{{ route('home') }}#form-proposal" class="btn-hero-3d-primary">
                                <i class="bi bi-file-earmark-plus-fill"></i>
                                <span>Ajukan Proposal Baru</span>
                            </a>
                            <a href="{{ route('info.sewa') }}#denah-3d-section" class="btn-hero-3d-secondary">
                                <i class="bi bi-box-seam-fill"></i>
                                <span>Cek Kios di Denah 3D</span>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        {{-- 3D Layered Selection Flow Deck --}}
                        <div class="proposal-flow-deck">
                            <div class="flow-deck-backplate" aria-hidden="true"></div>
                            <div class="proposal-flow-card">
                                <div class="flow-card-head">
                                    <span class="flow-head-badge">
                                        <i class="bi bi-signpost-split-fill"></i> Sistem Waiting List
                                    </span>
                                    <span class="flow-head-meta">3 Tahap Kurasi</span>
                                </div>

                                <div class="flow-steps-stack">
                                    <div class="flow-step-tile">
                                        <div class="flow-step-puck puck-step-1">1</div>
                                        <div class="flow-step-copy">
                                            <h6>Registrasi &amp; Antrean</h6>
                                            <p>Proposal masuk daftar tunggu sesuai kategori usaha &amp; slot kios.</p>
                                        </div>
                                    </div>

                                    <div class="flow-step-tile">
                                        <div class="flow-step-puck puck-step-2">2</div>
                                        <div class="flow-step-copy">
                                            <h6>Seleksi SPV, MO &amp; GM</h6>
                                            <p>Kurasi keunikan menu, kualitas konsep, dan kesesuaian harga.</p>
                                        </div>
                                    </div>

                                    <div class="flow-step-tile">
                                        <div class="flow-step-puck puck-step-3">3</div>
                                        <div class="flow-step-copy">
                                            <h6>Persetujuan &amp; Kontrak</h6>
                                            <p>Penjadwalan food testing, administrasi sewa &amp; penempatan stan.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ══════════════ FLOATING TACTILE 3D STAT DOCK ══════════════ --}}
        <div class="container proposal-dock-container">
            <div class="proposal-summary-dock" role="tablist" aria-label="Filter Status Proposal">
                {{-- 1. TOTAL --}}
                <button type="button" class="dock-stat-item dock-stat-total active" data-tab="all" aria-pressed="true" onclick="switchStatusTab('all', this)">
                    <span class="dock-icon-3d">
                        <svg width="28" height="28" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="prop3d-all-back" x1="7" y1="4" x2="25" y2="24" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#F5A36A"/>
                                    <stop offset="100%" stop-color="#C25E28"/>
                                </linearGradient>
                                <linearGradient id="prop3d-all-front" x1="5" y1="8" x2="23" y2="28" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#FFFDF9"/>
                                    <stop offset="100%" stop-color="#DFD5C3"/>
                                </linearGradient>
                            </defs>
                            <rect x="9.5" y="4.5" width="16" height="20" rx="4" fill="url(#prop3d-all-back)"/>
                            <rect x="6.5" y="7.5" width="16" height="20" rx="4" fill="url(#prop3d-all-front)"/>
                            <rect x="10" y="12.5" width="9" height="2.2" rx="1.1" fill="#132A24"/>
                            <rect x="10" y="17" width="7" height="2.2" rx="1.1" fill="#132A24" opacity="0.65"/>
                            <rect x="10" y="21.5" width="5" height="2.2" rx="1.1" fill="#C25E28"/>
                        </svg>
                    </span>
                    <span class="dock-stat-text">
                        <span class="dock-stat-num">{{ $totalProposal }}</span>
                        <span class="dock-stat-label">Total Proposal</span>
                    </span>
                </button>

                {{-- 2. BELUM DIPROSES --}}
                <button type="button" class="dock-stat-item" data-tab="belum" aria-pressed="false" onclick="switchStatusTab('belum', this)">
                    <span class="dock-icon-3d">
                        <svg width="28" height="28" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="prop3d-wait-ring" x1="5" y1="4" x2="27" y2="28" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#60A5FA"/>
                                    <stop offset="100%" stop-color="#0284C7"/>
                                </linearGradient>
                                <linearGradient id="prop3d-wait-face" x1="8" y1="8" x2="24" y2="24" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#FFFFFF"/>
                                    <stop offset="100%" stop-color="#E0F2FE"/>
                                </linearGradient>
                            </defs>
                            <circle cx="16" cy="16" r="11.5" fill="url(#prop3d-wait-ring)"/>
                            <circle cx="16" cy="16" r="8.2" fill="url(#prop3d-wait-face)"/>
                            <path d="M16 11.2V16.4L19.6 18.6" stroke="#0369A1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="16" cy="16" r="1.4" fill="#0369A1"/>
                            <path d="M9.6 8.8C11.4 7.1 13.8 6.2 16.4 6.2" stroke="rgba(255,255,255,0.65)" stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="dock-stat-text">
                        <span class="dock-stat-num">{{ $countBelum }}</span>
                        <span class="dock-stat-label">Belum Diproses</span>
                    </span>
                </button>

                {{-- 3. DALAM SELEKSI --}}
                <button type="button" class="dock-stat-item" data-tab="seleksi" aria-pressed="false" onclick="switchStatusTab('seleksi', this)">
                    <span class="dock-icon-3d">
                        <svg width="28" height="28" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="prop3d-sel-body" x1="5" y1="4" x2="26" y2="27" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#FCD34D"/>
                                    <stop offset="100%" stop-color="#D97706"/>
                                </linearGradient>
                                <linearGradient id="prop3d-sel-inner" x1="10" y1="9" x2="22" y2="22" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#FFFBEB"/>
                                    <stop offset="100%" stop-color="#FDE68A"/>
                                </linearGradient>
                            </defs>
                            <rect x="5" y="5" width="22" height="22" rx="7" fill="url(#prop3d-sel-body)"/>
                            <circle cx="14.8" cy="14.8" r="5.4" fill="url(#prop3d-sel-inner)" stroke="#92400E" stroke-width="1.8"/>
                            <path d="M19 19L22.8 22.8" stroke="#78350F" stroke-width="2.6" stroke-linecap="round"/>
                            <path d="M8.5 8H16" stroke="rgba(255,255,255,0.65)" stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="dock-stat-text">
                        <span class="dock-stat-num">{{ $countSeleksi }}</span>
                        <span class="dock-stat-label">Dalam Seleksi</span>
                    </span>
                </button>

                {{-- 4. DISETUJUI --}}
                <button type="button" class="dock-stat-item" data-tab="disetujui" aria-pressed="false" onclick="switchStatusTab('disetujui', this)">
                    <span class="dock-icon-3d">
                        <svg width="28" height="28" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="prop3d-acc-shield" x1="6" y1="4" x2="26" y2="28" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#34D399"/>
                                    <stop offset="100%" stop-color="#059669"/>
                                </linearGradient>
                            </defs>
                            <path d="M16 4.2L25.5 8V15.4C25.5 21.5 21.5 25.9 16 27.8C10.5 25.9 6.5 21.5 6.5 15.4V8L16 4.2Z" fill="url(#prop3d-acc-shield)"/>
                            <path d="M11.8 16.2L14.7 19.1L20.5 13.1" stroke="#FFFDF9" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 9.2L16 6.6" stroke="rgba(255,255,255,0.6)" stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="dock-stat-text">
                        <span class="dock-stat-num">{{ $countSetuju }}</span>
                        <span class="dock-stat-label">Disetujui</span>
                    </span>
                </button>

                {{-- 5. DITOLAK --}}
                <button type="button" class="dock-stat-item" data-tab="ditolak" aria-pressed="false" onclick="switchStatusTab('ditolak', this)">
                    <span class="dock-icon-3d">
                        <svg width="28" height="28" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="prop3d-rej-badge" x1="5" y1="5" x2="27" y2="27" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#F87171"/>
                                    <stop offset="100%" stop-color="#DC2626"/>
                                </linearGradient>
                            </defs>
                            <rect x="5" y="5" width="22" height="22" rx="7.5" fill="url(#prop3d-rej-badge)"/>
                            <path d="M12.2 12.2L19.8 19.8M19.8 12.2L12.2 19.8" stroke="#FFFDF9" stroke-width="2.5" stroke-linecap="round"/>
                            <path d="M9 8.2H15.5" stroke="rgba(255,255,255,0.55)" stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="dock-stat-text">
                        <span class="dock-stat-num">{{ $countTolak }}</span>
                        <span class="dock-stat-label">Ditolak</span>
                    </span>
                </button>
            </div>
        </div>

        <div class="container pb-5">
            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="prop-alert-3d mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <span class="prop-alert-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #065F46;">Proposal Berhasil Terkirim!</h6>
                            <p class="mb-0 small" style="color: #14532D;">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ══════════════ FILTER & SEARCH CONTROL BAR (TACTILE 3D) ══════════════ --}}
            <div class="proposal-control-card mb-4">
                <div class="proposal-control-heading">
                    <div>
                        <span class="proposal-eyebrow">TEMUKAN PROPOSAL</span>
                        <h2>Pelacakan status kemitraan</h2>
                        <p>Cari berdasarkan nama brand, pengaju, kategori usaha, atau target kios.</p>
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

                <div class="proposal-filter-footnote">
                    <span><i class="bi bi-hand-index-thumb me-1"></i> Klik kartu status 3D di atas untuk menyaring tahap seleksi</span>
                    <span><i class="bi bi-sort-down-alt me-1"></i> Diurutkan berdasarkan waktu antrean</span>
                </div>
            </div>

            {{-- ══════════════ STATUS GROUPS SECTION VIEW ══════════════ --}}
            <div class="row g-4" id="proposalSectionsWrapper">
                {{-- SECTION: BELUM DIPROSES --}}
                <div class="col-12 proposal-status-section" id="sec-belum-diproses" data-status-group="belum">
                    <div class="prop-section-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="prop-sec-icon-3d sec-icon-wait">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <h5 class="prop-sec-title mb-0">Antrean Belum Diproses</h5>
                                    <span class="prop-count-badge badge-wait">{{ $countBelum }} Proposal</span>
                                </div>
                                <small class="prop-sec-sub">Proposal yang telah masuk sistem dan menunggu giliran kurasi awal.</small>
                            </div>
                        </div>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $belumDiproses, 'emptyText' => 'Belum ada proposal pada antrean awal saat ini.'])
                </div>

                {{-- SECTION: DALAM SELEKSI --}}
                <div class="col-12 proposal-status-section" id="sec-dalam-seleksi" data-status-group="seleksi">
                    <div class="prop-section-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="prop-sec-icon-3d sec-icon-seleksi">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <h5 class="prop-sec-title mb-0">Tahap Dalam Seleksi</h5>
                                    <span class="prop-count-badge badge-seleksi">{{ $countSeleksi }} Proposal</span>
                                </div>
                                <small class="prop-sec-sub">Proposal sedang ditinjau oleh tim Supervisor, Marketing Operational, dan General Manager.</small>
                            </div>
                        </div>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $dalamSeleksi, 'emptyText' => 'Belum ada proposal yang sedang dalam tahap seleksi aktif.'])
                </div>

                {{-- SECTION: DISETUJUI --}}
                <div class="col-12 proposal-status-section" id="sec-disetujui" data-status-group="disetujui">
                    <div class="prop-section-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="prop-sec-icon-3d sec-icon-acc">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <h5 class="prop-sec-title mb-0">Proposal Disetujui (ACC)</h5>
                                    <span class="prop-count-badge badge-acc">{{ $countSetuju }} Proposal</span>
                                </div>
                                <small class="prop-sec-sub">Proposal yang lolos kurasi dan siap melangkah ke tahap administrasi sewa kios.</small>
                            </div>
                        </div>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $disetujui, 'emptyText' => 'Belum ada daftar proposal yang disetujui pada periode ini.'])
                </div>

                {{-- SECTION: DITOLAK --}}
                <div class="col-12 proposal-status-section" id="sec-ditolak" data-status-group="ditolak">
                    <div class="prop-section-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="prop-sec-icon-3d sec-icon-reject">
                                <i class="bi bi-x-octagon-fill"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <h5 class="prop-sec-title mb-0">Belum Lolos Kualifikasi</h5>
                                    <span class="prop-count-badge badge-reject">{{ $countTolak }} Proposal</span>
                                </div>
                                <small class="prop-sec-sub">Proposal yang belum dapat diakomodasi karena kuota kategori penuh atau ketidaksesuaian kriteria.</small>
                            </div>
                        </div>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $ditolak, 'emptyText' => 'Tidak ada daftar proposal yang ditolak.'])
                </div>
            </div>

            {{-- ══════════════ BOTTOM CTA BANNER (TACTILE 3D EMERALD) ══════════════ --}}
            <div class="proposal-cta-banner mt-5">
                <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
                    <div class="col-lg-8">
                        <span class="cta-eyebrow-pill">
                            <i class="bi bi-shop-window me-1"></i> PELUANG KEMITRAAN KULINER
                        </span>
                        <h3 class="cta-banner-title mb-2">
                            Siap Membawa Brand Kuliner Anda ke Pakuan Food Court?
                        </h3>
                        <p class="cta-banner-desc mb-0">
                            Kirimkan dokumen proposal usaha Anda secara online atau konsultasikan ketersediaan stan dan syarat kemitraan bersama tim admin kami.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                            <a href="{{ route('home') }}#form-proposal" class="btn-hero-3d-primary">
                                <i class="bi bi-send-check-fill"></i>
                                <span>Kirim Proposal</span>
                            </a>
                            <a href="{{ $linkWa }}" target="_blank" rel="noopener noreferrer" class="btn-cta-3d-wa">
                                <i class="bi bi-whatsapp"></i>
                                <span>Tanya Admin</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .proposal-showcase-page {
            background: #F6F3EC;
            min-height: 85vh;
            color: #1C1917;
        }

        /* ══════════════ HERO SHOWCASE (WARM ARCHITECTURAL EMERALD) ══════════════ */
        .proposal-hero-section {
            position: relative;
            overflow: hidden;
            padding: 3.4rem 0 5.6rem;
            background: linear-gradient(148deg, #132A24 0%, #1C3E35 58%, #10241F 100%);
            color: #FFFDF9;
            border-bottom: 1px solid rgba(255, 253, 249, 0.08);
        }

        .proposal-hero-grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 253, 249, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 253, 249, 0.04) 1px, transparent 1px);
            background-size: 36px 36px;
            mask-image: radial-gradient(ellipse at 70% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse at 70% 35%, rgba(0, 0, 0, 0.85) 0%, transparent 72%);
            pointer-events: none;
        }

        .proposal-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 15px;
            border-radius: 999px;
            background: rgba(255, 253, 249, 0.1);
            border: 1px solid rgba(255, 253, 249, 0.18);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.09em;
            color: #F4EFE6;
            margin-bottom: 16px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #F5A36A;
            box-shadow: 0 0 0 4px rgba(245, 163, 106, 0.25);
        }

        .proposal-hero-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(1.95rem, 4vw, 3rem);
            line-height: 1.16;
            letter-spacing: -0.028em;
            color: #FFFDF9 !important;
            margin-bottom: 14px;
        }

        .text-highlight-warm {
            color: #F4A26B;
        }

        .proposal-hero-desc {
            color: rgba(246, 243, 236, 0.82);
            font-size: 0.98rem;
            line-height: 1.65;
            max-width: 560px;
            margin-bottom: 0;
        }

        /* Tactile 3D Hero Buttons */
        .btn-hero-3d-primary {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 22px;
            border-radius: 14px;
            background: linear-gradient(180deg, #DC763D 0%, #C25E28 100%);
            color: #FFFDF9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow:
                0 10px 22px -6px rgba(194, 94, 40, 0.55),
                0 4px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.32);
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.18s ease;
        }
        .btn-hero-3d-primary:hover {
            transform: translateY(-2px);
            box-shadow:
                0 14px 26px -6px rgba(194, 94, 40, 0.62),
                0 6px 0 #8E3F16,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.36);
        }
        .btn-hero-3d-primary:active {
            transform: translateY(2px);
            box-shadow:
                0 4px 10px -4px rgba(194, 94, 40, 0.45),
                0 1px 0 #8E3F16;
        }

        .btn-hero-3d-secondary {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 20px;
            border-radius: 14px;
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.16) 0%, rgba(255, 253, 249, 0.08) 100%);
            border: 1px solid rgba(255, 253, 249, 0.24);
            color: #FFFDF9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            box-shadow:
                0 8px 18px -6px rgba(0, 0, 0, 0.28),
                0 4px 0 rgba(8, 22, 18, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.25);
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.2s ease, box-shadow 0.18s ease;
        }
        .btn-hero-3d-secondary:hover {
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.24) 0%, rgba(255, 253, 249, 0.12) 100%);
            transform: translateY(-2px);
        }
        .btn-hero-3d-secondary:active {
            transform: translateY(2px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25), 0 1px 0 rgba(8, 22, 18, 0.55);
        }

        /* ══════════════ HERO RIGHT: 3D LAYERED FLOW DECK ══════════════ */
        .proposal-flow-deck {
            position: relative;
            perspective: 1100px;
            padding-top: 8px;
        }

        .flow-deck-backplate {
            position: absolute;
            inset: 0 14px -8px 14px;
            background: linear-gradient(160deg, rgba(244, 162, 107, 0.28) 0%, rgba(255, 253, 249, 0.08) 100%);
            border: 1px solid rgba(255, 253, 249, 0.16);
            border-radius: 24px;
            transform: translateY(-6px) scale(0.96);
            pointer-events: none;
        }

        .proposal-flow-card {
            position: relative;
            background: linear-gradient(165deg, rgba(255, 253, 249, 0.13) 0%, rgba(12, 29, 24, 0.72) 100%);
            border: 1px solid rgba(255, 253, 249, 0.2);
            border-radius: 24px;
            padding: 20px 22px;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow:
                0 24px 44px -16px rgba(5, 16, 13, 0.65),
                0 6px 0 rgba(9, 23, 19, 0.65),
                inset 0 1.5px 0 rgba(255, 255, 255, 0.24);
            transform: rotateY(-3deg) rotateX(1.5deg);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .proposal-flow-deck:hover .proposal-flow-card {
            transform: rotateY(0deg) rotateX(0deg) translateY(-2px);
        }

        .flow-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .flow-head-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 253, 249, 0.14);
            border: 1px solid rgba(255, 253, 249, 0.2);
            color: #FFFDF9;
            font-size: 0.74rem;
            font-weight: 700;
        }

        .flow-head-meta {
            color: rgba(246, 243, 236, 0.7);
            font-size: 0.76rem;
            font-weight: 700;
        }

        .flow-steps-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .flow-step-tile {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            border-radius: 16px;
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.1) 0%, rgba(255, 253, 249, 0.05) 100%);
            border: 1px solid rgba(255, 253, 249, 0.14);
            box-shadow:
                0 6px 14px -8px rgba(0, 0, 0, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.18);
            transition: transform 0.22s ease, background 0.22s ease;
        }
        .flow-step-tile:hover {
            transform: translateX(4px);
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.15) 0%, rgba(255, 253, 249, 0.08) 100%);
        }

        .flow-step-puck {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 0.95rem;
            flex-shrink: 0;
            color: #FFFDF9;
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow: inset 0 1.5px 0 rgba(255, 255, 255, 0.4);
        }
        .puck-step-1 {
            background: linear-gradient(160deg, #60A5FA 0%, #0284C7 100%);
            box-shadow: 0 5px 12px -4px rgba(2, 132, 199, 0.65), 0 3px 0 #075985, inset 0 1.5px 0 rgba(255,255,255,0.45);
        }
        .puck-step-2 {
            background: linear-gradient(160deg, #F5A36A 0%, #C25E28 100%);
            box-shadow: 0 5px 12px -4px rgba(194, 94, 40, 0.65), 0 3px 0 #8E3F16, inset 0 1.5px 0 rgba(255,255,255,0.45);
        }
        .puck-step-3 {
            background: linear-gradient(160deg, #34D399 0%, #059669 100%);
            box-shadow: 0 5px 12px -4px rgba(5, 150, 105, 0.65), 0 3px 0 #065F46, inset 0 1.5px 0 rgba(255,255,255,0.45);
        }

        .flow-step-copy h6 {
            margin: 0 0 2px;
            color: #FFFDF9;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .flow-step-copy p {
            margin: 0;
            color: rgba(246, 243, 236, 0.72);
            font-size: 0.76rem;
            line-height: 1.4;
        }

        /* ══════════════ FLOATING TACTILE 3D STAT DOCK ══════════════ */
        .proposal-dock-container {
            margin-top: -2.9rem;
            margin-bottom: 1.9rem;
            position: relative;
            z-index: 5;
        }

        .proposal-summary-dock {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            background: linear-gradient(180deg, rgba(255, 253, 249, 0.97) 0%, rgba(243, 237, 226, 0.97) 100%);
            padding: 14px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow:
                0 20px 42px -14px rgba(19, 42, 36, 0.2),
                0 5px 0 #DDD4C3,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.95);
        }

        .dock-stat-item {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border-radius: 17px;
            background: linear-gradient(180deg, #FFFFFF 0%, #F4EFE5 100%);
            border: 1px solid #E5DDD0;
            text-align: left;
            cursor: pointer;
            box-shadow:
                0 6px 14px -8px rgba(28, 25, 23, 0.18),
                0 3px 0 #DCD2C1,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.95);
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1),
                        box-shadow 0.22s ease,
                        background 0.22s ease,
                        border-color 0.22s ease;
        }

        .dock-stat-item:hover {
            transform: translateY(-3px);
            border-color: #CFC3AF;
            box-shadow:
                0 12px 22px -10px rgba(19, 42, 36, 0.22),
                0 5px 0 #D4C8B4,
                inset 0 1.5px 0 rgba(255, 255, 255, 1);
        }

        .dock-stat-item:active {
            transform: translateY(2px);
            box-shadow:
                0 2px 6px -2px rgba(28, 25, 23, 0.16),
                0 1px 0 #DCD2C1;
        }

        .dock-stat-item.active {
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            border-color: rgba(255, 255, 255, 0.18);
            transform: translateY(-4px);
            box-shadow:
                0 14px 26px -8px rgba(19, 42, 36, 0.45),
                0 4px 0 #091814,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.24);
        }

        .dock-stat-item.active::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 5px;
            transform: translateX(-50%);
            width: 24px;
            height: 3px;
            border-radius: 99px;
            background: #F4A26B;
        }

        .dock-icon-3d {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(155deg, #FFFFFF 0%, #EDE5D7 100%);
            border: 1px solid rgba(255, 255, 255, 0.95);
            box-shadow:
                0 5px 10px -4px rgba(28, 25, 23, 0.18),
                0 2px 0 #D5C9B6,
                inset 0 1px 1px rgba(255, 255, 255, 1);
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.22s ease;
        }

        .dock-icon-3d svg {
            width: 28px;
            height: 28px;
            display: block;
            filter: drop-shadow(0 2px 2px rgba(28, 25, 23, 0.14));
        }

        .dock-stat-item.active .dock-icon-3d {
            background: linear-gradient(155deg, rgba(255, 253, 249, 0.18) 0%, rgba(255, 253, 249, 0.08) 100%);
            border-color: rgba(255, 255, 255, 0.22);
            box-shadow:
                0 6px 14px -4px rgba(0, 0, 0, 0.35),
                0 2px 0 rgba(6, 17, 14, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.28);
            transform: scale(1.05);
        }

        .dock-stat-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .dock-stat-num {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.42rem;
            font-weight: 800;
            color: #1C1917;
            line-height: 1.1;
        }

        .dock-stat-label {
            font-size: 0.77rem;
            font-weight: 700;
            color: #6B655D;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dock-stat-item.active .dock-stat-num {
            color: #FFFDF9;
        }
        .dock-stat-item.active .dock-stat-label {
            color: rgba(246, 243, 236, 0.8);
        }

        /* ══════════════ SUCCESS ALERT 3D ══════════════ */
        .prop-alert-3d {
            background: linear-gradient(180deg, #F0FDF4 0%, #DCFCE7 100%);
            border: 1px solid #86EFAC;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 10px 22px -10px rgba(5, 150, 105, 0.25), 0 3px 0 #86EFAC;
        }
        .prop-alert-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: linear-gradient(155deg, #34D399 0%, #059669 100%);
            color: #FFFDF9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            box-shadow: 0 4px 10px -2px rgba(5, 150, 105, 0.45), 0 2px 0 #065F46;
        }

        /* ══════════════ FILTER & SEARCH CONTROL CARD ══════════════ */
        .proposal-control-card {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border-radius: 22px;
            padding: 22px 24px;
            border: 1px solid #E5DDD0;
            box-shadow:
                0 14px 30px -14px rgba(19, 42, 36, 0.14),
                0 4px 0 #DFD6C5,
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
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
            color: #C25E28;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            margin-bottom: 4px;
        }

        .proposal-control-heading h2 {
            color: #132A24;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin: 0 0 3px;
        }

        .proposal-control-heading p {
            color: #6B655D;
            font-size: 0.86rem;
            margin: 0;
        }

        .proposal-live-result {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 12px;
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE9DC 100%);
            border: 1px solid #DDD4C3;
            color: #132A24;
            font-size: 0.8rem;
            white-space: nowrap;
            box-shadow: 0 2px 0 #D8CEBC, inset 0 1px 0 #FFFFFF;
        }

        .prop-input-box {
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border: 1.5px solid #DED6C6;
            border-radius: 14px;
            padding: 4px 14px;
            box-shadow: inset 0 2px 4px rgba(28, 25, 23, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .prop-input-box:focus-within {
            border-color: #132A24;
            box-shadow: 0 0 0 3px rgba(19, 42, 36, 0.1), inset 0 1px 2px rgba(28, 25, 23, 0.03);
        }

        .prop-input-icon {
            color: #8A8175;
            font-size: 0.95rem;
            margin-right: 10px;
        }

        .prop-input-field {
            width: 100%;
            border: none;
            background: transparent;
            padding: 9px 0;
            font-size: 0.88rem;
            font-weight: 600;
            color: #1C1917;
            outline: none;
        }

        .btn-prop-reset {
            padding: 11px 16px;
            border-radius: 14px;
            background: linear-gradient(180deg, #FFFFFF 0%, #EFE8DB 100%);
            border: 1px solid #D8CEBC;
            color: #132A24;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 3px 0 #CFC4B0, inset 0 1px 0 #FFFFFF;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.18s ease, color 0.18s ease;
        }
        .btn-prop-reset:hover {
            background: linear-gradient(180deg, #214B40 0%, #132A24 100%);
            border-color: #132A24;
            color: #FFFDF9;
            transform: translateY(-1px);
            box-shadow: 0 4px 0 #091814;
        }
        .btn-prop-reset:active {
            transform: translateY(2px);
            box-shadow: 0 1px 0 #091814;
        }

        .proposal-filter-footnote {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
            padding-top: 13px;
            border-top: 1px solid #EAE2D4;
            font-size: 0.77rem;
            font-weight: 600;
            color: #78716C;
        }

        /* ══════════════ SECTION HEADERS ══════════════ */
        .prop-section-header {
            margin-bottom: 14px;
        }

        .prop-sec-icon-3d {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
            color: #FFFDF9;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: inset 0 1.5px 0 rgba(255, 255, 255, 0.4);
        }
        .sec-icon-wait {
            background: linear-gradient(155deg, #38BDF8 0%, #0284C7 100%);
            box-shadow: 0 7px 14px -5px rgba(2, 132, 199, 0.5), 0 3px 0 #075985, inset 0 1.5px 0 rgba(255,255,255,0.45);
        }
        .sec-icon-seleksi {
            background: linear-gradient(155deg, #FBBF24 0%, #D97706 100%);
            box-shadow: 0 7px 14px -5px rgba(217, 119, 6, 0.5), 0 3px 0 #92400E, inset 0 1.5px 0 rgba(255,255,255,0.45);
        }
        .sec-icon-acc {
            background: linear-gradient(155deg, #34D399 0%, #059669 100%);
            box-shadow: 0 7px 14px -5px rgba(5, 150, 105, 0.5), 0 3px 0 #065F46, inset 0 1.5px 0 rgba(255,255,255,0.45);
        }
        .sec-icon-reject {
            background: linear-gradient(155deg, #F87171 0%, #DC2626 100%);
            box-shadow: 0 7px 14px -5px rgba(220, 38, 38, 0.45), 0 3px 0 #991B1B, inset 0 1.5px 0 rgba(255,255,255,0.45);
        }

        .prop-sec-title {
            font-weight: 800;
            color: #132A24;
            font-size: 1.08rem;
            letter-spacing: -0.01em;
        }
        .prop-sec-sub {
            color: #6B655D;
            font-size: 0.82rem;
        }

        .prop-count-badge {
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            border: 1px solid transparent;
        }
        .badge-wait { background: #E0F2FE; color: #0369A1; border-color: #BAE6FD; }
        .badge-seleksi { background: #FEF3C7; color: #B45309; border-color: #FDE68A; }
        .badge-acc { background: #D1FAE5; color: #047857; border-color: #A7F3D0; }
        .badge-reject { background: #FEE2E2; color: #B91C1C; border-color: #FECACA; }

        /* ══════════════ DESKTOP TABLE CARD (TACTILE 3D) ══════════════ */
        .prop-table-card {
            background: #FFFDF9;
            border-radius: 20px;
            border: 1px solid #E5DDD0;
            overflow: hidden;
            box-shadow:
                0 14px 32px -14px rgba(19, 42, 36, 0.13),
                0 4px 0 #DFD6C5;
        }

        .prop-modern-table {
            width: 100%;
            border-collapse: collapse;
        }
        .prop-modern-table thead tr {
            background: linear-gradient(180deg, #F8F4EC 0%, #F2ECE0 100%);
            border-bottom: 1px solid #E4DCCD;
        }
        .prop-modern-table th {
            padding: 14px 20px;
            font-size: 0.73rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #6B655D;
        }
        .prop-modern-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #F0EAE0;
            vertical-align: middle;
        }
        .prop-modern-table tbody tr {
            transition: background 0.18s ease;
        }
        .prop-modern-table tbody tr:hover {
            background: rgba(19, 42, 36, 0.03);
        }
        .prop-modern-table tbody tr:last-child td {
            border-bottom: none;
        }

        .prop-date-main {
            font-weight: 700;
            font-size: 0.87rem;
            color: #1C1917;
        }
        .prop-date-icon {
            color: #C25E28;
        }
        .prop-date-sub {
            font-size: 0.75rem;
            color: #78716C;
            font-weight: 500;
        }

        .prop-avatar-circle {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: linear-gradient(155deg, #214B40 0%, #132A24 100%);
            color: #FFFDF9;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 0.96rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow:
                0 6px 12px -4px rgba(19, 42, 36, 0.35),
                0 2px 0 #091814,
                inset 0 1px 0 rgba(255, 255, 255, 0.28);
        }

        .prop-title-text {
            display: block;
            font-weight: 700;
            font-size: 0.94rem;
            color: #132A24;
            line-height: 1.32;
        }
        .prop-author-text {
            font-size: 0.79rem;
            color: #6B655D;
            font-weight: 500;
            margin-top: 2px;
        }

        .prop-pill-category {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.78rem;
            font-weight: 700;
            background: linear-gradient(180deg, #FFF7F2 0%, #FDEEE4 100%);
            color: #A64B1C;
            border: 1px solid #F3D4C0;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .prop-pill-location {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.78rem;
            font-weight: 700;
            background: linear-gradient(180deg, #FAF7F1 0%, #EFE8DC 100%);
            color: #292524;
            border: 1px solid #DFD5C5;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        /* Tactile Status Badges */
        .prop-status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 0.73rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            box-shadow: 0 2px 0 rgba(28, 25, 23, 0.06), inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }
        .p-status-submitted {
            background: linear-gradient(180deg, #F0F9FF 0%, #E0F2FE 100%);
            color: #0369A1;
            border: 1px solid #BAE6FD;
        }
        .p-status-process {
            background: linear-gradient(180deg, #FFFBEB 0%, #FEF3C7 100%);
            color: #B45309;
            border: 1px solid #FDE68A;
        }
        .p-status-approved {
            background: linear-gradient(180deg, #ECFDF5 0%, #D1FAE5 100%);
            color: #047857;
            border: 1px solid #A7F3D0;
        }
        .p-status-rejected {
            background: linear-gradient(180deg, #FEF2F2 0%, #FEE2E2 100%);
            color: #B91C1C;
            border: 1px solid #FECACA;
        }

        /* Tactile 3-Step Mini Progress Track */
        .prop-mini-steps {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 4px;
            padding: 4px 8px;
            border-radius: 999px;
            background: #F4EFE6;
            border: 1px solid #E6DEC9;
        }
        .prop-mini-steps .step-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #D6CEC0;
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.12);
        }
        .prop-mini-steps .step-dot.active {
            background: #132A24;
            box-shadow: 0 0 0 2px rgba(19, 42, 36, 0.16);
        }
        .prop-mini-steps .step-dot.approved {
            background: #059669;
            box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.22);
        }
        .prop-mini-steps .step-dot.rejected {
            background: #DC2626;
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.22);
        }
        .prop-mini-steps .step-line {
            width: 16px;
            height: 2.5px;
            border-radius: 99px;
            background: #DDD5C7;
        }
        .prop-mini-steps .step-line.active {
            background: #C25E28;
        }

        /* Empty State */
        .prop-empty-state {
            padding: 16px 12px;
        }
        .prop-empty-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            background: linear-gradient(155deg, #FFFFFF 0%, #ECE4D6 100%);
            border: 1px solid #DFD5C5;
            color: #132A24;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            margin-bottom: 10px;
            box-shadow: 0 4px 0 #D6CBB8, inset 0 1px 0 #FFFFFF;
        }
        .prop-empty-title {
            color: #132A24;
            font-weight: 800;
        }

        /* ══════════════ MOBILE PROPOSAL CARDS (TACTILE 3D, NATURAL SCROLL) ══════════════ */
        .prop-mobile-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .prop-mobile-card {
            background: linear-gradient(180deg, #FFFDF9 0%, #FAF6EE 100%);
            border: 1px solid #E5DDD0;
            border-radius: 19px;
            padding: 16px;
            box-shadow:
                0 10px 22px -10px rgba(19, 42, 36, 0.16),
                0 3px 0 #DDD4C3,
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        .prop-mobile-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding-top: 11px;
            margin-top: 12px;
            border-top: 1px solid #EAE2D4;
        }

        /* ══════════════ BOTTOM CTA BANNER (TACTILE 3D EMERALD) ══════════════ */
        .proposal-cta-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(148deg, #132A24 0%, #1D4238 65%, #112620 100%);
            border: 1px solid rgba(255, 253, 249, 0.14);
            border-radius: 26px;
            padding: 34px 38px;
            box-shadow:
                0 22px 44px -16px rgba(19, 42, 36, 0.35),
                0 5px 0 #0B1B17,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.16);
        }

        .cta-eyebrow-pill {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(244, 162, 107, 0.18);
            border: 1px solid rgba(244, 162, 107, 0.32);
            color: #F6B98E;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            margin-bottom: 10px;
        }

        .cta-banner-title {
            color: #FFFDF9 !important;
            font-weight: 800;
            letter-spacing: -0.02em;
            font-size: clamp(1.3rem, 2.5vw, 1.7rem);
        }

        .cta-banner-desc {
            color: rgba(246, 243, 236, 0.78);
            font-size: 0.94rem;
            max-width: 600px;
        }

        .btn-cta-3d-wa {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 14px;
            background: linear-gradient(180deg, #229A63 0%, #187C4E 100%);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #FFFDF9 !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            box-shadow:
                0 10px 20px -6px rgba(24, 124, 78, 0.45),
                0 4px 0 #105535,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.28);
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.18s ease;
        }
        .btn-cta-3d-wa:hover {
            transform: translateY(-2px);
            box-shadow:
                0 14px 24px -6px rgba(24, 124, 78, 0.55),
                0 6px 0 #105535,
                inset 0 1.5px 0 rgba(255, 255, 255, 0.34);
        }
        .btn-cta-3d-wa:active {
            transform: translateY(2px);
            box-shadow: 0 3px 8px rgba(24, 124, 78, 0.4), 0 1px 0 #105535;
        }

        /* ══════════════ RESPONSIVE TUNING ══════════════ */
        @media (max-width: 1199.98px) {
            .proposal-summary-dock {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 991.98px) {
            .proposal-flow-card {
                transform: none;
            }
            .proposal-summary-dock {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .dock-stat-total {
                grid-column: span 2;
            }
            .dock-stat-item {
                min-width: 0;
                width: 100%;
            }
        }

        @media (max-width: 575.98px) {
            .proposal-hero-section {
                padding: 2.3rem 0 4.5rem;
            }
            .proposal-flow-card {
                padding: 16px;
                border-radius: 20px;
            }
            .proposal-summary-dock {
                padding: 10px;
                gap: 9px;
                border-radius: 20px;
            }
            .dock-stat-item {
                padding: 11px 11px;
                gap: 10px;
                border-radius: 15px;
            }
            .dock-icon-3d {
                width: 40px;
                height: 40px;
                border-radius: 12px;
            }
            .dock-icon-3d svg {
                width: 24px;
                height: 24px;
            }
            .dock-stat-num {
                font-size: 1.24rem;
            }
            .dock-stat-label {
                font-size: 0.72rem;
            }
            .proposal-control-card {
                padding: 18px 16px;
                border-radius: 18px;
            }
            .proposal-control-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }
            .proposal-live-result {
                width: 100%;
                justify-content: center;
            }
            .prop-section-header > div {
                align-items: flex-start !important;
            }
            .prop-sec-title {
                font-size: 0.98rem;
            }
            .proposal-cta-banner {
                padding: 24px 20px;
                border-radius: 20px;
            }
        }
    </style>
    @endpush

    <script>
        let currentStatusTab = 'all';

        function switchStatusTab(tabKey, clickedEl) {
            currentStatusTab = tabKey;

            // Sync active state on 3D summary dock cards
            document.querySelectorAll('.dock-stat-item').forEach(card => {
                const isMatch = card.getAttribute('data-tab') === tabKey;
                card.classList.toggle('active', isMatch);
                card.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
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

                let visibleDesktop = 0;
                let visibleMobile = 0;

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
                        visibleDesktop++;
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
                        visibleMobile++;
                    } else {
                        card.style.setProperty('display', 'none', 'important');
                    }
                });

                const isFiltering = term !== '' || jenisVal !== 'all' || lokasiVal !== 'all';

                // Desktop empty/no-results state
                const noResultsRow = container.querySelector('.no-results-row');
                const emptyRow = container.querySelector('.empty-row');
                if (noResultsRow) {
                    if (visibleDesktop === 0 && rows.length > 0 && isFiltering) {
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
                    if (visibleMobile === 0 && cards.length > 0 && isFiltering) {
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
