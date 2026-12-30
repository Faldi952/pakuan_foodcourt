<?php

namespace App\Http\Controllers;

use App\Models\PengajuanProposal;
use App\Models\ProposalAcc;
use App\Models\ProposalAccItem;
use App\Services\MaintenanceWebhookService;
use Illuminate\Http\Request;

class ProposalAccController extends Controller
{
    public function index()
    {
        $proposals = ProposalAcc::with('pengajuanProposal')->latest()->get();
        return view('admin.proposal_acc.index', compact('proposals'));
    }

    public function create()
    {
        // Only load proposals that have not been approved yet
        $pengajuans = PengajuanProposal::whereDoesntHave('proposalAcc')->latest()->get();
        
        // Generate a suggested ACC Number
        $suggestedNo = 'ACC-' . date('Ymd') . '-' . str_pad((ProposalAcc::count() + 1), 4, '0', STR_PAD_LEFT);
        
        return view('admin.proposal_acc.create', compact('pengajuans', 'suggestedNo'));
    }

    public function getProposalItems($id)
    {
        $proposal = PengajuanProposal::with('items')->findOrFail($id);
        $data = $proposal->toArray();
        $data['display_no_proposal'] = $proposal->display_no_proposal;
        return response()->json($data);
    }

    public function store(Request $request, MaintenanceWebhookService $maintenanceWebhook)
    {
        $request->validate([
            'pengajuan_proposal_id' => 'required|exists:pengajuan_proposals,id',
            'no_acc' => 'required|string|unique:proposal_accs,no_acc',
            'tanggal_acc' => 'required|date',
            'catatan' => 'nullable|string',
            'items' => 'required|array',
            'items.*.nama_barang' => 'required|string',
            'items.*.qty_pengajuan' => 'required|integer',
            'items.*.harga_satuan_pengajuan' => 'required|numeric',
            'items.*.qty_acc' => 'required|integer',
            'items.*.harga_satuan_acc' => 'required|numeric',
            'items.*.keterangan' => 'nullable|string',
        ]);

        // Calculate total_acc
        $totalAcc = 0;
        foreach ($request->items as $item) {
            $totalAcc += $item['qty_acc'] * $item['harga_satuan_acc'];
        }

        $proposalAcc = ProposalAcc::create([
            'pengajuan_proposal_id' => $request->pengajuan_proposal_id,
            'no_acc' => $request->no_acc,
            'tanggal_acc' => $request->tanggal_acc,
            'catatan' => $request->catatan,
            'approved_by' => auth()->user()->name,
            'total_acc' => $totalAcc,
        ]);

        foreach ($request->items as $item) {
            $proposalAcc->items()->create([
                'pengajuan_proposal_item_id' => $item['pengajuan_proposal_item_id'] ?? null,
                'nama_barang' => $item['nama_barang'],
                'qty_pengajuan' => $item['qty_pengajuan'],
                'harga_satuan_pengajuan' => $item['harga_satuan_pengajuan'],
                'qty_acc' => $item['qty_acc'],
                'harga_satuan_acc' => $item['harga_satuan_acc'],
                'total_acc' => $item['qty_acc'] * $item['harga_satuan_acc'],
                'keterangan' => $item['keterangan'] ?? null,
            ]);
        }

        $proposalAcc->load('pengajuanProposal');
        $syncResult = $maintenanceWebhook->notifyProposalAcc($proposalAcc->pengajuanProposal, $proposalAcc, 'Sudah Cair');

        $message = 'Proposal berhasil di-ACC.';
        if ($syncResult['applicable'] && $syncResult['message']) {
            $message .= ' ' . $syncResult['message'];
        }

        return redirect()->route('admin.proposal-acc.index')->with('success', $message);
    }

    public function show(ProposalAcc $proposalAcc)
    {
        $proposalAcc->load(['pengajuanProposal', 'items']);
        return view('admin.proposal_acc.show', compact('proposalAcc'));
    }

    public function edit(ProposalAcc $proposalAcc)
    {
        $proposalAcc->load(['pengajuanProposal', 'items']);
        return view('admin.proposal_acc.edit', compact('proposalAcc'));
    }

    public function update(Request $request, ProposalAcc $proposalAcc, MaintenanceWebhookService $maintenanceWebhook)
    {
        $request->validate([
            'no_acc' => 'required|string|unique:proposal_accs,no_acc,' . $proposalAcc->id,
            'tanggal_acc' => 'required|date',
            'catatan' => 'nullable|string',
            'items' => 'required|array',
            'items.*.nama_barang' => 'required|string',
            'items.*.qty_pengajuan' => 'required|integer',
            'items.*.harga_satuan_pengajuan' => 'required|numeric',
            'items.*.qty_acc' => 'required|integer',
            'items.*.harga_satuan_acc' => 'required|numeric',
            'items.*.keterangan' => 'nullable|string',
        ]);

        // Calculate total_acc
        $totalAcc = 0;
        foreach ($request->items as $item) {
            $totalAcc += $item['qty_acc'] * $item['harga_satuan_acc'];
        }

        $proposalAcc->update([
            'no_acc' => $request->no_acc,
            'tanggal_acc' => $request->tanggal_acc,
            'catatan' => $request->catatan,
            'total_acc' => $totalAcc,
        ]);

        // Delete existing items and recreate
        $proposalAcc->items()->delete();

        foreach ($request->items as $item) {
            $proposalAcc->items()->create([
                'pengajuan_proposal_item_id' => $item['pengajuan_proposal_item_id'] ?? null,
                'nama_barang' => $item['nama_barang'],
                'qty_pengajuan' => $item['qty_pengajuan'],
                'harga_satuan_pengajuan' => $item['harga_satuan_pengajuan'],
                'qty_acc' => $item['qty_acc'],
                'harga_satuan_acc' => $item['harga_satuan_acc'],
                'total_acc' => $item['qty_acc'] * $item['harga_satuan_acc'],
                'keterangan' => $item['keterangan'] ?? null,
            ]);
        }

        $proposalAcc->load('pengajuanProposal');
        $syncResult = $maintenanceWebhook->notifyProposalAcc($proposalAcc->pengajuanProposal, $proposalAcc, 'Sudah Cair');

        $message = 'Persetujuan Proposal berhasil diperbarui.';
        if ($syncResult['applicable'] && $syncResult['message']) {
            $message .= ' ' . $syncResult['message'];
        }

        return redirect()->route('admin.proposal-acc.index')->with('success', $message);
    }

    public function print(ProposalAcc $proposalAcc)
    {
        $proposalAcc->load(['pengajuanProposal', 'items']);
        return view('admin.proposal_acc.print', compact('proposalAcc'));
    }

    public function destroy(ProposalAcc $proposalAcc, MaintenanceWebhookService $maintenanceWebhook)
    {
        $pengajuanProposal = $proposalAcc->pengajuanProposal;
        $proposalAcc->delete();

        $syncResult = $maintenanceWebhook->notifyProposalAcc($pengajuanProposal, null, 'Belum Cair');

        $message = 'Data ACC Proposal berhasil dihapus.';
        if ($syncResult['applicable'] && $syncResult['message']) {
            $message .= ' ' . $syncResult['message'];
        }

        return redirect()->route('admin.proposal-acc.index')->with('success', $message);
    }
}
