@extends('layouts.admin')
@section('title', 'Editor Denah Food Court (2D to 3D Builder)')

@section('content')
<div class="container-fluid px-0">

    <!-- Header Section -->
    <div class="page-header mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge badge-success px-3 py-1">Interactive Map Builder</span>
                <span class="badge badge-purple px-3 py-1">2D Grid & 3D Auto-Sync</span>
            </div>
            <h1 class="h3 font-weight-bold text-white mb-1">🗺️ Denah Food Court Builder</h1>
            <p class="text-muted small mb-0">
                Tata posisi jalan, slot booth (TK, TS, TB), meja makan, dan fasilitas lainnya. Denah ini akan langsung dirender secara <strong>3D Interaktif 360°</strong> di halaman publik <em>Info Sewa</em>.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('info.sewa') }}#denah-3d-section" target="_blank" class="btn btn-secondary text-sm">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat 3D Publik
            </a>
            <button type="button" class="btn btn-secondary text-sm" onclick="open3DPreviewModal()">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                Preview 3D Live
            </button>
            <button type="button" class="btn btn-danger text-sm" onclick="resetToDefaultLayout()">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Reset Default
            </button>
            <button type="button" class="btn btn-primary text-sm shadow-lg" onclick="saveFloorPlan()">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                Simpan Denah
            </button>
        </div>
    </div>

    <!-- Alert Status Notif -->
    <div id="saveToastAlert" style="display: none;" class="alert alert-success align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <span id="toastMessage">Perubahan denah berhasil disimpan!</span>
        </div>
        <button type="button" class="btn-close btn-close-white" onclick="document.getElementById('saveToastAlert').style.display='none'"></button>
    </div>

    <div class="row g-3">
        <!-- 🛠️ TOOLBAR PALETTE (KIRI) -->
        <div class="col-xl-3 col-lg-4">
            <div class="card-3d p-3 mb-3">
                <h6 class="text-white font-weight-bold mb-3 d-flex align-items-center gap-2">
                    <span>🖌️ Palet Komponen Denah</span>
                </h6>
                <p class="text-muted small mb-3">
                    Pilih alat di bawah, lalu klik atau drag pada petak grid untuk menaruh objek.
                </p>

                <!-- Alat Jalan & Ruang Publik -->
                <div class="mb-3">
                    <span class="text-xs text-muted uppercase font-weight-bold d-block mb-2">Jalur & Sirkulasi</span>
                    <div class="d-grid gap-2">
                        <button type="button" class="tool-btn active" data-tool="road" onclick="selectTool('road', this)">
                            <div class="tool-icon bg-road">🚶</div>
                            <div class="tool-info">
                                <span class="tool-title">Jalan / Lorong Pengunjung</span>
                                <span class="tool-desc">Lantai keramik koridor utama</span>
                            </div>
                        </button>
                        <button type="button" class="tool-btn" data-tool="entrance" onclick="selectTool('entrance', this)">
                            <div class="tool-icon bg-entrance">🚪</div>
                            <div class="tool-info">
                                <span class="tool-title">Pintu Masuk Utama (Gate)</span>
                                <span class="tool-desc">Gerbang masuk food court</span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Alat Booth Tenant -->
                <div class="mb-3">
                    <span class="text-xs text-muted uppercase font-weight-bold d-block mb-2">Kios / Stand Tenant</span>
                    <div class="d-grid gap-2">
                        <button type="button" class="tool-btn" data-tool="booth_small" onclick="selectTool('booth_small', this)">
                            <div class="tool-icon bg-tk">🏪</div>
                            <div class="tool-info">
                                <span class="tool-title">Booth Kecil (TK)</span>
                                <span class="tool-desc">Ukuran 2x2m (Minuman/Snack)</span>
                            </div>
                        </button>
                        <button type="button" class="tool-btn" data-tool="booth_medium" onclick="selectTool('booth_medium', this)">
                            <div class="tool-icon bg-ts">🏪</div>
                            <div class="tool-info">
                                <span class="tool-title">Booth Sedang (TS)</span>
                                <span class="tool-desc">Ukuran 2.5x2.5m (Makanan)</span>
                            </div>
                        </button>
                        <button type="button" class="tool-btn" data-tool="booth_large" onclick="selectTool('booth_large', this)">
                            <div class="tool-icon bg-tb">🏪</div>
                            <div class="tool-info">
                                <span class="tool-title">Booth Besar (TB)</span>
                                <span class="tool-desc">Ukuran 3x3m (Resto Lengkap)</span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Alat Fasilitas & Dining -->
                <div class="mb-3">
                    <span class="text-xs text-muted uppercase font-weight-bold d-block mb-2">Fasilitas & Area Makan</span>
                    <div class="d-grid gap-2">
                        <button type="button" class="tool-btn" data-tool="dining_table" onclick="selectTool('dining_table', this)">
                            <div class="tool-icon bg-dining">🪑</div>
                            <div class="tool-info">
                                <span class="tool-title">Meja Makan Bersama</span>
                                <span class="tool-desc">Set meja & kursi pengunjung</span>
                            </div>
                        </button>
                        <button type="button" class="tool-btn" data-tool="stage" onclick="selectTool('stage', this)">
                            <div class="tool-icon bg-stage">🎤</div>
                            <div class="tool-info">
                                <span class="tool-title">Panggung / Live Music</span>
                                <span class="tool-desc">Stage perform akustik/event</span>
                            </div>
                        </button>
                        <button type="button" class="tool-btn" data-tool="toilet" onclick="selectTool('toilet', this)">
                            <div class="tool-icon bg-toilet">🚻</div>
                            <div class="tool-info">
                                <span class="tool-title">Toilet Umum</span>
                                <span class="tool-desc">Restroom pria & wanita</span>
                            </div>
                        </button>
                        <button type="button" class="tool-btn" data-tool="wastafel" onclick="selectTool('wastafel', this)">
                            <div class="tool-icon bg-wastafel">🚰</div>
                            <div class="tool-info">
                                <span class="tool-title">Wastafel & Cuci Tangan</span>
                                <span class="tool-desc">Area higienis</span>
                            </div>
                        </button>
                        <button type="button" class="tool-btn" data-tool="cashier" onclick="selectTool('cashier', this)">
                            <div class="tool-icon bg-cashier">💳</div>
                            <div class="tool-info">
                                <span class="tool-title">Pos Informasi / Kasir</span>
                                <span class="tool-desc">Customer service / Central</span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Alat Penghapus / Eraser -->
                <div class="pt-2 border-top border-secondary border-opacity-25">
                    <button type="button" class="tool-btn btn-eraser" data-tool="empty" onclick="selectTool('empty', this)">
                        <div class="tool-icon bg-eraser">🧹</div>
                        <div class="tool-info">
                            <span class="tool-title">Penghapus (Eraser)</span>
                            <span class="tool-desc">Kosongkan petak yang dipilih</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Petunjuk Penggunaan -->
            <div class="card-3d p-3">
                <h6 class="text-white font-weight-bold mb-2 small"><i class="bi bi-lightbulb-fill text-warning me-1"></i> Tips Penggunaan:</h6>
                <ul class="text-muted small ps-3 mb-0" style="font-size: 0.78rem; line-height: 1.5;">
                    <li><strong>Klik</strong> pada petak untuk menaruh objek sesuai alat yang aktif.</li>
                    <li><strong>Klik & Tahan (Drag)</strong> untuk menggambar jalan atau meja makan beruntun.</li>
                    <li><strong>Klik Petak Booth</strong> untuk mengatur Kode Slot (misal: TK 01) dan harga sewa.</li>
                </ul>
            </div>
        </div>

        <!-- 🗺️ CANVAS GRID 2D (TENGAH) -->
        <div class="col-xl-9 col-lg-8">
            <div class="card-3d p-3">
                
                <!-- Grid Header Controls -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3 pb-3 border-bottom border-secondary border-opacity-25">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-white font-weight-bold small"><i class="bi bi-grid-3x3 me-1"></i> Ukuran Grid:</span>
                        <select id="gridSizeSelect" class="input-3d py-1 px-2 text-xs" style="width: 140px;" onchange="changeGridDimensions(this.value)">
                            <option value="20x15" {{ ($floorPlan->grid_width ?? 24) == 20 ? 'selected' : '' }}>20 x 15 Petak</option>
                            <option value="24x16" {{ ($floorPlan->grid_width ?? 24) == 24 ? 'selected' : '' }}>24 x 16 Petak (Standar)</option>
                            <option value="28x18" {{ ($floorPlan->grid_width ?? 24) == 28 ? 'selected' : '' }}>28 x 18 Petak (Luas)</option>
                        </select>
                        <span class="badge badge-purple" id="gridTileCountBadge">0 Petak Terisi</span>
                    </div>

                    <!-- Zoom Controls & Quick Actions -->
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted small me-1">Zoom Grid:</span>
                        <button type="button" class="btn btn-secondary px-2 py-1 text-xs" onclick="adjustGridZoom(-0.1)" title="Perkecil Grid">
                            <i class="bi bi-dash-lg"></i>
                        </button>
                        <span id="zoomLabel" class="text-white small fw-bold px-1">100%</span>
                        <button type="button" class="btn btn-secondary px-2 py-1 text-xs" onclick="adjustGridZoom(0.1)" title="Perbesar Grid">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                        <button type="button" class="btn btn-secondary px-2 py-1 text-xs" onclick="resetGridZoom()" title="Reset Zoom">
                            <i class="bi bi-arrows-angle-contract"></i>
                        </button>
                    </div>
                </div>

                <!-- Grid Visual Workspace (Scrollable) -->
                <div class="grid-workspace-outer" id="gridOuterWrapper">
                    <div class="grid-container" id="floorPlanGrid">
                        <!-- Petak akan digenerate otomatis via JavaScript -->
                    </div>
                </div>

                <!-- Legend Bawah -->
                <div class="mt-3 pt-3 border-top border-secondary border-opacity-25 d-flex flex-wrap align-items-center gap-3 text-xs text-muted">
                    <div class="d-flex align-items-center gap-1">
                        <span class="legend-swatch bg-tk"></span> <span>TK (Kecil)</span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span class="legend-swatch bg-ts"></span> <span>TS (Sedang)</span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span class="legend-swatch bg-tb"></span> <span>TB (Besar)</span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span class="legend-swatch bg-road"></span> <span>Jalanan</span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span class="legend-swatch bg-dining"></span> <span>Meja Makan</span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span class="legend-swatch bg-entrance"></span> <span>Pintu Masuk</span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span class="legend-swatch bg-stage"></span> <span>Panggung</span>
                    </div>
                    <div class="ms-auto text-white-50">
                        Total Booth di Denah: <strong id="totalBoothsCount" class="text-white">0</strong>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<!-- 🔍 MODAL INSPEKTOR / EDIT PROPERTI BOOTH -->
