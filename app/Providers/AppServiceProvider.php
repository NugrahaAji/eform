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
        $this->app->bind(ProvinceRepository::class, function ($app) {
            return new ProvinceRepository($app->make(\App\Models\Province::class));
        });

        $this->app->bind(ProvinceService::class, function ($app) {
            return new ProvinceService($app->make(ProvinceRepository::class));
        });
        
        $this->app->bind(
            \App\Repositories\OfficeRepository::class,
            function ($app) {
                return new \App\Repositories\OfficeRepository(
                    new \App\Models\Office()
                );
            }
        );

        $this->app->bind(
            \App\Repositories\UserRepository::class,
            function ($app) {
                return new \App\Repositories\UserRepository(
                    new \App\Models\User()
                );
            }
        );

        $this->app->bind(
            \App\Repositories\AccountProposalRepository::class,
            function ($app) {
                return new \App\Repositories\AccountProposalRepository(
                    new \App\Models\AccountProposal()
                );
            }
        );

        $this->app->bind(
            \App\Repositories\CreditApplicationRepository::class,
            function ($app) {
                return new \App\Repositories\CreditApplicationRepository(
                    new \App\Models\CreditApplication()
                );
            }
        );

        $this->app->bind(
            \App\Repositories\ComplaintRepository::class,
            function ($app) {
                return new \App\Repositories\ComplaintRepository(
                    new \App\Models\Complaint()
                );
            }
        );

        // Register Services
        $this->app->bind(
            \App\Services\OfficeService::class,
            function ($app) {
                return new \App\Services\OfficeService(
                    $app->make(\App\Repositories\OfficeRepository::class),
                    $app->make(\App\Repositories\UserRepository::class)
                );
            }
        );

        $this->app->bind(
            \App\Services\UserService::class,
            function ($app) {
                return new \App\Services\UserService(
                    $app->make(\App\Repositories\UserRepository::class),
                    $app->make(\App\Repositories\OfficeRepository::class)
                );
            }
        );

        $this->app->bind(
            \App\Services\AccountProposalService::class,
            function ($app) {
                return new \App\Services\AccountProposalService(
                    $app->make(\App\Repositories\AccountProposalRepository::class),
                    $app->make(\App\Repositories\UserRepository::class),
                    $app->make(\App\Repositories\OfficeRepository::class)
                );
            }
        );

        $this->app->bind(
            \App\Services\CreditApplicationService::class,
            function ($app) {
                return new \App\Services\CreditApplicationService(
                    $app->make(\App\Repositories\CreditApplicationRepository::class),
                    $app->make(\App\Repositories\UserRepository::class),
                    $app->make(\App\Repositories\OfficeRepository::class)
                );
            }
        );

        $this->app->bind(
            \App\Services\ComplaintService::class,
            function ($app) {
                return new \App\Services\ComplaintService(
                    $app->make(\App\Repositories\ComplaintRepository::class),
                    $app->make(\App\Repositories\UserRepository::class)
                );
            }
        );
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
