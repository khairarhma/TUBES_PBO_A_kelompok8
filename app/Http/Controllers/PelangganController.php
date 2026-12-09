<?php

namespace App\Http\Controllers;

use App\Services\Interfaces\PelangganServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Inheritance: mewarisi Controller, jadi bisa memakai $this->sukses() dari class induk.
class PelangganController extends Controller
{
    // Dependency Injection: Laravel mengisi $pelanggan dengan PelangganService
    // (pasangan interface -> class ada di AppServiceProvider)
    public function __construct(private readonly PelangganServiceInterface $pelanggan)
    {
    }

    public function index(): JsonResponse
    {
        return $this->sukses($this->pelanggan->semua());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'hewan' => 'required|array|min:1',
            'hewan.*.nama' => 'required|string|max:255',
            'hewan.*.jenis' => 'required|string|max:20',
        ]);

        return $this->sukses($this->pelanggan->buat($validated), 'Pelanggan dan hewan berhasil didaftarkan', 201);
    }

    public function show(string $id): JsonResponse
    {
        return $this->sukses($this->pelanggan->cari($id));
    }

    public function destroy(string $id): JsonResponse
    {
        $this->pelanggan->hapus($id);

        return $this->sukses(pesan: $this->pesanHapus());
    }

    // Override: menimpa pesanHapus() milik class induk
    protected function pesanHapus(): string
    {
        return 'Pelanggan beserta hewan dan antriannya berhasil dihapus';
    }
}
