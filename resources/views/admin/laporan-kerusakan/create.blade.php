@extends('layouts.admin')

@section('title', 'Lapor Kerusakan Baru')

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
            <a href="{{ route('admin.laporan-kerusakan.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#C25E28'" onmouseout="this.style.color='var(--text-muted)'">Laporan Kerusakan</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Buat Laporan</span>
        </div>
        <h1>Form Pelaporan Awal</h1>
        <p>Dokumentasikan kerusakan fasilitas untuk segera ditindaklanjuti.</p>
    </div>
</div>

<div class="card-3d" style="padding:32px">
    <form method="POST" action="{{ route('admin.laporan-kerusakan.store') }}" enctype="multipart/form-data">
        @csrf

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:32px">
            
            {{-- SISI KIRI --}}
            <div style="display:flex;flex-direction:column;gap:20px">
                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal Temuan Kerusakan</label>
                    <input type="date" name="tanggal_rusak" id="tanggal_rusak" value="{{ old('tanggal_rusak', now()->format('Y-m-d')) }}" required class="input-3d">
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Item / Unit Rusak</label>
                    <input type="text" name="nama_kerusakan" id="nama_kerusakan" value="{{ old('nama_kerusakan') }}" required placeholder="Contoh: Lampu Hall Utara, Kran Wastafel" class="input-3d">
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Lokasi Spesifik</label>
                    <input type="text" name="lokasi_kerusakan" id="lokasi_kerusakan" value="{{ old('lokasi_kerusakan') }}" required placeholder="Contoh: Toilet Pria Lt. 2, Area Parkir B3" class="input-3d">
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Ketersediaan Barang / Sparepart</label>
                    <select name="status_barang" id="status_barang" required class="input-3d">
                        <option value="tersedia" {{ old('status_barang') == 'tersedia' ? 'selected' : '' }}>Tersedia / Ready</option>
                        <option value="tidak_tersedia" {{ old('status_barang') == 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia (Harus Beli)</option>
                        <option value="proses_pembelian" {{ old('status_barang') == 'proses_pembelian' ? 'selected' : '' }}>Sedang Proses Pembelian</option>
                    </select>
                </div>

                <div>
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Rencana Solusi / Penanganan</label>
                    <textarea name="solusi" id="solusi" rows="4" placeholder="Jelaskan tindakan perbaikan yang direncanakan..." class="input-3d" style="resize:vertical">{{ old('solusi') }}</textarea>
                </div>
            </div>

            {{-- SISI KANAN (FOTO) --}}
            <div style="display:flex;flex-direction:column">
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Foto Dokumentasi Kerusakan</label>
                
                <div style="position:relative;flex:1;min-height:250px;border:2px dashed var(--dark-border);border-radius:20px;background:rgba(10,11,20,0.4);display:flex;flex-direction:column;align-items:center;justify-content:center;overflow:hidden;transition:all 0.3s;cursor:pointer"
                     onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--dark-border)'">
                    
                    <div id="preview-container" style="position:absolute;inset:0;display:none;z-index:5">
                        <img src="" id="img-preview" style="width:100%;height:100%;object-fit:cover">
                    </div>

                    <div id="empty-state" style="text-align:center;padding:24px;pointer-events:none">
                        <div style="width:64px;height:64px;border-radius:16px;background:rgba(194,94,40,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                            <svg width="32" height="32" fill="none" stroke="#C25E28" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <p style="font-weight:700;color:var(--text-main);font-size:0.9rem">Ambil Foto Pakai Kamera</p>
                        <p style="font-size:10px;color:var(--text-muted);text-transform:uppercase;margin-top:6px;letter-spacing:0.1em">Klik area ini</p>
                    </div>

                    <input type="file" name="foto_sebelum" id="foto_sebelum" accept="image/*" capture="environment" onchange="previewImage(this)"
                           style="position:absolute;inset:0;opacity:0;cursor:pointer;z-index:10;width:100%">
                </div>
                @error('foto_sebelum') <p style="color:#f87171;font-size:0.75rem;margin-top:8px">{{ $message }}</p> @enderror

                <div style="margin-top:16px;background:rgba(194,94,40,0.08);border:1px solid rgba(194,94,40,0.2);padding:14px;border-radius:12px;display:flex;gap:12px">
                    <svg width="20" height="20" fill="none" stroke="#C25E28" viewBox="0 0 24 24" style="flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <p style="font-size:0.8rem;color:var(--text-secondary);line-height:1.5">Gunakan kamera belakang untuk hasil dokumentasi yang lebih jelas. Foto disimpan sebagai bukti.</p>
                </div>
            </div>
        </div>

        <div class="glow-divider"></div>

        <div style="display:flex;justify-content:flex-end;gap:12px">
            <a href="{{ route('admin.laporan-kerusakan.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
            <button type="submit" class="btn-primary" style="padding:12px 32px">Simpan Laporan Kerusakan</button>
        </div>
    </form>
</div>

<script>
    function previewImage(input) {
        const emptyState = document.getElementById('empty-state');
        const previewContainer = document.getElementById('preview-container');
        const previewImg = document.getElementById('img-preview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                emptyState.style.display = 'none';
                previewContainer.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
