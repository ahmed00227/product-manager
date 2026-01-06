<?php

namespace App\DTOs;

class ProductDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly ?string $description,
        public readonly string $price,
        public readonly int $currencyId,
        public readonly string $taxCost,
        public readonly string $manufacturingCost,
    ) {
    }

    public static function fromArray(array $data, ?int $id = null): self
    {
        return new self(
            id: $id ?? ($data['id'] ?? null),
            name: $data['name'],
            description: $data['description'] ?? null,
            price: (string) $data['price'],
            currencyId: (int) $data['currency_id'],
            taxCost: (string) ($data['tax_cost'] ?? '0'),
            manufacturingCost: (string) ($data['manufacturing_cost'] ?? '0'),
        );
    }
}


