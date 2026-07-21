@extends('layouts.admin')
@section('title', 'Buat Surat Keputusan (Tenant Keluar)')
@section('content')

<div class="page-header">
    <div>
        <h1>Buat Surat Keputusan</h1>
        <p>Proses pemberhentian tenant dan perhitungan piutang</p>
    </div>
    <a href="{{ route('admin.surat-keputusan.index') }}" class="btn-secondary">
        Kembali
    </a>
</div>

<div class="card-3d" style="max-width: 800px; margin: 0 auto;">
    <div style="padding: 28px;">
        <form action="{{ route('admin.surat-keputusan.store') }}" method="POST" id="skForm">
            @csrf

            <!-- Pilih Tenant -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 8px;">Pilih Tenant</label>
                <select name="tenant_masuk_id" id="tenant_masuk_id" class="input-3d" required onchange="getPiutang(this.value)">
                    <option value="" disabled selected>-- Pilih Tenant --</option>
                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->id }}">{{ $tenant->nama_tenant }} ({{ $tenant->kode_tenant }})</option>
                    @endforeach
                </select>
                @error('tenant_masuk_id')
                    <span style="color: #f87171; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Alasan Keluar -->
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 8px;">Alasan Keluar</label>
                <textarea name="alasan_keluar" rows="4" class="input-3d" required placeholder="Masukkan alasan tenant keluar..."></textarea>
                @error('alasan_keluar')
                    <span style="color: #f87171; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <!-- Nominal Piutang -->
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 8px;">Nominal Piutang (Rp)</label>
                <input type="number" name="nominal_piutang" id="nominal_piutang" class="input-3d" required readonly style="background: rgba(0,0,0,0.2);">
                <p style="font-size: 11px; color: var(--text-muted); margin-top: 6px;">*Nominal dihitung secara otomatis berdasarkan invoice yang belum lunas.</p>
                @error('nominal_piutang')
                    <span style="color: #f87171; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="glow-divider"></div>

            <!-- Tanda Tangan Digital -->
            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 8px;">Tanda Tangan Pengesahan</label>
                <div style="border: 1px dashed var(--border-main); background: var(--bg-surface); border-radius: 12px; padding: 10px;">
                    <canvas id="signature-pad" class="signature-pad" width="400" height="200" style="width: 100%; max-width: 400px; height: 200px; background: white; border-radius: 8px; cursor: crosshair; touch-action: none; display: block; margin: 0 auto;"></canvas>
                </div>
                <div style="text-align: center; margin-top: 10px;">
                    <button type="button" class="btn-secondary" style="font-size: 12px; padding: 6px 12px;" onclick="signaturePad.clear()">Hapus / Ulangi TTD</button>
                </div>
                <input type="hidden" name="ttd_admin_base64" id="ttd_admin_base64" required>
                @error('ttd_admin_base64')
                    <span style="color: #f87171; font-size: 12px; display: block; text-align: center;">Tanda tangan wajib diisi.</span>
                @enderror
            </div>

            <div style="text-align: right; margin-top: 30px;">
                <button type="button" class="btn-primary" onclick="submitForm()">
                    Simpan Surat Keputusan
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    // Initialize Signature Pad
    const canvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(canvas, {
        backgroundColor: 'rgb(255, 255, 255)',
        penColor: 'rgb(0, 0, 0)'
    });

    // Resize canvas correctly for high DPI displays
    function resizeCanvas() {
        const ratio =  Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        signaturePad.clear(); // otherwise signature is stretched
    }

    window.onresize = resizeCanvas;
    resizeCanvas();

    // Fetch Piutang AJAX
    function getPiutang(tenantId) {
        if(!tenantId) {
            document.getElementById('nominal_piutang').value = '';
            return;
        }

        fetch(`{{ url('admin/surat-keputusan/get-piutang') }}/${tenantId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('nominal_piutang').value = data.nominal_piutang;
            })
            .catch(error => {
                console.error('Error fetching piutang:', error);
                alert('Gagal mengambil data piutang.');
            });
    }

    // Submit form handler
    function submitForm() {
        if (signaturePad.isEmpty()) {
            alert('Mohon lengkapi tanda tangan digital.');
            return;
        }

        if (!document.getElementById('tenant_masuk_id').value) {
            alert('Pilih tenant terlebih dahulu.');
            return;
        }

        // Simpan base64 dari signature pad ke input hidden
        document.getElementById('ttd_admin_base64').value = signaturePad.toDataURL('image/png');
        
        // Submit form
        document.getElementById('skForm').submit();
    }
</script>

@endsection
