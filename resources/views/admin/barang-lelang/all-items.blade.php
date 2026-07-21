@extends('layouts.admin')

@section('title', 'Semua Aset - Asset Management')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">
            Asset<span class="text-indigo-600 italic">Vault</span>
        </h1>
        <p class="text-slate-500 font-medium uppercase tracking-widest text-xs mt-2">Monitoring Seluruh Aset Tenant</p>
    </div>

    <!-- Toggle View & Filter -->
    <div class="mb-8 space-y-6">
        <!-- Switcher -->
        <div class="flex bg-slate-100 p-1 rounded-2xl w-fit">
            <a href="{{ route('admin.barang-lelang.index') }}" class="px-6 py-2 rounded-xl font-bold text-sm text-slate-500 hover:text-slate-700">
                Berdasarkan Tenant
            </a>
            <a href="{{ route('admin.barang-lelang.all') }}" class="px-6 py-2 rounded-xl font-bold text-sm bg-white shadow-sm text-indigo-600">
                Semua Barang
            </a>
        </div>

        <!-- Filter Form -->
        <form action="{{ route('admin.barang-lelang.all') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang..."
                    class="w-full bg-slate-50 border-none pl-10 pr-4 py-3 rounded-xl focus:ring-2 focus:ring-indigo-500 text-sm font-medium">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <select name="tenant_id" class="bg-slate-50 border-none px-4 py-3 rounded-xl focus:ring-2 focus:ring-indigo-500 text-sm font-medium">
                <option value="">Semua Tenant</option>
                @foreach($tenants as $t)
                    <option value="{{ $t->id }}" {{ request('tenant_id') == $t->id ? 'selected' : '' }}>{{ $t->nama_tenant }}</option>
                @endforeach
            </select>

            <select name="status" class="bg-slate-50 border-none px-4 py-3 rounded-xl focus:ring-2 focus:ring-indigo-500 text-sm font-medium">
                <option value="">Semua Status</option>
                <option value="lelang" {{ request('status') == 'lelang' ? 'selected' : '' }}>Lelang</option>
                <option value="terjual" {{ request('status') == 'terjual' ? 'selected' : '' }}>Terjual</option>
                <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-bold rounded-xl hover:bg-indigo-600 transition-colors">Filter</button>
                <a href="{{ route('admin.barang-lelang.all') }}" class="px-4 py-3 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Goods Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($barangs as $barang)
        <div class="group bg-white border border-slate-200 rounded-[2rem] overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="relative h-44 bg-slate-100">
                @if($barang->foto)
                    <img src="{{ asset('storage/' . $barang->foto) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                @endif
                <div class="absolute top-3 left-3">
                    @php
                        $statusClasses = [
                            'lelang' => 'bg-indigo-600',
                            'terjual' => 'bg-emerald-500',
                            'dikembalikan' => 'bg-rose-500'
                        ];
                        $bgColor = $statusClasses[$barang->status] ?? 'bg-slate-400';
                    @endphp
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest text-white {{ $bgColor }} shadow-lg">
                        {{ $barang->status ?? 'Pending' }}
                    </span>
                </div>
            </div>
            <div class="p-5">
                <p class="text-[10px] font-bold text-indigo-600 uppercase mb-1">{{ $barang->tenant->nama_tenant }}</p>
                <h3 class="font-bold text-slate-800 mb-4 truncate">{{ $barang->nama_barang }}</h3>
                <a href="{{ route('admin.barang-lelang.edit-item', $barang->id) }}" class="block w-full text-center py-2.5 bg-slate-50 text-slate-600 font-bold rounded-xl group-hover:bg-indigo-600 group-hover:text-white transition-all">
                    Lihat Detail
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center text-slate-400 font-medium">Barang tidak ditemukan.</div>
        @endforelse
    </div>

    <div class="mt-10">{{ $barangs->links() }}</div>
</div>
@endsection
