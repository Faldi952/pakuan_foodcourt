<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Code Meja - A4</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f0f0f0;
        }

        /* Tombol Print (Sembunyi saat diprint) */
        .btn-print-container {
            text-align: center;
            padding: 20px;
            background: #ffffff;
            border-bottom: 2px solid #ccc;
            margin-bottom: 20px;
        }

        .btn-print {
            padding: 12px 24px;
            font-size: 16px;
            background-color: #6366f1;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-print:hover { background-color: #4f46e5; }

        .btn-back {
            padding: 12px 24px;
            font-size: 16px;
            background-color: #e5e7eb;
            color: #374151;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
            text-decoration: none;
            display: inline-block;
        }

        /* Konfigurasi Kertas A4 */
        .page-a4 {
            width: 210mm;
            min-height: 297mm;
            background-color: white;
            margin: 0 auto;
            padding: 10mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        @if(request('columns') == 'custom')
        .grid-container {
            display: flex;
            flex-wrap: wrap;
            gap: 5mm;
            justify-content: flex-start;
        }
        .sticker {
            width: {{ request('custom_width', 90) }}mm;
            height: {{ request('custom_height', 130) }}mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border: 3px solid #1e293b !important;
            padding: 2% !important;
            overflow: hidden;
            background: white;
            page-break-inside: avoid;
        }
        .sticker-color-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            border-radius: 8px 8px 0 0;
        }
        .sticker-title {
            font-size: 140% !important;
            margin-bottom: 5% !important;
            margin-top: 5% !important;
            padding-bottom: 2% !important;
        }
        .sticker-qr {
            max-width: 80% !important;
            max-height: 55% !important;
            object-fit: contain;
        }
        .sticker-brand {
            font-size: 85% !important;
            margin-top: 5% !important;
        }
        .sticker-desc { font-size: 70% !important; }
        .sticker-bottom-bar { display: none; }
        
        @elseif(request('columns') == '2_per_page')
        .grid-container {
            display: block;
        }
        .sticker {
            height: 130mm;
            margin-bottom: 10mm;
            border: 4px solid #1e293b !important;
            padding: 20px !important;
        }
        .sticker-title {
            font-size: 40px !important;
            margin-bottom: 30px !important;
            padding-bottom: 15px !important;
        }
        .sticker-qr {
            max-width: 350px !important;
        }
        .sticker-brand {
            font-size: 24px !important;
            margin-top: 25px !important;
        }
        .sticker-desc {
            font-size: 18px !important;
        }
        .sticker-bottom-bar {
            height: 6px !important;
            margin-top: 15px !important;
        }
        .sticker:nth-child(2n) {
            margin-bottom: 0;
            page-break-after: always;
        }
        @else
        .grid-container {
            display: grid;
            grid-template-columns: repeat({{ request('columns', 3) }}, 1fr);
            gap: 10mm;
        }
        @endif

        /* Sticker Design */
        .sticker {
            border: 3px solid #1e293b;
            padding: 2mm;
            text-align: center;
            border-radius: 12px;
            page-break-inside: avoid;
            background: #fff;
            position: relative;
        }

        .sticker-color-bar {
            height: 5px;
            background: linear-gradient(90deg, #9333ea, #10b981, #eab308);
            border-radius: 8px 8px 0 0;
            margin-bottom: 8px;
        }

        .sticker-title {
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 6px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .sticker-qr {
            width: 100%;
            max-width: 150px;
            height: auto;
            margin: 0 auto;
        }

        .sticker-brand {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            font-weight: bold;
            color: #9333ea;
            margin-top: 8px;
        }

        .sticker-desc {
            font-size: 8px;
            font-weight: bold;
            color: #10b981;
            margin-top: 2px;
            margin-bottom: 2px;
        }

        .sticker-bottom-bar {
            width: 40%;
            height: 3px;
            background: #eab308;
            margin: 4px auto 0;
            border-radius: 10px;
        }

        @media print {
            body { background: white; margin: 0; padding: 0; }
            .btn-print-container { display: none !important; }
            .page-a4 {
                margin: 0;
                padding: 10mm;
                box-shadow: none;
                width: 100%;
                min-height: auto;
            }
        }
    </style>
</head>
<body>

    <div class="btn-print-container">
        <a href="{{ route('admin.monitoring-meja') }}" class="btn-back">Kembali</a>
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Sekarang</button>
        <p style="margin-top: 10px; color: #666; font-size: 14px;"><strong>Tips:</strong> Pada jendela Print, pastikan pengaturan "Paper size" diatur ke A4, "Margins" ke Minimum/Default, dan hilangkan centang "Headers and footers".</p>
    </div>

    <!-- Halaman Cetak Utama -->
    <div class="page-a4">
        <div class="grid-container">
            @foreach($mejas as $m)
            <div class="sticker">
                <div class="sticker-color-bar"></div>
                <div class="sticker-title">MEJA {{ $m->no_meja }}</div>
                
                @php
                    $scanUrl = url("/scan?meja=" . urlencode($m->no_meja));
                @endphp
                
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=500x500&data={{ urlencode($scanUrl) }}" alt="QR" class="sticker-qr">
                
                <div class="sticker-brand">PAKUAN FOOD COURT</div>
                <div class="sticker-desc">Scan Barcode & Pesan Makanan</div>
                <div class="sticker-bottom-bar"></div>
            </div>
            @endforeach
        </div>
    </div>

</body>
</html>
