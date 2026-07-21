@extends('layouts.admin')

@section('title', 'Dashboard Executive')

@section('content')
<style>
    /* ── Dashboard Specific ── */
    .hero-banner {
        position: relative;
        border-radius: 24px;
        padding: 36px 40px;
        overflow: hidden;
        margin-bottom: 28px;
        background: linear-gradient(135deg, #0e0d2e 0%, #1a153f 40%, #0d1a3a 100%);
        border: 1px solid rgba(108,71,255,0.25);
    }
    .hero-banner::before {
        content: '';
        position: absolute; inset: 0;
        background:
            radial-gradient(ellipse 60% 80% at 80% -10%, rgba(108,71,255,0.35) 0%, transparent 60%),
            radial-gradient(ellipse 40% 60% at 10% 100%, rgba(0,216,255,0.2) 0%, transparent 60%);
    }
    .hero-grid {
        position: absolute; inset: 0;
        background-image:
            linear-gradient(rgba(108,71,255,0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(108,71,255,0.06) 1px, transparent 1px);
        background-size: 40px 40px;
    }
    .hero-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(60px);
        animation: orb-float 8s ease-in-out infinite;
    }
    @keyframes orb-float {
        0%,100% { transform: translateY(0) scale(1); }
        50%      { transform: translateY(-20px) scale(1.05); }
    }

    .stat-number {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 2.4rem; font-weight: 800;
        background: linear-gradient(135deg, #fff, rgba(255,255,255,0.7));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        line-height: 1;
    }

    .step-card {
        background: rgba(22,24,49,0.6);
        border: 1px solid rgba(108,71,255,0.15);
        border-radius: 18px;
        padding: 20px;
        position: relative; overflow: hidden;
        transition: all 0.3s ease;
        text-decoration: none; display: block;
    }
    .step-card:hover {
        border-color: rgba(108,71,255,0.4);
        transform: translateY(-4px);
        box-shadow: 0 16px 40px rgba(108,71,255,0.15);
    }
    .step-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 2px;
        background: var(--gradient);
        border-radius: 18px 18px 0 0;
    }

    .chart-wrap {
        background: var(--dark-card);
        border: 1px solid var(--dark-border);
        border-radius: 22px;
        padding: 28px;
        position: relative; overflow: hidden;
        margin-bottom: 24px;
    }
    .chart-wrap::after {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 1px;
        background: linear-gradient(90deg, transparent, rgba(108,71,255,0.5), transparent);
    }
    .chart-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.15rem; font-weight: 700; color: #fff; margin-bottom: 4px;
    }
    .chart-sub { font-size: 0.78rem; color: var(--text-muted); margin-bottom: 24px; }
    .chart-container { position: relative; height: 280px; }
    @media (min-width: 768px) { .chart-container { height: 340px; } }

    .unit-card {
        background: linear-gradient(135deg, #0e0d2e, #1a153f);
        border: 1px solid rgba(108,71,255,0.25);
        border-radius: 22px;
        padding: 28px;
        position: relative; overflow: hidden;
    }
    .unit-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 12px 16px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px;
        margin-bottom: 8px;
    }
</style>

