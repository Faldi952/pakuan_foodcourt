@extends('layouts.admin')

@section('title', 'Detail Proposal — ' . $proposal->judul_proposal)

@section('content')
<div class="page-header flex justify-between items-center mb-6">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.proposal.index') }}" style="color:var(--text-muted);text-decoration:none">Proposal</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Detail Proposal</span>
        </div>
        <h1 class="text-2xl font-black uppercase text-white">{{ $proposal->judul_proposal }}</h1>
        <p class="text-xs text-muted">Diajukan oleh: <span class="text-accent font-bold">{{ $proposal->nama_pengaju }}</span> • {{ \Carbon\Carbon::parse($proposal->tanggal_pengajuan)->translatedFormat('d F Y H:i') }}</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.proposal.print', $proposal) }}" target="_blank" class="btn-primary bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold flex items-center gap-2 text-xs shadow-lg">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak Proposal
        </a>
        <a href="{{ route('admin.proposal.edit', $proposal) }}" class="btn-secondary px-4 py-2.5 rounded-xl font-bold text-xs">Edit Data</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri: Informasi Utama & Formulir -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Informasi Pengaju & Usaha -->
        <div class="card-3d p-6">
            <h2 class="text-sm font-black uppercase tracking-widest text-indigo-400 mb-4 flex items-center gap-2 border-b border-gray-800 pb-3">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Data Pemohon & Brand Usaha
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="bg-gray-900/40 p-4 rounded-xl border border-gray-800">
                    <span class="text-[10px] uppercase font-bold text-gray-400 block mb-1">Nama Lengkap Pengaju</span>
                    <strong class="text-gray-100 text-base">{{ $proposal->nama_pengaju }}</strong>
                </div>
                <div class="bg-gray-900/40 p-4 rounded-xl border border-gray-800">
                    <span class="text-[10px] uppercase font-bold text-gray-400 block mb-1">Kategori / Jenis Usaha</span>
                    <strong class="text-indigo-400 text-base">{{ $proposal->jenis_usaha }}</strong>
                </div>
                <div class="bg-gray-900/40 p-4 rounded-xl border border-gray-800">
                    <span class="text-[10px] uppercase font-bold text-gray-400 block mb-1">Nomor WhatsApp</span>
                    @php
                        $waPhone = preg_replace('/[^0-9]/', '', $proposal->no_telepon);
                        if (str_starts_with($waPhone, '0')) {
                            $waPhone = '62' . substr($waPhone, 1);
                        }
                    @endphp
                    <a href="https://wa.me/{{ $waPhone }}" target="_blank" style="color:#25d366;text-decoration:none;font-weight:750;display:inline-flex;align-items:center;gap:5px;" title="Hubungi via WhatsApp">
                        <svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.5-5.739-1.446L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.859-4.42 9.863-9.855.002-2.633-1.02-5.107-2.879-6.97-1.859-1.862-4.33-2.88-6.963-2.882-5.438 0-9.863 4.422-9.867 9.858-.001 1.704.453 3.371 1.314 4.832L1.75 22.244l4.897-1.286zM17.487 14.5c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-1.1-.55-1.92-.95-2.67-1.63-.6-.53-1.01-1.18-1.13-1.38-.12-.2-.01-.31.09-.41.09-.09.2-.23.3-.35.1-.12.13-.2.2-.33.07-.13.03-.25-.02-.35-.05-.1-.47-1.13-.64-1.55-.17-.41-.35-.35-.47-.35h-.4c-.13 0-.35.05-.53.25-.18.2-.68.67-.68 1.63s.7 1.9 1 2.3c.3.4 1.93 2.95 4.67 4.13 2.06.88 2.76.81 3.75.67.65-.09 1.77-.72 2.02-1.39.25-.67.25-1.25.17-1.37-.08-.12-.3-.22-.6-.37z"/></svg>
                        <strong>{{ $proposal->no_telepon }}</strong>
                    </a>
                </div>
                <div class="bg-gray-900/40 p-4 rounded-xl border border-gray-800">
                    <span class="text-[10px] uppercase font-bold text-gray-400 block mb-1">Alamat Email</span>
                    <strong class="text-gray-100">{{ $proposal->email_pengaju }}</strong>
                </div>
            </div>

            <div class="mt-4 bg-gray-900/40 p-4 rounded-xl border border-gray-800">
                <span class="text-[10px] uppercase font-bold text-gray-400 block mb-2">Deskripsi Singkat Usaha</span>
                <p class="text-gray-300 leading-relaxed text-sm whitespace-pre-line">{{ $proposal->deskripsi_usaha ?? '-' }}</p>
            </div>
        </div>

        <!-- Daftar Menu & Foto Produk -->
        @php
            $menuNames = is_string($proposal->nama_menu) ? (json_decode($proposal->nama_menu, true) ?? []) : ($proposal->nama_menu ?? []);
            $menuPhotos = is_string($proposal->foto_menu_path) ? (json_decode($proposal->foto_menu_path, true) ?? []) : ($proposal->foto_menu_path ?? []);
        @endphp

        <div class="card-3d p-6">
            <h2 class="text-sm font-black uppercase tracking-widest text-indigo-400 mb-4 flex items-center gap-2 border-b border-gray-800 pb-3">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Daftar Menu & Foto Produk Yang Diajukan ({{ count($menuNames) }} Item)
            </h2>

            @if(!empty($menuNames) && count($menuNames) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($menuNames as $index => $namaMenu)
                        @php
                            $photoPath = $menuPhotos[$index] ?? null;
                        @endphp
                        <div class="bg-gray-900/50 p-4 rounded-xl border border-gray-800 flex flex-col justify-between">
                            <div>
                                <div class="relative w-full h-44 bg-gray-950 rounded-lg overflow-hidden mb-3 border border-gray-800 flex items-center justify-center">
                                    @if(!empty($photoPath))
                                        <img src="{{ asset('storage/' . $photoPath) }}" alt="{{ $namaMenu }}" class="w-full h-full object-cover">
                                        <a href="{{ asset('storage/' . $photoPath) }}" target="_blank" class="absolute bottom-2 right-2 bg-black/80 hover:bg-black text-white p-1.5 rounded-lg text-xs flex items-center gap-1 backdrop-blur-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                            Perbesar
                                        </a>
                                    @else
                                        <div class="text-center p-4">
                                            <svg class="w-8 h-8 text-gray-600 mx-auto mb-1 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span class="text-[10px] text-gray-500 font-bold uppercase tracking-wider block">Tanpa Foto Produk</span>
                                        </div>
                                    @endif
                                </div>
                                <h4 class="font-bold text-sm text-gray-100 mb-1">{{ $namaMenu }}</h4>
                            </div>
                            <div class="mt-2 pt-2 border-t border-gray-800/80 flex justify-between items-center text-[10px] text-gray-400">
                                <span>Item #{{ $index + 1 }}</span>
                                <span class="text-green-400 font-bold">Terlampir</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500 italic text-sm">
                    Tidak ada rincian daftar menu yang terlampir.
                </div>
            @endif
        </div>

    </div>

    <!-- Kolom Kanan: Status, File Proposal & Perencanaan -->
    <div class="space-y-6">
        
        <!-- Status Proposal -->
        <div class="card-3d p-6">
            <h2 class="text-sm font-black uppercase tracking-widest text-indigo-400 mb-4 border-b border-gray-800 pb-3">Status Permohonan</h2>
            <div class="space-y-4">
                <div>
                    <span class="text-[10px] uppercase font-bold text-gray-400 block mb-1">Status Pengajuan</span>
                    @php
                        $badgeMap = ['diajukan'=>'badge-warning','diproses'=>'badge-info','disetujui'=>'badge-success','ditolak'=>'badge-danger'];
                        $bClass = $badgeMap[$proposal->status] ?? 'badge-purple';
                    @endphp
                    <span class="badge {{ $bClass }} text-sm px-4 py-1.5 rounded-lg uppercase font-bold">{{ $proposal->status === 'diajukan' ? 'belum diproses' : $proposal->status }}</span>
                </div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-gray-400 block mb-1">Status Penilaian Tim (Seleksi)</span>
                    <span class="badge @if($proposal->overallStatus === 'approved') badge-success @elseif($proposal->overallStatus === 'rejected') badge-danger @else badge-warning @endif text-xs px-3 py-1 rounded">
                        {{ strtoupper($proposal->overallStatus) }}
                    </span>
                </div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-gray-400 block mb-1">Modal Usaha Disediakan</span>
                    <strong class="text-base text-emerald-400 font-mono">Rp {{ number_format($proposal->modal_usaha ?? 0, 0, ',', '.') }}</strong>
                </div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-gray-400 block mb-1">Lokasi Diinginkan</span>
                    <strong class="text-sm text-gray-200">{{ $proposal->lokasi_diinginkan ?? 'Belum Ditentukan' }}</strong>
                </div>
            </div>
        </div>

        <!-- Dokumen Penambah / File Proposal -->
        <div class="card-3d p-6">
            <h2 class="text-sm font-black uppercase tracking-widest text-indigo-400 mb-4 border-b border-gray-800 pb-3">Dokumen Penambah (Proposal)</h2>
            @if(!empty($proposal->file_proposal_path))
                <div class="bg-gray-900/50 p-4 rounded-xl border border-gray-800 text-center">
                    <svg class="w-12 h-12 text-indigo-400 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="text-xs text-gray-300 font-bold block mb-3">{{ basename($proposal->file_proposal_path) }}</span>
                    <a href="{{ asset('storage/' . $proposal->file_proposal_path) }}" target="_blank" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg font-bold text-xs inline-flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Unduh / Buka Dokumen
                    </a>
                </div>
            @else
                <div class="bg-gray-900/30 p-6 rounded-xl border border-gray-800 text-center text-gray-500 italic text-xs">
                    Tidak ada dokumen proposal tambahan yang diunggah.
                </div>
            @endif
        </div>

    </div>
</div>

<div class="mt-6 flex gap-3">
    <a href="{{ route('admin.proposal.index') }}" class="btn-secondary text-xs px-5 py-2.5">← Kembali ke Daftar Proposal</a>
</div>
@endsection
