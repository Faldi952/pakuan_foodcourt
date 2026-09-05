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
        Schema::create('menu_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_masuk_id')->constrained('tenant_masuks')->onDelete('cascade');
            $table->string('nama_pengaju')->nullable();
            $table->string('no_whatsapp')->nullable();
            $table->text('catatan_tenant')->nullable();
            $table->string('foto_tenant_path')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('catatan_admin')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->longText('payload_json'); // Menyimpan daftar menu & varian dalam bentuk JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_submissions');
    }
};
