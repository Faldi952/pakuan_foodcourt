<!DOCTYPE html>
<html>
<head>
    <title>Invoice {{ $invoice->nama_tenant }} Periode {{ \Carbon\Carbon::createFromDate(null, $invoice->bulan)->translatedFormat('F') }} {{ $invoice->tahun }}</title>
    <style>
        /* ========================================= */
        /* 1. SETUP HALAMAN */
        /* ========================================= */
        @page {
            margin: 0px;
        }

        body {
            font-family: sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }

        /* Kop Surat - Hanya di Halaman 1 */
        .kop-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .kop-background img {
            width: 100%;
            height: 100%;
        }

        /* 2. CONTAINER */
        .container {
            padding-top: 170px;
            padding-left: 50px;
            padding-right: 50px;
            padding-bottom: 50px;
        }

        /* 3. STYLE LAINNYA */
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            color: #4c1d95;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .info-table { width: 100%; margin-bottom: 20px; font-size: 13px; }
        .info-table td { padding: 5px; vertical-align: top; }

        .tagihan-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
        .tagihan-table th, .tagihan-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .tagihan-table th { background-color: #f3e8ff; color: #4c1d95; }

        .total { font-weight: bold; background-color: #fafafa; }

        .arrears-box {
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            page-break-inside: avoid;
        }

        .arrears-header {
            color: #9f1239; font-weight: bold; font-size: 12px;
            text-transform: uppercase; margin-bottom: 10px;
            border-bottom: 1px solid #fecdd3; padding-bottom: 5px;
        }

        .arrears-table { width: 100%; font-size: 11px; border-collapse: collapse; }
        .arrears-table th { text-align: left; color: #9f1239; padding: 4px; }
        .arrears-table td { color: #881337; padding: 4px; border-bottom: 1px dashed #fecdd3; }

        /* Stempel Status */
        .lunas {
            color: #166534; font-weight: bold; border: 3px solid #166534;
            padding: 5px 15px; display: inline-block; transform: rotate(-10deg);
            font-size: 14px; border-radius: 8px; opacity: 0.9;
        }

        .belum-lunas {
            color: #b91c1c; font-weight: bold; border: 3px solid #b91c1c;
            padding: 5px 15px; display: inline-block; transform: rotate(-10deg);
            font-size: 14px; border-radius: 8px; opacity: 0.9;
        }

        .signature-container { margin-top: 40px; width: 100%; page-break-inside: avoid; }
        .signature-box { float: right; width: 200px; text-align: center; }
        .signature-img { height: 70px; margin-bottom: 5px; }

        .simulation-header { margin-top: 25px; color: #4c1d95; font-size: 14px; font-weight: bold; text-transform: uppercase; }
        .simulation-wrapper { page-break-inside: avoid; margin-bottom: 20px; }
    </style>
</head>
<body>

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
                
                // Fallback to exactly what was there before
                return public_path($filename);
            }
        }
    @endphp

    <!-- KOP SURAT HANYA DI HALAMAN 1 -->
    <div class="kop-background">
        <img src="{{ getHpanelImage('images/kop-surat.jpeg') }}">
    </div>

    <div class="container">

        <div class="header">
            <h2>INVOICE TAGIHAN SEWA</h2>
            <p style="margin-top:5px; color:#666;">
                Periode: {{ \Carbon\Carbon::createFromDate(null, $invoice->bulan)->translatedFormat('F') }} {{ $invoice->tahun }}
            </p>
        </div>

        <table class="info-table">
            <tr>
                <td width="60%">
                    <strong>Kepada Yth:</strong><br>
                    <span style="font-size: 16px; font-weight: bold;">{{ $invoice->nama_tenant }}</span><br>
                    <span style="font-size: 12px; color: #555;">
                        (Bpk/Ibu {{ $invoice->tenantMasuk->nama_pemilik ?? '-' }})
                    </span><br>
                    Kode Tenant: {{ $invoice->kode_tenant }}<br>
                    No. HP: {{ $invoice->tenantMasuk->no_whatsapp ?? '-' }}
                </td>
                <td width="40%" style="text-align: right;">
                    <strong>No. Invoice:</strong> {{ $invoice->kode_invoice }}<br>
                    <strong>Tanggal:</strong> {{ date('d-m-Y') }}<br>
                    @if($invoice->status != 'paid')
                        <strong style="color: #b91c1c;">Jatuh Tempo: {{ \Carbon\Carbon::parse($invoice->tanggal_jatuh_tempo)->format('d-m-Y') }}</strong><br>
                    @else
                        <strong>Jatuh Tempo:</strong> {{ \Carbon\Carbon::parse($invoice->tanggal_jatuh_tempo)->format('d-m-Y') }}<br>
                    @endif
                    <br><br>
                    @if($invoice->status == 'paid')
                        <span class="lunas">LUNAS</span>
                    @else
                        <span class="belum-lunas">BELUM LUNAS</span>
                    @endif
                </td>
            </tr>
        </table>

        @php
            /**
             * LOGIKA PERHITUNGAN SISA TAGIHAN
             * Sisa = Jumlah Tagihan - Total yang sudah pernah dibayar untuk invoice ini
             */
            $dibayarBulanIni = \App\Models\Pembayaran::where('invoice_id', $invoice->id)->sum('jumlah_dibayar');
            $sisaTagihanBulanIni = $invoice->jumlah_tagihan - $dibayarBulanIni;

            // MENGAMBIL DATA TUNGGAKAN LAIN (Sisa dari invoice sebelumnya)
            $tunggakanLainRaw = \App\Models\Invoice::where('tenant_masuk_id', $invoice->tenant_masuk_id)
                            ->where('id', '!=', $invoice->id)
                            ->whereIn('status', ['unpaid', 'partial'])
                            ->get();

            $totalTunggakanLain = 0;
            $listTunggakanFix = [];

            foreach($tunggakanLainRaw as $invLain) {
                $pembayaranInvLain = \App\Models\Pembayaran::where('invoice_id', $invLain->id)->sum('jumlah_dibayar');
                $sisaReal = $invLain->jumlah_tagihan - $pembayaranInvLain;

                if($sisaReal > 0) {
                    $totalTunggakanLain += $sisaReal;
                    $listTunggakanFix[] = [
                        'kode' => $invLain->kode_invoice,
                        'periode' => \Carbon\Carbon::createFromDate(null, $invLain->bulan)->translatedFormat('F') . ' ' . $invLain->tahun,
                        'sisa' => $sisaReal
                    ];
                }
            }

            $totalKeseluruhan = $sisaTagihanBulanIni + $totalTunggakanLain;

            // Pastikan nilai pembagi minimal 1 untuk menghindari Division by zero
            $reqHari = (int)request('jml_hari');
            $reqMinggu = (int)request('jml_minggu');
            $reqBulan = (int)request('jml_bulan');

            $jmlHari = $reqHari > 0 ? $reqHari : 1;
            $jmlMinggu = $reqMinggu > 0 ? $reqMinggu : 1;
            $jmlBulan = $reqBulan > 0 ? $reqBulan : 1;
        @endphp

        <!-- TAGIHAN UTAMA -->
        <table class="tagihan-table">
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th style="text-align: right;">Sisa Tagihan (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Biaya Sewa ({{ ucfirst($invoice->periode) }})</td>
                    <td style="text-align: right;">{{ number_format($sisaTagihanBulanIni, 0, ',', '.') }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td class="total" style="text-align: right;">TAGIHAN BULAN INI</td>
                    <td class="total" style="text-align: right; font-size: 14px; color: #4c1d95;">
                        Rp {{ number_format($sisaTagihanBulanIni, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- INFO TUNGGAKAN -->
        @if($totalTunggakanLain > 0)
        <div class="arrears-box">
            <div class="arrears-header">INFORMASI KEKURANGAN PEMBAYARAN (OUTSTANDING)</div>
            <table class="arrears-table">
                <thead>
                    <tr>
                        <th width="5%">No.</th>
                        <th width="30%">No. Invoice</th>
                        <th width="35%">Periode</th>
                        <th width="30%" style="text-align: right;">Sisa Tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($listTunggakanFix as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['kode'] }}</td>
                        <td>{{ $item['periode'] }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item['sisa'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 10px; text-align: right; font-weight: bold; color: #9f1239; font-size: 13px;">
                TOTAL TUNGGAKAN: Rp {{ number_format($totalTunggakanLain, 0, ',', '.') }}
            </div>
        </div>

        <table class="tagihan-table" style="margin-top: 10px; page-break-inside: avoid;">
            <tr>
                <td style="text-align: right; background-color: #4c1d95; color: white; font-weight: bold;">TOTAL KESELURUHAN YANG HARUS DIBAYAR</td>
                <td style="text-align: right; font-size: 16px; color: #4c1d95; border: 2px solid #4c1d95; font-weight: bold;">
                    Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}
                </td>
            </tr>
        </table>
        @endif

        <!-- SIMULASI PEMBAYARAN -->
        <div class="simulation-wrapper">
            <div class="simulation-header">Simulasi Opsi Pembayaran (Estimasi)</div>
            <table class="tagihan-table">
                <thead>
                    <tr>
                        <th width="40%">Opsi Pembayaran</th>
                        <th width="20%" style="text-align: center;">Frekuensi</th>
                        <th width="40%" style="text-align: right;">Estimasi Bayar / Periode</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pembayaran per Hari</td>
                        <td style="text-align: center;">{{ $jmlHari }} Hari</td>
                        <td style="text-align: right; font-weight: bold;">Rp {{ number_format($totalKeseluruhan / $jmlHari, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Pembayaran per Minggu</td>
                        <td style="text-align: center;">{{ $jmlMinggu }} Minggu</td>
                        <td style="text-align: right; font-weight: bold;">Rp {{ number_format($totalKeseluruhan / $jmlMinggu, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Pembayaran per Bulan</td>
                        <td style="text-align: center;">{{ $jmlBulan }} Bulan</td>
                        <td style="text-align: right; font-weight: bold;">Rp {{ number_format($totalKeseluruhan / $jmlBulan, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="catatan-kaki" style="margin-top: 30px; font-size: 11px; color: #555; border-top: 1px dashed #ccc; padding-top: 10px;">
            <p><strong>Catatan Penting:</strong></p>
            <ul>
                <li>Pembayaran harap dilakukan dengan transfer ke rekening resmi PT Pakuan Karya Mandiri BANK MANDIRI 1330000877878.</li>
                <li>Mohon lakukan pembayaran sebelum tanggal jatuh tempo.</li>
            </ul>
        </div>

        <div class="signature-container">
            <div class="signature-box">
                <p style="font-size: 12px; margin-bottom: 5px;">Hormat Kami,</p>
                <img src="{{ getHpanelImage('images/ttd.png') }}" class="signature-img">
                <br>
                <p style="margin: 0; font-size: 13px; font-weight: bold; text-decoration: underline;">Faldi Suhandani</p>
                <p style="margin: 0; font-size: 11px;">SPV FC&PM</p>
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>
</body>
</html>
