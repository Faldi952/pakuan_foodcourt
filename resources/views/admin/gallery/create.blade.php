@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri - Pakuan Food Court')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.gallery.index') }}" style="color:var(--text-muted);text-decoration:none">Galeri Foto</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Tambah Foto</span>
        </div>
        <h1>Tambah Foto Galeri</h1>
        <p>Unggah foto kuliner atau fasilitas baru ke galeri landing page</p>
    </div>
    <a href="{{ route('admin.gallery.index') }}" class="btn-secondary">Kembali</a>
</div>

<div class="card-3d" style="padding: 24px; max-width: 600px; margin: 0 auto;">
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="margin-bottom: 20px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Pilih Gambar *</label>
            <input type="file" name="image" class="input-3d @error('image') is-invalid @enderror" accept="image/*" onchange="previewImage(this)" required>
            @error('image')
                <span style="color:#ef4444;font-size:0.78rem;margin-top:4px;display:block;">{{ $message }}</span>
            @enderror
            
            <div id="image_preview_container" style="margin-top: 12px; display: none;">
                <img id="image_preview" src="" style="max-width: 100%; max-height: 250px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); display: block; margin: 0 auto;">
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Judul / Caption</label>
            <input type="text" name="title" class="input-3d @error('title') is-invalid @enderror" placeholder="Masukkan judul foto (misal: Live Music Sabtuan)" value="{{ old('title') }}">
            @error('title')
                <span style="color:#ef4444;font-size:0.78rem;margin-top:4px;display:block;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Keterangan / Deskripsi Singkat</label>
            <textarea name="description" class="input-3d @error('description') is-invalid @enderror" rows="3" placeholder="Deskripsikan foto ini...">{{ old('description') }}</textarea>
            @error('description')
                <span style="color:#ef4444;font-size:0.78rem;margin-top:4px;display:block;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" checked style="width: 16px; height: 16px; cursor: pointer;">
            <label for="is_active" style="font-size: 0.85rem; color:var(--text-main); cursor: pointer; font-weight: 500;">Tampilkan Foto ini di Halaman Utama</label>
        </div>

        <div style="text-align: right;">
            <button type="submit" class="btn-primary" style="padding: 10px 24px;">Unggah Foto</button>
        </div>
    </form>
</div>

<script>
    function previewImage(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image_preview').src = e.target.result;
                document.getElementById('image_preview_container').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
