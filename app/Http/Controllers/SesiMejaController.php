<?php

namespace App\Http\Controllers;

use App\Models\SesiMeja;
use App\Models\LogPengunjungMeja;
use Illuminate\Http\Request;

class SesiMejaController extends Controller
{
    // Pelanggan Scan Meja
    public function scan(Request $request)
    {
        $no_meja = $request->query('meja');
        if (!$no_meja) {
            return redirect('/')->with('error', 'Barcode Meja tidak valid.');
        }

        $meja = SesiMeja::where('no_meja', $no_meja)->first();
        if (!$meja) {
            return redirect('/')->with('error', 'Meja tidak terdaftar di sistem.');
        }

        // Set session browser user
        session(['meja_aktif' => $no_meja]);

        // Update status ke database
        $meja->update([
            'status' => 'memilih_menu',
            'last_active_at' => now()
        ]);

        // Simpan log aktivitas
        LogPengunjungMeja::create([
            'no_meja' => $no_meja,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'session_id' => session()->getId(),
            'aktivitas' => 'Scan QR Code / Akses Menu dari Meja ' . $no_meja,
            'last_seen_at' => now()
        ]);

        return redirect('/')->with('success', 'Berhasil terhubung. Anda berada di Meja ' . $no_meja);
    }

    // Dummy Fungsi Pelanggan Order
    public function dummyOrder(Request $request)
    {
        $no_meja = session('meja_aktif');
        if ($no_meja) {
            SesiMeja::where('no_meja', $no_meja)->update([
                'status' => 'menunggu_pesanan',
                'last_active_at' => now()
            ]);

            LogPengunjungMeja::create([
                'no_meja' => $no_meja,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'session_id' => session()->getId(),
                'aktivitas' => 'Melakukan pengiriman pesanan (Menunggu Makanan) di Meja ' . $no_meja,
                'last_seen_at' => now()
            ]);

            return back()->with('success', 'Pesanan Anda berhasil dikirim dari Meja ' . $no_meja);
        }
        return back()->with('error', 'Silakan scan barcode meja terlebih dahulu.');
    }

    public function ping(Request $request) {
        $sessionId = session()->getId();
        if ($sessionId) {
            // Update waktu ping terakhir dari sesi browser ini ke log_pengunjung_meja manapun yang terbaca
            LogPengunjungMeja::where('session_id', $sessionId)
                ->orderBy('id', 'desc')
                ->take(5) // update riwayat ping terbaru
                ->update(['last_seen_at' => now()]);
        }
        return response()->json(['status' => 'ok']);
    }

    // --- ADMIN CONTROLLER ---
    public function adminMonitoring()
    {
        // Ambil semua daftar meja untuk Grid Real (Semua harus tampil)
        $all_mejas = SesiMeja::orderBy('id', 'asc')->get();
        // Ambil dengan Pagination untuk tabel manajamen di bawah agar tidak panjang ke bawah
        $mejas_paginated = SesiMeja::orderBy('id', 'asc')->paginate(10);
        
        return view('admin.monitoring_meja', compact('all_mejas', 'mejas_paginated'));
    }

    public function adminLogPengunjung()
    {
        // Ambil semua log aktivitas pengunjung, urut yang paling baru dengan pagination
        $logs = LogPengunjungMeja::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.log_pengunjung_meja', compact('logs'));
    }

    // CREATE MEJA
    public function storeMeja(Request $request)
    {
        $request->validate([
            'no_meja' => 'required|string|unique:sesi_mejas,no_meja'
        ], [
            'no_meja.unique' => 'Nomor Meja sudah terdaftar!'
        ]);

        SesiMeja::create([
            'no_meja' => $request->no_meja,
            'status' => 'kosong',
            'last_active_at' => null
        ]);

        return back()->with('success', 'Meja baru berhasil ditambahkan.');
    }

    // UPDATE MEJA
    public function updateMeja(Request $request, $id)
    {
        $request->validate([
            'no_meja' => 'required|string|unique:sesi_mejas,no_meja,' . $id
        ]);

        $meja = SesiMeja::findOrFail($id);
        $meja->update(['no_meja' => $request->no_meja]);

        return back()->with('success', 'Nomor meja berhasil diubah.');
    }

    // DELETE MEJA
    public function destroyMeja($id)
    {
        $meja = SesiMeja::findOrFail($id);
        $meja->delete();

        return back()->with('success', 'Meja berhasil dihapus.');
    }

    public function clearMeja(Request $request, $meja)
    {
        SesiMeja::where('no_meja', $meja)->update([
            'status' => 'kosong',
            'last_active_at' => null
        ]);

        LogPengunjungMeja::create([
            'no_meja' => $meja,
            'ip_address' => $request->ip() ?? 'Admin',
            'user_agent' => $request->userAgent() ?? 'Admin',
            'session_id' => session()->getId() ?? 'Admin',
            'aktivitas' => 'Admin mengosongkan Meja ' . $meja
        ]);

        return response()->json(['success' => true]);
    }

    public function apiStatus()
    {
        // Bersihkan meja yang idle > 45 menit (contoh)
        $mejas = SesiMeja::where('status', '!=', 'kosong')->get();
        foreach ($mejas as $m) {
            if ($m->last_active_at && $m->last_active_at->diffInMinutes(now()) > 45) {
                $m->update(['status' => 'kosong']);
            }
        }

        // Ambil data terbaru
        $all = SesiMeja::all();
        return response()->json($all);
    }

    public function printA4(Request $request)
    {
        // Ambil semua daftar meja
        $mejas = SesiMeja::orderBy('id', 'asc')->get();
        return view('admin.print_meja_a4', compact('mejas'));
    }
}
