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
            <span style="color:#C25E28;font-weight:600">Proposal</span>
        </div>
        <h1>Daftar Proposal</h1>
        <p>Manajemen pengajuan calon tenant baru</p>
    </div>
    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <select onchange="filterJenisUsaha(this.value)" class="input-3d" style="font-size:0.85rem; padding:8px 12px; height:auto; width:auto; margin:0; min-width:160px; background:#1e1e24; border:1px solid var(--dark-border); border-radius:10px; color:#fff;">
            <option value="">Semua Jenis Usaha</option>
            @foreach($jenisUsahaList as $ju)
                <option value="{{ $ju }}" {{ request('jenis_usaha') === $ju ? 'selected' : '' }}>{{ $ju }}</option>
            @endforeach
        </select>
        <a href="{{ route('admin.proposal.index', array_merge(request()->query(), ['sort_date' => $sortDate === 'desc' ? 'asc' : 'desc'])) }}" class="btn-secondary" style="font-size:0.85rem; padding:8px 12px; display:inline-flex; align-items:center; gap:6px;" title="Urutkan Tanggal Pengajuan">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"/></svg>
            Urutkan: {{ $sortDate === 'asc' ? 'Terlama' : 'Terbaru' }}
        </a>
        <a href="{{ route('admin.proposal.create') }}" class="btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Proposal
        </a>
    </div>
</div>

