<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Display a listing of orders for the current user
     */
    public function index()
    {
        $orders = Order::with(['orderItems.product'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Tenant/Order/Index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Display a specific order
     */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['orderItems.product', 'user']);

        return Inertia::render('Tenant/Order/Show', [
            'order' => $order
        ]);
    }

    /**
     * Create order from cart items
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        $cartItems = CartItem::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->withErrors(['cart' => 'Your cart is empty']);
        }

        DB::transaction(function () use ($user, $cartItems) {
            $total = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $total,
            ]);

            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                ]);
            }

            CartItem::where('user_id', $user->id)->delete();
        });

        return redirect()->route('tenant.orders')->with('success', 'Order placed successfully!');
    }

    /**
     * Display checkout page
     */
    public function checkout()
    {
        $user = Auth::user();
        
        $cartItems = CartItem::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('tenant.cart')->withErrors(['cart' => 'Your cart is empty']);
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return Inertia::render('Tenant/Order/Checkout', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }
}