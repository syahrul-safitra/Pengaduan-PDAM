<?php

namespace App\Providers;

use App\Models\Pengaduan;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.daisy');

        // Jumlah pengaduan "menunggu" untuk badge di sidebar admin.
        View::composer('components.layouts.app', function ($view) {
            if (auth()->user()?->isAdmin()) {
                $view->with('jumlahMenunggu', Pengaduan::where('status', 'menunggu')->count());
            }
        });
    }
}
