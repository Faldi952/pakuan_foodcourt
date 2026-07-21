<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->string('judul_proposal');
            $table->string('nama_pengaju');
            $table->string('email_pengaju');
            $table->string('no_telepon');
            $table->text('deskripsi_usaha');
            $table->string('jenis_usaha');
            $table->decimal('modal_usaha', 15, 2);
            $table->string('lokasi_diinginkan')->nullable();
            $table->date('tanggal_pengajuan');
            $table->enum('status', ['diajukan', 'diproses', 'disetujui', 'ditolak'])->default('diajukan');
            $table->text('catatan')->nullable();
            $table->string('file_proposal_path')->nullable(); // Upload file proposal
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('proposals');
    }
};
