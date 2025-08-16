<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(\Modules\Customers\Providers\CustomerServiceProviders::class);
        $this->app->register(\Modules\Masters\Providers\MasterServiceProvider::class);
        $this->app->register(\Modules\Classes\Providers\ClassServiceProvider::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
