<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AppFeature;
use App\Models\AppFeatureRole;

class AppFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            ['name' => 'Dashboard', 'slug' => 'dashboard-main', 'description' => 'Akses Halaman Dashboard Utama'],
            
            // Master Data
            ['name' => 'MD: Jenis Tenant', 'slug' => 'md-jenis-tenant', 'description' => 'Menu Jenis Tenant'],
            ['name' => 'MD: Jenis Menu', 'slug' => 'md-jenis-menu', 'description' => 'Menu Jenis Menu'],
            ['name' => 'MD: Jenis Berita Acara', 'slug' => 'md-jenis-ba', 'description' => 'Menu Jenis Berita Acara'],
            ['name' => 'MD: Nama Surat', 'slug' => 'md-nama-surat', 'description' => 'Menu Nama Surat'],
            ['name' => 'MD: Galeri Foto', 'slug' => 'md-galeri', 'description' => 'Menu Pengelolaan Galeri Foto Landing Page'],
            
            // Manajemen Tenant
            ['name' => 'Tenant: Masuk', 'slug' => 'tenant-masuk', 'description' => 'Menu Tenant Masuk'],
            ['name' => 'Tenant: Keluar', 'slug' => 'tenant-keluar', 'description' => 'Menu Tenant Keluar'],
            ['name' => 'Tenant: History', 'slug' => 'tenant-history', 'description' => 'Menu History Tenant'],
            ['name' => 'Tenant: Kontrak', 'slug' => 'tenant-kontrak', 'description' => 'Menu Kontrak Sewa'],
            ['name' => 'Tenant: Occupancy', 'slug' => 'tenant-occupancy', 'description' => 'Menu Occupancy Monitoring'],
            ['name' => 'Tenant: Daftar Menu', 'slug' => 'tenant-menu', 'description' => 'Menu Daftar Menu'],
            ['name' => 'Tenant: Menu Rekomendasi', 'slug' => 'tenant-menu-rekomendasi', 'description' => 'Menu Rekomendasi Fitur'],
            
            // Analytics
            ['name' => 'Analytics: Tren Bayar', 'slug' => 'ana-tren-bayar', 'description' => 'Menu Tren Pembayaran'],
            
            // Finance
            ['name' => 'Fin: Invoice Tagihan', 'slug' => 'fin-invoice', 'description' => 'Menu Invoice Tagihan'],
            ['name' => 'Fin: Batch Invoice', 'slug' => 'fin-batch-invoice', 'description' => 'Menu Buat Invoice Batch'],
            ['name' => 'Fin: Data Pembayaran', 'slug' => 'fin-pembayaran', 'description' => 'Menu Data Pembayaran'],
            ['name' => 'Fin: Monitoring Piutang', 'slug' => 'fin-piutang', 'description' => 'Menu Monitoring Piutang'],
            ['name' => 'Fin: Reminder Tagihan', 'slug' => 'fin-reminder', 'description' => 'Menu Reminder Tagihan'],
            ['name' => 'Fin: Deposit Masuk', 'slug' => 'fin-dep-masuk', 'description' => 'Menu Deposit Masuk'],
            ['name' => 'Fin: Deposit Keluar', 'slug' => 'fin-dep-keluar', 'description' => 'Menu Deposit Keluar'],
            ['name' => 'Fin: Monitoring Deposit', 'slug' => 'fin-mon-deposit', 'description' => 'Menu Monitoring Deposit'],
            
            // Administrasi (Proposal)
            ['name' => 'Prop: Pengajuan Proposal Ke Keuangan', 'slug' => 'prop-pengajuan-lihat', 'description' => 'Menu Daftar Pengajuan Proposal Ke Keuangan & TTD'],
            ['name' => 'Prop: Buat Proposal Ke Keuangan', 'slug' => 'prop-pengajuan-buat', 'description' => 'Menu Buat Proposal Ke Keuangan Baru'],
            ['name' => 'Prop: Proposal Masuk', 'slug' => 'prop-masuk', 'description' => 'Menu Proposal Masuk'],
            ['name' => 'Prop: Proposal Landing', 'slug' => 'prop-landing', 'description' => 'Menu Proposal Landing Page'],
            ['name' => 'Prop: Seleksi Proposal', 'slug' => 'prop-seleksi', 'description' => 'Menu Seleksi Proposal'],
            ['name' => 'Prop: Tambah Proposal', 'slug' => 'prop-tambah', 'description' => 'Menu Tambah Proposal'],
            ['name' => 'Prop: Mon Proposal', 'slug' => 'prop-mon', 'description' => 'Menu Monitoring Proposal'],
            ['name' => 'Prop: Lihat Proposal ACC', 'slug' => 'prop-acc-lihat', 'description' => 'Menu Lihat Proposal ACC'],
            ['name' => 'Prop: Buat/Proses Proposal ACC', 'slug' => 'prop-acc-buat', 'description' => 'Menu Buat dan Proses Proposal ACC'],
            
            // Others
            ['name' => 'Berita Acara', 'slug' => 'ba-main', 'description' => 'Menu Berita Acara'],
            ['name' => 'Laporan Kerusakan', 'slug' => 'kerusakan-main', 'description' => 'Menu Laporan Kerusakan'],
            ['name' => 'Komplain', 'slug' => 'komplain-main', 'description' => 'Menu Pengelolaan Komplain'],
            ['name' => 'Saran & Kritik', 'slug' => 'saran-main', 'description' => 'Menu Saran & Kritik Public'],
            
            // Operasional
            ['name' => 'Ops: Monitoring Meja', 'slug' => 'ops-meja', 'description' => 'Menu Monitoring Meja (QR)'],
            ['name' => 'Ops: Log Scan', 'slug' => 'ops-log-scan', 'description' => 'Menu Log Scan Pelanggan'],
            ['name' => 'Barang Lelang', 'slug' => 'lelang-main', 'description' => 'Menu Barang Lelang'],
            
            // Persuratan
            ['name' => 'Surat: Daftar Surat', 'slug' => 'surat-daftar', 'description' => 'Menu Daftar Surat'],
            ['name' => 'Surat: Buat Baru', 'slug' => 'surat-buat', 'description' => 'Menu Buat Surat Baru'],
            
            // System & Tools
            ['name' => 'AI Assistant', 'slug' => 'ai-chat', 'description' => 'Fitur AI Chat Assistant'],
            ['name' => 'Tools: Akun Tenant', 'slug' => 'tools-akun-tenant', 'description' => 'Menu Akun Tenant'],
        ];

        // Hapus slug lama jika ada untuk mencegah tabrakan Unique Name Constraint
        AppFeature::where('slug', 'prop-pengajuan-baru')->delete();

        foreach ($features as $feature) {
            $f = AppFeature::updateOrCreate(['slug' => $feature['slug']], $feature);
            
            // Admin & SPV full access
            AppFeatureRole::updateOrCreate(['app_feature_id' => $f->id, 'role' => 'admin']);
            AppFeatureRole::updateOrCreate(['app_feature_id' => $f->id, 'role' => 'spv']);
        }
    }
}
