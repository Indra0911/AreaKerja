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
        Schema::create('catatan_cashs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('no_referensi')->nullable();
            $table->string('pesanan')->nullable();
            $table->string('dari')->nullable();
            $table->string('sumberDana')->nullable();
            $table->string('total')->nullable();
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->nullable();
            $table->string('bukti')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('catatan_cashs');
    }
};
