<?php

namespace App\Http\Controllers;

use App\Models\JenisBeritaAcara;
use Illuminate\Http\Request;

class JenisBeritaAcaraController extends Controller
{
    public function index()
    {
        $jenisBeritaAcaras = JenisBeritaAcara::all();
        return view('admin.jenis-berita-acara.index', compact('jenisBeritaAcaras'));
    }

    public function create()
    {
        return view('admin.jenis-berita-acara.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_berita_acara' => 'required|string|max:255',
            'jenis_berita_acara' => 'required|string|max:255',
        ]);

        JenisBeritaAcara::create($request->all());

        return redirect()->route('admin.jenis-berita-acara.index')->with('success', 'Jenis berita acara berhasil ditambahkan.');
    }

    public function edit(JenisBeritaAcara $jenisBeritaAcara)
    {
        return view('admin.jenis-berita-acara.edit', compact('jenisBeritaAcara'));
    }

    public function update(Request $request, JenisBeritaAcara $jenisBeritaAcara)
    {
        $request->validate([
            'kode_berita_acara' => 'required|string|max:255',
            'jenis_berita_acara' => 'required|string|max:255',
        ]);

        $jenisBeritaAcara->update($request->all());

        return redirect()->route('admin.jenis-berita-acara.index')->with('success', 'Jenis berita acara berhasil diperbarui.');
    }

    public function destroy(JenisBeritaAcara $jenisBeritaAcara)
    {
        $jenisBeritaAcara->delete();

        return redirect()->route('admin.jenis-berita-acara.index')->with('success', 'Jenis berita acara berhasil dihapus.');
    }
}
