<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Display a listing of all orders for admin users
     */
    public function adminIndex(Request $request)
    {
        $query = Order::with(['orderItems.product', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('orderItems', function ($orderItemQuery) use ($search) {
                        $orderItemQuery->where('product_name', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10);

        return Inertia::render('Tenant/Admin/Order/Index', [
            'orders' => $orders,
            'filters' => [
                'search' => $request->search,
            ],
        ]);
    }

    /**
     * Display a listing of orders for the current user
     */
    public function index(Request $request)
    {
        $query = Order::with(['orderItems.product'])
            ->where('user_id', Auth::id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhereHas('orderItems', function ($orderItemQuery) use ($search) {
                        $orderItemQuery->where('product_name', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10);

        return Inertia::render('Tenant/Order/Index', [
            'orders' => $orders,
            'filters' => [
                'search' => $request->search,
            ],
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

        $cart = Session::get('guest_cart', []);

        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Your cart is empty']);
        }

        DB::transaction(function () use ($user, $cart, $request) {
            $total = 0;
            $cartItems = [];

            foreach ($cart as $item) {
                $product = Product::find($item['product_id']);
                if ($product) {
                    $cartItems[] = [
                        'product' => $product,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ];
                    $total += $item['quantity'] * $item['price'];
                }
            }

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total' => $total,
            ]);

            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem['product']->id,
                    'product_name' => $cartItem['product']->name,
                    'quantity' => $cartItem['quantity'],
                    'price' => $cartItem['price'],
                ]);
            }

            Session::forget('guest_cart');
        });

        return redirect()->route('tenant.dashboard')->with('success', 'Order placed successfully!');
    }

    /**
     * Display checkout page
     */
    public function checkout()
    {
        $user = Auth::user();


        $cart = Session::get('guest_cart', []);

        if (empty($cart)) {
            return redirect()->route('tenant.public.cart.view')->withErrors(['cart' => 'Your cart is empty']);
        }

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

        return Inertia::render('Tenant/Order/Checkout', [
            'cartItems' => $cartItems,
            'total' => number_format($total, 2),
            'user' => $user,
        ]);
    }

    /**
     * Update order status (admin only)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated successfully!');
    }

    /**
     * Cancel an order (customer or admin)
     */
    public function cancel(Order $order)
    {
        if (Auth::user()->role !== 'admin' && $order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status === 'completed') {
            return back()->withErrors(['order' => 'Cannot cancel a completed order.']);
        }

        $order->update([
            'status' => 'cancelled'
        ]);

        return back()->with('success', 'Order cancelled successfully!');
    }

    /**
     * Display a specific order for admin (no ownership check)
     */
    public function adminShow(Order $order)
    {
        $order->load(['orderItems.product', 'user']);

        return Inertia::render('Tenant/Admin/Order/Show', [
            'order' => $order,
            'tenant' => tenant(),
            'user' => Auth::user(),
        ]);
    }
}
