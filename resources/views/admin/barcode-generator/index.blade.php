@extends('layouts.admin')

@section('title', 'Pembuat Barcode & QR Code')

@section('content')
<!-- JsBarcode CDN untuk render 1D Barcode -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

<div class="page-header" style="margin-bottom: 24px;">
    <div>
        <h1 style="font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin: 0 0 6px 0;">Pembuat Barcode & QR Code</h1>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Buat, simpan, cetak, dan kelola riwayat Barcode serta QR Code untuk meja, menu, atau kebutuhan operasional lainnya.</p>
    </div>
</div>

@if(session('success'))
    <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-weight: 500;">
        <svg style="width: 20px; height: 20px; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if($errors->any())
    <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px;">
        <ul style="margin: 0; padding-left: 20px; font-size: 0.875rem;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(!$tableExists)
    <div style="background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.3); color: #f59e0b; padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; font-size: 0.875rem;">
        ⚠️ <strong>Info Database:</strong> Tabel <code>generated_barcodes</code> belum terpasang. Jalankan <code>php artisan migrate</code> saat MySQL server aktif untuk mulai menyimpan riwayat.
    </div>
@endif

<!-- GRID: FORM GENERATOR + LIVE PREVIEW -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; margin-bottom: 36px;">
    <!-- Form Input & Simpan -->
    <div class="card-3d" style="padding: 24px;">
        <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin-bottom: 18px; display: flex; align-items: center; gap: 8px;">
            <svg style="width: 20px; height: 20px; color: var(--accent);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Buat Kode Baru
        </h3>

        <form action="{{ route('admin.barcode-generator.store') }}" method="POST" id="form-generator">
            @csrf

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px;">Judul / Label <span style="color: #ef4444;">*</span></label>
                <input type="text" name="title" id="input-title" required class="input-3d" style="width: 100%;" placeholder="Contoh: Menu Digital Tenant 1 / Meja VIP 01" value="{{ old('title') }}" oninput="updatePreviewTitle()">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px;">Tipe Kode <span style="color: #ef4444;">*</span></label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1px solid var(--border-main); border-radius: 10px; cursor: pointer; background: rgba(255,255,255,0.02);">
                        <input type="radio" name="type" value="qr" id="type-qr" checked onchange="handleTypeChange()">
                        <span style="font-size: 0.875rem; font-weight: 600;">QR Code (2D)</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; padding: 10px 14px; border: 1px solid var(--border-main); border-radius: 10px; cursor: pointer; background: rgba(255,255,255,0.02);">
                        <input type="radio" name="type" value="barcode" id="type-barcode" onchange="handleTypeChange()">
                        <span style="font-size: 0.875rem; font-weight: 600;">Barcode Batang (1D)</span>
                    </label>
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px;">Isi Teks / URL (Link) <span style="color: #ef4444;">*</span></label>
                <input type="text" name="content" id="input-content" required class="input-3d" style="width: 100%;" placeholder="Contoh: https://foodcourt.com/menu atau ID-100234" value="{{ old('content') }}" oninput="triggerLivePreview()" autocomplete="off">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px;">Catatan (Opsional)</label>
                <textarea name="notes" id="input-notes" class="input-3d" style="width: 100%; min-height: 60px; resize: vertical;" placeholder="Keterangan tambahan untuk label ini">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                Simpan ke Riwayat
            </button>
        </form>
    </div>

    <!-- Live Preview Box -->
    <div class="card-3d" style="padding: 24px; display: flex; flex-direction: column;">
        <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin-bottom: 18px; display: flex; align-items: center; gap: 8px;">
            <svg style="width: 20px; height: 20px; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
            Live Preview
        </h3>

        <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 20px; background: rgba(10, 11, 20, 0.4); border-radius: 16px; border: 1px dashed var(--border-main); min-height: 280px;">
            <div id="preview-container" style="display: none; flex-direction: column; align-items: center; gap: 16px; width: 100%;">
                <div style="font-size: 0.95rem; font-weight: 700; color: var(--text-main); text-align: center;" id="preview-title-display">Judul Barcode</div>
                
                <div style="background: white; padding: 14px; border-radius: 12px; display: flex; justify-content: center; align-items: center; max-width: 100%;">
                    <!-- Image QR -->
                    <img id="qr-live-img" src="" alt="QR Code" style="width: 180px; height: 180px; object-fit: contain; display: block;">
                    <!-- SVG 1D Barcode -->
                    <svg id="barcode-live-svg" style="display: none; max-width: 100%;"></svg>
                </div>

                <div id="preview-content-display" style="font-size: 0.75rem; color: var(--text-muted); font-family: monospace; word-break: break-all; max-width: 90%; text-align: center; background: rgba(255,255,255,0.05); padding: 4px 10px; border-radius: 6px;"></div>

                <div style="display: flex; gap: 10px; width: 100%; justify-content: center;">
                    <a id="btn-download-preview" href="#" class="btn-primary" style="padding: 8px 16px; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 6px;" download="code.png">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download PNG
                    </a>
                </div>
            </div>

            <div id="preview-placeholder" style="color: var(--text-muted); font-size: 0.9rem; text-align: center;">
                <svg style="width: 48px; height: 48px; margin: 0 auto 12px; opacity: 0.5;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                Ketik teks atau URL di samping untuk melihat pratinjau langsung.
            </div>
        </div>
    </div>
