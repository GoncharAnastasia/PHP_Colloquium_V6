<?php

namespace App\DTO;

final readonly class ProductData
{
    public function __construct(
        public int $categoryId,
        public string $name,
        public ?string $description,
        public string $price,
        public int $stock,
        public bool $isActive,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            categoryId: (int) $data['category_id'],
            name: $data['name'],
            description: $data['description'] ?? null,
            price: (string) $data['price'],
            stock: (int) $data['stock'],
            isActive: (bool) ($data['is_active'] ?? true),
        );
    }

    public function toArray(): array
    {
        return [
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'is_active' => $this->isActive,
        ];
    }
}