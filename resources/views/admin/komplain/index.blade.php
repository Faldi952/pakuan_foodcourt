@extends('layouts.admin')

@section('title', 'Pengelolaan Komplain')

@section('content')
<style>
    .mobile-card {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-radius: 20px;
        padding: 20px;
        position: relative; overflow: hidden;
        transition: all 0.3s ease;
    }
    .mobile-card:hover { border-color: rgba(194,94,40,0.35); transform: translateY(-2px); }
    .mobile-card::after {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 1px;
        background: linear-gradient(90deg, transparent, rgba(194,94,40,0.5), transparent);
    }
</style>

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <h1>Pengelolaan Komplain</h1>
        <p>Pantau dan berikan solusi untuk setiap keluhan tenant</p>
    </div>
    <a href="{{ route('admin.komplain.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        Tambah Komplain
    </a>
</div>

{{-- MOBILE CARDS --}}
<div style="display:grid;grid-template-columns:1fr;gap:14px" class="md-hide">
    @forelse($komplains as $k)
    <div class="mobile-card">
        {{-- Status badge --}}
        <div style="position:absolute;top:0;right:0">
            @if($k->status=='pending')
                <span class="badge badge-danger" style="border-radius:0 20px 0 14px">Pending</span>
            @elseif($k->status=='proses')
                <span class="badge badge-warning" style="border-radius:0 20px 0 14px">Proses</span>
            @else
                <span class="badge badge-success" style="border-radius:0 20px 0 14px">Selesai</span>
            @endif
        </div>

        <p style="font-size:10px;color:#C25E28;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:4px">
            {{ \Carbon\Carbon::parse($k->tanggal)->translatedFormat('d M Y') }}
        </p>
        <h3 style="font-size:1.05rem;font-weight:700;color:var(--text-main);text-transform:uppercase;margin-bottom:14px">{{ $k->nama_pelapor }}</h3>

        <div style="background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.15);border-radius:12px;padding:12px;margin-bottom:8px">
            <p style="font-size:9px;color:#f87171;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:6px">🚨 Komplain</p>
            <p style="font-size:0.82rem;color:var(--text-secondary);line-height:1.6">{{ $k->isi_komplain }}</p>
        </div>
        <div style="background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.15);border-radius:12px;padding:12px;margin-bottom:16px">
            <p style="font-size:9px;color:#059669;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:6px">✅ Solusi</p>
            <p style="font-size:0.82rem;color:var(--text-secondary);line-height:1.6;font-style:italic">{{ $k->solusi ?? 'Menunggu solusi admin...' }}</p>
        </div>

        <div style="display:flex;gap:8px">
            <a href="{{ route('admin.komplain.edit', $k->id) }}" class="btn-secondary" style="flex:1;justify-content:center;font-size:0.78rem;padding:9px">Respon / Edit</a>
            <form action="{{ route('admin.komplain.destroy', $k->id) }}" method="POST" style="flex:1" onsubmit="return confirm('Hapus data ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-danger" style="width:100%;justify-content:center;font-size:0.78rem;padding:9px">Hapus</button>
            </form>
        </div>
    </div>
    @empty
    <div style="padding:60px;text-align:center;background:var(--dark-card);border:2px dashed var(--dark-border);border-radius:20px;color:var(--text-muted)">
        Tidak ada komplain saat ini.
    </div>
    @endforelse
</div>

{{-- DESKTOP TABLE --}}
<div class="card-3d" style="display:none" class="md-show-block">
    <div style="overflow-x:auto">
        <table class="table-3d">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tgl Lapor</th>
                    <th>Pelapor</th>
                    <th>Komplain</th>
                    <th>Solusi</th>
                    <th style="text-align:center">Status</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($komplains as $k)
                <tr>
                    <td style="color:var(--text-muted);font-weight:600">{{ $loop->iteration }}</td>
                    <td style="color:#C25E28;font-size:0.82rem">{{ \Carbon\Carbon::parse($k->tanggal)->format('d M Y') }}</td>
                    <td style="font-weight:700;color:var(--text-main);text-transform:uppercase;font-size:0.85rem">{{ $k->nama_pelapor }}</td>
                    <td style="max-width:220px;font-size:0.82rem">{{ Str::limit($k->isi_komplain, 60) }}</td>
                    <td style="font-style:italic;font-size:0.82rem;color:#059669;max-width:200px">{{ $k->solusi ?? 'Belum ada solusi' }}</td>
                    <td style="text-align:center">
                        @if($k->status=='pending')
                            <span class="badge badge-danger">Pending</span>
                        @elseif($k->status=='proses')
                            <span class="badge badge-warning">Proses</span>
                        @else
                            <span class="badge badge-success">Selesai</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;justify-content:center;gap:6px">
                            <a href="{{ route('admin.komplain.edit', $k->id) }}" class="icon-btn icon-btn-purple" title="Edit">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.komplain.destroy', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data ini?')">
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
    @media (min-width: 768px) {
        .md-hide { display: none !important; }
        .card-3d { display: block !important; }
    }
    @media (max-width: 767px) {
        .md-show-block { display: none !important; }
    }
</style>

<div class="glow-divider"></div>
<p style="text-align:center;font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.12em;font-weight:600">
    © {{ date('Y') }} — Pakuan Food Court Admin Panel
</p>
@endsection
