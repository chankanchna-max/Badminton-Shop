<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    // Show stock list and movement history
    public function index()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->paginate(10, ['*'], 'products_page');

        $movements = StockMovement::with(['product', 'user'])
            ->latest()
            ->paginate(10, ['*'], 'movements_page');

        return view('admin.stock.index', compact(
            'products',
            'movements'
        ));
    }

    // Show stock in/out form
    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('admin.stock.create', compact('products'));
    }

    // Store stock movement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === 'in') {

                $product->increment('stock', $quantity);

            } else {

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Not enough stock. Available stock: '
                            . $product->stock,
                    ]);
                }

                $product->decrement('stock', $quantity);
            }

            StockMovement::create([
                'product_id' => $product->id,
                'type' => $validated['type'],
                'quantity' => $quantity,
                'note' => $validated['note'] ?? null,
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('admin.stock.index')
            ->with('success', 'Stock movement recorded successfully.');
    }
}
