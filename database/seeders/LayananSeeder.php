<?php

namespace Database\Seeders;

use App\Enums\JenisLayanan;
use App\Models\Layanan;
use Illuminate\Database\Seeder;

// Data master layanan (kode diambil dari Enum)
class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [JenisLayanan::Grooming, 'Grooming', 'GRM', 60000, 1],
            [JenisLayanan::CekDokter, 'Pemeriksaan Dokter Hewan', 'VET', 80000, 2],
            [JenisLayanan::Vaksinasi, 'Vaksinasi', 'VAC', 120000, 2],
            [JenisLayanan::Darurat, 'Darurat', 'EMG', 250000, 5],
        ];

        foreach ($data as [$jenis, $nama, $awalan, $tarif, $prioritas]) {
            Layanan::create([
                'kode' => $jenis->value,
                'nama_layanan' => $nama,
                'awalan' => $awalan,
                'tarif' => $tarif,
                'prioritas' => $prioritas,
            ]);
        }
    }
}
