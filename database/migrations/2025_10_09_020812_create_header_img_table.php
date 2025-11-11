<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('header_img', function (Blueprint $table) {
            $table->id();
            $table->string('halaman'); // contoh: 'Beranda', 'Tips Kerja', dll
            $table->string('image')->nullable(); // path gambar
            $table->boolean('is_active')->default(true); // untuk toggle tampil/sembunyi
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('header_img');
    }
};
