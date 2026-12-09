<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'nama' => config('app.name'),
        'pesan' => 'API aktif. Semua endpoint ada di prefix /api (contoh: /api/layanan/get-all).',
    ]);
});
