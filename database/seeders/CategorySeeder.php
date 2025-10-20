<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and gadgets',
            ],
            [
                'name' => 'Clothing',
                'description' => 'Fashion and apparel',
            ],
            [
                'name' => 'Books',
                'description' => 'Books and literature',
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement and gardening supplies',
            ],
            [
                'name' => 'Sports & Outdoors',
                'description' => 'Sports equipment and outdoor gear',
            ],
            [
                'name' => 'Health & Beauty',
                'description' => 'Health and beauty products',
            ],
            [
                'name' => 'Toys & Games',
                'description' => 'Toys and games for all ages',
            ],
            [
                'name' => 'Food & Beverages',
                'description' => 'Food and drink products',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}