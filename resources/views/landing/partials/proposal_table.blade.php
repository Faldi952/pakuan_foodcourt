{{-- Desktop View --}}
<div class="d-none d-md-block">
    <div class="prop-table-card">
        <div class="table-responsive" style="max-height: 460px; overflow-y: auto;">
            <table class="prop-modern-table">
                <thead>
                    <tr>
                        <th style="width: 17%">Tanggal Masuk</th>
                        <th style="width: 30%">Proposal &amp; Pengaju</th>
                        <th style="width: 18%">Kategori Usaha</th>
                        <th style="width: 17%">Target Kios</th>
                        <th style="width: 18%" class="text-center">Tahap &amp; Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proposalItems as $proposal)
                        @php
                            $finalStatus = 'Menunggu Antrean';
                            $badgeClass = 'p-status-submitted';
                            $badgeIcon = 'bi-hourglass-split';
                            $stepLevel = 1;

                            if (in_array($proposal->status, ['disetujui', 'approved'])) {
                                $finalStatus = 'Disetujui';
                                $badgeClass = 'p-status-approved';
                                $badgeIcon = 'bi-patch-check-fill';
                                $stepLevel = 3;
                            } elseif (in_array($proposal->status, ['ditolak', 'rejected'])) {
                                $finalStatus = 'Ditolak';
                                $badgeClass = 'p-status-rejected';
                                $badgeIcon = 'bi-x-octagon-fill';
                                $stepLevel = 3;
                            } else {
                                if (
                                    $proposal->status_spv == 'rejected' ||
                                    $proposal->status_mo == 'rejected' ||
                                    $proposal->status_gm == 'rejected'
                                ) {
                                    $finalStatus = 'Ditolak Seleksi';
                                    $badgeClass = 'p-status-rejected';
                                    $badgeIcon = 'bi-x-octagon-fill';
                                    $stepLevel = 3;
                                } elseif ($proposal->di_seleksi || $proposal->status == 'diproses') {
                                    $finalStatus = 'Dalam Seleksi';
                                    $badgeClass = 'p-status-process';
                                    $badgeIcon = 'bi-arrow-repeat';
                                    $stepLevel = 2;
                                } else {
                                    $finalStatus = 'Belum Diproses';
                                    $badgeClass = 'p-status-submitted';
                                    $badgeIcon = 'bi-clock-history';
                                    $stepLevel = 1;
                                }
                            }

                            $initial = strtoupper(substr(trim($proposal->nama_pengaju ?? 'P'), 0, 1));
                            $parsedDate = \Carbon\Carbon::parse($proposal->tanggal_pengajuan ?? $proposal->created_at);
                        @endphp

                        <tr class="proposal-row"
                            data-jenis="{{ strtolower($proposal->jenis_usaha ?? '') }}"
                            data-lokasi="{{ strtolower($proposal->lokasi_diinginkan ?? '') }}"
                            data-search="{{ strtolower($proposal->judul_proposal . ' ' . $proposal->nama_pengaju . ' ' . $proposal->jenis_usaha . ' ' . ($proposal->lokasi_diinginkan ?? '')) }}">
                            <td>
                                <div class="prop-date-main">
                                    <i class="bi bi-calendar3 me-1 prop-date-icon"></i>
                                    {{ $parsedDate->format('d M Y') }}
                                </div>
                                <span class="prop-date-sub">
                                    {{ $parsedDate->diffForHumans() }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="prop-avatar-circle">
                                        {{ $initial }}
                                    </div>
                                    <div>
                                        <span class="prop-title-text">{{ $proposal->judul_proposal }}</span>
                                        <div class="prop-author-text">
                                            <i class="bi bi-person-check-fill me-1"></i> {{ $proposal->nama_pengaju }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="prop-pill-category">
                                    <i class="bi bi-shop me-1"></i> {{ $proposal->jenis_usaha }}
                                </span>
                            </td>
                            <td>
                                <span class="prop-pill-location">
                                    <i class="bi bi-geo-alt-fill me-1"></i> {{ $proposal->lokasi_diinginkan ?? 'Fleksibel' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex flex-column align-items-center gap-1">
                                    <span class="prop-status-badge {{ $badgeClass }}">
                                        <i class="bi {{ $badgeIcon }} me-1"></i> {{ $finalStatus }}
                                    </span>
                                    <div class="prop-mini-steps" title="Tahap {{ $stepLevel }} dari 3">
                                        <span class="step-dot {{ $stepLevel >= 1 ? 'active' : '' }}"></span>
                                        <span class="step-line {{ $stepLevel >= 2 ? 'active' : '' }}"></span>
                                        <span class="step-dot {{ $stepLevel >= 2 ? 'active' : '' }}"></span>
                                        <span class="step-line {{ $stepLevel >= 3 ? 'active' : '' }}"></span>
                                        <span class="step-dot {{ $stepLevel >= 3 ? ($badgeClass === 'p-status-rejected' ? 'rejected' : 'approved') : '' }}"></span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="5" class="text-center py-5">
                                <div class="prop-empty-state">
                                    <div class="prop-empty-icon">
                                        <i class="bi bi-folder2-open"></i>
                                    </div>
                                    <h6 class="prop-empty-title mb-1">Belum Ada Data</h6>
                                    <p class="small text-muted mb-0">{{ $emptyText }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    <tr class="no-results-row" style="display: none;">
                        <td colspan="5" class="text-center py-5">
                            <div class="prop-empty-state">
                                <div class="prop-empty-icon">
                                    <i class="bi bi-search"></i>
                                </div>
                                <h6 class="prop-empty-title mb-1">Proposal Tidak Ditemukan</h6>
                                <p class="small text-muted mb-0">Tidak ada proposal di kategori ini yang cocok dengan filter pencarian Anda.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Mobile View (Natural Page Scroll & Tactile 3D Cards) --}}
<div class="d-block d-md-none prop-mobile-list">
    @forelse($proposalItems as $proposal)
        @php
            $finalStatus = 'Menunggu Antrean';
            $badgeClass = 'p-status-submitted';
            $badgeIcon = 'bi-clock-history';
            $stepLevel = 1;

            if (in_array($proposal->status, ['disetujui', 'approved'])) {
                $finalStatus = 'Disetujui';
                $badgeClass = 'p-status-approved';
                $badgeIcon = 'bi-patch-check-fill';
                $stepLevel = 3;
            } elseif (in_array($proposal->status, ['ditolak', 'rejected'])) {
                $finalStatus = 'Ditolak';
                $badgeClass = 'p-status-rejected';
                $badgeIcon = 'bi-x-octagon-fill';
                $stepLevel = 3;
            } else {
                if (
                    $proposal->status_spv == 'rejected' ||
                    $proposal->status_mo == 'rejected' ||
                    $proposal->status_gm == 'rejected'
                ) {
                    $finalStatus = 'Ditolak Seleksi';
                    $badgeClass = 'p-status-rejected';
                    $badgeIcon = 'bi-x-octagon-fill';
                    $stepLevel = 3;
                } elseif ($proposal->di_seleksi || $proposal->status == 'diproses') {
                    $finalStatus = 'Dalam Seleksi';
                    $badgeClass = 'p-status-process';
                    $badgeIcon = 'bi-arrow-repeat';
                    $stepLevel = 2;
                } else {
                    $finalStatus = 'Belum Diproses';
                    $badgeClass = 'p-status-submitted';
                    $badgeIcon = 'bi-clock-history';
                    $stepLevel = 1;
                }
            }

            $initial = strtoupper(substr(trim($proposal->nama_pengaju ?? 'P'), 0, 1));
            $parsedDate = \Carbon\Carbon::parse($proposal->tanggal_pengajuan ?? $proposal->created_at);
        @endphp

        <div class="prop-mobile-card proposal-card-mobile"
            data-jenis="{{ strtolower($proposal->jenis_usaha ?? '') }}"
            data-lokasi="{{ strtolower($proposal->lokasi_diinginkan ?? '') }}"
            data-search="{{ strtolower($proposal->judul_proposal . ' ' . $proposal->nama_pengaju . ' ' . $proposal->jenis_usaha . ' ' . ($proposal->lokasi_diinginkan ?? '')) }}">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                <span class="prop-date-sub">
                    <i class="bi bi-calendar3 me-1 prop-date-icon"></i>
                    {{ $parsedDate->format('d M Y') }} • {{ $parsedDate->diffForHumans() }}
                </span>
                <span class="prop-status-badge {{ $badgeClass }}">
                    <i class="bi {{ $badgeIcon }} me-1"></i> {{ $finalStatus }}
                </span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="prop-avatar-circle">
                    {{ $initial }}
                </div>
                <div class="min-w-0">
                    <h6 class="prop-title-text mb-1">{{ $proposal->judul_proposal }}</h6>
                    <div class="prop-author-text">
                        <i class="bi bi-person-check-fill me-1"></i> {{ $proposal->nama_pengaju }}
                    </div>
                </div>
            </div>

            <div class="prop-mobile-footer">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="prop-pill-category">
                        <i class="bi bi-shop me-1"></i> {{ $proposal->jenis_usaha }}
                    </span>
                    <span class="prop-pill-location">
                        <i class="bi bi-geo-alt-fill me-1"></i> {{ $proposal->lokasi_diinginkan ?? 'Fleksibel' }}
                    </span>
                </div>
                <div class="prop-mini-steps" title="Tahap {{ $stepLevel }} dari 3">
                    <span class="step-dot {{ $stepLevel >= 1 ? 'active' : '' }}"></span>
                    <span class="step-line {{ $stepLevel >= 2 ? 'active' : '' }}"></span>
                    <span class="step-dot {{ $stepLevel >= 2 ? 'active' : '' }}"></span>
                    <span class="step-line {{ $stepLevel >= 3 ? 'active' : '' }}"></span>
                    <span class="step-dot {{ $stepLevel >= 3 ? ($badgeClass === 'p-status-rejected' ? 'rejected' : 'approved') : '' }}"></span>
                </div>
            </div>
        </div>
    @empty
        <div class="prop-table-card prop-empty-state py-4 text-center">
            <div class="prop-empty-icon">
                <i class="bi bi-folder2-open"></i>
            </div>
            <h6 class="prop-empty-title mb-1">Belum Ada Data</h6>
            <p class="small text-muted mb-0">{{ $emptyText }}</p>
        </div>
    @endforelse
    <div class="no-results-mobile prop-table-card prop-empty-state py-4 text-center" style="display: none;">
        <div class="prop-empty-icon">
            <i class="bi bi-search"></i>
        </div>
        <h6 class="prop-empty-title mb-1">Proposal Tidak Ditemukan</h6>
        <p class="small text-muted mb-0">Tidak ada proposal yang cocok dengan filter pencarian Anda.</p>
    </div>
</div>
