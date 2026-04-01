<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Order;

class TestController extends Controller
{
    public function test()
    {
        $order = Order::with('user')->where('id', '11')->first();
        
        $data['order'] = $order;
        $data['courier'] = $order->courier;
        $data['tracking_number'] = $order->tracking_number;
        $data['delivery_status'] = $order->delivery_status;
        $name = $order->user->name;
        $data['name'] = $name;

        return view('email.order-status')->with([
            'data' => $data
        ]);
    }
}
