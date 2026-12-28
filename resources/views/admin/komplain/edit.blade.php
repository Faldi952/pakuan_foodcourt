@extends('layouts.admin')

@section('title', 'Proses Komplain')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.komplain.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#C25E28'" onmouseout="this.style.color='var(--text-muted)'">Daftar Komplain</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Update Komplain</span>
        </div>
        <h1>Update Solusi & Status</h1>
    </div>
</div>

<div class="card-3d" style="max-width:700px;padding:32px">
    <div style="background:rgba(194,94,40,0.08);border:1px solid rgba(194,94,40,0.2);padding:16px 20px;border-radius:16px;margin-bottom:24px">
        <p style="font-size:9px;font-weight:700;color:#C25E28;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:6px">Komplain dari {{ $komplain->nama_pelapor }}</p>
        <p style="font-size:0.9rem;color:var(--text-secondary);font-style:italic">"{{ $komplain->isi_komplain }}"</p>
    </div>

    <form action="{{ route('admin.komplain.update', $komplain->id) }}" method="POST">
        @csrf @method('PUT')

        <div style="margin-bottom:20px">
            <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Solusi / Tindakan</label>
            <textarea name="solusi" rows="4" class="input-3d" placeholder="Tuliskan solusi yang diberikan...">{{ $komplain->solusi }}</textarea>
        </div>

        <div style="margin-bottom:32px">
            <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Update Status</label>
            <select name="status" class="input-3d" style="font-weight:600">
                <option value="pending" {{ $komplain->status == 'pending' ? 'selected' : '' }}>PENDING (Belum dikerjakan)</option>
                <option value="proses" {{ $komplain->status == 'proses' ? 'selected' : '' }}>PROSES (Sedang dikerjakan)</option>
                <option value="selesai" {{ $komplain->status == 'selesai' ? 'selected' : '' }}>SELESAI</option>
            </select>
        </div>

        <div style="display:flex;gap:12px;margin-top:24px">
            <button type="submit" class="btn-primary" style="flex:1;justify-content:center;padding:12px">Simpan Perubahan</button>
            <a href="{{ route('admin.komplain.index') }}" class="btn-secondary" style="padding:12px 32px">Batal</a>
        </div>
    </form>
</div>
@endsection
