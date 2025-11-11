<?php

namespace App\Repositories;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;

class ProductRepository implements ProductRepositoryInterface
{
    public function upsert(array $data): Product
    {
        return Product::updateOrCreate(
            ['unique_key' => $data['unique_key']],
            $data
        );
    }

    public function findByUniqueKey(string $uniqueKey): ?Product
    {
        return Product::where('unique_key', $uniqueKey)->first();
    }

    public function exists(string $uniqueKey): bool
    {
        return Product::where('unique_key', $uniqueKey)->exists();
    }
}
