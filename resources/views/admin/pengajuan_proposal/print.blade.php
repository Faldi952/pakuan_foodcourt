<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Print Proposal - {{ $pengajuanProposal->subject }}</title>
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
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 5px 8px;
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .fw-bold {
            font-weight: bold;
        }

        .no-border {
            border: none !important;
        }

        .no-border td {
            border: none !important;
            padding: 2px 0;
        }

        .mb-2 {
            margin-bottom: 10px;
        }

        .mb-4 {
            margin-bottom: 20px;
        }

        @media print {
            body {
                padding: 0;
            }

            @page {
                margin: 1cm;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <h1 style="margin-bottom: 4px;">PROPOSAL</h1>
    <div class="text-center" style="font-weight: bold; margin-bottom: 18px; font-size: 13px;">No. Proposal: {{ $pengajuanProposal->display_no_proposal }}</div>

    <!-- Reviewed By Table -->
    <table>
        <tr>
            <td style="width: 55%;">Reviewed by :</td>
            <td class="text-center" style="width: 15%;">DRAFT</td>
            <td class="text-center" style="width: 15%;">ADJS</td>
            <td class="text-center" style="width: 15%;">DCS</td>
        </tr>
        <tr>
            <td style="vertical-align: middle; padding: 5px; min-height: 60px;">
                <div style="display:flex; gap: 12px; flex-wrap: wrap; justify-content: center; align-items: flex-end;">
                    @if (is_array($pengajuanProposal->reviewed_signatures))
                        @foreach ($pengajuanProposal->reviewed_signatures as $sig)
                            @if (isset($sig['signature']) && $sig['signature'])
                                <div style="text-align: center; display: inline-block; min-width: 60px;">
                                    <img src="{{ $sig['signature'] }}"
                                        style="max-height: 40px; max-width: 70px; object-fit: contain; display:block; margin: 0 auto 3px;">
                                    <div
                                        style="font-weight:bold; font-size:10px; border-top: 1px dotted #000; padding-top: 2px;">
                                        {{ $sig['name'] ?? '' }}</div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            </td>
            <td class="text-center" style="vertical-align: bottom; padding: 5px;">
                @if ($pengajuanProposal->signature_draft)
                    <img src="{{ $pengajuanProposal->signature_draft }}"
                        style="max-height: 45px; max-width: 90px; display:block; margin: 0 auto 5px; object-fit: contain;">
                @endif
                <div style="font-weight:bold; font-size:12px;">{{ $pengajuanProposal->reviewed_by_draft }}</div>
            </td>
            <td class="text-center" style="vertical-align: bottom; padding: 5px;">
                @if ($pengajuanProposal->signature_adjs)
                    <img src="{{ $pengajuanProposal->signature_adjs }}"
                        style="max-height: 45px; max-width: 90px; display:block; margin: 0 auto 5px; object-fit: contain;">
                @endif
                <div style="font-weight:bold; font-size:12px;">{{ $pengajuanProposal->reviewed_by_adjs }}</div>
            </td>
            <td class="text-center" style="vertical-align: bottom; padding: 5px;">
                @if ($pengajuanProposal->signature_dcs)
                    <img src="{{ $pengajuanProposal->signature_dcs }}"
                        style="max-height: 45px; max-width: 90px; display:block; margin: 0 auto 5px; object-fit: contain;">
                @endif
                <div style="font-weight:bold; font-size:12px;">{{ $pengajuanProposal->reviewed_by_dcs }}</div>
            </td>
        </tr>
    </table>

    <!-- Drafter Table -->
    <table>
        <tr>
            <td class="text-center" style="width: 15%;">Drafter</td>
            <td class="text-center" style="width: 18%;">{{ $pengajuanProposal->drafter }}</td>
            <td class="text-center" style="width: 15%;">Section</td>
            <td class="text-center" style="width: 18%;">{{ $pengajuanProposal->section }}</td>
            <td class="text-center" style="width: 15%;">Date</td>
            <td class="text-center" style="width: 19%;">{{ $pengajuanProposal->date }}</td>
        </tr>
    </table>

    <div class="mb-2">
        <span class="fw-bold">SUBJECT : </span> {{ $pengajuanProposal->subject }}
    </div>

    <div class="mb-2">
        <div class="fw-bold">Latar Belakang :</div>
        <div style="padding-left: 15px; white-space: pre-wrap;">{{ $pengajuanProposal->latar_belakang }}</div>
    </div>

    <div class="mb-4">
        <div class="fw-bold">Tujuan :</div>
        <div style="padding-left: 15px; white-space: pre-wrap;">{{ $pengajuanProposal->tujuan }}</div>
    </div>

    <div class="mb-2">
        <div class="fw-bold">Detail:</div>
        <table>
            <thead>
                <tr>
                    <th class="text-center" style="width: 5%;">No</th>
                    <th class="text-center" style="width: 30%;">Nama Barang</th>
                    <th class="text-center" style="width: 10%;">Jumlah</th>
                    <th class="text-center" style="width: 20%;">Harga Satuan</th>
                    <th class="text-center" style="width: 20%;">Total</th>
                    <th class="text-center" style="width: 15%;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $grandTotal = 0;
                    $itemsWithEvidence = $pengajuanProposal->items->filter(fn($i) => !empty($i->foto_rusak) || !empty($i->foto_beli) || !empty($i->foto))->values();
                @endphp
                @foreach($pengajuanProposal->items as $idx => $item)
                @php $grandTotal += $item->total; @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>
                        {{ $item->nama_barang }}
                        @if($item->foto_rusak || $item->foto_beli || $item->foto)
                            <span style="font-size: 10px; font-style: italic; color: #444; font-weight: normal; white-space: nowrap;">
                                [Foto: {{ $item->foto_rusak ? 'Rusak' : '' }}{{ ($item->foto_rusak && $item->foto_beli) ? ' & ' : '' }}{{ $item->foto_beli ? 'Target Beli' : ($item->foto ? 'Bukti' : '') }}]
                            </span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->jumlah }}</td>
                    <td class="text-right">{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->total, 0, ',', '.') }}</td>
                    <td>{{ $item->keterangan }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="text-center fw-bold">JUMLAH</td>
                    <td class="text-right fw-bold">{{ number_format($grandTotal, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="margin-bottom: 15px;">
        <span class="fw-bold">Effective Periode: </span> {{ $pengajuanProposal->effective_periode }}
    </div>

    @if($itemsWithEvidence->count() > 0)
        <div style="margin-top: 15px; border-top: 1px dashed #000; padding-top: 10px; page-break-inside: avoid;">
            <div class="fw-bold" style="text-decoration: underline; margin-bottom: 8px; font-size: 12px; text-transform: uppercase;">
                Lampiran Foto Bukti (Rusak vs Rencana Beli):
            </div>

            <table style="width: 100%; border-collapse: collapse; font-size: 11px; margin-bottom: 10px;">
                <thead>
                    <tr style="background: #f4f4f4;">
                        <th class="text-center" style="width: 5%; border: 1px solid #000; padding: 4px;">No</th>
                        <th style="width: 31%; border: 1px solid #000; padding: 4px;">Nama Barang & Keterangan</th>
                        <th class="text-center" style="width: 32%; border: 1px solid #000; padding: 4px; color: #b91c1c;">Foto Kondisi Rusak</th>
                        <th class="text-center" style="width: 32%; border: 1px solid #000; padding: 4px; color: #15803d;">Foto Rencana Beli Baru</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($itemsWithEvidence as $pIdx => $pItem)
                        <tr style="page-break-inside: avoid;">
                            <td class="text-center" style="border: 1px solid #000; padding: 4px; vertical-align: middle;">{{ $pIdx + 1 }}</td>
                            <td style="border: 1px solid #000; padding: 4px; vertical-align: top;">
                                <div style="font-weight: bold;">{{ $pItem->nama_barang }}</div>
                                <div style="font-size: 10px; color: #555;">Qty: {{ $pItem->jumlah }} unit</div>
                                @if($pItem->keterangan)
                                    <div style="font-size: 10px; color: #444; font-style: italic; margin-top: 2px;">Ket: {{ $pItem->keterangan }}</div>
                                @endif
                            </td>
                            <!-- Foto Rusak -->
                            <td class="text-center" style="border: 1px solid #000; padding: 4px; vertical-align: middle;">
                                @if($pItem->foto_rusak)
                                    <div style="max-height: 85px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                        <img src="{{ $pItem->foto_rusak }}" style="max-height: 80px; max-width: 140px; object-fit: contain; border: 1px solid #ccc; padding: 2px; display: inline-block;">
                                    </div>
                                    <div style="font-size: 9px; color: #b91c1c; font-weight: bold; margin-top: 2px;">[Kondisi Rusak]</div>
                                @else
                                    <span style="color: #999; font-size: 10px;">- Tidak Ada -</span>
                                @endif
                            </td>
                            <!-- Foto Beli -->
                            <td class="text-center" style="border: 1px solid #000; padding: 4px; vertical-align: middle;">
                                @php $fotoBeli = $pItem->foto_beli ?? $pItem->foto; @endphp
                                @if($fotoBeli)
                                    <div style="max-height: 85px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                        <img src="{{ $fotoBeli }}" style="max-height: 80px; max-width: 140px; object-fit: contain; border: 1px solid #ccc; padding: 2px; display: inline-block;">
                                    </div>
                                    <div style="font-size: 9px; color: #15803d; font-weight: bold; margin-top: 2px;">[Target Beli Baru]</div>
                                @else
                                    <span style="color: #999; font-size: 10px;">- Tidak Ada -</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($pengajuanProposal->photo_attachment)
        <div style="margin-top: 15px; border-top: 1px dashed #000; padding-top: 8px; page-break-inside: avoid;">
            <div class="fw-bold" style="text-decoration: underline; margin-bottom: 6px; font-size: 11px; text-transform: uppercase;">LAMPIRAN DOKUMEN / FOTO UMUM:</div>
            <div style="text-align: center;">
                <img src="{{ $pengajuanProposal->photo_attachment }}" style="max-width: 100%; max-height: 160px; object-fit: contain; border: 1px solid #000; padding: 2px; display: inline-block;">
            </div>
        </div>
    @endif

</body>

</html>
