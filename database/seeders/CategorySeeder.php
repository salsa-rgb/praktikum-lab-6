<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Electronics',
                'description' => 'Electronic devices and accessories',
            ],
            [
                'category_name' => 'Office Supplies',
                'description' => 'Office equipment and stationery',
            ],
            [
                'category_name' => 'Furniture',
                'description' => 'Office furniture',
            ],
            [
                'category_name' => 'Networking',
                'description' => 'Networking devices',
            ],
            [
                'category_name' => 'Accessories',
                'description' => 'Computer accessories',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}