<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = ['nama', 'telepon'];

    // Relasi: satu pelanggan punya banyak hewan
    public function hewan(): HasMany
    {
        return $this->hasMany(Hewan::class);
    }
}
