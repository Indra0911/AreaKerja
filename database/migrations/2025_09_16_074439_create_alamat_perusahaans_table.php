<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('alamat_perusahaan', function (Blueprint $table) {
            $table->id();

            // relasi ke perusahaan
            $table->unsignedBigInteger('perusahaan_id')->nullable();
            $table->foreign('perusahaan_id')->references('id')->on('perusahaans')->nullOnDelete();

            // kolom alamat detail
            $table->string('label', 255)->nullable();       // contoh: kantor pusat, cabang, gudang
            $table->string('desa', 255)->nullable();
            $table->string('kecamatan', 255)->nullable();
            $table->string('kota', 255)->nullable();
            $table->string('provinsi', 255)->nullable();
            $table->string('kode_pos', 255)->nullable();
            $table->string('detail', 255)->nullable();      // detail tambahan alamat

            $table->boolean('utama')->default(false);       // penanda alamat utama

            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat_perusahaan');
    }
};
