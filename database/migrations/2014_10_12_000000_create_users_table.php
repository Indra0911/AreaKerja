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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique(); // Username
            $table->string('email')->unique(); // Email
            $table->string('no_tlp', 20)->nullable(); // Nomor Telepon
            $table->timestamp('email_verified_at')->nullable(); // Verifikasi email
            $table->string('password'); // Password
            $table->enum('role', ['pelamar','perusahaan','admin','finance','superadmin']); // Role user
            $table->boolean('verified')->default(false); // Status verifikasi akun
            $table->string('alasan_freeze_akun')->nullable(); // Alasan freeze (opsional)
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