</div>

<!-- SECTION: TABEL RIWAYAT BARCODE & QR CODE -->
<div class="card-3d" style="padding: 24px;">
    <div style="display: flex; flex-direction: column; md:flex-row; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 20px;">
        <div>
            <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--text-main); margin: 0 0 4px 0;">Riwayat Barcode & QR Code</h2>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">Daftar kode yang pernah dibuat untuk dicetak ulang, diedit, atau dihapus.</p>
        </div>

        <!-- Filter & Pencarian -->
        <form method="GET" action="{{ route('admin.barcode-generator.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; width: 100%; max-width: 500px;">
            <input type="text" name="search" value="{{ request('search') }}" class="input-3d" placeholder="Cari nama atau teks..." style="flex: 1; min-width: 180px; padding: 8px 14px; font-size: 0.85rem;">
            
            <select name="type" class="input-3d" style="padding: 8px 12px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Tipe</option>
                <option value="qr" {{ request('type') === 'qr' ? 'selected' : '' }}>QR Code</option>
                <option value="barcode" {{ request('type') === 'barcode' ? 'selected' : '' }}>Barcode 1D</option>
            </select>

            <button type="submit" class="btn-primary" style="padding: 8px 14px; font-size: 0.85rem;">Cari</button>
            @if(request('search') || request('type'))
                <a href="{{ route('admin.barcode-generator.index') }}" class="input-3d" style="padding: 8px 12px; font-size: 0.85rem; text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">Reset</a>
            @endif
        </form>
    </div>

    @if(!$tableExists || $barcodes->isEmpty())
        <div style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
            <svg style="width: 48px; height: 48px; margin: 0 auto 12px; opacity: 0.4;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <div style="font-weight: 600; font-size: 1rem; color: var(--text-main); margin-bottom: 4px;">Belum Ada Riwayat</div>
            <p style="font-size: 0.85rem; margin: 0;">Silakan buat kode pertama Anda menggunakan formulir di atas dan klik "Simpan ke Riwayat".</p>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-main); color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th style="padding: 12px 14px; width: 50px;">No</th>
                        <th style="padding: 12px 14px; width: 100px;">Pratinjau</th>
                        <th style="padding: 12px 14px;">Judul & Catatan</th>
                        <th style="padding: 12px 14px; width: 110px;">Tipe</th>
                        <th style="padding: 12px 14px;">Isi Teks / URL</th>
                        <th style="padding: 12px 14px; width: 130px;">Dibuat Pada</th>
                        <th style="padding: 12px 14px; width: 280px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barcodes as $idx => $item)
                        <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05); transition: background 0.2s;">
                            <td style="padding: 14px; color: var(--text-muted); font-weight: 600;">
                                {{ $barcodes->firstItem() + $idx }}
                            </td>
                            <td style="padding: 14px;">
                                <div style="background: white; padding: 6px; border-radius: 8px; width: 64px; height: 64px; display: flex; align-items: center; justify-content: center; cursor: pointer;" onclick="previewModal('{{ $item->title }}', '{{ $item->type }}', '{{ addslashes($item->content) }}')">
                                    @if($item->type === 'barcode')
                                        <svg class="table-barcode-svg" data-content="{{ $item->content }}" style="max-width: 52px; max-height: 52px;"></svg>
                                    @else
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($item->content) }}" alt="QR" style="width: 100%; height: 100%; object-fit: contain;">
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 14px;">
                                <div style="font-weight: 700; color: var(--text-main); font-size: 0.95rem; margin-bottom: 2px;">{{ $item->title }}</div>
                                @if($item->notes)
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $item->notes }}</div>
                                @endif
                            </td>
                            <td style="padding: 14px;">
                                @if($item->type === 'barcode')
                                    <span style="display: inline-block; padding: 4px 8px; background: rgba(59, 130, 246, 0.15); color: #3b82f6; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">Barcode 1D</span>
                                @else
                                    <span style="display: inline-block; padding: 4px 8px; background: rgba(16, 185, 129, 0.15); color: #10b981; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">QR Code</span>
                                @endif
                            </td>
                            <td style="padding: 14px;">
                                <span style="font-family: monospace; font-size: 0.8rem; background: rgba(255, 255, 255, 0.05); padding: 4px 8px; border-radius: 6px; word-break: break-all; display: inline-block; max-width: 250px;">
                                    {{ Str::limit($item->content, 40) }}
                                </span>
                            </td>
                            <td style="padding: 14px; font-size: 0.8rem; color: var(--text-muted);">
                                {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td style="padding: 14px; text-align: center;">
                                <div style="display: flex; gap: 6px; justify-content: center; align-items: center; flex-wrap: wrap;">
                                    <!-- CETAK -->
                                    <a href="{{ route('admin.barcode-generator.print', $item->id) }}" target="_blank" title="Cetak Label" style="padding: 6px 10px; background: rgba(99, 102, 241, 0.15); color: #818cf8; border-radius: 8px; font-size: 0.75rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                        <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                        Cetak
                                    </a>

                                    <!-- DOWNLOAD -->
                                    <button type="button" onclick="downloadBarcodeItem('{{ $item->type }}', '{{ addslashes($item->content) }}', '{{ addslashes($item->title) }}')" title="Download Gambar" style="padding: 6px 10px; background: rgba(16, 185, 129, 0.15); color: #34d399; border: none; border-radius: 8px; font-size: 0.75rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                        <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        Download
                                    </button>

                                    <!-- EDIT -->
                                    <button type="button" onclick="openEditModal({{ $item->id }}, '{{ addslashes($item->title) }}', '{{ $item->type }}', '{{ addslashes($item->content) }}', '{{ addslashes($item->notes ?? '') }}')" title="Edit" style="padding: 6px 10px; background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: none; border-radius: 8px; font-size: 0.75rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                        <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Edit
                                    </button>

                                    <!-- HAPUS -->
                                    <form action="{{ route('admin.barcode-generator.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barcode ini dari riwayat?')" style="margin: 0; display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus" style="padding: 6px 10px; background: rgba(239, 68, 68, 0.15); color: #f87171; border: none; border-radius: 8px; font-size: 0.75rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                            <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $barcodes->links() }}
        </div>
    @endif
</div>

<!-- MODAL EDIT -->
<div id="edit-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div class="card-3d" style="width: 100%; max-width: 520px; padding: 24px; position: relative;">
        <button onclick="closeEditModal()" style="position: absolute; top: 16px; right: 16px; background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.25rem;">&times;</button>
        
        <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--text-main); margin-bottom: 18px;">Edit Barcode / QR Code</h3>
        
        <form id="edit-form" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px;">Judul / Label</label>
                <input type="text" name="title" id="edit-title" required class="input-3d" style="width: 100%;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px;">Tipe Kode</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; border: 1px solid var(--border-main); border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="type" value="qr" id="edit-type-qr">
                        <span style="font-size: 0.85rem; font-weight: 600;">QR Code (2D)</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px 12px; border: 1px solid var(--border-main); border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="type" value="barcode" id="edit-type-barcode">
                        <span style="font-size: 0.85rem; font-weight: 600;">Barcode 1D</span>
                    </label>
                </div>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px;">Isi Teks / URL</label>
                <input type="text" name="content" id="edit-content" required class="input-3d" style="width: 100%;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 6px;">Catatan (Opsional)</label>
                <textarea name="notes" id="edit-notes" class="input-3d" style="width: 100%; min-height: 60px; resize: vertical;"></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeEditModal()" class="input-3d" style="padding: 10px 18px; cursor: pointer;">Batal</button>
                <button type="submit" class="btn-primary" style="padding: 10px 18px; font-weight: 700;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL PREVIEW BESAR -->
