@extends('layouts.admin')

@section('title', 'Edit Deposit Masuk')

@section('content')

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">Edit Deposit Masuk</h1>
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
        <a href="{{ route('admin.deposit-masuk.index') }}" class="text-blue-600">Deposit Masuk</a> /
        <span class="text-gray-600">Edit</span>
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

    <!-- Form -->
    <div class="mt-6 bg-white p-6 rounded-lg shadow">
        <form method="POST" action="{{ route('admin.deposit-masuk.update', $depositMasuk) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nama_tenant" class="block text-sm font-medium text-gray-700 mb-2">Nama Tenant</label>
                    <select name="nama_tenant" id="nama_tenant" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            onchange="updateKodeTenant()">
                        <option value="">Pilih Tenant</option>
                        @foreach ($tenantsAktif as $item)
                            <option value="{{ $item->nama_tenant }}" data-kode="{{ $item->kode_tenant }}"
                                    {{ old('nama_tenant', $depositMasuk->nama_tenant) == $item->nama_tenant ? 'selected' : '' }}>
                                {{ $item->nama_tenant }} ({{ $item->kode_tenant }})
                            </option>
                        @endforeach
                    </select>
                    @error('nama_tenant')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kode_tenant" class="block text-sm font-medium text-gray-700 mb-2">Kode Tenant</label>
                    <input type="text" name="kode_tenant" id="kode_tenant" value="{{ old('kode_tenant', $depositMasuk->kode_tenant) }}" readonly
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                    @error('kode_tenant')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah_deposit" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Deposit</label>
                    <input type="number" name="jumlah_deposit" id="jumlah_deposit" value="{{ old('jumlah_deposit', $depositMasuk->jumlah_deposit) }}" step="0.01" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('jumlah_deposit')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_masuk" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" id="tanggal_masuk" value="{{ old('tanggal_masuk', $depositMasuk->tanggal_masuk) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('tanggal_masuk')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('keterangan', $depositMasuk->keterangan) }}</textarea>
                    @error('keterangan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="bukti_transaksi" class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Transaksi (kosongkan jika tidak ingin diubah)</label>
                    <input type="file" name="bukti_transaksi" id="bukti_transaksi" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('bukti_transaksi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    @if($depositMasuk->bukti_transaksi_path)
                        <p class="mt-2 text-sm text-gray-500">
                            File saat ini: <a href="{{ Storage::url($depositMasuk->bukti_transaksi_path) }}" target="_blank" class="text-blue-600">Lihat File</a>
                        </p>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-end mt-6">
                <a href="{{ route('admin.deposit-masuk.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Update</button>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <footer class="mt-10 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Pakuan Food Court Admin Panel
    </footer>

    <!-- Script -->
    <script>
        function updateKodeTenant() {
            const select = document.getElementById('nama_tenant');
            const selectedOption = select.options[select.selectedIndex];
            const kode = selectedOption.getAttribute('data-kode');
            document.getElementById('kode_tenant').value = kode || '';
        }

        // Set kode tenant saat halaman dimuat (untuk edit)
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('nama_tenant');
            const selectedOption = select.options[select.selectedIndex];
            const kode = selectedOption.getAttribute('data-kode');
            if (kode) {
                document.getElementById('kode_tenant').value = kode;
            }
        });
    </script>
</div>
@endsection
