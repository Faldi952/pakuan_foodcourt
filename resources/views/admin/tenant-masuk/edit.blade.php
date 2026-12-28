@extends('layouts.admin')

@section('title', 'Edit Tenant Masuk')

@section('content')

@if ($errors->any())
    <div class="alert alert-error" style="flex-direction:column;align-items:flex-start;gap:6px">
        <div style="display:flex;align-items:center;gap:10px">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <span>Terjadi kesalahan input, mohon periksa form:</span>
        </div>
        <ul style="margin:0 0 0 28px;font-size:0.8rem">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<style>
    .edit-card {
        padding: 32px;
    }
    .upload-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }
    .menu-card-block {
        background: rgba(194,94,40,0.05);
        border-radius: 16px;
        border: 1px solid rgba(194,94,40,0.25);
        margin-bottom: 12px;
        position: relative;
        overflow: hidden;
        transition: all 0.25s ease;
    }
    .menu-card-block:hover {
        border-color: rgba(194,94,40,0.45);
    }
    .menu-accordion-head-admin {
        padding: 12px 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(255,255,255,0.02);
        user-select: none;
        transition: background 0.2s ease;
    }
    .menu-accordion-head-admin:hover {
        background: rgba(194,94,40,0.1);
    }
    .menu-accordion-head-admin.active {
        background: rgba(194,94,40,0.15);
        border-bottom: 1px solid rgba(194,94,40,0.2);
    }
    .menu-accordion-arrow-admin {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255,255,255,0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #C25E28;
        font-size: 0.85rem;
        transition: transform 0.25s ease;
        flex-shrink: 0;
    }
    .menu-accordion-head-admin.active .menu-accordion-arrow-admin {
        transform: rotate(180deg);
        background: rgba(194,94,40,0.3);
        color: #fff;
    }
    .menu-accordion-body-admin {
        padding: 18px;
        display: none;
        animation: fadeInAdmin 0.2s ease forwards;
    }
    @keyframes fadeInAdmin {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .menu-card-block.open .menu-accordion-body-admin {
        display: block;
    }
    .menu-main-grid {
        display: grid;
        grid-template-columns: 10fr 6fr 8fr 8fr 8fr auto;
        gap: 12px;
        align-items: end;
    }
    .variants-container {
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px dashed rgba(194,94,40,0.25);
    }
    .variant-row {
        display: grid;
        grid-template-columns: 1fr 180px auto;
        gap: 10px;
        align-items: center;
        margin-bottom: 8px;
        background: rgba(255,255,255,0.02);
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.06);
    }
    .barang-item-grid {
        display: grid;
        grid-template-columns: 10fr 4fr 5fr 6fr auto;
        gap: 12px;
        background: rgba(16,185,129,0.04);
        padding: 16px;
        border-radius: 12px;
        border: 1px solid rgba(16,185,129,0.15);
        align-items: end;
    }
    
    /* Tablet & Mobile Breakpoints */
    @media (max-width: 991px) {
        .edit-card {
            padding: 20px;
        }
        .upload-grid {
            grid-template-columns: 1fr;
        }
        .menu-main-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .menu-main-grid > div:nth-of-type(1) { grid-column: span 2; }
        .menu-main-grid > .btn-delete-menu { 
            grid-column: span 2; 
            width: 100%; 
            margin-top: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 40px;
        }
        .variant-row {
            grid-template-columns: 1fr 130px auto;
        }
        .barang-item-grid {
            grid-template-columns: 1fr 1fr;
        }
        .barang-item-grid > div:nth-of-type(1) { grid-column: span 2; }
        .barang-item-grid > button { grid-column: span 2; width: 100%; }
    }
    
    @media (max-width: 640px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
    }
    
    /* Khusus Smartphone (HP) */
    @media (max-width: 576px) {
        .edit-card {
            padding: 14px 10px;
        }
        .menu-card-block {
            padding: 14px 12px;
            border-radius: 14px;
            margin-bottom: 16px;
        }
        .edit-card {
            padding: 18px 14px !important;
        }
        .menu-card-block {
            padding: 14px 12px;
            border-radius: 14px;
            margin-bottom: 16px;
        }
        .menu-main-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .menu-main-grid > div, .menu-main-grid > button {
            grid-column: span 1 !important;
        }
        .variant-row {
            grid-template-columns: 1fr 105px auto;
            gap: 6px;
            padding: 8px;
        }
        .variants-header-wrap {
            flex-direction: column;
            align-items: stretch !important;
            gap: 10px;
        }
        .variants-header-wrap button {
            width: 100%;
            justify-content: center;
        }
        .barang-item-grid {
            grid-template-columns: 1fr;
            padding: 14px 12px;
        }
        .barang-item-grid > div, .barang-item-grid > button {
            grid-column: span 1 !important;
        }
    }
    
    .mobile-bottom-space {
        padding-bottom: 110px !important;
    }
</style>

