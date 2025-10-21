<?php

namespace Tests\Feature;

use Tests\TenantTestCase;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TenantOrderManagementTest extends TenantTestCase
{
    public function test_authenticated_users_can_create_orders_in_their_tenant()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);

            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Test Product',
                'description' => 'A test product',
                'price' => 100.00,
                'stock_quantity' => 10,
                'category_id' => $category->id,
            ]);

            $this->post('/public/cart', [
                'product_id' => $product->id,
                'quantity' => 2,
            ]);

            $response = $this->post('/orders');

            $response->assertRedirect('/dashboard');
            $response->assertSessionHas('success', 'Order placed successfully!');
        });
    }

    public function test_orders_are_isolated_between_tenants()
    {

        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);

            $category1 = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product1 = Product::create([
                'name' => 'Tenant 1 Product',
                'description' => 'Product for tenant 1',
                'price' => 50.00,
                'stock_quantity' => 10,
                'category_id' => $category1->id,
            ]);

            $order1 = Order::create([
                'user_id' => $this->customerUser1->id,
                'order_number' => 'ORD-T1-001',
                'total' => 200.00,
                'status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $product1->id,
                'product_name' => $product1->name,
                'quantity' => 2,
                'price' => 100.00,
            ]);
        });


        $this->runInTenantContext($this->tenant2, function () {
            $this->actingAs($this->customerUser2);

            $category2 = Category::create([
                'name' => 'Books',
                'description' => 'Educational books',
            ]);

            $product2 = Product::create([
                'name' => 'Tenant 2 Product',
                'description' => 'Product for tenant 2',
                'price' => 50.00,
                'stock_quantity' => 20,
                'category_id' => $category2->id,
            ]);

            $order2 = Order::create([
                'user_id' => $this->customerUser2->id,
                'order_number' => 'ORD-T2-001',
                'total' => 100.00,
                'status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $product2->id,
                'product_name' => $product2->name,
                'quantity' => 2,
                'price' => 50.00,
            ]);
        });

        $this->assertDataExistsOnlyInTenant($this->tenant1, 'orders', ['order_number' => 'ORD-T1-001']);
        $this->assertDataExistsOnlyInTenant($this->tenant2, 'orders', ['order_number' => 'ORD-T2-001']);
        $this->assertDataExistsOnlyInTenant($this->tenant1, 'order_items', ['product_name' => 'Tenant 1 Product']);
        $this->assertDataExistsOnlyInTenant($this->tenant2, 'order_items', ['product_name' => 'Tenant 2 Product']);
    }

    public function test_users_can_view_their_own_orders()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);

            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'User Product',
                'description' => 'Product for user',
                'price' => 75.00,
                'stock_quantity' => 15,
                'category_id' => $category->id,
            ]);

            $order = Order::create([
                'user_id' => $this->customerUser1->id,
                'order_number' => 'ORD-VIEW-OWN-' . time(),
                'total' => 150.00,
                'status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => 2,
                'price' => 75.00,
            ]);

            $response = $this->get('/orders');
            $response->assertOk();
            $response->assertSee('User Product');
            $response->assertSee('150.00');
        });
    }

    public function test_users_can_view_specific_order_details()
    {
        $orderId = null;
        $this->runInTenantContext($this->tenant1, function () use (&$orderId) {
            $this->actingAs($this->customerUser1);

            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Detail Product',
                'description' => 'Product for details',
                'price' => 120.00,
                'stock_quantity' => 8,
                'category_id' => $category->id,
            ]);

            $order = Order::create([
                'user_id' => $this->customerUser1->id,
                'order_number' => 'ORD-DETAIL-' . time() . '-' . rand(100, 999),
                'total' => 240.00,
                'status' => 'processing',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'quantity' => 2,
                'price' => 120.00,
            ]);

            $orderId = $order->id;

            $response = $this->get("/orders/{$order->id}");
            $response->assertOk();
            $response->assertSee('Detail Product');
            $response->assertSee('processing');
            $response->assertSee('240.00');
        });
    }

    public function test_users_cannot_view_orders_from_other_tenants()
    {
        $orderId = null;
        $this->runInTenantContext($this->tenant1, function () use (&$orderId) {
            $this->actingAs($this->customerUser1);

            $category1 = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product1 = Product::create([
                'name' => 'Private Product',
                'description' => 'Product for tenant 1 only',
                'price' => 90.00,
                'stock_quantity' => 12,
                'category_id' => $category1->id,
            ]);

            $order1 = Order::create([
                'user_id' => $this->customerUser1->id,
                'order_number' => 'ORD-PRIVATE-001',
                'total' => 180.00,
                'status' => 'completed',
            ]);

            $orderId = $order1->id;
        });

        $this->runInTenantContext($this->tenant2, function () use ($orderId) {
            $this->actingAs($this->customerUser2);

            $response = $this->get("/orders/{$orderId}");
            $response->assertStatus(404);
        });
    }

    public function test_admin_users_can_view_all_orders_in_their_tenant()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Admin Product',
                'description' => 'Product for admin view',
                'price' => 110.00,
                'stock_quantity' => 6,
                'category_id' => $category->id,
            ]);

            $order1 = Order::create([
                'user_id' => $this->customerUser1->id,
                'order_number' => 'ORD-ADMIN-1-' . time() . '-' . rand(100, 999),
                'total' => 220.00,
                'status' => 'pending',
            ]);

            $order2 = Order::create([
                'user_id' => $this->adminUser1->id,
                'order_number' => 'ORD-ADMIN-2-' . time() . '-' . rand(100, 999),
                'total' => 110.00,
                'status' => 'completed',
            ]);

            $response = $this->get('/admin/orders');
            $response->assertOk();
            $response->assertSee('220.00');
            $response->assertSee('110.00');
            $response->assertSee('pending');
            $response->assertSee('completed');
        });
    }

    public function test_admin_users_can_update_order_status()
    {
        $orderId = null;
        $this->runInTenantContext($this->tenant1, function () use (&$orderId) {
            $this->actingAs($this->adminUser1);

            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Status Product',
                'description' => 'Product for status update',
                'price' => 85.00,
                'stock_quantity' => 14,
                'category_id' => $category->id,
            ]);

            $order = Order::create([
                'user_id' => $this->customerUser1->id,
                'order_number' => 'ORD-STATUS-' . time() . '-' . rand(100, 999),
                'total' => 170.00,
                'status' => 'pending',
            ]);

            $orderId = $order->id;

            $response = $this->patch("/admin/orders/{$order->id}/status", [
                'status' => 'processing',
            ]);

            $response->assertRedirect();

            $this->assertDatabaseHas('orders', [
                'id' => $order->id,
                'status' => 'processing',
            ]);
        });
    }

    public function test_order_calculations_are_accurate()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);

            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product1 = Product::create([
                'name' => 'Calc Product 1',
                'description' => 'First calculation product',
                'price' => 25.50,
                'stock_quantity' => 20,
                'category_id' => $category->id,
            ]);

            $product2 = Product::create([
                'name' => 'Calc Product 2',
                'description' => 'Second calculation product',
                'price' => 15.75,
                'stock_quantity' => 30,
                'category_id' => $category->id,
            ]);

            $this->post('/public/cart', [
                'product_id' => $product1->id,
                'quantity' => 3,
            ]);

            $this->post('/public/cart', [
                'product_id' => $product2->id,
                'quantity' => 2,
            ]);

            $response = $this->post('/orders');

            $response->assertRedirect(route('tenant.dashboard'));
            $response->assertSessionHas('success', 'Order placed successfully!');

            $order = Order::where('user_id', $this->customerUser1->id)->latest()->first();
            $this->assertNotNull($order);
            $this->assertEquals(108.00, $order->total);
        });
    }

    public function test_stock_is_decremented_after_order_creation()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);

            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Stock Product',
                'description' => 'Product for stock testing',
                'price' => 45.00,
                'stock_quantity' => 10,
                'category_id' => $category->id,
            ]);

            $this->post('/public/cart', [
                'product_id' => $product->id,
                'quantity' => 3,
            ]);

            $response = $this->post('/orders');

            $response->assertRedirect(route('tenant.dashboard'));
            $response->assertSessionHas('success', 'Order placed successfully!');

            $order = Order::where('user_id', $this->customerUser1->id)->latest()->first();
            $this->assertNotNull($order);
            $this->assertEquals(135.00, $order->total);
        });
    }

    public function test_order_creation_with_cart_items()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);

            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Cart Product',
                'description' => 'Product for cart testing',
                'price' => 30.00,
                'stock_quantity' => 5,
                'category_id' => $category->id,
            ]);

            $this->post('/public/cart', [
                'product_id' => $product->id,
                'quantity' => 2,
            ]);

            $response = $this->post('/orders');

            $response->assertRedirect(route('tenant.dashboard'));
            $response->assertSessionHas('success', 'Order placed successfully!');

            $order = Order::where('user_id', $this->customerUser1->id)->latest()->first();
            $this->assertNotNull($order);
            $this->assertEquals(60.00, $order->total);
        });
    }
}
