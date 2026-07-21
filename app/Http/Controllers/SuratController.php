<?php
namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\JenisSurat;
use App\Models\TenantMasuk;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SuratController extends Controller
{
    public function index()
    {
        $surats = Surat::with('jenisSurat')->latest()->get();
        return view('admin.surat.index', compact('surats'));
    }

    public function create()
    {
        $jenisSurats = JenisSurat::all();
        $tenants = TenantMasuk::all();

        // Logika Nomor Otomatis
        $now = Carbon::now();
        $bulanRomawi = $this->getRomanMonth($now->month);
        $tahun = $now->year;

        $lastSurat = Surat::whereYear('tanggal_surat', $tahun)
                          ->latest()
                          ->first();

        if ($lastSurat) {
            $lastNumber = explode('/', $lastSurat->nomor_surat)[0];
            $nextNumber = str_pad((int)$lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '001';
        }

        $nomorOtomatis = "$nextNumber/FC/$bulanRomawi/$tahun";

        return view('admin.surat.create', compact('jenisSurats', 'nomorOtomatis', 'tenants'));
    }

    private function getRomanMonth($month)
    {
        $romans = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        return $romans[$month - 1];
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_surat_id' => 'required',
            'tujuan' => 'required',
            'perihal' => 'required',
            'tanggal_surat' => 'required|date',
            'isi_surat' => 'required',
            'ttd_nama' => 'required',
        ]);

        $data = $request->all();
        $data['tampilkan_piutang'] = $request->has('tampilkan_piutang');
        $data['tampilkan_ttd_tenant'] = $request->has('tampilkan_ttd_tenant');

        if ($request->filled('ttd_digital_base64')) {
            $image_parts = explode(";base64,", $request->ttd_digital_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_surat_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);
                $data['ttd_digital_path'] = 'storage/ttd/' . $fileName;
            }
        }

        if ($request->filled('ttd_tenant_base64')) {
            $image_parts = explode(";base64,", $request->ttd_tenant_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_tenant_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);
                $data['ttd_tenant_path'] = 'storage/ttd/' . $fileName;
            }
        }

        Surat::create($data);

        return redirect()->route('admin.surat.index')->with('success', 'Surat berhasil diterbitkan!');
    }

    public function show(Surat $surat) {
        $surat->load('tenantMasuk');
        return view('admin.surat.show', compact('surat'));
    }

    public function print(Surat $surat) {
        $surat->load('tenantMasuk');
        
        // Hitung piutang jika ada tenant dan disuruh tampilkan
        $piutang = 0;
        if ($surat->tampilkan_piutang && $surat->tenantMasuk) {
            $invoices = \App\Models\Invoice::where('tenant_masuk_id', $surat->tenant_masuk_id)
                ->whereIn('status', ['Belum Lunas', 'Sebagian'])
                ->get();
            $totalTagihan = $invoices->sum('jumlah_tagihan');
            $totalDibayar = 0;
            foreach($invoices as $inv) {
                $totalDibayar += $inv->pembayarans()->where('status_pembayaran', 'Diterima')->sum('jumlah_bayar');
            }
            $piutang = max(0, $totalTagihan - $totalDibayar);
        }
        
        return view('admin.surat.print', compact('surat', 'piutang'));
    }

    public function edit(Surat $surat)
    {
        $jenisSurats = JenisSurat::all();
        $tenants = TenantMasuk::all();
        return view('admin.surat.edit', compact('surat', 'jenisSurats', 'tenants'));
    }

    public function update(Request $request, Surat $surat)
    {
        $request->validate([
            'jenis_surat_id' => 'required',
            'tujuan' => 'required',
            'perihal' => 'required',
            'tanggal_surat' => 'required|date',
            'isi_surat' => 'required',
            'ttd_nama' => 'required',
        ]);

        $data = $request->all();
        $data['tampilkan_piutang'] = $request->has('tampilkan_piutang');
        $data['tampilkan_ttd_tenant'] = $request->has('tampilkan_ttd_tenant');
        
        // Hapus foreign key tenant jika dikosongkan (diubah jadi manual)
        if (empty($data['tenant_masuk_id'])) {
            $data['tenant_masuk_id'] = null;
        }

        if ($request->filled('ttd_digital_base64')) {
            $image_parts = explode(";base64,", $request->ttd_digital_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_surat_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);
                
                // Hapus TTD Lama
                if ($surat->ttd_digital_path) {
                    $oldPath = public_path($surat->ttd_digital_path);
                    if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                        $oldPath = base_path('../public_html/' . $surat->ttd_digital_path);
                    }
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $data['ttd_digital_path'] = 'storage/ttd/' . $fileName;
            }
        }

        if ($request->filled('ttd_tenant_base64')) {
            $image_parts = explode(";base64,", $request->ttd_tenant_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_tenant_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);
                
                // Hapus TTD Lama
                if ($surat->ttd_tenant_path) {
                    $oldPath = public_path($surat->ttd_tenant_path);
                    if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                        $oldPath = base_path('../public_html/' . $surat->ttd_tenant_path);
                    }
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $data['ttd_tenant_path'] = 'storage/ttd/' . $fileName;
            }
        }

        $surat->update($data);

        return redirect()->route('admin.surat.index')->with('success', 'Surat berhasil diperbarui!');
    }

    public function destroy(Surat $surat)
    {
        if ($surat->ttd_digital_path) {
            $oldPath = public_path($surat->ttd_digital_path);
            if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                $oldPath = base_path('../public_html/' . $surat->ttd_digital_path);
            }
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }
        $surat->delete();
        return redirect()->route('admin.surat.index')->with('success', 'Surat berhasil dihapus!');
    }
}
