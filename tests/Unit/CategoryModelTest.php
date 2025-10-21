<?php

use App\Models\Category;
use App\Models\Product;

test('category model can be created with required attributes', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products and gadgets',
        ]);

        expect($category)->toBeInstanceOf(Category::class);
        expect($category->name)->toBe('Electronics');
        expect($category->description)->toBe('Electronic products and gadgets');
    });
});

test('category model has correct fillable attributes', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = new Category();

        expect($category->getFillable())->toContain('name');
        expect($category->getFillable())->toContain('description');
    });
});

test('category model has many products', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Books',
            'description' => 'Educational and entertainment books',
        ]);

        $product1 = Product::create([
            'name' => 'Laravel Guide',
            'description' => 'Complete Laravel development guide',
            'price' => 49.99,
            'stock_quantity' => 5,
            'category_id' => $category->id,
        ]);

        $product2 = Product::create([
            'name' => 'PHP Basics',
            'description' => 'Introduction to PHP programming',
            'price' => 29.99,
            'stock_quantity' => 10,
            'category_id' => $category->id,
        ]);

        expect($category->products)->toHaveCount(2);
        expect($category->products->first())->toBeInstanceOf(Product::class);
        expect($category->products->pluck('name')->toArray())->toContain('Laravel Guide');
        expect($category->products->pluck('name')->toArray())->toContain('PHP Basics');
    });
});

test('category model can be updated', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Old Category',
            'description' => 'Old description',
        ]);

        $category->update([
            'name' => 'Updated Category',
            'description' => 'Updated description',
        ]);

        expect($category->name)->toBe('Updated Category');
        expect($category->description)->toBe('Updated description');
    });
});

test('category model can be deleted', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Temporary Category',
            'description' => 'This category will be deleted',
        ]);

        $categoryId = $category->id;
        $category->delete();

        expect(Category::find($categoryId))->toBeNull();
    });
});



test('category model can be serialized to array', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $category = Category::create([
            'name' => 'Array Test Category',
            'description' => 'Category for array testing',
        ]);

        $array = $category->toArray();

        expect($array)->toBeArray();
        expect($array)->toHaveKey('id');
        expect($array)->toHaveKey('name');
        expect($array)->toHaveKey('description');
        expect($array['name'])->toBe('Array Test Category');
    });
});

test('category model has timestamps', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $beforeCreation = now()->subSecond();

        $category = Category::create([
            'name' => 'Timestamp Test Category',
            'description' => 'Category for timestamp testing',
        ]);

        $afterCreation = now()->addSecond();

        expect($category->created_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
        expect($category->updated_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
        expect($category->created_at->between($beforeCreation, $afterCreation))->toBeTrue();
        expect($category->updated_at->between($beforeCreation, $afterCreation))->toBeTrue();
    });
});
