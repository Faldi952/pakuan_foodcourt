<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print ACC Proposal - {{ $proposalAcc->no_acc }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            line-height: 1.5;
            color: #000;
            padding: 20px;
        }
        h1 {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 6px 8px;
            vertical-align: top;
        }
        .bg-gray {
            background-color: #f2f2f2 !important;
        }
        
        .badge-status {
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        
        @media print {
            body { padding: 0; }
            @page { margin: 1.5cm 1cm; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body onload="window.print()">

    <h1>PERSETUJUAN PROPOSAL (ACC)</h1>
    <div class="text-center" style="font-weight: bold; margin-bottom: 24px;">
        Nomor ACC: {{ $proposalAcc->no_acc }}
        @if($proposalAcc->pengajuanProposal)
            &nbsp;|&nbsp; No. Proposal: {{ $proposalAcc->pengajuanProposal->display_no_proposal }}
        @endif
    </div>

    <!-- Metadata Table -->
    <table>
        <tr>
            <td class="fw-bold bg-gray" style="width: 20%;">No ACC</td>
            <td class="fw-bold" style="width: 30%;">{{ $proposalAcc->no_acc }}</td>
            <td class="fw-bold bg-gray" style="width: 20%;">Drafter Asal</td>
            <td style="width: 30%;">{{ $proposalAcc->pengajuanProposal->drafter ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="fw-bold bg-gray">Tanggal ACC</td>
            <td>{{ $proposalAcc->tanggal_acc->format('d M Y') }}</td>
            <td class="fw-bold bg-gray">Section Asal</td>
            <td>{{ $proposalAcc->pengajuanProposal->section ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="fw-bold bg-gray">Disetujui Oleh</td>
            <td class="fw-bold">{{ $proposalAcc->approved_by ?? 'N/A' }}</td>
            <td class="fw-bold bg-gray">Tanggal Pengajuan</td>
            <td>{{ $proposalAcc->pengajuanProposal->date ?? 'N/A' }}</td>
        </tr>
    </table>

    <div style="margin-bottom: 15px;">
        <span class="fw-bold">SUBJECT PROPOSAL: </span> {{ $proposalAcc->pengajuanProposal->subject ?? 'N/A' }}
    </div>

    @if($proposalAcc->catatan)
    <div style="margin-bottom: 20px;">
        <div class="fw-bold">Catatan Persetujuan:</div>
        <div style="padding-left: 15px; white-space: pre-wrap; font-style: italic;">{{ $proposalAcc->catatan }}</div>
    </div>
    @endif

    <!-- Ringkasan Rekonsiliasi Anggaran (Print) -->
    <div style="margin-bottom: 20px; border: 1px solid #000; padding: 12px 14px; background: #f9f9f9;">
        <div class="fw-bold" style="text-decoration: underline; margin-bottom: 6px;">REKONSILIASI KEUANGAN:</div>
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 0; border: none;">
            <tr style="border: none;">
                <td style="width: 45%; padding: 2px 0; border: none;">Total Dana Dicairkan (Pengajuan Awal)</td>
                <td style="width: 5%; padding: 2px 0; text-align: center; border: none;">:</td>
                <td style="width: 50%; padding: 2px 0; font-weight: bold; border: none;">Rp {{ number_format($proposalAcc->original_total, 0, ',', '.') }}</td>
            </tr>
            <tr style="border: none;">
                <td style="padding: 2px 0; border: none;">Total Realisasi Belanja (Beli Barang)</td>
                <td style="padding: 2px 0; text-align: center; border: none;">:</td>
                <td style="padding: 2px 0; font-weight: bold; border: none;">Rp {{ number_format($proposalAcc->total_acc, 0, ',', '.') }}</td>
            </tr>
            <tr style="border: none; border-top: 1px dashed #000;">
                <td style="padding: 4px 0; border: none;">Sisa / Selisih Dana</td>
                <td style="padding: 4px 0; text-align: center; border: none;">:</td>
                <td style="padding: 4px 0; font-weight: bold; border: none; font-size: 15px;">
                    @if($proposalAcc->status_selisih == 'lebih')
                        <span>+Rp {{ number_format($proposalAcc->selisih, 0, ',', '.') }} (Uang Lebih / Surplus)</span>
                    @elseif($proposalAcc->status_selisih == 'kurang')
                        <span>Rp {{ number_format($proposalAcc->selisih, 0, ',', '.') }} (Uang Kurang / Defisit)</span>
                    @else
                        <span>Rp 0 (Sesuai)</span>
                    @endif
                </td>
            </tr>
        </table>
        <div style="margin-top: 8px; border: 1px solid #000; padding: 6px; font-size: 12px; font-weight: bold; background: #fff;">
            @if($proposalAcc->status_selisih == 'lebih')
                📢 Informasi: Terdapat sisa uang belanja sebesar Rp {{ number_format($proposalAcc->selisih, 0, ',', '.') }}. Harap kembalikan sisa dana ini ke kas keuangan Pakuan Mart.
            @elseif($proposalAcc->status_selisih == 'kurang')
                📢 Informasi: Realisasi belanja melebihi dana awal sebesar Rp {{ number_format(abs($proposalAcc->selisih), 0, ',', '.') }} (Defisit). Anggaran belanja kurang.
            @else
                📢 Informasi: Jumlah dana yang dicairkan sama persis dengan total belanja realisasi. Tidak ada sisa atau kekurangan dana.
            @endif
        </div>
    </div>

    <!-- Comparison Items Table -->
    <div class="fw-bold" style="margin-bottom: 8px;">Daftar Perbandingan & Persetujuan Barang:</div>
    <table>
        <thead>
            <tr class="bg-gray">
                <th rowspan="2" class="text-center" style="width: 5%; vertical-align: middle;">No</th>
                <th rowspan="2" class="text-center" style="width: 30%; vertical-align: middle;">Nama Barang</th>
                <th colspan="2" class="text-center" style="width: 16%;">Kuantitas (Qty)</th>
                <th colspan="2" class="text-center" style="width: 24%;">Harga Satuan (Rp)</th>
                <th rowspan="2" class="text-center" style="width: 15%; vertical-align: middle;">Total ACC (Rp)</th>
                <th rowspan="2" class="text-center" style="width: 10%; vertical-align: middle;">Kesesuaian</th>
            </tr>
            <tr class="bg-gray">
                <th class="text-center">Awal</th>
                <th class="text-center">ACC</th>
                <th class="text-center">Awal</th>
                <th class="text-center">ACC</th>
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
                <td class="text-center">{{ $idx + 1 }}</td>
                <td>
                    <strong>{{ $item->nama_barang }}</strong>
                    @if($item->keterangan)
                        <div style="font-size:11px; font-style:italic;">Ket: {{ $item->keterangan }}</div>
                    @endif
                </td>
                <td class="text-center">{{ $item->qty_pengajuan }}</td>
                <td class="text-center fw-bold">{{ $item->qty_acc }}</td>
                <td class="text-right">{{ number_format($item->harga_satuan_pengajuan, 0, ',', '.') }}</td>
                <td class="text-right fw-bold">{{ number_format($item->harga_satuan_acc, 0, ',', '.') }}</td>
                <td class="text-right fw-bold">{{ number_format($item->total_acc, 0, ',', '.') }}</td>
                <td class="text-center">
                    <span class="badge-status">{{ $isDiff ? 'BERBEDA' : 'SESUAI' }}</span>
                </td>
            </tr>
            @endforeach
            <tr class="fw-bold bg-gray">
                <td colspan="6" class="text-center" style="font-size:15px; padding: 8px;">TOTAL NILAI DISETUJUI (ACC)</td>
                <td class="text-right" style="font-size:15px; padding: 8px;">
                    {{ number_format($proposalAcc->total_acc, 0, ',', '.') }}
                </td>
                <td></td>
            </tr>
        </tbody>
    </table>

    @if($proposalAcc->pengajuanProposal && $proposalAcc->pengajuanProposal->photo_attachment)
        <div style="margin-top: 30px; page-break-inside: avoid;">
            <div class="fw-bold" style="text-decoration: underline; margin-bottom: 10px;">LAMPIRAN FOTO DARI PENGAJUAN ASAL:</div>
            <div style="text-align: center;">
                <img src="{{ $proposalAcc->pengajuanProposal->photo_attachment }}" style="max-width: 90%; max-height: 300px; object-fit: contain; border: 1px solid #000; padding: 3px; display: inline-block;">
            </div>
        </div>
    @endif

</body>
</html>
