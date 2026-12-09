<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        // @rupiah($angka) -> Rp 12.000
        Blade::directive('rupiah', fn (string $expression) => "<?php echo 'Rp '.number_format((int) ({$expression}), 0, ',', '.'); ?>");
        RateLimiter::for('orders', fn (Request $request) => Limit::perMinutes(10, 30)->by($request->ip())
    ->response(fn () => back()->withInput()->with('error', 'Terlalu banyak pesanan. Coba lagi beberapa menit lagi.')));

    RateLimiter::for('kasir-login', fn (Request $request) => Limit::perMinutes(15, 10)->by($request->ip())
    ->response(fn () => back()->with('error', 'Terlalu banyak percobaan PIN. Coba lagi 15 menit lagi.')));
    }
}
