@extends('layouts.admin')
@section('title', 'Editor Denah Food Court (2D to 3D Builder)')

@section('content')
<div class="denah-studio-container">

    <!-- ── TOP HEADER SECTION ── -->
    <div class="studio-header">
        <div class="studio-header-left">
            <div class="studio-badges">
                <span class="badge-glow-green">✨ Interactive 2D to 3D Studio</span>
                <span class="badge-glow-purple">⚡ Live WebGL Sync</span>
            </div>
            <h1 class="studio-title">🗺️ Denah Food Court Builder</h1>
            <p class="studio-subtitle">
                Rancang dan kelola tata letak koridor, slot booth (TK, TS, TB), area makan, dan fasilitas. Perubahan otomatis disinkronkan ke <strong>3D Interaktif 360°</strong> di halaman publik <em>Info Sewa</em>.
            </p>
        </div>

        <div class="studio-header-actions">
            <a href="{{ route('info.sewa') }}#denah-3d-section" target="_blank" class="btn-studio btn-secondary">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Lihat 3D Publik</span>
            </a>
            <button type="button" class="btn-studio btn-glow-purple" onclick="open3DPreviewModal()">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                <span>Preview 3D Live</span>
            </button>
            <button type="button" class="btn-studio btn-danger-subtle" onclick="resetToDefaultLayout()">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span>Reset Default</span>
            </button>
            <button type="button" class="btn-studio btn-primary-gradient" id="btnSaveDenah" onclick="saveFloorPlan()">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                <span id="saveBtnText">Simpan Denah</span>
            </button>
        </div>
    </div>

    <!-- ── TOAST NOTIFICATION ── -->
    <div id="saveToastAlert" class="studio-toast" style="display: none;">
        <div class="studio-toast-content">
            <span class="toast-icon">✅</span>
            <span id="toastMessage">Perubahan denah berhasil disimpan!</span>
        </div>
        <button type="button" class="toast-close" onclick="closeToast()">&times;</button>
    </div>

    <!-- ── MAIN STUDIO GRID WORKSPACE ── -->
    <div class="studio-body-layout">

        <!-- 🛠️ LEFT SIDEBAR (TOOLBOX PALETTE & STATS) -->
        <aside class="studio-sidebar">
            
            <!-- Active Tool HUD -->
            <div class="active-tool-hud">
                <div class="hud-label">ALAT YANG AKTIF:</div>
                <div class="hud-info" id="activeToolDisplay">
                    <span class="hud-icon bg-road" id="activeToolIcon">🚶</span>
                    <div>
                        <div class="hud-title" id="activeToolTitle">Jalan / Lorong</div>
                        <div class="hud-desc" id="activeToolDesc">Lantai koridor pengunjung</div>
                    </div>
                </div>
            </div>

            <!-- Toolbox Card -->
            <div class="card-studio">
                <div class="card-studio-header">
                    <span class="card-studio-icon">🖌️</span>
                    <h3 class="card-studio-title">Palet Komponen</h3>
                </div>
                <p class="card-studio-sub">Klik alat, lalu klik atau drag pada petak canvas.</p>

                <!-- Kategori 1: Jalur & Akses -->
                <div class="tool-section">
                    <div class="section-title">JALUR & SIRKULASI</div>
                    <div class="tool-grid-2">
                        <button type="button" class="tool-card active" data-tool="road" onclick="selectTool('road', this, '🚶', 'Jalan / Lorong', 'Lantai keramik koridor utama')">
                            <div class="tool-card-icon bg-road">🚶</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Jalan Utama</span>
                                <span class="tool-tag">Koridor</span>
                            </div>
                        </button>
                        <button type="button" class="tool-card" data-tool="entrance" onclick="selectTool('entrance', this, '🚪', 'Pintu Masuk (Gate)', 'Gerbang masuk food court')">
                            <div class="tool-card-icon bg-entrance">🚪</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Gate Masuk</span>
                                <span class="tool-tag">Pintu Utama</span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Kategori 2: Stand Booth Tenant -->
                <div class="tool-section">
                    <div class="section-title">KIOS / STAND TENANT</div>
                    <div class="tool-grid-3">
                        <button type="button" class="tool-card tool-booth-tk" data-tool="booth_small" onclick="selectTool('booth_small', this, '🏪', 'Booth Kecil (TK)', 'Ukuran 2x2m (Minuman/Snack)')">
                            <div class="tool-card-icon bg-tk">🏪</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Booth TK</span>
                                <span class="tool-tag">2x2m (Kecil)</span>
                            </div>
                        </button>
                        <button type="button" class="tool-card tool-booth-ts" data-tool="booth_medium" onclick="selectTool('booth_medium', this, '🏪', 'Booth Sedang (TS)', 'Ukuran 2.5x2.5m (Makanan)')">
                            <div class="tool-card-icon bg-ts">🏪</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Booth TS</span>
                                <span class="tool-tag">2.5m (Sedang)</span>
                            </div>
                        </button>
                        <button type="button" class="tool-card tool-booth-tb" data-tool="booth_large" onclick="selectTool('booth_large', this, '🏪', 'Booth Besar (TB)', 'Ukuran 3x3m (Resto Lengkap)')">
                            <div class="tool-card-icon bg-tb">🏪</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Booth TB</span>
                                <span class="tool-tag">3x3m (Besar)</span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Kategori 3: Fasilitas & Dining -->
                <div class="tool-section">
                    <div class="section-title">FASILITAS & AREA MAKAN</div>
                    <div class="tool-grid-2">
                        <button type="button" class="tool-card" data-tool="dining_table" onclick="selectTool('dining_table', this, '🪑', 'Meja Makan', 'Set meja & kursi pengunjung')">
                            <div class="tool-card-icon bg-dining">🪑</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Meja Makan</span>
                                <span class="tool-tag">Dining Area</span>
                            </div>
                        </button>
                        <button type="button" class="tool-card" data-tool="stage" onclick="selectTool('stage', this, '🎤', 'Panggung Live', 'Stage event/akustik')">
                            <div class="tool-card-icon bg-stage">🎤</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Panggung</span>
                                <span class="tool-tag">Live Music</span>
                            </div>
                        </button>
                        <button type="button" class="tool-card" data-tool="toilet" onclick="selectTool('toilet', this, '🚻', 'Toilet Umum', 'Restroom pengunjung')">
                            <div class="tool-card-icon bg-toilet">🚻</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Toilet</span>
                                <span class="tool-tag">Pria / Wanita</span>
                            </div>
                        </button>
                        <button type="button" class="tool-card" data-tool="wastafel" onclick="selectTool('wastafel', this, '🚰', 'Wastafel Cuci', 'Area cuci tangan & higienis')">
                            <div class="tool-card-icon bg-wastafel">🚰</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Wastafel</span>
                                <span class="tool-tag">Cuci Tangan</span>
                            </div>
                        </button>
                        <button type="button" class="tool-card" style="grid-column: span 2;" data-tool="cashier" onclick="selectTool('cashier', this, '💳', 'Kasir / Informasi', 'Customer Service & Kasir Pusat')">
                            <div class="tool-card-icon bg-cashier">💳</div>
                            <div class="tool-card-meta">
                                <span class="tool-name">Kasir / Informasi Pusat</span>
                                <span class="tool-tag">Customer Service & Kasir</span>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Kategori 4: Penghapus -->
                <div class="tool-section mt-2 pt-2 border-top-studio">
                    <button type="button" class="tool-card btn-tool-eraser" data-tool="empty" onclick="selectTool('empty', this, '🧹', 'Penghapus (Eraser)', 'Kosongkan petak yang dipilih')">
                        <div class="tool-card-icon bg-eraser">🧹</div>
                        <div class="tool-card-meta">
                            <span class="tool-name text-danger">Penghapus (Eraser)</span>
                            <span class="tool-tag">Klik / Drag untuk hapus</span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Stats Mini Card -->
            <div class="card-studio mt-3">
                <div class="card-studio-header">
                    <span class="card-studio-icon">📊</span>
                    <h3 class="card-studio-title">Ringkasan Denah</h3>
                </div>
                <div class="stats-mini-grid">
                    <div class="stat-mini-box">
                        <div class="stat-mini-val text-primary" id="statBoothCount">0</div>
                        <div class="stat-mini-lbl">Total Booth</div>
                    </div>
                    <div class="stat-mini-box">
                        <div class="stat-mini-val text-success" id="statAvailBoothCount">0</div>
                        <div class="stat-mini-lbl">Booth Kosong</div>
                    </div>
                    <div class="stat-mini-box">
                        <div class="stat-mini-val text-info" id="statTileCount">0</div>
                        <div class="stat-mini-lbl">Petak Terisi</div>
                    </div>
                    <div class="stat-mini-box">
                        <div class="stat-mini-val text-warning" id="statTableCount">0</div>
                        <div class="stat-mini-lbl">Meja Makan</div>
                    </div>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="card-studio-tips mt-3">
                <div class="tips-header">
                    <span>💡</span> <strong>Tips & Panduan:</strong>
                </div>
                <ul class="tips-list">
                    <li><strong>Klik & Tahan (Drag)</strong> untuk menggambar jalan atau meja makan secara beruntun.</li>
                    <li><strong>Klik Petak Booth</strong> untuk mengatur Kode Slot (misal: TK 01), ukuran, harga, dan ketersediaan.</li>
                    <li><strong>Klik Kanan Petak</strong> untuk membuka panel pengeditan detail.</li>
                </ul>
            </div>

        </aside>

        <!-- 🗺️ RIGHT MAIN CANVAS WORKSPACE -->
        <main class="studio-main">
            <div class="card-studio p-0 overflow-hidden">
                
                <!-- Canvas Studio Top Controls Toolbar -->
                <div class="canvas-toolbar">
                    <div class="toolbar-left">
                        <div class="control-group">
                            <label class="control-label" for="gridSizeSelect">
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                                <span>Ukuran Grid:</span>
                            </label>
                            <select id="gridSizeSelect" class="studio-select" onchange="changeGridDimensions(this.value)">
                                <option value="20x15" {{ ($floorPlan->grid_width ?? 24) == 20 ? 'selected' : '' }}>20 x 15 Petak</option>
                                <option value="24x16" {{ ($floorPlan->grid_width ?? 24) == 24 ? 'selected' : '' }}>24 x 16 Petak (Standar)</option>
                                <option value="28x18" {{ ($floorPlan->grid_width ?? 24) == 28 ? 'selected' : '' }}>28 x 18 Petak (Luas)</option>
                            </select>
                        </div>

                        <div class="grid-stats-pill">
                            <span class="pulse-dot"></span>
                            <span id="gridTileCountBadge">0 Petak Terisi</span>
                        </div>
                    </div>

                    <div class="toolbar-right">
                        <!-- Zoom Control Pills -->
                        <div class="zoom-controls">
                            <button type="button" class="btn-zoom" onclick="adjustGridZoom(-0.1)" title="Perkecil Grid">
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                            </button>
                            <span id="zoomLabel" class="zoom-level">100%</span>
                            <button type="button" class="btn-zoom" onclick="adjustGridZoom(0.1)" title="Perbesar Grid">
                                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                            <button type="button" class="btn-zoom-reset" onclick="resetGridZoom()" title="Reset Zoom ke 100%">
                                <span>Reset</span>
                            </button>
                        </div>

                        <!-- Quick Clear Button -->
                        <button type="button" class="btn-studio btn-secondary text-xs py-1 px-2" onclick="clearAllTiles()" title="Kosongkan Semua Petak">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Clear Grid</span>
                        </button>
                    </div>
                </div>

                <!-- Canvas Blueprint Area -->
                <div class="grid-workspace-outer" id="gridOuterWrapper">
                    
                    <div class="grid-canvas-board" id="canvasBoardContainer">
                        
                        <!-- Top Horizontal Coordinate Ruler -->
                        <div class="grid-ruler-x" id="gridRulerX"></div>

                        <div class="grid-ruler-body">
                            <!-- Left Vertical Coordinate Ruler -->
                            <div class="grid-ruler-y" id="gridRulerY"></div>

                            <!-- Interactive Grid Matrix -->
                            <div class="grid-container" id="floorPlanGrid">
                                <!-- Cell tiles are generated here via JavaScript -->
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Bottom Legend & Helper Bar -->
                <div class="canvas-footer-legend">
                    <div class="legend-items">
                        <div class="legend-item" onclick="selectTool('booth_small', document.querySelector('[data-tool=booth_small]'), '🏪', 'Booth Kecil (TK)', 'Ukuran 2x2m')">
                            <span class="legend-swatch bg-tk"></span>
                            <span>TK (Kecil)</span>
                        </div>
                        <div class="legend-item" onclick="selectTool('booth_medium', document.querySelector('[data-tool=booth_medium]'), '🏪', 'Booth Sedang (TS)', 'Ukuran 2.5x2.5m')">
                            <span class="legend-swatch bg-ts"></span>
                            <span>TS (Sedang)</span>
                        </div>
                        <div class="legend-item" onclick="selectTool('booth_large', document.querySelector('[data-tool=booth_large]'), '🏪', 'Booth Besar (TB)', 'Ukuran 3x3m')">
                            <span class="legend-swatch bg-tb"></span>
                            <span>TB (Besar)</span>
                        </div>
                        <div class="legend-item" onclick="selectTool('road', document.querySelector('[data-tool=road]'), '🚶', 'Jalan / Lorong', 'Lantai keramik')">
                            <span class="legend-swatch bg-road"></span>
                            <span>Jalanan</span>
                        </div>
                        <div class="legend-item" onclick="selectTool('dining_table', document.querySelector('[data-tool=dining_table]'), '🪑', 'Meja Makan', 'Set meja & kursi')">
                            <span class="legend-swatch bg-dining"></span>
                            <span>Meja Makan</span>
                        </div>
                        <div class="legend-item" onclick="selectTool('entrance', document.querySelector('[data-tool=entrance]'), '🚪', 'Pintu Masuk', 'Gate utama')">
                            <span class="legend-swatch bg-entrance"></span>
                            <span>Pintu Masuk</span>
                        </div>
                        <div class="legend-item" onclick="selectTool('stage', document.querySelector('[data-tool=stage]'), '🎤', 'Panggung Live', 'Stage event')">
                            <span class="legend-swatch bg-stage"></span>
                            <span>Panggung</span>
                        </div>
                    </div>

                    <div class="legend-status-info">
                        <span class="badge-status-avail">● Kosong (Siap Sewa)</span>
                        <span class="badge-status-occ">● Terisi (Aktif)</span>
                    </div>
                </div>

            </div>
        </main>

    </div>

