<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        // Aturan kata sandi baku: minimal 8 karakter di semua lingkungan; di produksi juga
        // ditolak bila sudah pernah bocor (dicek ke haveibeenpwned, aman: gagal-terbuka bila offline).
        Password::defaults(fn () => $this->app->isProduction()
            ? Password::min(8)->uncompromised()
            : Password::min(8));
    }
}
