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
        \DB::table('app_features')->insert([
            [
                'name' => 'System: Manajemen User',
                'slug' => 'sys-mgmt',
                'is_active' => true,
                'description' => 'Akses ke pengaturan user dan hak akses sistem.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'System: Magic Link & QR',
                'slug' => 'sys-magic-links',
                'is_active' => true,
                'description' => 'Akses ke pengelolaan Magic Link dan QR Code.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \DB::table('app_features')->whereIn('slug', ['sys-mgmt', 'sys-magic-links'])->delete();
    }
};
