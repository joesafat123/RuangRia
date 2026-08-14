<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        // Project ini pakai Bootstrap (bukan Tailwind) -> pagination juga
        // harus pakai view Bootstrap, kalau tidak ikon panahnya tidak ter-style
        // (muncul raksasa karena SVG bawaan Tailwind tidak ke-constrain ukurannya).
        Paginator::useBootstrapFive();
    }
}