<div class="modal fade" id="tileInspectorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-3d border-0 text-white shadow-2xl">
            <div class="modal-header border-bottom border-secondary border-opacity-25 p-3">
                <h5 class="modal-title font-weight-bold d-flex align-items-center gap-2">
                    <span id="modalTileIcon">🏪</span>
                    <span id="modalTileHeading">Pengaturan Petak Booth</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="tileEditForm" onsubmit="applyTileEdit(event)">
                    <input type="hidden" id="editTileX">
                    <input type="hidden" id="editTileY">
                    <input type="hidden" id="editTileType">

                    <!-- Pilih Slot Resmi -->
                    <div class="mb-3">
                        <label class="form-label text-xs uppercase text-muted font-weight-bold">Tautkan ke Slot Resmi Food Court:</label>
                        <select id="editSlotSelect" class="input-3d" onchange="handleOfficialSlotSelect(this.value)">
                            <option value="">-- Pilih Slot Resmi (TK, TS, TB) --</option>
                            @foreach($allOfficialSlots as $slot)
                                <option value="{{ $slot['code'] }}" 
                                    data-area="{{ $slot['area_name'] }}" 
                                    data-size="{{ $slot['size'] }}" 
                                    data-price="{{ $slot['price'] }}"
                                    data-type="{{ $slot['type'] }}"
                                    data-status="{{ $slot['status'] }}"
                                    data-tenant="{{ $slot['tenant_name'] ?? '' }}">
                                    {{ $slot['code'] }} - {{ $slot['area_name'] }} ({{ $slot['size'] }}) [{{ $slot['status'] }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-xs uppercase text-muted font-weight-bold">Kode Booth / Label:</label>
                            <input type="text" id="editTileCode" class="input-3d" placeholder="misal: TK 01" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-xs uppercase text-muted font-weight-bold">Ukuran (Dimensi):</label>
                            <input type="text" id="editTileSize" class="input-3d" placeholder="misal: 2 x 2 m">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-xs uppercase text-muted font-weight-bold">Harga Sewa (Rp/bln):</label>
                            <input type="number" id="editTilePrice" class="input-3d" placeholder="2000000">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-xs uppercase text-muted font-weight-bold">Status Ketersediaan:</label>
                            <select id="editTileStatus" class="input-3d">
                                <option value="Kosong">🟢 Kosong (Siap Disewa)</option>
                                <option value="Terisi">🔴 Terisi (Aktif)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-xs uppercase text-muted font-weight-bold">Catatan Fasilitas / Posisi:</label>
                        <input type="text" id="editTileDesc" class="input-3d" placeholder="Termasuk Listrik, Air & Meja Wastafel">
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary border-opacity-25">
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteCurrentEditingTile()">
                            <i class="bi bi-trash me-1"></i> Hapus Petak Ini
                        </button>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm px-4">Terapkan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 🌐 MODAL LIVE 3D PREVIEW (THREE.JS) -->
<div class="modal fade" id="live3DPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content card-3d border-0 overflow-hidden text-white shadow-2xl" style="background: #090d16;">
            <div class="modal-header border-bottom border-secondary border-opacity-25 p-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge badge-success px-3 py-1">3D WebGL Engine</span>
                    <h5 class="modal-title font-weight-bold m-0">👁️ Live Preview 3D Pakuan Food Court</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 position-relative" style="height: 580px;">
                <!-- 3D Canvas Preview -->
                <div id="admin3DCanvasWrapper" style="width: 100%; height: 100%; position: relative;">
                    <canvas id="adminPreviewCanvas" style="width: 100%; height: 100%; display: block;"></canvas>
                </div>

                <!-- Floating Helper in 3D -->
                <div style="position: absolute; top: 12px; left: 12px; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(10px); padding: 6px 14px; border-radius: 50px; font-size: 0.75rem; border: 1px solid rgba(255,255,255,0.1); pointer-events: none;">
                    🖱️ Seret mouse untuk putar 360° • Scroll zoom • Denah dirender langsung dari grid Anda
                </div>

                <!-- Preset Views -->
                <div style="position: absolute; top: 12px; right: 12px; display: flex; gap: 6px;">
                    <button type="button" class="btn btn-secondary btn-sm text-xs px-2 py-1" onclick="setAdmin3DCamera('iso')">3D Angle</button>
                    <button type="button" class="btn btn-secondary btn-sm text-xs px-2 py-1" onclick="setAdmin3DCamera('top')">Top Down</button>
                    <button type="button" class="btn btn-secondary btn-sm text-xs px-2 py-1" onclick="setAdmin3DCamera('front')">Entrance</button>
                </div>
            </div>
            <div class="modal-footer border-top border-secondary border-opacity-25 p-3 d-flex justify-content-between">
                <span class="small text-muted">Preview ini mencerminkan apa yang dilihat pengunjung pada halaman <strong>Info Sewa</strong>.</span>
                <button type="button" class="btn btn-primary btn-sm px-4" data-bs-dismiss="modal">Tutup Preview</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* ========== STYLES FOR 2D GRID BUILDER ========== */
    .tool-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        background: rgba(108, 71, 255, 0.05);
        border: 1px solid rgba(108, 71, 255, 0.15);
        border-radius: 12px;
        color: #cbd5e1;
        text-align: left;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        width: 100%;
    }

    .tool-btn:hover {
        background: rgba(108, 71, 255, 0.15);
        border-color: rgba(108, 71, 255, 0.4);
        transform: translateX(3px);
        color: #fff;
    }

    .tool-btn.active {
        background: linear-gradient(135deg, rgba(108, 71, 255, 0.35), rgba(0, 216, 255, 0.2));
        border-color: #6c47ff;
        color: #fff;
        box-shadow: 0 4px 14px rgba(108, 71, 255, 0.3);
    }

    .tool-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .tool-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .tool-title {
        font-size: 0.82rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .tool-desc {
        font-size: 0.68rem;
        color: var(--text-muted);
        line-height: 1.2;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .btn-eraser {
        border-color: rgba(239, 68, 68, 0.2);
        background: rgba(239, 68, 68, 0.05);
    }
    .btn-eraser:hover {
        border-color: rgba(239, 68, 68, 0.5);
        background: rgba(239, 68, 68, 0.15);
    }
    .btn-eraser.active {
        background: rgba(239, 68, 68, 0.25);
        border-color: #ef4444;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
    }

    /* Palette Badges & Backgrounds */
    .bg-road { background: #334155; color: #fff; }
    .bg-entrance { background: linear-gradient(135deg, #10b981, #059669); color: #fff; }
    .bg-tk { background: linear-gradient(135deg, #0284c7, #0369a1); color: #fff; }
    .bg-ts { background: linear-gradient(135deg, #6c47ff, #4e0ccc); color: #fff; }
    .bg-tb { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }
    .bg-dining { background: #854d0e; color: #fff; }
    .bg-stage { background: #be185d; color: #fff; }
    .bg-toilet { background: #0f766e; color: #fff; }
    .bg-wastafel { background: #0369a1; color: #fff; }
    .bg-cashier { background: #4338ca; color: #fff; }
    .bg-eraser { background: #ef4444; color: #fff; }

    .legend-swatch {
        width: 14px;
        height: 14px;
        border-radius: 4px;
        display: inline-block;
    }

    /* Grid Workspace Outer */
    .grid-workspace-outer {
        width: 100%;
        max-height: 620px;
        overflow: auto;
        background: #0b0f19;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 24px;
        position: relative;
        box-shadow: inset 0 0 40px rgba(0,0,0,0.6);
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    /* Grid Container */
    .grid-container {
        display: grid;
        gap: 3px;
        background: rgba(255, 255, 255, 0.03);
        padding: 8px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.06);
        transform-origin: top center;
        transition: transform 0.2s ease;
        user-select: none;
    }

    /* Individual Grid Cell (Tile) */
    .grid-tile {
        width: 38px;
        height: 38px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px dashed rgba(255, 255, 255, 0.1);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: relative;
        transition: all 0.15s ease;
        font-size: 0.62rem;
        font-weight: 800;
        color: #fff;
    }

    .grid-tile:hover {
        border-color: #6c47ff;
        background: rgba(108, 71, 255, 0.25);
        transform: scale(1.08);
        z-index: 10;
        box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    }

    /* Tile States */
    .tile-road {
        background: #1e293b;
        border: 1px solid #334155;
    }
    .tile-entrance {
        background: #059669;
        border: 1px solid #10b981;
        box-shadow: inset 0 0 8px rgba(0,0,0,0.3);
    }
    .tile-booth-small {
        background: linear-gradient(135deg, #0369a1, #0284c7);
        border: 1px solid #38bdf8;
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.3);
    }
    .tile-booth-medium {
        background: linear-gradient(135deg, #5b21b6, #7c3aed);
        border: 1px solid #a78bfa;
        box-shadow: 0 2px 8px rgba(124, 58, 237, 0.3);
    }
    .tile-booth-large {
        background: linear-gradient(135deg, #b45309, #f59e0b);
        border: 1px solid #fcd34d;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
    }
    .tile-dining_table {
        background: #713f12;
        border: 1px solid #ca8a04;
    }
    .tile-stage {
        background: #9d174d;
        border: 1px solid #f472b6;
    }
    .tile-toilet {
        background: #115e59;
        border: 1px solid #2dd4bf;
    }
    .tile-wastafel {
        background: #1e40af;
        border: 1px solid #60a5fa;
    }
    .tile-cashier {
        background: #3730a3;
        border: 1px solid #818cf8;
    }

    .tile-label {
        font-size: 0.52rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        white-space: nowrap;
        max-width: 36px;
        overflow: hidden;
        text-overflow: ellipsis;
        text-align: center;
    }

    .tile-icon-mini {
        font-size: 0.75rem;
        line-height: 1;
    }

    .tile-status-dot {
        position: absolute;
        top: 2px;
        right: 2px;
        width: 5px;
        height: 5px;
        border-radius: 50%;
    }
    .status-avail-dot { background: #10b981; box-shadow: 0 0 4px #10b981; }
    .status-occ-dot { background: #ef4444; }
</style>

<!-- Three.js CDN for Admin 3D Live Preview -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

<script>
    // State variables
    let currentTool = 'road';
    let isMouseDown = false;
    let gridZoom = 1.0;

    let gridCols = {{ $floorPlan->grid_width ?? 24 }};
    let gridRows = {{ $floorPlan->grid_height ?? 16 }};
    let tilesData = @json($floorPlan->layout_data ?? []);

    const officialSlotsList = @json($allOfficialSlots);

    // Document Ready
    document.addEventListener('DOMContentLoaded', () => {
        renderGrid();
        updateStats();

        // Mouse drag listeners
        document.addEventListener('mouseup', () => {
            isMouseDown = false;
        });
    });

    // Pilih Alat Aktif
    function selectTool(toolName, btnElement) {
        currentTool = toolName;
        document.querySelectorAll('.tool-btn').forEach(btn => btn.classList.remove('active'));
        if (btnElement) btnElement.classList.add('active');
    }

    // Render 2D Grid
    function renderGrid() {
        const container = document.getElementById('floorPlanGrid');
        if (!container) return;

        container.style.gridTemplateColumns = `repeat(${gridCols}, 38px)`;
        container.innerHTML = '';

        // Map tile lookup by "x,y"
        const tileMap = {};
        if (Array.isArray(tilesData)) {
            tilesData.forEach(t => {
                tileMap[`${t.x},${t.y}`] = t;
            });
        }

        for (let y = 0; y < gridRows; y++) {
            for (let x = 0; x < gridCols; x++) {
                const key = `${x},${y}`;
                const tile = tileMap[key] || null;

                const cell = document.createElement('div');
                cell.className = 'grid-tile';
                cell.dataset.x = x;
                cell.dataset.y = y;

                if (tile) {
                    applyTileStyle(cell, tile);
                }

                // Event Listeners for Painting
                cell.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    isMouseDown = true;
                    handleCellAction(cell, x, y);
                });

                cell.addEventListener('mouseenter', () => {
                    if (isMouseDown && (currentTool === 'road' || currentTool === 'dining_table' || currentTool === 'empty')) {
                        handleCellAction(cell, x, y);
                    }
                });

                // Context menu / Right click to inspect
                cell.addEventListener('contextmenu', (e) => {
                    e.preventDefault();
                    openTileInspector(x, y);
                });

                container.appendChild(cell);
            }
        }

        updateStats();
    }

    function applyTileStyle(cell, tile) {
        // Reset classes
        cell.className = 'grid-tile';
        cell.innerHTML = '';

        if (!tile || tile.type === 'empty') return;

        let icon = '';
        let label = tile.code || tile.label || '';

        switch (tile.type) {
            case 'road':
                cell.classList.add('tile-road');
                icon = '🚶';
                break;
            case 'entrance':
                cell.classList.add('tile-entrance');
                icon = '🚪';
                label = 'GATE';
                break;
            case 'booth':
            case 'booth_small':
                cell.classList.add('tile-booth-small');
                icon = '🏪';
                break;
            case 'booth_medium':
                cell.classList.add('tile-booth-medium');
                icon = '🏪';
                break;
            case 'booth_large':
                cell.classList.add('tile-booth-large');
                icon = '🏪';
                break;
            case 'dining_table':
                cell.classList.add('tile-dining_table');
                icon = '🪑';
                break;
            case 'stage':
                cell.classList.add('tile-stage');
                icon = '🎤';
                label = 'STAGE';
                break;
            case 'toilet':
                cell.classList.add('tile-toilet');
                icon = '🚻';
                break;
            case 'wastafel':
                cell.classList.add('tile-wastafel');
                icon = '🚰';
                break;
            case 'cashier':
                cell.classList.add('tile-cashier');
                icon = '💳';
                break;
        }

        if (label) {
            cell.innerHTML = `<span class="tile-icon-mini">${icon}</span><span class="tile-label">${label}</span>`;
        } else {
            cell.innerHTML = `<span class="tile-icon-mini">${icon}</span>`;
        }

        if (tile.type.startsWith('booth') && tile.status) {
            const dot = document.createElement('span');
            dot.className = `tile-status-dot ${tile.status === 'Kosong' ? 'status-avail-dot' : 'status-occ-dot'}`;
            cell.appendChild(dot);
        }
    }

    // Klik pada cell
    function handleCellAction(cell, x, y) {
        const existingIndex = tilesData.findIndex(t => t.x === x && t.y === y);

        // Jika kuas adalah Eraser / Empty
        if (currentTool === 'empty') {
            if (existingIndex !== -1) {
                tilesData.splice(existingIndex, 1);
            }
            applyTileStyle(cell, null);
            updateStats();
            return;
        }

        // Jika booth dipilih dan cell sudah merupakan booth yang sama, buka inspector
        if (currentTool.startsWith('booth') && existingIndex !== -1 && tilesData[existingIndex].type.startsWith('booth')) {
            openTileInspector(x, y);
            return;
        }

        // Tentukan data tile baru
        let newTile = {
            x: x,
            y: y,
            type: currentTool,
            label: ''
        };

        if (currentTool === 'booth_small') {
            newTile.type = 'booth';
            newTile.booth_type = 'small';
            newTile.size = '2 x 2 m';
            newTile.price = 2000000;
            newTile.status = 'Kosong';
            newTile.code = autoSuggestBoothCode('TK');
            newTile.label = newTile.code;
        } else if (currentTool === 'booth_medium') {
            newTile.type = 'booth';
            newTile.booth_type = 'medium';
            newTile.size = '2.5 x 2.5 m';
            newTile.price = 2500000;
            newTile.status = 'Kosong';
            newTile.code = autoSuggestBoothCode('TS');
            newTile.label = newTile.code;
        } else if (currentTool === 'booth_large') {
            newTile.type = 'booth';
            newTile.booth_type = 'large';
            newTile.size = '3 x 3 m';
            newTile.price = 3500000;
            newTile.status = 'Kosong';
            newTile.code = autoSuggestBoothCode('TB');
            newTile.label = newTile.code;
        } else if (currentTool === 'road') {
            newTile.label = 'Jalan';
        } else if (currentTool === 'entrance') {
            newTile.label = 'Pintu Masuk';
        } else if (currentTool === 'dining_table') {
            newTile.label = 'Meja';
        } else if (currentTool === 'stage') {
            newTile.label = 'Panggung';
        } else if (currentTool === 'toilet') {
            newTile.label = 'Toilet';
        } else if (currentTool === 'wastafel') {
            newTile.label = 'Wastafel';
        } else if (currentTool === 'cashier') {
            newTile.label = 'Kasir';
        }

        if (existingIndex !== -1) {
            tilesData[existingIndex] = newTile;
        } else {
            tilesData.push(newTile);
        }

        applyTileStyle(cell, newTile);
        updateStats();

        // Jika baru menaruh booth, otomatis buka modal inspector agar admin bisa atur slotnya
        if (currentTool.startsWith('booth')) {
            openTileInspector(x, y);
        }
    }

    // Auto generate next unused code (misal TK 01, TK 02...)
    function autoSuggestBoothCode(prefix) {
        const usedCodes = new Set(tilesData.filter(t => t.code && t.code.startsWith(prefix)).map(t => t.code.trim()));
        for (let i = 1; i <= 30; i++) {
            const candidate = `${prefix} ${String(i).padStart(2, '0')}`;
            if (!usedCodes.has(candidate)) {
                return candidate;
            }
        }
        return `${prefix} ${tilesData.length + 1}`;
    }

    // Modal Inspector
    function openTileInspector(x, y) {
        const tile = tilesData.find(t => t.x === x && t.y === y);
        if (!tile) return;

        document.getElementById('editTileX').value = x;
        document.getElementById('editTileY').value = y;
        document.getElementById('editTileType').value = tile.type;
        document.getElementById('editTileCode').value = tile.code || tile.label || '';
        document.getElementById('editTileSize').value = tile.size || '';
        document.getElementById('editTilePrice').value = tile.price || '';
        document.getElementById('editTileStatus').value = tile.status || 'Kosong';
        document.getElementById('editTileDesc').value = tile.desc || '';

        // Match with select
        const select = document.getElementById('editSlotSelect');
        select.value = tile.code || '';

        const modal = new bootstrap.Modal(document.getElementById('tileInspectorModal'));
        modal.show();
    }

    function handleOfficialSlotSelect(slotCode) {
        if (!slotCode) return;
        const select = document.getElementById('editSlotSelect');
        const selectedOpt = select.options[select.selectedIndex];
        if (!selectedOpt) return;

        document.getElementById('editTileCode').value = slotCode;
        document.getElementById('editTileSize').value = selectedOpt.dataset.size || '2 x 2 m';
        document.getElementById('editTilePrice').value = selectedOpt.dataset.price || '0';
        document.getElementById('editTileStatus').value = selectedOpt.dataset.status || 'Kosong';
    }

    function applyTileEdit(e) {
        e.preventDefault();
        const x = parseInt(document.getElementById('editTileX').value);
        const y = parseInt(document.getElementById('editTileY').value);
        const tileIndex = tilesData.findIndex(t => t.x === x && t.y === y);

        if (tileIndex !== -1) {
            tilesData[tileIndex].code = document.getElementById('editTileCode').value.trim();
            tilesData[tileIndex].label = tilesData[tileIndex].code;
            tilesData[tileIndex].size = document.getElementById('editTileSize').value.trim();
            tilesData[tileIndex].price = parseFloat(document.getElementById('editTilePrice').value) || 0;
            tilesData[tileIndex].status = document.getElementById('editTileStatus').value;
            tilesData[tileIndex].desc = document.getElementById('editTileDesc').value.trim();

            // Re-render that specific cell
            const cell = document.querySelector(`.grid-tile[data-x="${x}"][data-y="${y}"]`);
            if (cell) {
                applyTileStyle(cell, tilesData[tileIndex]);
            }
        }

        const modalEl = document.getElementById('tileInspectorModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        updateStats();
    }

    function deleteCurrentEditingTile() {
        const x = parseInt(document.getElementById('editTileX').value);
        const y = parseInt(document.getElementById('editTileY').value);
        const tileIndex = tilesData.findIndex(t => t.x === x && t.y === y);

        if (tileIndex !== -1) {
            tilesData.splice(tileIndex, 1);
            const cell = document.querySelector(`.grid-tile[data-x="${x}"][data-y="${y}"]`);
            if (cell) {
                applyTileStyle(cell, null);
            }
        }

        const modalEl = document.getElementById('tileInspectorModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        updateStats();
    }

    // Zoom Controls
    function adjustGridZoom(delta) {
        gridZoom = Math.min(Math.max(0.5, gridZoom + delta), 1.8);
        applyZoom();
    }

    function resetGridZoom() {
        gridZoom = 1.0;
        applyZoom();
    }

    function applyZoom() {
        const grid = document.getElementById('floorPlanGrid');
        if (grid) {
            grid.style.transform = `scale(${gridZoom})`;
        }
        document.getElementById('zoomLabel').textContent = `${Math.round(gridZoom * 100)}%`;
    }

    // Ubah Ukuran Grid
    function changeGridDimensions(dimStr) {
        const parts = dimStr.split('x');
        gridCols = parseInt(parts[0]);
        gridRows = parseInt(parts[1]);
        renderGrid();
    }

    function updateStats() {
        const totalTiles = tilesData.length;
        const totalBooths = tilesData.filter(t => t.type && (t.type === 'booth' || t.type.startsWith('booth_'))).length;

        document.getElementById('gridTileCountBadge').textContent = `${totalTiles} Petak Terisi`;
        document.getElementById('totalBoothsCount').textContent = totalBooths;
    }

    // Save Floor Plan via AJAX
    function saveFloorPlan() {
        const payload = {
            _token: '{{ csrf_token() }}',
            grid_width: gridCols,
            grid_height: gridRows,
            layout_data: tilesData,
            name: 'Denah Utama Pakuan Food Court'
        };

        fetch('{{ route("admin.denah.save") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const toast = document.getElementById('saveToastAlert');
                document.getElementById('toastMessage').textContent = data.message || 'Denah berhasil disimpan!';
                toast.style.display = 'flex';
                setTimeout(() => { toast.style.display = 'none'; }, 4000);
            }
        })
        .catch(err => {
            console.error('Save error:', err);
            alert('Gagal menyimpan denah: ' + err.message);
        });
    }

    // Reset Layout
    function resetToDefaultLayout() {
        if (!confirm('Apakah Anda yakin ingin me-reset denah ke tata letak default Pakuan Food Court?')) {
            return;
        }

        fetch('{{ route("admin.denah.reset") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                gridCols = data.floor_plan.grid_width || 24;
                gridRows = data.floor_plan.grid_height || 16;
                tilesData = data.floor_plan.layout_data || [];
                renderGrid();

                const toast = document.getElementById('saveToastAlert');
                document.getElementById('toastMessage').textContent = data.message;
                toast.style.display = 'flex';
                setTimeout(() => { toast.style.display = 'none'; }, 4000);
            }
        })
        .catch(err => {
            console.error('Reset error:', err);
            alert('Gagal me-reset denah.');
        });
    }

    // =========================================================================
    // 🌐 ADMIN THREE.JS 3D LIVE PREVIEW
    // =========================================================================
    let adminScene, adminCamera, adminRenderer, adminControls;
    let adminAnimationId = null;

    function open3DPreviewModal() {
        const modal = new bootstrap.Modal(document.getElementById('live3DPreviewModal'));
        modal.show();

        setTimeout(() => {
            initAdmin3DScene();
        }, 200);
    }

    function initAdmin3DScene() {
        const wrapper = document.getElementById('admin3DCanvasWrapper');
        const canvas = document.getElementById('adminPreviewCanvas');
        if (!wrapper || !canvas) return;

        const width = wrapper.clientWidth;
        const height = wrapper.clientHeight;

        if (adminAnimationId) cancelAnimationFrame(adminAnimationId);

        // 1. Scene
        adminScene = new THREE.Scene();
        adminScene.background = new THREE.Color(0x0a0f1d);
        adminScene.fog = new THREE.FogExp2(0x0a0f1d, 0.015);

        // 2. Camera
        adminCamera = new THREE.PerspectiveCamera(45, width / height, 0.5, 500);
        adminCamera.position.set(0, 32, 38);

        // 3. Renderer
        adminRenderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true });
        adminRenderer.setSize(width, height);
        adminRenderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        adminRenderer.shadowMap.enabled = true;
        adminRenderer.shadowMap.type = THREE.PCFSoftShadowMap;

        // 4. Controls
        if (typeof THREE.OrbitControls !== 'undefined') {
            adminControls = new THREE.OrbitControls(adminCamera, adminRenderer.domElement);
            adminControls.enableDamping = true;
            adminControls.dampingFactor = 0.08;
            adminControls.maxPolarAngle = Math.PI / 2.05;
        }

        // 5. Lights
        const ambientLight = new THREE.AmbientLight(0xffffff, 0.85);
        adminScene.add(ambientLight);

        const dirLight = new THREE.DirectionalLight(0xffffff, 1.2);
        dirLight.position.set(20, 40, 20);
        dirLight.castShadow = true;
        adminScene.add(dirLight);

        const purpleGlow = new THREE.PointLight(0x6c47ff, 2, 60);
        purpleGlow.position.set(-15, 12, -10);
        adminScene.add(purpleGlow);

        const cyanGlow = new THREE.PointLight(0x00d8ff, 1.5, 60);
        cyanGlow.position.set(15, 12, 10);
        adminScene.add(cyanGlow);

        // 6. Build 3D World from tilesData
        build3DWorldFromTiles(adminScene);

        // 7. Render Loop
        function animate() {
            adminAnimationId = requestAnimationFrame(animate);
            if (adminControls) adminControls.update();
            adminRenderer.render(adminScene, adminCamera);
        }
        animate();
    }

    function build3DWorldFromTiles(scene) {
        const tileSize = 2.0;
        const offsetX = (gridCols * tileSize) / 2;
        const offsetZ = (gridRows * tileSize) / 2;

        // Ground Floor Base
        const floorGeo = new THREE.PlaneGeometry(gridCols * tileSize + 8, gridRows * tileSize + 8);
        const floorMat = new THREE.MeshStandardMaterial({
            color: 0x111827,
            roughness: 0.8,
            metalness: 0.2
        });
        const floor = new THREE.Mesh(floorGeo, floorMat);
        floor.rotation.x = -Math.PI / 2;
        floor.position.y = -0.05;
        floor.receiveShadow = true;
        scene.add(floor);

        // Grid lines helper
        const gridHelper = new THREE.GridHelper(gridCols * tileSize + 4, gridCols, 0x334155, 0x1e293b);
        gridHelper.position.y = 0;
        scene.add(gridHelper);

        // Shared Geometries & Materials
        const roadGeo = new THREE.BoxGeometry(tileSize * 0.96, 0.08, tileSize * 0.96);
        const roadMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.6 });

        const boothSmallGeo = new THREE.BoxGeometry(tileSize * 0.9, 1.6, tileSize * 0.9);
        const boothMedGeo = new THREE.BoxGeometry(tileSize * 0.92, 1.8, tileSize * 0.92);
        const boothLrgGeo = new THREE.BoxGeometry(tileSize * 0.95, 2.0, tileSize * 0.95);

        const tableGeo = new THREE.CylinderGeometry(0.55, 0.55, 0.6, 16);
        const tableMat = new THREE.MeshStandardMaterial({ color: 0x713f12, roughness: 0.5 });

        const stageGeo = new THREE.BoxGeometry(tileSize * 0.96, 0.4, tileSize * 0.96);
        const stageMat = new THREE.MeshStandardMaterial({ color: 0x831843, roughness: 0.4 });

        tilesData.forEach(t => {
            const posX = (t.x * tileSize) - offsetX + (tileSize / 2);
            const posZ = (t.y * tileSize) - offsetZ + (tileSize / 2);

            if (t.type === 'road') {
                const rMesh = new THREE.Mesh(roadGeo, roadMat);
                rMesh.position.set(posX, 0.04, posZ);
                rMesh.receiveShadow = true;
                scene.add(rMesh);
            } else if (t.type === 'entrance') {
                const gateGeo = new THREE.BoxGeometry(tileSize * 0.95, 2.2, 0.3);
                const gateMat = new THREE.MeshStandardMaterial({ color: 0x059669, roughness: 0.3, emissive: 0x059669, emissiveIntensity: 0.2 });
                const gate = new THREE.Mesh(gateGeo, gateMat);
                gate.position.set(posX, 1.1, posZ);
                scene.add(gate);
            } else if (t.type === 'dining_table') {
                const table = new THREE.Mesh(tableGeo, tableMat);
                table.position.set(posX, 0.3, posZ);
                table.castShadow = true;
                scene.add(table);
            } else if (t.type === 'stage') {
                const stage = new THREE.Mesh(stageGeo, stageMat);
                stage.position.set(posX, 0.2, posZ);
                scene.add(stage);
            } else if (t.type === 'booth' || t.type.startsWith('booth_')) {
                // Booth Stall 3D
                let geo = boothSmallGeo;
                let bColor = 0x0284c7; // default small
                if (t.booth_type === 'medium' || t.type === 'booth_medium') {
                    geo = boothMedGeo;
                    bColor = 0x6c47ff;
                } else if (t.booth_type === 'large' || t.type === 'booth_large') {
                    geo = boothLrgGeo;
                    bColor = 0xf59e0b;
                }

                // Available Booth gets Green Glowing Neon
                const isAvail = (t.status === 'Kosong');
                const bMat = new THREE.MeshStandardMaterial({
                    color: isAvail ? 0x10b981 : bColor,
                    emissive: isAvail ? 0x059669 : 0x000000,
                    emissiveIntensity: isAvail ? 0.4 : 0,
                    roughness: 0.3
                });

                const stall = new THREE.Mesh(geo, bMat);
                stall.position.set(posX, geo.parameters.height / 2, posZ);
                stall.castShadow = true;
                stall.receiveShadow = true;
                scene.add(stall);

                // Canopy Roof on top
                const roofGeo = new THREE.ConeGeometry(tileSize * 0.7, 0.5, 4);
                const roofMat = new THREE.MeshStandardMaterial({ color: isAvail ? 0x047857 : 0x1e293b });
                const roof = new THREE.Mesh(roofGeo, roofMat);
                roof.rotation.y = Math.PI / 4;
                roof.position.set(posX, geo.parameters.height + 0.25, posZ);
                scene.add(roof);
            }
        });
    }

    function setAdmin3DCamera(viewType) {
        if (!adminCamera || !adminControls) return;
        if (viewType === 'iso') {
            adminCamera.position.set(0, 32, 38);
        } else if (viewType === 'top') {
            adminCamera.position.set(0, 50, 0.1);
        } else if (viewType === 'front') {
            adminCamera.position.set(0, 8, 32);
        }
        adminControls.target.set(0, 0, 0);
    }
</script>
@endsection
