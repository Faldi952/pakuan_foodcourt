@extends('layouts.admin')

@section('title', 'Laporan Kerusakan')

@section('content')

@php
    // Ambil kontak utama (pertama yang aktif)
    $primary_contact = $maintenance_contacts->first();
@endphp

@if(session('success'))
<div class="alert alert-success" style="margin-bottom:20px">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
    </svg>
    {{ session('success') }}
</div>
@endif

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#C25E28'" onmouseout="this.style.color='var(--text-muted)'">Dashboard</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span style="color:#C25E28;font-weight:600">Laporan Kerusakan</span>
        </div>
        <h1>Monitoring <span style="background:linear-gradient(90deg,#C25E28,#0D9488);-webkit-background-clip:text;-webkit-text-fill-color:transparent">Kerusakan</span></h1>
        <p>Pantau setiap perbaikan fasilitas area Food Court secara realtime.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a href="{{ route('admin.maintenance-contacts.index') }}" class="btn-secondary" style="border-color:var(--accent);color:var(--accent)">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Kelola Kontak Maintenance
        </a>

        @if($maintenance_contacts->count() > 0)
        <button onclick="toggleBroadcastModal()" class="btn-secondary" style="border-color:#059669;color:#059669">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
            </svg>
            Broadcast Rekap (WA)
        </button>
        @endif

        <a href="{{ route('admin.laporan-kerusakan.print-all', ['status' => $status]) }}" target="_blank" class="btn-secondary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak Rekap {{ $status ? '(' . str_replace('_', ' ', $status) . ')' : '' }}
        </a>
        <a href="{{ route('admin.laporan-kerusakan.create') }}" class="btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
            </svg>
            Lapor Baru
        </a>
    </div>
</div>

{{-- QUICK STATS --}}
@php
$total = $all_kerusakans->count();
$pending = $all_kerusakans->where('status_proses','belum_dikerjakan')->count();
$proses = $all_kerusakans->where('status_proses','proses')->count();
$selesai = $all_kerusakans->where('status_proses','sudah_dikerjakan')->count();
$stats = [
['l'=>'Total Laporan', 'v'=>$total, 'c'=>'#C25E28','bg'=>'rgba(194,94,40,0.12)'],
['l'=>'Belum Dikerjakan', 'v'=>$pending, 'c'=>'#f87171','bg'=>'rgba(248,113,113,0.12)'],
['l'=>'Sedang Proses', 'v'=>$proses, 'c'=>'#fbbf24','bg'=>'rgba(251,191,36,0.12)'],
['l'=>'Sudah Selesai', 'v'=>$selesai, 'c'=>'#059669','bg'=>'rgba(16,185,129,0.12)'],
];
@endphp
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:24px">
    @foreach($stats as $s)
    <div style="background:{{ $s['bg'] }};border:1px solid {{ $s['c'] }}33;border-radius:18px;padding:18px 20px">
        <p style="font-size:9px;text-transform:uppercase;letter-spacing:0.15em;color:{{ $s['c'] }};font-weight:700;margin-bottom:8px">{{ $s['l'] }}</p>
        <p style="font-family:var(--font-display),sans-serif;font-size:1.8rem;font-weight:800;color:var(--text-main);line-height:1">{{ $s['v'] }}</p>
    </div>
    @endforeach
</div>

