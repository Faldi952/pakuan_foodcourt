<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print SK - {{ $sk->tenantMasuk->nama_tenant ?? 'Tenant' }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 14px;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .content-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        .content-table td:first-child {
            width: 150px;
            font-weight: bold;
        }
        .reason-box {
            border: 1px solid #000;
            padding: 15px;
            min-height: 100px;
            margin-bottom: 20px;
        }
        .signature-section {
            margin-top: 50px;
            width: 100%;
        }
        .signature-box {
            float: right;
            text-align: center;
            width: 250px;
        }
        .signature-img {
            height: 100px;
            margin: 10px 0;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Print Dokumen</button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 16px; cursor: pointer;">Tutup</button>
    </div>

    <div class="header">
        <h1>SURAT KEPUTUSAN</h1>
        <p>Perihal: Pemberhentian / Tenant Keluar</p>
    </div>

    <table class="content-table">
        <tr>
            <td>ID Surat</td>
            <td>: SK-OUT-{{ str_pad($sk->id, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td>Tanggal Surat</td>
            <td>: {{ $sk->created_at->format('d F Y') }}</td>
        </tr>
        <tr>
            <td>Nama Tenant</td>
            <td>: {{ $sk->tenantMasuk->nama_tenant ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kode Tenant</td>
            <td>: {{ $sk->tenantMasuk->kode_tenant ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Pemilik</td>
            <td>: {{ $sk->tenantMasuk->nama_pemilik ?? '-' }}</td>
        </tr>
        <tr>
            <td>Sisa Piutang</td>
            <td>: Rp {{ number_format($sk->nominal_piutang, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div style="margin-bottom: 10px; font-weight: bold;">Alasan Pemberhentian:</div>
    <div class="reason-box">
        {!! nl2br(e($sk->alasan_keluar)) !!}
    </div>

    <div style="margin-top: 20px;">
        <p>Demikian surat keputusan ini dibuat agar dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <p>Disahkan oleh,</p>
            @if($sk->ttd_admin_path)
                <img src="{{ asset($sk->ttd_admin_path) }}" alt="TTD Admin" class="signature-img">
            @else
                <div style="height: 100px; line-height: 100px; color: #999;">(Tidak ada TTD)</div>
            @endif
            <p style="font-weight: bold; text-decoration: underline; margin: 0;">Pihak Manajemen</p>
        </div>
        <div style="clear: both;"></div>
    </div>

</body>
</html>
