@extends('layouts.admin')

@section('title', 'Edit Pembayaran')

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
        <a href="{{ route('admin.pembayaran.index') }}" class="text-blue-600">Pembayaran</a> /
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
        <form method="POST" action="{{ route('admin.pembayaran.update', $pembayaran) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="invoice_id" class="block text-sm font-medium text-gray-700 mb-2">Invoice</label>
                    <select name="invoice_id" id="invoice_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Invoice</option>
                        @foreach ($invoices as $item)
                            <option value="{{ $item->id }}" {{ old('invoice_id', $pembayaran->invoice_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_invoice }} - {{ $item->nama_tenant }} (Rp {{ number_format($item->jumlah_tagihan, 2, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('invoice_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                    <select name="metode_pembayaran" id="metode_pembayaran" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="cash" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="transfer" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="gopay" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'gopay' ? 'selected' : '' }}>GoPay</option>
                        <option value="ovo" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'ovo' ? 'selected' : '' }}>OVO</option>
                        <option value="dana" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'dana' ? 'selected' : '' }}>DANA</option>
                        <option value="lainnya" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('metode_pembayaran')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah_dibayar" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Dibayar</label>
                    <input type="number" name="jumlah_dibayar" id="jumlah_dibayar" value="{{ old('jumlah_dibayar', $pembayaran->jumlah_dibayar) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('jumlah_dibayar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_pembayaran" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pembayaran</label>
                    <input type="date" name="tanggal_pembayaran" id="tanggal_pembayaran" value="{{ old('tanggal_pembayaran', $pembayaran->tanggal_pembayaran) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('tanggal_pembayaran')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="bukti_pembayaran" class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Pembayaran (kosongkan jika tidak ingin diubah)</label>
                    <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('bukti_pembayaran')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    @if($pembayaran->bukti_pembayaran)
                        <p class="mt-1 text-sm text-gray-500">File saat ini: <a href="{{ Storage::url($pembayaran->bukti_pembayaran) }}" target="_blank" class="text-blue-600">Lihat File</a></p>
                    @endif
                </div>

                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('keterangan', $pembayaran->keterangan) }}</textarea>
                    @error('keterangan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end mt-6">
                <a href="{{ route('admin.pembayaran.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">Batal</a>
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
