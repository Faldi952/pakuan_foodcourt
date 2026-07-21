@extends('layouts.admin')

@section('title', 'Tambah Pembayaran')

@section('content')

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 flex justify-between items-center rounded-lg mb-6">
        <h1 class="text-xl font-bold text-gray-800">Tambah Pembayaran Baru</h1>
        <div class="flex items-center space-x-4">
            <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
        </div>
    </header>

    <!-- Breadcrumb -->
    <div class="mt-4 mb-6 text-sm text-gray-600">
        <span class="text-gray-400">Dashboards /</span>
        <a href="{{ route('admin.pembayaran.index') }}" class="text-blue-600 hover:underline">Pembayaran</a> /
        <span class="text-gray-600">Tambah</span>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm">
            <p class="font-bold">Gagal Menyimpan</p>
            <ul class="list-disc pl-5 mt-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Container -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <form method="POST" action="{{ route('admin.pembayaran.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- 1. PILIH TENANT (Logic Diperbaiki) -->
                <div class="col-span-1">
                    <label for="tenant_select" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Tenant (Hanya yang Berhutang)</label>

                    <select id="tenant_select" onchange="getInvoiceOtomatis(this.value)"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Tenant --</option>

                        @foreach($tenants as $tenant)
                            @php
                                // Cek apakah tenant ini ada di tabel TenantKeluar
                                $isKeluar = \App\Models\TenantKeluar::where('tenant_masuk_id', $tenant->id)->exists();
                            @endphp

                            {{-- Tampilkan Opsi --}}
                            <option value="{{ $tenant->id }}" class="{{ $isKeluar ? 'text-red-600 font-bold' : 'text-gray-900' }}">
                                {{ $tenant->nama_tenant }}

                                @if($isKeluar)
                                    (SUDAH KELUAR - ADA TUNGGAKAN)
                                @else
                                    (AKTIF - ADA TUNGGAKAN)
                                @endif
                            </option>
                        @endforeach
                    </select>

                    <input type="hidden" name="invoice_id" id="invoice_id">
                    <p class="text-xs text-gray-500 mt-1">Tenant yang sudah lunas tidak akan muncul di daftar ini.</p>
                </div>

                <!-- 2. INFO TAGIHAN (Readonly & Otomatis) -->
                <div class="col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tagihan Prioritas (Wajib Dibayar)</label>
                    <input type="text" id="invoice_label" readonly
                           class="w-full px-4 py-2 border border-gray-200 bg-gray-100 rounded-lg text-gray-600 cursor-not-allowed font-medium"
                           placeholder="Menunggu pilihan tenant...">
                    <p class="text-xs text-orange-500 mt-1 hidden" id="loading_text">Sedang mencari tagihan terlama...</p>
                </div>

                <!-- 3. JUMLAH DIBAYAR -->
                <div class="col-span-1">
                    <label for="jumlah_dibayar" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Dibayar (Rp)</label>
                    <div class="relative">
                        <input type="number" name="jumlah_dibayar" id="jumlah_dibayar" min="1" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="0">
                        <!-- Tombol Bantuan -->
                        <button type="button" onclick="bayarLunas()" id="btn-lunas" class="hidden absolute top-0 right-0 h-full px-3 text-xs bg-green-500 text-white rounded-r-lg hover:bg-green-600">
                            Bayar Full
                        </button>
                    </div>
                    <p class="text-xs text-blue-500 mt-1 font-semibold" id="info_sisa"></p>
                </div>

                <!-- 4. TANGGAL -->
                <div class="col-span-1">
                    <label for="tanggal_pembayaran" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Pembayaran</label>
                    <input type="date" name="tanggal_pembayaran" id="tanggal_pembayaran" value="{{ date('Y-m-d') }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- 5. METODE -->
                <div class="col-span-1">
                    <label for="metode_pembayaran" class="block text-sm font-semibold text-gray-700 mb-2">Metode Pembayaran</label>
                    <select name="metode_pembayaran" id="metode_pembayaran" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="cash">Cash (Tunai)</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="gopay">GoPay</option>
                        <option value="ovo">OVO</option>
                        <option value="dana">DANA</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>

                <!-- 6. UPLOAD BUKTI -->
                <div class="col-span-1">
                    <label for="bukti_pembayaran" class="block text-sm font-semibold text-gray-700 mb-2">Upload Bukti (Opsional)</label>
                    <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- 7. KETERANGAN -->
                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-semibold text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="2"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
            </div>

            <!-- BUTTONS -->
            <div class="flex items-center justify-end mt-8 border-t pt-6 gap-3">
                <a href="{{ route('admin.pembayaran.index') }}" class="px-5 py-2 text-sm text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">Batal</a>
                <button type="submit" id="btn-submit" disabled class="px-5 py-2 text-sm text-white bg-gray-400 cursor-not-allowed rounded-lg shadow transition">Simpan Pembayaran</button>
            </div>
        </form>
    </div>

    <!-- Script AJAX untuk Menghubungkan ke Controller -->
    <script>
        let sisaTagihanGlobal = 0;

        function getInvoiceOtomatis(tenantId) {
            // Reset Form
            document.getElementById('invoice_id').value = '';
            document.getElementById('invoice_label').value = '';
            document.getElementById('jumlah_dibayar').value = '';
            document.getElementById('info_sisa').textContent = '';
            document.getElementById('btn-lunas').classList.add('hidden');

            // Matikan tombol submit dulu
            const btnSubmit = document.getElementById('btn-submit');
            btnSubmit.disabled = true;
            btnSubmit.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            btnSubmit.classList.add('bg-gray-400', 'cursor-not-allowed');

            if (!tenantId) return;

            // Tampilkan Loading
            document.getElementById('loading_text').classList.remove('hidden');
            document.getElementById('invoice_label').value = 'Memuat data...';

            // Panggil API getInvoicesByTenant yang sudah kita buat di Controller
            // Pastikan Anda sudah membuat Route untuk ini!
            fetch(`/admin/pembayaran/get-invoices/${tenantId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('loading_text').classList.add('hidden');

                    if (data.length > 0) {
                        // Data[0] adalah invoice terlama (karena sudah disortir di Controller)
                        const invoice = data[0];

                        // Isi Form Otomatis
                        document.getElementById('invoice_id').value = invoice.id;
                        document.getElementById('invoice_label').value = invoice.label;

                        // Simpan sisa tagihan untuk tombol "Bayar Full"
                        sisaTagihanGlobal = invoice.sisa_tagihan;

                        // Format Rupiah untuk Info
                        let formatRupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(invoice.sisa_tagihan);
                        document.getElementById('info_sisa').textContent = "Sisa Tagihan Invoice Ini: " + formatRupiah;

                        // Tampilkan tombol bayar full
                        document.getElementById('btn-lunas').classList.remove('hidden');

                        // Aktifkan Tombol Submit
                        btnSubmit.disabled = false;
                        btnSubmit.classList.remove('bg-gray-400', 'cursor-not-allowed');
                        btnSubmit.classList.add('bg-blue-600', 'hover:bg-blue-700');
                    } else {
                        document.getElementById('invoice_label').value = 'Tidak ada tagihan belum lunas.';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('loading_text').classList.add('hidden');
                    document.getElementById('invoice_label').value = 'Gagal memuat data.';
                });
        }

        function bayarLunas() {
            if (sisaTagihanGlobal > 0) {
                document.getElementById('jumlah_dibayar').value = sisaTagihanGlobal;
            }
        }
    </script>

@endsection
