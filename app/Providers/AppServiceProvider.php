<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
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
        // Semua view akan di share
        // View::share(
        //     'menu',
        //     [
        //         'Home' => '/',
        //         'About' => '/about',
        //         'Contact' => '/contact',
        //     ]
        // );

        // Bisa memilihah view mana yang akan di share
        View::composer(['*'], function ($view) {
            // $view->with('menu', [
            //     'Home' => '/',
            //     'About' => '/about',
            //     'Contact' => '/contact',
            // ]);

            $menu = [
                'Home' => '/home',
                'About' => '/about',
                'Contact' => '/contact',
            ];

            $authenticated = true;

            if ($authenticated) {
                $menu = array_merge($menu, [
                    'Logout' => '/logout',
                    'Profile' => '/profile',
                    'Dashboard' => '/dashboard',
                ]);
            }

            $view->with('menu', $menu);

        });
    }
}
