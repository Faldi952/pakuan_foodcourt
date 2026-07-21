@extends('layouts.admin')

@section('title', 'Tambah Mitra Brand')

@section('content')
<div class="px-2 sm:px-4 pb-10">
    <!-- Header -->
    <header class="bg-white shadow-sm p-4 flex justify-between items-center rounded-lg mb-6">
        <h1 class="text-xl font-bold text-gray-800">Tambah Mitra Brand</h1>

        <div class="flex items-center space-x-4">
            <div class="flex flex-col text-right">
                <span class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="text-gray-600 hover:text-red-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- Breadcrumb -->
    <div class="mt-6 text-sm text-gray-600">
        <span class="text-gray-400">Dashboards /</span>
        <a href="{{ route('admin.mitra.index') }}" class="text-blue-600">Mitra Brand</a> /
        <span class="text-gray-600">Tambah</span>
    </div>

    <!-- Form -->
    <div class="mt-6 bg-white p-6 rounded-lg shadow max-w-2xl">
        <form method="POST" action="{{ route('admin.mitra.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="nama_brand" class="block text-sm font-medium text-gray-700 mb-2">Nama Brand</label>
                <input type="text" name="nama_brand" id="nama_brand" value="{{ old('nama_brand') }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Contoh: Teh Botol Sosro">
                @error('nama_brand')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Logo Brand (PNG/JPG/SVG)</label>
                <input type="file" name="logo" id="logo" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="text-[10px] text-gray-400 mt-1">*Disarankan background transparan (PNG/SVG) max 2MB</p>
                @error('logo')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="urutan" class="block text-sm font-medium text-gray-700 mb-2">Urutan Tampil (Opsional)</label>
                <input type="number" name="urutan" id="urutan" value="{{ old('urutan', 0) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('urutan')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 flex items-center">
                <input type="checkbox" name="status_aktif" id="status_aktif" checked
                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="status_aktif" class="ml-2 block text-sm text-gray-900 font-bold uppercase">Aktifkan Sekarang</label>
            </div>

            <div class="flex items-center justify-end">
                <a href="{{ route('admin.mitra.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-bold">Simpan Brand</button>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <footer class="mt-10 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Pakuan Food Court Admin Panel
    </footer>
</div>
@endsection
