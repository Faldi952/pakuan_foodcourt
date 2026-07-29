<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProposalController extends Controller
{
    public function index(Request $request)
    {
        $query = Proposal::query();
        
        if ($request->filled('jenis_usaha')) {
            $query->where('jenis_usaha', $request->jenis_usaha);
        }
        
        $sortDate = $request->query('sort_date', 'desc');
        if (!in_array($sortDate, ['asc', 'desc'])) {
            $sortDate = 'desc';
        }
        
        $proposals = $query->orderBy('tanggal_pengajuan', $sortDate)->get();
        
        $jenisUsahaList = Proposal::select('jenis_usaha')
            ->distinct()
            ->whereNotNull('jenis_usaha')
            ->where('jenis_usaha', '!=', '')
            ->pluck('jenis_usaha');
            
        return view('admin.proposal.index', compact('proposals', 'sortDate', 'jenisUsahaList'));
    }

    public function create()
    {
        return view('admin.proposal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_proposal' => 'required|string|max:255',
            'nama_pengaju' => 'required|string|max:255',
            'email_pengaju' => 'required|email|max:255',
            'no_telepon' => 'required|string|max:15',
            'deskripsi_usaha' => 'required|string',
            'jenis_usaha' => 'required|string|max:255',
            'modal_usaha' => 'required|numeric|min:0',
            'lokasi_diinginkan' => 'nullable|string|max:255',
            'tanggal_pengajuan' => 'required|date',
            'file_proposal' => 'nullable|file|mimes:pdf,doc,docx|max:10240', // max 10MB
        ]);

        $filePath = null;
        if ($request->hasFile('file_proposal')) {
            $filePath = $request->file('file_proposal')->store('proposal-files', 'public');
        }

        Proposal::create([
            'judul_proposal' => $request->judul_proposal,
            'nama_pengaju' => $request->nama_pengaju,
            'email_pengaju' => $request->email_pengaju,
            'no_telepon' => $request->no_telepon,
            'deskripsi_usaha' => $request->deskripsi_usaha,
            'jenis_usaha' => $request->jenis_usaha,
            'modal_usaha' => $request->modal_usaha,
            'lokasi_diinginkan' => $request->lokasi_diinginkan,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'file_proposal_path' => $filePath,
        ]);

        return redirect()->route('admin.proposal.index')->with('success', 'Proposal berhasil ditambahkan.');
    }

    public function show(Proposal $proposal)
    {
        return view('admin.proposal.show', compact('proposal'));
    }

    public function print(Proposal $proposal)
    {
        return view('admin.proposal.print', compact('proposal'));
    }

    public function edit(Proposal $proposal)
    {
        return view('admin.proposal.edit', compact('proposal'));
    }

    public function update(Request $request, Proposal $proposal)
    {
        $request->validate([
            'judul_proposal' => 'required|string|max:255',
            'nama_pengaju' => 'required|string|max:255',
            'email_pengaju' => 'required|email|max:255',
            'no_telepon' => 'required|string|max:15',
            'deskripsi_usaha' => 'required|string',
            'jenis_usaha' => 'required|string|max:255',
            'modal_usaha' => 'required|numeric|min:0',
            'lokasi_diinginkan' => 'nullable|string|max:255',
            'tanggal_pengajuan' => 'required|date',
            'status' => 'required|in:diajukan,diproses,disetujui,ditolak',
            'catatan' => 'nullable|string',
            'file_proposal' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $filePath = $proposal->file_proposal_path;
        if ($request->hasFile('file_proposal')) {
            // Hapus file lama jika ada
            if ($proposal->file_proposal_path) {
                Storage::disk('public')->delete($proposal->file_proposal_path);
            }
            $filePath = $request->file('file_proposal')->store('proposal-files', 'public');
        }

        $proposal->update([
            'judul_proposal' => $request->judul_proposal,
            'nama_pengaju' => $request->nama_pengaju,
            'email_pengaju' => $request->email_pengaju,
            'no_telepon' => $request->no_telepon,
            'deskripsi_usaha' => $request->deskripsi_usaha,
            'jenis_usaha' => $request->jenis_usaha,
            'modal_usaha' => $request->modal_usaha,
            'lokasi_diinginkan' => $request->lokasi_diinginkan,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'status' => $request->status,
            'catatan' => $request->catatan,
            'file_proposal_path' => $filePath,
        ]);

        return redirect()->route('admin.proposal.index')->with('success', 'Proposal berhasil diperbarui.');
    }

    public function destroy(Proposal $proposal)
    {
        // Hapus file jika ada
        if ($proposal->file_proposal_path) {
            Storage::disk('public')->delete($proposal->file_proposal_path);
        }

        $proposal->delete();

        return redirect()->route('admin.proposal.index')->with('success', 'Proposal berhasil dihapus.');
    }
}
