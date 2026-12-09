<?php

namespace App\Services\Interfaces;

use App\Models\Layanan;
use Illuminate\Database\Eloquent\Collection;

// Kontrak: apa saja yang bisa dilakukan Service layanan (data master)
interface LayananServiceInterface
{
    public function semua(): Collection;

    public function ubah(string $id, array $data): Layanan;
}