<div id="preview-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div class="card-3d" style="width: 100%; max-width: 400px; padding: 24px; position: relative; text-align: center;">
        <button onclick="closePreviewModal()" style="position: absolute; top: 16px; right: 16px; background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.25rem;">&times;</button>
        <h3 id="modal-preview-title" style="font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin-bottom: 16px;">Pratinjau Kode</h3>
        <div style="background: white; padding: 16px; border-radius: 12px; display: inline-flex; justify-content: center; align-items: center; margin-bottom: 16px; max-width: 100%;">
            <img id="modal-preview-img" src="" alt="QR" style="max-width: 220px; max-height: 220px; display: none;">
            <svg id="modal-preview-svg" style="display: none; max-width: 100%;"></svg>
        </div>
        <div id="modal-preview-content" style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace; word-break: break-all; margin-bottom: 16px;"></div>
        <button type="button" id="modal-preview-download" class="btn-primary" style="padding: 10px 20px; font-size: 0.85rem; font-weight: 700; width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Download Gambar (PNG)
        </button>
    </div>
</div>

<script>
    let debounceTimer;

    function handleTypeChange() {
        triggerLivePreview();
    }

    function updatePreviewTitle() {
        const title = document.getElementById('input-title').value.trim();
        document.getElementById('preview-title-display').innerText = title || 'Judul Barcode';
    }

    function triggerLivePreview() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const content = document.getElementById('input-content').value.trim();
            const isBarcode = document.getElementById('type-barcode').checked;
            const container = document.getElementById('preview-container');
            const placeholder = document.getElementById('preview-placeholder');
            const qrImg = document.getElementById('qr-live-img');
            const barcodeSvg = document.getElementById('barcode-live-svg');
            const contentDisplay = document.getElementById('preview-content-display');
            const downloadBtn = document.getElementById('btn-download-preview');

            updatePreviewTitle();

            if (!content) {
                container.style.display = 'none';
                placeholder.style.display = 'block';
                return;
            }

            placeholder.style.display = 'none';
            container.style.display = 'flex';
            contentDisplay.innerText = content;

            if (isBarcode) {
                qrImg.style.display = 'none';
                barcodeSvg.style.display = 'block';
                try {
                    JsBarcode("#barcode-live-svg", content, {
                        format: "CODE128",
                        width: 2,
                        height: 70,
                        displayValue: true
                    });
                } catch(e) {
                    console.error("Barcode invalid:", e);
                }

                // Download logic for SVG Barcode
                downloadBtn.onclick = function() {
                    const svgData = new XMLSerializer().serializeToString(barcodeSvg);
                    const svgBlob = new Blob([svgData], { type: "image/svg+xml;charset=utf-8" });
                    const svgUrl = URL.createObjectURL(svgBlob);
                    const downloadLink = document.createElement("a");
                    downloadLink.href = svgUrl;
                    downloadLink.download = `Barcode-${content.substring(0, 15).replace(/[^a-z0-9]/gi, '_')}.svg`;
                    document.body.appendChild(downloadLink);
                    downloadLink.click();
                    document.body.removeChild(downloadLink);
                    return false;
                };
            } else {
                barcodeSvg.style.display = 'none';
                qrImg.style.display = 'block';
                const url = `https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${encodeURIComponent(content)}`;
                qrImg.src = url;

                downloadBtn.onclick = null;
                fetch(url)
                    .then(res => res.blob())
                    .then(blob => {
                        const objectUrl = URL.createObjectURL(blob);
                        downloadBtn.href = objectUrl;
                        downloadBtn.download = `QR-${content.substring(0, 15).replace(/[^a-z0-9]/gi, '_')}.png`;
                    })
                    .catch(() => {
                        downloadBtn.href = url;
                        downloadBtn.target = '_blank';
                    });
            }
        }, 250);
    }

    // Modal Edit
    function openEditModal(id, title, type, content, notes) {
        document.getElementById('edit-form').action = `{{ url('admin/barcode-generator') }}/${id}`;
        document.getElementById('edit-title').value = title;
        document.getElementById('edit-content').value = content;
        document.getElementById('edit-notes').value = notes;
        
        if (type === 'barcode') {
            document.getElementById('edit-type-barcode').checked = true;
        } else {
            document.getElementById('edit-type-qr').checked = true;
        }

        const modal = document.getElementById('edit-modal');
        modal.style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('edit-modal').style.display = 'none';
    }

    // Modal Preview Thumbnail
    function previewModal(title, type, content) {
        document.getElementById('modal-preview-title').innerText = title;
        document.getElementById('modal-preview-content').innerText = content;
        const img = document.getElementById('modal-preview-img');
        const svg = document.getElementById('modal-preview-svg');

        if (type === 'barcode') {
            img.style.display = 'none';
            svg.style.display = 'block';
            try {
                JsBarcode(svg, content, {
                    format: "CODE128",
                    width: 2,
                    height: 60,
                    displayValue: true
                });
            } catch(e) {}
        } else {
            svg.style.display = 'none';
            img.style.display = 'block';
            img.src = `https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${encodeURIComponent(content)}`;
        }

        document.getElementById('modal-preview-download').onclick = function() {
            downloadBarcodeItem(type, content, title);
        };

        document.getElementById('preview-modal').style.display = 'flex';
    }

    function closePreviewModal() {
        document.getElementById('preview-modal').style.display = 'none';
    }

    // Download item langsung dari tabel
    function downloadBarcodeItem(type, content, title) {
        const cleanTitle = (title || 'code').replace(/[^a-zA-Z0-9_-]/g, '_');
        if (type === 'barcode') {
            const canvas = document.createElement('canvas');
            try {
                JsBarcode(canvas, content, {
                    format: "CODE128",
                    width: 2,
                    height: 80,
                    displayValue: true,
                    fontSize: 14,
                    margin: 10,
                    background: "#ffffff"
                });
                const link = document.createElement('a');
                link.download = `Barcode_${cleanTitle}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
            } catch(e) {
                alert('Gagal mendownload barcode: ' + e.message);
            }
        } else {
            const url = `https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=${encodeURIComponent(content)}`;
            fetch(url)
                .then(res => res.blob())
                .then(blob => {
                    const blobUrl = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.download = `QR_${cleanTitle}.png`;
                    link.href = blobUrl;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                })
                .catch(() => {
                    window.open(url, '_blank');
                });
        }
    }

    // Render table barcodes on load
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.table-barcode-svg').forEach(function(el) {
            const text = el.getAttribute('data-content');
            if (text) {
                try {
                    JsBarcode(el, text, {
                        format: "CODE128",
                        width: 1,
                        height: 35,
                        displayValue: false
                    });
                } catch(e) {}
            }
        });
    });
</script>
@endsection
