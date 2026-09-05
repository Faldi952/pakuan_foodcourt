@extends('layouts.admin')

@section('title', 'Edit Tenant Masuk')

@section('content')

@if ($errors->any())
    <div class="alert alert-error">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>Terjadi kesalahan input, mohon periksa form.</span>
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
        background: rgba(108,71,255,0.04);
        padding: 16px;
        border-radius: 14px;
        border: 1px solid rgba(108,71,255,0.18);
        margin-bottom: 16px;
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
        border-top: 1px dashed rgba(108,71,255,0.25);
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
        background: rgba(0,255,148,0.04);
        padding: 16px;
        border-radius: 12px;
        border: 1px solid rgba(0,255,148,0.15);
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
    
    @media (max-width: 768px) {
        .mobile-bottom-space {
            padding-bottom: 80px !important;
        }
    }
</style>

<div class="mobile-bottom-space">
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.tenant-masuk.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='var(--text-muted)'">Tenant Masuk</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Edit Data</span>
        </div>
        <h1>Edit Tenant Masuk</h1>
    </div>
</div>

<div class="card-3d edit-card">
    <form method="POST" action="{{ route('admin.tenant-masuk.update', $tenantMasuk) }}" enctype="multipart/form-data">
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
                                <a href="{{ asset('storage/' . $tenantMasuk->ktp_path) }}" target="_blank" style="font-size:0.8rem;color:#00d8ff;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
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
                    <div class="menu-main-grid">
                        <div>
                            <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Nama Menu Utama</label>
                            <input type="text" name="nama_menu[{{ $mIndex }}]" value="{{ $menu->nama_menu }}" class="input-3d" style="padding:8px" required>
                        </div>
                        <div>
                            <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Harga Dasar</label>
                            <div style="position:relative">
                                <span style="position:absolute;left:10px;top:9px;font-size:0.8rem;color:var(--text-muted)">Rp</span>
                                <input type="number" name="harga_menu[{{ $mIndex }}]" value="{{ $menu->harga_menu ?? 0 }}" class="input-3d" style="padding:8px 8px 8px 32px">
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

                    <!-- Sub-section: Pilihan Varian Rasa / Porsi -->
                    <div class="variants-container">
                        <div class="variants-header-wrap" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                            <div style="font-size:0.8rem;font-weight:700;color:var(--accent-light)">
                                <i class="bi bi-diagram-3-fill me-1"></i> Varian Rasa / Pilihan Porsi (Opsional)
                                <span style="font-size:0.7rem;font-weight:normal;color:var(--text-muted);margin-left:6px;display:block">(Contoh: Mie Yamin Baso, Rasa Cokelat, Keju, dll.)</span>
                            </div>
                            <button type="button" onclick="addVariantRow({{ $mIndex }})" class="btn-secondary d-flex align-items-center gap-1.5" style="padding:6px 12px;font-size:0.75rem;background:rgba(108,71,255,0.15);border-color:rgba(108,71,255,0.3);white-space:nowrap">
                                <i class="bi bi-plus-circle-fill"></i> Tambah Pilihan / Rasa
                            </button>
                        </div>
                        <div id="variant-list-{{ $mIndex }}" style="display:flex;flex-direction:column;gap:6px">
                            @foreach ($menu->variants as $variant)
                                <div class="variant-row">
                                    <div>
                                        <input type="text" name="varian_nama[{{ $mIndex }}][]" value="{{ $variant->nama_varian }}" class="input-3d" style="padding:6px 10px;font-size:0.8rem" placeholder="Nama Varian" required>
                                    </div>
                                    <div style="position:relative">
                                        <span style="position:absolute;left:8px;top:6px;font-size:0.75rem;color:var(--text-muted)">Rp</span>
                                        <input type="number" name="varian_harga[{{ $mIndex }}][]" value="{{ $variant->harga }}" class="input-3d" style="padding:6px 6px 6px 30px;font-size:0.8rem" placeholder="Harga" required>
                                    </div>
                                    <button type="button" onclick="this.closest('.variant-row').remove()" class="icon-btn icon-btn-red" style="padding:4px 8px;height:30px;line-height:1" title="Hapus Varian">&times;</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
            @endforelse
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--dark-border)">
            <h2 style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin:0">3. Data Barang / Inventaris</h2>
            <button type="button" id="add-barang" class="btn-primary" style="background:rgba(0,255,148,0.1);color:#00ff94;border:1px solid rgba(0,255,148,0.3);padding:8px 16px;font-size:0.8rem">+ Tambah Barang</button>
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

        <div style="display:flex;justify-content:flex-end;gap:12px">
            <a href="{{ route('admin.tenant-masuk.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
            <button type="submit" class="btn-primary" style="padding:12px 32px">Simpan Perubahan</button>
        </div>
    </form>
