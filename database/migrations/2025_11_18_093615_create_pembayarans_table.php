<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('kode_invoice');
            $table->string('nama_tenant');
            $table->string('kode_tenant');
            $table->decimal('jumlah_tagihan', 15, 2); // Misal: Rp 1.000.000,00
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status', ['pending', 'paid', 'overdue'])->default('pending');
            $table->timestamps();
        });

        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->string('metode_pembayaran'); // Cash, Transfer, dll
            $table->decimal('jumlah_dibayar', 15, 2);
            $table->date('tanggal_pembayaran');
            $table->string('bukti_pembayaran')->nullable(); // Upload bukti transfer
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('invoices');
    }
};