</div>

<!-- 🔍 MODAL INSPEKTOR / EDIT PROPERTI BOOTH (Native Standalone Modal) -->
<div class="studio-modal-backdrop" id="tileInspectorModal" style="display: none;">
    <div class="studio-modal-box">
        <div class="studio-modal-header">
            <div class="d-flex align-items-center gap-2">
                <span id="modalTileIcon" class="modal-icon-badge">🏪</span>
                <div>
                    <h3 class="studio-modal-title" id="modalTileHeading">Pengaturan Petak Booth</h3>
                    <p class="studio-modal-sub" id="modalTileCoords">Koordinat Petak (0, 0)</p>
                </div>
            </div>
            <button type="button" class="studio-modal-close" onclick="closeTileInspector()">&times;</button>
        </div>

        <div class="studio-modal-body">
            <form id="tileEditForm" onsubmit="applyTileEdit(event)">
                <input type="hidden" id="editTileX">
                <input type="hidden" id="editTileY">
                <input type="hidden" id="editTileType">

                <!-- Info Sinkronisasi Tenant Aktif -->
                <div id="dbOccupiedNotice" style="display: none; background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.35); border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; font-size: 0.78rem; color: #6ee7b7;">
                    <strong>🔗 Terhubung dengan Tenant Aktif:</strong> <span id="dbOccupiedTenantName"></span>
                </div>

                <!-- Pilih Slot Resmi (Khusus Booth) -->
                <div class="form-group-studio mb-3" id="boothOfficialSlotGroup">
                    <label class="form-label-studio">Tautkan ke Master Slot Resmi Food Court:</label>
                    <select id="editSlotSelect" class="studio-input" onchange="handleOfficialSlotSelect(this.value)">
                        <option value="">-- Pilih / Tautkan Slot Resmi --</option>
                        @foreach($allOfficialSlots as $slot)
                            <option value="{{ $slot['code'] }}" 
                                data-area="{{ $slot['area_name'] }}" 
                                data-size="{{ $slot['size'] }}" 
                                data-price="{{ $slot['price'] }}"
                                data-type="{{ $slot['type'] }}"
                                data-status="{{ $slot['status'] }}"
                                data-tenant="{{ $slot['tenant_name'] ?? '' }}">
                                {{ $slot['code'] }} — {{ $slot['area_name'] }} ({{ $slot['size'] }}) [{{ $slot['status'] }}{{ !empty($slot['tenant_name']) ? ' - ' . $slot['tenant_name'] : '' }}]
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row-2 mb-3">
                    <div class="form-group-studio">
                        <label class="form-label-studio" id="editTileCodeLabel">Kode Booth / Label *</label>
                        <input type="text" id="editTileCode" class="studio-input" placeholder="misal: TK 01" required>
                    </div>
                    <div class="form-group-studio" id="boothSizeGroup">
                        <label class="form-label-studio">Dimensi Ukuran</label>
                        <input type="text" id="editTileSize" class="studio-input" placeholder="misal: 2 x 2 m">
                    </div>
                </div>

                <div class="form-row-2 mb-3" id="boothMetaGroup">
                    <div class="form-group-studio">
                        <label class="form-label-studio">Harga Sewa (Rp/bulan)</label>
                        <input type="number" id="editTilePrice" class="studio-input" placeholder="2000000">
                    </div>
                    <div class="form-group-studio">
                        <label class="form-label-studio">Status Ketersediaan</label>
                        <select id="editTileStatus" class="studio-input">
                            <option value="Kosong">🟢 Kosong (Siap Disewa)</option>
                            <option value="Terisi">🔴 Terisi (Aktif)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group-studio mb-4">
                    <label class="form-label-studio">Catatan Fasilitas / Posisi</label>
                    <input type="text" id="editTileDesc" class="studio-input" placeholder="Termasuk Listrik, Air Bersih, & Wastafel">
                </div>

                <div class="studio-modal-footer">
                    <button type="button" class="btn-studio btn-danger-subtle" onclick="deleteCurrentEditingTile()">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Hapus Petak</span>
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn-studio btn-secondary" onclick="closeTileInspector()">Batal</button>
                        <button type="submit" class="btn-studio btn-primary-gradient px-4">Terapkan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 🌐 MODAL LIVE 3D PREVIEW (THREE.JS WEBGL) -->