<div class="mobile-bottom-space">
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.tenant-masuk.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#C25E28'" onmouseout="this.style.color='var(--text-muted)'">Tenant Masuk</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Edit Data</span>
        </div>
        <h1>Edit Tenant Masuk</h1>
    </div>
</div>

<div class="card-3d edit-card">
    <form id="form-edit-tenant" method="POST" action="{{ route('admin.tenant-masuk.update', $tenantMasuk) }}" enctype="multipart/form-data" novalidate>
        @csrf @method('PUT')
        
        <h2 style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--dark-border)">1. Informasi Tenant</h2>
        
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:20px;margin-bottom:32px">
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Pemilik</label>
                <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $tenantMasuk->nama_pemilik) }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">No WhatsApp</label>
                <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $tenantMasuk->no_whatsapp) }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Tenant</label>
                <input type="text" name="nama_tenant" value="{{ old('nama_tenant', $tenantMasuk->nama_tenant) }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Kode Tenant</label>
                <select name="kode_tenant" required class="input-3d">
                    <option value="">Pilih Kode Tenant</option>
                    @foreach ($allKodeTenants as $item)
                        <option value="{{ $item['kode'] }}" {{ old('kode_tenant', $tenantMasuk->kode_tenant) == $item['kode'] ? 'selected' : '' }}>
                            {{ $item['kode'] }} ({{ $item['jenis'] }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal Sewa</label>
                <input type="date" name="tanggal_sewa" value="{{ old('tanggal_sewa', date('Y-m-d', strtotime($tenantMasuk->tanggal_sewa))) }}" required class="input-3d">
            </div>
            
            <div class="upload-grid" style="grid-column:1/-1;gap:20px;margin-top:12px">
                <div style="background:rgba(10,11,20,0.4);border:1px solid var(--dark-border);border-radius:16px;padding:20px">
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:12px">KTP (Opsional)</label>
                    @if($tenantMasuk->ktp_path)
                        <div style="margin-bottom:12px">
                            <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:4px">KTP Saat Ini:</p>
                            @if(preg_match('/\.(jpg|jpeg|png)$/i', $tenantMasuk->ktp_path))
                                <img src="{{ asset('storage/' . $tenantMasuk->ktp_path) }}" style="height:80px;border-radius:8px;border:1px solid var(--dark-border);object-fit:cover">
                            @else
                                <a href="{{ asset('storage/' . $tenantMasuk->ktp_path) }}" target="_blank" style="font-size:0.8rem;color:#0D9488;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
                                    Lihat Dokumen PDF KTP
                                </a>
                            @endif
                        </div>
                    @endif
                    <input type="file" name="ktp" accept=".jpg,.jpeg,.png,.pdf" class="input-3d" style="padding:8px">
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-top:6px;font-style:italic">*Biarkan kosong jika tidak diubah</p>
                </div>

                <div style="background:rgba(10,11,20,0.4);border:1px solid var(--dark-border);border-radius:16px;padding:20px">
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:12px">Foto Tenant (Opsional)</label>
                    @if($tenantMasuk->foto_tenant_path)
                        <div style="margin-bottom:12px;display:flex;align-items:center;gap:12px">
                            <img src="{{ asset('storage/' . $tenantMasuk->foto_tenant_path) }}" style="width:60px;height:60px;border-radius:50%;border:2px solid var(--accent);object-fit:cover">
                            <span style="font-size:0.75rem;color:var(--text-muted)"><- Foto saat ini</span>
                        </div>
                    @endif
                    <input type="file" name="foto_tenant" accept=".jpg,.jpeg,.png" class="input-3d" style="padding:8px">
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-top:6px;font-style:italic">*Biarkan kosong jika tidak diubah</p>
                </div>
            </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--dark-border)">
            <h2 style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin:0">2. Data Menu</h2>
            <button type="button" id="add-menu" class="btn-primary" style="padding:8px 16px;font-size:0.8rem">+ Tambah Menu</button>
        </div>
        <div id="menu-fields" style="margin-bottom:32px;display:flex;flex-direction:column;gap:16px">
            @forelse ($tenantMasuk->menus as $mIndex => $menu)
                <div class="menu-card-block" id="menu-card-{{ $mIndex }}">
                    <input type="hidden" name="menu_id[{{ $mIndex }}]" value="{{ $menu->id }}">
                    
                    {{-- ACCORDION HEADER --}}
                    <div class="menu-accordion-head-admin" onclick="toggleAdminMenuAccordion(this)">
                        <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0">
                            <span class="badge" style="background:linear-gradient(135deg,#C25E28,#0D9488);color:#fff;font-size:0.75rem;padding:4px 8px;border-radius:6px;font-family:monospace;font-weight:700">#{{ $mIndex + 1 }}</span>
                            <div style="min-width:0;flex:1">
                                <strong class="admin-menu-name-preview" style="color:var(--text-main);font-size:0.9rem;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $menu->nama_menu ?: 'Menu #' . ($mIndex + 1) }}</strong>
                                <span class="admin-menu-price-preview" style="color:#facc15;font-size:0.75rem;font-weight:700">Rp {{ number_format($menu->harga_menu ?? 0, 0, ',', '.') }}</span>
                                @if($menu->variants->count() > 0)
                                    <span style="font-size:0.7rem;color:var(--text-muted);margin-left:8px">({{ $menu->variants->count() }} varian)</span>
                                @endif
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px" onclick="event.stopPropagation()">
                            <button type="button" onclick="this.closest('.menu-card-block').remove()" class="icon-btn icon-btn-red" style="width:30px;height:30px;padding:0;display:flex;align-items:center;justify-content:center" title="Hapus Menu">
                                <i class="bi bi-trash3-fill" style="font-size:0.8rem"></i>
                            </button>
                            <div class="menu-accordion-arrow-admin" onclick="toggleAdminMenuAccordion(this.closest('.menu-accordion-head-admin'))">
                                <i class="bi bi-chevron-down"></i>
                            </div>
                        </div>
                    </div>

                    {{-- ACCORDION BODY --}}
                    <div class="menu-accordion-body-admin">
                        <div class="menu-main-grid">
                            <div>
                                <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Nama Menu Utama</label>
                                <input type="text" name="nama_menu[{{ $mIndex }}]" value="{{ $menu->nama_menu }}" class="input-3d admin-input-nama" oninput="updateAdminMenuSummary({{ $mIndex }})" style="padding:8px" required>
                            </div>
                            <div>
                                <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Harga Dasar</label>
                                <div style="position:relative">
                                    <span style="position:absolute;left:10px;top:9px;font-size:0.8rem;color:var(--text-muted)">Rp</span>
                                    <input type="number" name="harga_menu[{{ $mIndex }}]" value="{{ $menu->harga_menu ?? 0 }}" class="input-3d admin-input-harga" oninput="updateAdminMenuSummary({{ $mIndex }})" style="padding:8px 8px 8px 32px">
                                </div>
                            </div>
                            <div>
                                <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Jenis</label>
                                <select name="jenis_menu[{{ $mIndex }}]" class="input-3d" style="padding:8px;font-size:0.8rem">
                                    <option value="">Pilih Jenis</option>
                                    @foreach ($jenisMenus as $jenis)
                                        <option value="{{ $jenis->jenis_menu }}" {{ $menu->jenis_menu == $jenis->jenis_menu ? 'selected' : '' }}>{{ $jenis->jenis_menu }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Kategori</label>
                                <input type="text" name="kategori_menu[{{ $mIndex }}]" value="{{ $menu->kategori_menu }}" class="input-3d" style="padding:8px">
                            </div>
                            <div>
                                <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Foto (Ops.)</label>
                                <input type="file" name="foto_menu[{{ $mIndex }}]" class="input-3d" style="padding:5px">
                                @if($menu->foto_menu_path) <a href="{{ asset('storage/' . $menu->foto_menu_path) }}" target="_blank" style="display:block;margin-top:4px;font-size:10px;color:var(--accent-light)">Lihat Foto Lama</a> @endif
                            </div>
                            <button type="button" onclick="this.closest('.menu-card-block').remove()" class="icon-btn icon-btn-red btn-delete-menu" style="padding:8px;height:38px" title="Hapus Menu">
                                <i class="bi bi-trash3-fill"></i> <span class="d-md-none" style="font-size:0.8rem;font-weight:600">Hapus Menu Ini</span>
                            </button>
                        </div>

                        @php
                            $rasaVariants = $menu->variants->where('tipe', '===', 'varian');
                            // Fallback jika ada data legacy
                            $legacyVariants = $menu->variants->whereNotIn('tipe', ['ukuran', 'addon', 'varian']);
                            $allRasaVariants = $rasaVariants->merge($legacyVariants)->values();
                            $toppingVariants = $menu->variants->where('tipe', '===', 'addon')->values();
                        @endphp

                        <!-- Sub-section 1: Pilihan Varian Rasa & Ukuran Tiap Rasa (Model B) -->
                        <div class="variants-container" style="margin-bottom: 12px; background: rgba(168,85,247,0.03); border-color: rgba(168,85,247,0.25);">
                            <div class="variants-header-wrap" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                                <div style="font-size:0.8rem;font-weight:700;color:#c084fc">
                                    <i class="bi bi-diagram-3-fill me-1"></i> Pilihan Varian Rasa / Jenis (Opsional)
                                    <span style="font-size:0.7rem;font-weight:normal;color:var(--text-muted);margin-left:6px;display:block">(Contoh: Cokelat, Strawberry. Di tiap rasa bisa ditambah ukuran & harganya masing-masing)</span>
                                </div>
                                <button type="button" onclick="addVariantRow({{ $mIndex }})" class="btn-secondary d-flex align-items-center gap-1.5" style="padding:6px 12px;font-size:0.75rem;background:rgba(168,85,247,0.18);border-color:rgba(168,85,247,0.35);color:#d8b4fe;white-space:nowrap">
                                    <i class="bi bi-plus-circle-fill"></i> + Varian Rasa
                                </button>
                            </div>
                            <div id="variant-list-{{ $mIndex }}" style="display:flex;flex-direction:column;gap:10px">
                                @foreach ($allRasaVariants as $vIdx => $variant)
                                    @php
                                        $subUkurans = $menu->variants->where('tipe', '===', 'ukuran')->where('parent_id', $variant->id);
                                    @endphp
                                    <div id="admin-vbox-{{ $mIndex }}-{{ $vIdx }}" style="background:rgba(168,85,247,0.06);border:1px solid rgba(168,85,247,0.25);border-radius:10px;padding:12px">
                                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                                            <span class="badge" style="background:rgba(168,85,247,0.2);color:#c084fc;font-size:0.72rem;font-weight:700">
                                                Varian Rasa #{{ $vIdx + 1 }}
                                            </span>
                                            <button type="button" onclick="this.closest('#admin-vbox-{{ $mIndex }}-{{ $vIdx }}').remove()" class="icon-btn icon-btn-red" style="padding:2px 8px;height:24px;font-size:0.75rem" title="Hapus Rasa">&times; Hapus Rasa</button>
                                        </div>
                                        <div style="display:grid;grid-template-columns:1fr 140px;gap:8px;margin-bottom:8px">
                                            <div>
                                                <label style="display:block;font-size:0.72rem;color:#d8b4fe;margin-bottom:3px">Nama Varian Rasa *</label>
                                                <input type="text" name="varian_nama[{{ $mIndex }}][{{ $vIdx }}]" value="{{ $variant->nama_varian }}" class="input-3d" style="padding:6px 10px;font-size:0.8rem" placeholder="Misal: Cokelat, Strawberry, Level 1" required>
                                            </div>
                                            <div>
                                                <label style="display:block;font-size:0.72rem;color:#d8b4fe;margin-bottom:3px">Harga Satuan (Rp)</label>
                                                <input type="number" name="varian_harga[{{ $mIndex }}][{{ $vIdx }}]" value="{{ $variant->harga }}" class="input-3d" style="padding:6px 10px;font-size:0.8rem;color:#c084fc;font-weight:bold" placeholder="0">
                                            </div>
                                        </div>
                                        <div style="background:rgba(0,216,255,0.03);border:1px dashed rgba(0,216,255,0.25);border-radius:8px;padding:8px">
                                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                                                <span style="font-size:0.72rem;font-weight:700;color:#0D9488"><i class="bi bi-aspect-ratio me-1"></i> Ukuran Khusus Rasa Ini (Opsional):</span>
                                                <button type="button" onclick="addAdminUkuranRow({{ $mIndex }}, {{ $vIdx }})" class="btn-secondary" style="padding:2px 8px;font-size:0.7rem;background:rgba(0,216,255,0.15);border-color:rgba(0,216,255,0.3);color:#0D9488">+ Ukuran</button>
                                            </div>
                                            <div id="admin-sub-ukuran-{{ $mIndex }}-{{ $vIdx }}" style="display:flex;flex-direction:column;gap:5px">
                                                @foreach ($subUkurans as $u)
                                                    <div class="variant-row" style="grid-template-columns: 1fr 110px auto;">
                                                        <div>
                                                            <input type="text" name="ukuran_nama[{{ $mIndex }}][{{ $vIdx }}][]" value="{{ $u->nama_varian }}" class="input-3d" style="padding:5px 8px;font-size:0.78rem" placeholder="Ukuran (Regular/Large)" required>
                                                        </div>
                                                        <div style="position:relative">
                                                            <span style="position:absolute;left:6px;top:5px;font-size:0.72rem;color:#0D9488;font-weight:bold">Rp</span>
                                                            <input type="number" name="ukuran_harga[{{ $mIndex }}][{{ $vIdx }}][]" value="{{ $u->harga }}" class="input-3d" style="padding:5px 5px 5px 26px;font-size:0.78rem;color:#0D9488;font-weight:bold" placeholder="Harga" required>
                                                        </div>
                                                        <button type="button" onclick="this.closest('.variant-row').remove()" class="icon-btn icon-btn-red" style="padding:2px 6px;height:28px;line-height:1">&times;</button>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Sub-section 2: Pilihan Topping / Tambahan Ekstra (Opsional) -->
                        <div class="variants-container" style="background: rgba(16,185,129,0.02); border-color: rgba(16,185,129,0.15);">
                            <div class="variants-header-wrap" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                                <div style="font-size:0.8rem;font-weight:700;color:#059669">
                                    <i class="bi bi-plus-square-dotted me-1"></i> Pilihan Topping / Tambahan Ekstra (Opsional)
                                    <span style="font-size:0.7rem;font-weight:normal;color:var(--text-muted);margin-left:6px;display:block">(Contoh: Boba +Rp 2.000, Keju +Rp 3.000, Sambal +Rp 1.000)</span>
                                </div>
                                <button type="button" onclick="addToppingRow({{ $mIndex }})" class="btn-secondary d-flex align-items-center gap-1.5" style="padding:6px 12px;font-size:0.75rem;background:rgba(16,185,129,0.12);border-color:rgba(16,185,129,0.3);color:#059669;white-space:nowrap">
                                    <i class="bi bi-plus-circle-fill"></i> + Topping Ekstra
                                </button>
                            </div>
                            <div id="topping-list-{{ $mIndex }}" style="display:flex;flex-direction:column;gap:6px">
                                @foreach ($toppingVariants as $variant)
                                    <div class="variant-row">
                                        <div>
                                            <input type="text" name="topping_nama[{{ $mIndex }}][]" value="{{ $variant->nama_varian }}" class="input-3d" style="padding:6px 10px;font-size:0.8rem" placeholder="Nama Topping" required>
                                        </div>
                                        <div style="position:relative">
                                            <span style="position:absolute;left:8px;top:6px;font-size:0.75rem;color:#059669;font-weight:bold">+Rp</span>
                                            <input type="number" name="topping_harga[{{ $mIndex }}][]" value="{{ $variant->harga }}" class="input-3d" style="padding:6px 6px 6px 34px;font-size:0.8rem;color:#059669;font-weight:bold" placeholder="Tambahan (+Rp)" required>
                                        </div>
                                        <button type="button" onclick="this.closest('.variant-row').remove()" class="icon-btn icon-btn-red" style="padding:4px 8px;height:30px;line-height:1" title="Hapus Topping">&times;</button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @empty
            @endforelse
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--dark-border)">
            <h2 style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin:0">3. Data Barang / Inventaris</h2>
            <button type="button" id="add-barang" class="btn-primary" style="background:rgba(16,185,129,0.1);color:#059669;border:1px solid rgba(16,185,129,0.3);padding:8px 16px;font-size:0.8rem">+ Tambah Barang</button>
        </div>
        <div id="barang-fields" style="margin-bottom:32px;display:flex;flex-direction:column;gap:12px">
             @forelse ($tenantMasuk->barangs as $barang)
                <div class="barang-item barang-item-grid">
                    <input type="hidden" name="barang_id[]" value="{{ $barang->id }}">
                    <div>
                        <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Nama Barang</label>
                        <input type="text" name="nama_barang[]" value="{{ $barang->nama_barang }}" class="input-3d" style="padding:8px">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Jumlah</label>
                        <input type="number" name="jumlah_barang[]" value="{{ $barang->jumlah_barang }}" class="input-3d" style="padding:8px">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Listrik (Watt)</label>
                        <input type="number" name="listrik[]" value="{{ $barang->listrik }}" class="input-3d" style="padding:8px">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Foto (Ops.)</label>
                        <input type="file" name="foto_barang[]" accept="image/*" class="input-3d" style="padding:5px">
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="icon-btn icon-btn-red" style="padding:8px;height:38px">&times;</button>
                </div>
            @empty
            @endforelse
        </div>

        <div class="glow-divider" style="margin:40px 0 24px"></div>

        <div style="display:flex;justify-content:flex-end;gap:12px;position:relative;z-index:30;flex-wrap:wrap">
            <a href="{{ route('admin.tenant-masuk.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
            <button type="submit" id="btn-submit-tenant" class="btn-primary" style="padding:12px 32px;cursor:pointer">Simpan Perubahan</button>
        </div>
    </form>
</div>
</div>

<script>
    const jenisMenus = {!! json_encode($jenisMenus) !!};
    let jenisOptions = '<option value="">Pilih Jenis</option>';
    jenisMenus.forEach(j => { jenisOptions += `<option value="${j.jenis_menu}">${j.jenis_menu}</option>`; });

    let menuCount = {{ $tenantMasuk->menus->count() + 10 }};
    let variantCounter = 1000;

    document.getElementById('add-menu').addEventListener('click', () => {
        const mIdx = menuCount++;
        const div = document.createElement('div');
        div.className = 'menu-card-block open';
        div.id = `menu-card-${mIdx}`;
        div.innerHTML = `
            {{-- ACCORDION HEADER --}}
            <div class="menu-accordion-head-admin active" onclick="toggleAdminMenuAccordion(this)">
                <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0">
                    <span class="badge" style="background:linear-gradient(135deg,#C25E28,#0D9488);color:#fff;font-size:0.75rem;padding:4px 8px;border-radius:6px;font-family:monospace;font-weight:700">#${mIdx + 1}</span>
                    <div style="min-width:0;flex:1">
                        <strong class="admin-menu-name-preview" style="color:#fff;font-size:0.9rem;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">Menu Baru</strong>
                        <span class="admin-menu-price-preview" style="color:#facc15;font-size:0.75rem;font-weight:700">Rp 0</span>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px" onclick="event.stopPropagation()">
                    <button type="button" onclick="this.closest('.menu-card-block').remove()" class="icon-btn icon-btn-red" style="width:30px;height:30px;padding:0;display:flex;align-items:center;justify-content:center" title="Hapus Menu">
                        <i class="bi bi-trash3-fill" style="font-size:0.8rem"></i>
                    </button>
                    <div class="menu-accordion-arrow-admin" onclick="toggleAdminMenuAccordion(this.closest('.menu-accordion-head-admin'))">
                        <i class="bi bi-chevron-down"></i>
                    </div>
                </div>
            </div>

            {{-- ACCORDION BODY --}}
            <div class="menu-accordion-body-admin">
                <div class="menu-main-grid">
                    <div>
                        <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Nama Menu Utama</label>
                        <input type="text" name="nama_menu[${mIdx}]" class="input-3d admin-input-nama" 
                               oninput="updateAdminMenuSummary(${mIdx})"
                               style="padding:8px" placeholder="Misal: Mie Yamin, Roti Bakar" required>
                    </div>
                    <div>
                        <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Harga Dasar</label>
                        <div style="position:relative">
                            <span style="position:absolute;left:10px;top:9px;font-size:0.8rem;color:var(--text-muted)">Rp</span>
                            <input type="number" name="harga_menu[${mIdx}]" value="0" class="input-3d admin-input-harga" 
                                   oninput="updateAdminMenuSummary(${mIdx})"
                                   style="padding:8px 8px 8px 32px" placeholder="0 jika pakai varian">
                        </div>
                    </div>
                    <div>
                        <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Jenis</label>
                        <select name="jenis_menu[${mIdx}]" class="input-3d" style="padding:8px;font-size:0.8rem">${jenisOptions}</select>
                    </div>
                    <div>
                        <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Kategori</label>
                        <input type="text" name="kategori_menu[${mIdx}]" class="input-3d" style="padding:8px" placeholder="Makanan / Minuman">
                    </div>
                    <div>
                        <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Foto (Ops.)</label>
                        <input type="file" name="foto_menu[${mIdx}]" accept="image/*" class="input-3d" style="padding:5px">
                    </div>
                    <button type="button" onclick="this.closest('.menu-card-block').remove()" class="icon-btn icon-btn-red btn-delete-menu" style="padding:8px;height:38px" title="Hapus Menu">
                        <i class="bi bi-trash3-fill"></i> <span class="d-md-none" style="font-size:0.8rem;font-weight:600">Hapus Menu Ini</span>
                    </button>
                </div>

                <!-- Sub-section 1: Pilihan Varian Rasa & Ukuran Tiap Rasa (Model B) -->
                <div class="variants-container" style="margin-bottom: 12px; background: rgba(168,85,247,0.03); border-color: rgba(168,85,247,0.25);">
                    <div class="variants-header-wrap" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                        <div style="font-size:0.8rem;font-weight:700;color:#c084fc">
                            <i class="bi bi-diagram-3-fill me-1"></i> Pilihan Varian Rasa / Jenis (Opsional)
                            <span style="font-size:0.7rem;font-weight:normal;color:var(--text-muted);margin-left:6px;display:block">(Contoh: Cokelat, Strawberry. Di tiap rasa bisa ditambah ukuran & harganya masing-masing)</span>
                        </div>
                        <button type="button" onclick="addVariantRow(${mIdx})" class="btn-secondary d-flex align-items-center gap-1.5" style="padding:6px 12px;font-size:0.75rem;background:rgba(168,85,247,0.18);border-color:rgba(168,85,247,0.35);color:#d8b4fe;white-space:nowrap">
                            <i class="bi bi-plus-circle-fill"></i> + Varian Rasa
                        </button>
                    </div>
                    <div id="variant-list-${mIdx}" style="display:flex;flex-direction:column;gap:10px">
                        <!-- Variant rasa & sub-ukuran items appended here -->
                    </div>
                </div>

                <!-- Sub-section 2: Pilihan Topping / Tambahan Ekstra (Opsional) -->
                <div class="variants-container" style="background: rgba(16,185,129,0.02); border-color: rgba(16,185,129,0.15);">
                    <div class="variants-header-wrap" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                        <div style="font-size:0.8rem;font-weight:700;color:#059669">
                            <i class="bi bi-plus-square-dotted me-1"></i> Pilihan Topping / Tambahan Ekstra (Opsional)
                            <span style="font-size:0.7rem;font-weight:normal;color:var(--text-muted);margin-left:6px;display:block">(Contoh: Boba +Rp 2.000, Keju +Rp 3.000, Sambal +Rp 1.000)</span>
                        </div>
                        <button type="button" onclick="addToppingRow(${mIdx})" class="btn-secondary d-flex align-items-center gap-1.5" style="padding:6px 12px;font-size:0.75rem;background:rgba(16,185,129,0.12);border-color:rgba(16,185,129,0.3);color:#059669;white-space:nowrap">
                            <i class="bi bi-plus-circle-fill"></i> + Topping Ekstra
                        </button>
                    </div>
                    <div id="topping-list-${mIdx}" style="display:flex;flex-direction:column;gap:6px">
                        <!-- Topping items appended here -->
                    </div>
                </div>
            </div>
        `;
        document.getElementById('menu-fields').appendChild(div);
    });

    window.toggleAdminMenuAccordion = function(headerElem) {
        const item = headerElem.closest('.menu-card-block');
        const isOpen = item.classList.contains('open');

        if (isOpen) {
            item.classList.remove('open');
            headerElem.classList.remove('active');
        } else {
            item.classList.add('open');
            headerElem.classList.add('active');
        }
    };

    window.updateAdminMenuSummary = function(mIdx) {
        const card = document.getElementById(`menu-card-${mIdx}`);
        if (!card) return;

        const namaInput = card.querySelector('.admin-input-nama');
        const hargaInput = card.querySelector('.admin-input-harga');
        const namePreview = card.querySelector('.admin-menu-name-preview');
        const pricePreview = card.querySelector('.admin-menu-price-preview');

        if (namaInput && namePreview) {
            namePreview.textContent = namaInput.value.trim() ? namaInput.value.trim() : `Menu #${mIdx + 1}`;
        }
        if (hargaInput && pricePreview) {
            const val = Number(hargaInput.value);
            pricePreview.textContent = val ? `Rp ${val.toLocaleString('id-ID')}` : 'Rp 0';
        }
    };

    // Varian Rasa memiliki wadah sub-ukuran
    window.addVariantRow = function(mIdx, defaultNama = '', defaultHarga = '') {
        const container = document.getElementById(`variant-list-${mIdx}`);
        if (!container) return;

        const vIdx = variantCounter++;
        const displayNum = container.children.length + 1;
        const box = document.createElement('div');
        box.id = `admin-vbox-${mIdx}-${vIdx}`;
        box.style.cssText = "background:rgba(168,85,247,0.06);border:1px solid rgba(168,85,247,0.25);border-radius:10px;padding:12px";

        box.innerHTML = `
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                <span class="badge" style="background:rgba(168,85,247,0.2);color:#c084fc;font-size:0.72rem;font-weight:700">
                    Varian Rasa #${displayNum}
                </span>
                <button type="button" onclick="this.closest('#admin-vbox-${mIdx}-${vIdx}').remove()" class="icon-btn icon-btn-red" style="padding:2px 8px;height:24px;font-size:0.75rem" title="Hapus Rasa">&times; Hapus Rasa</button>
            </div>
            <div style="display:grid;grid-template-columns:1fr 140px;gap:8px;margin-bottom:8px">
                <div>
                    <label style="display:block;font-size:0.72rem;color:#d8b4fe;margin-bottom:3px">Nama Varian Rasa *</label>
                    <input type="text" name="varian_nama[${mIdx}][${vIdx}]" value="${defaultNama}" class="input-3d" style="padding:6px 10px;font-size:0.8rem" placeholder="Misal: Cokelat, Strawberry, Level 1" required>
                </div>
                <div>
                    <label style="display:block;font-size:0.72rem;color:#d8b4fe;margin-bottom:3px">Harga Satuan (Rp)</label>
                    <input type="number" name="varian_harga[${mIdx}][${vIdx}]" value="${defaultHarga !== '' ? defaultHarga : 0}" class="input-3d" style="padding:6px 10px;font-size:0.8rem;color:#c084fc;font-weight:bold" placeholder="0">
                </div>
            </div>
            <div style="background:rgba(0,216,255,0.03);border:1px dashed rgba(0,216,255,0.25);border-radius:8px;padding:8px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                    <span style="font-size:0.72rem;font-weight:700;color:#0D9488"><i class="bi bi-aspect-ratio me-1"></i> Ukuran Khusus Rasa Ini (Opsional):</span>
                    <button type="button" onclick="addAdminUkuranRow(${mIdx}, ${vIdx})" class="btn-secondary" style="padding:2px 8px;font-size:0.7rem;background:rgba(0,216,255,0.15);border-color:rgba(0,216,255,0.3);color:#0D9488">+ Ukuran</button>
                </div>
                <div id="admin-sub-ukuran-${mIdx}-${vIdx}" style="display:flex;flex-direction:column;gap:5px">
                    <!-- Sub ukuran -->
                </div>
            </div>
        `;
        container.appendChild(box);
    };

    window.addAdminUkuranRow = function(mIdx, vIdx, defaultNama = '', defaultHarga = '') {
        const container = document.getElementById(`admin-sub-ukuran-${mIdx}-${vIdx}`);
        if (!container) return;
        const row = document.createElement('div');
        row.className = 'variant-row';
        row.style.gridTemplateColumns = '1fr 110px auto';
        row.innerHTML = `
            <div>
                <input type="text" name="ukuran_nama[${mIdx}][${vIdx}][]" value="${defaultNama}" class="input-3d" style="padding:5px 8px;font-size:0.78rem" placeholder="Ukuran (Regular/Large)" required>
            </div>
            <div style="position:relative">
                <span style="position:absolute;left:6px;top:5px;font-size:0.72rem;color:#0D9488;font-weight:bold">Rp</span>
                <input type="number" name="ukuran_harga[${mIdx}][${vIdx}][]" value="${defaultHarga !== '' ? defaultHarga : 0}" class="input-3d" style="padding:5px 5px 5px 26px;font-size:0.78rem;color:#0D9488;font-weight:bold" placeholder="Harga">
            </div>
            <button type="button" onclick="this.closest('.variant-row').remove()" class="icon-btn icon-btn-red" style="padding:2px 6px;height:28px;line-height:1">&times;</button>
        `;
        container.appendChild(row);
    };

    window.addToppingRow = function(mIdx, defaultNama = '', defaultHarga = '') {
        const container = document.getElementById(`topping-list-${mIdx}`);
        if (!container) return;
        const row = document.createElement('div');
        row.className = 'variant-row';
        row.innerHTML = `
            <div>
                <input type="text" name="topping_nama[${mIdx}][]" value="${defaultNama}" class="input-3d" style="padding:6px 10px;font-size:0.8rem" placeholder="Nama Topping (misal: Boba, Keju, Telur)" required>
            </div>
            <div style="position:relative">
                <span style="position:absolute;left:8px;top:6px;font-size:0.75rem;color:#059669;font-weight:bold">+Rp</span>
                <input type="number" name="topping_harga[${mIdx}][]" value="${defaultHarga !== '' ? defaultHarga : 0}" class="input-3d" style="padding:6px 6px 6px 34px;font-size:0.8rem;color:#059669;font-weight:bold" placeholder="Tambahan (+Rp)">
            </div>
            <button type="button" onclick="this.closest('.variant-row').remove()" class="icon-btn icon-btn-red" style="padding:4px 8px;height:30px;line-height:1" title="Hapus Topping">&times;</button>
        `;
        container.appendChild(row);
    };

    document.getElementById('add-barang').addEventListener('click', () => {
        const div = document.createElement('div');
        div.className = "barang-item barang-item-grid";
        div.innerHTML = `
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Nama Barang</label><input type="text" name="nama_barang[]" class="input-3d" style="padding:8px"></div>
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Jumlah</label><input type="number" name="jumlah_barang[]" class="input-3d" style="padding:8px" value="1"></div>
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Listrik (Watt)</label><input type="number" name="listrik[]" class="input-3d" style="padding:8px"></div>
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Foto (Ops.)</label><input type="file" name="foto_barang[]" accept="image/*" class="input-3d" style="padding:5px"></div>
            <button type="button" onclick="this.parentElement.remove()" class="icon-btn icon-btn-red" style="padding:8px;height:38px">&times;</button>
        `;
        document.getElementById('barang-fields').appendChild(div);
    });

    // Validasi & pembersihan otomatis sebelum submit agar accordion tertutup / input file kosong tidak memblokir tombol Simpan
    document.getElementById('form-edit-tenant').addEventListener('submit', function(e) {
        const form = this;

        // 1. Bersihkan baris ukuran/topping/varian kosong yang tidak sengaja ditambahkan
        form.querySelectorAll('input[name^="ukuran_nama"]').forEach(input => {
            if (!input.value.trim()) {
                const row = input.closest('.variant-row');
                if (row) row.remove();
            }
        });
        form.querySelectorAll('input[name^="topping_nama"]').forEach(input => {
            if (!input.value.trim()) {
                const row = input.closest('.variant-row');
                if (row) row.remove();
            }
        });
        form.querySelectorAll('input[name^="varian_nama"]').forEach(input => {
            if (!input.value.trim()) {
                const vbox = input.closest('[id^="admin-vbox-"]');
                if (vbox) vbox.remove();
            }
        });

        // 2. Pastikan semua harga yang kosong bernilai 0
        form.querySelectorAll('input[type="number"]').forEach(numInput => {
            if (numInput.value === '' && (
                numInput.name.startsWith('harga_menu') ||
                numInput.name.startsWith('varian_harga') ||
                numInput.name.startsWith('ukuran_harga') ||
                numInput.name.startsWith('topping_harga')
            )) {
                numInput.value = '0';
            }
        });

        // 3. Periksa field utama & nama_menu (buka accordion otomatis jika ada yang kosong)
        const requiredFields = form.querySelectorAll('[required]');
        for (const field of requiredFields) {
            if (!field.value.trim()) {
                e.preventDefault();
                const menuCard = field.closest('.menu-card-block');
                if (menuCard && !menuCard.classList.contains('open')) {
                    menuCard.classList.add('open');
                    const head = menuCard.querySelector('.menu-accordion-head-admin');
                    if (head) head.classList.add('active');
                }
                field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => {
                    field.focus();
                    if (typeof field.reportValidity === 'function') {
                        field.reportValidity();
                    }
                }, 150);
                return false;
            }
        }

        // 4. Nonaktifkan input file yang kosong agar tidak terkena limit max_file_uploads (20) di PHP saat menu banyak
        form.querySelectorAll('input[type="file"]').forEach(fileInput => {
            if (!fileInput.files || fileInput.files.length === 0) {
                fileInput.disabled = true;
            }
        });

        const submitBtn = document.getElementById('btn-submit-tenant');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
        }
    });
</script>
@endsection
