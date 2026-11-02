<?php

namespace App\Http\Controllers;

use App\Models\GeneratedBarcode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class BarcodeGeneratorController extends Controller
{
    public function index(Request $request)
    {
        $barcodes = collect();
        $tableExists = false;

        try {
            if (Schema::hasTable('generated_barcodes')) {
                $tableExists = true;
                $query = GeneratedBarcode::latest();

                if ($request->filled('search')) {
                    $search = $request->search;
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                          ->orWhere('content', 'like', "%{$search}%");
                    });
                }

                if ($request->filled('type') && in_array($request->type, ['qr', 'barcode'])) {
                    $query->where('type', $request->type);
                }

                $barcodes = $query->paginate(12)->withQueryString();
            }
        } catch (\Exception $e) {
            $tableExists = false;
        }

        return view('admin.barcode-generator.index', compact('barcodes', 'tableExists'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'type'    => 'required|in:qr,barcode',
            'content' => 'required|string',
            'notes'   => 'nullable|string|max:500',
        ]);

        GeneratedBarcode::create($validated);

        return redirect()->route('admin.barcode-generator.index')
            ->with('success', 'Kode berhasil dibuat dan disimpan ke riwayat.');
    }

    public function update(Request $request, $id)
    {
        $barcode = GeneratedBarcode::findOrFail($id);

        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'type'    => 'required|in:qr,barcode',
            'content' => 'required|string',
            'notes'   => 'nullable|string|max:500',
        ]);

        $barcode->update($validated);

        return redirect()->route('admin.barcode-generator.index')
            ->with('success', 'Data barcode/QR Code berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barcode = GeneratedBarcode::findOrFail($id);
        $barcode->delete();

        return redirect()->route('admin.barcode-generator.index')
            ->with('success', 'Data barcode/QR Code berhasil dihapus dari riwayat.');
    }

    public function print($id)
    {
        $barcode = GeneratedBarcode::findOrFail($id);
        return view('admin.barcode-generator.print', compact('barcode'));
    }
}
