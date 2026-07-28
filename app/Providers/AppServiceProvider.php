<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Auth\Repositories\AuthRepositoryInterface;
use Modules\Auth\Repositories\EloquentAuthRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind
        (
            \App\Modules\Product\Repositories\ProductRepositoryInterface::class,
            \App\Modules\Product\Repositories\EloquentProductRepository::class
        );

        $this->app->bind
        (
            AuthRepositoryInterface::class,
            EloquentAuthRepository::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
