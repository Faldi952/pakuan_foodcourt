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
        #itemsTable thead {
            display: none;
        }
        #itemsTable, #itemsTable tbody, #itemsTable tr, #itemsTable td {
            display: block;
            width: 100%;
        }
        #itemsTable tr {
            margin-bottom: 16px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.02);
            box-sizing: border-box;
        }
        #itemsTable td {
            border: none !important;
            padding: 6px 0 !important;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        #itemsTable td::before {
            content: attr(data-label);
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
            text-align: left;
        }
        #itemsTable td.row-number-cell {
            font-weight: bold;
            color: #C25E28;
            font-size: 1rem;
            border-bottom: 1px dashed rgba(255,255,255,0.08) !important;
            padding-bottom: 8px !important;
            margin-bottom: 8px;
        }
        #itemsTable td.action-cell {
            align-items: flex-start;
            padding-top: 10px !important;
            border-top: 1px dashed rgba(255,255,255,0.08) !important;
        }
        .btn-submit-container {
            text-align: center !important;
            margin-top: 20px;
        }
        .btn-submit-container button {
            width: 100% !important;
            padding: 12px !important;
            font-size: 1rem !important;
        }
    }
</style>

<div class="card-3d" style="padding: 24px;">
    <form action="{{ route('admin.pengajuan-proposal.update', $pengajuanProposal->id) }}" method="POST" id="proposalForm">
        @csrf
        @method('PUT')
        
        <!-- Tanda Tangan DRAFT, ADJS, DCS (Modal Full Screen) -->
        <div class="grid-responsive" style="margin-bottom: 24px;">
            <!-- DRAFT Slot -->
            <div style="border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02); text-align: center;">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px; text-align: left;">Reviewed By (DRAFT)</label>
                <input type="text" name="reviewed_by_draft" id="reviewed_by_draft" class="input-3d" style="margin-bottom: 8px;" value="{{ $pengajuanProposal->reviewed_by_draft }}" placeholder="Nama Pemeriksa">
                
                <div id="sig_draft_display" style="{{ $pengajuanProposal->signature_draft ? '' : 'display:none;' }}">
                    <div style="background:#fff; border-radius: 8px; padding: 6px; border: 1px solid rgba(0,0,0,0.15); display:inline-block; width:100%; box-sizing:border-box;">
                        <img id="sig_draft_img" src="{{ $pengajuanProposal->signature_draft ?? '' }}" style="max-height: 110px; max-width: 100%; display:block; margin: 0 auto; object-fit: contain;">
                    </div>
                    <div style="display: flex; gap: 8px; margin-top: 6px; justify-content: center;">
                        <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem;" onclick="openSignatureModalFor('draft', 'DRAFT')">Ubah TTD</button>
                        <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem; color:#ef4444;" onclick="clearSignatureField('draft')">Hapus</button>
                    </div>
                </div>
                
                <div id="sig_draft_placeholder" onclick="openSignatureModalFor('draft', 'DRAFT')" style="cursor:pointer; padding: 35px 10px; border: 1px dashed rgba(255,255,255,0.15); border-radius: 8px; background: rgba(255,255,255,0.01); transition: all 0.2s; {{ $pengajuanProposal->signature_draft ? 'display:none;' : '' }}" onmouseover="this.style.background='rgba(255,255,255,0.04)'" onmouseout="this.style.background='rgba(255,255,255,0.01)'">
                    <span style="color: var(--text-muted); font-size: 0.85rem; font-weight: 500;">+ Gores Tanda Tangan (DRAFT)</span>
                </div>
                <input type="hidden" name="signature_draft" id="signature_draft" value="{{ $pengajuanProposal->signature_draft }}">
            </div>

            <!-- ADJS Slot -->
            <div style="border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02); text-align: center;">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px; text-align: left;">Reviewed By (ADJS)</label>
                <input type="text" name="reviewed_by_adjs" id="reviewed_by_adjs" class="input-3d" style="margin-bottom: 8px;" value="{{ $pengajuanProposal->reviewed_by_adjs }}" placeholder="Nama Pemeriksa">
                
                <div id="sig_adjs_display" style="{{ $pengajuanProposal->signature_adjs ? '' : 'display:none;' }}">
                    <div style="background:#fff; border-radius: 8px; padding: 6px; border: 1px solid rgba(0,0,0,0.15); display:inline-block; width:100%; box-sizing:border-box;">
                        <img id="sig_adjs_img" src="{{ $pengajuanProposal->signature_adjs ?? '' }}" style="max-height: 110px; max-width: 100%; display:block; margin: 0 auto; object-fit: contain;">
                    </div>
                    <div style="display: flex; gap: 8px; margin-top: 6px; justify-content: center;">
                        <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem;" onclick="openSignatureModalFor('adjs', 'ADJS')">Ubah TTD</button>
                        <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem; color:#ef4444;" onclick="clearSignatureField('adjs')">Hapus</button>
                    </div>
                </div>
                
                <div id="sig_adjs_placeholder" onclick="openSignatureModalFor('adjs', 'ADJS')" style="cursor:pointer; padding: 35px 10px; border: 1px dashed rgba(255,255,255,0.15); border-radius: 8px; background: rgba(255,255,255,0.01); transition: all 0.2s; {{ $pengajuanProposal->signature_adjs ? 'display:none;' : '' }}" onmouseover="this.style.background='rgba(255,255,255,0.04)'" onmouseout="this.style.background='rgba(255,255,255,0.01)'">
                    <span style="color: var(--text-muted); font-size: 0.85rem; font-weight: 500;">+ Gores Tanda Tangan (ADJS)</span>
                </div>
                <input type="hidden" name="signature_adjs" id="signature_adjs" value="{{ $pengajuanProposal->signature_adjs }}">
            </div>

            <!-- DCS Slot -->
            <div style="border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02); text-align: center;">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px; text-align: left;">Reviewed By (DCS)</label>
                <input type="text" name="reviewed_by_dcs" id="reviewed_by_dcs" class="input-3d" style="margin-bottom: 8px;" value="{{ $pengajuanProposal->reviewed_by_dcs }}" placeholder="Nama Pemeriksa">
                
                <div id="sig_dcs_display" style="{{ $pengajuanProposal->signature_dcs ? '' : 'display:none;' }}">
                    <div style="background:#fff; border-radius: 8px; padding: 6px; border: 1px solid rgba(0,0,0,0.15); display:inline-block; width:100%; box-sizing:border-box;">
                        <img id="sig_dcs_img" src="{{ $pengajuanProposal->signature_dcs ?? '' }}" style="max-height: 110px; max-width: 100%; display:block; margin: 0 auto; object-fit: contain;">
                    </div>
                    <div style="display: flex; gap: 8px; margin-top: 6px; justify-content: center;">
                        <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem;" onclick="openSignatureModalFor('dcs', 'DCS')">Ubah TTD</button>
                        <button type="button" class="btn-secondary" style="padding: 4px 8px; font-size: 0.7rem; color:#ef4444;" onclick="clearSignatureField('dcs')">Hapus</button>
                    </div>
                </div>
                
                <div id="sig_dcs_placeholder" onclick="openSignatureModalFor('dcs', 'DCS')" style="cursor:pointer; padding: 35px 10px; border: 1px dashed rgba(255,255,255,0.15); border-radius: 8px; background: rgba(255,255,255,0.01); transition: all 0.2s; {{ $pengajuanProposal->signature_dcs ? 'display:none;' : '' }}" onmouseover="this.style.background='rgba(255,255,255,0.04)'" onmouseout="this.style.background='rgba(255,255,255,0.01)'">
                    <span style="color: var(--text-muted); font-size: 0.85rem; font-weight: 500;">+ Gores Tanda Tangan (DCS)</span>
                </div>
                <input type="hidden" name="signature_dcs" id="signature_dcs" value="{{ $pengajuanProposal->signature_dcs }}">
            </div>
        </div>

        <!-- Section TTD Reviewer Khusus (Bisa berapa saja) -->
        <div style="margin-bottom: 24px; border: 1px solid rgba(255, 255, 255, 0.08); padding: 16px; border-radius: 12px; background: rgba(255, 255, 255, 0.01);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap:wrap; gap: 10px;">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">Tanda Tangan Reviewed By Lainnya (Bisa Tambah Banyak TTD)</label>
                <button type="button" class="btn-primary" style="padding: 6px 12px; font-size: 0.75rem;" onclick="addNewReviewerSignature()">+ Tambah TTD Reviewer</button>
            </div>
            <div id="reviewer-signatures-list" class="grid-responsive" style="gap: 16px; margin-bottom: 0;">
                <!-- Existing dynamic signatures -->
                @if(is_array($pengajuanProposal->reviewed_signatures))
                    @foreach($pengajuanProposal->reviewed_signatures as $idx => $sig)
                        @if(isset($sig['signature']))
                        <div class="existing-rev-sig-item" id="rev_sig_item_{{ $idx }}" style="border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02); position:relative; text-align:center;">
                            <button type="button" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: #fff; border: none; border-radius: 50%; width: 20px; height: 20px; font-size: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; line-height: 1;" onclick="this.closest('.existing-rev-sig-item').remove()">×</button>
                            <label style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px; text-align:left;">Nama Reviewer #{{ $idx + 1 }}</label>
                            <div style="background:#fff; border-radius: 8px; padding: 6px; border: 1px solid rgba(0,0,0,0.15);">
                                <img src="{{ $sig['signature'] }}" style="max-height: 110px; max-width: 100%; display:block; margin: 0 auto; object-fit: contain;">
                            </div>
                            <div style="font-weight:bold; font-size:12px; color:var(--text-main); margin-top:8px;">{{ $sig['name'] ?? '' }}</div>
                            <input type="hidden" name="reviewed_signatures[{{ $idx }}][name]" value="{{ $sig['name'] ?? '' }}">
                            <input type="hidden" name="reviewed_signatures[{{ $idx }}][signature]" value="{{ $sig['signature'] }}">
                        </div>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>

        <!-- No Proposal & Detail Drafter, Section, Date -->
        <div style="margin-bottom: 18px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">No Proposal *</label>
            <input type="text" name="no_proposal" class="input-3d" value="{{ old('no_proposal', $pengajuanProposal->display_no_proposal) }}" required style="font-weight: 700; color: var(--accent);">
            @error('no_proposal') <p style="color:#ef4444; font-size:12px; margin-top:4px">{{ $message }}</p> @enderror
        </div>

        <div class="grid-responsive">
            <div>
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Drafter *</label>
                <input type="text" name="drafter" class="input-3d" value="{{ old('drafter', $pengajuanProposal->drafter) }}" required>
            </div>
            <div>
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Section *</label>
                <input type="text" name="section" class="input-3d" value="{{ old('section', $pengajuanProposal->section) }}" required>
            </div>
            <div>
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Date *</label>
                <input type="date" name="date" class="input-3d" value="{{ old('date', $pengajuanProposal->date) }}" required>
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
                            <th style="width: 170px; text-align: center;">Foto Bukti (Opsional)</th>
                            <th style="width: 50px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengajuanProposal->items as $idx => $item)
                        <tr>
                            <td class="row-number-cell" data-label="Barang Ke-"><span class="row-number">{{ $idx + 1 }}</span></td>
                            <td data-label="Nama Barang"><input type="text" name="items[{{ $idx }}][nama_barang]" class="input-3d" value="{{ $item->nama_barang }}" required></td>
                            <td data-label="Jumlah"><input type="number" name="items[{{ $idx }}][jumlah]" class="input-3d" value="{{ $item->jumlah }}" required></td>
                            <td data-label="Harga Satuan"><input type="number" name="items[{{ $idx }}][harga_satuan]" class="input-3d" step="0.01" value="{{ $item->harga_satuan }}" required></td>
                            <td data-label="Keterangan"><input type="text" name="items[{{ $idx }}][keterangan]" class="input-3d" value="{{ $item->keterangan }}"></td>
                            <td data-label="Foto Bukti (Opsional)" style="text-align: center; vertical-align: middle;">
                                <div style="display: flex; gap: 8px; justify-content: center; align-items: center; flex-wrap: wrap;">
                                    <!-- Slot Foto Rusak -->
                                    <div class="item-photo-slot" data-type="rusak" style="position: relative; text-align: center;">
                                        <input type="file" accept="image/*" class="slot-file-input" style="display: none;" onchange="handleSlotPhoto(this)">
                                        <input type="hidden" name="items[{{ $idx }}][foto_rusak]" class="slot-value-input" value="{{ $item->foto_rusak }}">
                                        <button type="button" class="slot-btn btn-secondary" onclick="triggerSlotPhoto(this)" style="padding: 3px 6px; font-size: 0.7rem; border-color: rgba(239,68,68,0.5); color: #f87171; display: {{ $item->foto_rusak ? 'none' : 'flex' }}; align-items: center; gap: 3px;" title="Upload foto barang yang rusak">
                                            <span>+ Rusak</span>
                                        </button>
                                        <div class="slot-preview" style="display: {{ $item->foto_rusak ? 'block' : 'none' }}; position: relative;">
                                            <img src="{{ $item->foto_rusak }}" class="slot-thumb" style="width: 38px; height: 38px; object-fit: cover; border-radius: 4px; border: 2px solid #ef4444; cursor: pointer;" onclick="previewImagePopup(this.src)" title="Foto Rusak (Klik untuk perbesar)">
                                            <span style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(239,68,68,0.85); color: #fff; font-size: 8px; font-weight: bold; line-height: 10px;">RUSAK</span>
                                            <button type="button" onclick="removeSlotPhoto(this)" title="Hapus Foto Rusak" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; border: none; border-radius: 50%; width: 15px; height: 15px; font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0;">&times;</button>
                                        </div>
                                    </div>

                                    <!-- Slot Foto Rencana Beli -->
                                    <div class="item-photo-slot" data-type="beli" style="position: relative; text-align: center;">
                                        <input type="file" accept="image/*" class="slot-file-input" style="display: none;" onchange="handleSlotPhoto(this)">
                                        <input type="hidden" name="items[{{ $idx }}][foto_beli]" class="slot-value-input" value="{{ $item->foto_beli }}">
                                        <button type="button" class="slot-btn btn-secondary" onclick="triggerSlotPhoto(this)" style="padding: 3px 6px; font-size: 0.7rem; border-color: rgba(34,197,94,0.5); color: #4ade80; display: {{ $item->foto_beli ? 'none' : 'flex' }}; align-items: center; gap: 3px;" title="Upload referensi barang baru yang akan dibeli">
                                            <span>+ Beli</span>
                                        </button>
                                        <div class="slot-preview" style="display: {{ $item->foto_beli ? 'block' : 'none' }}; position: relative;">
                                            <img src="{{ $item->foto_beli }}" class="slot-thumb" style="width: 38px; height: 38px; object-fit: cover; border-radius: 4px; border: 2px solid #22c55e; cursor: pointer;" onclick="previewImagePopup(this.src)" title="Foto Rencana Beli (Klik untuk perbesar)">
                                            <span style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(34,197,94,0.85); color: #fff; font-size: 8px; font-weight: bold; line-height: 10px;">BELI</span>
                                            <button type="button" onclick="removeSlotPhoto(this)" title="Hapus Foto Beli" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; border: none; border-radius: 50%; width: 15px; height: 15px; font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0;">&times;</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="action-cell" data-label="Aksi"><button type="button" class="icon-btn icon-btn-red" onclick="removeRow(this)"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>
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

        <div class="btn-submit-container" style="text-align: right;">
            <button type="submit" class="btn-primary">Update Proposal</button>
        </div>
    </form>
