<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { 
    public function up(): void {
        Schema::create('pelamars', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->nullable();
            $table->string('nama_pelamar')->nullable();
            $table->string('deskripsi_diri')->nullable();
            $table->string('tanggal_lahir')->nullable();
            $table->enum('gender', ['laki-laki','perempuan'])->nullable();
            $table->string('teleponPelamar')->nullable();
            $table->string('divisi')->nullable();
            $table->string('mulai_pelatihan')->nullable();
            $table->string('selesai_pelatihan')->nullable();
            $table->string('img_profile')->nullable();
            $table->enum('kategori', ['pelamar','calon kandidat','kandidat aktif', 'kandidat nonaktif'])->nullable();
            $table->string('gaji_minimal')->nullable();
            $table->string('gaji_maksimal')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('pelamars');
    }
};  