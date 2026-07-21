@extends('layouts.admin')

@section('title', 'Tambah Menu Rekomendasi')

@section('content')
<div class="px-2 sm:px-4 pb-10">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div>
            <h1>Tambah Suggestion Menu</h1>
            <p>Input referensi menu baru ke dalam bank data rekomendasi.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.menu-rekomendasi.index') }}" class="btn-secondary font-black uppercase tracking-widest">
                Kembali
            </a>
        </div>
    </div>

    <!-- BREADCRUMB -->
    <div class="mb-8 px-1 flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-muted">
        <span class="opacity-50">Dashboards</span>
        <svg class="w-3 h-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="opacity-50">Menu Rekomendasi</span>
        <svg class="w-3 h-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-main">Tambah Baru</span>
    </div>

    <div class="max-w-4xl">
        <form action="{{ route('admin.menu-rekomendasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="card-3d p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Menu -->
                    <div class="col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Nama Menu</label>
                        <input type="text" name="nama_menu" class="input-3d" placeholder="Contoh: Nasi Goreng Spesial" required>
                    </div>

                    <!-- Harga -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Estimasi Harga (Rp)</label>
                        <input type="number" name="harga_menu" class="input-3d" placeholder="0" required>
                    </div>

                    <!-- Asal Tenant -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Informasi Asal / Referensi</label>
                        <input type="text" name="asal_tenant_nama" class="input-3d" placeholder="Contoh: Tenant A (Ex-Member)">
                    </div>

                    <!-- Jenis & Kategori -->
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Jenis Menu</label>
                        <input type="text" name="jenis_menu" class="input-3d" placeholder="Contoh: Makanan Berat">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Kategori</label>
                        <input type="text" name="kategori_menu" class="input-3d" placeholder="Contoh: Nusantara">
                    </div>

                    <!-- Foto -->
                    <div class="col-span-2">
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-2">Visual / Foto Menu</label>
                        <div class="glass-card p-4 border-dashed border-main">
                            <input type="file" name="foto" class="text-xs text-muted">
                            <p class="mt-2 text-[10px] italic opacity-50 uppercase tracking-tighter">Format: JPG, PNG, JPEG (Maks. 2MB)</p>
                        </div>
                    </div>
                </div>

                <!-- Glow Divider -->
                <div class="glow-divider"></div>

                <div class="flex justify-end gap-3 mt-8">
                    <button type="reset" class="btn-secondary px-8 font-black uppercase tracking-widest text-xs">Reset</button>
                    <button type="submit" class="btn-primary px-10 font-black uppercase tracking-widest text-xs">Simpan Recommendation</button>
                </div>
            </div>
        </form>
    </div>

</div>
@endsection
