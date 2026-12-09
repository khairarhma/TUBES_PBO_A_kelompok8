<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Dibuat PALING AKHIR karena punya foreign key ke hewan, layanan, dan status
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antrian', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 20)->unique();
            $table->foreignId('hewan_id')->constrained('hewan')->cascadeOnDelete();
            $table->foreignId('layanan_id')->constrained('layanan');
            $table->foreignId('status_id')->constrained('status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrian');
    }
};
