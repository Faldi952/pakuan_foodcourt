@extends('landing.layout')
@section('title', 'Form Pengisian Menu Tenant - Pakuan Food Court')

@section('content')
<style>
    /* ========== 3D FUTURISTIC GLASS CONTAINER ========== */
    .submit-page-wrap {
        padding: 40px 16px 110px;
        min-height: 85vh;
        max-width: 960px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
    }
    
    .glass-card-3d {
        background: linear-gradient(135deg, rgba(20, 26, 48, 0.85) 0%, rgba(10, 14, 28, 0.95) 100%);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(108, 71, 255, 0.25);
        border-radius: 28px;
        padding: 36px 32px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.55), 
                    0 0 40px rgba(108, 71, 255, 0.15),
                    inset 0 1px 0 rgba(255, 255, 255, 0.15);
        position: relative;
        overflow: visible;
    }

    .glass-card-3d::before {
        content: '';
        position: absolute;
        top: -2px; left: -2px; right: -2px; bottom: -2px;
        background: linear-gradient(135deg, rgba(0, 255, 148, 0.4), rgba(108, 71, 255, 0.4), transparent);
        border-radius: 30px;
        z-index: -1;
        opacity: 0.5;
        pointer-events: none;
    }

    .badge-glow-3d {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        background: linear-gradient(135deg, rgba(0, 255, 148, 0.2), rgba(0, 216, 255, 0.2));
        color: #00ff94;
        border: 1px solid rgba(0, 255, 148, 0.4);
        box-shadow: 0 0 20px rgba(0, 255, 148, 0.25);
        margin-bottom: 12px;
    }

    .title-dark-3d {
        font-size: clamp(1.8rem, 4.5vw, 2.7rem);
        font-weight: 900;
        color: #0f172a !important;
        letter-spacing: -0.02em;
        margin-bottom: 8px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .subtitle-dark-3d {
        color: #1e293b !important;
        font-size: 0.95rem;
        font-weight: 600;
        max-width: 620px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* ========== LIVE SEARCH TENANT AUTOCOMPLETE ========== */
    .search-tenant-wrapper {
        position: relative;
    }

    .input-search-tenant {
        width: 100%;
        background: rgba(10, 14, 28, 0.85);
        border: 2px solid rgba(108, 71, 255, 0.35);
        border-radius: 18px;
        padding: 14px 20px 14px 48px;
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
        outline: none;
    }

    .input-search-tenant:focus {
        border-color: #00ff94;
        box-shadow: 0 0 0 4px rgba(0, 255, 148, 0.2), inset 0 2px 4px rgba(0,0,0,0.3);
        background: rgba(10, 14, 28, 0.98);
    }

    .search-icon-inside {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        color: #818cf8;
        pointer-events: none;
    }

    .tenant-dropdown-results {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        right: 0;
        background: rgba(15, 20, 38, 0.98);
        border: 1px solid rgba(108, 71, 255, 0.4);
        border-radius: 18px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.7);
        max-height: 280px;
        overflow-y: auto;
        z-index: 100;
        display: none;
        backdrop-filter: blur(20px);
    }

    .tenant-dropdown-item {
        padding: 12px 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        transition: all 0.2s ease;
    }

    .tenant-dropdown-item:last-child {
        border-bottom: none;
    }

    .tenant-dropdown-item:hover, .tenant-dropdown-item.active {
        background: linear-gradient(90deg, rgba(108, 71, 255, 0.35), rgba(0, 255, 148, 0.15));
    }

    .tenant-selected-card {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(6, 78, 59, 0.2));
        border: 1.5px solid rgba(16, 185, 129, 0.45);
        border-radius: 20px;
        padding: 18px 22px;
        margin-top: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.15);
    }

    /* ========== SECTION HEADERS ========== */
    .section-title-3d {
        font-size: 1.15rem;
        font-weight: 800;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }

    .section-subtitle-3d {
        font-size: 0.82rem;
        color: #94a3b8;
        margin-bottom: 18px;
    }

    .badge-step-num {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: linear-gradient(135deg, #6c47ff, #00d8ff);
        color: #fff;
        font-weight: 800;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(108, 71, 255, 0.4);
    }

    /* ========== FORM CONTROLS ========== */
    .form-label-3d {
        font-size: 0.82rem;
        font-weight: 700;
        color: #ffffff !important;
        margin-bottom: 6px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        text-shadow: 0 1px 2px rgba(0,0,0,0.5);
    }

    .form-label-yellow {
        color: #facc15 !important;
    }

    .form-label-green {
        color: #4ade80 !important;
    }

    .form-label-red {
        color: #f87171 !important;
    }

    .input-3d-glow {
        width: 100%;
        background: rgba(10, 14, 28, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 14px;
        padding: 11px 16px;
        color: #ffffff !important;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.25s ease;
        outline: none;
    }

    .input-3d-glow::placeholder {
        color: #94a3b8 !important;
        font-weight: 400;
    }

    .input-3d-glow:focus {
        border-color: #00ff94;
        box-shadow: 0 0 0 3px rgba(0, 255, 148, 0.25);
        background: rgba(10, 14, 28, 0.98);
        color: #ffffff !important;
    }

    select.input-3d-glow option {
        background: #0f172a;
        color: #fff;
    }

    /* ========== MENU ACCORDION 3D (DROPDOWN BUKA-TUTUP) ========== */
    .menu-accordion-item {
        background: linear-gradient(145deg, rgba(22, 29, 52, 0.6) 0%, rgba(14, 18, 36, 0.8) 100%);
        border: 1px solid rgba(108, 71, 255, 0.25);
        border-radius: 18px;
        margin-bottom: 12px;
        overflow: hidden;
        transition: all 0.25s ease;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
    }

    .menu-accordion-item:hover {
        border-color: rgba(0, 255, 148, 0.4);
    }

    .menu-accordion-header {
        padding: 14px 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        user-select: none;
        transition: background 0.2s ease;
    }

    .menu-accordion-header:hover {
        background: rgba(255, 255, 255, 0.03);
    }

    .menu-accordion-header.active {
        background: rgba(108, 71, 255, 0.12);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .accordion-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
        min-width: 0;
    }

    .accordion-arrow-icon {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00ff94;
        font-size: 0.85rem;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        flex-shrink: 0;
    }

    .menu-accordion-header.active .accordion-arrow-icon {
        transform: rotate(180deg);
        background: rgba(0, 255, 148, 0.2);
    }

    .menu-accordion-body {
        padding: 20px 18px;
        display: none;
        animation: fadeInSlide 0.25s ease forwards;
    }

    @keyframes fadeInSlide {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .menu-accordion-item.open .menu-accordion-body {
        display: block;
    }

    .variant-row-3d {
        display: grid;
        grid-template-columns: 1fr 140px auto;
        gap: 10px;
        align-items: center;
        background: rgba(10, 14, 28, 0.6);
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 8px;
    }

    /* ========== BUTTONS 3D ========== */
    .btn-add-menu-3d {
        background: linear-gradient(135deg, rgba(108, 71, 255, 0.25), rgba(0, 216, 255, 0.25));
        color: #00d8ff;
        border: 1px solid rgba(0, 216, 255, 0.4);
        padding: 8px 18px;
        border-radius: 14px;
        font-size: 0.85rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(0, 216, 255, 0.2);
    }

    .btn-add-menu-3d:hover {
        background: linear-gradient(135deg, #6c47ff, #00d8ff);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 216, 255, 0.4);
    }

    .btn-delete-menu-3d {
        background: rgba(239, 68, 68, 0.12);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.3);
        border-radius: 10px;
        padding: 6px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-delete-menu-3d:hover {
        background: #ef4444;
        color: #fff;
        border-color: #ef4444;
    }

    .btn-submit-glow {
        background: linear-gradient(135deg, #00ff94 0%, #00b86b 100%);
        color: #0a0f1d;
        font-weight: 900;
        font-size: 1.1rem;
        letter-spacing: 0.02em;
        padding: 16px 36px;
        border-radius: 18px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 255, 148, 0.4), 
                    inset 0 1px 0 rgba(255, 255, 255, 0.4);
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        width: 100%;
    }

    .btn-submit-glow:hover {
        transform: translateY(-3px) scale(1.01);
        box-shadow: 0 16px 40px rgba(0, 255, 148, 0.6);
        color: #000;
    }

    /* ========== RESPONSIVE MOBILE OVERHAUL ========== */
    @media (max-width: 768px) {
        .submit-page-wrap {
            padding: 24px 12px 100px;
        }
        .glass-card-3d {
            padding: 24px 18px;
            border-radius: 22px;
        }
    }

    @media (max-width: 576px) {
        .submit-page-wrap {
            padding: 16px 10px 110px;
        }
        .glass-card-3d {
            padding: 18px 14px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6);
        }
        .title-dark-3d {
            font-size: 1.65rem;
            line-height: 1.25;
        }
        .subtitle-dark-3d {
            font-size: 0.85rem;
            line-height: 1.5;
        }
        .input-search-tenant {
            font-size: 0.88rem;
            padding: 12px 16px 12px 42px;
            border-radius: 14px;
        }
        .search-icon-inside {
            left: 14px;
            font-size: 1.05rem;
        }
        .tenant-dropdown-item {
            padding: 10px 14px;
        }
        .tenant-selected-card {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
            padding: 14px;
            border-radius: 16px;
        }
        .tenant-selected-card > div:first-child {
            width: 100%;
        }
        .tenant-selected-card button {
            width: 100%;
            justify-content: center;
            padding: 8px;
        }
        .section-title-3d {
            font-size: 1.02rem;
            gap: 8px;
        }
        .badge-step-num {
            width: 24px;
            height: 24px;
            font-size: 0.78rem;
        }
        .menu-accordion-item {
            border-radius: 14px;
            margin-bottom: 10px;
        }
        .menu-accordion-header {
            padding: 12px 14px;
        }
        .menu-accordion-body {
            padding: 16px 12px;
        }
        .btn-delete-menu-3d {
            padding: 6px 10px;
            font-size: 0.75rem;
        }
        .btn-add-menu-3d {
            width: 100%;
            justify-content: center;
            padding: 9px;
            font-size: 0.82rem;
        }
        .variant-row-3d {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 8px 10px;
            border-radius: 10px;
        }
        .variant-row-3d > div {
            width: 100%;
        }
        .variant-row-3d > button {
            width: 100%;
            justify-content: center;
            height: 32px;
            font-size: 0.75rem;
        }
        .btn-submit-glow {
            font-size: 0.95rem;
            padding: 14px 20px;
            border-radius: 14px;
        }
    }
</style>

<div class="submit-page-wrap">
    {{-- HEADER 3D (Warna Hitam Pekat Sesuai Request) --}}
    <div class="text-center mb-5">
        <span class="badge-glow-3d">
            <i class="bi bi-shield-check"></i> Portal Mitra Tenant • Pakuan Food Court
        </span>
        <h1 class="title-dark-3d">Input & Lengkapi Data Menu</h1>
        <p class="subtitle-dark-3d">
            Ketik nama gerai/kios Anda di bawah untuk memuat menu secara otomatis. Perbaiki harga, hapus menu lama, atau tambahkan menu baru beserta varian rasa.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-4" style="border-radius: 16px; background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5; backdrop-filter: blur(10px);">
            <div class="d-flex align-items-center gap-2 mb-1 fw-bold">
                <i class="bi bi-exclamation-octagon-fill fs-5"></i> Mohon lengkapi kolom berikut:
            </div>
            <ul class="mb-0 ps-3 font-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="glass-card-3d">
        <form method="POST" action="{{ route('pengajuan-menu.store') }}" enctype="multipart/form-data" id="formPengajuan">
            @csrf

            <input type="hidden" name="tenant_masuk_id" id="tenant_masuk_id" required>

            {{-- 1. CARI TENANT DENGAN KETIK (LIVE AUTOCOMPLETE) --}}
            <div class="mb-5 pb-4" style="border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="section-title-3d">
                    <span class="badge-step-num">1</span>
                    <span>Cari & Pilih Nama Tenant Anda</span>
                </div>
                <p class="section-subtitle-3d">
                    Cukup ketik 1-2 huruf nama gerai Anda, lalu klik dari pilihan yang muncul.
                </p>

                <div class="search-tenant-wrapper">
                    <i class="bi bi-search search-icon-inside"></i>
                    <input type="text" id="tenantSearchInput" class="input-search-tenant" 
                           placeholder="Ketik nama tenant Anda di sini (misal: Ayam Geprek, Kopi, Jus, dll)..." 
                           autocomplete="off">
                    
                    {{-- Dropdown Auto Suggestion --}}
                    <div id="tenantDropdown" class="tenant-dropdown-results">
                        @foreach($tenants as $t)
                            <div class="tenant-dropdown-item" 
                                 data-id="{{ $t->id }}" 
                                 data-name="{{ $t->nama_tenant }}" 
                                 data-kode="{{ $t->kode_tenant }}">
                                <div>
                                    <strong style="color: #fff; font-size: 0.95rem;">{{ $t->nama_tenant }}</strong>
                                    <span style="font-size: 0.75rem; color: #818cf8; margin-left: 8px;">(Kode: {{ $t->kode_tenant }})</span>
                                </div>
                                <span class="badge" style="background: rgba(0, 255, 148, 0.15); color: #00ff94; border: 1px solid rgba(0, 255, 148, 0.3); font-size: 0.7rem;">Pilih</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- CARD INFO TENANT TERPILIH --}}
                <div id="selectedTenantBox" class="tenant-selected-card d-none">
                    <div class="d-flex align-items-center gap-3">
                        <div id="tenantFotoDisplay" style="width: 60px; height: 60px; border-radius: 14px; background: rgba(0,0,0,0.3); overflow: hidden; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255,255,255,0.15); flex-shrink: 0;">
                            <i class="bi bi-shop text-muted fs-3"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h3 id="selectedTenantName" class="mb-0 fw-bold text-white fs-5"></h3>
                                <span class="badge bg-success text-dark fw-bold" style="font-size: 0.7rem;">Terpilih</span>
                            </div>
                            <p id="selectedTenantOwner" class="mb-0 text-muted" style="font-size: 0.85rem; margin-top: 3px;"></p>
                        </div>
                    </div>
                    <div>
                        <button type="button" id="btnChangeTenant" class="btn btn-sm btn-outline-light" style="border-radius: 10px; font-size: 0.78rem;">
                            <i class="bi bi-arrow-repeat me-1"></i> Ganti Tenant
                        </button>
                    </div>
                </div>

                {{-- FOTO TENANT (WAJIB JIKA BELUM ADA) --}}
                <div id="uploadFotoTenantSection" class="mt-4 p-3 rounded-4 d-none" style="background: rgba(108, 71, 255, 0.08); border: 1px dashed rgba(108, 71, 255, 0.35);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label class="form-label-3d mb-0 text-warning" style="font-size: 0.85rem;">
                            <i class="bi bi-camera-fill me-1"></i> Foto Gerai / Tenant <span id="fotoTenantRequiredLabel" class="text-danger fw-bold">(Wajib)</span>
                        </label>
                        <span id="fotoStatusNote" class="badge" style="font-size: 0.7rem; background: rgba(255,255,255,0.1);">Foto Baru</span>
                    </div>
                    <p style="font-size: 0.78rem; color: #94a3b8; margin-bottom: 10px;">
                        Foto gerai akan ditampilkan sebagai banner profil tenant Anda di website pengunjung.
                    </p>
                    <input type="file" name="foto_tenant" id="foto_tenant" accept="image/*" class="input-3d-glow">
                </div>
            </div>

            {{-- 2. DAFTAR MENU & VARIAN --}}
            <div class="mb-5">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div>
                        <div class="section-title-3d">
                            <span class="badge-step-num" style="background: linear-gradient(135deg, #00ff94, #059669);">2</span>
                            <span>Daftar Menu & Varian Rasa</span>
                        </div>
                        <p class="section-subtitle-3d mb-0">
                            Setiap menu wajib memiliki Nama & Harga. Upload foto makanan/minuman agar tampil menarik di website.
                        </p>
                    </div>
                    <button type="button" id="btn-add-menu" class="btn-add-menu-3d">
                        <i class="bi bi-plus-circle-fill"></i> + Tambah Menu Baru
                    </button>
                </div>

                <div id="menus-container">
                    {{-- Diisi secara dinamis oleh JavaScript --}}
                </div>
            </div>

            {{-- TOMBOL SUBMIT 3D GLOW --}}
            <div class="pt-3">
                <button type="submit" class="btn-submit-glow">
                    <i class="bi bi-send-check-fill fs-5"></i> Kirim Pengajuan Menu untuk Direview Admin
                </button>
                <div class="text-center mt-3 text-muted" style="font-size: 0.8rem;">
                    <i class="bi bi-info-circle me-1"></i> Data yang Anda kirim akan ditampung terlebih dahulu untuk diperiksa oleh admin sebelum tayang resmi.
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const defaultJenis = ['Makanan Berat', 'Makanan Ringan', 'Minuman'];
    const rawJenisMenus = {!! json_encode($jenisMenus) !!} || [];
    const dbJenis = rawJenisMenus.map(j => j.jenis_menu).filter(Boolean);
    const combinedJenis = Array.from(new Set([...defaultJenis, ...dbJenis]));
    let jenisOptionsHtml = '<option value="">-- Pilih Jenis --</option>';
    combinedJenis.forEach(j => {
        jenisOptionsHtml += `<option value="${j}">${j}</option>`;
    });

    let menuIndexCounter = 0;
    const menusContainer = document.getElementById('menus-container');
    const tenantSearchInput = document.getElementById('tenantSearchInput');
    const tenantDropdown = document.getElementById('tenantDropdown');
    const tenantIdHidden = document.getElementById('tenant_masuk_id');
    const selectedTenantBox = document.getElementById('selectedTenantBox');
    const selectedTenantName = document.getElementById('selectedTenantName');
    const selectedTenantOwner = document.getElementById('selectedTenantOwner');
    const tenantFotoDisplay = document.getElementById('tenantFotoDisplay');
    const btnChangeTenant = document.getElementById('btnChangeTenant');
    const uploadFotoTenantSection = document.getElementById('uploadFotoTenantSection');
    const fotoTenantInput = document.getElementById('foto_tenant');
    const fotoTenantRequiredLabel = document.getElementById('fotoTenantRequiredLabel');
    const fotoStatusNote = document.getElementById('fotoStatusNote');

    // LIVE SEARCH AUTOCOMPLETE
    tenantSearchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        const items = tenantDropdown.querySelectorAll('.tenant-dropdown-item');
        let matchCount = 0;

        if (query.length === 0) {
            tenantDropdown.style.display = 'none';
            return;
        }

        items.forEach(item => {
            const name = item.getAttribute('data-name').toLowerCase();
            const kode = item.getAttribute('data-kode').toLowerCase();
            if (name.includes(query) || kode.includes(query)) {
                item.style.display = 'flex';
                matchCount++;
            } else {
                item.style.display = 'none';
            }
        });

        tenantDropdown.style.display = matchCount > 0 ? 'block' : 'none';
    });

    tenantSearchInput.addEventListener('focus', function() {
        if (this.value.trim().length > 0) {
            tenantDropdown.style.display = 'block';
        }
    });

    document.addEventListener('click', function(e) {
        if (!tenantSearchInput.contains(e.target) && !tenantDropdown.contains(e.target)) {
            tenantDropdown.style.display = 'none';
        }
    });

    // Pilihan Item Diklik
    tenantDropdown.querySelectorAll('.tenant-dropdown-item').forEach(item => {
        item.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const kode = this.getAttribute('data-kode');

            selectTenant(id, name, kode);
            tenantDropdown.style.display = 'none';
            tenantSearchInput.value = '';
        });
    });

    btnChangeTenant.addEventListener('click', () => {
        selectedTenantBox.classList.add('d-none');
        uploadFotoTenantSection.classList.add('d-none');
        tenantSearchInput.closest('.search-tenant-wrapper').classList.remove('d-none');
        tenantSearchInput.focus();
        tenantIdHidden.value = '';
        menusContainer.innerHTML = '<div class="text-center py-5 text-muted"><i class="bi bi-arrow-up-circle fs-3 d-block mb-2"></i>Ketik nama tenant di atas untuk memilih.</div>';
    });

    function selectTenant(id, name, kode) {
        tenantIdHidden.value = id;
        selectedTenantName.textContent = name + ' (' + kode + ')';
        selectedTenantBox.classList.remove('d-none');
        tenantSearchInput.closest('.search-tenant-wrapper').classList.add('d-none');
        uploadFotoTenantSection.classList.remove('d-none');

        menusContainer.innerHTML = '<div class="text-center py-5 text-muted"><span class="spinner-border spinner-border-sm me-2 text-success"></span>Memuat daftar menu...</div>';

        fetch(`/pengajuan-menu/data-tenant/${id}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    selectedTenantOwner.textContent = 'Pemilik: ' + (data.tenant.nama_pemilik || '-');
                    
                    // Cek apakah tenant sudah punya foto
                    if (data.tenant.foto_tenant_url) {
                        tenantFotoDisplay.innerHTML = `<img src="${data.tenant.foto_tenant_url}" style="width:100%;height:100%;object-fit:cover">`;
                        fotoTenantInput.removeAttribute('required');
                        fotoTenantRequiredLabel.textContent = '(Opsional, ganti jika perlu)';
                        fotoTenantRequiredLabel.className = 'text-muted';
                        fotoStatusNote.textContent = 'Foto Gerai Sudah Ada';
                        fotoStatusNote.className = 'badge bg-success bg-opacity-25 text-success';
                    } else {
                        tenantFotoDisplay.innerHTML = `<i class="bi bi-camera text-warning fs-3"></i>`;
                        fotoTenantInput.setAttribute('required', 'required');
                        fotoTenantRequiredLabel.textContent = '(Wajib)';
                        fotoTenantRequiredLabel.className = 'text-danger fw-bold';
                        fotoStatusNote.textContent = 'Belum Ada Foto (Wajib Upload)';
                        fotoStatusNote.className = 'badge bg-danger bg-opacity-25 text-danger';
                    }

                    // Render menu
                    menusContainer.innerHTML = '';
                    menuIndexCounter = 0;

                    if (data.menus.length > 0) {
                        data.menus.forEach(m => {
                            renderMenuCard(m);
                        });
                    } else {
                        // Jika belum ada menu sama sekali
                        renderMenuCard();
                    }
                }
            })
            .catch(err => {
                menusContainer.innerHTML = '<div class="text-center py-4 text-danger">Gagal memuat menu tenant. Silakan coba lagi.</div>';
            });
    }

    document.getElementById('btn-add-menu').addEventListener('click', () => {
        renderMenuCard();
    });

    function renderMenuCard(initialData = null) {
        const mIdx = menuIndexCounter++;
        const card = document.createElement('div');
        card.className = 'menu-accordion-item';
        card.id = `menu-card-${mIdx}`;

        const namaVal = initialData ? (initialData.nama_menu || '') : '';
        const hargaVal = initialData ? (initialData.harga_menu || '') : '';
        const jenisVal = initialData ? (initialData.jenis_menu || '') : '';
        const kategoriVal = initialData ? (initialData.kategori_menu || '') : '';
        const existingFotoPath = initialData ? (initialData.foto_path || '') : '';
        const existingFotoUrl = initialData ? (initialData.foto_url || '') : '';

        // Teks awal pada header accordion
        const displayNama = namaVal ? namaVal : `Menu Baru #${mIdx + 1}`;
        const displayHarga = hargaVal ? `Rp ${Number(hargaVal).toLocaleString('id-ID')}` : 'Rp 0';
        const variantCount = (initialData && initialData.variants) ? initialData.variants.length : 0;
        const displayBadge = variantCount > 0 ? `<span class="badge" style="background:rgba(0,255,148,0.15);color:#00ff94;font-size:0.7rem;padding:2px 8px;border-radius:6px">${variantCount} Varian</span>` : '';

        let jenisSelectedOptions = '<option value="">-- Pilih Jenis --</option>';
        combinedJenis.forEach(j => {
            const isSel = (jenisVal.toLowerCase() === j.toLowerCase()) ? 'selected' : '';
            jenisSelectedOptions += `<option value="${j}" ${isSel}>${j}</option>`;
        });
        if (jenisVal && !combinedJenis.some(j => j.toLowerCase() === jenisVal.toLowerCase())) {
            jenisSelectedOptions += `<option value="${jenisVal}" selected>${jenisVal}</option>`;
        }

        // Buka accordion secara otomatis jika ini menu baru yang ditambahkan manual
        const isOpenByDefault = initialData ? false : true;
        if (isOpenByDefault) {
            card.classList.add('open');
        }

        card.innerHTML = `
            {{-- ACCORDION HEADER (BARIS RINGKAS BISA DIKLIK) --}}
            <div class="menu-accordion-header ${isOpenByDefault ? 'active' : ''}" onclick="toggleAccordion(this)">
                <div class="accordion-title-wrap">
                    <span class="badge" style="background:linear-gradient(135deg,#6c47ff,#00d8ff);color:#fff;font-size:0.75rem;padding:4px 8px;border-radius:6px;font-family:monospace;font-weight:700">#${mIdx + 1}</span>
                    <div style="min-width:0">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <strong class="text-white accordion-menu-name" style="font-size:0.92rem">${displayNama}</strong>
                            <span class="accordion-variant-badge">${displayBadge}</span>
                        </div>
                        <span class="accordion-menu-price" style="font-size:0.78rem;color:#facc15;font-weight:700">${displayHarga}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2" onclick="event.stopPropagation()">
                    <button type="button" onclick="this.closest('.menu-accordion-item').remove()" class="btn-delete-menu-3d" title="Hapus menu ini">
                        <i class="bi bi-trash3-fill"></i>
                    </button>
                    <div class="accordion-arrow-icon" onclick="toggleAccordion(this.closest('.menu-accordion-header'))">
                        <i class="bi bi-chevron-down"></i>
                    </div>
                </div>
            </div>

            {{-- ACCORDION BODY (DETAIL INPUT YANG DILIPAT) --}}
            <div class="menu-accordion-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-3d">
                            Nama Menu Utama <span style="color:#ef4444;font-weight:900">* (Wajib)</span>
                        </label>
                        <input type="text" name="nama_menu[${mIdx}]" value="${namaVal}" class="input-3d-glow input-nama-menu" 
                               oninput="updateAccordionSummary(${mIdx})"
                               placeholder="Contoh: Nasi Goreng Spesial, Roti Bakar, Jus Alpukat" required>
                    </div>
                    <div class="col-md-3 col-6">
                        <label class="form-label-3d form-label-yellow">
                            Harga Dasar (Rp) <span style="color:#ef4444;font-weight:900">* (Wajib)</span>
                        </label>
                        <input type="number" name="harga_menu[${mIdx}]" value="${hargaVal}" class="input-3d-glow input-harga-menu" 
                               oninput="updateAccordionSummary(${mIdx})"
                               placeholder="0 jika pakai varian" required>
                    </div>
                    <div class="col-md-3 col-6">
                        <label class="form-label-3d form-label-green">
                            Jenis Menu
                        </label>
                        <select name="jenis_menu[${mIdx}]" class="input-3d-glow">
                            ${jenisSelectedOptions}
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-3d">
                            Kategori / Keterangan Singkat
                        </label>
                        <input type="text" name="kategori_menu[${mIdx}]" value="${kategoriVal}" class="input-3d-glow" placeholder="Misal: Makanan Berat / Minuman Dingin">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-3d" style="color:#38bdf8 !important;">
                            Foto Makanan / Minuman
                        </label>
                        <input type="file" name="foto_menu[${mIdx}]" accept="image/*" class="input-3d-glow" style="padding:7px 12px">
                        <input type="hidden" name="existing_foto_menu[${mIdx}]" value="${existingFotoPath}">
                        ${existingFotoUrl ? `
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <img src="${existingFotoUrl}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;border:1.5px solid #00ff94">
                                <span style="color:#94a3b8;font-size:0.75rem;">Foto sudah ada. Ganti jika perlu.</span>
                            </div>
                        ` : ''}
                    </div>
                </div>

                {{-- 1. PILIHAN VARIAN RASA & UKURAN DI TIAP RASA (MODEL B) --}}
                <div class="mt-3 pt-3" style="border-top: 1px dashed rgba(168,85,247,0.35);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="fw-bold" style="font-size: 0.85rem; color: #c084fc;">
                                <i class="bi bi-diagram-3-fill me-1"></i> Pilihan Varian Rasa / Jenis (Opsional)
                            </span>
                            <p style="color: #94a3b8; font-size: 0.73rem; margin-bottom: 0;">
                                Tambahkan rasa (misal: Cokelat, Strawberry). Di dalam tiap rasa, Anda bisa menambahkan ukuran (Regular/Large) beserta harganya masing-masing.
                            </p>
                        </div>
                        <button type="button" onclick="addVariantToMenu(${mIdx})" class="btn-add-menu-3d" style="padding: 5px 14px; font-size: 0.78rem; background: rgba(168,85,247,0.2); border-color: rgba(168,85,247,0.45); color: #d8b4fe;">
                            <i class="bi bi-plus-circle-fill"></i> + Tambah Varian Rasa
                        </button>
                    </div>

                    <div id="variant-wrapper-${mIdx}" class="d-flex flex-column gap-3">
                        <!-- Kartu Varian Rasa & Sub-Ukuran -->
                    </div>
                </div>

                {{-- 2. TOPPING / TAMBAHAN EKSTRA (OPSIONAL) --}}
                <div class="mt-3 pt-3" style="border-top: 1px dashed rgba(0,255,148,0.25);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="fw-bold" style="font-size: 0.85rem; color: #00ff94;">
                                <i class="bi bi-plus-square-dotted me-1"></i> Pilihan Topping / Tambahan Ekstra (Opsional)
                            </span>
                            <p style="color: #94a3b8; font-size: 0.73rem; margin-bottom: 0;">(Contoh: Boba +Rp 2.000, Extra Keju +Rp 3.000, Sambal +Rp 1.000)</p>
                        </div>
                        <button type="button" onclick="addToppingToMenu(${mIdx})" class="btn-add-menu-3d" style="padding: 4px 12px; font-size: 0.75rem; background: rgba(0,255,148,0.15); border-color: rgba(0,255,148,0.35); color: #00ff94;">
                            <i class="bi bi-plus-circle"></i> + Topping
                        </button>
                    </div>

                    <div id="topping-wrapper-${mIdx}">
                        <!-- Baris Topping -->
                    </div>
                </div>
            </div>
        `;

        menusContainer.appendChild(card);

        // Load varian rasa & ukurannya
        if (initialData && initialData.variants && initialData.variants.length > 0) {
            initialData.variants.forEach((v) => {
                addVariantToMenu(mIdx, v.nama_varian, v.harga, v.ukurans || []);
            });
        }

        // Load topping
        if (initialData && initialData.toppings && initialData.toppings.length > 0) {
            initialData.toppings.forEach(t => {
                addToppingToMenu(mIdx, t.nama_topping, t.harga);
            });
        }
    }

    window.toggleAccordion = function(headerElem) {
        const item = headerElem.closest('.menu-accordion-item');
        const isOpen = item.classList.contains('open');

        if (isOpen) {
            item.classList.remove('open');
            headerElem.classList.remove('active');
        } else {
            item.classList.add('open');
            headerElem.classList.add('active');
        }
    };

    window.updateAccordionSummary = function(mIdx) {
        const card = document.getElementById(`menu-card-${mIdx}`);
        if (!card) return;

        const namaInput = card.querySelector('.input-nama-menu');
        const hargaInput = card.querySelector('.input-harga-menu');
        const nameDisplay = card.querySelector('.accordion-menu-name');
        const priceDisplay = card.querySelector('.accordion-menu-price');

        if (namaInput && nameDisplay) {
            nameDisplay.textContent = namaInput.value.trim() ? namaInput.value.trim() : `Menu #${mIdx + 1}`;
        }
        if (hargaInput && priceDisplay) {
            const val = Number(hargaInput.value);
            priceDisplay.textContent = val ? `Rp ${val.toLocaleString('id-ID')}` : 'Rp 0';
        }
    };

    // Tambah Varian Rasa (Tiap Varian Rasa memiliki wadah sub-ukuran)
    window.addVariantToMenu = function(mIdx, defaultNama = '', defaultHarga = '', initialUkurans = []) {
        const wrapper = document.getElementById(`variant-wrapper-${mIdx}`);
        if (!wrapper) return;

        // Gunakan timestamp atau count untuk id unik varian di form
        const vIdx = wrapper.children.length;
        const vBox = document.createElement('div');
        vBox.className = 'p-3 rounded-3';
        vBox.style.background = 'rgba(168,85,247,0.06)';
        vBox.style.border = '1px solid rgba(168,85,247,0.25)';
        vBox.id = `v-box-${mIdx}-${vIdx}`;

        vBox.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge" style="background: rgba(168,85,247,0.2); color: #c084fc; font-size: 0.72rem; font-weight: 700;">
                    Varian Rasa #${vIdx + 1}
                </span>
                <button type="button" onclick="this.closest('#v-box-${mIdx}-${vIdx}').remove()" class="btn-delete-menu-3d" style="padding: 2px 8px; height: 26px; font-size: 0.75rem;" title="Hapus rasa ini">
                    <i class="bi bi-trash3"></i> Hapus Rasa
                </button>
            </div>

            <div class="row g-2 mb-2">
                <div class="col-md-7">
                    <label style="font-size: 0.75rem; color: #d8b4fe; font-weight: 600; display: block; margin-bottom: 2px;">
                        Nama Varian Rasa <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="varian_nama[${mIdx}][${vIdx}]" value="${defaultNama}" class="input-3d-glow" style="padding: 7px 12px; font-size: 0.85rem;" placeholder="Misal: Cokelat, Strawberry, Original, Level 1" required>
                </div>
                <div class="col-md-5">
                    <label style="font-size: 0.75rem; color: #d8b4fe; font-weight: 600; display: block; margin-bottom: 2px;">
                        Harga Satuan Rasa (Rp)
                    </label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 10px; top: 7px; font-size: 0.8rem; color: #c084fc; font-weight: bold;">Rp</span>
                        <input type="number" name="varian_harga[${mIdx}][${vIdx}]" value="${defaultHarga || 0}" class="input-3d-glow" style="padding: 7px 6px 7px 36px; font-size: 0.85rem; color: #c084fc !important; font-weight: 700;" placeholder="0 jika pakai ukuran di bawah">
                    </div>
                </div>
            </div>

            {{-- Sub-Daftar Ukuran untuk Rasa Ini --}}
            <div class="mt-2 p-2.5 rounded-3" style="background: rgba(0,216,255,0.04); border: 1px dashed rgba(0,216,255,0.25);">
                <div class="d-flex justify-content-between align-items-center mb-1.5">
                    <span style="font-size: 0.75rem; color: #00d8ff; font-weight: 700;">
                        <i class="bi bi-aspect-ratio me-1"></i> Ukuran Khusus Rasa Ini (Opsional):
                    </span>
                    <button type="button" onclick="addUkuranToVarian(${mIdx}, ${vIdx})" class="btn-add-menu-3d" style="padding: 2px 10px; font-size: 0.72rem; background: rgba(0,216,255,0.15); border-color: rgba(0,216,255,0.3); color: #00d8ff;">
                        <i class="bi bi-plus"></i> + Ukuran
                    </button>
                </div>
                <div id="sub-ukuran-wrapper-${mIdx}-${vIdx}" class="d-flex flex-column gap-1.5">
                    <!-- Baris Sub Ukuran -->
                </div>
            </div>
        `;

        wrapper.appendChild(vBox);

        // Render sub-ukurans if any
        if (initialUkurans && initialUkurans.length > 0) {
            initialUkurans.forEach(u => {
                addUkuranToVarian(mIdx, vIdx, u.nama_ukuran, u.harga);
            });
        }
    };

    // Tambah Ukuran di dalam Varian Rasa tertentu
    window.addUkuranToVarian = function(mIdx, vIdx, defaultNama = '', defaultHarga = '') {
        const wrapper = document.getElementById(`sub-ukuran-wrapper-${mIdx}-${vIdx}`);
        if (!wrapper) return;

        const uRow = document.createElement('div');
        uRow.className = 'variant-row-3d';
        uRow.style.gridTemplateColumns = '1fr 1fr auto';
        uRow.innerHTML = `
            <div>
                <input type="text" name="ukuran_nama[${mIdx}][${vIdx}][]" value="${defaultNama}" class="input-3d-glow" style="padding: 6px 10px; font-size: 0.82rem;" placeholder="Ukuran (Regular, Large, Jumbo)" required>
            </div>
            <div style="position: relative;">
                <span style="position: absolute; left: 10px; top: 6px; font-size: 0.78rem; color: #00d8ff; font-weight: bold;">Rp</span>
                <input type="number" name="ukuran_harga[${mIdx}][${vIdx}][]" value="${defaultHarga}" class="input-3d-glow" style="padding: 6px 6px 6px 34px; font-size: 0.82rem; color: #00d8ff !important; font-weight: 700;" placeholder="Harga (misal 15000)" required>
            </div>
            <button type="button" onclick="this.closest('.variant-row-3d').remove()" class="btn-delete-menu-3d" style="padding: 3px 8px; height: 32px;" title="Hapus ukuran">&times;</button>
        `;
        wrapper.appendChild(uRow);
    };

    window.addToppingToMenu = function(mIdx, defaultNama = '', defaultHarga = '') {
        const wrapper = document.getElementById(`topping-wrapper-${mIdx}`);
        if (!wrapper) return;

        const tRow = document.createElement('div');
        tRow.className = 'variant-row-3d';
        tRow.innerHTML = `
            <div>
                <input type="text" name="topping_nama[${mIdx}][]" value="${defaultNama}" class="input-3d-glow" style="padding: 7px 12px; font-size: 0.85rem;" placeholder="Nama Topping (misal: Boba, Keju, Telur)" required>
            </div>
            <div style="position: relative;">
                <span style="position: absolute; left: 10px; top: 7px; font-size: 0.8rem; color: #00ff94; font-weight: bold;">+Rp</span>
                <input type="number" name="topping_harga[${mIdx}][]" value="${defaultHarga}" class="input-3d-glow" style="padding: 7px 6px 7px 38px; font-size: 0.85rem; color: #00ff94 !important; font-weight: 700;" placeholder="Tambahan (+Rp)" required>
            </div>
            <button type="button" onclick="this.closest('.variant-row-3d').remove()" class="btn-delete-menu-3d" style="padding: 5px 10px; height: 34px;" title="Hapus topping">&times;</button>
        `;
        wrapper.appendChild(tRow);
    };

    menusContainer.innerHTML = '<div class="text-center py-5 text-muted"><i class="bi bi-arrow-up-circle fs-3 d-block mb-2 text-success"></i>Ketik nama gerai Anda di kolom pencarian atas untuk memuat menu.</div>';
</script>
@endsection
