<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hewan extends Model
{
    protected $table = 'hewan';

    protected $fillable = ['pelanggan_id', 'nama', 'jenis'];

    // Relasi: satu hewan dimiliki satu pelanggan
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    // Relasi: satu hewan bisa punya banyak antrian
    public function antrian(): HasMany
    {
        return $this->hasMany(Antrian::class);
    }
}
