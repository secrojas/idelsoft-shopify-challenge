<?php

declare(strict_types=1);

namespace App\Infrastructure\Shopify\Contracts;

interface ShopifyClientInterface
{
    /** @return array<int, array{shopify_id: string, title: string, description: string|null, price: string}> */
    public function fetchProducts(int $first = 20): array;
}
