@extends('layouts.app')
@section('title', 'Aktivitas Penawaran Terbaru')

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════
           DESIGN SYSTEM — ACTIVITY FEED
           ═══════════════════════════════════════════ */
        :root {
            --bg: #F8F6F1;
            --bg-warm: #F2EDE4;
            --surface: #FFFFFF;
            --ink: #1B1918;
            --ink-soft: #44403C;
            --muted: #A8A29E;
            --accent: #C8963E;
            --accent-dark: #A67B2E;
            --accent-light: #E8D5AD;
            --accent-pale: #FDF8EE;
            --border: #E7E5E4;
            --border-light: #F0EEEC;
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --radius-full: 100px;
            --font-serif: 'Playfair Display', 'Georgia', serif;
            --font-sans: 'Inter', system-ui, sans-serif;
        }

        /* ── BASE ──────────────────────────────── */
        .af-page {
            min-height: 100vh;
            background: var(--bg);
            font-family: var(--font-sans);
            color: var(--ink);
            padding: 64px 24px 100px;
        }

        .af-container {
            max-width: 960px;
            margin: 0 auto;
        }

        /* ── HEADER ─────────────────────────────── */
        .af-hero {
            text-align: center;
            margin-bottom: 48px;
            animation: afFadeIn 0.6s ease-out;
        }

        .af-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent-pale);
            border: 1px solid var(--accent-light);
            padding: 7px 18px;
            border-radius: var(--radius-full);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--accent-dark);
            margin-bottom: 24px;
        }

        .af-hero-badge .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22C55E;
            box-shadow: 0 0 8px rgba(34, 197, 94, 0.5);
            animation: pulseGreen 2s infinite;
        }

        @keyframes pulseGreen {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.8);
                opacity: 0;
            }
        }

        .af-hero-title {
            font-family: var(--font-serif);
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 600;
            line-height: 1.15;
            color: var(--ink);
            letter-spacing: -0.02em;
            margin-bottom: 12px;
        }

        .af-hero-title em {
            font-style: italic;
            background: linear-gradient(135deg, var(--accent), #D4A853, #E8C46A);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .af-hero-desc {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--muted);
        }

        @keyframes afFadeIn {
            from {
                opacity: 0;
                transform: translateY(-16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── DESKTOP TABLE ─────────────────────── */
        .af-table-wrap {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03), 0 4px 12px rgba(0, 0, 0, 0.02);
            animation: afFadeUp 0.6s ease-out 0.1s both;
        }

        @keyframes afFadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .af-table {
            width: 100%;
            text-align: left;
            border-collapse: collapse;
        }

        .af-table thead tr {
            background: var(--ink);
        }

        .af-table thead th {
            padding: 18px 28px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--accent-light);
        }

        .af-table thead th:last-child {
            text-align: right;
        }

        .af-table tbody tr {
            border-bottom: 1px solid var(--border-light);
            transition: all 0.2s ease;
        }

        .af-table tbody tr:last-child {
            border-bottom: none;
        }

        .af-table tbody tr:hover {
            background: var(--accent-pale);
        }

        .af-table tbody td {
            padding: 20px 28px;
            vertical-align: middle;
        }

        .af-table tbody td:last-child {
            text-align: right;
        }

        /* Table Cell Contents */
        .af-time {
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
        }

        .af-bidder {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .af-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--bg);
            border: 1.5px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
            color: var(--ink-soft);
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .af-bidder-name {
            font-weight: 700;
            color: var(--ink);
            font-size: 14px;
        }

        .af-asset-link {
            color: var(--accent-dark);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: color 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .af-asset-link:hover {
            color: var(--accent);
        }

        .af-asset-link::after {
            content: '→';
            font-size: 12px;
            opacity: 0;
            transform: translateX(-4px);
            transition: all 0.2s ease;
        }

        .af-table tbody tr:hover .af-asset-link::after {
            opacity: 1;
            transform: translateX(0);
        }

        .af-amount {
            font-weight: 800;
            color: var(--ink);
            font-size: 15px;
            font-variant-numeric: tabular-nums;
        }

        .af-table-empty {
            text-align: center;
            padding: 64px 28px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        /* ── MOBILE CARDS ──────────────────────── */
        .af-mobile-feed {
            display: none;
        }

        @media (max-width: 768px) {
            .af-table-wrap {
                display: none;
            }

            .af-mobile-feed {
                display: block;
            }
        }

        .af-mobile-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 20px;
            margin-bottom: 12px;
            transition: all 0.2s ease;
            animation: afFadeUp 0.5s ease-out both;
        }

        .af-mobile-card:nth-child(1) {
            animation-delay: 0.05s;
        }

        .af-mobile-card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .af-mobile-card:nth-child(3) {
            animation-delay: 0.15s;
        }

        .af-mobile-card:nth-child(4) {
            animation-delay: 0.2s;
        }

        .af-mobile-card:nth-child(5) {
            animation-delay: 0.25s;
        }

        .af-mobile-card:hover {
            border-color: var(--accent-light);
            box-shadow: 0 4px 16px rgba(200, 150, 62, 0.08);
        }

        .af-mobile-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px;
        }

        .af-mobile-bidder {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .af-mobile-bidder-name {
            font-weight: 700;
            font-size: 14px;
            color: var(--ink);
        }

        .af-mobile-bidder-time {
            font-size: 11px;
            color: var(--muted);
            margin-top: 2px;
        }

        .af-mobile-amount-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            text-align: right;
            margin-bottom: 2px;
        }

        .af-mobile-amount-value {
            font-size: 15px;
            font-weight: 800;
            color: var(--accent-dark);
        }

        .af-mobile-asset {
            background: var(--bg);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-sm);
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .af-mobile-asset-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .af-mobile-asset-link {
            font-size: 13px;
            font-weight: 700;
            color: var(--ink);
            text-decoration: none;
        }

        .af-mobile-asset-arrow {
            color: var(--muted);
        }

        .af-mobile-empty {
            text-align: center;
            padding: 64px 24px;
            background: var(--surface);
            border: 2px dashed var(--border);
            border-radius: var(--radius-lg);
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        /* ── PAGINATION ────────────────────────── */
        .af-pagination {
            margin-top: 48px;
            display: flex;
            justify-content: center;
        }

        .af-pagination .pagination {
            display: flex;
            gap: 8px;
            list-style: none;
            padding: 0;
            margin: 0;
            align-items: center;
        }

        .af-pagination .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            height: 42px;
            padding: 0 12px;
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            color: var(--ink-soft);
            font-family: var(--font-sans);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .af-pagination .page-link:hover {
            border-color: var(--accent);
            color: var(--accent-dark);
            transform: translateY(-2px);
        }

        .af-pagination .page-item.active .page-link {
            background: var(--ink);
            border-color: var(--ink);
            color: var(--accent-light);
            box-shadow: 0 4px 16px rgba(27, 25, 24, 0.2);
        }

        .af-pagination .page-item.disabled .page-link {
            opacity: 0.4;
            pointer-events: none;
        }

        /* ── RESPONSIVE ────────────────────────── */
        @media (max-width: 640px) {
            .af-page {
                padding: 40px 16px 80px;
            }
        }
    </style>

    <div class="af-page">
        <div class="af-container">

            {{-- ═══ HEADER ═══ --}}
            <div class="af-hero">
                <div class="af-hero-badge">
                    <span class="dot"></span>
                    Realtime Feed
                </div>
                <h2 class="af-hero-title">Aktivitas <em>Live</em></h2>
                <p class="af-hero-desc">Transparansi Penawaran Aset</p>
            </div>

            {{-- ═══ DESKTOP TABLE ═══ --}}
            <div class="af-table-wrap">
                <table class="af-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Nama Penawar</th>
                            <th>Aset Barang</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBids as $bid)
                            <tr>
                                <td>
                                    <span class="af-time">{{ $bid->created_at->diffForHumans() }}</span>
                                </td>
                                <td>
                                    <div class="af-bidder">
                                        <div class="af-avatar">{{ strtoupper(substr($bid->nama_penawar, 0, 2)) }}</div>
                                        <span class="af-bidder-name">{{ $bid->nama_penawar }}</span>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ route('public.lelang.show', $bid->barang_lelang_id) }}"
                                        class="af-asset-link">
                                        {{ $bid->barangLelang->nama_barang ?? 'Aset Terhapus' }}
                                    </a>
                                </td>
                                <td>
                                    <span class="af-amount">Rp
                                        {{ number_format($bid->nominal_tawaran, 0, ',', '.') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="af-table-empty">Belum ada aktivitas penawaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ═══ MOBILE CARDS ═══ --}}
            <div class="af-mobile-feed">
                @forelse($recentBids as $bid)
                    <div class="af-mobile-card">
                        <div class="af-mobile-top">
                            <div class="af-mobile-bidder">
                                <div class="af-avatar">{{ strtoupper(substr($bid->nama_penawar, 0, 2)) }}</div>
                                <div>
                                    <div class="af-mobile-bidder-name">{{ $bid->nama_penawar }}</div>
                                    <div class="af-mobile-bidder-time">{{ $bid->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div>
                                <div class="af-mobile-amount-label">Tawaran</div>
                                <div class="af-mobile-amount-value">Rp
                                    {{ number_format($bid->nominal_tawaran, 0, ',', '.') }}</div>
                            </div>
                        </div>

                        <div class="af-mobile-asset">
                            <div>
                                <div class="af-mobile-asset-label">Aset Barang</div>
                                <a href="{{ route('public.lelang.show', $bid->barang_lelang_id) }}"
                                    class="af-mobile-asset-link">
                                    {{ $bid->barangLelang->nama_barang ?? 'Aset Terhapus' }}
                                </a>
                            </div>
                            <span class="af-mobile-asset-arrow">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5">
                                    <path d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="af-mobile-empty">Belum ada aktivitas penawaran.</div>
                @endforelse
            </div>

            {{-- ═══ PAGINATION ═══ --}}
            @if ($recentBids->hasPages())
                <div class="af-pagination">
                    {{ $recentBids->links('pagination::bootstrap-4') }}
                </div>
            @endif

        </div>
    </div>

@endsection
