<?php

namespace App\Providers;

<<<<<<< HEAD
use Illuminate\Support\Facades\URL;
=======
>>>>>>> 776a1be5f0e35e751c2a144fe20b36f617bdac8a
use Illuminate\Support\ServiceProvider;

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
<<<<<<< HEAD
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
=======
        //
>>>>>>> 776a1be5f0e35e751c2a144fe20b36f617bdac8a
    }
}
