<?php

namespace App\Http\Controllers;

use App\Models\DepositMasuk;
use App\Models\DepositKeluar;
use App\Models\MonitoringDeposit;
use App\Models\TenantMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DepositController extends Controller
{
    public function indexMasuk()
    {
        $deposits = DepositMasuk::orderBy('tanggal_masuk', 'desc')->get();
        return view('admin.deposit.masuk.index', compact('deposits'));
    }

    public function createMasuk()
    {
        // Revisi Logika:
        // Kita ingin mencari tenant yang BELUM punya deposit masuk atas nama mereka sendiri.
        // Jadi kita filter berdasarkan 'nama_tenant' yang sudah ada di tabel deposit_masuks.

        // 1. Ambil daftar nama tenant yang sudah setor deposit
        $namaTenantSudahDeposit = DepositMasuk::pluck('nama_tenant')->toArray();

        // 2. Ambil tenant aktif yang namanya BELUM ada di daftar deposit
        // Kita asumsikan satu nama tenant (Brand) hanya bayar deposit sekali per periode sewa.
        $tenantsAktif = TenantMasuk::whereNotIn('nama_tenant', $namaTenantSudahDeposit)->get();

        return view('admin.deposit.masuk.create', compact('tenantsAktif'));
    }

        public function storeMasuk(Request $request)
    {
        $request->validate([
            'nama_tenant' => 'required|string|max:255',
            'kode_tenant' => 'required|string|max:255',
            'jumlah_deposit' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Validasi bahwa kode_tenant sesuai dengan nama_tenant
        $tenant = TenantMasuk::where('nama_tenant', $request->nama_tenant)->first();

        if (!$tenant || $tenant->kode_tenant !== $request->kode_tenant) {
            return redirect()->back()->withErrors(['kode_tenant' => 'Kode tenant tidak sesuai dengan tenant yang dipilih.']);
        }

        $buktiPath = null;
        if ($request->hasFile('bukti_transaksi')) {
            $buktiPath = $request->file('bukti_transaksi')->store('deposit-transaksi', 'public');
        }

        // Generate kode deposit otomatis
        $last = DepositMasuk::orderBy('id', 'desc')->first();
        $nomor = $last ? (int)substr($last->kode_deposit, -4) + 1 : 1;
        $kode = 'DP-MASUK-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

        DepositMasuk::create([
            'kode_deposit' => $kode,
            'nama_tenant' => $request->nama_tenant,
            'kode_tenant' => $request->kode_tenant,
            'jumlah_deposit' => $request->jumlah_deposit,
            'tanggal_masuk' => $request->tanggal_masuk,
            'keterangan' => $request->keterangan,
            'bukti_transaksi_path' => $buktiPath,
        ]);

        return redirect()->route('admin.deposit-masuk.index')->with('success', 'Deposit masuk berhasil ditambahkan.');
    }

        public function editMasuk(DepositMasuk $depositMasuk)
    {
        // Ambil tenant masuk aktif (termasuk tenant yang ini sedang diedit)
        $tenantsAktif = TenantMasuk::all(); // Atau bisa disesuaikan jika hanya tenant yang belum memiliki deposit lain

        return view('admin.deposit.masuk.edit', compact('depositMasuk', 'tenantsAktif'));
    }

        public function updateMasuk(Request $request, DepositMasuk $depositMasuk)
    {
        $request->validate([
            'nama_tenant' => 'required|string|max:255',
            'kode_tenant' => 'required|string|max:255',
            'jumlah_deposit' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Validasi bahwa kode_tenant sesuai dengan nama_tenant
        $tenant = TenantMasuk::where('nama_tenant', $request->nama_tenant)->first();

        if (!$tenant || $tenant->kode_tenant !== $request->kode_tenant) {
            return redirect()->back()->withErrors(['kode_tenant' => 'Kode tenant tidak sesuai dengan tenant yang dipilih.']);
        }

        $buktiPath = $depositMasuk->bukti_transaksi_path;
        if ($request->hasFile('bukti_transaksi')) {
            if ($depositMasuk->bukti_transaksi_path) {
                Storage::disk('public')->delete($depositMasuk->bukti_transaksi_path);
            }
            $buktiPath = $request->file('bukti_transaksi')->store('deposit-transaksi', 'public');
        }

        $depositMasuk->update([
            'nama_tenant' => $request->nama_tenant,
            'kode_tenant' => $request->kode_tenant,
            'jumlah_deposit' => $request->jumlah_deposit,
            'tanggal_masuk' => $request->tanggal_masuk,
            'keterangan' => $request->keterangan,
            'bukti_transaksi_path' => $buktiPath,
        ]);

        return redirect()->route('admin.deposit-masuk.index')->with('success', 'Deposit masuk berhasil diperbarui.');
    }

    public function destroyMasuk(DepositMasuk $depositMasuk)
    {
        if ($depositMasuk->bukti_transaksi_path) {
            Storage::disk('public')->delete($depositMasuk->bukti_transaksi_path);
        }

        $depositMasuk->delete();

        return redirect()->route('admin.deposit-masuk.index')->with('success', 'Deposit masuk berhasil dihapus.');
    }

    public function indexKeluar()
    {
        $deposits = DepositKeluar::orderBy('tanggal_keluar', 'desc')->get();
        return view('admin.deposit.keluar.index', compact('deposits'));
    }

        public function createKeluar()
    {
        // Ambil tenant yang sudah memiliki deposit masuk (aktif)
        $depositMasuks = \App\Models\DepositMasuk::all();

        return view('admin.deposit.keluar.create', compact('depositMasuks'));
    }

        public function storeKeluar(Request $request)
    {
        $request->validate([
            'kode_deposit_keluar' => 'required|string|max:255|unique:deposit_keluars,kode_deposit_keluar',
            'nama_tenant' => 'required|string|max:255',
            'kode_tenant' => 'required|string|max:255',
            'jumlah_keluar' => 'required|numeric|min:0',
            'tanggal_keluar' => 'required|date',
            'jenis_keluar' => 'required|in:dikembalikan,pembayaran_sewa',
            'keterangan' => 'nullable|string',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_transaksi')) {
            $buktiPath = $request->file('bukti_transaksi')->store('deposit-transaksi', 'public');
        }

        $depositKeluarData = [
            'kode_deposit_keluar' => $request->kode_deposit_keluar,
            'nama_tenant' => $request->nama_tenant,
            'kode_tenant' => $request->kode_tenant,
            'jumlah_keluar' => $request->jumlah_keluar,
            'tanggal_keluar' => $request->tanggal_keluar,
            'jenis_keluar' => $request->jenis_keluar,
            'keterangan' => $request->keterangan,
            'bukti_transaksi_path' => $buktiPath,
        ];

        if ($request->filled('ttd_tenant_base64')) {
            $image_parts = explode(";base64,", $request->ttd_tenant_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_dk_tenant_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);
                $depositKeluarData['ttd_tenant_path'] = 'storage/ttd/' . $fileName;
            }
        }

        if ($request->filled('ttd_admin_base64')) {
            $image_parts = explode(";base64,", $request->ttd_admin_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_dk_admin_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);
                $depositKeluarData['ttd_admin_path'] = 'storage/ttd/' . $fileName;
            }
        }

        $depositKeluar = \App\Models\DepositKeluar::create($depositKeluarData);

        // Jika jenis_keluar adalah pembayaran_sewa, maka masukkan ke pembayaran
        if ($request->jenis_keluar === 'pembayaran_sewa') {
        $invoice = \App\Models\Invoice::where('kode_tenant', $request->kode_tenant)
            ->where('nama_tenant', $request->nama_tenant) // <--- TAMBAHKAN INI (PENTING!)
            ->where('status', '!=', 'paid')
            ->orderBy('created_at', 'asc')
            ->first();

            if ($invoice) {
                // Generate kode pembayaran otomatis
                $last = \App\Models\Pembayaran::orderBy('id', 'desc')->first();
                $nomor = $last ? (int)substr($last->kode_pembayaran, -4) + 1 : 1;
                $kode = 'BYR-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

                \App\Models\Pembayaran::create([
                    'kode_pembayaran' => $kode,
                    'invoice_id' => $invoice->id,
                    'nama_tenant' => $invoice->nama_tenant,
                    'kode_tenant' => $invoice->kode_tenant,
                    'jumlah_dibayar' => $request->jumlah_keluar,
                    'tanggal_pembayaran' => $request->tanggal_keluar,
                    'metode_pembayaran' => 'deposit',
                    'keterangan' => 'Pembayaran sewa dari deposit (' . $depositKeluar->kode_deposit_keluar . ')',
                    'bukti_pembayaran_path' => $buktiPath,
                ]);

                // Update status invoice
                $totalDibayar = $invoice->pembayarans->sum('jumlah_dibayar');
                if ($totalDibayar >= $invoice->jumlah_tagihan) {
                    $invoice->update(['status' => 'paid']);
                } else {
                    $invoice->update(['status' => 'partial']);
                }
            } else {
                return redirect()->back()->withErrors(['jenis_keluar' => 'Tidak ditemukan invoice yang belum dibayar untuk tenant ini.']);
            }
        }

        return redirect()->route('admin.deposit-keluar.index')->with('success', 'Deposit keluar berhasil ditambahkan.');
    }

    public function editKeluar(\App\Models\DepositKeluar $depositKeluar)
    {
        // Ambil semua deposit masuk untuk dropdown
        $depositMasuks = \App\Models\DepositMasuk::all();

        return view('admin.deposit.keluar.edit', compact('depositKeluar', 'depositMasuks'));
    }

    public function updateKeluar(Request $request, \App\Models\DepositKeluar $depositKeluar)
    {
        $request->validate([
            'kode_deposit_keluar' => 'required|string|max:255|unique:deposit_keluars,kode_deposit_keluar,' . $depositKeluar->id,
            'nama_tenant' => 'required|string|max:255',
            'kode_tenant' => 'required|string|max:255',
            'jumlah_keluar' => 'required|numeric|min:0',
            'tanggal_keluar' => 'required|date',
            'jenis_keluar' => 'required|in:dikembalikan,pembayaran_sewa',
            'keterangan' => 'nullable|string',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $buktiPath = $depositKeluar->bukti_transaksi_path;
        if ($request->hasFile('bukti_transaksi')) {
            if ($depositKeluar->bukti_transaksi_path) {
                Storage::disk('public')->delete($depositKeluar->bukti_transaksi_path);
            }
            $buktiPath = $request->file('bukti_transaksi')->store('deposit-transaksi', 'public');
        }

        $depositKeluarData = [
            'kode_deposit_keluar' => $request->kode_deposit_keluar,
            'nama_tenant' => $request->nama_tenant,
            'kode_tenant' => $request->kode_tenant,
            'jumlah_keluar' => $request->jumlah_keluar,
            'tanggal_keluar' => $request->tanggal_keluar,
            'jenis_keluar' => $request->jenis_keluar,
            'keterangan' => $request->keterangan,
            'bukti_transaksi_path' => $buktiPath,
        ];

        if ($request->filled('ttd_tenant_base64')) {
            $image_parts = explode(";base64,", $request->ttd_tenant_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_dk_tenant_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);

                // Hapus TTD lama
                if ($depositKeluar->ttd_tenant_path) {
                    $oldPath = public_path($depositKeluar->ttd_tenant_path);
                    if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                        $oldPath = base_path('../public_html/' . $depositKeluar->ttd_tenant_path);
                    }
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $depositKeluarData['ttd_tenant_path'] = 'storage/ttd/' . $fileName;
            }
        }

        if ($request->filled('ttd_admin_base64')) {
            $image_parts = explode(";base64,", $request->ttd_admin_base64);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = 'ttd_dk_admin_' . time() . '.png';
                $publicPath = public_path('storage/ttd');
                if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                    $publicPath = base_path('../public_html/storage/ttd');
                }
                if (!file_exists($publicPath)) {
                    mkdir($publicPath, 0755, true);
                }
                file_put_contents($publicPath . '/' . $fileName, $image_base64);

                // Hapus TTD lama
                if ($depositKeluar->ttd_admin_path) {
                    $oldPath = public_path($depositKeluar->ttd_admin_path);
                    if (str_contains(base_path(), 'laravel_app') && file_exists(base_path('../public_html'))) {
                        $oldPath = base_path('../public_html/' . $depositKeluar->ttd_admin_path);
                    }
                    if (file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $depositKeluarData['ttd_admin_path'] = 'storage/ttd/' . $fileName;
            }
        }

        $depositKeluar->update($depositKeluarData);

        // Jika jenis_keluar diubah menjadi pembayaran_sewa dan belum ada pembayaran dari deposit ini
        if ($request->jenis_keluar === 'pembayaran_sewa') {
            // Cari apakah sudah ada pembayaran dari deposit keluar ini
            $existingPembayaran = \App\Models\Pembayaran::where('keterangan', 'like', '%' . $depositKeluar->kode_deposit_keluar . '%')->first();

            if (!$existingPembayaran) {
                // Cari invoice yang belum lunas untuk tenant ini
               $invoice = \App\Models\Invoice::where('kode_tenant', $request->kode_tenant)
                ->where('nama_tenant', $request->nama_tenant) // <--- TAMBAHKAN INI JUGA
                ->where('status', '!=', 'paid')
                ->orderBy('created_at', 'asc')
                ->first();

                if ($invoice) {
                    // Generate kode pembayaran otomatis
                    $last = \App\Models\Pembayaran::orderBy('id', 'desc')->first();
                    $nomor = $last ? (int)substr($last->kode_pembayaran, -4) + 1 : 1;
                    $kode = 'BYR-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);

                    \App\Models\Pembayaran::create([
                        'kode_pembayaran' => $kode,
                        'invoice_id' => $invoice->id,
                        'nama_tenant' => $invoice->nama_tenant,
                        'kode_tenant' => $invoice->kode_tenant,
                        'jumlah_dibayar' => $request->jumlah_keluar,
                        'tanggal_pembayaran' => $request->tanggal_keluar,
                        'metode_pembayaran' => 'deposit',
                        'keterangan' => 'Pembayaran sewa dari deposit (' . $depositKeluar->kode_deposit_keluar . ')',
                        'bukti_pembayaran_path' => $buktiPath,
                    ]);

                    // Update status invoice
                    $totalDibayar = $invoice->pembayarans->sum('jumlah_dibayar');
                    if ($totalDibayar >= $invoice->jumlah_tagihan) {
                        $invoice->update(['status' => 'paid']);
                    } else {
                        $invoice->update(['status' => 'partial']);
                    }
                } else {
                    return redirect()->back()->withErrors(['jenis_keluar' => 'Tidak ditemukan invoice yang belum dibayar untuk tenant ini.']);
                }
            }
        }

        return redirect()->route('admin.deposit-keluar.index')->with('success', 'Deposit keluar berhasil diperbarui.');
    }

    public function destroyKeluar(DepositKeluar $depositKeluar)
    {
        if ($depositKeluar->bukti_transaksi_path) {
            Storage::disk('public')->delete($depositKeluar->bukti_transaksi_path);
        }

        $depositKeluar->delete();

        return redirect()->route('admin.deposit-keluar.index')->with('success', 'Deposit keluar berhasil dihapus.');
    }

    public function showKeluar(DepositKeluar $depositKeluar)
    {
        return view('admin.deposit.keluar.show', compact('depositKeluar'));
    }

    public function printKeluar(DepositKeluar $depositKeluar)
    {
        return view('admin.deposit.keluar.print', compact('depositKeluar'));
    }

            public function indexMonitoring()
        {
            // Mengambil semua data tenant dari master tenant
            $tenants = \App\Models\TenantMasuk::all();
            $monitorings = [];

            foreach ($tenants as $tenant) {
                // PERBAIKAN DI SINI:
                // Kita tambahkan filter 'nama_tenant' agar spesifik ke orangnya, bukan cuma unitnya.

                // 1. Hitung Deposit Masuk (Filter Kode Unit + Nama Orang)
                $totalDepositMasuk = \App\Models\DepositMasuk::where('kode_tenant', $tenant->kode_tenant)
                    ->where('nama_tenant', $tenant->nama_tenant) // <--- TAMBAHAN PENTING
                    ->sum('jumlah_deposit');

                // 2. Hitung Deposit Keluar (Dikembalikan)
                $totalDepositDikembalikan = \App\Models\DepositKeluar::where('kode_tenant', $tenant->kode_tenant)
                    ->where('nama_tenant', $tenant->nama_tenant) // <--- TAMBAHAN PENTING
                    ->where('jenis_keluar', 'dikembalikan')
                    ->sum('jumlah_keluar');

                // 3. Hitung Pembayaran Sewa
                $totalPembayaranSewa = \App\Models\DepositKeluar::where('kode_tenant', $tenant->kode_tenant)
                    ->where('nama_tenant', $tenant->nama_tenant) // <--- TAMBAHAN PENTING
                    ->where('jenis_keluar', 'pembayaran_sewa')
                    ->sum('jumlah_keluar');

                // Hitung saldo akhir
                $saldoAkhir = $totalDepositMasuk - $totalDepositDikembalikan - $totalPembayaranSewa;

                // Opsi Tambahan:
                // Jika saldo 0 (artinya tenant lama / Jamur Crispy yg sudah lunas),
                // mungkin kamu tidak ingin menampilkannya di tabel?
                // Jika iya, bisa pakai "if ($saldoAkhir == 0) continue;" di sini.
                // Tapi kalau mau tetap tampil untuk history, biarkan saja.

                $monitorings[] = [
                    'kode_tenant' => $tenant->kode_tenant,
                    'nama_tenant' => $tenant->nama_tenant,
                    'total_deposit_masuk' => $totalDepositMasuk,
                    'total_dikembalikan' => $totalDepositDikembalikan,
                    'total_pembayaran_sewa' => $totalPembayaranSewa,
                    'saldo_akhir' => $saldoAkhir,
                ];
            }

            return view('admin.deposit.monitoring.index', compact('monitorings'));
        }

}
