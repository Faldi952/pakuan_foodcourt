<?php

namespace App\Http\Controllers;

use App\Models\MitraBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class MitraBrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mitras = MitraBrand::orderBy('urutan')->orderBy('id', 'desc')->get();
        return view('admin.mitra.index', compact('mitras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mitra.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_brand' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'urutan' => 'nullable|integer',
        ]);

        $logoPath = $request->file('logo')->store('mitra', 'public');

        MitraBrand::create([
            'nama_brand' => $request->nama_brand,
            'logo_path' => $logoPath,
            'status_aktif' => $request->has('status_aktif'),
            'urutan' => $request->urutan ?? 0,
        ]);

        // Clear cache agar langsung nampil di home
        Cache::forget('landing.mitra_brands');

        return redirect()->route('admin.mitra.index')->with('success', 'Brand Mitra berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mitra = MitraBrand::findOrFail($id);
        return view('admin.mitra.edit', compact('mitra'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mitra = MitraBrand::findOrFail($id);

        $request->validate([
            'nama_brand' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'urutan' => 'nullable|integer',
        ]);

        $data = [
            'nama_brand' => $request->nama_brand,
            'status_aktif' => $request->has('status_aktif'),
            'urutan' => $request->urutan ?? 0,
        ];

        if ($request->hasFile('logo')) {
            // Delete old logo
            if (Storage::disk('public')->exists($mitra->logo_path)) {
                Storage::disk('public')->delete($mitra->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('mitra', 'public');
        }

        $mitra->update($data);

        // Clear cache
        Cache::forget('landing.mitra_brands');

        return redirect()->route('admin.mitra.index')->with('success', 'Brand Mitra berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mitra = MitraBrand::findOrFail($id);
        
        if (Storage::disk('public')->exists($mitra->logo_path)) {
            Storage::disk('public')->delete($mitra->logo_path);
        }
        
        $mitra->delete();

        // Clear cache
        Cache::forget('landing.mitra_brands');

        return redirect()->route('admin.mitra.index')->with('success', 'Brand Mitra berhasil dihapus.');
    }
}
