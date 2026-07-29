@extends('layouts.admin')

@section('title', 'Riwayat Link & QR Code')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-500 to-purple-600">Riwayat Link & Magic Login</h1>
        <p class="text-gray-500 text-sm mt-1">Buat jalan pintas akses atau tautan bypass (Magic Link) otomatis tanpa password.</p>
    </div>
    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="btn-primary" style="background:#10b981; border:none; padding:10px 20px; border-radius:10px; color:white;">
        ✨ Buat Tautan Baru
    </button>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="table-3d w-full">
            <thead>
                <tr>
                    <th style="width: 25%">Deskripsi / Judul</th>
                    <th style="width: 25%">Akses Sebagai (Bypass)</th>
                    <th>Target Halaman</th>
                    <th>Status & Stats</th>
                    <th style="width: 20%; text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($links as $link)
                <tr>
                    <td data-label="Deskripsi / Judul">
                        <strong class="text-gray-800">{{ $link->title }}</strong><br>
                        <span class="text-xs text-gray-500">Dibuat: {{ $link->created_at->format('d/m/Y') }}</span>
                    </td>
                    <td data-label="Akses Sebagai">
                        @if($link->user_id)
                            <span class="badge badge-warning">👱‍♂️ {{ $link->user->name }} ({{ $link->user->role }})</span><br>
                            <span class="text-xs text-gray-500" style="font-size: 10px;">Login Otomatis</span>
                        @else
                            <span class="badge badge-success">🌐 Halaman Publik</span><br>
                            <span class="text-xs text-gray-500" style="font-size: 10px;">Akses Tanpa Login</span>
                        @endif
                    </td>
                    <td data-label="Target Halaman">
                        <div class="text-xs bg-gray-100 p-2 rounded text-gray-600 truncate max-w-xs" title="{{ $link->url_target }}">
                            {{ Str::limit($link->url_target, 40) }}
                        </div>
                    </td>
                    <td data-label="Status & Stats">
                        @if(!$link->is_active)
                            <span class="badge badge-danger">🚫 NONAKTIF</span>
                        @elseif($link->is_single_use && $link->is_used)
                            <span class="badge badge-danger">🔥 Hangus</span>
                        @else
                            <span class="badge badge-success">✅ Aktif</span>
                        @endif

                        @if($link->pin_code)
                            <span class="badge badge-warning mt-1">🔒 Ada PIN</span>
                        @endif

                        <div class="text-xs mt-1 text-gray-500 font-bold">{{ $link->used_count }}x Diklik</div>
                    </td>
                    <td data-label="Klik Aksi" style="text-align:right;">
                        <!-- Tombol Qr / Salin -->
                        <button onclick="lihatQR('{{ route('magic.login', $link->token) }}', '{{ $link->title }}')" class="btn-secondary" style="padding: 6px 10px; font-size:12px;">📱 QR & Link</button>
                        
                        <!-- Tombol Edit -->
                        <button onclick="openEditModal({{ $link->id }}, '{{ addslashes($link->title) }}', {{ $link->is_used ? 'true' : 'false' }}, '{{ $link->pin_code }}', {{ $link->is_active ? 'true' : 'false' }})" class="btn-primary" style="background:#fbbf24; padding:6px 10px; font-size:12px;">✎ Edit</button>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('admin.magic-links.destroy', $link->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Hapus link ini agar tidak berfungsi lagi?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" style="padding:6px 10px; font-size:12px;">🗑 Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500 text-sm italic">
                        Belum ada riwayat link yang dibuat. Klik tombol di atas untuk membuat.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($links->hasPages())
    <div class="p-4 border-t">
        {{ $links->links() }}
    </div>
    @endif
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="fixed inset-0 bg-black bg-opacity-60 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-lg">
        <h3 class="text-xl font-bold mb-4 text-gray-800">Buat Link Baru (Akses Cepat)</h3>
        <form action="{{ route('admin.magic-links.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Judul / Deskripsi Link</label>
                <input type="text" name="title" class="w-full border border-gray-300 px-4 py-2 rounded-lg" placeholder="Cth: Akses Khusus Kasir B untuk Invoice" required>
            </div>
            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Target Halaman Redirect</label>
                <select name="url_target" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 border text-gray-700 bg-gray-50 font-medium cursor-pointer" required>
                    <optgroup label="🌐 Halaman Publik (Tanpa Login)">
                        <option value="{{ url('/') }}">🌍 Beranda Web Utama (Layanan Informasi / Landing)</option>
                        <option value="{{ url('/proposal') }}">📄 Halaman Pengajuan Proposal & Konfirmasi Tenant</option>
                        <option value="{{ url('/sewa') }}">🏬 Halaman Cek Info Sewa & Katalog Fasilitas</option>
                        <option value="{{ url('/scan?meja=Meja_X') }}">📱 Halaman Scan Pesan Makanan (Pembeli)</option>
                    </optgroup>

                    <optgroup label="🔐 Menu Portal Karyawan & Tenant">
                        <option value="{{ url('/login') }}">Login Portal (Akses Utama)</option>
                    </optgroup>

                    <optgroup label="🛠️ Modul Admin - Tenant & Operasional">
                        <option value="{{ route('admin.dashboard') }}">Dashboard Admin</option>
                        <option value="{{ route('admin.tenant-masuk.index') }}">Manajemen Tenant Masuk</option>
                        <option value="{{ route('admin.history-tenant.index') }}">History & Riwayat Tenant</option>
                        <option value="{{ route('admin.kontrak-sewa.index') }}">Kontrak Sewa Tenant</option>
                        <option value="{{ route('admin.daftar-menu.index') }}">Daftar Menu Tenant</option>
                        <option value="{{ route('admin.monitoring-meja') }}">Monitoring Meja Pesanan & QR Code</option>
                        <option value="{{ route('admin.barang-lelang.index') }}">Barang Lelang & Event</option>
                    </optgroup>
                    
                    <optgroup label="💰 Modul Admin - Keuangan (Finance)">
                        <option value="{{ route('admin.invoice.index') }}">Invoice Tagihan</option>
                        <option value="{{ route('admin.pembayaran.index') }}">Data Pembayaran Tenant</option>
                        <option value="{{ route('admin.deposit-masuk.index') }}">Deposit Masuk</option>
                        <option value="{{ route('admin.analysis.payment') }}">Analytics & Tren Pembayaran</option>
                    </optgroup>

                    <optgroup label="📑 Modul Admin - Administrasi & Pengaduan">
                        <option value="{{ route('admin.pengajuan-proposal.index') }}">📝 Pengajuan Proposal Ke Keuangan</option>
                        <option value="{{ route('admin.proposal.index') }}">Proposal Masuk</option>
                        <option value="{{ route('admin.seleksi-proposal.index') }}">Seleksi & Wawancara Proposal</option>
                        <option value="{{ route('admin.berita-acara.index') }}">Berita Acara (BA)</option>
                        <option value="{{ route('admin.laporan-kerusakan.index') }}">Laporan Kerusakan Fasilitas</option>
                        <option value="{{ route('admin.komplain.index') }}">Pengelolaan Komplain Tenant</option>
                        <option value="{{ route('admin.surat.index') }}">Daftar Surat Menyurat</option>
                        <option value="{{ route('admin.seleksi-proposal.history') }}">Arsip / History Seleksi Proposal</option>
                    </optgroup>
                </select>
                <p class="text-xs text-gray-500 mt-1">Pilih dari daftar modul dan halaman sistem di atas agar Anda tidak perlu mengetik Manual URL.</p>
            </div>

            <div class="mb-4 bg-indigo-50 border border-indigo-100 p-4 rounded-xl">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Siapa yang membuka Link ini? (Fitur Bypass Password)</label>
                <select name="user_id" class="w-full border border-gray-300 px-4 py-2 rounded-lg font-medium">
                    <option value="">-- JANGAN BYPASS (Hanya Untuk Bikin Barcode Publik / Harus Minta Password) --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">BERI BYPASS PASSWORD sebagai 👉 {{ $u->name }} ({{ strtoupper($u->role) }})</option>
                    @endforeach
                </select>
                <p class="text-xs text-indigo-600 mt-2 font-bold">*MOHON DIPERHATIKAN: Jika target Anda adalah halaman Admin/Dashboard, Anda WAJIB memilih nama karyawan di atas supaya mereka bisa masuk tanpa memasukkan Password. Jika Anda pilih "Jangan Bypass", maka siapapun yang klik link tersebut akan tetap disuruh masukkan Email & Password normal!</p>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kode PIN Sakti (Opsional)</label>
                <input type="text" name="pin_code" class="w-full border border-gray-300 px-4 py-2 rounded-lg font-mono tracking-widest text-lg" placeholder="Contoh: 123456" minlength="4" maxlength="10">
                <p class="text-xs text-gray-500 mt-1">Jika dikosongkan, siapapun yang memiliki Link/Barcode akan langsung bisa masuk. Jika diisi, mereka wajib mengetikkan PIN ini sebelum masuk halaman redirect.</p>
            </div>

            <div class="mb-6" style="display: none;">
                <!-- Disingkirkan sementara untuk fokus ke requirement Pakuan Mart saat ini (Multi Use dgn PIN / Active status) -->
                <input type="hidden" name="is_single_use" value="0">
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" style="padding:10px 16px; border-radius:8px; background:#e5e7eb; color:#374151; border:none; font-weight:bold;">Batal</button>
                <button type="submit" style="padding:10px 16px; border-radius:8px; background:#10b981; color:white; border:none; font-weight:bold;">Generasikan Link</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="fixed inset-0 bg-black bg-opacity-60 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-md">
        <h3 class="text-xl font-bold mb-4 text-gray-800">Edit Riwayat Link</h3>
        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Ubah Judul / Deskripsi</label>
                <input type="text" id="edit_title" name="title" class="w-full border border-gray-300 px-4 py-2 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kode PIN Sakti</label>
                <input type="text" id="edit_pin" name="pin_code" class="w-full border border-gray-300 px-4 py-2 rounded-lg font-mono tracking-widest text-lg" placeholder="123456 (Kosongkan bila tak pakai PIN)">
            </div>
            
            <div class="mb-4 flex items-center bg-gray-50 p-3 rounded-lg border">
                <input type="checkbox" name="is_active" id="edit_active" value="1" class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 mr-3">
                <label for="edit_active" class="text-sm text-gray-800 font-bold">Tautan Aktif (Bisa Diakses)</label>
            </div>

            <div class="mb-6 flex items-center bg-yellow-50 p-3 rounded-lg border border-yellow-200" id="resetWrapper" style="display:none;">
                <input type="checkbox" name="reset_usage" id="reset_usage" value="1" class="w-5 h-5 text-yellow-600 border-gray-300 rounded focus:ring-yellow-500 mr-3">
                <label for="reset_usage" class="text-sm text-yellow-800 font-bold">Izin dipakai ulang (Jika link hangus karena opsi 1x-use)</label>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" style="padding:10px 16px; border-radius:8px; background:#e5e7eb; color:#374151; border:none; font-weight:bold;">Batal</button>
                <button type="submit" style="padding:10px 16px; border-radius:8px; background:#fbbf24; color:white; border:none; font-weight:bold;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal QR Code -->
<div id="modalQR" class="fixed inset-0 bg-black bg-opacity-60 hidden flex items-center justify-center z-50">
    <div class="bg-indigo-50 p-6 rounded-xl shadow-2xl border border-indigo-100 max-w-sm text-center">
        <h3 class="text-lg font-bold text-indigo-900 mb-2 truncate" id="qrTitleName">Tautan</h3>
        <div class="bg-white p-3 inline-block rounded-lg shadow-sm mb-4 border border-indigo-200">
            <img id="qrImgTarget" src="" alt="QR" class="w-56 h-56 mx-auto">
        </div>
        
        <div class="w-full flex items-center bg-white rounded border border-gray-300 mb-4 overflow-hidden shadow-inner">
            <input type="text" id="linkTextTarget" readonly class="w-full text-xs p-3 text-gray-600 outline-none bg-transparent">
            <button onclick="copyToClipboard()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-3 font-medium text-xs transition min-w-[70px]">Salin</button>
        </div>
        
        <button type="button" onclick="document.getElementById('modalQR').classList.add('hidden')" style="padding:8px 16px; border-radius:8px; background:#e5e7eb; color:#374151; border:none; font-weight:bold; width:100%;">Tutup</button>
    </div>
</div>

<style>
/* Patch Tailwind Hidden */
.hidden { display: none !important; }

/* 📱 RESPONSIVE IMPROVEMENTS */
@media (max-width: 768px) {
    /* Header & Action Button */
    .mb-6.flex.justify-between {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    .btn-primary { width: 100%; text-align: center; }

    /* Modal Responsive */
    #modalTambah .bg-white, #modalEdit .bg-white, #modalQR .bg-indigo-50 {
        width: 95% !important;
        max-width: none !important;
        margin: 10px;
        max-height: 90vh;
        overflow-y: auto;
    }

    /* Table to Card Transformation */
    .table-3d thead { display: none; }
    .table-3d, .table-3d tbody, .table-3d tr, .table-3d td {
        display: block;
        width: 100%;
    }
    .table-3d tr {
        margin-bottom: 15px;
        border: 1px solid var(--border-main);
        border-radius: 12px;
        padding: 10px;
        background: var(--bg-surface);
    }
    .table-3d td {
        text-align: left !important;
        padding: 8px 5px !important;
        border: none !important;
        display: flex;
        flex-direction: column;
    }
    .table-3d td::before {
        content: attr(data-label);
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
        font-weight: 800;
        margin-bottom: 2px;
    }
    .table-3d td:last-child {
        flex-direction: row;
        flex-wrap: wrap;
        gap: 5px;
        border-top: 1px dashed var(--border-main) !important;
        margin-top: 5px;
        padding-top: 15px !important;
    }
    .table-3d td:last-child > * { flex: 1; min-width: 80px; }
    
    .truncate { max-width: 100% !important; }
}
</style>

<script>
    function openEditModal(id, title, isUsed, pinCode, isActive) {
        document.getElementById('formEdit').action = '/admin/magic-links/' + id;
        document.getElementById('edit_title').value = title;
        document.getElementById('edit_pin').value = pinCode || '';
        document.getElementById('edit_active').checked = isActive;
        
        document.getElementById('resetWrapper').style.display = isUsed ? 'flex' : 'none';
        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function lihatQR(url, title) {
        document.getElementById('qrTitleName').innerText = title;
        document.getElementById('qrImgTarget').src = 'https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=' + encodeURIComponent(url);
        document.getElementById('linkTextTarget').value = url;
        document.getElementById('modalQR').classList.remove('hidden');
    }

    function copyToClipboard() {
        const link = document.getElementById('linkTextTarget');
        link.select();
        document.execCommand('copy');
        alert('Tautan/Link berhasil disalin!');
    }
</script>
@endsection
