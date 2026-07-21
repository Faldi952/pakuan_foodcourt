@extends('layouts.admin')

@section('title', 'Reminder Piutang Sewa')

@section('content')
<div class="px-2 sm:px-4 pb-10">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- HEADER SECTION -->
    <header class="bg-white shadow-sm p-4 rounded-2xl mb-6 flex flex-col lg:flex-row justify-between items-center gap-4 border border-gray-100">
        <div class="text-center lg:text-left">
            <h1 class="text-xl font-bold text-gray-800 flex items-center justify-center lg:justify-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                Reminder Piutang
            </h1>
            <p class="text-xs text-gray-400 mt-1 italic leading-tight">History pengingat & penagihan tahun {{ $tahun }}</p>
        </div>

        <div class="w-full lg:w-auto">
            @if(!empty($monitorings))
                <button onclick="openBulkModal()" class="w-full lg:w-auto bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 flex items-center justify-center font-black text-sm transition-all active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    BLAST WHATSAPP ({{ count($monitorings) }})
                </button>
            @endif
        </div>
    </header>

    <!-- CONTENT AREA -->
    <div class="space-y-4">
        @if(empty($monitorings))
            <div class="bg-white p-12 rounded-3xl shadow-sm text-center border-2 border-dashed border-gray-100">
                <div class="bg-green-50 rounded-full p-4 inline-block mb-4 text-green-500 text-3xl">
                    🎉
                </div>
                <h3 class="text-lg font-bold text-gray-800 uppercase">Luar Biasa!</h3>
                <p class="text-xs text-gray-400">Semua tenant sudah lunas. Tidak ada tunggakan sewa.</p>
            </div>
        @else
            <!-- TAMPILAN HP (CARD VIEW) -->
            <div class="grid grid-cols-1 gap-4 md:hidden">
                @php
                    $no = 1;
                    $bulanIndo = [ '01'=>'Jan', '02'=>'Feb', '03'=>'Mar', '04'=>'Apr', '05'=>'Mei', '06'=>'Jun', '07'=>'Jul', '08'=>'Agu', '09'=>'Sep', '10'=>'Okt', '11'=>'Nov', '12'=>'Des' ];
                    $dataForJs = [];
                @endphp

                @foreach ($monitorings as $item)
                @php
                    // ... (Logika Pesan WA tetap sama) ...
                    $totalRupiah = number_format($item['total_sisa'], 0, ',', '.');
                    $noHp = preg_replace('/[^0-9]/', '', $item['no_whatsapp']);
                    if(substr($noHp, 0, 1) == '0') { $noHp = '62' . substr($noHp, 1); }
                    $namaTenant = $item['nama_tenant'];
                    $pesan = "Halo Bapak/Ibu *$namaTenant*,\n\nKami dari pengelola Food Court ingin mengingatkan bahwa hingga saat ini masih terdapat tunggakan pembayaran sewa tenant untuk periode berjalan:\n";
                    if ($item['sisa_tahun_lalu'] > 0) { $pesan .= "- Sisa Thn Lalu: Rp " . number_format($item['sisa_tahun_lalu'], 0, ',', '.') . "\n"; }
                    foreach ($item['data_bulan'] as $key => $val) {
                        if ($val['sisa'] > 0) {
                            $nmBulan = $bulanIndo[explode('/', $key)[0]] ?? $key;
                            $pesan .= "- $nmBulan: Rp " . number_format($val['sisa'], 0, ',', '.') . "\n";
                        }
                    }
                    $pesan .= "\n*TOTAL: Rp $totalRupiah*\nKami mohon kesediaan Bapak/Ibu untuk dapat segera melakukan pembayaran. Terima kasih.";
                    $linkWa = "https://wa.me/{$noHp}?text=" . urlencode($pesan);
                    $dataForJs[] = ['id' => $item['id'], 'nama' => $namaTenant, 'total' => $totalRupiah, 'link' => $linkWa];
                @endphp

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col gap-4">
                    <div class="flex justify-between items-start">
                        <div class="max-w-[70%]">
                            <span class="text-[10px] font-black text-gray-400 tracking-widest uppercase">#{{ $item['kode_tenant'] }}</span>
                            <h3 class="text-base font-bold text-gray-800 uppercase leading-tight mt-1">{{ $item['nama_tenant'] }}</h3>
                        </div>
                        <span class="text-sm font-black text-red-600 bg-red-50 px-2 py-1 rounded">Rp {{ $totalRupiah }}</span>
                    </div>

                    <div class="flex flex-wrap gap-1">
                        @foreach ($item['data_bulan'] as $key => $val)
                            @if ($val['sisa'] > 0)
                                <span class="text-[9px] font-bold px-2 py-0.5 bg-gray-50 border rounded text-gray-500">{{ $bulanIndo[explode('/', $key)[0]] }}</span>
                            @endif
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                        <div class="text-[10px]">
                            <p class="text-gray-400 font-bold uppercase tracking-tighter">Terakhir Dikirim:</p>
                            @if($item['last_sent'])
                                <p class="text-gray-700 font-bold italic">{{ \Carbon\Carbon::parse($item['last_sent'])->translatedFormat('d M Y, H:i') }}</p>
                            @else
                                <p class="text-gray-300 italic">Belum pernah</p>
                            @endif
                        </div>
                        <a href="{{ $linkWa }}" target="_blank" onclick="recordHistory({{ $item['id'] }})" class="bg-green-500 text-white px-5 py-2 rounded-xl font-black text-xs uppercase flex items-center gap-2 shadow-lg shadow-green-100">
                            WA
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- TAMPILAN LAPTOP (TABLE VIEW) -->
            <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50 font-black text-[10px] text-gray-400 uppercase tracking-widest">
                        <tr>
                            <th class="px-6 py-4 text-left">No.</th>
                            <th class="px-6 py-4 text-left">Tenant</th>
                            <th class="px-6 py-4 text-left">Terakhir Dikirim</th>
                            <th class="px-6 py-4 text-left">Total Tagihan</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($monitorings as $item)
                        <tr class="hover:bg-red-50/20 transition-colors">
                            <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                <div class="font-black text-gray-800 uppercase">{{ $item['nama_tenant'] }}</div>
                                <div class="text-[10px] text-gray-400 font-mono">{{ $item['kode_tenant'] }}</div>
                                <div class="mt-2 flex gap-1">
                                    @foreach ($item['data_bulan'] as $key => $val)
                                        @if ($val['sisa'] > 0)
                                            <span class="text-[9px] font-bold px-1.5 py-0.5 bg-gray-50 border rounded text-gray-400">{{ $bulanIndo[explode('/', $key)[0]] }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs">
                                @if($item['last_sent'])
                                    <span class="font-bold text-gray-700 block">{{ \Carbon\Carbon::parse($item['last_sent'])->format('d M Y') }}</span>
                                    <span class="text-gray-400 text-[10px]">{{ \Carbon\Carbon::parse($item['last_sent'])->format('H:i') }} WIB</span>
                                @else
                                    <span class="text-gray-300 italic">Belum pernah</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-base font-black text-red-600 tracking-tight">Rp {{ number_format($item['total_sisa'], 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ $linkWa }}" target="_blank" onclick="recordHistory({{ $item['id'] }})" class="inline-flex bg-green-500 text-white px-4 py-2 rounded-lg text-[10px] font-black uppercase hover:bg-green-600 transition shadow-sm">
                                    Kirim Chat
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- MODAL BULK SENDER (Mobile Ready) -->
    <div id="bulkModal" class="fixed inset-0 bg-black bg-opacity-60 z-[100] hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden transform transition-all">
            <div class="bg-indigo-600 p-5 flex justify-between items-center text-white">
                <h3 class="font-black text-xs uppercase tracking-widest">Blast WhatsApp</h3>
                <button onclick="closeBulkModal()" class="text-2xl leading-none hover:rotate-90 transition-transform">&times;</button>
            </div>
            <div class="p-6">
                <div class="text-center mb-8">
                    <span id="currentProcess" class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Siap mengirim...</span>
                    <div class="w-full bg-gray-100 rounded-full h-2 mt-2"><div id="progressBar" class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: 0%"></div></div>
                </div>

                <div id="activeCard" class="bg-slate-50 border border-slate-100 rounded-2xl p-6 text-center hidden mb-6">
                    <h4 id="activeName" class="text-xl font-black text-indigo-700 uppercase tracking-tight">Nama Tenant</h4>
                    <p class="text-xs text-gray-500 mt-2">Tunggakan: <span id="activeTotal" class="font-black text-red-600">Rp 0</span></p>
                    <a id="activeLink" href="#" target="_blank" onclick="markAsSent()" class="mt-6 block w-full bg-green-500 text-white font-black py-4 rounded-xl text-sm uppercase tracking-widest shadow-lg shadow-green-100">
                        Buka WhatsApp
                    </a>
                </div>

                <button id="btnStart" onclick="startBlast()" class="w-full bg-indigo-600 text-white font-black py-4 rounded-xl text-sm uppercase tracking-widest shadow-lg shadow-indigo-100">Mulai Proses</button>
                <button id="btnNext" onclick="nextTenant()" class="hidden w-full bg-blue-600 text-white font-black py-4 rounded-xl text-sm uppercase tracking-widest">Lanjut Tenant &rarr;</button>

                <div id="doneState" class="hidden text-center py-6">
                    <div class="text-4xl mb-2">✅</div>
                    <h3 class="text-lg font-black text-gray-800 uppercase tracking-tight">Selesai!</h3>
                    <button onclick="closeBulkModal(); location.reload();" class="mt-6 w-full py-4 bg-gray-100 text-gray-600 rounded-xl font-black text-xs uppercase">Tutup & Refresh</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Javascript Tetap Sama, Hanya Penyesuaian UI -->
    <script>
        const queue = @json($dataForJs);
        let currentIndex = 0;
        const modal = document.getElementById('bulkModal');
        const progressBar = document.getElementById('progressBar');
        const currentProcess = document.getElementById('currentProcess');
        const activeCard = document.getElementById('activeCard');
        const activeName = document.getElementById('activeName');
        const activeTotal = document.getElementById('activeTotal');
        const activeLink = document.getElementById('activeLink');
        const btnStart = document.getElementById('btnStart');
        const btnNext = document.getElementById('btnNext');
        const doneState = document.getElementById('doneState');

        function recordHistory(tenantId) {
            fetch("{{ route('monitoring.reminder.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ tenant_id: tenantId })
            }).catch(err => console.error(err));
        }

        function openBulkModal() { modal.classList.remove('hidden'); modal.classList.add('flex'); }
        function closeBulkModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

        function startBlast() { btnStart.classList.add('hidden'); activeCard.classList.remove('hidden'); loadTenant(currentIndex); }
        function loadTenant(index) {
            if (index >= queue.length) { finishProcess(); return; }
            const data = queue[index];
            activeName.innerText = data.nama;
            activeTotal.innerText = 'Rp ' + data.total;
            activeLink.href = data.link;
            activeLink.setAttribute('onclick', `markAsSent(${data.id})`);
            btnNext.classList.add('hidden');
            activeLink.classList.remove('opacity-50', 'pointer-events-none');
            activeLink.innerText = "BUKA WHATSAPP";
            const perc = (currentIndex / queue.length) * 100;
            progressBar.style.width = perc + '%';
            currentProcess.innerText = `Memproses ${currentIndex + 1} dari ${queue.length}`;
        }

        function markAsSent(tenantId) {
            recordHistory(tenantId);
            activeLink.classList.add('opacity-50', 'pointer-events-none');
            activeLink.innerText = "DIKIRIM ✓";
            btnNext.classList.remove('hidden');
        }

        function nextTenant() { currentIndex++; loadTenant(currentIndex); }
        function finishProcess() { activeCard.classList.add('hidden'); doneState.classList.remove('hidden'); progressBar.style.width = '100%'; }
    </script>
</div>
@endsection
