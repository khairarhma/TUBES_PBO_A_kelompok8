<?php

namespace Tests\Feature;

use App\Enums\JenisLayanan;
use App\Enums\StatusAntrian;
use App\Models\Layanan;
use App\Models\Status;
use Database\Seeders\MasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AntrianTest extends TestCase
{
    use RefreshDatabase;

    // Sebelum tiap tes hanya isi tabel master (layanan + status); tabel antrian harus kosong
    protected bool $seed = true;
    protected string $seeder = MasterSeeder::class;

    // Helper: daftarkan pelanggan + 1 hewan, kembalikan id hewan
    private function buatHewan(): int
    {
        $res = $this->postJson('/api/pelanggan/create', [
            'nama' => 'Rudi', 'telepon' => '0811',
            'hewan' => [['nama' => 'Max', 'jenis' => 'anjing']],
        ])->assertCreated();

        return $res->json('data.hewan.0.id');
    }

    // Helper: ambil nomor antrian, contoh: ambil($id, JenisLayanan::Darurat)
    private function ambil(int $hewanId, JenisLayanan|string $layanan)
    {
        $kode = $layanan instanceof JenisLayanan ? $layanan->value : $layanan;

        return $this->postJson('/api/antrian/create', ['hewan_id' => $hewanId, 'layanan' => $kode]);
    }

    // ---------- tabel master + Enum ----------

    public function test_tabel_master_sinkron_dengan_enum(): void
    {
        $this->assertSame(
            collect(JenisLayanan::cases())->map->value->sort()->values()->all(),
            Layanan::pluck('kode')->map->value->sort()->values()->all(),
        );
        $this->assertSame(
            collect(StatusAntrian::cases())->map->value->sort()->values()->all(),
            Status::pluck('status')->map->value->sort()->values()->all(),
        );
    }

    public function test_kolom_model_otomatis_menjadi_enum(): void
    {
        $this->assertSame(JenisLayanan::Darurat, Layanan::where('kode', 'darurat')->first()->kode);
        $this->assertSame(StatusAntrian::Menunggu, Status::where('status', 'menunggu')->first()->status);
    }

    public function test_prioritas_hanya_ada_di_tabel_layanan(): void
    {
        $this->assertTrue(Schema::hasColumn('layanan', 'prioritas'));
        $this->assertFalse(Schema::hasColumn('antrian', 'prioritas'));
        $this->assertTrue(Schema::hasColumns('antrian', ['layanan_id', 'status_id']));
    }

    public function test_endpoint_layanan_dan_status_membaca_tabel_master(): void
    {
        $this->getJson('/api/layanan/get-all')->assertOk()
            ->assertJsonCount(4, 'data')
            ->assertJsonPath('data.3.kode', 'darurat')
            ->assertJsonPath('data.3.prioritas', 5);

        $this->getJson('/api/status/get-all')->assertOk()->assertJsonCount(5, 'data');
    }

    // ---------- pendaftaran ----------

    public function test_daftar_pelanggan_beserta_hewan_tersimpan(): void
    {
        $this->buatHewan();
        $this->assertDatabaseHas('pelanggan', ['nama' => 'Rudi']);
        $this->assertDatabaseHas('hewan', ['nama' => 'Max', 'jenis' => 'anjing']);
    }

    public function test_validasi_pendaftaran_gagal_422(): void
    {
        $this->postJson('/api/pelanggan/create', ['nama' => 'X'])->assertStatus(422);
    }

    // ---------- ambil nomor ----------

    public function test_ambil_nomor_antrian(): void
    {
        $id = $this->buatHewan();
        $this->ambil($id, JenisLayanan::Grooming)->assertCreated()
            ->assertJsonPath('data.nomor', 'GRM-001')
            ->assertJsonPath('data.status.status', 'menunggu')
            ->assertJsonPath('data.layanan.kode', 'grooming')
            ->assertJsonPath('data.layanan.prioritas', 1);

        $this->assertDatabaseHas('antrian', [
            'nomor' => 'GRM-001',
            'layanan_id' => Layanan::where('kode', 'grooming')->value('id'),
            'status_id' => Status::where('status', 'menunggu')->value('id'),
        ]);
    }

    public function test_nomor_bertambah_per_layanan(): void
    {
        $id = $this->buatHewan();
        $this->ambil($id, JenisLayanan::Grooming);
        $this->ambil($id, JenisLayanan::Grooming)->assertJsonPath('data.nomor', 'GRM-002');
        $this->ambil($id, JenisLayanan::Darurat)->assertJsonPath('data.nomor', 'EMG-001');
    }

    public function test_kode_layanan_di_luar_enum_ditolak_422(): void
    {
        $id = $this->buatHewan();
        $this->ambil($id, 'spa')->assertStatus(422);
    }

    // ---------- prioritas vs fifo ----------

    public function test_strategi_priority_mendahulukan_darurat(): void
    {
        config(['petshop.strategy' => 'priority']);
        $id = $this->buatHewan();
        $this->ambil($id, JenisLayanan::CekDokter);   // datang duluan
        $this->ambil($id, JenisLayanan::Darurat);     // datang belakangan tapi darurat

        $this->postJson('/api/antrian/panggil')
            ->assertOk()->assertJsonPath('data.nomor', 'EMG-001');
    }

    public function test_strategi_fifo_mendahulukan_yang_datang_duluan(): void
    {
        config(['petshop.strategy' => 'fifo']);
        $id = $this->buatHewan();
        $this->ambil($id, JenisLayanan::CekDokter);
        $this->ambil($id, JenisLayanan::Darurat);

        $this->postJson('/api/antrian/panggil')
            ->assertOk()->assertJsonPath('data.nomor', 'VET-001');
    }

    public function test_mengubah_prioritas_di_tabel_layanan_mengubah_urutan_panggil(): void
    {
        config(['petshop.strategy' => 'priority']);
        $id = $this->buatHewan();
        $this->ambil($id, JenisLayanan::CekDokter);   // prioritas 2
        $this->ambil($id, JenisLayanan::Vaksinasi);   // prioritas 2, datang belakangan

        // Naikkan prioritas vaksinasi lewat endpoint update layanan
        $idVaksinasi = Layanan::where('kode', 'vaksinasi')->value('id');
        $this->putJson("/api/layanan/$idVaksinasi", [
            'nama_layanan' => 'Vaksinasi', 'tarif' => 120000, 'prioritas' => 4,
        ])->assertOk();

        $this->postJson('/api/antrian/panggil')
            ->assertOk()->assertJsonPath('data.nomor', 'VAC-001');
    }

    public function test_panggil_dengan_filter_layanan(): void
    {
        $id = $this->buatHewan();
        $this->ambil($id, JenisLayanan::Darurat);
        $this->ambil($id, JenisLayanan::Grooming);

        $this->postJson('/api/antrian/panggil?layanan=grooming')
            ->assertOk()->assertJsonPath('data.nomor', 'GRM-001');
    }

    // ---------- status ----------

    public function test_alur_lengkap_sampai_selesai(): void
    {
        $id = $this->buatHewan();
        $antrianId = $this->ambil($id, JenisLayanan::Grooming)->json('data.id');

        $this->postJson('/api/antrian/panggil')->assertJsonPath('data.status.status', 'dipanggil');
        $this->putJson("/api/antrian/$antrianId/mulai")->assertJsonPath('data.status.status', 'dilayani');
        $this->putJson("/api/antrian/$antrianId/selesai")->assertJsonPath('data.status.status', 'selesai');
    }

    public function test_perpindahan_status_tidak_valid_409(): void
    {
        $id = $this->buatHewan();
        $antrianId = $this->ambil($id, JenisLayanan::Grooming)->json('data.id');

        $this->putJson("/api/antrian/$antrianId/selesai")->assertStatus(409);
    }

    public function test_panggil_saat_kosong_404(): void
    {
        $this->postJson('/api/antrian/panggil')->assertNotFound();
    }

    public function test_batal_setelah_dilayani_ditolak(): void
    {
        $id = $this->buatHewan();
        $antrianId = $this->ambil($id, JenisLayanan::Grooming)->json('data.id');
        $this->postJson('/api/antrian/panggil');
        $this->putJson("/api/antrian/$antrianId/mulai");

        $this->putJson("/api/antrian/$antrianId/batal")->assertStatus(409);
    }

    public function test_filter_daftar_antrian(): void
    {
        $id = $this->buatHewan();
        $this->ambil($id, JenisLayanan::Grooming);
        $this->ambil($id, JenisLayanan::Vaksinasi);
        $this->postJson('/api/antrian/panggil?layanan=vaksinasi');

        $this->getJson('/api/antrian/get-all?status=menunggu')->assertJsonCount(1, 'data');
        $this->getJson('/api/antrian/get-all?layanan=vaksinasi')->assertJsonCount(1, 'data');
    }
}
