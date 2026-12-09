<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Urutan penting: master dulu, lalu pelanggan + hewan, terakhir antrian
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LayananSeeder::class,
            StatusSeeder::class,
            PelangganSeeder::class,
            AntrianSeeder::class,
        ]);
    }
}
