<?php

namespace App\Http\Controllers;

use App\Models\TenantMasuk;
use App\Models\TenantKeluar; // Pastikan ini di-use jika memang dipakai di tempat lain, atau bisa dihapus jika hanya dipakai untuk definisi relasi
use Illuminate\Http\Request;
use Carbon\Carbon; // Tambahkan ini jika belum ada dan akan digunakan

class HistoryTenantController extends Controller
{
    public function index()
    {
        // Ambil semua tenant masuk, eager load relasi 'tenantKeluar'
        $tenantMasuks = TenantMasuk::with('tenantKeluar')->get();

        $histories = [];
        foreach ($tenantMasuks as $item) {
            // Akses relasi menggunakan nama yang benar: 'tenantKeluar'
            $tanggalKeluar = $item->tenantKeluar ? $item->tenantKeluar->tanggal_keluar : null;
            $lamaSewa = null;

            if ($tanggalKeluar) {
                // Pastikan $item->tanggal_sewa adalah objek Carbon atau string tanggal yang valid
                // Jika sudah di-cast ke 'date' di model, $item->tanggal_sewa sudah berupa objek Carbon
                $masuk = Carbon::parse($item->tanggal_sewa);
                $keluar = Carbon::parse($tanggalKeluar); // Pastikan ini juga di-parse jika bukan objek Carbon
                $lamaSewa = $masuk->diffInDays($keluar) . ' hari'; // Menggunakan diffInDays lebih sederhana
            } else {
                $lamaSewa = 'Belum Keluar';
            }

            $histories[] = [
                'nama_tenant' => $item->nama_tenant,
                'kode_tenant' => $item->kode_tenant,
                'tanggal_masuk' => $item->tanggal_sewa,
                'tanggal_keluar' => $tanggalKeluar,
                'lama_sewa' => $lamaSewa,
            ];
        }

        return view('admin.history-tenant.index', compact('histories'));
    }
}
