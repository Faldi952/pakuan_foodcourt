<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MaintenanceContact;

class MaintenanceContactController extends Controller
{
    public function index()
    {
        $contacts = MaintenanceContact::orderBy('nama')->get();
        return view('admin.maintenance-contact.index', compact('contacts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
        ]);

        $no_wa = preg_replace('/[^0-9]/', '', $request->no_whatsapp);
        if (str_starts_with($no_wa, '0')) {
            $no_wa = '62' . substr($no_wa, 1);
        }

        MaintenanceContact::create([
            'nama' => $request->nama,
            'no_whatsapp' => $no_wa,
        ]);

        return redirect()->back()->with('success', 'Kontak maintenance berhasil ditambahkan.');
    }

    public function update(Request $request, MaintenanceContact $maintenanceContact)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
        ]);

        $no_wa = preg_replace('/[^0-9]/', '', $request->no_whatsapp);
        if (str_starts_with($no_wa, '0')) {
            $no_wa = '62' . substr($no_wa, 1);
        }

        $maintenanceContact->update([
            'nama' => $request->nama,
            'no_whatsapp' => $no_wa,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->back()->with('success', 'Kontak maintenance berhasil diperbarui.');
    }

    public function destroy(MaintenanceContact $maintenanceContact)
    {
        $maintenanceContact->delete();
        return redirect()->back()->with('success', 'Kontak maintenance berhasil dihapus.');
    }
}
