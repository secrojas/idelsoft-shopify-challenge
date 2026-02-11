<?php

namespace App\Providers;

use App\Domain\Product\Contracts\ProductRepositoryInterface;
use App\Infrastructure\Persistence\EloquentProductRepository;
use App\Infrastructure\Shopify\Contracts\ShopifyClientInterface;
use App\Infrastructure\Shopify\ShopifyClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ShopifyClientInterface::class, ShopifyClient::class);
        $this->app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
