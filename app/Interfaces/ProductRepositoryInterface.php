<?php

namespace App\Interfaces;

use App\Models\Product;

interface ProductRepositoryInterface
{
    public function upsert(array $data): Product;
    public function findByUniqueKey(string $uniqueKey): ?Product;
    public function exists(string $uniqueKey): bool;
}
