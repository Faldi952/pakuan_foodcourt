<?php

namespace App\Http\Controllers;

use App\Models\MenuTenant;
use App\Models\JenisTenant;
use Illuminate\Http\Request;

class DaftarMenuController extends Controller
{
        public function index(Request $request)
    {
        $query = MenuTenant::whereHas('tenant', function($q) {
            $q->whereDoesntHave('tenantKeluar');
        })->with(['tenant.jenisTenant', 'variants']);

        // Tambahkan pencarian
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_menu', 'like', "%$search%")
                  ->orWhere('jenis_menu', 'like', "%$search%")
                  ->orWhere('kategori_menu', 'like', "%$search%")
                  ->orWhereHas('variants', function($qv) use ($search) {
                      $qv->where('nama_varian', 'like', "%$search%");
                  })
                  ->orWhereHas('tenant', function($q2) use ($search) {
                      $q2->where('nama_tenant', 'like', "%$search%")
                         ->orWhere('kode_tenant', 'like', "%$search%");
                  });
            });
        }

        $menus = $query->get();

        return view('admin.daftar-menu.index', compact('menus'));
    }
}
