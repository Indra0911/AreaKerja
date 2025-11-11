<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HargaPembayaranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('harga_pembayarans')->insert([
            ['nama' => 'Pendaftaran Kandidat', 'jumlah_koin' => null, 'harga' => 100000],
            ['nama' => 'Top Up 10 Koin AreaKerja', 'jumlah_koin' => 10, 'harga' => 100000],
            ['nama' => 'Top Up 100 Koin AreaKerja', 'jumlah_koin' => 100, 'harga' => 500000],
            ['nama' => 'Top Up 500 Koin AreaKerja', 'jumlah_koin' => 500, 'harga' => 1000000],
            ['nama' => 'Top Up 1.000 Koin AreaKerja', 'jumlah_koin' => 1000, 'harga' => 2000000],
            ['nama' => 'Top Up 10.000 Koin AreaKerja', 'jumlah_koin' => 10000, 'harga' => 10000000],
        ]);
    }
}
