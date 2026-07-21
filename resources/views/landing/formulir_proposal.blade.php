@extends('landing.layout')
@section('title', 'Formulir Pengajuan Proposal Tenant')

@section('content')
<style>
    .form-page-wrapper {
        background: radial-gradient(ellipse at 50% 10%, rgba(99, 102, 241, 0.06) 0%, transparent 50%),
            var(--bg-dark);
        min-height: 85vh;
        padding: 2rem 0 5rem;
    }
    
    .form-card-3d {
        background: linear-gradient(145deg, rgba(var(--bg-surface-rgb), 0.6) 0%, rgba(var(--bg-dark-rgb), 0.8) 100%);
        border: 1px solid var(--border-light);
        border-radius: 24px;
        padding: 2.5rem;
        backdrop-filter: blur(20px);
        box-shadow: var(--shadow-3d);
        position: relative;
        overflow: hidden;
    }

    .form-card-3d::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(var(--primary-rgb), 0.5), transparent);
    }

    .form-input-3d {
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        color: var(--text-primary);
        padding: 12px 16px;
        outline: none;
        transition: all 0.3s ease;
        width: 100%;
    }

    .form-input-3d:focus {
        border-color: var(--primary-light);
        box-shadow: 0 0 15px rgba(var(--primary-rgb), 0.25);
        background: rgba(0, 0, 0, 0.35);
    }

    .form-input-3d::placeholder {
        color: #64748b;
    }

    .form-input-3d option {
        background: var(--bg-dark-2);
        color: var(--text-primary);
    }

    .form-label-3d {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
        display: block;
    }

    .file-input-wrapper {
        border: 2px dashed var(--border-light);
        border-radius: 14px;
        padding: 20px;
        text-align: center;
        background: rgba(0, 0, 0, 0.15);
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .file-input-wrapper:hover {
        border-color: var(--primary-light);
        background: rgba(var(--primary-rgb), 0.03);
    }

    .file-input-wrapper i {
        font-size: 2rem;
        color: var(--text-secondary);
        margin-bottom: 8px;
        display: block;
        transition: transform 0.3s ease;
    }

    .file-input-wrapper:hover i {
        transform: translateY(-4px) scale(1.1);
        color: var(--primary-light);
    }

    .file-input-hidden {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
    }

    .file-selected-name {
        font-size: 0.8rem;
        color: #34d399;
        font-weight: 600;
        margin-top: 8px;
        display: none;
    }
</style>

<div class="form-page-wrapper">
    <div class="container">
        
        <div class="text-center mb-5 reveal">
            <span class="sewa-badge">
                <i class="bi bi-file-earmark-plus me-2"></i>Registrasi Kemitraan
            </span>
            <h1 class="sewa-title">Formulir Pengajuan <span class="text-gradient">Proposal</span></h1>
            <p class="sewa-subtitle">Isi data di bawah secara akurat untuk mengajukan permohonan sewa tenant di Pakuan Food Court.</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8 reveal-3d">

                @if(session('success'))
                    <div class="alert alert-success bg-success bg-opacity-10 border-success border-opacity-20 text-success-light p-4 rounded-4 mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-check-circle-fill fs-4" style="color: #34d399;"></i>
                            <div>
                                <h5 class="fw-bold mb-1" style="color:#34d399;">Pengajuan Berhasil!</h5>
                                <p class="mb-0 text-muted small">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger-light p-4 rounded-4 mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-exclamation-triangle-fill fs-4 text-danger mt-1"></i>
                            <div>
                                <h5 class="fw-bold mb-1 text-danger">Terdapat Kesalahan Pengisian:</h5>
                                <ul class="mb-0 text-muted small ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="form-card-3d">
                    <form action="{{ route('landing.store-proposal') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row g-4">
                            <!-- Nama Pengaju -->
                            <div class="col-md-6">
                                <label for="nama_pengaju" class="form-label-3d">Nama Lengkap Pengaju *</label>
                                <input type="text" name="nama_pengaju" id="nama_pengaju" class="form-input-3d" 
                                    placeholder="Masukkan nama lengkap Anda" value="{{ old('nama_pengaju') }}" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email_pengaju" class="form-label-3d">Alamat Email *</label>
                                <input type="email" name="email_pengaju" id="email_pengaju" class="form-input-3d" 
                                    placeholder="contoh@domain.com" value="{{ old('email_pengaju') }}" required>
                            </div>

                            <!-- No Whatsapp -->
                            <div class="col-md-6">
                                <label for="no_telepon" class="form-label-3d">Nomor WhatsApp (Aktif) *</label>
                                <input type="text" name="no_telepon" id="no_telepon" class="form-input-3d" 
                                    placeholder="Contoh: 081234567890" value="{{ old('no_telepon') }}" required>
                            </div>

                            <!-- Kategori Tenant -->
                            <div class="col-md-6">
                                <label for="jenis_usaha" class="form-label-3d">Pilih Kategori Tenant *</label>
                                <select name="jenis_usaha" id="jenis_usaha" class="form-input-3d" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($jenisTenants as $jenis)
                                        <option value="{{ $jenis->jenis_tenant }}" {{ old('jenis_usaha') == $jenis->jenis_tenant ? 'selected' : '' }}>
                                            Tenant {{ $jenis->jenis_tenant }} (Kode: {{ $jenis->kode_tenant }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Judul Proposal -->
                            <div class="col-12">
                                <label for="judul_proposal" class="form-label-3d">Nama Brand / Judul Proposal *</label>
                                <input type="text" name="judul_proposal" id="judul_proposal" class="form-input-3d" 
                                    placeholder="Contoh: Proposal Kemitraan Kopi Gayo" value="{{ old('judul_proposal') }}" required>
                            </div>

                            <!-- Deskripsi Usaha -->
                            <div class="col-12">
                                <label for="deskripsi_usaha" class="form-label-3d">Deskripsi Singkat Usaha *</label>
                                <textarea name="deskripsi_usaha" id="deskripsi_usaha" class="form-input-3d" rows="4" 
                                    placeholder="Jelaskan secara singkat jenis kuliner, target pasar, dan keunggulan brand Anda..." required>{{ old('deskripsi_usaha') }}</textarea>
                            </div>

                            <!-- Daftar Menu (Nama & Foto Berdampingan) -->
                            <div class="col-12">
                                <label class="form-label-3d">Daftar Menu Yang Dijual *</label>
                                <div id="menu-items-container">
                                    <div class="menu-item-row row g-3 align-items-center mb-3" style="background: rgba(255,255,255,0.02); border: 1px solid var(--border-light); border-radius: 12px; padding: 16px;">
                                        <div class="col-md-6">
                                            <label class="form-label-3d" style="font-size: 0.75rem;">Nama Menu *</label>
                                            <input type="text" name="menu_names[]" class="form-input-3d" placeholder="Contoh: Kopi Susu Aren" required>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label-3d" style="font-size: 0.75rem;">Foto Menu (Opsional)</label>
                                            <div class="file-input-wrapper" style="padding: 10px; background: rgba(0, 0, 0, 0.2);">
                                                <i class="bi bi-image" style="font-size: 1.2rem; margin-bottom: 2px; display: inline-block;"></i>
                                                <span class="small text-muted d-block text-white-50" style="font-size: 0.7rem; display: inline-block; margin-left: 5px;">Pilih Foto (.jpg, .png)</span>
                                                <input type="file" name="menu_photos[]" class="file-input-hidden" accept="image/*" onchange="showRowFilename(this)">
                                                <span class="file-selected-name" style="font-size: 0.75rem; margin-top: 2px; display: none;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-1 text-center">
                                            <button type="button" class="btn btn-outline-danger btn-sm rounded-3 mt-3 remove-menu-btn" onclick="removeMenuRow(this)" style="display: none; padding: 8px 12px;">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-start mt-2">
                                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="addMenuRow()" style="border-color: var(--primary-light); color: var(--primary-light); background: transparent;">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Menu
                                    </button>
                                </div>
                            </div>

                            <!-- Dokumen Penambah -->
                            <div class="col-12">
                                <label class="form-label-3d">Dokumen Penambah / Proposal (Opsional)</label>
                                <div class="file-input-wrapper">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    <span class="small text-muted d-block text-white-50">Upload Proposal/Dokumen (.pdf, .doc, .docx)</span>
                                    <span class="small text-muted d-block" style="font-size: 0.75rem">Maks: 10MB</span>
                                    <input type="file" name="file_proposal" class="file-input-hidden" accept=".pdf,.doc,.docx" onchange="showFilename(this, 'docName')">
                                    <span id="docName" class="file-selected-name"></span>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-5">
                            <button type="submit" class="btn-primary-3d">
                                <i class="bi bi-send-fill me-2"></i> Kirim Pengajuan Proposal
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    function showFilename(input, targetId) {
        const span = document.getElementById(targetId);
        if (input.files && input.files.length > 0) {
            span.textContent = "✓ " + input.files[0].name;
            span.style.display = "block";
        } else {
            span.textContent = "";
            span.style.display = "none";
        }
    }

    function showRowFilename(input) {
        const span = input.parentElement.querySelector('.file-selected-name');
        if (input.files && input.files.length > 0) {
            span.textContent = "✓ " + input.files[0].name;
            span.style.display = "block";
        } else {
            span.textContent = "";
            span.style.display = "none";
        }
    }

    function addMenuRow() {
        const container = document.getElementById('menu-items-container');
        const rows = container.getElementsByClassName('menu-item-row');
        
        const newRow = document.createElement('div');
        newRow.className = 'menu-item-row row g-3 align-items-center mb-3';
        newRow.style.cssText = 'background: rgba(255,255,255,0.02); border: 1px solid var(--border-light); border-radius: 12px; padding: 16px;';
        
        newRow.innerHTML = `
            <div class="col-md-6">
                <label class="form-label-3d" style="font-size: 0.75rem;">Nama Menu *</label>
                <input type="text" name="menu_names[]" class="form-input-3d" placeholder="Contoh: Kopi Susu Aren" required>
            </div>
            <div class="col-md-5">
                <label class="form-label-3d" style="font-size: 0.75rem;">Foto Menu (Opsional)</label>
                <div class="file-input-wrapper" style="padding: 10px; background: rgba(0, 0, 0, 0.2);">
                    <i class="bi bi-image" style="font-size: 1.2rem; margin-bottom: 2px; display: inline-block;"></i>
                    <span class="small text-muted d-block text-white-50" style="font-size: 0.7rem; display: inline-block; margin-left: 5px;">Pilih Foto (.jpg, .png)</span>
                    <input type="file" name="menu_photos[]" class="file-input-hidden" accept="image/*" onchange="showRowFilename(this)">
                    <span class="file-selected-name" style="font-size: 0.75rem; margin-top: 2px; display: none;"></span>
                </div>
            </div>
            <div class="col-md-1 text-center">
                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 mt-3 remove-menu-btn" onclick="removeMenuRow(this)" style="padding: 8px 12px;">
                    <i class="bi bi-trash-fill"></i>
                </button>
            </div>
        `;
        container.appendChild(newRow);
        updateRemoveButtons();
    }

    function removeMenuRow(button) {
        const row = button.closest('.menu-item-row');
        row.remove();
        updateRemoveButtons();
    }

    function updateRemoveButtons() {
        const container = document.getElementById('menu-items-container');
        const rows = container.getElementsByClassName('menu-item-row');
        const deleteButtons = container.getElementsByClassName('remove-menu-btn');
        
        if (rows.length <= 1) {
            if (deleteButtons[0]) deleteButtons[0].style.display = 'none';
        } else {
            for (let btn of deleteButtons) {
                btn.style.display = 'inline-block';
            }
        }
    }
</script>
@endsection