<div class="studio-modal-backdrop" id="live3DPreviewModal" style="display: none;">
    <div class="studio-modal-box modal-box-3d">
        <div class="studio-modal-header">
            <div class="d-flex align-items-center gap-2">
                <span class="badge-glow-green">3D WebGL Engine</span>
                <h3 class="studio-modal-title">👁️ Live Preview 3D Pakuan Food Court</h3>
            </div>
            <button type="button" class="studio-modal-close" onclick="close3DPreviewModal()">&times;</button>
        </div>

        <div class="studio-3d-viewport">
            <div id="admin3DCanvasWrapper" style="width: 100%; height: 100%; position: relative;">
                <canvas id="adminPreviewCanvas" style="width: 100%; height: 100%; display: block;"></canvas>
            </div>

            <!-- Floating Helper Overlay -->
            <div class="floating-3d-helper">
                🖱️ Putar 360° (Klik & Drag) • Zoom (Scroll Mouse) • Pan (Klik Kanan & Drag)
            </div>

            <!-- Camera Preset Quick Buttons -->
            <div class="floating-camera-presets">
                <button type="button" class="btn-preset active" onclick="setAdmin3DCamera('iso', this)">Perspektif 3D</button>
                <button type="button" class="btn-preset" onclick="setAdmin3DCamera('top', this)">Top-Down (2D)</button>
                <button type="button" class="btn-preset" onclick="setAdmin3DCamera('front', this)">Gerbang Masuk</button>
            </div>
        </div>

        <div class="studio-modal-footer">
            <span class="text-xs text-muted">Preview 3D ini dirender secara real-time dari data petak grid yang Anda gambar.</span>
            <button type="button" class="btn-studio btn-primary-gradient px-4" onclick="close3DPreviewModal()">Tutup Preview</button>
        </div>
    </div>
</div>

