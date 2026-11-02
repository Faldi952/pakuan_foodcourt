<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak - {{ $barcode->title }}</title>
    <!-- JsBarcode CDN for 1D Barcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        body {
            background-color: #f3f4f6;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 15px;
            color: #1f2937;
        }
        .action-bar {
            margin-bottom: 25px;
            display: flex;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.2s;
        }
        .btn-print {
            background: #4f46e5;
            color: #fff;
        }
        .btn-print:hover {
            background: #4338ca;
        }
        .btn-close {
            background: #fff;
            color: #374151;
            border: 1px solid #d1d5db;
        }
        .btn-close:hover {
            background: #f9fafb;
        }

        /* Label Sticker Sheet / Card */
        .print-card {
            background: #fff;
            width: 320px;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .brand-badge {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #6366f1;
            margin-bottom: 8px;
        }
        .title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 14px;
            word-break: break-word;
        }
        .code-box {
            background: #fff;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 12px;
            max-width: 100%;
        }
        .code-img {
            max-width: 200px;
            max-height: 200px;
            object-fit: contain;
        }
        .content-text {
            font-size: 11px;
            color: #6b7280;
            word-break: break-all;
            background: #f9fafb;
            padding: 6px 10px;
            border-radius: 6px;
            width: 100%;
            margin-bottom: 6px;
            font-family: monospace;
        }
        .notes-text {
            font-size: 11px;
            color: #9ca3af;
            font-style: italic;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }
            .action-bar {
                display: none;
            }
            .print-card {
                border: 1px solid #999;
                box-shadow: none;
                margin: 0 auto;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <div class="action-bar">
        <button onclick="window.print()" class="btn btn-print">
            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Label
        </button>
        <button onclick="window.close()" class="btn btn-close">
            Tutup
        </button>
    </div>

    <div class="print-card">
        <div class="brand-badge">FoodCourt Pakuan</div>
        <div class="title">{{ $barcode->title }}</div>

        <div class="code-box">
            @if($barcode->type === 'barcode')
                <svg id="barcode-svg" style="max-width: 100%;"></svg>
            @else
                <img class="code-img" src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode($barcode->content) }}" alt="QR Code">
            @endif
        </div>

        <div class="content-text">{{ $barcode->content }}</div>

        @if($barcode->notes)
            <div class="notes-text">{{ $barcode->notes }}</div>
        @endif
    </div>

    @if($barcode->type === 'barcode')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            try {
                JsBarcode("#barcode-svg", "{{ addslashes($barcode->content) }}", {
                    format: "CODE128",
                    width: 2,
                    height: 60,
                    displayValue: false
                });
            } catch(e) {
                console.error("Barcode render error:", e);
            }
        });
    </script>
    @endif

</body>
</html>