<!-- HERO BANNER -->
<div class="hero-banner">
    <div class="hero-grid"></div>
    <div class="hero-orb" style="width:300px;height:300px;background:rgba(108,71,255,0.25);top:-100px;right:-80px;"></div>
    <div class="hero-orb" style="width:180px;height:180px;background:rgba(0,216,255,0.15);bottom:-60px;left:-40px;animation-delay:-3s"></div>

    <div style="position:relative;z-index:2;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:20px">
        <div>
            <div style="display:inline-flex;align-items:center;gap:8px;padding:5px 14px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.12);border-radius:999px;margin-bottom:14px">
                <span style="width:7px;height:7px;border-radius:50%;background:#00ff94;box-shadow:0 0 10px #00ff94;animation:pulse-dot 2s infinite"></span>
                <span style="font-size:10px;color:rgba(255,255,255,0.75);font-weight:600;text-transform:uppercase;letter-spacing:0.1em">Live Dashboard</span>
            </div>
            <h1 style="font-family:'Space Grotesk',sans-serif;font-size:clamp(1.6rem,4vw,2.4rem);font-weight:800;color:#fff;line-height:1.2">
                Selamat datang,<br>
                <span style="background:linear-gradient(90deg,#a78bfa,#00d8ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent">
                    {{ Auth::user()->name }}
                </span>
            </h1>
        </div>

        <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
            <div style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);padding:12px 18px;border-radius:16px;display:flex;align-items:center;gap:12px">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6c47ff&color=fff&size=128&bold=true"
                     style="width:44px;height:44px;border-radius:12px;border:2px solid rgba(108,71,255,0.4)">
                <div>
                    <p style="color:#fff;font-weight:700;font-size:0.875rem">{{ Auth::user()->name }}</p>
                    <p style="color:#818cf8;font-size:10px;text-transform:uppercase;letter-spacing:0.12em;font-weight:600">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" onclick="return confirm('Yakin ingin keluar?')"
                    style="width:48px;height:48px;background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);border-radius:14px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.2s"
                    onmouseover="this.style.background='rgba(239,68,68,0.3)'" onmouseout="this.style.background='rgba(239,68,68,0.15)'">
                    <svg width="20" height="20" fill="none" stroke="#f87171" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ALUR PENDAFTARAN TENANT -->
<div class="chart-wrap" style="margin-bottom:24px">
    <div class="chart-title">Alur Pendaftaran Tenant</div>
    <div class="chart-sub">Tahapan proses masuknya tenant baru</div>
    @php
        $steps = [
            ['n'=>1,'t'=>'Proposal Masuk','d'=>'Calon tenant submit data menu.','grad'=>'linear-gradient(135deg,#6c47ff,#8b6dff)','glow'=>'rgba(108,71,255,0.4)','route'=>'admin.proposal.index'],
            ['n'=>2,'t'=>'Seleksi & Review','d'=>'Proses interview & testing.','grad'=>'linear-gradient(135deg,#a855f7,#ec4899)','glow'=>'rgba(168,85,247,0.4)','route'=>'admin.seleksi-proposal.index'],
            ['n'=>3,'t'=>'Status Approval','d'=>'Otomatis update ACC/Tolak.','grad'=>'linear-gradient(135deg,#f59e0b,#f97316)','glow'=>'rgba(245,158,11,0.4)','route'=>null],
            ['n'=>4,'t'=>'Tenant Masuk','d'=>'Konversi jadi Tenant Aktif.','grad'=>'linear-gradient(135deg,#10b981,#06b6d4)','glow'=>'rgba(16,185,129,0.4)','route'=>'admin.tenant-masuk.index'],
        ];
    @endphp
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px">
        @foreach($steps as $s)
            <{{ $s['route'] ? 'a href='.route($s['route']) : 'div' }}
                class="step-card"
                style="--gradient:{{ $s['grad'] }}"
                @if($s['route']) @endif>
                <div style="width:44px;height:44px;border-radius:14px;background:{{ $s['grad'] }};display:flex;align-items:center;justify-content:center;margin-bottom:14px;box-shadow:0 8px 20px {{ $s['glow'] }}">
                    <span style="font-family:'Space Grotesk',sans-serif;font-size:1.2rem;font-weight:800;color:#fff">{{ $s['n'] }}</span>
                </div>
                <h4 style="font-weight:700;color:#fff;font-size:0.9rem;margin-bottom:4px">{{ $s['t'] }}</h4>
                <p style="font-size:0.78rem;color:var(--text-muted);line-height:1.5">{{ $s['d'] }}</p>
            </{{ $s['route'] ? 'a' : 'div' }}>
        @endforeach
    </div>
</div>

