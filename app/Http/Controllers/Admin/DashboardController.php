<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Product;
use App\Order;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $products_count = Product::count();
        $orders_completed_count = Order::where('delivery_status', 'Delivered')->count();
        $to_be_shipped_count = Order::where('delivery_status', '!=', 'Delivered')->where('delivery_status', '!=', 'Shipped')->count();
        $order_value = Order::sum('net_amount');

        return view('admin.dashboard')->with([
            'products_count' => $products_count,
            'orders_completed_count' => $orders_completed_count,
            'to_be_shipped_count' => $to_be_shipped_count,
            'order_value' => $order_value
        ]);
    }
}
