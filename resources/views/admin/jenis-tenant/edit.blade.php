@extends('layouts.admin')

@section('title', 'Edit Jenis Tenant')

@section('content')
        <!-- Header -->
    <header class="bg-white shadow-sm p-4 flex justify-between items-center rounded-lg mb-6">
        <h1 class="text-xl font-bold text-gray-800">Tambah Jenis Tenant</h1>

        <div class="flex items-center space-x-4">

            <!-- User Info (tanpa foto) -->
            <div class="flex flex-col text-right">
                <span class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</span>
            </div>

            <!-- Logout Button -->
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="text-gray-600 hover:text-red-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>

        </div>
    </header>


    <!-- Breadcrumb -->
    <div class="mt-6 text-sm text-gray-600">
        <span class="text-gray-400">Dashboards /</span>
        <a href="{{ route('admin.jenis-tenant') }}" class="text-blue-600">Jenis Tenant</a> /
        <span class="text-gray-600">Edit</span>
    </div>

    <!-- Form -->
    <div class="mt-6 bg-white p-6 rounded-lg shadow max-w-2xl">
        <form method="POST" action="{{ route('admin.jenis-tenant.update', $jenisTenant) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="kode_tenant" class="block text-sm font-medium text-gray-700 mb-2">Kode Tenant</label>
                <input type="text" name="kode_tenant" id="kode_tenant" value="{{ old('kode_tenant', $jenisTenant->kode_tenant) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('kode_tenant')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="jenis_tenant" class="block text-sm font-medium text-gray-700 mb-2">Jenis Tenant</label>
                <input type="text" name="jenis_tenant" id="jenis_tenant" value="{{ old('jenis_tenant', $jenisTenant->jenis_tenant) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('jenis_tenant')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="jumlah_tenant" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Tenant</label>
                <input type="number" name="jumlah_tenant" id="jumlah_tenant" value="{{ old('jumlah_tenant', $jenisTenant->jumlah_tenant) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('jumlah_tenant')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="harga_sewa" class="block text-sm font-medium text-gray-700 mb-2">Harga Sewa</label>
                <input type="number" name="harga_sewa" id="harga_sewa" value="{{ old('harga_sewa', $jenisTenant->harga_sewa) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('harga_sewa')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end">
                <a href="{{ route('admin.jenis-tenant') }}" class="mr-4 text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Update</button>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <footer class="mt-10 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Pakuan Food Court Admin Panel
    </footer>
</div>
@endsection