<!-- FILTER BAR -->
<div style="background:var(--dark-card);border:1px solid var(--dark-border);border-radius:18px;padding:18px 24px;margin-bottom:24px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:14px">
    <div style="display:flex;align-items:center;gap:12px">
        <div style="width:38px;height:38px;border-radius:12px;background:linear-gradient(135deg,#6c47ff,#8b6dff);display:flex;align-items:center;justify-content:center;box-shadow:0 6px 18px rgba(108,71,255,0.35)">
            <svg width="18" height="18" fill="none" stroke="white" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <span style="font-weight:700;color:#fff;font-size:0.9rem">Filter Periode</span>
    </div>

    <form action="{{ route('admin.dashboard') }}" method="GET" style="display:flex;align-items:center;gap:10px">
        <div style="display:flex;align-items:center;gap:6px;background:rgba(108,71,255,0.1);border:1px solid var(--dark-border);border-radius:12px;padding:8px 14px">
            <select name="start_year" onchange="this.form.submit()" class="input-3d" style="background:transparent;border:none;padding:0;width:auto;box-shadow:none;font-weight:700;color:#fff">
                @foreach($availableYears as $year) <option value="{{ $year }}" {{ $startYear == $year ? 'selected' : '' }} style="background:#161831">{{ $year }}</option> @endforeach
            </select>
            <svg width="16" height="16" fill="none" stroke="rgba(108,71,255,0.7)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <select name="end_year" onchange="this.form.submit()" class="input-3d" style="background:transparent;border:none;padding:0;width:auto;box-shadow:none;font-weight:700;color:#fff">
                @foreach($availableYears as $year) <option value="{{ $year }}" {{ $endYear == $year ? 'selected' : '' }} style="background:#161831">{{ $year }}</option> @endforeach
            </select>
        </div>
    </form>
</div>

