<?php

namespace App\Models;

use App\Enums\StatusAntrian;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    protected $table = 'status';

    protected $fillable = ['status'];

    // `status` dari database otomatis menjadi Enum StatusAntrian
    protected $casts = [
        'status' => StatusAntrian::class,
    ];

    // Relasi: satu status dipakai banyak antrian
    public function antrian(): HasMany
    {
        return $this->hasMany(Antrian::class);
    }
}
