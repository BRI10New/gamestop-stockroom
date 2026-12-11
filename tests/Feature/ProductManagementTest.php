<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_page_loads(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
    }

    public function test_product_can_be_created(): void
    {
        $response = $this->post('/products', [
            'name' => 'PlayStation 5 Slim',
            'sku' => 'PS5-TEST-001',
            'category' => 'Console',
            'platform' => 'PlayStation 5',
            'condition' => 'New',
            'price' => 549.99,
            'quantity' => 10,
            'minimum_stock' => 2,
            'is_preowned' => 0,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('products', [
            'sku' => 'PS5-TEST-001',
            'name' => 'PlayStation 5 Slim',
        ]);
    }

    public function test_product_can_be_updated(): void
    {
        $product = Product::create([
            'name' => 'Xbox Controller',
            'sku' => 'XBOX-TEST-001',
            'category' => 'Accessory',
            'platform' => 'Xbox',
            'condition' => 'New',
            'price' => 79.99,
            'quantity' => 5,
            'minimum_stock' => 2,
            'is_preowned' => false,
        ]);

        $response = $this->put('/products/' . $product->id, [
            'name' => 'Xbox Wireless Controller',
            'sku' => 'XBOX-TEST-001',
            'category' => 'Accessory',
            'platform' => 'Xbox',
            'condition' => 'New',
            'price' => 89.99,
            'quantity' => 8,
            'minimum_stock' => 2,
            'is_preowned' => 0,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Xbox Wireless Controller',
            'quantity' => 8,
        ]);
    }

    public function test_product_can_be_deleted(): void
    {
        $product = Product::create([
            'name' => 'Test Game',
            'sku' => 'GAME-TEST-001',
            'category' => 'Video Game',
            'platform' => 'PlayStation 5',
            'condition' => 'New',
            'price' => 69.99,
            'quantity' => 3,
            'minimum_stock' => 1,
            'is_preowned' => false,
        ]);

        $response = $this->delete('/products/' . $product->id);

        $response->assertRedirect();

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_low_stock_product_is_identified(): void
    {
        $product = Product::create([
            'name' => 'Low Stock Game',
            'sku' => 'LOW-TEST-001',
            'category' => 'Video Game',
            'platform' => 'PlayStation 5',
            'condition' => 'New',
            'price' => 59.99,
            'quantity' => 1,
            'minimum_stock' => 3,
            'is_preowned' => false,
        ]);

        $this->assertTrue($product->isLowStock());
    }
}
