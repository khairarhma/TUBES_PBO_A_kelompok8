<?php

namespace App\Exceptions;

use App\Enums\StatusAntrian;
use Exception;
use Illuminate\Http\JsonResponse;

// Dilempar Service saat status antrian diubah dengan urutan yang tidak diperbolehkan.
class StatusTidakValidException extends Exception
{
    public function __construct(
        public readonly StatusAntrian $dari,
        public readonly StatusAntrian $ke,
    ) {
        parent::__construct("Status {$dari->value} tidak bisa diubah ke {$ke->value}");
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $this->getMessage(),
        ], 409);
    }
}
