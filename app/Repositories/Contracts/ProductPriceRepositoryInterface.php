<?php

namespace App\Repositories\Contracts;

use App\DTOs\ProductPriceDTO;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Database\Eloquent\Collection;

interface ProductPriceRepositoryInterface
{
    public function forProduct(Product $product): Collection;

    public function create(ProductPriceDTO $dto): ProductPrice;
}


