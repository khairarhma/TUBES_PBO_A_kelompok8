<?php

namespace App\Services\Interfaces;

use App\Exceptions\AntrianKosongException;
use App\Exceptions\StatusTidakValidException;
use App\Models\Antrian;
use Illuminate\Database\Eloquent\Collection;

// Kontrak: semua proses antrian (ambil nomor, panggil, ubah status)
interface AntrianServiceInterface
{
    // Daftar antrian, boleh disaring berdasarkan nama status dan/atau kode layanan
    public function daftar(?string $status = null, ?string $layanan = null): Collection;

    public function ambilNomor(int|string $hewanId, string $kodeLayanan): Antrian;

    public function cari(string $id): Antrian;

    /** @throws AntrianKosongException */
    public function panggil(?string $layanan = null): Antrian;

    /** @throws StatusTidakValidException */
    public function mulai(string $id): Antrian;

    /** @throws StatusTidakValidException */
    public function selesai(string $id): Antrian;

    /** @throws StatusTidakValidException */
    public function batal(string $id): Antrian;
        public function hapus(string $id): void;
}
