<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('perusahaans', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();

            $table->string('namaPerusahaan', 255)->nullable();
            $table->string('jenisPerusahaan', 255)->nullable();
            $table->string('websitePerusahaan', 255)->nullable();
            $table->string('teleponPerusahaan', 255)->nullable();
            $table->string('whatsapp', 255)->nullable();
            $table->string('legalitas', 255)->nullable();
            $table->string('deskripsi', 600)->nullable();
            $table->string('visi', 255)->nullable();
            $table->string('misi', 600)->nullable();
            $table->integer('koinPerusahaan')->nullable();

            $table->boolean('is_berlangganan')->default(false);
            $table->string('img_profile', 255)->default('blank.png');

            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perusahaans');
    }
};
