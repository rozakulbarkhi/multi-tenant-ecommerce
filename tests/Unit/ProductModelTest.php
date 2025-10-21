<?php

use App\Models\Product;
use App\Models\Category;

test('product model can be created with required attributes', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product = Product::create([
            'name' => 'Test Product',
            'description' => 'A test product',
            'price' => 99.99,
            'stock_quantity' => 10,
            'category_id' => $category->id,
        ]);

        expect($product)->toBeInstanceOf(Product::class);
        expect($product->name)->toBe('Test Product');
        expect($product->description)->toBe('A test product');
        expect($product->price)->toBe('99.99');
        expect($product->stock_quantity)->toBe(10);
        expect($product->category_id)->toBe($category->id);
    });
});

test('product model has correct fillable attributes', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $product = new Product();

        expect($product->getFillable())->toContain('name');
        expect($product->getFillable())->toContain('description');
        expect($product->getFillable())->toContain('price');
        expect($product->getFillable())->toContain('stock_quantity');
        expect($product->getFillable())->toContain('category_id');
        expect($product->getFillable())->toContain('image');
        expect($product->getFillable())->toContain('is_active');
    });
});

test('product model belongs to category', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Books',
            'description' => 'Educational books',
        ]);

        $product = Product::create([
            'name' => 'Laravel Guide',
            'description' => 'Complete Laravel development guide',
            'price' => 49.99,
            'stock_quantity' => 5,
            'category_id' => $category->id,
        ]);

        expect($product->category)->toBeInstanceOf(Category::class);
        expect($product->category->name)->toBe('Books');
    });
});

test('product model can be updated', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product = Product::create([
            'name' => 'Original Product',
            'description' => 'Original description',
            'price' => 100.00,
            'stock_quantity' => 5,
            'category_id' => $category->id,
        ]);

        $product->update([
            'name' => 'Updated Product',
            'price' => 150.00,
            'stock_quantity' => 8,
        ]);

        expect($product->fresh()->name)->toBe('Updated Product');
        expect($product->fresh()->price)->toBe('150.00');
        expect($product->fresh()->stock_quantity)->toBe(8);
    });
});

test('product model can be deleted', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product = Product::create([
            'name' => 'Delete Test Product',
            'description' => 'Product to be deleted',
            'price' => 99.99,
            'stock_quantity' => 1,
            'category_id' => $category->id,
        ]);

        $productId = $product->id;
        $product->delete();

        expect(Product::find($productId))->toBeNull();
    });
});

test('product model has correct casts', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $product = new Product();

        expect($product->getCasts())->toHaveKey('price');
        expect($product->getCasts()['price'])->toBe('decimal:2');
        expect($product->getCasts())->toHaveKey('is_active');
        expect($product->getCasts()['is_active'])->toBe('boolean');
    });
});

test('product model defaults is_active to true', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product = Product::create([
            'name' => 'Active Product',
            'description' => 'This product should be active by default',
            'price' => 99.99,
            'stock_quantity' => 5,
            'category_id' => $category->id,
        ]);

        expect($product->is_active)->toBeTrue();
    });
});

test('product model can be set as inactive', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product = Product::create([
            'name' => 'Inactive Product',
            'description' => 'This product is inactive',
            'price' => 99.99,
            'stock_quantity' => 5,
            'category_id' => $category->id,
            'is_active' => false,
        ]);

        expect($product->is_active)->toBeFalse();
    });
});

test('product model can have stock reduced', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product = Product::create([
            'name' => 'Stock Test Product',
            'description' => 'Product for stock testing',
            'price' => 99.99,
            'stock_quantity' => 10,
            'category_id' => $category->id,
        ]);

        $product->decrement('stock_quantity', 3);

        expect($product->fresh()->stock_quantity)->toBe(7);
    });
});

test('product model can have stock increased', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product = Product::create([
            'name' => 'Stock Test Product',
            'description' => 'Product for stock testing',
            'price' => 99.99,
            'stock_quantity' => 5,
            'category_id' => $category->id,
        ]);

        $product->increment('stock_quantity', 5);

        expect($product->fresh()->stock_quantity)->toBe(10);
    });
});

test('product model can be serialized to array', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product = Product::create([
            'name' => 'Array Test Product',
            'description' => 'Product for array testing',
            'price' => 199.99,
            'stock_quantity' => 3,
            'category_id' => $category->id,
        ]);

        $array = $product->toArray();

        expect($array)->toBeArray();
        expect($array)->toHaveKey('id');
        expect($array)->toHaveKey('name');
        expect($array)->toHaveKey('description');
        expect($array)->toHaveKey('price');
        expect($array)->toHaveKey('stock_quantity');
        expect($array)->toHaveKey('category_id');
        expect($array['name'])->toBe('Array Test Product');
        expect($array['price'])->toBe('199.99');
    });
});

test('product model has timestamps', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $beforeCreation = now()->subSecond();

        $product = Product::create([
            'name' => 'Timestamp Test Product',
            'description' => 'Product for timestamp testing',
            'price' => 99.99,
            'stock_quantity' => 1,
            'category_id' => $category->id,
        ]);

        $afterCreation = now()->addSecond();

        expect($product->created_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
        expect($product->updated_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
        expect($product->created_at->between($beforeCreation, $afterCreation))->toBeTrue();
        expect($product->updated_at->between($beforeCreation, $afterCreation))->toBeTrue();
    });
});
