<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PengajuanProposal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MaintenanceIntegrationController extends Controller
{
    /**
     * Validate shared secret token from Maintenance app.
     */
    private function authorizeToken(Request $request): ?JsonResponse
    {
        $configuredToken = (string) config('services.maintenance.api_token', '');

        if ($configuredToken === '') {
            Log::error('Maintenance integration token is not configured (MAINTENANCE_API_TOKEN is empty).');

            return response()->json([
                'success' => false,
                'message' => 'Integrasi belum dikonfigurasi di server Pakuan Food Court (MAINTENANCE_API_TOKEN kosong).',
            ], 503);
        }

        $providedToken = (string) ($request->header('X-Integration-Token') ?: $request->bearerToken() ?: '');

        if ($providedToken === '' || !hash_equals($configuredToken, $providedToken)) {
            return response()->json([
                'success' => false,
                'message' => 'Token integrasi tidak valid.',
            ], 401);
        }

        return null;
    }

    /**
     * Receive a proposal draft from Monitoring Maintenance Pakuan Food Court.
     * Idempotent by external_ref so retries never create duplicates.
     */
    public function store(Request $request): JsonResponse
    {
        if ($authError = $this->authorizeToken($request)) {
            return $authError;
        }

        $validated = $request->validate([
            'external_ref' => 'required|string|max:100',
            'external_inspection_id' => 'nullable|integer',
            'external_proposal_id' => 'nullable|integer',
            'drafter' => 'required|string|max:255',
            'section' => 'required|string|max:255',
            'date' => 'required|date',
            'subject' => 'required|string|max:255',
            'latar_belakang' => 'nullable|string',
            'tujuan' => 'nullable|string',
            'effective_periode' => 'nullable|string|max:255',
            'reviewed_by_draft' => 'nullable|string|max:255',
            'signature_draft' => 'nullable|string',
            'reviewed_signatures' => 'nullable|array',
            'reviewed_signatures.*.name' => 'nullable|string|max:255',
            'reviewed_signatures.*.signature' => 'nullable|string',
            'photo_attachment' => 'nullable|string',
            'force_update' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.nama_barang' => 'required|string|max:255',
            'items.*.jumlah' => 'required|numeric|min:1',
            'items.*.harga_satuan' => 'nullable|numeric|min:0',
            'items.*.keterangan' => 'nullable|string|max:255',
            'items.*.foto' => 'nullable|string',
            'items.*.foto_rusak' => 'nullable|string',
            'items.*.foto_beli' => 'nullable|string',
        ]);

        try {
            $result = DB::transaction(function () use ($validated) {
                $existing = PengajuanProposal::with('proposalAcc')
                    ->where('external_ref', $validated['external_ref'])
                    ->first();

                if ($existing) {
                    // Never overwrite a proposal that Finance has already ACC'd
                    if ($existing->proposalAcc) {
                        return [
                            'proposal' => $existing,
                            'created' => false,
                            'already_acc' => true,
                        ];
                    }

                    $updatePayload = [
                        'external_inspection_id' => $validated['external_inspection_id'] ?? $existing->external_inspection_id,
                        'external_proposal_id' => $validated['external_proposal_id'] ?? $existing->external_proposal_id,
                    ];

                    if (!empty($validated['force_update'])) {
                        $updatePayload = array_merge($updatePayload, [
                            'drafter' => $validated['drafter'],
                            'section' => $validated['section'],
                            'date' => $validated['date'],
                            'subject' => $validated['subject'],
                            'latar_belakang' => $validated['latar_belakang'] ?? $existing->latar_belakang,
                            'tujuan' => $validated['tujuan'] ?? $existing->tujuan,
                            'effective_periode' => $validated['effective_periode'] ?? $existing->effective_periode,
                            'reviewed_by_draft' => $validated['reviewed_by_draft'] ?? $existing->reviewed_by_draft,
                            'signature_draft' => $validated['signature_draft'] ?? $existing->signature_draft,
                            'reviewed_signatures' => $validated['reviewed_signatures'] ?? $existing->reviewed_signatures,
                            'photo_attachment' => $validated['photo_attachment'] ?? $existing->photo_attachment,
                        ]);

                        $existing->items()->delete();
                        $this->createItems($existing, $validated['items']);
                    }

                    $existing->update($updatePayload);
                    $existing->load('proposalAcc');

                    return [
                        'proposal' => $existing,
                        'created' => false,
                        'already_acc' => false,
                    ];
                }

                $proposal = PengajuanProposal::create([
                    'source_system' => 'maintenance',
                    'external_ref' => $validated['external_ref'],
                    'external_inspection_id' => $validated['external_inspection_id'] ?? null,
                    'external_proposal_id' => $validated['external_proposal_id'] ?? null,
                    'reviewed_by_draft' => $validated['reviewed_by_draft'] ?? $validated['drafter'],
                    'drafter' => $validated['drafter'],
                    'section' => $validated['section'],
                    'date' => $validated['date'],
                    'subject' => $validated['subject'],
                    'latar_belakang' => $validated['latar_belakang'] ?? null,
                    'tujuan' => $validated['tujuan'] ?? null,
                    'effective_periode' => $validated['effective_periode'] ?? null,
                    'signature_draft' => $validated['signature_draft'] ?? null,
                    'reviewed_signatures' => $validated['reviewed_signatures'] ?? null,
                    'photo_attachment' => $validated['photo_attachment'] ?? null,
                ]);

                $this->createItems($proposal, $validated['items']);

                return [
                    'proposal' => $proposal,
                    'created' => true,
                    'already_acc' => false,
                ];
            });

            /** @var PengajuanProposal $proposal */
            $proposal = $result['proposal'];
            $acc = $proposal->proposalAcc;

            return response()->json([
                'success' => true,
                'created' => $result['created'],
                'already_acc' => $result['already_acc'],
                'pengajuan_proposal_id' => $proposal->id,
                'external_ref' => $proposal->external_ref,
                'admin_url' => route('admin.pengajuan-proposal.show', $proposal->id),
                'edit_url' => route('admin.pengajuan-proposal.edit', $proposal->id),
                'is_acc' => (bool) $acc,
                'acc' => $acc ? [
                    'id' => $acc->id,
                    'no_acc' => $acc->no_acc,
                    'tanggal_acc' => (string) $acc->tanggal_acc,
                    'approved_by' => $acc->approved_by,
                    'total_acc' => (float) $acc->total_acc,
                    'catatan' => $acc->catatan,
                ] : null,
            ], $result['created'] ? 201 : 200);
        } catch (\Throwable $e) {
            Log::error('Failed to store maintenance proposal integration payload.', [
                'external_ref' => $validated['external_ref'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan pengajuan proposal dari Maintenance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check ACC status for a previously synced maintenance proposal.
     */
    public function status(Request $request, string $externalRef): JsonResponse
    {
        if ($authError = $this->authorizeToken($request)) {
            return $authError;
        }

        $proposal = PengajuanProposal::with('proposalAcc')
            ->where('external_ref', $externalRef)
            ->first();

        if (!$proposal) {
            return response()->json([
                'success' => false,
                'found' => false,
                'message' => 'Pengajuan proposal tidak ditemukan di Pakuan Food Court.',
            ], 404);
        }

        $acc = $proposal->proposalAcc;

        return response()->json([
            'success' => true,
            'found' => true,
            'pengajuan_proposal_id' => $proposal->id,
            'external_ref' => $proposal->external_ref,
            'admin_url' => route('admin.pengajuan-proposal.show', $proposal->id),
            'edit_url' => route('admin.pengajuan-proposal.edit', $proposal->id),
            'is_acc' => (bool) $acc,
            'status' => $acc ? 'Sudah Cair' : 'Belum Cair',
            'acc' => $acc ? [
                'id' => $acc->id,
                'no_acc' => $acc->no_acc,
                'tanggal_acc' => (string) $acc->tanggal_acc,
                'approved_by' => $acc->approved_by,
                'total_acc' => (float) $acc->total_acc,
                'catatan' => $acc->catatan,
            ] : null,
        ]);
    }

    private function createItems(PengajuanProposal $proposal, array $items): void
    {
        foreach ($items as $item) {
            $jumlah = (int) $item['jumlah'];
            $hargaSatuan = (float) ($item['harga_satuan'] ?? 0);

            $proposal->items()->create([
                'nama_barang' => $item['nama_barang'],
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'total' => $jumlah * $hargaSatuan,
                'keterangan' => $item['keterangan'] ?? null,
                'foto' => $item['foto'] ?? null,
                'foto_rusak' => $item['foto_rusak'] ?? null,
                'foto_beli' => $item['foto_beli'] ?? null,
            ]);
        }
    }
}
