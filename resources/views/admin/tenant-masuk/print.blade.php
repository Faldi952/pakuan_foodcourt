<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak • {{ $tenantMasuk->nama_tenant }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'fc-primary': '#0D8ABC',
                        'fc-dark': '#1E293B',
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print { display: none !important; }
            img {
                max-width: 100% !important;
                height: auto !important;
            }
            /* Pastikan gambar KTP tidak terpotong */
            .ktp-container {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-white p-4" onload="window.print()">
    <div class="max-w-4xl mx-auto">

        <!-- Header -->
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-fc-dark">FORMULIR TENANT MASUK</h1>
            <p class="text-lg text-gray-700 mt-1">{{ $tenantMasuk->nama_tenant }} • {{ $tenantMasuk->kode_tenant }}</p>
            <p class="text-sm text-gray-500 mt-1">Dicetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
        </div>

        <!-- Identitas & Dokumen -->
        <div class="ktp-container mb-6">
            <h3 class="font-semibold text-gray-800 mb-3 text-center bg-gray-100 py-1 rounded">DOKUMEN IDENTITAS</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- KTP -->
                <div>
                    <h4 class="font-medium text-gray-700 mb-1 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        KTP Pemilik
                    </h4>
                    @if($tenantMasuk->ktp_path)
                        <div class="border border-gray-300 rounded overflow-hidden bg-white shadow-sm">
                            <img src="{{ asset('storage/' . $tenantMasuk->ktp_path) }}"
                                 alt="KTP {{ $tenantMasuk->nama_pemilik }}"
                                 class="w-full object-contain h-48 md:h-56"
                                 loading="eager">
                        </div>
                        <p class="text-xs text-gray-500 mt-1 text-center">File: {{ basename($tenantMasuk->ktp_path) }}</p>
                    @else
                        <p class="text-gray-500 italic text-center py-8">❌ KTP tidak diunggah</p>
                    @endif
                </div>

                <!-- Foto Tenant -->
                <div>
                    <h4 class="font-medium text-gray-700 mb-1 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 5a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2h-1.586a1 1 0 01-.707-.293l-1.121-1.121A2 2 0 0011.172 3H8.828a2 2 0 00-1.414.586L6.293 4.707A1 1 0 015.586 5H4z" clip-rule="evenodd" />
                        </svg>
                        Foto Tenant
                    </h4>
                    @if($tenantMasuk->foto_tenant_path)
                        <div class="border border-gray-300 rounded overflow-hidden bg-white shadow-sm">
                            <img src="{{ asset('storage/' . $tenantMasuk->foto_tenant_path) }}"
                                 alt="Foto {{ $tenantMasuk->nama_tenant }}"
                                 class="w-full object-cover h-48 md:h-56"
                                 loading="eager">
                        </div>
                        <p class="text-xs text-gray-500 mt-1 text-center">File: {{ basename($tenantMasuk->foto_tenant_path) }}</p>
                    @else
                        <p class="text-gray-500 italic text-center py-8">❌ Foto tidak diunggah</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Data Pemilik & Tenant (Tabel) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
            <div class="border border-gray-400 rounded p-3">
                <h3 class="font-semibold text-gray-800 mb-2 text-center">Data Pemilik</h3>
                <table class="text-sm w-full">
                    <tr><td class="pr-3 w-24">Nama</td><td>: {{ $tenantMasuk->nama_pemilik }}</td></tr>
                    <tr><td>WhatsApp</td><td>: {{ $tenantMasuk->no_whatsapp }}</td></tr>
                    <tr><td>Tgl. Sewa</td><td>: {{ \Carbon\Carbon::parse($tenantMasuk->tanggal_sewa)->format('d M Y') }}</td></tr>
                </table>
            </div>
            <div class="border border-gray-400 rounded p-3">
                <h3 class="font-semibold text-gray-800 mb-2 text-center">Data Tenant</h3>
                <table class="text-sm w-full">
                    <tr><td class="pr-3 w-24">Nama</td><td>: {{ $tenantMasuk->nama_tenant }}</td></tr>
                    <tr><td>Kode</td><td>: {{ $tenantMasuk->kode_tenant }}</td></tr>
                    <tr><td>ID</td><td>: #{{ $tenantMasuk->id }}</td></tr>
                </table>
            </div>
        </div>

        <!-- Menu -->
        <div class="mb-5">
            <h3 class="font-semibold text-gray-800 mb-2">Menu ({{ $tenantMasuk->menus->count() }} item)</h3>
            @if($tenantMasuk->menus->isNotEmpty())
                <table class="w-full text-sm border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-2 py-1 text-left">Nama Menu</th>
                            <!-- TAMBAHAN KOLOM HARGA -->
                            <th class="border px-2 py-1 text-right">Harga</th>
                            <th class="border px-2 py-1 text-left">Jenis</th>
                            <th class="border px-2 py-1 text-left">Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tenantMasuk->menus as $menu)
                        <tr>
                            <td class="border px-2 py-1">{{ $menu->nama_menu }}</td>
                            <!-- ISI KOLOM HARGA -->
                            <td class="border px-2 py-1 text-right font-mono">
                                Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}
                            </td>
                            <td class="border px-2 py-1">{{ $menu->jenis_menu }}</td>
                            <td class="border px-2 py-1">{{ $menu->kategori_menu }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 italic text-sm">Tidak ada menu.</p>
            @endif
        </div>

        <!-- Barang -->
        <div>
            <h3 class="font-semibold text-gray-800 mb-2">Barang ({{ $tenantMasuk->barangs->count() }} item)</h3>
            @if($tenantMasuk->barangs->isNotEmpty())
                <table class="w-full text-sm border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-2 py-1 text-left">Nama Barang</th>
                            <th class="border px-2 py-1 text-right">Jumlah</th>
                            <th class="border px-2 py-1 text-right">Listrik (Watt)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tenantMasuk->barangs as $barang)
                        <tr>
                            <td class="border px-2 py-1">{{ $barang->nama_barang }}</td>
                            <td class="border px-2 py-1 text-right">{{ $barang->jumlah_barang }}</td>
                            <td class="border px-2 py-1 text-right">{{ $barang->listrik ?: '–' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 italic text-sm">Tidak ada barang.</p>
            @endif
        </div>

        <div class="mt-8 pt-4 border-t border-gray-500 text-center text-xs text-gray-600">
            <p>Dokumen ini merupakan bagian dari arsip sistem Pakuan Food Court.</p>
            <p>File asli tersimpan di: <code>storage/app/public/</code></p>
        </div>
    </div>

    <script>
        // Auto-close setelah print (delay sedikit lebih lama karena ada gambar)
        setTimeout(() => {
            if (window.location.href.includes('/print')) {
                window.close();
            }
        }, 2500);
    </script>
</body>
</html>
