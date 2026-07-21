@extends('layouts.admin')

@section('title', 'Master Nama Surat')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Master Nama Surat</h1>
            <p class="text-sm text-slate-500">Kelola kategori surat untuk sistem.</p>
        </div>

        <!-- Tombol Tambah yang Memicu Modal -->
        <button onclick="toggleModal('modal-tambah')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition-all shadow-lg shadow-indigo-200 flex items-center gap-2 active:scale-95">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
            Tambah Nama Surat
        </button>
    </div>

    <!-- Table Card -->
    <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-3xl shadow-xl overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100">
                    <th class="px-6 py-4 text-xs uppercase font-bold text-slate-500 tracking-widest w-20">No</th>
                    <th class="px-6 py-4 text-xs uppercase font-bold text-slate-500 tracking-widest">Nama Surat</th>
                    <th class="px-6 py-4 text-xs uppercase font-bold text-slate-500 tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($jenisSurat as $index => $item)
                <tr class="hover:bg-white/50 transition-colors">
                    <td class="px-6 py-4 text-sm text-slate-500">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-slate-700">{{ $item->nama_surat }}</td>
                    <td class="px-6 py-4 text-center">
                        <form action="{{ route('admin.jenis-surat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus nama surat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-500 hover:bg-rose-50 p-2 rounded-xl transition-all">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-12 text-center text-slate-400 italic">Data masih kosong.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL FORM TAMBAH -->
<div id="modal-tambah" class="fixed inset-0 z-[60] flex items-center justify-center hidden">
    <!-- Overlay Backdrop -->
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="toggleModal('modal-tambah')"></div>

    <!-- Modal Content -->
    <div class="relative bg-white w-full max-w-md m-4 rounded-3xl shadow-2xl border border-white/50 overflow-hidden transform transition-all">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-xl font-black text-slate-800">Tambah Nama Surat</h3>
            <p class="text-xs text-slate-500">Input nama kategori surat baru ke database.</p>
        </div>

        <form action="{{ route('admin.jenis-surat.store') }}" method="POST" class="p-6">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Surat</label>
                <input type="text" name="nama_surat"
                    class="w-full rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all"
                    placeholder="Contoh: Surat Peringatan 1" required autofocus>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="toggleModal('modal-tambah')" class="flex-1 px-4 py-3 bg-slate-100 text-slate-600 font-bold rounded-2xl hover:bg-slate-200 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-4 py-3 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
</script>
@endsection
