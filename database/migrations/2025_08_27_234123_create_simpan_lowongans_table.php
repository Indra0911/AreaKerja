<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('simpan_lowongans', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pelamar_id')->nullable();
            $table->bigInteger('lowongan_id')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void {
        Schema::dropIfExists('simpan_lowongans');
    }
}; 
