<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Auth\Repositories\AuthRepositoryInterface;
use App\Modules\Auth\Repositories\EloquentAuthRepository;
use Laravel\Laravel\Passport\Passport;
use Laravel\Passport\Passport as LaravelPassport;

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
        LaravelPassport::enablePasswordGrant();
        LaravelPassport::tokensExpireIn(now()->addMinute(1));
    }
}
