<?php

namespace Tests\Feature;

use App\Models\Currency;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductPriceTest extends TestCase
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
        
        Currency::create([
            'name' => 'Euro',
            'symbol' => '€',
            'exchange_rate' => 0.85,
        ]);
    }

    protected function authenticate(): User
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        return $user;
    }

    public function test_can_list_product_prices(): void
    {
        $this->authenticate();
        
        $product = Product::factory()->create([
            'currency_id' => Currency::where('symbol', '$')->first()->id,
        ]);

        $response = $this->getJson("/api/products/{$product->id}/prices");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 200,
                'message' => 'Product prices retrieved successfully',
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'response' => [
                    '*' => ['currency_id', 'currency_name', 'currency_code', 'price']
                ]
            ]);
    }

    public function test_list_prices_includes_base_currency(): void
    {
        $this->authenticate();
        
        $usd = Currency::where('symbol', '$')->first();
        $product = Product::factory()->create([
            'currency_id' => $usd->id,
            'price' => 100.00,
        ]);

        $response = $this->getJson("/api/products/{$product->id}/prices");

        $response->assertStatus(200);
        
        $prices = $response->json('response');
        $this->assertNotEmpty($prices);
        $this->assertEquals($usd->id, $prices[0]['currency_id']);
        $this->assertEquals('100.00', $prices[0]['price']);
        $this->assertEquals('US Dollar', $prices[0]['currency_name']);
    }

    public function test_can_create_product_price(): void
    {
        $this->authenticate();
        
        $product = Product::factory()->create([
            'currency_id' => Currency::where('symbol', '$')->first()->id,
        ]);
        
        $eur = Currency::where('symbol', '€')->first();

        $data = [
            'currency_id' => $eur->id,
            'price' => 90.00,
        ];

        $response = $this->postJson("/api/products/{$product->id}/prices", $data);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 201,
                'message' => 'Product price created successfully',
            ]);

        $this->assertDatabaseHas('product_prices', [
            'product_id' => $product->id,
            'currency_id' => $eur->id,
            'price' => '90.00',
        ]);
    }

    public function test_cannot_add_base_currency_as_price(): void
    {
        $this->authenticate();
        
        $usd = Currency::where('symbol', '$')->first();
        $product = Product::factory()->create([
            'currency_id' => $usd->id,
        ]);

        $data = [
            'currency_id' => $usd->id,
            'price' => 100.00,
        ];

        $response = $this->postJson("/api/products/{$product->id}/prices", $data);

        $response->assertStatus(400)
            ->assertJson([
                'status' => 400,
            ]);
    }

    public function test_returns_404_for_nonexistent_product(): void
    {
        $this->authenticate();

        $response = $this->getJson('/api/products/999/prices');

        $response->assertStatus(404)
            ->assertJson([
                'status' => 404,
                'message' => 'Product not found',
            ]);
    }

    public function test_validates_product_price_creation(): void
    {
        $this->authenticate();
        
        $product = Product::factory()->create();

        $response = $this->postJson("/api/products/{$product->id}/prices", []);

        $response->assertStatus(422)
            ->assertJsonStructure([
                'message',
                'errors'
            ]);
    }
}

