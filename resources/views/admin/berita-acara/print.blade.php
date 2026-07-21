<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak BA - {{ $ba->no_berita_acara }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; color: #333; margin: 0; padding: 20px; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h1 { margin: 0; font-size: 18pt; text-transform: uppercase; }
        .kop-surat p { margin: 0; font-size: 10pt; }

        .judul-dokumen { text-align: center; text-decoration: underline; font-weight: bold; font-size: 14pt; margin-bottom: 5px; }
        .nomor-dokumen { text-align: center; margin-bottom: 30px; }

        .content { margin-bottom: 30px; }
        .table-info { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-info td { padding: 5px; vertical-align: top; }
        .label { width: 30%; }
        .titik-dua { width: 2%; }

        .keterangan-box { border: 1px solid #ccc; padding: 15px; min-height: 200px; margin-top: 10px; white-space: pre-line; }

        .foto-lampiran { margin-top: 20px; text-align: center; page-break-inside: avoid; }
        .foto-lampiran img { max-width: 300px; border: 1px solid #ddd; padding: 5px; }

        .ttd-container { width: 100%; margin-top: 50px; page-break-inside: avoid; }
        .ttd-table { width: 100%; border-collapse: collapse; }
        .ttd-table td { width: 33.3%; text-align: center; vertical-align: bottom; height: 120px; }

        /* Style Tambahan untuk Status ACC */
        .status-banner {
            text-align: center;
            padding: 10px;
            margin-bottom: 20px;
            border: 2px solid;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-sah { color: green; border-color: green; }
        .status-tidak-sah { color: red; border-color: red; }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <!-- Tombol Kembali (Hilang saat diprint) -->
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.history.back()" style="padding: 10px 20px; cursor: pointer;">← Kembali</button>
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #007bff; color: white; border: none;">Cetak Sekarang</button>
    </div>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h1>PAKUAN FOOD COURT</h1>
        <p>Jl. Pakuan No. 1, Bogor, Jawa Barat</p>
        <p>Telp: (0251) 123456 | Email: info@pakuanfoodcourt.com</p>
    </div>

    <!-- LOGIKA STATUS VALIDASI (REVISI: ACC HARUS SEMUA APPROVED) -->
    <div class="status-banner {{ $ba->final_status ? 'status-sah' : 'status-tidak-sah' }}">
        @if($ba->final_status)
            PENGAJUAN DI-ACC
        @else
            PENGAJUAN TIDAK DI-ACC
        @endif
    </div>

    <!-- JUDUL -->
    <div class="judul-dokumen">BERITA ACARA {{ strtoupper($ba->jenis_berita_acara) }}</div>
    <div class="nomor-dokumen">Nomor: {{ $ba->no_berita_acara }}</div>

    <div class="content">
        <p>Pada hari ini <strong>{{ \Carbon\Carbon::parse($ba->tanggal)->translatedFormat('l') }}</strong>,
        tanggal <strong>{{ \Carbon\Carbon::parse($ba->tanggal)->translatedFormat('d F Y') }}</strong>, telah dibuat berita acara dengan rincian sebagai berikut:</p>

        <table class="table-info">
            <tr>
                <td class="label">Nama Tenant</td>
                <td class="titik-dua">:</td>
                <td><strong>{{ $ba->nama_tenant }}</strong></td>
            </tr>
            <tr>
                <td class="label">Kode Slot / Lokasi</td>
                <td class="titik-dua">:</td>
                <td>{{ $ba->kode_tenant }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Keperluan</td>
                <td class="titik-dua">:</td>
                <td>{{ $ba->jenis_berita_acara }}</td>
            </tr>
        </table>

        <p><strong>Isi Keterangan / Kronologi:</strong></p>
        <div class="keterangan-box">
            {{ $ba->pureKeterangan }}
        </div>

        @if($ba->photoPath)
        <div class="foto-lampiran">
            <p style="text-align: left;"><strong>Lampiran Foto:</strong></p>
            <img src="{{ asset('storage/' . $ba->photoPath) }}" alt="Lampiran">
        </div>
        @endif
    </div>

    <!-- TANDA TANGAN -->
    <div class="ttd-container">
        <p style="text-align: right; margin-right: 50px;">Bogor, {{ date('d F Y') }}</p>
        <table class="ttd-table">
            <tr>
                <td>Dibuat Oleh,<br>(Admin)</td>
                <td>Disetujui Oleh,<br>(MO)</td>
                <td>Diketahui Oleh,<br>(GM)</td>
            </tr>
            <tr>
                <td>
                    <div style="color: blue; font-size: 8pt; border: 1px solid blue; display: inline-block; padding: 2px;">Created by Admin</div>
                    <br><br><br><strong>( ............................ )</strong>
                </td>
                <td>
                    @if($ba->status_mo == 'approved')
                        <div style="color: green; font-size: 8pt; border: 1px solid green; display: inline-block; padding: 2px;">Digitally Approved</div>
                    @else
                        <div style="color: red; font-size: 8pt; border: 1px solid red; display: inline-block; padding: 2px;">BELUM ACC / PENDING</div>
                    @endif
                    <br><br><br><strong>( ............................ )</strong>
                </td>
                <td>
                    @if($ba->status_gm == 'approved')
                        <div style="color: green; font-size: 8pt; border: 1px solid green; display: inline-block; padding: 2px;">Digitally Approved</div>
                    @else
                        <div style="color: red; font-size: 8pt; border: 1px solid red; display: inline-block; padding: 2px;">BELUM ACC / PENDING</div>
                    @endif
                    <br><br><br><strong>( ............................ )</strong>
                </td>
            </tr>
        </table>
    </div>

    <div style="margin-top: 30px; border: 1px dashed #666; padding: 10px; text-align: center; font-size: 9pt;">
        @if($ba->final_status)
            <strong style="color: green;">CATATAN: Berita Acara ini telah melalui proses verifikasi dan dinyatakan VALID oleh manajemen Pakuan Food Court.</strong>
        @else
            <strong style="color: red;">PERINGATAN: Dokumen ini dinyatakan TIDAK SAH sebagai bukti administrasi karena belum disetujui secara lengkap oleh MO dan GM.</strong>
        @endif
    </div>

    <div style="margin-top: 20px; font-size: 8pt; text-align: center; color: #999;">
        Dokumen ini diterbitkan secara otomatis oleh Sistem Manajemen Pakuan Food Court pada {{ date('d/m/Y H:i') }} WIB.
    </div>
</body>
</html>
