@extends('layouts.admin')

@section('title', 'Vault Tenant - ' . $tenant->nama_tenant)

@section('content')
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
    .compact-card { transition: all 0.3s ease; border: 1px solid #e2e8f0; }
    .compact-card:hover { transform: translateY(-4px); border-color: #6366f1; box-shadow: 0 10px 20px -5px rgba(0,0,0,0.05); }
    [x-cloak] { display: none !important; }
</style>

<div class="max-w-[1400px] mx-auto px-4 py-8"
     x-data="{
        showAddForm: false,
        showEditForm: false,
        capturedImage: null,
        kelayakan: 85,
        isUploading: false,
        uploadStatus: 'MENGIRIM...',

        // Data untuk Edit (Ditambah field kategori)
        editData: { id: '', nama: '', kategori: '', spek: '', baru: '', second: '', kelayakan: 85 },

        async compressImage(imgSource) {
            return new Promise((resolve) => {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    const MAX_WIDTH = 1024;
                    let width = img.width;
                    let height = img.height;
                    if (width > MAX_WIDTH) {
                        height *= MAX_WIDTH / width;
                        width = MAX_WIDTH;
                    }
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);
                    resolve(canvas.toDataURL('image/jpeg', 0.7));
                };
                img.src = imgSource;
            });
        },

        async handleFileUpload(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.uploadStatus = 'MEMPROSES...';
            const reader = new FileReader();
            reader.onload = async (e) => {
                this.capturedImage = await this.compressImage(e.target.result);
            };
            reader.readAsDataURL(file);
        },

        // Buka Modal Edit (Mapping field kategori)
        openEdit(barang) {
            this.editData = {
                id: barang.id,
                nama: barang.nama_barang,
                kategori: barang.kategori || '',
                spek: barang.spesifikasi,
                baru: barang.harga_baru,
                second: barang.harga_second,
                kelayakan: barang.kelayakan
            };
            this.capturedImage = null;
            this.showEditForm = true;
            document.body.style.overflow = 'hidden';
        },

        closeForms() {
            this.showAddForm = false;
            this.showEditForm = false;
            this.capturedImage = null;
            this.isUploading = false;
            document.body.style.overflow = 'auto';
        }
     }">

    {{-- HEADER --}}
    <div class="flex justify-between items-center bg-white p-6 rounded-[2.5rem] shadow-sm mb-8 border border-slate-200">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.barang-lelang.index') }}" class="p-2 hover:bg-slate-100 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $tenant->nama_tenant }}</h1>
        </div>
        <button @click="showAddForm = true; document.body.style.overflow = 'hidden';" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold text-xs shadow-lg hover:bg-indigo-700 transition-all active:scale-95">
            + TAMBAH ASET
        </button>
    </div>

    {{-- GRID BARANG --}}
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
        @foreach($tenant->barangLelangs as $barang)
        <div class="compact-card bg-white rounded-[2rem] overflow-hidden relative group border border-slate-200 shadow-sm">
            <div class="absolute top-2 right-2 z-20 flex gap-1.5">
                <button @click="openEdit({{ json_encode($barang) }})" class="p-2.5 bg-white/90 backdrop-blur shadow-sm rounded-xl text-amber-500 hover:bg-amber-500 hover:text-white transition-all">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                </button>
                <form action="{{ route('admin.barang-lelang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Hapus aset ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2.5 bg-white/90 backdrop-blur shadow-sm rounded-xl text-rose-500 hover:bg-rose-500 hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </form>
            </div>

            <a href="{{ route('admin.barang-lelang.edit-item', $barang->id) }}" class="block">
                <img src="{{ asset('storage/' . $barang->foto) }}" class="aspect-square w-full object-cover">
                <div class="p-4">
                    {{-- Menampilkan Kategori --}}
                    @if($barang->kategori)
                    <span class="text-[9px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-md font-bold uppercase mb-1 inline-block">{{ $barang->kategori }}</span>
                    @endif
                    <h4 class="font-bold text-sm truncate text-slate-800">{{ $barang->nama_barang }}</h4>
                    <p class="text-indigo-600 font-extrabold text-xs mt-1">Rp {{ number_format($barang->harga_second, 0, ',', '.') }}</p>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    {{-- MODAL TAMBAH --}}
    <template x-if="showAddForm">
        <div class="fixed inset-0 z-[100] flex items-end md:items-center justify-center bg-slate-900/60 backdrop-blur-sm p-0 md:p-4">
            <div class="relative bg-white w-full max-w-lg rounded-t-[2.5rem] md:rounded-[2.5rem] flex flex-col max-h-[95vh] overflow-hidden shadow-2xl">
                <div class="p-6 border-b flex justify-between items-center">
                    <h3 class="text-xl font-black italic">Registrasi <span class="text-indigo-600">Aset Baru</span></h3>
                    <button @click="closeForms()" class="p-2 bg-slate-100 rounded-full text-slate-500 hover:bg-slate-200">&times;</button>
                </div>

                <div class="flex-1 overflow-y-auto p-8">
                    <form action="{{ route('admin.barang-lelang.store') }}" method="POST" @submit="isUploading = true">
                        @csrf
                        <input type="hidden" name="tenant_id" value="{{ $tenant->id }}">

                        <div class="space-y-4">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">1. Foto Barang (Wajib)</label>
                            <div class="relative aspect-video bg-slate-100 rounded-[2rem] border-2 border-dashed border-slate-300 flex items-center justify-center overflow-hidden">
                                <template x-if="!capturedImage">
                                    <div class="flex gap-6">
                                        <label class="flex flex-col items-center gap-2 cursor-pointer group">
                                            <div class="w-16 h-16 bg-white rounded-2xl shadow-md flex items-center justify-center text-indigo-600 border border-slate-100 group-active:scale-90 transition-transform">
                                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            </div>
                                            <span class="text-[9px] font-black uppercase tracking-tighter">Kamera</span>
                                            <input type="file" accept="image/*" capture="environment" class="hidden" @change="handleFileUpload($event)">
                                        </label>
                                        <label class="flex flex-col items-center gap-2 cursor-pointer group">
                                            <div class="w-16 h-16 bg-white rounded-2xl shadow-md flex items-center justify-center text-emerald-600 border border-slate-100 group-active:scale-90 transition-transform">
                                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                            <span class="text-[9px] font-black uppercase tracking-tighter">Galeri</span>
                                            <input type="file" accept="image/*" class="hidden" @change="handleFileUpload($event)">
                                        </label>
                                    </div>
                                </template>
                                <template x-if="capturedImage">
                                    <div class="w-full h-full relative">
                                        <img :src="capturedImage" class="w-full h-full object-cover">
                                        <button type="button" @click="capturedImage = null" class="absolute top-3 right-3 bg-rose-500 text-white p-2.5 rounded-2xl text-[10px] font-bold shadow-xl">GANTI</button>
                                    </div>
                                </template>
                            </div>
                            <input type="hidden" name="foto_base64" :value="capturedImage">
                        </div>

                        <div class="space-y-4">
                            <input type="text" name="nama_barang" placeholder="Nama Barang" required class="w-full bg-slate-50 border-none p-4 rounded-2xl font-bold focus:ring-2 focus:ring-indigo-500">

                            {{-- REVISI: INPUT KATEGORI TEXT --}}
                            <input type="text" name="kategori" placeholder="Kategori (Contoh: Elektronik, Alat Dapur)" required class="w-full bg-slate-50 border-none p-4 rounded-2xl font-bold focus:ring-2 focus:ring-indigo-500 text-sm">

                            <textarea name="spesifikasi" placeholder="Spesifikasi lengkap..." rows="2" class="w-full bg-slate-50 border-none p-4 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="number" name="harga_baru" placeholder="Harga Baru" required class="bg-slate-50 border-none p-4 rounded-2xl text-xs font-bold">
                                <input type="number" name="harga_second" placeholder="Harga Second" required class="bg-indigo-50 border-none p-4 rounded-2xl text-xs font-bold text-indigo-600">
                            </div>
                        </div>

                        <div class="p-6 bg-slate-50 rounded-[2rem] space-y-4 border border-slate-100">
                            <div class="flex justify-between text-[10px] font-black uppercase">
                                <span>Kondisi Fisik</span>
                                <span class="text-indigo-600" x-text="kelayakan + '%'"></span>
                            </div>
                            <input type="range" name="kelayakan" x-model="kelayakan" min="0" max="100" class="w-full accent-indigo-600">
                        </div>

                        <button type="submit" :disabled="isUploading || !capturedImage" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black shadow-xl active:scale-95 disabled:bg-slate-400 transition-all">
                            <span x-show="!isUploading">MASUKKAN KE VAULT</span>
                            <span x-show="isUploading" x-text="uploadStatus"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </template>

    {{-- MODAL EDIT --}}
    <template x-if="showEditForm">
        <div class="fixed inset-0 z-[100] flex items-end md:items-center justify-center bg-slate-900/60 backdrop-blur-sm p-0 md:p-4">
            <div class="relative bg-white w-full max-w-lg rounded-t-[2.5rem] md:rounded-[2.5rem] flex flex-col max-h-[95vh] overflow-hidden shadow-2xl border border-slate-100">
                <div class="p-6 border-b flex justify-between items-center bg-white/80 backdrop-blur">
                    <h3 class="text-xl font-black italic">Edit <span class="text-amber-500">Data Aset</span></h3>
                    <button @click="closeForms()" class="p-2 bg-slate-100 rounded-full text-slate-500 hover:bg-slate-200 transition-colors">&times;</button>
                </div>

                <div class="flex-1 overflow-y-auto p-8">
                    <form :action="'{{ url('admin/barang-lelang') }}/' + editData.id" method="POST" @submit="isUploading = true">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Ganti Foto (Opsional)</label>
                            <div class="relative aspect-video bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200 flex items-center justify-center overflow-hidden">
                                <template x-if="!capturedImage">
                                    <div class="flex gap-4">
                                        <label class="flex flex-col items-center gap-2 cursor-pointer group">
                                            <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center text-amber-500 border border-slate-100">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                                            </div>
                                            <input type="file" accept="image/*" capture="environment" class="hidden" @change="handleFileUpload($event)">
                                        </label>
                                        <label class="flex flex-col items-center gap-2 cursor-pointer group">
                                            <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center text-emerald-500 border border-slate-100">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                            <input type="file" accept="image/*" class="hidden" @change="handleFileUpload($event)">
                                        </label>
                                    </div>
                                </template>
                                <template x-if="capturedImage">
                                    <div class="w-full h-full relative">
                                        <img :src="capturedImage" class="w-full h-full object-cover">
                                        <button type="button" @click="capturedImage = null" class="absolute top-3 right-3 bg-rose-500 text-white p-2 rounded-xl text-[10px] font-bold shadow-lg">BATAL</button>
                                    </div>
                                </template>
                            </div>
                            <input type="hidden" name="foto_base64" :value="capturedImage">
                        </div>

                        <div class="space-y-4 mt-6">
                            <input type="text" name="nama_barang" x-model="editData.nama" required class="w-full bg-slate-50 border-none p-4 rounded-2xl font-bold">

                            {{-- REVISI: INPUT KATEGORI TEXT EDIT --}}
                            <input type="text" name="kategori" x-model="editData.kategori" placeholder="Kategori" required class="w-full bg-slate-50 border-none p-4 rounded-2xl font-bold text-sm">

                            <textarea name="spesifikasi" x-model="editData.spek" rows="2" class="w-full bg-slate-50 border-none p-4 rounded-2xl text-sm"></textarea>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="number" name="harga_baru" x-model="editData.baru" required class="bg-slate-50 border-none p-4 rounded-2xl text-xs font-bold">
                                <input type="number" name="harga_second" x-model="editData.second" required class="bg-amber-50 border-none p-4 rounded-2xl text-xs font-bold text-amber-600">
                            </div>
                        </div>

                        <div class="p-6 bg-slate-50 rounded-[2rem] mt-4 space-y-4 border border-slate-100">
                            <div class="flex justify-between text-[10px] font-black uppercase">
                                <span>Update Kondisi</span>
                                <span class="text-amber-600" x-text="editData.kelayakan + '%'"></span>
                            </div>
                            <input type="range" name="kelayakan" x-model="editData.kelayakan" min="0" max="100" class="w-full accent-amber-500">
                        </div>

                        <button type="submit" :disabled="isUploading" class="w-full bg-amber-500 text-white py-5 rounded-2xl font-black shadow-xl mt-6 active:scale-95 disabled:bg-slate-400 transition-all">
                            <span x-show="!isUploading">SIMPAN PERUBAHAN</span>
                            <span x-show="isUploading">MENGIRIM...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </template>

</div>
@endsection
