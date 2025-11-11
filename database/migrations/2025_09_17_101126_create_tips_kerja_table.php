<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tips_kerjas', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->text('intro')->nullable();
            $table->string('penulis')->nullable();
            $table->string('image')->nullable();
            $table->enum('status', ['terbit', 'belum terbit'])->default('belum terbit');
            $table->string('section')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tips_kerjas');
    }
};
