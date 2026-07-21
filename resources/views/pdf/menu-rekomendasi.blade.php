<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #f59e0b; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: bold; color: #f59e0b; text-transform: uppercase; }
        .subtitle { font-size: 14px; color: #666; }
        .date { text-align: right; font-size: 10px; color: #999; margin-bottom: 20px; }
        
        .info-box { background: #fffbeb; border: 1px solid #fef3c7; padding: 15px; border-radius: 8px; margin-bottom: 25px; font-size: 11px; color: #92400e; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background: #f59e0b; color: white; text-align: left; padding: 12px 10px; font-size: 12px; text-transform: uppercase; }
        td { padding: 12px 10px; border-bottom: 1px solid #eee; font-size: 12px; }
        .price { text-align: right; font-weight: bold; color: #b45309; }
        .badge { background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Pakuan Food Court</div>
        <div class="subtitle">Katalog Ide Menu Rekomendasi</div>
    </div>

    <div class="date">Dicetak pada: {{ $date }}</div>

    <div class="info-box">
        <strong>💡 Peluang Bisnis:</strong> Daftar di bawah ini adalah menu-menu yang memiliki historis penjualan yang baik namun saat ini belum ada yang menyediakannya. Mengajukan menu-menu ini dalam proposal Anda akan memberikan nilai tambah tinggi dalam proses seleksi.
    </div>

    <table>
        <thead>
            <tr>
                <th width="50%">Nama Menu</th>
                <th width="25%">Kategori</th>
                <th width="25%" class="price">Estimasi Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($menus as $menu)
                <tr>
                    <td><strong>{{ $menu->nama_menu }}</strong></td>
                    <td><span class="badge">{{ $menu->kategori_menu ?? 'General' }}</span></td>
                    <td class="price">Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center; padding: 40px; color: #999;">Belum ada menu rekomendasi yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        © {{ date('Y') }} Pakuan Food Court - Business Intelligence Report
    </div>
</body>
</html>
