<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Antrian extends Model
{
    protected $table = 'antrian';

    protected $fillable = ['nomor', 'hewan_id', 'layanan_id', 'status_id'];

    // Relasi: satu antrian milik satu hewan, satu layanan, dan punya satu status
    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class);
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }
}
