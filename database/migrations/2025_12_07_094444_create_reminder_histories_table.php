<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('reminder_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_masuk_id'); // Relasi ke tenant
            $table->unsignedBigInteger('user_id')->nullable(); // Siapa admin yang mengirim
            $table->timestamp('sent_at'); // Kapan dikirim
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminder_histories');
    }
};
