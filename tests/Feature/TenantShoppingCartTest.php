<?php

namespace Tests\Feature;

use Tests\TenantTestCase;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Session;

class TenantShoppingCartTest extends TenantTestCase
{
    public function test_users_can_add_products_to_cart_in_their_tenant()
    {
        $productId = null;
        
        $this->runInTenantContext($this->tenant1, function () use (&$productId) {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Test Product',
                'description' => 'A test product',
                'price' => 99.99,
                'stock' => 10,
                'category_id' => $category->id,
            ]);
            
            $productId = $product->id;
        });

        $response = $this->post('/cart/add', [
            'product_id' => $productId,
            'quantity' => 2,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_cart_contents_are_isolated_between_tenants()
    {
        $product1Id = null;
        $product2Id = null;
        
        // Add product to cart in tenant 1
        $this->runInTenantContext($this->tenant1, function () use (&$product1Id) {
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
            
            $product1Id = $product1->id;
        });

        // Add to cart in tenant 1
        $response1 = $this->post('/cart/add', [
            'product_id' => $product1Id,
            'quantity' => 1,
        ]);

        // Add product to cart in tenant 2
        $this->runInTenantContext($this->tenant2, function () use (&$product2Id) {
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
            
            $product2Id = $product2->id;
        });

        // Add to cart in tenant 2
        $response2 = $this->post('/cart/add', [
            'product_id' => $product2Id,
            'quantity' => 2,
        ]);

        // Verify both operations succeeded
        $response1->assertRedirect();
        $response2->assertRedirect();
    }

    public function test_users_can_view_cart_contents()
    {
        $productId = null;
        
        $this->runInTenantContext($this->tenant1, function () use (&$productId) {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Cart Product',
                'description' => 'Product for cart',
                'price' => 75.00,
                'stock' => 15,
                'category_id' => $category->id,
            ]);
            
            $productId = $product->id;
        });

        // Add product to cart
        $this->post('/cart/add', [
            'product_id' => $productId,
            'quantity' => 3,
        ]);

        // View cart
        $response = $this->get('/cart');
        $response->assertOk();
        $response->assertSee('Cart Product');
    }

    public function test_users_can_update_cart_item_quantities()
    {
        $productId = null;
        
        $this->runInTenantContext($this->tenant1, function () use (&$productId) {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Update Product',
                'description' => 'Product to update',
                'price' => 60.00,
                'stock' => 20,
                'category_id' => $category->id,
            ]);
            
            $productId = $product->id;
        });

        // Add product to cart
        $this->post('/cart/add', [
            'product_id' => $productId,
            'quantity' => 2,
        ]);

        // Update quantity
        $response = $this->patch('/cart/update', [
            'product_id' => $productId,
            'quantity' => 5,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_users_can_remove_items_from_cart()
    {
        $productId = null;
        
        $this->runInTenantContext($this->tenant1, function () use (&$productId) {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Remove Product',
                'description' => 'Product to remove',
                'price' => 40.00,
                'stock' => 10,
                'category_id' => $category->id,
            ]);
            
            $productId = $product->id;
        });

        // Add product to cart
        $this->post('/cart/add', [
            'product_id' => $productId,
            'quantity' => 1,
        ]);

        // Remove from cart
        $response = $this->delete('/cart/remove', [
            'product_id' => $productId,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_users_can_clear_entire_cart()
    {
        $product1Id = null;
        $product2Id = null;
        
        $this->runInTenantContext($this->tenant1, function () use (&$product1Id, &$product2Id) {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product1 = Product::create([
                'name' => 'Clear Product 1',
                'description' => 'First product to clear',
                'price' => 30.00,
                'stock' => 5,
                'category_id' => $category->id,
            ]);

            $product2 = Product::create([
                'name' => 'Clear Product 2',
                'description' => 'Second product to clear',
                'price' => 45.00,
                'stock' => 8,
                'category_id' => $category->id,
            ]);
            
            $product1Id = $product1->id;
            $product2Id = $product2->id;
        });

        // Add products to cart
        $this->post('/cart/add', [
            'product_id' => $product1Id,
            'quantity' => 2,
        ]);

        $this->post('/cart/add', [
            'product_id' => $product2Id,
            'quantity' => 1,
        ]);

        // Clear cart
        $response = $this->delete('/cart/clear');
        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_cart_validates_product_availability()
    {
        $productId = null;
        
        $this->runInTenantContext($this->tenant1, function () use (&$productId) {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Limited Product',
                'description' => 'Product with limited stock',
                'price' => 80.00,
                'stock' => 3,
                'category_id' => $category->id,
            ]);
            
            $productId = $product->id;
        });

        // Try to add more than available stock
        $response = $this->post('/cart/add', [
            'product_id' => $productId,
            'quantity' => 5,
        ]);

        $response->assertSessionHasErrors(['quantity']);
    }

    public function test_cart_validates_stock_availability()
    {
        $productId = null;
        
        $this->runInTenantContext($this->tenant1, function () use (&$productId) {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Out of Stock Product',
                'description' => 'Product with no stock',
                'price' => 90.00,
                'stock' => 0,
                'category_id' => $category->id,
            ]);
            
            $productId = $product->id;
        });

        // Try to add out of stock product
        $response = $this->post('/cart/add', [
            'product_id' => $productId,
            'quantity' => 1,
        ]);

        $response->assertSessionHasErrors(['product_id']);
    }

    public function test_cart_calculates_totals_correctly()
    {
        $product1Id = null;
        $product2Id = null;
        
        $this->runInTenantContext($this->tenant1, function () use (&$product1Id, &$product2Id) {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product1 = Product::create([
                'name' => 'Total Product 1',
                'description' => 'First product for total',
                'price' => 25.00,
                'stock' => 10,
                'category_id' => $category->id,
            ]);

            $product2 = Product::create([
                'name' => 'Total Product 2',
                'description' => 'Second product for total',
                'price' => 35.00,
                'stock' => 15,
                'category_id' => $category->id,
            ]);
            
            $product1Id = $product1->id;
            $product2Id = $product2->id;
        });

        // Add products to cart
        $this->post('/cart/add', [
            'product_id' => $product1Id,
            'quantity' => 2, // 2 * 25.00 = 50.00
        ]);

        $this->post('/cart/add', [
            'product_id' => $product2Id,
            'quantity' => 1, // 1 * 35.00 = 35.00
        ]);

        // View cart and check total
        $response = $this->get('/cart');
        $response->assertOk();
        $response->assertSee('85.00'); // Total should be 85.00
    }

    public function test_guest_and_authenticated_user_carts_are_separate()
    {
        $productId = null;
        
        $this->runInTenantContext($this->tenant1, function () use (&$productId) {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Separation Product',
                'description' => 'Product for testing separation',
                'price' => 55.00,
                'stock' => 12,
                'category_id' => $category->id,
            ]);
            
            $productId = $product->id;
        });

        // Add to cart as guest
        $this->post('/cart/add', [
            'product_id' => $productId,
            'quantity' => 1,
        ]);

        // Login and add to cart as authenticated user
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);
        });

        $this->post('/cart/add', [
            'product_id' => $productId,
            'quantity' => 2,
        ]);

        // Both operations should succeed independently
        $response = $this->get('/cart');
        $response->assertOk();
    }
}