@extends('layouts.admin')

@section('title', 'Daftar Tenant - Asset Management')

@section('content')
{{-- 1. Pastikan Alpine.js terload. Jika sudah ada di layouts.admin, baris ini bisa dihapus --}}
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<div class="max-w-7xl mx-auto px-4 py-8" x-data="{ search: '' }">
    <!-- Header -->
    <div class="flex justify-between items-end mb-10">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">
                Asset<span class="text-indigo-600 italic">Vault</span>
            </h1>
            <p class="text-slate-500 font-medium uppercase tracking-widest text-xs mt-2">Pilih Tenant untuk Mengelola Aset</p>
        </div>

        <!-- Tombol Cetak dipindah ke sini agar sejajar ke kanan -->
        <a href="{{ route('admin.barang-lelang.print-recap', request()->all()) }}"
            target="_blank"
            class="hidden md:flex items-center gap-2 bg-slate-900 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-wider hover:bg-black transition-all shadow-lg shadow-slate-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak Rekap Aset
        </a>
    </div>

    <!-- Toggle View & Search -->
    <div class="flex flex-col md:flex-row gap-6 mb-8 items-center justify-between">
        <!-- Switcher -->
        <div class="flex bg-slate-100 p-1 rounded-2xl w-fit">
            <a href="{{ route('admin.barang-lelang.index') }}" class="px-6 py-2 rounded-xl font-bold text-sm bg-white shadow-sm text-indigo-600">
                Berdasarkan Tenant
            </a>
            <a href="{{ route('admin.barang-lelang.all') }}" class="px-6 py-2 rounded-xl font-bold text-sm text-slate-500 hover:text-slate-700">
                Semua Barang
            </a>
        </div>

        <!-- Search Bar -->
        <div class="relative w-full md:w-96">
            <input type="text" x-model.trim="search" placeholder="Cari nama tenant..."
                class="w-full bg-white border border-slate-200 pl-12 pr-4 py-3 rounded-2xl shadow-sm focus:ring-2 focus:ring-indigo-500 outline-none transition-all font-semibold">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>

    <!-- Tenant Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($tenants as $tenant)
        {{-- Kita gunakan data-attribute untuk menyimpan nama tenant agar aman dari karakter petik --}}
        <a href="{{ route('admin.barang-lelang.tenant', $tenant->id) }}"
           data-nama="{{ strtolower($tenant->nama_tenant) }}"
           x-show="search === '' || $el.getAttribute('data-nama').includes(search.toLowerCase())"
           class="group bg-white border border-slate-200 p-6 rounded-[2.5rem] hover:border-indigo-500 hover:shadow-xl hover:shadow-indigo-100 transition-all duration-300 flex items-center gap-5">

            <div class="w-16 h-16 bg-slate-900 text-white rounded-2xl flex items-center justify-center text-2xl font-black group-hover:bg-indigo-600 transition-colors">
                {{ substr($tenant->nama_tenant, 0, 1) }}
            </div>

            <div class="flex-1">
                <h3 class="text-xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $tenant->nama_tenant }}</h3>
                {{-- Gunakan default 0 jika count kosong --}}
                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider">{{ $tenant->barang_lelangs_count ?? 0 }} Items</p>
            </div>

            <div class="text-slate-300 group-hover:text-indigo-500 transition-colors">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
