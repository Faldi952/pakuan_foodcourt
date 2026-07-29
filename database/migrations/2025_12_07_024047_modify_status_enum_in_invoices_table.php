<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::table('invoices')->where('status', 'pending')->update(['status' => 'unpaid']);
            return;
        }

        // LANGKAH 1: Ubah jadi VARCHAR dulu (Jembatan)
        // Ini agar kolom bisa menampung 'pending' DAN 'unpaid' sementara waktu tanpa error
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status VARCHAR(50)");

        // LANGKAH 2: Bersihkan Data
        // Ubah semua data lama yang 'pending' menjadi 'unpaid'
        DB::table('invoices')->where('status', 'pending')->update(['status' => 'unpaid']);

        // LANGKAH 3: Tetapkan Aturan Baru
        // Karena semua data sudah bersih (jadi 'unpaid'), sekarang aman untuk mengunci statusnya
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status ENUM('unpaid', 'paid', 'partial', 'overdue') DEFAULT 'unpaid'");
    }

    public function down()
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::table('invoices')->where('status', 'unpaid')->update(['status' => 'pending']);
            return;
        }

        // Kembalikan ke VARCHAR dulu untuk keamanan rollback
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status VARCHAR(50)");

        // Balikkan data 'unpaid' jadi 'pending'
        DB::table('invoices')->where('status', 'unpaid')->update(['status' => 'pending']);

        // Kunci kembali ke aturan lama
        DB::statement("ALTER TABLE invoices MODIFY COLUMN status ENUM('pending', 'paid', 'partial', 'overdue') DEFAULT 'pending'");
    }
};
