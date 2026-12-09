<?php

namespace App\Enums;

enum JenisLayanan: string
{
    case Grooming = 'grooming';
    case CekDokter = 'cek_dokter';
    case Vaksinasi = 'vaksinasi';
    case Darurat = 'darurat';
}
