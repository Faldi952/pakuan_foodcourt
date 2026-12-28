@extends('layouts.admin')

@section('title', 'Tenant Masuk')

@section('content')

{{-- ALERTS --}}
@if(session('success'))
<div class="alert alert-success" style="margin-bottom:20px">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    {{ session('success') }}
    <button onclick="this.parentElement.remove()" style="margin-left:auto;background:none;border:none;color:inherit;cursor:pointer;font-size:1.2rem">×</button>
</div>
@endif

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <h1>Tenant Masuk</h1>
        <p>Kelola data penyewa unit food court.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a href="{{ route('admin.tenant-masuk.create') }}" class="btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Tenant
        </a>
        <button onclick="document.getElementById('importSection').classList.toggle('hidden')" class="btn-secondary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Import Excel
        </button>
    </div>
</div>

{{-- IMPORT SECTION --}}
<div id="importSection" class="hidden card-3d" style="padding:24px;margin-bottom:24px">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <p style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.15em;color:var(--text-muted)">Import Data Excel</p>
        <button onclick="document.getElementById('importSection').classList.add('hidden')" style="background:none;border:none;color:var(--text-muted);cursor:pointer" onmouseover="this.style.color='#f87171'" onmouseout="this.style.color='var(--text-muted)'">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
        <div>
            <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:10px;font-weight:500">1. Download format file:</p>
            <a href="{{ route('tenant.import.template') }}" class="btn-secondary" style="font-size:0.8rem">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download Template
            </a>
        </div>
        <div>
            <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:10px;font-weight:500">2. Upload file Excel:</p>
            <form action="{{ route('tenant.import') }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:8px;flex-wrap:wrap">
                @csrf
                <input type="file" name="file" accept=".xlsx,.xls" required class="input-3d" style="flex:1;font-size:0.78rem;padding:8px 12px">
                <button type="submit" class="btn-primary" style="font-size:0.8rem;padding:8px 18px">Import</button>
            </form>
        </div>
    </div>
</div>

