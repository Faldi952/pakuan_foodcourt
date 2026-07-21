@extends('layouts.admin')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Monitoring & Kelola Meja (QR)') }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- ALERT JIKA ADA ERROR ATAU SUCCESS -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            {{ session('error') }}
        </div>
        @endif
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <ul>
                @foreach($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- PANEL GRID STATUS -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Status Meja Real-time</h3>
                    <div class="flex space-x-4 text-sm">
                        <span class="flex items-center"><span class="w-4 h-4 rounded-full bg-green-500 mr-2"></span> Kosong</span>
                        <span class="flex items-center"><span class="w-4 h-4 rounded-full bg-yellow-500 mr-2"></span> Memilih Menu</span>
                        <span class="flex items-center"><span class="w-4 h-4 rounded-full bg-red-500 mr-2 blink-animate"></span> Trx Aktif / Proses</span>
                    </div>
                </div>

                @if($all_mejas->count() == 0)
                    <p class="text-gray-500 text-center py-4 italic">Belum ada meja yang terdaftar. Silakan tambahkan pada bagian Kelola Meja di bawah.</p>
                @else
                <div class="meja-grid-container" id="meja-grid">
                    @foreach ($all_mejas as $m)
                        @php
                            $statusClass = 'status-kosong';
                            if($m->status == 'memilih_menu') $statusClass = 'status-memilih';
                            if($m->status == 'menunggu_pesanan') $statusClass = 'status-menunggu';
                        @endphp
                        <div id="meja-{{ $m->no_meja }}" class="meja-box {{ $statusClass }}" onclick="lihatDetailMeja('{{ $m->no_meja }}')">
                            <span>{{ $m->no_meja }}</span>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- PANEL KELOLA TABEL / BARCODE -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex flex-wrap justify-between items-center mb-6">
                    <h3 class="text-lg font-bold mb-2 md:mb-0">Kelola Data Meja & Barcode</h3>
                    <div class="flex space-x-2">
                        <button onclick="document.getElementById('modalPrintA4').classList.remove('hidden')" class="btn-primary flex items-center shadow-lg" style="background:#10b981 !important; border:none; padding:10px 20px; border-radius:10px; color:white;">
                            🖨️ Cetak Semua (A4)
                        </button>
                        <button onclick="document.getElementById('modalTambahMeja').classList.remove('hidden')" class="btn-primary shadow-lg" style="background:#6c47ff !important; border:none; padding:10px 20px; border-radius:10px;">
                            + Tambah Meja Baru
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="table-3d w-full">
                        <thead>
                            <tr>
                                <th style="width: 20%; padding:15px; color:#1f2937;">No / Nama Meja</th>
                                <th style="width: 40%; padding:15px; color:#1f2937;">Barcode <span class="text-xs font-normal opacity-70">(Klik Kanan -> Save Image As..)</span></th>
                                <th style="width: 40%; padding:15px; text-align:right; color:#1f2937;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mejas_paginated as $m)
                            <tr>
                                <td style="padding:15px; font-weight:bold; font-size:1.1rem; color:#1f2937;">Meja {{ $m->no_meja }}</td>
                                <td style="padding:15px;">
                                    <div style="background:white; position:relative; overflow:hidden; display:inline-block; border-radius:12px; border:1px solid #e2e8f0; width:150px; text-align:center; padding:15px 10px; box-shadow:0 6px 15px rgba(0,0,0,0.1);">
                                        <div style="position:absolute; top:0; left:0; right:0; height:6px; background:linear-gradient(90deg, #9333ea, #10b981, #eab308);"></div>
                                        <div style="font-size:1.1rem; font-weight:800; color:#0f172a; margin-bottom:8px; border-bottom:1px solid #e2e8f0; padding-bottom:6px;">
                                            MEJA {{ $m->no_meja }}
                                        </div>
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode(url('/scan?meja='.$m->no_meja)) }}" alt="QR Meja {{ $m->no_meja }}" style="width: 120px; height: 120px; margin: 0 auto;" loading="lazy">
                                        <div style="font-size:0.65rem; color:#9333ea; margin-top:8px; font-weight:800;">PAKUAN FOOD COURT</div>
                                    </div>
                                    <div class="mt-3">
                                        <button onclick="downloadSticker('{{ $m->no_meja }}')" style="background:rgba(99, 102, 241, 0.15); color:#6366f1; border:1px solid rgba(99, 102, 241, 0.3); padding:6px 12px; border-radius:6px; font-size:0.8rem; font-weight:600; cursor:pointer;" class="hover:bg-indigo-100 transition">
                                            ↓ Download Stiker (JPG)
                                        </button>
                                    </div>
                                </td>
                                <td style="padding:15px; text-align:right;">
                                    <button onclick="openEditModal({{ $m->id }}, '{{ $m->no_meja }}')" style="background:#fbbf24; color:white; padding:6px 12px; border-radius:6px; border:none; margin-right:8px; cursor:pointer;" class="hover:bg-yellow-500">
                                        ✎ Edit
                                    </button>
                                    <form action="{{ route('admin.meja.destroy', $m->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus Meja {{ $m->no_meja }}? Barcode yang sudah tercetak tidak akan berguna lagi.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:#ef4444; color:white; padding:6px 12px; border-radius:6px; border:none; cursor:pointer;" class="hover:bg-red-600">
                                            🗑 Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION LINKS -->
                <div class="mt-8">
                    {{ $mejas_paginated->links() }}
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambahMeja" class="fixed inset-0 bg-black bg-opacity-60 hidden flex items-center justify-center z-50 transition-opacity">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-96 max-w-full">
        <h3 class="text-xl font-bold mb-4 text-gray-800">Tambah Meja Baru</h3>
        <form action="{{ route('admin.meja.store') }}" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">Pilih Nomor/Nama Meja</label>
                <input type="text" name="no_meja" class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Misal: 1, 2, atau VIP 1" required>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('modalTambahMeja').classList.add('hidden')" style="padding:8px 16px; border-radius:8px; background:#e5e7eb; color:#374151; border:none;">Batal</button>
                <button type="submit" style="padding:8px 16px; border-radius:8px; background:#3b82f6; color:white; border:none;">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEditMeja" class="fixed inset-0 bg-black bg-opacity-60 hidden flex items-center justify-center z-50 transition-opacity">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-96 max-w-full">
        <h3 class="text-xl font-bold mb-4 text-gray-800">Ubah Identitas Meja</h3>
        <form id="formEditMeja" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-2">Ubah Nomor Meja</label>
                <input type="text" id="edit_no_meja" name="no_meja" class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:border-blue-500" required>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('modalEditMeja').classList.add('hidden')" style="padding:8px 16px; border-radius:8px; background:#e5e7eb; color:#374151; border:none;">Batal</button>
                <button type="submit" style="padding:8px 16px; border-radius:8px; background:#f59e0b; color:white; border:none;">💾 Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Print A4 -->
