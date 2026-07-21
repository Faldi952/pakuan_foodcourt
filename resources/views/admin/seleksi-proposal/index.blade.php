@extends('layouts.admin')

@section('title', 'Seleksi Proposal')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- Header -->
    <header class="bg-white shadow-sm p-4 rounded-xl mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 border border-gray-100">
        <div class="text-center sm:text-left">
            <h1 class="text-xl font-bold text-gray-800 tracking-tight italic uppercase">Seleksi Proposal</h1>
            <p class="text-xs text-gray-400 font-medium">Tahap penilaian dan persetujuan bertingkat</p>
        </div>

        <div class="flex items-center space-x-3 bg-gray-50 p-1.5 rounded-full px-4 border border-gray-200">
            <div class="flex flex-col text-right leading-tight">
                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
            </div>
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366F1&color=fff&bold=true"
                 alt="Avatar" class="h-8 w-8 rounded-full border border-white shadow-sm">
        </div>
    </header>

    <!-- Breadcrumb & Action Buttons -->
    <div class="flex flex-col space-y-4 mb-6">
        <nav class="text-xs sm:text-sm text-gray-500 px-1 font-medium italic">
            <span class="text-gray-400">Dashboards /</span> <span class="text-indigo-600 font-bold tracking-tight">Seleksi Proposal</span>
        </nav>

        <div class="flex flex-col sm:flex-row gap-2 w-full">
            @if(in_array(Auth::user()->role, ['admin', 'spv']))
            <a href="{{ route('admin.seleksi-proposal.create') }}" class="flex-1 lg:flex-none bg-indigo-600 text-white text-center px-6 py-3 rounded-xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition flex justify-center items-center gap-2 text-sm">
                <span class="text-lg">+</span> Tambah Seleksi
            </a>
            @endif

            <a href="{{ route('admin.seleksi-proposal.history') }}" class="flex-1 lg:flex-none bg-white border border-slate-200 text-slate-600 text-center px-6 py-3 rounded-xl font-bold shadow-sm hover:bg-slate-50 transition flex justify-center items-center gap-2 text-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Riwayat Keputusan
            </a>
        </div>
    </div>

    <!-- Alert -->
    @if(session('success'))
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-r-lg shadow-sm text-sm">
        {{ session('success') }}
    </div>
    @endif

    <!-- TAMPILAN KHUSUS HP (CARD LIST) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @php
            $colors = [
                'pending' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                'approved' => 'bg-green-50 text-green-700 border-green-200',
                'rejected' => 'bg-red-50 text-red-700 border-red-200'
            ];
        @endphp

        @forelse ($proposals as $item)
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-4">
                <div class="max-w-[70%]">
                    <h3 class="text-base font-black text-gray-800 leading-tight uppercase tracking-tight">{{ $item->judul_proposal }}</h3>
                    <p class="text-[10px] text-gray-400 font-bold mt-1">Pengaju: {{ $item->nama_pengaju }}</p>
                </div>
                <span class="text-[9px] font-bold text-gray-400 bg-gray-50 px-2 py-1 rounded">
                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/y') }}
                </span>
            </div>

            <!-- Status Grid 3 Kolom (SPV, MO, GM) -->
            <div class="grid grid-cols-3 gap-2 py-3 border-y border-gray-50 mb-4">
                <div class="text-center">
                    <p class="text-[8px] font-black text-gray-400 uppercase mb-1">SPV</p>
                    <span class="px-2 py-0.5 block text-[9px] font-bold rounded border {{ $colors[$item->status_spv] ?? 'bg-gray-50' }}">
                        {{ $item->status_spv }}
                    </span>
                </div>
                <div class="text-center">
                    <p class="text-[8px] font-black text-gray-400 uppercase mb-1">MO</p>
                    <span class="px-2 py-0.5 block text-[9px] font-bold rounded border {{ $colors[$item->status_mo] ?? 'bg-gray-50' }}">
                        {{ $item->status_mo }}
                    </span>
                </div>
                <div class="text-center">
                    <p class="text-[8px] font-black text-gray-400 uppercase mb-1">GM</p>
                    <span class="px-2 py-0.5 block text-[9px] font-bold rounded border {{ $colors[$item->status_gm] ?? 'bg-gray-50' }}">
                        {{ $item->status_gm }}
                    </span>
                </div>
            </div>

            <!-- Actions HP -->
            <div class="flex gap-2">
                <a href="{{ route('admin.seleksi-proposal.show', $item) }}" class="flex-1 bg-indigo-600 text-white text-center py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest">
                    Nilai
                </a>
                @if(in_array(Auth::user()->role, ['admin', 'spv']))
                <form action="{{ route('admin.seleksi-proposal.destroy', $item->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Batalkan seleksi?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 text-red-600 py-2.5 rounded-xl font-bold text-xs uppercase tracking-widest border border-red-100">
                        Batal
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white p-12 rounded-2xl text-center text-gray-400 border-2 border-dashed border-gray-100 italic">
            Belum ada proposal dalam tahap seleksi.
        </div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL) -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest w-10">No</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Judul & Pengaju</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest w-24">Usaha</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">SPV</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">MO</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">GM</th>
                    <th class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Tgl Masuk</th>
                    <th class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest w-48">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @php
                    $colors = [
                        'pending' => 'bg-yellow-100 text-yellow-800',
                        'approved' => 'bg-green-100 text-green-800',
                        'rejected' => 'bg-red-100 text-red-800'
                    ];
                @endphp
                @foreach ($proposals as $item)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-800 uppercase leading-none">{{ $item->judul_proposal }}</div>
                        <div class="text-[10px] text-gray-400 mt-1 uppercase tracking-tighter">{{ $item->nama_pengaju }}</div>
                    </td>
                    <td class="px-6 py-4 text-xs font-medium italic text-gray-500">{{ $item->jenis_usaha }}</td>

                    <td class="px-4 py-4 text-center">
                        <span class="px-2 py-0.5 text-[10px] font-black uppercase rounded-full {{ $colors[$item->status_spv] ?? 'bg-gray-100' }}">
                            {{ $item->status_spv }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="px-2 py-0.5 text-[10px] font-black uppercase rounded-full {{ $colors[$item->status_mo] ?? 'bg-gray-100' }}">
                            {{ $item->status_mo }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="px-2 py-0.5 text-[10px] font-black uppercase rounded-full {{ $colors[$item->status_gm] ?? 'bg-gray-100' }}">
                            {{ $item->status_gm }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-gray-500 font-medium whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex justify-center items-center gap-2">
                            <a href="{{ route('admin.seleksi-proposal.show', $item) }}" class="bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase hover:bg-indigo-600 hover:text-white transition shadow-sm">Nilai</a>
                            @if(in_array(Auth::user()->role, ['admin', 'spv']))
                            <form action="{{ route('admin.seleksi-proposal.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Batal?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-50 text-red-600 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase hover:bg-red-600 hover:text-white transition shadow-sm">Batal</button>
                            </form>
                            @endif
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