{{-- MOBILE CARDS --}}
<div style="display:grid;grid-template-columns:1fr;gap:14px" class="md-hide">
    @forelse($proposals as $item)
    <div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:20px;padding:20px;position:relative;overflow:hidden;transition:all 0.3s ease"
         onmouseover="this.style.borderColor='rgba(194,94,40,0.35)'" onmouseout="this.style.borderColor='var(--dark-border)'">
        <div style="position:absolute;top:0;right:0">
            @php
                $badgeMap = ['diajukan'=>'badge-warning','diproses'=>'badge-info','disetujui'=>'badge-success','ditolak'=>'badge-danger'];
                $bClass = $badgeMap[$item->status] ?? 'badge-purple';
            @endphp
            <span class="badge {{ $bClass }}" style="border-radius:0 20px 0 14px">{{ $item->status === 'diajukan' ? 'belum diproses' : $item->status }}</span>
        </div>
        <div style="padding-right:80px;margin-bottom:14px">
            <h3 style="font-size:1rem;font-weight:800;color:var(--text-main);text-transform:uppercase;line-height:1.3;margin-bottom:4px">{{ $item->judul_proposal }}</h3>
            <p style="font-size:0.78rem;color:var(--text-muted);font-style:italic">{{ $item->jenis_usaha }}</p>
        </div>
        <div style="background:rgba(194,94,40,0.06);border:1px solid rgba(194,94,40,0.12);border-radius:12px;padding:14px;margin-bottom:14px">
            <div style="display:flex;justify-content:space-between;margin-bottom:10px;align-items:center;">
                <span style="font-size:9px;color:var(--text-muted);text-transform:uppercase;font-weight:700">Pengaju</span>
                <div style="text-align:right">
                    <span style="font-size:0.82rem;font-weight:700;color:var(--text-main);text-transform:uppercase;display:block;">{{ $item->nama_pengaju }}</span>
                    @php
                        $waPhone = preg_replace('/[^0-9]/', '', $item->no_telepon);
                        if (str_starts_with($waPhone, '0')) {
                            $waPhone = '62' . substr($waPhone, 1);
                        }
                    @endphp
                    <a href="https://wa.me/{{ $waPhone }}" target="_blank" style="color:#25d366;text-decoration:none;font-size:0.75rem;display:inline-flex;align-items:center;gap:3px;margin-top:2px;">
                        <svg style="width:11px;height:11px;" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.739-1.446L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.859-4.42 9.863-9.855.002-2.633-1.02-5.107-2.879-6.97-1.859-1.862-4.33-2.88-6.963-2.882-5.438 0-9.863 4.422-9.867 9.858-.001 1.704.453 3.371 1.314 4.832L1.75 22.244l4.897-1.286zM17.487 14.5c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-1.1-.55-1.92-.95-2.67-1.63-.6-.53-1.01-1.18-1.13-1.38-.12-.2-.01-.31.09-.41.09-.09.2-.23.3-.35.1-.12.13-.2.2-.33.07-.13.03-.25-.02-.35-.05-.1-.47-1.13-.64-1.55-.17-.41-.35-.35-.47-.35h-.4c-.13 0-.35.05-.53.25-.18.2-.68.67-.68 1.63s.7 1.9 1 2.3c.3.4 1.93 2.95 4.67 4.13 2.06.88 2.76.81 3.75.67.65-.09 1.77-.72 2.02-1.39.25-.67.25-1.25.17-1.37-.08-.12-.3-.22-.6-.37z"/></svg>
                        {{ $item->no_telepon }}
                    </a>
                </div>
            </div>
            <div style="height:1px;background:var(--dark-border);margin-bottom:10px"></div>
            <div style="display:flex;justify-content:space-between">
                <span style="font-size:9px;color:var(--text-muted);text-transform:uppercase;font-weight:700">Tgl Pengajuan</span>
                <span style="font-size:0.82rem;color:var(--text-secondary)">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y') }}</span>
            </div>
        </div>
        <div style="display:flex;gap:6px">
            <a href="{{ route('admin.proposal.show', $item) }}" class="btn-primary" style="flex:1;justify-content:center;font-size:0.78rem;padding:9px;background:#6366f1">Lihat</a>
            <a href="{{ route('admin.proposal.print', $item) }}" target="_blank" class="btn-secondary" style="flex:1;justify-content:center;font-size:0.78rem;padding:9px;background:#10b981;color:#fff">Cetak</a>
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
                    <th>
                        <a href="{{ route('admin.proposal.index', ['sort_date' => $sortDate === 'desc' ? 'asc' : 'desc']) }}" style="color: inherit; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;" title="Klik untuk mengurutkan tanggal pengajuan">
                            Tanggal
                            @if($sortDate === 'asc')
                                <span style="color: #10b981;">↑</span>
                            @else
                                <span style="color: #6366f1;">↓</span>
                            @endif
                        </a>
                    </th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($proposals as $item)
                <tr>
                    <td style="color:var(--text-muted)">{{ $loop->iteration }}</td>
                    <td style="font-weight:700;color:var(--text-main);text-transform:uppercase;font-size:0.88rem">{{ $item->judul_proposal }}</td>
                    <td style="font-weight:500">
                        <div>{{ $item->nama_pengaju }}</div>
                        <div style="font-size:0.75rem;margin-top:2px;">
                            @php
                                $waPhone = preg_replace('/[^0-9]/', '', $item->no_telepon);
                                if (str_starts_with($waPhone, '0')) {
                                    $waPhone = '62' . substr($waPhone, 1);
                                }
                            @endphp
                            <a href="https://wa.me/{{ $waPhone }}" target="_blank" style="color:#25d366;text-decoration:none;display:inline-flex;align-items:center;gap:3px;" title="Hubungi via WhatsApp">
                                <svg style="width:12px;height:12px;" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.739-1.446L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.859-4.42 9.863-9.855.002-2.633-1.02-5.107-2.879-6.97-1.859-1.862-4.33-2.88-6.963-2.882-5.438 0-9.863 4.422-9.867 9.858-.001 1.704.453 3.371 1.314 4.832L1.75 22.244l4.897-1.286zM17.487 14.5c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-1.1-.55-1.92-.95-2.67-1.63-.6-.53-1.01-1.18-1.13-1.38-.12-.2-.01-.31.09-.41.09-.09.2-.23.3-.35.1-.12.13-.2.2-.33.07-.13.03-.25-.02-.35-.05-.1-.47-1.13-.64-1.55-.17-.41-.35-.35-.47-.35h-.4c-.13 0-.35.05-.53.25-.18.2-.68.67-.68 1.63s.7 1.9 1 2.3c.3.4 1.93 2.95 4.67 4.13 2.06.88 2.76.81 3.75.67.65-.09 1.77-.72 2.02-1.39.25-.67.25-1.25.17-1.37-.08-.12-.3-.22-.6-.37z"/></svg>
                                {{ $item->no_telepon }}
                            </a>
                        </div>
                    </td>
                    <td style="font-style:italic;font-size:0.82rem">{{ $item->jenis_usaha }}</td>
                    <td style="text-align:center">
                        @php $bClass = $badgeMap[$item->status] ?? 'badge-purple'; @endphp
                        <span class="badge {{ $bClass }}">{{ $item->status === 'diajukan' ? 'belum diproses' : $item->status }}</span>
                    </td>
                    <td style="font-size:0.82rem">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y') }}</td>
                    <td style="text-align:center">
                        <div style="display:flex;justify-content:center;gap:6px">
                            <a href="{{ route('admin.proposal.show', $item) }}" class="icon-btn" style="background:rgba(99,102,241,0.15);color:#C25E28;border:1px solid rgba(99,102,241,0.3)" title="Lihat Detail">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('admin.proposal.print', $item) }}" target="_blank" class="icon-btn" style="background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.3)" title="Cetak Proposal">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            </a>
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

<script>
    function filterJenisUsaha(val) {
        const url = new URL(window.location.href);
        if (val) {
            url.searchParams.set('jenis_usaha', val);
        } else {
            url.searchParams.delete('jenis_usaha');
        }
        window.location.href = url.toString();
    }
</script>

<div class="glow-divider" style="margin-top:32px"></div>
<p style="text-align:center;font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.12em;font-weight:600;margin-bottom:16px">
    © {{ date('Y') }} — Pakuan Food Court Admin Panel
</p>
@endsection