<div id="modalPrintA4" class="fixed inset-0 bg-black bg-opacity-60 hidden flex items-center justify-center z-50 transition-opacity">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-96 max-w-full">
        <h3 class="text-xl font-bold mb-4 text-gray-800">Konfigurasi Cetak (A4)</h3>
        <form action="{{ route('admin.meja.print') }}" method="GET" target="_blank" onsubmit="setTimeout(() => document.getElementById('modalPrintA4').classList.add('hidden'), 500)">
            <div class="mb-5">
                <label class="block text-gray-700 font-medium mb-3">Tentukan Kerapatan Kertas</label>
                <div class="bg-blue-50 border-l-4 border-blue-500 p-3 mb-3">
                    <p class="text-xs text-blue-700 font-medium">Berapa QR Code yang ingin Anda jejerkan dalam 1 baris mendatar?</p>
                </div>
                <select name="columns" id="printColumns" onchange="toggleCustomSize()" class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:outline-none focus:border-blue-500 font-medium shadow-sm">
                    <option value="custom">📏 Atur Ukuran Stiker Sendiri (Suka-suka)</option>
                    <option value="2_per_page" class="font-bold text-indigo-600">Ekstra Raksasa (1 Kertas hanya isi 2 Barcode - Atas Bawah)</option>
                    <option value="2">2 Kolom Berjejer mendatar</option>
                    <option value="3" selected>3 Kolom Berjejer (Sedang - Rekomendasi)</option>
                    <option value="4">4 Kolom Berjejer (Kecil)</option>
                    <option value="5">5 Kolom Berjejer (Sangat Kecil)</option>
                </select>
                
                <div id="customSizeControls" class="mt-4 p-4 bg-gray-50 border rounded-lg hidden">
                    <p class="text-sm font-bold text-gray-700 mb-2">Dimensi Stiker (dalam millimeter / mm)</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Lebar (Width)</label>
                            <input type="number" name="custom_width" value="90" class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Tinggi (Height)</label>
                            <input type="number" name="custom_height" value="130" class="w-full border border-gray-300 px-3 py-2 rounded focus:outline-none focus:border-blue-500">
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6 border-t pt-4">
                <button type="button" onclick="document.getElementById('modalPrintA4').classList.add('hidden')" style="padding:10px 16px; border-radius:8px; background:#e5e7eb; color:#374151; border:none; font-weight:bold;">Batal</button>
                <button type="submit" style="padding:10px 16px; border-radius:8px; background:#10b981; color:white; border:none; font-weight:bold; box-shadow: 0 4px 6px rgba(16,185,129,0.3);">➔ Lanjutkan Cetak</button>
            </div>
        </form>
    </div>
