@extends('layouts.admin')

@section('title', 'Monitoring Pembayaran')
@section('body_class', 'force-light-theme')

@section('content')

    {{-- LOGIC PHP --}}
    @php
        $currentYear = date('Y');
        $tahunPilihan = request('tahun', $currentYear);
        $tahunLalu = (int)$tahunPilihan - 1;
        $search = request('search');

        $monitoringsCollection = collect($monitorings ?? []);

        if ($search) {
            $monitoringsCollection = $monitoringsCollection->filter(function ($item) use ($search) {
                return stripos($item['nama_tenant'], $search) !== false ||
                       stripos($item['kode_tenant'], $search) !== false;
            });
        }

        $monitoringsCollection = $monitoringsCollection->sortBy(function ($item) {
            return ($item['status_tenant'] === 'keluar') ? 1 : 0;
        });

        $totalTenant = $monitoringsCollection->count();
        $totalSisaHutang = $monitoringsCollection->sum('total_sisa');
        $tenantLunasCount = $monitoringsCollection->filter(fn($m) => $m['total_sisa'] <= 0)->count();
        $tenantKeluarCount = $monitoringsCollection->filter(fn($m) => $m['status_tenant'] == 'keluar')->count();

        $yearRange = range($currentYear + 1, 2023);
        $namaBulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    @endphp

    <div class="px-2 sm:px-4 pb-10 space-y-6">

        <!-- Header -->
        <header class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-4 rounded-2xl shadow-sm border border-slate-100">
            <div class="text-center md:text-left">
                <h1 class="text-xl md:text-2xl font-black text-slate-800 tracking-tight uppercase italic">Monitoring Pembayaran</h1>
                <p class="text-xs text-slate-400">Status iuran bulanan tenant tahun {{ $tahunPilihan }}</p>
            </div>

            <div class="flex items-center gap-3 bg-slate-50 p-2 rounded-full px-4 border border-slate-200">
                <div class="flex flex-col text-right leading-tight">
                    <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name }}</span>
                    <span class="text-[10px] text-gray-500 uppercase">{{ Auth::user()->role }}</span>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0F172A&color=fff&bold=true"
                     alt="User" class="h-8 w-8 rounded-full border-2 border-white shadow-sm">
            </div>
        </header>

        <!-- KPI Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-blue-600 rounded-2xl p-5 text-white shadow-lg shadow-blue-100">
                <p class="text-[10px] font-black uppercase tracking-widest opacity-80 italic leading-none">Total Unit</p>
                <p class="text-2xl font-black mt-2">{{ $totalTenant }} <span class="text-xs font-normal opacity-70">Tenant</span></p>
            </div>
            <div class="bg-white rounded-2xl p-5 border-l-4 border-rose-500 shadow-sm">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic leading-none">Total Tunggakan</p>
                <p class="text-xl font-black text-rose-600 mt-2 truncate">Rp {{ number_format($totalSisaHutang, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-2xl p-5 border-l-4 border-emerald-500 shadow-sm">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest italic leading-none">Status Lunas</p>
                <p class="text-2xl font-black text-emerald-600 mt-2">{{ $tenantLunasCount }} <span class="text-xs text-gray-400">Unit</span></p>
            </div>
        </section>

        <!-- Toolbar -->
        <div class="flex flex-col lg:flex-row gap-4 justify-between items-center bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex flex-col sm:flex-row items-center gap-2 w-full lg:w-auto">
                <select name="tahun" onchange="window.location.href='?tahun='+this.value"
                        class="w-full sm:w-40 rounded-xl border-slate-200 text-sm font-bold text-slate-600 focus:ring-blue-500">
                    @foreach($yearRange as $year)
                        <option value="{{ $year }}" {{ $tahunPilihan == $year ? 'selected' : '' }}>Tahun {{ $year }}</option>
                    @endforeach
                </select>

                <a href="{{ route('admin.monitoring.export', ['tahun' => $tahunPilihan, 'search' => request('search')]) }}"
                   class="w-full sm:w-auto flex items-center justify-center gap-2 px-5 py-2.5 bg-green-600 text-white text-xs font-black uppercase rounded-xl hover:bg-green-700 transition shadow-lg shadow-green-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export Excel
                </a>
            </div>

            <form action="{{ url()->current() }}" method="GET" class="w-full lg:w-72 relative">
                <input type="hidden" name="tahun" value="{{ $tahunPilihan }}">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full pl-10 pr-4 py-2.5 text-sm border-slate-200 rounded-xl focus:ring-blue-500 shadow-sm"
                       placeholder="Cari nama atau kode tenant...">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/></svg>
            </form>
        </div>

        <!-- TAMPILAN HP (CARD VIEW) -->
        <div class="lg:hidden space-y-4">
            @forelse ($monitoringsCollection as $item)
                @php $isKeluar = $item['status_tenant'] === 'keluar'; @endphp
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 {{ $isKeluar ? 'opacity-60 grayscale' : '' }}">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center font-bold text-blue-600 border border-blue-200 uppercase">
                                {{ substr($item['nama_tenant'], 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-black text-gray-800 text-sm leading-tight uppercase">{{ $item['nama_tenant'] }}</h3>
                                <p class="text-[10px] text-gray-400 font-mono">{{ $item['kode_tenant'] }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] text-gray-400 uppercase font-black">Total Sisa</p>
                            <p class="text-sm font-black {{ $item['total_sisa'] > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                Rp {{ number_format($item['total_sisa'], 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <!-- Grid Status Bulan di HP (4 kolom x 3 baris) -->
                    <div class="grid grid-cols-4 gap-2 py-3 border-t border-slate-50">
                        @for ($m = 1; $m <= 12; $m++)
                            @php
                                $bulanTahun = str_pad($m, 2, '0', STR_PAD_LEFT) . '/' . $tahunPilihan;
                                $sisaBulan = $item['data_bulan'][$bulanTahun]['sisa'] ?? null;
                            @endphp
                            <div class="flex flex-col items-center p-1 rounded-lg {{ $sisaBulan === null ? 'bg-gray-50' : ($sisaBulan > 0 ? 'bg-rose-50' : 'bg-emerald-50') }}">
                                <span class="text-[8px] font-black uppercase text-gray-400 mb-0.5">{{ $namaBulan[$m-1] }}</span>
                                @if($sisaBulan === null)
                                    <span class="text-gray-200 text-[10px]">•</span>
                                @elseif($sisaBulan > 0)
                                    <span class="text-rose-600 text-[9px] font-black leading-none">{{ number_format($sisaBulan/1000, 0) }}k</span>
                                @else
                                    <svg class="w-2.5 h-2.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/></svg>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>
            @empty
                <div class="bg-white p-10 rounded-2xl text-center text-gray-400 border-2 border-dashed">Data tidak ditemukan.</div>
            @endforelse
        </div>

        <!-- TAMPILAN LAPTOP (TABLE VIEW) -->
        <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[1200px]">
                    <thead class="bg-slate-50 text-[10px] font-black text-gray-400 uppercase tracking-[0.1em]">
                        <tr>
                            <th class="px-4 py-4 w-10">No</th>
                            <th class="px-6 py-4 sticky left-0 bg-slate-50 z-10 border-r">Tenant Info</th>
                            <th class="px-4 py-4 text-center bg-amber-50 text-amber-700 border-r">Sisa {{ $tahunLalu }}</th>
                            @foreach ($namaBulan as $bulan)
                                <th class="px-2 py-4 text-center">{{ $bulan }}</th>
                            @endforeach
                            <th class="px-6 py-4 text-right bg-slate-100">Total Sisa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-[11px]">
                        @foreach ($monitoringsCollection as $item)
                            @php $isKeluar = $item['status_tenant'] === 'keluar'; @endphp
                            <tr class="hover:bg-slate-50 transition-colors {{ $isKeluar ? 'grayscale opacity-60' : '' }}">
                                <td class="px-4 py-4 text-gray-400">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 sticky left-0 bg-white group-hover:bg-slate-50 z-10 border-r">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center font-bold text-blue-600 text-xs uppercase">{{ substr($item['nama_tenant'], 0, 1) }}</div>
                                        <div>
                                            <div class="font-black text-gray-800 uppercase leading-none">{{ $item['nama_tenant'] }}</div>
                                            <div class="text-[9px] text-gray-400 mt-0.5">{{ $item['kode_tenant'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center bg-amber-50/30 border-r">
                                    @if(($item['sisa_tahun_lalu'] ?? 0) > 0)
                                        <span class="font-black text-amber-600">Rp {{ number_format($item['sisa_tahun_lalu'], 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-gray-200">•</span>
                                    @endif
                                </td>

                                @for ($m = 1; $m <= 12; $m++)
                                    @php
                                        $bulanTahun = str_pad($m, 2, '0', STR_PAD_LEFT) . '/' . $tahunPilihan;
                                        $sisaBulan = $item['data_bulan'][$bulanTahun]['sisa'] ?? null;
                                    @endphp
                                    <td class="px-2 py-4 text-center whitespace-nowrap">
                                        @if($sisaBulan === null)
                                            <span class="text-gray-200 text-base leading-none">•</span>
                                        @elseif($sisaBulan > 0)
                                            <span class="px-2 py-1 bg-rose-50 text-rose-600 rounded-lg font-black tracking-tighter">{{ number_format($sisaBulan / 1000, 0) }}k</span>
                                        @else
                                            <div class="w-5 h-5 bg-emerald-100 text-emerald-600 rounded-full mx-auto flex items-center justify-center border border-emerald-200 shadow-sm">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                        @endif
                                    </td>
                                @endfor

                                <td class="px-6 py-4 text-right bg-slate-50 font-black {{ $item['total_sisa'] > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                    Rp {{ number_format($item['total_sisa'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <footer class="text-center text-slate-400 text-[10px] font-bold uppercase tracking-widest pt-8 border-t border-slate-50">
            © {{ date('Y') }} • Pakuan Food Court
        </footer>
    </div>
@endsection
