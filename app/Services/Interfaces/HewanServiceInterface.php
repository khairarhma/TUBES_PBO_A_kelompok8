<?php

namespace App\Services\Interfaces;

use App\Models\Hewan;
use Illuminate\Database\Eloquent\Collection;

// Kontrak: apa saja yang bisa dilakukan Service hewan
interface HewanServiceInterface
{
    // Semua hewan beserta pemiliknya (pelanggan)
    public function semua(): Collection;

    // Menambah satu hewan ke pelanggan yang SUDAH terdaftar
    // $data = ['nama' =>, 'jenis' =>]
    public function tambahUntukPelanggan(string $pelangganId, array $data): Hewan;
}
