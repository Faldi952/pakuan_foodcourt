@extends('layouts.admin')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Log Aktivitas Pengunjung Meja') }}
    </h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="card-3d">
            <div class="p-8">
                <div class="page-header mb-8 pb-4" style="border-bottom: 1px solid rgba(108,71,255,0.15);">
                    <div>
                        <h3 class="text-2xl font-bold" style="font-family:'Space Grotesk',sans-serif; color:var(--text-primary);">Riwayat Akses & Pemesanan Pelanggan</h3>
                        <p class="text-sm mt-1" style="color:var(--text-muted);">Melacak jejak scan barcode, alamat IP, tipe HP, dan aktivitas realtime.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="table-3d w-full" style="white-space: nowrap;">
                        <thead>
                            <tr>
                                <th style="padding:15px 20px;">Waktu & Tanggal</th>
                                <th style="padding:15px 20px;">No. Meja</th>
                                <th style="padding:15px 20px;">Kehadiran / Status</th>
                                <th style="padding:15px 20px; width:40%;">Aktivitas Terakhir</th>
                                <th style="padding:15px 20px;">Identitas Perangkat (IP & OS)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td style="padding:16px 20px; font-weight:500;">
                                    <div style="font-size: 0.9rem;">{{ $log->created_at->format('d M Y') }}</div>
                                    <div style="font-size: 0.75rem; color:var(--text-muted); margin-top:2px;">{{ $log->created_at->format('H:i:s') }}</div>
                                </td>
                                <td style="padding:16px 20px;">
                                    <span class="badge badge-purple" style="font-size: 0.85rem; padding: 6px 12px;">Meja {{ $log->no_meja }}</span>
                                </td>
                                <td style="padding:16px 20px;">
                                    @php
                                        $isOnline = $log->last_seen_at && now()->diffInSeconds($log->last_seen_at) < 20;
                                    @endphp
                                    @if($isOnline)
                                        <div class="badge badge-success" style="padding: 6px 12px;">
                                            <span style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#00ff94; margin-right:6px; box-shadow:0 0 8px #00ff94; animation:pulse 2s infinite;"></span>
                                            Online & Aktif
                                        </div>
                                    @else
                                        <div class="badge" style="background:rgba(255,255,255,0.05); color:var(--text-muted); border:1px solid rgba(255,255,255,0.1); padding: 6px 12px;">
                                            <span style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#7b7ea8; margin-right:6px;"></span>
                                            Selesai / Keluar
                                        </div>
                                    @endif
                                </td>
                                <td style="padding:16px 20px; white-space:normal;">
                                    <div style="display:flex; align-items:flex-start; gap:10px;">
                                        <div style="margin-top:2px;">
                                            @if(str_contains(strtolower($log->aktivitas), 'scan qr'))
                                                <div style="background:rgba(251,191,36,0.15); color:#fbbf24; padding:6px; border-radius:8px;">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                                </div>
                                            @elseif(str_contains(strtolower($log->aktivitas), 'pengiriman pesanan') || str_contains(strtolower($log->aktivitas), 'pemesanan'))
                                                <div style="background:rgba(0,216,255,0.15); color:#00d8ff; padding:6px; border-radius:8px;">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                                </div>
                                            @else
                                                <div style="background:rgba(108,71,255,0.15); color:var(--accent-light); padding:6px; border-radius:8px;">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div style="font-size:0.9rem; font-weight:500; color:var(--text-primary); line-height:1.4;">{{ str_replace('(Dummy)', '', str_replace('dummy', '', $log->aktivitas)) }}</div>
                                            @if($log->last_seen_at && !$isOnline)
                                                <div style="font-size:0.75rem; color:var(--text-muted); margin-top:4px;">
                                                    <svg style="display:inline; width:12px; height:12px; margin-right:2px; margin-top:-2px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    Peninggalan terakhir: {{ $log->last_seen_at->diffForHumans() }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td style="padding:16px 20px;">
                                    <div style="display:flex; flex-direction:column; gap:6px;">
                                        <div style="display:inline-flex; align-items:center; gap:6px;">
                                            <span class="badge badge-info" style="font-family:monospace; font-size:0.75rem;"><svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg> {{ $log->ip_address }}</span>
                                        </div>
                                        <div style="font-size:0.75rem; color:var(--text-muted); max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="{{ $log->user_agent }}">
                                            {{ $log->user_agent }}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" style="padding:40px; text-align:center;">
                                    <svg style="width:40px; height:40px; color:var(--dark-border); margin:0 auto 15px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <div style="color:var(--text-muted); font-size:0.9rem;">Belum ada Data Log Aktivitas.<br>Silakan lakukan scan QR Code meja untuk memunculkan riwayat di sini.</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $logs->links() }}
                </div>

            </div>
        </div>

    </div>
</div>

<style>
@keyframes wa-pulse-anim {
    0% { box-shadow: 0 0 0 0 rgba(0, 255, 148, 0.4); }
    70% { box-shadow: 0 0 0 6px rgba(0, 255, 148, 0); }
    100% { box-shadow: 0 0 0 0 rgba(0, 255, 148, 0); }
}
</style>
@endsection
