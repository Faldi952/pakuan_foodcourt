<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Http\Request;

class MonitoringProposalController extends Controller
{
    public function index()
    {
        // Ambil SEMUA proposal, mau disetujui atau tidak
        $proposals = Proposal::orderBy('created_at', 'desc')->get();
        return view('admin.monitoring-proposal.index', compact('proposals'));
    }
}
