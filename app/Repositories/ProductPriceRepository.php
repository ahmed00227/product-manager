<?php

namespace App\Repositories;

use App\DTOs\ProductPriceDTO;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Repositories\Contracts\ProductPriceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductPriceRepository implements ProductPriceRepositoryInterface
{
    public function forProduct(Product $product): Collection
    {
        // Get pivot models directly with currency relationship
        return ProductPrice::where('product_id', $product->id)
            ->with('currency')
            ->get();
    }

    public function create(ProductPriceDTO $dto): ProductPrice
    {
        $product = Product::findOrFail($dto->productId);

        // Use attach/sync for many-to-many relationship
        $product->currencies()->syncWithoutDetaching([
            $dto->currencyId => ['price' => $dto->price],
        ]);

        // Return the pivot model
        return ProductPrice::where('product_id', $dto->productId)
            ->where('currency_id', $dto->currencyId)
            ->with('currency')
            ->firstOrFail();
    }
}


