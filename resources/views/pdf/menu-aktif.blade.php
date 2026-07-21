<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: bold; color: #4f46e5; text-transform: uppercase; }
        .subtitle { font-size: 14px; color: #666; }
        .date { text-align: right; font-size: 10px; color: #999; margin-bottom: 20px; }
        
        .tenant-section { margin-bottom: 30px; }
        .tenant-name { background: #f3f4f6; padding: 8px 15px; font-weight: bold; font-size: 16px; border-left: 4px solid #4f46e5; margin-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th { background: #4f46e5; color: white; text-align: left; padding: 10px; font-size: 12px; text-transform: uppercase; }
        td { padding: 10px; border-bottom: 1px solid #eee; font-size: 12px; }
        .price { text-align: right; font-weight: bold; color: #4f46e5; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Pakuan Food Court</div>
        <div class="subtitle">Katalog Menu Tenant Aktif</div>
    </div>

    <div class="date">Dicetak pada: {{ $date }}</div>

    @foreach($menus as $tenantName => $tenantMenus)
        <div class="tenant-section">
            <div class="tenant-name">{{ $tenantName }}</div>
            <table>
                <thead>
                    <tr>
                        <th width="50%">Nama Menu</th>
                        <th width="20%">Jenis</th>
                        <th width="30%" class="price">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tenantMenus as $menu)
                        <tr>
                            <td>{{ $menu->nama_menu }}</td>
                            <td>{{ $menu->jenis_menu ?? '-' }}</td>
                            <td class="price">Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    <div class="footer">
        © {{ date('Y') }} Pakuan Food Court - Informasi Menu Real-time
    </div>
</body>
</html>
