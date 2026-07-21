<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Surat - {{ $surat->nomor_surat }}</title>
    <style>
        /* 1. SETTING KERTAS A4 */
        @page {
            size: A4;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", Times, serif;
            background-color: #fff;
        }

        /* 2. WRAPPER UTAMA DENGAN BACKGROUND KOP FULL PAGE */
        .page-wrapper {
            width: 210mm;
            height: 297mm;
            position: relative;
            background-image: url("{{ asset('images/kop-surat.jpeg') }}");
            background-size: contain; /* Mengikuti ukuran kertas */
            background-repeat: no-repeat;
            background-position: center;
            /* Pastikan background muncul saat di-print */
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* 3. AREA KONTEN (Diberi jarak agar tidak menabrak gambar kop di atas & footer di bawah) */
        .content-area {
            position: absolute;
            top: 4.5cm;     /* Jarak dari atas (menyesuaikan area kosong kop) */
            left: 2.5cm;    /* Margin kiri */
            right: 2.5cm;   /* Margin kanan */
            bottom: 3cm;    /* Jarak dari bawah agar tidak menabrak footer ungu/hijau */
            display: block;
        }

        /* 4. TATA LETAK TEKS SURAT */
        .info-surat {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
            font-size: 12pt;
        }

        .tujuan-surat {
            margin-bottom: 25px;
            font-size: 12pt;
        }

        .isi-surat {
            text-align: justify;
            line-height: 1.5;
            font-size: 12pt;
        }

        .indentasi {
            text-indent: 45px;
            margin-bottom: 15px;
        }

        /* TANDA TANGAN */
        .footer-ttd {
            margin-top: 40px;
            width: 100%;
        }

        .box-ttd {
            float: right;
            width: 250px;
            text-align: center;
        }

        .jarak-ttd {
            height: 70px;
        }

        /* TOMBOL LAYAR */
        .no-print {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #6366f1;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            z-index: 999;
        }

        @media print {
            .no-print { display: none; }
            }
                    .page-wrapper {
                page-break-after: always;
            }

            .page-wrapper:last-child {
                page-break-after: auto;
            }

    </style>
</head>
<body>

    <button onclick="window.print()" class="no-print">🖨️ Cetak Sekarang</button>

    <div class="page-wrapper">
        <div class="content-area">

            <!-- NOMOR, LAMPIRAN, HAL -->
            <table class="info-surat">
                <tr>
                    <td width="15%">Nomor</td>
                    <td>: {{ $surat->nomor_surat }}</td>
                    <td align="right">Bogor, {{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Perihal</td>
                    <td>: <strong>{{ $surat->perihal }}</strong></td>
                    <td></td>
                </tr>
            </table>

            <!-- PENERIMA -->
            <div class="tujuan-surat">
                Kepada Yth,<br>
                <strong>{{ $surat->tujuan }}</strong><br>
                Di Tempat
            </div>

            <!-- ISI -->
            <div class="isi-surat">
                <p>Dengan hormat,</p>
                <div class="indentasi">
                    {!! nl2br(e($surat->isi_surat)) !!}
                </div>
                
                @if($surat->tampilkan_piutang && isset($piutang))
                <div style="margin-top: 15px; margin-bottom: 15px; padding: 10px; border: 1px dashed #000;">
                    <strong>Informasi Tambahan:</strong><br>
                    Terdapat sisa kewajiban / piutang yang belum terselesaikan sebesar: <br>
                    <span style="font-size: 14pt; font-weight: bold; color: #d32f2f;">Rp {{ number_format($piutang, 0, ',', '.') }}</span>
                </div>
                @endif
                
                <p>Demikian surat ini kami sampaikan. Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.</p>
            </div>

            <!-- TANDA TANGAN -->
            <div class="footer-ttd">
                <div style="display: flex; justify-content: {{ $surat->tampilkan_ttd_tenant ? 'space-between' : 'flex-end' }}; width: 100%;">
                    @if($surat->tampilkan_ttd_tenant)
                    <div class="box-ttd" style="text-align: center;">
                        <br>
                        <strong>Pihak Tenant</strong>
                        
                        @if($surat->ttd_tenant_path)
                            <div style="margin: 10px 0; display: flex; justify-content: center; align-items: center; height: 70px;">
                                <img src="{{ asset($surat->ttd_tenant_path) }}" alt="Tanda Tangan Tenant" style="height: 70px; object-fit: contain;">
                            </div>
                        @else
                            <div class="jarak-ttd"></div>
                        @endif
                        
                        <strong><u>{{ $surat->tenantMasuk ? $surat->tenantMasuk->nama_tenant : '(...................................)' }}</u></strong><br>
                        Penyewa
                    </div>
                    @endif

                    <div class="box-ttd" style="text-align: center;">
                        Hormat Kami,<br>
                        <strong>PT. PAKUAN KARYA MANDIRI</strong>
                        @if($surat->ttd_digital_path)
                            <div style="margin: 10px 0; display: flex; justify-content: center; align-items: center; height: 70px;">
                                <img src="{{ asset($surat->ttd_digital_path) }}" alt="Tanda Tangan" style="height: 70px; object-fit: contain;">
                            </div>
                        @else
                            <div class="jarak-ttd"></div>
                        @endif
                        <strong><u>{{ $surat->ttd_nama }}</u></strong><br>
                        Management
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
