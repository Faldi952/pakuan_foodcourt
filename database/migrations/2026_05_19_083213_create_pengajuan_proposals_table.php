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
        Schema::create('pengajuan_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('reviewed_by_draft')->nullable();
            $table->string('reviewed_by_adjs')->nullable();
            $table->string('reviewed_by_dcs')->nullable();
            $table->string('drafter');
            $table->string('section');
            $table->date('date');
            $table->string('subject');
            $table->text('latar_belakang')->nullable();
            $table->text('tujuan')->nullable();
            $table->string('effective_periode')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_proposals');
    }
};
