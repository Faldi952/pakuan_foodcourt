<?php

namespace App\Http\Controllers;

use App\Models\MenuRekomendasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuRekomendasiController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuRekomendasi::query();

        if ($request->search) {
            $query->where('nama_menu', 'like', '%' . $request->search . '%')
                  ->orWhere('asal_tenant_nama', 'like', '%' . $request->search . '%');
        }

        $menus = $query->orderBy('created_at', 'desc')->get();
        return view('admin.menu-rekomendasi.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu-rekomendasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga_menu' => 'required|numeric',
            'jenis_menu' => 'nullable|string',
            'kategori_menu' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'asal_tenant_nama' => 'nullable|string',
        ]);

        $data = $request->only(['nama_menu', 'harga_menu', 'jenis_menu', 'kategori_menu', 'asal_tenant_nama']);

        if ($request->hasFile('foto')) {
            $data['foto_menu_path'] = $request->file('foto')->store('menu-rekomendasi', 'public');
        }

        MenuRekomendasi::create($data);

        return redirect()->route('admin.menu-rekomendasi.index')->with('success', 'Menu rekomendasi berhasil ditambahkan.');
    }

    public function edit(MenuRekomendasi $menuRekomendasi)
    {
        return view('admin.menu-rekomendasi.edit', compact('menuRekomendasi'));
    }

    public function update(Request $request, MenuRekomendasi $menuRekomendasi)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga_menu' => 'required|numeric',
            'jenis_menu' => 'nullable|string',
            'kategori_menu' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'asal_tenant_nama' => 'nullable|string',
        ]);

        $data = $request->only(['nama_menu', 'harga_menu', 'jenis_menu', 'kategori_menu', 'asal_tenant_nama']);

        if ($request->hasFile('foto')) {
            if ($menuRekomendasi->foto_menu_path) {
                Storage::disk('public')->delete($menuRekomendasi->foto_menu_path);
            }
            $data['foto_menu_path'] = $request->file('foto')->store('menu-rekomendasi', 'public');
        }

        $menuRekomendasi->update($data);

        return redirect()->route('admin.menu-rekomendasi.index')->with('success', 'Menu rekomendasi berhasil diperbarui.');
    }

    public function destroy(MenuRekomendasi $menuRekomendasi)
    {
        if ($menuRekomendasi->foto_menu_path) {
            Storage::disk('public')->delete($menuRekomendasi->foto_menu_path);
        }
        $menuRekomendasi->delete();

        return redirect()->route('admin.menu-rekomendasi.index')->with('success', 'Menu rekomendasi berhasil dihapus.');
    }
}
