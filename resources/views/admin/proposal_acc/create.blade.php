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
        background: var(--bg-subtle);
        border: 1px solid var(--border-main);
        border-radius: 14px;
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
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    .badge-berbeda {
        background: rgba(245, 158, 11, 0.15);
        color: #b45309;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    /* Searchable Proposal Picker (Tactile Soft-3D) */
    .proposal-picker {
        position: relative;
    }
    .proposal-picker-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .proposal-picker-icon {
        position: absolute;
        left: 14px;
        color: var(--text-muted);
        pointer-events: none;
    }
    .proposal-picker-clear {
        position: absolute;
        right: 10px;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 1px solid var(--border-main);
        background: var(--bg-subtle);
        color: var(--text-muted);
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        line-height: 1;
        transition: all 0.15s ease;
    }
    .proposal-picker-clear:hover {
        color: #dc2626;
        border-color: #fca5a5;
    }
    .proposal-dropdown-panel {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 60;
        max-height: 310px;
        overflow-y: auto;
        background: var(--bg-surface);
        border: 1.5px solid var(--border-main);
        border-radius: 16px;
        padding: 6px;
        box-shadow: 0 4px 0 var(--card-lip), 0 18px 36px -12px rgba(19, 42, 36, 0.28);
        display: none;
    }
    .proposal-dropdown-panel.open {
        display: block;
    }
    .proposal-option-item {
        width: 100%;
        text-align: left;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 11px;
        padding: 10px 12px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        gap: 3px;
        transition: background 0.14s ease, border-color 0.14s ease;
        margin-bottom: 3px;
    }
    .proposal-option-item:hover,
    .proposal-option-item.is-highlighted {
        background: var(--table-row-hover);
        border-color: rgba(194, 94, 40, 0.35);
    }
    .proposal-option-item.is-selected {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.45);
    }
    .proposal-option-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
    }
    .proposal-option-no {
        font-family: monospace;
        font-weight: 800;
        font-size: 0.8rem;
        color: var(--accent);
        background: rgba(194, 94, 40, 0.1);
        border: 1px solid rgba(194, 94, 40, 0.22);
        padding: 2px 8px;
        border-radius: 999px;
    }
    .proposal-option-date {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 600;
    }
    .proposal-option-subject {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.3;
    }
    .proposal-option-meta {
        font-size: 0.76rem;
        color: var(--text-muted);
    }
    .proposal-dropdown-empty {
        padding: 18px 12px;
        text-align: center;
        font-size: 0.84rem;
        color: var(--text-muted);
    }
</style>

