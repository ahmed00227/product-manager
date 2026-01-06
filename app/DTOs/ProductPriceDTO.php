<?php

namespace App\DTOs;

class ProductPriceDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $productId,
        public readonly int $currencyId,
        public readonly string $price,
    ) {
    }

    public static function fromArray(array $data, ?int $productId = null, ?int $id = null): self
    {
        return new self(
            id: $id ?? ($data['id'] ?? null),
            productId: $productId ?? (int) $data['product_id'],
            currencyId: (int) $data['currency_id'],
            price: (string) $data['price'],
        );
    }
}


