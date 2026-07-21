@extends('layouts.admin')

@section('title', 'Monitoring Deposit')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <div class="text-center sm:text-left">
            <h1 class="text-xl font-bold text-gray-800 tracking-tight italic uppercase">Monitoring Deposit</h1>
            <p class="text-xs text-gray-400 font-medium">Rekapitulasi saldo jaminan seluruh tenant</p>
        </div>

        <div class="flex items-center space-x-3 bg-gray-50 p-1.5 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff&bold=true"
                 alt="Avatar" class="h-8 w-8 rounded-full border border-white shadow-sm">
            <form method="POST" action="{{ route('admin.logout') }}" class="border-l border-gray-300 pl-2">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- Breadcrumb -->
    <nav class="text-xs sm:text-sm text-gray-500 mb-6 px-1 font-medium italic">
        <span class="text-gray-400">Dashboards /</span> <span class="text-blue-600">Monitoring Deposit</span>
    </nav>

    <!-- KPI Summary Cards (Grid 1 di HP, 3 di Desktop) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-blue-600 rounded-2xl p-5 text-white shadow-lg shadow-blue-100">
            <p class="text-[10px] font-black uppercase tracking-widest opacity-80 italic leading-none">Total Deposit Masuk</p>
            <p class="text-xl font-black mt-2">Rp {{ number_format(collect($monitorings)->sum('total_deposit_masuk'), 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border-l-4 border-rose-500 shadow-sm">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic leading-none">Total Deposit Keluar</p>
            @php
                $totalKeluar = collect($monitorings)->sum('total_dikembalikan') + collect($monitorings)->sum('total_pembayaran_sewa');
            @endphp
            <p class="text-xl font-black text-rose-500 mt-2">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border-l-4 border-emerald-500 shadow-sm">
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic leading-none">Total Saldo Tersisa</p>
            <p class="text-xl font-black text-emerald-600 mt-2">Rp {{ number_format(collect($monitorings)->sum('saldo_akhir'), 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($monitorings as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <span class="font-mono text-[10px] font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100 uppercase">
                        {{ $item['kode_tenant'] }}
                    </span>
                    <h3 class="text-lg font-bold text-gray-800 leading-tight mt-1 uppercase tracking-tight">{{ $item['nama_tenant'] }}</h3>
                </div>
                <div class="text-right">
                    <p class="text-[9px] text-gray-400 uppercase font-black">Saldo Akhir</p>
                    <p class="text-base font-black {{ $item['saldo_akhir'] >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                        Rp {{ number_format($item['saldo_akhir'], 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <!-- Detail Grid di HP -->
            <div class="grid grid-cols-3 gap-2 border-t pt-4">
                <div class="text-center border-r border-gray-100">
                    <p class="text-[8px] text-gray-400 uppercase font-black mb-1">Masuk</p>
                    <p class="text-[10px] font-bold text-gray-700 leading-none">{{ number_format($item['total_deposit_masuk']/1000, 0) }}k</p>
                </div>
                <div class="text-center border-r border-gray-100">
                    <p class="text-[8px] text-gray-400 uppercase font-black mb-1">Kembali</p>
                    <p class="text-[10px] font-bold text-rose-400 leading-none">{{ number_format($item['total_dikembalikan']/1000, 0) }}k</p>
                </div>
                <div class="text-center">
                    <p class="text-[8px] text-gray-400 uppercase font-black mb-1">Potong Sewa</p>
                    <p class="text-[10px] font-bold text-blue-400 leading-none">{{ number_format($item['total_pembayaran_sewa']/1000, 0) }}k</p>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white p-12 rounded-2xl text-center text-gray-400 border-2 border-dashed">
            Data monitoring tidak tersedia.
        </div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest w-10">No.</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest w-24">Kode</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Tenant</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Masuk</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Dikembalikan</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Potong Sewa</th>
                    <th class="px-6 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Saldo Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach ($monitorings as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-400">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-sm font-mono font-bold text-blue-600 uppercase">{{ $item['kode_tenant'] }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-800 uppercase tracking-tight">{{ $item['nama_tenant'] }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-700 text-right">Rp {{ number_format($item['total_deposit_masuk'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-rose-400 text-right">Rp {{ number_format($item['total_dikembalikan'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-blue-400 text-right">Rp {{ number_format($item['total_pembayaran_sewa'], 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm font-black text-right {{ $item['saldo_akhir'] >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                        Rp {{ number_format($item['saldo_akhir'], 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer class="mt-12 text-center text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em] pt-8 border-t border-gray-50">
        © {{ date('Y') }} • Pakuan Food Court Admin Panel
    </footer>
</div>
@endsection
