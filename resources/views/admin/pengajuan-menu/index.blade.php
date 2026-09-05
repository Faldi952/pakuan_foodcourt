@extends('layouts.admin')

@section('title', 'Antrean Pengajuan Menu Tenant')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted);text-decoration:none">Dashboard</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Pengajuan Menu Tenant</span>
        </div>
        <h1>Review Pengajuan Menu Tenant</h1>
        <p>Moderasi dan setujui daftar menu yang diajukan langsung oleh para tenant.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px">
        @if($pendingCount > 0)
            <span class="badge" style="background:rgba(245,158,11,0.2);color:#fbbf24;border:1px solid rgba(245,158,11,0.4);padding:8px 14px;border-radius:10px;font-weight:700">
                <i class="bi bi-clock-history me-1"></i> {{ $pendingCount }} Menunggu Review
            </span>
        @endif
        <a href="{{ route('pengajuan-menu.index') }}" target="_blank" class="btn-secondary" style="padding:8px 16px;font-size:0.82rem">
            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Form Publik
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-error">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
    </div>
@endif

<!-- FILTER TABS -->
<div class="filter-tabs" style="margin-bottom:20px">
    <a href="{{ route('admin.pengajuan-menu.index', ['status' => 'all']) }}" class="filter-tab {{ $status == 'all' ? 'active' : '' }}">
        Semua Pengajuan
    </a>
    <a href="{{ route('admin.pengajuan-menu.index', ['status' => 'pending']) }}" class="filter-tab {{ $status == 'pending' ? 'active' : '' }}">
        Pending ({{ $pendingCount }})
    </a>
    <a href="{{ route('admin.pengajuan-menu.index', ['status' => 'approved']) }}" class="filter-tab {{ $status == 'approved' ? 'active' : '' }}">
        Disetujui
    </a>
    <a href="{{ route('admin.pengajuan-menu.index', ['status' => 'rejected']) }}" class="filter-tab {{ $status == 'rejected' ? 'active' : '' }}">
        Ditolak
    </a>
</div>

<div class="card-3d" style="padding:0;overflow:hidden">
    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:0.875rem">
            <thead>
                <tr style="background:rgba(255,255,255,0.02);border-bottom:1px solid var(--dark-border);color:var(--text-muted);text-align:left">
                    <th style="padding:14px 18px">ID & Waktu</th>
                    <th style="padding:14px 18px">Tenant</th>
                    <th style="padding:14px 18px">Pengisi / Kontak</th>
                    <th style="padding:14px 18px;text-align:center">Jml Menu</th>
                    <th style="padding:14px 18px">Status</th>
                    <th style="padding:14px 18px;text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.05);transition:background 0.2s" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                        <td style="padding:14px 18px">
                            <span style="font-family:monospace;font-weight:700;color:var(--accent-light)">#SUB-{{ str_pad($sub->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px">
                                {{ $sub->created_at->format('d M Y H:i') }}
                            </div>
                        </td>
                        <td style="padding:14px 18px">
                            <strong style="color:#fff;display:block">{{ $sub->tenant->nama_tenant ?? 'Tenant Dihapus' }}</strong>
                            <span style="font-size:0.75rem;color:var(--text-muted)">Kode: {{ $sub->tenant->kode_tenant ?? '-' }}</span>
                        </td>
                        <td style="padding:14px 18px">
                            <div style="color:var(--text-primary)">{{ $sub->nama_pengaju ?: '-' }}</div>
                            @if($sub->no_whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $sub->no_whatsapp) }}" target="_blank" style="font-size:0.75rem;color:#00ff94;text-decoration:none">
                                    <i class="bi bi-whatsapp me-1"></i>{{ $sub->no_whatsapp }}
                                </a>
                            @endif
                        </td>
                        <td style="padding:14px 18px;text-align:center">
                            <span class="badge" style="background:rgba(108,71,255,0.15);color:#a89ce0;border:1px solid rgba(108,71,255,0.3);padding:4px 10px;border-radius:8px">
                                {{ count($sub->payload_json ?? []) }} Menu
                            </span>
                        </td>
                        <td style="padding:14px 18px">
                            @if($sub->status == 'pending')
                                <span class="badge" style="background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3);padding:4px 10px;border-radius:8px;font-weight:700">
                                    <i class="bi bi-clock me-1"></i> Pending
                                </span>
                            @elseif($sub->status == 'approved')
                                <span class="badge" style="background:rgba(16,185,129,0.15);color:#10b981;border:1px solid rgba(16,185,129,0.3);padding:4px 10px;border-radius:8px;font-weight:700">
                                    <i class="bi bi-check2-circle me-1"></i> Disetujui
                                </span>
                            @else
                                <span class="badge" style="background:rgba(239,68,68,0.15);color:#f87171;border:1px solid rgba(239,68,68,0.3);padding:4px 10px;border-radius:8px;font-weight:700">
                                    <i class="bi bi-x-circle me-1"></i> Ditolak
                                </span>
                            @endif
                        </td>
                        <td style="padding:14px 18px;text-align:right">
                            <a href="{{ route('admin.pengajuan-menu.show', $sub->id) }}" class="btn-primary" style="padding:6px 14px;font-size:0.8rem">
                                Periksa Menu <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:40px;text-align:center;color:var(--text-muted)">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada pengajuan menu pada kategori ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($submissions->hasPages())
        <div style="padding:16px 20px;border-top:1px solid var(--dark-border)">
            {{ $submissions->links() }}
        </div>
    @endif
</div>
@endsection
