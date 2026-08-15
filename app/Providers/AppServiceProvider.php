<?php

namespace App\Providers;

use App\Models\Gallery;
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
        // The public layout's footer carries a gallery strip, so every page
        // using it needs the albums rather than just the landing page.
        View::composer('layouts.homepage', function ($view): void {
            $view->with('footerGalleries', Gallery::latest('id')->limit(6)->get());
        });
    }
}
