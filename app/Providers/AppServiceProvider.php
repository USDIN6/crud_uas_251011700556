<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    private static bool $bootstrappedDb = false;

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
        if ($viewPath = env('VIEW_COMPILED_PATH')) {
            if (! is_dir($viewPath)) {
                @mkdir($viewPath, 0775, true);
            }
        }

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Pada deployment cloud (mis. Wasmer Edge), otomatis jalankan migrasi & seeder awal jika DB masih kosong.
        if (! $this->app->runningInConsole() && ! self::$bootstrappedDb) {
            self::$bootstrappedDb = true;
            try {
                if (! Schema::hasTable('alat_musiks')) {
                    Artisan::call('migrate', ['--force' => true]);
                }
                if (Schema::hasTable('users') && User::count() === 0) {
                    Artisan::call('db:seed', ['--force' => true]);
                }
            } catch (\Throwable) {
                // Abaikan agar tidak memblokir halaman error/healthcheck jika DB sedang inisialisasi
            }
        }
    }
}
