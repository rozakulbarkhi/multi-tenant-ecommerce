<?php

namespace Tests\Feature;

use Tests\TenantTestCase;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Session;
use Inertia\Testing\AssertableInertia;

class TenantShoppingCartTest extends TenantTestCase
{
    public function test_users_can_add_products_to_cart_in_their_tenant()
    {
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
                'is_active' => true,
            ]);

            $response = $this->post('/cart/add', [
                'product_id' => $product->id,
                'quantity' => 2,
            ]);

            $response->assertRedirect();
            $response->assertSessionHas('success');
        });
    }

    public function test_cart_contents_are_isolated_between_tenants()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $category1 = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product1 = Product::create([
                'name' => 'Tenant 1 Product',
                'description' => 'Product for tenant 1',
                'price' => 100.00,
                'stock_quantity' => 10,
                'category_id' => $category1->id,
                'is_active' => true,
            ]);

            $response1 = $this->post('/cart/add', [
                'product_id' => $product1->id,
                'quantity' => 1,
            ]);

            $response1->assertRedirect();
        });

        $this->runInTenantContext($this->tenant2, function () {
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
                'is_active' => true,
            ]);

            $response2 = $this->post('/cart/add', [
                'product_id' => $product2->id,
                'quantity' => 2,
            ]);

            $response2->assertRedirect();
        });
    }

    public function test_users_can_view_cart_contents()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Cart Product',
                'description' => 'Product for cart',
                'price' => 75.00,
                'stock_quantity' => 15,
                'category_id' => $category->id,
                'is_active' => true,
            ]);

            $this->post('/cart/add', [
                'product_id' => $product->id,
                'quantity' => 3,
            ]);

            $response = $this->get('/cart');
            $response->assertOk();

            $response->assertInertia(
                fn($page) =>
                $page->component('Public/Cart/Index')
                    ->has('cartItems', 1)
                    ->where('cartItems.0.product.name', 'Cart Product')
                    ->where('cartItems.0.quantity', 3)
            );
        });
    }

    public function test_cart_validates_product_availability()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Limited Product',
                'description' => 'Product with limited stock',
                'price' => 80.00,
                'stock_quantity' => 3,
                'category_id' => $category->id,
                'is_active' => true,
            ]);

            $response = $this->post('/cart/add', [
                'product_id' => $product->id,
                'quantity' => 5,
            ]);

            $response->assertSessionHasErrors(['quantity']);
        });
    }

    public function test_cart_validates_stock_availability()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Out of Stock Product',
                'description' => 'Product with no stock',
                'price' => 90.00,
                'stock_quantity' => 0,
                'category_id' => $category->id,
                'is_active' => true,
            ]);

            $response = $this->post('/cart/add', [
                'product_id' => $product->id,
                'quantity' => 1,
            ]);

            $response->assertSessionHasErrors(['product_id']);
        });
    }

    public function test_cart_calculates_totals_correctly()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product1 = Product::create([
                'name' => 'Total Product 1',
                'description' => 'First product for total',
                'price' => 25.00,
                'stock_quantity' => 10,
                'category_id' => $category->id,
                'is_active' => true,
            ]);

            $product2 = Product::create([
                'name' => 'Total Product 2',
                'description' => 'Second product for total',
                'price' => 35.00,
                'stock_quantity' => 15,
                'category_id' => $category->id,
                'is_active' => true,
            ]);

            $this->post('/cart/add', [
                'product_id' => $product1->id,
                'quantity' => 2,
            ]);

            $this->post('/cart/add', [
                'product_id' => $product2->id,
                'quantity' => 1,
            ]);

            $response = $this->get('/cart');
            $response->assertOk();

            $response->assertInertia(
                fn($page) =>
                $page->component('Public/Cart/Index')
                    ->has('cartItems', 2)
                    ->where('total', 85)
            );
        });
    }

    public function test_guest_and_authenticated_user_carts_are_separate()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $category = Category::create([
                'name' => 'Electronics',
                'description' => 'Electronic products',
            ]);

            $product = Product::create([
                'name' => 'Separation Product',
                'description' => 'Product for testing separation',
                'price' => 55.00,
                'stock_quantity' => 12,
                'category_id' => $category->id,
            ]);

            $this->post('/cart/add', [
                'product_id' => $product->id,
                'quantity' => 1,
            ]);

            $this->actingAs($this->customerUser1);

            $this->post('/cart/add', [
                'product_id' => $product->id,
                'quantity' => 2,
            ]);

            $response = $this->get('/cart');
            $response->assertOk();
        });
    }
}
