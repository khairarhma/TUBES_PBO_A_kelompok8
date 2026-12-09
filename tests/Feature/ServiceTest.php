<?php

namespace Tests\Feature;

use App\Exceptions\AntrianKosongException;
use App\Exceptions\StatusTidakValidException;
use App\Http\Controllers\AntrianController;
use App\Models\Pelanggan;
use App\Services\AntrianService;
use App\Services\Interfaces\AntrianServiceInterface;
use App\Services\Interfaces\LayananServiceInterface;
use App\Services\Interfaces\PelangganServiceInterface;
use App\Services\Interfaces\StatusServiceInterface;
use App\Services\LayananService;
use App\Services\PelangganService;
use App\Services\StatusService;
use Database\Seeders\MasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionClass;
use Tests\TestCase;

// Menguji lapisan Service + Dependency Injection (tanpa lewat HTTP)
class ServiceTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;
    protected string $seeder = MasterSeeder::class;

    public function test_interface_service_dipasangkan_ke_class_di_container(): void
    {
        $this->assertInstanceOf(PelangganService::class, app(PelangganServiceInterface::class));
        $this->assertInstanceOf(LayananService::class, app(LayananServiceInterface::class));
        $this->assertInstanceOf(StatusService::class, app(StatusServiceInterface::class));
        $this->assertInstanceOf(AntrianService::class, app(AntrianServiceInterface::class));
    }

    public function test_controller_meminta_interface_lewat_constructor(): void
    {
        $param = (new ReflectionClass(AntrianController::class))->getConstructor()->getParameters()[0];

        $this->assertSame(AntrianServiceInterface::class, $param->getType()->getName());
        $this->assertInstanceOf(AntrianController::class, app(AntrianController::class));
    }

    public function test_service_pelanggan_menyimpan_pelanggan_beserta_hewan(): void
    {
        $pelanggan = app(PelangganServiceInterface::class)->buat([
            'nama' => 'Rudi', 'telepon' => '0811',
            'hewan' => [['nama' => 'Max', 'jenis' => 'anjing'], ['nama' => 'Kiki', 'jenis' => 'kucing']],
        ]);

        $this->assertCount(2, $pelanggan->hewan);
        $this->assertDatabaseHas('hewan', ['nama' => 'Kiki', 'pelanggan_id' => $pelanggan->id]);
    }

    public function test_service_antrian_membuat_nomor_dan_status_awal(): void
    {
        $hewan = $this->buatHewan();

        $antrian = app(AntrianServiceInterface::class)->ambilNomor($hewan->id, 'darurat');

        $this->assertSame('EMG-001', $antrian->nomor);
        $this->assertSame('menunggu', $antrian->status->status->value);
    }

    public function test_service_panggil_saat_kosong_melempar_exception(): void
    {
        $this->expectException(AntrianKosongException::class);

        app(AntrianServiceInterface::class)->panggil();
    }

    public function test_service_ubah_status_tidak_valid_melempar_exception(): void
    {
        $service = app(AntrianServiceInterface::class);
        $antrian = $service->ambilNomor($this->buatHewan()->id, 'grooming');

        $this->expectException(StatusTidakValidException::class);

        $service->selesai((string) $antrian->id);   // belum dipanggil
    }

    private function buatHewan()
    {
        return Pelanggan::create(['nama' => 'Rudi', 'telepon' => '0811'])
            ->hewan()->create(['nama' => 'Max', 'jenis' => 'anjing']);
    }
}
