<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Tombol halaman (pagination) memakai gaya Bootstrap 5
        Paginator::useBootstrapFive();
    }
}
