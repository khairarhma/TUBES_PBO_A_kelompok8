<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

// Dilempar Service saat petugas memanggil antrian tetapi tidak ada yang menunggu.
class AntrianKosongException extends Exception
{
    public function __construct(public readonly ?string $layanan = null)
    {
        parent::__construct('Tidak ada antrian yang menunggu');
    }

    // Laravel otomatis memakai method ini untuk mengubah exception menjadi response JSON
    public function render(): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $this->getMessage(),
        ], 404);
    }
}
