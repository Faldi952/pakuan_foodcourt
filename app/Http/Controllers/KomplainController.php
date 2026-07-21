<?php
namespace App\Http\Controllers;

use App\Models\Komplain;
use Illuminate\Http\Request;

class KomplainController extends Controller
{
    public function index()
    {
        $komplains = Komplain::orderBy('tanggal', 'desc')->get();
        return view('admin.komplain.index', compact('komplains'));
    }

    public function create()
    {
        return view('admin.komplain.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_pelapor' => 'required|string|max:255',
            'isi_komplain' => 'required',
        ]);

        Komplain::create($request->all());
        return redirect()->route('admin.komplain.index')->with('success', 'Komplain berhasil dicatat.');
    }

    public function edit(Komplain $komplain)
    {
        return view('admin.komplain.edit', compact('komplain'));
    }

    public function update(Request $request, Komplain $komplain)
    {
        $request->validate([
            'status' => 'required',
            'solusi' => 'nullable'
        ]);

        $komplain->update($request->all());
        return redirect()->route('admin.komplain.index')->with('success', 'Data komplain diperbarui.');
    }

    public function destroy(Komplain $komplain)
    {
        $komplain->delete();
        return redirect()->route('admin.komplain.index')->with('success', 'Data komplain dihapus.');
    }
}
