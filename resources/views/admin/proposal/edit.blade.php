@extends('layouts.admin')

@section('title', 'Edit Proposal')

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
            <a href="{{ route('admin.proposal.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='var(--text-muted)'">Proposal</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Edit Proposal</span>
        </div>
        <h1>{{ $proposal->judul_proposal }}</h1>
    </div>
</div>

<div class="card-3d" style="padding:32px">
    <form method="POST" action="{{ route('admin.proposal.update', $proposal) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;margin-bottom:32px">
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Judul Proposal</label>
                <input type="text" name="judul_proposal" value="{{ old('judul_proposal', $proposal->judul_proposal) }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Pengaju</label>
                <input type="text" name="nama_pengaju" value="{{ old('nama_pengaju', $proposal->nama_pengaju) }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Email Pengaju</label>
                <input type="email" name="email_pengaju" value="{{ old('email_pengaju', $proposal->email_pengaju) }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">No Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon', $proposal->no_telepon) }}" required class="input-3d">
            </div>
            <div style="grid-column:1/-1">
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Deskripsi Usaha</label>
                <textarea name="deskripsi_usaha" rows="4" required class="input-3d" style="resize:vertical">{{ old('deskripsi_usaha', $proposal->deskripsi_usaha) }}</textarea>
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Jenis Usaha</label>
                <input type="text" name="jenis_usaha" value="{{ old('jenis_usaha', $proposal->jenis_usaha) }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Modal Usaha</label>
                <div style="position:relative">
                    <span style="position:absolute;left:14px;top:10px;font-size:0.85rem;color:var(--text-muted);font-weight:600">Rp</span>
                    <input type="number" name="modal_usaha" value="{{ old('modal_usaha', $proposal->modal_usaha) }}" required class="input-3d" style="padding-left:36px">
                </div>
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Lokasi Diinginkan</label>
                <input type="text" name="lokasi_diinginkan" value="{{ old('lokasi_diinginkan', $proposal->lokasi_diinginkan) }}" class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal Pengajuan</label>
                <input type="date" name="tanggal_pengajuan" value="{{ old('tanggal_pengajuan', $proposal->tanggal_pengajuan) }}" required class="input-3d">
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Status</label>
                <select name="status" required class="input-3d" style="font-weight:600">
                    <option value="diajukan" {{ old('status', $proposal->status) == 'diajukan' ? 'selected' : '' }}>Belum Diproses</option>
                    <option value="diproses" {{ old('status', $proposal->status) == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="disetujui" {{ old('status', $proposal->status) == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ old('status', $proposal->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div style="grid-column:1/-1">
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Catatan (Opsional)</label>
                <textarea name="catatan" rows="3" class="input-3d" style="resize:vertical">{{ old('catatan', $proposal->catatan) }}</textarea>
            </div>
            <div style="grid-column:1/-1;background:rgba(108,71,255,0.06);border:1px dashed rgba(108,71,255,0.3);padding:20px;border-radius:12px">
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Upload File Proposal Baru (kosongkan jika tidak diubah)</label>
                <input type="file" name="file_proposal" accept=".pdf,.doc,.docx" class="input-3d" style="background:rgba(10,11,20,0.5);padding:10px;margin-bottom:8px">
                @if($proposal->file_proposal_path)
                    <p style="font-size:0.8rem;color:var(--text-muted)">File saat ini: <a href="{{ Storage::url($proposal->file_proposal_path) }}" target="_blank" style="color:#00d8ff;font-weight:600;text-decoration:none">Lihat Dokumen</a></p>
                @endif
            </div>
        </div>

        <div class="glow-divider" style="margin:32px 0 24px"></div>

        <div style="display:flex;justify-content:flex-end;gap:12px">
            <a href="{{ route('admin.proposal.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
            <button type="submit" class="btn-primary" style="padding:12px 32px">Update Proposal</button>
        </div>
    </form>
</div>
@endsection
