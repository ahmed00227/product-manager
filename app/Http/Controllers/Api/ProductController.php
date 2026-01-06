<?php

namespace App\Http\Controllers\Api;

use App\DTOs\ProductDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;
use App\Services\ApiResponseModifier;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $service,
        private readonly ApiResponseModifier $responseModifier,
    ) {
    }

    public function index(\Illuminate\Http\Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 15);
        $products = $this->service->list($perPage);

        return $this->responseModifier
            ->setData($products)
            ->setMessage('Products retrieved successfully')
            ->setResponseCode(200)
            ->response();
    }

    public function store(ProductStoreRequest $request): JsonResponse
    {
        $dto = ProductDTO::fromArray($request->validated());

        $product = $this->service->create($dto)->load(['currency', 'currencies']);

        return $this->responseModifier
            ->setData($product)
            ->setMessage('Product created successfully')
            ->setResponseCode(201)
            ->response();
    }

    public function show(int $id): JsonResponse
    {
        $product = $this->service->find($id);

        if (! $product) {
            return $this->responseModifier
                ->setData(null)
                ->setMessage('Product not found')
                ->setResponseCode(404)
                ->response();
        }

        return $this->responseModifier
            ->setData($product)
            ->setMessage('Product retrieved successfully')
            ->setResponseCode(200)
            ->response();
    }

    public function update(ProductUpdateRequest $request, int $id): JsonResponse
    {
        $product = $this->service->find($id);

        if (! $product) {
            return $this->responseModifier
                ->setData(null)
                ->setMessage('Product not found')
                ->setResponseCode(404)
                ->response();
        }

        $dto = ProductDTO::fromArray($request->validated(), $product->id);

        $updated = $this->service->update($product, $dto);

        return $this->responseModifier
            ->setData($updated)
            ->setMessage('Product updated successfully')
            ->setResponseCode(200)
            ->response();
    }

    public function destroy(int $id): JsonResponse
    {
        $product = $this->service->find($id);

        if (! $product) {
            return $this->responseModifier
                ->setData(null)
                ->setMessage('Product not found')
                ->setResponseCode(404)
                ->response();
        }

        $this->service->delete($product);

        return $this->responseModifier
            ->setData(null)
            ->setMessage('Product deleted successfully')
            ->setResponseCode(200)
            ->response();
    }
}


