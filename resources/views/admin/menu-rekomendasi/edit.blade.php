@extends('layouts.admin')

@section('title', 'Edit Menu Rekomendasi')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div>
            <h1>Edit Suggestion Menu</h1>
            <p>Perbarui informasi referensi menu: <span class="text-accent underline font-black">{{ $menuRekomendasi->nama_menu }}</span></p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.menu-rekomendasi.index') }}" class="btn-secondary font-black uppercase tracking-widest">
                Cancel
            </a>
        </div>
    </div>

    <!-- BREADCRUMB -->
    <div class="mb-8 px-1 flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-muted">
        <span class="opacity-50">Dashboards</span>
        <svg class="w-3 h-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="opacity-50">Menu Rekomendasi</span>
        <svg class="w-3 h-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-main">Edit Data</span>
    </div>

    <div class="max-w-4xl">
        <form action="{{ route('admin.menu-rekomendasi.update', $menuRekomendasi) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="card-3d p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Menu -->
                    <div class="col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Nama Menu</label>
                        <input type="text" name="nama_menu" class="input-3d" value="{{ $menuRekomendasi->nama_menu }}" required>
                    </div>

                    <!-- Harga -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Estimasi Harga (Rp)</label>
                        <input type="number" name="harga_menu" class="input-3d" value="{{ (int)$menuRekomendasi->harga_menu }}" required>
                    </div>

                    <!-- Asal Tenant -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Informasi Asal / Referensi</label>
                        <input type="text" name="asal_tenant_nama" class="input-3d" value="{{ $menuRekomendasi->asal_tenant_nama }}">
                    </div>

                    <!-- Jenis & Kategori -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Jenis Menu</label>
                        <input type="text" name="jenis_menu" class="input-3d" value="{{ $menuRekomendasi->jenis_menu }}">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Kategori</label>
                        <input type="text" name="kategori_menu" class="input-3d" value="{{ $menuRekomendasi->kategori_menu }}">
                    </div>

                    <!-- Foto -->
                    <div class="col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Visual / Foto Menu</label>
                        <div class="flex gap-6 items-start">
                             <div class="w-32 h-32 rounded-2xl overflow-hidden glass-card p-1 shrink-0 border-none shadow-2xl">
                                @if($menuRekomendasi->foto_menu_path)
                                    <img src="{{ asset('storage/' . $menuRekomendasi->foto_menu_path) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-main flex items-center justify-center text-muted opacity-20 text-[8px]">NO IMAGE</div>
                                @endif
                             </div>
                             <div class="flex-1 glass-card p-6 border-dashed border-main">
                                <input type="file" name="foto" class="text-xs text-muted">
                                <p class="mt-4 text-[10px] italic opacity-50 uppercase tracking-tighter leading-relaxed">
                                    Unggah foto baru untuk mengganti visual lama.<br>
                                    Format: JPG, PNG (Maks. 2MB)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Glow Divider -->
                <div class="glow-divider"></div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="submit" class="btn-primary px-12 font-black uppercase tracking-widest">Update Data</button>
                </div>
            </div>
        </form>
    </div>

</div>
@endsection
