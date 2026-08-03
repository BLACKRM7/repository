<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

use App\Modules\Product\Repositories\ProductRepositoryInterface;
use App\Modules\Product\Repositories\EloquentProductRepository;
use App\Modules\Auth\Repositories\AuthRepositoryInterface;
use App\Modules\Auth\Repositories\EloquentAuthRepository;
use App\Modules\Auth\Services\AuthService;
use App\Modules\Auth\Services\AuthServiceImpl;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ProductRepositoryInterface::class,
            EloquentProductRepository::class
        );

        $this->app->bind(
            AuthRepositoryInterface::class,
            EloquentAuthRepository::class
        );

        $this->app->bind(
            AuthService::class,
            AuthServiceImpl::class
        );
    }

    public function boot(): void
    {
        Passport::enablePasswordGrant();
        Passport::tokensExpireIn(now()->addMinutes(1));
        Passport::refreshTokensExpireIn(now()->addDays(10));
    }
}
