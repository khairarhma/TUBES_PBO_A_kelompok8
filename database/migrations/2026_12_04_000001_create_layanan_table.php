<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();        // sama dengan Enum JenisLayanan
            $table->string('nama_layanan');
            $table->string('awalan', 5);                 // awalan nomor antrian, contoh: GRM
            $table->unsignedInteger('tarif');
            $table->unsignedTinyInteger('prioritas');    // makin besar makin didahulukan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};
