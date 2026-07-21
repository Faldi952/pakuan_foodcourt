@extends('layouts.admin')

@section('title', 'Arsip Surat Digital')

@section('content')
<div class="page-header">
    <div>
        <h1>Arsip Surat</h1>
        <p>Kelola dan telusuri seluruh surat resmi yang telah diterbitkan.</p>
    </div>
    <a href="{{ route('admin.surat.create') }}" class="btn-primary">
        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
        Buat Surat Baru
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6" style="margin-bottom: 24px;">
    <div class="card-3d" style="padding: 24px; display: flex; flex-direction: column; justify-content: center;">
        <p style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Total Surat</p>
        <h3 style="font-size: 2rem; font-weight: 900; color: var(--text-main);">{{ $surats->count() }} <span style="font-size: 0.875rem; font-weight: 500; color: var(--text-muted);">Dokumen</span></h3>
    </div>
    <div class="card-3d" style="padding: 24px; background: linear-gradient(135deg, var(--accent), var(--accent-light)); border: none; position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: center;">
        <svg style="position: absolute; right: -10px; bottom: -10px; width: 100px; height: 100px; color: rgba(255,255,255,0.1);" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8h-1V3c0-.55-.45-1-1-1H7c-.55 0-1 .45-1 1v5H5c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-8c0-1.1-.9-2-2-2zM8 4h8v4H8V4zm11 14H5v-8h14v8z"/></svg>
        <p style="font-size: 0.75rem; font-weight: 800; color: rgba(255,255,255,0.8); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">Update Terakhir</p>
        <h3 style="font-size: 1.5rem; font-weight: 800; color: white;">{{ $surats->first() ? $surats->first()->created_at->diffForHumans() : '-' }}</h3>
    </div>
</div>

<div class="card-3d">
    <div style="overflow-x: auto;">
        <table class="w-full text-left" style="min-width: 800px;">
            <thead>
                <tr>
                    <th style="padding: 16px 24px; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid var(--border-main);">Informasi Surat</th>
                    <th style="padding: 16px 24px; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid var(--border-main);">Penerima</th>
                    <th style="padding: 16px 24px; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid var(--border-main);">Kategori</th>
                    <th style="padding: 16px 24px; font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid var(--border-main); text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($surats as $surat)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.02); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 16px 24px;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: var(--bg-main); display: flex; align-items: center; justify-content: center; color: var(--accent);">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                            <div>
                                <div style="font-weight: 800; color: var(--text-main); margin-bottom: 4px;">{{ $surat->nomor_surat }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 500;">{{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d M Y') }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding: 16px 24px;">
                        <div style="font-size: 0.875rem; font-weight: 800; color: var(--text-main); margin-bottom: 4px;">{{ Str::limit($surat->tujuan, 30) }}</div>
                        <div style="font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; font-weight: 900; letter-spacing: 0.5px;">{{ Str::limit($surat->perihal, 30) }}</div>
                    </td>
                    <td style="padding: 16px 24px;">
                        <span class="badge badge-info">
                            {{ $surat->jenisSurat->nama_surat ?? 'Umum' }}
                        </span>
                    </td>
                    <td style="padding: 16px 24px; text-align: center;">
                        <div style="display: flex; justify-content: center; gap: 8px;">
                            <!-- Icon Detail -->
                            <a href="{{ route('admin.surat.show', $surat->id) }}" class="icon-btn icon-btn-blue" title="Lihat Detail">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            
                            <!-- Icon Print -->
                            <a href="{{ route('admin.surat.print', $surat->id) }}" target="_blank" class="icon-btn icon-btn-amber" style="color: #10b981;" title="Cetak Surat">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                            </a>

                            <!-- Icon Edit -->
                            <a href="{{ route('admin.surat.edit', $surat->id) }}" class="icon-btn icon-btn-amber" title="Edit Surat">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form action="{{ route('admin.surat.destroy', $surat->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn icon-btn-red" title="Hapus Surat">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding: 60px 24px; text-align: center;">
                        <div style="display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 80px; height: 80px; background: var(--bg-main); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; color: var(--text-muted);">
                                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                            </div>
                            <p style="color: var(--text-muted); font-weight: 500;">Belum ada dokumen surat yang tersimpan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
