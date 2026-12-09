<?php

namespace App\Services;

use App\Models\Layanan;
use App\Services\Interfaces\LayananServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class LayananService implements LayananServiceInterface
{
    public function semua(): Collection
    {
        return Layanan::orderBy('id')->get();
    }

    // Mengubah data master, misalnya menaikkan prioritas atau tarif
    public function ubah(string $id, array $data): Layanan
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->update($data);

        return $layanan;
    }
}
