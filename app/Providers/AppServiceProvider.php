<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        View::composer('shared.layout_dashboard', function ($view): void {
            $navLowStockBooks = collect();
            $navLowStockCount = 0;

            if (Schema::hasTable('producttbl')) {
                $navLowStockCount = Product::where('qty', '<=', 5)->count();
                $navLowStockBooks = Product::with('category')
                    ->where('qty', '<=', 5)
                    ->orderBy('qty', 'asc')
                    ->orderBy('proname')
                    ->limit(5)
                    ->get();
            }

            $view->with([
                'navLowStockBooks' => $navLowStockBooks,
                'navLowStockCount' => $navLowStockCount,
            ]);
        });
    }
}
