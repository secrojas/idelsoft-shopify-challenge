<?php

use App\Application\Product\Services\ProductSyncService;
use App\Domain\Product\Contracts\ProductRepositoryInterface;
use App\Domain\Product\Models\Product;
use App\Infrastructure\Shopify\Contracts\ShopifyClientInterface;

it('syncs products from Shopify and upserts them', function () {
    $fakeProducts = [
        ['shopify_id' => 'gid://shopify/Product/1', 'title' => 'Product 1', 'description' => 'Desc', 'price' => '19.99'],
        ['shopify_id' => 'gid://shopify/Product/2', 'title' => 'Product 2', 'description' => null, 'price' => '29.99'],
    ];

    $shopifyClient = Mockery::mock(ShopifyClientInterface::class);
    $shopifyClient->shouldReceive('fetchProducts')->once()->andReturn($fakeProducts);

    $repository = Mockery::mock(ProductRepositoryInterface::class);
    $repository->shouldReceive('upsertByShopifyId')
        ->twice()
        ->andReturn(new Product());

    $service = new ProductSyncService($shopifyClient, $repository);
    $count = $service->sync();

    expect($count)->toBe(2);
});

it('calls upsert with correct data for each product', function () {
    $fakeProducts = [
        ['shopify_id' => 'gid://shopify/Product/1', 'title' => 'Product 1', 'description' => 'Desc', 'price' => '19.99'],
    ];

    $shopifyClient = Mockery::mock(ShopifyClientInterface::class);
    $shopifyClient->shouldReceive('fetchProducts')->once()->andReturn($fakeProducts);

    $repository = Mockery::mock(ProductRepositoryInterface::class);
    $repository->shouldReceive('upsertByShopifyId')
        ->once()
        ->with($fakeProducts[0])
        ->andReturn(new Product());

    $service = new ProductSyncService($shopifyClient, $repository);
    $service->sync();
});

it('throws when Shopify client fails', function () {
    $shopifyClient = Mockery::mock(ShopifyClientInterface::class);
    $shopifyClient->shouldReceive('fetchProducts')->once()->andThrow(new RuntimeException('API error'));

    $repository = Mockery::mock(ProductRepositoryInterface::class);
    $repository->shouldNotReceive('upsertByShopifyId');

    $service = new ProductSyncService($shopifyClient, $repository);
    $service->sync();
})->throws(RuntimeException::class, 'Failed to sync products: API error');
