@extends('layouts.admin')

@section('title', 'Detail ACC Proposal')

@section('content')
<style>
    .kertas-a4 {
        background: white;
        width: 100%;
        max-width: 210mm;
        min-height: 297mm;
        padding: 20mm;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        color: #000;
        font-family: 'Times New Roman', Times, serif;
        font-size: 14px;
        line-height: 1.5;
        border-radius: 4px;
        box-sizing: border-box;
        margin: 0 auto;
    }
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 25px;
    }
    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .header-actions {
        display: flex;
        gap: 10px;
    }
    
    /* Difference Highlights */
    .diff-highlight {
        background: rgba(245, 158, 11, 0.08) !important;
        color: #b45309 !important;
        font-weight: bold;
    }
    .badge-status-fitur {
        font-weight: bold;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 11px;
        text-transform: uppercase;
        display: inline-block;
    }
    .badge-sesuai {
        background: rgba(16, 185, 129, 0.15);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    .badge-berbeda {
        background: rgba(217, 119, 6, 0.15);
        color: #d97706;
        border: 1px solid rgba(217, 119, 6, 0.3);
    }

    @media (max-width: 768px) {
        .kertas-a4 {
            padding: 15px;
            min-height: auto;
            font-size: 12px;
        }
        .header-container {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        .header-actions {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

<div class="page-header header-container">
    <div>
        <h1>Detail ACC Proposal</h1>
        <p>Visualisasi persetujuan proposal serta perbedaan kuantitas/harga barang.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('admin.proposal-acc.index') }}" class="btn-secondary">Kembali</a>
        @if(\App\Models\AppFeature::isActive('prop-acc-buat'))
        <a href="{{ route('admin.proposal-acc.edit', $proposalAcc->id) }}" class="btn-primary" style="background: #fbbf24; border: none; box-shadow: 0 4px 10px rgba(245,158,11,0.25); color: #000;">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:16px;height:16px;margin-right:8px; display:inline-block; vertical-align:middle;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            Edit ACC
        </a>
        @endif
        <a href="{{ route('admin.proposal-acc.print', $proposalAcc->id) }}" target="_blank" class="btn-primary" style="background: #10b981; border: none; box-shadow: 0 4px 10px rgba(16,185,129,0.25);">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:16px;height:16px;margin-right:8px; display:inline-block; vertical-align:middle;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print Detail ACC
        </a>
    </div>
</div>

<div style="display: flex; justify-content: center; padding: 20px 0;">
    <!-- Kertas A4 -->
    <div class="kertas-a4">
        
        <!-- Header -->
        <h1 style="text-align: center; font-size: 20px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; color: #000; letter-spacing: 1px;">PERSETUJUAN PROPOSAL (ACC)</h1>
        <div style="text-align: center; font-weight: bold; color: #555; margin-bottom: 24px; font-size: 14px;">
            Nomor ACC: {{ $proposalAcc->no_acc }}
            @if($proposalAcc->pengajuanProposal)
                &nbsp;|&nbsp; No. Proposal: {{ $proposalAcc->pengajuanProposal->display_no_proposal }}
            @endif
        </div>

        <!-- Meta Persetujuan -->
        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse; min-width: 500px; margin-bottom: 20px;">
                <tr>
                    <td style="width: 20%; border: 1px solid #000; padding: 6px 10px; font-weight: bold; background: #f3f4f6;">No ACC</td>
                    <td style="width: 30%; border: 1px solid #000; padding: 6px 10px; font-weight: bold; color: #059669;">{{ $proposalAcc->no_acc }}</td>
                    <td style="width: 20%; border: 1px solid #000; padding: 6px 10px; font-weight: bold; background: #f3f4f6;">Drafter Asal</td>
                    <td style="width: 30%; border: 1px solid #000; padding: 6px 10px;">{{ $proposalAcc->pengajuanProposal->drafter ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 6px 10px; font-weight: bold; background: #f3f4f6;">Tanggal ACC</td>
                    <td style="border: 1px solid #000; padding: 6px 10px;">{{ $proposalAcc->tanggal_acc->format('d M Y') }}</td>
                    <td style="border: 1px solid #000; padding: 6px 10px; font-weight: bold; background: #f3f4f6;">Section Asal</td>
                    <td style="border: 1px solid #000; padding: 6px 10px;">{{ $proposalAcc->pengajuanProposal->section ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #000; padding: 6px 10px; font-weight: bold; background: #f3f4f6;">Disetujui Oleh</td>
                    <td style="border: 1px solid #000; padding: 6px 10px; font-weight: bold;">{{ $proposalAcc->approved_by ?? 'N/A' }}</td>
                    <td style="border: 1px solid #000; padding: 6px 10px; font-weight: bold; background: #f3f4f6;">Tanggal Pengajuan</td>
                    <td style="border: 1px solid #000; padding: 6px 10px;">{{ $proposalAcc->pengajuanProposal->date ?? 'N/A' }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-bottom: 20px;">
            <span style="font-weight: bold; text-decoration: underline;">SUBJECT PROPOSAL:</span> {{ $proposalAcc->pengajuanProposal->subject ?? 'N/A' }}
        </div>

        @if($proposalAcc->catatan)
        <div style="margin-bottom: 20px;">
            <div style="font-weight: bold; text-decoration: underline; margin-bottom: 5px;">Catatan Persetujuan:</div>
            <div style="padding-left: 15px; white-space: pre-wrap; font-style: italic; color: #374151;">{{ $proposalAcc->catatan }}</div>
        </div>
        @endif

        <!-- Ringkasan Rekonsiliasi Anggaran -->
        <div style="margin-bottom: 25px; border: 1px solid #000; padding: 14px 16px; background: #fafafa; border-radius: 4px;">
            <div style="font-weight: bold; text-decoration: underline; margin-bottom: 8px; font-size: 15px;">REKONSILIASI KEUANGAN:</div>
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 0;" class="no-border">
                <tr>
                    <td style="width: 45%; padding: 3px 0;">Total Dana Dicairkan (Pengajuan Awal)</td>
                    <td style="width: 5%; padding: 3px 0; text-align: center;">:</td>
                    <td style="width: 50%; padding: 3px 0; font-weight: bold;">Rp {{ number_format($proposalAcc->original_total, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0;">Total Realisasi Belanja (Beli Barang)</td>
                    <td style="padding: 3px 0; text-align: center;">:</td>
                    <td style="padding: 3px 0; font-weight: bold;">Rp {{ number_format($proposalAcc->total_acc, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; border-top: 1px dashed #ccc !important;">Sisa / Selisih Dana</td>
                    <td style="padding: 6px 0; text-align: center; border-top: 1px dashed #ccc !important;">:</td>
                    <td style="padding: 6px 0; font-weight: bold; border-top: 1px dashed #ccc !important; font-size: 15px;">
                        @if($proposalAcc->status_selisih == 'lebih')
                            <span style="color: #059669;">+Rp {{ number_format($proposalAcc->selisih, 0, ',', '.') }} (Uang Lebih / Surplus)</span>
                        @elseif($proposalAcc->status_selisih == 'kurang')
                            <span style="color: #dc2626;">Rp {{ number_format($proposalAcc->selisih, 0, ',', '.') }} (Uang Kurang / Defisit)</span>
                        @else
                            <span style="color: #2563eb;">Rp 0 (Sesuai / Pas)</span>
                        @endif
                    </td>
                </tr>
            </table>

            <div style="margin-top: 10px; padding: 8px; border-radius: 4px; font-size: 12px; font-family: sans-serif; font-weight: 500;
                @if($proposalAcc->status_selisih == 'lebih')
                    background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; color: #064e3b;
                @elseif($proposalAcc->status_selisih == 'kurang')
                    background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #7f1d1d;
                @else
                    background: rgba(59, 130, 246, 0.1); border: 1px solid #3b82f6; color: #1e3a8a;
                @endif
            ">
                @if($proposalAcc->status_selisih == 'lebih')
                    📢 <strong>Informasi:</strong> Terdapat sisa uang belanja sebesar <strong>Rp {{ number_format($proposalAcc->selisih, 0, ',', '.') }}</strong>. Harap kembalikan sisa dana ini ke kas keuangan Pakuan Mart.
                @elseif($proposalAcc->status_selisih == 'kurang')
                    📢 <strong>Informasi:</strong> Realisasi belanja melebihi dana awal sebesar <strong>Rp {{ number_format(abs($proposalAcc->selisih), 0, ',', '.') }}</strong> (Defisit). Anggaran belanja kurang.
                @else
                    📢 <strong>Informasi:</strong> Jumlah dana yang dicairkan sama persis dengan total belanja realisasi. Tidak ada sisa atau kekurangan dana.
                @endif
            </div>
        </div>

        <!-- Comparison Table -->
        <div style="margin-bottom: 25px;">
            <div style="font-weight: bold; margin-bottom: 10px; font-size: 15px;">Daftar Perbandingan Barang (Pengajuan vs ACC):</div>
            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse; min-width: 600px; border: 1px solid #000;">
                    <thead>
                        <tr style="background: #e5e7eb;">
                            <th rowspan="2" style="text-align: center; width: 4%; border: 1px solid #000; padding: 6px 4px; vertical-align: middle;">No</th>
                            <th rowspan="2" style="text-align: center; width: 28%; border: 1px solid #000; padding: 6px 4px; vertical-align: middle;">Nama Barang</th>
                            <th colspan="2" style="text-align: center; width: 16%; border: 1px solid #000; padding: 6px 4px;">Kuantitas (Qty)</th>
                            <th colspan="2" style="text-align: center; width: 24%; border: 1px solid #000; padding: 6px 4px;">Harga Satuan (Rp)</th>
                            <th rowspan="2" style="text-align: center; width: 16%; border: 1px solid #000; padding: 6px 4px; vertical-align: middle;">Total ACC (Rp)</th>
                            <th rowspan="2" style="text-align: center; width: 12%; border: 1px solid #000; padding: 6px 4px; vertical-align: middle;">Kesesuaian</th>
                        </tr>
                        <tr style="background: #f3f4f6;">
                            <th style="text-align: center; border: 1px solid #000; padding: 4px;">Pengajuan</th>
                            <th style="text-align: center; border: 1px solid #000; padding: 4px; background: #e6fffa;">ACC</th>
                            <th style="text-align: center; border: 1px solid #000; padding: 4px;">Pengajuan</th>
                            <th style="text-align: center; border: 1px solid #000; padding: 4px; background: #e6fffa;">ACC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proposalAcc->items as $idx => $item)
                        @php
                            $isQtyDiff = $item->qty_pengajuan != $item->qty_acc;
                            $isPriceDiff = $item->harga_satuan_pengajuan != $item->harga_satuan_acc;
                            $isDiff = $isQtyDiff || $isPriceDiff;
                        @endphp
                        <tr>
                            <td style="text-align: center; border: 1px solid #000; padding: 6px;">{{ $idx + 1 }}</td>
                            <td style="border: 1px solid #000; padding: 6px;">
                                <strong>{{ $item->nama_barang }}</strong>
                                @if($item->keterangan)
                                    <div style="font-size:11px; color:#555; font-style:italic;">Ket: {{ $item->keterangan }}</div>
                                @endif
                            </td>
                            <!-- Qty -->
                            <td style="text-align: center; border: 1px solid #000; padding: 6px;">{{ $item->qty_pengajuan }}</td>
                            <td style="text-align: center; border: 1px solid #000; padding: 6px; background: #f0fdf4; font-weight: bold; @if($isQtyDiff) color:#c2410c; background:#fffbeb; @endif">
                                {{ $item->qty_acc }}
                            </td>
                            <!-- Harga -->
                            <td style="text-align: right; border: 1px solid #000; padding: 6px;">{{ number_format($item->harga_satuan_pengajuan, 0, ',', '.') }}</td>
                            <td style="text-align: right; border: 1px solid #000; padding: 6px; background: #f0fdf4; font-weight: bold; @if($isPriceDiff) color:#c2410c; background:#fffbeb; @endif">
                                {{ number_format($item->harga_satuan_acc, 0, ',', '.') }}
                            </td>
                            <!-- Total ACC -->
                            <td style="text-align: right; border: 1px solid #000; padding: 6px; background: #f0fdf4; font-weight: bold;">
                                {{ number_format($item->total_acc, 0, ',', '.') }}
                            </td>
                            <!-- Kesesuaian Badge -->
                            <td style="text-align: center; border: 1px solid #000; padding: 6px; vertical-align: middle;">
                                @if($isDiff)
                                    <span class="badge-status-fitur badge-berbeda">Berbeda</span>
                                @else
                                    <span class="badge-status-fitur badge-sesuai">Sesuai</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        <tr style="background: #f9fafb; font-weight: bold;">
                            <td colspan="6" style="text-align: center; border: 1px solid #000; padding: 8px; font-size:15px;">TOTAL NILAI DISETUJUI (ACC)</td>
                            <td style="text-align: right; border: 1px solid #000; padding: 8px; font-size:15px; color:#059669; font-weight:900;">
                                Rp {{ number_format($proposalAcc->total_acc, 0, ',', '.') }}
                            </td>
                            <td style="border: 1px solid #000; padding: 8px;"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        @if($proposalAcc->pengajuanProposal && $proposalAcc->pengajuanProposal->photo_attachment)
            <div style="margin-top: 35px; border-top: 1px solid #000; padding-top: 20px;">
                <div style="font-weight: bold; text-decoration: underline; margin-bottom: 10px;">LAMPIRAN FOTO DARI PENGAJUAN ASAL:</div>
                <div style="text-align: center;">
                    <img src="{{ $proposalAcc->pengajuanProposal->photo_attachment }}" style="max-width: 100%; max-height: 350px; object-fit: contain; border: 1px solid #ddd; border-radius: 4px; padding: 5px; background: #fafafa; display: inline-block;">
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
