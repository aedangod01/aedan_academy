<?php

namespace Modules\Customers\Providers;

use Illuminate\Support\ServiceProvider;

class CustomerServiceProviders extends ServiceProvider
{
    public function register()
    {
        
    }

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/web.php');
        // $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
        // $this->loadMigrationsFrom(__DIR__.'/../Migrations');
        $this->loadViewsFrom(__DIR__.'/../Resources/Views', 'customers');
    }
}