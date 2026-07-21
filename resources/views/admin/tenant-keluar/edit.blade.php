@extends('layouts.admin')

@section('title', 'Edit Tenant Keluar')

@section('content')

    <!-- Header -->
    <header class="bg-white shadow-md p-4 rounded-lg flex justify-between items-center border border-gray-200 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center">
            <span class="mr-2">✏️</span> Edit Tenant Keluar
        </h1>
        <div class="flex items-center space-x-4">
            <div class="flex items-center space-x-2 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-200">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
                     alt="User Avatar" class="h-8 w-8 rounded-full shadow">
                <div class="leading-tight min-w-0">
                    <p class="block text-sm font-semibold text-gray-700 truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                @csrf
                <button type="submit"
                        class="p-2 rounded-full hover:bg-red-100 transition-colors duration-200 group"
                        title="Logout">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5 text-gray-600 group-hover:text-red-600 transition-colors duration-200"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-600 mb-6">
        <ol class="flex items-center space-x-1">
            <li><a href="{{ route('admin.dashboard') }}" class="text-blue-500 hover:underline">Dashboard</a></li>
            <li class="flex items-center">
                <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </li>
            <li><a href="{{ route('admin.tenant-keluar.index') }}" class="text-blue-500 hover:underline">Tenant Keluar</a></li>
            <li class="flex items-center">
                <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </li>
            <li class="text-gray-800 font-medium">Edit</li>
        </ol>
    </nav>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow">
            <div class="flex items-center">
                <svg class="h-5 w-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="font-medium">Terjadi Kesalahan</p>
            </div>
            <ul class="mt-2 list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Container -->
    <div class="bg-white p-6 rounded-xl shadow border border-gray-200 mb-8">
        <form method="POST" action="{{ route('admin.tenant-keluar.update', $tenantKeluar) }}" id="tenantKeluarForm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label for="tenant_masuk_id" class="block text-sm font-medium text-gray-700 mb-2">Nama Tenant</label>
                    <select name="tenant_masuk_id" id="tenant_masuk_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Pilih Tenant</option>
                        @foreach ($tenantMasuks as $item)
                            <option value="{{ $item->id }}" {{ old('tenant_masuk_id', $tenantKeluar->tenant_masuk_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_tenant }} ({{ $item->kode_tenant }})
                            </option>
                        @endforeach
                    </select>
                    @error('tenant_masuk_id')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_keluar" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Keluar</label>
                    <input type="date" name="tanggal_keluar" id="tanggal_keluar" value="{{ old('tanggal_keluar', $tenantKeluar->tanggal_keluar) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    @error('tanggal_keluar')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">{{ old('keterangan', $tenantKeluar->keterangan) }}</textarea>
                    @error('keterangan')
                        <p class="text-red-500 text-xs mt-1 flex items-center">
                            <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- TTD Digital Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 pt-6 border-t border-gray-200">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanda Tangan Pihak Tenant (Penyewa)</label>
                    
                    @if($tenantKeluar->ttd_tenant_path)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-1">Tanda Tangan Saat Ini:</p>
                        <img src="{{ asset($tenantKeluar->ttd_tenant_path) }}" alt="TTD Tenant" class="h-20 object-contain border rounded bg-white p-1">
                        <p class="text-[10px] text-amber-600 mt-1">*Menggambar di bawah akan mengganti tanda tangan ini.</p>
                    </div>
                    @endif

                    <div class="border border-dashed border-gray-300 bg-gray-50 rounded-xl p-3 mb-2">
                        <canvas id="signature-pad-tenant" class="w-full h-[180px] bg-white rounded-lg border border-gray-200 cursor-crosshair touch-none block"></canvas>
                    </div>
                    <div class="text-right">
                        <button type="button" class="px-3 py-1 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-semibold rounded transition-colors" onclick="signaturePadTenant.clear()">Hapus / Ulangi TTD</button>
                    </div>
                    <input type="hidden" name="ttd_tenant_base64" id="ttd_tenant_base64">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanda Tangan Pihak Supervisor (Manajemen)</label>
                    
                    @if($tenantKeluar->ttd_admin_path)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-1">Tanda Tangan Saat Ini:</p>
                        <img src="{{ asset($tenantKeluar->ttd_admin_path) }}" alt="TTD Admin" class="h-20 object-contain border rounded bg-white p-1">
                        <p class="text-[10px] text-amber-600 mt-1">*Menggambar di bawah akan mengganti tanda tangan ini.</p>
                    </div>
                    @endif

                    <div class="border border-dashed border-gray-300 bg-gray-50 rounded-xl p-3 mb-2">
                        <canvas id="signature-pad-admin" class="w-full h-[180px] bg-white rounded-lg border border-gray-200 cursor-crosshair touch-none block"></canvas>
                    </div>
                    <div class="text-right">
                        <button type="button" class="px-3 py-1 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-semibold rounded transition-colors" onclick="signaturePadAdmin.clear()">Hapus / Ulangi TTD</button>
                    </div>
                    <input type="hidden" name="ttd_admin_base64" id="ttd_admin_base64">
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-end space-y-4 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.tenant-keluar.index') }}"
                   class="w-full sm:w-auto px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors text-center">
                    Batal
                </a>
                <button type="submit"
                        class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Tenant
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script>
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
        // Set timeout to ensure CSS is loaded and dimensions are correct
        setTimeout(resizeCanvas, 200);

        const form = document.getElementById('tenantKeluarForm');
        form.addEventListener('submit', function(e) {
            if (!signaturePadTenant.isEmpty()) {
                document.getElementById('ttd_tenant_base64').value = signaturePadTenant.toDataURL('image/png');
            }
            if (!signaturePadAdmin.isEmpty()) {
                document.getElementById('ttd_admin_base64').value = signaturePadAdmin.toDataURL('image/png');
            }
        });
    </script>

    <!-- Footer -->
    <footer class="text-center text-gray-500 text-sm py-4 border-t border-gray-200">
        <p>&copy; {{ date('Y') }} Pakuan Food Court Admin Panel</p>
    </footer>
</div>
@endsection
