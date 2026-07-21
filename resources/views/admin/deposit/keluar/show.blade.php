@extends('layouts.admin')
@section('title', 'Detail Pengeluaran Deposit')
@section('content')

<div class="page-header">
    <div>
        <h1>Detail Pengeluaran Deposit</h1>
        <p>Pratinjau detail pengeluaran/pengembalian deposit sewa</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('admin.deposit-keluar.index') }}" class="btn-secondary">Kembali</a>
        <a href="{{ route('admin.deposit-keluar.print', $depositKeluar->id) }}" target="_blank" class="btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak Kuitansi
        </a>
    </div>
</div>

<div class="card-3d" style="max-width: 800px; margin: 0 auto; padding: 32px; background: white;">
    <div style="text-align: center; border-bottom: 2px solid #111; padding-bottom: 20px; margin-bottom: 24px;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #111; text-transform: uppercase;">KUITANSI DEPOSIT</h2>
        <p style="color: #333; font-weight: 500;">Nomor Transaksi: {{ $depositKeluar->kode_deposit_keluar }}</p>
    </div>

    <div style="margin-bottom: 24px;">
        <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem; color: #111;">
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="width: 30%; padding: 12px 0; font-weight: 600; color: #4b5563;">Nama Tenant</td>
                <td style="width: 70%; padding: 12px 0; font-weight: 700; text-transform: uppercase;">: {{ $depositKeluar->nama_tenant }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 12px 0; font-weight: 600; color: #4b5563;">Kode Tenant</td>
                <td style="padding: 12px 0; font-family: monospace;">: {{ $depositKeluar->kode_tenant }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 12px 0; font-weight: 600; color: #4b5563;">Jumlah Dana Keluar</td>
                <td style="padding: 12px 0; font-weight: 700; color: #dc2626; font-size: 1.1rem;">: Rp {{ number_format($depositKeluar->jumlah_keluar, 0, ',', '.') }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 12px 0; font-weight: 600; color: #4b5563;">Tanggal Pengeluaran</td>
                <td style="padding: 12px 0;">: {{ \Carbon\Carbon::parse($depositKeluar->tanggal_keluar)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 12px 0; font-weight: 600; color: #4b5563;">Peruntukan Dana</td>
                <td style="padding: 12px 0; text-transform: capitalize;">: {{ str_replace('_', ' ', $depositKeluar->jenis_keluar) }}</td>
            </tr>
            @if($depositKeluar->bukti_transaksi_path)
            <tr style="border-bottom: 1px solid #e5e7eb;">
                <td style="padding: 12px 0; font-weight: 600; color: #4b5563; vertical-align: top;">Bukti Transfer / Transaksi</td>
                <td style="padding: 12px 0;">
                    <span style="display: block; margin-bottom: 8px;">: Ada Bukti</span>
                    <a href="{{ asset('storage/' . $depositKeluar->bukti_transaksi_path) }}" target="_blank" style="display: inline-block; padding: 6px 12px; background-color: #3b82f6; color: white; text-decoration: none; border-radius: 6px; font-size: 0.85rem; font-weight: 600; margin-left: 10px;">Lihat Bukti Lampiran</a>
                </td>
            </tr>
            @endif
            <tr>
                <td style="padding: 12px 0; font-weight: 600; color: #4b5563; vertical-align: top;">Keterangan</td>
                <td style="padding: 12px 0; italic; line-height: 1.5; color: #374151;">: "{{ $depositKeluar->keterangan ?? 'Tidak ada keterangan' }}"</td>
            </tr>
        </table>
    </div>

    <div style="display: flex; justify-content: space-between; margin-top: 40px; color: #111;">
        <div style="text-align: center; width: 220px;">
            <p style="margin-bottom: 10px; font-weight: 600; color: #4b5563;">Penerima (Pihak Tenant)</p>
            @if($depositKeluar->ttd_tenant_path)
                <img src="{{ asset($depositKeluar->ttd_tenant_path) }}" alt="Tanda Tangan Tenant" style="height: 70px; object-fit: contain; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 6px; padding: 2px;">
            @else
                <div style="height: 70px; border: 1px dashed #d1d5db; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 0.8rem;">Belum Tanda Tangan</div>
            @endif
            <p style="font-weight: 700; text-decoration: underline; margin-top: 10px; text-transform: uppercase;">{{ $depositKeluar->nama_tenant }}</p>
            <p style="font-size: 0.75rem; color: #6b7280;">Pihak Kedua</p>
        </div>

        <div style="text-align: center; width: 220px;">
            <p style="margin-bottom: 10px; font-weight: 600; color: #4b5563;">Supervisor Keuangan</p>
            @if($depositKeluar->ttd_admin_path)
                <img src="{{ asset($depositKeluar->ttd_admin_path) }}" alt="Tanda Tangan Admin" style="height: 70px; object-fit: contain; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 6px; padding: 2px;">
            @else
                <div style="height: 70px; border: 1px dashed #d1d5db; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 0.8rem;">Belum Tanda Tangan</div>
            @endif
            <p style="font-weight: 700; text-decoration: underline; margin-top: 10px; text-transform: uppercase;">{{ Auth::user()->name }}</p>
            <p style="font-size: 0.75rem; color: #6b7280;">Pihak Pertama</p>
        </div>
    </div>
</div>

@endsection
