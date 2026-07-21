@extends('layouts.admin')

@section('title', 'Manajemen Mitra Brand')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- HEADER SECTION -->
    <header class="bg-white shadow-sm p-4 rounded-lg mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="text-center sm:text-left">
            <h1 class="text-xl font-bold text-gray-800 tracking-tight">Mitra Brand</h1>
            <p class="text-xs text-gray-500">Manajemen logo partner yang tampil di landing page</p>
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

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-r-lg shadow-sm flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        <span class="text-sm font-bold">{{ session('success') }}</span>
    </div>
    @endif

    <!-- ACTION SECTION -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div class="text-sm text-gray-500 self-start">
            <span class="text-blue-600 font-semibold">Dashboard</span> / Mitra Brand
        </div>
        <a href="{{ route('admin.mitra.create') }}" class="w-full sm:w-auto bg-blue-600 text-white text-center px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 flex justify-center items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Tambah Mitra Brand
        </a>
    </div>

    <!-- TABLE LIST -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Logo</th>
                    <th class="px-6 py-4 text-left text-xs font-black text-gray-400 uppercase tracking-widest">Nama Brand</th>
                    <th class="px-6 py-4 text-center text-xs font-black text-gray-400 uppercase tracking-widest">Urutan</th>
                    <th class="px-6 py-4 text-center text-xs font-black text-gray-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-center text-xs font-black text-gray-400 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($mitras as $item)
                <tr class="hover:bg-blue-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="h-12 w-24 bg-gray-100 rounded flex items-center justify-center overflow-hidden border">
                            <img src="{{ asset('storage/' . $item->logo_path) }}" alt="{{ $item->nama_brand }}" class="max-h-full max-w-full object-contain p-1">
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-800">{{ $item->nama_brand }}</td>
                    <td class="px-6 py-4 text-sm text-center font-medium">{{ $item->urutan }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($item->status_aktif)
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-[10px] font-black uppercase rounded-full">Aktif</span>
                        @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-500 text-[10px] font-black uppercase rounded-full">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center items-center gap-3">
                            <a href="{{ route('admin.mitra.edit', $item->id) }}" class="text-blue-500 hover:underline font-bold text-xs uppercase">Edit</a>
                            <span class="text-gray-200">|</span>
                            <form action="{{ route('admin.mitra.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus partner ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline font-bold text-xs uppercase">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400 italic">Belum ada data mitra brand.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- FOOTER -->
    <footer class="mt-12 text-center">
        <p class="text-xs text-gray-400 font-medium">© {{ date('Y') }} • Pakuan Food Court Admin Panel</p>
    </footer>

</div>
@endsection
