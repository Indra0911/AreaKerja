<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('catatan_transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('dari', 255)->nullable();
            $table->double('koin')->default(0);
            $table->string('no_referensi', 255)->nullable();
            $table->string('pesanan', 255)->nullable();
            $table->string('sumber_dana', 255)->nullable();
            $table->string('tunai', 255)->nullable();
            $table->string('created_at', 10)->nullable();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('catatan_transaksi');
    }
};
