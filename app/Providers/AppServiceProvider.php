<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Carbon\Carbon;
use App\Models\NewsCategory; // ✅ Tambahkan ini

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
        // Bahasa Indonesia untuk tanggal Carbon
        Carbon::setLocale('id');

        // ✅ Kirim kategori aktif ke semua view
            View::composer('*', function ($view) {
            $navCategories = NewsCategory::where('status', 'active')
                ->whereNotNull('parent_id') // ✅ hanya ambil subkategori
                ->orderBy('name', 'asc')
                ->get()
                ->unique('name'); // hilangkan duplikat kalau ada

            $view->with('navCategories', $navCategories);
        });
    }
}
