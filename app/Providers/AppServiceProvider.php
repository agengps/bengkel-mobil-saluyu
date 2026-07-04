<?php

namespace App\Providers;

use App\Models\Sparepart;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
    

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // View::composer('layouts.admin', function ($view) {
        // $view->with('spareparts', Sparepart::all());
         if (app()->environment('local')) {
           // URL::forceScheme('https');
     }
    }
}
