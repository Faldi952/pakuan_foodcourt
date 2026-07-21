<?php

namespace App\Http\Controllers;

use App\Models\LaporanKerusakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanKerusakanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $all_kerusakans = LaporanKerusakan::all(); // For stats
        
        $query = LaporanKerusakan::orderBy('tanggal_rusak', 'desc');

        if ($status && in_array($status, ['belum_dikerjakan', 'sudah_dikerjakan', 'proses'])) {
            $query->where('status_proses', $status);
        }

        $kerusakans = $query->get();
        $maintenance_contacts = \App\Models\MaintenanceContact::where('is_active', true)->get();

        return view('admin.laporan-kerusakan.index', compact('kerusakans', 'status', 'all_kerusakans', 'maintenance_contacts'));
    }

    public function create()
    {
        return view('admin.laporan-kerusakan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_rusak' => 'required|date',
            'nama_kerusakan' => 'required|string|max:255',
            'lokasi_kerusakan' => 'required|string|max:255',
            'foto_sebelum' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'solusi' => 'nullable|string',
            'status_barang' => 'required|in:tersedia,tidak_tersedia,proses_pembelian',
        ]);

        $fotoSebelumPath = null;
        if ($request->hasFile('foto_sebelum')) {
            $fotoSebelumPath = $request->file('foto_sebelum')->store('kerusakan/sebelum', 'public');
        }

        // Generate kode laporan otomatis
        $last = LaporanKerusakan::orderBy('id', 'desc')->first();
        $nomor = $last ? (int)substr($last->kode_laporan, -4) + 1 : 1;
        $kode = 'LK-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

        LaporanKerusakan::create([
            'kode_laporan' => $kode,
            'tanggal_rusak' => $request->tanggal_rusak,
            'nama_kerusakan' => $request->nama_kerusakan,
            'lokasi_kerusakan' => $request->lokasi_kerusakan,
            'foto_sebelum_path' => $fotoSebelumPath,
            'solusi' => $request->solusi,
            'status_proses' => 'belum_dikerjakan', // Default saat lapor
            'status_barang' => $request->status_barang,
        ]);

        return redirect()->route('admin.laporan-kerusakan.index')->with('success', 'Kerusakan berhasil dilaporkan.');
    }

    // METHOD BARU: Form Tindak Lanjut (Dikerjakan)
    public function tindakLanjut(LaporanKerusakan $laporanKerusakan)
    {
        return view('admin.laporan-kerusakan.tindak-lanjut', compact('laporanKerusakan'));
    }

    // METHOD BARU: Proses Simpan Pengerjaan
    public function updateTindakLanjut(Request $request, LaporanKerusakan $laporanKerusakan)
    {
        $request->validate([
            'tanggal_pengerjaan' => 'required|date',
            'foto_setelah' => 'required|file|mimes:jpg,jpeg,png|max:10240',
            'keterangan' => 'nullable|string',
        ]);

        $fotoSetelahPath = null;
        if ($request->hasFile('foto_setelah')) {
            $fotoSetelahPath = $request->file('foto_setelah')->store('kerusakan/setelah', 'public');
        }

        // Hitung lama pengerjaan
        $mulai = new \DateTime($laporanKerusakan->tanggal_rusak);
        $akhir = new \DateTime($request->tanggal_pengerjaan);
        $lamaPengerjaan = $mulai->diff($akhir)->days;

        $laporanKerusakan->update([
            'foto_setelah_path' => $fotoSetelahPath,
            'tanggal_pengerjaan' => $request->tanggal_pengerjaan,
            'status_proses' => 'sudah_dikerjakan',
            'keterangan' => $request->keterangan,
            'lama_pengerjaan_hari' => $lamaPengerjaan,
        ]);

        return redirect()->route('admin.laporan-kerusakan.index')->with('success', 'Kerusakan telah selesai diperbaiki.');
    }

    public function edit(LaporanKerusakan $laporanKerusakan)
    {
        return view('admin.laporan-kerusakan.edit', compact('laporanKerusakan'));
    }

    public function update(Request $request, LaporanKerusakan $laporanKerusakan)
    {
        // Validasi umum untuk edit data dasar
        $request->validate([
            'nama_kerusakan' => 'required|string|max:255',
            'lokasi_kerusakan' => 'required|string|max:255',
            'solusi' => 'nullable|string',
            'status_barang' => 'required|in:tersedia,tidak_tersedia,proses_pembelian',
        ]);

        $laporanKerusakan->update($request->only(['nama_kerusakan', 'lokasi_kerusakan', 'solusi', 'keterangan', 'status_barang']));

        return redirect()->route('admin.laporan-kerusakan.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(LaporanKerusakan $laporanKerusakan)
    {
        if ($laporanKerusakan->foto_sebelum_path) Storage::disk('public')->delete($laporanKerusakan->foto_sebelum_path);
        if ($laporanKerusakan->foto_setelah_path) Storage::disk('public')->delete($laporanKerusakan->foto_setelah_path);

        $laporanKerusakan->delete();
        return redirect()->route('admin.laporan-kerusakan.index')->with('success', 'Laporan berhasil dihapus.');
    }
    public function printAll(Request $request)
    {
        $status = $request->query('status');
        $query = LaporanKerusakan::orderBy('tanggal_rusak', 'desc');

        if ($status && in_array($status, ['belum_dikerjakan', 'sudah_dikerjakan', 'proses'])) {
            $query->where('status_proses', $status);
        }

        $kerusakans = $query->get();
        return view('admin.laporan-kerusakan.print', compact('kerusakans', 'status'));
    }
}
