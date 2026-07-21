@extends('layouts.admin')

@section('title', 'Jenis Tenant')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- HEADER SECTION -->
    <header class="bg-white shadow-sm p-4 rounded-lg mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="text-center sm:text-left">
            <h1 class="text-xl font-bold text-gray-800 tracking-tight">Jenis Tenant</h1>
            <p class="text-xs text-gray-500 md:hidden">Manajemen data penyewaan tenant</p>
        </div>

        <div class="flex items-center space-x-3 bg-gray-50 p-2 rounded-full px-4 border">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}" class="border-l pl-3">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- KPI SECTION (Stacked on Mobile) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
        <div class="bg-blue-600 rounded-xl p-4 text-white shadow-md transition-transform active:scale-95">
            <p class="text-xs opacity-80 uppercase font-bold italic text-blue-100">Total Jenis</p>
            <p class="text-2xl font-black mt-1">{{ $totalJenisTenant ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border-l-4 border-green-500 shadow-sm transition-transform active:scale-95">
            <p class="text-xs text-gray-500 uppercase font-bold">Tenant Aktif</p>
            <p class="text-2xl font-black text-gray-800 mt-1">{{ $totalTenantAktif ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 border-l-4 border-purple-500 shadow-sm transition-transform active:scale-95">
            <p class="text-xs text-gray-500 uppercase font-bold">Potensi Sewa/Bulan</p>
            <p class="text-lg font-black text-gray-800 mt-1 truncate">Rp {{ number_format($totalPotensiPendapatan ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- ACTION SECTION -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div class="text-sm text-gray-500 self-start">
            <span class="text-blue-600 font-semibold">Dashboard</span> / Jenis Tenant
        </div>
        <a href="{{ route('admin.jenis-tenant.create') }}" class="w-full sm:w-auto bg-blue-600 text-white text-center px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 flex justify-center items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Jenis Tenant
        </a>
    </div>

    <!-- TAMPILAN KHUSUS HP (CARD LIST) - Muncul hanya di layar kecil (max-width: 768px) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($jenisTenants as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 bg-blue-500 text-white px-3 py-1 rounded-bl-xl text-[10px] font-bold uppercase tracking-widest">
                {{ $item->kode_tenant }}
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-bold text-gray-800">{{ $item->jenis_tenant }}</h3>
                <p class="text-sm text-gray-500 italic">Jumlah: <span class="text-blue-600 font-bold">{{ $item->jumlah_tenant }} Tenant</span></p>
            </div>

            <div class="grid grid-cols-2 gap-2 border-t pt-3 mb-4">
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-bold">Harga Sewa</p>
                    <p class="text-sm font-semibold text-gray-700">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-bold text-right">Total Harga</p>
                    <p class="text-sm font-bold text-blue-600 text-right font-mono">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.jenis-tenant.edit', $item) }}" class="flex-1 bg-blue-50 text-blue-600 text-center py-2 rounded-lg font-bold text-sm">Edit</a>
                <form action="{{ route('admin.jenis-tenant.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-600 py-2 rounded-lg font-bold text-sm">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white p-10 rounded-2xl text-center text-gray-400">Belum ada data tenant.</div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) - Tersembunyi di layar kecil (md:block) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">No.</th>
                    <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Kode</th>
                    <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Jenis Tenant</th>
                    <th class="px-6 py-4 text-center text-xs font-black text-gray-400 uppercase tracking-widest">Jumlah</th>
                    <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Harga Sewa</th>
                    <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Total</th>
                    <th class="px-6 py-4 text-center text-xs font-black text-gray-400 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($jenisTenants as $item)
                <tr class="hover:bg-blue-50/50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-blue-600 tracking-tighter uppercase">{{ $item->kode_tenant }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-800">{{ $item->jenis_tenant }}</td>
                    <td class="px-6 py-4 text-sm text-center font-medium">{{ $item->jumlah_tenant }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm font-black text-gray-900">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center items-center gap-3">
                            <a href="{{ route('admin.jenis-tenant.edit', $item) }}" class="text-blue-500 hover:underline font-bold text-xs uppercase">Edit</a>
                            <span class="text-gray-200">|</span>
                            <form action="{{ route('admin.jenis-tenant.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline font-bold text-xs uppercase">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- FOOTER -->
    <footer class="mt-12 text-center">
        <p class="text-xs text-gray-400 font-medium">© {{ date('Y') }} • Pakuan Food Court Admin Panel</p>
    </footer>

</div>
@endsection
