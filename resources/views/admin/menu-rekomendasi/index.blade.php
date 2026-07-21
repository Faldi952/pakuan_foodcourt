@extends('layouts.admin')

@section('title', 'Menu Rekomendasi')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div>
            <h1>Master Menu Rekomendasi</h1>
            <p>Galeri ide dan referensi menu dari tenant yang pernah bergabung.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.menu-rekomendasi.create') }}" class="btn-primary font-black uppercase tracking-widest">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Suggestion
            </a>
        </div>
    </div>

    <!-- BREADCRUMB -->
    <div class="mb-6 px-1 flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-muted">
        <span class="opacity-50">Dashboards</span>
        <svg class="w-3 h-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-main">Menu Rekomendasi</span>
    </div>

    <!-- ALERT -->
    @if(session('success'))
    <div class="alert alert-success mb-6">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
    @endif

    <!-- SEARCH PANEL -->
    <div class="card-3d p-4 mb-8">
        <form method="GET" action="{{ route('admin.menu-rekomendasi.index') }}">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama menu atau asal tenant..."
                           class="input-3d pl-10">
                    <svg class="w-5 h-5 text-muted absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div class="flex gap-2 min-w-[200px]">
                    <button type="submit" class="flex-1 btn-primary justify-center font-black uppercase tracking-widest">
                        Cari
                    </button>
                    <a href="{{ route('admin.menu-rekomendasi.index') }}" class="btn-secondary justify-center font-black uppercase tracking-widest">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- MAIN TABLE -->
    <div class="card-3d p-4 overflow-hidden">
        <table class="table-3d">
            <thead>
                <tr>
                    <th class="w-12 text-center">No</th>
                    <th>Visual</th>
                    <th>Nama Menu</th>
                    <th>Asal Tenant</th>
                    <th class="text-right">Estimasi Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $menu)
                <tr>
                    <td class="text-center font-mono opacity-50">{{ $loop->iteration }}</td>
                    <td class="w-20">
                        <div class="w-14 h-14 rounded-xl overflow-hidden glass-card p-0.5 border-none shadow-xl">
                            @if($menu->foto_menu_path)
                                <img src="{{ asset('storage/' . $menu->foto_menu_path) }}" alt="Menu" class="w-full h-full object-cover">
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
                    </td>
                    <td>
                        <div class="font-bold text-accent uppercase tracking-widest text-[11px] italic">{{ $menu->asal_tenant_nama ?? 'Manual Input' }}</div>
                        <div class="text-[9px] text-muted opacity-50 uppercase mt-0.5">TEREKAM PADA {{ $menu->created_at->format('d M Y') }}</div>
                    </td>
                    <td class="text-right">
                        <div class="text-sm font-black text-main">Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}</div>
                    </td>
                    <td class="text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.menu-rekomendasi.edit', $menu) }}" class="icon-btn icon-btn-blue" title="Edit">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                            <form action="{{ route('admin.menu-rekomendasi.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus rekomendasi menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-20 text-muted italic opacity-50 uppercase font-black text-xs tracking-widest">
                        Belum ada data menu rekomendasi yang terekam.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    <footer class="mt-12 text-center text-muted text-[10px] font-black uppercase tracking-[0.3em] opacity-40 pt-10 border-t border-main">
        PAKUAN FOOD COURT • MENU SUGGESTIONS • {{ date('Y') }}
    </footer>
</div>
@endsection