{{-- FILTER TABS --}}
<div style="display:flex;gap:10px;margin-bottom:20px;border-bottom:1px solid var(--dark-border);padding-bottom:10px">
    <a href="{{ route('admin.laporan-kerusakan.index') }}"
        style="text-decoration:none;padding:8px 16px;border-radius:10px;font-size:0.82rem;font-weight:600;transition:all 0.2s;{{ !$status ? 'background:#C25E28;color:#fff' : 'color:var(--text-muted)' }}">
        Semua
    </a>
    <a href="{{ route('admin.laporan-kerusakan.index', ['status' => 'belum_dikerjakan']) }}"
        style="text-decoration:none;padding:8px 16px;border-radius:10px;font-size:0.82rem;font-weight:600;transition:all 0.2s;{{ $status === 'belum_dikerjakan' ? 'background:#f87171;color:#fff' : 'color:var(--text-muted)' }}">
        Belum Dikerjakan
    </a>
    <a href="{{ route('admin.laporan-kerusakan.index', ['status' => 'proses']) }}"
        style="text-decoration:none;padding:8px 16px;border-radius:10px;font-size:0.82rem;font-weight:600;transition:all 0.2s;{{ $status === 'proses' ? 'background:#fbbf24;color:#fff' : 'color:var(--text-muted)' }}">
        Sedang Proses
    </a>
    <a href="{{ route('admin.laporan-kerusakan.index', ['status' => 'sudah_dikerjakan']) }}"
        style="text-decoration:none;padding:8px 16px;border-radius:10px;font-size:0.82rem;font-weight:600;transition:all 0.2s;{{ $status === 'sudah_dikerjakan' ? 'background:#059669;color:#fff;box-shadow:0 0 15px rgba(16,185,129,0.2)' : 'color:var(--text-muted)' }}">
        Sudah Dikerjakan
    </a>
</div>

