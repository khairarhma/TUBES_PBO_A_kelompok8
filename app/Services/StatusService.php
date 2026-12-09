<?php

namespace App\Services;

use App\Models\Status;
use App\Services\Interfaces\StatusServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class StatusService implements StatusServiceInterface
{
    public function semua(): Collection
    {
        return Status::orderBy('id')->get();
    }
}
