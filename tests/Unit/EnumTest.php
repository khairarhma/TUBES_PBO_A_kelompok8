<?php

namespace Tests\Unit;

use App\Enums\JenisLayanan;
use App\Enums\StatusAntrian;
use App\Models\Layanan;
use Tests\TestCase;

// UNIT TEST: menguji bagian kecil secara terpisah, tanpa HTTP dan tanpa database.
class EnumTest extends TestCase
{
    public function test_jenis_layanan_punya_4_kode_yang_sah(): void
    {
        $this->assertSame(
            ['grooming', 'cek_dokter', 'vaksinasi', 'darurat'],
            array_map(fn ($c) => $c->value, JenisLayanan::cases()),
        );
        $this->assertNull(JenisLayanan::tryFrom('spa'));   // di luar Enum -> null
    }

    public function test_status_antrian_punya_5_status_yang_sah(): void
    {
        $this->assertSame(
            ['menunggu', 'dipanggil', 'dilayani', 'selesai', 'batal'],
            array_map(fn ($c) => $c->value, StatusAntrian::cases()),
        );
    }

    public function test_cast_model_layanan_mengubah_kode_menjadi_enum(): void
    {
        $layanan = new Layanan(['kode' => 'darurat']);   // belum disimpan ke database

        $this->assertSame(JenisLayanan::Darurat, $layanan->kode);
    }
}
