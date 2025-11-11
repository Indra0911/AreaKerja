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
        Schema::create('lowongan_perusahaans', function (Blueprint $table) {
            $table->id();

            // Relasi ke perusahaan
            $table->unsignedBigInteger('perusahaan_id')->nullable();
            $table->foreign('perusahaan_id')->references('id')->on('perusahaans')->onDelete('set null');

            // Relasi ke paket lowongan
            $table->unsignedBigInteger('paket_id')->nullable();
            $table->foreign('paket_id')->references('id')->on('paket_lowongans')->onDelete('set null');

            // Data lowongan
            $table->string('nama')->nullable();
            $table->string('slug')->unique();
            $table->string('jenis')->nullable(); // fulltime, parttime, freelance, internship
            $table->boolean('rekomendasi')->default(false);

            // Informasi gaji
            $table->unsignedBigInteger('gaji_awal');
            $table->unsignedBigInteger('gaji_akhir');
            $table->string('label_gaji')->nullable(); // contoh: "Negosiasi", "Confidential"

            // Detail deskripsi
            $table->text('deskripsi')->nullable();
            $table->string('alamat')->nullable();
            $table->string('kategori')->nullable(); // contoh: IT, Finance, Marketing
            $table->date('batas_lamaran')->nullable();

            // Persyaratan & benefit
            $table->text('syarat_pekerjaan')->nullable();
            $table->text('tanggung_jawab')->nullable();
            $table->text('benefit')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lowongan_perusahaans');
    }
};
