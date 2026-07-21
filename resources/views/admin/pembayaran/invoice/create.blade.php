@extends('layouts.admin')

@section('title', 'Tambah Invoice')

@section('content')

    <!-- Breadcrumb -->
    <div class="mt-6 text-sm text-gray-600">
        <span class="text-gray-400">Dashboards /</span>
        <a href="{{ route('admin.invoice.index') }}" class="text-blue-600">Invoice</a> /
        <span class="text-gray-600">Tambah</span>
    </div>

    <!-- Section Import Excel -->
    <div class="mt-6 bg-blue-50 border border-blue-200 p-4 rounded-lg flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0">
        <div class="flex items-center space-x-3">
            <div class="bg-blue-100 p-2 rounded-full text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-gray-800">Import Banyak Invoice?</h3>
                <p class="text-xs text-gray-600">Gunakan fitur import Excel untuk upload tagihan sekaligus.</p>
            </div>
        </div>

        <div class="flex items-center space-x-2">
            <!-- Tombol Download Template -->
            <a href="{{ route('admin.invoice.template') }}" class="flex items-center px-3 py-2 bg-white border border-gray-300 rounded text-xs font-medium text-gray-700 hover:bg-gray-50 shadow-sm">
                <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Template
            </a>

            <!-- Form Upload -->
            <form action="{{ route('admin.invoice.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center space-x-2">
                @csrf
                <input type="file" name="file" required class="block w-full text-xs text-slate-500
                  file:mr-2 file:py-2 file:px-3
                  file:rounded file:border-0
                  file:text-xs file:font-semibold
                  file:bg-blue-600 file:text-white
                  file:hover:bg-blue-700
                "/>
                <button type="submit" class="px-3 py-2 bg-blue-600 text-white text-xs font-bold rounded hover:bg-blue-700 shadow-sm">
                    Upload
                </button>
            </form>
        </div>
    </div>
    <!-- End Section Import -->

    <div class="my-4 border-t border-gray-200"></div>
    <h2 class="text-lg font-semibold text-gray-700 mb-2">Atau Input Manual</h2>

    {{-- ========================================================== --}}
    {{-- TAMBAHKAN BAGIAN INI UNTUK MENAMPILKAN ERROR IMPORT EXCEL --}}
    {{-- ========================================================== --}}

    @if (session('success'))
        <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Perhatian!</strong>
            {{-- Gunakan {!! !!} agar list HTML dari Controller terbaca --}}
            <span class="block sm:inline text-sm">{!! session('error') !!}</span>
        </div>
    @endif

    {{-- ========================================================== --}}

    <!-- Error Messages (Validasi Input Manual) -->
    @if ($errors->any())
        <div class="mt-4 bg-red-100 text-red-800 p-3 rounded-lg text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <div class="mt-6 bg-white p-6 rounded-lg shadow">
        <form method="POST" action="{{ route('admin.invoice.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="tenant_masuk_id" class="block text-sm font-medium text-gray-700 mb-2">Nama Tenant</label>
                    <select name="tenant_masuk_id" id="tenant_masuk_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Tenant Aktif</option>
                        @foreach ($tenantsAktif as $item)
                            <option value="{{ $item->id }}" {{ old('tenant_masuk_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_tenant }} ({{ $item->kode_tenant }})
                            </option>
                        @endforeach
                    </select>
                    @error('tenant_masuk_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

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
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan (Opsional)</label>
                    <textarea name="keterangan" id="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end mt-6">
                <a href="{{ route('admin.invoice.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <footer class="mt-10 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Pakuan Food Court Admin Panel
    </footer>
</div>
@endsection
