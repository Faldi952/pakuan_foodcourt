@extends('layouts.admin')

@section('title', 'Riwayat Keputusan Proposal')

@section('content')

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Riwayat Keputusan</h1>
            <p class="text-slate-500 text-sm">Daftar proposal yang sudah selesai dinilai (Disetujui/Ditolak).</p>
        </div>
        <a href="{{ route('admin.seleksi-proposal.index') }}" class="text-indigo-600 font-semibold text-sm hover:underline">
            &larr; Kembali ke Seleksi Aktif
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Proposal</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Hasil Akhir</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Tgl Keputusan</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($histories as $item)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800">{{ $item->judul_proposal }}</div>
                        <div class="text-xs text-slate-500">{{ $item->nama_pengaju }}</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($item->status == 'disetujui')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                DISETUJUI (ACC)
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200">
                                DITOLAK
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center text-sm text-slate-500">
                        {{ $item->updated_at->format('d M Y H:i') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <!-- Tombol Revisi / Reset -->
                        @if(Auth::user()->role == 'admin') <!-- Hanya Admin yang boleh reset -->
                            <form action="{{ route('admin.seleksi-proposal.reset', $item->id) }}" method="POST" onsubmit="return confirm('APAKAH ANDA YAKIN?\n\nStatus proposal akan dikembalikan ke PROSES SELEKSI.\nSemua voting (SPV/MO/GM) akan di-reset menjadi Pending.');">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-slate-300 shadow-sm text-xs font-medium rounded-md text-slate-700 bg-white hover:bg-slate-50 hover:text-rose-600 hover:border-rose-300 transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <svg class="w-4 h-4 mr-1.5 text-slate-400 group-hover:text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    Revisi Keputusan
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-slate-400 italic">Hanya Admin</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada riwayat keputusan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