<!-- STAT CARDS -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:18px;margin-bottom:24px">
    @php
        $statItems = [
            ['t'=>'Unit Tersedia','v'=>$totalKapasitas,'grad'=>'linear-gradient(135deg,#60a5fa,#06b6d4)','glow'=>'rgba(96,165,250,0.3)','bg'=>'rgba(96,165,250,0.08)','i'=>'<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
            ['t'=>'Occupancy Rate','v'=>$totalKapasitas>0?round($totalTenantAktif/$totalKapasitas*100).'%':'0%','grad'=>'linear-gradient(135deg,#10b981,#06b6d4)','glow'=>'rgba(16,185,129,0.3)','bg'=>'rgba(16,185,129,0.08)','i'=>'<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'],
            ['t'=>'Tenant Aktif','v'=>$totalTenantAktif,'grad'=>'linear-gradient(135deg,#a855f7,#6c47ff)','glow'=>'rgba(168,85,247,0.3)','bg'=>'rgba(168,85,247,0.08)','i'=>'<path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>'],
        ];
    @endphp
    @foreach($statItems as $s)
    <div class="stat-card" style="background:var(--dark-card)">
        <div style="display:flex;justify-content:space-between;align-items:flex-start">
            <div>
                <p style="font-size:9px;text-transform:uppercase;letter-spacing:0.15em;color:var(--text-muted);font-weight:700;margin-bottom:10px">{{ $s['t'] }}</p>
                <div class="stat-number">{{ $s['v'] }}</div>
            </div>
            <div style="width:48px;height:48px;border-radius:15px;background:{{ $s['grad'] }};display:flex;align-items:center;justify-content:center;box-shadow:0 8px 20px {{ $s['glow'] }};flex-shrink:0">
                <svg width="22" height="22" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">{!! $s['i'] !!}</svg>
            </div>
        </div>
        <div style="height:3px;border-radius:999px;background:{{ $s['grad'] }};margin-top:20px;opacity:0.5"></div>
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
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <div style="display:flex;align-items:center;gap:7px;padding:6px 14px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.25);border-radius:10px">
                <span style="width:8px;height:8px;border-radius:50%;background:#10b981;box-shadow:0 0 8px #10b981"></span>
                <span style="font-size:10px;font-weight:700;color:#10b981">Cashflow</span>
            </div>
            <div style="display:flex;align-items:center;gap:7px;padding:6px 14px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);border-radius:10px">
                <span style="width:8px;height:8px;border-radius:4px;background:#f43f5e;box-shadow:0 0 8px #f43f5e"></span>
                <span style="font-size:10px;font-weight:700;color:#f43f5e">Piutang</span>
            </div>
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
        <div style="background:rgba(108,71,255,0.1);border:1px solid rgba(108,71,255,0.25);border-radius:12px;padding:4px">
            <select id="typeSelector" onchange="updateTypeChart()" class="input-3d" style="background:transparent;border:none;box-shadow:none;font-weight:700;padding:6px 12px;min-width:160px">
                @foreach($jenisTenants as $jt) <option value="{{ $jt->jenis_tenant }}" style="background:#161831">{{ $jt->jenis_tenant }}</option> @endforeach
            </select>
        </div>
    </div>
    <div class="chart-container"><canvas id="tenantTypeFinanceChart"></canvas></div>
</div>

<!-- SECONDARY SECTION -->
<div style="display:grid;grid-template-columns:1fr;gap:20px">
    <div style="display:grid;grid-template-columns:1fr minmax(240px,320px);gap:20px" class="secondary-grid">
        <div class="chart-wrap" style="margin-bottom:0">
            <div class="chart-title">Arus Keluar Masuk Tenant</div>
            <div class="chart-sub">Event masuk & keluar per periode</div>
            <div class="chart-container" style="height:240px"><canvas id="tenantFlowChart"></canvas></div>
        </div>

        <div class="unit-card">
            <div style="position:absolute;top:-30%;right:-20%;width:200px;height:200px;background:rgba(108,71,255,0.15);border-radius:50%;filter:blur(50px)"></div>
            <div style="position:relative;z-index:1">
                <p style="font-family:'Space Grotesk',sans-serif;font-size:1rem;font-weight:700;color:#fff;margin-bottom:20px">Unit Realtime</p>
                <div class="unit-row">
                    <div style="display:flex;align-items:center;gap:8px">
                        <span style="width:8px;height:8px;border-radius:50%;background:#00ff94;box-shadow:0 0 8px #00ff94"></span>
                        <span style="font-size:0.82rem;color:var(--text-muted)">Terisi</span>
                    </div>
                    <span style="font-weight:800;color:#00ff94;font-size:1.1rem">{{ $totalTenantAktif }}</span>
                </div>
                <div class="unit-row">
                    <div style="display:flex;align-items:center;gap:8px">
                        <span style="width:8px;height:8px;border-radius:50%;background:#f87171;box-shadow:0 0 8px #f87171"></span>
                        <span style="font-size:0.82rem;color:var(--text-muted)">Kosong</span>
                    </div>
                    <span style="font-weight:800;color:#f87171;font-size:1.1rem">{{ $totalTenantNonAktif }}</span>
                </div>
                <div style="margin-top:20px;padding-top:20px;border-top:1px solid rgba(108,71,255,0.15);display:flex;justify-content:space-between;align-items:flex-end">
                    <div>
                        <p style="font-size:9px;text-transform:uppercase;letter-spacing:0.12em;color:var(--text-muted);margin-bottom:4px">Occupancy</p>
                        <p style="font-family:'Space Grotesk',sans-serif;font-size:2rem;font-weight:800;color:#fff">{{ $totalKapasitas>0?round($totalTenantAktif/$totalKapasitas*100):0 }}%</p>
                    </div>
                    <a href="{{ route('admin.tenant-masuk.index') }}" class="btn-primary" style="font-size:0.78rem;padding:8px 16px">Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        .secondary-grid { grid-template-columns: 1fr !important; }
    }
