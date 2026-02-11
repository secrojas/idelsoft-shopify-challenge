<?php

use App\Infrastructure\Shopify\ShopifyClient;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'shopify.store_domain' => 'test-store.myshopify.com',
        'shopify.access_token' => 'shpat_test_token',
        'shopify.api_version' => '2025-01',
    ]);
});

it('fetches and normalizes products from Shopify', function () {
    Http::fake([
        'https://test-store.myshopify.com/*' => Http::response([
            'data' => [
                'products' => [
                    'edges' => [
                        [
                            'node' => [
                                'id' => 'gid://shopify/Product/1',
                                'title' => 'Test Product',
                                'description' => 'A test product',
                                'featuredImage' => ['url' => 'https://cdn.shopify.com/image1.jpg'],
                                'totalInventory' => 25,
                                'variants' => [
                                    'edges' => [
                                        ['node' => ['price' => '29.99']],
                                    ],
                                ],
                            ],
                        ],
                        [
                            'node' => [
                                'id' => 'gid://shopify/Product/2',
                                'title' => 'Another Product',
                                'description' => null,
                                'featuredImage' => null,
                                'totalInventory' => 0,
                                'variants' => [
                                    'edges' => [
                                        ['node' => ['price' => '49.99']],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]),
    ]);

    $client = new ShopifyClient();
    $products = $client->fetchProducts();

    expect($products)->toHaveCount(2)
        ->and($products[0])->toBe([
            'shopify_id' => 'gid://shopify/Product/1',
            'title' => 'Test Product',
            'description' => 'A test product',
            'price' => '29.99',
            'image_url' => 'https://cdn.shopify.com/image1.jpg',
            'inventory_quantity' => 25,
        ])
        ->and($products[1]['shopify_id'])->toBe('gid://shopify/Product/2')
        ->and($products[1]['description'])->toBeNull()
        ->and($products[1]['image_url'])->toBeNull()
        ->and($products[1]['inventory_quantity'])->toBe(0);
});

it('sends correct GraphQL query to Shopify', function () {
    Http::fake([
        'https://test-store.myshopify.com/*' => Http::response([
            'data' => ['products' => ['edges' => []]],
        ]),
    ]);

    $client = new ShopifyClient();
    $client->fetchProducts(10);

    Http::assertSent(function ($request) {
        $body = $request->data();

        return str_contains($request->url(), 'admin/api/2025-01/graphql.json')
            && $request->hasHeader('X-Shopify-Access-Token', 'shpat_test_token')
            && str_contains($body['query'], 'products(first: $first)')
            && $body['variables']['first'] === 10;
    });
});

it('throws on non-200 response', function () {
    Http::fake([
        'https://test-store.myshopify.com/*' => Http::response('Unauthorized', 401),
    ]);

    $client = new ShopifyClient();
    $client->fetchProducts();
})->throws(RuntimeException::class, 'Shopify API request failed with status 401');
