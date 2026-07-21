@extends('layouts.admin')

@section('title', 'Detail Proposal - ' . $proposal->judul_proposal)

@section('content')
    <!-- Page Sub-Header -->
    <div class="glass-card p-5 flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold uppercase tracking-tight">Detail & Penilaian Seleksi</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.seleksi-proposal.print', $proposal) }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2 shadow-lg">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Proposal
            </a>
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

    <!-- Daftar Menu & Foto Produk yang Diajukan -->
    @php
        $menuNames = is_string($proposal->nama_menu) ? (json_decode($proposal->nama_menu, true) ?? []) : ($proposal->nama_menu ?? []);
        $menuPhotos = is_string($proposal->foto_menu_path) ? (json_decode($proposal->foto_menu_path, true) ?? []) : ($proposal->foto_menu_path ?? []);
    @endphp

    @if(!empty($menuNames) && count($menuNames) > 0)
    <div class="card-3d p-6 mb-6">
        <h2 class="text-lg font-black uppercase tracking-widest mb-6 flex items-center gap-3">
            <div class="w-1.5 h-6 bg-accent rounded-full"></div>
            Daftar Menu & Foto Produk Yang Diajukan ({{ count($menuNames) }} Menu)
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($menuNames as $index => $namaMenu)
                @php
                    $photoPath = $menuPhotos[$index] ?? null;
                @endphp
                <div class="glass-card p-4 border border-main rounded-2xl flex flex-col justify-between hover:border-accent/50 transition">
                    <div>
                        <div class="relative w-full h-40 bg-gray-900/50 rounded-xl overflow-hidden mb-3 border border-gray-700/40 flex items-center justify-center">
                            @if($photoPath && file_exists(public_path('storage/' . $photoPath)))
                                <img src="{{ asset('storage/' . $photoPath) }}" alt="{{ $namaMenu }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                <a href="{{ asset('storage/' . $photoPath) }}" target="_blank" class="absolute bottom-2 right-2 bg-black/70 hover:bg-black text-white p-1.5 rounded-lg text-xs flex items-center gap-1 backdrop-blur-md">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    Perbesar
                                </a>
                            @else
                                <div class="text-center p-4">
                                    <svg class="w-10 h-10 text-gray-500 mx-auto mb-1 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider block">Tidak Ada Foto</span>
                                </div>
                            @endif
                        </div>
                        <h4 class="font-bold text-sm text-gray-100 line-clamp-2 mb-1">{{ $namaMenu }}</h4>
                    </div>
                    <div class="mt-2 pt-2 border-t border-gray-800 flex justify-between items-center text-[10px] text-gray-400 font-medium">
                        <span>Menu #{{ $index + 1 }}</span>
                        <span class="text-accent font-bold">Terdaftar</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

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
