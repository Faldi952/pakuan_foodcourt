<?php

namespace App\Services;

use App\Models\PengajuanProposal;
use App\Models\ProposalAcc;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MaintenanceWebhookService
{
    /**
     * Notify the Maintenance app when a maintenance-originated proposal is ACC'd or un-ACC'd.
     * Never throws so Finance workflows remain uninterrupted even if the Maintenance server is unreachable.
     *
     * @return array{applicable: bool, synced: bool, message: string}
     */
    public function notifyProposalAcc(?PengajuanProposal $pengajuanProposal, ?ProposalAcc $proposalAcc, string $status = 'Sudah Cair'): array
    {
        if (!$pengajuanProposal || ($pengajuanProposal->source_system !== 'maintenance' && empty($pengajuanProposal->external_ref))) {
            return [
                'applicable' => false,
                'synced' => false,
                'message' => '',
            ];
        }

        $baseUrl = rtrim((string) config('services.maintenance.api_url', ''), '/');
        $token = (string) config('services.maintenance.api_token', '');

        if ($baseUrl === '' || $token === '') {
            Log::warning('Skipping Maintenance ACC webhook because MAINTENANCE_API_URL or MAINTENANCE_API_TOKEN is empty.', [
                'pengajuan_proposal_id' => $pengajuanProposal->id,
                'external_ref' => $pengajuanProposal->external_ref,
            ]);

            return [
                'applicable' => true,
                'synced' => false,
                'message' => 'Sinkronisasi ke aplikasi Maintenance dilewati (MAINTENANCE_API_URL / MAINTENANCE_API_TOKEN belum diisi).',
            ];
        }

        $payload = [
            'external_ref' => $pengajuanProposal->external_ref,
            'external_proposal_id' => $pengajuanProposal->external_proposal_id,
            'external_inspection_id' => $pengajuanProposal->external_inspection_id,
            'pengajuan_proposal_id' => $pengajuanProposal->id,
            'status' => $status,
            'no_acc' => $proposalAcc?->no_acc,
            'tanggal_acc' => $proposalAcc ? (string) $proposalAcc->tanggal_acc : null,
            'approved_by' => $proposalAcc?->approved_by,
            'total_acc' => $proposalAcc ? (float) $proposalAcc->total_acc : null,
            'catatan' => $proposalAcc?->catatan,
        ];

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withHeaders([
                    'X-Integration-Token' => $token,
                ])
                ->post($baseUrl . '/api/integration/proposal-acc', $payload);

            if ($response->successful()) {
                return [
                    'applicable' => true,
                    'synced' => true,
                    'message' => $status === 'Sudah Cair'
                        ? 'Status proposal di aplikasi Maintenance otomatis diperbarui menjadi Sudah Cair.'
                        : 'Status proposal di aplikasi Maintenance diperbarui menjadi Belum Cair.',
                ];
            }

            Log::warning('Maintenance ACC webhook returned non-2xx response.', [
                'status' => $response->status(),
                'body' => $response->body(),
                'external_ref' => $pengajuanProposal->external_ref,
            ]);

            return [
                'applicable' => true,
                'synced' => false,
                'message' => 'ACC tersimpan, namun sinkronisasi ke Maintenance gagal (HTTP ' . $response->status() . ').',
            ];
        } catch (\Throwable $e) {
            Log::warning('Failed to send ACC webhook to Maintenance app.', [
                'error' => $e->getMessage(),
                'external_ref' => $pengajuanProposal->external_ref,
            ]);

            return [
                'applicable' => true,
                'synced' => false,
                'message' => 'ACC tersimpan, namun server Maintenance tidak dapat dihubungi saat ini.',
            ];
        }
    }
}