{{-- MAIN CONTENT CARD --}}
<div class="card-3d">
    {{-- Toolbar --}}
    <div style="padding:20px 24px;border-bottom:1px solid var(--dark-border)">
        {{-- Search --}}
        <div style="position:relative;margin-bottom:14px">
            <input type="text" id="tenantSearch" placeholder="Cari nama tenant atau kode..."
                   class="input-3d" style="padding-left:42px">
            <svg style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted)" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        {{-- Filter tabs --}}
        <div class="filter-tabs">
            <button id="filter-all" class="filter-tab active" onclick="setFilter('all',this)">Semua</button>
            <button id="filter-selesai" class="filter-tab" onclick="setFilter('selesai',this)">
                <span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:#059669;margin-right:5px;box-shadow:0 0 6px #059669"></span>KTP Selesai
            </button>
            <button id="filter-belum" class="filter-tab" onclick="setFilter('belum',this)">
                <span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:#fbbf24;margin-right:5px;box-shadow:0 0 6px #fbbf24"></span>Belum KTP
            </button>
        </div>
    </div>

    {{-- MOBILE CARDS --}}
    <div id="tenantCardContainer" style="padding:16px;display:grid;gap:12px" class="md-hide">
        @forelse($tenants as $item)
        <div class="tenant-row" style="background:var(--bg-card-solid);border:1px solid rgba(194,94,40,0.1);border-radius:16px;padding:18px;transition:all 0.2s ease"
             data-nama-pemilik="{{ strtolower($item->nama_pemilik) }}"
             data-nama-tenant="{{ strtolower($item->nama_tenant) }}"
             data-kode="{{ strtolower($item->kode_tenant) }}"
             data-ktp="{{ $item->ktp_path ? 'selesai' : 'belum' }}"
             onmouseover="this.style.borderColor='rgba(194,94,40,0.35)'" onmouseout="this.style.borderColor='rgba(194,94,40,0.1)'">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px">
                <div>
                    <span style="font-size:9px;font-weight:800;color:#C25E28;background:rgba(194,94,40,0.12);border:1px solid rgba(194,94,40,0.25);padding:3px 10px;border-radius:6px;text-transform:uppercase;font-family:monospace">{{ $item->kode_tenant }}</span>
                    <h3 style="font-size:1rem;font-weight:700;color:var(--text-main);text-transform:uppercase;margin-top:8px;margin-bottom:2px">{{ $item->nama_tenant }}</h3>
                    <p style="font-size:0.78rem;color:var(--text-muted)">Pemilik: {{ $item->nama_pemilik }}</p>
                </div>
                @if($item->ktp_path)
                    <span style="width:30px;height:30px;background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.3);border-radius:10px;display:flex;align-items:center;justify-content:center" title="KTP Terverifikasi">
                        <svg width="14" height="14" fill="#059669" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    </span>
                @else
                    <span style="width:30px;height:30px;background:rgba(251,191,36,0.12);border:1px solid rgba(251,191,36,0.3);border-radius:10px;display:flex;align-items:center;justify-content:center" title="KTP Belum Ada">
                        <svg width="14" height="14" fill="#fbbf24" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    </span>
                @endif
            </div>
            <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:var(--text-muted);margin-bottom:14px">
                <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                {{ \Carbon\Carbon::parse($item->tanggal_sewa)->translatedFormat('d M Y') }}
            </div>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px">
                <a href="{{ route('admin.tenant-masuk.show', $item) }}" class="icon-btn icon-btn-blue" style="width:100%;height:44px;border-radius:12px;flex-direction:column;gap:4px">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span style="font-size:9px;font-weight:700;text-transform:uppercase">Detail</span>
                </a>
                <a href="{{ route('admin.tenant-masuk.edit', $item) }}" class="icon-btn icon-btn-amber" style="width:100%;height:44px;border-radius:12px;flex-direction:column;gap:4px">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span style="font-size:9px;font-weight:700;text-transform:uppercase">Edit</span>
                </a>
                <form action="{{ route('admin.tenant-masuk.destroy', $item) }}" method="POST" style="display:contents" onsubmit="return confirm('Hapus tenant ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon-btn icon-btn-red" style="width:100%;height:44px;border-radius:12px;flex-direction:column;gap:4px">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span style="font-size:9px;font-weight:700;text-transform:uppercase">Hapus</span>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div style="padding:60px;text-align:center;color:var(--text-muted)">Belum ada data tenant.</div>
        @endforelse
    </div>

    {{-- DESKTOP TABLE --}}
    <div id="tenantTableBody" style="overflow-x:auto;padding:8px 16px 16px" class="md-show-block">
        <table class="table-3d">
            <thead>
                <tr>
                    <th>No</th><th>Kode</th><th>Tenant</th><th>Pemilik</th><th>Tgl Sewa</th>
                    <th style="text-align:center">Status KTP</th><th style="text-align:right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tenants as $item)
                <tr class="tenant-row"
                    data-nama-pemilik="{{ strtolower($item->nama_pemilik) }}"
                    data-nama-tenant="{{ strtolower($item->nama_tenant) }}"
                    data-kode="{{ strtolower($item->kode_tenant) }}"
                    data-ktp="{{ $item->ktp_path ? 'selesai' : 'belum' }}">
                    <td style="color:var(--text-muted)">{{ $loop->iteration }}</td>
                    <td><span style="font-size:10px;font-weight:800;color:#C25E28;background:rgba(194,94,40,0.12);border:1px solid rgba(194,94,40,0.25);padding:4px 10px;border-radius:8px;text-transform:uppercase;font-family:monospace">{{ $item->kode_tenant }}</span></td>
                    <td style="font-weight:700;color:var(--text-main);text-transform:uppercase">{{ $item->nama_tenant }}</td>
                    <td>{{ $item->nama_pemilik }}</td>
                    <td style="font-size:0.82rem">{{ \Carbon\Carbon::parse($item->tanggal_sewa)->translatedFormat('d M Y') }}</td>
                    <td style="text-align:center">
                        @if($item->ktp_path)
                            <span class="badge badge-success">Terverifikasi</span>
                        @else
                            <span class="badge badge-warning">Belum Ada</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;justify-content:flex-end;gap:6px">
                            <a href="{{ route('admin.tenant-masuk.show', $item) }}" class="icon-btn icon-btn-blue" title="Lihat">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('admin.tenant-masuk.edit', $item) }}" class="icon-btn icon-btn-amber" title="Edit">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.tenant-masuk.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tenant ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Footer --}}
    <div style="padding:14px 24px;border-top:1px solid var(--dark-border);display:flex;justify-content:space-between;align-items:center">
        <p style="font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.12em;font-weight:600">Total Data: {{ count($tenants) }}</p>
        <p style="font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.12em;font-weight:600">Pakuan Food Court</p>
    </div>
</div>

<style>
    @media (min-width: 768px) {
        .md-hide { display: none !important; }
        .md-show-block { display: block !important; }
    }
    @media (max-width: 767px) {
        .md-show-block { display: none !important; }
    }
</style>

<script>
let currentFilter = 'all';

function setFilter(val, btn) {
    currentFilter = val;
    document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    filterTable();
}

function filterTable() {
    const term = (document.getElementById('tenantSearch')?.value || '').toLowerCase().trim();
    document.querySelectorAll('.tenant-row').forEach(row => {
        const namaPemilik  = (row.dataset.namaPemilik  || '').toLowerCase();
        const namaTenant   = (row.dataset.namaTenant   || '').toLowerCase();
        const kode         = (row.dataset.kode         || '').toLowerCase();
        const ktpStatus    = row.dataset.ktp || 'belum';
        const matchSearch  = !term || namaPemilik.includes(term) || namaTenant.includes(term) || kode.includes(term);
        const matchFilter  = currentFilter === 'all' || currentFilter === ktpStatus;
        row.style.display  = (matchSearch && matchFilter) ? '' : 'none';
    });
}

const searchInput = document.getElementById('tenantSearch');
if (searchInput) searchInput.addEventListener('keyup', filterTable);
</script>
@endsection
