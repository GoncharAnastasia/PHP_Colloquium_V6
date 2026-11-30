<?php

namespace App\Services;

use App\DTO\ProductData;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductService
{
    public function paginate(
        bool $includeInactive = false,
        int $perPage = 10
    ): LengthAwarePaginator {
        return Product::query()
            ->with('category')
            ->when(!$includeInactive, function ($query) {
                $query->where('is_active', true);
            })
            ->latest('id')
            ->paginate($perPage);
    }

    public function categories(): Collection
    {
        return Category::query()
            ->orderBy('name')
            ->get();
    }

    public function details(Product $product): Product
    {
        return $product->load('category');
    }

    public function create(ProductData $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = Product::create($data->toArray());

            return $product->load('category');
        });
    }

    public function update(Product $product, ProductData $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product->update($data->toArray());

            return $product->refresh()->load('category');
        });
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product) {
            if ($product->orderItems()->exists()) {
                throw ValidationException::withMessages([
                    'product' => 'Неможливо видалити товар, який входить до замовлення.',
                ]);
            }

            $product->delete();
        });
    }
}