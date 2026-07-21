@extends('layouts.admin')

@section('title', 'History Tenant')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- HEADER SECTION -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <div class="text-center sm:text-left">
            <h1 class="text-xl font-bold text-gray-800 tracking-tight">History Tenant</h1>
            <p class="text-xs text-gray-400 font-medium italic">Rekapitulasi riwayat penyewaan</p>
        </div>

        <div class="flex items-center space-x-3 bg-gray-50 p-2 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}" class="border-l border-gray-300 pl-3">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- ACTION SECTION (Breadcrumb) -->
    <div class="flex justify-between items-center mb-6 px-1">
        <div class="text-sm text-gray-500">
            <span class="text-gray-400">Dashboards /</span> <span class="font-semibold text-indigo-600">History</span>
        </div>
        <div class="text-[10px] font-black uppercase text-gray-400 tracking-widest bg-white px-3 py-1 rounded-full shadow-sm border border-gray-100">
            Total: {{ count($histories) }} Data
        </div>
    </div>

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($histories as $index => $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div class="flex-1">
                    <span class="font-mono text-[10px] font-black text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-100 uppercase">
                        {{ $item['kode_tenant'] }}
                    </span>
                    <h3 class="text-lg font-bold text-gray-800 mt-1 uppercase tracking-tight leading-tight">
                        {{ $item['nama_tenant'] }}
                    </h3>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Lama Sewa</p>
                    <p class="text-sm font-bold text-green-600 leading-none">{{ $item['lama_sewa'] }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 border-t border-gray-50 pt-4">
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-0.5">Tgl Masuk</p>
                    <p class="text-xs font-semibold text-gray-700">{{ $item['tanggal_masuk'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-0.5 text-right">Tgl Keluar</p>
                    <p class="text-xs font-semibold text-gray-700 text-right">{{ $item['tanggal_keluar'] ?? 'Aktif' }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white p-10 rounded-2xl text-center text-gray-400 border-2 border-dashed">
            Belum ada data riwayat tenant.
        </div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest w-16">No.</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Tenant</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Kode</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Tgl Masuk</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Tgl Keluar</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Lama Sewa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($histories as $index => $item)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-800 uppercase">{{ $item['nama_tenant'] }}</td>
                    <td class="px-6 py-4 text-sm font-mono font-bold text-indigo-600 uppercase">{{ $item['kode_tenant'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ $item['tanggal_masuk'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ $item['tanggal_keluar'] ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-bold border border-green-100">
                            {{ $item['lama_sewa'] }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer class="mt-12 text-center text-gray-400 text-xs font-medium border-t pt-6">
        © {{ date('Y') }} • <span class="text-gray-600 font-bold">Pakuan Food Court</span> Admin Panel
    </footer>
</div>
@endsection
