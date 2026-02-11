<?php

use App\Domain\Product\Models\Product;

it('returns all products via GraphQL query', function () {
    Product::create([
        'shopify_id' => 'gid://shopify/Product/1',
        'title' => 'Product One',
        'description' => 'First product',
        'price' => '19.99',
        'image_url' => 'https://cdn.shopify.com/one.jpg',
        'inventory_quantity' => 15,
    ]);

    Product::create([
        'shopify_id' => 'gid://shopify/Product/2',
        'title' => 'Product Two',
        'description' => null,
        'price' => '39.99',
        'image_url' => null,
        'inventory_quantity' => 0,
    ]);

    $response = $this->graphQL('
        {
            products {
                id
                shopify_id
                title
                description
                price
                image_url
                inventory_quantity
            }
        }
    ');

    $response->assertJsonCount(2, 'data.products');

    $response->assertJsonFragment([
        'shopify_id' => 'gid://shopify/Product/1',
        'title' => 'Product One',
        'price' => 19.99,
        'image_url' => 'https://cdn.shopify.com/one.jpg',
        'inventory_quantity' => 15,
    ]);

    $response->assertJsonFragment([
        'shopify_id' => 'gid://shopify/Product/2',
        'title' => 'Product Two',
        'price' => 39.99,
        'image_url' => null,
        'inventory_quantity' => 0,
    ]);
});

it('returns empty array when no products exist', function () {
    $response = $this->graphQL('
        {
            products {
                id
                title
            }
        }
    ');

    $response->assertJson([
        'data' => [
            'products' => [],
        ],
    ]);
});
