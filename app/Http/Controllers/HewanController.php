<?php

namespace App\Http\Controllers;

use App\Services\Interfaces\HewanServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Inheritance: mewarisi Controller, jadi bisa memakai $this->sukses() dari class induk.
class HewanController extends Controller
{
    public function __construct(private readonly HewanServiceInterface $hewan)
    {
    }

    // Daftar semua hewan + pemiliknya
    public function index(): JsonResponse
    {
        return $this->sukses($this->hewan->semua());
    }

    // Tambah hewan baru untuk pelanggan yang sudah ada
    public function store(Request $request, string $pelangganId): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:20',
        ]);

        return $this->sukses(
            $this->hewan->tambahUntukPelanggan($pelangganId, $validated),
            'Hewan berhasil ditambahkan ke pelanggan',
            201,
        );
    }
}
