<?php

namespace Database\Seeders;

use App\Enums\StatusAntrian;
use App\Models\Status;
use Illuminate\Database\Seeder;

// Data master status: satu baris untuk setiap case Enum
class StatusSeeder extends Seeder
{
    public function run(): void
    {
        foreach (StatusAntrian::cases() as $status) {
            Status::create(['status' => $status->value]);
        }
    }
}
