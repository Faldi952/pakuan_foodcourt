<?php
namespace App\Http\Controllers;

use App\Models\JenisSurat;
use Illuminate\Http\Request;

class JenisSuratController extends Controller
{
    public function index() {
        $jenisSurat = JenisSurat::all();
        return view('admin.jenis-surat.index', compact('jenisSurat'));
    }

    public function store(Request $request) {
        JenisSurat::create($request->validate(['nama_surat' => 'required']));
        return back()->with('success', 'Nama surat berhasil ditambah');
    }

    public function destroy(JenisSurat $jenisSurat) {
        $jenisSurat->delete();
        return back();
    }
}
