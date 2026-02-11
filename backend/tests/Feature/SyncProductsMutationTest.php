<?php

use App\Domain\Product\Models\Product;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'shopify.store_domain' => 'test-store.myshopify.com',
        'shopify.access_token' => 'shpat_test_token',
        'shopify.api_version' => '2025-01',
    ]);
});

it('syncs products from Shopify via GraphQL mutation', function () {
    Http::fake([
        'https://test-store.myshopify.com/*' => Http::response([
            'data' => [
                'products' => [
                    'edges' => [
                        [
                            'node' => [
                                'id' => 'gid://shopify/Product/1',
                                'title' => 'Synced Product',
                                'description' => 'From Shopify',
                                'featuredImage' => ['url' => 'https://cdn.shopify.com/synced.jpg'],
                                'totalInventory' => 42,
                                'variants' => [
                                    'edges' => [
                                        ['node' => ['price' => '99.99']],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]),
    ]);

    $response = $this->graphQL('
        mutation {
            syncProducts {
                count
                message
            }
        }
    ');

    $response->assertJson([
        'data' => [
            'syncProducts' => [
                'count' => 1,
                'message' => 'Successfully synced 1 products from Shopify.',
            ],
        ],
    ]);

    $this->assertDatabaseHas('products', [
        'shopify_id' => 'gid://shopify/Product/1',
        'title' => 'Synced Product',
        'description' => 'From Shopify',
        'price' => '99.99',
        'image_url' => 'https://cdn.shopify.com/synced.jpg',
        'inventory_quantity' => 42,
    ]);
});

it('upserts existing products on re-sync', function () {
    Product::create([
        'shopify_id' => 'gid://shopify/Product/1',
        'title' => 'Old Title',
        'description' => 'Old description',
        'price' => '10.00',
    ]);

    Http::fake([
        'https://test-store.myshopify.com/*' => Http::response([
            'data' => [
                'products' => [
                    'edges' => [
                        [
                            'node' => [
                                'id' => 'gid://shopify/Product/1',
                                'title' => 'Updated Title',
                                'description' => 'Updated description',
                                'featuredImage' => ['url' => 'https://cdn.shopify.com/updated.jpg'],
                                'totalInventory' => 5,
                                'variants' => [
                                    'edges' => [
                                        ['node' => ['price' => '25.00']],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ]),
    ]);

    $this->graphQL('
        mutation {
            syncProducts {
                count
                message
            }
        }
    ');

    expect(Product::count())->toBe(1);

    $this->assertDatabaseHas('products', [
        'shopify_id' => 'gid://shopify/Product/1',
        'title' => 'Updated Title',
        'price' => '25.00',
    ]);
});
