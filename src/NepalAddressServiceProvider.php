<?php

namespace Paradox\NepalAddress;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Paradox\NepalAddress\View\Components\AddressPicker;

class NepalAddressServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/nepal-address.php', 'nepal-address');
        $this->app->singleton(NepalAddress::class, fn () => new NepalAddress());
        $this->app->alias(NepalAddress::class, 'nepal-address');
    }

    public function boot(): void
    {
        $this->publishes([__DIR__.'/../config/nepal-address.php' => config_path('nepal-address.php')], 'nepal-address-config');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        if (config('nepal-address.views', true)) {
            $this->loadViewsFrom(__DIR__.'/../resources/views', 'nepal-address');
            $this->loadViewComponentsAs('nepal-address', [AddressPicker::class]);
        }
        if (config('nepal-address.routes', true)) {
            Route::middleware(config('nepal-address.route_middleware', ['web']))
                ->prefix(config('nepal-address.route_prefix', 'nepal-address'))
                ->name('nepal-address.')
                ->group(__DIR__.'/../routes/web.php');
        }
    }
}
