<?php
namespace App\Http\Controllers;

use App\Models\BarangLelang;
use App\Models\TawaranLelang;
use Illuminate\Http\Request;

class PublicLelangController extends Controller
{
    // Lihat Semua Barang Lelang (REVISI: Ditambahkan Pagination)
    public function index(Request $request) {
        // 1. Mulai query dengan status lelang
        $query = BarangLelang::where('status', 'lelang');

        // 2. LOGIKA FILTER KATEGORI
        // Jika ada request 'category' dari URL (saat tombol filter diklik)
        if ($request->filled('category')) {
            $query->where('kategori', $request->category);
        }

        // 3. Eksekusi query dengan pagination
        // withQueryString() memastikan filter kategori tetap aktif saat user klik halaman 2, 3, dst.
        $items = $query->latest()->paginate(6)->withQueryString();

        return view('public.lelang.index', compact('items'));
    }

    public function show($id) {
        $barang = BarangLelang::with(['tawarans' => function($q) {
            $q->latest('nominal_tawaran');
        }])->findOrFail($id);

        if ($barang->status !== 'lelang') {
            return redirect()->route('public.lelang.index')->with('error', 'Aset ini sudah tidak tersedia.');
        }

        $hargaSekarang = $barang->tawarans()->max('nominal_tawaran') ?? $barang->harga_second;
        return view('public.lelang.show', compact('barang', 'hargaSekarang'));
    }

    // Proses Submit Tawaran (Tetap sama seperti kode Anda sebelumnya)
    public function submitBid(Request $request, $id) {
        $request->validate([
            'nama_penawar' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'nominal_tawaran' => 'required|numeric',
        ]);

        $whatsapp = preg_replace('/[^0-9]/', '', $request->whatsapp);
        if (str_starts_with($whatsapp, '0')) {
            $whatsapp = '62' . substr($whatsapp, 1);
        }

        $barang = BarangLelang::findOrFail($id);
        $hargaSekarang = $barang->tawarans()->max('nominal_tawaran') ?? $barang->harga_second;

        // ATURAN BARU: Minimal kenaikan 1.000
        $minimalTawaran = $hargaSekarang + 1000;

        if ($request->nominal_tawaran < $minimalTawaran) {
            return redirect()->back()->with('error', 'Tawaran minimal harus Rp ' . number_format($minimalTawaran, 0, ',', '.') . ' (Kenaikan minimal Rp 1.000)');
        }

        TawaranLelang::create([
            'barang_lelang_id' => $id,
            'nama_penawar' => $request->nama_penawar,
            'whatsapp' => $whatsapp,
            'nominal_tawaran' => $request->nominal_tawaran,
        ]);

        return redirect()->back()->with('success', 'Tawaran Anda berhasil dikirim!');
    }
    public function activity() {
        $recentBids = \App\Models\TawaranLelang::with('barangLelang')
            ->latest()
            ->paginate(5);

        return view('public.lelang.activity', compact('recentBids'));
    }
}
