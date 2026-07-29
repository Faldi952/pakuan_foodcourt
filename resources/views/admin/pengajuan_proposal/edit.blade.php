@extends('layouts.admin')

@section('title', 'Edit Proposal Ke Keuangan')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Proposal Ke Keuangan</h1>
        <p>Ubah data pengajuan proposal dan perbarui tanda tangan digital jika diperlukan.</p>
    </div>
    <a href="{{ route('admin.pengajuan-proposal.index') }}" class="btn-secondary">Kembali</a>
</div>

<style>
    .grid-responsive {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media (max-width: 768px) {
        .grid-responsive {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }
    .sig-display-container {
        text-align: center;
        background: #fff;
        border-radius: 8px;
        padding: 10px;
        border: 1px solid rgba(0,0,0,0.15);
    }
</style>

<div class="card-3d" style="padding: 24px;">
    <form action="{{ route('admin.pengajuan-proposal.update', $pengajuanProposal->id) }}" method="POST" id="proposalForm">
        @csrf
        @method('PUT')
        
        <!-- Tanda Tangan DRAFT, ADJS, DCS -->
        <div class="grid-responsive" style="margin-bottom: 24px;">
            <!-- DRAFT Signature -->
            <div style="border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02);">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Reviewed By (DRAFT)</label>
                <input type="text" name="reviewed_by_draft" class="input-3d" style="margin-bottom: 8px;" value="{{ $pengajuanProposal->reviewed_by_draft }}" placeholder="Nama Pemeriksa">
                
                <!-- Display existing signature or canvas -->
                <div id="sig_draft_display" style="{{ $pengajuanProposal->signature_draft ? '' : 'display:none;' }}">
                    <div class="sig-display-container">
                        <img src="{{ $pengajuanProposal->signature_draft }}" style="max-height: 110px; max-width: 100%; display:block; margin: 0 auto;">
                    </div>
                    <button type="button" class="btn-secondary" style="padding: 4px 10px; font-size: 0.7rem; margin-top: 6px; display:block;" onclick="resetSignatureSlot('draft')">Ubah Tanda Tangan</button>
                </div>
                
                <div id="sig_draft_canvas_wrapper" style="{{ $pengajuanProposal->signature_draft ? 'display:none;' : '' }}">
                    <div style="background:#fff; border-radius: 8px; padding: 4px; display:inline-block; border: 1px solid rgba(0,0,0,0.15); width:100%; box-sizing:border-box;">
                        <canvas id="canvas_draft" width="220" height="110" style="background:#fff; border-radius:6px; cursor:crosshair; display:block; width:100%; height:110px; touch-action:none;"></canvas>
                    </div>
                    <button type="button" class="btn-secondary" style="padding: 4px 10px; font-size: 0.7rem; margin-top: 6px; display:block;" onclick="clearSignature('canvas_draft', 'signature_draft')">Hapus Coretan</button>
                </div>
                <input type="hidden" name="signature_draft" id="signature_draft" value="{{ $pengajuanProposal->signature_draft }}">
            </div>

            <!-- ADJS Signature -->
            <div style="border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02);">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Reviewed By (ADJS)</label>
                <input type="text" name="reviewed_by_adjs" class="input-3d" style="margin-bottom: 8px;" value="{{ $pengajuanProposal->reviewed_by_adjs }}" placeholder="Nama Pemeriksa">
                
                <div id="sig_adjs_display" style="{{ $pengajuanProposal->signature_adjs ? '' : 'display:none;' }}">
                    <div class="sig-display-container">
                        <img src="{{ $pengajuanProposal->signature_adjs }}" style="max-height: 110px; max-width: 100%; display:block; margin: 0 auto;">
                    </div>
                    <button type="button" class="btn-secondary" style="padding: 4px 10px; font-size: 0.7rem; margin-top: 6px; display:block;" onclick="resetSignatureSlot('adjs')">Ubah Tanda Tangan</button>
                </div>
                
                <div id="sig_adjs_canvas_wrapper" style="{{ $pengajuanProposal->signature_adjs ? 'display:none;' : '' }}">
                    <div style="background:#fff; border-radius: 8px; padding: 4px; display:inline-block; border: 1px solid rgba(0,0,0,0.15); width:100%; box-sizing:border-box;">
                        <canvas id="canvas_adjs" width="220" height="110" style="background:#fff; border-radius:6px; cursor:crosshair; display:block; width:100%; height:110px; touch-action:none;"></canvas>
                    </div>
                    <button type="button" class="btn-secondary" style="padding: 4px 10px; font-size: 0.7rem; margin-top: 6px; display:block;" onclick="clearSignature('canvas_adjs', 'signature_adjs')">Hapus Coretan</button>
                </div>
                <input type="hidden" name="signature_adjs" id="signature_adjs" value="{{ $pengajuanProposal->signature_adjs }}">
            </div>

            <!-- DCS Signature -->
            <div style="border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02);">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Reviewed By (DCS)</label>
                <input type="text" name="reviewed_by_dcs" class="input-3d" style="margin-bottom: 8px;" value="{{ $pengajuanProposal->reviewed_by_dcs }}" placeholder="Nama Pemeriksa">
                
                <div id="sig_dcs_display" style="{{ $pengajuanProposal->signature_dcs ? '' : 'display:none;' }}">
                    <div class="sig-display-container">
                        <img src="{{ $pengajuanProposal->signature_dcs }}" style="max-height: 110px; max-width: 100%; display:block; margin: 0 auto;">
                    </div>
                    <button type="button" class="btn-secondary" style="padding: 4px 10px; font-size: 0.7rem; margin-top: 6px; display:block;" onclick="resetSignatureSlot('dcs')">Ubah Tanda Tangan</button>
                </div>
                
                <div id="sig_dcs_canvas_wrapper" style="{{ $pengajuanProposal->signature_dcs ? 'display:none;' : '' }}">
                    <div style="background:#fff; border-radius: 8px; padding: 4px; display:inline-block; border: 1px solid rgba(0,0,0,0.15); width:100%; box-sizing:border-box;">
                        <canvas id="canvas_dcs" width="220" height="110" style="background:#fff; border-radius:6px; cursor:crosshair; display:block; width:100%; height:110px; touch-action:none;"></canvas>
                    </div>
                    <button type="button" class="btn-secondary" style="padding: 4px 10px; font-size: 0.7rem; margin-top: 6px; display:block;" onclick="clearSignature('canvas_dcs', 'signature_dcs')">Hapus Coretan</button>
                </div>
                <input type="hidden" name="signature_dcs" id="signature_dcs" value="{{ $pengajuanProposal->signature_dcs }}">
            </div>
        </div>

        <!-- Section TTD Reviewer Khusus (Bisa berapa saja) -->
        <div style="margin-bottom: 24px; border: 1px solid rgba(255, 255, 255, 0.08); padding: 16px; border-radius: 12px; background: rgba(255, 255, 255, 0.01);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap:wrap; gap: 10px;">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">Tanda Tangan Reviewed By Lainnya (Bisa Tambah Banyak TTD)</label>
                <button type="button" class="btn-primary" style="padding: 6px 12px; font-size: 0.75rem;" onclick="addReviewerSignaturePad()">+ Tambah TTD Reviewer</button>
            </div>
            <div id="reviewer-signatures-list" class="grid-responsive" style="gap: 16px; margin-bottom: 0;">
                <!-- Existing dynamic signatures -->
                @if(is_array($pengajuanProposal->reviewed_signatures))
                    @foreach($pengajuanProposal->reviewed_signatures as $idx => $sig)
                        @if(isset($sig['signature']))
                        <div class="existing-rev-sig" style="border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02); position:relative;">
                            <label style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Nama Reviewer #{{ $idx + 1 }}</label>
                            <input type="text" name="reviewed_signatures[{{ $idx }}][name]" class="input-3d" style="margin-bottom: 8px;" value="{{ $sig['name'] ?? '' }}" placeholder="Nama Reviewer">
                            <div class="sig-display-container">
                                <img src="{{ $sig['signature'] }}" style="max-height: 110px; max-width: 100%; display:block; margin: 0 auto;">
                            </div>
                            <input type="hidden" name="reviewed_signatures[{{ $idx }}][signature]" value="{{ $sig['signature'] }}">
                            <div style="display:flex; gap:8px; margin-top:8px;">
                                <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem; color:#ef4444;" onclick="this.closest('.existing-rev-sig').remove()">Hapus TTD</button>
                            </div>
                        </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Detail Drafter, Section, Date -->
        <div class="grid-responsive">
            <div>
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Drafter *</label>
                <input type="text" name="drafter" class="input-3d" value="{{ $pengajuanProposal->drafter }}" required>
            </div>
            <div>
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Section *</label>
                <input type="text" name="section" class="input-3d" value="{{ $pengajuanProposal->section }}" required>
            </div>
            <div>
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Date *</label>
                <input type="date" name="date" class="input-3d" value="{{ $pengajuanProposal->date }}" required>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">SUBJECT *</label>
            <input type="text" name="subject" class="input-3d" value="{{ $pengajuanProposal->subject }}" required>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Latar Belakang</label>
            <textarea name="latar_belakang" class="input-3d" rows="4">{{ $pengajuanProposal->latar_belakang }}</textarea>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Tujuan</label>
            <textarea name="tujuan" class="input-3d" rows="4">{{ $pengajuanProposal->tujuan }}</textarea>
        </div>

        <div style="margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">Detail Barang</label>
                <button type="button" class="btn-primary" style="padding: 6px 12px; font-size: 0.75rem;" onclick="addRow()">+ Tambah Barang</button>
            </div>
            <div style="overflow-x:auto;">
                <table class="table-3d" id="itemsTable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Barang</th>
                            <th style="width: 100px;">Jumlah</th>
                            <th style="width: 150px;">Harga Satuan</th>
                            <th>Keterangan</th>
                            <th style="width: 50px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengajuanProposal->items as $idx => $item)
                        <tr>
                            <td class="row-number">{{ $idx + 1 }}</td>
                            <td><input type="text" name="items[{{ $idx }}][nama_barang]" class="input-3d" value="{{ $item->nama_barang }}" required></td>
                            <td><input type="number" name="items[{{ $idx }}][jumlah]" class="input-3d" value="{{ $item->jumlah }}" required></td>
                            <td><input type="number" name="items[{{ $idx }}][harga_satuan]" class="input-3d" step="0.01" value="{{ $item->harga_satuan }}" required></td>
                            <td><input type="text" name="items[{{ $idx }}][keterangan]" class="input-3d" value="{{ $item->keterangan }}"></td>
                            <td><button type="button" class="icon-btn icon-btn-red" onclick="removeRow(this)"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Effective Periode</label>
            <input type="text" name="effective_periode" class="input-3d" value="{{ $pengajuanProposal->effective_periode }}" style="margin-bottom: 16px;">

            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Foto Lampiran (Kerusakan / Barang) - Opsional</label>
            <input type="file" id="attachment_file_input" class="input-3d" accept="image/*" onchange="previewAttachment(this)">
            <input type="hidden" name="photo_attachment" id="photo_attachment" value="{{ $pengajuanProposal->photo_attachment }}">
            
            <div id="attachment_preview_container" style="margin-top: 10px; {{ $pengajuanProposal->photo_attachment ? '' : 'display: none;' }}">
                <img id="attachment_preview" src="{{ $pengajuanProposal->photo_attachment ?? '' }}" style="max-width: 300px; max-height: 200px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); display: block; margin-bottom: 5px;">
                <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem; color: #ef4444;" onclick="removeAttachment()">Hapus Foto</button>
            </div>
        </div>

        <div style="text-align: right;">
            <button type="submit" class="btn-primary">Update Proposal</button>
        </div>
    </form>
</div>

<script>
    // Penanganan Tanda Tangan Canvas
    function clearSignature(canvasId, inputId) {
        const canvas = document.getElementById(canvasId);
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        document.getElementById(inputId).value = '';
    }

    function resetSignatureSlot(type) {
        document.getElementById(`sig_${type}_display`).style.display = 'none';
        document.getElementById(`sig_${type}_canvas_wrapper`).style.display = 'block';
        document.getElementById(`signature_${type}`).value = '';
        initSignaturePad(`canvas_${type}`, `signature_${type}`);
    }

    function initSignaturePad(canvasId, inputId) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let drawing = false;

        ctx.strokeStyle = '#000000';
        ctx.lineWidth = 3;
        ctx.lineCap = 'round';

        function getPos(e) {
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;

            return {
                x: (clientX - rect.left) * scaleX,
                y: (clientY - rect.top) * scaleY
            };
        }

        function startDraw(e) {
            drawing = true;
            const pos = getPos(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            e.preventDefault();
        }

        function draw(e) {
            if (!drawing) return;
            const pos = getPos(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.stroke();
            e.preventDefault();
        }

        function stopDraw() {
            if (!drawing) return;
            drawing = false;
            document.getElementById(inputId).value = canvas.toDataURL('image/png');
        }

        canvas.addEventListener('mousedown', startDraw);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDraw);
        canvas.addEventListener('mouseleave', stopDraw);

        canvas.addEventListener('touchstart', startDraw, { passive: false });
        canvas.addEventListener('touchmove', draw, { passive: false });
        canvas.addEventListener('touchend', stopDraw);
    }

    window.addEventListener('DOMContentLoaded', () => {
        // Hanya inisialisasi signature pad yang aktif (yang wrapper canvas-nya terlihat)
        if (document.getElementById('sig_draft_canvas_wrapper').style.display !== 'none') {
            initSignaturePad('canvas_draft', 'signature_draft');
        }
        if (document.getElementById('sig_adjs_canvas_wrapper').style.display !== 'none') {
            initSignaturePad('canvas_adjs', 'signature_adjs');
        }
        if (document.getElementById('sig_dcs_canvas_wrapper').style.display !== 'none') {
            initSignaturePad('canvas_dcs', 'signature_dcs');
        }
    });

    let revSigIdx = {{ is_array($pengajuanProposal->reviewed_signatures) ? count($pengajuanProposal->reviewed_signatures) : 0 }};
    function addReviewerSignaturePad() {
        const container = document.getElementById('reviewer-signatures-list');
        const div = document.createElement('div');
        div.className = 'new-rev-sig';
        div.style.cssText = "border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02); position:relative;";
        const canvasId = `canvas_rev_${revSigIdx}`;
        const inputId = `input_rev_${revSigIdx}`;
        
        div.innerHTML = `
            <label style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Nama Reviewer Baru #${revSigIdx + 1}</label>
            <input type="text" name="reviewed_signatures[${revSigIdx}][name]" class="input-3d" style="margin-bottom: 8px;" placeholder="Nama Reviewer">
            <div style="background:#fff; border-radius: 8px; padding: 4px; display:inline-block; border: 1px solid rgba(0,0,0,0.15); width:100%; box-sizing:border-box;">
                <canvas id="${canvasId}" width="220" height="110" style="background:#fff; border-radius:6px; cursor:crosshair; display:block; width:100%; height:110px; touch-action:none;"></canvas>
            </div>
            <input type="hidden" name="reviewed_signatures[${revSigIdx}][signature]" id="${inputId}">
            <div style="display:flex; gap:8px; margin-top:8px;">
                <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem;" onclick="clearSignature('${canvasId}', '${inputId}')">Hapus TTD</button>
                <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem; color:#ef4444;" onclick="this.closest('div').remove()">Hapus Slot</button>
            </div>
        `;
        container.appendChild(div);
        initSignaturePad(canvasId, inputId);
        revSigIdx++;
    }

    // Detail barang
    let rowIdx = {{ $pengajuanProposal->items->count() }};
    function addRow() {
        const tbody = document.querySelector('#itemsTable tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="row-number">${rowIdx + 1}</td>
            <td><input type="text" name="items[${rowIdx}][nama_barang]" class="input-3d" required></td>
            <td><input type="number" name="items[${rowIdx}][jumlah]" class="input-3d" required></td>
            <td><input type="number" name="items[${rowIdx}][harga_satuan]" class="input-3d" step="0.01" required></td>
            <td><input type="text" name="items[${rowIdx}][keterangan]" class="input-3d"></td>
            <td><button type="button" class="icon-btn icon-btn-red" onclick="removeRow(this)"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>
        `;
        tbody.appendChild(tr);
        rowIdx++;
        updateRowNumbers();
    }
    
    function removeRow(btn) {
        btn.closest('tr').remove();
        updateRowNumbers();
    }
    
    function updateRowNumbers() {
        const rows = document.querySelectorAll('#itemsTable tbody tr');
        rows.forEach((row, index) => {
            row.querySelector('.row-number').textContent = index + 1;
            const inputs = row.querySelectorAll('input');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace(/\[\d+\]/, `[${index}]`));
                }
            });
        });
        rowIdx = rows.length;
    }

    // Penanganan Lampiran Foto
    function previewAttachment(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photo_attachment').value = e.target.result;
                document.getElementById('attachment_preview').src = e.target.result;
                document.getElementById('attachment_preview_container').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }

    function removeAttachment() {
        document.getElementById('attachment_file_input').value = '';
        document.getElementById('photo_attachment').value = '';
        document.getElementById('attachment_preview').src = '';
        document.getElementById('attachment_preview_container').style.display = 'none';
    }
</script>
@endsection
