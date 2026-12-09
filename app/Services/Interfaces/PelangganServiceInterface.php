<?php

namespace App\Services\Interfaces;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Collection;

// Kontrak: apa saja yang bisa dilakukan Service pelanggan
interface PelangganServiceInterface
{
    public function semua(): Collection;

    // $data = ['nama' =>, 'telepon' =>, 'hewan' => [['nama' =>, 'jenis' =>], ...]]
    public function buat(array $data): Pelanggan;

    public function cari(string $id): Pelanggan;

    public function hapus(string $id): void;
}
