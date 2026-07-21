<?php

namespace App\Http\Controllers;

use App\Models\JenisMenu;
use Illuminate\Http\Request;

class JenisMenuController extends Controller
{
    public function index()
    {
        $jenisMenus = JenisMenu::all();
        return view('admin.jenis-menu.index', compact('jenisMenus'));
    }

    public function create()
    {
        return view('admin.jenis-menu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_menu' => 'required|string|max:255',
        ]);

        JenisMenu::create($request->all());

        return redirect()->route('admin.jenis-menu.index')->with('success', 'Jenis menu berhasil ditambahkan.');
    }

    public function edit(JenisMenu $jenisMenu)
    {
        return view('admin.jenis-menu.edit', compact('jenisMenu'));
    }

    public function update(Request $request, JenisMenu $jenisMenu)
    {
        $request->validate([
            'jenis_menu' => 'required|string|max:255',
        ]);

        $jenisMenu->update($request->all());

        return redirect()->route('admin.jenis-menu.index')->with('success', 'Jenis menu berhasil diperbarui.');
    }

    public function destroy(JenisMenu $jenisMenu)
    {
        $jenisMenu->delete();

        return redirect()->route('admin.jenis-menu.index')->with('success', 'Jenis menu berhasil dihapus.');
    }
}
