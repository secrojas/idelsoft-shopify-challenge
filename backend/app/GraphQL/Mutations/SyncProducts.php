<?php

declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Application\Product\Services\ProductSyncService;

final class SyncProducts
{
    public function __construct(
        private ProductSyncService $syncService,
    ) {}

    /** @param  array<string, mixed>  $args */
    public function __invoke(mixed $root, array $args): array
    {
        $count = $this->syncService->sync();

        return [
            'count' => $count,
            'message' => "Successfully synced {$count} products from Shopify.",
        ];
    }
}
