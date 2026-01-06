<?php

namespace Tests\Feature;

use App\Models\Currency;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        Currency::create([
            'name' => 'US Dollar',
            'symbol' => '$',
            'exchange_rate' => 1.0,
        ]);
    }

    protected function authenticate(): User
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        return $user;
    }

    public function test_can_list_products(): void
    {
        $this->authenticate();
        
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'response' => [
                    'data' => [
                        '*' => ['id', 'name', 'description', 'price', 'currency_id']
                    ]
                ]
            ]);
    }

    public function test_can_create_product(): void
    {
        $this->authenticate();
        
        $currency = Currency::first();

        $data = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 100.00,
            'currency_id' => $currency->id,
            'tax_cost' => 10.00,
            'manufacturing_cost' => 50.00,
        ];

        $response = $this->postJson('/api/products', $data);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 201,
                'message' => 'Product created successfully',
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'response' => ['id', 'name', 'description', 'price', 'currency_id']
            ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'price' => '100.00',
        ]);
    }

    public function test_can_show_product(): void
    {
        $this->authenticate();
        
        $product = Product::factory()->create();

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 200,
                'message' => 'Product retrieved successfully',
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'response' => ['id', 'name', 'description', 'price']
            ]);
    }

    public function test_can_update_product(): void
    {
        $this->authenticate();
        
        $product = Product::factory()->create();
        $currency = Currency::first();

        $data = [
            'name' => 'Updated Product',
            'description' => 'Updated Description',
            'price' => 150.00,
            'currency_id' => $currency->id,
            'tax_cost' => 15.00,
            'manufacturing_cost' => 75.00,
        ];

        $response = $this->putJson("/api/products/{$product->id}", $data);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 200,
                'message' => 'Product updated successfully',
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product',
            'price' => '150.00',
        ]);
    }

    public function test_can_delete_product(): void
    {
        $this->authenticate();
        
        $product = Product::factory()->create();

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 200,
                'message' => 'Product deleted successfully',
            ]);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_returns_404_for_nonexistent_product(): void
    {
        $this->authenticate();

        $response = $this->getJson('/api/products/999');

        $response->assertStatus(404)
            ->assertJson([
                'status' => 404,
                'message' => 'Product not found',
            ]);
    }

    public function test_validates_product_creation(): void
    {
        $this->authenticate();

        $response = $this->postJson('/api/products', []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors'
            ]);
    }
}

