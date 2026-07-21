<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ $tenant->nama_tenant }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                <h1 class="text-xl font-bold text-gray-800">Dashboard Tenant</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Halo, <span class="font-semibold">{{ $tenant->nama_tenant }}</span></span>
                    <form method="POST" action="{{ route('tenant.logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Main -->
        <main class="flex-grow p-6">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl shadow p-6 mb-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Selamat Datang!</h2>
                    <p class="text-gray-600">
                        Anda login sebagai tenant <span class="font-medium">{{ $tenant->nama_tenant }}</span>
                        (Kode: <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $tenant->kode_tenant }}</span>).
                    </p>
                    <p class="mt-2 text-gray-600">
                        Segera hadir: Laporan penjualan, inventory, dan pembayaran khusus tenant.
                    </p>
                </div>

                <!-- Quick Stats (Placeholder) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach(['Penjualan', 'Inventory', 'Pembayaran'] as $item)
                        <div class="bg-white rounded-lg shadow p-4 border border-gray-200">
                            <h3 class="font-medium text-gray-700">{{ $item }}</h3>
                            <p class="text-2xl font-bold text-gray-900 mt-2">—</p>
                            <p class="text-sm text-gray-500 mt-1">Data akan segera tersedia</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t py-4 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} Pakuan Food Court Tenant Portal
        </footer>
    </div>
</body>
</html>
