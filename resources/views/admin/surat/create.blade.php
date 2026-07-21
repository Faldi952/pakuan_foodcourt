@extends('layouts.admin')

@section('title', 'Editor Surat Baru')

@section('content')
<div class="page-header">
    <div>
        <h1>Buat Surat Baru</h1>
        <p>Editor pembuatan surat resmi secara digital</p>
    </div>
    <a href="{{ route('admin.surat.index') }}" class="btn-secondary">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
        Kembali ke Arsip
    </a>
</div>

<form action="{{ route('admin.surat.store') }}" method="POST" id="suratForm" onsubmit="return submitForm(event)">
    @csrf

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
        
        <!-- Sidebar Form: Metadata -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <div class="card-3d" style="padding: 24px;">
                <h3 style="font-size: 0.85rem; font-weight: 800; color: var(--text-main); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 24px; display: flex; items-center; gap: 8px;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: var(--accent);"></span>
                    Informasi Dasar
                </h3>

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <div>
                        <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Kategori Surat</label>
                        <select name="jenis_surat_id" class="input-3d" required>
                            <option value="">-- Pilih Master --</option>
                            @foreach($jenisSurats as $js)
                                <option value="{{ $js->id }}">{{ $js->nama_surat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Kaitkan ke Tenant (Opsional)</label>
                        <select name="tenant_masuk_id" id="tenant_masuk_id" class="input-3d" onchange="tenantChanged(this)">
                            <option value="">-- Tidak Dikaitkan (Manual) --</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}" data-nama="{{ $tenant->nama_tenant }}">{{ $tenant->nama_tenant }} ({{ $tenant->kode_tenant }})</option>
                            @endforeach
                        </select>
                        
                        <div style="margin-top: 12px; display: flex; flex-direction: column; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <input type="checkbox" name="tampilkan_piutang" id="tampilkan_piutang" value="1" style="accent-color: var(--accent); width: 16px; height: 16px; cursor: pointer;">
                                <label for="tampilkan_piutang" style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); cursor: pointer;">Tampilkan Sisa Piutang</label>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <input type="checkbox" name="tampilkan_ttd_tenant" id="tampilkan_ttd_tenant" value="1" style="accent-color: var(--accent); width: 16px; height: 16px; cursor: pointer;">
                                <label for="tampilkan_ttd_tenant" style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); cursor: pointer;">Sediakan TTD Tenant</label>
                            </div>
                        </div>
                        <div id="piutang_info" style="font-size: 0.7rem; font-weight: 800; color: var(--accent-light); margin-top: 8px; display: none;">Loading piutang...</div>
                    </div>

                    <div>
                        <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Nomor Surat (Otomatis)</label>
                        <input type="text" name="nomor_surat" class="input-3d" style="background: rgba(0,0,0,0.2); cursor: not-allowed; color: var(--text-muted);" value="{{ $nomorOtomatis }}" readonly>
                    </div>
                    <div>
                        <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" class="input-3d" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
            </div>
            
            <div class="card-3d" style="padding: 24px; background: linear-gradient(135deg, var(--accent), var(--accent-light)); border: none;">
                <h3 style="font-size: 0.85rem; font-weight: 800; color: white; margin-bottom: 8px;">Tips Penulisan</h3>
                <p style="font-size: 0.75rem; color: rgba(255,255,255,0.8); line-height: 1.6;">Gunakan bahasa yang formal dan pastikan opsi keterkaitan tenant dipilih jika surat ini berhubungan dengan piutang atau tagihan.</p>
            </div>
        </div>

        <!-- Main Form: Content -->
        <div style="grid-column: span 2;">
            <div class="card-3d" style="padding: 32px;">
                <div style="display: flex; flex-direction: column; gap: 24px;">
                    
                    <div style="border-bottom: 1px solid var(--border-main); padding-bottom: 24px;">
                        <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Penerima (Tujuan)</label>
                        <input type="text" name="tujuan" id="tujuan_input" style="width: 100%; background: transparent; border: none; outline: none; font-size: 1.5rem; font-weight: 900; color: var(--text-main); margin-top: 4px;" placeholder="Yth. Nama Tenant / Instansi" required>
                    </div>

                    <div>
                        <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Perihal Surat</label>
                        <input type="text" name="perihal" class="input-3d" placeholder="Contoh: Pemberitahuan Biaya Sewa Bulanan" required>
                    </div>

                    <div>
                        <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Badan Surat (Isi)</label>
                        <textarea name="isi_surat" rows="10" class="input-3d" style="line-height: 1.6;" placeholder="Tuliskan isi surat secara lengkap di sini..." required></textarea>
                    </div>
                    
                    <!-- TTD Digital -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
                        <div>
                            <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Tanda Tangan Manajemen</label>
                            <div style="border: 1px dashed var(--border-main); background: white; border-radius: 12px; padding: 10px; margin-bottom: 8px;">
                                <canvas id="signature-pad" style="width: 100%; height: 180px; background: white; border-radius: 8px; cursor: crosshair; touch-action: none; display: block;"></canvas>
                            </div>
                            <div style="text-align: right;">
                                <button type="button" class="btn-secondary" style="font-size: 0.75rem; padding: 6px 12px;" onclick="signaturePad.clear()">Hapus / Ulangi TTD</button>
                            </div>
                            <input type="hidden" name="ttd_digital_base64" id="ttd_digital_base64">
                        </div>

                        <div id="tenant_ttd_container" style="display: none;">
                            <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Tanda Tangan Tenant</label>
                            <div style="border: 1px dashed var(--border-main); background: white; border-radius: 12px; padding: 10px; margin-bottom: 8px;">
                                <canvas id="signature-pad-tenant" style="width: 100%; height: 180px; background: white; border-radius: 8px; cursor: crosshair; touch-action: none; display: block;"></canvas>
                            </div>
                            <div style="text-align: right;">
                                <button type="button" class="btn-secondary" style="font-size: 0.75rem; padding: 6px 12px;" onclick="signaturePadTenant.clear()">Hapus / Ulangi TTD</button>
                            </div>
                            <input type="hidden" name="ttd_tenant_base64" id="ttd_tenant_base64">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; margin-top: 16px;">
                        <div>
                            <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 8px;">Nama Penanda Tangan (Manajemen)</label>
                            <input type="text" name="ttd_nama" class="input-3d" value="Bpk. Management FoodCourt" required>
                        </div>
                        <div style="display: flex; align-items: flex-end;">
                            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 14px;">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                Finalisasi & Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    const canvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgb(255, 255, 255)',
        penColor: 'rgb(0, 0, 0)'
    });

    const canvasTenant = document.getElementById('signature-pad-tenant');
    const signaturePadTenant = new SignaturePad(canvasTenant, {
        backgroundColor: 'rgb(255, 255, 255)',
        penColor: 'rgb(0, 0, 0)'
    });

    function resizeCanvas() {
        const ratio =  Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        signaturePad.clear();

        canvasTenant.width = canvasTenant.offsetWidth * ratio;
        canvasTenant.height = canvasTenant.offsetHeight * ratio;
        canvasTenant.getContext("2d").scale(ratio, ratio);
        signaturePadTenant.clear();
    }
    window.onresize = resizeCanvas;
    // Call resize slightly later to ensure display is correct
    setTimeout(resizeCanvas, 100);

    const checkboxTtdTenant = document.getElementById('tampilkan_ttd_tenant');
    const containerTtdTenant = document.getElementById('tenant_ttd_container');
    
    checkboxTtdTenant.addEventListener('change', function() {
        if (this.checked) {
            containerTtdTenant.style.display = 'block';
            resizeCanvas(); // Re-resize to fix canvas dimensions when shown
        } else {
            containerTtdTenant.style.display = 'none';
        }
    });

    function tenantChanged(select) {
        const selectedOption = select.options[select.selectedIndex];
        const tujuanInput = document.getElementById('tujuan_input');
        const piutangInfo = document.getElementById('piutang_info');
        
        if (select.value) {
            tujuanInput.value = 'Yth. Pimpinan ' + selectedOption.getAttribute('data-nama');
            
            piutangInfo.style.display = 'block';
            piutangInfo.innerText = 'Menghitung piutang...';
            fetch(`{{ url('admin/surat-keputusan/get-piutang') }}/${select.value}`)
                .then(r => r.json())
                .then(data => {
                    let rp = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(data.nominal_piutang);
                    piutangInfo.innerText = 'Info: Sisa Piutang ' + rp;
                })
                .catch(e => piutangInfo.innerText = 'Gagal memuat info piutang');
        } else {
            tujuanInput.value = '';
            piutangInfo.style.display = 'none';
        }
    }

    function submitForm(e) {
        if (!signaturePad.isEmpty()) {
            document.getElementById('ttd_digital_base64').value = signaturePad.toDataURL('image/png');
        }
        if (checkboxTtdTenant.checked && !signaturePadTenant.isEmpty()) {
            document.getElementById('ttd_tenant_base64').value = signaturePadTenant.toDataURL('image/png');
        }
        return true;
    }
</script>
@endsection
