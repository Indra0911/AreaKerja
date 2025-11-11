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
        Schema::table('lowongan_perusahaans', function (Blueprint $table) {
            $table->string('pendidikan')->nullable()->after('kategori');
            $table->string('jurusan')->nullable()->after('pendidikan');
            $table->string('gender')->nullable()->after('jurusan');
            $table->integer('umur_min')->nullable()->after('gender');
            $table->integer('umur_max')->nullable()->after('umur_min');
            $table->string('periode_gaji')->nullable()->after('label_gaji');
        });
    }
    
    public function down(): void
    {
        Schema::table('lowongan_perusahaans', function (Blueprint $table) {
            $table->dropColumn(['pendidikan', 'jurusan', 'gender', 'umur_min', 'umur_max', 'periode_gaji']);
        });
    }
    
};
