<?php

namespace App\Services;

use App\DTOs\ProductDTO;
use App\DTOs\ProductPriceDTO;
use App\Models\Product;
use App\Repositories\Contracts\ProductPriceRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly ProductPriceRepositoryInterface $prices,
    ) {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return $this->products->paginate($perPage);
    }

    public function find(int $id): ?Product
    {
        return $this->products->find($id);
    }

    public function create(ProductDTO $dto): Product
    {
        return $this->products->create($dto);
    }

    public function update(Product $product, ProductDTO $dto): Product
    {
        return $this->products->update($product, $dto);
    }

    public function delete(Product $product): void
    {
        $this->products->delete($product);
    }

    public function listPrices(Product $product): array
    {
        $product->load('currency');
        
        $additionalPrices = $this->prices->forProduct($product);
        
        $prices = [];
        
        if ($product->currency) {
            $prices[] = [
                'currency_id' => $product->currency_id,
                'currency_name' => $product->currency->name,
                'currency_code' => $product->currency->symbol,
                'price' => $product->price,
            ];
        }
        
        foreach ($additionalPrices as $price) {
            if ($price->currency) {
                $prices[] = [
                    'currency_id' => $price->currency_id,
                    'currency_name' => $price->currency->name,
                    'currency_code' => $price->currency->symbol,
                    'price' => $price->price,
                ];
            }
        }
        
        return $prices;
    }

    public function addPrice(ProductPriceDTO $dto): \App\Models\ProductPrice
    {
        $product = $this->find($dto->productId);

        if (! $product) {
            throw new \Exception('Product not found');
        }

        if ($product->currency_id === $dto->currencyId) {
            throw new \Exception('Cannot add base currency to product prices. Base currency is stored in the product table.');
        }

        return $this->prices->create($dto);
    }
}


