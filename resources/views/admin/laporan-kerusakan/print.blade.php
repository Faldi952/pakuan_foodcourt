<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Laporan Kerusakan - Pakuan Food Court</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; line-height: 1.4; padding: 10px; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #333; padding-bottom: 10px; }
        .header h1 { margin: 0; text-transform: uppercase; font-size: 18px; color: #000; }
        .header p { margin: 2px 0; color: #555; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; table-layout: fixed; }
        th { background-color: #f8f9fa; color: #000; padding: 8px; border: 1px solid #999; text-transform: uppercase; font-size: 10px; }
        td { padding: 8px; border: 1px solid #999; vertical-align: top; word-wrap: break-word; }

        .img-box { text-align: center; background: #fdfdfd; }
        /* Ukuran Foto yang pas untuk kertas A4 */
        .img-box img {
            width: 100%;
            max-width: 110px;
            height: 80px;
            object-fit: cover;
            border: 1px solid #eee;
            border-radius: 4px;
            display: block;
            margin: 0 auto;
        }

        .status-badge { font-weight: bold; text-transform: uppercase; font-size: 8px; padding: 2px 4px; border: 1px solid #ddd; display: inline-block; margin-top: 5px; }
        .footer { margin-top: 40px; }
        .signature-wrapper { width: 100%; }
        .signature-box { float: right; width: 200px; text-align: center; }

        /* Pengaturan saat diprint */
        @media print {
            .no-print { display: none; }
            body { padding: 0; margin: 0; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; page-break-after: auto; }
            thead { display: table-header-group; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Monitoring Kerusakan Fasilitas</h1>
        @if($status)
            <p style="text-transform: uppercase; font-weight: bold; color: #4f46e5; margin-top: 5px;">
                Status: {{ str_replace('_', ' ', $status) }}
            </p>
        @endif
        <p><strong>PAKUAN FOOD COURT</strong></p>
        <p style="font-size: 10px;">Dicetak otomatis oleh sistem pada: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30px">No</th>
                <th width="85px">Kode / Tgl</th>
                <th>Item & Lokasi</th>
                <th width="125px">Foto Sebelum</th>
                <th width="125px">Foto Sesudah</th>
                <th width="180px">Solusi & Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kerusakans as $item)
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td style="text-align: center;">
                    <strong>{{ $item->kode_laporan }}</strong><br>
                    {{ $item->tanggal_rusak->format('d/m/Y') }}
                </td>
                <td>
                    <strong>{{ $item->nama_kerusakan }}</strong><br>
                    <small>Lokasi: {{ $item->lokasi_kerusakan }}</small>
                </td>
                <td class="img-box">
                    @if($item->foto_sebelum_path)
                        <!-- Menggunakan asset() agar browser bisa mendownload gambar melalui URL -->
                        <img src="{{ asset('storage/' . $item->foto_sebelum_path) }}" alt="Sebelum">
                    @else
                        <span style="color: #ccc; font-style: italic; font-size: 9px;">Tidak ada foto</span>
                    @endif
                </td>
                <td class="img-box">
                    @if($item->foto_setelah_path)
                        <img src="{{ asset('storage/' . $item->foto_setelah_path) }}" alt="Sesudah">
                    @else
                        <span style="color: #ccc; font-style: italic; font-size: 9px;">Belum selesai</span>
                    @endif
                </td>
                <td>
                    <strong>Solusi:</strong> {{ $item->solusi ?? '-' }}<br>
                    <div class="status-badge">
                        {{ str_replace('_', ' ', strtoupper($item->status_proses)) }}
                    </div>
                    @if($item->lama_pengerjaan_hari)
                        <br><small>Selesai: {{ $item->tanggal_pengerjaan->format('d/m/Y') }} ({{ $item->lama_pengerjaan_hari }} Hari)</small>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-wrapper">
            <div class="signature-box">
                <p>Bogor, {{ date('d F Y') }}</p>
                <p>Mengetahui,</p>
                <br><br><br>
                <p><strong>( ____________________ )</strong><br>SPV FC,PM&PDC</p>
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>

    <!-- Tombol bantuan untuk layar, tidak muncul saat print -->
    <div class="no-print" style="margin-top: 30px; text-align: center; padding: 20px; background: #eee; border-radius: 10px;">
        <p style="margin-bottom: 15px; font-weight: bold;">Tampilan di atas adalah Preview Cetak.</p>
        <button onclick="window.print()" style="padding: 10px 25px; cursor: pointer; background: #4f46e5; color: white; border: none; border-radius: 5px; font-weight: bold;">CETAK SEKARANG</button>
        <button onclick="window.close()" style="padding: 10px 25px; cursor: pointer; background: #999; color: white; border: none; border-radius: 5px; font-weight: bold; margin-left: 10px;">TUTUP</button>
    </div>
</body>
</html>
