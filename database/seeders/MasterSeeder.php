<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Hanya data master (layanan + status). Dipakai juga oleh test agar tabel antrian tetap kosong.
class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LayananSeeder::class,
            StatusSeeder::class,
        ]);
    }
}
