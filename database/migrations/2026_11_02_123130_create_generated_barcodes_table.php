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
        Schema::create('generated_barcodes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type', 20)->default('qr'); // 'qr' atau 'barcode'
            $table->text('content');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generated_barcodes');
    }
};
