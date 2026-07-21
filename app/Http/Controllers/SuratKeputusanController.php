<?php

namespace App\Http\Controllers;

use App\Models\SuratKeputusan;
use App\Models\TenantMasuk;
use App\Models\Invoice;
use App\Models\TenantKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratKeputusanController extends Controller
{
    public function index()
    {
        $surats = SuratKeputusan::with('tenantMasuk')->orderBy('created_at', 'desc')->get();
        return view('admin.surat-keputusan.index', compact('surats'));
    }

    public function create()
    {
        // Hanya tenant yang belum keluar dan aktif yang bisa dipilih
        $tenants = TenantMasuk::whereDoesntHave('tenantKeluar')->get();
        return view('admin.surat-keputusan.create', compact('tenants'));
    }

    public function getPiutang($tenantMasukId)
    {
        $invoices = Invoice::where('tenant_masuk_id', $tenantMasukId)
            ->whereIn('status', ['Belum Lunas', 'Sebagian'])
            ->get();
            
        $totalTagihan = $invoices->sum('jumlah_tagihan');
        
        $totalDibayar = 0;
        foreach($invoices as $inv) {
            $totalDibayar += $inv->pembayarans()->where('status_pembayaran', 'Diterima')->sum('jumlah_bayar');
        }

        $piutang = $totalTagihan - $totalDibayar;

        if ($piutang < 0) {
            $piutang = 0;
        }

        return response()->json([
            'nominal_piutang' => $piutang
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_masuk_id' => 'required|exists:tenant_masuks,id',
            'alasan_keluar' => 'required|string',
            'nominal_piutang' => 'required|numeric',
            'ttd_admin_base64' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $ttdPath = null;
            if ($request->filled('ttd_admin_base64')) {
                $image_parts = explode(";base64,", $request->ttd_admin_base64);
                if (count($image_parts) >= 2) {
                    $image_base64 = base64_decode($image_parts[1]);

                    $fileName = 'ttd_sk_' . time() . '.png';
                    
                    // Deteksi split folder
                    $publicPath = public_path('storage/ttd');
                    if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                        $publicPath = base_path('../public_html/storage/ttd');
                    }

                    if (!file_exists($publicPath)) {
                        mkdir($publicPath, 0755, true);
                    }

                    file_put_contents($publicPath . '/' . $fileName, $image_base64);
                    $ttdPath = 'storage/ttd/' . $fileName;
                }
            }

            // Simpan Surat Keputusan
            $sk = SuratKeputusan::create([
                'tenant_masuk_id' => $request->tenant_masuk_id,
                'alasan_keluar' => $request->alasan_keluar,
                'nominal_piutang' => $request->nominal_piutang,
                'ttd_admin_path' => $ttdPath,
            ]);

            DB::commit();

            return redirect()->route('admin.surat-keputusan.index')->with('success', 'Surat Keputusan Tenant Keluar berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function show($id)
    {
        $sk = SuratKeputusan::with('tenantMasuk')->findOrFail($id);
        return view('admin.surat-keputusan.show', compact('sk'));
    }

    public function print($id)
    {
        $sk = SuratKeputusan::with('tenantMasuk')->findOrFail($id);
        return view('admin.surat-keputusan.print', compact('sk'));
    }

    public function destroy($id)
    {
        try {
            $sk = SuratKeputusan::findOrFail($id);
            
            // Delete image file if exists
            if ($sk->ttd_admin_path) {
                // Determine absolute path to delete
                $publicPath = public_path($sk->ttd_admin_path);
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/' . $sk->ttd_admin_path);
                }
                
                if (file_exists($publicPath)) {
                    @unlink($publicPath);
                }
            }
            
            $sk->delete();
            return redirect()->route('admin.surat-keputusan.index')->with('success', 'Surat Keputusan berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}
