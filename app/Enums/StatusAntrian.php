<?php

namespace App\Enums;

// Nama status yang sah. Nilainya sama dengan kolom status.status di database.
enum StatusAntrian: string
{
    case Menunggu = 'menunggu';
    case Dipanggil = 'dipanggil';
    case Dilayani = 'dilayani';
    case Selesai = 'selesai';
    case Batal = 'batal';
}
