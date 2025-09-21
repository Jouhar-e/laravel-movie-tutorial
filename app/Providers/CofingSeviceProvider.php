<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class CofingSeviceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::share('config',[
            'title' => 'Confing Service Provider',
            'year' => '2022',
            'author' => 'Ahmad Jauhari',
            'theme' => 'dark',
        ]);
    }
}
