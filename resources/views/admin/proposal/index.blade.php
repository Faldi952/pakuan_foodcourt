@extends('layouts.admin')

@section('title', 'Daftar Proposal')

@section('content')

@if(session('success'))
<div class="alert alert-success">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
    <button onclick="this.parentElement.remove()" style="margin-left:auto;background:none;border:none;color:inherit;cursor:pointer;font-size:1.2rem">×</button>
</div>
@endif

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <span style="color:var(--text-muted)">Dashboards</span>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Proposal</span>
        </div>
        <h1>Daftar Proposal</h1>
        <p>Manajemen pengajuan calon tenant baru</p>
    </div>
    <a href="{{ route('admin.proposal.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        Tambah Proposal
    </a>
</div>

{{-- MOBILE CARDS --}}
<div style="display:grid;grid-template-columns:1fr;gap:14px" class="md-hide">
    @forelse($proposals as $item)
    <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:20px;padding:20px;position:relative;overflow:hidden;transition:all 0.3s ease"
         onmouseover="this.style.borderColor='rgba(108,71,255,0.35)'" onmouseout="this.style.borderColor='var(--dark-border)'">
        <div style="position:absolute;top:0;right:0">
            @php
                $badgeMap = ['diajukan'=>'badge-warning','diproses'=>'badge-info','disetujui'=>'badge-success','ditolak'=>'badge-danger'];
                $bClass = $badgeMap[$item->status] ?? 'badge-purple';
            @endphp
            <span class="badge {{ $bClass }}" style="border-radius:0 20px 0 14px">{{ $item->status }}</span>
        </div>
        <div style="padding-right:80px;margin-bottom:14px">
            <h3 style="font-size:1rem;font-weight:800;color:#fff;text-transform:uppercase;line-height:1.3;margin-bottom:4px">{{ $item->judul_proposal }}</h3>
            <p style="font-size:0.78rem;color:var(--text-muted);font-style:italic">{{ $item->jenis_usaha }}</p>
        </div>
        <div style="background:rgba(108,71,255,0.06);border:1px solid rgba(108,71,255,0.12);border-radius:12px;padding:14px;margin-bottom:14px">
            <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                <span style="font-size:9px;color:var(--text-muted);text-transform:uppercase;font-weight:700">Pengaju</span>
                <span style="font-size:0.82rem;font-weight:700;color:#fff;text-transform:uppercase">{{ $item->nama_pengaju }}</span>
            </div>
            <div style="height:1px;background:var(--dark-border);margin-bottom:10px"></div>
            <div style="display:flex;justify-content:space-between">
                <span style="font-size:9px;color:var(--text-muted);text-transform:uppercase;font-weight:700">Tgl Pengajuan</span>
                <span style="font-size:0.82rem;color:#cccde8">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y') }}</span>
            </div>
        </div>
        <div style="display:flex;gap:8px">
            <a href="{{ route('admin.proposal.edit', $item) }}" class="btn-secondary" style="flex:1;justify-content:center;font-size:0.78rem;padding:9px">Edit</a>
            <form action="{{ route('admin.proposal.destroy', $item) }}" method="POST" style="flex:1" onsubmit="return confirm('Hapus data proposal ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger" style="width:100%;justify-content:center;font-size:0.78rem;padding:9px">Hapus</button>
            </form>
        </div>
    </div>
    @empty
    <div style="padding:60px;text-align:center;background:var(--dark-card);border:2px dashed var(--dark-border);border-radius:20px;color:var(--text-muted);font-style:italic">
        Belum ada data proposal masuk.
    </div>
    @endforelse
</div>

{{-- DESKTOP TABLE --}}
<div class="card-3d md-show-block">
    <div style="overflow-x:auto;padding:8px 16px 16px">
        <table class="table-3d">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul Proposal</th>
                    <th>Pengaju</th>
                    <th>Jenis Usaha</th>
                    <th style="text-align:center">Status</th>
                    <th>Tanggal</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($proposals as $item)
                <tr>
                    <td style="color:var(--text-muted)">{{ $loop->iteration }}</td>
                    <td style="font-weight:700;color:#fff;text-transform:uppercase;font-size:0.88rem">{{ $item->judul_proposal }}</td>
                    <td style="font-weight:500">{{ $item->nama_pengaju }}</td>
                    <td style="font-style:italic;font-size:0.82rem">{{ $item->jenis_usaha }}</td>
                    <td style="text-align:center">
                        @php $bClass = $badgeMap[$item->status] ?? 'badge-purple'; @endphp
                        <span class="badge {{ $bClass }}">{{ $item->status }}</span>
                    </td>
                    <td style="font-size:0.82rem">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y') }}</td>
                    <td style="text-align:center">
                        <div style="display:flex;justify-content:center;gap:6px">
                            <a href="{{ route('admin.proposal.edit', $item) }}" class="icon-btn icon-btn-amber" title="Edit">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.proposal.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    @media (min-width: 768px) { .md-hide { display:none!important; } .md-show-block { display:block!important; } }
    @media (max-width: 767px) { .md-show-block { display:none!important; } }
    .inline { display:inline; }
</style>

<div class="glow-divider" style="margin-top:32px"></div>
<p style="text-align:center;font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.12em;font-weight:600;margin-bottom:16px">
    © {{ date('Y') }} — Pakuan Food Court Admin Panel
</p>
@endsection
