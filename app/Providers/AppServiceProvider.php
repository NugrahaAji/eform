<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\ProvinceRepository;
use App\Services\ProvinceService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Bind Repository
        $this->app->bind(ProvinceRepository::class, function ($app) {
            return new ProvinceRepository($app->make(\App\Models\Province::class));
        });

        // Bind Service
        $this->app->bind(ProvinceService::class, function ($app) {
            return new ProvinceService($app->make(ProvinceRepository::class));
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
