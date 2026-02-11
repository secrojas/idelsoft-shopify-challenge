<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Product\Contracts\ProductRepositoryInterface;
use App\Domain\Product\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function upsertByShopifyId(array $data): Product
    {
        return Product::updateOrCreate(
            ['shopify_id' => $data['shopify_id']],
            $data,
        );
    }

    public function all(): Collection
    {
        return Product::all();
    }
}
