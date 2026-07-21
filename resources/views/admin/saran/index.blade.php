@extends('layouts.admin')

@section('title', 'Daftar Saran & Kritik')

@section('content')

{{-- CSS KHUSUS HALAMAN INI --}}
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 10px 40px -10px rgba(0,0,0,0.05);
    }
</style>

<div class="space-y-6">

    <!-- HEADER STATS SEDERHANA -->
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Feedback Pengunjung</h2>
            <p class="text-slate-500 text-sm">Masukan dari website landing page</p>
        </div>
        <div class="glass-card px-4 py-2 rounded-xl flex items-center gap-2 text-indigo-600 font-bold shadow-sm">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
            <span>Total: {{ $items->total() }}</span>
        </div>
    </div>

    <!-- TABEL UTAMA -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-indigo-50/50 border-b border-indigo-100/50 text-indigo-900 uppercase text-xs font-bold tracking-wider">
                        <th class="px-6 py-4 text-center w-16">No</th>
                        <th class="px-6 py-4 w-48">Tanggal</th>
                        <th class="px-6 py-4 w-56">Nama</th>
                        <th class="px-6 py-4">Saran & Kritik</th>
                        <th class="px-6 py-4 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $key => $item)
                    <tr class="hover:bg-white/40 transition-colors duration-200">

                        <!-- 1. NO -->
                        <td class="px-6 py-4 text-center text-slate-500 font-medium">
                            {{ $items->firstItem() + $key }}
                        </td>

                        <!-- 2. TANGGAL -->
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-slate-700 font-bold text-sm">
                                    {{ $item->created_at->format('d M Y') }}
                                </span>
                                <span class="text-slate-400 text-xs">
                                    {{ $item->created_at->format('H:i') }} WIB
                                </span>
                            </div>
                        </td>

                        <!-- 3. NAMA -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold border border-indigo-200">
                                    {{ substr($item->nama ?? 'A', 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-slate-800 font-semibold text-sm">{{ $item->nama ?? 'Anonim' }}</p>
                                    @if($item->no_hp)
                                        <a href="https://wa.me/{{ $item->no_hp }}" target="_blank" class="text-[10px] text-green-600 bg-green-50 px-1.5 py-0.5 rounded border border-green-100 hover:bg-green-100 transition">
                                            WhatsApp
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- 4. SARAN & KRITIK (Dibatasi tampilannya) -->
                        <td class="px-6 py-4">
                            <div class="relative">
                                <p class="text-slate-600 text-sm leading-relaxed line-clamp-2">
                                    "{{ $item->pesan }}"
                                </p>
                                {{-- Jika pesan panjang, muncul tombol Lihat Detail --}}
                                @if(strlen($item->pesan) > 80)
                                    <button onclick="openModal('{{ $item->nama }}', '{{ $item->created_at->format('d M Y') }}', `{{ $item->pesan }}`)"
                                        class="text-indigo-600 text-xs font-bold hover:underline mt-1 focus:outline-none flex items-center gap-1">
                                        Lihat Detail <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                @endif
                            </div>
                        </td>

                        <!-- 5. AKSI -->
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('admin.saran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus saran ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg text-rose-500 hover:bg-rose-50 hover:text-rose-700 transition-all" title="Hapus">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                                </div>
                                <span class="font-medium">Belum ada saran & kritik masuk.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $items->links() }}
        </div>
    </div>
</div>

<!-- === MODAL POPUP (Untuk Pesan Panjang) === -->
<div id="detailModal" class="fixed inset-0 z-[60] hidden">
    <!-- Backdrop Blur -->
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>

    <!-- Modal Content -->
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg relative z-10 transform transition-all scale-95 opacity-0" id="modalContent">

            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 rounded-t-2xl">
                <div>
                    <h3 class="text-lg font-bold text-slate-800" id="modalNama">Nama Pengirim</h3>
                    <p class="text-xs text-slate-500" id="modalTanggal">Tanggal</p>
                </div>
                <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-200 text-slate-400 hover:text-rose-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="p-6 max-h-[70vh] overflow-y-auto">
                <div class="bg-indigo-50 p-5 rounded-xl border border-indigo-100/50 relative">
                    <!-- Icon Quote -->
                    <svg class="w-8 h-8 text-indigo-200 absolute -top-3 -left-3 bg-indigo-50 rounded-full" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.0547 15.592 14.4795 17.5373 14.4795H19.017C19.6644 14.4795 20.017 13.7801 19.6053 13.2758C18.4239 11.8281 18.017 9.87059 18.017 7.51706V3H21.017V7.51706C21.017 10.966 21.6521 13.9114 23.3619 16.2736C23.7508 16.8109 23.3678 17.561 22.7058 17.561H21.017C19.9691 17.561 19.017 18.2323 19.017 19.1915V21H14.017ZM5 21L5 18C5 16.0547 6.57523 14.4795 8.52051 14.4795H10C10.6474 14.4795 11 13.7801 10.5883 13.2758C9.40685 11.8281 9 9.87059 9 7.51706V3H12V7.51706C12 10.966 12.6351 13.9114 14.3449 16.2736C14.7338 16.8109 14.3508 17.561 13.6888 17.561H12C10.9521 17.561 10 18.2323 10 19.1915V21H5Z"></path></svg>

                    <p class="text-slate-700 leading-relaxed whitespace-pre-line text-sm mt-2" id="modalPesan"></p>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
                <button onclick="closeModal()" class="px-5 py-2 bg-slate-800 text-white font-bold text-sm rounded-lg hover:bg-slate-700 transition-colors shadow-lg shadow-slate-300/50">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT UNTUK MODAL --}}
<script>
    const modal = document.getElementById('detailModal');
    const modalContent = document.getElementById('modalContent');
    const body = document.body;

    function openModal(nama, tanggal, pesan) {
        // Isi data ke modal
        document.getElementById('modalNama').innerText = nama;
        document.getElementById('modalTanggal').innerText = tanggal;
        document.getElementById('modalPesan').innerText = pesan;

        // Tampilkan modal
        modal.classList.remove('hidden');
        body.style.overflow = 'hidden'; // Stop scroll belakang

        // Animasi masuk
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeModal() {
        // Animasi keluar
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
            body.style.overflow = 'auto'; // Enable scroll
        }, 300);
    }

    // Tutup jika tekan tombol ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape" && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
</script>

@endsection
