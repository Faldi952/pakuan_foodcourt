<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('tenant_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_masuk_id')->constrained()->onDelete('cascade');
            $table->string('password'); // hashed
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tenant_accounts');
    }
};
