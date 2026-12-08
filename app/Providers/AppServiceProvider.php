<?php

namespace App\Providers;

use App\Contracts\PenghitungNilaiInterface;
use App\Repositories\Contracts\AnggotaRepositoryInterface;
use App\Repositories\Contracts\KelasRepositoryInterface;
use App\Repositories\Contracts\PendaftaranRepositoryInterface;
use App\Repositories\Contracts\PenilaianRepositoryInterface;
use App\Repositories\Eloquent\AnggotaRepository;
use App\Repositories\Eloquent\KelasRepository;
use App\Repositories\Eloquent\PendaftaranRepository;
use App\Repositories\Eloquent\PenilaianRepository;
use App\Services\Penghitung\KalkulatorBerbobot;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AnggotaRepositoryInterface::class, AnggotaRepository::class);
        $this->app->bind(KelasRepositoryInterface::class, KelasRepository::class);
        $this->app->bind(PendaftaranRepositoryInterface::class, PendaftaranRepository::class);
        $this->app->bind(PenilaianRepositoryInterface::class, PenilaianRepository::class);

        // mengganti ke KalkulatorRataRata::class bila ingin perhitungan tanpa bobot.
        $this->app->bind(PenghitungNilaiInterface::class, KalkulatorBerbobot::class);
    }

    public function boot(): void {}
}
