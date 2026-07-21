<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwintansi {{ $pembayaran->nama_tenant }} - {{ $pembayaran->kode_pembayaran }}</title>
    @php
        if (!function_exists('getHpanelImage')) {
            function getHpanelImage($filename) {
                $paths = [
                    public_path($filename),
                    base_path('../public_html/' . $filename),
                    base_path('public_html/' . $filename),
                    base_path('../../public_html/' . $filename)
                ];
                
                if (isset($_SERVER['DOCUMENT_ROOT'])) {
                    $paths[] = $_SERVER['DOCUMENT_ROOT'] . '/' . $filename;
                }

                foreach ($paths as $path) {
                    if (file_exists($path)) {
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        return 'data:image/' . $type . ';base64,' . base64_encode($data);
                    }
                }
                
                return public_path($filename);
            }
        }
    @endphp
    <style>
        /* ========================================= */
        /* KONFIGURASI BACKGROUND (KOP SURAT) */
        /* ========================================= */
        @page {
            margin: 0px;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            font-size: 13px;
            line-height: 1.4;
            margin: 0;
            padding: 0;

            /* Memasang Gambar Background */
            background-image: url("{{ getHpanelImage('images/kop-surat.jpeg') }}");
            background-position: top center;
            background-repeat: no-repeat;
            background-size: 100% 100%; /* Memaksa gambar memenuhi kertas A4 */
        }

        /* Container Utama */
        .container {
            /* PENTING: Padding Top digedein biar teks ga nimpa Logo di atas */
            padding-top: 150px;
            padding-left: 50px;
            padding-right: 50px;
            padding-bottom: 50px; /* Biar ga nimpa footer hijau di bawah */
            position: relative;
        }

        /* Judul Kuitansi (Digeser ke Kanan) */
        .header-title-section {
            width: 100%;
            text-align: right;
            margin-bottom: 20px;
        }

        .receipt-label {
            font-size: 24px;
            font-weight: 800;
            color: #5b21b6; /* Ungu gelap (Menyesuaikan logo Pakuan) */
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .receipt-no {
            font-size: 14px;
            color: #64748b;
            font-weight: bold;
        }

        /* Divider Tipis */
        .divider {
            border-bottom: 2px solid #e2e8f0;
            margin: 10px 0 25px 0;
        }

        /* Info Section */
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-label {
            width: 140px;
            color: #64748b;
            font-weight: bold;
            vertical-align: top;
            padding-bottom: 8px;
        }
        .info-value {
            color: #1e293b;
            font-weight: 600;
            vertical-align: top;
            padding-bottom: 8px;
        }

        /* Payment Amount Box */
        .amount-container {
            background-color: #f3e8ff; /* Ungu Muda sekali (matching logo) */
            border: 1px solid #d8b4fe; /* Border Ungu */
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
            position: relative;
            z-index: 10;
        }

        .amount-label {
            font-size: 12px;
            color: #6b21a8; /* Ungu Tua */
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .amount-value {
            font-size: 30px;
            font-weight: 800;
            color: #3b0764; /* Ungu Sangat Tua */
        }

        .amount-terbilang {
            font-style: italic;
            color: #6b7280;
            font-size: 12px;
            margin-top: 5px;
            border-top: 1px dashed #d8b4fe;
            padding-top: 5px;
            display: inline-block;
        }

        /* Arrears / Tunggakan Section */
        .arrears-box {
            background-color: #fff1f2; /* Merah Muda sekali */
            border: 1px solid #fecdd3;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }

        .arrears-header {
            color: #9f1239;
            font-weight: bold;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 10px;
            border-bottom: 1px solid #fecdd3;
            padding-bottom: 5px;
        }

        .arrears-table {
            width: 100%;
            font-size: 11px;
        }

        .arrears-table th {
            text-align: left;
            color: #9f1239;
            padding: 4px;
        }

        .arrears-table td {
            color: #881337;
            padding: 4px;
            border-bottom: 1px dashed #fecdd3;
        }

        .no-arrears {
            margin-top: 20px;
            padding: 15px;
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            color: #166534;
            font-weight: bold;
            text-align: center;
            font-size: 12px;
        }

        /* Footer TTD */
        .footer-section {
            margin-top: 40px;
            width: 100%;
        }

        .signature-box {
            float: right;
            width: 200px;
            text-align: center;
        }

        .signature-line {
            border-bottom: 2px solid #cbd5e1;
            margin-top: 70px;
            margin-bottom: 5px;
        }

        .footer-note {
            position: absolute;
            bottom: 40px; /* Diatur agak tinggi biar ga kena garis footer gambar */
            left: 50px;
            font-size: 10px;
            color: #94a3b8;
            font-style: italic;
        }

        /* Watermark LUNAS */
        .watermark {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-20deg);
            font-size: 80px;
            font-weight: 900;
            text-transform: uppercase;
            color: rgba(34, 197, 94, 0.2); /* Hijau Transparan */
            border: 5px solid rgba(34, 197, 94, 0.2);
            padding: 0px 30px;
            border-radius: 12px;
            z-index: 9999;
            white-space: nowrap;
        }

        /* Watermark BELUM LUNAS */
        .watermark-unpaid {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-20deg);
            font-size: 60px;
            font-weight: 900;
            text-transform: uppercase;
            color: rgba(220, 38, 38, 0.15); /* Merah Transparan */
            border: 5px solid rgba(220, 38, 38, 0.15);
            padding: 0px 30px;
            border-radius: 12px;
            z-index: 9999;
            white-space: nowrap;
        }
    </style>
</head>
<body>

    <div class="container">

        <!-- LOGIKA WATERMARK -->
        @if($pembayaran->invoice->status == 'paid')
            <div class="watermark">LUNAS</div>
        @else
            <div class="watermark-unpaid">BELUM LUNAS</div>
        @endif

        <!-- HEADER SECTION (Hanya Judul Kuitansi, PT & Alamat sudah di Background) -->
        <div class="header-title-section">
            <div class="receipt-label">KWINTANSI PEMBAYARAN</div>
            <div class="receipt-no">NO. DOKUMEN: {{ $pembayaran->kode_pembayaran }}</div>
            <div class="receipt-no">TANGGAL: {{ \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->translatedFormat('d F Y') }}</div>
        </div>

        <div class="divider"></div>

        <!-- INFO TENANT -->
        <table class="info-table">
            <tr>
                <td class="info-label">Diterima Dari</td>
                <td class="info-value">
                    {{ $pembayaran->nama_tenant }}
                    <span style="color:#64748b; font-weight:normal;">({{ $pembayaran->kode_tenant }})</span>
                </td>
            </tr>
            <tr>
                <td class="info-label">Untuk Pembayaran</td>
                <td class="info-value">
                    Tagihan Invoice: <strong>{{ $pembayaran->invoice->kode_invoice ?? '-' }}</strong><br>
                    <span style="font-weight: normal; font-size: 12px; color: #475569;">
                        Periode: {{ $pembayaran->invoice->bulan ?? '-' }} {{ $pembayaran->invoice->tahun ?? '-' }}
                    </span>
                    @if($pembayaran->invoice->status != 'paid')
                        <span style="background-color: #fee2e2; color: #b91c1c; font-size: 10px; padding: 2px 6px; border-radius: 4px; font-weight: bold; margin-left: 5px;">
                            (STATUS: BELUM LUNAS)
                        </span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="info-label">Metode Bayar</td>
                <td class="info-value" style="text-transform: capitalize;">
                    {{ $pembayaran->metode_pembayaran }}
                </td>
            </tr>
            <tr>
                <td class="info-label">Catatan</td>
                <td class="info-value" style="font-style: italic; font-weight: normal;">
                    {{ $pembayaran->keterangan ?? '-' }}
                </td>
            </tr>
        </table>

        <!-- KOTAK NOMINAL (Warna disesuaikan Ungu agar senada dengan Logo PT) -->
        <div class="amount-container">
            <div class="amount-label">Jumlah Pembayaran</div>
            <div class="amount-value">Rp {{ number_format($pembayaran->jumlah_dibayar, 0, ',', '.') }}</div>
            <div class="amount-terbilang">
                " {{ ucwords($terbilang) }} Rupiah "
            </div>
        </div>

        <!-- INFO TUNGGAKAN -->
        @if(isset($totalTunggakan) && $totalTunggakan > 0)
            <div class="arrears-box">
                <div class="arrears-header">
                    ⚠️ Informasi Kekurangan Pembayaran (Outstanding)
                </div>
                <table class="arrears-table" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="10%">No.</th>
                            <th width="50%">Periode Invoice</th>
                            <th width="40%" class="text-right">Sisa Tagihan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($listTunggakan as $index => $tunggakan)
                        <tr>
                            <td>{{ $index + 1 }}.</td>
                            <td>Bulan {{ $tunggakan['periode'] }}</td>
                            <td class="text-right">Rp {{ number_format($tunggakan['sisa'], 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="2" style="text-align: right; padding-top: 10px; font-weight: bold; color: #9f1239; border-bottom: none;">TOTAL KEKURANGAN:</td>
                            <td style="text-align: right; padding-top: 10px; font-weight: bold; color: #be123c; font-size: 13px; border-bottom: none;">
                                Rp {{ number_format($totalTunggakan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            @if($pembayaran->invoice->status == 'paid')
                <div class="no-arrears">
                    ✓ TERIMA KASIH! Seluruh tagihan Anda telah lunas.
                </div>
            @endif
        @endif

        <!-- FOOTER TANDA TANGAN -->
        <div class="footer-section">
            <div class="signature-box">
                <div style="font-size: 12px; color: #64748b;">Bogor, {{ date('d F Y') }}</div>
                <div style="font-weight: bold; color: #1e293b; margin-top: 5px;">Bagian Keuangan</div>

                <div style="height: 60px;"></div>

                <div class="signature-line"></div>
                <!-- Nama PT di bawah TTD agar resmi -->
                <div style="font-size: 11px; font-weight:bold; color: #5b21b6;">PT. PAKUAN KARYA MANDIRI</div>
            </div>
        </div>

        <div class="footer-note">
            Dicetak otomatis pada {{ now()->format('d/m/Y H:i') }}
        </div>

    </div>
</body>
</html>
