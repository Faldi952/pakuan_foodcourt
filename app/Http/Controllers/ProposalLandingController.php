<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProposalLandingController extends Controller
{
    public function index()
    {
        $proposals = Proposal::where('is_landing', true)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.proposal_landing.index', compact('proposals'));
    }

    public function show($id)
    {
        $proposal = Proposal::where('is_landing', true)->findOrFail($id);
        
        return view('admin.proposal_landing.show', compact('proposal'));
    }

    public function update(Request $request, $id)
    {
        $proposal = Proposal::where('is_landing', true)->findOrFail($id);

        $request->validate([
            'status' => 'required|in:diajukan,diproses,disetujui,ditolak',
            'catatan' => 'nullable|string',
        ]);

        $proposal->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('admin.proposal-landing.index')
            ->with('success', 'Status proposal landing berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $proposal = Proposal::where('is_landing', true)->findOrFail($id);

        $hostingerPublicHtml = base_path('../public_html');
        $isHostinger = is_dir($hostingerPublicHtml);
        $publicStorageBase = $isHostinger ? $hostingerPublicHtml . '/storage' : public_path('storage');

        if ($proposal->foto_menu_path) {
            $photos = json_decode($proposal->foto_menu_path, true);
            if (is_array($photos)) {
                foreach ($photos as $photo) {
                    if ($photo) {
                        @unlink($publicStorageBase . '/' . $photo);
                    }
                }
            } else {
                @unlink($publicStorageBase . '/' . $proposal->foto_menu_path);
            }
        }
        if ($proposal->file_proposal_path) {
            @unlink($publicStorageBase . '/' . $proposal->file_proposal_path);
        }

        $proposal->delete();

        return redirect()->route('admin.proposal-landing.index')
            ->with('success', 'Proposal landing berhasil dihapus.');
    }
}
