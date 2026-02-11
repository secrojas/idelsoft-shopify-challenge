<?php

declare(strict_types=1);

namespace App\Application\Product\Services;

use App\Domain\Product\Contracts\ProductRepositoryInterface;
use App\Infrastructure\Shopify\Contracts\ShopifyClientInterface;
use RuntimeException;

class ProductSyncService
{
    public function __construct(
        private ShopifyClientInterface $shopifyClient,
        private ProductRepositoryInterface $productRepository,
    ) {}

    public function sync(): int
    {
        try {
            $products = $this->shopifyClient->fetchProducts();
        } catch (RuntimeException $e) {
            throw new RuntimeException("Failed to sync products: {$e->getMessage()}", 0, $e);
        }

        $count = 0;

        foreach ($products as $productData) {
            $this->productRepository->upsertByShopifyId($productData);
            $count++;
        }

        return $count;
    }
}