{{-- TABLE (Desktop View) --}}
<div class="card-3d desktop-only">
    <div style="overflow-x:auto;padding:8px 16px 16px">
        <table class="table-3d">
            <thead>
                <tr>
                    <th>Fasilitas / Item</th>
                    <th>Area / Lokasi</th>
                    <th>Status Barang</th>
                    <th>Status Progres</th>
                    <th>Waktu Pengerjaan</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kerusakans as $item)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:12px">
                            <div style="width:44px;height:44px;border-radius:12px;overflow:hidden;border:1px solid var(--dark-border);flex-shrink:0">
                                @if($item->foto_sebelum_path)
                                <img src="{{ Storage::url($item->foto_sebelum_path) }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                <div style="width:100%;height:100%;background:rgba(194,94,40,0.1);display:flex;align-items:center;justify-content:center">
                                    <svg width="18" height="18" fill="none" stroke="rgba(194,94,40,0.5)" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 00-2 2z" />
                                    </svg>
                                </div>
                                @endif
                            </div>
                            <div>
                                <span style="font-size:9px;font-weight:800;color:#C25E28;text-transform:uppercase;font-family:monospace">{{ $item->kode_laporan }}</span>
                                <div style="font-weight:700;color:var(--text-main);font-size:0.88rem;margin:2px 0">{{ $item->nama_kerusakan }}</div>
                                <div style="font-size:10px;color:var(--text-muted)">{{ $item->tanggal_rusak->format('d M Y') }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="width:30px;height:30px;border-radius:8px;background:rgba(194,94,40,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                <svg width="14" height="14" fill="none" stroke="#C25E28" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <span style="font-size:0.82rem;font-weight:600">{{ $item->lokasi_kerusakan }}</span>
                        </div>
                    </td>
                    <td>
                        @php
                        $barangBadge = $item->status_barang === 'tersedia' ? 'badge-success'
                                     : ($item->status_barang === 'proses_pembelian' ? 'badge-warning' : 'badge-danger');
                        @endphp
                        <div style="font-weight:700;font-size:0.75rem;margin-bottom:4px;color:var(--text-muted);text-transform:uppercase">Kesiapan:</div>
                        <span class="badge {{ $barangBadge }}">{{ str_replace('_', ' ', $item->status_barang) }}</span>
                    </td>
                    <td>
                        @php
                        $badge = $item->status_proses === 'sudah_dikerjakan' ? 'badge-success'
                        : ($item->status_proses === 'proses' ? 'badge-warning' : 'badge-danger');
                        @endphp
                        <span class="badge {{ $badge }}">{{ str_replace('_', ' ', $item->status_proses) }}</span>
                    </td>
                    <td>
                        @if($item->status_proses === 'sudah_dikerjakan')
                        <div>
                            <div style="font-size:0.82rem;font-weight:700;color:#059669">⏱ {{ strtoupper($item->lama_pengerjaan_formatted) }}</div>
                            <div style="font-size:10px;color:var(--text-muted)">Done: {{ $item->tanggal_pengerjaan->format('d/m/y') }}</div>
                        </div>
                        @else
                        <div style="display:flex;align-items:center;gap:6px">
                            <span style="display:inline-flex;width:8px;height:8px;position:relative">
                                <span style="position:absolute;inset:0;border-radius:50%;background:#f87171;animation:ping 1s infinite;opacity:0.75"></span>
                                <span style="position:relative;width:8px;height:8px;border-radius:50%;background:#f87171"></span>
                            </span>
                            <span style="font-size:10px;font-weight:700;text-transform:uppercase;color:#f87171;letter-spacing:0.08em">Awaiting Fix</span>
                        </div>
                        @endif
                    </td>
                    <td style="text-align:center">
                        <div style="display:flex;justify-content:center;gap:6px">
                            @if($item->status_proses !== 'sudah_dikerjakan' && $maintenance_contacts->count() > 0)
                            @php
                            $wa_msg = urlencode("*LAPORAN KERUSAKAN BARU*\n\n" .
                            "*Kode:* " . $item->kode_laporan . "\n" .
                            "*Item:* " . $item->nama_kerusakan . "\n" .
                            "*Lokasi:* " . $item->lokasi_kerusakan . "\n" .
                            "*Tanggal:* " . $item->tanggal_rusak->format('d/m/Y') . "\n" .
                            "*Status:* " . str_replace('_', ' ', strtoupper($item->status_proses)) . "\n\n" .
                            "Mohon segera ditindaklanjuti. Terima kasih.");
                            @endphp
                            
                            @if($maintenance_contacts->count() === 1)
                            <a href="https://wa.me/{{ $maintenance_contacts->first()->no_whatsapp }}?text={{ $wa_msg }}" target="_blank" class="icon-btn icon-btn-green" title="Share ke {{ $maintenance_contacts->first()->nama }}">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                </svg>
                            </a>
                            @else
                            <div style="position:relative">
                                <button onclick="this.nextElementSibling.classList.toggle('hidden')" class="icon-btn icon-btn-green" title="Share ke Maintenance">
                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                    </svg>
                                </button>
                                <div class="hidden" style="position:absolute;bottom:100%;right:0;background:var(--bg-surface);border:1px solid var(--border-main);border-radius:12px;padding:8px;box-shadow:0 10px 30px rgba(0,0,0,0.5);z-index:10;min-width:150px">
                                    <p style="font-size:9px;color:var(--text-muted);text-transform:uppercase;padding:4px 8px">Pilih Petugas:</p>
                                    @foreach($maintenance_contacts as $c)
                                    <a href="https://wa.me/{{ $c->no_whatsapp }}?text={{ $wa_msg }}" target="_blank" style="display:block;padding:8px;color:#fff;text-decoration:none;font-size:0.8rem;border-radius:8px;transition:background 0.2s" onmouseover="this.style.background='rgba(194,94,40,0.15)'" onmouseout="this.style.background='none'">
                                        {{ $c->nama }}
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            
                            <a href="{{ route('admin.laporan-kerusakan.tindak-lanjut', $item) }}" class="icon-btn icon-btn-purple" title="Selesaikan Perbaikan">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </a>
                            @endif
                            <a href="{{ route('admin.laporan-kerusakan.edit', $item) }}" class="icon-btn icon-btn-amber" title="Edit">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form action="{{ route('admin.laporan-kerusakan.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-red" title="Hapus">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding:60px;text-align:center">
                        <div style="display:flex;flex-direction:column;align-items:center;gap:12px">
                            <div style="width:70px;height:70px;border-radius:20px;background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.2);display:flex;align-items:center;justify-content:center">
                                <svg width="32" height="32" fill="none" stroke="#059669" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p style="font-weight:700;color:var(--text-main);font-family:var(--font-display),sans-serif">Fasilitas Dalam Kondisi Baik</p>
                            <p style="font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.12em">Tidak ada laporan kerusakan saat ini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MOBILE VIEW (Cards) --}}
