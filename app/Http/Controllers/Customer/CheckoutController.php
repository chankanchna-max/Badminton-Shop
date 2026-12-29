<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Display Checkout Page
    public function index(Request $request)
    {
        $cart = $request->user()->cart()
            ->with('items.product')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        foreach ($cart->items as $item) {
            if (!$item->product || !$item->product->status) {
                return redirect()->route('cart.index')
                    ->with('error', 'A product in your cart is unavailable.');
            }

            if ($item->quantity > $item->product->stock) {
                return redirect()->route('cart.index')
                    ->with('error', 'Insufficient stock for ' . $item->product->name);
            }
        }

        $subtotal = $cart->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $shippingFee = 0;
        $total = $subtotal + $shippingFee;

        return view('customer.checkout.index', compact(
            'cart',
            'subtotal',
            'shippingFee',
            'total'
        ));
    }

    // Place Order
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:1000',
            'payment_method' => 'required|in:cod,qr',
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($validated, $user) {

            $cart = $user->cart()
                ->with('items.product')
                ->lockForUpdate()
                ->first();

            if (!$cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $subtotal = 0;

            foreach ($cart->items as $item) {
                $product = $item->product;

                if (!$product || !$product->status) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product is unavailable.',
                    ]);
                }

                if ($item->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Not enough stock for ' . $product->name,
                    ]);
                }

                $subtotal += $product->price * $item->quantity;
            }

            $shippingFee = 0;
            $total = $subtotal + $shippingFee;

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'BS-' . strtoupper(Str::random(10)),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'shipping_address' => $validated['shipping_address'],
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total_amount' => $total,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {

                $product = $item->product;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $product->price * $item->quantity,
                ]);

                $product->decrement('stock', $item->quantity);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $total,
                'status' => 'pending',
            ]);

            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('checkout.success', $order->id)
            ->with('success', 'Your order has been placed successfully!');
    }

    // Order Confirmation
    public function success(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items', 'payment');

        return view('customer.checkout.success', compact('order'));
    }
}
