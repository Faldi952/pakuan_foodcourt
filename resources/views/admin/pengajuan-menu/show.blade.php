@extends('layouts.admin')

@section('title', 'Detail Pengajuan Menu • ' . ($submission->tenant->nama_tenant ?? 'Tenant'))

@section('content')
<div class="page-header">
    <div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:6px">
            <a href="{{ route('admin.pengajuan-menu.index') }}" style="color:var(--text-muted);text-decoration:none">Pengajuan Menu</a>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span style="color:#818cf8;font-weight:600">Review #SUB-{{ str_pad($submission->id, 5, '0', STR_PAD_LEFT) }}</span>
        </div>
        <h1>Review Pengajuan: {{ $submission->tenant->nama_tenant ?? '-' }}</h1>
        <p>Periksa detail nama menu, harga, varian rasa, dan foto sebelum disetujui.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px">
        <a href="{{ route('admin.pengajuan-menu.index') }}" class="btn-secondary" style="padding:8px 16px;font-size:0.82rem">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Antrean
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-error">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
    </div>
@endif

<div style="display:grid;grid-template-columns:320px 1fr;gap:24px;align-items:start">
    {{-- KOLOM KIRI: INFO PENGAJUAN & ACTION --}}
    <div>
        <div class="card-3d" style="padding:22px;margin-bottom:20px">
            <h3 style="font-size:0.95rem;font-weight:700;color:var(--text-primary);margin-bottom:16px;border-bottom:1px solid var(--dark-border);padding-bottom:10px">
                Status & Info Pengirim
            </h3>

            <div style="display:flex;flex-direction:column;gap:12px;font-size:0.85rem">
                <div>
                    <span style="color:var(--text-muted);display:block;font-size:0.75rem">Status Saat Ini</span>
                    @if($submission->status == 'pending')
                        <span class="badge" style="background:rgba(245,158,11,0.15);color:#fbbf24;border:1px solid rgba(245,158,11,0.3);padding:6px 12px;border-radius:8px;font-weight:700;display:inline-block;margin-top:4px">
                            <i class="bi bi-clock me-1"></i> Menunggu Persetujuan
                        </span>
                    @elseif($submission->status == 'approved')
                        <span class="badge" style="background:rgba(16,185,129,0.15);color:#10b981;border:1px solid rgba(16,185,129,0.3);padding:6px 12px;border-radius:8px;font-weight:700;display:inline-block;margin-top:4px">
                            <i class="bi bi-check2-circle me-1"></i> Telah Disetujui
                        </span>
                    @else
                        <span class="badge" style="background:rgba(239,68,68,0.15);color:#f87171;border:1px solid rgba(239,68,68,0.3);padding:6px 12px;border-radius:8px;font-weight:700;display:inline-block;margin-top:4px">
                            <i class="bi bi-x-circle me-1"></i> Ditolak
                        </span>
                    @endif
                </div>

                <div>
                    <span style="color:var(--text-muted);display:block;font-size:0.75rem">Nama Tenant</span>
                    <strong style="color:#fff">{{ $submission->tenant->nama_tenant ?? '-' }}</strong>
                    <span style="color:var(--text-muted);display:block;font-size:0.75rem">Kode: {{ $submission->tenant->kode_tenant ?? '-' }}</span>
                </div>

                <div>
                    <span style="color:var(--text-muted);display:block;font-size:0.75rem">Nama Pengisi / Penanggung Jawab</span>
                    <span style="color:var(--text-primary)">{{ $submission->nama_pengaju ?: 'Tidak diisi' }}</span>
                </div>

                <div>
                    <span style="color:var(--text-muted);display:block;font-size:0.75rem">No. WhatsApp</span>
                    @if($submission->no_whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $submission->no_whatsapp) }}" target="_blank" style="color:#00ff94;font-weight:600;text-decoration:none">
                            <i class="bi bi-whatsapp me-1"></i> {{ $submission->no_whatsapp }}
                        </a>
                    @else
                        <span style="color:var(--text-muted)">-</span>
                    @endif
                </div>

                <div>
                    <span style="color:var(--text-muted);display:block;font-size:0.75rem">Waktu Pengajuan</span>
                    <span style="color:var(--text-primary)">{{ $submission->created_at->format('d M Y, H:i') }} WIB</span>
                </div>

                @if($submission->catatan_tenant)
                    <div style="background:rgba(255,255,255,0.03);padding:10px;border-radius:10px;border:1px solid rgba(255,255,255,0.07)">
                        <span style="color:#818cf8;display:block;font-size:0.75rem;font-weight:700">Pesan / Catatan Tenant:</span>
                        <p style="color:var(--text-primary);margin:4px 0 0;font-size:0.8rem;white-space:pre-wrap">{{ $submission->catatan_tenant }}</p>
                    </div>
                @endif

                @if($submission->reviewed_at)
                    <div style="border-top:1px dashed var(--dark-border);padding-top:10px;margin-top:4px">
                        <span style="color:var(--text-muted);display:block;font-size:0.75rem">Direview oleh</span>
                        <span style="color:#fff">{{ $submission->reviewer->name ?? 'Admin' }}</span>
                        <span style="color:var(--text-muted);display:block;font-size:0.72rem">{{ $submission->reviewed_at->format('d M Y H:i') }}</span>
                    </div>
                @endif

                @if($submission->catatan_admin)
                    <div style="background:rgba(239,68,68,0.05);border:1px solid rgba(239,68,68,0.2);padding:10px;border-radius:10px">
                        <span style="color:#f87171;display:block;font-size:0.75rem;font-weight:700">Catatan Admin:</span>
                        <p style="color:#fca5a5;margin:4px 0 0;font-size:0.8rem">{{ $submission->catatan_admin }}</p>
                    </div>
                @endif
            </div>

            @if($submission->foto_tenant_path)
                <div style="margin-top:16px;border-top:1px solid var(--dark-border);padding-top:14px">
                    <span style="color:var(--text-muted);display:block;font-size:0.75rem;margin-bottom:6px">Foto Banner Tenant Baru:</span>
                    <div style="height:120px;border-radius:10px;overflow:hidden;border:1px solid var(--dark-border)">
                        <img src="{{ asset('storage/' . $submission->foto_tenant_path) }}" style="width:100%;height:100%;object-fit:cover">
                    </div>
                </div>
            @endif
        </div>

        {{-- PANEL TOMBOL AKSI MODERASI --}}
        @if($submission->status == 'pending')
            <div class="card-3d" style="padding:22px">
                <h3 style="font-size:0.95rem;font-weight:700;color:var(--text-primary);margin-bottom:14px">
                    Keputusan Moderasi
                </h3>

                {{-- FORM APPROVE --}}
                <form method="POST" action="{{ route('admin.pengajuan-menu.approve', $submission->id) }}" onsubmit="return confirm('Apakah Anda yakin menyetujui menu ini? Menu lama tenant akan disinkronkan dengan menu yang diajukan ini.')">
                    @csrf
                    <div style="margin-bottom:12px">
                        <label style="font-size:0.75rem;color:var(--text-muted);display:block;margin-bottom:4px">Catatan Persetujuan (Opsional)</label>
                        <input type="text" name="catatan_admin" class="input-3d" placeholder="Misal: Sudah sesuai...">
                    </div>
                    <button type="submit" class="btn-primary" style="width:100%;justify-content:center;padding:12px;background:linear-gradient(135deg,#10b981,#059669)">
                        <i class="bi bi-check2-circle me-1"></i> Setujui & Terapkan Menu
                    </button>
                </form>

                <div class="glow-divider" style="margin:16px 0"></div>

                {{-- FORM REJECT --}}
                <form method="POST" action="{{ route('admin.pengajuan-menu.reject', $submission->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?')">
                    @csrf
                    <div style="margin-bottom:12px">
                        <label style="font-size:0.75rem;color:#f87171;display:block;margin-bottom:4px">Alasan Penolakan <span style="color:#ef4444">*</span></label>
                        <textarea name="catatan_admin" class="input-3d" rows="2" placeholder="Tulis alasan mengapa menu ditolak..." required></textarea>
                    </div>
                    <button type="submit" class="icon-btn-red" style="width:100%;height:auto;padding:10px;border-radius:12px;font-weight:600;font-size:0.82rem;display:flex;align-items:center;justify-content:center;gap:6px">
                        <i class="bi bi-x-circle me-1"></i> Tolak Pengajuan
                    </button>
                </form>
            </div>
        @endif
    </div>

    {{-- KOLOM KANAN: DAFTAR MENU & VARIAN YANG DIAJUKAN --}}
    <div>
        <div class="card-3d" style="padding:24px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;border-bottom:1px solid var(--dark-border);padding-bottom:14px">
                <div>
                    <h2 style="font-size:1.15rem;font-weight:700;color:var(--text-primary);margin:0">
                        Daftar Menu yang Diajukan ({{ count($menus) }} Item)
                    </h2>
                    <p style="font-size:0.8rem;color:var(--text-muted);margin:4px 0 0">
                        Menu-menu di bawah ini yang akan menggantikan katalog menu tenant saat disetujui.
                    </p>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:16px">
                @forelse($menus as $m)
                    <div style="background:rgba(10,11,20,0.5);border:1px solid var(--dark-border);border-radius:16px;overflow:hidden;display:flex;flex-direction:column">
                        @if(!empty($m['foto_path']))
                            <div style="height:140px;border-bottom:1px solid var(--dark-border);position:relative">
                                <img src="{{ asset('storage/' . $m['foto_path']) }}" style="width:100%;height:100%;object-fit:cover">
                                @if(!empty($m['jenis_menu']))
                                    <span style="position:absolute;top:8px;left:8px;background:rgba(0,0,0,0.7);backdrop-filter:blur(6px);color:#fff;font-size:0.7rem;padding:3px 8px;border-radius:6px;font-weight:600">
                                        {{ $m['jenis_menu'] }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <div style="height:80px;background:rgba(255,255,255,0.02);border-bottom:1px solid var(--dark-border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:0.8rem">
                                <i class="bi bi-image me-1"></i> Tidak ada foto
                            </div>
                        @endif

                        <div style="padding:16px;flex:1;display:flex;flex-direction:column">
                            <h4 style="font-size:0.95rem;font-weight:700;color:#fff;margin-bottom:6px">
                                {{ $m['nama_menu'] ?? '-' }}
                            </h4>

                            @php
                                $hasVariants = (!empty($m['variants']) && count($m['variants']) > 0);
                                $hasToppings = (!empty($m['toppings']) && count($m['toppings']) > 0);

                                // Kumpulkan semua harga ukuran / varian untuk rentang harga
                                $allPrices = [];
                                if ($hasVariants) {
                                    foreach ($m['variants'] as $v) {
                                        if (!empty($v['ukurans']) && count($v['ukurans']) > 0) {
                                            foreach ($v['ukurans'] as $u) {
                                                $allPrices[] = $u['harga'];
                                            }
                                        } else {
                                            $allPrices[] = $v['harga'] ?? 0;
                                        }
                                    }
                                } else {
                                    $allPrices[] = $m['harga_menu'] ?? 0;
                                }

                                $minP = count($allPrices) > 0 ? min($allPrices) : ($m['harga_menu'] ?? 0);
                                $maxP = count($allPrices) > 0 ? max($allPrices) : ($m['harga_menu'] ?? 0);
                            @endphp

                            <p style="font-size:1.05rem;font-weight:800;color:var(--accent-light);margin-bottom:10px">
                                @if($minP == $maxP)
                                    Rp {{ number_format($minP, 0, ',', '.') }}
                                @else
                                    Rp {{ number_format($minP, 0, ',', '.') }} - {{ number_format($maxP, 0, ',', '.') }}
                                @endif
                            </p>

                            @if($hasVariants || $hasToppings)
                                <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:10px;padding:10px;margin-top:auto;display:flex;flex-direction:column;gap:8px">
                                    {{-- Varian Rasa & Ukurannya --}}
                                    @if($hasVariants)
                                        <div>
                                            <span style="font-size:0.72rem;font-weight:700;color:#c084fc;display:block;margin-bottom:4px">
                                                <i class="bi bi-diagram-3-fill me-1"></i> Pilihan Varian Rasa ({{ count($m['variants']) }}):
                                            </span>
                                            <div style="display:flex;flex-direction:column;gap:5px">
                                                @foreach($m['variants'] as $v)
                                                    <div style="background:rgba(168,85,247,0.08);border:1px solid rgba(168,85,247,0.2);padding:5px 8px;border-radius:6px">
                                                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem">
                                                            <strong style="color:#e2e8f0">{{ $v['nama_varian'] }}</strong>
                                                            @if(empty($v['ukurans']) || count($v['ukurans']) == 0)
                                                                <span style="font-weight:700;color:#c084fc">
                                                                    {{ ($v['harga'] ?? 0) > 0 ? 'Rp ' . number_format($v['harga'], 0, ',', '.') : 'Standar' }}
                                                                </span>
                                                            @endif
                                                        </div>

                                                        @if(!empty($v['ukurans']) && count($v['ukurans']) > 0)
                                                            <div style="display:flex;flex-wrap:wrap;gap:4px;margin-top:4px;padding-top:4px;border-top:1px dashed rgba(255,255,255,0.08)">
                                                                @foreach($v['ukurans'] as $u)
                                                                    <span style="font-size:0.68rem;background:rgba(6,182,212,0.15);color:#06b6d4;padding:1px 6px;border-radius:4px;border:1px solid rgba(6,182,212,0.3)">
                                                                        {{ $u['nama_ukuran'] }}: <b>Rp {{ number_format($u['harga'], 0, ',', '.') }}</b>
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Topping Ekstra --}}
                                    @if($hasToppings)
                                        <div>
                                            <span style="font-size:0.72rem;font-weight:700;color:#00ff94;display:block;margin-bottom:4px">
                                                <i class="bi bi-plus-square-dotted me-1"></i> Topping Ekstra ({{ count($m['toppings']) }}):
                                            </span>
                                            <div style="display:flex;flex-direction:column;gap:3px">
                                                @foreach($m['toppings'] as $t)
                                                    <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:rgba(0,255,148,0.05);border:1px solid rgba(0,255,148,0.15);padding:3px 8px;border-radius:6px">
                                                        <span style="color:#e2e8f0">{{ $t['nama_topping'] }}</span>
                                                        <span style="font-weight:700;color:#00ff94">+Rp {{ number_format($t['harga'], 0, ',', '.') }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if(!empty($m['kategori_menu']))
                                <div style="margin-top:8px;font-size:0.75rem;color:var(--text-muted)">
                                    <i class="bi bi-tag me-1"></i> {{ $m['kategori_menu'] }}
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--text-muted)">
                        Tidak ada menu dalam pengajuan ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 991px) {
        div[style*="grid-template-columns:320px 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