</style>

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

    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = 'rgba(123,126,168,0.9)';

    const gridColor = 'rgba(108,71,255,0.08)';
    const scaleOpts = { ticks:{ callback:v=>formatYAxis(v) }, grid:{ color:gridColor } };

    // 1. INCOME CHART
    new Chart(document.getElementById('incomeChart'), {
        type:'line',
        data:{
            labels,
            datasets:[
                { label:'Cashflow', data:dataPayment, borderColor:'#10b981', borderWidth:3, fill:true, backgroundColor:'rgba(16,185,129,0.07)', tension:0.4, pointRadius:4, pointBackgroundColor:'#10b981', pointBorderColor:'#0a0b14', pointBorderWidth:2 },
                { label:'Tagihan',  data:dataInvoice, borderColor:'#fbbf24', borderWidth:2, borderDash:[5,5], pointRadius:0, tension:0.4 },
                { label:'Piutang',  data:dataPiutang, type:'bar', backgroundColor:'rgba(244,63,94,0.5)', borderRadius:6, borderSkipped:false },
            ]
        },
        options:{
            responsive:true, maintainAspectRatio:false,
            plugins:{ tooltip:{ callbacks:{ label:(c)=>` ${c.dataset.label}: ${formatRupiah(c.raw)}` } }, legend:{ display:false } },
            scales:{ y:scaleOpts, x:{ grid:{ color:gridColor } } }
        }
    });

    // 2. TYPE FINANCE CHART
    let typeChart;
    function updateTypeChart() {
        const sel  = document.getElementById('typeSelector');
        if(!sel) return;
        const data = financialByType[sel.value];
        if(!data) return;
        if(typeChart) typeChart.destroy();
        typeChart = new Chart(document.getElementById('tenantTypeFinanceChart'), {
            type:'line',
            data:{
                labels,
                datasets:[
                    { label:'Uang Masuk', data:data.payments, borderColor:'#818cf8', borderWidth:3, tension:0.4, fill:true, backgroundColor:'rgba(129,140,248,0.07)', pointRadius:4, pointBackgroundColor:'#818cf8', pointBorderColor:'#0a0b14', pointBorderWidth:2 },
                    { label:'Piutang',   data:data.piutang, type:'bar', backgroundColor:'rgba(244,63,94,0.5)', borderRadius:6 }
                ]
            },
            options:{
                responsive:true, maintainAspectRatio:false,
                plugins:{ legend:{ display:true, position:'top', labels:{ color:'rgba(123,126,168,0.9)', boxWidth:12, padding:16 } } },
                scales:{ y:scaleOpts, x:{ grid:{ color:gridColor } } }
            }
        });
    }

    // 3. FLOW CHART
    new Chart(document.getElementById('tenantFlowChart'), {
        type:'bar',
        data:{
            labels,
            datasets:[
                { label:'Tenant Masuk', data:dataMasuk, backgroundColor:'rgba(129,140,248,0.7)', borderRadius:6 },
                { label:'Tenant Keluar', data:dataKeluar, backgroundColor:'rgba(244,63,94,0.6)', borderRadius:6 },
                { label:'Tenant Terisi', data:tenantOccupiedData, type:'line', borderColor:'#00ff94', borderWidth:2, fill:false, tension:0.4, pointRadius:3, pointBackgroundColor:'#00ff94', pointBorderColor:'#0a0b14', pointBorderWidth:2 }
            ]
        },
        options:{
            responsive:true, maintainAspectRatio:false,
            plugins:{ legend:{ display:true, position:'top', labels:{ color:'rgba(123,126,168,0.9)', boxWidth:12, padding:16 } } },
            scales:{ y:{ beginAtZero:true, ticks:{ stepSize:1 }, grid:{ color:gridColor } }, x:{ grid:{ color:gridColor } } }
        }
    });

    document.addEventListener('DOMContentLoaded', updateTypeChart);
</script>
@endsection
