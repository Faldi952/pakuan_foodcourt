@extends('layouts.admin')
@section('title', 'Detail Surat')
@section('content')

<div class="page-header">
    <div>
        <h1>Detail Surat</h1>
        <p>Pratinjau detail surat resmi</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('admin.surat.index') }}" class="btn-secondary">Kembali</a>
        <a href="{{ route('admin.surat.print', $surat->id) }}" target="_blank" class="btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak (Print)
        </a>
    </div>
</div>

<div class="card-3d" style="max-width: 800px; margin: 0 auto; padding: 32px; background: white;">
    <div style="text-align: center; border-bottom: 2px solid #111; padding-bottom: 20px; margin-bottom: 24px;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #111; text-transform: uppercase;">{{ $surat->jenisSurat->nama_surat ?? 'Surat Umum' }}</h2>
        <p style="color: #333; font-weight: 500;">Nomor: {{ $surat->nomor_surat }}</p>
    </div>

    <div style="margin-bottom: 24px; color: #111;">
        <p style="margin-bottom: 4px;">Jakarta, {{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}</p>
        <p style="margin-bottom: 4px;">Kepada Yth,</p>
        <p style="font-weight: 700;">{{ $surat->tujuan }}</p>
    </div>

    <div style="margin-bottom: 24px; color: #111;">
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: 0.95rem;">
            <tr>
                <td style="width: 15%; padding: 4px 0; font-weight: 600; vertical-align: top;">Perihal</td>
                <td style="width: 5%; padding: 4px 0; vertical-align: top;">:</td>
                <td style="width: 80%; padding: 4px 0; font-weight: 700;">{{ $surat->perihal }}</td>
            </tr>
        </table>
    </div>

    <div style="margin-bottom: 32px; color: #111; line-height: 1.6; text-align: justify;">
        {!! nl2br(e($surat->isi_surat)) !!}
    </div>
    
    @if($surat->tampilkan_piutang && $surat->tenantMasuk)
    @php
        // Kalkulasi piutang cepat untuk preview
        $invoices = \App\Models\Invoice::where('tenant_masuk_id', $surat->tenant_masuk_id)
            ->whereIn('status', ['Belum Lunas', 'Sebagian'])
            ->get();
        $totalTagihan = $invoices->sum('jumlah_tagihan');
        $totalDibayar = 0;
        foreach($invoices as $inv) {
            $totalDibayar += $inv->pembayarans()->where('status_pembayaran', 'Diterima')->sum('jumlah_bayar');
        }
        $piutang = max(0, $totalTagihan - $totalDibayar);
    @endphp
    <div style="margin-top: 15px; margin-bottom: 15px; padding: 10px; border: 1px dashed #000; color: #111;">
        <strong>Informasi Tambahan:</strong><br>
        Terdapat sisa kewajiban / piutang yang belum terselesaikan sebesar: <br>
        <span style="font-size: 14pt; font-weight: bold; color: #d32f2f;">Rp {{ number_format($piutang, 0, ',', '.') }}</span>
    </div>
    @endif

    <div style="display: flex; justify-content: {{ $surat->tampilkan_ttd_tenant ? 'space-between' : 'flex-end' }}; margin-top: 40px; color: #111;">
        
        @if($surat->tampilkan_ttd_tenant)
        <div style="text-align: center; width: 250px;">
            <p style="margin-bottom: 10px;">Pihak Tenant,</p>
            
            @if($surat->ttd_tenant_path)
                <img src="{{ asset($surat->ttd_tenant_path) }}" alt="Tanda Tangan Tenant" style="height: 70px; object-fit: contain; margin: 0 auto;">
            @else
                <div style="height: 70px;"></div>
            @endif
            
            <p style="font-weight: 700; text-decoration: underline; margin-top: 10px;">{{ $surat->tenantMasuk ? $surat->tenantMasuk->nama_tenant : '(...................................)' }}</p>
            <p>Penyewa</p>
        </div>
        @endif

        <div style="text-align: center; width: 250px;">
            <p style="margin-bottom: 10px;">Hormat Kami,<br><strong>PT. PAKUAN KARYA MANDIRI</strong></p>
            
            @if($surat->ttd_digital_path)
                <img src="{{ asset($surat->ttd_digital_path) }}" alt="Tanda Tangan" style="height: 70px; object-fit: contain; margin: 0 auto;">
            @else
                <div style="height: 70px;"></div>
            @endif
            
            <p style="font-weight: 700; text-decoration: underline; margin-top: 10px;">{{ $surat->ttd_nama }}</p>
            <p>Management</p>
        </div>

    </div>
</div>

@endsection
