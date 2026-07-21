<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('proposal_accs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_proposal_id')->constrained('pengajuan_proposals')->onDelete('cascade');
            $table->string('no_acc')->unique();
            $table->date('tanggal_acc');
            $table->text('catatan')->nullable();
            $table->string('approved_by')->nullable();
            $table->decimal('total_acc', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('proposal_acc_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_acc_id')->constrained('proposal_accs')->onDelete('cascade');
            $table->foreignId('pengajuan_proposal_item_id')->nullable()->constrained('pengajuan_proposal_items')->onDelete('set null');
            $table->string('nama_barang');
            $table->integer('qty_pengajuan');
            $table->decimal('harga_satuan_pengajuan', 15, 2);
            $table->integer('qty_acc');
            $table->decimal('harga_satuan_acc', 15, 2);
            $table->decimal('total_acc', 15, 2);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposal_acc_items');
        Schema::dropIfExists('proposal_accs');
    }
};
