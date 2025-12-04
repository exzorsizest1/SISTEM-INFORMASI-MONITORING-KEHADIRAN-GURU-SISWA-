<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route; // Tambahkan baris ini untuk mengimpor Route

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register service container bindings (jika diperlukan)
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Mendaftarkan middleware untuk grup 'admin'
        Route::middlewareGroup('admin', [
            \App\Http\Middleware\IsAdmin::class,
        ]);
    }
}
