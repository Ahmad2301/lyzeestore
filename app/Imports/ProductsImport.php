<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Determine type based on category
        $category = strtolower($row['category'] ?? '');
        $type = $row['type'] ?? null;
        if (!$type) {
            if (strpos($category, 'joki') !== false) {
                $type = 'joki';
            } elseif (strpos($category, 'akun') !== false) {
                $type = 'akun';
            }
        }

        return Product::updateOrCreate(
            ['sku' => $row['sku']],
            [
                'name' => $row['title'] ?? $row['name'],
                'price' => $row['price'],
                'stock' => $row['stock'] ?? 0,
                'type' => $type,
                'meta' => [
                    'description' => $row['description'] ?? null,
                    'promo_price' => $row['promo_price'] ?? null,
                    'category' => $row['category'] ?? null,
                ],
            ]
        );
    }
}
