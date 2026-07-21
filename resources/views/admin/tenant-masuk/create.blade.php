@extends('layouts.admin')

@section('title', 'Tambah Tenant Masuk')

@section('content')

@if ($errors->any())
    <div class="alert alert-error">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>Terjadi kesalahan input, mohon periksa form.</span>
    </div>
@endif

<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.tenant-masuk.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='var(--text-muted)'">Tenant Masuk</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Tambah Baru</span>
        </div>
        <h1>Tambah Tenant Masuk</h1>
    </div>
</div>

<div class="card-3d" style="padding:32px">
    <form method="POST" action="{{ route('admin.tenant-masuk.store') }}" enctype="multipart/form-data">
        @csrf
        
        <h2 style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--dark-border)">1. Informasi Tenant</h2>
        
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:20px;margin-bottom:32px">
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Pemilik</label>
                <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik') }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">No WhatsApp</label>
                <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp') }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Tenant</label>
                <input type="text" name="nama_tenant" value="{{ old('nama_tenant') }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Kode Tenant</label>
                <select name="kode_tenant" required class="input-3d">
                    <option value="">Pilih Kode Tenant</option>
                    @foreach ($allKodeTenants as $item)
                        <option value="{{ $item['kode'] }}" {{ old('kode_tenant') == $item['kode'] ? 'selected' : '' }}>
                            {{ $item['kode'] }} ({{ $item['jenis'] }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal Sewa</label>
                <input type="date" name="tanggal_sewa" value="{{ old('tanggal_sewa') }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Upload KTP</label>
                <input type="file" name="ktp" accept="image/*,application/pdf" class="input-3d" style="padding:8px">
            </div>
            <div style="grid-column:1/-1">
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Upload Foto Tenant</label>
                <input type="file" name="foto_tenant" accept="image/*" class="input-3d" style="padding:8px">
                @error('foto_tenant') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--dark-border)">
            <h2 style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin:0">2. Data Menu</h2>
            <button type="button" id="add-menu" class="btn-primary" style="padding:8px 16px;font-size:0.8rem">+ Tambah Menu</button>
        </div>
        <div id="menu-fields" style="margin-bottom:32px">
            <!-- Dynamic Menu Items -->
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid var(--dark-border)">
            <h2 style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin:0">3. Data Barang / Inventaris</h2>
            <button type="button" id="add-barang" class="btn-primary" style="background:rgba(0,255,148,0.1);color:#00ff94;border:1px solid rgba(0,255,148,0.3);padding:8px 16px;font-size:0.8rem">+ Tambah Barang</button>
        </div>
        <div id="barang-fields" style="margin-bottom:32px">
            <!-- Dynamic Barang Items -->
        </div>

        <div class="glow-divider" style="margin:40px 0 24px"></div>

        <div style="display:flex;justify-content:flex-end;gap:12px">
            <a href="{{ route('admin.tenant-masuk.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
            <button type="submit" class="btn-primary" style="padding:12px 32px">Simpan Tenant</button>
        </div>
    </form>
</div>

<script>
    const jenisMenus = {!! json_encode($jenisMenus) !!};
    let jenisOptions = '<option value="">Pilih Jenis</option>';
    jenisMenus.forEach(j => { jenisOptions += `<option value="${j.jenis_menu}">${j.jenis_menu}</option>`; });

    document.getElementById('add-menu').addEventListener('click', () => {
        const div = document.createElement('div');
        div.style.cssText = "display:grid;grid-template-columns:10fr 6fr 8fr 8fr 8fr auto;gap:12px;background:rgba(108,71,255,0.04);padding:16px;border-radius:12px;border:1px solid rgba(108,71,255,0.15);margin-bottom:12px;align-items:end";
        div.innerHTML = `
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Nama Menu</label><input type="text" name="nama_menu[]" class="input-3d" style="padding:8px"></div>
            <div>
                <label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Harga</label>
                <div style="position:relative">
                    <span style="position:absolute;left:10px;top:9px;font-size:0.8rem;color:var(--text-muted)">Rp</span>
                    <input type="number" name="harga_menu[]" class="input-3d" style="padding:8px 8px 8px 32px">
                </div>
            </div>
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Jenis</label><select name="jenis_menu[]" class="input-3d" style="padding:8px;font-size:0.8rem">${jenisOptions}</select></div>
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Kategori</label><input type="text" name="kategori_menu[]" class="input-3d" style="padding:8px"></div>
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Foto (Ops.)</label><input type="file" name="foto_menu[]" accept="image/*" class="input-3d" style="padding:5px"></div>
            <button type="button" onclick="this.parentElement.remove()" class="icon-btn icon-btn-red" style="padding:8px;height:38px">&times;</button>
        `;
        document.getElementById('menu-fields').appendChild(div);
    });

    document.getElementById('add-barang').addEventListener('click', () => {
        const div = document.createElement('div');
        div.style.cssText = "display:grid;grid-template-columns:10fr 4fr 5fr 6fr auto;gap:12px;background:rgba(0,255,148,0.04);padding:16px;border-radius:12px;border:1px solid rgba(0,255,148,0.15);margin-bottom:12px;align-items:end";
        div.innerHTML = `
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Nama Barang</label><input type="text" name="nama_barang[]" class="input-3d" style="padding:8px"></div>
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Jumlah</label><input type="number" name="jumlah_barang[]" class="input-3d" style="padding:8px" value="1"></div>
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Listrik (Watt)</label><input type="number" name="listrik[]" class="input-3d" style="padding:8px"></div>
            <div><label style="display:block;font-size:0.75rem;color:var(--text-muted);margin-bottom:6px">Foto (Ops.)</label><input type="file" name="foto_barang[]" accept="image/*" class="input-3d" style="padding:5px"></div>
            <button type="button" onclick="this.parentElement.remove()" class="icon-btn icon-btn-red" style="padding:8px;height:38px">&times;</button>
        `;
        document.getElementById('barang-fields').appendChild(div);
    });

    // Add first item by default
    document.getElementById('add-menu').click();
    document.getElementById('add-barang').click();
</script>
@endsection
