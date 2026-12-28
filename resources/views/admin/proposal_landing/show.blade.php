@extends('layouts.admin')

@section('title', 'Detail Proposal Landing')

@section('content')

@php
    $menuNames = json_decode($proposal->nama_menu, true);
    $menuPhotos = json_decode($proposal->foto_menu_path, true);
    
    if (!is_array($menuNames)) {
        $menuNames = $proposal->nama_menu ? [$proposal->nama_menu] : [];
    }
    if (!is_array($menuPhotos)) {
        $menuPhotos = $proposal->foto_menu_path ? [$proposal->foto_menu_path] : [];
    }
@endphp

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <span style="color:var(--text-muted)">Dashboards</span>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('admin.proposal-landing.index') }}" style="color:var(--text-muted);text-decoration:none">Proposal Landing</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#C25E28;font-weight:600">Detail</span>
        </div>
        <h1>Detail Proposal Tenant</h1>
        <p>Tinjau rincian proposal, foto menu, dokumen penambah, dan lakukan moderasi status pengajuan.</p>
    </div>
    <a href="{{ route('admin.proposal-landing.index') }}" class="btn-secondary">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali
    </a>
</div>

<div class="row" style="display:flex;flex-wrap:wrap;gap:24px">
    {{-- COLUMN 1: INFORMATION (70% on wide screen) --}}
    <div style="flex: 2; min-width: 320px;">
        <div class="card-3d" style="padding: 24px; margin-bottom: 24px;">
            <h3 style="font-size:1.1rem;font-weight:700;color:var(--text-main);margin-bottom:20px;border-bottom:1px solid var(--border-main);padding-bottom:10px">
                <i class="bi bi-file-earmark-text" style="color:var(--accent);margin-right:8px"></i>Informasi Proposal
            </h3>
            
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:20px">
                <div>
                    <label style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Nama Brand / Judul Proposal</label>
                    <span style="font-size: 0.95rem; font-weight: 700; color:var(--text-main); text-transform: uppercase;">{{ $proposal->judul_proposal }}</span>
                </div>
                <div>
                    <label style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Kategori Tenant</label>
                    <span style="font-size: 0.95rem; font-weight: 600; color: #C25E28;">{{ $proposal->jenis_usaha }}</span>
                </div>
                <div>
                    <label style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Daftar Menu</label>
                    <span style="font-size: 0.95rem; font-weight: 600; color: #34d399; font-style: italic;">{{ count($menuNames) > 0 ? implode(', ', $menuNames) : '-' }}</span>
                </div>
                <div>
                    <label style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Tanggal Pengajuan</label>
                    <span style="font-size: 0.95rem; color: var(--text-secondary);">{{ \Carbon\Carbon::parse($proposal->tanggal_pengajuan)->translatedFormat('d F Y') }}</span>
                </div>
            </div>

            <div style="margin-top: 24px;">
                <label style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 6px;">Deskripsi Usaha</label>
                <div style="background: rgba(0,0,0,0.2); border: 1px solid var(--border-main); border-radius: 12px; padding: 16px; color: var(--text-secondary); line-height: 1.6; font-size: 0.88rem; white-space: pre-line;">
                    {{ $proposal->deskripsi_usaha }}
                </div>
            </div>
        </div>

        <div class="card-3d" style="padding: 24px; margin-bottom: 24px;">
            <h3 style="font-size:1.1rem;font-weight:700;color:var(--text-main);margin-bottom:20px;border-bottom:1px solid var(--border-main);padding-bottom:10px">
                <i class="bi bi-person-badge" style="color:var(--accent);margin-right:8px"></i>Profil & Kontak Pengaju
            </h3>

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:20px">
                <div>
                    <label style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Nama Pengaju</label>
                    <span style="font-size: 0.95rem; font-weight: 600; color:var(--text-main);">{{ $proposal->nama_pengaju }}</span>
                </div>
                <div>
                    <label style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">Alamat Email</label>
                    <a href="mailto:{{ $proposal->email_pengaju }}" style="font-size: 0.95rem; color: #60a5fa; text-decoration: none;">{{ $proposal->email_pengaju }}</a>
                </div>
                <div>
                    <label style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">No. WhatsApp</label>
                    <div style="display:flex;align-items:center;gap:8px">
                        <span style="font-size: 0.95rem; font-weight: 600; color:var(--text-main);">{{ $proposal->no_telepon }}</span>
                        @php
                            $cleanedPhone = preg_replace('/[^0-9]/', '', $proposal->no_telepon);
                            if (str_starts_with($cleanedPhone, '0')) {
                                $cleanedPhone = '62' . substr($cleanedPhone, 1);
                            }
                            $waLink = "https://wa.me/" . $cleanedPhone . "?text=" . urlencode("Halo Kak " . $proposal->nama_pengaju . ", kami dari tim Pakuan Food Court ingin mendiskusikan proposal Anda: " . $proposal->judul_proposal);
                        @endphp
                        <a href="{{ $waLink }}" target="_blank" style="display:inline-flex;align-items:center;justify-content:center;background:#25d366;color:#fff;border-radius:6px;padding:3px 8px;font-size:0.7rem;text-decoration:none;font-weight:bold;">
                            Hubungi WA
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-3d" style="padding: 24px;">
            <h3 style="font-size:1.1rem;font-weight:700;color:var(--text-main);margin-bottom:20px;border-bottom:1px solid var(--border-main);padding-bottom:10px">
                <i class="bi bi-paperclip" style="color:var(--accent);margin-right:8px"></i>Lampiran Dokumen & Foto
            </h3>

            <div style="display:flex;flex-direction:column;gap:20px">
                {{-- Foto Menu --}}
                <div style="background: rgba(0,0,0,0.15); border: 1px solid var(--border-main); border-radius: 14px; padding: 16px;">
                    <h4 style="font-size:0.85rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;margin-bottom:16px">Daftar Menu & Foto Menu</h4>
                    
                    <div style="display:flex;flex-direction:column;gap:16px">
                        @forelse($menuNames as $index => $name)
                            @php
                                $photo = isset($menuPhotos[$index]) ? $menuPhotos[$index] : null;
                            @endphp
                            <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:center;background:rgba(255,255,255,0.02);border:1px solid rgba(255,255,255,0.05);padding:12px;border-radius:10px;">
                                <div style="flex:1;min-width:180px">
                                    <span style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;display:block;margin-bottom:2px">Menu #{{ $index + 1 }}</span>
                                    <span style="font-size:1rem;font-weight:700;color:var(--text-main)">{{ $name }}</span>
                                </div>
                                <div style="display:flex;align-items:center;gap:12px">
                                    @if($photo)
                                        <div style="width: 80px; height: 80px; border-radius: 8px; overflow:hidden; border: 1px solid var(--border-main); background: #000; display:flex; align-items:center; justify-content:center;">
                                            <img src="{{ asset('storage/' . $photo) }}" alt="Foto {{ $name }}" style="max-width:100%; max-height:100%; object-fit:contain;">
                                        </div>
                                        <a href="{{ asset('storage/' . $photo) }}" target="_blank" class="btn-secondary" style="padding:6px 12px; font-size:0.7rem; text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
                                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Lihat Foto
                                        </a>
                                    @else
                                        <span style="font-size:0.8rem;color:var(--text-muted);font-style:italic">Tidak ada foto</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div style="color: var(--text-muted); font-style: italic; font-size: 0.85rem;">Tidak ada menu terdaftar.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Dokumen Penambah --}}
                <div style="background: rgba(0,0,0,0.15); border: 1px solid var(--border-main); border-radius: 14px; padding: 16px;">
                    <h4 style="font-size:0.85rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;margin-bottom:12px">Dokumen Penambah / File Proposal</h4>
                    @if($proposal->file_proposal_path)
                        <div style="display:flex;align-items:center;gap:12px">
                            <div style="width: 42px; height: 42px; border-radius: 8px; background: rgba(239, 68, 68, 0.15); display:flex; align-items:center; justify-content:center; color:#f87171">
                                <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </div>
                            <div style="flex:1">
                                <span style="font-size:0.85rem;font-weight:600;color:var(--text-main);display:block">Dokumen Lampiran Pengaju</span>
                                <span style="font-size:0.75rem;color:var(--text-muted);display:block">Tipe: PDF / DOC / DOCX</span>
                            </div>
                            <a href="{{ asset('storage/' . $proposal->file_proposal_path) }}" target="_blank" class="btn-secondary" style="padding:6px 12px; font-size:0.75rem; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Unduh File
                            </a>
                        </div>
                    @else
                        <div style="color: var(--text-muted); font-style: italic; font-size: 0.85rem;">Tidak mengunggah dokumen tambahan.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- COLUMN 2: MODERATION PANEL (30% on wide screen) --}}
    <div style="flex: 1; min-width: 300px;">
        <div class="card-3d" style="padding: 24px; position: sticky; top: 88px;">
            <h3 style="font-size:1.1rem;font-weight:700;color:var(--text-main);margin-bottom:20px;border-bottom:1px solid var(--border-main);padding-bottom:10px">
                <i class="bi bi-shield-check" style="color:var(--accent);margin-right:8px"></i>Moderasi Pengajuan
            </h3>

            <form action="{{ route('admin.proposal-landing.update', $proposal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 20px;">
                    <label for="status" style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 8px;">Status Keputusan</label>
                    <select name="status" id="status" class="input-3d" style="width:100%" required>
                        <option value="diajukan" {{ $proposal->status == 'diajukan' ? 'selected' : '' }}>Belum Diproses</option>
                        <option value="diproses" {{ $proposal->status == 'diproses' ? 'selected' : '' }}>Diproses (Sedang Ditinjau)</option>
                        <option value="disetujui" {{ $proposal->status == 'disetujui' ? 'selected' : '' }}>Disetujui (ACC)</option>
                        <option value="ditolak" {{ $proposal->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div style="margin-bottom: 24px;">
                    <label for="catatan" style="font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 8px;">Catatan Admin</label>
                    <textarea name="catatan" id="catatan" class="input-3d" rows="5" placeholder="Berikan catatan perihal pengajuan ini..." style="width:100%">{{ $proposal->catatan }}</textarea>
                </div>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center; padding:12px">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Keputusan
                </button>
            </form>

            <div style="height:1px;background:var(--border-main);margin:24px 0"></div>

            <div style="font-size:0.8rem;color:var(--text-muted);line-height:1.5">
                <strong style="color:var(--text-main);display:block;margin-bottom:4px">Catatan Alur:</strong>
                Status ini akan tersinkronisasi langsung dengan status proposal yang dilihat di info proposal landing page.
            </div>
        </div>
    </div>
</div>

<div class="glow-divider" style="margin-top:32px"></div>
<p style="text-align:center;font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.12em;font-weight:600;margin-bottom:16px">
    © {{ date('Y') }} — Pakuan Food Court Admin Panel
</p>
@endsection
