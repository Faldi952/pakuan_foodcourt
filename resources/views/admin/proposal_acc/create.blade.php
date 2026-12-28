@extends('layouts.admin')

@section('title', 'Proses ACC Proposal')

@section('content')
<div class="page-header">
    <div>
        <h1>Proses ACC Proposal</h1>
        <p>Tarik data proposal pengajuan, verifikasi, dan sesuaikan kuantitas atau harga barang yang disetujui.</p>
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
    <form action="{{ route('admin.proposal-acc.store') }}" method="POST" id="proposalAccForm">
        @csrf
        
        <!-- Dropdown select pengajuan proposal -->
        <div style="margin-bottom: 24px;">
            <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 8px;">Pilih Pengajuan Proposal *</label>
            <select name="pengajuan_proposal_id" id="pengajuan_proposal_id" class="input-3d @error('pengajuan_proposal_id') border-red-500 @enderror" required onchange="loadProposalData(this.value)">
                <option value="">-- Pilih Proposal --</option>
                @foreach($pengajuans as $pengajuan)
                    <option value="{{ $pengajuan->id }}" {{ old('pengajuan_proposal_id') == $pengajuan->id ? 'selected' : '' }}>
                        {{ $pengajuan->date }} - {{ $pengajuan->subject }} (oleh: {{ $pengajuan->drafter }})
                    </option>
                @endforeach
            </select>
            @error('pengajuan_proposal_id') <p style="color:#f87171; font-size:12px; margin-top:4px">{{ $message }}</p> @enderror
        </div>

        <!-- Detail Proposal (Akan muncul setelah proposal dipilih) -->
        <div id="proposal_details_container" style="display: none;">
            <div class="meta-box">
                <h3 style="font-family:var(--font-display), sans-serif; font-size:1.1rem; font-weight:700; color:var(--text-main); border-bottom:1px solid rgba(255,255,255,0.08); padding-bottom:8px; margin-bottom:12px;">Detail Pengajuan Proposal</h3>
                <div class="grid-responsive" style="margin-bottom: 12px;">
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Drafter</span>
                        <strong id="meta_drafter" style="color:var(--text-main);">-</strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Section</span>
                        <strong id="meta_section" style="color:var(--text-main);">-</strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Tanggal Pengajuan</span>
                        <strong id="meta_date" style="color:var(--text-main);">-</strong>
                    </div>
                </div>
                <div style="margin-bottom: 12px;">
                    <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Subject / Judul</span>
                    <strong id="meta_subject" style="color:var(--text-main); font-size: 1.05rem;">-</strong>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Latar Belakang</span>
                        <div id="meta_latar_belakang" style="font-size: 0.85rem; color: #cbd5e1; white-space: pre-wrap; background: rgba(0,0,0,0.15); padding: 8px; border-radius: 6px; min-height: 40px;">-</div>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Tujuan</span>
                        <div id="meta_tujuan" style="font-size: 0.85rem; color: #cbd5e1; white-space: pre-wrap; background: rgba(0,0,0,0.15); padding: 8px; border-radius: 6px; min-height: 40px;">-</div>
                    </div>
                </div>
            </div>

            <!-- Kalkulator Selisih Dana Live -->
            <div id="live_financial_summary" style="margin-bottom: 24px; padding: 18px; border-radius: 12px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);">
                <h3 style="font-family:var(--font-display), sans-serif; font-size:1.1rem; font-weight:700; color:var(--text-main); border-bottom:1px solid rgba(255,255,255,0.08); padding-bottom:8px; margin-bottom:12px;">Kalkulator Anggaran Realisasi (Live)</h3>
                <div class="grid-responsive" style="margin-bottom: 10px;">
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Total Dana Dicairkan (Pengajuan)</span>
                        <strong id="live_total_pengajuan" style="color:var(--text-main); font-size: 1.15rem;">Rp 0</strong>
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

            <!-- Bagian Form ACC -->
            <div class="grid-responsive">
                <div>
                    <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Nomor ACC *</label>
                    <input type="text" name="no_acc" id="no_acc" class="input-3d" value="{{ old('no_acc', $suggestedNo) }}" required>
                </div>
                <div>
                    <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Tanggal ACC *</label>
                    <input type="date" name="tanggal_acc" id="tanggal_acc" class="input-3d" value="{{ old('tanggal_acc', date('Y-m-d')) }}" required>
                </div>
                <div>
                    <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Status Fitur</label>
                    <div class="badge badge-success" style="padding: 10px 16px; border-radius:12px; display:block; text-align:center;">
                        ✅ PROSES PERSETUJUAN
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 6px;">Catatan Persetujuan (Opsional)</label>
                <textarea name="catatan" class="input-3d" rows="3" placeholder="Masukkan catatan ACC..."></textarea>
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
                            <!-- Diisi secara dinamis via JS -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn-primary" style="background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 16px rgba(16,185,129,0.25);">
                    Simpan & Setujui (ACC)
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    let originalTotal = 0;

    function loadProposalData(proposalId) {
        const container = document.getElementById('proposal_details_container');
        if (!proposalId) {
            container.style.display = 'none';
            return;
        }

        // Fetch proposal details and items via AJAX
        fetch(`{{ url('/admin/proposal-acc/get-items') }}/${proposalId}`)
            .then(response => response.json())
            .then(data => {
                // Populate metadata
                document.getElementById('meta_drafter').textContent = data.drafter;
                document.getElementById('meta_section').textContent = data.section;
                document.getElementById('meta_date').textContent = data.date;
                document.getElementById('meta_subject').textContent = data.subject;
                document.getElementById('meta_latar_belakang').textContent = data.latar_belakang || '-';
                document.getElementById('meta_tujuan').textContent = data.tujuan || '-';

                // Calculate original grand total from proposal items
                originalTotal = data.items.reduce((sum, item) => sum + (parseFloat(item.total) || 0), 0);
                document.getElementById('live_total_pengajuan').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(originalTotal);

                // Populate items table
                const tbody = document.querySelector('#itemsTable tbody');
                tbody.innerHTML = '';

                if (data.items && data.items.length > 0) {
                    data.items.forEach((item, index) => {
                        const tr = document.createElement('tr');
                        
                        // Format currency utility
                        const formattedPrice = new Intl.NumberFormat('id-ID').format(parseFloat(item.harga_satuan));
                        
                        tr.innerHTML = `
                            <td>${index + 1}</td>
                            <td>
                                <strong>${item.nama_barang}</strong>
                                <input type="hidden" name="items[${index}][pengajuan_proposal_item_id]" value="${item.id}">
                                <input type="hidden" name="items[${index}][nama_barang]" value="${item.nama_barang}">
                            </td>
                            <td style="text-align: center; font-weight: bold; color: var(--text-muted);">${item.jumlah}</td>
                            <td>
                                <input type="number" name="items[${index}][qty_acc]" id="qty_acc_${index}" 
                                    class="input-3d" value="${item.jumlah}" required min="0"
                                    style="padding: 6px 10px;"
                                    oninput="checkDifference(${index}, ${item.jumlah}, ${parseFloat(item.harga_satuan)})">
                                <input type="hidden" name="items[${index}][qty_pengajuan]" value="${item.jumlah}">
                            </td>
                            <td style="text-align: right; font-weight: bold; color: var(--text-muted);">Rp ${formattedPrice}</td>
                            <td>
                                <div style="display:flex; align-items:center; gap: 4px;">
                                    <span style="font-size:12px; color:var(--text-muted)">Rp</span>
                                    <input type="number" name="items[${index}][harga_satuan_acc]" id="price_acc_${index}" 
                                        class="input-3d" value="${parseFloat(item.harga_satuan)}" required min="0" step="0.01"
                                        style="padding: 6px 10px;"
                                        oninput="checkDifference(${index}, ${item.jumlah}, ${parseFloat(item.harga_satuan)})">
                                    <input type="hidden" name="items[${index}][harga_satuan_pengajuan]" value="${item.harga_satuan}">
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <span id="badge_diff_${index}" class="badge-diff badge-sesuai">Sesuai</span>
                            </td>
                            <td>
                                <input type="text" name="items[${index}][keterangan]" class="input-3d" 
                                    placeholder="Ket. ACC" value="${item.keterangan || ''}"
                                    style="padding: 6px 10px;">
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });
                } else {
                    tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;">Proposal ini tidak memiliki item barang.</td></tr>`;
                }

                // Initial financial calculation
                recalculateFinancials();
                container.style.display = 'block';
            })
            .catch(error => {
                console.error('Error fetching proposal data:', error);
                alert('Gagal mengambil data proposal pengajuan.');
            });
    }

    // Function to visually compare requested and approved inputs
    function checkDifference(index, origQty, origPrice) {
        const qtyAccInput = document.getElementById(`qty_acc_${index}`);
        const priceAccInput = document.getElementById(`price_acc_${index}`);
        const badge = document.getElementById(`badge_diff_${index}`);

        const qtyAcc = parseInt(qtyAccInput.value) || 0;
        const priceAcc = parseFloat(priceAccInput.value) || 0;

        if (qtyAcc === origQty && priceAcc === origPrice) {
            badge.className = 'badge-diff badge-sesuai';
            badge.textContent = 'Sesuai';
        } else {
            badge.className = 'badge-diff badge-berbeda';
            badge.textContent = 'Berbeda';
        }

        // Trigger dynamic budget recalculation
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
</script>
@endsection
