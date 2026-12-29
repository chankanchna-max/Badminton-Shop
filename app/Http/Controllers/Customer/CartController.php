<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Display Cart
    public function index(Request $request)
    {
        $cart = $request->user()->cart()
            ->with('items.product.category')
            ->first();

        return view('customer.cart.index', compact('cart'));
    }

    // Add Product to Cart
    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if (!$product->status) {
            return back()->with('error', 'Product is unavailable.');
        }

        $quantity = (int) $validated['quantity'];

        try {
            DB::transaction(function () use ($request, $product, $quantity) {

                $cart = $request->user()->cart()->firstOrCreate([]);

                $cartItem = $cart->items()
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->first();

                $newQuantity = $quantity + ($cartItem?->quantity ?? 0);

                if ($newQuantity > $product->fresh()->stock) {
                    throw new \Exception('Not enough stock available.');
                }

                $cart->items()->updateOrCreate(
                    ['product_id' => $product->id],
                    ['quantity' => $newQuantity]
                );
            });

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart successfully!');
    }

    // Update Cart Quantity
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $request->user()->cart;

        $cartItem = $cart?->items()
            ->with('product')
            ->findOrFail($id);

        if ($validated['quantity'] > $cartItem->product->stock) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with('success', 'Cart updated successfully.');
    }

    // Remove Cart Item
    public function remove(Request $request, $id)
    {
        $cart = $request->user()->cart;

        $cartItem = $cart?->items()->findOrFail($id);

        if (!$cartItem) {
            return back()->with('error', 'Cart item not found.');
        }

        $cartItem->delete();

        return back()->with('success', 'Product removed from cart.');
    }

    // Clear Cart
    public function clear(Request $request)
    {
        $cart = $request->user()->cart;

        if ($cart) {
            $cart->items()->delete();
        }

        return back()->with('success', 'Cart cleared successfully.');
    }
}
