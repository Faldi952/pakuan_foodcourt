@extends('layouts.admin')

@section('title', 'Monitoring Proposal')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <div class="text-center sm:text-left">
            <h1 class="text-xl font-bold text-gray-800 tracking-tight italic uppercase">Monitoring Proposal</h1>
            <p class="text-xs text-gray-400 font-medium">Rekapitulasi status persetujuan bertingkat</p>
        </div>

        <div class="flex items-center space-x-3 bg-gray-50 p-1.5 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366F1&color=fff&bold=true"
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
    <nav class="text-xs sm:text-sm text-gray-500 mb-6 px-1 font-medium italic leading-none">
        <span class="text-gray-400">Dashboards /</span> <span class="text-indigo-600 font-black tracking-tighter uppercase">Monitoring Proposal</span>
    </nav>

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @php
            $statusColors = [
                'diajukan' => 'bg-yellow-50 text-yellow-700 border-yellow-100',
                'diproses' => 'bg-blue-50 text-blue-700 border-blue-100',
                'approved' => 'bg-green-50 text-green-700 border-green-100',
                'disetujui' => 'bg-green-50 text-green-700 border-green-100',
                'rejected' => 'bg-red-50 text-red-700 border-red-100',
                'ditolak' => 'bg-red-50 text-red-700 border-red-100',
                'pending' => 'bg-gray-50 text-gray-500 border-gray-100',
            ];
        @endphp

        @forelse ($proposals as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div class="max-w-[70%]">
                    <h3 class="text-base font-black text-gray-800 leading-tight uppercase tracking-tight">{{ $item->judul_proposal }}</h3>
                    <p class="text-[10px] text-blue-600 font-black mt-1 uppercase italic tracking-tighter">{{ $item->nama_pengaju }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[8px] text-gray-400 uppercase font-black">Status Akhir</p>
                    <span class="px-2 py-0.5 inline-block text-[9px] font-black uppercase rounded border {{ $statusColors[$item->overallStatus] ?? 'bg-gray-50' }}">
                        {{ $item->overallStatus }}
                    </span>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 mb-4 space-y-3">
                <div class="flex justify-between">
                    <span class="text-[10px] text-gray-400 uppercase font-black tracking-widest leading-none">Modal Usaha</span>
                    <span class="text-xs font-bold text-gray-800">Rp {{ number_format($item->modal_usaha, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-t border-gray-200 pt-2">
                    <span class="text-[10px] text-gray-400 uppercase font-black tracking-widest leading-none">Jenis Usaha</span>
                    <span class="text-xs font-medium text-gray-600 italic leading-none">{{ $item->jenis_usaha }}</span>
                </div>
            </div>

            <!-- Approval Steps di HP -->
            <div class="grid grid-cols-3 gap-2">
                <div class="text-center p-2 rounded-lg border border-gray-50">
                    <p class="text-[8px] font-black text-gray-400 uppercase mb-1">SPV</p>
                    <span class="px-1.5 py-0.5 text-[8px] font-bold rounded uppercase {{ $statusColors[$item->status_spv] ?? 'bg-gray-50' }}">
                        {{ $item->status_spv }}
                    </span>
                </div>
                <div class="text-center p-2 rounded-lg border border-gray-50">
                    <p class="text-[8px] font-black text-gray-400 uppercase mb-1">MO</p>
                    <span class="px-1.5 py-0.5 text-[8px] font-bold rounded uppercase {{ $statusColors[$item->status_mo] ?? 'bg-gray-50' }}">
                        {{ $item->status_mo }}
                    </span>
                </div>
                <div class="text-center p-2 rounded-lg border border-gray-50">
                    <p class="text-[8px] font-black text-gray-400 uppercase mb-1">GM</p>
                    <span class="px-1.5 py-0.5 text-[8px] font-bold rounded uppercase {{ $statusColors[$item->status_gm] ?? 'bg-gray-50' }}">
                        {{ $item->status_gm }}
                    </span>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white p-12 rounded-2xl text-center text-gray-400 border-2 border-dashed border-gray-100">
            Tidak ada data proposal untuk dimonitor.
        </div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest w-10">No</th>
                    <th class="px-4 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Judul Proposal</th>
                    <th class="px-4 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Modal</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">Tgl Masuk</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">SPV</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">MO</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">GM</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest bg-gray-100">Status Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach ($proposals as $item)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-4 py-4 text-gray-400">{{ $loop->iteration }}</td>
                    <td class="px-4 py-4">
                        <div class="font-bold text-gray-800 uppercase leading-none">{{ $item->judul_proposal }}</div>
                        <div class="text-[10px] text-blue-600 mt-1 font-bold uppercase tracking-tighter">{{ $item->nama_pengaju }}</div>
                    </td>
                    <td class="px-4 py-4 font-black text-gray-900 whitespace-nowrap text-xs">Rp {{ number_format($item->modal_usaha, 0, ',', '.') }}</td>
                    <td class="px-4 py-4 text-center text-gray-500 text-xs">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d/m/y') }}</td>

                    <!-- SPV -->
                    <td class="px-4 py-4 text-center">
                        <span class="px-2 py-0.5 text-[9px] font-black uppercase rounded-full {{ $statusColors[$item->status_spv] ?? 'bg-gray-100' }}">
                            {{ $item->status_spv }}
                        </span>
                    </td>
                    <!-- MO -->
                    <td class="px-4 py-4 text-center">
                        <span class="px-2 py-0.5 text-[9px] font-black uppercase rounded-full {{ $statusColors[$item->status_mo] ?? 'bg-gray-100' }}">
                            {{ $item->status_mo }}
                        </span>
                    </td>
                    <!-- GM -->
                    <td class="px-4 py-4 text-center">
                        <span class="px-2 py-0.5 text-[9px] font-black uppercase rounded-full {{ $statusColors[$item->status_gm] ?? 'bg-gray-100' }}">
                            {{ $item->status_gm }}
                        </span>
                    </td>
                    <!-- AKHIR -->
                    <td class="px-4 py-4 text-center bg-gray-50/50">
                        <span class="px-3 py-1 text-[10px] font-black uppercase rounded-full shadow-sm {{ $statusColors[$item->overallStatus] ?? 'bg-gray-100' }}">
                            {{ $item->overallStatus }}
                        </span>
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
