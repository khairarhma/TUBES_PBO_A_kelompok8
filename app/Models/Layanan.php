<?php

namespace App\Models;

use App\Enums\JenisLayanan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = ['kode', 'nama_layanan', 'awalan', 'tarif', 'prioritas'];

    // `kode` dari database otomatis menjadi Enum JenisLayanan
    protected $casts = [
        'kode' => JenisLayanan::class,
        'tarif' => 'integer',
        'prioritas' => 'integer',
    ];

    // Relasi: satu layanan dipakai banyak antrian
    public function antrian(): HasMany
    {
        return $this->hasMany(Antrian::class);
    }
}
