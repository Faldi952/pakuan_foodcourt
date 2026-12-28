@extends('layouts.admin')

@section('title', 'Tambah Berita Acara')

@section('content')

@if ($errors->any())
    <div class="alert alert-error">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span>Mohon periksa kembali form Anda.</span>
    </div>
@endif

<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.berita-acara.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#C25E28'" onmouseout="this.style.color='var(--text-muted)'">Berita Acara</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Tambah Baru</span>
        </div>
        <h1>Buat Berita Acara</h1>
    </div>
</div>

<div class="card-3d" style="padding:32px">
    <form method="POST" action="{{ route('admin.berita-acara.store') }}" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom:32px;padding-bottom:24px;border-bottom:1px solid var(--dark-border)">
            <label style="display:block;font-size:1.1rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">1. Pilih Jenis Berita Acara</label>
            <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:16px">Pilih jenis kegiatan terlebih dahulu untuk menyesuaikan form.</p>
            
            <select name="jenis_berita_acara" id="jenis_berita_acara" required onchange="toggleFormConfig()" class="input-3d" style="max-width:400px;font-size:1rem;padding:12px">
                <option value="">-- Silakan Pilih Opsi --</option>
                @foreach ($jenisBeritaAcaras as $item)
                    <option value="{{ $item->jenis_berita_acara }}">{{ $item->jenis_berita_acara }}</option>
                @endforeach
            </select>
        </div>

        <div id="main_form_area" style="display:none;transition:all 0.3s ease">
            <h3 style="font-size:1.1rem;font-weight:700;color:var(--text-primary);margin-bottom:24px;display:flex;align-items:center;gap:12px">
                <span style="display:flex;align-items:center;justify-content:center;width:28px;height:28px;background:var(--accent);color:#fff;border-radius:50%;font-size:0.85rem">2</span>
                Lengkapi Data Tenant
            </h3>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:24px">
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Pilih Tenant</label>
                    <select name="nama_tenant" id="nama_tenant" required onchange="updateKodeTenant()" class="input-3d">
                        <option value="">-- Cari Nama Tenant --</option>
                        @foreach ($tenantsAktif as $item)
                            <option value="{{ $item->nama_tenant }}" data-kode="{{ $item->kode_tenant }}">
                                {{ $item->nama_tenant }} ({{ $item->kode_tenant }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Kode Lokasi Asal</label>
                    <input type="text" name="kode_tenant" id="kode_tenant" readonly class="input-3d" style="background:rgba(10,11,20,0.4);border-color:transparent;color:var(--text-muted);cursor:not-allowed" placeholder="Otomatis terisi">
                </div>
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required class="input-3d">
                </div>

                <div id="field_tujuan_pindah" style="display:none;grid-column:1/-1;background:rgba(0,216,255,0.06);border:1px solid rgba(0,216,255,0.2);padding:20px;border-radius:12px;margin-top:8px">
                    <h4 style="font-size:0.9rem;font-weight:700;color:#0D9488;margin-bottom:12px;display:flex;align-items:center;gap:8px">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        Form Perpindahan Lokasi
                    </h4>
                    <label style="display:block;font-size:0.85rem;font-weight:600;color:var(--text-primary);margin-bottom:8px">Pindah ke Slot Kosong</label>
                    <select name="tujuan_slot" id="tujuan_slot" class="input-3d" style="max-width:300px">
                        <option value="">-- Pilih Lokasi Tujuan --</option>
                        @foreach ($availableSlots as $slot)
                            <option value="{{ $slot }}">{{ $slot }}</option>
                        @endforeach
                    </select>
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-top:8px">*Daftar ini hanya menampilkan slot yang statusnya Kosong.</p>
                </div>

                <div id="field_lampiran_foto" style="display:none;grid-column:1/-1;background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.2);padding:20px;border-radius:12px;margin-top:8px">
                    <h4 style="font-size:0.9rem;font-weight:700;color:#059669;margin-bottom:12px;display:flex;align-items:center;gap:8px">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Lampiran Foto Menu
                    </h4>
                    <label style="display:block;font-size:0.85rem;font-weight:600;color:var(--text-primary);margin-bottom:8px">Upload Foto Menu Baru (Wajib)</label>
                    <input type="file" name="foto_lampiran" id="foto_lampiran" accept="image/*" class="input-3d" style="background:rgba(10,11,20,0.5);padding:8px">
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-top:8px">*Format: JPG, PNG. Maksimal 2MB.</p>
                </div>

                <div style="grid-column:1/-1;margin-top:8px">
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Keterangan Tambahan / Detail</label>
                    <textarea name="keterangan_manual" rows="3" placeholder="Contoh: Penambahan menu Nasi Goreng Spesial harga 15.000" class="input-3d" style="resize:vertical"></textarea>
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-top:8px;font-style:italic">*Untuk Penambahan Menu, WAJIB tulis nama menu di sini dengan kata kunci "menu".</p>
                </div>
            </div>

            <div class="glow-divider" style="margin:32px 0 24px"></div>

            <div style="display:flex;justify-content:flex-end;gap:12px">
                <a href="{{ route('admin.berita-acara.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
                <button type="submit" class="btn-primary" style="padding:12px 32px">Simpan Berita Acara</button>
            </div>
        </div>
    </form>
</div>

<script>
    function toggleFormConfig() {
        const jenisSelect = document.getElementById('jenis_berita_acara');
        const mainForm = document.getElementById('main_form_area');
        const fieldPindah = document.getElementById('field_tujuan_pindah');
        const inputTujuan = document.getElementById('tujuan_slot');
        const fieldFoto = document.getElementById('field_lampiran_foto');
        const inputFoto = document.getElementById('foto_lampiran');

        if (jenisSelect.value === "") {
            mainForm.style.display = 'none';
            return;
        }

        mainForm.style.display = 'block';

        const selectedText = jenisSelect.options[jenisSelect.selectedIndex].text.toLowerCase();

        if (selectedText.includes('perpindahan')) {
            fieldPindah.style.display = 'block';
            inputTujuan.required = true;
        } else {
            fieldPindah.style.display = 'none';
            inputTujuan.required = false;
            inputTujuan.value = "";
        }

        if (selectedText.includes('menu') && (selectedText.includes('tambah') || selectedText.includes('penambahan'))) {
            fieldFoto.style.display = 'block';
            inputFoto.required = true;
        } else {
            fieldFoto.style.display = 'none';
            inputFoto.required = false;
            inputFoto.value = "";
        }
    }

    function updateKodeTenant() {
        const select = document.getElementById('nama_tenant');
        const selectedOption = select.options[select.selectedIndex];
        const kode = selectedOption.getAttribute('data-kode');
        document.getElementById('kode_tenant').value = kode || '';
    }
</script>
@endsection
