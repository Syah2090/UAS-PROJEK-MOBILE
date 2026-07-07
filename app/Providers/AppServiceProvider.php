<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrap(); // ← tambah ini

        $this->loadMigrationsFrom([
            database_path('migrations/master'),
            database_path('migrations/transaksi'),
            database_path('migrations/toko'),
        ]);
    }
}