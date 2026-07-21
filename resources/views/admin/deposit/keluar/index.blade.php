@extends('layouts.admin')

@section('title', 'Deposit Keluar')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <div class="text-center sm:text-left">
            <h1 class="text-xl font-bold text-gray-800 tracking-tight italic">Deposit Keluar</h1>
            <p class="text-xs text-gray-400">Riwayat pengembalian / penggunaan deposit</p>
        </div>

        <div class="flex items-center space-x-3 bg-gray-50 p-1.5 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=F87171&color=fff"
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
        <nav class="text-xs sm:text-sm text-gray-500 self-start px-1 font-medium">
            <span class="text-gray-400">Dashboards /</span> <span class="text-red-600">Deposit Keluar</span>
        </nav>

        <a href="{{ route('admin.deposit-keluar.create') }}" class="w-full sm:w-auto bg-gray-800 text-white text-center px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-black transition flex justify-center items-center gap-2 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Tambah Deposit Keluar
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
    <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 text-blue-800 p-4 rounded-r-lg shadow-sm text-sm">
        {{ session('success') }}
    </div>
    @endif

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($deposits as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative">
            <div class="flex justify-between items-start mb-3">
                <span class="font-mono text-[10px] font-black text-red-600 bg-red-50 px-2 py-0.5 rounded border border-red-100 uppercase tracking-tighter">
                    {{ $item->kode_deposit_keluar }}
                </span>
                <span class="text-[10px] font-bold text-gray-400 italic">
                    {{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d M Y') }}
                </span>
            </div>

            <h3 class="text-lg font-bold text-gray-800 leading-tight mb-1 uppercase tracking-tight">{{ $item->nama_tenant }}</h3>
            <p class="text-xs text-gray-400 font-mono mb-4">{{ $item->kode_tenant }}</p>

            <div class="bg-gray-50 rounded-xl p-4 mb-4 space-y-3">
                <div class="flex justify-between items-center">
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Jumlah Keluar</p>
                    <p class="text-base font-black text-red-600 tracking-tighter">Rp {{ number_format($item->jumlah_keluar, 0, ',', '.') }}</p>
                </div>
                <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Jenis</p>
                    <span class="px-2 py-0.5 text-[9px] font-black uppercase rounded {{ $item->jenis_keluar === 'dikembalikan' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ $item->jenis_keluar === 'dikembalikan' ? 'Dikembalikan' : 'Potong Sewa' }}
                    </span>
                </div>
                @if($item->jenis_keluar === 'pembayaran_sewa')
                <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Invoice</p>
                    <p class="text-[10px] font-bold text-blue-600 underline">Terkait Pembayaran</p>
                </div>
                @endif
            </div>

            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('admin.deposit-keluar.show', $item) }}" class="flex-1 bg-gray-50 text-emerald-600 text-center py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest border border-emerald-50">Lihat</a>
                <a href="{{ route('admin.deposit-keluar.print', $item) }}" target="_blank" class="flex-1 bg-gray-50 text-amber-600 text-center py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest border border-amber-50">Cetak</a>
                <a href="{{ route('admin.deposit-keluar.edit', $item) }}" class="flex-1 bg-gray-50 text-blue-600 text-center py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest border border-blue-50">Edit</a>
                <form action="{{ route('admin.deposit-keluar.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus riwayat keluar deposit ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-600 py-2.5 rounded-lg font-bold text-xs uppercase tracking-widest border border-red-50 text-center">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white p-12 rounded-2xl text-center text-gray-400 border-2 border-dashed border-gray-100 font-medium">
            Belum ada data deposit keluar.
        </div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest w-10">No.</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest w-32">Kode</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Nama Tenant</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Jumlah Keluar</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Jenis Keluar</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Invoice</th>
                    <th class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach ($deposits as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-400">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-sm font-mono font-bold text-red-600 uppercase">{{ $item->kode_deposit_keluar }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-gray-800 uppercase leading-none">{{ $item->nama_tenant }}</div>
                        <div class="text-[10px] text-gray-400 mt-1">{{ $item->kode_tenant }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm font-black text-gray-900 whitespace-nowrap">Rp {{ number_format($item->jumlah_keluar, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 italic">{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d M Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-[10px] font-black uppercase rounded {{ $item->jenis_keluar === 'dikembalikan' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $item->jenis_keluar === 'dikembalikan' ? 'Dikembalikan' : 'Potong Sewa' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs font-medium">
                        @if($item->jenis_keluar === 'pembayaran_sewa')
                            <span class="text-blue-600 hover:underline cursor-help" title="Cek di menu Pembayaran">Link Invoice</span>
                        @else
                            <span class="text-gray-300">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center items-center gap-3">
                            <a href="{{ route('admin.deposit-keluar.show', $item) }}" class="text-emerald-600 hover:text-emerald-900 font-bold text-[10px] uppercase">Lihat</a>
                            <span class="text-gray-200">|</span>
                            <a href="{{ route('admin.deposit-keluar.print', $item) }}" target="_blank" class="text-amber-600 hover:text-amber-900 font-bold text-[10px] uppercase">Cetak</a>
                            <span class="text-gray-200">|</span>
                            <a href="{{ route('admin.deposit-keluar.edit', $item) }}" class="text-blue-600 hover:text-blue-900 font-bold text-[10px] uppercase">Edit</a>
                            <span class="text-gray-200">|</span>
                            <form action="{{ route('admin.deposit-keluar.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus?')">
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