</div>

<!-- Modal Tanda Tangan Full Screen Premium -->
<div id="signatureModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #121214; z-index: 9999; flex-direction: column; box-sizing: border-box;">
    <!-- Modal Header -->
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: space-between; align-items: center; background: #1a1a1e;">
        <h3 id="modalTitle" style="margin: 0; font-size: 1.2rem; color:var(--text-main); font-weight: 600; font-family: sans-serif;">Tanda Tangan</h3>
        <button type="button" onclick="closeSignatureModal()" style="background: none; border: none; font-size: 1.8rem; color: #a1a1aa; cursor: pointer; line-height: 1;">&times;</button>
    </div>
    <!-- Modal Body -->
    <div style="flex: 1; padding: 20px; display: flex; flex-direction: column; gap: 15px; box-sizing: border-box;">
        <div>
            <label style="display: block; font-size: 0.9rem; font-weight: 600; color: #a1a1aa; margin-bottom: 8px; font-family: sans-serif;">Nama Penandatangan</label>
            <input type="text" id="modalSigneeName" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.03); color: #fff; border-radius: 8px; font-size: 1rem; box-sizing: border-box;" placeholder="Masukkan nama...">
        </div>
        <div style="flex: 1; display: flex; flex-direction: column;">
            <label style="display: block; font-size: 0.9rem; font-weight: 600; color: #a1a1aa; margin-bottom: 8px; font-family: sans-serif;">Goreskan Tanda Tangan Anda di Bawah</label>
            <div style="flex: 1; border: 2px dashed rgba(255,255,255,0.15); border-radius: 8px; background: #ffffff; padding: 4px; position: relative; overflow: hidden; min-height: 250px;">
                <canvas id="modalCanvas" style="background: #ffffff; cursor: crosshair; display: block; width: 100%; height: 100%; touch-action: none;"></canvas>
            </div>
        </div>
    </div>
    <!-- Modal Footer -->
    <div style="padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: flex-end; gap: 12px; background: #1a1a1e;">
        <button type="button" class="btn-secondary" style="padding: 10px 20px; font-size: 0.9rem; margin: 0; background: #ef4444; color:#fff; border:none;" onclick="clearModalCanvas()">Clear</button>
        <button type="button" class="btn-secondary" style="padding: 10px 20px; font-size: 0.9rem; margin: 0; color: #a1a1aa; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);" onclick="closeSignatureModal()">Batal</button>
        <button type="button" class="btn-primary" style="padding: 10px 24px; font-size: 0.9rem; margin: 0; background: #2563eb; border: none;" onclick="applySignatureFromModal()">Terapkan</button>
    </div>