<style>
    /* =========================================================================
       🚀 PREMIUM 2D TO 3D DENAH BUILDER STYLES
       ========================================================================= */
    .denah-studio-container {
        width: 100%;
        color: #f0f0ff;
    }

    /* ── Header ── */
    .studio-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
        background: linear-gradient(135deg, rgba(22, 24, 49, 0.75) 0%, rgba(17, 18, 37, 0.9) 100%);
        border: 1px solid rgba(108, 71, 255, 0.22);
        border-radius: 20px;
        padding: 22px 28px;
        backdrop-filter: blur(16px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.35);
        position: relative;
        overflow: hidden;
    }
    .studio-header::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, #6c47ff, #00d8ff, #00ff94);
    }
    .studio-header-left {
        max-width: 680px;
    }
    .studio-badges {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }
    .badge-glow-green {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.35);
        box-shadow: 0 0 12px rgba(16, 185, 129, 0.2);
    }
    .badge-glow-purple {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: rgba(108, 71, 255, 0.15);
        color: #a78bfa;
        border: 1px solid rgba(108, 71, 255, 0.35);
        box-shadow: 0 0 12px rgba(108, 71, 255, 0.2);
    }
    .studio-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.65rem;
        font-weight: 800;
        color: #fff;
        margin-bottom: 6px;
        line-height: 1.2;
    }
    .studio-subtitle {
        font-size: 0.85rem;
        color: #94a3b8;
        line-height: 1.5;
        margin: 0;
    }
    .studio-subtitle strong { color: #cbd5e1; }
    .studio-subtitle em { color: #a78bfa; font-style: normal; }

    .studio-header-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    /* ── Buttons ── */
    .btn-studio {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 12px;
        font-size: 0.84rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .btn-studio:hover {
        transform: translateY(-2px);
    }
    .btn-studio:active {
        transform: scale(0.97);
    }
    .btn-secondary {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.12);
        color: #e2e8f0;
    }
    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.25);
        color: #fff;
    }
    .btn-glow-purple {
        background: rgba(108, 71, 255, 0.15);
        border-color: rgba(108, 71, 255, 0.4);
        color: #c4b5fd;
        box-shadow: 0 4px 16px rgba(108, 71, 255, 0.2);
    }
    .btn-glow-purple:hover {
        background: rgba(108, 71, 255, 0.3);
        border-color: #8b5cf6;
        color: #fff;
        box-shadow: 0 6px 20px rgba(108, 71, 255, 0.35);
    }
    .btn-danger-subtle {
        background: rgba(239, 68, 68, 0.12);
        border-color: rgba(239, 68, 68, 0.3);
        color: #fca5a5;
    }
    .btn-danger-subtle:hover {
        background: rgba(239, 68, 68, 0.25);
        border-color: #ef4444;
        color: #fff;
    }
    .btn-primary-gradient {
        background: linear-gradient(135deg, #6c47ff, #00d8ff);
        border: none;
        color: #fff;
        font-weight: 700;
        box-shadow: 0 4px 18px rgba(108, 71, 255, 0.4);
    }
    .btn-primary-gradient:hover {
        box-shadow: 0 6px 24px rgba(0, 216, 255, 0.45);
        filter: brightness(1.1);
    }

    /* ── Toast ── */
    .studio-toast {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(16, 185, 129, 0.18);
        border: 1px solid rgba(16, 185, 129, 0.4);
        backdrop-filter: blur(12px);
        color: #6ee7b7;
        padding: 12px 20px;
        border-radius: 14px;
        margin-bottom: 20px;
        font-size: 0.88rem;
        font-weight: 500;
        box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        animation: toast-slide 0.3s ease;
    }
    @keyframes toast-slide {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .studio-toast-content {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .toast-icon { font-size: 1.1rem; }
    .toast-close {
        background: transparent;
        border: none;
        color: #6ee7b7;
        font-size: 1.4rem;
        line-height: 1;
        cursor: pointer;
        padding: 0 4px;
    }

    /* ── Studio 2-Column Grid Layout ── */
    .studio-body-layout {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 22px;
        align-items: start;
    }
    @media (max-width: 1100px) {
        .studio-body-layout {
            grid-template-columns: 1fr;
        }
    }

    /* ── Studio Cards ── */
    .card-studio {
        background: var(--bg-card, #161831);
        border: 1px solid var(--border-main, rgba(108, 71, 255, 0.18));
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
        position: relative;
    }
    .card-studio-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
    }
    .card-studio-icon { font-size: 1.2rem; }
    .card-studio-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        color: #fff;
        margin: 0;
    }
    .card-studio-sub {
        font-size: 0.74rem;
        color: #7b7ea8;
        margin-bottom: 16px;
        line-height: 1.35;
    }

    /* Active Tool HUD */
    .active-tool-hud {
        background: linear-gradient(135deg, rgba(108, 71, 255, 0.18), rgba(0, 216, 255, 0.08));
        border: 1px solid rgba(108, 71, 255, 0.35);
        border-radius: 16px;
        padding: 14px 16px;
        margin-bottom: 16px;
        box-shadow: 0 6px 20px rgba(108, 71, 255, 0.15);
    }
    .hud-label {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #a78bfa;
        margin-bottom: 8px;
    }
    .hud-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .hud-icon {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
    .hud-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #fff;
        line-height: 1.2;
    }
    .hud-desc {
        font-size: 0.72rem;
        color: #94a3b8;
        line-height: 1.2;
        margin-top: 2px;
    }

    /* ── Tool Sections & Grids ── */
    .tool-section {
        margin-bottom: 16px;
    }
    .section-title {
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #7b7ea8;
        margin-bottom: 8px;
    }
    .tool-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }
    .tool-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
    }

    /* ── Tool Cards (Compact & Elegant) ── */
    .tool-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 10px 8px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        color: #cbd5e1;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        width: 100%;
        position: relative;
        overflow: hidden;
    }
    .tool-card:hover {
        background: rgba(108, 71, 255, 0.12);
        border-color: rgba(108, 71, 255, 0.35);
        transform: translateY(-2px);
        color: #fff;
    }
    .tool-card.active {
        background: linear-gradient(135deg, rgba(108, 71, 255, 0.35), rgba(0, 216, 255, 0.15));
        border-color: #6c47ff;
        color: #fff;
        box-shadow: 0 4px 16px rgba(108, 71, 255, 0.35);
    }
    .tool-card.active::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: #00d8ff;
    }
    .tool-card-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        margin-bottom: 6px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.25);
    }
    .tool-card-meta {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    .tool-name {
        font-size: 0.74rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .tool-tag {
        font-size: 0.62rem;
        color: #7b7ea8;
        line-height: 1.2;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .tool-card.active .tool-tag {
        color: #93c5fd;
    }

    /* Eraser Tool */
    .btn-tool-eraser {
        flex-direction: row;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        text-align: left;
        background: rgba(239, 68, 68, 0.06);
        border-color: rgba(239, 68, 68, 0.2);
    }
    .btn-tool-eraser .tool-card-icon {
        margin-bottom: 0;
        flex-shrink: 0;
    }
    .btn-tool-eraser:hover {
        background: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.4);
    }
    .btn-tool-eraser.active {
        background: rgba(239, 68, 68, 0.25);
        border-color: #ef4444;
        box-shadow: 0 4px 16px rgba(239, 68, 68, 0.35);
    }

    .border-top-studio {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    /* Palette Color Badges */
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

    /* ── Stats Mini Box ── */
    .stats-mini-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }
    .stat-mini-box {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 12px;
        padding: 10px 12px;
        text-align: center;
    }
    .stat-mini-val {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.25rem;
        font-weight: 800;
        line-height: 1.1;
    }
    .stat-mini-lbl {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #7b7ea8;
        margin-top: 4px;
    }
    .text-primary { color: #818cf8 !important; }
    .text-success { color: #34d399 !important; }
    .text-info { color: #38bdf8 !important; }
    .text-warning { color: #fbbf24 !important; }
    .text-danger { color: #f87171 !important; }

    /* ── Tips Card ── */
    .card-studio-tips {
        background: rgba(108, 71, 255, 0.05);
        border: 1px dashed rgba(108, 71, 255, 0.25);
        border-radius: 14px;
        padding: 14px 16px;
    }
    .tips-header {
        font-size: 0.78rem;
        color: #c4b5fd;
        margin-bottom: 8px;
    }
    .tips-list {
        padding-left: 18px;
        margin: 0;
        font-size: 0.73rem;
        color: #94a3b8;
        line-height: 1.45;
    }
    .tips-list li { margin-bottom: 4px; }
    .tips-list strong { color: #e2e8f0; }

    /* ── Canvas Toolbar ── */
    .canvas-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 20px;
        background: rgba(17, 18, 37, 0.85);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .toolbar-left, .toolbar-right {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .control-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .control-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #cbd5e1;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .studio-select {
        background: #0f1123;
        border: 1px solid rgba(108, 71, 255, 0.3);
        color: #fff;
        font-size: 0.76rem;
        font-weight: 600;
        border-radius: 8px;
        padding: 5px 10px;
        outline: none;
        cursor: pointer;
        transition: border-color 0.2s;
    }
    .studio-select:focus {
        border-color: #6c47ff;
    }

    .grid-stats-pill {
        display: flex;
        align-items: center;
        gap: 6px;
        background: rgba(108, 71, 255, 0.12);
        border: 1px solid rgba(108, 71, 255, 0.25);
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 0.72rem;
        font-weight: 600;
        color: #c4b5fd;
    }
    .pulse-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #00ff94;
        box-shadow: 0 0 8px #00ff94;
    }

    .zoom-controls {
        display: flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 2px 4px;
    }
    .btn-zoom {
        background: transparent;
        border: none;
        color: #cbd5e1;
        width: 26px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-zoom:hover {
        background: rgba(255, 255, 255, 0.12);
        color: #fff;
    }
    .zoom-level {
        font-size: 0.72rem;
        font-weight: 700;
        color: #fff;
        padding: 0 6px;
        min-width: 44px;
        text-align: center;
    }
    .btn-zoom-reset {
        background: rgba(108, 71, 255, 0.2);
        border: none;
        color: #c4b5fd;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 3px 6px;
        border-radius: 6px;
        cursor: pointer;
        margin-left: 2px;
    }
    .btn-zoom-reset:hover {
        background: rgba(108, 71, 255, 0.4);
        color: #fff;
    }

    /* ── Canvas Blueprint Workspace ── */
    .grid-workspace-outer {
        width: 100%;
        min-height: 520px;
        max-height: 680px;
        overflow: auto;
        background: radial-gradient(circle at center, #111628 0%, #080c16 100%);
        padding: 28px;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        box-shadow: inset 0 0 50px rgba(0,0,0,0.8);
    }
    .grid-workspace-outer::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    .grid-workspace-outer::-webkit-scrollbar-thumb {
        background: rgba(108, 71, 255, 0.35);
        border-radius: 999px;
    }
    .grid-workspace-outer::-webkit-scrollbar-track {
        background: rgba(0,0,0,0.2);
    }

    .grid-canvas-board {
        display: flex;
        flex-direction: column;
        transform-origin: top center;
        transition: transform 0.15s ease-out;
        user-select: none;
        padding: 12px;
        background: rgba(17, 24, 39, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        box-shadow: 0 16px 40px rgba(0,0,0,0.5);
    }

    /* Coordinate Rulers */
    .grid-ruler-x {
        display: grid;
        gap: 3px;
        margin-left: 28px;
        margin-bottom: 4px;
    }
    .ruler-x-item {
        width: 38px;
        text-align: center;
        font-size: 0.58rem;
        font-weight: 700;
        color: #475569;
    }
    .grid-ruler-body {
        display: flex;
        gap: 4px;
    }
    .grid-ruler-y {
        display: grid;
        gap: 3px;
        width: 24px;
    }
    .ruler-y-item {
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 4px;
        font-size: 0.58rem;
        font-weight: 700;
        color: #475569;
    }

    /* ── Grid Container & Cells ── */
    .grid-container {
        display: grid;
        gap: 3px;
        background: rgba(0, 0, 0, 0.4);
        padding: 8px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .grid-tile {
        width: 38px;
        height: 38px;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px dashed rgba(255, 255, 255, 0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: relative;
        transition: all 0.12s ease;
        font-size: 0.62rem;
        font-weight: 800;
        color: #fff;
    }
    .grid-tile:hover {
        border-color: #00d8ff;
        background: rgba(0, 216, 255, 0.2);
        transform: scale(1.1);
        z-index: 20;
        box-shadow: 0 4px 14px rgba(0,0,0,0.5);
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
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.35);
    }
    .tile-booth-medium {
        background: linear-gradient(135deg, #5b21b6, #7c3aed);
        border: 1px solid #a78bfa;
        box-shadow: 0 2px 8px rgba(124, 58, 237, 0.35);
    }
    .tile-booth-large {
        background: linear-gradient(135deg, #b45309, #f59e0b);
        border: 1px solid #fcd34d;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.35);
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
        line-height: 1;
    }
    .tile-icon-mini {
        font-size: 0.72rem;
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
    .status-avail-dot { background: #10b981; box-shadow: 0 0 5px #10b981; }
    .status-occ-dot { background: #ef4444; }

    /* ── Canvas Footer Legend ── */
    .canvas-footer-legend {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 20px;
        background: rgba(17, 18, 37, 0.9);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }
    .legend-items {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        font-size: 0.74rem;
        color: #94a3b8;
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 6px;
        transition: background 0.15s;
    }
    .legend-item:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
    }
    .legend-swatch {
        width: 12px;
        height: 12px;
        border-radius: 3px;
        display: inline-block;
    }
    .legend-status-info {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 0.72rem;
    }
    .badge-status-avail { color: #34d399; font-weight: 600; }
    .badge-status-occ { color: #f87171; font-weight: 600; }

    /* ── Standalone Native Modals ── */
    .studio-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: modal-fade-in 0.2s ease-out;
    }
    @keyframes modal-fade-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .studio-modal-box {
        background: #13172e;
        border: 1px solid rgba(108, 71, 255, 0.35);
        border-radius: 20px;
        width: 100%;
        max-width: 520px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(108, 71, 255, 0.2);
        overflow: hidden;
        animation: modal-scale-up 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes modal-scale-up {
        from { transform: scale(0.92); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .modal-box-3d {
        max-width: 1050px;
    }
    .studio-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.02);
    }
    .modal-icon-badge {
        font-size: 1.5rem;
    }
    .studio-modal-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: #fff;
        margin: 0;
    }
    .studio-modal-sub {
        font-size: 0.72rem;
        color: #7b7ea8;
        margin: 0;
    }
    .studio-modal-close {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 1.6rem;
        line-height: 1;
        cursor: pointer;
        padding: 0 4px;
        border-radius: 6px;
        transition: all 0.15s;
    }
    .studio-modal-close:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.1);
    }
    .studio-modal-body {
        padding: 24px;
    }
    .studio-modal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.02);
    }

    /* Form inputs */
    .form-group-studio {
        display: flex;
        flex-direction: column;
    }
    .form-label-studio {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #94a3b8;
        margin-bottom: 6px;
    }
    .form-row-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .studio-input {
        width: 100%;
        background: #0a0d1c;
        border: 1px solid rgba(108, 71, 255, 0.25);
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 0.85rem;
        color: #fff;
        outline: none;
        transition: all 0.2s;
    }
    .studio-input:focus {
        border-color: #6c47ff;
        box-shadow: 0 0 12px rgba(108, 71, 255, 0.35);
    }

    /* ── 3D Viewport ── */
    .studio-3d-viewport {
        position: relative;
        width: 100%;
        height: 540px;
        background: #090d16;
    }
    .floating-3d-helper {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(10px);
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        color: #e2e8f0;
        border: 1px solid rgba(255,255,255,0.1);
        pointer-events: none;
        box-shadow: 0 4px 14px rgba(0,0,0,0.4);
    }
    .floating-camera-presets {
        position: absolute;
        top: 14px;
        right: 14px;
        display: flex;
        gap: 6px;
    }
    .btn-preset {
        background: rgba(15, 23, 42, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #cbd5e1;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-preset:hover {
        background: rgba(108, 71, 255, 0.25);
        border-color: #6c47ff;
        color: #fff;
    }
    .btn-preset.active {
        background: #6c47ff;
        border-color: #8b5cf6;
        color: #fff;
        box-shadow: 0 4px 12px rgba(108, 71, 255, 0.4);
    }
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
        renderRulers();
        renderGrid();
        updateStats();

        // Mouse drag listeners on window
        window.addEventListener('mouseup', () => {
            isMouseDown = false;
        });

        // Keyboard shortcuts
        window.addEventListener('keydown', (e) => {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'SELECT') return;
            if (e.key === 'r' || e.key === 'R') {
                const btn = document.querySelector('[data-tool="road"]');
                if (btn) btn.click();
            } else if (e.key === 'e' || e.key === 'E') {
                const btn = document.querySelector('[data-tool="empty"]');
                if (btn) btn.click();
            } else if (e.key === 's' && (e.ctrlKey || e.metaKey)) {
                e.preventDefault();
                saveFloorPlan();
            }
        });
    });

    // Pilih Alat Aktif
    function selectTool(toolName, btnElement, icon, title, desc) {
        currentTool = toolName;
        document.querySelectorAll('.tool-card').forEach(btn => btn.classList.remove('active'));
        if (btnElement) btnElement.classList.add('active');

        // Update HUD
        if (icon) document.getElementById('activeToolIcon').textContent = icon;
        if (title) document.getElementById('activeToolTitle').textContent = title;
        if (desc) document.getElementById('activeToolDesc').textContent = desc;

        // Set appropriate class on icon
        const iconEl = document.getElementById('activeToolIcon');
        iconEl.className = 'hud-icon';
        if (toolName === 'road') iconEl.classList.add('bg-road');
        else if (toolName === 'entrance') iconEl.classList.add('bg-entrance');
        else if (toolName === 'booth_small') iconEl.classList.add('bg-tk');
        else if (toolName === 'booth_medium') iconEl.classList.add('bg-ts');
        else if (toolName === 'booth_large') iconEl.classList.add('bg-tb');
        else if (toolName === 'dining_table') iconEl.classList.add('bg-dining');
        else if (toolName === 'stage') iconEl.classList.add('bg-stage');
        else if (toolName === 'toilet') iconEl.classList.add('bg-toilet');
        else if (toolName === 'wastafel') iconEl.classList.add('bg-wastafel');
        else if (toolName === 'cashier') iconEl.classList.add('bg-cashier');
        else if (toolName === 'empty') iconEl.classList.add('bg-eraser');
    }

    // Render Coordinate Rulers
    function renderRulers() {
        const rulerX = document.getElementById('gridRulerX');
        const rulerY = document.getElementById('gridRulerY');
        if (!rulerX || !rulerY) return;

        rulerX.style.gridTemplateColumns = `repeat(${gridCols}, 38px)`;
        rulerX.innerHTML = '';
        for (let x = 0; x < gridCols; x++) {
            const span = document.createElement('div');
            span.className = 'ruler-x-item';
            span.textContent = x;
            rulerX.appendChild(span);
        }

        rulerY.innerHTML = '';
        for (let y = 0; y < gridRows; y++) {
            const span = document.createElement('div');
            span.className = 'ruler-y-item';
            span.textContent = y;
            rulerY.appendChild(span);
        }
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
                cell.title = `Petak (${x}, ${y})`;

                if (tile) {
                    applyTileStyle(cell, tile);
                }

                // Event Listeners for Painting
                cell.addEventListener('mousedown', (e) => {
                    if (e.button !== 0) return; // Only left click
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
        cell.className = 'grid-tile';
        cell.innerHTML = '';

        if (!tile || tile.type === 'empty') {
            cell.title = `Petak (${cell.dataset.x}, ${cell.dataset.y}) - Kosong`;
            return;
        }

        let icon = '';
        let label = tile.code || tile.label || '';
        let typeName = 'Objek';

        const bType = tile.booth_type || (tile.type === 'booth_medium' ? 'medium' : (tile.type === 'booth_large' ? 'large' : 'small'));

        switch (tile.type) {
            case 'road':
                cell.classList.add('tile-road');
                icon = '🚶';
                typeName = 'Jalan Utama';
                break;
            case 'entrance':
                cell.classList.add('tile-entrance');
                icon = '🚪';
                label = 'GATE';
                typeName = 'Pintu Masuk';
                break;
            case 'booth':
            case 'booth_small':
            case 'booth_medium':
            case 'booth_large':
                icon = '🏪';
                if (bType === 'large' || label.toUpperCase().startsWith('TB')) {
                    cell.classList.add('tile-booth-large');
                    typeName = `Booth TB (${label})`;
                } else if (bType === 'medium' || label.toUpperCase().startsWith('TS')) {
                    cell.classList.add('tile-booth-medium');
                    typeName = `Booth TS (${label})`;
                } else {
                    cell.classList.add('tile-booth-small');
                    typeName = `Booth TK (${label})`;
                }
                if (tile.tenant_name) {
                    typeName += ` — ${tile.tenant_name}`;
                }
                break;
            case 'dining_table':
                cell.classList.add('tile-dining_table');
                icon = '🪑';
                typeName = 'Meja Makan';
                break;
            case 'stage':
                cell.classList.add('tile-stage');
                icon = '🎤';
                label = 'STAGE';
                typeName = 'Panggung Live';
                break;
            case 'toilet':
                cell.classList.add('tile-toilet');
                icon = '🚻';
                typeName = 'Toilet';
                break;
            case 'wastafel':
                cell.classList.add('tile-wastafel');
                icon = '🚰';
                typeName = 'Wastafel';
                break;
            case 'cashier':
                cell.classList.add('tile-cashier');
                icon = '💳';
                typeName = 'Kasir Pusat';
                break;
        }

        cell.title = `Petak (${cell.dataset.x}, ${cell.dataset.y}) — ${typeName}`;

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
            newTile.label = 'Pintu Masuk Utama';
        } else if (currentTool === 'dining_table') {
            newTile.label = 'Meja Pengunjung';
        } else if (currentTool === 'stage') {
            newTile.label = 'Panggung / Live Acoustic';
        } else if (currentTool === 'toilet') {
            newTile.label = 'Toilet';
        } else if (currentTool === 'wastafel') {
            newTile.label = 'Wastafel & Cuci Tangan';
        } else if (currentTool === 'cashier') {
            newTile.label = 'Pos Informasi / Kasir';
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

    // Modal Inspector (Native Standalone)
    function openTileInspector(x, y) {
        const tile = tilesData.find(t => t.x === x && t.y === y);
        if (!tile) return;

        const isBooth = tile.type && tile.type.startsWith('booth');

        document.getElementById('editTileX').value = x;
        document.getElementById('editTileY').value = y;
        document.getElementById('editTileType').value = tile.type;
        document.getElementById('editTileCode').value = tile.code || tile.label || '';
        document.getElementById('editTileSize').value = tile.size || '';
        document.getElementById('editTilePrice').value = tile.price || '';
        document.getElementById('editTileStatus').value = tile.status || 'Kosong';
        document.getElementById('editTileDesc').value = tile.desc || '';

        document.getElementById('modalTileCoords').textContent = `Koordinat Petak (${x}, ${y})`;
        document.getElementById('modalTileHeading').textContent = isBooth ? 'Pengaturan Petak Booth' : 'Pengaturan Petak Fasilitas';
        document.getElementById('editTileCodeLabel').textContent = isBooth ? 'Kode Booth / Label *' : 'Label Objek *';

        document.getElementById('boothOfficialSlotGroup').style.display = isBooth ? 'flex' : 'none';
        document.getElementById('boothSizeGroup').style.display = isBooth ? 'flex' : 'none';
        document.getElementById('boothMetaGroup').style.display = isBooth ? 'grid' : 'none';

        const dbNotice = document.getElementById('dbOccupiedNotice');
        const dbTenantName = document.getElementById('dbOccupiedTenantName');
        if (isBooth && tile.tenant_name) {
            dbNotice.style.display = 'block';
            dbTenantName.textContent = tile.tenant_name;
        } else {
            dbNotice.style.display = 'none';
            dbTenantName.textContent = '';
        }

        // Match with select
        const select = document.getElementById('editSlotSelect');
        select.value = tile.code || '';

        const modal = document.getElementById('tileInspectorModal');
        if (modal) modal.style.display = 'flex';
    }

    function closeTileInspector() {
        const modal = document.getElementById('tileInspectorModal');
        if (modal) modal.style.display = 'none';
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

        const dbNotice = document.getElementById('dbOccupiedNotice');
        const dbTenantName = document.getElementById('dbOccupiedTenantName');
        if (selectedOpt.dataset.tenant) {
            dbNotice.style.display = 'block';
            dbTenantName.textContent = selectedOpt.dataset.tenant;
        } else {
            dbNotice.style.display = 'none';
        }
    }

    function applyTileEdit(e) {
        e.preventDefault();
        const x = parseInt(document.getElementById('editTileX').value);
        const y = parseInt(document.getElementById('editTileY').value);
        const tileIndex = tilesData.findIndex(t => t.x === x && t.y === y);

        if (tileIndex !== -1) {
            const tile = tilesData[tileIndex];
            const isBooth = tile.type && tile.type.startsWith('booth');
            const newCode = document.getElementById('editTileCode').value.trim();

            if (isBooth) {
                tile.code = newCode;
                tile.label = newCode;
                tile.size = document.getElementById('editTileSize').value.trim();
                tile.price = parseFloat(document.getElementById('editTilePrice').value) || 0;
                tile.status = document.getElementById('editTileStatus').value;
                tile.manual_status = tile.status;

                if (newCode.toUpperCase().startsWith('TB')) {
                    tile.booth_type = 'large';
                } else if (newCode.toUpperCase().startsWith('TS')) {
                    tile.booth_type = 'medium';
                } else if (newCode.toUpperCase().startsWith('TK')) {
                    tile.booth_type = 'small';
                }
            } else {
                tile.label = newCode;
            }
            tile.desc = document.getElementById('editTileDesc').value.trim();

            // Re-render that specific cell
            const cell = document.querySelector(`.grid-tile[data-x="${x}"][data-y="${y}"]`);
            if (cell) {
                applyTileStyle(cell, tile);
            }
        }

        closeTileInspector();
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

        closeTileInspector();
        updateStats();
    }

    // Zoom Controls
    function adjustGridZoom(delta) {
        gridZoom = Math.min(Math.max(0.5, gridZoom + delta), 1.6);
        applyZoom();
    }

    function resetGridZoom() {
        gridZoom = 1.0;
        applyZoom();
    }

    function applyZoom() {
        const board = document.getElementById('canvasBoardContainer');
        if (board) {
            board.style.transform = `scale(${gridZoom})`;
        }
        document.getElementById('zoomLabel').textContent = `${Math.round(gridZoom * 100)}%`;
    }

    // Ubah Ukuran Grid
    function changeGridDimensions(dimStr) {
        const parts = dimStr.split('x');
        gridCols = parseInt(parts[0]);
        gridRows = parseInt(parts[1]);
        renderRulers();
        renderGrid();
    }

    function clearAllTiles() {
        if (!confirm('Apakah Anda yakin ingin mengosongkan semua petak di denah ini?')) return;
        tilesData = [];
        renderGrid();
    }

    function updateStats() {
        const totalTiles = tilesData.length;
        const totalBooths = tilesData.filter(t => t.type && (t.type === 'booth' || t.type.startsWith('booth_'))).length;
        const totalAvailBooths = tilesData.filter(t => (t.type === 'booth' || t.type.startsWith('booth_')) && t.status === 'Kosong').length;
        const totalTables = tilesData.filter(t => t.type === 'dining_table').length;

        document.getElementById('gridTileCountBadge').textContent = `${totalTiles} Petak Terisi`;
        document.getElementById('statTileCount').textContent = totalTiles;
        document.getElementById('statBoothCount').textContent = totalBooths;
        document.getElementById('statAvailBoothCount').textContent = totalAvailBooths;
        document.getElementById('statTableCount').textContent = totalTables;
    }

    // Toast helpers
    function showToast(msg) {
        const toast = document.getElementById('saveToastAlert');
        document.getElementById('toastMessage').textContent = msg;
        toast.style.display = 'flex';
        setTimeout(() => { closeToast(); }, 4000);
    }

    function closeToast() {
        const toast = document.getElementById('saveToastAlert');
        if (toast) toast.style.display = 'none';
    }

    // Save Floor Plan via AJAX
    function saveFloorPlan() {
        const saveBtn = document.getElementById('btnSaveDenah');
        const saveTxt = document.getElementById('saveBtnText');
        const origText = saveTxt.textContent;

        saveTxt.textContent = 'Menyimpan...';
        saveBtn.style.opacity = '0.7';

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
            saveTxt.textContent = origText;
            saveBtn.style.opacity = '1';
            if (data.success) {
                if (data.floor_plan && Array.isArray(data.floor_plan.tiles)) {
                    tilesData = data.floor_plan.tiles;
                    renderGrid();
                }
                showToast(data.message || 'Denah berhasil disimpan!');
            }
        })
        .catch(err => {
            saveTxt.textContent = origText;
            saveBtn.style.opacity = '1';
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
                tilesData = data.floor_plan.tiles || data.floor_plan.layout_data || [];
                
                // update select
                const sel = document.getElementById('gridSizeSelect');
                if (sel) sel.value = `${gridCols}x${gridRows}`;

                renderRulers();
                renderGrid();
                showToast(data.message || 'Denah berhasil di-reset ke default.');
            }
        })
        .catch(err => {
            console.error('Reset error:', err);
            alert('Gagal me-reset denah.');
        });
    }

    // =========================================================================
    // 🌐 ADMIN THREE.JS 3D LIVE PREVIEW (100% SYNCED WITH LANDING 3D ENGINE)
    // =========================================================================
    let adminScene, adminCamera, adminRenderer, adminControls;
    let adminAnimationId = null;
    const adminTextSpriteCache = {};

    function createAdminTextSprite(text, textColor, bgColor, borderColor) {
        const cacheKey = `${text}_${textColor}_${bgColor}_${borderColor}`;
        if (adminTextSpriteCache[cacheKey]) {
            return new THREE.Sprite(adminTextSpriteCache[cacheKey].clone());
        }

        const cv = document.createElement('canvas');
        cv.width = 256;
        cv.height = 64;
        const ctx = cv.getContext('2d', { alpha: true });

        ctx.fillStyle = bgColor || '#1e293b';
        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(4, 4, 248, 56, 12);
        } else {
            ctx.rect(4, 4, 248, 56);
        }
        ctx.fill();

        ctx.lineWidth = 4;
        ctx.strokeStyle = borderColor || '#ffffff';
        ctx.stroke();

        ctx.fillStyle = textColor || '#ffffff';
        ctx.font = 'bold 20px "Inter", sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(text, 128, 32);

        const texture = new THREE.CanvasTexture(cv);
        texture.minFilter = THREE.LinearFilter;
        const spriteMat = new THREE.SpriteMaterial({ map: texture, transparent: true });
        adminTextSpriteCache[cacheKey] = spriteMat;
        return new THREE.Sprite(spriteMat);
    }

    function open3DPreviewModal() {
        const modal = document.getElementById('live3DPreviewModal');
        if (modal) modal.style.display = 'flex';

        setTimeout(() => {
            initAdmin3DScene();
        }, 120);
    }

    function close3DPreviewModal() {
        const modal = document.getElementById('live3DPreviewModal');
        if (modal) modal.style.display = 'none';
        if (adminAnimationId) cancelAnimationFrame(adminAnimationId);
    }

    function initAdmin3DScene() {
        const wrapper = document.getElementById('admin3DCanvasWrapper');
        const canvas = document.getElementById('adminPreviewCanvas');
        if (!wrapper || !canvas) return;

        const width = wrapper.clientWidth || 900;
        const height = wrapper.clientHeight || 540;

        if (adminAnimationId) cancelAnimationFrame(adminAnimationId);

        // 1. Scene (matching Landing 3D architectural palette)
        adminScene = new THREE.Scene();
        adminScene.background = new THREE.Color(0xf0edf7);
        adminScene.fog = new THREE.Fog(0xf0edf7, 95, 190);

        // 2. Camera
        adminCamera = new THREE.PerspectiveCamera(40, width / height, 0.5, 600);
        adminCamera.position.set(0, 38, 48);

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
            adminControls.minDistance = 10;
            adminControls.maxDistance = 140;
            adminControls.target.set(0, 0, 0);
        }

        // 5. Lights
        const ambientLight = new THREE.AmbientLight(0xffffff, 0.85);
        adminScene.add(ambientLight);

        const dirLight = new THREE.DirectionalLight(0xffffff, 1.2);
        dirLight.position.set(25, 45, 25);
        dirLight.castShadow = true;
        adminScene.add(dirLight);

        const purpleGlow = new THREE.PointLight(0x6c47ff, 2, 70);
        purpleGlow.position.set(-20, 15, -15);
        adminScene.add(purpleGlow);

        const cyanGlow = new THREE.PointLight(0x00d8ff, 1.8, 70);
        cyanGlow.position.set(20, 15, 15);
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
        const tileSize = 2.4;
        const offsetX = (gridCols * tileSize) / 2;
        const offsetZ = (gridRows * tileSize) / 2;
        const worldW = gridCols * tileSize;
        const worldD = gridRows * tileSize;

        const mat = (color, roughness = 0.78, metalness = 0) =>
            new THREE.MeshStandardMaterial({ color, roughness, metalness });
        const addBox = (parent, w, h, d, color, x, y, z, opts = {}) => {
            const mesh = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), mat(color, opts.roughness ?? 0.78, opts.metalness ?? 0));
            mesh.position.set(x, y, z);
            mesh.castShadow = opts.castShadow !== false;
            mesh.receiveShadow = true;
            parent.add(mesh);
            return mesh;
        };
        const worldPos = (t) => ({
            x: (t.x * tileSize) - offsetX + (tileSize / 2),
            z: (t.y * tileSize) - offsetZ + (tileSize / 2)
        });
        const addSign = (text, x, y, z, bg, border = '#ffffff', scaleX = 4.2, scaleY = 1.05) => {
            const sign = createAdminTextSprite(text, '#ffffff', bg, border);
            sign.position.set(x, y, z);
            sign.scale.set(scaleX, scaleY, 1);
            scene.add(sign);
            return sign;
        };

        // Platform & Base Floor
        const base = addBox(scene, worldW + 3.2, 0.65, worldD + 3.2, 0x9da2ad, 0, -0.62, 0);
        base.material.roughness = 0.65;
        addBox(scene, worldW + 2.5, 0.18, worldD + 2.5, 0xe0dce8, 0, -0.22, 0);
        addBox(scene, worldW, 0.12, worldD, 0xf5eddf, 0, -0.08, 0);

        const tileGrid = new THREE.GridHelper(worldW, gridCols, 0xd4c9b8, 0xe7ddcf);
        tileGrid.position.y = 0.0;
        tileGrid.scale.z = worldD / worldW;
        scene.add(tileGrid);

        // Cutaway walls
        const wallH = 3.8;
        const wallT = 0.32;
        addBox(scene, worldW, wallH, wallT, 0xd6d4dc, 0, wallH / 2 - 0.02, -worldD / 2, { roughness: 0.9 });
        addBox(scene, wallT, wallH, worldD, 0xd6d4dc, -worldW / 2, wallH / 2 - 0.02, 0, { roughness: 0.9 });
        addBox(scene, wallT, wallH, worldD, 0xd6d4dc, worldW / 2, wallH / 2 - 0.02, 0, { roughness: 0.9 });

        addBox(scene, worldW + 0.35, 0.18, wallT + 0.12, 0x777b8a, 0, wallH + 0.02, -worldD / 2, { roughness: 0.4 });
        addBox(scene, wallT + 0.12, 0.18, worldD + 0.35, 0x777b8a, -worldW / 2, wallH + 0.02, 0, { roughness: 0.4 });
        addBox(scene, wallT + 0.12, 0.18, worldD + 0.35, 0x777b8a, worldW / 2, wallH + 0.02, 0, { roughness: 0.4 });

        function buildDiningTable(x, z, chairColor = 0x9b795a) {
            const group = new THREE.Group();
            addBox(group, 1.45, 0.14, 1.1, 0xb88757, 0, 0.88, 0, { roughness: 0.45 });
            addBox(group, 0.13, 0.82, 0.13, 0x5b5149, 0, 0.42, 0);
            const chairPositions = [[-1.0, 0], [1.0, 0], [0, -0.85], [0, 0.85]];
            chairPositions.forEach(([cx, cz]) => {
                addBox(group, 0.52, 0.13, 0.48, chairColor, cx, 0.43, cz);
                addBox(group, 0.52, 0.46, 0.10, chairColor, cx, 0.68, cz + (cz >= 0 ? 0.2 : -0.2));
            });
            group.position.set(x, 0, z);
            scene.add(group);
        }

        const routeMat = mat(0xe8dfd1, 0.9);
        const entranceTiles = [];
        const stageTiles = [];

        tilesData.forEach(t => {
            const p = worldPos(t);
            if (t.type === 'road') {
                const road = new THREE.Mesh(new THREE.BoxGeometry(tileSize * 0.98, 0.035, tileSize * 0.98), routeMat);
                road.position.set(p.x, 0.015, p.z);
                road.receiveShadow = true;
                scene.add(road);
            } else if (t.type === 'entrance') {
                entranceTiles.push({ t, p });
                const gateFloor = new THREE.Mesh(new THREE.BoxGeometry(tileSize * 0.98, 0.05, tileSize * 0.98), mat(0xc8f5dd, 0.6));
                gateFloor.position.set(p.x, 0.025, p.z);
                scene.add(gateFloor);
            } else if (t.type === 'dining_table') {
                buildDiningTable(p.x, p.z);
            } else if (t.type === 'stage') {
                stageTiles.push({ t, p });
                addBox(scene, tileSize * 0.98, 0.42, tileSize * 0.95, 0xb9a2dc, p.x, 0.21, p.z);
            } else if (t.type === 'toilet') {
                addBox(scene, tileSize * 0.92, 2.5, tileSize * 0.92, 0xd6dce6, p.x, 1.25, p.z);
                addBox(scene, tileSize * 0.66, 1.55, 0.08, 0x7e8ca1, p.x, 0.78, p.z + tileSize * 0.47);
                addSign(t.label || 'TOILET', p.x, 2.85, p.z, '#0f766e', '#99f6e4', 2.8, 0.8);
            } else if (t.type === 'wastafel') {
                addBox(scene, tileSize * 0.72, 1.0, tileSize * 0.72, 0xa7c6d8, p.x, 0.5, p.z);
                addBox(scene, tileSize * 0.8, 0.12, tileSize * 0.8, 0xe8f5fb, p.x, 1.05, p.z);
                addSign(t.label || 'WASTAFEL', p.x, 1.65, p.z, '#0369a1', '#bae6fd', 2.8, 0.8);
            } else if (t.type === 'cashier') {
                addBox(scene, tileSize * 0.9, 1.3, tileSize * 0.9, 0x5b2bbd, p.x, 0.65, p.z);
                addSign(t.label || 'KASIR / INFO', p.x, 1.75, p.z, '#4f25a8', '#c4b5fd', 3.6, 0.95);
            } else if (t.type === 'booth' || t.type.startsWith('booth_')) {
                const code = (t.code || t.label || 'BOOTH').trim();
                const isAvail = (t.status || 'Kosong') === 'Kosong';
                let width = tileSize * 0.92, depth = tileSize * 0.92, height = 1.8;
                let theme = 0x7041c9;
                if (t.booth_type === 'medium' || t.type === 'booth_medium' || code.toUpperCase().startsWith('TS')) {
                    width = tileSize * 0.94; depth = tileSize * 0.94; height = 2.0; theme = 0x6540b5;
                } else if (t.booth_type === 'large' || t.type === 'booth_large' || code.toUpperCase().startsWith('TB')) {
                    width = tileSize * 0.96; depth = tileSize * 0.96; height = 2.2; theme = 0x9a6a28;
                }

                const boothGroup = new THREE.Group();
                const body = new THREE.Mesh(new THREE.BoxGeometry(width, height, depth), mat(isAvail ? 0x16835c : theme, 0.55));
                body.position.y = height / 2;
                body.castShadow = true; body.receiveShadow = true;
                boothGroup.add(body);

                const frontPanel = new THREE.Mesh(
                    new THREE.BoxGeometry(width * 0.78, height * 0.38, 0.07),
                    mat(isAvail ? 0xc8f5dd : 0xf4e5cc, 0.45)
                );
                frontPanel.position.set(0, height * 0.38, depth / 2 + 0.04);
                boothGroup.add(frontPanel);

                const top = new THREE.Mesh(
                    new THREE.BoxGeometry(width * 1.06, 0.15, depth * 1.06),
                    mat(0x5c4436, 0.32)
                );
                top.position.y = height + 0.07;
                top.castShadow = true;
                boothGroup.add(top);

                const backboard = new THREE.Mesh(
                    new THREE.BoxGeometry(width * 0.88, 0.55, 0.12),
                    mat(isAvail ? 0x128257 : 0x342744, 0.4)
                );
                backboard.position.set(0, height + 0.52, -depth * 0.34);
                boothGroup.add(backboard);

                const signText = isAvail ? `${code} • KOSONG` : (t.tenant_name ? `${code} • ${t.tenant_name.substring(0, 12)}` : `${code} • TERISI`);
                const sign = createAdminTextSprite(signText, '#ffffff',
                    isAvail ? '#078451' : '#5426a8', isAvail ? '#a7f3d0' : '#d9c8ff');
                sign.position.set(0, height + 0.55, depth * 0.34);
                sign.scale.set(3.3, 0.9, 1);
                boothGroup.add(sign);

                if (isAvail) {
                    const beacon = new THREE.Mesh(
                        new THREE.SphereGeometry(0.22, 12, 10),
                        new THREE.MeshStandardMaterial({ color: 0x20c783, emissive: 0x0c9f62, emissiveIntensity: 0.65 })
                    );
                    beacon.position.set(width * 0.38, height + 0.72, depth * 0.35);
                    boothGroup.add(beacon);
                }

                boothGroup.position.set(p.x, 0, p.z);
                scene.add(boothGroup);
            }
        });

        // Render Entrance Gate at dynamic position from Admin Builder entrance tiles
        if (entranceTiles.length > 0) {
            const avgX = entranceTiles.reduce((s, item) => s + item.p.x, 0) / entranceTiles.length;
            const maxZ = Math.max(...entranceTiles.map(item => item.p.z)) + tileSize * 0.45;
            const gateSpan = Math.max(4.8, entranceTiles.length * tileSize);
            addBox(scene, 0.28, 2.6, 0.28, 0x777b8a, avgX - gateSpan / 2, 1.3, maxZ);
            addBox(scene, 0.28, 2.6, 0.28, 0x777b8a, avgX + gateSpan / 2, 1.3, maxZ);
            addBox(scene, gateSpan + 0.3, 0.25, 0.28, 0x5b2bbd, avgX, 2.55, maxZ);
            addSign(entranceTiles[0].t.label || 'PINTU MASUK UTAMA', avgX, 3.35, maxZ, '#4f25a8', '#c4b5fd', 5.6, 1.15);
        }

        // Render Stage Sign at dynamic position from Admin Builder stage tiles
        if (stageTiles.length > 0) {
            const avgX = stageTiles.reduce((s, item) => s + item.p.x, 0) / stageTiles.length;
            const avgZ = stageTiles.reduce((s, item) => s + item.p.z, 0) / stageTiles.length;
            addSign(stageTiles[0].t.label || 'PANGGUNG LIVE', avgX, 1.35, avgZ, '#9d174d', '#fbcfe8', 4.2, 1.0);
        }

        addSign('PAKUAN FOOD COURT', 0, 5.15, -1.5, '#4f25a8', '#d9c8ff', 5.2, 1.1);
    }

    function setAdmin3DCamera(viewType, btnEl) {
        if (btnEl) {
            document.querySelectorAll('.btn-preset').forEach(b => b.classList.remove('active'));
            btnEl.classList.add('active');
        }
        if (!adminCamera || !adminControls) return;
        if (viewType === 'iso') {
            adminCamera.position.set(0, 38, 48);
        } else if (viewType === 'top') {
            adminCamera.position.set(0.01, 65, 0.01);
        } else if (viewType === 'front') {
            adminCamera.position.set(0, 10, 32);
        }
        adminControls.target.set(0, 0, 0);
    }
</script>
@endsection
