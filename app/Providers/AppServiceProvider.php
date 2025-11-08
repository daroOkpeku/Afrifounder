<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Http\Repository\AuthRepository;
use App\Http\Repository\Contracts\AuthRepositoryInterface;


use App\Http\Repository\TaskRespository;
use App\Http\Repository\Contracts\TaskRespositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(TaskRespositoryInterface::class, TaskRespository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