</div>

<script>
    let modalCanvas, modalCtx;
    let modalDrawing = false;
    let activeSignatureTarget = null;
    let activeSignatureRole = null;
    let revSigIdx = {{ is_array($pengajuanProposal->reviewed_signatures) ? count($pengajuanProposal->reviewed_signatures) : 0 }};

    function initModalSignaturePad() {
        modalCanvas = document.getElementById('modalCanvas');
        modalCtx = modalCanvas.getContext('2d');

        resizeModalCanvas();
        window.addEventListener('resize', resizeModalCanvas);

        modalCtx.strokeStyle = '#000000';
        modalCtx.lineWidth = 4;
        modalCtx.lineCap = 'round';

        function getPos(e) {
            const rect = modalCanvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            
            const scaleX = modalCanvas.width / rect.width;
            const scaleY = modalCanvas.height / rect.height;

            return {
                x: (clientX - rect.left) * scaleX,
                y: (clientY - rect.top) * scaleY
            };
        }

        function startDraw(e) {
            modalDrawing = true;
            const pos = getPos(e);
            modalCtx.beginPath();
            modalCtx.moveTo(pos.x, pos.y);
            e.preventDefault();
        }

        function draw(e) {
            if (!modalDrawing) return;
            const pos = getPos(e);
            modalCtx.lineTo(pos.x, pos.y);
            modalCtx.stroke();
            e.preventDefault();
        }

        function stopDraw() {
            modalDrawing = false;
        }

        modalCanvas.addEventListener('mousedown', startDraw);
        modalCanvas.addEventListener('mousemove', draw);
        modalCanvas.addEventListener('mouseup', stopDraw);
        modalCanvas.addEventListener('mouseleave', stopDraw);

        modalCanvas.addEventListener('touchstart', startDraw, { passive: false });
        modalCanvas.addEventListener('touchmove', draw, { passive: false });
        modalCanvas.addEventListener('touchend', stopDraw);
    }

    function resizeModalCanvas() {
        if (!modalCanvas) return;
        const rect = modalCanvas.parentElement.getBoundingClientRect();
        modalCanvas.width = rect.width;
        modalCanvas.height = rect.height;
        
        if (modalCtx) {
            modalCtx.strokeStyle = '#000000';
            modalCtx.lineWidth = 4;
            modalCtx.lineCap = 'round';
        }
    }

    function openSignatureModalFor(target, role) {
        activeSignatureTarget = target;
        activeSignatureRole = role;

        document.getElementById('modalTitle').textContent = `Tanda Tangan - ${role}`;
        
        let currentName = "";
        if (target === 'draft' || target === 'adjs' || target === 'dcs') {
            currentName = document.getElementById(`reviewed_by_${target}`).value;
        }
        document.getElementById('modalSigneeName').value = currentName;

        document.getElementById('signatureModal').style.display = 'flex';
        
        if (!modalCanvas) {
            initModalSignaturePad();
        } else {
            resizeModalCanvas();
            clearModalCanvas();
        }
    }

    function closeSignatureModal() {
        document.getElementById('signatureModal').style.display = 'none';
    }

    function clearModalCanvas() {
        if (modalCtx && modalCanvas) {
            modalCtx.clearRect(0, 0, modalCanvas.width, modalCanvas.height);
        }
    }

    function clearSignatureField(target) {
        document.getElementById(`signature_${target}`).value = '';
        document.getElementById(`sig_${target}_img`).src = '';
        document.getElementById(`sig_${target}_display`).style.display = 'none';
        document.getElementById(`sig_${target}_placeholder`).style.display = 'block';
    }

    function applySignatureFromModal() {
        const signeeName = document.getElementById('modalSigneeName').value.trim();
        if (!signeeName) {
            alert('Silakan masukkan Nama Penandatangan terlebih dahulu.');
            return;
        }

        const signatureBase64 = modalCanvas.toDataURL('image/png');

        if (activeSignatureTarget === 'draft' || activeSignatureTarget === 'adjs' || activeSignatureTarget === 'dcs') {
            const target = activeSignatureTarget;
            document.getElementById(`reviewed_by_${target}`).value = signeeName;
            document.getElementById(`signature_${target}`).value = signatureBase64;
            document.getElementById(`sig_${target}_img`).src = signatureBase64;
            
            document.getElementById(`sig_${target}_display`).style.display = 'block';
            document.getElementById(`sig_${target}_placeholder`).style.display = 'none';
        } else if (activeSignatureTarget.startsWith('rev_')) {
            const container = document.getElementById('reviewer-signatures-list');
            const targetId = activeSignatureTarget;
            const currentIdx = targetId.split('_')[1];

            const existingItem = document.getElementById(`rev_sig_item_${currentIdx}`);
            if (existingItem) {
                existingItem.remove();
            }

            const div = document.createElement('div');
            div.className = 'existing-rev-sig-item';
            div.id = `rev_sig_item_${currentIdx}`;
            div.style.cssText = "border: 1px solid rgba(255,255,255,0.08); padding: 12px; border-radius: 8px; background: rgba(255,255,255,0.02); position:relative; text-align:center;";
            
            div.innerHTML = `
                <button type="button" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: #fff; border: none; border-radius: 50%; width: 20px; height: 20px; font-size: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; line-height: 1;" onclick="this.closest('.existing-rev-sig-item').remove()">×</button>
                <label style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px; text-align:left;">Nama Reviewer #${parseInt(currentIdx) + 1}</label>
                <div style="background:#fff; border-radius: 8px; padding: 6px; border: 1px solid rgba(0,0,0,0.15);">
                    <img src="${signatureBase64}" style="max-height: 110px; max-width: 100%; display:block; margin: 0 auto; object-fit: contain;">
                </div>
                <div style="font-weight:bold; font-size:12px; color:#fff; margin-top:8px;">${signeeName}</div>
                <input type="hidden" name="reviewed_signatures[${currentIdx}][name]" value="${signeeName}">
                <input type="hidden" name="reviewed_signatures[${currentIdx}][signature]" value="${signatureBase64}">
            `;
            container.appendChild(div);
        }

        closeSignatureModal();
    }

    function addNewReviewerSignature() {
        openSignatureModalFor(`rev_${revSigIdx}`, `Reviewer Tambahan ${revSigIdx + 1}`);
        revSigIdx++;
    }

    // Detail barang
    let rowIdx = {{ count($pengajuanProposal->items) }};
    function addRow() {
        const tbody = document.querySelector('#itemsTable tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="row-number-cell" data-label="Barang Ke-"><span class="row-number">${rowIdx + 1}</span></td>
            <td data-label="Nama Barang"><input type="text" name="items[${rowIdx}][nama_barang]" class="input-3d" required></td>
            <td data-label="Jumlah"><input type="number" name="items[${rowIdx}][jumlah]" class="input-3d" required></td>
            <td data-label="Harga Satuan"><input type="number" name="items[${rowIdx}][harga_satuan]" class="input-3d" step="0.01" required></td>
            <td data-label="Keterangan"><input type="text" name="items[${rowIdx}][keterangan]" class="input-3d"></td>
            <td data-label="Foto Bukti (Opsional)" style="text-align: center; vertical-align: middle;">
                <div style="display: flex; gap: 8px; justify-content: center; align-items: center; flex-wrap: wrap;">
                    <!-- Slot Foto Rusak -->
                    <div class="item-photo-slot" data-type="rusak" style="position: relative; text-align: center;">
                        <input type="file" accept="image/*" class="slot-file-input" style="display: none;" onchange="handleSlotPhoto(this)">
                        <input type="hidden" name="items[${rowIdx}][foto_rusak]" class="slot-value-input" value="">
                        <button type="button" class="slot-btn btn-secondary" onclick="triggerSlotPhoto(this)" style="padding: 3px 6px; font-size: 0.7rem; border-color: rgba(239,68,68,0.5); color: #f87171; display: flex; align-items: center; gap: 3px;" title="Upload foto barang yang rusak">
                            <span>+ Rusak</span>
                        </button>
                        <div class="slot-preview" style="display: none; position: relative;">
                            <img src="" class="slot-thumb" style="width: 38px; height: 38px; object-fit: cover; border-radius: 4px; border: 2px solid #ef4444; cursor: pointer;" onclick="previewImagePopup(this.src)" title="Foto Rusak (Klik untuk perbesar)">
                            <span style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(239,68,68,0.85); color: #fff; font-size: 8px; font-weight: bold; line-height: 10px;">RUSAK</span>
                            <button type="button" onclick="removeSlotPhoto(this)" title="Hapus Foto Rusak" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; border: none; border-radius: 50%; width: 15px; height: 15px; font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0;">&times;</button>
                        </div>
                    </div>

                    <!-- Slot Foto Rencana Beli -->
                    <div class="item-photo-slot" data-type="beli" style="position: relative; text-align: center;">
                        <input type="file" accept="image/*" class="slot-file-input" style="display: none;" onchange="handleSlotPhoto(this)">
                        <input type="hidden" name="items[${rowIdx}][foto_beli]" class="slot-value-input" value="">
                        <button type="button" class="slot-btn btn-secondary" onclick="triggerSlotPhoto(this)" style="padding: 3px 6px; font-size: 0.7rem; border-color: rgba(34,197,94,0.5); color: #4ade80; display: flex; align-items: center; gap: 3px;" title="Upload referensi barang baru yang akan dibeli">
                            <span>+ Beli</span>
                        </button>
                        <div class="slot-preview" style="display: none; position: relative;">
                            <img src="" class="slot-thumb" style="width: 38px; height: 38px; object-fit: cover; border-radius: 4px; border: 2px solid #22c55e; cursor: pointer;" onclick="previewImagePopup(this.src)" title="Foto Rencana Beli (Klik untuk perbesar)">
                            <span style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(34,197,94,0.85); color: #fff; font-size: 8px; font-weight: bold; line-height: 10px;">BELI</span>
                            <button type="button" onclick="removeSlotPhoto(this)" title="Hapus Foto Beli" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; border: none; border-radius: 50%; width: 15px; height: 15px; font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0;">&times;</button>
                        </div>
                    </div>
                </div>
            </td>
            <td class="action-cell" data-label="Aksi"><button type="button" class="icon-btn icon-btn-red" onclick="removeRow(this)"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>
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

    // Penanganan Foto Barang Slot (Rusak & Beli)
    function triggerSlotPhoto(button) {
        const slot = button.closest('.item-photo-slot');
        const fileInput = slot.querySelector('.slot-file-input');
        fileInput.click();
    }

    function handleSlotPhoto(input) {
        const file = input.files[0];
        if (!file) return;

        const slot = input.closest('.item-photo-slot');
        const valueInput = slot.querySelector('.slot-value-input');
        const btn = slot.querySelector('.slot-btn');
        const preview = slot.querySelector('.slot-preview');
        const thumb = slot.querySelector('.slot-thumb');

        const reader = new FileReader();
        reader.onload = function(e) {
            valueInput.value = e.target.result;
            thumb.src = e.target.result;
            btn.style.display = 'none';
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    function removeSlotPhoto(button) {
        const slot = button.closest('.item-photo-slot');
        const fileInput = slot.querySelector('.slot-file-input');
        const valueInput = slot.querySelector('.slot-value-input');
        const btn = slot.querySelector('.slot-btn');
        const preview = slot.querySelector('.slot-preview');
        const thumb = slot.querySelector('.slot-thumb');

        fileInput.value = '';
        valueInput.value = '';
        thumb.src = '';
        preview.style.display = 'none';
        btn.style.display = 'flex';
    }

    // Modal / Popup Preview Gambar
    function previewImagePopup(src) {
        if (!src) return;
        const modal = document.createElement('div');
        modal.style.cssText = 'position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.85); z-index:99999; display:flex; align-items:center; justify-content:center; padding:20px; box-sizing:border-box; cursor:zoom-out;';
        modal.onclick = function() { modal.remove(); };

        const img = document.createElement('img');
        img.src = src;
        img.style.cssText = 'max-width:90%; max-height:90%; object-fit:contain; border-radius:8px; box-shadow:0 10px 40px rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.2);';
        
        modal.appendChild(img);
        document.body.appendChild(modal);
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
