<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pengalaman_kerjas', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pelamar_id')->nullable();
            $table->string('posisi_pekerjaan')->nullable();
            $table->string('jabatan_pekerjaan')->nullable();
            $table->string('nama_perusahaan')->nullable();
            $table->string('tahun_awal')->nullable();
            $table->string('tahun_akhir')->nullable();
            $table->string('deskripsi')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }


    public function down(): void {
        Schema::dropIfExists('pengalaman_kerjas');
    }
};