<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HargaKoinSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('harga_koins')->insert([
            ['nama' => 'Pasang Lowongan Bronze', 'harga' => 150],
            ['nama' => 'Pasang Lowongan Silver', 'harga' => 150],
            ['nama' => 'Pasang Lowongan Gold', 'harga' => 150],
            ['nama' => 'Open Talent Hunter', 'harga' => 150],
            ['nama' => 'Open CV', 'harga' => 150],
            ['nama' => 'Berlangganan', 'harga' => 150],
        ]);
    }
}
