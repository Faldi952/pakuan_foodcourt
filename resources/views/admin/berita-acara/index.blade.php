@extends('layouts.admin')

@section('title', 'Berita Acara')

@section('content')

<div class="page-header">
    <div>
        <h1>Daftar Berita Acara</h1>
        <div style="display:flex;align-items:center;gap:8px;margin-top:4px">
            <span style="font-size:0.82rem;color:var(--text-muted)">{{ Auth::user()->name }}</span>
            <span class="badge badge-purple">{{ Auth::user()->role }}</span>
        </div>
    </div>
    <a href="{{ route('admin.berita-acara.create') }}" class="btn-primary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
        Tambah Berita Acara
    </a>
</div>

<div class="card-3d">
    <div style="overflow-x:auto;padding:8px 16px 16px">
        <table class="table-3d">
            <thead>
                <tr>
                    <th>No BA & Tanggal</th>
                    <th>Tenant</th>
                    <th style="text-align:center">Status Approval</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($beritaAcaras as $item)
                <tr>
                    <td>
                        <div style="font-weight:700;color:#C25E28;font-family:monospace;font-size:0.85rem">{{ $item->no_berita_acara }}</div>
                        <div style="font-size:10px;color:var(--text-muted);margin-top:2px">Dibuat: {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/y') }}</div>
                    </td>
                    <td>
                        <div style="font-weight:700;color:var(--text-main);font-size:0.88rem">{{ $item->nama_tenant }}</div>
                        <div style="font-size:10px;color:var(--text-muted);font-style:italic;margin-top:2px">{{ $item->jenis_berita_acara }}</div>
                    </td>
                    <td style="text-align:center">
                        <div style="display:flex;justify-content:center;align-items:center;gap:16px;flex-wrap:wrap">
                            {{-- Status MO --}}
                            <div style="display:flex;flex-direction:column;align-items:center;gap:4px">
                                <span class="badge {{ $item->status_mo=='approved' ? 'badge-success' : ($item->status_mo=='rejected' ? 'badge-danger' : 'badge-warning') }}">
                                    MO: {{ strtoupper($item->status_mo) }}
                                </span>
                                @if($item->mo_approved_at)
                                    <span style="font-size:9px;color:var(--text-muted)">{{ $item->mo_approved_at->setTimezone('Asia/Jakarta')->translatedFormat('d/m/y H:i') }} WIB</span>
                                @elseif($item->status_mo=='pending')
                                    <span style="font-size:9px;color:var(--text-muted);font-style:italic">Pending</span>
                                @endif
                            </div>

                            <div style="width:1px;height:32px;background:var(--dark-border)"></div>

                            {{-- Status GM --}}
                            <div style="display:flex;flex-direction:column;align-items:center;gap:4px">
                                <span class="badge {{ $item->status_gm=='approved' ? 'badge-success' : ($item->status_gm=='rejected' ? 'badge-danger' : 'badge-warning') }}">
                                    GM: {{ strtoupper($item->status_gm) }}
                                </span>
                                @if($item->gm_approved_at)
                                    <span style="font-size:9px;color:var(--text-muted)">{{ $item->gm_approved_at->setTimezone('Asia/Jakarta')->translatedFormat('d/m/y H:i') }} WIB</span>
                                @elseif($item->status_gm=='pending')
                                    <span style="font-size:9px;color:var(--text-muted);font-style:italic">Pending</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="text-align:center">
                        <div style="display:flex;justify-content:center;gap:6px">
                            <a href="{{ route('admin.berita-acara.show', $item) }}" class="icon-btn icon-btn-blue" title="Lihat">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            @if(!$item->final_status && Auth::user()->role == 'admin')
                            <form action="{{ route('admin.berita-acara.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:60px;color:var(--text-muted);font-style:italic">
                        Belum ada data berita acara.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
