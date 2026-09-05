@extends('landing.layout')
@section('title', 'Form Pengisian Menu Tenant - Pakuan Food Court')

@section('content')
<style>
    .submit-page-wrap {
        padding: 40px 15px 90px;
        min-height: 80vh;
        max-width: 900px;
        margin: 0 auto;
    }
    .submit-card {
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }
    .step-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        background: rgba(107, 254, 156, 0.15);
        color: #6bfe9c;
        border: 1px solid rgba(107, 254, 156, 0.3);
        margin-bottom: 8px;
    }
    .form-label-custom {
        font-size: 0.82rem;
        font-weight: 700;
        color: #e2e8f0;
        margin-bottom: 6px;
        display: block;
    }
    .form-control-custom, .form-select-custom {
        width: 100%;
        background: rgba(10, 15, 30, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        padding: 10px 14px;
        color: #fff;
        font-size: 0.88rem;
        transition: all 0.25s ease;
        outline: none;
    }
    .form-control-custom:focus, .form-select-custom:focus {
        border-color: #6bfe9c;
        box-shadow: 0 0 0 3px rgba(107, 254, 156, 0.2);
        background: rgba(10, 15, 30, 0.9);
    }
    .form-select-custom option {
        background: #0f172a;
        color: #fff;
    }
    .menu-item-box {
        background: rgba(30, 41, 59, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 16px;
        position: relative;
        transition: all 0.25s ease;
    }
    .menu-item-box:hover {
        border-color: rgba(107, 254, 156, 0.3);
        background: rgba(30, 41, 59, 0.65);
    }
    .variant-item-box {
        display: grid;
        grid-template-columns: 1fr 140px auto;
        gap: 8px;
        align-items: center;
        background: rgba(15, 23, 42, 0.6);
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 8px;
    }
    .btn-action-remove {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 0.8rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .btn-action-remove:hover {
        background: #ef4444;
        color: #fff;
    }
    .btn-action-add {
        background: rgba(107, 254, 156, 0.12);
        color: #6bfe9c;
        border: 1px solid rgba(107, 254, 156, 0.3);
        border-radius: 10px;
        padding: 6px 14px;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .btn-action-add:hover {
        background: #6bfe9c;
        color: #0f172a;
    }
    .btn-submit-main {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        font-weight: 800;
        font-size: 1rem;
        padding: 14px 30px;
        border-radius: 14px;
        border: none;
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.35);
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
    }
    .btn-submit-main:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(16, 185, 129, 0.5);
    }
    @media (max-width: 576px) {
        .submit-card { padding: 20px 14px; }
        .menu-item-box { padding: 14px 12px; }
        .variant-item-box {
            grid-template-columns: 1fr 100px auto;
            gap: 6px;
            padding: 8px 10px;
        }
    }
</style>

<div class="submit-page-wrap">
    <div class="text-center mb-4">
        <span class="step-badge">
            <i class="bi bi-pencil-square"></i> Portal Mandiri Mitra Tenant
        </span>
        <h1 style="font-size: clamp(1.6rem, 4vw, 2.3rem); font-weight: 800; color: #fff; margin-bottom: 8px;">
            Lengkapi & Perbarui Data Menu
        </h1>
        <p style="color: #94a3b8; font-size: 0.9rem; max-width: 600px; margin: 0 auto;">
            Pilih nama tenant Anda untuk memuat menu yang sudah terdaftar. Anda dapat memperbaiki nama, harga, varian rasa, atau menambah hidangan baru. Menu yang dikirim akan diverifikasi oleh admin sebelum tayang.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-4" style="border-radius: 14px; background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5;">
            <div class="d-flex align-items-center gap-2 mb-1 fw-bold">
                <i class="bi bi-exclamation-triangle-fill"></i> Ada kolom yang belum lengkap:
            </div>
            <ul class="mb-0 ps-3 font-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="submit-card">
        <form method="POST" action="{{ route('pengajuan-menu.store') }}" enctype="multipart/form-data" id="formPengajuan">
            @csrf

            {{-- 1. PILIH TENANT --}}
            <div class="mb-4 pb-4" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label-custom fs-6 text-warning">
                        <i class="bi bi-shop me-1"></i> Langkah 1: Pilih Nama Tenant Anda
                    </label>
                    <span id="loading-spinner" class="spinner-border spinner-border-sm text-success d-none" role="status"></span>
                </div>
                
                <select name="tenant_masuk_id" id="tenantSelector" class="form-select-custom" required>
                    <option value="">-- Ketik / Pilih Nama Tenant Anda --</option>
                    @foreach($tenants as $t)
                        <option value="{{ $t->id }}">
                            {{ $t->nama_tenant }} (Kode: {{ $t->kode_tenant }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted d-block mt-1">
                    *Pilih gerai Anda, maka menu yang sudah ada akan otomatis muncul di bawah.
                </small>

                {{-- Banner Info Tenant yang Terpilih --}}
                <div id="tenant-preview-box" class="mt-3 p-3 rounded-3 d-none" style="background: rgba(16, 185, 129, 0.08); border: 1px dashed rgba(16, 185, 129, 0.3);">
                    <div class="d-flex align-items-center gap-3">
                        <div id="tenant-foto-preview" style="width: 54px; height: 54px; border-radius: 12px; background: #1e293b; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-shop text-muted fs-4"></i>
                        </div>
                        <div>
                            <h4 id="preview-nama-tenant" class="mb-0 fw-bold text-white fs-6"></h4>
                            <p id="preview-pemilik" class="mb-0 text-muted" style="font-size: 0.8rem;"></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. INFORMASI PENGAJU & FOTO TENANT --}}
            <div class="mb-4 pb-4" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                <label class="form-label-custom fs-6 text-info mb-3">
                    <i class="bi bi-person-badge me-1"></i> Langkah 2: Data Pengisi & Foto Gerai (Opsional)
                </label>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-custom">Nama Pengisi / Penanggung Jawab</label>
                        <input type="text" name="nama_pengaju" class="form-control-custom" placeholder="Nama Anda (Pemilik/Kasir/Koki)">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">No. WhatsApp yang Bisa Dihubungi</label>
                        <input type="text" name="no_whatsapp" class="form-control-custom" placeholder="Contoh: 081234567890">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Perbarui Foto Banner Tenant / Gerai (Opsional)</label>
                        <input type="file" name="foto_tenant" accept="image/*" class="form-control-custom">
                        <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengganti foto banner gerai.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom">Catatan Tambahan untuk Admin</label>
                        <input type="text" name="catatan_tenant" class="form-control-custom" placeholder="Misal: Foto menu mie ayam baru, menu lama diganti...">
                    </div>
                </div>
            </div>

            {{-- 3. DAFTAR MENU & VARIAN --}}
            <div class="mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <label class="form-label-custom fs-6 text-success mb-0">
                            <i class="bi bi-journal-text me-1"></i> Langkah 3: Susun Daftar Menu & Varian
                        </label>
                        <p class="text-muted mb-0" style="font-size: 0.78rem;">
                            Periksa menu di bawah. Hapus menu yang sudah tidak ada, edit harga/nama, atau klik tombol tambah untuk menu baru.
                        </p>
                    </div>
                    <button type="button" id="btn-add-menu" class="btn-action-add">
                        <i class="bi bi-plus-circle-fill"></i> + Tambah Menu Baru
                    </button>
                </div>

                <div id="menus-container">
                    {{-- Container Menu Dinamis Diisi oleh JS --}}
                </div>
            </div>

            {{-- TOMBOL SUBMIT --}}
            <div class="pt-3">
                <button type="submit" class="btn-submit-main">
                    <i class="bi bi-send-check-fill fs-5"></i> Kirim Pengajuan Menu untuk Direview Admin
                </button>
                <p class="text-center text-muted mt-2" style="font-size: 0.78rem;">
                    *Menu tidak akan langsung aktif di website sebelum disetujui oleh admin pengelola.
                </p>
            </div>
        </form>
    </div>
</div>

<script>
    const jenisMenus = {!! json_encode($jenisMenus) !!};
    let jenisOptionsHtml = '<option value="">-- Pilih Jenis --</option>';
    jenisMenus.forEach(j => {
        jenisOptionsHtml += `<option value="${j.jenis_menu}">${j.jenis_menu}</option>`;
    });

    let menuIndexCounter = 0;
    const menusContainer = document.getElementById('menus-container');
    const tenantSelector = document.getElementById('tenantSelector');
    const loadingSpinner = document.getElementById('loading-spinner');
    const tenantPreviewBox = document.getElementById('tenant-preview-box');

    // Live search / load menu saat tenant dipilih
    tenantSelector.addEventListener('change', function() {
        const tenantId = this.value;
        if (!tenantId) {
            tenantPreviewBox.classList.add('d-none');
            menusContainer.innerHTML = '<div class="text-center py-5 text-muted"><i class="bi bi-arrow-up-circle fs-3 d-block mb-2"></i>Pilih tenant di atas untuk mulai menyusun menu.</div>';
            return;
        }

        loadingSpinner.classList.remove('d-none');
        menusContainer.innerHTML = '<div class="text-center py-5 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Memuat daftar menu tenant...</div>';

        fetch(`/pengajuan-menu/data-tenant/${tenantId}`)
            .then(res => res.json())
            .then(data => {
                loadingSpinner.classList.add('d-none');
                if (data.success) {
                    // Update preview tenant
                    tenantPreviewBox.classList.remove('d-none');
                    document.getElementById('preview-nama-tenant').textContent = data.tenant.nama_tenant + ' (' + data.tenant.kode_tenant + ')';
                    document.getElementById('preview-pemilik').textContent = 'Pemilik: ' + (data.tenant.nama_pemilik || '-');
                    
                    const fotoContainer = document.getElementById('tenant-foto-preview');
                    if (data.tenant.foto_tenant_url) {
                        fotoContainer.innerHTML = `<img src="${data.tenant.foto_tenant_url}" style="width:100%;height:100%;object-fit:cover">`;
                    } else {
                        fotoContainer.innerHTML = `<i class="bi bi-shop text-muted fs-4"></i>`;
                    }

                    // Render menu
                    menusContainer.innerHTML = '';
                    menuIndexCounter = 0;

                    if (data.menus.length > 0) {
                        data.menus.forEach(m => {
                            renderMenuCard(m);
                        });
                    } else {
                        // Jika belum ada menu sama sekali, sediakan 1 card kosong
                        renderMenuCard();
                    }
                }
            })
            .catch(err => {
                loadingSpinner.classList.add('d-none');
                menusContainer.innerHTML = '<div class="text-center py-4 text-danger">Gagal memuat menu. Silakan coba lagi.</div>';
            });
    });

    // Tambah menu baru
    document.getElementById('btn-add-menu').addEventListener('click', () => {
        renderMenuCard();
    });

    function renderMenuCard(initialData = null) {
        const mIdx = menuIndexCounter++;
        const card = document.createElement('div');
        card.className = 'menu-item-box';
        card.id = `menu-card-${mIdx}`;

        const namaVal = initialData ? (initialData.nama_menu || '') : '';
        const hargaVal = initialData ? (initialData.harga_menu || '') : '';
        const jenisVal = initialData ? (initialData.jenis_menu || '') : '';
        const kategoriVal = initialData ? (initialData.kategori_menu || '') : '';
        const existingFotoPath = initialData ? (initialData.foto_path || '') : '';
        const existingFotoUrl = initialData ? (initialData.foto_url || '') : '';

        let jenisSelectedOptions = '<option value="">-- Pilih Jenis --</option>';
        jenisMenus.forEach(j => {
            const isSel = (jenisVal.toLowerCase() === j.jenis_menu.toLowerCase()) ? 'selected' : '';
            jenisSelectedOptions += `<option value="${j.jenis_menu}" ${isSel}>${j.jenis_menu}</option>`;
        });

        card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success bg-opacity-25 text-success font-monospace">#${mIdx + 1}</span>
                    <span class="fw-bold text-white fs-6">Data Menu</span>
                </div>
                <button type="button" onclick="this.closest('.menu-item-box').remove()" class="btn-action-remove" title="Hapus menu ini dari daftar">
                    <i class="bi bi-trash3-fill"></i> Hapus Menu Ini
                </button>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label-custom">Nama Menu Utama <span class="text-danger">*</span></label>
                    <input type="text" name="nama_menu[${mIdx}]" value="${namaVal}" class="form-control-custom" placeholder="Contoh: Mie Yamin, Roti Bakar, Es Teh" required>
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label-custom">Harga Dasar (Rp)</label>
                    <input type="number" name="harga_menu[${mIdx}]" value="${hargaVal}" class="form-control-custom" placeholder="0 jika ada varian">
                </div>
                <div class="col-md-3 col-6">
                    <label class="form-label-custom">Jenis Menu</label>
                    <select name="jenis_menu[${mIdx}]" class="form-select-custom">
                        ${jenisSelectedOptions}
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Kategori / Keterangan Singkat</label>
                    <input type="text" name="kategori_menu[${mIdx}]" value="${kategoriVal}" class="form-control-custom" placeholder="Misal: Makanan Berat / Minuman Segar">
                </div>
                <div class="col-md-6">
                    <label class="form-label-custom">Foto Menu</label>
                    <input type="file" name="foto_menu[${mIdx}]" accept="image/*" class="form-control-custom">
                    <input type="hidden" name="existing_foto_menu[${mIdx}]" value="${existingFotoPath}">
                    ${existingFotoUrl ? `
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <img src="${existingFotoUrl}" style="width:36px;height:36px;border-radius:6px;object-fit:cover">
                            <span class="text-muted" style="font-size:0.75rem;">Foto sudah ada. Upload baru jika ingin mengganti.</span>
                        </div>
                    ` : ''}
                </div>
            </div>

            {{-- VARIAN RASA / PORSI --}}
            <div class="mt-3 pt-3" style="border-top: 1px dashed rgba(255,255,255,0.1);">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <span class="fw-bold text-success" style="font-size: 0.82rem;">
                            <i class="bi bi-diagram-3-fill me-1"></i> Varian Rasa / Pilihan Porsi (Opsional)
                        </span>
                        <p class="text-muted mb-0" style="font-size: 0.72rem;">(Misal: Porsi Jumbo, Rasa Keju, Cokelat, Baso, dll)</p>
                    </div>
                    <button type="button" onclick="addVariantToMenu(${mIdx})" class="btn-action-add" style="padding: 4px 10px; font-size: 0.75rem;">
                        <i class="bi bi-plus-circle"></i> Tambah Varian
                    </button>
                </div>

                <div id="variant-wrapper-${mIdx}">
                    <!-- Baris Varian Append di sini -->
                </div>
            </div>
        `;

        menusContainer.appendChild(card);

        // Jika initial data ada variants, render variannya
        if (initialData && initialData.variants && initialData.variants.length > 0) {
            initialData.variants.forEach(v => {
                addVariantToMenu(mIdx, v.nama_varian, v.harga);
            });
        }
    }

    window.addVariantToMenu = function(mIdx, defaultNama = '', defaultHarga = '') {
        const wrapper = document.getElementById(`variant-wrapper-${mIdx}`);
        if (!wrapper) return;

        const vRow = document.createElement('div');
        vRow.className = 'variant-item-box';
        vRow.innerHTML = `
            <div>
                <input type="text" name="varian_nama[${mIdx}][]" value="${defaultNama}" class="form-control-custom" style="padding: 6px 10px; font-size: 0.82rem;" placeholder="Pilihan (Cokelat, Keju, Baso, Pangsit)" required>
            </div>
            <div style="position: relative;">
                <span style="position: absolute; left: 8px; top: 7px; font-size: 0.75rem; color: #94a3b8;">Rp</span>
                <input type="number" name="varian_harga[${mIdx}][]" value="${defaultHarga}" class="form-control-custom" style="padding: 6px 6px 6px 28px; font-size: 0.82rem;" placeholder="Harga" required>
            </div>
            <button type="button" onclick="this.closest('.variant-item-box').remove()" class="btn-action-remove" style="padding: 4px 8px; height: 32px;" title="Hapus varian">&times;</button>
        `;
        wrapper.appendChild(vRow);
    };

    // State awal: Tampilkan pesan default
    menusContainer.innerHTML = '<div class="text-center py-5 text-muted"><i class="bi bi-arrow-up-circle fs-3 d-block mb-2"></i>Silakan pilih nama tenant di atas untuk memuat menu.</div>';
</script>
@endsection
