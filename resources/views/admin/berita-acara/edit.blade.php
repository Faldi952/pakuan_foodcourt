@extends('layouts.admin')

@section('title', 'Edit Berita Acara')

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
            <a href="{{ route('admin.berita-acara.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='var(--text-muted)'">Berita Acara</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Edit Data</span>
        </div>
        <h1>Edit Berita Acara</h1>
    </div>
</div>

<div class="card-3d" style="padding:32px">
    <form method="POST" action="{{ route('admin.berita-acara.update', $beritaAcara) }}">
        @csrf @method('PUT')

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:24px;margin-bottom:32px">
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Tenant</label>
                <select name="nama_tenant" id="nama_tenant" required onchange="updateKodeTenant()" class="input-3d">
                    <option value="">Pilih Tenant Aktif</option>
                    @foreach ($tenantsAktif as $item)
                        <option value="{{ $item->nama_tenant }}" data-kode="{{ $item->kode_tenant }}"
                                {{ old('nama_tenant', $beritaAcara->nama_tenant) == $item->nama_tenant ? 'selected' : '' }}>
                            {{ $item->nama_tenant }} ({{ $item->kode_tenant }})
                        </option>
                    @endforeach
                </select>
                @error('nama_tenant') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Kode Tenant</label>
                <input type="text" name="kode_tenant" id="kode_tenant" value="{{ old('kode_tenant', $beritaAcara->kode_tenant) }}" readonly class="input-3d" style="background:rgba(10,11,20,0.4);border-color:transparent;color:var(--text-muted);cursor:not-allowed">
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Jenis Berita Acara</label>
                <select name="jenis_berita_acara" id="jenis_berita_acara" required class="input-3d">
                    <option value="">Pilih Jenis Berita Acara</option>
                    @foreach ($jenisBeritaAcaras as $item)
                        <option value="{{ $item->jenis_berita_acara }}" {{ old('jenis_berita_acara', $beritaAcara->jenis_berita_acara) == $item->jenis_berita_acara ? 'selected' : '' }}>
                            {{ $item->jenis_berita_acara }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $beritaAcara->tanggal) }}" required class="input-3d">
            </div>
        </div>

        <div class="glow-divider" style="margin:32px 0 24px"></div>

        <div style="display:flex;justify-content:flex-end;gap:12px">
            <a href="{{ route('admin.berita-acara.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
            <button type="submit" class="btn-primary" style="padding:12px 32px">Update Data</button>
        </div>
    </form>
</div>

<script>
    function updateKodeTenant() {
        const select = document.getElementById('nama_tenant');
        const selectedOption = select.options[select.selectedIndex];
        const kode = selectedOption.getAttribute('data-kode');
        document.getElementById('kode_tenant').value = kode || '';
    }
    document.addEventListener('DOMContentLoaded', updateKodeTenant);
</script>
@endsection
