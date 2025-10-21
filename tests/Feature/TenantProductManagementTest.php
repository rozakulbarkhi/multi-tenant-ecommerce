<?php

namespace Tests\Feature;

use Tests\TenantTestCase;
use App\Models\Product;
use App\Models\Category;

class TenantProductManagementTest extends TenantTestCase
{
    public function test_admin_can_create_products_in_their_tenant()
    {
        $this->actingAs($this->adminUser1);

        $this->runInTenantContext($this->tenant1, function () {
            // Create a category first
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $productData = [
                'name' => 'Test Laptop',
                'description' => 'A high-performance laptop',
                'price' => 999.99,
                'stock' => 10,
                'category_id' => $category->id,
            ];

            $response = $this->post('/admin/products', $productData);
            $response->assertRedirect();

            // Verify product was created in the correct tenant
            $this->assertDatabaseHas('products', [
                'name' => 'Test Laptop',
                'price' => 999.99,
                'stock' => 10,
            ]);
        });
    }

    public function test_admin_can_view_products_in_their_tenant()
    {
        $this->actingAs($this->adminUser1);

        $this->runInTenantContext($this->tenant1, function () {
            // Create test data
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Test Product',
                'description' => 'Test description',
                'price' => 100.00,
                'stock' => 5,
                'category_id' => $category->id,
            ]);

            $response = $this->get('/admin/products');
            $response->assertOk();
            $response->assertSee('Test Product');
        });
    }

    public function test_admin_can_update_products_in_their_tenant()
    {
        $this->actingAs($this->adminUser1);

        $this->runInTenantContext($this->tenant1, function () {
            // Create test data
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Original Product',
                'description' => 'Original description',
                'price' => 100.00,
                'stock' => 5,
                'category_id' => $category->id,
            ]);

            $updateData = [
                'name' => 'Updated Product',
                'description' => 'Updated description',
                'price' => 150.00,
                'stock' => 8,
                'category_id' => $category->id,
            ];

            $response = $this->patch("/admin/products/{$product->id}", $updateData);
            $response->assertRedirect();

            // Verify product was updated
            $this->assertDatabaseHas('products', [
                'id' => $product->id,
                'name' => 'Updated Product',
                'price' => 150.00,
                'stock' => 8,
            ]);
        });
    }

    public function test_admin_can_delete_products_in_their_tenant()
    {
        $this->actingAs($this->adminUser1);

        $this->runInTenantContext($this->tenant1, function () {
            // Create test data
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Product to Delete',
                'description' => 'This will be deleted',
                'price' => 100.00,
                'stock' => 5,
                'category_id' => $category->id,
            ]);

            $response = $this->delete("/admin/products/{$product->id}");
            $response->assertRedirect();

            // Verify product was deleted
            $this->assertDatabaseMissing('products', [
                'id' => $product->id,
            ]);
        });
    }

    public function test_customer_cannot_create_products()
    {
        $this->actingAs($this->customerUser1);

        $this->runInTenantContext($this->tenant1, function () {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $productData = [
                'name' => 'Unauthorized Product',
                'description' => 'Should not be created',
                'price' => 100.00,
                'stock' => 5,
                'category_id' => $category->id,
            ];

            $response = $this->post('/admin/products', $productData);
            $response->assertForbidden();
        });
    }

    public function test_products_are_isolated_between_tenants()
    {
        // Create product in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            $category1 = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product1 = Product::create([
                'name' => 'Tenant 1 Product',
                'description' => 'Product for tenant 1',
                'price' => 100.00,
                'stock' => 10,
                'category_id' => $category1->id,
            ]);
        });

        // Create product in tenant 2
        $this->runInTenantContext($this->tenant2, function () {
            $this->actingAs($this->adminUser2);

            $category2 = Category::create([
                'name' => 'Books',
                'description' => 'Educational books',
            ]);

            $product2 = Product::create([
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
    }

    public function test_public_users_can_view_products()
    {
        $this->runInTenantContext($this->tenant1, function () {
            // Create test data
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Public Product',
                'description' => 'Visible to public',
                'price' => 100.00,
                'stock' => 5,
                'category_id' => $category->id,
            ]);

            // Test public access
            $response = $this->get('/products');
            $response->assertOk();
            $response->assertSee('Public Product');
        });
    }

    public function test_product_search_works_within_tenant()
    {
        $this->runInTenantContext($this->tenant1, function () {
            // Create test data
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            Product::create([
                'name' => 'Laptop Computer',
                'description' => 'High-performance laptop',
                'price' => 999.99,
                'stock' => 5,
                'category_id' => $category->id,
            ]);

            Product::create([
                'name' => 'Desktop Computer',
                'description' => 'Powerful desktop',
                'price' => 1299.99,
                'stock' => 3,
                'category_id' => $category->id,
            ]);

            // Test search
            $response = $this->get('/products?search=laptop');
            $response->assertOk();
            $response->assertSee('Laptop Computer');
            $response->assertDontSee('Desktop Computer');
        });
    }

    public function test_categories_are_isolated_between_tenants()
    {
        // Create category in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);

            $category1 = Category::create([
                'name' => 'Tenant 1 Category',
                'description' => 'Category for tenant 1',
            ]);
        });

        // Create category in tenant 2
        $this->runInTenantContext($this->tenant2, function () {
            $this->actingAs($this->adminUser2);

            $category2 = Category::create([
                'name' => 'Tenant 2 Category',
                'description' => 'Category for tenant 2',
            ]);
        });

        // Verify isolation
        $this->assertDataExistsOnlyInTenant($this->tenant1, 'categories', ['name' => 'Tenant 1 Category']);
        $this->assertDataExistsOnlyInTenant($this->tenant2, 'categories', ['name' => 'Tenant 2 Category']);
    }
}
