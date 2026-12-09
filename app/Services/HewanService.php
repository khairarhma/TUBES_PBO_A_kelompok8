<?php

namespace App\Services;

use App\Models\Hewan;
use App\Models\Pelanggan;
use App\Services\Interfaces\HewanServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class HewanService implements HewanServiceInterface
{
    public function semua(): Collection
    {
        return Hewan::with('pelanggan')->orderBy('id')->get();
    }

    public function tambahUntukPelanggan(string $pelangganId, array $data): Hewan
    {
        // findOrFail: kalau pelanggan tidak ada -> 404
        $pelanggan = Pelanggan::findOrFail($pelangganId);

        return $pelanggan->hewan()->create($data)->load('pelanggan');
    }
}
