<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class PublicCartController extends Controller
{
    /**
     * Add item to guest cart (session-based)
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);
        
        if (!$product) {
            return back()->withErrors([
                'product_id' => 'The selected product does not exist.'
            ]);
        }

        if ($product->stock_quantity <= 0) {
            return back()->withErrors([
                'product_id' => 'This product is currently out of stock.'
            ]);
        }

        if ($request->quantity > $product->stock_quantity) {
            return back()->withErrors([
                'quantity' => 'Only ' . $product->stock_quantity . ' items available in stock.'
            ]);
        }

        $cart = Session::get('guest_cart', []);

        $productId = $request->product_id;
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $request->quantity;
        } else {
            $cart[$productId] = [
                'product_id' => $productId,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'name' => $product->name,
                'image' => $product->image,
            ];
        }

        Session::put('guest_cart', $cart);

        return back()->with('success', 'Product added to cart successfully!');
    }

    /**
     * Get cart count for guest users
     */
    public function count()
    {
        $cart = Session::get('guest_cart', []);
        $count = array_sum(array_column($cart, 'quantity'));

        return response()->json(['count' => $count]);
    }

    /**
     * Display guest cart page
     */
    public function view()
    {
        $cart = Session::get('guest_cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $cartItems[] = [
                    'id' => $item['product_id'],
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ];
                $total += $item['quantity'] * $item['price'];
            }
        }

        return Inertia::render('Public/Cart/Index', [
            'tenant' => tenant(),
            'isAuthenticated' => Auth::check(),
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    /**
     * Display guest cart (API endpoint)
     */
    public function index()
    {
        $cart = Session::get('guest_cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $cartItems[] = [
                    'id' => $item['product_id'],
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ];
                $total += $item['quantity'] * $item['price'];
            }
        }

        return response()->json([
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }

    /**
     * Update cart item quantity for guest users
     */
    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Session::get('guest_cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            Session::put('guest_cart', $cart);

            return response()->json(['success' => true, 'message' => 'Cart updated successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'Item not found in cart'], 404);
    }

    /**
     * Remove item from guest cart
     */
    public function destroy($productId)
    {
        $cart = Session::get('guest_cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put('guest_cart', $cart);

            return response()->json(['success' => true, 'message' => 'Item removed from cart successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'Item not found in cart'], 404);
    }

    /**
     * Clear guest cart
     */
    public function clear()
    {
        Session::forget('guest_cart');

        return response()->json(['success' => true, 'message' => 'Cart cleared successfully!']);
    }
}
