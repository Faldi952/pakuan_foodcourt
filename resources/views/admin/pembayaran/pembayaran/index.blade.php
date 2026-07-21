@extends('layouts.admin')

@section('title', 'Daftar Pembayaran')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <h1 class="text-xl font-bold text-gray-800 tracking-tight">Daftar Pembayaran</h1>

        <div class="flex items-center space-x-3 bg-gray-50 p-1.5 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name ?? 'Admin' }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role ?? '' }}</span>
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

    <!-- INFO CARDS (Grid 1 di HP, 2 di Laptop) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div class="bg-blue-600 rounded-2xl p-5 text-white shadow-lg shadow-blue-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest opacity-80 italic">Pemasukan Bulan Ini</p>
                <p class="text-2xl font-black mt-1">Rp {{ number_format($totalBulan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white/20 p-2 rounded-lg">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border-l-4 border-green-500 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic">Pemasukan Tahun Ini</p>
                <p class="text-2xl font-black text-gray-800 mt-1">Rp {{ number_format($totalTahun, 0, ',', '.') }}</p>
            </div>
            <div class="bg-green-50 p-2 rounded-lg text-green-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
            </div>
        </div>
    </div>

    <!-- TOOLBAR (Add & Filter) -->
    <div class="flex flex-col space-y-4 mb-6">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.pembayaran.create') }}" class="flex-1 sm:flex-none bg-blue-600 text-white px-4 py-2.5 rounded-xl font-bold text-sm shadow-md flex justify-center items-center gap-2">
                <span class="text-lg">+</span> Tambah
            </a>
            <button onclick="toggleModal('importModal')" class="flex-1 sm:flex-none bg-green-600 text-white px-4 py-2.5 rounded-xl font-bold text-sm shadow-md flex justify-center items-center gap-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                Import
            </button>
            <button type="button" id="btn-bulk-delete" onclick="submitBulkDelete()" class="hidden flex-1 sm:flex-none bg-red-600 text-white px-4 py-2.5 rounded-xl font-bold text-sm shadow-md justify-center items-center gap-2 animate-pulse">
                Hapus (<span id="count-selected">0</span>)
            </button>
        </div>

        <form action="{{ route('admin.pembayaran.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
            <select name="bulan" class="rounded-xl border-gray-200 text-sm focus:ring-blue-500">
                <option value="">Semua Bulan</option>
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                @endforeach
            </select>
            <select name="tahun" class="rounded-xl border-gray-200 text-sm focus:ring-blue-500">
                <option value="">Semua Tahun</option>
                @foreach($availableYears as $year)
                    <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>{{ $year }}</option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Tenant..." class="rounded-xl border-gray-200 text-sm focus:ring-blue-500">
            <div class="flex gap-1">
                <button type="submit" class="flex-1 bg-gray-800 text-white py-2 rounded-xl font-bold text-sm">Filter</button>
                @if(request('search') || request('bulan'))
                <a href="{{ route('admin.pembayaran.index') }}" class="bg-gray-100 text-gray-500 px-3 py-2 rounded-xl flex items-center"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></a>
                @endif
            </div>
        </form>
    </div>

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        <div class="flex items-center space-x-2 px-2"><input type="checkbox" id="select_all_ids_mobile" class="rounded border-gray-300 w-4 h-4"><label for="select_all_ids_mobile" class="text-[10px] font-black text-gray-400 uppercase">Pilih Semua</label></div>
        @forelse ($pembayarans as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative">
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-start space-x-3">
                    <input type="checkbox" name="ids" class="checkbox_ids rounded border-gray-300 w-5 h-5 mt-1" value="{{ $item->id }}">
                    <div>
                        <span class="text-[9px] font-black text-indigo-500 bg-indigo-50 px-2 py-0.5 rounded tracking-widest uppercase">{{ $item->kode_pembayaran }}</span>
                        <h3 class="text-base font-bold text-gray-800 uppercase leading-tight mt-1">{{ $item->nama_tenant }}</h3>
                        @if($item->invoice)
                        <span class="text-[10px] text-blue-600 font-bold italic">{{ \Carbon\Carbon::createFromFormat('m', $item->invoice->bulan)->translatedFormat('F') }} {{ $item->invoice->tahun }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-3 flex justify-between items-center mb-4">
                <div>
                    <p class="text-[9px] text-gray-400 uppercase font-black">Jumlah Bayar</p>
                    <p class="text-sm font-black text-gray-900">Rp {{ number_format($item->jumlah_dibayar, 0, ',', '.') }}</p>
                </div>
                <div class="text-right text-[10px] font-bold text-gray-500 uppercase">
                    {{ str_replace('_', ' ', $item->metode_pembayaran) }}
                </div>
            </div>

            <div class="flex justify-between items-center border-t pt-4">
                <span class="text-[10px] font-bold text-gray-400 italic">{{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->translatedFormat('d M Y') }}</span>
                <div class="flex gap-2">
                    <a href="{{ route('admin.pembayaran.print', $item->id) }}" target="_blank" class="px-3 py-1.5 bg-purple-50 text-purple-600 rounded-lg font-black text-[10px] uppercase">PDF</a>
                    <a href="{{ route('admin.pembayaran.edit', $item->id) }}" class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg font-black text-[10px] uppercase">Edit</a>
                    <form action="{{ route('admin.pembayaran.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg font-black text-[10px] uppercase">Del</button></form>
                </div>
            </div>
        </div>
        @empty
        <div class="p-10 text-center text-gray-400 bg-white rounded-2xl border-2 border-dashed">Data tidak ditemukan.</div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50 text-[10px] font-black text-gray-400 uppercase tracking-widest">
                <tr>
                    <th class="px-6 py-4"><input type="checkbox" id="select_all_ids_desktop" class="rounded border-gray-300 w-4 h-4"></th>
                    <th class="px-6 py-4 text-left">Kode</th>
                    <th class="px-6 py-4 text-left">Tenant</th>
                    <th class="px-6 py-4 text-left">Periode</th>
                    <th class="px-6 py-4 text-left">Jumlah</th>
                    <th class="px-6 py-4 text-left">Tgl Bayar</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @foreach ($pembayarans as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-center"><input type="checkbox" name="ids" class="checkbox_ids rounded border-gray-300 w-4 h-4" value="{{ $item->id }}"></td>
                    <td class="px-6 py-4 font-mono font-bold text-indigo-600 tracking-tighter">{{ $item->kode_pembayaran }}</td>
                    <td class="px-6 py-4 font-bold text-gray-800 uppercase">{{ $item->nama_tenant }}</td>
                    <td class="px-6 py-4">
                        @if($item->invoice)
                        <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[10px] font-black uppercase rounded">{{ \Carbon\Carbon::createFromFormat('m', $item->invoice->bulan)->translatedFormat('F') }} {{ $item->invoice->tahun }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-black text-gray-900 whitespace-nowrap">Rp {{ number_format($item->jumlah_dibayar, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-gray-500 font-medium">{{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->translatedFormat('d M Y') }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.pembayaran.print', $item->id) }}" target="_blank" class="text-purple-600 hover:scale-110 transition p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg></a>
                            <a href="{{ route('admin.pembayaran.edit', $item->id) }}" class="text-blue-600 hover:scale-110 transition p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></a>
                            <form action="{{ route('admin.pembayaran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-red-500 hover:scale-110 transition p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button></form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Footer -->
<footer class="mt-12 text-center text-gray-400 text-[10px] font-bold uppercase tracking-widest pt-8 border-t border-gray-50">
    © {{ date('Y') }} • Pakuan Food Court Admin Panel
</footer>

<!-- MODAL IMPORT (Optimized Mobile) -->
<div id="importModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-60 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all overflow-hidden animate-bounce-short">
        <div class="bg-green-600 p-4 flex justify-between items-center text-white">
            <h3 class="font-bold uppercase tracking-widest text-sm">Import Pembayaran</h3>
            <button onclick="toggleModal('importModal')" class="text-2xl leading-none">&times;</button>
        </div>
        <div class="p-6">
            <p class="text-xs text-gray-500 mb-6 italic leading-relaxed">Sistem akan otomatis menggunakan metode <b>Rollover</b> (membayar invoice terlama).</p>
            <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 mb-6">
                <a href="{{ route('admin.pembayaran.template') }}" class="flex items-center text-blue-700 font-bold text-xs uppercase tracking-tight gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                    Download Template Excel
                </a>
            </div>
            <form action="{{ route('admin.pembayaran.import_process') }}" method="POST" enctype="multipart/form-data" id="importForm" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Pilih File</label>
                    <input type="file" name="file" required accept=".xlsx, .xls" class="w-full border-gray-200 rounded-xl p-2 text-xs file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-black file:bg-green-50 file:text-green-700">
                </div>
                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-black text-sm uppercase tracking-widest shadow-lg shadow-green-100">Proses Sekarang</button>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleModal(modalID){
        const modal = document.getElementById(modalID);
        modal.classList.toggle("hidden");
        modal.classList.toggle("flex");
    }

    document.addEventListener('DOMContentLoaded', function() {
        const selDesk = document.getElementById('select_all_ids_desktop');
        const selMob = document.getElementById('select_all_ids_mobile');
        const checkboxes = document.querySelectorAll('.checkbox_ids');
        const btnDel = document.getElementById('btn-bulk-delete');
        const countSpan = document.getElementById('count-selected');

        function updateUI() {
            const count = document.querySelectorAll('.checkbox_ids:checked').length;
            countSpan.innerText = count;
            count > 0 ? btnDel.classList.remove('hidden') : btnDel.classList.add('hidden');
        }

        [selDesk, selMob].forEach(el => {
            if(el) el.addEventListener('click', function() {
                checkboxes.forEach(c => c.checked = this.checked);
                updateUI();
            });
        });

        checkboxes.forEach(c => c.addEventListener('change', updateUI));
    });

    function submitBulkDelete() {
        const checked = document.querySelectorAll('.checkbox_ids:checked');
        if (confirm('Hapus ' + checked.length + ' pembayaran? Status invoice akan kembali "Unpaid".')) {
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
