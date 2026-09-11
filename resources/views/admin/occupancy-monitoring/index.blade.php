@extends('layouts.admin')

@section('title', 'Occupancy Monitoring')

@section('content')


<div class="px-2 sm:px-4 pb-10">

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <h1 class="text-xl font-bold text-gray-800 tracking-tight text-center sm:text-left">Occupancy Monitoring</h1>

        <div class="flex items-center space-x-3 bg-gray-50 p-2 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 capitalize">({{ Auth::user()->role }})</span>
            </div>
            <div class="h-8 w-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-xs font-bold">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
        </div>
    </header>

    <!-- BAGIAN 1: STATUS SLOT (VISUAL GRID) -->
    <div class="mb-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-2">
            <h2 class="text-lg font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Status Ketersediaan Slot
            </h2>
            <!-- Legend Simpel untuk HP -->
            <div class="flex items-center gap-4 text-[10px] font-bold uppercase tracking-widest text-gray-500">
                <div class="flex items-center gap-1"><span class="w-3 h-3 bg-green-500 rounded-full"></span> Kosong</div>
                <div class="flex items-center gap-1"><span class="w-3 h-3 bg-red-500 rounded-full"></span> Terisi</div>
            </div>
        </div>

        <p class="text-xs text-gray-400 mb-6 italic leading-relaxed bg-blue-50 p-3 rounded-lg border-l-4 border-blue-400">
            * Klik pada slot berwarna <b>Merah</b> untuk melihat detail menu & barang. <br>
            * Gunakan tombol <b>Switch</b> di bawah kartu untuk mengubah status Buka/Tutup tenant.
        </p>

        <div class="space-y-10">
            @foreach($occupancyData as $group)
                <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-black text-gray-400 text-xs uppercase tracking-[0.2em] mb-5 border-b pb-3 flex justify-between">
                        {{ $group['jenis'] }}
                        <span class="text-blue-600 font-bold tracking-normal italic">{{ count($group['slots']) }} Slot</span>
                    </h3>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 sm:gap-4">
                        @foreach($group['slots'] as $slot)
                            <div
                                @if($slot['status'] === 'Terisi')
                                    onclick="openModal({{ json_encode($slot['data']) }})"
                                    class="relative p-4 rounded-2xl border-2 flex flex-col items-center justify-between text-center transition-all cursor-pointer hover:shadow-xl active:scale-95 bg-red-50 border-red-200 hover:bg-red-100 min-h-[220px]"
                                @else
                                    class="relative p-4 rounded-2xl border-2 flex flex-col items-center justify-center text-center transition bg-green-50 border-green-200 border-dashed min-h-[220px]"
                                @endif
                            >
                                <!-- Kode Slot -->
                                <span class="absolute top-2 left-2 text-[10px] font-black {{ $slot['status'] === 'Terisi' ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $slot['kode_slot'] }}
                                </span>

                                <!-- AREA KONTEN UTAMA -->
                                <div class="flex flex-col items-center w-full mt-4">
                                    <!-- Icon/Foto Status -->
                                    <div class="mb-3">
                                        @if($slot['status'] === 'Terisi')
                                            <div class="w-14 h-14 rounded-full bg-white p-1 shadow-sm flex items-center justify-center mx-auto overflow-hidden border-2 border-red-200">
                                                @if($slot['foto'])
                                                    <img src="{{ asset('storage/'.$slot['foto']) }}" class="w-full h-full rounded-full object-cover" alt="Foto">
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                @endif
                                            </div>
                                        @else
                                            <div class="w-14 h-14 rounded-full bg-white flex items-center justify-center mx-auto text-green-500 shadow-inner border-2 border-green-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <h4 class="text-[11px] font-black text-gray-800 uppercase leading-tight line-clamp-2 min-h-[2.5em] flex items-center justify-center w-full">
                                        {{ $slot['status'] === 'Terisi' ? $slot['penyewa'] : 'KOSONG' }}
                                    </h4>
                                </div>

                                <!-- AREA STATUS & TOGGLE -->
                                <div class="w-full mt-2">
                                    @if($slot['status'] === 'Terisi')
                                        <!-- Badge Status Sewa -->
                                        <div class="mb-3 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-red-500 text-white shadow-md shadow-red-100 inline-block">
                                            {{ $slot['status'] }}
                                        </div>

                                        <!-- FITUR BUKA / TUTUP & WHATSAPP -->
                                        <!-- Gunakan stopPropagation agar saat klik switch tidak membuka modal -->
                                        <div class="w-full pt-3 border-t border-red-200" onclick="event.stopPropagation()">
                                            <div class="flex items-center justify-between bg-white bg-opacity-60 rounded-lg p-2 border border-red-100">
                                                <span class="text-[9px] font-bold text-gray-500 uppercase">Status Toko</span>

                                                @php
                                                    $isOpen = $slot['data']['is_open'] ?? false;
                                                    $isWaActive = $slot['data']['is_wa_active'] ?? true;
                                                    $tenantId = $slot['data']['id'] ?? 0;
                                                    $tenantWaNum = $slot['data']['no_whatsapp'] ?? '-';
                                                @endphp

                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox"
                                                           class="sr-only peer"
                                                           onchange="toggleTenantStatus(this, {{ $tenantId }})"
                                                           {{ $isOpen ? 'checked' : '' }}>
                                                    <div class="w-9 h-5 bg-gray-300 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500"></div>
                                                </label>
                                            </div>
                                            <!-- Label Text Buka/Tutup -->
                                            <p id="status-text-{{ $tenantId }}" class="text-[9px] font-black uppercase mt-1 {{ $isOpen ? 'text-green-600' : 'text-gray-400' }}">
                                                {{ $isOpen ? 'BUKA' : 'TUTUP' }}
                                            </p>

                                            <!-- TOGGLE STATUS WHATSAPP -->
                                            <div class="mt-2 pt-2 border-t border-red-100">
                                                <div class="flex items-center justify-between bg-white bg-opacity-60 rounded-lg p-2 border border-red-100">
                                                    <div class="flex items-center gap-1">
                                                        <i class="bi bi-whatsapp text-[11px] text-emerald-600"></i>
                                                        <span class="text-[9px] font-bold text-gray-500 uppercase">Nomor WA</span>
                                                    </div>

                                                    <label class="relative inline-flex items-center cursor-pointer" title="Aktifkan atau Nonaktifkan tombol WA di menu & katalog publik">
                                                        <input type="checkbox"
                                                               class="sr-only peer"
                                                               onchange="toggleTenantWa(this, {{ $tenantId }})"
                                                               {{ $isWaActive ? 'checked' : '' }}>
                                                        <div class="w-9 h-5 bg-gray-300 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500"></div>
                                                    </label>
                                                </div>
                                                <div class="flex items-center justify-between mt-1 px-1">
                                                    <span id="wa-text-{{ $tenantId }}" class="text-[9px] font-black uppercase {{ $isWaActive ? 'text-emerald-600' : 'text-gray-400' }}">
                                                        {{ $isWaActive ? 'WA AKTIF' : 'WA NONAKTIF' }}
                                                    </span>
                                                    <span class="text-[8px] text-gray-400 font-mono truncate max-w-[80px]" title="{{ $tenantWaNum }}">{{ $tenantWaNum }}</span>
                                                </div>
                                            </div>

                                            <!-- INPUT PRIORITAS -->
                                            <div class="mt-2 pt-2 border-t border-red-100 flex items-center justify-between">
                                                <span class="text-[9px] font-bold text-gray-400 uppercase">Prioritas</span>
                                                <input type="number" 
                                                       value="{{ $slot['data']['priority'] ?? 0 }}" 
                                                       min="0"
                                                       class="w-12 text-center text-[10px] font-black bg-white border border-red-100 rounded p-1 focus:ring-1 focus:ring-blue-500 outline-none"
                                                       onchange="updatePriority(this, {{ $tenantId }})">
                                            </div>
                                        </div>
                                    @else
                                        <div class="mt-auto px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest text-green-500">
                                            {{ $slot['status'] }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- BAGIAN 2: RIWAYAT TENANT KELUAR -->
    <div class="mt-16">
        <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center">
            <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Riwayat Tenant Keluar
        </h2>

        <!-- MOBILE VIEW: CARD LIST -->
        <div class="grid grid-cols-1 gap-4 md:hidden">
            @forelse ($historyKeluar as $item)
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="font-mono text-[10px] font-black text-red-600 bg-red-50 px-2 py-1 rounded uppercase tracking-tighter border border-red-100">
                            {{ $item->tenantMasuk->kode_tenant }}
                        </span>
                        <h3 class="text-base font-bold text-gray-800 mt-2 uppercase">{{ $item->tenantMasuk->nama_tenant }}</h3>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 border-t pt-4">
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Tgl Keluar</p>
                        <p class="text-xs font-bold text-red-600">{{ \Carbon\Carbon::parse($item->tanggal_keluar)->translatedFormat('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Lama Sewa</p>
                        <p class="text-xs font-bold text-gray-700">
                            {{ \Carbon\Carbon::parse($item->tenantMasuk->tanggal_sewa)->diff(\Carbon\Carbon::parse($item->tanggal_keluar))->format('%y th, %m bl, %d hr') }}
                        </p>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white p-10 rounded-2xl text-center text-gray-400 border-2 border-dashed">Belum ada history keluar.</div>
            @endforelse
        </div>

        <!-- LAPTOP VIEW: TABLE -->
        <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 font-black text-[10px] text-gray-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4 text-left">No.</th>
                        <th class="px-6 py-4 text-left">Nama Tenant</th>
                        <th class="px-6 py-4 text-center">Kode Slot</th>
                        <th class="px-6 py-4 text-left">Tanggal Keluar</th>
                        <th class="px-6 py-4 text-left">Durasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @foreach ($historyKeluar as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800 uppercase">{{ $item->tenantMasuk->nama_tenant }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-mono text-xs font-bold bg-gray-100 px-2 py-1 rounded">{{ $item->tenantMasuk->kode_tenant }}</span>
                        </td>
                        <td class="px-6 py-4 text-red-600 font-semibold">{{ \Carbon\Carbon::parse($item->tanggal_keluar)->translatedFormat('d M Y') }}</td>
                        <td class="px-6 py-4 text-gray-500">
                             {{ \Carbon\Carbon::parse($item->tenantMasuk->tanggal_sewa)->diff(\Carbon\Carbon::parse($item->tanggal_keluar))->format('%y Thn %m Bln %d Hari') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $historyKeluar->links() }}</div>
    </div>

    <!-- MODAL DETAIL TENANT -->
    <div id="tenantModal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-black bg-opacity-60 transition-opacity" aria-hidden="true" onclick="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-middle bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <!-- Modal Header -->
                <div class="bg-blue-600 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-base font-black text-white uppercase tracking-widest" id="modal-title italic">Detail Tenant</h3>
                    <button type="button" class="text-white hover:rotate-90 transition-transform duration-300" onclick="closeModal()">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="bg-white px-4 pt-6 pb-6 sm:p-8 max-h-[80vh] overflow-y-auto">
                    <!-- Layout Info Dasar -->
                    <div class="flex flex-col lg:flex-row gap-8">
                        <!-- Profile & KTP -->
                        <div class="w-full lg:w-1/3 flex flex-col gap-6">
                            <div class="text-center">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 italic text-left">Foto Tenant</p>
                                <div id="modal-foto-container" class="aspect-square w-48 mx-auto bg-gray-50 rounded-2xl overflow-hidden border-2 border-gray-100 shadow-inner"></div>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 italic">Kartu Identitas (KTP)</p>
                                <div id="modal-ktp-container" class="w-full aspect-video bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden"></div>
                            </div>
                        </div>
                        <!-- Data Teks -->
                        <div class="w-full lg:w-2/3">
                            <h4 id="modal-nama-tenant" class="text-2xl font-black text-gray-900 uppercase tracking-tight mb-1">Nama Tenant</h4>
                            <span id="modal-kode-tenant" class="inline-block bg-blue-50 text-blue-700 rounded px-3 py-1 text-xs font-mono font-bold mb-6">CODE-01</span>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8 text-sm">
                                <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                    <p class="text-[10px] text-gray-400 uppercase font-black mb-1">Pemilik</p>
                                    <p id="modal-pemilik" class="font-bold text-gray-800">-</p>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                    <p class="text-[10px] text-gray-400 uppercase font-black mb-1">No. WhatsApp</p>
                                    <p id="modal-wa" class="font-bold text-gray-800">-</p>
                                </div>
                                <div class="bg-gray-50 p-3 rounded-xl border border-gray-100 sm:col-span-2">
                                    <p class="text-[10px] text-gray-400 uppercase font-black mb-1">Tanggal Mulai Sewa</p>
                                    <p id="modal-tgl-sewa" class="font-bold text-gray-800">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-10 border-gray-100">
                    <!-- List Menu & Barang -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div>
                            <h5 class="font-black text-[11px] text-gray-400 uppercase tracking-widest mb-4 flex items-center">
                                <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span> Daftar Menu
                            </h5>
                            <div class="overflow-x-auto rounded-2xl border border-gray-100">
                                <table class="min-w-full divide-y divide-gray-100">
                                    <thead class="bg-gray-50 text-[10px] font-bold text-gray-400 uppercase">
                                        <tr>
                                            <th class="px-4 py-3 text-left">Menu</th>
                                            <th class="px-4 py-3 text-left">Harga</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modal-menu-body" class="bg-white divide-y divide-gray-50 text-xs"></tbody>
                                </table>
                            </div>
                            <!-- WhatsApp Confirmation Button -->
                            <div id="modal-wa-confirm-container" class="mt-4"></div>
                        </div>
                        <div>
                            <h5 class="font-black text-[11px] text-gray-400 uppercase tracking-widest mb-4 flex items-center">
                                <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span> Barang Elektronik
                            </h5>
                            <div class="overflow-x-auto rounded-2xl border border-gray-100">
                                <table class="min-w-full divide-y divide-gray-100">
                                    <thead class="bg-gray-50 text-[10px] font-bold text-gray-400 uppercase">
                                        <tr>
                                            <th class="px-4 py-3 text-left">Barang</th>
                                            <th class="px-4 py-3 text-center">Watt</th>
                                        </tr>
                                    </thead>
                                    <tbody id="modal-barang-body" class="bg-white divide-y divide-gray-50 text-xs"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Footer Modal -->
                <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse">
                    <button type="button" class="w-full sm:w-auto inline-flex justify-center rounded-xl bg-blue-600 px-8 py-3 text-sm font-black text-white uppercase tracking-widest hover:bg-blue-700 transition shadow-lg shadow-blue-100" onclick="closeModal()">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // --- 1. Fungsi Modal (Yang sudah ada) ---
        function openModal(data) {
            document.getElementById('modal-nama-tenant').innerText = data.nama_tenant;
            document.getElementById('modal-kode-tenant').innerText = data.kode_tenant;
            document.getElementById('modal-pemilik').innerText = data.nama_pemilik;
            document.getElementById('modal-wa').innerText = data.no_whatsapp;

            const date = new Date(data.tanggal_sewa);
            document.getElementById('modal-tgl-sewa').innerText = date.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });

            const fotoContainer = document.getElementById('modal-foto-container');
            fotoContainer.innerHTML = data.foto_tenant_path ? `<img src="/storage/${data.foto_tenant_path}" class="w-full h-full object-cover">` : `<div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-300 italic text-[10px]">No Photo</div>`;

            const ktpContainer = document.getElementById('modal-ktp-container');
            if(data.ktp_path) {
                const ktpSrc = `/storage/${data.ktp_path}`;
                ktpContainer.innerHTML = `<img src="${ktpSrc}" class="w-full h-full object-cover cursor-zoom-in" onclick="window.open('${ktpSrc}', '_blank')">`;
            } else {
                ktpContainer.innerHTML = `<span class="text-[10px] text-gray-400 italic">No KTP Attached</span>`;
            }

            const menuBody = document.getElementById('modal-menu-body');
            menuBody.innerHTML = '';
            let menuListText = ''; // Untuk pesan WA
            if (data.menus && data.menus.length > 0) {
                data.menus.forEach((menu, index) => {
                    menuBody.innerHTML += `<tr><td class="px-4 py-3 font-bold text-gray-700 uppercase">${menu.nama_menu}</td><td class="px-4 py-3 text-gray-500">Rp ${new Intl.NumberFormat('id-ID').format(menu.harga_menu || 0)}</td></tr>`;
                    menuListText += `${index + 1}. ${menu.nama_menu} (Rp ${new Intl.NumberFormat('id-ID').format(menu.harga_menu || 0)})\n`;
                });
            } else {
                menuBody.innerHTML = `<tr><td colspan="2" class="px-4 py-6 text-center text-gray-400 italic">No menu found</td></tr>`;
            }

            // Update Link WhatsApp Konfirmasi
            const waConfirmContainer = document.getElementById('modal-wa-confirm-container');
            if (data.no_whatsapp) {
                // Bersihkan nomor (hilangkan karakter non-digit)
                let phone = data.no_whatsapp.replace(/\D/g, '');
                // Pastikan format internasional (awalan 62)
                if (phone.startsWith('0')) {
                    phone = '62' + phone.substring(1);
                } else if (!phone.startsWith('62')) {
                    phone = '62' + phone;
                }

                const message = encodeURIComponent(
                    `Halo ${data.nama_tenant},\n\nKami ingin mengonfirmasi daftar menu yang terdaftar di sistem kami:\n\n${menuListText}\nApakah menu tersebut sudah benar? Dan jika masih ada kekosongan bisa konfirmasi. Untuk harga jual yang masih kosong minta tolong untuk diisi. Terima kasih.`
                );
                
                waConfirmContainer.innerHTML = `
                    <a href="https://wa.me/${phone}?text=${message}" target="_blank" class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white text-[10px] font-black uppercase tracking-widest py-3 px-4 rounded-xl transition shadow-lg shadow-green-100">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Konfirmasi Menu via WhatsApp
                    </a>
                `;
            } else {
                waConfirmContainer.innerHTML = `
                    <div class="text-[10px] text-gray-400 italic text-center p-3 border border-dashed rounded-xl">
                        No WhatsApp number available
                    </div>
                `;
            }

            const barangBody = document.getElementById('modal-barang-body');
            barangBody.innerHTML = '';
            if (data.barangs && data.barangs.length > 0) {
                data.barangs.forEach(barang => {
                    barangBody.innerHTML += `<tr><td class="px-4 py-3 font-bold text-gray-700 uppercase">${barang.nama_barang} <span class="text-[10px] font-normal lowercase">(${barang.jumlah_barang} unit)</span></td><td class="px-4 py-3 text-center text-gray-500 font-mono">${barang.listrik}W</td></tr>`;
                });
            } else {
                barangBody.innerHTML = `<tr><td colspan="2" class="px-4 py-6 text-center text-gray-400 italic">No electronics found</td></tr>`;
            }

            document.getElementById('tenantModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('tenantModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // --- 2. Fungsi Toggle Status ---
        function toggleTenantStatus(checkbox, tenantId) {
            const isChecked = checkbox.checked;
            const statusText = document.getElementById(`status-text-${tenantId}`);

            // Ubah teks UI sementara (optimistic update)
            if (isChecked) {
                statusText.innerText = 'BUKA';
                statusText.classList.remove('text-gray-400');
                statusText.classList.add('text-green-600');
            } else {
                statusText.innerText = 'TUTUP';
                statusText.classList.remove('text-green-600');
                statusText.classList.add('text-gray-400');
            }

            // Ambil CSRF token dari meta head
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token meta tag tidak ditemukan!');
                alert('Gagal mengubah status: CSRF token tidak tersedia.');
                checkbox.checked = !isChecked;
                return;
            }

            fetch(`/admin/tenant/${tenantId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                },
                body: JSON.stringify({ is_open: isChecked })
            })
            .then(response => {
                // Selalu parse JSON dulu untuk dapat pesan error dari server
                return response.json().then(data => {
                    if (!response.ok) {
                        // Lempar error dengan pesan dari server (bukan hanya status code)
                        throw new Error(data.message || `Server error: ${response.status}`);
                    }
                    return data;
                });
            })
            .then(data => {
                console.log('Status berhasil diperbarui:', data);
                // Berhasil — UI sudah diupdate di atas (optimistic)
            })
            .catch((error) => {
                console.error('Error toggle status:', error);
                alert('Gagal mengubah status.\n\n' + error.message);
                // Kembalikan status checkbox & teks ke kondisi semula
                checkbox.checked = !isChecked;
                if (isChecked) {
                    statusText.innerText = 'TUTUP';
                    statusText.classList.remove('text-green-600');
                    statusText.classList.add('text-gray-400');
                } else {
                    statusText.innerText = 'BUKA';
                    statusText.classList.remove('text-gray-400');
                    statusText.classList.add('text-green-600');
                }
            });
        }

        // --- 2b. Fungsi Toggle WhatsApp ---
        function toggleTenantWa(checkbox, tenantId) {
            const isChecked = checkbox.checked;
            const waText = document.getElementById(`wa-text-${tenantId}`);

            // Ubah teks UI sementara (optimistic update)
            if (isChecked) {
                waText.innerText = 'WA AKTIF';
                waText.classList.remove('text-gray-400');
                waText.classList.add('text-emerald-600');
            } else {
                waText.innerText = 'WA NONAKTIF';
                waText.classList.remove('text-emerald-600');
                waText.classList.add('text-gray-400');
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token meta tag tidak ditemukan!');
                alert('Gagal mengubah status WA: CSRF token tidak tersedia.');
                checkbox.checked = !isChecked;
                return;
            }

            fetch(`/admin/tenant/${tenantId}/toggle-wa`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                },
                body: JSON.stringify({ is_wa_active: isChecked })
            })
            .then(response => {
                return response.json().then(data => {
                    if (!response.ok) {
                        throw new Error(data.message || `Server error: ${response.status}`);
                    }
                    return data;
                });
            })
            .then(data => {
                console.log('Status WhatsApp berhasil diperbarui:', data);
            })
            .catch((error) => {
                console.error('Error toggle WA:', error);
                alert('Gagal mengubah status WhatsApp.\n\n' + error.message);
                checkbox.checked = !isChecked;
                if (isChecked) {
                    waText.innerText = 'WA NONAKTIF';
                    waText.classList.remove('text-emerald-600');
                    waText.classList.add('text-gray-400');
                } else {
                    waText.innerText = 'WA AKTIF';
                    waText.classList.remove('text-gray-400');
                    waText.classList.add('text-emerald-600');
                }
            });
        }

        // --- 3. Fungsi Update Priority ---
        function updatePriority(input, tenantId) {
            const priority = input.value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Visual feedback
            input.classList.add('bg-blue-50', 'border-blue-200');

            fetch(`/admin/tenant/${tenantId}/update-priority`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ priority: priority })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Success flash effect
                    input.classList.remove('bg-blue-50', 'border-blue-200');
                    input.classList.add('bg-green-50', 'border-green-200');
                    setTimeout(() => {
                        input.classList.remove('bg-green-50', 'border-green-200');
                    }, 1000);
                } else {
                    alert('Gagal update prioritas: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan sistem.');
            });
        }
    </script>

    <!-- Footer -->
    <footer class="mt-12 text-center text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em] pt-8 border-t border-gray-50">
        © {{ date('Y') }} • Pakuan Food Court
    </footer>
</div>
@endsection
