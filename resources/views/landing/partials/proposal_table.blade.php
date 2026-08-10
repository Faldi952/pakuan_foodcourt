{{-- Desktop View --}}
<div class="d-none d-md-block reveal-3d">
    <div class="table-card-3d">
        <div class="table-responsive" style="max-height: 380px; overflow-y: auto;">
            <table class="table-3d">
                <thead>
                    <tr>
                        <th style="width: 20%">Tanggal</th>
                        <th style="width: 25%">Judul Proposal</th>
                        <th style="width: 20%">Jenis Usaha</th>
                        <th style="width: 20%">Lokasi Kios</th>
                        <th style="width: 15%" class="text-center">Status Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proposalItems as $proposal)
                        @php
                            $finalStatus = 'Menunggu Konfirmasi';
                            $badgeClass = 'status-pending';

                            if (in_array($proposal->status, ['disetujui', 'approved'])) {
                                $finalStatus = 'DISETUJUI';
                                $badgeClass = 'status-approved';
                            } elseif (in_array($proposal->status, ['ditolak', 'rejected'])) {
                                $finalStatus = 'DITOLAK';
                                $badgeClass = 'status-rejected';
                            } else {
                                if (
                                    $proposal->status_spv == 'rejected' ||
                                    $proposal->status_mo == 'rejected' ||
                                    $proposal->status_gm == 'rejected'
                                ) {
                                    $finalStatus = 'DITOLAK (SELEKSI)';
                                    $badgeClass = 'status-rejected';
                                } elseif ($proposal->di_seleksi || $proposal->status == 'diproses') {
                                    $finalStatus = 'DALAM SELEKSI';
                                    $badgeClass = 'status-process';
                                } else {
                                    $finalStatus = 'BELUM DIPROSES';
                                    $badgeClass = 'status-submitted';
                                }
                            }
                        @endphp

                        <tr class="proposal-row" data-search="{{ strtolower($proposal->judul_proposal . ' ' . $proposal->nama_pengaju . ' ' . $proposal->jenis_usaha . ' ' . ($proposal->lokasi_diinginkan ?? '')) }}">
                            <td>
                                <div class="fw-bold" style="color: #000000 !important;">
                                    {{ \Carbon\Carbon::parse($proposal->tanggal_pengajuan ?? $proposal->created_at)->format('d M Y') }}
                                </div>
                                <small style="color: #000000 !important; opacity: 0.7;">
                                    {{ \Carbon\Carbon::parse($proposal->tanggal_pengajuan ?? $proposal->created_at)->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <span class="fw-bold d-block"
                                    style="color: #000000 !important;">{{ $proposal->judul_proposal }}</span>
                                <small style="color: #000000 !important; opacity: 0.7;">
                                    <i class="bi bi-person me-1"></i> {{ $proposal->nama_pengaju }}
                                </small>
                            </td>
                            <td>
                                <span class="jenis-badge-3d" style="color: #000000 !important; border-color: rgba(0, 0, 0, 0.12); background: rgba(0, 0, 0, 0.04);">
                                    <i class="bi bi-shop me-1" style="color: #000000 !important;"></i> {{ $proposal->jenis_usaha }}
                                </span>
                            </td>
                            <td>
                                <span class="jenis-badge-3d" style="color: #000000 !important; border-color: rgba(0, 0, 0, 0.12); background: rgba(0, 0, 0, 0.04);">
                                    <i class="bi bi-geo-alt-fill me-1" style="color: #000000 !important;"></i> {{ $proposal->lokasi_diinginkan ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="status-badge-3d {{ $badgeClass }}">
                                    {{ $finalStatus }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox mb-2 d-block" style="font-size: 2rem;"></i>
                                {{ $emptyText }}
                            </td>
                        </tr>
                    @endforelse
                    <tr class="no-results-row" style="display: none;">
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-search mb-2 d-block" style="font-size: 2rem;"></i>
                            Tidak ada proposal yang cocok dengan pencarian Anda.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Mobile View --}}
<div class="d-block d-md-none" style="max-height: 380px; overflow-y: auto; padding: 2px;">
    @forelse($proposalItems as $proposal)
        @php
            $finalStatus = 'Menunggu Konfirmasi';
            $badgeClass = 'status-pending';

            if (in_array($proposal->status, ['disetujui', 'approved'])) {
                $finalStatus = 'DISETUJUI';
                $badgeClass = 'status-approved';
            } elseif (in_array($proposal->status, ['ditolak', 'rejected'])) {
                $finalStatus = 'DITOLAK';
                $badgeClass = 'status-rejected';
            } else {
                if (
                    $proposal->status_spv == 'rejected' ||
                    $proposal->status_mo == 'rejected' ||
                    $proposal->status_gm == 'rejected'
                ) {
                    $finalStatus = 'DITOLAK (SELEKSI)';
                    $badgeClass = 'status-rejected';
                } elseif ($proposal->di_seleksi || $proposal->status == 'diproses') {
                    $finalStatus = 'DALAM SELEKSI';
                    $badgeClass = 'status-process';
                } else {
                    $finalStatus = 'BELUM DIPROSES';
                    $badgeClass = 'status-submitted';
                }
            }
        @endphp

        <div class="mobile-proposal-card proposal-card-mobile reveal" data-search="{{ strtolower($proposal->judul_proposal . ' ' . $proposal->nama_pengaju . ' ' . $proposal->jenis_usaha . ' ' . ($proposal->lokasi_diinginkan ?? '')) }}">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="small" style="color: #000000 !important; opacity: 0.7;">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ \Carbon\Carbon::parse($proposal->tanggal_pengajuan ?? $proposal->created_at)->format('d M Y') }}
                </div>
                <span class="status-badge-3d {{ $badgeClass }}" style="font-size: 0.7rem;">
                    {{ $finalStatus }}
                </span>
            </div>

            <h5 class="fw-bold mb-1" style="color: #000000 !important;">{{ $proposal->judul_proposal }}</h5>
            <p class="small mb-3" style="color: #000000 !important; opacity: 0.7;">
                <i class="bi bi-person me-1"></i> {{ $proposal->nama_pengaju }}
            </p>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="jenis-badge-3d small" style="color: #000000 !important; border-color: rgba(0, 0, 0, 0.12); background: rgba(0, 0, 0, 0.04);">
                    <i class="bi bi-shop me-1" style="color: #000000 !important;"></i> {{ $proposal->jenis_usaha }}
                </span>
                @if($proposal->lokasi_diinginkan)
                    <span class="jenis-badge-3d small" style="color: #000000 !important; border-color: rgba(0, 0, 0, 0.12); background: rgba(0, 0, 0, 0.04);">
                        <i class="bi bi-geo-alt-fill me-1" style="color: #000000 !important;"></i> {{ $proposal->lokasi_diinginkan }}
                    </span>
                @endif
            </div>
        </div>
    @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox mb-2 d-block" style="font-size: 2rem;"></i>
            <p>{{ $emptyText }}</p>
        </div>
    @endforelse
    <div class="no-results-mobile text-center py-5 text-muted" style="display: none;">
        <i class="bi bi-search mb-2 d-block" style="font-size: 2rem;"></i>
        <p>Tidak ada proposal yang cocok dengan pencarian Anda.</p>
    </div>
</div>
