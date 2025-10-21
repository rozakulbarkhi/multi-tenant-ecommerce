<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

test('order model can be created with required attributes', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 199.99,
            'status' => 'pending',
            'order_number' => 'ORD-UNIT-001',
        ]);

        expect($order)->toBeInstanceOf(Order::class);
        expect($order->user_id)->toBe($user->id);
        expect($order->total)->toBe('199.99');
        expect($order->status)->toBe('pending');
    });
});

test('order model has correct fillable attributes', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $order = new Order();

        expect($order->getFillable())->toContain('user_id');
        expect($order->getFillable())->toContain('total');
        expect($order->getFillable())->toContain('status');
    });
});

test('order model belongs to user', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $user = User::create([
            'name' => 'Order User',
            'email' => 'orderuser@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 99.99,
            'status' => 'pending',
            'order_number' => 'ORD-UNIT-002',
        ]);

        expect($order->user)->toBeInstanceOf(User::class);
        expect($order->user->name)->toBe('Order User');
        expect($order->user->email)->toBe('orderuser@example.com');
    });
});

test('order model has many order items', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product1 = Product::create([
            'name' => 'Laptop',
            'description' => 'Gaming laptop',
            'price' => 999.99,
            'stock_quantity' => 5,
            'category_id' => $category->id,
        ]);

        $product2 = Product::create([
            'name' => 'Mouse',
            'description' => 'Gaming mouse',
            'price' => 49.99,
            'stock_quantity' => 10,
            'category_id' => $category->id,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 1049.98,
            'status' => 'pending',
            'order_number' => 'ORD-UNIT-003',
        ]);

        $orderItem1 = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product1->id,
            'quantity' => 1,
            'price' => 999.99,
            'product_name' => 'Test Product 1',
        ]);

        $orderItem2 = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product2->id,
            'quantity' => 1,
            'price' => 49.99,
            'product_name' => 'Test Product 2',
        ]);

        expect($order->orderItems)->toHaveCount(2);
        expect($order->orderItems->first())->toBeInstanceOf(OrderItem::class);
    });
});

test('order model has correct casts', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $order = new Order();

        expect($order->getCasts())->toHaveKey('total');
        expect($order->getCasts()['total'])->toBe('decimal:2');
    });
});

test('order model can be updated', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 100.00,
            'status' => 'pending',
            'order_number' => 'ORD-UNIT-004',
        ]);

        $order->update([
            'total' => 150.00,
            'status' => 'completed',
        ]);

        expect($order->fresh()->total)->toBe('150.00');
        expect($order->fresh()->status)->toBe('completed');
    });
});

test('order model has timestamps', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $beforeCreation = now()->subSecond();

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 99.99,
            'status' => 'pending',
            'order_number' => 'ORD-UNIT-005',
        ]);

        $afterCreation = now()->addSecond();

        expect($order->created_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
        expect($order->updated_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
        expect($order->created_at->between($beforeCreation, $afterCreation))->toBeTrue();
        expect($order->updated_at->between($beforeCreation, $afterCreation))->toBeTrue();
    });
});

test('order item model can be created with required attributes', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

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

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 199.98,
            'status' => 'pending',
            'order_number' => 'ORD-UNIT-006',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 99.99,
            'product_name' => 'Test Product',
        ]);

        expect($orderItem)->toBeInstanceOf(OrderItem::class);
        expect($orderItem->order_id)->toBe($order->id);
        expect($orderItem->product_id)->toBe($product->id);
        expect($orderItem->quantity)->toBe(2);
        expect($orderItem->price)->toBe('99.99');
    });
});

test('order item model has correct fillable attributes', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $orderItem = new OrderItem();

        expect($orderItem->getFillable())->toContain('order_id');
        expect($orderItem->getFillable())->toContain('product_id');
        expect($orderItem->getFillable())->toContain('quantity');
        expect($orderItem->getFillable())->toContain('price');
    });
});

test('order item model belongs to order', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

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

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 99.99,
            'status' => 'pending',
            'order_number' => 'ORD-UNIT-007',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 99.99,
            'product_name' => 'Test Product',
        ]);

        expect($orderItem->order)->toBeInstanceOf(Order::class);
        expect($orderItem->order->total)->toBe('99.99');
    });
});

test('order item model belongs to product', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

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

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 99.99,
            'status' => 'pending',
            'order_number' => 'ORD-UNIT-008',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 99.99,
            'product_name' => 'Test Product',
        ]);

        expect($orderItem->product)->toBeInstanceOf(Product::class);
        expect($orderItem->product->name)->toBe('Test Product');
    });
});

test('order item model has correct casts', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $orderItem = new OrderItem();

        expect($orderItem->getCasts())->toHaveKey('price');
        expect($orderItem->getCasts()['price'])->toBe('decimal:2');
    });
});

test('order item model calculates subtotal correctly', function () {
    $this->runInTenantContext($this->tenant1, function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $product = Product::create([
            'name' => 'Test Product',
            'description' => 'A test product',
            'price' => 25.50,
            'stock_quantity' => 10,
            'category_id' => $category->id,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'total' => 102.00,
            'status' => 'pending',
            'order_number' => 'ORD-UNIT-009',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 4,
            'price' => 25.50,
            'product_name' => 'Test Product',
        ]);

        $subtotal = $orderItem->quantity * floatval($orderItem->price);
        expect($subtotal)->toBe(102.00);
    });
});