<div class="mobile-only">
    @forelse($kerusakans as $item)
    <div class="card-3d" style="padding:16px;margin-bottom:16px;position:relative">
        <div style="display:flex;gap:12px;margin-bottom:14px">
            <div style="width:60px;height:60px;border-radius:12px;overflow:hidden;border:1px solid var(--dark-border);flex-shrink:0">
                @if($item->foto_sebelum_path)
                <img src="{{ Storage::url($item->foto_sebelum_path) }}" style="width:100%;height:100%;object-fit:cover">
                @else
                <div style="width:100%;height:100%;background:rgba(194,94,40,0.1);display:flex;align-items:center;justify-content:center">
                    <svg width="20" height="20" fill="none" stroke="#C25E28" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 00-2 2z" />
                    </svg>
                </div>
                @endif
            </div>
            <div style="flex:1">
                <div style="display:flex;justify-content:space-between;align-items:flex-start">
                    <span style="font-size:9px;font-weight:800;color:#C25E28;text-transform:uppercase;font-family:monospace">{{ $item->kode_laporan }}</span>
                    @php
                    $badge = $item->status_proses === 'sudah_dikerjakan' ? 'badge-success'
                    : ($item->status_proses === 'proses' ? 'badge-warning' : 'badge-danger');
                    @endphp
                    <span class="badge {{ $badge }}" style="font-size:8px;padding:2px 6px">{{ str_replace('_', ' ', $item->status_proses) }}</span>
                </div>
                <div style="font-weight:800;color:var(--text-main);font-size:1rem;margin:2px 0">{{ $item->nama_kerusakan }}</div>
                <div style="font-size:11px;color:#C25E28;font-weight:600">📍 {{ $item->lokasi_kerusakan }}</div>
            </div>
        </div>
        
        <div style="background:rgba(255,255,255,0.03);border-radius:10px;padding:10px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center">
            <div>
                <p style="font-size:8px;color:var(--text-muted);text-transform:uppercase;margin-bottom:2px">Tanggal Lapor</p>
                <p style="font-size:11px;font-weight:700;color:#eee">{{ $item->tanggal_rusak->format('d M Y') }}</p>
            </div>
            <div style="text-align:right">
                <p style="font-size:8px;color:var(--text-muted);text-transform:uppercase;margin-bottom:2px">Kesiapan Barang</p>
                @php
                $barangBadge = $item->status_barang === 'tersedia' ? 'color:#059669'
                             : ($item->status_barang === 'proses_pembelian' ? 'color:#fbbf24' : 'color:#f87171');
                @endphp
                <p style="font-size:11px;font-weight:700;{{ $barangBadge }}">{{ str_replace('_', ' ', $item->status_barang) }}</p>
            </div>
        </div>

        <div style="display:flex;gap:8px">
            @if($item->status_proses !== 'sudah_dikerjakan' && $maintenance_contacts->count() > 0)
            <a href="https://wa.me/{{ $maintenance_contacts->first()->no_whatsapp }}?text={{ $wa_msg ?? '' }}" target="_blank" class="btn-secondary" style="flex:1;font-size:0.75rem;padding:10px;border-color:#059669;color:#059669;justify-content:center">
                WA Petugas
            </a>
            <a href="{{ route('admin.laporan-kerusakan.tindak-lanjut', $item) }}" class="btn-primary" style="flex:1;font-size:0.75rem;padding:10px;justify-content:center">
                Selesaikan
            </a>
            @endif
            <div style="display:flex;gap:4px">
                <a href="{{ route('admin.laporan-kerusakan.edit', $item) }}" class="icon-btn icon-btn-amber" style="width:38px;height:38px">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>
                <form action="{{ route('admin.laporan-kerusakan.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon-btn icon-btn-red" style="width:38px;height:38px">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="card-3d" style="padding:40px;text-align:center">
        <p style="color:var(--text-muted)">Tidak ada laporan.</p>
    </div>
    @endforelse
</div>

