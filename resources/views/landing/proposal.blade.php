@extends('landing.layout')
@section('title', 'Status & Panduan Proposal')

@section('content')
    <div class="proposal-page-wrapper">
        <div class="container py-4 py-md-5">

            {{-- HEADER --}}
            <div class="text-center mb-5 reveal">
                <span class="proposal-badge">
                    <i class="bi bi-file-earmark-check-fill me-2"></i>Proposal Tracker
                </span>
                <h1 class="proposal-title-script" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(3rem, 7vw, 4.8rem); color: var(--text-primary) !important; text-shadow: none;">
                    Proposal <span style="font-family: 'Dancing Script', cursive; font-weight: normal; color: var(--primary); text-transform: none; font-size: clamp(3.2rem, 7.5vw, 5.2rem);">Tracker</span>
                </h1>
                <p class="proposal-main-subtitle">Lacak status proposal Anda secara real-time.</p>
            </div>

            {{-- Alert Messages --}}
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm p-4 rounded-4 mb-4 text-dark" style="background: rgba(16, 185, 129, 0.15); border-left: 5px solid #10b981 !important;">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-success fs-3"></i>
                        <div>
                            <h5 class="fw-bold mb-1 text-success">Berhasil!</h5>
                            <p class="mb-0 text-muted-dark" style="color: #1e293b;">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Waiting List Info Box --}}
            <div class="card border-0 shadow-sm rounded-4 mb-5 reveal" style="background: linear-gradient(135deg, rgba(81, 22, 208, 0.05) 0%, rgba(81, 22, 208, 0.02) 100%); border: 1px solid rgba(81, 22, 208, 0.1) !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="bi bi-info-circle-fill fs-4" style="color: #5116d0;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Informasi Sistem Antrean (Waiting List)</h5>
                            <p class="text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6; color: #475569 !important;">
                                Pengajuan proposal tenant di Pakuan Food Court menggunakan <strong>Sistem Waiting List (Daftar Antrean)</strong>. Seluruh proposal yang masuk akan diseleksi secara berkala berdasarkan ketersediaan slot/kios dan kesesuaian kategori usaha. 
                                <br>
                                <span class="fw-semibold" style="color: #5116d0;">Mohon tunggu informasi selanjutnya dari pihak manajemen Pakuan Food Court jika proposal Anda lolos seleksi awal.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BAGIAN FILTER (JENIS, LOKASI, STATUS, SEARCH) --}}
            <div class="row justify-content-center mb-5">
                <div class="col-lg-10 reveal">
                    <form action="" method="GET" class="row g-3 justify-content-center" onsubmit="event.preventDefault(); filterProposals()">
                        {{-- Search Bar --}}
                        <div class="col-md-12">
                            <div class="filter-wrapper-3d" style="padding: 4px 6px;">
                                <span class="filter-icon"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" id="proposalSearch" class="filter-select-3d" style="border: none; background: transparent; font-weight: 500;" placeholder="Cari berdasarkan judul proposal atau nama pengaju..." value="{{ request('search') }}" onkeyup="filterProposals()">
                                <button type="button" class="search-btn-3d" onclick="filterProposals()">Cari</button>
                            </div>
                        </div>

                        {{-- Filter Jenis Usaha --}}
                        <div class="col-md-4">
                            <div class="filter-wrapper-3d">
                                <span class="filter-icon"><i class="bi bi-funnel-fill"></i></span>
                                <select name="jenis" class="filter-select-3d" onchange="this.form.submit()">
                                    <option value="all">Semua Jenis Usaha</option>
                                    @foreach ($jenisUsahaList as $jenis)
                                        <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>
                                            {{ $jenis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Filter Lokasi Diinginkan --}}
                        <div class="col-md-4">
                            <div class="filter-wrapper-3d">
                                <span class="filter-icon"><i class="bi bi-geo-alt-fill"></i></span>
                                <select name="lokasi" class="filter-select-3d" onchange="this.form.submit()">
                                    <option value="all">Semua Lokasi / Slot</option>
                                    @foreach ($lokasiList as $lokasi)
                                        <option value="{{ $lokasi }}" {{ request('lokasi') == $lokasi ? 'selected' : '' }}>
                                            {{ $lokasi }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Filter Status Akhir --}}
                        <div class="col-md-4">
                            <div class="filter-wrapper-3d">
                                <span class="filter-icon"><i class="bi bi-check-circle-fill"></i></span>
                                <select name="status_akhir" class="filter-select-3d" onchange="this.form.submit()">
                                    <option value="all">Semua Status</option>
                                    <option value="diajukan" {{ request('status_akhir') == 'diajukan' ? 'selected' : '' }}>BELUM DIPROSES</option>
                                    <option value="diproses" {{ request('status_akhir') == 'diproses' ? 'selected' : '' }}>DALAM SELEKSI</option>
                                    <option value="disetujui" {{ request('status_akhir') == 'disetujui' ? 'selected' : '' }}>DISETUJUI</option>
                                    <option value="ditolak" {{ request('status_akhir') == 'ditolak' ? 'selected' : '' }}>DITOLAK</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    <div class="text-center mt-3 d-none d-md-block">
                        <small class="text-muted fst-italic">
                            *Menampilkan urutan dari proposal yang masuk lebih awal.
                        </small>
                    </div>
                </div>
            </div>

            {{-- HEADER JUDUL --}}
            <div class="row justify-content-center mb-3">
                <div class="col-lg-12 reveal">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="fw-bold mb-1 text-dark-bold">Status Pengajuan</h4>
                            <p class="text-muted small mb-0">
                                @if (request('jenis'))
                                    Kategori: <strong class="text-primary-light">{{ request('jenis') }}</strong>
                                @else
                                    Daftar semua proposal masuk.
                                @endif
                            </p>
                        </div>
                        <i class="bi bi-card-checklist d-none d-md-block"
                            style="font-size: 2rem; color: var(--primary-light); opacity: 0.4;"></i>
                    </div>
                </div>
            </div>

            {{-- ========================================================== --}}
            {{-- STATUS GROUPS SECTION VIEW --}}
            {{-- ========================================================== --}}
            <div class="row justify-content-center g-4">
                {{-- SECTION: BELUM DIPROSES --}}
                <div class="col-12 mb-4 reveal" id="sec-belum-diproses">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="badge rounded-circle p-2" style="background: rgba(2, 132, 199, 0.1); color: #0284c7;">
                            <i class="bi bi-file-earmark-text"></i>
                        </span>
                        <h4 class="fw-bold mb-0 text-dark-bold fs-5">
                            Belum Diproses 
                            <span class="badge bg-info bg-opacity-20 text-info rounded-pill px-2.5 py-1 text-xs ms-2">{{ $belumDiproses->count() }}</span>
                        </h4>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $belumDiproses, 'emptyText' => 'Belum ada proposal dengan status belum diproses.'])
                </div>

                {{-- SECTION: DALAM SELEKSI --}}
                <div class="col-12 mb-4 reveal" id="sec-dalam-seleksi">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="badge rounded-circle p-2" style="background: rgba(217, 119, 6, 0.1); color: #d97706;">
                            <i class="bi bi-arrow-repeat"></i>
                        </span>
                        <h4 class="fw-bold mb-0 text-dark-bold fs-5">
                            Dalam Seleksi 
                            <span class="badge bg-warning bg-opacity-20 text-warning rounded-pill px-2.5 py-1 text-xs ms-2">{{ $dalamSeleksi->count() }}</span>
                        </h4>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $dalamSeleksi, 'emptyText' => 'Belum ada proposal yang dalam tahap seleksi.'])
                </div>

                {{-- SECTION: DISETUJUI --}}
                <div class="col-12 mb-4 reveal" id="sec-disetujui">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="badge rounded-circle p-2" style="background: rgba(5, 150, 105, 0.1); color: #059669;">
                            <i class="bi bi-check-circle"></i>
                        </span>
                        <h4 class="fw-bold mb-0 text-dark-bold fs-5">
                            Disetujui 
                            <span class="badge bg-success bg-opacity-20 text-success rounded-pill px-2.5 py-1 text-xs ms-2">{{ $disetujui->count() }}</span>
                        </h4>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $disetujui, 'emptyText' => 'Belum ada proposal yang disetujui.'])
                </div>

                {{-- SECTION: DITOLAK --}}
                <div class="col-12 mb-4 reveal" id="sec-ditolak">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="badge rounded-circle p-2" style="background: rgba(220, 38, 38, 0.1); color: #dc2626;">
                            <i class="bi bi-x-circle"></i>
                        </span>
                        <h4 class="fw-bold mb-0 text-dark-bold fs-5">
                            Ditolak 
                            <span class="badge bg-danger bg-opacity-20 text-danger rounded-pill px-2.5 py-1 text-xs ms-2">{{ $ditolak->count() }}</span>
                        </h4>
                    </div>
                    @include('landing.partials.proposal_table', ['proposalItems' => $ditolak, 'emptyText' => 'Belum ada proposal yang ditolak.'])
                </div>
            </div>

            {{-- BAGIAN PANDUAN --}}
            <div class="row justify-content-center mt-5">
                <div class="col-lg-8 reveal-3d">
                    <div class="panduan-card-3d text-center">
                        <div class="panduan-glow"></div>
                        <h5 class="fw-bold text-gradient mb-3">Ingin Mengajukan Proposal?</h5>
                        <p class="text-muted mb-4">Silakan hubungi admin kami untuk informasi lebih lanjut.</p>
                        @php
                            $noHp = '6281398082771';
                            $pesan = 'Halo Admin, saya ingin menanyakan perihal syarat dan ketentuan pengajuan proposal tenant di Pakuan Food Court.';
                            $linkWa = 'https://wa.me/' . $noHp . '?text=' . urlencode($pesan);
                        @endphp
                        <a href="{{ $linkWa }}" target="_blank" class="btn-panduan-3d">
                            <i class="bi bi-whatsapp me-2"></i> Hubungi Admin
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .proposal-page-wrapper {
            background: radial-gradient(ellipse at 50% 10%, rgba(99, 102, 241, 0.06) 0%, transparent 50%),
                var(--bg-dark);
            min-height: 80vh;
        }

        .proposal-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(var(--primary-rgb), 0.1);
            border: 1px solid rgba(var(--primary-rgb), 0.2);
            color: var(--primary-light);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .proposal-title-script {
            font-family: 'Dancing Script', 'Caveat', cursive;
            font-weight: 700;
            font-size: clamp(3rem, 6.5vw, 4.5rem);
            line-height: 1.15;
            margin-bottom: 14px;
            color: #ffffff !important;
            letter-spacing: 0.01em;
            text-shadow: 0 6px 20px rgba(81, 22, 208, 0.4);
        }

        .proposal-main-subtitle {
            color: #475569;
            font-size: 1.1rem;
        }

        .text-primary-light {
            color: var(--primary-light) !important;
        }

        /* Filter */
        .filter-wrapper-3d {
            display: flex;
            align-items: center;
            background: rgba(var(--bg-surface-rgb), 0.6);
            border: 1px solid var(--border-light);
            border-radius: 16px;
            overflow: hidden;
            backdrop-filter: blur(10px);
            padding: 6px;
        }

        .filter-icon {
            padding: 0 16px;
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .filter-select-3d {
            flex: 1;
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-weight: 600;
            padding: 12px 8px;
            outline: none;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .search-btn-3d {
            background: var(--primary);
            color: #ffffff !important;
            border: none;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            margin-right: 4px;
            transition: all 0.3s ease;
        }
        .search-btn-3d:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.25);
        }

        /* Pagination Styling */
        .pagination-wrapper-3d {
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }
        .pagination-wrapper-3d .pagination {
            gap: 6px;
            margin-bottom: 0;
        }
        .pagination-wrapper-3d .page-item .page-link {
            background: rgba(var(--bg-surface-rgb), 0.6);
            border: 1px solid var(--border-light);
            color: var(--text-primary);
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: 700;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        .pagination-wrapper-3d .page-item.active .page-link {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.25);
        }
        .pagination-wrapper-3d .page-item:not(.active) .page-link:hover {
            background: rgba(var(--primary-rgb), 0.1);
            color: var(--primary-light);
            border-color: rgba(var(--primary-rgb), 0.3);
            transform: translateY(-2px);
        }
        .pagination-wrapper-3d .page-item.disabled .page-link {
            background: rgba(255,255,255,0.02);
            color: rgba(var(--text-primary-rgb), 0.3);
            border-color: var(--border-light);
            opacity: 0.5;
            cursor: not-allowed;
        }

        .filter-select-3d option {
            background: var(--bg-dark-2);
            color: var(--text-primary);
        }

        .filter-btn-3d {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .filter-btn-3d:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(var(--primary-rgb), 0.4);
        }

        /* Table Card 3D */
        .table-card-3d {
            background: #ffffff;
            border: 1px solid rgba(81, 22, 208, 0.14);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(81, 22, 208, 0.08);
        }

        .table-3d {
            width: 100%;
            border-collapse: collapse;
        }

        .table-3d thead tr {
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.15) 0%, rgba(var(--primary-rgb), 0.05) 100%);
        }

        .table-3d th {
            padding: 16px 20px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--primary-light);
            border-bottom: 1px solid var(--border);
        }

        .table-3d td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .table-3d tbody tr {
            transition: all 0.3s ease;
        }

        .table-3d tbody tr:hover {
            background: rgba(var(--primary-rgb), 0.05);
        }

        .table-3d tbody tr:last-child td {
            border-bottom: none;
        }

        .jenis-badge-3d {
            display: inline-flex;
            align-items: center;
            background: rgba(var(--primary-rgb), 0.08);
            border: 1px solid rgba(var(--primary-rgb), 0.15);
            color: var(--primary-light);
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-badge-3d {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-approved {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.1);
        }

        .status-rejected {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.1);
        }

        .status-process {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
            box-shadow: 0 0 15px rgba(245, 158, 11, 0.1);
        }

        .status-submitted {
            background: rgba(56, 189, 248, 0.15);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.3);
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.1);
        }

        .status-pending {
            background: rgba(148, 163, 184, 0.15);
            color: #94a3b8;
            border: 1px solid rgba(148, 163, 184, 0.3);
        }

        /* Mobile Cards */
        .mobile-proposal-card {
            background: linear-gradient(145deg, rgba(var(--bg-surface-rgb), 0.6) 0%, rgba(var(--bg-dark-rgb), 0.8) 100%);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
            margin-bottom: 12px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .mobile-proposal-card:hover {
            border-color: rgba(var(--primary-rgb), 0.3);
        }

        /* Panduan Card */
        .panduan-card-3d {
            background: linear-gradient(145deg, rgba(var(--bg-surface-rgb), 0.6) 0%, rgba(var(--bg-dark-rgb), 0.8) 100%);
            border: 1px solid var(--border-light);
            border-radius: 24px;
            padding: 40px;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .panduan-card-3d::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(var(--primary-rgb), 0.5), transparent);
        }

        .panduan-glow {
            position: absolute;
            top: -80px;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 200px;
            background: rgba(var(--primary-rgb), 0.08);
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
        }

        .btn-panduan-3d {
            display: inline-flex;
            align-items: center;
            background: rgba(var(--primary-rgb), 0.1);
            border: 1px solid rgba(var(--primary-rgb), 0.3);
            color: var(--primary-light);
            padding: 12px 28px;
            border-radius: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.4s ease;
        }

        .btn-panduan-3d:hover {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(var(--primary-rgb), 0.4);
        }

        
    /* ========== THEME SUPPORT FOR PROPOSAL SPESIFIC ========== */
    html[data-theme='light'] .fw-bold.text-white { color: var(--text-primary) !important; }
    html[data-theme='light'] .table-3d th { color: var(--text-primary); }
    html[data-theme='light'] .proposal-page-wrapper {
        background: radial-gradient(ellipse at 50% 10%, rgba(99, 102, 241, 0.05) 0%, transparent 50%), var(--bg-dark);
    }
    </style>
    <script>
        function filterProposals() {
            const term = (document.getElementById('proposalSearch')?.value || '').toLowerCase().trim();
            const sections = ['sec-belum-diproses', 'sec-dalam-seleksi', 'sec-disetujui', 'sec-ditolak'];
            
            sections.forEach(secId => {
                const container = document.getElementById(secId);
                if (!container) return;
                
                let visibleCount = 0;
                
                // Desktop rows filter
                const rows = container.querySelectorAll('.proposal-row');
                rows.forEach(row => {
                    const searchText = (row.getAttribute('data-search') || '').toLowerCase();
                    if (searchText.includes(term)) {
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
                    if (searchText.includes(term)) {
                        card.style.setProperty('display', '', 'important');
                        visibleCount++;
                    } else {
                        card.style.setProperty('display', 'none', 'important');
                    }
                });
                
                // Show/hide no-results message for desktop table
                const noResultsRow = container.querySelector('.no-results-row');
                const emptyRow = container.querySelector('.empty-row');
                if (noResultsRow) {
                    if (visibleCount === 0 && rows.length > 0) {
                        noResultsRow.style.setProperty('display', '', 'important');
                        if (emptyRow) emptyRow.style.setProperty('display', 'none', 'important');
                    } else {
                        noResultsRow.style.setProperty('display', 'none', 'important');
                        if (emptyRow && term === '') emptyRow.style.setProperty('display', '', 'important');
                    }
                }
                
                // Show/hide no-results message for mobile view
                const noResultsMobile = container.querySelector('.no-results-mobile');
                if (noResultsMobile) {
                    if (visibleCount === 0 && cards.length > 0) {
                        noResultsMobile.style.setProperty('display', '', 'important');
                    } else {
                        noResultsMobile.style.setProperty('display', 'none', 'important');
                    }
                }
            });
        }
    </script>
@endsection
