<?php

declare(strict_types=1);

namespace App\Infrastructure\Shopify;

use App\Infrastructure\Shopify\Contracts\ShopifyClientInterface;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ShopifyClient implements ShopifyClientInterface
{
    private string $storeDomain;
    private string $accessToken;
    private string $apiVersion;

    public function __construct()
    {
        $this->storeDomain = config('shopify.store_domain');
        $this->accessToken = config('shopify.access_token');
        $this->apiVersion = config('shopify.api_version');
    }

    public function fetchProducts(int $first = 20): array
    {
        $query = <<<'GRAPHQL'
        query ($first: Int!) {
            products(first: $first) {
                edges {
                    node {
                        id
                        title
                        description
                        featuredImage {
                            url
                        }
                        totalInventory
                        variants(first: 1) {
                            edges {
                                node {
                                    price
                                }
                            }
                        }
                    }
                }
            }
        }
        GRAPHQL;

        $url = "https://{$this->storeDomain}/admin/api/{$this->apiVersion}/graphql.json";

        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $this->accessToken,
            'Content-Type' => 'application/json',
        ])->post($url, [
            'query' => $query,
            'variables' => ['first' => $first],
        ]);

        if ($response->failed()) {
            throw new RuntimeException(
                "Shopify API request failed with status {$response->status()}"
            );
        }

        $data = $response->json('data.products.edges', []);

        return array_map(fn (array $edge) => [
            'shopify_id' => $edge['node']['id'],
            'title' => $edge['node']['title'],
            'description' => $edge['node']['description'] ?? null,
            'price' => $edge['node']['variants']['edges'][0]['node']['price'] ?? '0.00',
            'image_url' => $edge['node']['featuredImage']['url'] ?? null,
            'inventory_quantity' => $edge['node']['totalInventory'] ?? 0,
        ], $data);
    }
}
