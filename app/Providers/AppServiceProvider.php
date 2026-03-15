<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Study;
use App\Models\Services;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         View::composer('landingpage.layout.navbar', function ($view) {

        $bidang = Study::orderBy('nama_bidang','asc')->get();
        $layanan = Services::orderBy('layanan','asc')->get();

        $view->with('bidang', $bidang)
             ->with('layanan', $layanan);

    });
    }
}
