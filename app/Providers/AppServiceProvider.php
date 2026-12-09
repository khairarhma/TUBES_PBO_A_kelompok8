<?php

namespace App\Providers;

use App\Services\AntrianService;
use App\Services\HewanService;
use App\Services\Interfaces\AntrianServiceInterface;
use App\Services\Interfaces\HewanServiceInterface;
use App\Services\Interfaces\LayananServiceInterface;
use App\Services\Interfaces\PelangganServiceInterface;
use App\Services\Interfaces\StatusServiceInterface;
use App\Services\LayananService;
use App\Services\PelangganService;
use App\Services\StatusService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Memasangkan Interface -> Class Service.
        // Controller cukup meminta interface di constructor, Laravel yang membuatkan objeknya (Dependency Injection).
        $this->app->bind(PelangganServiceInterface::class, PelangganService::class);
        $this->app->bind(LayananServiceInterface::class, LayananService::class);
        $this->app->bind(StatusServiceInterface::class, StatusService::class);
        $this->app->bind(AntrianServiceInterface::class, AntrianService::class);
        $this->app->bind(HewanServiceInterface::class, HewanService::class);
    }

    public function boot(): void
    {
        //
    }
}
