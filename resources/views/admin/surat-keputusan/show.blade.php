@extends('layouts.admin')
@section('title', 'Detail Surat Keputusan')
@section('content')

<div class="page-header">
    <div>
        <h1>Detail Surat Keputusan</h1>
        <p>Informasi pemberhentian tenant</p>
    </div>
    <div>
        <a href="{{ route('admin.surat-keputusan.index') }}" class="btn-secondary">Kembali</a>
        <a href="{{ route('admin.surat-keputusan.print', $sk->id) }}" target="_blank" class="btn-primary" style="margin-left: 8px;">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print
        </a>
    </div>
</div>

<div class="card-3d" style="max-width: 800px; margin: 0 auto; padding: 32px;">
    <div style="text-align: center; border-bottom: 2px dashed var(--border-main); padding-bottom: 20px; margin-bottom: 24px;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--text-main);">SURAT KEPUTUSAN</h2>
        <p style="color: var(--text-muted);">Perihal: Pemberhentian / Tenant Keluar</p>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 0.95rem;">
        <tr>
            <td style="width: 30%; padding: 8px 0; color: var(--text-muted); font-weight: 600;">ID Surat</td>
            <td style="width: 70%; padding: 8px 0; color: var(--text-main);">: SK-OUT-{{ str_pad($sk->id, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: var(--text-muted); font-weight: 600;">Tanggal Surat</td>
            <td style="padding: 8px 0; color: var(--text-main);">: {{ $sk->created_at->format('d M Y H:i') }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: var(--text-muted); font-weight: 600;">Nama Tenant</td>
            <td style="padding: 8px 0; color: var(--text-main);">: {{ $sk->tenantMasuk->nama_tenant ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: var(--text-muted); font-weight: 600;">Kode Tenant</td>
            <td style="padding: 8px 0; color: var(--text-main);">: {{ $sk->tenantMasuk->kode_tenant ?? '-' }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; color: var(--text-muted); font-weight: 600;">Pemilik</td>
            <td style="padding: 8px 0; color: var(--text-main);">: {{ $sk->tenantMasuk->nama_pemilik ?? '-' }}</td>
        </tr>
    </table>

    <div style="margin-bottom: 24px;">
        <h3 style="font-size: 1rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Alasan Pemberhentian:</h3>
        <div style="background: rgba(108,71,255,0.05); border: 1px solid var(--border-main); padding: 16px; border-radius: 12px; color: var(--text-main); line-height: 1.6;">
            {!! nl2br(e($sk->alasan_keluar)) !!}
        </div>
    </div>

    <div style="margin-bottom: 32px;">
        <h3 style="font-size: 1rem; font-weight: 700; color: var(--text-main); margin-bottom: 8px;">Informasi Keuangan:</h3>
        <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
            <tr>
                <td style="width: 30%; padding: 8px 0; color: var(--text-muted); font-weight: 600;">Nominal Piutang</td>
                <td style="width: 70%; padding: 8px 0; font-weight: 700; color: #f87171;">: Rp {{ number_format($sk->nominal_piutang, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div style="display: flex; justify-content: flex-end; text-align: center;">
        <div>
            <p style="color: var(--text-main); margin-bottom: 12px;">Disahkan oleh,</p>
            @if($sk->ttd_admin_path)
                <img src="{{ asset($sk->ttd_admin_path) }}" alt="Tanda Tangan Admin" style="height: 100px; object-fit: contain; background: white; border-radius: 8px; padding: 4px; border: 1px solid var(--border-main);">
            @else
                <div style="height: 100px; width: 200px; border: 1px dashed var(--border-main); display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                    Tidak Ada TTD
                </div>
            @endif
            <p style="color: var(--text-main); font-weight: 700; margin-top: 12px; text-decoration: underline;">Pihak Manajemen</p>
        </div>
    </div>
</div>

@endsection