</div>
</div>

<script>
    const jenisMenus = {!! json_encode($jenisMenus) !!};
    let jenisOptions = '<option value="">Pilih Jenis</option>';
    jenisMenus.forEach(j => { jenisOptions += `<option value="${j.jenis_menu}">${j.jenis_menu}</option>`; });

    let menuCount = {{ $tenantMasuk->menus->count() + 10 }};

    document.getElementById('add-menu').addEventListener('click', () => {
        const mIdx = menuCount++;
        const div = document.createElement('div');
        div.className = 'menu-card-block';
        div.id = `menu-card-${mIdx}`;
        div.innerHTML = `
            <div class="menu-main-grid">
                <div>
                    <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Nama Menu Utama</label>
                    <input type="text" name="nama_menu[${mIdx}]" class="input-3d" style="padding:8px" placeholder="Misal: Mie Yamin, Roti Bakar" required>
                </div>
                <div>
                    <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Harga Dasar</label>
                    <div style="position:relative">
                        <span style="position:absolute;left:10px;top:9px;font-size:0.8rem;color:var(--text-muted)">Rp</span>
                        <input type="number" name="harga_menu[${mIdx}]" class="input-3d" style="padding:8px 8px 8px 32px" placeholder="0 jika pakai varian">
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

            <!-- Sub-section: Pilihan Varian Rasa / Porsi -->
            <div class="variants-container">
                <div class="variants-header-wrap" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                    <div style="font-size:0.8rem;font-weight:700;color:var(--accent-light)">
                        <i class="bi bi-diagram-3-fill me-1"></i> Varian Rasa / Pilihan Porsi (Opsional)
                        <span style="font-size:0.7rem;font-weight:normal;color:var(--text-muted);margin-left:6px;display:block">(Contoh: Mie Yamin Baso, Rasa Cokelat, Keju, dll.)</span>
                    </div>
                    <button type="button" onclick="addVariantRow(${mIdx})" class="btn-secondary d-flex align-items-center gap-1.5" style="padding:6px 12px;font-size:0.75rem;background:rgba(108,71,255,0.15);border-color:rgba(108,71,255,0.3);white-space:nowrap">
                        <i class="bi bi-plus-circle-fill"></i> Tambah Pilihan / Rasa
                    </button>
                </div>
                <div id="variant-list-${mIdx}" style="display:flex;flex-direction:column;gap:6px">
                    <!-- Variant items appended here -->
                </div>
            </div>
        `;
        document.getElementById('menu-fields').appendChild(div);
    });

    window.addVariantRow = function(mIdx, defaultNama = '', defaultHarga = '') {
        const container = document.getElementById(`variant-list-${mIdx}`);
        if (!container) return;
        const row = document.createElement('div');
        row.className = 'variant-row';
        row.innerHTML = `
            <div>
                <input type="text" name="varian_nama[${mIdx}][]" value="${defaultNama}" class="input-3d" style="padding:6px 10px;font-size:0.8rem" placeholder="Nama Varian (misal: Cokelat, Keju, Baso)" required>
            </div>
            <div style="position:relative">
                <span style="position:absolute;left:8px;top:6px;font-size:0.75rem;color:var(--text-muted)">Rp</span>
                <input type="number" name="varian_harga[${mIdx}][]" value="${defaultHarga}" class="input-3d" style="padding:6px 6px 6px 30px;font-size:0.8rem" placeholder="Harga" required>
            </div>
            <button type="button" onclick="this.closest('.variant-row').remove()" class="icon-btn icon-btn-red" style="padding:4px 8px;height:30px;line-height:1" title="Hapus Varian">&times;</button>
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
</script>
@endsection
