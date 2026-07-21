@extends('layouts.admin')

@section('title', 'Jenis Menu')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- HEADER SECTION -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <div class="text-center sm:text-left">
            <h1 class="text-xl font-bold text-gray-800 tracking-tight">Jenis Menu</h1>
            <p class="text-xs text-gray-400">Kelola kategori menu makanan & minuman</p>
        </div>

        <div class="flex items-center space-x-3 bg-gray-50 p-2 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}" class="border-l border-gray-300 pl-3">
                @csrf
                <button type="submit" class="text-gray-500 hover:text-red-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </header>

    <!-- ACTION SECTION (Breadcrumb & Add Button) -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div class="text-sm text-gray-500 self-start">
            <span class="text-gray-400">Dashboards /</span> <span class="font-semibold text-blue-600">Jenis Menu</span>
        </div>

        <a href="{{ route('admin.jenis-menu.create') }}" class="w-full sm:w-auto bg-blue-600 text-white text-center px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 transition flex justify-center items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Jenis Menu
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-r-lg shadow-sm text-sm animate-pulse">
        {{ session('success') }}
    </div>
    @endif

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($jenisMenus as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Nama Kategori</p>
                    <h3 class="text-lg font-bold text-gray-800">{{ $item->jenis_menu }}</h3>
                </div>
                <div class="bg-blue-50 text-blue-600 text-xs font-bold px-2 py-1 rounded">
                    #{{ $loop->iteration }}
                </div>
            </div>

            <div class="flex gap-2 border-t pt-4">
                <a href="{{ route('admin.jenis-menu.edit', $item) }}" class="flex-1 bg-gray-50 text-blue-600 text-center py-2.5 rounded-lg font-bold text-sm border border-blue-100">
                    Edit
                </a>
                <form action="{{ route('admin.jenis-menu.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-600 py-2.5 rounded-lg font-bold text-sm border border-red-100">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white p-10 rounded-2xl text-center text-gray-400 border-2 border-dashed">
            Belum ada data jenis menu.
        </div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest w-20">No.</th>
                    <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Jenis Menu</th>
                    <th class="px-6 py-4 text-center text-xs font-black text-gray-400 uppercase tracking-widest w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($jenisMenus as $item)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-800">{{ $item->jenis_menu }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center items-center gap-4">
                            <a href="{{ route('admin.jenis-menu.edit', $item) }}" class="text-blue-600 hover:text-blue-800 font-bold text-xs uppercase tracking-tighter">Edit</a>
                            <span class="text-gray-200">|</span>
                            <form action="{{ route('admin.jenis-menu.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 font-bold text-xs uppercase tracking-tighter">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer class="mt-12 text-center text-gray-400 text-xs font-medium">
        © {{ date('Y') }} • Pakuan Food Court Admin Panel
    </footer>
</div>
@endsection
