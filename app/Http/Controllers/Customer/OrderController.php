<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Display Customer Orders
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('payment')
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    // Display Order Details
    public function show(Request $request, Order $order)
    {
        // Customer can only view their own order
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items.product', 'payment');

        return view('customer.orders.show', compact('order'));
    }
}
