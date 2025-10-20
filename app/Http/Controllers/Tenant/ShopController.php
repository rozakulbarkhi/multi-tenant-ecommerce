<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ShopController extends Controller
{
    /**
     * Display the shop with products and categories
     */
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->where('is_active', true)
            ->inStock();

        // Filter by category if provided
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Search by name or description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort products
        $sortBy = $request->get('sort', 'name');
        $sortOrder = $request->get('order', 'asc');

        switch ($sortBy) {
            case 'price':
                $query->orderBy('price', $sortOrder);
                break;
            case 'created_at':
                $query->orderBy('created_at', $sortOrder);
                break;
            case 'name':
            default:
                $query->orderBy('name', $sortOrder);
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::withCount('products')->get();

        return Inertia::render('Tenant/Shop/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'category' => $request->category,
                'search' => $request->search,
                'sort' => $sortBy,
                'order' => $sortOrder,
            ],
            'tenant' => tenant(),
        ]);
    }

    /**
     * Display a specific product
     */
    public function show(Product $product)
    {
        // Ensure product is active
        if (!$product->is_active) {
            abort(404);
        }

        $product->load('category');

        // Get related products from the same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inStock()
            ->take(4)
            ->get();

        return Inertia::render('Tenant/Shop/Show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'tenant' => tenant(),
        ]);
    }

    /**
     * Display products by category
     */
    public function category(Category $category, Request $request)
    {
        $query = $category->products()
            ->where('is_active', true)
            ->inStock();

        // Search within category
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort products
        $sortBy = $request->get('sort', 'name');
        $sortOrder = $request->get('order', 'asc');

        switch ($sortBy) {
            case 'price':
                $query->orderBy('price', $sortOrder);
                break;
            case 'created_at':
                $query->orderBy('created_at', $sortOrder);
                break;
            case 'name':
            default:
                $query->orderBy('name', $sortOrder);
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::withCount('products')->get();

        return Inertia::render('Tenant/Shop/Category', [
            'category' => $category,
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $request->search,
                'sort' => $sortBy,
                'order' => $sortOrder,
            ],
            'tenant' => tenant(),
        ]);
    }

    /**
     * Search products
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2',
        ]);

        $query = $request->q;

        $products = Product::with('category')
            ->where('is_active', true)
            ->inStock()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withCount('products')->get();

        return Inertia::render('Tenant/Shop/Search', [
            'products' => $products,
            'categories' => $categories,
            'query' => $query,
            'tenant' => tenant(),
        ]);
    }
}