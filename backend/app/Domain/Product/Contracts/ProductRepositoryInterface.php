<?php

declare(strict_types=1);

namespace App\Domain\Product\Contracts;

use App\Domain\Product\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    /** @param array<string, mixed> $data */
    public function upsertByShopifyId(array $data): Product;

    /** @return Collection<int, Product> */
    public function all(): Collection;
}
