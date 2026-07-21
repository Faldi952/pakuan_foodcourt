<?php

namespace App\Http\Controllers;

use App\Models\SaranKritik;
use Illuminate\Http\Request;

class SaranKritikController extends Controller
{
    public function index()
    {
        // Ambil data terbaru dengan pagination
        $items = SaranKritik::latest()->paginate(10);
        return view('admin.saran.index', compact('items'));
    }

    public function destroy($id)
    {
        SaranKritik::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'nullable|numeric', // Opsional
            'pesan' => 'required|string',
        ]);

        SaranKritik::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'pesan' => $request->pesan,
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Terima kasih! Masukan Anda telah kami terima.');
    }
}
