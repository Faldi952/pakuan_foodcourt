@extends('layouts.admin')

@section('title', 'Galeri Foto - Pakuan Food Court')

@section('content')
@if(session('success'))
<div class="alert alert-success">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
    <button onclick="this.parentElement.remove()" style="margin-left:auto;background:none;border:none;color:inherit;cursor:pointer;font-size:1.2rem">×</button>
</div>
@endif

<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <span style="color:var(--text-muted)">Dashboards</span>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Galeri Foto</span>
        </div>
        <h1>Galeri Foto</h1>
        <p>Manajemen foto galeri untuk halaman depan (landing page)</p>
    </div>
    <a href="{{ route('admin.gallery.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        Tambah Foto Galeri
    </a>
</div>

<div class="card-3d" style="padding:20px;">
    <div style="overflow-x:auto;">
        <table class="table-3d">
            <thead>
                <tr>
                    <th style="width:60px;">No.</th>
                    <th style="width:120px;">Foto</th>
                    <th>Judul / Caption</th>
                    <th>Deskripsi</th>
                    <th style="text-align:center;width:100px;">Status</th>
                    <th style="text-align:center;width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galleries as $gallery)
                <tr>
                    <td style="color:var(--text-muted)">{{ $loop->iteration }}</td>
                    <td>
                        <div style="width:100px;height:70px;border-radius:8px;overflow:hidden;border:1px solid rgba(255,255,255,0.08);background:#121214;">
                            <img src="{{ asset('storage/' . $gallery->image_path) }}" style="width:100%;height:100%;object-fit:cover;" alt="{{ $gallery->title }}">
                        </div>
                    </td>
                    <td style="font-weight:700;color:var(--text-main);">{{ $gallery->title ?? '-' }}</td>
                    <td style="color:var(--text-muted);font-size:0.85rem;">{{ $gallery->description ?? '-' }}</td>
                    <td style="text-align:center">
                        @if($gallery->is_active)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td style="text-align:center">
                        <div style="display:flex;justify-content:center;gap:8px;">
                            <a href="{{ route('admin.gallery.edit', $gallery->id) }}" class="icon-btn icon-btn-amber" title="Edit">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus foto galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);font-style:italic;">
                        Belum ada foto galeri yang diunggah.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
