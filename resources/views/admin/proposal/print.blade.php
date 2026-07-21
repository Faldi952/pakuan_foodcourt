<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Proposal — {{ $proposal->judul_proposal }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                background-color: #fff !important;
                color: #000 !important;
            }
            .no-print { display: none !important; }
            .page-break-inside-avoid {
                page-break-inside: avoid;
            }
        }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="p-6 md:p-10" onload="window.print()">

    <!-- Action Bar (Hidden during print) -->
    <div class="max-w-4xl mx-auto mb-6 flex justify-between items-center no-print bg-slate-900 text-white p-4 rounded-xl shadow-lg">
        <div class="flex items-center gap-2">
            <span class="font-bold text-sm">Dokumen Formulir Pengajuan Proposal Tenant</span>
        </div>
        <div class="flex gap-3">
            <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-bold text-xs flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Sekarang
            </button>
            <button onclick="window.close()" class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-lg font-bold text-xs">
                Tutup Window
            </button>
        </div>
    </div>

    <!-- Main Print Document Container -->
    <div class="max-w-4xl mx-auto bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
        
        <!-- Header Kop -->
        <div class="flex justify-between items-center border-b-2 border-indigo-600 pb-6 mb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-indigo-600 block mb-1">Pakuan Food Court • Registrasi Kemitraan</span>
                <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tight">Formulir Pengajuan Proposal</h1>
                <p class="text-xs text-slate-500 mt-1">Sistem Manajemen Pengajuan & Seleksi Tenant Terpadu</p>
            </div>
            <div class="text-right">
                <div class="text-xs font-mono font-bold text-slate-400">ID PROPOSAL</div>
                <div class="text-lg font-black text-indigo-600 font-mono">#PRP-{{ str_pad($proposal->id, 4, '0', STR_PAD_LEFT) }}</div>
                <div class="text-[11px] text-slate-500 mt-1">{{ \Carbon\Carbon::parse($proposal->tanggal_pengajuan)->translatedFormat('d F Y') }}</div>
            </div>
        </div>

        <!-- Section 1: Data Pengaju & Usaha -->
        <div class="mb-8 page-break-inside-avoid">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-800 bg-slate-100 px-4 py-2 rounded-lg mb-4 border-l-4 border-indigo-600">
                1. Data Identitas Pemohon & Kategori Usaha
            </h2>

            <div class="grid grid-cols-2 gap-4 text-xs">
                <div class="border border-slate-200 p-3 rounded-lg">
                    <span class="text-slate-400 font-bold uppercase block text-[10px] mb-1">Nama Lengkap Pengaju</span>
                    <span class="font-bold text-slate-800 text-sm block">{{ $proposal->nama_pengaju }}</span>
                </div>
                <div class="border border-slate-200 p-3 rounded-lg">
                    <span class="text-slate-400 font-bold uppercase block text-[10px] mb-1">Kategori / Jenis Tenant</span>
                    <span class="font-bold text-indigo-600 text-sm block">{{ $proposal->jenis_usaha }}</span>
                </div>
                <div class="border border-slate-200 p-3 rounded-lg">
                    <span class="text-slate-400 font-bold uppercase block text-[10px] mb-1">Nomor WhatsApp / Telepon</span>
                    <span class="font-bold text-slate-800 text-sm block">{{ $proposal->no_telepon }}</span>
                </div>
                <div class="border border-slate-200 p-3 rounded-lg">
                    <span class="text-slate-400 font-bold uppercase block text-[10px] mb-1">Alamat Email</span>
                    <span class="font-bold text-slate-800 text-sm block">{{ $proposal->email_pengaju }}</span>
                </div>
            </div>
        </div>

        <!-- Section 2: Judul & Deskripsi Usaha -->
        <div class="mb-8 page-break-inside-avoid">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-800 bg-slate-100 px-4 py-2 rounded-lg mb-4 border-l-4 border-indigo-600">
                2. Profil Brand & Deskripsi Usaha
            </h2>

            <div class="space-y-4 text-xs">
                <div class="border border-slate-200 p-3.5 rounded-lg">
                    <span class="text-slate-400 font-bold uppercase block text-[10px] mb-1">Nama Brand / Judul Proposal</span>
                    <span class="font-black text-slate-900 text-base uppercase block">{{ $proposal->judul_proposal }}</span>
                </div>

                <div class="border border-slate-200 p-4 rounded-lg">
                    <span class="text-slate-400 font-bold uppercase block text-[10px] mb-2">Deskripsi Singkat Usaha</span>
                    <p class="text-slate-700 leading-relaxed whitespace-pre-line text-xs">{{ $proposal->deskripsi_usaha ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Section 3: Daftar Menu & Foto Produk -->
        @php
            $menuNames = is_string($proposal->nama_menu) ? (json_decode($proposal->nama_menu, true) ?? []) : ($proposal->nama_menu ?? []);
            $menuPhotos = is_string($proposal->foto_menu_path) ? (json_decode($proposal->foto_menu_path, true) ?? []) : ($proposal->foto_menu_path ?? []);
        @endphp

        <div class="mb-8 page-break-inside-avoid">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-800 bg-slate-100 px-4 py-2 rounded-lg mb-4 border-l-4 border-indigo-600">
                3. Daftar Menu & Foto Produk Yang Diajukan ({{ count($menuNames) }} Item)
            </h2>

            @if(!empty($menuNames) && count($menuNames) > 0)
                <div class="grid grid-cols-2 gap-4">
                    @foreach($menuNames as $index => $namaMenu)
                        @php
                            $photoPath = $menuPhotos[$index] ?? null;
                        @endphp
                        <div class="border border-slate-300 rounded-xl p-3 bg-slate-50 flex gap-3 items-center">
                            <div class="w-20 h-20 bg-slate-200 rounded-lg overflow-hidden flex-shrink-0 border border-slate-300 flex items-center justify-center">
                                @if($photoPath && file_exists(public_path('storage/' . $photoPath)))
                                    <img src="{{ asset('storage/' . $photoPath) }}" alt="{{ $namaMenu }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-[9px] text-slate-400 font-bold text-center px-1">Tanpa Foto</span>
                                @endif
                            </div>
                            <div>
                                <span class="text-[9px] font-bold uppercase text-indigo-600 block mb-0.5">Item #{{ $index + 1 }}</span>
                                <h4 class="font-bold text-slate-900 text-xs leading-tight mb-1">{{ $namaMenu }}</h4>
                                <span class="text-[10px] text-slate-500 font-medium">Terdaftar di Proposal</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 italic p-3 text-center border border-dashed border-slate-300 rounded-lg">
                    Tidak ada rincian menu yang terlampir.
                </p>
            @endif
        </div>

        <!-- Section 4: Dokumen Penambah & Status Penilaian -->
        <div class="mb-8 page-break-inside-avoid">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-800 bg-slate-100 px-4 py-2 rounded-lg mb-4 border-l-4 border-indigo-600">
                4. Lampiran Dokumen & Status Verifikasi
            </h2>

            <div class="grid grid-cols-2 gap-4 text-xs">
                <div class="border border-slate-200 p-3.5 rounded-lg">
                    <span class="text-slate-400 font-bold uppercase block text-[10px] mb-1">Dokumen Proposal (File PDF/Doc)</span>
                    @if($proposal->file_proposal_path && file_exists(public_path('storage/' . $proposal->file_proposal_path)))
                        <span class="font-bold text-emerald-600 flex items-center gap-1">
                            ✓ Terlampir: {{ basename($proposal->file_proposal_path) }}
                        </span>
                    @else
                        <span class="text-slate-400 italic">Tidak mengunggah file tambahan</span>
                    @endif
                </div>

                <div class="border border-slate-200 p-3.5 rounded-lg">
                    <span class="text-slate-400 font-bold uppercase block text-[10px] mb-1">Status Keputusan Seleksi</span>
                    <span class="font-bold uppercase text-indigo-600 font-mono">{{ $proposal->overallStatus }}</span>
                </div>
            </div>
        </div>

        <!-- Section 5: Lembar Pengesahan / Tanda Tangan -->
        <div class="mt-12 pt-6 border-t border-slate-200 page-break-inside-avoid">
            <div class="grid grid-cols-3 gap-6 text-center text-xs">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold mb-12">Pemohon / Pengaju</span>
                    <div class="font-bold text-slate-900 border-b border-slate-400 pb-1 mx-4">{{ $proposal->nama_pengaju }}</div>
                    <span class="text-[10px] text-slate-500 mt-1 block">Calon Tenant</span>
                </div>

                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold mb-12">Tim Verifikasi (SPV/MO)</span>
                    <div class="font-bold text-slate-900 border-b border-slate-400 pb-1 mx-4">........................................</div>
                    <span class="text-[10px] text-slate-500 mt-1 block">Operational Team</span>
                </div>

                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold mb-12">Pimpinan / GM</span>
                    <div class="font-bold text-slate-900 border-b border-slate-400 pb-1 mx-4">........................................</div>
                    <span class="text-[10px] text-slate-500 mt-1 block">General Manager</span>
                </div>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="mt-8 text-center text-[10px] text-slate-400 border-t border-slate-100 pt-4">
            Dokumen ini dihasilkan secara otomatis oleh Sistem Pakuan Food Court • Tanggal Cetak: {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y H:i') }} WIB
        </div>

    </div>

    <script>
        setTimeout(() => {
            if (window.location.href.includes('/print')) {
                // Keep print open for user interaction
            }
        }, 1000);
    </script>
</body>
</html>