</div>

<style>
/* CUSTOM GRID & KOTAK MEJA (Memastikan Layout Sempurna) */
.meja-grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(75px, 1fr));
    gap: 16px;
    padding: 10px 0;
}

@media (min-width: 768px) {
    .meja-grid-container {
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
        gap: 20px;
    }
}

.meja-box {
    aspect-ratio: 1 / 1; /* Membuatnya berbentuk kotak sempurna (persegi) */
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    cursor: pointer;
    font-size: 1.5rem;
    font-weight: 800;
    color: #ffffff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    user-select: none;
    border: 1px solid rgba(255,255,255,0.1);
}

.meja-box::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 40%;
    background: linear-gradient(180deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 100%);
    border-radius: 20px 20px 0 0;
}

.meja-box:hover {
    transform: translateY(-5px) scale(1.05); /* Efek pop-up saat hover */
}

/* WARNA STATUS */
.status-kosong {
    background: linear-gradient(135deg, #10b981, #059669); /* Hijau Elegan */
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
}

.status-memilih {
    background: linear-gradient(135deg, #f59e0b, #d97706); /* Kuning Oranye Elegan */
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.status-menunggu {
    background: linear-gradient(135deg, #ef4444, #dc2626); /* Merah Tajam */
    animation: danger-pulse 2s infinite;
}

@keyframes danger-pulse {
    0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
    70% { box-shadow: 0 0 0 12px rgba(239, 68, 68, 0); }
    100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
}

@keyframes blink {
    0% { opacity: 1; }
    50% { opacity: 0.3; }
    100% { opacity: 1; }
}
.blink-animate {
    animation: blink 2s infinite;
}
.hidden { display: none !important; }

/* Styling fix untuk teks putih yang bertabrakan dengan class dark layout public admin */
body:not(.force-light-theme) #main-content table,
body:not(.force-light-theme) #main-content td,
body:not(.force-light-theme) #main-content th {
    color: var(--text-primary) !important;
}
</style>

<script>
    function toggleCustomSize() {
        const val = document.getElementById('printColumns').value;
        if(val === 'custom') {
            document.getElementById('customSizeControls').classList.remove('hidden');
        } else {
            document.getElementById('customSizeControls').classList.add('hidden');
        }
    }

    // Eksekusi onload
    document.addEventListener('DOMContentLoaded', toggleCustomSize);

    function openEditModal(id, no_meja) {
        document.getElementById('edit_no_meja').value = no_meja;
        document.getElementById('formEditMeja').action = '/admin/meja/' + id;
        document.getElementById('modalEditMeja').classList.remove('hidden');
    }

    function updateMejaDisplay() {
        // Ambil elemen grid
        const grid = document.getElementById('meja-grid');
        if(!grid) return; // Kalau kosong tidak perlu loop

        fetch('{{ route("admin.api.meja-status") }}')
            .then(response => response.json())
            .then(data => {
                // Konsep reset sudah diganti di dalam loop di bawah, 
                // ini kita abaikan agar tidak flashing sebelum data ter-apply.

                // Set warna sesuai API DB
                data.forEach(meja => {
                    const box = document.getElementById('meja-' + meja.no_meja);
                    if (box) {
                        box.className = 'meja-box'; // Reset kelas default
                        if (meja.status === 'kosong') {
                            box.classList.add('status-kosong');
                        } else if (meja.status === 'memilih_menu') {
                            box.classList.add('status-memilih');
                        } else if (meja.status === 'menunggu_pesanan') {
                            box.classList.add('status-menunggu');
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching status:', error));
    }

    // Auto update status grid panel
    setInterval(updateMejaDisplay, 3000);
    // Init state grid panel
    updateMejaDisplay();

    function lihatDetailMeja(no_meja) {
        const box = document.getElementById('meja-' + no_meja);
        
        if(box.classList.contains('bg-green-500')) {
            alert('Meja ' + no_meja + ' sedang kosong.\n(Silahkan scan QRCode meja yang terdapat di bawah untuk digunakan pelanggan)');
        } else {
            if(confirm('Meja ' + no_meja + ' sedang aktif. Kosongkan meja ini agar bisa dipakai pelanggan baru?')) {
                fetch('/admin/api/meja-clear/' + no_meja, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(() => updateMejaDisplay());
            }
        }
    }

    // Fungsi Render Canvas to Download Sticker
    function downloadSticker(no_meja) {
        const canvas = document.createElement('canvas');
        canvas.width = 400;
        canvas.height = 550;
        const ctx = canvas.getContext('2d');
        
        // Master Background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Bingkai Luar
        ctx.strokeStyle = '#1e293b';
        ctx.lineWidth = 6;
        ctx.strokeRect(15, 15, canvas.width - 30, canvas.height - 30);

        // Garis Warna-warni Top (Ungu, Hijau, Kuning)
        const gradient = ctx.createLinearGradient(15, 15, canvas.width - 15, 15);
        gradient.addColorStop(0, '#9333ea');
        gradient.addColorStop(0.5, '#10b981');
        gradient.addColorStop(1, '#eab308');
        ctx.fillStyle = gradient;
        ctx.fillRect(18, 18, canvas.width - 36, 15);

        // Header Border Bawah
        ctx.beginPath();
        ctx.moveTo(15, 105);
        ctx.lineTo(canvas.width - 15, 105);
        ctx.stroke();

        // Teks "MEJA NO"
        ctx.fillStyle = '#0f172a';
        ctx.font = 'bold 45px Arial, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('MEJA ' + no_meja, canvas.width / 2, 65);

        // Load QR Code (via proxy server to avoid Canvas Tainted Issue) 
        // qrserver has CORS set but just to be sure we set crossOrigin
        const img = new Image();
        img.crossOrigin = 'Anonymous';
        img.onload = function() {
            // Gambar QR Code di tengah
            ctx.drawImage(img, 60, 135, 280, 280);
            
            // Teks Bawah Pakuan Food Court
            ctx.fillStyle = '#9333ea'; // Ungu
            ctx.font = 'bold 26px "Space Grotesk", Arial, sans-serif';
            ctx.fillText('PAKUAN FOOD COURT', canvas.width / 2, 455);
            
            // Subtitile Hijau
            ctx.fillStyle = '#10b981'; // Hijau
            ctx.font = 'bold 16px Arial, sans-serif';
            ctx.fillText('Scan Barcode & Pesan Makanan', canvas.width / 2, 490);

            // Garis Kuning bawah
            ctx.fillStyle = '#eab308';
            ctx.fillRect((canvas.width/2) - 50, 510, 100, 4);

            // Execute Download
            const url = canvas.toDataURL('image/jpeg', 1.0);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'Stiker-QR-Meja-' + no_meja + '.jpg';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        };
        
        const scanUrl = '{{ url("/scan?meja=") }}' + encodeURIComponent(no_meja);
        img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=' + encodeURIComponent(scanUrl);
    }
</script>
@endsection
