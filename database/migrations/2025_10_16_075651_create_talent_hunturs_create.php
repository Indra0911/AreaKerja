<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('talent_hunters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('perusahaan_id')->nullable();
            $table->string('alamat')->nullable();
            $table->string('posisi')->nullable();
            $table->string('pengalaman_kerja')->nullable();
            $table->string('gender')->nullable();
            $table->string('gaji_awal')->nullable();
            $table->string('gaji_akhir')->nullable();
            $table->string('deskripsi')->nullable();
            $table->timestamps();

            // Relasi opsional ke tabel perusahaan
            $table->foreign('perusahaan_id')->references('id')->on('perusahaans')->onDelete('set null');
        });
    }

    /**
     * Hapus tabel jika di-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('talent_hunters');
    }
};
