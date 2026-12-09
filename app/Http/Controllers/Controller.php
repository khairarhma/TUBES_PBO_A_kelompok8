<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
   
    protected function sukses(mixed $data = null, ?string $pesan = null, int $kode = 200): JsonResponse
    {
        $body = ['status' => true];

        if ($pesan !== null) {
            $body['message'] = $pesan;
        }

        if ($data !== null) {
            $body['data'] = $data;
        }

        return response()->json($body, $kode);
    }


    protected function pesanHapus(): string
    {
        return 'Data berhasil dihapus';
    }
}
