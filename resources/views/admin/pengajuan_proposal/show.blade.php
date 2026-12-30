@extends('layouts.admin')

@section('title', 'Detail Proposal Ke Keuangan')

@section('content')
<style>
    .kertas-a4 {
        background: white;
        width: 100%;
        max-width: 210mm;
        min-height: 297mm;
        padding: 20mm;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        color: #000;
        font-family: 'Times New Roman', Times, serif;
        font-size: 14px;
        line-height: 1.5;
        border-radius: 4px;
        box-sizing: border-box;
        margin: 0 auto;
    }
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 25px;
    }
    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .header-actions {
        display: flex;
        gap: 10px;
    }
    @media (max-width: 768px) {
        .kertas-a4 {
            padding: 15px;
            min-height: auto;
            font-size: 12px;
        }
        .header-container {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        .header-actions {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

<div class="page-header header-container">
    <div>
        <h1>Detail Proposal Ke Keuangan</h1>
        <p>Preview format cetak proposal & Tanda Tangan Langsung.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('admin.pengajuan-proposal.index') }}" class="btn-secondary">Kembali</a>
        <button type="submit" form="signaturesForm" class="btn-primary" style="background: #2563eb; border: none; box-shadow: 0 4px 10px rgba(37,99,235,0.25);">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:16px;height:16px;margin-right:8px; display:inline-block; vertical-align:middle;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
            Simpan Tanda Tangan
        </button>
        <a href="{{ route('admin.pengajuan-proposal.print', $pengajuanProposal->id) }}" target="_blank" class="btn-primary">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:16px;height:16px;margin-right:8px; display:inline-block; vertical-align:middle;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print Proposal
        </a>
    </div>
</div>

<form id="signaturesForm" action="{{ route('admin.pengajuan-proposal.store-signatures', $pengajuanProposal->id) }}" method="POST">
@csrf

<div style="display: flex; justify-content: center; padding: 20px 0;">
    <!-- Kertas A4 -->
    <div class="kertas-a4">
        
        @if(session('success'))
            <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; color: #064e3b; font-family: sans-serif; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                <svg style="width:16px; height:16px; fill:#10b981; flex-shrink: 0;" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <h1 style="text-align: center; font-size: 20px; font-weight: bold; margin-bottom: 4px; text-transform: uppercase; color: #000; letter-spacing: 1px;">PROPOSAL</h1>
        <div style="text-align: center; font-weight: bold; color: #333; margin-bottom: 24px; font-size: 13px;">No. Proposal: {{ $pengajuanProposal->display_no_proposal }}</div>

        <div class="table-responsive" style="margin-bottom: 20px;">
            <table style="width: 100%; border-collapse: collapse; min-width: 400px;">
                <tr>
                    <td style="width: 55%; border: 1px solid #000; padding: 5px 8px; vertical-align: middle;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 5px;">
                            <span style="font-weight: bold;">Reviewed by :</span>
                            <button type="button" class="btn-primary" style="padding: 2px 8px; font-size: 0.65rem; background: #059669; border: none; box-shadow: none; margin: 0;" onclick="addNewReviewerSignature()">+ TTD Reviewer</button>
                        </div>
                    </td>
                    <td style="text-align: center; width: 15%; border: 1px solid #000; padding: 5px 8px;">DRAFT</td>
                    <td style="text-align: center; width: 15%; border: 1px solid #000; padding: 5px 8px;">ADJS</td>
                    <td style="text-align: center; width: 15%; border: 1px solid #000; padding: 5px 8px;">DCS</td>
                </tr>
                <tr>
                    <!-- Dynamic Reviewers -->
                    <td style="border: 1px solid #000; padding: 8px; vertical-align: top; min-height: 70px;">
                        <div id="reviewer-signatures-list" style="display:flex; gap: 15px; flex-wrap: wrap; justify-content: flex-start; align-items: flex-end; min-height: 60px;">
                            @if(is_array($pengajuanProposal->reviewed_signatures))
                                @foreach($pengajuanProposal->reviewed_signatures as $idx => $sig)
                                    @if(isset($sig['signature']) && $sig['signature'])
                                        <div class="existing-rev-sig-item" id="rev_sig_item_{{ $idx }}" style="text-align: center; display: inline-block; min-width: 80px; border: 1px dashed #ddd; padding: 4px; border-radius: 4px; position: relative;">
                                            <button type="button" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: #fff; border: none; border-radius: 50%; width: 15px; height: 15px; font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; line-height: 1;" onclick="this.closest('.existing-rev-sig-item').remove()">×</button>
                                            <img src="{{ $sig['signature'] }}" style="max-height: 40px; max-width: 70px; object-fit: contain; display:block; margin: 0 auto 3px;">
                                            <div style="font-size: 10px; font-weight: bold; text-align: center; font-family: sans-serif;">{{ $sig['name'] ?? '' }}</div>
                                            <input type="hidden" name="reviewed_signatures[{{ $idx }}][name]" value="{{ $sig['name'] ?? '' }}">
                                            <input type="hidden" name="reviewed_signatures[{{ $idx }}][signature]" value="{{ $sig['signature'] }}">
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </td>
                    
                    <!-- DRAFT Slot -->
                    <td style="text-align: center; border: 1px solid #000; padding: 8px; vertical-align: bottom; width: 15%;">
                        <div id="sig_draft_display" style="{{ $pengajuanProposal->signature_draft ? '' : 'display:none;' }}">
                            <img id="sig_draft_img" src="{{ $pengajuanProposal->signature_draft }}" style="max-height: 55px; max-width: 100px; display:block; margin: 0 auto 3px; object-fit: contain;">
                            <div id="sig_draft_name_display" style="font-weight:bold; font-size:12px; margin-bottom: 4px;">{{ $pengajuanProposal->reviewed_by_draft }}</div>
                            <button type="button" style="padding: 1px 5px; font-size: 0.6rem; color: #3b82f6; border: 1px solid #3b82f6; background: transparent; border-radius: 4px; cursor: pointer; display: inline-block; margin-bottom: 2px;" onclick="openSignatureModalFor('draft', 'DRAFT')">Ubah</button>
                        </div>
                        
                        <div id="sig_draft_placeholder" style="{{ $pengajuanProposal->signature_draft ? 'display:none;' : '' }}">
                            <div class="empty-signature-placeholder" onclick="openSignatureModalFor('draft', 'DRAFT')" style="cursor: pointer; padding: 15px 5px; border: 1px dashed rgba(37,99,235,0.3); border-radius: 6px; background: rgba(37,99,235,0.02); transition: all 0.2s;" onmouseover="this.style.background='rgba(37,99,235,0.08)'" onmouseout="this.style.background='rgba(37,99,235,0.02)'">
                                <div style="font-size: 0.65rem; color: #2563eb; font-weight: bold; text-transform: uppercase;">+ TTD</div>
                                <div style="font-size: 9px; color: #64748b; margin-top: 2px;">(Draft)</div>
                            </div>
                        </div>
                        <input type="hidden" name="reviewed_by_draft" id="reviewed_by_draft" value="{{ $pengajuanProposal->reviewed_by_draft }}">
                        <input type="hidden" name="signature_draft" id="signature_draft" value="{{ $pengajuanProposal->signature_draft }}">
                    </td>

                    <!-- ADJS Slot -->
                    <td style="text-align: center; border: 1px solid #000; padding: 8px; vertical-align: bottom; width: 15%;">
                        <div id="sig_adjs_display" style="{{ $pengajuanProposal->signature_adjs ? '' : 'display:none;' }}">
                            <img id="sig_adjs_img" src="{{ $pengajuanProposal->signature_adjs }}" style="max-height: 55px; max-width: 100px; display:block; margin: 0 auto 3px; object-fit: contain;">
                            <div id="sig_adjs_name_display" style="font-weight:bold; font-size:12px; margin-bottom: 4px;">{{ $pengajuanProposal->reviewed_by_adjs }}</div>
                            <button type="button" style="padding: 1px 5px; font-size: 0.6rem; color: #3b82f6; border: 1px solid #3b82f6; background: transparent; border-radius: 4px; cursor: pointer; display: inline-block; margin-bottom: 2px;" onclick="openSignatureModalFor('adjs', 'ADJS')">Ubah</button>
                        </div>
                        
                        <div id="sig_adjs_placeholder" style="{{ $pengajuanProposal->signature_adjs ? 'display:none;' : '' }}">
                            <div class="empty-signature-placeholder" onclick="openSignatureModalFor('adjs', 'ADJS')" style="cursor: pointer; padding: 15px 5px; border: 1px dashed rgba(37,99,235,0.3); border-radius: 6px; background: rgba(37,99,235,0.02); transition: all 0.2s;" onmouseover="this.style.background='rgba(37,99,235,0.08)'" onmouseout="this.style.background='rgba(37,99,235,0.02)'">
                                <div style="font-size: 0.65rem; color: #2563eb; font-weight: bold; text-transform: uppercase;">+ TTD</div>
                                <div style="font-size: 9px; color: #64748b; margin-top: 2px;">(ADJS)</div>
                            </div>
                        </div>
                        <input type="hidden" name="reviewed_by_adjs" id="reviewed_by_adjs" value="{{ $pengajuanProposal->reviewed_by_adjs }}">
                        <input type="hidden" name="signature_adjs" id="signature_adjs" value="{{ $pengajuanProposal->signature_adjs }}">
                    </td>

                    <!-- DCS Slot -->
                    <td style="text-align: center; border: 1px solid #000; padding: 8px; vertical-align: bottom; width: 15%;">
                        <div id="sig_dcs_display" style="{{ $pengajuanProposal->signature_dcs ? '' : 'display:none;' }}">
                            <img id="sig_dcs_img" src="{{ $pengajuanProposal->signature_dcs }}" style="max-height: 55px; max-width: 100px; display:block; margin: 0 auto 3px; object-fit: contain;">
                            <div id="sig_dcs_name_display" style="font-weight:bold; font-size:12px; margin-bottom: 4px;">{{ $pengajuanProposal->reviewed_by_dcs }}</div>
                            <button type="button" style="padding: 1px 5px; font-size: 0.6rem; color: #3b82f6; border: 1px solid #3b82f6; background: transparent; border-radius: 4px; cursor: pointer; display: inline-block; margin-bottom: 2px;" onclick="openSignatureModalFor('dcs', 'DCS')">Ubah</button>
                        </div>
                        
                        <div id="sig_dcs_placeholder" style="{{ $pengajuanProposal->signature_dcs ? 'display:none;' : '' }}">
                            <div class="empty-signature-placeholder" onclick="openSignatureModalFor('dcs', 'DCS')" style="cursor: pointer; padding: 15px 5px; border: 1px dashed rgba(37,99,235,0.3); border-radius: 6px; background: rgba(37,99,235,0.02); transition: all 0.2s;" onmouseover="this.style.background='rgba(37,99,235,0.08)'" onmouseout="this.style.background='rgba(37,99,235,0.02)'">
                                <div style="font-size: 0.65rem; color: #2563eb; font-weight: bold; text-transform: uppercase;">+ TTD</div>
                                <div style="font-size: 9px; color: #64748b; margin-top: 2px;">(DCS)</div>
                            </div>
                        </div>
                        <input type="hidden" name="reviewed_by_dcs" id="reviewed_by_dcs" value="{{ $pengajuanProposal->reviewed_by_dcs }}">
                        <input type="hidden" name="signature_dcs" id="signature_dcs" value="{{ $pengajuanProposal->signature_dcs }}">
                    </td>
                </tr>
            </table>
        </div>

        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse; min-width: 500px;">
                <tr>
                    <td style="text-align: center; width: 15%; border: 1px solid #000; padding: 5px 8px;">Drafter</td>
                    <td style="text-align: center; width: 18%; border: 1px solid #000; padding: 5px 8px;">{{ $pengajuanProposal->drafter }}</td>
                    <td style="text-align: center; width: 15%; border: 1px solid #000; padding: 5px 8px;">Section</td>
                    <td style="text-align: center; width: 18%; border: 1px solid #000; padding: 5px 8px;">{{ $pengajuanProposal->section }}</td>
                    <td style="text-align: center; width: 15%; border: 1px solid #000; padding: 5px 8px;">Date</td>
                    <td style="text-align: center; width: 19%; border: 1px solid #000; padding: 5px 8px;">{{ $pengajuanProposal->date }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-bottom: 15px;">
            <span style="font-weight: bold; text-decoration: underline;">SUBJECT :</span> {{ $pengajuanProposal->subject }}
        </div>

        <div style="margin-bottom: 15px;">
            <div style="font-weight: bold; text-decoration: underline; margin-bottom: 5px;">Latar Belakang :</div>
            <div style="padding-left: 15px; white-space: pre-wrap;">{{ $pengajuanProposal->latar_belakang }}</div>
        </div>

        <div style="margin-bottom: 25px;">
            <div style="font-weight: bold; text-decoration: underline; margin-bottom: 5px;">Tujuan :</div>
            <div style="padding-left: 15px; white-space: pre-wrap;">{{ $pengajuanProposal->tujuan }}</div>
        </div>

        <div style="margin-bottom: 15px;">
            <div style="font-weight: bold; margin-bottom: 10px; margin-left: 15px;">Detail:</div>
            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                    <thead>
                        <tr>
                            <th style="text-align: center; width: 5%; border: 1px solid #000; padding: 5px;">No</th>
                            <th style="text-align: center; width: 30%; border: 1px solid #000; padding: 5px;">Nama Barang</th>
                            <th style="text-align: center; width: 10%; border: 1px solid #000; padding: 5px;">Jumlah</th>
                            <th style="text-align: center; width: 20%; border: 1px solid #000; padding: 5px;">Harga Satuan</th>
                            <th style="text-align: center; width: 20%; border: 1px solid #000; padding: 5px;">Total</th>
                            <th style="text-align: center; width: 15%; border: 1px solid #000; padding: 5px;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $grandTotal = 0; 
                            $itemsWithEvidence = $pengajuanProposal->items->filter(fn($i) => !empty($i->foto_rusak) || !empty($i->foto_beli) || !empty($i->foto))->values();
                        @endphp
                        @foreach($pengajuanProposal->items as $idx => $item)
                        @php $grandTotal += $item->total; @endphp
                        <tr>
                            <td style="text-align: center; border: 1px solid #000; padding: 5px;">{{ $idx + 1 }}</td>
                            <td style="border: 1px solid #000; padding: 5px;">
                                {{ $item->nama_barang }}
                                <div style="display: inline-flex; gap: 4px; margin-left: 6px; vertical-align: middle;">
                                    @if($item->foto_rusak)
                                        <span style="display: inline-flex; align-items: center; gap: 2px; background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; border-radius: 4px; padding: 1px 5px; font-size: 10px; font-family: sans-serif; cursor: pointer;" onclick="previewImagePopup('{{ $item->foto_rusak }}')" title="Lihat Foto Kerusakan">
                                            ⚠️ Rusak
                                        </span>
                                    @endif
                                    @php $fotoBeli = $item->foto_beli ?? $item->foto; @endphp
                                    @if($fotoBeli)
                                        <span style="display: inline-flex; align-items: center; gap: 2px; background: #dcfce7; color: #15803d; border: 1px solid #86efac; border-radius: 4px; padding: 1px 5px; font-size: 10px; font-family: sans-serif; cursor: pointer;" onclick="previewImagePopup('{{ $fotoBeli }}')" title="Lihat Foto Target Beli">
                                            🛒 Beli
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td style="text-align: center; border: 1px solid #000; padding: 5px;">{{ $item->jumlah }}</td>
                            <td style="text-align: right; border: 1px solid #000; padding: 5px;">{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td style="text-align: right; border: 1px solid #000; padding: 5px;">{{ number_format($item->total, 0, ',', '.') }}</td>
                            <td style="border: 1px solid #000; padding: 5px;">{{ $item->keterangan }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="4" style="text-align: center; font-weight: bold; border: 1px solid #000; padding: 5px;">JUMLAH</td>
                            <td style="text-align: right; font-weight: bold; border: 1px solid #000; padding: 5px;">{{ number_format($grandTotal, 0, ',', '.') }}</td>
                            <td style="border: 1px solid #000; padding: 5px;"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="margin-top: 25px; margin-bottom: 20px;">
            <span style="font-weight: bold;">Effective Periode: </span> <span style="border-bottom: 1px dotted #000; padding-bottom: 2px;">{{ $pengajuanProposal->effective_periode }}</span>
        </div>

        @if($itemsWithEvidence->count() > 0)
            <div style="margin-top: 20px; border-top: 1px dashed #000; padding-top: 12px;">
                <div style="font-weight: bold; text-decoration: underline; margin-bottom: 10px; font-size: 12px; text-transform: uppercase;">
                    Lampiran Foto Bukti (Kondisi Rusak vs Rencana Beli):
                </div>
                
                <table style="width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 15px;">
                    <thead>
                        <tr style="background: #f8fafc;">
                            <th style="width: 5%; text-align: center; border: 1px solid #000; padding: 5px;">No</th>
                            <th style="width: 31%; border: 1px solid #000; padding: 5px;">Barang & Spesifikasi</th>
                            <th style="width: 32%; text-align: center; border: 1px solid #000; padding: 5px; color: #dc2626;">Foto Kondisi Rusak</th>
                            <th style="width: 32%; text-align: center; border: 1px solid #000; padding: 5px; color: #16a34a;">Foto Rencana Beli Baru</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($itemsWithEvidence as $pIdx => $pItem)
                            <tr>
                                <td style="text-align: center; border: 1px solid #000; padding: 6px; vertical-align: middle;">{{ $pIdx + 1 }}</td>
                                <td style="border: 1px solid #000; padding: 6px; vertical-align: top;">
                                    <div style="font-weight: bold;">{{ $pItem->nama_barang }}</div>
                                    <div style="font-size: 11px; color: #555;">Qty: {{ $pItem->jumlah }} unit</div>
                                    @if($pItem->keterangan)
                                        <div style="font-size: 11px; color: #444; margin-top: 3px;">Ket: {{ $pItem->keterangan }}</div>
                                    @endif
                                </td>
                                <!-- Foto Rusak -->
                                <td style="text-align: center; border: 1px solid #000; padding: 6px; vertical-align: middle; background: #fffcfc;">
                                    @if($pItem->foto_rusak)
                                        <div style="height: 100px; display: flex; align-items: center; justify-content: center; cursor: pointer;" onclick="previewImagePopup('{{ $pItem->foto_rusak }}')" title="Klik untuk perbesar">
                                            <img src="{{ $pItem->foto_rusak }}" style="max-height: 95px; max-width: 100%; object-fit: contain; border-radius: 4px; border: 1px solid #fca5a5; padding: 2px;">
                                        </div>
                                        <div style="font-size: 10px; color: #dc2626; font-weight: bold; margin-top: 3px;">Kondisi Rusak</div>
                                    @else
                                        <span style="color: #a1a1aa; font-size: 11px;">- Tidak Ada -</span>
                                    @endif
                                </td>
                                <!-- Foto Beli -->
                                <td style="text-align: center; border: 1px solid #000; padding: 6px; vertical-align: middle; background: #fcfdfc;">
                                    @php $fotoBeli = $pItem->foto_beli ?? $pItem->foto; @endphp
                                    @if($fotoBeli)
                                        <div style="height: 100px; display: flex; align-items: center; justify-content: center; cursor: pointer;" onclick="previewImagePopup('{{ $fotoBeli }}')" title="Klik untuk perbesar">
                                            <img src="{{ $fotoBeli }}" style="max-height: 95px; max-width: 100%; object-fit: contain; border-radius: 4px; border: 1px solid #86efac; padding: 2px;">
                                        </div>
                                        <div style="font-size: 10px; color: #16a34a; font-weight: bold; margin-top: 3px;">Target Rencana Beli</div>
                                    @else
                                        <span style="color: #a1a1aa; font-size: 11px;">- Tidak Ada -</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if($pengajuanProposal->photo_attachment)
            <div style="margin-top: 20px; border-top: 1px dashed #000; padding-top: 10px;">
                <div style="font-weight: bold; text-decoration: underline; margin-bottom: 8px; font-size: 12px; text-transform: uppercase;">LAMPIRAN DOKUMEN / FOTO UMUM:</div>
                <div style="text-align: center;">
                    <img src="{{ $pengajuanProposal->photo_attachment }}" style="max-width: 100%; max-height: 250px; object-fit: contain; border: 1px solid #ddd; border-radius: 4px; padding: 4px; background: #fafafa; display: inline-block; cursor: pointer;" onclick="previewImagePopup(this.src)" title="Klik untuk perbesar">
                </div>
            </div>
        @endif

    </div>
</div>
</form>

<!-- Modal Tanda Tangan Premium -->
<div id="signatureModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(4px);">
    <div style="background: #ffffff; width: 92%; max-width: 500px; border-radius: 12px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); overflow: hidden; font-family: sans-serif;">
        <!-- Modal Header -->
        <div style="padding: 16px 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
            <h3 id="modalTitle" style="margin: 0; font-size: 1.1rem; color: #1e293b; font-weight: 600;">Tanda Tangan</h3>
            <button type="button" onclick="closeSignatureModal()" style="background: none; border: none; font-size: 1.5rem; color: #64748b; cursor: pointer; line-height: 1;">&times;</button>
        </div>
        <!-- Modal Body -->
        <div style="padding: 20px;">
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Nama Penandatangan</label>
                <input type="text" id="modalSigneeName" style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; box-sizing: border-box;" placeholder="Masukkan nama Anda...">
            </div>
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Goreskan Tanda Tangan Anda</label>
                <div style="border: 2px dashed #cbd5e1; border-radius: 8px; background: #f8fafc; padding: 4px; position: relative;">
                    <canvas id="modalCanvas" width="460" height="240" style="background: #ffffff; border-radius: 6px; cursor: crosshair; display: block; width: 100%; height: 240px; touch-action: none;"></canvas>
                </div>
            </div>
        </div>
        <!-- Modal Footer -->
        <div style="padding: 16px 20px; border-top: 1px solid #e5e7eb; display: flex; justify-content: flex-end; gap: 10px; background: #f8fafc;">
            <button type="button" class="btn-secondary" style="padding: 8px 16px; font-size: 0.85rem; margin: 0; background: #ef4444; color:#fff; border:none;" onclick="clearModalCanvas()">Clear</button>
            <button type="button" class="btn-secondary" style="padding: 8px 16px; font-size: 0.85rem; margin: 0; color: #64748b;" onclick="closeSignatureModal()">Batal</button>
            <button type="button" class="btn-primary" style="padding: 8px 16px; font-size: 0.85rem; margin: 0; background: #2563eb; border: none;" onclick="applySignatureFromModal()">Terapkan</button>
        </div>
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

        // Sesuaikan ukuran canvas dengan container
        resizeModalCanvas();
        window.addEventListener('resize', resizeModalCanvas);

        modalCtx.strokeStyle = '#000000';
        modalCtx.lineWidth = 3;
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
        modalCanvas.width = rect.width - 8;
        modalCanvas.height = 240;
        
        if (modalCtx) {
            modalCtx.strokeStyle = '#000000';
            modalCtx.lineWidth = 3;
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

    function applySignatureFromModal() {
        const signeeName = document.getElementById('modalSigneeName').value.trim();
        if (!signeeName) {
            alert('Silakan masukkan Nama Penandatangan terlebih dahulu.');
            return;
        }

        const signatureBase64 = modalCanvas.toDataURL('image/png');

        if (activeSignatureTarget === 'draft' || activeSignatureTarget === 'adjs' || activeSignatureTarget === 'dcs') {
            const target = activeSignatureTarget;
            // Set hidden inputs
            document.getElementById(`reviewed_by_${target}`).value = signeeName;
            document.getElementById(`signature_${target}`).value = signatureBase64;

            // Render preview
            document.getElementById(`sig_${target}_img`).src = signatureBase64;
            document.getElementById(`sig_${target}_name_display`).textContent = signeeName;
            
            // Toggle view
            document.getElementById(`sig_${target}_display`).style.display = 'block';
            document.getElementById(`sig_${target}_placeholder`).style.display = 'none';
        } else if (activeSignatureTarget.startsWith('rev_')) {
            const container = document.getElementById('reviewer-signatures-list');
            const targetId = activeSignatureTarget;
            const currentIdx = targetId.split('_')[1];

            // Bersihkan jika ada yang sama
            const existingItem = document.getElementById(`rev_sig_item_${currentIdx}`);
            if (existingItem) {
                existingItem.remove();
            }

            const div = document.createElement('div');
            div.className = 'existing-rev-sig-item';
            div.id = `rev_sig_item_${currentIdx}`;
            div.style.cssText = "text-align: center; display: inline-block; min-width: 80px; border: 1px dashed #ddd; padding: 4px; border-radius: 4px; position: relative;";
            
            div.innerHTML = `
                <button type="button" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: #fff; border: none; border-radius: 50%; width: 15px; height: 15px; font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; line-height: 1;" onclick="this.closest('.existing-rev-sig-item').remove()">×</button>
                <img src="${signatureBase64}" style="max-height: 40px; max-width: 70px; object-fit: contain; display:block; margin: 0 auto 3px;">
                <div style="font-size: 10px; font-weight: bold; text-align: center; font-family: sans-serif;">${signeeName}</div>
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

    // Modal / Popup Preview Gambar
    function previewImagePopup(src) {
        if (!src) return;
        const modal = document.createElement('div');
        modal.style.cssText = 'position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.85); z-index:99999; display:flex; align-items:center; justify-content:center; padding:20px; box-sizing:border-box; cursor:zoom-out;';
        modal.onclick = function() { modal.remove(); };

        const img = document.createElement('img');
        img.src = src;
        img.style.cssText = 'max-width:90%; max-height:90%; object-fit:contain; border-radius:8px; box-shadow:0 10px 40px rgba(0,0,0,0.5); border:1px solid rgba(255,255,255,0.2); background:#fff; padding:4px;';
        
        modal.appendChild(img);
        document.body.appendChild(modal);
    }
</script>
@endsection
