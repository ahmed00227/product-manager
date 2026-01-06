<?php

namespace App\Http\Controllers\Api;

use App\DTOs\ProductPriceDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductPriceStoreRequest;
use App\Models\Product;
use App\Services\ApiResponseModifier;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductPriceController extends Controller
{
    public function __construct(
        private readonly ProductService $service,
        private readonly ApiResponseModifier $responseModifier,
    ) {
    }

    public function index(int $productId): JsonResponse
    {
        $product = Product::find($productId);

        if (! $product) {
            return $this->responseModifier
                ->setData(null)
                ->setMessage('Product not found')
                ->setResponseCode(404)
                ->response();
        }

        $prices = $this->service->listPrices($product);

        return $this->responseModifier
            ->setData($prices)
            ->setMessage('Product prices retrieved successfully')
            ->setResponseCode(200)
            ->response();
    }

    public function store(ProductPriceStoreRequest $request, int $productId): JsonResponse
    {
        $product = Product::find($productId);

        if (! $product) {
            return $this->responseModifier
                ->setData(null)
                ->setMessage('Product not found')
                ->setResponseCode(404)
                ->response();
        }

        try {
            $dto = ProductPriceDTO::fromArray($request->validated(), $product->id);

            $price = $this->service->addPrice($dto);

            return $this->responseModifier
                ->setData($price)
                ->setMessage('Product price created successfully')
                ->setResponseCode(201)
                ->response();
        } catch (\Exception $e) {
            return $this->responseModifier
                ->setData(null)
                ->setMessage($e->getMessage())
                ->setResponseCode(400)
                ->response();
        }
    }
}


