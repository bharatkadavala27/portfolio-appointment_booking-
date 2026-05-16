<?php

namespace App\Providers;

use App\Models\Hospital;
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
          $hospital = Hospital::first();

    // Share with all views
    View::share('hospital', $hospital);
    }
    
}
