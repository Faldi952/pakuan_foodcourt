<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Aset Vault - {{ date('d/m/Y') }}</title>
    <style>
        body { font-family: 'Helvetica', Arial, sans-serif; font-size: 10px; color: #333; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 11px; }

        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th { background-color: #f2f2f2; border: 1px solid #000; padding: 5px; text-transform: uppercase; font-size: 9px; }
        td { border: 1px solid #000; padding: 5px; vertical-align: top; word-wrap: break-word; }

        .center { text-align: center; }
        .img-box img { width: 80px; height: 60px; object-fit: cover; border-radius: 3px; border: 1px solid #ddd; }

        .badge { font-weight: bold; font-size: 8px; text-transform: uppercase; }

        .footer { margin-top: 30px; width: 100%; }
        .sig-box { float: right; width: 200px; text-align: center; margin-top: 20px; }

        @media print {
            .no-print { display: none; }
            body { padding: 0; margin: 0; }
            @page { size: A4; margin: 1cm; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h1>Laporan Rekapitulasi Aset Lelang </h1>
        <p><strong>PAKUAN FOOD COURT - ASSET MANAGEMENT SYSTEM</strong></p>
        <p style="font-size: 9px;">Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="25px">No</th>
                <th width="90px">Tenant</th>
                <th>Item & Kategori</th>
                <th width="90px">Foto Aset</th>
                <th width="110px">Harga (Baru/Second)</th>
                <th width="50px">Fisik</th>
                <th width="80px">Status / Buyer</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td><strong>{{ $item->tenant->nama_tenant ?? 'N/A' }}</strong></td>
                <td>
                    <strong>{{ $item->nama_barang }}</strong><br>
                    <small>Kat: {{ $item->kategori ?? '-' }}</small><br>
                    <span style="font-size: 8px; color: #666;">ID: #{{ $item->id }}</span>
                </td>
                <td class="center img-box">
                    @if($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}">
                    @else
                        <span style="color: #ccc; font-style: italic;">No Photo</span>
                    @endif
                </td>
                <td>
                    B: Rp {{ number_format($item->harga_baru, 0, ',', '.') }}<br>
                    S: <strong>Rp {{ number_format($item->harga_second, 0, ',', '.') }}</strong>
                </td>
                <td class="center">
                    <span style="font-size: 11px; font-weight: bold;">{{ $item->kelayakan }}%</span>
                </td>
                <td>
                    <span class="badge">{{ strtoupper($item->status) }}</span>
                    @if($item->pembeli)
                        <br><small>Oleh: {{ $item->pembeli }}</small>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="center">Tidak ada data aset ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="sig-box">
            <p>Bogor, {{ date('d F Y') }}</p>
            <p>Mengetahui,</p>
            <br><br><br>
            <p><strong>( ____________________ )</strong><br>Admin Asset Vault</p>
        </div>
    </div>

    {{-- Tombol bantuan jika print tidak otomatis jalan --}}
    <div class="no-print" style="margin-top: 50px; text-align: center; border-top: 1px dashed #ccc; padding-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #1e293b; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">CETAK ULANG</button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #64748b; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-left: 10px;">TUTUP</button>
    </div>
</body>
</html>
