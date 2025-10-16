<?php

namespace App\Providers;

use App\Models\News;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SidebarComposerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // "clients.*" = semua view di folder resources/views/clients/**
        View::composer('clients.*', function ($view) {
            $view->with([
                'totalNews'     => News::count(),
                'draftNews'     => News::where('status', 'draft')->count(),
                'publishedNews' => News::where('status', 'published')->count(),
            ]);
        });
    }

    public function register() {}
}
