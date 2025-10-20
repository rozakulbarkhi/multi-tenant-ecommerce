<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->command->warn('No categories found. Please run CategorySeeder first.');
            return;
        }

        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest iPhone with advanced camera system and A17 Pro chip.',
                'price' => 999.99,
                'stock_quantity' => 50,
                'image' => 'https://images.unsplash.com/photo-1710023038502-ba80a70a9f53?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=764',
                'is_active' => true,
                'category_name' => 'Electronics',
            ],
            [
                'name' => 'MacBook Air M3',
                'description' => 'Powerful laptop with M3 chip, perfect for work and creativity.',
                'price' => 1299.99,
                'stock_quantity' => 25,
                'image' => 'https://images.unsplash.com/photo-1710905219584-8521769e3678?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1555',
                'is_active' => true,
                'category_name' => 'Electronics',
            ],
            [
                'name' => 'Nike Air Max 270',
                'description' => 'Comfortable running shoes with excellent cushioning.',
                'price' => 149.99,
                'stock_quantity' => 100,
                'image' => 'https://images.unsplash.com/photo-1570037276498-fd54b859ba63?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687',
                'is_active' => true,
                'category_name' => 'Clothing',
            ],
            [
                'name' => 'The Great Gatsby',
                'description' => 'Classic American novel by F. Scott Fitzgerald.',
                'price' => 12.99,
                'stock_quantity' => 200,
                'image' => 'https://plus.unsplash.com/premium_photo-1668902223840-4f29626b25c3?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1160',
                'is_active' => true,
                'category_name' => 'Books',
            ],
            [
                'name' => 'Coffee Maker Pro',
                'description' => 'Professional grade coffee maker for the perfect brew.',
                'price' => 89.99,
                'stock_quantity' => 30,
                'image' => 'hhttps://images.unsplash.com/photo-1712584602992-5f5b04adf258?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1472',
                'is_active' => true,
                'category_name' => 'Home & Garden',
            ],
            [
                'name' => 'Organic Face Cream',
                'description' => 'Natural face cream with organic ingredients for healthy skin.',
                'price' => 24.99,
                'stock_quantity' => 60,
                'image' => 'https://plus.unsplash.com/premium_photo-1661333507532-a0ae2b4d00ce?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1470',
                'is_active' => true,
                'category_name' => 'Health & Beauty',
            ],
            [
                'name' => 'LEGO Creator Set',
                'description' => 'Creative building set for hours of fun and imagination.',
                'price' => 79.99,
                'stock_quantity' => 40,
                'image' => 'https://images.unsplash.com/photo-1669310951921-18e84348cd45?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687',
                'is_active' => true,
                'category_name' => 'Toys & Games',
            ],
            [
                'name' => 'Organic Green Tea',
                'description' => 'Premium organic green tea with antioxidants.',
                'price' => 18.99,
                'stock_quantity' => 120,
                'image' => 'https://images.unsplash.com/photo-1641997829221-a7d363722a1b?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=687',
                'is_active' => true,
                'category_name' => 'Food & Beverages',
            ],
            [
                'name' => 'Wireless Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation.',
                'price' => 199.99,
                'stock_quantity' => 0,
                'image' => 'https://plus.unsplash.com/premium_photo-1678099940967-73fe30680949?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1160',
                'is_active' => true,
                'category_name' => 'Electronics',
            ],
            [
                'name' => 'Vintage T-Shirt',
                'description' => 'Comfortable vintage-style t-shirt made from organic cotton.',
                'price' => 29.99,
                'stock_quantity' => 80,
                'image' => 'https://images.unsplash.com/photo-1708589794486-7767e6062c29?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=758',
                'is_active' => false,
                'category_name' => 'Clothing',
            ],
        ];

        foreach ($products as $productData) {
            $category = $categories->where('name', $productData['category_name'])->first();

            if ($category) {
                Product::create([
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'stock_quantity' => $productData['stock_quantity'],
                    'image' => $productData['image'],
                    'is_active' => $productData['is_active'],
                    'category_id' => $category->id,
                ]);
            }
        }

        $this->command->info('Products seeded successfully!');
    }
}
