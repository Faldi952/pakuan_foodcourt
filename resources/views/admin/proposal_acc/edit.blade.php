@extends('layouts.admin')

@section('title', 'Edit ACC Proposal')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit ACC Proposal</h1>
        <p>Perbarui persetujuan nomor ACC, tanggal, kuantitas, atau harga barang yang disetujui.</p>
    </div>
    <a href="{{ route('admin.proposal-acc.index') }}" class="btn-secondary">Kembali</a>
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
    .meta-box {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 24px;
    }
    .badge-diff {
        font-weight: 700;
        font-size: 10px;
        padding: 4px 8px;
        border-radius: 99px;
        text-transform: uppercase;
        display: inline-block;
    }
    .badge-sesuai {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    .badge-berbeda {
        background: rgba(245, 158, 11, 0.15);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
</style>

<div class="card-3d" style="padding: 24px;">
    <form action="{{ route('admin.proposal-acc.update', $proposalAcc->id) }}" method="POST" id="proposalAccForm">
        @csrf
        @method('PUT')
        
        <!-- Info proposal asal (Read-only) -->
        <div class="meta-box" style="background: var(--bg-subtle); border-color: var(--border-main);">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px; border-bottom:1px solid var(--border-main); padding-bottom:10px; margin-bottom:12px;">
                <h3 style="font-family:var(--font-display), sans-serif; font-size:1.05rem; font-weight:800; color:var(--text-main); margin:0;">Proposal Pengajuan Asal</h3>
                @if($proposalAcc->pengajuanProposal)
                    <span class="badge badge-purple" style="font-family:monospace; font-size:11px;">{{ $proposalAcc->pengajuanProposal->display_no_proposal }}</span>
                @endif
            </div>
            <div class="grid-responsive" style="margin-bottom: 12px;">
                <div>
                    <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Drafter</span>
                    <strong style="color:var(--text-main);">{{ $proposalAcc->pengajuanProposal->drafter ?? 'N/A' }}</strong>
                </div>
                <div>
                    <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Section</span>
                    <strong style="color:var(--text-main);">{{ $proposalAcc->pengajuanProposal->section ?? 'N/A' }}</strong>
                </div>
                <div>
                    <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Tanggal Pengajuan</span>
                    <strong style="color:var(--text-main);">{{ $proposalAcc->pengajuanProposal->date ?? 'N/A' }}</strong>
                </div>
            </div>
            <div style="margin-bottom: 12px;">
                <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Subject / Judul</span>
                <strong style="color:var(--text-main); font-size: 1.05rem;">{{ $proposalAcc->pengajuanProposal->subject ?? 'N/A' }}</strong>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-bottom: 4px;">Latar Belakang</span>
                    <div style="font-size: 0.85rem; color: var(--text-secondary); white-space: pre-wrap; background: var(--bg-surface); border: 1px solid var(--border-main); padding: 9px 11px; border-radius: 9px; min-height: 40px;">{{ $proposalAcc->pengajuanProposal->latar_belakang ?? '-' }}</div>
                </div>
                <div>
                    <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-bottom: 4px;">Tujuan</span>
                    <div style="font-size: 0.85rem; color: var(--text-secondary); white-space: pre-wrap; background: var(--bg-surface); border: 1px solid var(--border-main); padding: 9px 11px; border-radius: 9px; min-height: 40px;">{{ $proposalAcc->pengajuanProposal->tujuan ?? '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Kalkulator Selisih Dana Live -->
        <div id="live_financial_summary" style="margin-bottom: 24px; padding: 18px; border-radius: 12px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
            <h3 style="font-family:var(--font-display), sans-serif; font-size:1.1rem; font-weight:700; color:var(--text-main); border-bottom:1px solid rgba(255,255,255,0.08); padding-bottom:8px; margin-bottom:12px;">Kalkulator Anggaran Realisasi (Live)</h3>
            <div class="grid-responsive" style="margin-bottom: 10px;">
                <div>
                    <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Total Dana Dicairkan (Pengajuan)</span>
                    <strong id="live_total_pengajuan" style="color:var(--text-main); font-size: 1.15rem;">Rp {{ number_format($proposalAcc->original_total, 0, ',', '.') }}</strong>
                </div>
                <div>
                    <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Total Realisasi Belanja (Beli Barang)</span>
                    <strong id="live_total_realisasi" style="color: #10b981; font-size: 1.15rem;">Rp 0</strong>
                </div>
                <div>
                    <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Sisa / Selisih Dana (Kembalian)</span>
                    <strong id="live_total_selisih" style="color: #60a5fa; font-size: 1.15rem;">Rp 0</strong>
                </div>
            </div>
            <div id="live_selisih_info" style="display: none;"></div>
        </div>

        <!-- Bagian Form Edit ACC -->
        <div class="grid-responsive">
            <div>
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Nomor ACC *</label>
                <input type="text" name="no_acc" id="no_acc" class="input-3d @error('no_acc') border-red-500 @enderror" value="{{ old('no_acc', $proposalAcc->no_acc) }}" required>
                @error('no_acc') <p style="color:#f87171; font-size:12px; margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Tanggal ACC *</label>
                <input type="date" name="tanggal_acc" id="tanggal_acc" class="input-3d @error('tanggal_acc') border-red-500 @enderror" value="{{ old('tanggal_acc', $proposalAcc->tanggal_acc->format('Y-m-d')) }}" required>
                @error('tanggal_acc') <p style="color:#f87171; font-size:12px; margin-top:4px">{{ $message }}</p> @enderror
            </div>
            <div>
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Status Fitur</label>
                <div class="badge badge-warning" style="padding: 10px 16px; border-radius:12px; display:block; text-align:center;">
                    ⚠️ EDIT PERSETUJUAN
                </div>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Catatan Persetujuan (Opsional)</label>
            <textarea name="catatan" class="input-3d" rows="3" placeholder="Masukkan catatan ACC...">{{ old('catatan', $proposalAcc->catatan) }}</textarea>
        </div>

        <!-- Tabel Detail Item & Perbandingan Qty/Harga -->
        <div style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">Verifikasi Detail Barang (Sesuaikan Qty & Harga)</label>
                <span style="font-size: 11px; color:#C25E28;">Silakan ubah nilai Qty ACC atau Harga ACC jika terdapat perubahan.</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="table-3d" id="itemsTable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Barang</th>
                            <th style="width: 100px; text-align: center;">Qty Pengajuan</th>
                            <th style="width: 100px;">Qty ACC</th>
                            <th style="width: 130px; text-align: right;">Harga Pengajuan</th>
                            <th style="width: 150px;">Harga ACC (Rp)</th>
                            <th style="width: 110px; text-align: center;">Kesesuaian</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($proposalAcc->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $item->nama_barang }}</strong>
                                <input type="hidden" name="items[{{ $index }}][pengajuan_proposal_item_id]" value="{{ $item->pengajuan_proposal_item_id }}">
                                <input type="hidden" name="items[{{ $index }}][nama_barang]" value="{{ $item->nama_barang }}">
                            </td>
                            <td style="text-align: center; font-weight: bold; color: var(--text-muted);">{{ $item->qty_pengajuan }}</td>
                            <td>
                                <input type="number" name="items[{{ $index }}][qty_acc]" id="qty_acc_{{ $index }}" 
                                    class="input-3d" value="{{ old('items.'.$index.'.qty_acc', $item->qty_acc) }}" required min="0"
                                    style="padding: 6px 10px;"
                                    oninput="checkDifference({{ $index }}, {{ $item->qty_pengajuan }}, {{ (double)$item->harga_satuan_pengajuan }})">
                                <input type="hidden" name="items[{{ $index }}][qty_pengajuan]" value="{{ $item->qty_pengajuan }}">
                            </td>
                            <td style="text-align: right; font-weight: bold; color: var(--text-muted);">Rp {{ number_format($item->harga_satuan_pengajuan, 0, ',', '.') }}</td>
                            <td>
                                <div style="display:flex; align-items:center; gap: 4px;">
                                    <span style="font-size:12px; color:var(--text-muted)">Rp</span>
                                    <input type="number" name="items[{{ $index }}][harga_satuan_acc]" id="price_acc_{{ $index }}" 
                                        class="input-3d" value="{{ old('items.'.$index.'.harga_satuan_acc', (double)$item->harga_satuan_acc) }}" required min="0" step="0.01"
                                        style="padding: 6px 10px;"
                                        oninput="checkDifference({{ $index }}, {{ $item->qty_pengajuan }}, {{ (double)$item->harga_satuan_pengajuan }})">
                                    <input type="hidden" name="items[{{ $index }}][harga_satuan_pengajuan]" value="{{ $item->harga_satuan_pengajuan }}">
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <span id="badge_diff_{{ $index }}" class="badge-diff badge-sesuai">Sesuai</span>
                            </td>
                            <td>
                                <input type="text" name="items[{{ $index }}][keterangan]" class="input-3d" 
                                    placeholder="Ket. ACC" value="{{ old('items.'.$index.'.keterangan', $item->keterangan) }}"
                                    style="padding: 6px 10px;">
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" style="text-align:center;">Proposal ini tidak memiliki item barang.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div style="text-align: right;">
            <button type="submit" class="btn-primary" style="background: linear-gradient(135deg, #fbbf24, #d97706); box-shadow: 0 4px 16px rgba(245,158,11,0.25);">
                Perbarui Persetujuan (ACC)
            </button>
        </div>
    </form>
</div>

<script>
    const originalTotal = {{ (double)$proposalAcc->original_total }};

    // Function to visually compare requested and approved inputs
    function checkDifference(index, origQty, origPrice) {
        const qtyAccInput = document.getElementById(`qty_acc_${index}`);
        const priceAccInput = document.getElementById(`price_acc_${index}`);
        const badge = document.getElementById(`badge_diff_${index}`);

        if (!qtyAccInput || !priceAccInput) return;

        const qtyAcc = parseInt(qtyAccInput.value) || 0;
        const priceAcc = parseFloat(priceAccInput.value) || 0;

        if (qtyAcc === origQty && priceAcc === origPrice) {
            badge.className = 'badge-diff badge-sesuai';
            badge.textContent = 'Sesuai';
        } else {
            badge.className = 'badge-diff badge-berbeda';
            badge.textContent = 'Berbeda';
        }

        recalculateFinancials();
    }

    // Recalculate financial reconciliation values in real-time
    function recalculateFinancials() {
        const rows = document.querySelectorAll('#itemsTable tbody tr');
        let liveRealisasiTotal = 0;

        rows.forEach((row, index) => {
            const qtyAccInput = document.getElementById(`qty_acc_${index}`);
            const priceAccInput = document.getElementById(`price_acc_${index}`);
            if (qtyAccInput && priceAccInput) {
                const qty = parseInt(qtyAccInput.value) || 0;
                const price = parseFloat(priceAccInput.value) || 0;
                liveRealisasiTotal += (qty * price);
            }
        });

        const selisih = originalTotal - liveRealisasiTotal;

        // Update UI Text
        document.getElementById('live_total_realisasi').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(liveRealisasiTotal);
        
        const selisihEl = document.getElementById('live_total_selisih');
        const infoEl = document.getElementById('live_selisih_info');

        infoEl.style.display = 'block';

        if (selisih > 0) {
            selisihEl.style.color = '#34d399'; // Green
            selisihEl.textContent = '+Rp ' + new Intl.NumberFormat('id-ID').format(selisih);
            infoEl.style.cssText = 'margin-top: 10px; padding: 10px 12px; border-radius: 8px; font-size: 12px; font-family: sans-serif; font-weight: 500; border: 1px solid #10b981; color: #34d399; background: rgba(16,185,129,0.08); display: block;';
            infoEl.innerHTML = '📢 <strong>Sisa Uang Belanja (Uang Lebih):</strong> Terdapat kelebihan anggaran sebesar <strong>Rp ' + new Intl.NumberFormat('id-ID').format(selisih) + '</strong>. Harap kembalikan sisa uang ini ke kas keuangan Pakuan Mart.';
        } else if (selisih < 0) {
            selisihEl.style.color = '#f87171'; // Red
            selisihEl.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(selisih);
            infoEl.style.cssText = 'margin-top: 10px; padding: 10px 12px; border-radius: 8px; font-size: 12px; font-family: sans-serif; font-weight: 500; border: 1px solid #ef4444; color: #f87171; background: rgba(239,68,68,0.08); display: block;';
            infoEl.innerHTML = '📢 <strong>Anggaran Kurang (Defisit):</strong> Total belanja realisasi melebihi dana awal sebesar <strong>Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(selisih)) + '</strong>.';
        } else {
            selisihEl.style.color = '#60a5fa'; // Blue
            selisihEl.textContent = 'Rp 0';
            infoEl.style.cssText = 'margin-top: 10px; padding: 10px 12px; border-radius: 8px; font-size: 12px; font-family: sans-serif; font-weight: 500; border: 1px solid #3b82f6; color: #60a5fa; background: rgba(59,130,246,0.08); display: block;';
            infoEl.innerHTML = '📢 <strong>Dana Pas:</strong> Kuantitas dan harga yang disetujui sama persis dengan dana awal. Tidak ada pengembalian atau kekurangan uang.';
        }
    }

    // Initialize the kesesuaian badges on load
    window.addEventListener('DOMContentLoaded', () => {
        const rows = document.querySelectorAll('#itemsTable tbody tr');
        rows.forEach((row, index) => {
            const qtyAccInput = document.getElementById(`qty_acc_${index}`);
            if (qtyAccInput) {
                const origQty = parseInt(row.querySelector('input[name="items[' + index + '][qty_pengajuan]"]').value);
                const origPrice = parseFloat(row.querySelector('input[name="items[' + index + '][harga_satuan_pengajuan]"]').value);
                checkDifference(index, origQty, origPrice);
            }
        });
        recalculateFinancials();
    });
</script>
@endsection
