<?php

namespace Tests\Feature;

use Tests\TenantTestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class TenantIsolationTest extends TenantTestCase
{
    public function test_tenants_have_separate_databases()
    {
        // Verify that each tenant has its own database
        $tenant1Database = '';
        $tenant2Database = '';

        $this->runInTenantContext($this->tenant1, function () use (&$tenant1Database) {
            $tenant1Database = DB::connection()->getDatabaseName();
        });

        $this->runInTenantContext($this->tenant2, function () use (&$tenant2Database) {
            $tenant2Database = DB::connection()->getDatabaseName();
        });

        // Tenants should have different databases
        $this->assertNotEquals($tenant1Database, $tenant2Database);
        
        // Ensure databases are not empty
        $this->assertNotEmpty($tenant1Database);
        $this->assertNotEmpty($tenant2Database);
        
        // Database names should follow the tenant naming pattern
        $this->assertStringContainsString($this->tenant1->id, $tenant1Database);
        $this->assertStringContainsString($this->tenant2->id, $tenant2Database);
    }

    public function test_users_are_isolated_between_tenants()
    {
        // Create user in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            User::create([
                'name' => 'Tenant 1 User',
                'email' => 'user1@tenant1.com',
                'password' => bcrypt('password'),
            ]);
        });

        // Create user in tenant 2
        $this->runInTenantContext($this->tenant2, function () {
            User::create([
                'name' => 'Tenant 2 User',
                'email' => 'user2@tenant2.com',
                'password' => bcrypt('password'),
            ]);
        });

        // Verify isolation using existing method
        $this->assertDataExistsOnlyInTenant($this->tenant1, 'users', ['email' => 'user1@tenant1.com']);
        $this->assertDataExistsOnlyInTenant($this->tenant2, 'users', ['email' => 'user2@tenant2.com']);

        // Verify each tenant has only their own user
        $this->runInTenantContext($this->tenant1, function () {
            $this->assertEquals(3, User::count()); // admin + customer + new user
            $this->assertTrue(User::where('email', 'user1@tenant1.com')->exists());
        });

        $this->runInTenantContext($this->tenant2, function () {
            $this->assertEquals(3, User::count()); // admin + customer + new user
            $this->assertTrue(User::where('email', 'user2@tenant2.com')->exists());
        });
    }

    public function test_products_are_isolated_between_tenants()
    {
        // Create products in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $category1 = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);
            Product::create([
                'name' => 'Tenant 1 Product',
                'description' => 'Product for tenant 1',
                'price' => 100.00,
                'stock' => 10,
                'category_id' => $category1->id,
            ]);
        });

        // Create products in tenant 2
        $this->runInTenantContext($this->tenant2, function () {
            $category2 = Category::create([
                'name' => 'Books',
                'description' => 'Educational books',
            ]);
            Product::create([
                'name' => 'Tenant 2 Product',
                'description' => 'Product for tenant 2',
                'price' => 50.00,
                'stock' => 20,
                'category_id' => $category2->id,
            ]);
        });

        // Verify isolation
        $this->assertDataExistsOnlyInTenant($this->tenant1, 'products', ['name' => 'Tenant 1 Product']);
        $this->assertDataExistsOnlyInTenant($this->tenant2, 'products', ['name' => 'Tenant 2 Product']);
        $this->assertDataExistsOnlyInTenant($this->tenant1, 'categories', ['name' => 'Electronics']);
        $this->assertDataExistsOnlyInTenant($this->tenant2, 'categories', ['name' => 'Books']);
    }

    public function test_orders_are_isolated_between_tenants()
    {
        // Create order in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);
            Order::create([
                'user_id' => $this->customerUser1->id,
                'total_amount' => 100.00,
                'status' => 'pending',
                'shipping_address' => json_encode(['street' => '123 St']),
                'billing_address' => json_encode(['street' => '123 St']),
            ]);
        });

        // Create order in tenant 2
        $this->runInTenantContext($this->tenant2, function () {
            $this->actingAs($this->customerUser2);
            Order::create([
                'user_id' => $this->customerUser2->id,
                'total_amount' => 200.00,
                'status' => 'completed',
                'shipping_address' => json_encode(['street' => '456 Ave']),
                'billing_address' => json_encode(['street' => '456 Ave']),
            ]);
        });

        // Verify isolation
        $this->assertDataExistsOnlyInTenant($this->tenant1, 'orders', ['total_amount' => 100.00, 'status' => 'pending']);
        $this->assertDataExistsOnlyInTenant($this->tenant2, 'orders', ['total_amount' => 200.00, 'status' => 'completed']);
    }

    public function test_order_items_are_isolated_between_tenants()
    {
        // Setup products and orders for both tenants
        $this->runInTenantContext($this->tenant1, function () {
            $category1 = Category::create(['name' => 'Electronics', 'description' => 'Electronic products']);
            $product1 = Product::create([
                'name' => 'Product 1',
                'description' => 'Test product',
                'price' => 100.00,
                'stock' => 10,
                'category_id' => $category1->id,
            ]);
            $order1 = Order::create([
                'user_id' => $this->customerUser1->id,
                'total_amount' => 100.00,
                'status' => 'pending',
                'shipping_address' => json_encode(['street' => '123 St']),
                'billing_address' => json_encode(['street' => '123 St']),
            ]);
            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $product1->id,
                'quantity' => 1,
                'price' => 100.00,
            ]);
        });

        $this->runInTenantContext($this->tenant2, function () {
            $category2 = Category::create(['name' => 'Books', 'description' => 'Educational books']);
            $product2 = Product::create([
                'name' => 'Product 2',
                'description' => 'Test product 2',
                'price' => 50.00,
                'stock' => 20,
                'category_id' => $category2->id,
            ]);
            $order2 = Order::create([
                'user_id' => $this->customerUser2->id,
                'total_amount' => 150.00,
                'status' => 'completed',
                'shipping_address' => json_encode(['street' => '456 Ave']),
                'billing_address' => json_encode(['street' => '456 Ave']),
            ]);
            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $product2->id,
                'quantity' => 3,
                'price' => 50.00,
            ]);
        });

        // Verify isolation
        $this->assertDataExistsOnlyInTenant($this->tenant1, 'order_items', ['quantity' => 1, 'price' => 100.00]);
        $this->assertDataExistsOnlyInTenant($this->tenant2, 'order_items', ['quantity' => 3, 'price' => 50.00]);
    }

    public function test_cross_tenant_data_access_is_prevented()
    {
        // Create data in tenant 1
        $userId1 = null;
        $this->runInTenantContext($this->tenant1, function () use (&$userId1) {
            $user1 = User::create([
                'name' => 'Tenant 1 User',
                'email' => 'user@tenant1.com',
                'password' => bcrypt('password'),
            ]);
            $userId1 = $user1->id;
        });

        // Try to access tenant 1 data from tenant 2
        $this->runInTenantContext($this->tenant2, function () use ($userId1) {
            $foundUser = User::find($userId1);
            $this->assertNull($foundUser, 'Should not be able to access user from different tenant');
        });
    }

    public function test_tenant_switching_works_correctly()
    {
        // Create different data in each tenant
        $tenant1UserCount = null;
        $tenant2UserCount = null;

        $this->runInTenantContext($this->tenant1, function () use (&$tenant1UserCount) {
            User::create(['name' => 'User 1', 'email' => 'user1@test.com', 'password' => bcrypt('password')]);
            $tenant1UserCount = User::count();
        });

        $this->runInTenantContext($this->tenant2, function () use (&$tenant2UserCount) {
            User::create(['name' => 'User 2', 'email' => 'user2@test.com', 'password' => bcrypt('password')]);
            User::create(['name' => 'User 3', 'email' => 'user3@test.com', 'password' => bcrypt('password')]);
            $tenant2UserCount = User::count();
        });

        // Switch back to tenant 1 and verify data
        $this->runInTenantContext($this->tenant1, function () use ($tenant1UserCount) {
            $this->assertEquals($tenant1UserCount, User::count());
            $this->assertTrue(User::where('email', 'user1@test.com')->exists());
        });

        // Switch back to tenant 2 and verify data
        $this->runInTenantContext($this->tenant2, function () use ($tenant2UserCount) {
            $this->assertEquals($tenant2UserCount, User::count());
            $this->assertTrue(User::where('email', 'user2@test.com')->exists());
            $this->assertTrue(User::where('email', 'user3@test.com')->exists());
        });
    }
}
