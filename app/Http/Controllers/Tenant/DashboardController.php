<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Show the tenant dashboard
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return $this->adminDashboard($user);
        }

        return $this->customerDashboard($user);
    }

    /**
     * Admin dashboard with statistics
     */
    private function adminDashboard($user)
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total'),
            'recent_orders' => Order::with('user')
                ->latest()
                ->take(5)
                ->get(),
            'low_stock_products' => Product::where('stock_quantity', '<=', 10)
                ->where('is_active', true)
                ->take(5)
                ->get(),
        ];

        return Inertia::render('Tenant/Dashboard', [
            'tenant' => tenant(),
            'user' => $user,
            'stats' => [
                'totalUsers' => $stats['total_customers'],
                'totalProducts' => $stats['total_products'],
                'totalOrders' => $stats['total_orders'],
                'totalRevenue' => number_format($stats['total_revenue'], 2),
            ],
            'recentOrders' => $stats['recent_orders'],
            'lowStockProducts' => $stats['low_stock_products'],
        ]);
    }

    /**
     * Customer dashboard with orders and profile
     */
    private function customerDashboard($user)
    {
        $recentOrders = Order::where('user_id', $user->id)
            ->with('orderItems.product')
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('Tenant/Dashboard', [
            'tenant' => tenant(),
            'user' => $user,
            'recentOrders' => $recentOrders,
        ]);
    }
}
