<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class AdminSalesController extends Controller
{
    public function index()
    {
        // Get all completed orders
        $orders = Order::where('status', 'Completed')
            ->orderBy('created_at', 'desc')
            ->get();

        // Total revenue from completed orders
        $totalSales = $orders->sum('total');

        // Count completed orders
        $totalCompletedOrders = $orders->count();

        // Today's revenue
        $todaySales = Order::where('status', 'Completed')
            ->whereDate('created_at', today())
            ->sum('total');

        // This month's revenue
        $monthSales = Order::where('status', 'Completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        // ⭐ Total value of all products in the product table
        $totalProductsValue = Product::sum(\DB::raw('price * stock'));

        return view('admin.sales_index', compact(
            'orders',
            'totalSales',
            'totalCompletedOrders',
            'todaySales',
            'monthSales',
            'totalProductsValue' // <-- MUST BE SENT TO VIEW
        ));
    }
}
