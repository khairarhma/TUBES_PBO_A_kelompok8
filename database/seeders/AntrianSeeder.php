<?php

namespace Database\Seeders;

use App\Enums\JenisLayanan;
use App\Enums\StatusAntrian;
use App\Models\Antrian;
use App\Models\Hewan;
use App\Models\Layanan;
use App\Models\Status;
use Illuminate\Database\Seeder;

// Data contoh antrian (butuh LayananSeeder, StatusSeeder, PelangganSeeder sudah dijalankan)
class AntrianSeeder extends Seeder
{
    public function run(): void
    {
        $this->buat('Bruno', JenisLayanan::Grooming, StatusAntrian::Menunggu);     // GRM-001
        $this->buat('Cotton', JenisLayanan::CekDokter, StatusAntrian::Menunggu);   // VET-001
        $this->buat('Coco', JenisLayanan::Vaksinasi, StatusAntrian::Menunggu);     // VAC-001
        $this->buat('Mimi', JenisLayanan::Darurat, StatusAntrian::Dipanggil);      // EMG-001
        $this->buat('Oyen', JenisLayanan::Grooming, StatusAntrian::Selesai);       // GRM-002
    }

    private function buat(string $namaHewan, JenisLayanan $jenis, StatusAntrian $status): void
    {
        $hewan = Hewan::where('nama', $namaHewan)->firstOrFail();
        $layanan = Layanan::where('kode', $jenis->value)->firstOrFail();
        $urutan = Antrian::where('layanan_id', $layanan->id)->count() + 1;

        Antrian::create([
            'nomor' => $layanan->awalan . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT),
            'hewan_id' => $hewan->id,
            'layanan_id' => $layanan->id,
            'status_id' => Status::where('status', $status->value)->value('id'),
        ]);
    }
}
