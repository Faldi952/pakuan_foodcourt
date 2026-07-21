@extends('layouts.admin')

@section('title', 'Analisis Tenant')

@section('content')
    <style>
        .dashboard-bg {
            background-color: #f3f4f6;
            background-image:
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%),
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%),
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
    </style>

    <div class="-m-8 p-8 dashboard-bg">

        <!-- HEADER -->
        <div class="flex flex-col xl:flex-row justify-between items-end mb-8 gap-6">
            <div class="w-full xl:w-auto">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-400/30 backdrop-blur-md mb-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                    <span class="text-xs text-indigo-100 font-bold tracking-wide">Financial Intelligence</span>
                </div>
                <h1 class="text-3xl font-black text-white tracking-tight">Analisis Tenant</h1>
                <p class="text-slate-300 mt-1">
                    Data: <span class="font-bold text-white">{{ $selectedTenantName }}</span>
                </p>
            </div>

            <!-- FILTER BAR (GLASS) -->
            <form action="{{ route('admin.analysis.payment') }}" method="GET" class="glass-card px-4 py-3 rounded-2xl flex flex-col md:flex-row items-center gap-4 bg-white/90 w-full xl:w-auto">

                <!-- 1. PILIH TENANT -->
                <div class="flex items-center gap-2 w-full md:w-auto">
                    <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    <select name="tenant_id" onchange="this.form.submit()" class="bg-transparent border border-slate-300 rounded-lg text-slate-700 text-sm focus:ring-indigo-500 focus:border-indigo-500 w-full md:w-64">
                        <option value="">-- Tampilkan Global (Semua) --</option>
                        @foreach($tenants as $t)
                            <option value="{{ $t->id }}" {{ $tenantId == $t->id ? 'selected' : '' }}>
                                {{ $t->nama_tenant }} ({{ $t->kode_tenant }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="h-8 w-px bg-slate-300 hidden md:block"></div>

                <!-- 2. PILIH TAHUN -->
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-slate-500 uppercase">Periode:</span>
                    <select name="start_year" onchange="this.form.submit()" class="bg-transparent border-none text-slate-800 font-bold focus:ring-0 cursor-pointer text-sm p-0">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ $startYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                    <span class="text-slate-400 font-bold">➜</span>
                    <select name="end_year" onchange="this.form.submit()" class="bg-transparent border-none text-slate-800 font-bold focus:ring-0 cursor-pointer text-sm p-0">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ $endYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

            </form>
        </div>

        <!-- STATS SUMMARY CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Card 1: Total Tagihan -->
            <div class="glass-card rounded-2xl p-5 border-l-4 border-l-blue-500 relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mb-1">Total Tagihan (Periode Ini)</p>
                    <h3 class="text-2xl font-black text-slate-800">Rp {{ number_format($sumTagihanPeriode/1000000, 1, ',', '.') }} Jt</h3>
                    <p class="text-xs text-blue-500 font-medium mt-1">Invoice Terbit</p>
                </div>
            </div>

            <!-- Card 2: Total Bayar -->
            <div class="glass-card rounded-2xl p-5 border-l-4 border-l-emerald-500 relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mb-1">Total Masuk (Periode Ini)</p>
                    <h3 class="text-2xl font-black text-slate-800">Rp {{ number_format($sumBayarPeriode/1000000, 1, ',', '.') }} Jt</h3>
                    <p class="text-xs text-emerald-500 font-medium mt-1">Cashflow Real</p>
                </div>
            </div>

            <!-- Card 3: Saldo Piutang -->
            <div class="glass-card rounded-2xl p-5 border-l-4 border-l-rose-500 relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mb-1">Sisa Piutang {{ $tenantId ? 'Tenant Ini' : 'Global' }}</p>
                    <h3 class="text-2xl font-black text-rose-600">Rp {{ number_format($sisaPiutangTerakhir/1000000, 1, ',', '.') }} Jt</h3>
                    <p class="text-xs text-rose-400 font-medium mt-1">Hutang Berjalan (Kumulatif)</p>
                </div>
            </div>

            <!-- Card 4: Persentase -->
            <div class="glass-card rounded-2xl p-5 border-l-4 {{ $persentaseBayar >= 80 ? 'border-l-indigo-500' : 'border-l-orange-500' }} relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mb-1">Collection Rate</p>
                    <h3 class="text-3xl font-black {{ $persentaseBayar >= 80 ? 'text-indigo-600' : 'text-orange-600' }}">
                        {{ $persentaseBayar }}%
                    </h3>
                    <p class="text-xs text-slate-400 font-medium mt-1">Performa Bayar</p>
                </div>
            </div>
        </div>

        <!-- MAIN CHART SECTION -->
        <div class="glass-card rounded-3xl p-8 shadow-2xl relative">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Riwayat Pembayaran</h3>
                    <p class="text-sm text-slate-500">Menganalisis tren pembayaran tenant dari waktu ke waktu</p>
                </div>
                <!-- Legend -->
                <div class="flex gap-3 mt-4 md:mt-0">
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-600 bg-blue-100 px-3 py-1 rounded-full"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Tagihan</div>
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-600 bg-emerald-100 px-3 py-1 rounded-full"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Bayar</div>
                    <div class="flex items-center gap-2 text-xs font-bold text-slate-600 bg-rose-100 px-3 py-1 rounded-full"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Sisa Hutang</div>
                </div>
            </div>

           <!-- ... (Kodingan Atas Tetap Sama) ... -->

        <div class="relative h-[450px] w-full">
            <canvas id="trendChart"></canvas>
        </div>
    </div> <!-- Tutup Glass Card Grafik Utama -->

    <!-- ============================================================== -->
    <!-- BAGIAN BARU: RANKING & TABEL SUMMARY (Hanya muncul di Global) -->
    <!-- ============================================================== -->
    @if(!$tenantId)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">

        <!-- 1. GRAFIK TOP 10 PENUNGGAK -->
        <div class="glass-card rounded-3xl p-6 lg:col-span-1 shadow-lg">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Top 10 Saldo Piutang</h3>
            <p class="text-xs text-slate-500 mb-4">Tenant dengan sisa kewajiban terbesar</p>

            <div class="relative h-[400px]">
                <canvas id="rankingChart"></canvas>
            </div>
        </div>

        <!-- 2. TABEL SEMUA TENANT -->
        <div class="glass-card rounded-3xl p-6 lg:col-span-2 shadow-lg overflow-hidden flex flex-col">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-slate-800">Rincian Performa Tenant</h3>
                <!-- Search Simple -->
                <input type="text" id="searchTable" placeholder="Cari tenant..." class="text-sm border border-slate-200 rounded-lg px-3 py-1 bg-white/50 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="overflow-y-auto pr-2 custom-scrollbar" style="max-height: 400px;">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-100/50 sticky top-0 backdrop-blur-sm">
                        <tr>
                            <th class="px-4 py-3 rounded-tl-lg">Tenant</th>
                            <th class="px-4 py-3 text-right">Tagihan</th>
                            <th class="px-4 py-3 text-right">Bayar</th>
                            <th class="px-4 py-3 text-right">Sisa Hutang</th>
                            <th class="px-4 py-3 text-center rounded-tr-lg">Status</th>
                        </tr>
                    </thead>
                    <tbody id="tenantTableBody">
                        @foreach($rankingData as $row)
                        <tr class="border-b border-slate-100 hover:bg-white/50 transition">
                            <td class="px-4 py-3 font-bold text-slate-700">{{ $row['nama'] }}</td>
                            <td class="px-4 py-3 text-right text-blue-600">Rp {{ number_format($row['tagihan']) }}</td>
                            <td class="px-4 py-3 text-right text-emerald-600">Rp {{ number_format($row['bayar']) }}</td>
                            <td class="px-4 py-3 text-right font-black {{ $row['sisa_hutang'] > 0 ? 'text-rose-500' : 'text-slate-400' }}">
                                Rp {{ number_format($row['sisa_hutang']) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($row['sisa_hutang'] <= 1000) <!-- Toleransi 1000 perak -->
                                    <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-600 border border-emerald-200">LUNAS</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-600 border border-rose-200">NUNGGAK</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

</div> <!-- Tutup Wrapper Dashboard -->

<!-- SCRIPT UPDATE -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // --- 1. CHART UTAMA (TREN WAKTU) ---
    const ctx = document.getElementById('trendChart').getContext('2d');

    let gradPay = ctx.createLinearGradient(0, 0, 0, 400);
    gradPay.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
    gradPay.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

    let gradPiutang = ctx.createLinearGradient(0, 0, 0, 400);
    gradPiutang.addColorStop(0, 'rgba(244, 63, 94, 0.8)');
    gradPiutang.addColorStop(1, 'rgba(244, 63, 94, 0.4)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    type: 'line',
                    label: 'Uang Masuk',
                    data: @json($paymentData),
                    borderColor: '#10b981',
                    backgroundColor: gradPay,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#10b981',
                    pointRadius: 4,
                    fill: true,
                    tension: 0.4,
                    order: 1
                },
                {
                    type: 'bar',
                    label: 'Saldo Hutang',
                    data: @json($piutangData),
                    backgroundColor: gradPiutang,
                    borderRadius: 4,
                    barPercentage: 0.5,
                    order: 2
                },
                {
                    type: 'line',
                    label: 'Tagihan',
                    data: @json($invoiceData),
                    borderColor: '#3b82f6',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    pointRadius: 0,
                    fill: false,
                    tension: 0.4,
                    order: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.95)',
                    padding: 15,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) { label += ': '; }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: { display: false }, // Minimalis
                x: { grid: { display: false }, ticks: { color: '#64748b', font: {size: 10} } }
            }
        }
    });

    // --- 2. CHART RANKING (BARU) ---
    @if(!$tenantId)
    const ctxRank = document.getElementById('rankingChart').getContext('2d');

    // Gradient Horizontal Merah
    let gradRank = ctxRank.createLinearGradient(0, 0, 300, 0);
    gradRank.addColorStop(0, '#f43f5e');
    gradRank.addColorStop(1, '#fda4af');

    new Chart(ctxRank, {
        type: 'bar',
        data: {
            labels: @json($topLabels ?? []), // Nama Tenant
            datasets: [{
                label: 'Sisa Hutang',
                data: @json($topDebt ?? []), // Nominal Hutang
                backgroundColor: gradRank,
                borderRadius: 4,
                barThickness: 20,
            }]
        },
        options: {
            indexAxis: 'y', // HORIZONTAL BAR
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (c) => ' Hutang: Rp ' + new Intl.NumberFormat('id-ID').format(c.raw)
                    }
                }
            },
            scales: {
                x: { display: false }, // Sembunyikan angka bawah
                y: {
                    grid: { display: false },
                    ticks: {
                        font: { size: 10, weight: 'bold' },
                        color: '#475569',
                        autoSkip: false
                    }
                }
            }
        }
    });

    // --- 3. SEARCH TABLE FUNCTION ---
    document.getElementById('searchTable').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tenantTableBody tr');

        rows.forEach(row => {
            let text = row.cells[0].textContent.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    @endif
</script>
@endsection
