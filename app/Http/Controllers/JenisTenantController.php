<?php

namespace App\Http\Controllers;

use App\Models\JenisTenant;
use Illuminate\Http\Request;

class JenisTenantController extends Controller
{
    public function index()
    {
        $jenisTenants = JenisTenant::all();
        return view('admin.jenis-tenant.index', compact('jenisTenants'));
    }

    public function create()
    {
        return view('admin.jenis-tenant.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_tenant' => 'required|string|max:255',
            'jumlah_tenant' => 'required|integer|min:0',
            'harga_sewa' => 'required|integer|min:0',
        ]);

        JenisTenant::create($request->all());

        return redirect()->route('admin.jenis-tenant')->with('success', 'Jenis tenant berhasil ditambahkan.');
    }

    public function edit(JenisTenant $jenisTenant)
    {
        return view('admin.jenis-tenant.edit', compact('jenisTenant'));
    }

    public function update(Request $request, JenisTenant $jenisTenant)
    {
        $request->validate([
            'jenis_tenant' => 'required|string|max:255',
            'jumlah_tenant' => 'required|integer|min:0',
            'harga_sewa' => 'required|integer|min:0',
        ]);

        $jenisTenant->update($request->all());

        return redirect()->route('admin.jenis-tenant')->with('success', 'Jenis tenant berhasil diperbarui.');
    }

    public function destroy(JenisTenant $jenisTenant)
    {
        $jenisTenant->delete();

        return redirect()->route('admin.jenis-tenant')->with('success', 'Jenis tenant berhasil dihapus.');
    }
}
