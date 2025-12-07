<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// 1. TAMBAHKAN BARIS INI DI PALING ATAS
use Illuminate\Pagination\Paginator; 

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
        // 2. TAMBAHKAN BARIS INI DI DALAM FUNCTION BOOT
        Paginator::useBootstrapFive();
    }
}