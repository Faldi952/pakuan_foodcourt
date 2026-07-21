@extends('layouts.admin')

@section('title', 'Detail Proposal - ' . $proposal->judul_proposal)

@section('content')
    <!-- Page Sub-Header -->
    <div class="glass-card p-5 flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold uppercase tracking-tight">Detail & Penilaian Seleksi</h1>
        <div class="flex items-center gap-2">
            <span class="badge badge-purple px-4 py-2">{{ strtoupper($proposal->status) }}</span>
        </div>
    </div>
    <!-- Breadcrumb -->
    <div class="mb-6 px-1 flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-muted">
        <span class="opacity-50">Dashboards</span>
        <svg class="w-3 h-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('admin.seleksi-proposal.index') }}" class="text-accent hover:underline">Seleksi Proposal</a>
        <svg class="w-3 h-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-main">Detail Penilaian</span>
    </div>

    <!-- Alert -->
    @if(session('success'))
    <div class="mt-4 bg-green-100 text-green-800 p-3 rounded-lg text-sm">
        {{ session('success') }}
    </div>
    @endif

    <!-- Detail Proposal -->
    <div class="card-3d p-6 mb-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-black uppercase tracking-tighter">{{ $proposal->judul_proposal }}</h2>
                <p class="text-[11px] font-bold text-muted uppercase mt-1 tracking-widest">Diajukan oleh: <span class="text-accent">{{ $proposal->nama_pengaju }}</span> • {{ $proposal->tanggal_pengajuan->format('d M Y') }}</p>
            </div>
            @if($proposal->file_proposal_path)
            <a href="{{ asset('storage/' . $proposal->file_proposal_path) }}" target="_blank" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                LIHAT FILE PROPOSAL
            </a>
            @else
            <span class="bg-gray-100 text-gray-400 px-6 py-3 rounded-xl font-bold italic text-sm">File Tidak Tersedia</span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 border-t border-main pt-6 mt-6">
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Deskripsi Usaha</label>
                    <p class="text-gray-700 leading-relaxed text-sm">{{ $proposal->deskripsi_usaha ?? 'Tidak ada deskripsi.' }}</p>
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Informasi Kontak</label>
                    <div class="flex items-center gap-4 mt-1">
                        <div class="flex items-center gap-1 text-xs text-gray-600">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ $proposal->email_pengaju }}
                        </div>
                        <div class="flex items-center gap-1 text-xs text-gray-600">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            {{ $proposal->no_telepon }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card p-5 border border-main">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Jenis Usaha</label>
                        <span class="text-sm font-bold text-gray-800">{{ $proposal->jenis_usaha }}</span>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Modal Usaha</label>
                        <span class="text-sm font-bold text-indigo-600">Rp {{ number_format($proposal->modal_usaha, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-span-2 mt-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest block mb-1">Lokasi Diinginkan</label>
                        <span class="text-sm font-medium text-gray-700 italic">{{ $proposal->lokasi_diinginkan ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Penilaian Section -->
    <div class="card-3d p-6">
        <h2 class="text-lg font-black uppercase tracking-widest mb-6 flex items-center gap-3">
            <div class="w-1.5 h-6 bg-accent rounded-full"></div>
            Penilaian Bertingkat
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- SPV (REVISI: Admin juga bisa mengisi ini) -->
            <div class="glass-card p-5 border border-main">
                <h3 class="font-black text-[10px] uppercase tracking-[0.2em] mb-4 opacity-70">Aktor SPV / Admin</h3>
                <p class="text-sm mt-2">Status:
                    <span class="badge @if($proposal->status_spv === 'approved') badge-success @elseif($proposal->status_spv === 'rejected') badge-danger @else badge-warning @endif">
                        {{ ucfirst($proposal->status_spv) }}
                    </span>
                </p>
                @if($proposal->catatan_spv)
                    <p class="text-sm text-gray-600 mt-2">Catatan: {{ $proposal->catatan_spv }}</p>
                @endif

                {{-- REVISI: Cek apakah user adalah admin atau spv --}}
                @php
                    $canEvaluateSPV = (auth()->user()->role === 'spv' || auth()->user()->role === 'admin') && $proposal->status_spv === 'pending';
                @endphp
                @if($canEvaluateSPV)
                <form method="POST" action="{{ route('admin.seleksi-proposal.update', $proposal) }}" class="mt-3">
                    @csrf
                    @method('PUT')
                    {{-- Hidden role tetap spv agar sistem tahu ini untuk kolom SPV --}}
                    <input type="hidden" name="forced_role" value="spv">
                    <div class="flex space-x-2">
                        <button type="submit" name="action" value="approve" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Setuju</button>
                        <button type="submit" name="action" value="reject" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Tolak</button>
                    </div>
                    <textarea name="catatan" placeholder="Tambahkan catatan (opsional)" class="input-3d w-full mt-2"></textarea>
                </form>
                @endif
            </div>

            <!-- MO (Tetap Sama) -->
            <div class="glass-card p-5 border border-main">
                <h3 class="font-black text-[10px] uppercase tracking-[0.2em] mb-4 opacity-70">Aktor MO</h3>
                <p class="text-sm mt-2">Status:
                    <span class="badge @if($proposal->status_mo === 'approved') badge-success @elseif($proposal->status_mo === 'rejected') badge-danger @else badge-warning @endif">
                        {{ ucfirst($proposal->status_mo) }}
                    </span>
                </p>
                @if($proposal->catatan_mo)
                    <p class="text-sm text-gray-600 mt-2">Catatan: {{ $proposal->catatan_mo }}</p>
                @endif
                @php
                    $canEvaluateMO = (auth()->user()->role === 'mo' || auth()->user()->role === 'admin') && $proposal->status_mo === 'pending';
                @endphp
                @if($canEvaluateMO)
                <form method="POST" action="{{ route('admin.seleksi-proposal.update', $proposal) }}" class="mt-3">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="forced_role" value="mo">
                    <div class="flex space-x-2">
                        <button type="submit" name="action" value="approve" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Setuju</button>
                        <button type="submit" name="action" value="reject" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Tolak</button>
                    </div>
                    <textarea name="catatan" placeholder="Tambahkan catatan (opsional)" class="w-full mt-2 px-3 py-2 border border-gray-300 rounded text-sm"></textarea>
                </form>
                @endif
            </div>

            <!-- GM (Tetap Sama) -->
            <div class="glass-card p-5 border border-main">
                <h3 class="font-black text-[10px] uppercase tracking-[0.2em] mb-4 opacity-70">Aktor Penilai</h3>
                <p class="text-sm mt-2">Status:
                    <span class="badge @if($proposal->status_gm === 'approved') badge-success @elseif($proposal->status_gm === 'rejected') badge-danger @else badge-warning @endif">
                        {{ ucfirst($proposal->status_gm) }}
                    </span>
                </p>
                @if($proposal->catatan_gm)
                    <p class="text-sm text-gray-600 mt-2">Catatan: {{ $proposal->catatan_gm }}</p>
                @endif
                @php
                    $canEvaluateGM = (auth()->user()->role === 'gm' || auth()->user()->role === 'admin') && $proposal->status_gm === 'pending';
                @endphp
                @if($canEvaluateGM)
                <form method="POST" action="{{ route('admin.seleksi-proposal.update', $proposal) }}" class="mt-3">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="forced_role" value="gm">
                    <div class="flex space-x-2">
                        <button type="submit" name="action" value="approve" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Setuju</button>
                        <button type="submit" name="action" value="reject" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">Tolak</button>
                    </div>
                    <textarea name="catatan" placeholder="Tambahkan catatan (opsional)" class="w-full mt-2 px-3 py-2 border border-gray-300 rounded text-sm"></textarea>
                </form>
                @endif
            </div>
        </div>




        <div class="mt-8 p-5 glass-card border-none bg-accent/5 rounded-2xl flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest opacity-60">Status Keputusan Akhir</p>
                <span class="badge @if($proposal->overallStatus === 'approved') badge-success @elseif($proposal->overallStatus === 'rejected') badge-danger @else badge-warning @endif mt-1 px-4 py-2">
                    {{ strtoupper($proposal->overallStatus) }}
                </span>
            </div>
            <p class="text-[10px] italic font-bold opacity-40 max-w-[200px] text-right leading-tight uppercase">Proposal akan final jika semua menyetujui.</p>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-6">
        <a href="{{ route('admin.seleksi-proposal.index') }}" class="text-blue-600 hover:text-blue-800">← Kembali ke Seleksi Proposal</a>
    </div>

    <!-- Footer -->
    <footer class="mt-10 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Pakuan Food Court Admin Panel
    </footer>
</div>
@endsection
