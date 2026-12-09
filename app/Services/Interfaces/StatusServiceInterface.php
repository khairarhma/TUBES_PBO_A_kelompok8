<?php

namespace App\Services\Interfaces;

use Illuminate\Database\Eloquent\Collection;

// Kontrak: apa saja yang bisa dilakukan Service status (data master)
interface StatusServiceInterface
{
    public function semua(): Collection;
}
