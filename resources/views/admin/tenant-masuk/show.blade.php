@extends('layouts.admin')

@section('title', 'Detail Tenant • ' . $tenantMasuk->nama_tenant)

@section('content')
<style>
    @media (max-width: 640px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
        .header-actions {
            width: 100%;
            display: flex;
        }
        .header-actions a {
            flex: 1;
            justify-content: center;
        }
        .menu-grid-admin {
            grid-template-columns: 1fr !important;
        }
    }
    @media (max-width: 768px) {
        .mobile-bottom-space {
            padding-bottom: 80px !important;
        }
    }
</style>

<div class="mobile-bottom-space">
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.tenant-masuk.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#C25E28'" onmouseout="this.style.color='var(--text-muted)'">Tenant Masuk</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Detail</span>
        </div>
        <h1>{{ $tenantMasuk->nama_tenant }}</h1>
        <p>Kode: <span style="color:#0D9488;font-family:monospace;font-weight:700;font-size:0.9rem;padding:2px 6px;background:rgba(0,216,255,0.1);border-radius:4px">{{ $tenantMasuk->kode_tenant }}</span></p>
    </div>
    
    <div class="header-actions" style="display:flex;gap:12px">
        <a href="{{ route('admin.tenant-masuk.print', $tenantMasuk) }}" target="_blank" class="btn-primary" style="background:linear-gradient(135deg,#db2777,#be185d);box-shadow:0 4px 16px rgba(219,39,119,0.3)">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"/></svg>
            Print
        </a>
        <a href="{{ route('admin.tenant-masuk.index') }}" class="btn-secondary">Kembali</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;margin-bottom:32px">
    <div class="card-3d" style="padding:24px;border-top:3px solid var(--accent)">
        <h2 style="font-size:1rem;color:var(--text-primary);font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:8px">
            <svg width="20" height="20" fill="none" stroke="var(--accent)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Data Pemilik
        </h2>
        <div style="display:flex;flex-direction:column;gap:12px">
            <div><p style="font-size:0.8rem;color:var(--text-muted);font-weight:600">Nama</p><p style="font-size:0.9rem;color:var(--text-main)">{{ $tenantMasuk->nama_pemilik }}</p></div>
            <div><p style="font-size:0.8rem;color:var(--text-muted);font-weight:600">WhatsApp</p><p style="font-size:0.9rem;color:var(--text-main)">{{ $tenantMasuk->no_whatsapp }}</p></div>
            <div><p style="font-size:0.8rem;color:var(--text-muted);font-weight:600">Tanggal Sewa</p><p style="font-size:0.9rem;color:var(--text-main)">{{ \Carbon\Carbon::parse($tenantMasuk->tanggal_sewa)->format('d M Y') }}</p></div>
            @if($tenantMasuk->ktp_path)
                <div>
                    <p style="font-size:0.8rem;color:var(--text-muted);font-weight:600;margin-bottom:4px">KTP</p>
                    @if(preg_match('/\.(jpg|jpeg|png)$/i', $tenantMasuk->ktp_path))
                        <div style="width:140px;height:90px;border-radius:10px;overflow:hidden;border:1px solid rgba(0,216,255,0.3);margin-bottom:6px">
                            <a href="{{ asset('storage/' . $tenantMasuk->ktp_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $tenantMasuk->ktp_path) }}" style="width:100%;height:100%;object-fit:cover" alt="KTP {{ $tenantMasuk->nama_pemilik }}">
                            </a>
                        </div>
                    @endif
                    <a href="{{ asset('storage/' . $tenantMasuk->ktp_path) }}" target="_blank" style="font-size:0.8rem;color:#0D9488;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Lihat Dokumen
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="card-3d" style="padding:24px;border-top:3px solid #059669">
        <h2 style="font-size:1rem;color:var(--text-primary);font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:8px">
            <svg width="20" height="20" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Data Tenant
        </h2>
        <div style="display:flex;flex-direction:column;gap:12px">
            <div><p style="font-size:0.8rem;color:var(--text-muted);font-weight:600">Nama Tenant</p><p style="font-size:0.9rem;color:var(--text-main)">{{ $tenantMasuk->nama_tenant }}</p></div>
            <div>
                <p style="font-size:0.8rem;color:var(--text-muted);font-weight:600;margin-bottom:6px">Foto Tenant</p>
                @if($tenantMasuk->foto_tenant_path)
                    <div style="width:120px;height:120px;border-radius:12px;overflow:hidden;border:1px solid rgba(16,185,129,0.3)">
                        <img src="{{ asset('storage/' . $tenantMasuk->foto_tenant_path) }}" style="width:100%;height:100%;object-fit:cover">
                    </div>
                @else
                    <div style="width:120px;height:120px;border-radius:12px;border:1px dashed var(--dark-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:0.75rem">No Photo</div>
                @endif
            </div>
        </div>
    </div>

    <div class="card-3d" style="padding:24px;border-top:3px solid #0D9488">
        <h2 style="font-size:1rem;color:var(--text-primary);font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:8px">
            <svg width="20" height="20" fill="none" stroke="#0D9488" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Ringkasan
        </h2>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;text-align:center">
            <div style="background:rgba(194,94,40,0.08);padding:16px;border-radius:16px;border:1px solid rgba(194,94,40,0.2)">
                <p style="font-size:1.8rem;font-weight:800;color:var(--accent-light);line-height:1">{{ $tenantMasuk->menus->count() }}</p>
                <p style="font-size:0.75rem;font-weight:600;color:var(--text-muted);margin-top:4px">MENU</p>
            </div>
            <div style="background:rgba(16,185,129,0.08);padding:16px;border-radius:16px;border:1px solid rgba(16,185,129,0.2)">
                <p style="font-size:1.8rem;font-weight:800;color:#059669;line-height:1">{{ $tenantMasuk->barangs->count() }}</p>
                <p style="font-size:0.75rem;font-weight:600;color:var(--text-muted);margin-top:4px">BARANG</p>
            </div>
        </div>
        <div style="margin-top:24px;border-top:1px dashed var(--dark-border);padding-top:16px;font-size:0.8rem">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                <span style="color:var(--text-muted)">ID Register</span>
                <span style="color:var(--text-main);font-family:monospace">#{{ $tenantMasuk->id }}</span>
            </div>
            <div style="display:flex;justify-content:space-between">
                <span style="color:var(--text-muted)">Dibuat</span>
                <span style="color:var(--text-main)">{{ $tenantMasuk->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>
    </div>
</div>

<div class="card-3d" style="padding:24px;margin-bottom:24px">
    <h2 style="font-size:1.1rem;color:var(--text-primary);font-weight:700;margin-bottom:20px">Daftar Menu</h2>
    @if($tenantMasuk->menus->isNotEmpty())
        <div class="menu-grid-admin" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(240px,1fr));gap:16px">
            @foreach($tenantMasuk->menus as $menu)
                <div style="background:rgba(10,11,20,0.4);border:1px solid var(--dark-border);border-radius:16px;overflow:hidden;display:flex;flex-direction:column">
                    @if($menu->foto_menu_path)
                        <div style="height:120px;border-bottom:1px solid var(--dark-border)">
                            <img src="{{ asset('storage/' . $menu->foto_menu_path) }}" style="width:100%;height:100%;object-fit:cover">
                        </div>
                    @endif
                    <div style="padding:16px">
                        <p style="font-size:0.9rem;font-weight:700;color:var(--text-main);margin-bottom:4px">{{ $menu->nama_menu }}</p>
                        @if($menu->variants && $menu->variants->isNotEmpty())
                            @php
                                $rasaItems = $menu->variants->where('tipe', '===', 'varian');
                                $legacyVariants = $menu->variants->whereNotIn('tipe', ['ukuran', 'addon', 'varian']);
                                $allRasaItems = $rasaItems->merge($legacyVariants);
                                $toppingItems = $menu->variants->where('tipe', '===', 'addon');

                                // Hitung min & max dari semua ukuran / varian
                                $allPrices = $menu->variants->where('tipe', '!=', 'addon')->pluck('harga')->all();
                                $minHarga = count($allPrices) > 0 ? min($allPrices) : ($menu->harga_menu ?? 0);
                                $maxHarga = count($allPrices) > 0 ? max($allPrices) : ($menu->harga_menu ?? 0);
                            @endphp
                            <p style="font-size:1rem;font-weight:800;color:var(--accent-light);margin-bottom:8px">
                                @if($minHarga == $maxHarga)
                                    Rp {{ number_format($minHarga, 0, ',', '.') }}
                                @else
                                    Rp {{ number_format($minHarga, 0, ',', '.') }} - {{ number_format($maxHarga, 0, ',', '.') }}
                                @endif
                            </p>
                            <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:8px;padding:8px;margin-bottom:10px;display:flex;flex-direction:column;gap:6px">
                                @if($allRasaItems->isNotEmpty())
                                    <div>
                                        <span style="font-size:0.68rem;font-weight:700;color:#c084fc;display:block;margin-bottom:3px">
                                            <i class="bi bi-diagram-3-fill me-1"></i> {{ $allRasaItems->count() }} Varian Rasa:
                                        </span>
                                        <div style="display:flex;flex-direction:column;gap:4px">
                                            @foreach($allRasaItems as $v)
                                                @php
                                                    $subUkurans = $menu->variants->where('tipe', '===', 'ukuran')->where('parent_id', $v->id);
                                                @endphp
                                                <div style="background:rgba(168,85,247,0.1);padding:4px 8px;border-radius:6px;border:1px solid rgba(168,85,247,0.2)">
                                                    <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.7rem">
                                                        <strong style="color:#d1c4e9">{{ $v->nama_varian }}</strong>
                                                        @if($subUkurans->isEmpty())
                                                            <span style="color:#c084fc;font-weight:700">
                                                                {{ $v->harga > 0 ? 'Rp ' . number_format($v->harga, 0, ',', '.') : 'Standar' }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    @if($subUkurans->isNotEmpty())
                                                        <div style="display:flex;flex-wrap:wrap;gap:3px;margin-top:3px;padding-top:3px;border-top:1px dashed rgba(255,255,255,0.08)">
                                                            @foreach($subUkurans as $u)
                                                                <span style="font-size:0.65rem;background:rgba(6,182,212,0.15);color:#06b6d4;padding:1px 6px;border-radius:4px;border:1px solid rgba(6,182,212,0.3)">
                                                                    {{ $u->nama_varian }}: <b>Rp {{ number_format($u->harga, 0, ',', '.') }}</b>
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                @if($toppingItems->isNotEmpty())
                                    <div>
                                        <span style="font-size:0.68rem;font-weight:700;color:#059669;display:block;margin-bottom:3px">
                                            <i class="bi bi-plus-square-dotted me-1"></i> {{ $toppingItems->count() }} Topping Ekstra:
                                        </span>
                                        <div style="display:flex;flex-wrap:wrap;gap:4px">
                                            @foreach($toppingItems as $v)
                                                <span style="font-size:0.68rem;background:rgba(16,185,129,0.1);color:#059669;padding:2px 8px;border-radius:6px;border:1px solid rgba(16,185,129,0.25)">
                                                    {{ $v->nama_varian }}: <b>+Rp {{ number_format($v->harga, 0, ',', '.') }}</b>
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p style="font-size:1rem;font-weight:800;color:var(--accent-light);margin-bottom:12px">Rp {{ number_format($menu->harga_menu, 0, ',', '.') }}</p>
                        @endif
                        
                        <div style="font-size:0.75rem;color:var(--text-muted)">
                            <p style="margin-bottom:4px"><span style="font-weight:600">Jenis:</span> {{ $menu->jenis_menu }}</p>
                            <p><span style="font-weight:600">Kategori:</span> {{ $menu->kategori_menu }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p style="color:var(--text-muted);font-style:italic;font-size:0.85rem">Tidak ada menu yang terdaftar.</p>
    @endif
</div>

<div class="card-3d" style="padding:24px;margin-bottom:24px">
    <h2 style="font-size:1.1rem;color:var(--text-primary);font-weight:700;margin-bottom:20px">Daftar Barang</h2>
    @if($tenantMasuk->barangs->isNotEmpty())
        <div style="overflow-x:auto">
            <table class="table-3d">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Listrik (Watt)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tenantMasuk->barangs as $barang)
                    <tr>
                        <td style="font-weight:600;color:var(--text-main)">{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->jumlah_barang }}</td>
                        <td>{{ $barang->listrik ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p style="color:var(--text-muted);font-style:italic;font-size:0.85rem">Tidak ada barang yang terdaftar.</p>
    @endif
</div>
</div>
@endsection
