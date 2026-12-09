<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Memastikan `php artisan migrate:fresh --seed` (DatabaseSeeder) mengisi semua tabel
class SeederTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;   // default: DatabaseSeeder

    public function test_database_seeder_mengisi_semua_tabel(): void
    {
        $this->assertDatabaseCount('layanan', 4);
        $this->assertDatabaseCount('status', 5);
        $this->assertDatabaseCount('pelanggan', 4);
        $this->assertDatabaseCount('hewan', 5);
        $this->assertDatabaseCount('antrian', 5);
    }

    public function test_data_contoh_antrian_bisa_dibaca_lewat_api(): void
    {
        $this->getJson('/api/antrian/get-all?status=menunggu')->assertOk()->assertJsonCount(3, 'data');
        $this->getJson('/api/antrian/get-all?layanan=darurat')->assertOk()
            ->assertJsonPath('data.0.nomor', 'EMG-001')
            ->assertJsonPath('data.0.status.status', 'dipanggil');
    }
}
