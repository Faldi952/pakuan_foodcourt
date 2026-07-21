@extends('layouts.admin')

@section('title', 'Catat Komplain Baru')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.komplain.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='var(--text-muted)'">Daftar Komplain</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Tambah Baru</span>
        </div>
        <h1>Tambah Komplain</h1>
        <p>Catat keluhan pelanggan atau tenant untuk ditindaklanjuti.</p>
    </div>
</div>

<div class="card-3d" style="max-width:800px;padding:32px">
    <form action="{{ route('admin.komplain.store') }}" method="POST">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tanggal Komplain</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="input-3d" required>
                @error('tanggal') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Nama Pelapor</label>
                <input type="text" name="nama_pelapor" placeholder="Contoh: Budi Santoso / Tenant A" class="input-3d" required>
                @error('nama_pelapor') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
            </div>
        </div>

        <div style="margin-bottom:20px">
            <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Detail Komplain</label>
            <textarea name="isi_komplain" rows="5" placeholder="Jelaskan detail keluhan secara rinci..." class="input-3d" style="resize:vertical" required></textarea>
            @error('isi_komplain') <p style="color:#f87171;font-size:0.75rem;margin-top:4px">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom:32px">
            <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Solusi Awal (Opsional)</label>
            <textarea name="solusi" rows="3" placeholder="Tindakan sementara yang sudah diambil..." class="input-3d" style="resize:vertical"></textarea>
        </div>

        <div style="display:flex;gap:12px;margin-top:24px">
            <button type="submit" class="btn-primary" style="flex:1;justify-content:center;padding:12px">Simpan Laporan Komplain</button>
            <button type="reset" class="btn-secondary" style="padding:12px 32px">Reset</button>
        </div>
    </form>
</div>
@endsection
