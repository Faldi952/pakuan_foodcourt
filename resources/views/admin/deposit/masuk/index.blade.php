@extends('layouts.admin')

@section('title', 'Deposit Masuk')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <div class="text-center sm:text-left">
            <h1 class="text-xl font-bold text-gray-800 tracking-tight">Deposit Masuk</h1>
            <p class="text-xs text-gray-400">Pencatatan uang jaminan tenant</p>
        </div>

        <div class="flex items-center space-x-3 bg-gray-50 p-1.5 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"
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

    <!-- Breadcrumb & Action Button -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <nav class="text-xs sm:text-sm text-gray-500 self-start px-1">
            <span class="text-gray-400">Dashboards /</span> <span class="font-semibold text-blue-600">Deposit Masuk</span>
        </nav>

        <a href="{{ route('admin.deposit-masuk.create') }}" class="w-full sm:w-auto bg-blue-600 text-white text-center px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 transition flex justify-center items-center gap-2 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Tambah Deposit
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r-lg shadow-sm text-sm">
        {{ session('success') }}
    </div>
    @endif

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($deposits as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <span class="font-mono text-[10px] font-black text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-100 uppercase">
                        {{ $item->kode_deposit }}
                    </span>
                    <h3 class="text-lg font-bold text-gray-800 leading-tight mt-2 uppercase tracking-tight">{{ $item->nama_tenant }}</h3>
                    <p class="text-xs text-gray-400 font-mono">{{ $item->kode_tenant }}</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 mb-4 flex justify-between items-center">
                <div>
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Jumlah Deposit</p>
                    <p class="text-base font-black text-gray-900">Rp {{ number_format($item->jumlah_deposit, 0, ',', '.') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest mb-1">Tanggal</p>
                    <p class="text-xs font-bold text-gray-600 italic">{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d M Y') }}</p>
                </div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.deposit-masuk.edit', $item) }}" class="flex-1 bg-blue-50 text-blue-600 text-center py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest">Edit</a>
                <form action="{{ route('admin.deposit-masuk.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus data deposit ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-600 py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white p-12 rounded-2xl text-center text-gray-400 border-2 border-dashed border-gray-100 font-medium">
            Belum ada data deposit masuk.
        </div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest w-32">Kode</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Tenant</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Kode Tenant</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Jumlah Deposit</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal</th>
                    <th class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach ($deposits as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm font-mono font-bold text-indigo-600 uppercase">{{ $item->kode_deposit }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-800 uppercase tracking-tight">{{ $item->nama_tenant }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $item->kode_tenant }}</td>
                    <td class="px-6 py-4 text-sm font-black text-gray-900">Rp {{ number_format($item->jumlah_deposit, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 italic">{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-center text-sm font-medium">
                        <div class="flex justify-center items-center gap-3">
                            <a href="{{ route('admin.deposit-masuk.edit', $item) }}" class="text-blue-600 hover:text-blue-900 font-bold text-[10px] uppercase">Edit</a>
                            <span class="text-gray-200">|</span>
                            <form action="{{ route('admin.deposit-masuk.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold text-[10px] uppercase">Hapus</button>
                            </form>
                        </div>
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
