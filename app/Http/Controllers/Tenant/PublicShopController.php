<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class PublicShopController extends Controller
{
    /**
     * Display the shop with products and categories (public and authenticated)
     */
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->active()
            ->inStock();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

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

        $categories = Category::withCount(['products' => function ($query) {
            $query->active()->inStock();
        }])->get();

        return Inertia::render('Public/Shop/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'category' => $request->category,
                'search' => $request->search,
                'sort' => $sortBy,
                'order' => $sortOrder,
            ],
            'tenant' => tenant(),
            'isAuthenticated' => Auth::check(),
        ]);
    }

    /**
     * Display a specific product (public view)
     */
    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }

        $product->load('category');

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->inStock()
            ->take(4)
            ->get();

        return Inertia::render('Public/Shop/Show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'tenant' => tenant(),
            'isAuthenticated' => Auth::check(),
        ]);
    }

    /**
     * Display products by category (public view)
     */
    public function category(Category $category, Request $request)
    {
        $query = $category->products()
            ->active()
            ->inStock();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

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

        $categories = Category::withCount(['products' => function ($query) {
            $query->active()->inStock();
        }])->get();

        return Inertia::render('Public/Shop/Category', [
            'category' => $category,
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $request->search,
                'sort' => $sortBy,
                'order' => $sortOrder,
            ],
            'tenant' => tenant(),
            'isAuthenticated' => Auth::check(),
        ]);
    }

    /**
     * Search products (public view)
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2',
        ]);

        $query = $request->q;

        $products = Product::with('category')
            ->active()
            ->inStock()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            })
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withCount(['products' => function ($query) {
            $query->active()->inStock();
        }])->get();

        return Inertia::render('Public/Shop/Search', [
            'products' => $products,
            'categories' => $categories,
            'query' => $query,
            'tenant' => tenant(),
            'isAuthenticated' => Auth::check(),
        ]);
    }
}
