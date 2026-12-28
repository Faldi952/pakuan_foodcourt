@extends('layouts.admin')

@section('title', 'Tindak Lanjut Perbaikan')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.laporan-kerusakan.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#C25E28'" onmouseout="this.style.color='var(--text-muted)'">Laporan Kerusakan</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Tindak Lanjut</span>
        </div>
        <h1>Selesaikan Perbaikan</h1>
        <p>Laporan: <span style="color:#C25E28;font-family:monospace;font-weight:700">{{ $laporanKerusakan->kode_laporan }}</span></p>
    </div>
</div>

<div class="card-3d" style="max-width:700px;padding:32px">
    
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;padding:16px;background:rgba(194,94,40,0.06);border:1px solid rgba(194,94,40,0.15);border-radius:16px;margin-bottom:28px">
        <div>
            <p style="font-size:9px;color:var(--text-muted);font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:4px">Nama Kerusakan</p>
            <p style="font-size:0.9rem;font-weight:700;color:var(--text-main)">{{ $laporanKerusakan->nama_kerusakan }}</p>
        </div>
        <div>
            <p style="font-size:9px;color:var(--text-muted);font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:4px">Lokasi</p>
            <p style="font-size:0.9rem;font-weight:700;color:var(--text-main)">{{ $laporanKerusakan->lokasi_kerusakan }}</p>
        </div>
    </div>

    <form action="{{ route('admin.laporan-kerusakan.update-tindak-lanjut', $laporanKerusakan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="margin-bottom:24px">
            <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal Selesai Pengerjaan</label>
            <input type="date" name="tanggal_pengerjaan" value="{{ date('Y-m-d') }}" required class="input-3d">
        </div>

        <div style="margin-bottom:24px">
            <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Ambil Foto Sesudah (Kamera)</label>
            <input type="file" name="foto_setelah" accept="image/*" capture="environment" required onchange="previewImage(this)" class="input-3d" style="padding:8px;margin-bottom:12px">
            <div id="image-preview" style="display:none;width:100%;height:200px;border-radius:16px;overflow:hidden;border:2px solid #059669">
                <img src="" style="width:100%;height:100%;object-fit:cover">
            </div>
        </div>

        <div style="margin-bottom:32px">
            <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Keterangan Tambahan</label>
            <textarea name="keterangan" rows="3" placeholder="Opsional: Catatan hasil pengerjaan..." class="input-3d" style="resize:vertical"></textarea>
        </div>

        <div style="display:flex;gap:12px">
            <button type="submit" class="btn-primary" style="flex:1;justify-content:center;background:linear-gradient(135deg,#059669,#10b981);box-shadow:0 4px 16px rgba(16,185,129,0.3);padding:12px">
                Simpan & Selesaikan Laporan
            </button>
            <a href="{{ route('admin.laporan-kerusakan.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
        </div>
    </form>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('image-preview');
        const img = preview.querySelector('img');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
