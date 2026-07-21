@extends('layouts.admin')

@section('title', 'Tambah Proposal')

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
            <span style="color:#818cf8;font-weight:600">Tambah Baru</span>
        </div>
        <h1>Tambah Proposal</h1>
    </div>
</div>

<div class="card-3d" style="padding:32px">
    <form method="POST" action="{{ route('admin.proposal.store') }}" enctype="multipart/form-data">
        @csrf

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;margin-bottom:32px">
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Judul Proposal</label>
                <input type="text" name="judul_proposal" value="{{ old('judul_proposal') }}" required class="input-3d">
                @error('judul_proposal') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Pengaju</label>
                <input type="text" name="nama_pengaju" value="{{ old('nama_pengaju') }}" required class="input-3d">
                @error('nama_pengaju') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Email Pengaju</label>
                <input type="email" name="email_pengaju" value="{{ old('email_pengaju') }}" required class="input-3d">
                @error('email_pengaju') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">No Telepon</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" required class="input-3d">
                @error('no_telepon') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div style="grid-column:1/-1">
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Deskripsi Usaha</label>
                <textarea name="deskripsi_usaha" rows="4" required class="input-3d" style="resize:vertical">{{ old('deskripsi_usaha') }}</textarea>
                @error('deskripsi_usaha') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Jenis Usaha</label>
                <input type="text" name="jenis_usaha" value="{{ old('jenis_usaha') }}" required class="input-3d">
                @error('jenis_usaha') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Modal Usaha</label>
                <div style="position:relative">
                    <span style="position:absolute;left:14px;top:10px;font-size:0.85rem;color:var(--text-muted);font-weight:600">Rp</span>
                    <input type="number" name="modal_usaha" value="{{ old('modal_usaha') }}" required class="input-3d" style="padding-left:36px">
                </div>
                @error('modal_usaha') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Lokasi Diinginkan (Opsional)</label>
                <input type="text" name="lokasi_diinginkan" value="{{ old('lokasi_diinginkan') }}" class="input-3d">
                @error('lokasi_diinginkan') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal Pengajuan</label>
                <input type="date" name="tanggal_pengajuan" value="{{ old('tanggal_pengajuan', now()->format('Y-m-d')) }}" required class="input-3d">
                @error('tanggal_pengajuan') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div style="grid-column:1/-1;background:rgba(108,71,255,0.06);border:1px dashed rgba(108,71,255,0.3);padding:20px;border-radius:12px">
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Upload File Proposal (PDF/DOC/DOCX, maks 10MB)</label>
                <input type="file" name="file_proposal" accept=".pdf,.doc,.docx" class="input-3d" style="background:rgba(10,11,20,0.5);padding:10px">
                @error('file_proposal') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="glow-divider" style="margin:32px 0 24px"></div>

        <div style="display:flex;justify-content:flex-end;gap:12px">
            <a href="{{ route('admin.proposal.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
            <button type="submit" class="btn-primary" style="padding:12px 32px">Simpan Proposal</button>
        </div>
    </form>
</div>
@endsection
