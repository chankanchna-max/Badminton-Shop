<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    // Display all active products and active banners
    public function index(Request $request)
    {
        // Get active banners
        $banners = Banner::where('status', true)
            ->latest()
            ->get();

        // Get active products
        $products = Product::with('category')
            ->where('status', true)

            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            })

            ->when($request->category, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })

            ->latest()
            ->paginate(12)
            ->withQueryString();

        // Get categories
        $categories = Category::orderBy('name')->get();

        return view('customer.shop.index', compact(
            'products',
            'categories',
            'banners'
        ));
    }

    // Display product details
    public function show(Product $product)
    {
        abort_unless($product->status, 404);

        $product->load('category');

        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('status', true)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('customer.shop.show', compact(
            'product',
            'relatedProducts'
        ));
    }
}
