@extends('layouts.admin')

@section('title', 'Pengajuan Proposal Ke Keuangan')

@section('content')
<style>
    /* Styling responsif tabel vs card */
    .desktop-table-container {
        display: block;
    }
    .mobile-cards-container {
        display: none;
    }

    @media (max-width: 768px) {
        .desktop-table-container {
            display: none;
        }
        .mobile-cards-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .proposal-card {
            background: var(--bg-card);
            border: 1px solid var(--border-main);
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 3.5px 0 var(--card-lip), 0 10px 20px -14px var(--card-shadow);
            position: relative;
        }
        .proposal-card .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid var(--border-main);
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .proposal-card .proposal-no {
            font-weight: 800;
            color: var(--accent);
            font-size: 0.92rem;
            font-family: monospace;
        }
        .proposal-card .proposal-date {
            font-size: 0.82rem;
            color: var(--text-muted);
        }
        .proposal-card .proposal-subject {
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .proposal-card .proposal-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 0.84rem;
            color: var(--text-muted);
            margin-bottom: 12px;
        }
        .proposal-card .card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            border-top: 1px solid var(--border-main);
            padding-top: 12px;
        }
        .proposal-card .btn-action {
            flex: 1;
            min-width: 60px;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s ease;
        }
        .proposal-card .btn-blue {
            background: rgba(59, 130, 246, 0.15);
            color: #2563eb;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        .proposal-card .btn-amber {
            background: rgba(245, 158, 11, 0.15);
            color: #b45309;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
        .proposal-card .btn-green {
            background: rgba(16, 185, 129, 0.15);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        .proposal-card .btn-red {
            background: rgba(239, 68, 68, 0.15);
            color: #b91c1c;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
    }
</style>

<div class="page-header">
    <div>
        <h1>Pengajuan Proposal Ke Keuangan</h1>
        <p>Kelola data pengajuan proposal internal lengkap dengan nomor proposal.</p>
    </div>
    <a href="{{ route('admin.pengajuan-proposal.create') }}" class="btn-primary">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Buat Proposal
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Search Cepat Pengajuan -->
<div class="card-3d" style="padding: 14px 18px; margin-bottom: 18px;">
    <div style="position: relative;">
        <svg style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:var(--text-muted);" width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text" id="pengajuanSearchInput" class="input-3d" style="padding-left: 42px;" placeholder="Cari No Proposal (misal PROP-...), Subject, Drafter, atau Tanggal..." oninput="filterPengajuanList(this.value)">
    </div>
</div>

<!-- Tampilan Desktop (Tabel) -->
<div class="card-3d desktop-table-container">
    <div style="overflow-x:auto; padding: 8px 14px 14px;">
        <table class="table-3d" style="white-space: nowrap;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No Proposal</th>
                    <th>Date</th>
                    <th>Subject</th>
                    <th>Drafter</th>
                    <th>Section</th>
                    <th>Effective Periode</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proposals as $idx => $prop)
                <tr class="pengajuan-row-item" data-search="{{ strtolower($prop->display_no_proposal . ' ' . $prop->subject . ' ' . $prop->drafter . ' ' . $prop->section . ' ' . $prop->date) }}">
                    <td>{{ $idx + 1 }}</td>
                    <td>
                        <span class="badge badge-purple" style="font-family: monospace; font-size: 11px;">{{ $prop->display_no_proposal }}</span>
                    </td>
                    <td>{{ $prop->date }}</td>
                    <td style="white-space: normal; min-width: 220px;">
                        <div style="font-weight: 600;">{{ $prop->subject }}</div>
                        <div style="display:flex; flex-wrap:wrap; gap:6px; margin-top:4px;">
                            @if($prop->source_system === 'maintenance')
                                <span style="display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; background:rgba(59,130,246,0.16); color:#60a5fa; border:1px solid rgba(59,130,246,0.35);">
                                    🔧 Dari Maintenance
                                </span>
                            @endif
                            @if($prop->proposalAcc)
                                <span style="display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; background:rgba(16,185,129,0.16); color:#34d399; border:1px solid rgba(16,185,129,0.35);">
                                    ✓ ACC ({{ $prop->proposalAcc->no_acc }})
                                </span>
                            @elseif($prop->source_system === 'maintenance')
                                <span style="display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; background:rgba(245,158,11,0.16); color:#fbbf24; border:1px solid rgba(245,158,11,0.35);">
                                    ⏳ Draf • Lengkapi Harga/ACC
                                </span>
                            @endif
                        </div>
                    </td>
                    <td>{{ $prop->drafter }}</td>
                    <td>{{ $prop->section }}</td>
                    <td>{{ $prop->effective_periode }}</td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.pengajuan-proposal.show', $prop->id) }}" class="icon-btn icon-btn-blue" title="Lihat">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                        <a href="{{ route('admin.pengajuan-proposal.edit', $prop->id) }}" class="icon-btn icon-btn-amber" title="Edit">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                        <a href="{{ route('admin.pengajuan-proposal.print', $prop->id) }}" target="_blank" class="icon-btn icon-btn-green" title="Print">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        </a>
                        <form action="{{ route('admin.pengajuan-proposal.destroy', $prop->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;">Belum ada data pengajuan proposal.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Tampilan Mobile (Daftar Card) -->
<div class="mobile-cards-container">
    @forelse($proposals as $idx => $prop)
    <div class="proposal-card pengajuan-card-item" data-search="{{ strtolower($prop->display_no_proposal . ' ' . $prop->subject . ' ' . $prop->drafter . ' ' . $prop->section . ' ' . $prop->date) }}">
        <div class="card-header">
            <span class="proposal-no">{{ $prop->display_no_proposal }}</span>
            <span class="proposal-date">{{ $prop->date }}</span>
        </div>
        <div class="proposal-subject">{{ $prop->subject }}</div>
        @if($prop->source_system === 'maintenance' || $prop->proposalAcc)
            <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:10px;">
                @if($prop->source_system === 'maintenance')
                    <span style="display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; background:rgba(59,130,246,0.16); color:#60a5fa; border:1px solid rgba(59,130,246,0.35);">
                        🔧 Dari Maintenance
                    </span>
                @endif
                @if($prop->proposalAcc)
                    <span style="display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; background:rgba(16,185,129,0.16); color:#34d399; border:1px solid rgba(16,185,129,0.35);">
                        ✓ ACC ({{ $prop->proposalAcc->no_acc }})
                    </span>
                @elseif($prop->source_system === 'maintenance')
                    <span style="display:inline-flex; align-items:center; gap:4px; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:700; background:rgba(245,158,11,0.16); color:#fbbf24; border:1px solid rgba(245,158,11,0.35);">
                        ⏳ Draf • Lengkapi Harga/ACC
                    </span>
                @endif
            </div>
        @endif
        <div class="proposal-meta">
            <div><strong>Drafter:</strong> {{ $prop->drafter }}</div>
            <div><strong>Section:</strong> {{ $prop->section }}</div>
            @if($prop->effective_periode)
                <div><strong>Effective Periode:</strong> {{ $prop->effective_periode }}</div>
            @endif
        </div>
        <div class="card-actions">
            <a href="{{ route('admin.pengajuan-proposal.show', $prop->id) }}" class="btn-action btn-blue">Lihat</a>
            <a href="{{ route('admin.pengajuan-proposal.edit', $prop->id) }}" class="btn-action btn-amber">Edit</a>
            <a href="{{ route('admin.pengajuan-proposal.print', $prop->id) }}" target="_blank" class="btn-action btn-green">Print</a>
            <form action="{{ route('admin.pengajuan-proposal.destroy', $prop->id) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Yakin ingin menghapus?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action btn-red" style="width: 100%;">Hapus</button>
            </form>
        </div>
    </div>
    @empty
    <div class="card-3d" style="text-align:center; padding: 20px;">
        Belum ada data pengajuan proposal.
    </div>
    @endforelse
</div>

<script>
    function filterPengajuanList(query) {
        const q = (query || '').trim().toLowerCase();
        document.querySelectorAll('.pengajuan-row-item').forEach(row => {
            const hay = row.getAttribute('data-search') || '';
            row.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
        document.querySelectorAll('.pengajuan-card-item').forEach(card => {
            const hay = card.getAttribute('data-search') || '';
            card.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
    }
</script>
@endsection
