@extends('layouts.admin')

@section('title', 'Daftar Proposal disetujui (ACC)')

@section('content')
<style>
    /* Responsive styling for table vs card list */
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
            color: #059669;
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
        .proposal-card .btn-green {
            background: rgba(16, 185, 129, 0.15);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        .proposal-card .btn-amber {
            background: rgba(245, 158, 11, 0.15);
            color: #b45309;
            border: 1px solid rgba(245, 158, 11, 0.3);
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
        <h1>Proposal yang disetujui (ACC)</h1>
        <p>Kelola data dan perbandingan pengajuan proposal yang sudah disetujui.</p>
    </div>
    @if(\App\Models\AppFeature::isActive('prop-acc-buat'))
    <a href="{{ route('admin.proposal-acc.create') }}" class="btn-primary" style="background: linear-gradient(155deg, #10b981, #059669); box-shadow: 0 3.5px 0 #047857;">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        ACC Proposal Baru
    </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- Search Cepat Daftar ACC -->
<div class="card-3d" style="padding: 14px 18px; margin-bottom: 18px;">
    <div style="position: relative;">
        <svg style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:var(--text-muted);" width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <input type="text" id="accSearchInput" class="input-3d" style="padding-left: 42px;" placeholder="Cari No ACC, No Proposal (PROP-...), Subject, Drafter, atau Tanggal..." oninput="filterAccList(this.value)">
    </div>
</div>

<!-- Tampilan Desktop (Tabel) -->
<div class="card-3d desktop-table-container">
    <div style="overflow-x:auto; padding: 8px 14px 14px;">
        <table class="table-3d" style="white-space: nowrap;">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No ACC</th>
                    <th>No Proposal</th>
                    <th>Subject</th>
                    <th>Drafter</th>
                    <th>Section</th>
                    <th>Tanggal ACC</th>
                    <th>Total Pengajuan (Rp)</th>
                    <th>Total Realisasi (Rp)</th>
                    <th>Sisa / Selisih (Rp)</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proposals as $idx => $prop)
                @php
                    $noProp = $prop->pengajuanProposal->display_no_proposal ?? '-';
                @endphp
                <tr class="acc-row-item" data-search="{{ strtolower($prop->no_acc . ' ' . $noProp . ' ' . ($prop->pengajuanProposal->subject ?? '') . ' ' . ($prop->pengajuanProposal->drafter ?? '') . ' ' . ($prop->pengajuanProposal->section ?? '') . ' ' . $prop->tanggal_acc->format('Y-m-d d M Y')) }}">
                    <td>{{ $idx + 1 }}</td>
                    <td><span style="font-weight: 800; color: #059669; font-family: monospace;">{{ $prop->no_acc }}</span></td>
                    <td><span class="badge badge-purple" style="font-family: monospace; font-size: 11px;">{{ $noProp }}</span></td>
                    <td style="font-weight: 600;">{{ $prop->pengajuanProposal->subject ?? 'N/A' }}</td>
                    <td>{{ $prop->pengajuanProposal->drafter ?? 'N/A' }}</td>
                    <td>{{ $prop->pengajuanProposal->section ?? 'N/A' }}</td>
                    <td>{{ $prop->tanggal_acc->format('d M Y') }}</td>
                    <td style="font-weight: bold; color: var(--text-muted);">{{ number_format($prop->original_total, 0, ',', '.') }}</td>
                    <td style="font-weight: bold; color: #059669;">{{ number_format($prop->total_acc, 0, ',', '.') }}</td>
                    <td style="font-weight: bold;">
                        @if($prop->status_selisih == 'lebih')
                            <span style="color: #059669;" title="Uang Lebih (Kembalikan ke Kas)">+{{ number_format($prop->selisih, 0, ',', '.') }}</span>
                        @elseif($prop->status_selisih == 'kurang')
                            <span style="color: #dc2626;" title="Uang Kurang (Defisit)">{{ number_format($prop->selisih, 0, ',', '.') }}</span>
                        @else
                            <span style="color: #2563eb;" title="Dana Pas / Sesuai">0</span>
                        @endif
                    </td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.proposal-acc.show', $prop->id) }}" class="icon-btn icon-btn-blue" title="Lihat">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                        @if(\App\Models\AppFeature::isActive('prop-acc-buat'))
                        <a href="{{ route('admin.proposal-acc.edit', $prop->id) }}" class="icon-btn icon-btn-amber" title="Edit">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                        @endif
                        <a href="{{ route('admin.proposal-acc.print', $prop->id) }}" target="_blank" class="icon-btn icon-btn-green" title="Print">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        </a>
                        @if(\App\Models\AppFeature::isActive('prop-acc-buat'))
                        <form action="{{ route('admin.proposal-acc.destroy', $prop->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data ACC ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" style="text-align:center;">Belum ada proposal yang di-ACC.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Tampilan Mobile (Daftar Card) -->
<div class="mobile-cards-container">
    @forelse($proposals as $idx => $prop)
    @php
        $noProp = $prop->pengajuanProposal->display_no_proposal ?? '-';
    @endphp
    <div class="proposal-card acc-card-item" data-search="{{ strtolower($prop->no_acc . ' ' . $noProp . ' ' . ($prop->pengajuanProposal->subject ?? '') . ' ' . ($prop->pengajuanProposal->drafter ?? '') . ' ' . ($prop->pengajuanProposal->section ?? '') . ' ' . $prop->tanggal_acc->format('Y-m-d d M Y')) }}">
        <div class="card-header">
            <span class="proposal-no">{{ $prop->no_acc }}</span>
            <span class="proposal-date">{{ $prop->tanggal_acc->format('d M Y') }}</span>
        </div>
        <div style="margin-bottom: 8px;">
            <span class="badge badge-purple" style="font-family: monospace; font-size: 10.5px;">No Proposal: {{ $noProp }}</span>
        </div>
        <div class="proposal-subject">{{ $prop->pengajuanProposal->subject ?? 'N/A' }}</div>
        <div class="proposal-meta">
            <div><strong>Drafter:</strong> {{ $prop->pengajuanProposal->drafter ?? 'N/A' }}</div>
            <div><strong>Section:</strong> {{ $prop->pengajuanProposal->section ?? 'N/A' }}</div>
            <div><strong>Total Pengajuan:</strong> <span>Rp {{ number_format($prop->original_total, 0, ',', '.') }}</span></div>
            <div><strong>Total Realisasi:</strong> <span style="font-weight:bold; color:#059669;">Rp {{ number_format($prop->total_acc, 0, ',', '.') }}</span></div>
            <div><strong>Selisih / Sisa:</strong> 
                @if($prop->status_selisih == 'lebih')
                    <span style="font-weight:bold; color:#059669;">+Rp {{ number_format($prop->selisih, 0, ',', '.') }} (Lebih)</span>
                @elseif($prop->status_selisih == 'kurang')
                    <span style="font-weight:bold; color:#dc2626;">Rp {{ number_format($prop->selisih, 0, ',', '.') }} (Kurang)</span>
                @else
                    <span style="font-weight:bold; color:#2563eb;">Rp 0 (Pas)</span>
                @endif
            </div>
        </div>
        <div class="card-actions">
            <a href="{{ route('admin.proposal-acc.show', $prop->id) }}" class="btn-action btn-blue">Lihat</a>
            @if(\App\Models\AppFeature::isActive('prop-acc-buat'))
            <a href="{{ route('admin.proposal-acc.edit', $prop->id) }}" class="btn-action btn-amber">Edit</a>
            @endif
            <a href="{{ route('admin.proposal-acc.print', $prop->id) }}" target="_blank" class="btn-action btn-green">Print</a>
            @if(\App\Models\AppFeature::isActive('prop-acc-buat'))
            <form action="{{ route('admin.proposal-acc.destroy', $prop->id) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Yakin ingin menghapus data ACC ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action btn-red" style="width: 100%;">Hapus</button>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div class="card-3d" style="text-align:center; padding: 20px;">
        Belum ada proposal yang di-ACC.
    </div>
    @endforelse
</div>

<script>
    function filterAccList(query) {
        const q = (query || '').trim().toLowerCase();
        document.querySelectorAll('.acc-row-item').forEach(row => {
            const hay = row.getAttribute('data-search') || '';
            row.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
        document.querySelectorAll('.acc-card-item').forEach(card => {
            const hay = card.getAttribute('data-search') || '';
            card.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
    }
</script>
@endsection
