<?php

namespace Tests\Unit;

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\StatusController;
use App\Models\Antrian;
use App\Services\Interfaces\AntrianServiceInterface;
use Mockery;
use Tests\TestCase;

class ControllerTest extends TestCase
{
    // Inheritance: semua controller mewarisi class dasar Controller
    public function test_semua_controller_mewarisi_controller_dasar(): void
    {
        foreach ([AntrianController::class, HewanController::class, LayananController::class,
                  PelangganController::class, StatusController::class] as $class) {
            $this->assertInstanceOf(Controller::class, (new \ReflectionClass($class))->newInstanceWithoutConstructor());
        }
    }

    // Service diganti objek palsu (mock) -> yang diuji murni Controller-nya
    public function test_controller_memanggil_service_dan_membungkus_json(): void
    {
        $antrian = new Antrian(['nomor' => 'GRM-001']);

        $service = Mockery::mock(AntrianServiceInterface::class);
        $service->shouldReceive('cari')->once()->with('7')->andReturn($antrian);

        $response = (new AntrianController($service))->show('7');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertTrue($response->getData()->status);
        $this->assertSame('GRM-001', $response->getData()->data->nomor);
    }

    // Inheritance: method milik induk diwarisi anak, dan anak boleh menimpa (override) method induk
    public function test_method_induk_diwarisi_dan_pesan_hapus_ditimpa_anak(): void
    {
        // 1. sukses() ditulis HANYA di class induk, bukan di anak -> berarti diwarisi
        foreach ([AntrianController::class, HewanController::class, LayananController::class,
                  PelangganController::class, StatusController::class] as $class) {
            $this->assertSame(Controller::class, (new \ReflectionMethod($class, 'sukses'))->getDeclaringClass()->getName());
        }

        // 2. hasil sukses() dari induk: format JSON seragam
        $response = $this->panggilProtected(new class extends Controller {}, 'sukses', [['a' => 1], 'Berhasil', 201]);
        $this->assertSame(201, $response->getStatusCode());
        $this->assertSame(['status' => true, 'message' => 'Berhasil', 'data' => ['a' => 1]], json_decode($response->getContent(), true));

        // 3. pesanHapus(): induk punya isi bawaan, dua anak menimpanya dengan isi sendiri
        $induk = $this->panggilProtected(new class extends Controller {}, 'pesanHapus');
        $antrian = $this->panggilProtected((new \ReflectionClass(AntrianController::class))->newInstanceWithoutConstructor(), 'pesanHapus');
        $pelanggan = $this->panggilProtected((new \ReflectionClass(PelangganController::class))->newInstanceWithoutConstructor(), 'pesanHapus');

        $this->assertSame('Data berhasil dihapus', $induk);
        $this->assertSame('Antrian berhasil dihapus', $antrian);
        $this->assertSame('Pelanggan beserta hewan dan antriannya berhasil dihapus', $pelanggan);
    }

    // Helper kecil: memanggil method protected lewat Reflection
    private function panggilProtected(object $objek, string $method, array $argumen = []): mixed
    {
        return (new \ReflectionMethod($objek, $method))->invoke($objek, ...$argumen);
    }
}
