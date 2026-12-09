<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

// Data contoh pelanggan + hewan
class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $budi = Pelanggan::create(['nama' => 'Budi Santoso', 'telepon' => '081234560001']);
        $budi->hewan()->create(['nama' => 'Bruno', 'jenis' => 'anjing']);
        $budi->hewan()->create(['nama' => 'Mimi', 'jenis' => 'kucing']);

        $sari = Pelanggan::create(['nama' => 'Sari Wulandari', 'telepon' => '081234560002']);
        $sari->hewan()->create(['nama' => 'Cotton', 'jenis' => 'kelinci']);

        $andi = Pelanggan::create(['nama' => 'Andi Pratama', 'telepon' => '081234560003']);
        $andi->hewan()->create(['nama' => 'Coco', 'jenis' => 'anjing']);

        $lina = Pelanggan::create(['nama' => 'Lina Marlina', 'telepon' => '081234560004']);
        $lina->hewan()->create(['nama' => 'Oyen', 'jenis' => 'kucing']);
    }
}
