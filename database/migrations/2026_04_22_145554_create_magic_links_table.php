<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magic_links', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // E.g., "Akses Invoice Kasir B"
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('url_target'); // Where to redirect
            $table->string('token')->unique();
            
            // New PIN & Active mechanisms
            $table->string('pin_code')->nullable(); // Security PIN for access
            $table->boolean('is_active')->default(true); // Can manually be disabled
            
            $table->boolean('is_single_use')->default(false); // Default to multi-use now
            $table->boolean('is_used')->default(false);
            $table->integer('used_count')->default(0);
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magic_links');
    }
};
