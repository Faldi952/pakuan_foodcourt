@extends('landing.layout')
@section('title', 'Info Sewa Kios - Pakuan Food Court')

@section('content')

<style>
    /* ========== HEADER 3D WITH VIBRANT GRADIENT ========== */
    .sewa-header-3d {
        padding: 4.5rem 0 5rem;
        background: linear-gradient(135deg, #5116d0 0%, #4e0ccc 45%, #006d37 100%);
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .header-grid-bg {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
        background-size: 50px 50px;
        mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
        -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
    }

    .header-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
    }

    .orb-s1 {
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.15);
        top: -200px;
        right: -100px;
    }

    .orb-s2 {
        width: 300px;
        height: 300px;
        background: rgba(245, 158, 11, 0.2);
        bottom: -150px;
        left: -100px;
    }

    .sewa-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 700;
        margin-bottom: 16px;
        backdrop-filter: blur(10px);
    }

    .sewa-title-script {
        color: #ffffff;
        text-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        margin-bottom: 1rem;
    }

    .sewa-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
    }

    /* 3D Glass Stats */
    .stats-section-3d {
        margin-top: -40px;
        position: relative;
        z-index: 10;
        margin-bottom: 3rem;
    }

    .stat-card-3d {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(81, 22, 208, 0.12);
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card-3d:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(81, 22, 208, 0.15);
    }

    .highlight-card-3d {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
    }

    .highlight-card-3d h3 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 4px;
        color: #ffffff;
    }

    .highlight-card-3d p {
        font-size: 1rem;
        font-weight: 600;
        opacity: 0.9;
        margin: 0;
        color: #ffffff;
    }

    .stat-bg-icon {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 6rem;
        opacity: 0.15;
        pointer-events: none;
    }

    .progress-bar-3d {
        background: rgba(255, 255, 255, 0.25);
        height: 8px;
        border-radius: 10px;
        margin-top: 15px;
        overflow: hidden;
    }

    .progress-fill-3d {
        background: #ffffff;
        height: 100%;
        border-radius: 10px;
    }

    .click-hint-3d {
        font-size: 0.75rem;
        opacity: 0.8;
        margin-top: 10px;
        display: flex;
        align-items: center;
        gap: 4px;
        color: #ffffff;
    }

    .detail-card-3d {
        background: rgba(255, 255, 255, 0.95);
    }

    .area-mini-stat-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .area-mini-stat-3d:hover {
        background: #ffffff;
        border-color: #5116d0;
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(81, 22, 208, 0.1);
    }

    .area-count-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .count-avail {
        background: rgba(16, 185, 129, 0.15);
        color: #059669;
    }

    .count-full {
        background: rgba(100, 116, 139, 0.15);
        color: #64748b;
    }

    /* 3D Map Section & Toolbar */
    .map-toolbar-card {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(81, 22, 208, 0.15);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .map-filter-btn {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 700;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .map-filter-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
        transform: translateY(-1px);
    }

    .map-filter-btn.active {
        background: #5116d0;
        color: #ffffff;
        border-color: #5116d0;
        box-shadow: 0 4px 14px rgba(81, 22, 208, 0.35);
    }

    .filter-avail-btn {
        background: rgba(16, 185, 129, 0.12);
        color: #059669;
        border-color: rgba(16, 185, 129, 0.35);
    }

    .filter-avail-btn.active {
        background: #10b981;
        color: #ffffff;
        border-color: #10b981;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.45);
    }

    .avail-pulse-dot {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: dotPulse 1.5s infinite;
        margin-right: 4px;
    }

    @keyframes dotPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .map-search-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 50px;
        overflow: hidden;
        padding-left: 10px;
    }

    .map-search-box input {
        box-shadow: none !important;
        background: transparent;
        font-size: 0.85rem;
    }

    /* 3D WebGL Canvas Container */
    .map-viewer-wrapper {
        position: relative;
        width: 100%;
        height: 640px;
        background: radial-gradient(ellipse at center, #1e293b 0%, #090d16 100%);
        border-radius: 28px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3), inset 0 0 40px rgba(0, 0, 0, 0.5);
    }

    .webgl-canvas-container {
        width: 100%;
        height: 100%;
        position: relative;
        overflow: hidden;
        cursor: grab;
    }

    .webgl-canvas-container:active {
        cursor: grabbing;
    }

    #threeDCanvas {
        width: 100% !important;
        height: 100% !important;
        display: block;
        outline: none;
    }

    /* Floating On-Screen Controls */
    .map-floating-controls {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 50;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .control-group-3d {
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 16px;
        padding: 4px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
    }

    .ctrl-btn {
        background: transparent;
        border: none;
        color: #ffffff;
        min-width: 40px;
        height: 38px;
        padding: 0 8px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ctrl-btn:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #38bdf8;
    }

    .ctrl-btn.active {
        background: #5116d0;
        color: #ffffff;
        box-shadow: 0 0 12px rgba(81, 22, 208, 0.6);
    }

    /* Gesture Hint */
    .map-gesture-hint {
        position: absolute;
        top: 16px;
        left: 16px;
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: rgba(255, 255, 255, 0.9);
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        pointer-events: none;
        z-index: 40;
    }

    /* Overlay Legend */
    .map-overlay-legend {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0) 100%);
        padding: 24px 20px 14px;
        z-index: 40;
        pointer-events: none;
    }

    .legend-indicator {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }

    .legend-green { background: #10b981; box-shadow: 0 0 8px #10b981; }
    .legend-gray { background: #64748b; }

    /* Gallery Cards */
    .gallery-section-3d {
        padding: 4rem 0;
    }

    .gallery-card-3d {
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(81, 22, 208, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .gallery-card-3d:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px rgba(81, 22, 208, 0.15);
    }

    .gallery-img-3d {
        position: relative;
        height: 220px;
        overflow: hidden;
    }

    .gallery-img-3d img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-card-3d:hover .gallery-img-3d img {
        transform: scale(1.08);
    }

    .gallery-size-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        color: #ffffff;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .gallery-overlay-3d {
        position: absolute;
        inset: 0;
        background: rgba(81, 22, 208, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.95rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .gallery-card-3d:hover .gallery-overlay-3d {
        opacity: 1;
    }

    .gallery-info-3d {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    /* Rules & Promo */
    .rules-section-3d {
        padding: 3rem 0;
    }

    .rules-card-3d {
        background: #ffffff;
        border-radius: 24px;
        padding: 32px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.06);
        border: 1px solid rgba(81, 22, 208, 0.08);
    }

    .rules-title-3d {
        font-weight: 800;
        color: #1e1b4b;
        margin-bottom: 24px;
    }

    .rules-list-3d {
        list-style: none;
        padding: 0;
        margin: 0 0 28px;
    }

    .rules-list-3d li {
        display: flex;
        gap: 16px;
        margin-bottom: 18px;
    }

    .rule-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(81, 22, 208, 0.1);
        color: #5116d0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .rules-list-3d strong {
        display: block;
        color: #1e293b;
        font-size: 0.95rem;
    }

    .rules-list-3d p {
        margin: 0;
        color: #64748b;
        font-size: 0.85rem;
    }

    .btn-rules-3d {
        display: inline-flex;
        align-items: center;
        background: #5116d0;
        color: #ffffff;
        padding: 12px 28px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(81, 22, 208, 0.3);
    }

    .btn-rules-3d:hover {
        background: #4338ca;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(81, 22, 208, 0.4);
    }

    .promo-card-3d {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
        border-radius: 24px;
        padding: 36px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 45px rgba(30, 27, 75, 0.3);
    }

    .promo-badge-3d {
        background: #f59e0b;
        color: #000;
        font-weight: 900;
        font-size: 0.75rem;
        padding: 4px 12px;
        border-radius: 50px;
        display: inline-block;
        margin-bottom: 16px;
    }

    .promo-title-3d {
        font-size: 2.8rem;
        font-weight: 900;
        color: #fef08a;
        line-height: 1;
        margin-bottom: 8px;
    }

    .promo-desc-3d {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
        margin-bottom: 16px;
    }

    .promo-features-3d {
        display: flex;
        flex-direction: column;
        gap: 8px;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem;
    }

    /* Menu Explorers */
    .explorer-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(81, 22, 208, 0.08);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .explorer-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 25px 50px rgba(81, 22, 208, 0.12);
    }

    .explorer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .explorer-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(81, 22, 208, 0.1);
        color: #5116d0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .explorer-count-badge {
        background: #f1f5f9;
        color: #475569;
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .explorer-body h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: #1e1b4b;
        margin-bottom: 8px;
    }

    .explorer-body p {
        color: #64748b;
        font-size: 0.88rem;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    .explorer-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-weight: 700;
        color: #5116d0;
        font-size: 0.88rem;
    }

    .menu-grid-reference {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        max-height: 380px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .reference-chip {
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 600;
    }

    .active-chip {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }

    .recommended-chip {
        background: rgba(245, 158, 11, 0.1);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .search-wrapper-3d {
        position: relative;
        width: 100%;
    }

    .search-icon-3d {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .search-input-3d {
        width: 100%;
        padding: 10px 14px 10px 40px;
        border-radius: 50px;
        border: 1px solid #e2e8f0;
        font-size: 0.88rem;
        outline: none;
    }

    /* Slot Section 3D */
    .slot-section-3d {
        padding: 4rem 0;
    }

    .area-group-3d {
        margin-bottom: 4rem;
    }

    .area-header-3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid rgba(81, 22, 208, 0.1);
    }

    .area-info-3d {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .area-icon-3d {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #5116d0;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
    }

    .area-title-3d {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1e1b4b;
        margin: 0;
    }

    .area-subtitle-3d {
        color: #059669;
        font-weight: 700;
        font-size: 0.85rem;
        margin: 0;
    }

    .area-price-tag-3d {
        text-align: right;
    }

    .area-price-tag-3d small {
        display: block;
        color: #64748b;
        font-size: 0.75rem;
    }

    .price-amount-3d {
        font-size: 1.4rem;
        font-weight: 800;
        color: #059669;
    }

    .slot-card-3d {
        background: #ffffff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(81, 22, 208, 0.08);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .slot-card-3d:hover {
        transform: translateY(-6px);
        box-shadow: 0 25px 50px rgba(81, 22, 208, 0.15);
    }

    .available-icon-wrapper-3d {
        position: relative;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .available-icon-3d {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    .price-bubble-3d {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        padding: 6px 14px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.85rem;
    }

    .available-title-3d {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1e1b4b;
        margin-bottom: 4px;
    }

    .available-code-3d {
        font-size: 0.9rem;
        color: #64748b;
        margin-bottom: 12px;
    }

    .code-highlight-3d {
        font-weight: 800;
        color: #5116d0;
        background: rgba(81, 22, 208, 0.1);
        padding: 2px 8px;
        border-radius: 6px;
    }

    .available-text-3d {
        font-size: 0.85rem;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 20px;
    }

    .btn-wa-3d {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #25d366;
        color: #ffffff;
        padding: 10px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
        box-shadow: 0 6px 16px rgba(37, 211, 102, 0.3);
        transition: all 0.2s ease;
    }

    .btn-wa-3d:hover {
        background: #1eb956;
        color: #ffffff;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .map-viewer-wrapper {
            height: 480px;
            border-radius: 20px;
        }
        .ctrl-btn {
            min-width: 34px;
            height: 34px;
            font-size: 0.72rem;
            padding: 0 4px;
        }
        .map-gesture-hint {
            font-size: 0.68rem;
            padding: 4px 10px;
        }
    }
</style>

    {{-- 1. LOGIC PENGHITUNG --}}
    @php
        $totalAllSlots = 0;
        $totalAvailable = 0;
        $areaStats = [];

        $hargaKecil = null;
        $hargaSedang = null;
        $hargaBesar = null;

        foreach ($occupancyData as $index => $area) {
            $availableInArea = collect($area['slots'])->where('status', 'Kosong')->count();
            $totalInArea = count($area['slots']);
            $totalAllSlots += $totalInArea;
            $totalAvailable += $availableInArea;

            $areaStats[] = [
                'index' => $index,
                'name' => $area['nama_area'],
                'available' => $availableInArea,
                'total' => $totalInArea,
            ];

            // Extract price for each tenant type
            $areaNameLower = strtolower($area['nama_area']);
            if (str_contains($areaNameLower, 'kecil')) {
                $hargaKecil = $area['harga'];
            } elseif (str_contains($areaNameLower, 'sedang') || str_contains($areaNameLower, 'booth sedang')) {
                $hargaSedang = $area['harga'];
            } elseif (str_contains($areaNameLower, 'besar') || str_contains($areaNameLower, 'booth besar')) {
                $hargaBesar = $area['harga'];
            }
        }
    @endphp

    <!-- Header Section 3D -->
    <div class="sewa-header-3d">
        <div class="header-grid-bg"></div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="header-content text-center reveal">
                <span class="sewa-badge">
                    <i class="bi bi-map me-2"></i>Denah Slot Real-Time
                </span>
                <h1 class="sewa-title-script" style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(3rem, 7vw, 4.8rem);">
                    Info <span style="font-family: 'Playfair Display', serif; font-style: italic; font-weight: 500; color: #ffe084; text-transform: none;">Sewa</span>
                </h1>
                <p class="sewa-subtitle">
                    Cek status ketersediaan kios dan stand secara real-time. Klik statistik di bawah untuk langsung menuju
                    lokasi.
                </p>
            </div>
        </div>
        <div class="header-orb orb-s1"></div>
        <div class="header-orb orb-s2"></div>
    </div>

    <!-- 2. STATS SECTION 3D -->
    <div class="stats-section-3d">
        <div class="container">
            <div class="row g-4 justify-content-center">

                <div class="col-md-4 reveal-3d">
                    <div class="stat-card-3d highlight-card-3d hover-pointer" onclick="scrollToFirstAvailable()">
                        <div class="stat-bg-icon"><i class="bi bi-shop-window"></i></div>
                        <div class="stat-info">
                            <h3>{{ $totalAvailable }}</h3>
                            <p>Slot Masih Kosong <i class="bi bi-arrow-down-circle ms-2" style="font-size: 0.8em"></i></p>
                        </div>
                        <div class="progress-bar-3d">
                            <div class="progress-fill-3d"
                                style="width: {{ ($totalAvailable / ($totalAllSlots > 0 ? $totalAllSlots : 1)) * 100 }}%">
                            </div>
                        </div>
                        <div class="click-hint-3d">Klik untuk lihat slot</div>
                    </div>
                </div>

                <div class="col-md-8 reveal-3d" style="transition-delay: 0.15s;">
                    <div class="stat-card-3d detail-card-3d">
                        <h5 class="mb-3 fw-bold text-dark-bold"><i class="bi bi-geo-alt-fill me-2"
                                style="color: #5116d0;"></i>Pilih Area:</h5>
                        <div class="row g-3">
                            @foreach ($areaStats as $stat)
                                <div class="col-sm-6">
                                    <div class="area-mini-stat-3d hover-pointer {{ $stat['available'] > 0 ? 'area-avail' : 'area-full' }}"
                                        onclick="scrollToArea('area-{{ $stat['index'] }}')">
                                        <span class="fw-bold text-dark-bold">{{ $stat['name'] }}</span>
                                        <span
                                            class="area-count-badge {{ $stat['available'] > 0 ? 'count-avail' : 'count-full' }}">
                                            {{ $stat['available'] }} Kosong
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- 🗺️ 3. PETA DENAH 3D INTERAKTIF PAKUAN FOOD COURT                        --}}
    {{-- ========================================================================= --}}
    @php
        // Mapping koordinat titik booth (%) di atas gambar denah
        $slotCoordinates = [
            // Tenant Kecil (TK 01 - 18)
            'TK 01' => ['x' => 66.8, 'y' => 15.2, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 02' => ['x' => 66.8, 'y' => 20.6, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 03' => ['x' => 66.8, 'y' => 26.0, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 04' => ['x' => 66.8, 'y' => 31.4, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 05' => ['x' => 66.8, 'y' => 36.8, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 06' => ['x' => 66.8, 'y' => 42.2, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 07' => ['x' => 66.8, 'y' => 47.6, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 08' => ['x' => 66.8, 'y' => 53.0, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 09' => ['x' => 66.8, 'y' => 58.4, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 10' => ['x' => 66.8, 'y' => 63.8, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 11' => ['x' => 66.8, 'y' => 69.2, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 12' => ['x' => 66.8, 'y' => 74.6, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 13' => ['x' => 66.8, 'y' => 75.2, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 14' => ['x' => 66.8, 'y' => 80.6, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 15' => ['x' => 8.5,  'y' => 67.5, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 16' => ['x' => 8.5,  'y' => 58.5, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 17' => ['x' => 8.5,  'y' => 35.5, 'type' => 'kecil', 'size' => '2 x 2 m'],
            'TK 18' => ['x' => 8.5,  'y' => 26.5, 'type' => 'kecil', 'size' => '2 x 2 m'],

            // Tenant Sedang (TS 01 - 14)
            'TS 01' => ['x' => 50.0, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 02' => ['x' => 44.6, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 03' => ['x' => 39.2, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 04' => ['x' => 33.8, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 05' => ['x' => 28.4, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 06' => ['x' => 23.0, 'y' => 18.5, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 07' => ['x' => 55.5, 'y' => 77.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 08' => ['x' => 50.5, 'y' => 77.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 09' => ['x' => 42.6, 'y' => 67.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 10' => ['x' => 36.8, 'y' => 67.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 11' => ['x' => 31.0, 'y' => 67.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 12' => ['x' => 25.2, 'y' => 67.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 13' => ['x' => 18.5, 'y' => 77.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],
            'TS 14' => ['x' => 12.8, 'y' => 77.2, 'type' => 'sedang', 'size' => '2.5 x 2.5 m'],

            // Tenant Besar (TB 01 - 08)
            'TB 01' => ['x' => 19.8, 'y' => 46.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 02' => ['x' => 19.8, 'y' => 54.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 03' => ['x' => 19.8, 'y' => 61.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 04' => ['x' => 51.5, 'y' => 64.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 05' => ['x' => 51.5, 'y' => 26.5, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 06' => ['x' => 55.5, 'y' => 77.2, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 07' => ['x' => 51.5, 'y' => 58.0, 'type' => 'besar', 'size' => '3 x 3 m'],
            'TB 08' => ['x' => 51.5, 'y' => 35.8, 'type' => 'besar', 'size' => '3 x 3 m'],
        ];

        // Sinkronisasi data real-time dari database & 3D Builder ke map
        $mapSlotsData = [];
        foreach ($occupancyData as $area) {
            foreach ($area['slots'] as $s) {
                $code = trim($s['kode_slot']);
                $coords = $slotCoordinates[$code] ?? null;
                $mapSlotsData[$code] = [
                    'kode'      => $code,
                    'status'    => $s['status'], // 'Kosong' atau 'Terisi'
                    'nama_area' => $area['nama_area'],
                    'harga'     => $s['harga'] ?? ($area['harga'] ?? 0),
                    'tenant'    => $s['tenant'] ?? null,
                    'desc'      => $s['desc'] ?? null,
                    'x'         => $coords ? $coords['x'] : 50,
                    'y'         => $coords ? $coords['y'] : 50,
                    'type'      => $coords ? $coords['type'] : 'sedang',
                    'size'      => $s['size'] ?? ($coords ? $coords['size'] : '2.5 x 2.5 m'),
                ];
            }
        }
    @endphp

    <div class="interactive-map-section py-5 position-relative" id="denah-3d-section">
        <div class="container">
            <div class="text-center mb-4 reveal">
                <div class="d-inline-flex align-items-center gap-2 flex-wrap justify-content-center mb-2">
                    <span class="sewa-badge m-0">
                        <i class="bi bi-box-fill me-2"></i>Full 3D Real-Time World
                    </span>
                    <span class="badge rounded-pill px-3 py-2 fw-bold" id="liveSyncBadge" style="background: rgba(16, 185, 129, 0.12); color: #059669; border: 1px solid rgba(16, 185, 129, 0.3);">
                        <span class="avail-pulse-dot me-1"></span> Terhubung Live dengan 3D Builder Admin
                    </span>
                </div>
                <h2 class="fw-bold text-dark-bold mb-2">Denah 3D Interaktif Pakuan Food Court</h2>
                <p class="text-muted" style="max-width: 680px; margin: 0 auto;">
                    Eksplorasi miniatur 3D Pakuan Food Court secara bebas <strong>360 derajat</strong>. Anda bisa <strong>memutar kamera</strong>, <strong>zoom dekat</strong>, dan <strong>klik kios mana saja</strong> untuk melihat detail sewa maupun tenant aktif.
                </p>
            </div>

            <!-- Toolbar Kontrol Peta -->
            <div class="map-toolbar-card mb-3 p-3 reveal">
                <div class="row g-3 align-items-center justify-content-between">
                    <!-- Filter Status & Kategori -->
                    <div class="col-lg-7">
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <span class="small fw-bold text-muted me-1"><i class="bi bi-funnel-fill me-1"></i>Filter:</span>
                            <button type="button" class="map-filter-btn active" onclick="set3DFilter('all', this)">
                                Semua Booth
                            </button>
                            <button type="button" class="map-filter-btn filter-avail-btn" onclick="set3DFilter('kosong', this)">
                                <span class="avail-pulse-dot"></span> Hanya Yang Kosong
                            </button>
                            <button type="button" class="map-filter-btn" onclick="set3DFilter('kecil', this)">
                                TK (Kecil)
                            </button>
                            <button type="button" class="map-filter-btn" onclick="set3DFilter('sedang', this)">
                                TS (Sedang)
                            </button>
                            <button type="button" class="map-filter-btn" onclick="set3DFilter('besar', this)">
                                TB (Besar)
                            </button>
                        </div>
                    </div>

                    <!-- Quick Search Slot & Sync -->
                    <div class="col-lg-5">
                        <div class="d-flex gap-2">
                            <div class="input-group input-group-sm map-search-box flex-grow-1">
                                <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                                <input type="text" id="slotSearchInput" class="form-control border-start-0" placeholder="Cari kode slot (misal: TK 05)..." onkeyup="handleSlotSearch(event)">
                                <button class="btn btn-primary btn-sm px-3" type="button" onclick="executeSlotSearch()">Cari</button>
                            </div>
                            <button class="btn btn-outline-secondary btn-sm px-3 rounded-3 d-flex align-items-center gap-1" type="button" onclick="syncLiveFloorPlan(true)" id="btnRefresh3DMap" title="Sinkronkan ulang dengan Denah 3D Builder Admin">
                                <i class="bi bi-arrow-clockwise"></i> <span class="d-none d-sm-inline">Sync</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3D WebGL Canvas Container -->
            <div class="map-viewer-wrapper reveal" id="mapViewerContainer">

                <!-- Floating 3D Preset Camera & Navigation Controls -->
                <div class="map-floating-controls">
                    <!-- Camera Angle Presets -->
                    <div class="control-group-3d">
                        <button type="button" class="ctrl-btn active" id="btnViewIso" title="Sudut Isometrik 3D" onclick="setCameraView('iso', this)">
                            <i class="bi bi-box"></i> <span>3D</span>
                        </button>
                        <button type="button" class="ctrl-btn" id="btnViewTop" title="Sudut Atas (Top-Down)" onclick="setCameraView('top', this)">
                            <i class="bi bi-grid-3x3"></i> <span>TOP</span>
                        </button>
                        <button type="button" class="ctrl-btn" id="btnViewFront" title="Sudut Pintu Masuk" onclick="setCameraView('front', this)">
                            <i class="bi bi-door-open"></i> <span>DOOR</span>
                        </button>
                    </div>

                    <!-- Rotate & Auto-Tour -->
                    <div class="control-group-3d">
                        <button type="button" class="ctrl-btn" id="btnAutoRotate" title="Putar Otomatis 360°" onclick="toggleAutoRotate(this)">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                        <button type="button" class="ctrl-btn" title="Reset Pandangan" onclick="reset3DCamera()">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </button>
                    </div>

                    <!-- Zoom Controls -->
                    <div class="control-group-3d">
                        <button type="button" class="ctrl-btn" title="Perbesar (Zoom In)" onclick="zoom3D(-8)">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                        <button type="button" class="ctrl-btn" title="Perkecil (Zoom Out)" onclick="zoom3D(8)">
                            <i class="bi bi-dash-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Petunjuk Gesture -->
                <div class="map-gesture-hint">
                    <i class="bi bi-mouse me-1"></i> Klik & seret mouse untuk putar 360° • Scroll untuk zoom • Klik booth untuk detail sewa
                </div>

                <!-- 3D Canvas Element -->
                <div class="webgl-canvas-container" id="webglContainer">
                    <canvas id="threeDCanvas"></canvas>
                </div>

                <!-- Bottom Legend On Map -->
                <div class="map-overlay-legend">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="d-flex align-items-center gap-1">
                            <span class="legend-indicator legend-green"></span>
                            <span class="small fw-semibold text-white">Menyala Hijau = KOSONG (Siap Disewa)</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <span class="legend-indicator legend-gray"></span>
                            <span class="small fw-semibold text-white">Kayu / Gelap = TERISI</span>
                        </div>
                        <div class="ms-auto d-none d-md-block text-white-50 small">
                            <i class="bi bi-cursor me-1"></i>Klik booth mana saja untuk inspeksi dekat
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL BOOTH DARI DENAH 3D -->
    <div class="modal fade" id="slotDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-3d border-0 overflow-hidden shadow-2xl">
                <div class="modal-header border-0 text-white p-4" id="slotModalHeader" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                    <div>
                        <span class="badge bg-white text-success fw-bold px-3 py-1 rounded-pill mb-2" id="slotModalBadge">
                            <i class="bi bi-check-circle-fill me-1"></i>SLOT TERSEDIA
                        </span>
                        <h3 class="modal-title fw-black m-0" id="slotModalCode">TK 01</h3>
                        <p class="m-0 small text-white-50" id="slotModalArea">Tenant Kecil - Pakuan Food Court</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Foto Preview Kategori -->
                    <div class="slot-preview-img-box mb-3 rounded-3 overflow-hidden position-relative" style="height: 180px; background: #0f172a;">
                        <img id="slotModalImg" src="{{ asset('images/tk/tk1.jpeg') }}" alt="Preview Tenant" style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="slot-preview-overlay">
                            <span class="badge bg-dark bg-opacity-75 text-white" id="slotModalSize">Ukuran 2 x 2 m</span>
                        </div>
                    </div>

                    <!-- Info Tenant Aktif (Jika Terisi) -->
                    <div id="slotModalTenantBox" class="p-3 rounded-3 mb-3 d-none" style="background: rgba(81, 22, 208, 0.08); border: 1px solid rgba(81, 22, 208, 0.2);">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <small class="text-muted d-block fw-semibold"><i class="bi bi-shop me-1 text-primary"></i>Ditempati Oleh Tenant:</small>
                                <h6 class="fw-bold m-0 text-dark-bold" id="slotModalTenantName">-</h6>
                                <small class="text-muted" id="slotModalOwnerName"></small>
                            </div>
                            <span class="badge rounded-pill px-2 py-1" id="slotModalOpenBadge">Buka</span>
                        </div>
                    </div>

                    <!-- Catatan Khusus dari Admin 3D Builder -->
                    <div id="slotModalDescBox" class="p-3 rounded-3 mb-3 d-none" style="background: rgba(245, 158, 11, 0.08); border-left: 3px solid #f59e0b;">
                        <small class="fw-bold d-block text-warning mb-1"><i class="bi bi-info-circle-fill me-1"></i>Keterangan Booth:</small>
                        <p class="m-0 small text-dark-bold" id="slotModalDescText"></p>
                    </div>

                    <!-- Pricing Box -->
                    <div class="p-3 rounded-3 mb-3" style="background: rgba(16, 185, 129, 0.08); border: 1px dashed rgba(16, 185, 129, 0.3);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Harga Sewa Bulanan</small>
                                <span class="h4 fw-bold text-success m-0" id="slotModalPrice">Rp 2.000.000</span>
                                <small class="text-muted"> / bulan</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success bg-opacity-25 text-success px-2 py-1 rounded">Termasuk Listrik & Air</span>
                            </div>
                        </div>
                    </div>

                    <!-- Fasilitas List -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2 text-dark-bold small"><i class="bi bi-stars text-warning me-1"></i> Fasilitas Termasuk:</h6>
                        <div class="row g-2 small" id="slotModalFacilities">
                            <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Listrik & Air Bersih</div>
                            <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Meja & Wastafel</div>
                            <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Kebersihan & Sampah</div>
                            <div class="col-6"><i class="bi bi-check2 text-success me-1"></i> Fasilitas WiFi Gratis</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2" id="slotModalActions">
                        <a href="#" id="slotModalTenantMenuBtn" class="btn btn-primary py-2 fw-bold d-none align-items-center justify-content-center gap-2 rounded-pill shadow">
                            <i class="bi bi-cup-hot-fill"></i> Lihat Menu Tenant Ini
                        </a>
                        <a href="#" id="slotModalWaBtn" target="_blank" class="btn btn-success py-2 fw-bold d-flex align-items-center justify-content-center gap-2 rounded-pill shadow">
                            <i class="bi bi-whatsapp"></i> Ajukan Sewa via WhatsApp
                        </a>
                        <a href="{{ route('home') }}#form-proposal" id="slotModalProposalBtn" class="btn btn-outline-primary py-2 fw-semibold rounded-pill">
                            <i class="bi bi-file-earmark-text me-1"></i> Isi Formulir Proposal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. GALERI FOTO TENANT 3D (Kategori Tenant) -->
    <div class="gallery-section-3d">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <span class="sewa-badge"><i class="bi bi-images me-2"></i>Galeri</span>
                <h2 class="fw-bold text-dark-bold">Kategori Tenant</h2>
                <p class="text-muted">Klik pada kategori tenant untuk melihat galeri foto detail.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 reveal-3d">
                    <div class="gallery-card-3d hover-pointer tilt-card" onclick="openGallery('kecil')">
                        <div class="gallery-img-3d">
                            <img src="{{ asset('images/tk/tk1.jpeg') }}" alt="Tenant Kecil">
                            <div class="gallery-size-badge bg-info">Kecil (2x2m)</div>
                            <div class="gallery-overlay-3d">
                                <i class="bi bi-images"></i> Lihat Galeri
                            </div>
                        </div>
                        <div class="gallery-info-3d">
                            <h5 class="fw-bold text-dark-bold">Tenant KECIL</h5>
                            <p class="mb-3 text-muted small">Dikhususkan untuk minuman atau snack ringan.</p>

                            <!-- Spesifikasi -->
                            <div class="tenant-specs text-start mb-3" style="font-size: 0.85rem; border-top: 1px solid rgba(81,22,208,0.1); padding-top: 10px; display: flex; flex-direction: column; gap: 4px;">
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Tersedia meja tenant</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Wastafel pencuci piring</div>
                                <div class="spec-item fw-bold" style="color: #5116d0 !important;"><i class="bi bi-plus-circle-fill me-1" style="color: #5116d0 !important;"></i> Include: Air, listrik, wifi, sampah</div>
                            </div>

                            <div class="mt-2 pt-2" style="border-top: 1px solid rgba(81, 22, 208, 0.1);">
                                <span class="d-block text-muted small uppercase tracking-wider mb-1" style="font-size: 0.75rem; font-weight: 700;">Harga Sewa</span>
                                <span class="fw-bold" style="font-size: 1.25rem; color: #059669; font-family: 'Space Grotesk', sans-serif;">
                                    @if($hargaKecil)
                                        Rp {{ number_format($hargaKecil, 0, ',', '.') }}<span style="font-size: 0.75rem; color: #475569; font-weight: normal;"> / bln</span>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 reveal-3d" style="transition-delay: 0.15s;">
                    <div class="gallery-card-3d hover-pointer tilt-card" onclick="openGallery('sedang')">
                        <div class="gallery-img-3d">
                            <img src="{{ asset('images/ts/ts7.jpg') }}" alt="Tenant Sedang">
                            <div class="gallery-size-badge" style="background: #5116d0;">Sedang (2.5x2.5m)</div>
                            <div class="gallery-overlay-3d">
                                <i class="bi bi-images"></i> Lihat Galeri
                            </div>
                        </div>
                        <div class="gallery-info-3d">
                            <h5 class="fw-bold text-dark-bold">Tenant Sedang / Booth</h5>
                            <p class="mb-3 text-muted small">Dikhususkan untuk makanan berat.</p>

                            <!-- Spesifikasi -->
                            <div class="tenant-specs text-start mb-3" style="font-size: 0.85rem; border-top: 1px solid rgba(81,22,208,0.1); padding-top: 10px; display: flex; flex-direction: column; gap: 4px;">
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Tersedia meja tenant</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Wastafel pencuci piring</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Meja kompor</div>
                                <div class="spec-item fw-bold" style="color: #5116d0 !important;"><i class="bi bi-plus-circle-fill me-1" style="color: #5116d0 !important;"></i> Include: Air, listrik, wifi, sampah</div>
                            </div>

                            <div class="mt-2 pt-2" style="border-top: 1px solid rgba(81, 22, 208, 0.1);">
                                <span class="d-block text-muted small uppercase tracking-wider mb-1" style="font-size: 0.75rem; font-weight: 700;">Harga Sewa</span>
                                <span class="fw-bold" style="font-size: 1.25rem; color: #059669; font-family: 'Space Grotesk', sans-serif;">
                                    @if($hargaSedang)
                                        Rp {{ number_format($hargaSedang, 0, ',', '.') }}<span style="font-size: 0.75rem; color: #475569; font-weight: normal;"> / bln</span>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 reveal-3d" style="transition-delay: 0.3s;">
                    <div class="gallery-card-3d hover-pointer tilt-card" onclick="openGallery('besar')">
                        <div class="gallery-img-3d">
                            <img src="{{ asset('images/tb/tb9.jpg') }}" alt="Tenant Besar">
                            <div class="gallery-size-badge" style="background: #f59e0b;">Besar (3x3m)</div>
                            <div class="gallery-overlay-3d">
                                <i class="bi bi-images"></i> Lihat Galeri
                            </div>
                        </div>
                        <div class="gallery-info-3d">
                            <h5 class="fw-bold text-dark-bold">Tenant Besar / Booth</h5>
                            <p class="mb-3 text-muted small">Space luas untuk operasional penuh.</p>

                            <!-- Spesifikasi -->
                            <div class="tenant-specs text-start mb-3" style="font-size: 0.85rem; border-top: 1px solid rgba(81,22,208,0.1); padding-top: 10px; display: flex; flex-direction: column; gap: 4px;">
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Tersedia meja tenant</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Wastafel pencuci piring</div>
                                <div class="spec-item text-dark-bold"><i class="bi bi-check2-circle text-success me-1"></i> Meja kompor</div>
                                <div class="spec-item fw-bold" style="color: #5116d0 !important;"><i class="bi bi-plus-circle-fill me-1" style="color: #5116d0 !important;"></i> Include: Air, listrik, wifi, sampah</div>
                            </div>

                            <div class="mt-2 pt-2" style="border-top: 1px solid rgba(81, 22, 208, 0.1);">
                                <span class="d-block text-muted small uppercase tracking-wider mb-1" style="font-size: 0.75rem; font-weight: 700;">Harga Sewa</span>
                                <span class="fw-bold" style="font-size: 1.25rem; color: #059669; font-family: 'Space Grotesk', sans-serif;">
                                    @if($hargaBesar)
                                        Rp {{ number_format($hargaBesar, 0, ',', '.') }}<span style="font-size: 0.75rem; color: #475569; font-weight: normal;"> / bln</span>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. RULES & PROMO 3D -->
    <div class="rules-section-3d">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7 reveal-3d">
                    <div class="rules-card-3d">
                        <h3 class="rules-title-3d"><i class="bi bi-clipboard-check me-2"
                                style="color: var(--primary-light);"></i>Syarat & Ketentuan Sewa</h3>
                        <ul class="rules-list-3d">
                            <li>
                                <div class="rule-icon"><i class="bi bi-1-circle-fill"></i></div>
                                <div><strong>Mengisi Formulir Proposal</strong>
                                    <p>Calon penyewa wajib mengisi formulir proposal secara lengkap dan benar.</p>
                                </div>
                            </li>
                            <li>
                                <div class="rule-icon"><i class="bi bi-2-circle-fill"></i></div>
                                <div><strong>Menu Unik & Berbeda</strong>
                                    <p>Menu tidak boleh sama dengan yang sudah ada di Pakuan Food Court.</p>
                                </div>
                            </li>
                            <li>
                                <div class="rule-icon"><i class="bi bi-3-circle-fill"></i></div>
                                <div><strong>Pemisahan Menu</strong>
                                    <p>Dalam satu tenant, makanan dan minuman wajib terjual terpisah.</p>
                                </div>
                            </li>
                            <li>
                                <div class="rule-icon"><i class="bi bi-4-circle-fill"></i></div>
                                <div><strong>Pembayaran Deposit</strong>
                                    <p>Pembayaran deposit wajib sebesar 2 kali harga sewa di awal sewa.</p>
                                </div>
                            </li>
                        </ul>
                        <a href="{{ route('home') }}#form-proposal" class="btn-rules-3d">
                            <i class="bi bi-file-earmark-text me-2"></i>Kirim Proposal Sekarang
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 reveal-3d" style="transition-delay: 0.15s;">
                    <div class="promo-card-3d tilt-card">
                        <div class="promo-badge-3d">HOT DEAL</div>
                        <div class="promo-content-3d">
                            <h2 class="promo-title-3d">Diskon 25%</h2>
                            <p class="promo-desc-3d">Libur mahasiswa & Bulan Puasa</p>
                            <hr class="promo-divider-3d">
                            <div class="promo-features-3d">
                                <span><i class="bi bi-check-lg"></i> Hemat Operasional</span>
                                <span><i class="bi bi-check-lg"></i> Modal Ringan</span>
                            </div>
                        </div>
                        <div class="promo-glow"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TRIGGER SECTION: DUAL EXPLORERS -->
    <div class="menu-dual-explorers py-5">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <!-- EXPLORER 1: ACTIVE MENUS -->
                <div class="col-md-6 reveal-3d">
                    <div class="explorer-card explorer-active" data-bs-toggle="modal" data-bs-target="#activeMenuModal">
                        <div class="explorer-header">
                            <div class="explorer-icon"><i class="bi bi-shop"></i></div>
                            <div class="explorer-count-badge">{{ count($activeMenus) }} Menu</div>
                        </div>
                        <div class="explorer-body">
                            <h3>Menu Tenant Aktif</h3>
                            <p>Data inventori kuliner yang saat ini mengisi slot di Pakuan Food Court. Cek kesini agar menu Anda tidak bentrok dengan tenant lain.</p>
                        </div>
                        <div class="explorer-footer">
                            <span class="explorer-btn-text">Eksplorasi Katalog</span>
                            <i class="bi bi-arrow-right-short text-main"></i>
                        </div>
                    </div>
                </div>

                <!-- EXPLORER 2: RECOMMENDED MENUS -->
                <div class="col-md-6 reveal-3d" style="transition-delay: 0.15s;">
                    <div class="explorer-card explorer-recommended" data-bs-toggle="modal" data-bs-target="#recommendedMenuModal">
                        <div class="explorer-header">
                            <div class="explorer-icon"><i class="bi bi-lightning-charge"></i></div>
                            <div class="explorer-count-badge">{{ count($recommendedMenus) }} Menu</div>
                        </div>
                        <div class="explorer-body">
                            <h3>Menu Rekomendasi</h3>
                            <p>Kumpulan menu legendaris dari mantan tenant yang sukses. Referensi tepat untuk Anda yang ingin menghidupkan kembali menu favorit pelanggan.</p>
                        </div>
                        <div class="explorer-footer">
                            <span class="explorer-btn-text">Lihat Pilihan</span>
                            <i class="bi bi-arrow-right-short text-main"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <div class="d-inline-block p-3 rounded-pill glass-card border-none px-4">
                    <p class="mb-0 text-muted small"><i class="bi bi-info-circle me-2 text-primary"></i> <strong>Tips:</strong> Proposal dengan menu unik memiliki peluang persetujuan 90% lebih tinggi.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 1: ACTIVE MENUS -->
    <div class="modal fade" id="activeMenuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-3d border-0 overflow-hidden border-active">
                <div class="modal-header border-0 p-4">
                    <div class="flex-grow-1">
                        <h4 class="modal-title fw-black text-white uppercase tracking-tighter">Menu Saat Ini</h4>
                        <p class="text-muted small mb-0">Total {{ count($activeMenus) }} menu dipegang oleh tenant aktif</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('download.menu.aktif') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 py-2" style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
                            <i class="bi bi-download me-1"></i> PDF
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="px-4 mb-3">
                    <div class="search-wrapper-3d">
                        <i class="bi bi-search search-icon-3d"></i>
                        <input type="text" class="search-input-3d" placeholder="Cari nama menu aktif..." onkeyup="filterMenus(this, 'active-list')">
                    </div>
                </div>
                <div class="modal-body p-4 pt-0">
                    <div class="menu-grid-reference" id="active-list">
                        @forelse($activeMenus as $name)
                            <div class="reference-chip active-chip">
                                {{ $name }}
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted italic">Tidak ada menu aktif yang terekam.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 2: RECOMMENDED MENUS -->
    <div class="modal fade" id="recommendedMenuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-3d border-0 overflow-hidden border-recommended">
                <div class="modal-header border-0 p-4">
                    <div class="flex-grow-1">
                        <h4 class="modal-title fw-black text-warning uppercase tracking-tighter">Ide Menu Rekomendasi</h4>
                        <p class="text-muted small mb-0">Referensi {{ count($recommendedMenus) }} menu potensial</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('download.menu.rekomendasi') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 py-2" style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
                            <i class="bi bi-download me-1"></i> PDF
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="px-4 mb-3">
                    <div class="search-wrapper-3d search-amber">
                        <i class="bi bi-search search-icon-3d"></i>
                        <input type="text" class="search-input-3d" placeholder="Cari ide menu rekomendasi..." onkeyup="filterMenus(this, 'recommended-list')">
                    </div>
                </div>
                <div class="modal-body p-4 pt-0">
                    <div class="alert alert-warning bg-warning bg-opacity-10 border-warning border-opacity-20 text-warning-light small mb-4">
                        <i class="bi bi-star-fill me-2"></i> <strong>Peluang Emas:</strong> Daftar ini berisi menu yang pernah sukses namun tenantnya sudah keluar. Sangat disarankan untuk diajukan kembali dalam proposal Anda!
                    </div>
                    <div class="menu-grid-reference" id="recommended-list">
                        @forelse($recommendedMenus as $name)
                            <div class="reference-chip recommended-chip">
                                {{ $name }}
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted italic">Belum ada menu rekomendasi.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- 4. SLOT GRID SECTION 3D -->
    <div class="slot-section-3d">
        <div class="container">
            <div class="d-flex justify-content-center mb-5 reveal">
                <div class="legend-container-3d">
                    <div class="legend-item-3d">
                        <div class="legend-dot legend-dot-avail"></div>
                        <span>Tersedia</span>
                    </div>
                </div>
            </div>

            @foreach ($occupancyData as $index => $area)
                @php
                    $currentAreaStat = collect($areaStats)->firstWhere('name', $area['nama_area']);
                @endphp

                @if ($currentAreaStat['available'] > 0)
                    <div class="area-group-3d scroll-target reveal" id="area-{{ $index }}">
                        <div class="area-header-3d">
                            <div class="area-info-3d">
                                <div class="area-icon-3d">
                                    <i class="bi bi-building"></i>
                                </div>
                                <div>
                                    <h3 class="area-title-3d">{{ $area['nama_area'] }}</h3>
                                    <p class="area-subtitle-3d">{{ $currentAreaStat['available'] }} Slot Siap Disewa</p>
                                </div>
                            </div>
                            <div class="area-price-tag-3d">
                                <small>Harga Sewa</small>
                                <span class="price-amount-3d">Rp
                                    {{ number_format($area['harga'] ?? 0, 0, ',', '.') }}</span>
                                <small>/ Bulan</small>
                            </div>
                        </div>

                        <div class="row g-4">
                            @foreach ($area['slots'] as $slotIndex => $slot)
                                @if ($slot['status'] != 'Terisi')
                                    @php
                                        $slotHarga = $slot['harga'] ?? ($area['harga'] ?? 0);
                                    @endphp
                                    <div class="col-xl-3 col-lg-4 col-md-6">
                                        <div class="slot-card-3d target-slot-available tilt-card">
                                            <div class="available-icon-wrapper-3d">
                                                <div class="available-icon-3d"><i class="bi bi-shop-window"></i></div>
                                                <div class="icon-pulse-3d"></div>
                                                <div class="price-bubble-3d">
                                                    Rp {{ number_format($slotHarga / 1000, 0) }}rb
                                                </div>
                                            </div>

                                            <div class="slot-content-3d">
                                                <h5 class="available-title-3d">Siap Disewa</h5>
                                                <p class="available-code-3d">
                                                    Kode: <span class="code-highlight-3d">{{ $slot['kode_slot'] }}</span>
                                                </p>
                                                <p class="available-text-3d">
                                                    Posisi strategis di {{ $area['nama_area'] }}<br>
                                                    <span class="text-success fw-bold">Rp
                                                        {{ number_format($slotHarga, 0, ',', '.') }} /bln</span>
                                                </p>

                                                @php
                                                    $noHp = '6281398082771';
                                                    $pesan =
                                                        'Halo Admin, saya tertarik sewa slot ' .
                                                        $slot['kode_slot'] .
                                                        ' di area ' .
                                                        $area['nama_area'] .
                                                        '. Mohon infonya.';
                                                    $linkWa = 'https://wa.me/' . $noHp . '?text=' . urlencode($pesan);
                                                @endphp

                                                <div class="d-grid gap-2">
                                                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill fw-bold py-2" onclick="locateBoothOn3DMap('{{ $slot['kode_slot'] }}')">
                                                        <i class="bi bi-box-fill me-1"></i> Lihat di Denah 3D
                                                    </button>
                                                    <a href="{{ $linkWa }}" target="_blank" class="btn-slot-3d">
                                                        <i class="bi bi-whatsapp"></i>
                                                        <span>Pilih Area</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            @if ($totalAvailable == 0)
                <div class="text-center py-5 reveal">
                    <i class="bi bi-calendar-x" style="font-size: 4rem; color: var(--text-secondary);"></i>
                    <h3 class="mt-3 text-muted">Mohon Maaf</h3>
                    <p class="text-muted">Saat ini seluruh slot tenant sedang penuh.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL GALERI FOTO -->
    <div class="modal fade" id="tenantGalleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content modal-content-3d overflow-hidden border-0">
                <div class="modal-header border-0 position-absolute w-100 modal-gallery-header">
                    <h5 class="modal-title fw-bold" id="galleryTitle">Detail Tenant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="carouselTenant" class="carousel slide" data-bs-ride="false">
                        <div class="carousel-inner" id="carouselInner"></div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselTenant"
                            data-bs-slide="prev" style="z-index: 11; width: 10%;">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselTenant"
                            data-bs-slide="next" style="z-index: 11; width: 10%;">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-3 pb-4 d-flex justify-content-center modal-gallery-footer">
                    <p id="galleryDesc" class="m-0 small text-center">Keterangan foto</p>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPTS --}}
    <script>
        function scrollToFirstAvailable() {
            const mapSection = document.getElementById('denah-3d-section');
            if (mapSection) {
                mapSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                const filterKosongBtn = document.querySelector('.filter-avail-btn');
                if (filterKosongBtn) {
                    set3DFilter('kosong', filterKosongBtn);
                }
            } else {
                const firstSlot = document.querySelector('.target-slot-available');
                if (firstSlot) {
                    firstSlot.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                } else {
                    alert("Maaf, saat ini semua slot sedang penuh.");
                }
            }
        }

        function scrollToArea(elementId) {
            const element = document.getElementById(elementId);
            if (element) {
                const y = element.getBoundingClientRect().top + window.scrollY - 100;
                window.scrollTo({
                    top: y,
                    behavior: 'smooth'
                });
            }
        }

        const galleryData = {
            'kecil': {
                title: "Galeri Tipe Kecil (2x2m)",
                desc: "Contoh setup untuk booth minuman dan snack ringan.",
                images: [
                    "{{ asset('images/tk/tk1.jpeg') }}",
                    "{{ asset('images/tk/tk2.jpeg') }}",
                    "{{ asset('images/tk/tk3.jpeg') }}",
                    "{{ asset('images/tk/tk4.jpeg') }}",
                    "{{ asset('images/tk/tk5.jpeg') }}",
                ]
            },
            'sedang': {
                title: "Galeri Tipe Sedang (2.5x2.5m)",
                desc: "Area cukup luas untuk kompor dan persiapan makanan.",
                images: [
                    "{{ asset('images/ts/ts1.jpeg') }}",
                    "{{ asset('images/ts/ts2.jpg') }}",
                    "{{ asset('images/ts/ts3.jpeg') }}",
                    "{{ asset('images/ts/ts4.jpeg') }}",
                    "{{ asset('images/ts/ts5.jpeg') }}",
                    "{{ asset('images/ts/ts6.jpeg') }}",
                    "{{ asset('images/ts/ts7.jpg') }}",
                ]
            },
            'besar': {
                title: "Galeri Tipe Besar (3x3m)",
                desc: "Space maksimal untuk operasional kitchen penuh.",
                images: [
                    "{{ asset('images/tb/tb1.jpeg') }}",
                    "{{ asset('images/tb/tb2.jpeg') }}",
                    "{{ asset('images/tb/tb3.jpeg') }}",
                    "{{ asset('images/tb/tb4.jpeg') }}",
                    "{{ asset('images/tb/tb5.jpg') }}",
                    "{{ asset('images/tb/tb6.jpg') }}",
                    "{{ asset('images/tb/tb7.jpg') }}",
                    "{{ asset('images/tb/tb8.jpg') }}",
                    "{{ asset('images/tb/tb9.jpg') }}",
                ]
            }
        };

        function openGallery(type) {
            const data = galleryData[type];
            if (!data) return;
            document.getElementById('galleryTitle').innerText = data.title;
            document.getElementById('galleryDesc').innerText = data.desc;
            const carouselInner = document.getElementById('carouselInner');
            carouselInner.innerHTML = '';
            data.images.forEach((imgUrl, index) => {
                const isActive = index === 0 ? 'active' : '';
                carouselInner.innerHTML += `
                <div class="carousel-item ${isActive}">
                    <div class="gallery-image-wrapper">
                        <!-- Latar belakang yang diblur untuk efek sinematik elegan -->
                        <div class="gallery-image-blur" style="background-image: url('${imgUrl}')"></div>
                        <!-- Gambar aslinya -->
                        <img src="${imgUrl}" class="gallery-main-img" alt="Foto Tenant">
                    </div>
                </div>
            `;
            });
            const myModal = new bootstrap.Modal(document.getElementById('tenantGalleryModal'));
            myModal.show();
        }
    </script>

    {{-- THREE.JS & CONTROLS BUNDLE --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

    <script>
        // =========================================================================
        // 🚀 DYNAMIC 3D WEBGL ENGINE - PAKUAN FOOD COURT (ADMIN MAP SYNC)
        // =========================================================================
        const mapData = @json($mapSlotsData);
        let floorPlanConfig = @json($floorPlanData ?? []);

        let scene, camera, renderer, controls, worldGroup;
        let boothMeshes = {};
        let floatingDiamonds = [];
        let raycaster, mouse;
        let hoveredBooth = null;
        let isAutoRotating = false;
        let current3DFilter = 'all';

        const container = document.getElementById('webglContainer');
        const canvas = document.getElementById('threeDCanvas');

        // Smooth tween engine
        const activeTweens = [];
        function smoothTween(obj, targetProps, duration = 400, onComplete = null) {
            const startProps = {};
            for (let k in targetProps) {
                startProps[k] = (obj[k] !== undefined) ? obj[k] : 0;
            }
            const startTime = performance.now();
            const tween = {
                update(now) {
                    const elapsed = now - startTime;
                    const t = Math.min(elapsed / Math.max(duration, 1), 1.0);
                    const ease = 1 - Math.pow(1 - t, 3);
                    for (let k in targetProps) {
                        obj[k] = startProps[k] + (targetProps[k] - startProps[k]) * ease;
                    }
                    if (t >= 1.0) {
                        if (onComplete) onComplete();
                        return true;
                    }
                    return false;
                }
            };
            activeTweens.push(tween);
            return tween;
        }

        function updateActiveTweens() {
            const now = performance.now();
            for (let i = activeTweens.length - 1; i >= 0; i--) {
                if (activeTweens[i].update(now)) {
                    activeTweens.splice(i, 1);
                }
            }
        }

        function initThreeDWorld() {
            if (!container || !canvas || typeof THREE === 'undefined') return;

            const width = container.clientWidth || 900;
            const height = container.clientHeight || 640;

            // 1. Scene
            scene = new THREE.Scene();
            scene.background = new THREE.Color(0x0a0f1d);
            scene.fog = new THREE.FogExp2(0x0a0f1d, 0.012);

            // 2. Camera
            camera = new THREE.PerspectiveCamera(40, width / height, 0.5, 600);
            camera.position.set(0, 38, 48);

            // 3. High-Performance Renderer
            renderer = new THREE.WebGLRenderer({
                canvas: canvas,
                antialias: true,
                alpha: false,
                powerPreference: "high-performance"
            });
            renderer.setSize(width, height);
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;

            // 4. OrbitControls
            if (typeof THREE.OrbitControls !== 'undefined') {
                controls = new THREE.OrbitControls(camera, renderer.domElement);
                controls.enableDamping = true;
                controls.dampingFactor = 0.08;
                controls.maxPolarAngle = Math.PI / 2.05;
                controls.minDistance = 10;
                controls.maxDistance = 140;
                controls.target.set(0, 0, 0);
            }

            // 5. Lighting Setup
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.85);
            scene.add(ambientLight);

            const sunLight = new THREE.DirectionalLight(0xffffff, 1.2);
            sunLight.position.set(25, 45, 25);
            sunLight.castShadow = true;
            sunLight.shadow.mapSize.width = 1024;
            sunLight.shadow.mapSize.height = 1024;
            scene.add(sunLight);

            const purpleLight = new THREE.PointLight(0x6c47ff, 2, 70);
            purpleLight.position.set(-20, 15, -15);
            scene.add(purpleLight);

            const cyanLight = new THREE.PointLight(0x00d8ff, 1.8, 70);
            cyanLight.position.set(20, 15, 15);
            scene.add(cyanLight);

            // 6. Raycaster
            raycaster = new THREE.Raycaster();
            mouse = new THREE.Vector2();

            // 7. Build Dynamic World from Admin Floor Plan Layout
            buildDynamicFoodCourt3D();

            // 8. Listeners
            container.addEventListener('mousemove', onPointerMove, false);
            container.addEventListener('click', onPointerClick, false);
            window.addEventListener('resize', onWindowResize, false);

            animate();
        }

        function getDefaultBlueprintTiles() {
            const tiles = [];
            // 1. Entrance / Pintu Masuk
            tiles.push({ x: 11, y: 15, type: 'entrance', label: 'Pintu Masuk Utama' });
            tiles.push({ x: 12, y: 15, type: 'entrance', label: 'Pintu Masuk Utama' });

            // 2. Jalur Jalan Utama Tengah (Walkways)
            for (let y = 1; y <= 14; y++) {
                tiles.push({ x: 11, y: y, type: 'road' });
                tiles.push({ x: 12, y: y, type: 'road' });
            }
            // Koridor Melintang
            for (let x = 2; x <= 21; x++) {
                if (x !== 11 && x !== 12) {
                    tiles.push({ x: x, y: 2, type: 'road' });
                    tiles.push({ x: x, y: 13, type: 'road' });
                }
            }
            // Koridor Sisi Kiri & Kanan
            for (let y = 3; y <= 12; y++) {
                tiles.push({ x: 2, y: y, type: 'road' });
                tiles.push({ x: 21, y: y, type: 'road' });
            }

            // 3. TK 01 - 14 di Sisi Kanan Luar
            for (let y = 1; y <= 14; y++) {
                const code = 'TK ' + String(y).padStart(2, '0');
                const slot = mapData[code] || {};
                tiles.push({
                    x: 22, y: y, type: 'booth', booth_type: 'small',
                    code: code, label: code,
                    status: slot.status || 'Kosong',
                    size: '2 x 2 m', price: slot.harga || 2000000
                });
            }
            // TK 15 - 18 di Sisi Kiri
            const leftTK = [
                { x: 1, y: 1, code: 'TK 15' },
                { x: 1, y: 3, code: 'TK 16' },
                { x: 1, y: 11, code: 'TK 17' },
                { x: 1, y: 13, code: 'TK 18' }
            ];
            leftTK.forEach(t => {
                const slot = mapData[t.code] || {};
                tiles.push({
                    x: t.x, y: t.y, type: 'booth', booth_type: 'small',
                    code: t.code, label: t.code,
                    status: slot.status || 'Kosong',
                    size: '2 x 2 m', price: slot.harga || 2000000
                });
            });

            // 4. TS 01 - 12 di Deretan Atas
            let tsIdx = 1;
            for (let x = 4; x <= 9; x++) {
                const code = 'TS ' + String(tsIdx++).padStart(2, '0');
                const slot = mapData[code] || {};
                tiles.push({
                    x: x, y: 1, type: 'booth', booth_type: 'medium',
                    code: code, label: code,
                    status: slot.status || 'Kosong',
                    size: '2.5 x 2.5 m', price: slot.harga || 2500000
                });
            }
            for (let x = 14; x <= 19; x++) {
                const code = 'TS ' + String(tsIdx++).padStart(2, '0');
                const slot = mapData[code] || {};
                tiles.push({
                    x: x, y: 1, type: 'booth', booth_type: 'medium',
                    code: code, label: code,
                    status: slot.status || 'Kosong',
                    size: '2.5 x 2.5 m', price: slot.harga || 2500000
                });
            }
            // TS 13 - 14 di Deretan Bawah
            [ {x: 4, y: 14, code: 'TS 13'}, {x: 5, y: 14, code: 'TS 14'} ].forEach(t => {
                const slot = mapData[t.code] || {};
                tiles.push({
                    x: t.x, y: t.y, type: 'booth', booth_type: 'medium',
                    code: t.code, label: t.code,
                    status: slot.status || 'Kosong',
                    size: '2.5 x 2.5 m', price: slot.harga || 2500000
                });
            });

            // 5. TB 01 - 08 (Tenant Besar Island)
            const tbCoords = [
                { x: 5, y: 5, code: 'TB 01' }, { x: 5, y: 7, code: 'TB 02' },
                { x: 5, y: 9, code: 'TB 03' }, { x: 5, y: 11, code: 'TB 04' },
                { x: 18, y: 5, code: 'TB 05' }, { x: 18, y: 7, code: 'TB 06' },
                { x: 18, y: 9, code: 'TB 07' }, { x: 18, y: 11, code: 'TB 08' }
            ];
            tbCoords.forEach(t => {
                const slot = mapData[t.code] || {};
                tiles.push({
                    x: t.x, y: t.y, type: 'booth', booth_type: 'large',
                    code: t.code, label: t.code,
                    status: slot.status || 'Kosong',
                    size: '3 x 3 m', price: slot.harga || 3500000
                });
            });

            // 6. Area Meja Makan Bersama
            const dCoords = [
                {x: 8, y: 5}, {x: 9, y: 5}, {x: 14, y: 5}, {x: 15, y: 5},
                {x: 8, y: 7}, {x: 9, y: 7}, {x: 14, y: 7}, {x: 15, y: 7},
                {x: 8, y: 9}, {x: 9, y: 9}, {x: 14, y: 9}, {x: 15, y: 9},
                {x: 8, y: 11}, {x: 9, y: 11}, {x: 14, y: 11}, {x: 15, y: 11}
            ];
            dCoords.forEach(d => tiles.push({ x: d.x, y: d.y, type: 'dining_table' }));

            // 7. Fasilitas Pendukung
            tiles.push({ x: 11, y: 0, type: 'stage' }, { x: 12, y: 0, type: 'stage' });
            tiles.push({ x: 0, y: 6, type: 'toilet' }, { x: 0, y: 7, type: 'toilet' }, { x: 0, y: 8, type: 'wastafel' });
            tiles.push({ x: 9, y: 14, type: 'cashier' });

            return tiles;
        }

        function buildDynamicFoodCourt3D() {
            if (!scene) return;
            if (worldGroup) {
                scene.remove(worldGroup);
            }
            worldGroup = new THREE.Group();
            scene.add(worldGroup);
            boothMeshes = {};
            hoveredBooth = null;

            // Data slot dan tata letak tersinkronisasi langsung dengan Denah 3D Builder Admin
            let tiles = (floorPlanConfig && Array.isArray(floorPlanConfig.tiles) && floorPlanConfig.tiles.length > 0)
                ? floorPlanConfig.tiles
                : getDefaultBlueprintTiles();

            const gridWidth = (floorPlanConfig && floorPlanConfig.grid_width) ? floorPlanConfig.grid_width : 24;
            const gridHeight = (floorPlanConfig && floorPlanConfig.grid_height) ? floorPlanConfig.grid_height : 16;
            const tileSize = 2.4;
            const offsetX = (gridWidth * tileSize) / 2;
            const offsetZ = (gridHeight * tileSize) / 2;
            const worldW = gridWidth * tileSize;
            const worldD = gridHeight * tileSize;

            scene.background = new THREE.Color(0xf0edf7);
            scene.fog = new THREE.Fog(0xf0edf7, 95, 190);

            const mat = (color, roughness = 0.78, metalness = 0) =>
                new THREE.MeshStandardMaterial({ color, roughness, metalness });
            const addBox = (parent, w, h, d, color, x, y, z, opts = {}) => {
                const mesh = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), mat(color, opts.roughness ?? 0.78, opts.metalness ?? 0));
                mesh.position.set(x, y, z);
                mesh.castShadow = opts.castShadow !== false;
                mesh.receiveShadow = true;
                parent.add(mesh);
                return mesh;
            };
            const worldPos = (t) => ({
                x: (t.x * tileSize) - offsetX + (tileSize / 2),
                z: (t.y * tileSize) - offsetZ + (tileSize / 2)
            });

            const occupiedSet = new Set();
            tiles.forEach(t => occupiedSet.add(`${t.x}_${t.y}`));

            // Platform, polished tiled floor, and layered base plinth.
            const base = addBox(worldGroup, worldW + 3.2, 0.65, worldD + 3.2, 0x9da2ad, 0, -0.62, 0);
            base.material.roughness = 0.65;
            addBox(worldGroup, worldW + 2.5, 0.18, worldD + 2.5, 0xe0dce8, 0, -0.22, 0);
            addBox(worldGroup, worldW, 0.12, worldD, 0xf5eddf, 0, -0.08, 0);

            // Subtle floor tile joints
            const tileGrid = new THREE.GridHelper(worldW, gridWidth, 0xd4c9b8, 0xe7ddcf);
            tileGrid.position.y = 0.0;
            tileGrid.scale.z = worldD / worldW;
            worldGroup.add(tileGrid);

            // Cutaway walls around the rear and sides; front remains open as the entrance.
            const wallH = 3.8;
            const wallT = 0.32;
            addBox(worldGroup, worldW, wallH, wallT, 0xd6d4dc, 0, wallH / 2 - 0.02, -worldD / 2, { roughness: 0.9 });
            addBox(worldGroup, wallT, wallH, worldD, 0xd6d4dc, -worldW / 2, wallH / 2 - 0.02, 0, { roughness: 0.9 });
            addBox(worldGroup, wallT, wallH, worldD, 0xd6d4dc, worldW / 2, wallH / 2 - 0.02, 0, { roughness: 0.9 });

            // Wall caps
            addBox(worldGroup, worldW + 0.35, 0.18, wallT + 0.12, 0x777b8a, 0, wallH + 0.02, -worldD / 2, { roughness: 0.4 });
            addBox(worldGroup, wallT + 0.12, 0.18, worldD + 0.35, 0x777b8a, -worldW / 2, wallH + 0.02, 0, { roughness: 0.4 });
            addBox(worldGroup, wallT + 0.12, 0.18, worldD + 0.35, 0x777b8a, worldW / 2, wallH + 0.02, 0, { roughness: 0.4 });

            // Main walking routes: warm stone paving
            const routeMat = mat(0xe8dfd1, 0.9);
            tiles.filter(t => t.type === 'road').forEach(t => {
                const p = worldPos(t);
                const road = new THREE.Mesh(new THREE.BoxGeometry(tileSize * 0.98, 0.035, tileSize * 0.98), routeMat);
                road.position.set(p.x, 0.015, p.z);
                road.receiveShadow = true;
                worldGroup.add(road);
            });

            function addArrow(x, z, rotation = 0) {
                const group = new THREE.Group();
                const shaft = new THREE.Mesh(new THREE.BoxGeometry(0.13, 0.035, 0.75), mat(0x7e6a53));
                shaft.position.z = 0.13;
                group.add(shaft);
                const head = new THREE.Mesh(new THREE.ConeGeometry(0.25, 0.42, 3), mat(0x7e6a53));
                head.rotation.x = Math.PI / 2;
                head.position.z = -0.35;
                group.add(head);
                group.position.set(x, 0.07, z);
                group.rotation.y = rotation;
                worldGroup.add(group);
            }
            for (let y = 3; y <= 12; y += 3) {
                if (occupiedSet.has(`11_${y}`) || occupiedSet.has(`12_${y}`)) {
                    const p = worldPos({ x: 11.5, y });
                    addArrow(p.x, p.z, 0);
                }
            }

            const addSign = (text, x, y, z, bg, border = '#ffffff', scaleX = 4.2, scaleY = 1.05) => {
                const sign = createTextSprite(text, '#ffffff', bg, border);
                sign.position.set(x, y, z);
                sign.scale.set(scaleX, scaleY, 1);
                worldGroup.add(sign);
                return sign;
            };

            // Dynamic Main Entrance based on 'entrance' tiles from Admin 3D Builder
            const entranceTiles = tiles.filter(t => t.type === 'entrance');
            if (entranceTiles.length > 0) {
                let sumX = 0, sumZ = 0, label = 'PINTU MASUK UTAMA';
                entranceTiles.forEach(et => {
                    const ep = worldPos(et);
                    sumX += ep.x;
                    sumZ += ep.z;
                    if (et.label) label = et.label.toUpperCase();
                    addBox(worldGroup, tileSize * 0.98, 0.05, tileSize * 0.98, 0xc4b5fd, ep.x, 0.03, ep.z);
                });
                const avgX = sumX / entranceTiles.length;
                const avgZ = sumZ / entranceTiles.length;
                const gateSpan = Math.max(2.4, entranceTiles.length * 1.3);
                [-gateSpan, gateSpan].forEach(dx => {
                    addBox(worldGroup, 0.28, 2.6, 0.28, 0x777b8a, avgX + dx, 1.3, avgZ + 0.55);
                });
                addBox(worldGroup, gateSpan * 2 + 0.4, 0.25, 0.28, 0x5b2bbd, avgX, 2.55, avgZ + 0.55);
                addSign(label, avgX, 3.35, avgZ + 0.55, '#4f25a8', '#c4b5fd', 5.6, 1.15);
            } else {
                const entranceZ = worldD / 2 + 0.55;
                [-2.4, 2.4].forEach(x => {
                    addBox(worldGroup, 0.28, 2.6, 0.28, 0x777b8a, x, 1.3, entranceZ);
                });
                addBox(worldGroup, 5.0, 0.25, 0.28, 0x5b2bbd, 0, 2.55, entranceZ);
                addSign('PINTU MASUK UTAMA', 0, 3.35, entranceZ, '#4f25a8', '#c4b5fd', 5.6, 1.15);
            }

            // Build dining tables with wood tops and four chairs.
            function buildDiningTable(x, z, chairColor = 0x9b795a) {
                const group = new THREE.Group();
                addBox(group, 1.45, 0.14, 1.1, 0xb88757, 0, 0.88, 0, { roughness: 0.45 });
                addBox(group, 0.13, 0.82, 0.13, 0x5b5149, 0, 0.42, 0);
                const chairPositions = [[-1.0, 0], [1.0, 0], [0, -0.85], [0, 0.85]];
                chairPositions.forEach(([cx, cz]) => {
                    addBox(group, 0.52, 0.13, 0.48, chairColor, cx, 0.43, cz);
                    addBox(group, 0.52, 0.46, 0.10, chairColor, cx, 0.68, cz + (cz >= 0 ? 0.2 : -0.2));
                });
                group.position.set(x, 0, z);
                worldGroup.add(group);
            }

            // Indoor planters with low square planter and green foliage.
            function addPlanter(x, z, scale = 1) {
                addBox(worldGroup, 1.05 * scale, 0.38 * scale, 1.05 * scale, 0xb3a28c, x, 0.19 * scale, z);
                const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.07 * scale, 0.11 * scale, 0.8 * scale, 8), mat(0x846348));
                trunk.position.set(x, 0.75 * scale, z);
                worldGroup.add(trunk);
                const foliage = new THREE.Mesh(new THREE.SphereGeometry(0.48 * scale, 12, 10), mat(0x3e9867));
                foliage.position.set(x, 1.18 * scale, z);
                foliage.scale.y = 1.22;
                foliage.castShadow = true;
                worldGroup.add(foliage);
            }

            // Render all layout tiles from Admin 3D Builder
            tiles.forEach(t => {
                const p = worldPos(t);
                if (t.type === 'entrance') {
                    // Rendered in entrance group above
                } else if (t.type === 'dining_table') {
                    buildDiningTable(p.x, p.z);
                } else if (t.type === 'stage') {
                    addBox(worldGroup, tileSize * 0.96, 0.45, tileSize * 0.92, 0xb9a2dc, p.x, 0.22, p.z);
                    if (t.label) addSign(t.label.toUpperCase(), p.x, 1.35, p.z, '#be185d', '#fbcfe8', 3.4, 0.85);
                } else if (t.type === 'toilet') {
                    addBox(worldGroup, tileSize * 0.92, 2.5, tileSize * 0.92, 0xd6dce6, p.x, 1.25, p.z);
                    addBox(worldGroup, tileSize * 0.66, 1.55, 0.08, 0x7e8ca1, p.x, 0.78, p.z + tileSize * 0.47);
                    addSign((t.label || 'TOILET').toUpperCase(), p.x, 2.85, p.z, '#0e7490', '#a5f3fc', 3.0, 0.8);
                } else if (t.type === 'wastafel') {
                    addBox(worldGroup, tileSize * 0.72, 1.0, tileSize * 0.72, 0xa7c6d8, p.x, 0.5, p.z);
                    addBox(worldGroup, tileSize * 0.8, 0.12, tileSize * 0.8, 0xe8f5fb, p.x, 1.05, p.z);
                    addSign((t.label || 'WASTAFEL').toUpperCase(), p.x, 1.75, p.z, '#0369a1', '#bae6fd', 3.0, 0.8);
                } else if (t.type === 'cashier') {
                    addBox(worldGroup, tileSize * 0.9, 1.3, tileSize * 0.9, 0x5b2bbd, p.x, 0.65, p.z);
                    addSign((t.label || 'KASIR / INFO').toUpperCase(), p.x, 1.75, p.z, '#4f25a8', '#c4b5fd', 3.6, 0.95);
                } else if (t.type === 'booth' || (t.type && t.type.startsWith('booth_'))) {
                    const code = (t.code || t.label || 'BOOTH').trim();
                    const slotFallback = mapData[code] || {};
                    const status = t.status || slotFallback.status || 'Kosong';
                    const isAvail = status === 'Kosong';

                    let boothType = 'kecil';
                    let defaultAreaName = 'Tenant Kecil';
                    let defaultPrice = 2000000;
                    let defaultSize = '2 x 2 m';
                    let width = tileSize * 0.92, depth = tileSize * 0.92, height = 1.8;
                    let theme = 0x7041c9;

                    if (t.booth_type === 'medium' || t.type === 'booth_medium' || code.toUpperCase().startsWith('TS')) {
                        boothType = 'sedang';
                        defaultAreaName = 'Tenant Sedang';
                        defaultPrice = 2500000;
                        defaultSize = '2.5 x 2.5 m';
                        width = tileSize * 0.94; depth = tileSize * 0.94; height = 2.0; theme = 0x6540b5;
                    } else if (t.booth_type === 'large' || t.type === 'booth_large' || code.toUpperCase().startsWith('TB')) {
                        boothType = 'besar';
                        defaultAreaName = 'Tenant Besar';
                        defaultPrice = 3500000;
                        defaultSize = '3 x 3 m';
                        width = tileSize * 0.96; depth = tileSize * 0.96; height = 2.2; theme = 0x9a6a28;
                    }

                    const fallbackTenant = slotFallback.tenant || null;
                    const boothGroup = new THREE.Group();
                    boothGroup.userData = {
                        code,
                        type: boothType,
                        status: status,
                        price: (t.price && Number(t.price) > 0) ? Number(t.price) : (slotFallback.harga || defaultPrice),
                        size: t.size || slotFallback.size || defaultSize,
                        desc: t.desc || slotFallback.desc || '',
                        area_name: slotFallback.nama_area || defaultAreaName,
                        tenant_id: t.tenant_id || (fallbackTenant ? fallbackTenant.id : null),
                        tenant_name: t.tenant_name || (fallbackTenant ? fallbackTenant.nama_tenant : null),
                        tenant_photo: t.tenant_photo || (fallbackTenant ? fallbackTenant.foto_tenant : null),
                        owner_name: t.owner_name || (fallbackTenant ? fallbackTenant.nama_pemilik : null),
                        is_open: t.is_open !== undefined ? t.is_open : (fallbackTenant ? fallbackTenant.is_buka : null),
                        origY: 0
                    };

                    // Main counter carcass with lighter front panel and wood service top.
                    const bodyMat = mat(isAvail ? 0x16835c : theme, 0.55);
                    const body = new THREE.Mesh(new THREE.BoxGeometry(width, height, depth), bodyMat);
                    body.position.y = height / 2;
                    body.castShadow = true; body.receiveShadow = true;
                    boothGroup.add(body);

                    const frontPanel = new THREE.Mesh(
                        new THREE.BoxGeometry(width * 0.78, height * 0.38, 0.07),
                        mat(isAvail ? 0xc8f5dd : 0xf4e5cc, 0.45)
                    );
                    frontPanel.position.set(0, height * 0.38, depth / 2 + 0.04);
                    boothGroup.add(frontPanel);

                    const top = new THREE.Mesh(
                        new THREE.BoxGeometry(width * 1.06, 0.15, depth * 1.06),
                        mat(0x5c4436, 0.32)
                    );
                    top.position.y = height + 0.07;
                    top.castShadow = true;
                    boothGroup.add(top);

                    // Backboard / menu header
                    const backboard = new THREE.Mesh(
                        new THREE.BoxGeometry(width * 0.88, 0.55, 0.12),
                        mat(isAvail ? 0x128257 : 0x342744, 0.4)
                    );
                    backboard.position.set(0, height + 0.52, -depth * 0.34);
                    boothGroup.add(backboard);

                    const sign = createTextSprite(code + (isAvail ? ' • KOSONG' : ''), '#ffffff',
                        isAvail ? '#078451' : '#5426a8', isAvail ? '#a7f3d0' : '#d9c8ff');
                    sign.position.set(0, height + 0.55, depth * 0.34);
                    sign.scale.set(3.3, 0.9, 1);
                    boothGroup.add(sign);

                    // Small warm counter lights.
                    const trim = new THREE.Mesh(
                        new THREE.BoxGeometry(width * 1.02, 0.055, 0.06),
                        mat(isAvail ? 0x43d69a : 0xf0c778, 0.3, 0.1)
                    );
                    trim.position.set(0, height * 0.58, depth / 2 + 0.075);
                    boothGroup.add(trim);

                    // Availability marker
                    if (isAvail) {
                        const beacon = new THREE.Mesh(
                            new THREE.SphereGeometry(0.22, 12, 10),
                            new THREE.MeshStandardMaterial({ color: 0x20c783, emissive: 0x0c9f62, emissiveIntensity: 0.65 })
                        );
                        beacon.position.set(width * 0.38, height + 0.72, depth * 0.35);
                        boothGroup.add(beacon);
                    }

                    boothGroup.position.set(p.x, 0, p.z);
                    worldGroup.add(boothGroup);
                    boothMeshes[code] = boothGroup;
                }
            });

            // Extra greenery on unoccupied decorative coordinates
            [
                {x: 7, y: 4}, {x: 10, y: 6}, {x: 13, y: 6},
                {x: 7, y: 10}, {x: 16, y: 10}, {x: 13, y: 12}
            ].forEach(v => {
                if (!occupiedSet.has(`${v.x}_${v.y}`)) {
                    const p = worldPos(v);
                    addPlanter(p.x, p.z, 0.82);
                }
            });

            // Title label floating above the center of the model.
            addSign('PAKUAN FOOD COURT', 0, 5.15, -1.5, '#4f25a8', '#d9c8ff', 5.2, 1.1);

            if (current3DFilter !== 'all') {
                const activeBtn = document.querySelector('.map-filter-btn.active');
                set3DFilter(current3DFilter, activeBtn);
            }
        }

        // Text Sprite Helper
        const textSpriteCache = {};
        function createTextSprite(text, textColor, bgColor, borderColor) {
            const cacheKey = `${text}_${textColor}_${bgColor}_${borderColor}`;
            if (textSpriteCache[cacheKey]) {
                return new THREE.Sprite(textSpriteCache[cacheKey].clone());
            }

            const cv = document.createElement('canvas');
            cv.width = 256;
            cv.height = 64;
            const ctx = cv.getContext('2d', { alpha: true });

            ctx.fillStyle = bgColor || '#1e293b';
            ctx.beginPath();
            if (ctx.roundRect) {
                ctx.roundRect(4, 4, 248, 56, 12);
            } else {
                ctx.rect(4, 4, 248, 56);
            }
            ctx.fill();

            ctx.lineWidth = 4;
            ctx.strokeStyle = borderColor || '#ffffff';
            ctx.stroke();

            ctx.fillStyle = textColor || '#ffffff';
            ctx.font = 'bold 22px "Plus Jakarta Sans", sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(text, 128, 32);

            const texture = new THREE.CanvasTexture(cv);
            texture.minFilter = THREE.LinearFilter;
            const spriteMat = new THREE.SpriteMaterial({ map: texture, transparent: true });
            textSpriteCache[cacheKey] = spriteMat;
            return new THREE.Sprite(spriteMat);
        }

        // Interaction & Raycasting
        function onPointerMove(e) {
            const rect = container.getBoundingClientRect();
            mouse.x = ((e.clientX - rect.left) / container.clientWidth) * 2 - 1;
            mouse.y = -((e.clientY - rect.top) / container.clientHeight) * 2 + 1;

            raycaster.setFromCamera(mouse, camera);

            const allMeshes = [];
            Object.values(boothMeshes).forEach(group => {
                group.traverse(child => {
                    if (child.isMesh) {
                        child.userData.parentGroup = group;
                        allMeshes.push(child);
                    }
                });
            });

            const intersects = raycaster.intersectObjects(allMeshes);

            if (intersects.length > 0) {
                const group = intersects[0].object.userData.parentGroup;
                if (group && group !== hoveredBooth) {
                    if (hoveredBooth) resetBoothHover(hoveredBooth);
                    hoveredBooth = group;
                    applyBoothHover(hoveredBooth);
                    container.style.cursor = 'pointer';
                }
            } else {
                if (hoveredBooth) {
                    resetBoothHover(hoveredBooth);
                    hoveredBooth = null;
                }
                container.style.cursor = 'grab';
            }
        }

        function onPointerClick(e) {
            if (hoveredBooth) {
                const code = hoveredBooth.userData.code;
                focusOnBooth(code);
                openSlotDetail(code);
            }
        }

        function applyBoothHover(group) {
            smoothTween(group.position, { y: 0.6 }, 180);
        }

        function resetBoothHover(group) {
            smoothTween(group.position, { y: group.userData.origY || 0 }, 180);
        }

        function focusOnBooth(code) {
            const group = boothMeshes[code];
            if (!group || !controls) return;

            const targetPos = new THREE.Vector3(group.position.x, 1.5, group.position.z);
            const cameraOffset = new THREE.Vector3(group.position.x + 8, 14, group.position.z + 14);

            smoothTween(camera.position, { x: cameraOffset.x, y: cameraOffset.y, z: cameraOffset.z }, 700);
            smoothTween(controls.target, { x: targetPos.x, y: targetPos.y, z: targetPos.z }, 700);
        }

        function setCameraView(type, btn) {
            document.querySelectorAll('.ctrl-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
            if (!controls) return;

            let targetCam = { x: 0, y: 38, z: 48 };
            let targetLook = { x: 0, y: 0, z: 0 };

            if (type === 'iso') {
                targetCam = { x: 0, y: 38, z: 48 };
                targetLook = { x: 0, y: 0, z: 0 };
            } else if (type === 'top') {
                targetCam = { x: 0.01, y: 65, z: 0.01 };
                targetLook = { x: 0, y: 0, z: 0 };
            } else if (type === 'front') {
                targetCam = { x: 0, y: 10, z: 32 };
                targetLook = { x: 0, y: 2, z: 0 };
            }

            smoothTween(camera.position, targetCam, 700);
            smoothTween(controls.target, targetLook, 700);
        }

        function toggleAutoRotate(btn) {
            if (!controls) return;
            isAutoRotating = !isAutoRotating;
            controls.autoRotate = isAutoRotating;
            controls.autoRotateSpeed = 1.2;
            if (btn) btn.classList.toggle('active', isAutoRotating);
        }

        function reset3DCamera() {
            setCameraView('iso', document.getElementById('btnViewIso'));
            if (isAutoRotating) toggleAutoRotate(document.getElementById('btnAutoRotate'));
        }

        function zoom3D(delta) {
            if (!camera) return;
            const factor = delta > 0 ? 1.15 : 0.85;
            const dir = new THREE.Vector3().subVectors(camera.position, controls ? controls.target : new THREE.Vector3());
            dir.multiplyScalar(factor);
            if (controls) {
                camera.position.copy(controls.target).add(dir);
            }
        }

        function set3DFilter(category, btn) {
            current3DFilter = category;
            document.querySelectorAll('.map-filter-btn').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');

            Object.keys(boothMeshes).forEach(code => {
                const group = boothMeshes[code];
                const status = group.userData.status;
                const type = group.userData.type;

                let show = false;
                if (category === 'all') {
                    show = true;
                } else if (category === 'kosong') {
                    show = (status === 'Kosong');
                } else if (category === 'kecil' && type === 'kecil') {
                    show = true;
                } else if (category === 'sedang' && type === 'sedang') {
                    show = true;
                } else if (category === 'besar' && type === 'besar') {
                    show = true;
                }

                group.traverse(child => {
                    if (child.isMesh || child.isSprite) {
                        child.material.transparent = true;
                        smoothTween(child.material, { opacity: show ? 1.0 : 0.12 }, 250);
                    }
                });
            });
        }

        function handleSlotSearch(e) {
            if (e.key === 'Enter') executeSlotSearch();
        }

        function executeSlotSearch() {
            const query = (document.getElementById('slotSearchInput').value || '').trim().toUpperCase();
            if (!query) return;

            const matchedKey = Object.keys(boothMeshes).find(k => k.replace(/\s+/g, '').toUpperCase() === query.replace(/\s+/g, ''));

            if (matchedKey) {
                focusOnBooth(matchedKey);
                openSlotDetail(matchedKey);
            } else {
                alert('Kode slot "' + query + '" tidak ditemukan di denah 3D.');
            }
        }

        function locateBoothOn3DMap(code) {
            const mapSection = document.getElementById('denah-3d-section');
            if (mapSection) {
                mapSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            const matchedKey = Object.keys(boothMeshes).find(k => k.replace(/\s+/g, '').toUpperCase() === code.replace(/\s+/g, '').toUpperCase()) || code;
            setTimeout(() => {
                focusOnBooth(matchedKey);
                openSlotDetail(matchedKey);
            }, 450);
        }

        function openSlotDetail(code) {
            const slot = mapData[code] || {};
            const boothGroup = boothMeshes[code];
            const uData = boothGroup ? boothGroup.userData : {};

            const isAvail = uData.status ? (uData.status === 'Kosong') : (slot.status === 'Kosong');
            const areaName = uData.area_name || slot.nama_area || (code.toUpperCase().startsWith('TK') ? 'Tenant Kecil' : (code.toUpperCase().startsWith('TS') ? 'Tenant Sedang' : 'Tenant Besar'));
            const boothSize = uData.size || slot.size || '2 x 2 m';
            const boothPrice = uData.price || slot.harga || 2000000;
            const boothDesc = uData.desc || slot.desc || '';

            document.getElementById('slotModalCode').innerText = code;
            document.getElementById('slotModalArea').innerText = areaName + ' - Pakuan Food Court';
            document.getElementById('slotModalSize').innerText = 'Ukuran: ' + boothSize;

            const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(boothPrice);
            document.getElementById('slotModalPrice').innerText = formattedPrice;

            // Tampilkan Keterangan dari 3D Builder jika ada
            const descBox = document.getElementById('slotModalDescBox');
            const descText = document.getElementById('slotModalDescText');
            if (descBox && descText) {
                if (boothDesc && boothDesc.trim() !== '') {
                    descText.innerText = boothDesc;
                    descBox.classList.remove('d-none');
                } else {
                    descBox.classList.add('d-none');
                }
            }

            // Tampilkan Info Tenant Aktif jika sedang ditempati
            const tenantBox = document.getElementById('slotModalTenantBox');
            const tenantMenuBtn = document.getElementById('slotModalTenantMenuBtn');
            const tenantName = uData.tenant_name || (slot.tenant ? slot.tenant.nama_tenant : null);
            const tenantId = uData.tenant_id || (slot.tenant ? slot.tenant.id : null);
            const ownerName = uData.owner_name || (slot.tenant ? slot.tenant.nama_pemilik : null);
            const isOpen = uData.is_open !== undefined && uData.is_open !== null ? uData.is_open : (slot.tenant ? slot.tenant.is_buka : true);
            const tenantPhoto = uData.tenant_photo || (slot.tenant ? slot.tenant.foto_tenant : null);

            const imgElem = document.getElementById('slotModalImg');
            if (!isAvail && tenantPhoto) {
                imgElem.src = "{{ asset('storage/foto_tenant') }}/" + tenantPhoto;
                imgElem.onerror = function() {
                    this.src = code.toUpperCase().startsWith('TK') ? "{{ asset('images/tk/tk1.jpeg') }}" : (code.toUpperCase().startsWith('TS') ? "{{ asset('images/ts/ts7.jpg') }}" : "{{ asset('images/tb/tb9.jpg') }}");
                };
            } else if (code.toUpperCase().startsWith('TK') || uData.type === 'kecil') {
                imgElem.src = "{{ asset('images/tk/tk1.jpeg') }}";
            } else if (code.toUpperCase().startsWith('TS') || uData.type === 'sedang') {
                imgElem.src = "{{ asset('images/ts/ts7.jpg') }}";
            } else {
                imgElem.src = "{{ asset('images/tb/tb9.jpg') }}";
            }

            const badgeElem = document.getElementById('slotModalBadge');
            const headerElem = document.getElementById('slotModalHeader');
            const waBtn = document.getElementById('slotModalWaBtn');
            const proposalBtn = document.getElementById('slotModalProposalBtn');

            if (isAvail) {
                badgeElem.className = 'badge bg-white text-success fw-bold px-3 py-1 rounded-pill mb-2';
                badgeElem.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>SLOT TERSEDIA (SIAP DISEWA)';
                headerElem.style.background = 'linear-gradient(135deg, #059669 0%, #10b981 100%)';

                const waMessage = encodeURIComponent(`Halo Admin Pakuan Food Court, saya tertarik untuk menyewa Slot ${code} (${areaName}). Apakah slot ini masih tersedia?`);
                waBtn.href = `https://wa.me/6281398082771?text=${waMessage}`;
                waBtn.style.display = 'flex';
                if (proposalBtn) proposalBtn.style.display = 'block';
                if (tenantBox) tenantBox.classList.add('d-none');
                if (tenantMenuBtn) {
                    tenantMenuBtn.classList.add('d-none');
                    tenantMenuBtn.classList.remove('d-flex');
                }
            } else {
                badgeElem.className = 'badge bg-secondary text-white fw-bold px-3 py-1 rounded-pill mb-2';
                badgeElem.innerHTML = '<i class="bi bi-lock-fill me-1"></i>SLOT SUDAH TERISI';
                headerElem.style.background = 'linear-gradient(135deg, #475569 0%, #334155 100%)';
                waBtn.style.display = 'none';

                if (tenantName && tenantBox) {
                    document.getElementById('slotModalTenantName').innerText = tenantName;
                    document.getElementById('slotModalOwnerName').innerText = ownerName ? ('Pemilik: ' + ownerName) : '';
                    const openBadge = document.getElementById('slotModalOpenBadge');
                    if (openBadge) {
                        openBadge.className = isOpen ? 'badge bg-success rounded-pill px-2 py-1' : 'badge bg-danger rounded-pill px-2 py-1';
                        openBadge.innerText = isOpen ? 'Sedang Buka' : 'Tutup';
                    }
                    tenantBox.classList.remove('d-none');
                } else if (tenantBox) {
                    tenantBox.classList.add('d-none');
                }

                if (tenantId && tenantMenuBtn) {
                    tenantMenuBtn.href = "{{ url('/tenant') }}/" + tenantId;
                    tenantMenuBtn.classList.remove('d-none');
                    tenantMenuBtn.classList.add('d-flex');
                } else if (tenantMenuBtn) {
                    tenantMenuBtn.classList.add('d-none');
                    tenantMenuBtn.classList.remove('d-flex');
                }
            }

            const modal = new bootstrap.Modal(document.getElementById('slotDetailModal'));
            modal.show();
        }

        async function syncLiveFloorPlan(manual = false) {
            const btn = document.getElementById('btnRefresh3DMap');
            const badge = document.getElementById('liveSyncBadge');
            if (manual && btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
            }
            try {
                const res = await fetch("{{ route('api.denah.layout') }}", {
                    headers: { 'Accept': 'application/json', 'Cache-Control': 'no-cache' }
                });
                const json = await res.json();
                if (json && json.status === 'success' && json.data) {
                    const prevUpdatedAt = floorPlanConfig ? floorPlanConfig.updated_at : null;
                    floorPlanConfig = json.data;
                    if (manual || prevUpdatedAt !== json.data.updated_at) {
                        buildDynamicFoodCourt3D();
                    }
                    if (badge) {
                        badge.innerHTML = '<span class="avail-pulse-dot me-1"></span> Terhubung Live dengan 3D Builder Admin';
                    }
                }
            } catch (err) {
                console.warn('Live sync denah 3D gagal:', err);
            } finally {
                if (manual && btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> <span class="d-none d-sm-inline">Sync</span>';
                }
            }
        }

        function onWindowResize() {
            if (!container || !renderer || !camera) return;
            const width = container.clientWidth || 900;
            const height = container.clientHeight || 640;
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
            renderer.setSize(width, height);
        }

        function animate(time) {
            requestAnimationFrame(animate);

            updateActiveTweens();
            if (controls) controls.update();

            const elapsedTime = (time || 0) * 0.003;
            floatingDiamonds.forEach((crystal, idx) => {
                crystal.rotation.y = elapsedTime + idx;
                crystal.position.y = 2.8 + Math.sin(elapsedTime * 2 + idx) * 0.2;
            });

            if (renderer && scene && camera) {
                renderer.render(scene, camera);
            }
        }

        function handleHashJumpToDenah3D() {
            if (window.location.hash === '#denah-3d-section') {
                const mapSection = document.getElementById('denah-3d-section');
                if (mapSection) {
                    document.querySelectorAll('#denah-3d-section .reveal, #denah-3d-section .reveal-3d').forEach(el => {
                        el.classList.add('active');
                    });
                    setTimeout(() => {
                        mapSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        onWindowResize();
                    }, 150);
                }
            }
        }

        function startThreeEngine() {
            if (typeof THREE !== 'undefined' && document.getElementById('threeDCanvas')) {
                initThreeDWorld();
                handleHashJumpToDenah3D();
                // Sinkronisasi berkala setiap 20 detik atau saat tab kembali aktif
                setInterval(() => syncLiveFloorPlan(false), 20000);
                document.addEventListener('visibilitychange', () => {
                    if (!document.hidden) syncLiveFloorPlan(false);
                });
            } else {
                setTimeout(startThreeEngine, 40);
            }
        }

        window.addEventListener('hashchange', handleHashJumpToDenah3D);

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', startThreeEngine);
        } else {
            startThreeEngine();
        }
    </script>

@endsection
