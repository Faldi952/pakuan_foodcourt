@extends('layouts.admin')

@section('title', 'Detail Aset - ' . $barang->nama_barang)

@section('content')
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>
    @media print {
        .no-print { display: none !important; }
        .printable-receipt { display: block !important; }
    }
    .printable-receipt { display: none; }
    .zoom-container img { transition: transform 0.3s ease; }
    .zoom-container:hover img { transform: scale(1.5); cursor: zoom-out; }

    /* Animasi Guncang untuk Pemenang */
    @keyframes pulse-gold {
        0% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4); }
        70% { box-shadow: 0 0 0 15px rgba(99, 102, 241, 0); }
        100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
    }
    .winner-card { animation: pulse-gold 2s infinite; border: 2px solid #6366f1 !important; }

    .custom-scroll::-webkit-scrollbar { width: 4px; }
    .custom-scroll::-webkit-scrollbar-track { background: transparent; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>

<div class="max-w-7xl mx-auto px-4 py-6" x-data="{ statusPilihan: '{{ $barang->status }}' }">

    <!-- Breadcrumbs / Back -->
    <nav class="flex items-center gap-4 mb-8 no-print">
        <a href="{{ route('admin.barang-lelang.tenant', $barang->tenant_id) }}" class="p-3 bg-white border rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
            <svg class="w-6 h-6 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <p class="text-indigo-600 font-black text-[10px] uppercase tracking-widest">{{ $barang->tenant->nama_tenant }}</p>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Detail Aset Vault</h1>
        </div>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 no-print">

        <!-- KOLOM KIRI: FOTO & STATS -->
        <div class="lg:col-span-5 space-y-4">
            <div class="zoom-container rounded-[3rem] overflow-hidden bg-slate-100 shadow-2xl border-4 border-white aspect-square">
                <img src="{{ asset('storage/' . $barang->foto) }}" class="w-full h-full object-cover">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm text-center">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Kondisi</p>
                    <p class="text-3xl font-black text-indigo-600">{{ $barang->kelayakan }}%</p>
                </div>
                <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm text-center">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Tawaran</p>
                    <p class="text-3xl font-black text-slate-800">{{ $barang->tawarans->count() }}</p>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: DETAIL & FORM -->
        <div class="lg:col-span-7 flex flex-col gap-6">
            <div class="bg-white p-8 lg:p-10 rounded-[3rem] shadow-xl border border-slate-50">
                <div class="mb-8">
                    {{-- REVISI: MENAMPILKAN KATEGORI SEBAGAI BADGE DI ATAS NAMA --}}
                    @if($barang->kategori)
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg mb-3 border border-indigo-100">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M10 3H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM4 11V5h6v6zm16-8h-6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-6 8V5h6v6zm-4 3H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2zm-6 8v-6h6v6zm16-8h-6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2zm-6 8v-6h6v6z"/></svg>
                        <span class="text-[10px] font-black uppercase tracking-wider">{{ $barang->kategori }}</span>
                    </div>
                    @endif

                    <div class="flex justify-between items-start mb-4">
                        <h2 class="text-4xl font-black text-slate-900 leading-tight">{{ $barang->nama_barang }}</h2>
                        <span class="px-4 py-2 bg-slate-900 text-white text-[10px] font-black rounded-xl uppercase tracking-tighter italic">ID-{{ $barang->id }}</span>
                    </div>

                    <!-- SECTION SPESIFIKASI PREMIUM -->
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-3 ml-1">
                            <div class="w-5 h-5 bg-indigo-600 rounded-md flex items-center justify-center shadow-lg shadow-indigo-100">
                                <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1.5 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Spesifikasi & Deskripsi Aset</p>
                        </div>

                        <div class="relative bg-slate-50/50 rounded-[2rem] border border-slate-100 p-6 overflow-hidden group hover:border-indigo-200 transition-colors">
                            <div class="absolute -right-4 -top-4 text-slate-100 group-hover:text-indigo-50 transition-colors pointer-events-none">
                                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path></svg>
                            </div>

                            <div class="relative z-10">
                                <p class="text-sm text-slate-600 font-semibold leading-relaxed whitespace-pre-line">
                                    {!! $barang->spesifikasi ? nl2br(e($barang->spesifikasi)) : '<span class="italic text-slate-400">Tidak ada deskripsi spesifikasi untuk aset ini.</span>' !!}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="bg-slate-100 px-4 py-2 rounded-xl text-xs font-bold text-slate-500">Estimasi Baru: Rp {{ number_format($barang->harga_baru, 0, ',', '.') }}</span>
                        <span class="bg-indigo-50 px-4 py-2 rounded-xl text-xs font-bold text-indigo-600">Open Bid: Rp {{ number_format($barang->harga_second, 0, ',', '.') }}</span>
                    </div>
                </div>

                <hr class="border-slate-100 mb-8">

                <form action="{{ route('admin.barang-lelang.update-status', $barang->id) }}" method="POST" class="space-y-6">
                    @csrf @method('PATCH')

                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Update Status Aset</label>
                        <div class="grid grid-cols-3 gap-2 bg-slate-100 p-1.5 rounded-2xl">
                            <button type="button" @click="statusPilihan = 'lelang'" :class="statusPilihan === 'lelang' ? 'bg-white shadow text-indigo-600' : 'text-slate-500'" class="py-4 rounded-xl text-[10px] font-black uppercase transition-all">Lelang</button>
                            <button type="button" @click="statusPilihan = 'terjual'" :class="statusPilihan === 'terjual' ? 'bg-white shadow text-emerald-600' : 'text-slate-500'" class="py-4 rounded-xl text-[10px] font-black uppercase transition-all">Terjual</button>
                            <button type="button" @click="statusPilihan = 'dikembalikan'" :class="statusPilihan === 'dikembalikan' ? 'bg-white shadow text-rose-600' : 'text-slate-500'" class="py-4 rounded-xl text-[10px] font-black uppercase transition-all">Kembali</button>
                        </div>
                        <input type="hidden" name="status" :value="statusPilihan">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div x-show="statusPilihan === 'lelang' || statusPilihan === 'terjual'" x-transition>
                            <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Harga Terjual</label>
                            <div class="relative mt-2">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-emerald-600 italic">Rp</span>
                                <input type="number" name="harga_lelang" value="{{ $barang->harga_lelang ?? ($barang->tawarans->max('nominal_tawaran') ?? '') }}" class="w-full bg-slate-50 border-none pl-12 pr-4 py-4 rounded-2xl font-black text-xl text-emerald-600 focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div>
                            <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1" x-text="statusPilihan === 'dikembalikan' ? 'Nama Penerima' : 'Nama Pembeli'"></label>
                            <input type="text" name="pembeli" value="{{ $barang->pembeli ?? ($barang->tawarans->first()->nama_penawar ?? '') }}" placeholder="Input nama..." class="w-full bg-slate-50 border-none p-4 rounded-2xl font-bold mt-2 focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="window.print()" class="flex-1 bg-slate-900 text-white py-5 rounded-2xl font-black text-[10px] uppercase tracking-widest flex items-center justify-center gap-3 shadow-xl shadow-slate-200">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            CETAK KWITANSI
                        </button>
                        <button type="submit" class="flex-1 bg-indigo-600 text-white py-5 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-indigo-100 hover:bg-indigo-700">UPDATE DATA</button>
                    </div>
                </form>
            </div>

            <!-- TABEL PENAWAR (BID HISTORY) -->
            <div class="bg-white p-8 lg:p-10 rounded-[3rem] shadow-xl border border-slate-50 flex-1">
                <h3 class="text-xl font-black text-slate-900 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-lg">🏆</span>
                    Bid History <span class="text-xs font-medium text-slate-400 ml-auto italic">Real-time dari Link Publik</span>
                </h3>

                <div class="space-y-3 max-h-[500px] overflow-y-auto pr-2 custom-scroll">
                    @forelse($barang->tawarans as $index => $tawaran)
                        <div class="p-4 rounded-[1.5rem] border border-slate-100 flex items-center justify-between transition-all {{ $index === 0 ? 'winner-card bg-indigo-50/50' : 'bg-slate-50' }}">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center shadow-sm">
                                    @if($index === 0)
                                        <span class="text-xl">🥇</span>
                                    @else
                                        <span class="font-black text-slate-400 text-sm">#{{ $index + 1 }}</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-black text-slate-800 text-sm leading-none mb-1.5">{{ $tawaran->nama_penawar }}</p>
                                    <div class="flex items-center gap-2">
                                        <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-tighter">
                                            {{ $tawaran->created_at->translatedFormat('d M Y - H:i') }}
                                        </p>
                                        <span class="text-[10px] text-slate-300">•</span>
                                        <p class="text-[10px] font-medium text-slate-400 uppercase italic">
                                            {{ $tawaran->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="text-right flex items-center gap-4">
                                <div class="mr-2">
                                    <p class="text-[9px] font-black text-slate-400 uppercase leading-none">Tawaran</p>
                                    <p class="font-black text-indigo-600 italic">Rp {{ number_format($tawaran->nominal_tawaran, 0, ',', '.') }}</p>
                                </div>

                                @php
                                    $nomor = $tawaran->whatsapp;
                                    $nomor = preg_replace('/[^0-9]/', '', $nomor);
                                    if (str_starts_with($nomor, '0')) {
                                        $nomor = '62' . substr($nomor, 1);
                                    }
                                    $pesanWA = "Halo " . $tawaran->nama_penawar . ", kami dari tim Asset Vault. Anda memberikan penawaran tertinggi untuk aset: *" . $barang->nama_barang . "*. Apakah Anda ingin melanjutkan proses penebusan?";
                                @endphp
                                <a href="https://wa.me/{{ $nomor }}?text={{ urlencode($pesanWA) }}"
                                target="_blank"
                                class="p-3 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl shadow-lg shadow-emerald-100 transition-all">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.319 1.592 5.548 0 10.058-4.51 10.061-10.062 0-2.696-1.046-5.223-2.947-7.126s-4.438-2.945-7.128-2.945c-5.549 0-10.059 4.51-10.061 10.062-.001 2.032.547 3.541 1.595 5.319l-.994 3.605 3.675-.965zM17.367 14.38c-.327-.164-1.938-.957-2.239-1.067-.301-.11-.52-.164-.739.164-.219.329-.848 1.067-1.04 1.286-.192.219-.383.247-.71.082-.327-.164-1.382-.509-2.631-1.623-.972-.867-1.628-1.938-1.819-2.265-.191-.328-.02-.506.143-.669.147-.147.327-.383.492-.575.164-.192.219-.328.328-.547.11-.219.055-.411-.027-.575-.082-.164-.739-1.78-.328-.547.11-.219.055-.411-.027-.575-.082-.164-.739-1.78-1.013-2.437-.267-.638-.539-.551-.739-.561-.19-.01-.41-.01-.629-.01s-.574.082-.875.411c-.301.328-1.148 1.123-1.148 2.738 0 1.616 1.175 3.177 1.339 3.396.164.219 2.312 3.531 5.599 4.951.781.338 1.391.539 1.866.69.785.249 1.498.214 2.061.129.628-.095 1.938-.793 2.211-1.56.273-.767.273-1.423.192-1.56-.081-.137-.301-.219-.628-.383z"/></svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 bg-slate-50 rounded-[2rem] border border-dashed border-slate-200">
                            <p class="text-slate-400 font-bold text-xs uppercase italic">Belum ada penawaran publik</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Template Kwitansi -->
    <div class="printable-receipt p-10 border-[15px] border-double border-slate-900">
        <h1 class="text-center text-5xl font-black mb-10 tracking-tighter italic">ASSET VAULT RECEIPT</h1>
        <div class="space-y-8 text-2xl">
            <div class="flex justify-between border-b-4 border-slate-900 pb-4"><span>Nama Tenant:</span><span class="font-black">{{ $barang->tenant->nama_tenant }}</span></div>
            <div class="flex justify-between border-b-4 border-slate-900 pb-4"><span>Nama Barang:</span><span class="font-black">{{ $barang->nama_barang }}</span></div>

            {{-- REVISI: TAMBAHKAN KATEGORI DI KWITANSI --}}
            <div class="flex justify-between border-b-4 border-slate-900 pb-4"><span>Kategori Aset:</span><span class="font-black uppercase">{{ $barang->kategori ?? '-' }}</span></div>

            <div class="flex justify-between border-b-4 border-slate-900 pb-4"><span>Status Akhir:</span><span class="font-black uppercase" x-text="statusPilihan"></span></div>
            <div x-show="statusPilihan === 'lelang' || statusPilihan === 'terjual'" class="flex justify-between border-b-4 border-slate-900 pb-4"><span>Nominal Transaksi:</span><span class="font-black">Rp {{ number_format($barang->harga_lelang, 0, ',', '.') }}</span></div>
            <div class="flex justify-between border-b-4 border-slate-900 pb-4"><span>Penerima/Pembeli:</span><span class="font-black" x-text="'{{ $barang->pembeli }}' || '....................'"></span></div>
        </div>
        <div class="mt-40 flex justify-between px-20">
            <div class="text-center text-xl italic font-bold">Petugas Asset Vault<br><br><br><br>( ................................ )</div>
            <div class="text-center text-xl italic font-bold">Penerima Barang<br><br><br><br>( ................................ )</div>
        </div>
    </div>
</div>
@endsection
