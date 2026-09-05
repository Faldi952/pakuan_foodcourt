@extends('landing.layout')
@section('title', 'Pengajuan Berhasil Dikirim - Pakuan Food Court')

@section('content')
<div class="container py-5 text-center" style="min-height: 75vh; display: flex; align-items: center; justify-content: center;">
    <div class="p-4 p-md-5 rounded-4 shadow-lg text-white" style="max-width: 580px; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(16px); border: 1px solid rgba(16, 185, 129, 0.3);">
        <div class="mb-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 72px; height: 72px; background: rgba(16, 185, 129, 0.15); color: #10b981;">
                <i class="bi bi-check-circle-fill" style="font-size: 2.5rem;"></i>
            </span>
        </div>
        <h2 class="fw-bold mb-2" style="color: #ffffff !important; font-size: clamp(1.5rem, 4vw, 2rem);">Pengajuan Menu Berhasil!</h2>
        <p class="mb-4" style="color: #e2e8f0 !important; font-size: 0.95rem;">
            Terima kasih telah melengkapi data menu untuk <strong style="color: #00ff94;">{{ $submission->tenant->nama_tenant ?? 'Tenant' }}</strong>.
        </p>

        <div class="p-3 mb-4 rounded-3 text-start" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); font-size: 0.88rem;">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Nomor Tiket:</span>
                <span class="fw-bold font-monospace text-warning">#SUB-{{ str_pad($submission->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Status Pengajuan:</span>
                <span class="badge bg-warning text-dark fw-bold">Menunggu Review Admin</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Jumlah Menu Diajukan:</span>
                <span class="fw-bold text-white">{{ count($submission->payload_json ?? []) }} Menu</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Waktu Kirim:</span>
                <span class="text-white">{{ $submission->created_at->format('d M Y, H:i') }} WIB</span>
            </div>
        </div>

        <p class="text-muted mb-4" style="font-size: 0.85rem;">
            Tim Pengelola Food Court akan memeriksa foto, nama, dan harga menu Anda. Setelah disetujui, menu akan otomatis tampil di halaman website resmi.
        </p>

        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="{{ route('daftar.tenant') }}" class="btn btn-outline-light px-4 py-2" style="border-radius: 12px; font-size: 0.9rem;">
                <i class="bi bi-shop me-1"></i> Ke Halaman Tenant
            </a>
            <a href="{{ route('pengajuan-menu.index') }}" class="btn btn-success px-4 py-2" style="border-radius: 12px; font-size: 0.9rem; background: #10b981; border: none;">
                <i class="bi bi-pencil-square me-1"></i> Ajukan Tenant Lain
            </a>
        </div>
    </div>
</div>
@endsection
