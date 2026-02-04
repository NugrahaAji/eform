<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

// Models
use App\Models\CreditApplication;
use App\Models\Complaint;
use App\Models\User;
use App\Models\Office;

// Repositories
use App\Repositories\CreditApplicationRepository;
use App\Repositories\ComplaintRepository;
use App\Repositories\UserRepository;
use App\Repositories\OfficeRepository;

// Services
use App\Services\CreditApplicationService;
use App\Services\ComplaintService;
use App\Services\UserService;
use App\Services\OfficeService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Repositories
        $this->app->singleton(CreditApplicationRepository::class, function ($app) {
            return new CreditApplicationRepository(new CreditApplication());
        });

        $this->app->singleton(ComplaintRepository::class, function ($app) {
            return new ComplaintRepository(new Complaint());
        });

        $this->app->singleton(UserRepository::class, function ($app) {
            return new UserRepository(new User());
        });

        $this->app->singleton(OfficeRepository::class, function ($app) {
            return new OfficeRepository(new Office());
        });

        // Register Services
        $this->app->singleton(CreditApplicationService::class, function ($app) {
            return new CreditApplicationService(
                $app->make(CreditApplicationRepository::class),
                $app->make(OfficeRepository::class)
            );
        });

        $this->app->singleton(ComplaintService::class, function ($app) {
            return new ComplaintService(
                $app->make(ComplaintRepository::class),
                $app->make(UserRepository::class)
            );
        });

        $this->app->singleton(UserService::class, function ($app) {
            return new UserService(
                $app->make(UserRepository::class),
                $app->make(OfficeRepository::class)
            );
        });

        $this->app->singleton(OfficeService::class, function ($app) {
            return new OfficeService(
                $app->make(OfficeRepository::class),
                $app->make(UserRepository::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
    }
}
