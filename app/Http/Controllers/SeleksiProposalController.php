<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeleksiProposalController extends Controller
{
    public function index()
    {
        // Ambil proposal yang sudah ditandai sebagai "di_seleksi" dan belum final
        $proposals = Proposal::where('di_seleksi', true)
            ->where('final_status', false)
            ->orderBy('created_at', 'asc')
            ->get();
        return view('admin.seleksi-proposal.index', compact('proposals'));
    }

    public function show(Proposal $proposal)
    {
        return view('admin.seleksi-proposal.show', compact('proposal'));
    }

    public function print(Proposal $proposal)
    {
        return view('admin.proposal.print', compact('proposal'));
    }

    public function update(Request $request, Proposal $proposal)
    {
        $userRole = Auth::user()->role;
        $forcedRole = $request->forced_role;

        $request->validate([
            'action' => 'required|in:approve,reject',
            'catatan' => 'nullable|string',
        ]);

        $columnStatus = null;
        $columnCatatan = null;

        // Tentukan target kolom: Gunakan forced_role jika admin, atau role asli jika user biasa
        $targetRole = ($userRole === 'admin' && $forcedRole) ? $forcedRole : $userRole;

        switch ($targetRole) {
            case 'admin':
            case 'spv':
                $columnStatus = 'status_spv';
                $columnCatatan = 'catatan_spv';
                break;
            case 'mo':
                $columnStatus = 'status_mo';
                $columnCatatan = 'catatan_mo';
                break;
            case 'gm':
                $columnStatus = 'status_gm';
                $columnCatatan = 'catatan_gm';
                break;
            default:
                return back()->withErrors(['role' => 'Anda tidak memiliki akses untuk menilai proposal ini.']);
        }

        if (!$columnStatus) {
            return back()->withErrors(['role' => 'Role tidak valid.']);
        }

        $proposal->update([
            $columnStatus => $request->action === 'approve' ? 'approved' : 'rejected',
            $columnCatatan => $request->catatan,
        ]);

        // Cek apakah semua sudah approve
        if ($proposal->status_spv === 'approved' && $proposal->status_mo === 'approved' && $proposal->status_gm === 'approved') {
            $proposal->update(['final_status' => true, 'status' => 'disetujui']);
        } elseif ($proposal->status_spv === 'rejected' || $proposal->status_mo === 'rejected' || $proposal->status_gm === 'rejected') {
            $proposal->update(['final_status' => true, 'status' => 'ditolak']);
        }

        return redirect()->route('admin.seleksi-proposal.index')->with('success', 'Penilaian berhasil disimpan.');
    }

    public function create()
    {
        // Ambil proposal yang belum ditandai sebagai "di_seleksi"
        $proposals = Proposal::where('di_seleksi', false)->get();
        return view('admin.seleksi-proposal.create', compact('proposals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proposal_id' => 'required|exists:proposals,id',
        ]);

        $proposal = Proposal::find($request->proposal_id);
        $proposal->update(['di_seleksi' => true]);

        return redirect()->route('admin.seleksi-proposal.index')->with('success', 'Proposal berhasil ditambahkan ke seleksi.');
    }

    public function history()
    {
        // Menampilkan proposal yang sudah selesai (final_status = true)
        $histories = Proposal::where('di_seleksi', true)
            ->where('final_status', true)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.seleksi-proposal.history', compact('histories'));
    }

    public function resetDecision(Request $request, Proposal $proposal)
    {
        $proposal->update([
            'final_status' => false,
            'status' => 'diproses',
            'status_spv' => 'pending',
            'status_mo'  => 'pending',
            'status_gm'  => 'pending',
        ]);

        return redirect()->route('admin.seleksi-proposal.index')
            ->with('success', 'Keputusan dibatalkan. Proposal kembali ke tahap seleksi.');
    }
    public function destroy(Proposal $proposal)
    {
        $proposal->update([
            'di_seleksi' => false, // Mengembalikan ke status Proposal Masuk
            // Opsional: Reset status penilaian jika ingin mulai dari awal lagi nanti
            'status_spv' => 'pending',
            'status_mo'  => 'pending',
            'status_gm'  => 'pending',
        ]);

        return redirect()->route('admin.seleksi-proposal.index')
            ->with('success', 'Proposal berhasil dibatalkan dari seleksi dan dikembalikan ke daftar masuk.');
    }
}
