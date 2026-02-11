<?php

declare(strict_types=1);

namespace App\GraphQL\Queries;

use App\Domain\Product\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

final class Products
{
    public function __construct(
        private ProductRepositoryInterface $repository,
    ) {}

    /** @param  array<string, mixed>  $args */
    public function __invoke(mixed $root, array $args): Collection
    {
        return $this->repository->all();
    }
}
