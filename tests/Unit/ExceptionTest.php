<?php

namespace Tests\Unit;

use App\Enums\StatusAntrian;
use App\Exceptions\AntrianKosongException;
use App\Exceptions\StatusTidakValidException;
use Tests\TestCase;

class ExceptionTest extends TestCase
{
    public function test_antrian_kosong_menjadi_json_404(): void
    {
        $response = (new AntrianKosongException())->render();

        $this->assertSame(404, $response->getStatusCode());
        $this->assertFalse($response->getData()->status);
    }

    public function test_status_tidak_valid_menjadi_json_409_dengan_pesan(): void
    {
        $e = new StatusTidakValidException(StatusAntrian::Menunggu, StatusAntrian::Selesai);

        $this->assertSame('Status menunggu tidak bisa diubah ke selesai', $e->getMessage());
        $this->assertSame(409, $e->render()->getStatusCode());
    }
}
