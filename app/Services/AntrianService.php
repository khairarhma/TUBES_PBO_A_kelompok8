<?php

namespace App\Services;

use App\Enums\StatusAntrian;
use App\Exceptions\AntrianKosongException;
use App\Exceptions\StatusTidakValidException;
use App\Models\Antrian;
use App\Models\Layanan;
use App\Models\Status;
use App\Services\Interfaces\AntrianServiceInterface;
use Illuminate\Database\Eloquent\Collection;

// Semua proses data antrian ada di sini (query Model, hitung nomor, pilih strategi, insert/update).
// Controller hanya menerima request dan mengembalikan response.
class AntrianService implements AntrianServiceInterface
{
    // Relasi yang ikut dimuat di setiap hasil
    private const RELASI = ['hewan.pelanggan', 'layanan', 'status'];

    public function daftar(?string $status = null, ?string $layanan = null): Collection
    {
        $query = Antrian::with(self::RELASI);

        if ($status) {
            $query->where('status_id', Status::where('status', $status)->value('id'));
        }
        if ($layanan) {
            $query->where('layanan_id', Layanan::where('kode', $layanan)->value('id'));
        }

        return $query->orderBy('id')->get();
    }

    public function ambilNomor(int|string $hewanId, string $kodeLayanan): Antrian
    {
        $layanan = Layanan::where('kode', $kodeLayanan)->firstOrFail();

        // Nomor urut dihitung per layanan: GRM-001, GRM-002, ...
        $urutan = Antrian::where('layanan_id', $layanan->id)->count() + 1;

        $antrian = Antrian::create([
            'nomor' => $layanan->awalan . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT),
            'hewan_id' => $hewanId,
            'layanan_id' => $layanan->id,
            'status_id' => $this->idStatus(StatusAntrian::Menunggu),
        ]);

        return $antrian->load(self::RELASI);
    }

    public function cari(string $id): Antrian
    {
        return Antrian::with(self::RELASI)->findOrFail($id);
    }

    // Petugas memanggil antrian berikutnya (boleh dibatasi satu layanan)
    public function panggil(?string $layanan = null): Antrian
    {
        // Ambil semua antrian yang masih menunggu
        $query = Antrian::with('layanan')->where('status_id', $this->idStatus(StatusAntrian::Menunggu));

        if ($layanan) {
            $query->where('layanan_id', Layanan::where('kode', $layanan)->value('id'));
        }

        $daftar = $query->get();   // hasilnya Collection

        if ($daftar->isEmpty()) {
            throw new AntrianKosongException($layanan);
        }

        // Pilih siapa yang dipanggil sesuai strategi (config/petshop.php)
        if (config('petshop.strategy') === 'fifo') {
            // FIFO: yang datang paling awal (id terkecil)
            $berikutnya = $daftar->sortBy('id')->first();
        } else {
            // Prioritas: prioritas layanan terbesar dulu, kalau sama yang datang awal
            $berikutnya = $daftar->sortBy([['layanan.prioritas', 'desc'], ['id', 'asc']])->first();
        }

        $berikutnya->update(['status_id' => $this->idStatus(StatusAntrian::Dipanggil)]);

        return $berikutnya->load(self::RELASI);
    }

    // dipanggil -> dilayani
    public function mulai(string $id): Antrian
    {
        return $this->ubahStatus($id, [StatusAntrian::Dipanggil], StatusAntrian::Dilayani);
    }

    // dilayani -> selesai
    public function selesai(string $id): Antrian
    {
        return $this->ubahStatus($id, [StatusAntrian::Dilayani], StatusAntrian::Selesai);
    }

    // menunggu / dipanggil -> batal
    public function batal(string $id): Antrian
    {
        return $this->ubahStatus($id, [StatusAntrian::Menunggu, StatusAntrian::Dipanggil], StatusAntrian::Batal);
    }

    // Mengambil id baris tabel status dari Enum, contoh: idStatus(StatusAntrian::Menunggu) -> 1
    private function idStatus(StatusAntrian $status): int
    {
        return Status::where('status', $status->value)->value('id');
    }

    // Dipakai bersama oleh mulai / selesai / batal
    // $statusBoleh = status saat ini yang diizinkan untuk berpindah
    private function ubahStatus(string $id, array $statusBoleh, StatusAntrian $statusBaru): Antrian
    {
        $antrian = Antrian::with('status')->findOrFail($id);
        $sekarang = $antrian->status->status;   // sudah berupa Enum (hasil cast)

        if (! in_array($sekarang, $statusBoleh)) {
            throw new StatusTidakValidException($sekarang, $statusBaru);
        }

        $antrian->update(['status_id' => $this->idStatus($statusBaru)]);

        return $antrian->load(self::RELASI);
    }
        public function hapus(string $id): void
    {
        $antrian = $this->cari($id);
        $antrian->delete();
    }
}
