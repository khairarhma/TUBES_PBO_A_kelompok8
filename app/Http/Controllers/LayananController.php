<?php

namespace App\Http\Controllers;

use App\Services\Interfaces\LayananServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Inheritance: mewarisi Controller, jadi bisa memakai $this->sukses() dari class induk.
class LayananController extends Controller
{
    public function __construct(private readonly LayananServiceInterface $layanan)
    {
    }

    public function index(): JsonResponse
    {
        return $this->sukses($this->layanan->semua());
    }

    // Mengubah data master, misalnya menaikkan prioritas atau tarif
    public function update(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'nama_layanan' => 'required_without_all:tarif,prioritas|string|max:255',
            'tarif'        => 'required_without_all:nama_layanan,prioritas|integer|min:0',
            'prioritas'    => 'required_without_all:nama_layanan,tarif|integer|min:1|max:9',
        ]);

        return $this->sukses($this->layanan->ubah($id, $validated), 'Data layanan berhasil diperbarui');
    }
}
