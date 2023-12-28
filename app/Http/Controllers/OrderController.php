<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders;

        return view('custom.order-historypage', compact('orders'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $order = Order::find($id);

        if (empty($order)) {
            return redirect('order-history');
        }

        $order_products = $order->products;

        return view('custom.order-detailspage', compact('user', 'order', 'order_products'));
    }
}
