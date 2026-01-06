<?php

namespace App\Repositories;

use App\DTOs\ProductDTO;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Product::with('currency')->paginate($perPage);
    }

    public function find(int $id): ?Product
    {
        return Product::with(['currency', 'currencies'])->find($id);
    }

    public function create(ProductDTO $dto): Product
    {
        return Product::create([
            'name' => $dto->name,
            'description' => $dto->description,
            'price' => $dto->price,
            'currency_id' => $dto->currencyId,
            'tax_cost' => $dto->taxCost,
            'manufacturing_cost' => $dto->manufacturingCost,
        ]);
    }

    public function update(Product $product, ProductDTO $dto): Product
    {
        $product->fill([
            'name' => $dto->name,
            'description' => $dto->description,
            'price' => $dto->price,
            'currency_id' => $dto->currencyId,
            'tax_cost' => $dto->taxCost,
            'manufacturing_cost' => $dto->manufacturingCost,
        ]);

        $product->save();

        return $product->fresh(['currency', 'currencies']);
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}


