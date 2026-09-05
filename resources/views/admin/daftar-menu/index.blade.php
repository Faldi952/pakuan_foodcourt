@extends('layouts.admin')

@section('title', 'Daftar Menu')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div>
            <h1>Katalog Menu Food Court</h1>
            <p>Daftar lengkap menu dari seluruh tenant yang aktif.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="badge badge-purple px-4 py-2 italic font-black uppercase tracking-widest">{{ count($menus) }} Menu Terdaftar</span>
        </div>
    </div>

    <!-- BREADCRUMB -->
    <div class="mb-6 px-1 flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-muted">
        <span class="opacity-50">Dashboards</span>
        <svg class="w-3 h-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-main">Daftar Menu</span>
    </div>

    <!-- SEARCH PANEL -->
    <div class="card-3d p-4 mb-8">
        <form method="GET" action="{{ route('admin.daftar-menu.index') }}">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama menu, tenant, atau kategori..."
                           class="input-3d pl-10">
                    <svg class="w-5 h-5 text-muted absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div class="flex gap-2 min-w-[200px]">
                    <button type="submit" class="flex-1 btn-primary justify-center font-black uppercase tracking-widest">
                        Cari
                    </button>
                    <a href="{{ route('admin.daftar-menu.index') }}" class="btn-secondary justify-center font-black uppercase tracking-widest">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- TAMPILAN KHUSUS HP (MODERN CARDS) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($menus as $menu)
        <div class="card-3d p-5 flex gap-5 items-center">
            <!-- Foto Menu -->
            <div class="w-24 h-24 flex-shrink-0 bg-main rounded-2xl overflow-hidden border border-main shadow-lg">
                @if($menu->foto_menu_path)
                    <img src="{{ asset('storage/' . $menu->foto_menu_path) }}" alt="Foto" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center text-muted opacity-30">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                @endif
            </div>

            <!-- Detail Menu -->
            <div class="flex-1 min-w-0">
                <h3 class="text-base font-black text-main leading-tight uppercase tracking-tight">{{ $menu->nama_menu }}</h3>
                <p class="text-[10px] text-accent font-bold mt-1 uppercase italic tracking-widest">{{ $menu->tenant->nama_tenant ?? 'Tanpa Tenant' }}</p>
                
                <div class="mt-4 flex justify-between items-end">
                    <span class="text-sm font-black text-main">Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}</span>
                    <span class="badge badge-purple text-[8px] px-2">{{ $menu->kategori_menu ?? 'General' }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="card-3d p-20 text-center text-muted border-dashed opacity-50 uppercase font-black tracking-widest text-xs">
            Data menu kosong.
        </div>
        @endforelse
    </div>

    <!-- TAMPILAN KHUSUS DESKTOP (TABEL 3D) -->
    <div class="hidden md:block card-3d p-4 overflow-hidden">
        <table class="table-3d">
            <thead>
                <tr>
                    <th class="w-12 text-center">No</th>
                    <th>Visual</th>
                    <th>Nama Menu</th>
                    <th>Tenant Information</th>
                    <th>Jenis Tenant</th>
                    <th class="text-right">Harga Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $menu)
                <tr>
                    <td class="text-center font-mono opacity-50">{{ $loop->iteration }}</td>
                    <td class="w-20">
                        <div class="w-14 h-14 rounded-xl overflow-hidden glass-card p-0.5 border-none shadow-xl group">
                            @if($menu->foto_menu_path)
                                <img src="{{ asset('storage/' . $menu->foto_menu_path) }}" alt="Menu" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all">
                            @else
                                <div class="w-full h-full bg-main flex items-center justify-center text-muted opacity-20 text-[8px]">NO IMAGE</div>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="font-black text-main uppercase tracking-tight">{{ $menu->nama_menu }}</div>
                        <div class="flex gap-2 mt-1">
                            <span class="text-[9px] font-bold text-muted uppercase">{{ $menu->jenis_menu ?? '-' }}</span>
                            <span class="text-[9px] font-black text-accent uppercase">{{ $menu->kategori_menu ?? '-' }}</span>
                        </div>
                        @if($menu->variants && $menu->variants->isNotEmpty())
                            @php
                                $ukuranItems = $menu->variants->where('tipe', '===', 'ukuran');
                                $rasaItems = $menu->variants->filter(fn($v) => $v->tipe === 'varian' || (!$v->tipe && $v->tipe !== 'addon' && $v->tipe !== 'ukuran'));
                                $toppingItems = $menu->variants->where('tipe', '===', 'addon');
                            @endphp
                            <div class="flex flex-wrap gap-1 mt-1.5">
                                @foreach($ukuranItems as $v)
                                    <span class="text-[8px] px-1.5 py-0.5 rounded bg-cyan-500/10 text-cyan-300 border border-cyan-500/20 font-mono">
                                        {{ $v->nama_varian }}: Rp {{ number_format($v->harga, 0, ',', '.') }}
                                    </span>
                                @endforeach
                                @foreach($rasaItems as $v)
                                    <span class="text-[8px] px-1.5 py-0.5 rounded bg-purple-500/10 text-purple-300 border border-purple-500/20 font-mono">
                                        {{ $v->nama_varian }}{{ $v->harga > 0 ? ': +Rp ' . number_format($v->harga, 0, ',', '.') : '' }}
                                    </span>
                                @endforeach
                                @foreach($toppingItems as $v)
                                    <span class="text-[8px] px-1.5 py-0.5 rounded bg-emerald-500/10 text-emerald-300 border border-emerald-500/20 font-mono">
                                        +{{ $v->nama_varian }}: Rp {{ number_format($v->harga, 0, ',', '.') }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td>
                        <div class="font-bold text-accent uppercase tracking-widest text-[11px] italic">{{ $menu->tenant->nama_tenant ?? '-' }}</div>
                        <div class="text-[10px] text-muted font-mono mt-0.5">KODE: {{ $menu->tenant->kode_tenant ?? '-' }}</div>
                    </td>
                    <td>
                        <span class="badge badge-purple">{{ $menu->tenant->jenisTenant->jenis_tenant ?? '-' }}</span>
                    </td>
                    <td class="text-right">
                        @if($menu->variants && $menu->variants->isNotEmpty())
                            @php
                                $ukuranForPrice = $menu->variants->where('tipe', '!=', 'addon');
                                $minH = $ukuranForPrice->isNotEmpty() ? $ukuranForPrice->min('harga') : $menu->variants->min('harga');
                                $maxH = $ukuranForPrice->isNotEmpty() ? $ukuranForPrice->max('harga') : $menu->variants->max('harga');
                            @endphp
                            <div class="text-sm font-black text-main">
                                @if($minH == $maxH)
                                    Rp {{ number_format($minH, 0, ',', '.') }}
                                @else
                                    Rp {{ number_format($minH, 0, ',', '.') }} - {{ number_format($maxH, 0, ',', '.') }}
                                @endif
                            </div>
                            <div class="text-[8px] font-bold text-accent uppercase tracking-widest">
                                {{ $ukuranForPrice->count() }} Ukuran / {{ $menu->variants->where('tipe', '===', 'addon')->count() }} Topping
                            </div>
                        @else
                            <div class="text-sm font-black text-main">Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}</div>
                            <div class="text-[8px] font-bold text-muted uppercase tracking-widest opacity-50">Nett per unit</div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer class="mt-12 text-center text-muted text-[10px] font-black uppercase tracking-[0.3em] opacity-40 pt-10 border-t border-main">
        PAKUAN FOOD COURT • DIGITAL MENU CATALOG • {{ date('Y') }}
    </footer>
</div>
@endsection
