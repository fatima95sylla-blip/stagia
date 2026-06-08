<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.*', function ($view) {
            if (Auth::check()) {
                $view->with('user', Auth::user());
            }
        });

        View::share('appName', config('app.name', 'STAGIA'));
    }
}