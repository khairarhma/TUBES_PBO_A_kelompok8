<?php

namespace App\Services;

use App\Models\Pelanggan;
use App\Services\Interfaces\PelangganServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PelangganService implements PelangganServiceInterface
{
    public function semua(): Collection
    {
        return Pelanggan::with('hewan')->latest()->get();
    }

    public function buat(array $data): Pelanggan
    {
        // Transaksi: pelanggan dan semua hewannya tersimpan bersamaan, atau tidak sama sekali
        return DB::transaction(function () use ($data) {
            $pelanggan = Pelanggan::create([
                'nama' => $data['nama'],
                'telepon' => $data['telepon'],
            ]);

            // Simpan setiap hewan milik pelanggan ini
            foreach ($data['hewan'] as $dataHewan) {
                $pelanggan->hewan()->create($dataHewan);
            }

            return $pelanggan->load('hewan');
        });
    }

    public function cari(string $id): Pelanggan
    {
        return Pelanggan::with('hewan')->findOrFail($id);
    }

    public function hapus(string $id): void
    {
        $pelanggan = $this->cari($id);
        $pelanggan->delete();
    }
}
