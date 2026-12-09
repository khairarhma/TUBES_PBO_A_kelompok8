<?php

namespace App\Http\Controllers;

use App\Enums\JenisLayanan;
use App\Services\Interfaces\AntrianServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Controller hanya: terima request -> validasi -> panggil Service -> kembalikan JSON.
// Pengolahan data Model dan insert ke database ada di AntrianService.
// Inheritance: mewarisi Controller, jadi bisa memakai $this->sukses() dari class induk.
class AntrianController extends Controller
{
    public function __construct(private readonly AntrianServiceInterface $antrian)
    {
    }

    // Daftar antrian, boleh disaring: ?status=menunggu&layanan=darurat
    public function index(Request $request): JsonResponse
    {
        return $this->sukses($this->antrian->daftar($request->query('status'), $request->query('layanan')));
    }

    // Ambil nomor antrian untuk satu hewan
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'hewan_id' => 'required|exists:hewan,id',
            'layanan' => ['required', Rule::enum(JenisLayanan::class)],   // harus salah satu kode di Enum
        ]);

        return $this->sukses(
            $this->antrian->ambilNomor($validated['hewan_id'], $validated['layanan']),
            'Nomor antrian berhasil dibuat',
            201,
        );
    }

    public function show(string $id): JsonResponse
    {
        return $this->sukses($this->antrian->cari($id));
    }

    // Petugas memanggil antrian berikutnya (boleh ditambah ?layanan=grooming)
    public function panggil(Request $request): JsonResponse
    {
        return $this->sukses($this->antrian->panggil($request->input('layanan')), 'Antrian berikutnya dipanggil');
    }

    // dipanggil -> dilayani
    public function mulai(string $id): JsonResponse
    {
        return $this->sukses($this->antrian->mulai($id), 'Layanan dimulai');
    }

    // dilayani -> selesai
    public function selesai(string $id): JsonResponse
    {
        return $this->sukses($this->antrian->selesai($id), 'Layanan selesai');
    }

    // menunggu / dipanggil -> batal
    public function batal(string $id): JsonResponse
    {
        return $this->sukses($this->antrian->batal($id), 'Antrian dibatalkan');
    }

    public function destroy(string $id): JsonResponse
    {
        $this->antrian->hapus($id);

        return $this->sukses(pesan: $this->pesanHapus());
    }

    // Override: menimpa pesanHapus() milik class induk
    protected function pesanHapus(): string
    {
        return 'Antrian berhasil dihapus';
    }
}
