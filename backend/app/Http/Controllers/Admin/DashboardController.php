<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'productsCount' => Product::count(),

            'ordersCount' => Order::count(),

            'pendingCount' => Order::where('status', 'pending')
                ->count(),

            'pendingTotal' => Order::where('status', 'pending')
                ->sum('subtotal'),

            'recentOrders' => Order::latest('id')
                ->limit(5)
                ->get(),
        ]);
    }
}