<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Hewan disimpan di tabel sendiri (hewan.pelanggan_id -> pelanggan.id), bukan kolom di tabel pelanggan
class HewanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tambah_hewan_ke_pelanggan_yang_sudah_ada(): void
    {
        $pelanggan = Pelanggan::create(['nama' => 'Rudi', 'telepon' => '0811']);

        $this->postJson("/api/pelanggan/{$pelanggan->id}/hewan", ['nama' => 'Kiki', 'jenis' => 'kucing'])
            ->assertCreated()
            ->assertJsonPath('data.nama', 'Kiki')
            ->assertJsonPath('data.pelanggan.nama', 'Rudi');

        $this->assertDatabaseHas('hewan', ['nama' => 'Kiki', 'pelanggan_id' => $pelanggan->id]);
    }

    public function test_pelanggan_menampilkan_semua_hewannya(): void
    {
        $pelanggan = Pelanggan::create(['nama' => 'Rudi', 'telepon' => '0811']);
        $pelanggan->hewan()->create(['nama' => 'Max', 'jenis' => 'anjing']);
        $this->postJson("/api/pelanggan/{$pelanggan->id}/hewan", ['nama' => 'Kiki', 'jenis' => 'kucing']);

        $this->getJson("/api/pelanggan/{$pelanggan->id}")->assertOk()->assertJsonCount(2, 'data.hewan');
        $this->getJson('/api/hewan/get-all')->assertOk()->assertJsonCount(2, 'data');
    }

    public function test_tambah_hewan_validasi_dan_pelanggan_tidak_ada(): void
    {
        $pelanggan = Pelanggan::create(['nama' => 'Rudi', 'telepon' => '0811']);

        $this->postJson("/api/pelanggan/{$pelanggan->id}/hewan", ['nama' => 'Kiki'])->assertStatus(422);
        $this->postJson('/api/pelanggan/999/hewan', ['nama' => 'Kiki', 'jenis' => 'kucing'])->assertNotFound();
    }
}
