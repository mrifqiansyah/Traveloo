<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Pemesanan;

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
        // View Composer untuk navbar
        View::composer('components.navbar', function ($view) {
            $notifikasi = Pemesanan::orderByDesc('tanggal_pesan')->limit(5)->get();
            $view->with('notifikasi', $notifikasi);
        });
    }
}
