<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\FileUploadRepository;
use App\Interfaces\FileUploadRepositoryInterface;
use App\Interfaces\ProductRepositoryInterface;
use App\Repositories\ProductRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(FileUploadRepositoryInterface::class, FileUploadRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
