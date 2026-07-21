@extends('layouts.admin')

@section('title', 'Tenant Keluar')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- HEADER SECTION -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <div class="flex items-center gap-3">
            <div class="bg-red-50 p-2 rounded-lg">
                <span class="text-2xl">🚪</span>
            </div>
            <div class="text-center sm:text-left">
                <h1 class="text-xl font-bold text-gray-800 tracking-tight">Tenant Keluar</h1>
                <p class="text-xs text-gray-400">Riwayat tenant yang berhenti sewa</p>
            </div>
        </div>

        <div class="flex items-center space-x-3 bg-gray-50 p-1.5 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</span>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
                 alt="Avatar" class="h-8 w-8 rounded-full border-2 border-white shadow-sm">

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

    <!-- ACTION SECTION (Breadcrumb & Add Button) -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <nav class="text-xs sm:text-sm text-gray-500 self-start px-1">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600 transition">Dashboard</a>
            <span class="mx-1">/</span>
            <span class="font-semibold text-gray-800">Tenant Keluar</span>
        </nav>

        <a href="{{ route('admin.tenant-keluar.create') }}" class="w-full sm:w-auto bg-gray-800 text-white text-center px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-black transition flex justify-center items-center gap-2 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Tambah Tenant Keluar
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
    <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 text-blue-800 p-4 rounded-r-lg shadow-sm text-sm flex items-center">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
        {{ session('success') }}
    </div>
    @endif

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($tenants as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative">
            <div class="flex justify-between items-start mb-3">
                <span class="font-mono text-[10px] font-black text-red-600 bg-red-50 px-2 py-1 rounded border border-red-100 uppercase tracking-tighter">
                    {{ $item->kode_tenant }}
                </span>
                <span class="text-[10px] font-bold text-gray-400 flex items-center gap-1 uppercase">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ \Carbon\Carbon::parse($item->tanggal_keluar)->translatedFormat('d M Y') }}
                </span>
            </div>

            <h3 class="text-lg font-bold text-gray-800 leading-tight mb-1 uppercase tracking-tight">{{ $item->nama_tenant }}</h3>
            <div class="bg-gray-50 rounded-lg p-3 mt-3">
                <p class="text-[10px] text-gray-400 uppercase font-black mb-1">Keterangan / Alasan</p>
                <p class="text-xs text-gray-600 italic leading-relaxed">"{{ $item->keterangan ?? 'Tidak ada keterangan' }}"</p>
            </div>

            <!-- Action Buttons Mobile -->
            <div class="flex gap-2 border-t pt-4 mt-4">
                <a href="{{ route('admin.tenant-keluar.print', $item) }}" target="_blank" class="flex-1 bg-green-50 text-green-600 text-center py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest">
                    Cetak
                </a>
                <a href="{{ route('admin.tenant-keluar.edit', $item) }}" class="flex-1 bg-blue-50 text-blue-600 text-center py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest">
                    Edit
                </a>
                <form action="{{ route('admin.tenant-keluar.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus riwayat keluar tenant ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-600 py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white p-12 rounded-2xl text-center text-gray-400 border-2 border-dashed border-gray-100 font-medium">
            <span class="text-4xl block mb-2">🏜️</span>
            Belum ada data tenant keluar.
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
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Tgl Keluar</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Keterangan</th>
                    <th class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($tenants as $item)
                <tr class="hover:bg-red-50/30 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-400">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-800 uppercase tracking-tight">{{ $item->nama_tenant }}</td>
                    <td class="px-6 py-4">
                        <span class="font-mono text-xs font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded border border-red-100 uppercase tracking-widest">{{ $item->kode_tenant }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 font-medium">
                        {{ \Carbon\Carbon::parse($item->tanggal_keluar)->translatedFormat('d M Y') }}
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-500 italic max-w-xs truncate" title="{{ $item->keterangan }}">
                        {{ $item->keterangan ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center items-center gap-4">
                            <a href="{{ route('admin.tenant-keluar.print', $item) }}" target="_blank" class="text-green-600 hover:text-green-800 font-bold text-[10px] uppercase tracking-widest">Cetak</a>
                            <span class="text-gray-200">|</span>
                            <a href="{{ route('admin.tenant-keluar.edit', $item) }}" class="text-blue-600 hover:text-blue-800 font-bold text-[10px] uppercase tracking-widest">Edit</a>
                            <span class="text-gray-200">|</span>
                            <form action="{{ route('admin.tenant-keluar.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 font-bold text-[10px] uppercase tracking-widest">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer class="mt-12 text-center text-gray-400 text-[10px] sm:text-xs font-medium border-t pt-6">
        © {{ date('Y') }} • <span class="text-gray-600 font-bold tracking-tight">PAKUAN FOOD COURT</span> Admin Panel
    </footer>
</div>
@endsection
