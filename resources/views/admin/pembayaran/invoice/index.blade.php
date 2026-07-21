@extends('layouts.admin')

@section('title', 'Daftar Invoice')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <h1 class="text-xl font-bold text-gray-800 tracking-tight">Daftar Invoice</h1>

        <div class="flex items-center space-x-3 bg-gray-50 p-1.5 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}" class="border-l border-gray-300 pl-2">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-red-600 p-1 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- Breadcrumb -->
    <div class="mb-6 text-xs sm:text-sm text-gray-500">
        <span class="text-gray-400">Dashboards /</span> <span class="font-semibold text-blue-600">Invoice</span>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-800 p-3 rounded shadow-sm text-sm">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-800 p-3 rounded shadow-sm text-sm">
        {{ session('error') }}
    </div>
    @endif

    <!-- ACTION BAR -->
    <div class="flex flex-col space-y-4 mb-6">
        <div class="flex flex-wrap gap-2">
            <!-- Tambah Invoice -->
            <a href="{{ route('admin.invoice.create') }}" class="flex-1 sm:flex-none bg-blue-600 text-white px-4 py-2.5 rounded-xl hover:bg-blue-700 shadow-md transition flex justify-center items-center font-bold text-sm">
                <span class="mr-2 text-lg">+</span> Tambah
            </a>

            <!-- Bulk Delete -->
            <button type="button" id="btn-bulk-delete" onclick="submitBulkDelete()" class="hidden flex-1 sm:flex-none bg-red-600 text-white px-4 py-2.5 rounded-xl hover:bg-red-700 shadow-md items-center justify-center font-bold text-sm animate-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Hapus (<span id="count-selected">0</span>)
            </button>

            <!-- Broadcast WA -->
            <button type="button" onclick="toggleModal('bulkWaModal')" class="flex-1 sm:flex-none bg-green-600 text-white px-4 py-2.5 rounded-xl hover:bg-green-700 shadow-md transition flex justify-center items-center font-bold text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.414 0 .004 5.411.001 12.045a11.811 11.811 0 001.592 5.911L0 24l6.147-1.613a11.771 11.771 0 005.907 1.577h.005c6.632 0 12.042-5.411 12.045-12.046a11.811 11.811 0 00-3.535-8.523" /></svg>
                Broadcast WA
            </button>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.invoice.index') }}" method="GET" class="w-full">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 shadow-sm text-sm"
                    placeholder="Cari Nama Tenant...">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                @if(request('search'))
                <a href="{{ route('admin.invoice.index') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        <div class="flex items-center space-x-2 px-2 py-1 bg-gray-100 rounded-lg w-fit">
            <input type="checkbox" id="select_all_ids_mobile" class="rounded border-gray-300 text-blue-600 w-4 h-4 cursor-pointer">
            <label for="select_all_ids_mobile" class="text-xs font-bold text-gray-500 uppercase tracking-widest leading-none mt-0.5">Pilih Semua</label>
        </div>

        @forelse ($invoices as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden">
            <!-- Header Card -->
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-start space-x-3">
                    <input type="checkbox" name="ids" class="checkbox_ids rounded border-gray-300 text-blue-600 w-5 h-5 cursor-pointer mt-1" value="{{ $item->id }}">
                    <div>
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">#{{ $item->kode_invoice }}</span>
                        <h3 class="text-base font-bold text-gray-800 uppercase leading-tight mt-1">{{ $item->nama_tenant }}</h3>
                        <p class="text-xs text-blue-600 font-mono">{{ $item->kode_tenant }}</p>
                    </div>
                </div>
                <span class="px-2 py-1 text-[9px] font-black uppercase rounded-full {{ $item->status === 'paid' ? 'bg-green-100 text-green-800' : ($item->status === 'overdue' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                    {{ ucfirst($item->status) }}
                </span>
            </div>

            <!-- Tagihan -->
            <div class="bg-gray-50 rounded-xl p-3 mb-4 flex justify-between items-center">
                <div>
                    <p class="text-[9px] text-gray-400 uppercase font-black">Total Tagihan</p>
                    <p class="text-sm font-black text-gray-900">Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[9px] text-gray-400 uppercase font-black">Jatuh Tempo</p>
                    <p class="text-xs font-bold text-red-600">{{ $item->tanggal_jatuh_tempo }}</p>
                </div>
            </div>

            <!-- Periode -->
            <div class="flex items-center space-x-2 text-[10px] text-gray-500 mb-4 px-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>{{ $item->periode }} • {{ \Carbon\Carbon::createFromFormat('m', $item->bulan)->translatedFormat('F') }} {{ $item->tahun }}</span>
            </div>

            <!-- Actions Grid -->
            <div class="grid grid-cols-4 gap-2 pt-4 border-t border-gray-50">
                <button type="button" onclick="openPdfModal('{{ $item->id }}', '{{ route('admin.invoice.print', $item->id) }}')" class="flex flex-col items-center p-2 bg-purple-50 text-purple-600 rounded-lg">
                    <span class="text-[10px] font-black uppercase">Invoice</span>
                </button>
                <form action="{{ route('admin.invoice.send_wa', $item->id) }}" method="POST" class="contents">
                    @csrf
                    <button type="submit" class="flex flex-col items-center p-2 bg-green-50 text-green-600 rounded-lg">
                        <span class="text-[10px] font-black uppercase">WA</span>
                    </button>
                </form>
                <a href="{{ route('admin.invoice.edit', $item) }}" class="flex flex-col items-center p-2 bg-blue-50 text-blue-600 rounded-lg">
                    <span class="text-[10px] font-black uppercase">Edit</span>
                </a>
                <form action="{{ route('admin.invoice.destroy', $item) }}" method="POST" class="contents" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="flex flex-col items-center p-2 bg-red-50 text-red-600 rounded-lg">
                        <span class="text-[10px] font-black uppercase">Del</span>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="p-10 text-center text-gray-400 bg-white rounded-2xl border-2 border-dashed">Data tidak ditemukan.</div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 font-black text-[10px] text-gray-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4 text-center"><input type="checkbox" id="select_all_ids_desktop" class="rounded border-gray-300 text-blue-600 w-4 h-4 cursor-pointer"></th>
                        <th class="px-6 py-4 text-left">No.</th>
                        <th class="px-6 py-4 text-left">Kode Invoice</th>
                        <th class="px-6 py-4 text-left">Tenant</th>
                        <th class="px-6 py-4 text-left">Tagihan</th>
                        <th class="px-6 py-4 text-left">Bulan/Tahun</th>
                        <th class="px-6 py-4 text-left">Jatuh Tempo</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($invoices as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-center"><input type="checkbox" name="ids" class="checkbox_ids rounded border-gray-300 text-blue-600 w-4 h-4 cursor-pointer" value="{{ $item->id }}"></td>
                        <td class="px-6 py-4 text-sm text-gray-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-800">{{ $item->kode_invoice }}</td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold text-gray-900 uppercase leading-none">{{ $item->nama_tenant }}</p>
                            <span class="text-[10px] font-mono text-gray-400">{{ $item->kode_tenant }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm font-black text-gray-700 font-mono whitespace-nowrap">Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-xs text-gray-500 uppercase">{{ \Carbon\Carbon::createFromFormat('m', $item->bulan)->translatedFormat('F') }} {{ $item->tahun }}</td>
                        <td class="px-6 py-4 text-xs font-bold text-red-500">{{ $item->tanggal_jatuh_tempo }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 text-[10px] font-black uppercase rounded-full {{ $item->status === 'paid' ? 'bg-green-100 text-green-800' : ($item->status === 'overdue' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center items-center gap-2">
                                <button onclick="openPdfModal('{{ $item->id }}', '{{ route('admin.invoice.print', $item->id) }}')" class="px-2 py-1.5 bg-purple-50 text-purple-600 rounded-lg flex items-center gap-1.5" title="Lihat Invoice">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    <span class="text-[10px] font-black uppercase">Invoice</span>
                                </button>
                                <form action="{{ route('admin.invoice.send_wa', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="p-1.5 bg-green-50 text-green-600 rounded-lg" title="WhatsApp">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.414 0 .004 5.411.001 12.045a11.811 11.811 0 001.592 5.911L0 24l6.147-1.613a11.771 11.771 0 005.907 1.577h.005c6.632 0 12.042-5.411 12.045-12.046a11.811 11.811 0 00-3.535-8.523" /></svg>
                                    </button>
                                </form>
                                <a href="{{ route('admin.invoice.edit', $item) }}" class="p-1.5 bg-blue-50 text-blue-600 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </a>
                                <form action="{{ route('admin.invoice.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 bg-red-50 text-red-600 rounded-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <form id="bulk-delete-form" action="{{ route('admin.invoice.bulk_delete') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Modal Bulk WA (Broadcast) -->
    <div id="bulkWaModal" class="fixed inset-0 z-[100] hidden overflow-y-auto bg-black bg-opacity-60 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl transform transition-all overflow-hidden">
            <div class="bg-green-600 p-4 flex justify-between items-center text-white">
                <h3 class="font-bold">Broadcast Invoice via WhatsApp</h3>
                <button onclick="toggleModal('bulkWaModal')" class="text-2xl leading-none">&times;</button>
            </div>
            <div id="setupState">
                <form id="waSetupForm">
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest border-b pb-2">1. Pilih Periode</h4>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Bulan</label>
                                    <select name="bulan" id="wa_bulan" class="w-full border-gray-200 rounded-xl text-sm p-2.5">
                                        @php
                                            $months = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
                                        @endphp
                                        @foreach($months as $k => $v)
                                            <option value="{{ $k }}" {{ date('m') == $k ? 'selected' : '' }}>{{ $v }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Tahun</label>
                                    <select name="tahun" id="wa_tahun" class="w-full border-gray-200 rounded-xl text-sm p-2.5">
                                        @for($y=2025; $y<=2030; $y++)
                                            <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <button type="button" onclick="previewWaData()" class="w-full py-2 bg-blue-50 text-blue-600 rounded-xl font-bold text-xs uppercase tracking-tight hover:bg-blue-100 transition">
                                Cek Penerima
                            </button>
                        </div>

                        <div class="space-y-4">
                            <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest border-b pb-2">2. Simulasi Pembayaran</h4>
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Hari</label>
                                    <input type="number" id="wa_jml_hari" value="30" class="w-full border-gray-200 rounded-xl text-sm p-2.5">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Minggu</label>
                                    <input type="number" id="wa_jml_minggu" value="4" class="w-full border-gray-200 rounded-xl text-sm p-2.5">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Bulan</label>
                                    <input type="number" id="wa_jml_bulan" value="1" class="w-full border-gray-200 rounded-xl text-sm p-2.5">
                                </div>
                            </div>
                            <div class="bg-yellow-50 p-3 rounded-xl border border-yellow-100">
                                <p class="text-[10px] text-yellow-700 leading-relaxed font-medium">
                                    * Nilai ini akan membagi total tagihan untuk ditampilkan sebagai opsi pembayaran di pesan WhatsApp.
                                </p>
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest border-b pb-2 mb-3">3. Daftar Penerima (<span id="wa_count">0</span>)</h4>
                            <div id="wa_preview_list" class="max-h-40 overflow-y-auto border border-gray-100 rounded-xl p-2 space-y-2 text-xs text-gray-600 bg-gray-50 italic">
                                Silakan klik "Cek Penerima" untuk melihat daftar tenant.
                            </div>
                        </div>
                    </div>
                    <div class="p-6 bg-gray-50 border-t flex gap-3">
                        <button type="button" onclick="toggleModal('bulkWaModal')" class="flex-1 px-4 py-3 border border-gray-200 rounded-xl text-gray-500 font-bold text-sm">Batal</button>
                        <button type="button" id="btnStartBlast" onclick="startWizard()" class="hidden flex-1 px-4 py-3 bg-green-600 text-white rounded-xl font-bold text-sm shadow-lg shadow-green-100 flex items-center justify-center gap-2">
                            Mulai Blast
                        </button>
                    </div>
                </form>
            </div>

            <!-- Wizard State (Hidden by default) -->
            <div id="wizardState" class="hidden p-6">
                <div class="text-center mb-8">
                    <span id="currentProcess" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Memproses...</span>
                    <div class="w-full bg-gray-100 rounded-full h-2 mt-2">
                        <div id="waProgressBar" class="bg-green-600 h-2 rounded-full transition-all duration-500" style="width: 0%"></div>
                    </div>
                </div>

                <div id="waActiveCard" class="bg-slate-50 border border-slate-100 rounded-2xl p-8 text-center mb-6">
                    <div class="flex justify-between items-start mb-4">
                         <h4 id="waActiveName" class="text-2xl font-black text-green-700 uppercase tracking-tight text-left">Nama Tenant</h4>
                         <a id="waViewLink" href="#" target="_blank" class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg text-[10px] font-bold uppercase hover:bg-blue-100 transition flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            Lihat Invoice
                         </a>
                    </div>
                    <p class="text-sm text-gray-500 mt-2 italic text-left">Tagihan Bulan Ini: <span id="waActiveTotal" class="font-black text-gray-900">Rp 0</span></p>
                    <p class="text-xs text-red-500 mt-1 italic text-left">Tunggakan Periode Lain: <span id="waActiveTunggakanLain" class="font-bold">Rp 0</span></p>
                    
                    <div class="mt-6 p-4 bg-white rounded-xl border border-dashed border-gray-200 text-left">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Preview Pesan:</p>
                        <p id="waPreviewText" class="text-xs text-gray-600 leading-relaxed whitespace-pre-line"></p>
                    </div>

                    <a id="waActiveLink" href="#" target="_blank" onclick="markInvoiceAsSent()" class="mt-8 block w-full bg-green-600 text-white font-black py-4 rounded-xl text-sm uppercase tracking-widest shadow-lg shadow-green-100 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.414 0 .004 5.411.001 12.045a11.811 11.811 0 001.592 5.911L0 24l6.147-1.613a11.771 11.771 0 005.907 1.577h.005c6.632 0 12.042-5.411 12.045-12.046a11.811 11.811 0 00-3.535-8.523" /></svg>
                        Buka WhatsApp
                    </a>
                    <button id="waBtnNext" onclick="nextWaTenant()" class="hidden mt-4 w-full py-4 bg-blue-600 text-white font-black rounded-xl text-sm uppercase tracking-widest">Lanjut Tenant &rarr;</button>
                </div>

                <div id="waDoneState" class="hidden text-center py-10">
                    <div class="text-6xl mb-4">🎉</div>
                    <h3 class="text-2xl font-black text-gray-800 uppercase tracking-tight">Selesai!</h3>
                    <p class="text-sm text-gray-400 mt-2">Semua pesan broadcast telah diproses.</p>
                    <button onclick="location.reload()" class="mt-8 px-8 py-4 bg-gray-100 text-gray-600 rounded-xl font-black text-xs uppercase tracking-widest">Tutup & Refresh</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal PDF (Simulasi) -->
    <div id="pdfModal" class="fixed inset-0 z-[100] hidden overflow-y-auto bg-black bg-opacity-60 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all overflow-hidden">
            <div class="bg-purple-600 p-4 flex justify-between items-center text-white">
                <h3 class="font-bold uppercase text-xs tracking-widest">Simulasi Opsi Pembayaran</h3>
                <button onclick="closePdfModal()" class="text-2xl leading-none">&times;</button>
            </div>
            <div class="p-6">
                <p class="text-[10px] text-gray-500 mb-6 italic">* Nilai ini untuk pembagian periode di dalam file PDF.</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Jumlah Hari</label>
                        <input type="number" id="input_hari" value="20" class="w-full border-gray-200 rounded-xl focus:ring-purple-500 p-3 text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Jumlah Minggu</label>
                        <input type="number" id="input_minggu" value="4" class="w-full border-gray-200 rounded-xl focus:ring-purple-500 p-3 text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Jumlah Bulan</label>
                        <input type="number" id="input_bulan" value="1" class="w-full border-gray-200 rounded-xl focus:ring-purple-500 p-3 text-sm">
                    </div>
                </div>
                <div class="mt-8 flex gap-3">
                    <button onclick="closePdfModal()" class="flex-1 px-4 py-3 border border-gray-200 rounded-xl text-gray-500 font-bold text-sm uppercase">Batal</button>
                    <button onclick="generatePdf()" class="flex-1 px-4 py-3 bg-purple-600 text-white rounded-xl font-bold text-sm shadow-lg shadow-purple-100 uppercase">Cetak PDF</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-12 text-center text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em] pt-8 border-t border-gray-50">
        © {{ date('Y') }} • Pakuan Food Court Admin Panel
    </footer>
</div>

<script>
    function toggleModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.toggle('hidden');
            el.classList.toggle('flex');
        }
    }

    let waQueue = [];
    let waCurrentIndex = 0;

    async function previewWaData() {
        const bulan = document.getElementById('wa_bulan').value;
        const tahun = document.getElementById('wa_tahun').value;
        const listDiv = document.getElementById('wa_preview_list');
        const countSpan = document.getElementById('wa_count');
        const btnStart = document.getElementById('btnStartBlast');

        listDiv.innerHTML = '<span class="animate-pulse">Loading data...</span>';
        btnStart.classList.add('hidden');

        try {
            const response = await fetch(`{{ route('admin.invoice.wa_data') }}?bulan=${bulan}&tahun=${tahun}`);
            const data = await response.json();

            waQueue = data;
            countSpan.innerText = data.length;
            
            if (data.length === 0) {
                listDiv.innerHTML = 'Tidak ada tenant dengan invoice unpaid di periode ini.';
                return;
            }

            btnStart.classList.remove('hidden');
            listDiv.innerHTML = '';
            data.forEach(item => {
                const div = document.createElement('div');
                div.className = 'flex justify-between items-center bg-white p-2 rounded border border-gray-100';
                div.innerHTML = `
                    <span class="font-bold">${item.nama_tenant}</span>
                    <span class="text-gray-400">${item.no_whatsapp}</span>
                `;
                listDiv.appendChild(div);
            });
        } catch (error) {
            listDiv.innerHTML = 'Gagal memuat data.';
        }
    }

    function startWizard() {
        document.getElementById('setupState').classList.add('hidden');
        document.getElementById('wizardState').classList.remove('hidden');
        waCurrentIndex = 0;
        loadWaTenant(0);
    }

    function loadWaTenant(index) {
        if (index >= waQueue.length) {
            document.getElementById('waActiveCard').classList.add('hidden');
            document.getElementById('waDoneState').classList.remove('hidden');
            document.getElementById('waProgressBar').style.width = '100%';
            document.getElementById('currentProcess').innerText = 'Selesai!';
            return;
        }

        const data = waQueue[index];
        const bulanText = document.getElementById('wa_bulan').options[document.getElementById('wa_bulan').selectedIndex].text;
        const tahun = document.getElementById('wa_tahun').value;
        
        // Ambil nilai pembagi
        const hVal = parseFloat(document.getElementById('wa_jml_hari').value) || 1;
        const mVal = parseFloat(document.getElementById('wa_jml_minggu').value) || 1;
        const bVal = parseFloat(document.getElementById('wa_jml_bulan').value) || 1;

        // Ambil data nominal dari backend (pastikan fallback 0 jika data corrupt)
        const sisaBulanIni = parseFloat(data.sisa_tagihan_bulan_ini) || 0;
        const tunggakanLain = parseFloat(data.total_tunggakan_lain) || 0;
        const total = parseFloat(data.total_keseluruhan) || (sisaBulanIni + tunggakanLain);

        // Hitung Opsi
        const perHari = Math.round(total / hVal);
        const perMinggu = Math.round(total / mVal);
        const perBulan = Math.round(total / bVal);

        // Formatting Rupiah Sederhana
        const formatRp = (val) => 'Rp ' + Math.round(val).toLocaleString('id-ID');

        const periodeStr = `${bulanText} ${tahun}`;
        
        // Template Pesan - Sangat Akurat
        const message = `Halo Bapak/Ibu *${data.nama_tenant}*,\n\n` +
                        `Saya mau mengirim invoice periode *${periodeStr}* untuk tanggal jatuh tempo adalah *${data.tanggal_jatuh_tempo}*.\n\n` +
                        `*Opsi Pembayaran:* \n` +
                        `- Per Hari: *${formatRp(perHari)}*\n` +
                        `- Per Minggu: *${formatRp(perMinggu)}*\n` +
                        `- Per Bulan: *${formatRp(perBulan)}*\n\n` +
                        `*Informasi Tunggakan (Outstanding):* \n` +
                        `- Tagihan periode ini: *${formatRp(sisaBulanIni)}*\n` +
                        `- Tunggakan periode lainnya: *${formatRp(tunggakanLain)}*\n` +
                        `- *Total Keseluruhan: ${formatRp(total)}*\n\n` +
                        `Terima kasih.`;

        // Update UI Card
        document.getElementById('waActiveName').innerText = data.nama_tenant;
        document.getElementById('waActiveTotal').innerText = formatRp(sisaBulanIni);
        document.getElementById('waActiveTunggakanLain').innerText = formatRp(tunggakanLain);
        document.getElementById('waPreviewText').innerText = message;
        
        // Link Lihat Invoice - Sertakan parameter simulasi agar PDF cocok dengan pesan WA
        document.getElementById('waViewLink').href = `{{ url('admin/invoice') }}/${data.id}/print?jml_hari=${hVal}&jml_minggu=${mVal}&jml_bulan=${bVal}`;
        
        // Link WhatsApp
        let noHp = data.no_whatsapp.replace(/[^0-9]/g, '');
        if (noHp.startsWith('0')) noHp = '62' + noHp.substr(1);
        
        const linkWa = `https://wa.me/${noHp}?text=${encodeURIComponent(message)}`;
        const waLinkEl = document.getElementById('waActiveLink');
        waLinkEl.href = linkWa;
        waLinkEl.setAttribute('onclick', `markInvoiceAsSent(${data.tenant_id || 0})`);
        waLinkEl.classList.remove('opacity-50', 'pointer-events-none');
        waLinkEl.innerHTML = `
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.414 0 .004 5.411.001 12.045a11.811 11.811 0 001.592 5.911L0 24l6.147-1.613a11.771 11.771 0 005.907 1.577h.005c6.632 0 12.042-5.411 12.045-12.046a11.811 11.811 0 00-3.535-8.523" /></svg>
            Buka WhatsApp
        `;

        document.getElementById('waBtnNext').classList.add('hidden');
        
        const perc = ((index + 1) / waQueue.length) * 100;
        document.getElementById('waProgressBar').style.width = perc + '%';
        document.getElementById('currentProcess').innerText = `Memproses ${index + 1} dari ${waQueue.length}`;
    }

    function markInvoiceAsSent(tenantId) {
        if (tenantId) {
            fetch("{{ route('monitoring.reminder.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ tenant_id: tenantId })
            }).catch(err => console.error(err));
        }

        const waLinkEl = document.getElementById('waActiveLink');
        if (waLinkEl) {
            waLinkEl.classList.add('opacity-50', 'pointer-events-none');
            waLinkEl.innerHTML = "DIKIRIM ✓";
        }
        document.getElementById('waBtnNext').classList.remove('hidden');
    }

    function nextWaTenant() {
        waCurrentIndex++;
        loadWaTenant(waCurrentIndex);
    }

    let currentPdfUrl = '';
    function openPdfModal(id, url) {
        currentPdfUrl = url;
        document.getElementById('pdfModal').classList.remove('hidden');
    }
    function closePdfModal() {
        document.getElementById('pdfModal').classList.add('hidden');
    }
    function generatePdf() {
        const h = document.getElementById('input_hari').value;
        const m = document.getElementById('input_minggu').value;
        const b = document.getElementById('input_bulan').value;
        window.open(`${currentPdfUrl}?jml_hari=${h}&jml_minggu=${m}&jml_bulan=${b}`, '_blank');
        closePdfModal();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const selAllDesk = document.getElementById('select_all_ids_desktop');
        const selAllMob = document.getElementById('select_all_ids_mobile');
        const checkboxes = document.querySelectorAll('.checkbox_ids');
        const btnDel = document.getElementById('btn-bulk-delete');
        const countSpan = document.getElementById('count-selected');

        function updateUI() {
            const count = document.querySelectorAll('.checkbox_ids:checked').length;
            if (countSpan) countSpan.innerText = count;
            if (btnDel) {
                count > 0 ? btnDel.classList.remove('hidden') : btnDel.classList.add('hidden');
            }
        }

        if (selAllDesk) selAllDesk.addEventListener('click', function() {
            checkboxes.forEach(c => c.checked = this.checked);
            updateUI();
        });
        if (selAllMob) selAllMob.addEventListener('click', function() {
            checkboxes.forEach(c => c.checked = this.checked);
            updateUI();
        });

        checkboxes.forEach(c => {
            c.addEventListener('change', updateUI);
        });
    });

    function submitBulkDelete() {
        const checked = document.querySelectorAll('.checkbox_ids:checked');
        if (checked.length > 0 && confirm('Hapus ' + checked.length + ' invoice terpilih?')) {
            const form = document.getElementById('bulk-delete-form');
            checked.forEach(c => {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = 'ids[]'; input.value = c.value;
                form.appendChild(input);
            });
            form.submit();
        }
    }
</script>
@endsection
