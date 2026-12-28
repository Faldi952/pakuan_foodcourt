@extends('layouts.admin')

@section('title', 'Detail Berita Acara')

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.berita-acara.index') }}" style="color:var(--text-muted);text-decoration:none;transition:color 0.2s" onmouseover="this.style.color='#C25E28'" onmouseout="this.style.color='var(--text-muted)'">Berita Acara</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Detail</span>
        </div>
        <h1>Detail Berita Acara</h1>
    </div>
    <div style="display:flex;gap:12px">
        <a href="{{ route('admin.berita-acara.print', $beritaAcara->id) }}" target="_blank" class="btn-primary" style="background:linear-gradient(135deg,#db2777,#be185d);box-shadow:0 4px 16px rgba(219,39,119,0.3)">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"/></svg>
            Cetak BA
        </a>
        <a href="{{ route('admin.berita-acara.index') }}" class="btn-secondary">Kembali</a>
    </div>
</div>

<div class="card-3d" style="padding:0;overflow:hidden;margin-bottom:32px">
    <div style="padding:24px;border-bottom:1px solid var(--dark-border);display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;background:{{ $beritaAcara->final_status ? 'rgba(16,185,129,0.05)' : 'rgba(0,216,255,0.05)' }}">
        <div>
            <p style="font-size:0.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">Nomor Dokumen</p>
            <p style="font-size:1.25rem;font-weight:800;color:var(--text-main);font-family:monospace">{{ $beritaAcara->no_berita_acara }}</p>
        </div>
        <div style="text-align:right">
            <p style="font-size:0.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">Status Final</p>
            @if($beritaAcara->final_status)
                <span class="badge badge-success" style="font-size:0.85rem;padding:6px 16px">SELESAI (APPROVED)</span>
            @else
                <span class="badge badge-warning" style="font-size:0.85rem;padding:6px 16px">DALAM PROSES</span>
            @endif
        </div>
    </div>

    <div style="padding:32px;display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:32px">
        <div>
            <h3 style="font-size:0.9rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--dark-border)">Informasi Tenant</h3>
            <div style="display:flex;flex-direction:column;gap:12px">
                <div style="display:flex;justify-content:space-between;border-bottom:1px dashed var(--dark-border);padding-bottom:8px"><span style="color:var(--text-muted)">Nama Tenant</span><span style="font-weight:700;color:var(--text-main)">{{ $beritaAcara->nama_tenant }}</span></div>
                <div style="display:flex;justify-content:space-between;border-bottom:1px dashed var(--dark-border);padding-bottom:8px"><span style="color:var(--text-muted)">Kode/Slot</span><span style="font-family:monospace;color:#0D9488;background:rgba(0,216,255,0.1);padding:2px 8px;border-radius:4px;font-weight:700">{{ $beritaAcara->kode_tenant }}</span></div>
                <div style="display:flex;justify-content:space-between;border-bottom:1px dashed var(--dark-border);padding-bottom:8px"><span style="color:var(--text-muted)">Tanggal BA</span><span style="font-weight:700;color:var(--text-main)">{{ \Carbon\Carbon::parse($beritaAcara->tanggal)->format('d F Y') }}</span></div>
                <div style="display:flex;justify-content:space-between"><span style="color:var(--text-muted)">Jenis BA</span><span style="font-weight:700;color:var(--accent-light)">{{ $beritaAcara->jenis_berita_acara }}</span></div>
            </div>
        </div>

        <div>
            <h3 style="font-size:0.9rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--dark-border)">Persetujuan Berjenjang</h3>
            <div style="display:flex;flex-direction:column;gap:12px">
                <!-- Admin -->
                <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-radius:12px;background:rgba(10,11,20,0.4);border:1px solid {{ $beritaAcara->status_admin == 'approved' ? 'rgba(16,185,129,0.3)' : 'var(--dark-border)' }}">
                    <span style="font-weight:600;color:var(--text-main)">Admin</span>
                    <span class="badge {{ $beritaAcara->status_admin == 'approved' ? 'badge-success' : 'badge-secondary' }}">{{ strtoupper($beritaAcara->status_admin) }}</span>
                </div>
                <!-- MO -->
                @php
                    $moColor = $beritaAcara->status_mo == 'approved' ? 'rgba(16,185,129,0.3)' : ($beritaAcara->status_mo == 'rejected' ? 'rgba(248,113,113,0.3)' : 'rgba(250,204,21,0.3)');
                    $moBadge = $beritaAcara->status_mo == 'approved' ? 'badge-success' : ($beritaAcara->status_mo == 'rejected' ? 'badge-danger' : 'badge-warning');
                @endphp
                <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-radius:12px;background:rgba(10,11,20,0.4);border:1px solid {{ $moColor }}">
                    <div>
                        <span style="font-weight:600;color:var(--text-main);display:block">MO</span>
                        @if($beritaAcara->mo_approved_at) <span style="font-size:0.7rem;color:var(--text-muted)">{{ $beritaAcara->mo_approved_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}</span> @endif
                    </div>
                    <span class="badge {{ $moBadge }}">{{ strtoupper($beritaAcara->status_mo) }}</span>
                </div>
                <!-- GM -->
                @php
                    $gmColor = $beritaAcara->status_gm == 'approved' ? 'rgba(16,185,129,0.3)' : ($beritaAcara->status_gm == 'rejected' ? 'rgba(248,113,113,0.3)' : 'rgba(250,204,21,0.3)');
                    $gmBadge = $beritaAcara->status_gm == 'approved' ? 'badge-success' : ($beritaAcara->status_gm == 'rejected' ? 'badge-danger' : 'badge-warning');
                @endphp
                <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 16px;border-radius:12px;background:rgba(10,11,20,0.4);border:1px solid {{ $gmColor }}">
                    <div>
                        <span style="font-weight:600;color:var(--text-main);display:block">GM</span>
                        @if($beritaAcara->gm_approved_at) <span style="font-size:0.7rem;color:var(--text-muted)">{{ $beritaAcara->gm_approved_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}</span> @endif
                    </div>
                    <span class="badge {{ $gmBadge }}">{{ strtoupper($beritaAcara->status_gm) }}</span>
                </div>
            </div>
        </div>

        <div style="grid-column:1/-1">
             <h3 style="font-size:0.9rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:16px;padding-bottom:8px;border-bottom:1px solid var(--dark-border)">Keterangan & Lampiran Foto</h3>
             <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:24px">
                 <div style="background:rgba(10,11,20,0.4);border:1px solid var(--dark-border);border-radius:12px;padding:20px;min-height:120px">
                    @php
                        $pureKeterangan = preg_replace('/\[FOTO:.*?\]/', '', $beritaAcara->keterangan);
                        preg_match('/\[FOTO:(.*?)\]/', $beritaAcara->keterangan, $matches);
                        $photoPath = $matches[1] ?? null;
                    @endphp
                    <p style="white-space:pre-line;color:var(--text-main);font-size:0.95rem;line-height:1.6">{{ $pureKeterangan }}</p>
                 </div>
                 @if($photoPath)
                     <div>
                         <p style="font-size:0.75rem;font-weight:700;color:var(--text-muted);margin-bottom:8px;text-transform:uppercase">Foto Lampiran:</p>
                         <a href="{{ asset('storage/' . $photoPath) }}" target="_blank" style="display:block;border-radius:12px;overflow:hidden;border:1px solid var(--dark-border);max-width:200px">
                             <img src="{{ asset('storage/' . $photoPath) }}" style="width:100%;height:auto;display:block;transition:transform 0.3s" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                         </a>
                     </div>
                 @endif
             </div>
        </div>
    </div>

    @php
        $userRole = Auth::user()->role;
        $showForm = false;
        if ($userRole == 'mo' && $beritaAcara->status_mo != 'rejected') $showForm = true;
        if ($userRole == 'gm' && $beritaAcara->status_gm != 'rejected' && $beritaAcara->status_mo == 'approved') $showForm = true;
    @endphp

    @if($showForm)
        <div style="background:rgba(194,94,40,0.05);border-top:1px solid rgba(194,94,40,0.2);padding:24px 32px">
            <h3 style="font-size:1rem;font-weight:800;color:var(--accent-light);margin-bottom:16px;display:flex;align-items:center;gap:8px">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Panel Keputusan {{ strtoupper($userRole) }}
            </h3>

            <form action="{{ route('admin.berita-acara.handle-approval', $beritaAcara->id) }}" method="POST">
                @csrf
                <div style="margin-bottom:20px">
                    <label style="display:block;font-size:0.85rem;font-weight:700;color:var(--text-primary);margin-bottom:8px">Tulis Catatan (Opsional):</label>
                    <textarea name="catatan" rows="3" class="input-3d" placeholder="Berikan alasan atau instruksi..."></textarea>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:12px">
                    <button type="submit" name="action" value="approved" onclick="return confirm('Setujui dokumen ini?')" class="btn-primary" style="background:#059669;color:#000;border:none;box-shadow:0 0 15px rgba(16,185,129,0.2)">
                        APPROVE
                    </button>
                    <button type="submit" name="action" value="pending" onclick="return confirm('Kembalikan status ke Pending/Tunda?')" class="btn-primary" style="background:#facc15;color:#000;border:none;box-shadow:0 0 15px rgba(250,204,21,0.2)">
                        PENDING
                    </button>
                    <button type="submit" name="action" value="rejected" onclick="return confirm('Tolak dokumen ini secara permanen?')" class="btn-primary" style="background:#f87171;color:#fff;border:none;box-shadow:0 0 15px rgba(248,113,113,0.2)">
                        REJECT
                    </button>
                </div>
            </form>
        </div>
    @endif
    
    @if(!$beritaAcara->final_status)
    <div style="padding:16px 32px;background:rgba(10,11,20,0.6);border-top:1px solid var(--dark-border);text-align:right">
         <a href="{{ route('admin.berita-acara.edit', $beritaAcara) }}" class="btn-primary" style="padding:8px 24px;font-size:0.85rem">Edit Data</a>
    </div>
    @endif
</div>
@endsection
