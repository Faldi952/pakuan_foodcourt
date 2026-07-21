@extends('layouts.admin')

@section('title', 'Buat Invoice Semua Tenant')

@section('content')

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">Buat Invoice Semua Tenant</h1>
        <div class="flex items-center space-x-4">
            <div class="flex items-center space-x-2">
                <img src="https://via.placeholder.com/32" alt="User Avatar" class="h-8 w-8 rounded-full">
                <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                <span class="text-xs text-gray-500">{{ Auth::user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="text-gray-600 hover:text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- Breadcrumb -->
    <div class="mt-6 text-sm text-gray-600">
        <span class="text-gray-400">Dashboards /</span>
        <a href="{{ route('admin.invoice.index') }}" class="text-blue-600">Invoice</a> /
        <span class="text-gray-600">Buat Semua</span>
    </div>

    <!-- Alert -->
    <div class="mt-4 bg-blue-50 text-blue-800 p-3 rounded-lg text-sm">
        ⚠️ Fitur ini akan membuat invoice untuk <strong>SEMUA tenant aktif</strong> sesuai periode dan bulan yang dipilih.
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="mt-4 bg-red-100 text-red-800 p-3 rounded-lg text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Summary Card -->
    <div class="mt-4 bg-white p-4 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Jumlah Tenant Aktif</p>
                <p class="text-xl font-semibold text-gray-800">{{ $tenantsAktif->count() }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Akan dibuat invoice</p>
                <p class="text-xl font-semibold text-green-600">{{ $tenantsAktif->count() }} invoice</p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="mt-6 bg-white p-6 rounded-lg shadow">
        <form method="POST" action="{{ route('admin.invoice.store.all') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="periode" class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                    <select name="periode" id="periode" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Periode</option>
                        <option value="bulanan" {{ old('periode') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                        <option value="mingguan" {{ old('periode') == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                        <option value="harian" {{ old('periode') == 'harian' ? 'selected' : '' }}>Harian</option>
                    </select>
                    @error('periode')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="bulan" class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
                    <select name="bulan" id="bulan" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Bulan</option>
                        @foreach ($bulanOptions as $kode => $nama)
                            <option value="{{ $kode }}" {{ old('bulan') == $kode ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                    @error('bulan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tahun" class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                    <select name="tahun" id="tahun" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Tahun</option>
                        @foreach (range(2024, 2030) as $tahun)
                            <option value="{{ $tahun }}" {{ old('tahun') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                        @endforeach
                    </select>
                    @error('tahun')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg">
                        <p class="text-sm text-yellow-800 font-medium">Perhatian:</p>
                        <ul class="list-disc pl-5 mt-2 text-sm text-yellow-700">
                            <li>Hanya tenant <strong>aktif</strong> (sudah masuk, belum keluar) yang akan dibuatkan invoice</li>
                            <li>Jika sudah ada invoice untuk tenant di bulan & tahun yang sama, <strong>tidak akan dibuat ulang</strong></li>
                            <li>Jumlah tagihan akan dihitung otomatis berdasarkan harga sewa dan periode</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end mt-6">
                <a href="{{ route('admin.invoice.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700" onclick="return confirm('Yakin ingin membuat invoice untuk semua tenant aktif?')">Buat Semua Invoice</button>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <footer class="mt-10 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Pakuan Food Court Admin Panel
    </footer>
</div>
@endsection
