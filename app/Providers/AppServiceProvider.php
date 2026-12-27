<?php

namespace App\Providers;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        View::composer('layouts.app', function ($view) {
            if (! auth()->check() || ! Schema::hasTable('products')) {
                $view->with('lowStockAlerts', collect())->with('lowStockCount', 0);
                return;
            }

            $alerts = Product::where('is_active', true)
                ->where('stock', '<=', 10)
                ->orderBy('stock')
                ->take(5)
                ->get();

            $count = Product::where('is_active', true)
                ->where('stock', '<=', 10)
                ->count();

            $view->with('lowStockAlerts', $alerts)->with('lowStockCount', $count);
        });
    }
}