<div class="card-3d" style="padding: 24px; overflow: visible;">
    <form action="{{ route('admin.proposal-acc.store') }}" method="POST" id="proposalAccForm">
        @csrf
        
        <!-- Searchable Proposal Picker -->
        <div style="margin-bottom: 24px;">
            <label for="proposalSearchInput" style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display:block; margin-bottom: 8px;">
                Cari &amp; Pilih Pengajuan Proposal * <span style="font-weight: 500; font-size: 0.76rem;">(Ketik No Proposal, Subject, Tanggal, atau Drafter)</span>
            </label>

            <input type="hidden" name="pengajuan_proposal_id" id="pengajuan_proposal_id" value="{{ old('pengajuan_proposal_id') }}" required>

            <div class="proposal-picker" id="proposalPicker">
                <div class="proposal-picker-input-wrap">
                    <svg class="proposal-picker-icon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        id="proposalSearchInput"
                        class="input-3d @error('pengajuan_proposal_id') border-red-500 @enderror"
                        style="padding-left: 42px; padding-right: 42px;"
                        placeholder="Ketik No Proposal (misal PROP-{{ date('Ymd') }}-0001) atau Subject..."
                        autocomplete="off"
                    >
                    <button type="button" id="proposalClearBtn" class="proposal-picker-clear" title="Hapus pilihan" aria-label="Hapus pilihan">&times;</button>
                </div>

                <div class="proposal-dropdown-panel" id="proposalDropdownList" role="listbox">
                    @forelse($pengajuans as $pengajuan)
                        <button
                            type="button"
                            class="proposal-option-item"
                            data-id="{{ $pengajuan->id }}"
                            data-no="{{ $pengajuan->display_no_proposal }}"
                            data-label="{{ $pengajuan->display_no_proposal }} — {{ $pengajuan->subject }}"
                            data-search="{{ strtolower($pengajuan->display_no_proposal . ' ' . $pengajuan->subject . ' ' . $pengajuan->drafter . ' ' . $pengajuan->section . ' ' . $pengajuan->date) }}"
                            onclick="selectProposalOption(this)"
                        >
                            <div class="proposal-option-top">
                                <span class="proposal-option-no">{{ $pengajuan->display_no_proposal }}</span>
                                <span class="proposal-option-date">{{ $pengajuan->date }}</span>
                            </div>
                            <span class="proposal-option-subject">{{ $pengajuan->subject }}</span>
                            <span class="proposal-option-meta">Drafter: {{ $pengajuan->drafter }} • Section: {{ $pengajuan->section }}</span>
                        </button>
                    @empty
                        <div class="proposal-dropdown-empty">Semua pengajuan proposal sudah di-ACC atau belum ada data pengajuan.</div>
                    @endforelse
                    <div class="proposal-dropdown-empty" id="proposalNoMatch" style="display: none;">
                        Tidak ditemukan proposal yang cocok dengan kata kunci tersebut.
                    </div>
                </div>
            </div>
            @error('pengajuan_proposal_id') <p style="color:#ef4444; font-size:12px; margin-top:4px">{{ $message }}</p> @enderror
        </div>

        <!-- Detail Proposal (Akan muncul setelah proposal dipilih) -->
        <div id="proposal_details_container" style="display: none;">
            <div class="meta-box">
                <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px; border-bottom:1px solid var(--border-main); padding-bottom:10px; margin-bottom:12px;">
                    <h3 style="font-family:var(--font-display), sans-serif; font-size:1.05rem; font-weight:800; color:var(--text-main); margin:0;">Detail Pengajuan Proposal</h3>
                    <span id="meta_no_proposal" class="badge badge-purple" style="font-family:monospace; font-size:11px;">-</span>
                </div>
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
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-bottom: 4px;">Latar Belakang</span>
                        <div id="meta_latar_belakang" style="font-size: 0.85rem; color: var(--text-secondary); white-space: pre-wrap; background: var(--bg-surface); border: 1px solid var(--border-main); padding: 9px 11px; border-radius: 9px; min-height: 40px;">-</div>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-bottom: 4px;">Tujuan</span>
                        <div id="meta_tujuan" style="font-size: 0.85rem; color: var(--text-secondary); white-space: pre-wrap; background: var(--bg-surface); border: 1px solid var(--border-main); padding: 9px 11px; border-radius: 9px; min-height: 40px;">-</div>
                    </div>
                </div>
            </div>

            <!-- Kalkulator Selisih Dana Live -->
            <div id="live_financial_summary" style="margin-bottom: 24px; padding: 18px; border-radius: 14px; background: var(--bg-subtle); border: 1px solid var(--border-main);">
                <h3 style="font-family:var(--font-display), sans-serif; font-size:1.05rem; font-weight:800; color:var(--text-main); border-bottom:1px solid var(--border-main); padding-bottom:8px; margin-bottom:12px;">Kalkulator Anggaran Realisasi (Live)</h3>
                <div class="grid-responsive" style="margin-bottom: 10px;">
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Total Dana Dicairkan (Pengajuan)</span>
                        <strong id="live_total_pengajuan" style="color:var(--text-main); font-size: 1.15rem;">Rp 0</strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Total Realisasi Belanja (Beli Barang)</span>
                        <strong id="live_total_realisasi" style="color: #059669; font-size: 1.15rem;">Rp 0</strong>
                    </div>
                    <div>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">Sisa / Selisih Dana (Kembalian)</span>
                        <strong id="live_total_selisih" style="color: #2563eb; font-size: 1.15rem;">Rp 0</strong>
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
                <button type="submit" class="btn-primary" style="background: linear-gradient(155deg, #10b981, #059669); box-shadow: 0 3.5px 0 #047857;">
                    Simpan &amp; Setujui (ACC)
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    let originalTotal = 0;
    let highlightedIdx = -1;

    const pickerEl = document.getElementById('proposalPicker');
    const searchInput = document.getElementById('proposalSearchInput');
    const hiddenIdInput = document.getElementById('pengajuan_proposal_id');
    const dropdownPanel = document.getElementById('proposalDropdownList');
    const clearBtn = document.getElementById('proposalClearBtn');
    const noMatchEl = document.getElementById('proposalNoMatch');

    function getVisibleOptions() {
        return Array.from(document.querySelectorAll('.proposal-option-item')).filter(el => el.style.display !== 'none');
    }

    function openProposalDropdown() {
        if (dropdownPanel) dropdownPanel.classList.add('open');
    }

    function closeProposalDropdown() {
        if (dropdownPanel) dropdownPanel.classList.remove('open');
        highlightedIdx = -1;
        document.querySelectorAll('.proposal-option-item.is-highlighted').forEach(el => el.classList.remove('is-highlighted'));
    }

    function filterProposalOptions(query) {
        const q = (query || '').trim().toLowerCase();
        const options = Array.from(document.querySelectorAll('.proposal-option-item'));
        let visibleCount = 0;

        options.forEach(opt => {
            const hay = opt.getAttribute('data-search') || '';
            const match = !q || hay.includes(q);
            opt.style.display = match ? 'flex' : 'none';
            opt.classList.remove('is-highlighted');
            if (match) visibleCount++;
        });

        highlightedIdx = -1;
        if (noMatchEl) {
            noMatchEl.style.display = (options.length > 0 && visibleCount === 0) ? 'block' : 'none';
        }
    }

    function selectProposalOption(btn) {
        if (!btn) return;
        const id = btn.getAttribute('data-id');
        const label = btn.getAttribute('data-label');

        hiddenIdInput.value = id;
        searchInput.value = label;
        clearBtn.style.display = 'inline-flex';

        document.querySelectorAll('.proposal-option-item').forEach(el => el.classList.remove('is-selected'));
        btn.classList.add('is-selected');

        closeProposalDropdown();
        loadProposalData(id);
    }

    function clearProposalSelection() {
        hiddenIdInput.value = '';
        searchInput.value = '';
        clearBtn.style.display = 'none';
        document.querySelectorAll('.proposal-option-item').forEach(el => el.classList.remove('is-selected'));
        filterProposalOptions('');
        loadProposalData('');
        searchInput.focus();
        openProposalDropdown();
    }

    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            filterProposalOptions(this.value === (document.querySelector('.proposal-option-item.is-selected')?.getAttribute('data-label') || '') ? '' : this.value);
            openProposalDropdown();
        });

        searchInput.addEventListener('input', function() {
            const val = this.value;
            clearBtn.style.display = val ? 'inline-flex' : 'none';
            // Jika user mulai mengetik ulang, reset ID sampai user memilih item baru
            if (hiddenIdInput.value) {
                const selectedBtn = document.querySelector(`.proposal-option-item[data-id="${hiddenIdInput.value}"]`);
                if (!selectedBtn || selectedBtn.getAttribute('data-label') !== val) {
                    hiddenIdInput.value = '';
                    document.querySelectorAll('.proposal-option-item.is-selected').forEach(el => el.classList.remove('is-selected'));
                }
            }
            filterProposalOptions(val);
            openProposalDropdown();
        });

        searchInput.addEventListener('keydown', function(e) {
            const visible = getVisibleOptions();
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                openProposalDropdown();
                if (visible.length === 0) return;
                highlightedIdx = (highlightedIdx + 1) % visible.length;
                visible.forEach((el, i) => el.classList.toggle('is-highlighted', i === highlightedIdx));
                visible[highlightedIdx].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (visible.length === 0) return;
                highlightedIdx = (highlightedIdx - 1 + visible.length) % visible.length;
                visible.forEach((el, i) => el.classList.toggle('is-highlighted', i === highlightedIdx));
                visible[highlightedIdx].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Enter' && dropdownPanel.classList.contains('open')) {
                e.preventDefault();
                const target = highlightedIdx >= 0 ? visible[highlightedIdx] : visible[0];
                if (target) selectProposalOption(target);
            } else if (e.key === 'Escape') {
                closeProposalDropdown();
            }
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', clearProposalSelection);
    }

    document.addEventListener('click', function(e) {
        if (pickerEl && !pickerEl.contains(e.target)) {
            closeProposalDropdown();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const preselectedId = hiddenIdInput ? hiddenIdInput.value : '';
        if (preselectedId) {
            const matchBtn = document.querySelector(`.proposal-option-item[data-id="${preselectedId}"]`);
            if (matchBtn) {
                selectProposalOption(matchBtn);
            }
        }
    });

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
                document.getElementById('meta_no_proposal').textContent = data.display_no_proposal || data.no_proposal || '-';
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
