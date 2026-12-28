@extends('layouts.admin')

@section('title', 'Antrean Pengajuan Menu Tenant')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted);text-decoration:none">Dashboard</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Pengajuan Menu Tenant</span>
        </div>
        <h1>Review Pengajuan Tenant</h1>
        <p>Tinjau pengajuan menu dan pindah lokasi sewa dari portal tenant.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        @if($pendingCount > 0)
            <span class="badge" style="background:rgba(245,158,11,0.2);color:#fbbf24;border:1px solid rgba(245,158,11,0.4);padding:8px 14px;border-radius:10px;font-weight:700">
                <i class="bi bi-clock-history me-1"></i> {{ $pendingCount }} Pending
            </span>
        @endif
        @if(($testFoodCount ?? 0) > 0)
            <span class="badge" style="background:rgba(56,189,248,0.18);color:#38bdf8;border:1px solid rgba(56,189,248,0.35);padding:8px 14px;border-radius:10px;font-weight:700">
                🍽️ {{ $testFoodCount }} Test Food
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
        ⏳ Pending ({{ $pendingCount }})
    </a>
    <a href="{{ route('admin.pengajuan-menu.index', ['status' => 'test_food']) }}" class="filter-tab {{ $status == 'test_food' ? 'active' : '' }}">
        🍽️ Test Food ({{ $testFoodCount ?? 0 }})
    </a>
    <a href="{{ route('admin.pengajuan-menu.index', ['status' => 'approved']) }}" class="filter-tab {{ $status == 'approved' ? 'active' : '' }}">
        ✅ Di-ACC
    </a>
    <a href="{{ route('admin.pengajuan-menu.index', ['status' => 'rejected']) }}" class="filter-tab {{ $status == 'rejected' ? 'active' : '' }}">
        ❌ Tidak ACC
    </a>
</div>

<div class="card-3d" style="padding:0;overflow:hidden">
    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;font-size:0.875rem">
            <thead>
                <tr style="background:rgba(255,255,255,0.02);border-bottom:1px solid var(--dark-border);color:var(--text-muted);text-align:left">
                    <th style="padding:14px 18px">ID & Waktu</th>
                    <th style="padding:14px 18px">Tenant</th>
                    <th style="padding:14px 18px">Jenis Pengajuan</th>
                    <th style="padding:14px 18px">Pengisi / Kontak</th>
                    <th style="padding:14px 18px">Status</th>
                    <th style="padding:14px 18px;text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                    @php
                        $payload = $sub->payload_json ?? [];
                        $firstAct = $payload[0]['action_type'] ?? 'full_sync';
                        $firstMenuName = $payload[0]['nama_menu'] ?? '-';
                        $oldMenuName = $payload[0]['old_nama_menu'] ?? null;
                    @endphp
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.05);transition:background 0.2s" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                        <td style="padding:14px 18px">
                            <span style="font-family:monospace;font-weight:700;color:var(--accent-light)">#SUB-{{ str_pad($sub->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:2px">
                                {{ $sub->created_at->format('d M Y H:i') }}
                            </div>
                        </td>
                        <td style="padding:14px 18px">
                            <strong style="color:var(--text-main);display:block">{{ $sub->tenant->nama_tenant ?? 'Tenant Dihapus' }}</strong>
                            <span style="font-size:0.75rem;color:var(--text-muted)">Kode: {{ $sub->tenant->kode_tenant ?? '-' }}</span>
                        </td>
                        <td style="padding:14px 18px">
                            @if($firstAct === 'pindah_lokasi')
                                <span class="badge">&#128205; Pindah Lokasi Sewa</span>
                                <div>{{ $payload[0]['jenis_tenant'] ?? '-' }}</div>
                            @elseif($firstAct === 'tambah_menu')
                                <span class="badge" style="background:rgba(16,185,129,0.15);color:#34d399;border:1px solid rgba(16,185,129,0.3);margin-bottom:4px">+ Tambah Menu</span>
                                <div style="font-size:0.8rem;color:var(--text-main);font-weight:600">{{ $firstMenuName }}</div>
                            @elseif($firstAct === 'ganti_menu')
                                <span class="badge" style="background:rgba(56,189,248,0.15);color:#38bdf8;border:1px solid rgba(56,189,248,0.3);margin-bottom:4px">🔄 Ganti Menu</span>
                                <div style="font-size:0.78rem;color:#cbd5e1"><s style="color:#94a3b8">{{ $oldMenuName }}</s> → <strong style="color:var(--text-main)">{{ $firstMenuName }}</strong></div>
                            @elseif($firstAct === 'hapus_menu')
                                <span class="badge" style="background:rgba(239,68,68,0.15);color:#f87171;border:1px solid rgba(239,68,68,0.3);margin-bottom:4px">🗑️ Hapus Menu</span>
                                <div style="font-size:0.8rem;color:#fca5a5;font-weight:600">{{ $firstMenuName }}</div>
                            @else
                                <span class="badge" style="background:rgba(194,94,40,0.15);color:#C25E28;border:1px solid rgba(194,94,40,0.3)">
                                    📋 Update Katalog ({{ count($payload) }} Menu)
                                </span>
                            @endif
                        </td>
                        <td style="padding:14px 18px">
                            <div style="color:var(--text-primary)">{{ $sub->nama_pengaju ?: '-' }}</div>
                            @if($sub->no_whatsapp)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $sub->no_whatsapp) }}" target="_blank" style="font-size:0.75rem;color:#059669;text-decoration:none">
                                    <i class="bi bi-whatsapp me-1"></i>{{ $sub->no_whatsapp }}
                                </a>
                            @endif
                        </td>
                        <td style="padding:14px 18px">
                            @if($sub->status == 'pending')
                                <span class="badge" style="background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3);padding:4px 10px;border-radius:8px;font-weight:700">
                                    ⏳ Pending
                                </span>
                            @elseif($sub->status == 'test_food')
                                <span class="badge" style="background:rgba(56,189,248,0.15);color:#38bdf8;border:1px solid rgba(56,189,248,0.35);padding:4px 10px;border-radius:8px;font-weight:700">
                                    🍽️ Test Food
                                </span>
                            @elseif($sub->status == 'approved')
                                <span class="badge" style="background:rgba(16,185,129,0.15);color:#10b981;border:1px solid rgba(16,185,129,0.3);padding:4px 10px;border-radius:8px;font-weight:700">
                                    ✅ Di-ACC
                                </span>
                            @else
                                <span class="badge" style="background:rgba(239,68,68,0.15);color:#f87171;border:1px solid rgba(239,68,68,0.3);padding:4px 10px;border-radius:8px;font-weight:700">
                                    ❌ Tidak ACC
                                </span>
                            @endif
                        </td>
                        <td style="padding:14px 18px;text-align:right">
                            <a href="{{ route('admin.pengajuan-menu.show', $sub->id) }}" class="btn-primary" style="padding:6px 14px;font-size:0.8rem">
                                Periksa Pengajuan <i class="bi bi-arrow-right ms-1"></i>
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
