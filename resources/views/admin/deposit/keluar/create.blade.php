@extends('layouts.admin')

@section('title', 'Tambah Deposit Keluar')

@section('content')

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">Tambah Deposit Keluar</h1>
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
        <a href="{{ route('admin.deposit-keluar.index') }}" class="text-blue-600">Deposit Keluar</a> /
        <span class="text-gray-600">Tambah</span>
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
        <form method="POST" action="{{ route('admin.deposit-keluar.store') }}" enctype="multipart/form-data" id="depositKeluarForm">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="kode_deposit_keluar" class="block text-sm font-medium text-gray-700 mb-2">Kode Deposit Keluar</label>
                    <input type="text" name="kode_deposit_keluar" id="kode_deposit_keluar" value="{{ old('kode_deposit_keluar') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('kode_deposit_keluar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_tenant" class="block text-sm font-medium text-gray-700 mb-2">Nama Tenant</label>
                    <select name="nama_tenant" id="nama_tenant" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            onchange="updateKodeTenant()">
                        <option value="">Pilih Tenant dari Deposit Masuk</option>
                        @foreach ($depositMasuks as $item)
                            <option value="{{ $item->nama_tenant }}" data-kode="{{ $item->kode_tenant }}">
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
                    <input type="text" name="kode_tenant" id="kode_tenant" readonly
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
                    @error('kode_tenant')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah_keluar" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Keluar</label>
                    <input type="number" name="jumlah_keluar" id="jumlah_keluar" value="{{ old('jumlah_keluar') }}" step="0.01" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('jumlah_keluar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_keluar" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" id="tanggal_keluar" value="{{ old('tanggal_keluar', now()->format('Y-m-d')) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('tanggal_keluar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jenis_keluar" class="block text-sm font-medium text-gray-700 mb-2">Jenis Keluar</label>
                    <select name="jenis_keluar" id="jenis_keluar" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Jenis Keluar</option>
                        <option value="dikembalikan" {{ old('jenis_keluar') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="pembayaran_sewa" {{ old('jenis_keluar') == 'pembayaran_sewa' ? 'selected' : '' }}>Pembayaran Sewa</option>
                    </select>
                    @error('jenis_keluar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="bukti_transaksi" class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Transaksi</label>
                    <input type="file" name="bukti_transaksi" id="bukti_transaksi" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('bukti_transaksi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- TTD Digital Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t border-gray-200">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanda Tangan Penerima (Tenant)</label>
                    <div class="border border-dashed border-gray-300 bg-gray-50 rounded-xl p-3 mb-2">
                        <canvas id="signature-pad-tenant" class="w-full h-[180px] bg-white rounded-lg border border-gray-200 cursor-crosshair touch-none block"></canvas>
                    </div>
                    <div class="text-right">
                        <button type="button" class="px-3 py-1 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-semibold rounded transition-colors" onclick="signaturePadTenant.clear()">Hapus / Ulangi TTD</button>
                    </div>
                    <input type="hidden" name="ttd_tenant_base64" id="ttd_tenant_base64">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanda Tangan Supervisor Keuangan</label>
                    <div class="border border-dashed border-gray-300 bg-gray-50 rounded-xl p-3 mb-2">
                        <canvas id="signature-pad-admin" class="w-full h-[180px] bg-white rounded-lg border border-gray-200 cursor-crosshair touch-none block"></canvas>
                    </div>
                    <div class="text-right">
                        <button type="button" class="px-3 py-1 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-semibold rounded transition-colors" onclick="signaturePadAdmin.clear()">Hapus / Ulangi TTD</button>
                    </div>
                    <input type="hidden" name="ttd_admin_base64" id="ttd_admin_base64">
                </div>
            </div>

            <div class="flex items-center justify-end mt-6 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.deposit-keluar.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>

    <!-- Footer -->
    <footer class="mt-10 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Pakuan Food Court Admin Panel
    </footer>

    <!-- Script -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script>
        function updateKodeTenant() {
            const select = document.getElementById('nama_tenant');
            const selectedOption = select.options[select.selectedIndex];
            const kode = selectedOption.getAttribute('data-kode');
            document.getElementById('kode_tenant').value = kode || '';
        }

        const canvasTenant = document.getElementById('signature-pad-tenant');
        const signaturePadTenant = new SignaturePad(canvasTenant, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)'
        });

        const canvasAdmin = document.getElementById('signature-pad-admin');
        const signaturePadAdmin = new SignaturePad(canvasAdmin, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)'
        });

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            
            canvasTenant.width = canvasTenant.offsetWidth * ratio;
            canvasTenant.height = canvasTenant.offsetHeight * ratio;
            canvasTenant.getContext("2d").scale(ratio, ratio);
            signaturePadTenant.clear();

            canvasAdmin.width = canvasAdmin.offsetWidth * ratio;
            canvasAdmin.height = canvasAdmin.offsetHeight * ratio;
            canvasAdmin.getContext("2d").scale(ratio, ratio);
            signaturePadAdmin.clear();
        }

        window.onresize = resizeCanvas;
        setTimeout(resizeCanvas, 200);

        const form = document.getElementById('depositKeluarForm');
        form.addEventListener('submit', function(e) {
            if (!signaturePadTenant.isEmpty()) {
                document.getElementById('ttd_tenant_base64').value = signaturePadTenant.toDataURL('image/png');
            }
            if (!signaturePadAdmin.isEmpty()) {
                document.getElementById('ttd_admin_base64').value = signaturePadAdmin.toDataURL('image/png');
            }
        });
    </script>
</div>
@endsection
