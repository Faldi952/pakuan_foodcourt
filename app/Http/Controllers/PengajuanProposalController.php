<?php

namespace App\Http\Controllers;

use App\Models\PengajuanProposal;
use App\Models\PengajuanProposalItem;
use Illuminate\Http\Request;

class PengajuanProposalController extends Controller
{
    public function index()
    {
        $proposals = PengajuanProposal::with('proposalAcc')->latest()->get();
        return view('admin.pengajuan_proposal.index', compact('proposals'));
    }

    public function create()
    {
        $suggestedNo = PengajuanProposal::generateNoProposal();
        return view('admin.pengajuan_proposal.create', compact('suggestedNo'));
    }

    public function store(Request $request)
    {
        $hasNoProposalCol = \Illuminate\Support\Facades\Schema::hasColumn('pengajuan_proposals', 'no_proposal');

        $rules = [
            'drafter' => 'required|string',
            'section' => 'required|string',
            'date' => 'required|date',
            'subject' => 'required|string',
            'items.*.nama_barang' => 'required|string',
            'items.*.jumlah' => 'required|numeric',
            'items.*.harga_satuan' => 'required|numeric',
            'items.*.keterangan' => 'nullable|string',
            'items.*.foto' => 'nullable|string',
            'items.*.foto_rusak' => 'nullable|string',
            'items.*.foto_beli' => 'nullable|string',
        ];

        if ($hasNoProposalCol) {
            $rules['no_proposal'] = 'nullable|string|max:100|unique:pengajuan_proposals,no_proposal';
        }

        $request->validate($rules);

        $data = $request->except('items');
        if ($hasNoProposalCol) {
            $data['no_proposal'] = trim((string) ($data['no_proposal'] ?? '')) !== ''
                ? trim($data['no_proposal'])
                : PengajuanProposal::generateNoProposal($request->date);
        } else {
            unset($data['no_proposal']);
        }

        $proposal = PengajuanProposal::create($data);

        if ($request->has('items')) {
            foreach ($request->items as $item) {
                $item['total'] = $item['jumlah'] * $item['harga_satuan'];
                $proposal->items()->create([
                    'nama_barang' => $item['nama_barang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'total' => $item['total'],
                    'keterangan' => $item['keterangan'] ?? null,
                    'foto' => $item['foto'] ?? null,
                    'foto_rusak' => $item['foto_rusak'] ?? null,
                    'foto_beli' => $item['foto_beli'] ?? null,
                ]);
            }
        }

        return redirect()->route('admin.pengajuan-proposal.index')->with('success', 'Pengajuan Proposal berhasil ditambahkan.');
    }

    public function show(PengajuanProposal $pengajuanProposal)
    {
        $pengajuanProposal->load('items');
        return view('admin.pengajuan_proposal.show', compact('pengajuanProposal'));
    }

    public function edit(PengajuanProposal $pengajuanProposal)
    {
        $pengajuanProposal->load('items');
        return view('admin.pengajuan_proposal.edit', compact('pengajuanProposal'));
    }

    public function update(Request $request, PengajuanProposal $pengajuanProposal)
    {
        $hasNoProposalCol = \Illuminate\Support\Facades\Schema::hasColumn('pengajuan_proposals', 'no_proposal');

        $rules = [
            'drafter' => 'required|string',
            'section' => 'required|string',
            'date' => 'required|date',
            'subject' => 'required|string',
            'items.*.nama_barang' => 'required|string',
            'items.*.jumlah' => 'required|numeric',
            'items.*.harga_satuan' => 'required|numeric',
            'items.*.keterangan' => 'nullable|string',
            'items.*.foto' => 'nullable|string',
            'items.*.foto_rusak' => 'nullable|string',
            'items.*.foto_beli' => 'nullable|string',
        ];

        if ($hasNoProposalCol) {
            $rules['no_proposal'] = 'nullable|string|max:100|unique:pengajuan_proposals,no_proposal,' . $pengajuanProposal->id;
        }

        $request->validate($rules);

        $data = $request->except('items');
        if ($hasNoProposalCol) {
            $data['no_proposal'] = trim((string) ($data['no_proposal'] ?? '')) !== ''
                ? trim($data['no_proposal'])
                : ($pengajuanProposal->no_proposal ?: PengajuanProposal::generateNoProposal($request->date));
        } else {
            unset($data['no_proposal']);
        }
        if (!$request->has('reviewed_signatures')) {
            $data['reviewed_signatures'] = null;
        }

        $pengajuanProposal->update($data);

        $pengajuanProposal->items()->delete();
        if ($request->has('items')) {
            foreach ($request->items as $item) {
                $item['total'] = $item['jumlah'] * $item['harga_satuan'];
                $pengajuanProposal->items()->create([
                    'nama_barang' => $item['nama_barang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'total' => $item['total'],
                    'keterangan' => $item['keterangan'] ?? null,
                    'foto' => $item['foto'] ?? null,
                    'foto_rusak' => $item['foto_rusak'] ?? null,
                    'foto_beli' => $item['foto_beli'] ?? null,
                ]);
            }
        }

        return redirect()->route('admin.pengajuan-proposal.index')->with('success', 'Pengajuan Proposal berhasil diperbarui.');
    }

    public function destroy(PengajuanProposal $pengajuanProposal)
    {
        $pengajuanProposal->delete();
        return redirect()->route('admin.pengajuan-proposal.index')->with('success', 'Pengajuan Proposal berhasil dihapus.');
    }

    public function print(PengajuanProposal $pengajuanProposal)
    {
        $pengajuanProposal->load('items');
        return view('admin.pengajuan_proposal.print', compact('pengajuanProposal'));
    }

    public function storeSignatures(Request $request, PengajuanProposal $pengajuanProposal)
    {
        $data = $request->only([
            'reviewed_by_draft', 'signature_draft',
            'reviewed_by_adjs', 'signature_adjs',
            'reviewed_by_dcs', 'signature_dcs',
            'reviewed_signatures'
        ]);

        if (!$request->has('reviewed_signatures')) {
            $data['reviewed_signatures'] = null;
        }

        $pengajuanProposal->update($data);

        return redirect()->route('admin.pengajuan-proposal.show', $pengajuanProposal->id)
            ->with('success', 'Tanda tangan berhasil disimpan langsung.');
    }
}
