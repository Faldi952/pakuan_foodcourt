@extends('layouts.admin')

@section('title', 'Dashboard Executive')

@push('styles')
<style>
    /* ── Dashboard Executive (Tactile Soft-3D Pakuan) ── */
    .hero-banner {
        position: relative;
        border-radius: 24px;
        padding: 30px 34px;
        overflow: hidden;
        margin-bottom: 24px;
        background:
            radial-gradient(circle at 88% 12%, rgba(244, 162, 107, 0.24) 0%, transparent 45%),
            linear-gradient(148deg, #0E221D 0%, #132A24 55%, #1D3F36 100%);
        border: 1px solid rgba(255, 253, 249, 0.14);
        box-shadow:
            0 5px 0 #091814,
            0 20px 42px -18px rgba(10, 26, 22, 0.45),
            inset 0 1.5px 0 rgba(255, 255, 255, 0.14);
        color: #FFFDF9;
    }
    .hero-grid {
        position: absolute; inset: 0;
        background-image: radial-gradient(rgba(244, 162, 107, 0.15) 1px, transparent 1px);
        background-size: 24px 24px;
        opacity: 0.45;
        pointer-events: none;
    }
    .hero-pill {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 5px 14px;
        background: rgba(255, 253, 249, 0.1);
        border: 1px solid rgba(244, 162, 107, 0.3);
        border-radius: 999px;
        margin-bottom: 12px;
    }
    .hero-user-chip {
        background: rgba(255, 253, 249, 0.09);
        border: 1px solid rgba(255, 253, 249, 0.16);
        padding: 10px 16px;
        border-radius: 16px;
        display: flex; align-items: center; gap: 12px;
        box-shadow: 0 3px 0 rgba(7, 18, 15, 0.45);
    }
    .hero-logout-btn {
        width: 46px; height: 46px;
        background: rgba(239, 68, 68, 0.18);
        border: 1px solid rgba(248, 113, 113, 0.36);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        box-shadow: 0 3px 0 rgba(127, 29, 29, 0.5);
        transition: transform 0.16s ease, background 0.16s ease;
    }
    .hero-logout-btn:hover { background: rgba(239, 68, 68, 0.34); transform: translateY(-1.5px); }
    .hero-logout-btn:active { transform: translateY(1.5px); }

    .stat-number {
        font-family: var(--font-display);
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.03em;
        line-height: 1;
    }

    .step-card {
        background: var(--bg-card);
        border: 1px solid var(--border-main);
        border-radius: 18px;
        padding: 18px 20px;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        display: block;
        box-shadow:
            0 3.5px 0 var(--card-lip),
            0 12px 22px -14px var(--card-shadow),
            inset 0 1.5px 0 var(--card-highlight);
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }
    .step-card:hover {
        border-color: rgba(194, 94, 40, 0.45);
        transform: translateY(-3px);
        box-shadow:
            0 5.5px 0 var(--card-lip),
            0 18px 28px -14px var(--card-shadow),
            inset 0 1.5px 0 var(--card-highlight);
    }
    .step-card:active {
        transform: translateY(1.5px);
        box-shadow: 0 1.5px 0 var(--card-lip);
    }
    .step-card-puck {
        width: 42px; height: 42px;
        border-radius: 13px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 12px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 3px 0 rgba(9, 24, 20, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }

    .chart-wrap {
        background: var(--bg-card);
        border: 1px solid var(--border-main);
        border-radius: 22px;
        padding: 24px 26px;
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        box-shadow:
            0 4px 0 var(--card-lip),
            0 14px 28px -16px var(--card-shadow),
            inset 0 1.5px 0 var(--card-highlight);
    }
    .chart-title {
        font-family: var(--font-display);
        font-size: 1.08rem;
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.02em;
        margin-bottom: 3px;
    }
    .chart-sub { font-size: 0.8rem; color: var(--text-muted); margin-bottom: 20px; }
    .chart-container { position: relative; height: 280px; }
    @media (min-width: 768px) { .chart-container { height: 330px; } }

    .filter-period-bar {
        background: var(--bg-card);
        border: 1px solid var(--border-main);
        border-radius: 18px;
        padding: 16px 22px;
        margin-bottom: 22px;
        display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px;
        box-shadow: 0 3.5px 0 var(--card-lip), inset 0 1.5px 0 var(--card-highlight);
    }
    .filter-select-dock {
        display: flex; align-items: center; gap: 6px;
        background: var(--bg-subtle);
        border: 1px solid var(--border-main);
        border-radius: 12px;
        padding: 7px 13px;
        box-shadow: inset 0 2px 4px rgba(19, 42, 36, 0.06);
    }

    .unit-card {
        background:
            radial-gradient(circle at 85% 15%, rgba(244, 162, 107, 0.2) 0%, transparent 48%),
            linear-gradient(150deg, #0E221D 0%, #132A24 55%, #1D3F36 100%);
        border: 1px solid rgba(255, 253, 249, 0.14);
        border-radius: 22px;
        padding: 24px;
        position: relative;
        overflow: hidden;
        color: #FFFDF9;
        box-shadow:
            0 5px 0 #091814,
            0 18px 34px -16px rgba(10, 26, 22, 0.45),
            inset 0 1.5px 0 rgba(255, 255, 255, 0.14);
    }
    .unit-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 12px 15px;
        background: rgba(255, 253, 249, 0.08);
        border: 1px solid rgba(255, 253, 249, 0.12);
        border-radius: 13px;
        margin-bottom: 9px;
        box-shadow: 0 2.5px 0 rgba(7, 18, 15, 0.42);
    }

    @media (max-width: 768px) {
        .hero-banner { padding: 22px 20px; border-radius: 20px; }
        .chart-wrap { padding: 18px 16px; border-radius: 18px; }
        .secondary-grid { grid-template-columns: 1fr !important; }
    }
</style>
@endpush

@section('content')
<!-- HERO BANNER -->
<div class="hero-banner fc-surface-dark">
    <div class="hero-grid"></div>

    <div style="position:relative;z-index:2;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:18px">
        <div>
            <div class="hero-pill">
                <span style="width:7px;height:7px;border-radius:50%;background:#34D399;box-shadow:0 0 8px rgba(52,211,153,0.75);animation:pulse-dot 2s infinite"></span>
                <span style="font-size:10px;color:#F4A26B;font-weight:800;text-transform:uppercase;letter-spacing:0.12em">Live Executive Console</span>
            </div>
            <h1 style="font-family:var(--font-display);font-size:clamp(1.5rem,3.6vw,2.2rem);font-weight:800;color:#FFFDF9;line-height:1.2;letter-spacing:-0.025em">
                Selamat datang,<br>
                <span style="color:#F4A26B">{{ Auth::user()->name }}</span>
            </h1>
        </div>

        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
            <div class="hero-user-chip">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=C25E28&color=FFFDF9&size=128&bold=true"
                     style="width:42px;height:42px;border-radius:12px;border:2px solid rgba(244,162,107,0.45)" alt="Avatar">
                <div>
                    <p style="color:#FFFDF9;font-weight:700;font-size:0.86rem;line-height:1.2">{{ Auth::user()->name }}</p>
                    <p style="color:#F4A26B;font-size:10px;text-transform:uppercase;letter-spacing:0.12em;font-weight:700">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" onclick="return confirm('Yakin ingin keluar?')" class="hero-logout-btn" title="Keluar">
                    <svg width="20" height="20" fill="none" stroke="#FCA5A5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ALUR PENDAFTARAN TENANT -->
<div class="chart-wrap">
    <div class="chart-title">Alur Pendaftaran Tenant</div>
    <div class="chart-sub">Tahapan proses masuknya tenant baru Pakuan Food Court</div>
    @php
        $steps = [
            ['n'=>1,'t'=>'Proposal Masuk','d'=>'Calon tenant submit data menu.','grad'=>'linear-gradient(155deg,#1E443A,#132A24)','route'=>'admin.proposal.index'],
            ['n'=>2,'t'=>'Seleksi & Review','d'=>'Proses interview & testing.','grad'=>'linear-gradient(155deg,#DF763D,#C25E28)','route'=>'admin.seleksi-proposal.index'],
            ['n'=>3,'t'=>'Status Approval','d'=>'Otomatis update ACC/Tolak.','grad'=>'linear-gradient(155deg,#F59E0B,#D97706)','route'=>null],
            ['n'=>4,'t'=>'Tenant Masuk','d'=>'Konversi jadi Tenant Aktif.','grad'=>'linear-gradient(155deg,#10B981,#059669)','route'=>'admin.tenant-masuk.index'],
        ];
    @endphp
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px">
        @foreach($steps as $s)
            <{{ $s['route'] ? 'a href='.route($s['route']) : 'div' }} class="step-card">
                <div class="step-card-puck" style="background:{{ $s['grad'] }}">
                    <span style="font-family:var(--font-display);font-size:1.15rem;font-weight:800;color:#FFFDF9">{{ $s['n'] }}</span>
                </div>
                <h4 style="font-family:var(--font-display);font-weight:800;color:var(--text-main);font-size:0.92rem;margin-bottom:4px">{{ $s['t'] }}</h4>
                <p style="font-size:0.78rem;color:var(--text-muted);line-height:1.45">{{ $s['d'] }}</p>
            </{{ $s['route'] ? 'a' : 'div' }}>
        @endforeach
    </div>
</div>

<!-- FILTER BAR -->
<div class="filter-period-bar">
    <div style="display:flex;align-items:center;gap:12px">
        <div style="width:38px;height:38px;border-radius:12px;background:linear-gradient(155deg,#DF763D,#C25E28);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 0 #8E3F16">
            <svg width="18" height="18" fill="none" stroke="#FFFDF9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <span style="font-family:var(--font-display);font-weight:800;color:var(--text-main);font-size:0.92rem;display:block">Filter Periode Laporan</span>
            <span style="font-size:0.75rem;color:var(--text-muted)">Pilih rentang tahun untuk grafik analitik</span>
        </div>
    </div>

    <form action="{{ route('admin.dashboard') }}" method="GET" style="display:flex;align-items:center;gap:10px">
        <div class="filter-select-dock">
            <select name="start_year" onchange="this.form.submit()" class="input-3d" style="background:transparent;border:none;padding:2px 6px;width:auto;box-shadow:none;font-weight:800;color:var(--text-main)">
                @foreach($availableYears as $year) <option value="{{ $year }}" {{ $startYear == $year ? 'selected' : '' }}>{{ $year }}</option> @endforeach
            </select>
            <svg width="15" height="15" fill="none" stroke="var(--accent)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            <select name="end_year" onchange="this.form.submit()" class="input-3d" style="background:transparent;border:none;padding:2px 6px;width:auto;box-shadow:none;font-weight:800;color:var(--text-main)">
                @foreach($availableYears as $year) <option value="{{ $year }}" {{ $endYear == $year ? 'selected' : '' }}>{{ $year }}</option> @endforeach
            </select>
        </div>
    </form>
</div>

<!-- STAT CARDS -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:16px;margin-bottom:22px">
    @php
        $statItems = [
            ['t'=>'Unit Tersedia','v'=>$totalKapasitas,'grad'=>'linear-gradient(155deg,#1E443A,#132A24)','lip'=>'#091814','i'=>'<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
            ['t'=>'Occupancy Rate','v'=>$totalKapasitas>0?round($totalTenantAktif/$totalKapasitas*100).'%':'0%','grad'=>'linear-gradient(155deg,#10B981,#059669)','lip'=>'#047857','i'=>'<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'],
            ['t'=>'Tenant Aktif','v'=>$totalTenantAktif,'grad'=>'linear-gradient(155deg,#DF763D,#C25E28)','lip'=>'#8E3F16','i'=>'<path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>'],
        ];
    @endphp
    @foreach($statItems as $s)
    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start">
            <div>
                <p style="font-family:var(--font-display);font-size:10px;text-transform:uppercase;letter-spacing:0.13em;color:var(--text-muted);font-weight:800;margin-bottom:10px">{{ $s['t'] }}</p>
                <div class="stat-number">{{ $s['v'] }}</div>
            </div>
            <div style="width:46px;height:46px;border-radius:14px;background:{{ $s['grad'] }};display:flex;align-items:center;justify-content:center;box-shadow:0 3px 0 {{ $s['lip'] }},inset 0 1px 0 rgba(255,255,255,0.28);flex-shrink:0">
                <svg width="21" height="21" fill="none" stroke="#FFFDF9" stroke-width="2" viewBox="0 0 24 24">{!! $s['i'] !!}</svg>
            </div>
        </div>
        <div style="height:4px;border-radius:999px;background:{{ $s['grad'] }};margin-top:18px;opacity:0.75"></div>
    </div>
    @endforeach
</div>

<!-- CHART: ANALYST TREN DATA -->
<div class="chart-wrap">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-start;gap:14px;margin-bottom:6px">
        <div>
            <div class="chart-title">Analyst Tren Data</div>
            <div class="chart-sub">Data historis hingga bulan berjalan</div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <span class="badge badge-success">
                <span style="width:7px;height:7px;border-radius:50%;background:#10B981"></span>
                Cashflow
            </span>
            <span class="badge badge-danger">
                <span style="width:7px;height:7px;border-radius:3px;background:#EF4444"></span>
                Piutang
            </span>
        </div>
    </div>
    <div class="chart-container"><canvas id="incomeChart"></canvas></div>
</div>

<!-- CHART: FINANCE KATEGORI -->
<div class="chart-wrap">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-start;gap:14px;margin-bottom:6px">
        <div>
            <div class="chart-title">Finance Kategori</div>
            <div class="chart-sub">Tren spesifik per jenis tenant</div>
        </div>
        <div class="filter-select-dock" style="padding:3px 6px">
            <select id="typeSelector" onchange="updateTypeChart()" class="input-3d" style="background:transparent;border:none;box-shadow:none;font-weight:700;padding:6px 10px;min-width:160px">
                @foreach($jenisTenants as $jt) <option value="{{ $jt->jenis_tenant }}">{{ $jt->jenis_tenant }}</option> @endforeach
            </select>
        </div>
    </div>
    <div class="chart-container"><canvas id="tenantTypeFinanceChart"></canvas></div>
</div>

<!-- SECONDARY SECTION -->
<div style="display:grid;grid-template-columns:1fr;gap:20px">
    <div style="display:grid;grid-template-columns:1fr minmax(250px,330px);gap:20px" class="secondary-grid">
        <div class="chart-wrap" style="margin-bottom:0">
            <div class="chart-title">Arus Keluar Masuk Tenant</div>
            <div class="chart-sub">Event masuk &amp; keluar per periode</div>
            <div class="chart-container" style="height:240px"><canvas id="tenantFlowChart"></canvas></div>
        </div>

        <div class="unit-card fc-surface-dark">
            <div style="position:relative;z-index:1">
                <p style="font-family:var(--font-display);font-size:1.05rem;font-weight:800;color:#FFFDF9;margin-bottom:18px;letter-spacing:-0.01em">Unit Realtime</p>
                <div class="unit-row">
                    <div style="display:flex;align-items:center;gap:8px">
                        <span style="width:9px;height:9px;border-radius:50%;background:#34D399;box-shadow:0 0 8px rgba(52,211,153,0.7)"></span>
                        <span style="font-size:0.83rem;color:rgba(246,243,236,0.8);font-weight:600">Terisi</span>
                    </div>
                    <span style="font-family:var(--font-display);font-weight:800;color:#6EE7B7;font-size:1.15rem">{{ $totalTenantAktif }}</span>
                </div>
                <div class="unit-row">
                    <div style="display:flex;align-items:center;gap:8px">
                        <span style="width:9px;height:9px;border-radius:50%;background:#F87171;box-shadow:0 0 8px rgba(248,113,113,0.65)"></span>
                        <span style="font-size:0.83rem;color:rgba(246,243,236,0.8);font-weight:600">Kosong</span>
                    </div>
                    <span style="font-family:var(--font-display);font-weight:800;color:#FCA5A5;font-size:1.15rem">{{ $totalTenantNonAktif }}</span>
                </div>
                <div style="margin-top:20px;padding-top:18px;border-top:1px solid rgba(255,253,249,0.14);display:flex;justify-content:space-between;align-items:flex-end;gap:10px">
                    <div>
                        <p style="font-size:10px;text-transform:uppercase;letter-spacing:0.12em;color:#F4A26B;font-weight:800;margin-bottom:4px">Occupancy</p>
                        <p style="font-family:var(--font-display);font-size:2.1rem;font-weight:800;color:#FFFDF9;line-height:1">{{ $totalKapasitas>0?round($totalTenantAktif/$totalKapasitas*100):0 }}%</p>
                    </div>
                    <a href="{{ route('admin.tenant-masuk.index') }}" class="btn-primary" style="font-size:0.8rem;padding:9px 16px">Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels       = @json($labels ?? []);
    const dataPayment  = @json($paymentData ?? []);
    const dataInvoice  = @json($invoiceData ?? []);
    const dataPiutang  = @json($piutangData ?? []);
    const dataMasuk    = @json($tenantMasukData ?? []);
    const dataKeluar   = @json($tenantKeluarData ?? []);
    const tenantOccupiedData = @json($tenantOccupiedData ?? []);
    const financialByType    = @json($financialByType ?? []);

    const formatRupiah = v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);
    const formatYAxis  = v => v >= 1000000 ? 'Rp '+(v/1000000).toFixed(0)+' Jt' : 'Rp '+v;

    function getChartPalette() {
        const theme = document.documentElement.getAttribute('data-theme') || 'light';
        const isDark = theme === 'dark' || theme === 'midnight';
        return {
            text: isDark ? '#9FB3AC' : '#6B655D',
            grid: isDark ? 'rgba(244, 162, 107, 0.1)' : 'rgba(19, 42, 36, 0.08)',
            pointBg: isDark ? '#152923' : '#FFFDF9'
        };
    }

    let incomeChart, typeChart, flowChart;

    function renderBaseCharts() {
        const pal = getChartPalette();
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = pal.text;

        const scaleOpts = { ticks:{ callback:v=>formatYAxis(v), color:pal.text }, grid:{ color:pal.grid } };

        if (incomeChart) incomeChart.destroy();
        incomeChart = new Chart(document.getElementById('incomeChart'), {
            type:'line',
            data:{
                labels,
                datasets:[
                    { label:'Cashflow', data:dataPayment, borderColor:'#059669', borderWidth:3, fill:true, backgroundColor:'rgba(16,185,129,0.12)', tension:0.4, pointRadius:4, pointBackgroundColor:'#059669', pointBorderColor:pal.pointBg, pointBorderWidth:2 },
                    { label:'Tagihan',  data:dataInvoice, borderColor:'#D97706', borderWidth:2, borderDash:[5,5], pointRadius:0, tension:0.4 },
                    { label:'Piutang',  data:dataPiutang, type:'bar', backgroundColor:'rgba(239,68,68,0.58)', borderRadius:6, borderSkipped:false },
                ]
            },
            options:{
                responsive:true, maintainAspectRatio:false,
                plugins:{ tooltip:{ callbacks:{ label:(c)=>` ${c.dataset.label}: ${formatRupiah(c.raw)}` } }, legend:{ display:false } },
                scales:{ y:scaleOpts, x:{ ticks:{ color:pal.text }, grid:{ color:pal.grid } } }
            }
        });

        if (flowChart) flowChart.destroy();
        flowChart = new Chart(document.getElementById('tenantFlowChart'), {
            type:'bar',
            data:{
                labels,
                datasets:[
                    { label:'Tenant Masuk', data:dataMasuk, backgroundColor:'rgba(194,94,40,0.82)', borderRadius:6 },
                    { label:'Tenant Keluar', data:dataKeluar, backgroundColor:'rgba(239,68,68,0.6)', borderRadius:6 },
                    { label:'Tenant Terisi', data:tenantOccupiedData, type:'line', borderColor:'#059669', borderWidth:2.5, fill:false, tension:0.4, pointRadius:3.5, pointBackgroundColor:'#059669', pointBorderColor:pal.pointBg, pointBorderWidth:2 }
                ]
            },
            options:{
                responsive:true, maintainAspectRatio:false,
                plugins:{ legend:{ display:true, position:'top', labels:{ color:pal.text, boxWidth:12, padding:16 } } },
                scales:{ y:{ beginAtZero:true, ticks:{ stepSize:1, color:pal.text }, grid:{ color:pal.grid } }, x:{ ticks:{ color:pal.text }, grid:{ color:pal.grid } } }
            }
        });

        updateTypeChart();
    }

    function updateTypeChart() {
        const sel  = document.getElementById('typeSelector');
        if(!sel) return;
        const data = financialByType[sel.value];
        if(!data) return;
        const pal = getChartPalette();
        const scaleOpts = { ticks:{ callback:v=>formatYAxis(v), color:pal.text }, grid:{ color:pal.grid } };
        if(typeChart) typeChart.destroy();
        typeChart = new Chart(document.getElementById('tenantTypeFinanceChart'), {
            type:'line',
            data:{
                labels,
                datasets:[
                    { label:'Uang Masuk', data:data.payments, borderColor:'#C25E28', borderWidth:3, tension:0.4, fill:true, backgroundColor:'rgba(194,94,40,0.12)', pointRadius:4, pointBackgroundColor:'#C25E28', pointBorderColor:pal.pointBg, pointBorderWidth:2 },
                    { label:'Piutang',   data:data.piutang, type:'bar', backgroundColor:'rgba(239,68,68,0.58)', borderRadius:6 }
                ]
            },
            options:{
                responsive:true, maintainAspectRatio:false,
                plugins:{ legend:{ display:true, position:'top', labels:{ color:pal.text, boxWidth:12, padding:16 } } },
                scales:{ y:scaleOpts, x:{ ticks:{ color:pal.text }, grid:{ color:pal.grid } } }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', renderBaseCharts);
    window.addEventListener('admin-theme-changed', renderBaseCharts);
</script>
@endsection
