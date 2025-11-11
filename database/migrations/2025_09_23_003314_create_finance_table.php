<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');
            $table->string('nama_lengkap', 255)->nullable();
            $table->string('img_profile', 255)->default('blank.png');
            $table->string('provinsi', 255)->nullable();
            $table->string('kota', 255)->nullable();
            $table->string('kecamatan', 255)->nullable();
            $table->string('desa', 255)->nullable();
            $table->string('kode_pos', 255)->nullable();
            $table->string('detail_alamat', 255)->nullable();
            $table->timestamps(); // otomatis bikin created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance');
    }
};
