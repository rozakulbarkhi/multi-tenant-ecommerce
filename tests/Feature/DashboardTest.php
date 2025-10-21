<?php

namespace Tests\Feature;

use Tests\TenantTestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class DashboardTest extends TenantTestCase
{
    public function test_guests_are_redirected_to_login_page()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $response = $this->withHeaders([
                'Host' => 'tenant1.test'
            ])->get('/dashboard');
            
            $response->assertRedirect('/login');
        });
    }

    public function test_authenticated_users_can_visit_dashboard()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            $response = $this->get('/dashboard');
            $response->assertOk();
            $response->assertSee('Dashboard');
        });
    }

    public function test_admin_dashboard_shows_tenant_specific_data()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            // Create test data for tenant 1
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Tenant 1 Product',
                'description' => 'Product for tenant 1',
                'price' => 100.00,
                'stock' => 10,
                'category_id' => $category->id,
            ]);

            $order = Order::create([
                'user_id' => $this->customerUser1->id,
                'total' => 100.00,
                'status' => 'pending',
                'shipping_address' => json_encode(['street' => '123 Test St']),
                'billing_address' => json_encode(['street' => '123 Test St']),
            ]);

            $response = $this->get('/dashboard');
            $response->assertOk();
        });
    }

    public function test_customer_dashboard_shows_user_specific_data()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);

            // Create test data
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Customer Product',
                'description' => 'Product for customer',
                'price' => 50.00,
                'stock' => 5,
                'category_id' => $category->id,
            ]);

            $order = Order::create([
                'user_id' => $this->customerUser1->id,
                'total' => 50.00,
                'status' => 'completed',
                'shipping_address' => json_encode(['street' => '456 Customer St']),
                'billing_address' => json_encode(['street' => '456 Customer St']),
            ]);

            $response = $this->get('/dashboard');
            $response->assertOk();
        });
    }

    public function test_dashboard_data_is_isolated_between_tenants()
    {
        // Create data in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            $category1 = Category::create([
                'name' => 'Tenant 1 Category',
                'description' => 'Category for tenant 1',
            ]);

            $product1 = Product::create([
                'name' => 'Tenant 1 Product',
                'description' => 'Product for tenant 1',
                'price' => 100.00,
                'stock' => 10,
                'category_id' => $category1->id,
            ]);
        });

        // Create data in tenant 2
        $this->runInTenantContext($this->tenant2, function () {
            $this->actingAs($this->adminUser2);

            $category2 = Category::create([
                'name' => 'Tenant 2 Category',
                'description' => 'Category for tenant 2',
            ]);

            $product2 = Product::create([
                'name' => 'Tenant 2 Product',
                'description' => 'Product for tenant 2',
                'price' => 200.00,
                'stock' => 20,
                'category_id' => $category2->id,
            ]);
        });

        // Verify tenant 1 only sees its data
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            $tenant1Products = Product::all();
            $tenant1Categories = Category::all();

            $this->assertCount(1, $tenant1Products);
            $this->assertCount(1, $tenant1Categories);
            $this->assertEquals('Tenant 1 Product', $tenant1Products->first()->name);
            $this->assertEquals('Tenant 1 Category', $tenant1Categories->first()->name);
        });

        // Verify tenant 2 only sees its data
        $this->runInTenantContext($this->tenant2, function () {
            $this->actingAs($this->adminUser2);

            $tenant2Products = Product::all();
            $tenant2Categories = Category::all();

            $this->assertCount(1, $tenant2Products);
            $this->assertCount(1, $tenant2Categories);
            $this->assertEquals('Tenant 2 Product', $tenant2Products->first()->name);
            $this->assertEquals('Tenant 2 Category', $tenant2Categories->first()->name);
        });
    }

    public function test_admin_can_access_admin_dashboard_sections()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            // Test admin can access products section
            $response = $this->get('/admin/products');
            $response->assertOk();

            // Test admin can access orders section
            $response = $this->get('/admin/orders');
            $response->assertOk();
        });
    }

    public function test_customer_cannot_access_admin_dashboard_sections()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);

            // Test customer cannot access admin products
            $response = $this->get('/admin/products');
            $response->assertForbidden();

            // Test customer cannot access admin orders
            $response = $this->get('/admin/orders');
            $response->assertForbidden();
        });
    }

    public function test_dashboard_shows_correct_tenant_information()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            $response = $this->get('/dashboard');
            $response->assertOk();
            
            // Should show tenant 1 specific information
            $response->assertSee($this->tenant1->name);
        });

        $this->runInTenantContext($this->tenant2, function () {
            $this->actingAs($this->adminUser2);

            $response = $this->get('/dashboard');
            $response->assertOk();
            
            // Should show tenant 2 specific information
            $response->assertSee($this->tenant2->name);
        });
    }

    public function test_dashboard_performance_with_large_dataset()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            // Create a category
            $category = Category::create([
                'name' => 'Performance Test Category',
                'description' => 'Category for performance testing',
            ]);

            // Create multiple products
            for ($i = 1; $i <= 50; $i++) {
                Product::create([
                    'name' => "Performance Product {$i}",
                    'description' => "Product {$i} for performance testing",
                    'price' => rand(10, 1000),
                    'stock' => rand(1, 100),
                    'category_id' => $category->id,
                ]);
            }

            // Create multiple orders
            for ($i = 1; $i <= 20; $i++) {
                Order::create([
                    'user_id' => $this->customerUser1->id,
                    'total' => rand(50, 500),
                    'status' => 'completed',
                    'shipping_address' => json_encode(['street' => "Street {$i}"]),
                    'billing_address' => json_encode(['street' => "Street {$i}"]),
                ]);
            }

            $startTime = microtime(true);
            $response = $this->get('/dashboard');
            $endTime = microtime(true);

            $response->assertOk();
            
            // Dashboard should load within reasonable time (less than 2 seconds)
            $loadTime = $endTime - $startTime;
            $this->assertLessThan(2.0, $loadTime, 'Dashboard took too long to load');
        });
    }
}