<style>
    /* DESKTOP VS MOBILE DISPLAY */
    @media (max-width: 768px) {
        .desktop-only { display: none !important; }
        .mobile-only { display: block !important; }
        .page-header { flex-direction: column; align-items: flex-start !important; gap: 15px; }
        .page-header h1 { font-size: 1.5rem !important; }
        .btn-primary, .btn-secondary { width: 100%; justify-content: center; }
    }
    @media (min-width: 769px) {
        .desktop-only { display: block !important; }
        .mobile-only { display: none !important; }
    }

    @keyframes ping {
        75%, 100% { transform: scale(2); opacity: 0; }
    }

    .modal-backdrop {
        position: fixed; inset: 0; background: rgba(0,0,0,0.85);
        backdrop-filter: blur(10px); z-index: 999;
        display: flex; align-items: center; justify-content: center;
        padding: 20px; transition: all 0.3s;
    }
    .modal-backdrop.hidden { opacity: 0; pointer-events: none; }
    .modal-content { background: var(--bg-card); padding: 30px; width: 100%; }
</style>

<script>
    function toggleBroadcastModal() {
        const modal = document.getElementById('modal-broadcast');
        modal.classList.toggle('hidden');
    }

    function sendBroadcast(no, type) {
        let msg = "";
        const baseUrl = "{{ url('/admin/laporan-kerusakan') }}";
        
        if(type === 'belum') {
            msg = encodeURIComponent("*REKAP KERUSAKAN PENDING*\n\n" +
                  "Halo, mohon segera cek daftar laporan kerusakan yang BELUM DIKERJAKAN melalui link di bawah ini:\n\n" +
                  baseUrl + "?status=belum_dikerjakan\n\n" +
                  "Mohon segera ditindaklanjuti. Terima kasih.");
        } else {
            msg = encodeURIComponent("*REKAP KERUSAKAN SELESAI*\n\n" +
                  "Halo, berikut adalah laporan kerusakan yang SUDAH SELESAI dikerjakan:\n\n" +
                  baseUrl + "?status=sudah_dikerjakan\n\n" +
                  "Terima kasih atas kerja kerasnya!");
        }

        window.open(`https://wa.me/${no}?text=${msg}`, '_blank');
    }
</script>

{{-- MODAL BROADCAST --}}
<div id="modal-broadcast" class="modal-backdrop hidden">
    <div class="modal-content card-3d" style="max-width:500px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <h2 style="font-family:var(--font-display),sans-serif;font-weight:700">Broadcast Rekap WA</h2>
            <button onclick="toggleBroadcastModal()" style="background:none;border:none;color:var(--text-muted);cursor:pointer">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        
        <div style="background:rgba(16,185,129,0.05);border:1px solid rgba(16,185,129,0.2);padding:16px;border-radius:12px;margin-bottom:20px">
            <p style="font-size:0.85rem;color:var(--text-secondary);line-height:1.5">Kirimkan link rekap laporan sekaligus ke tim Maintenance. Pilih kategori yang ingin dikirimkan:</p>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px;max-height:300px;overflow-y:auto;padding-right:4px">
            @foreach($maintenance_contacts as $contact)
            <div style="background:rgba(255,255,255,0.03);border:1px solid var(--dark-border);padding:12px 16px;border-radius:14px;display:flex;align-items:center;justify-content:space-between">
                <div>
                    <div style="font-weight:700;color:var(--text-main);font-size:0.9rem">{{ $contact->nama }}</div>
                    <div style="font-size:11px;color:var(--text-muted)">+{{ $contact->no_whatsapp }}</div>
                </div>
                <div style="display:flex;gap:6px">
                    <button onclick="sendBroadcast('{{ $contact->no_whatsapp }}', 'belum')" class="btn-secondary" style="font-size:0.7rem;padding:6px 10px;border-color:#f87171;color:#f87171">
                        Pending
                    </button>
                    <button onclick="sendBroadcast('{{ $contact->no_whatsapp }}', 'sudah')" class="btn-secondary" style="font-size:0.7rem;padding:6px 10px;border-color:#059669;color:#059669">
                        Selesai
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top:24px;text-align:right">
            <button onclick="toggleBroadcastModal()" class="btn-secondary">Tutup</button>
        </div>
    </div>
</div>

<div class="glow-divider" style="margin-top:32px"></div>
<p style="text-align:center;font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.12em;font-weight:600;margin-bottom:16px">
    © {{ date('Y') }} — Pakuan Food Court • Maintenance System
</p>
@endsection