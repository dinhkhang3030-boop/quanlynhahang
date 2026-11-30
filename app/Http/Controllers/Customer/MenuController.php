<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class MenuController extends Controller
{
    public function index()
    {
        $productsByCategory = Product::where('is_visible', true)
            ->get()
            ->groupBy('category');

        return view('customer.menu.index', compact('productsByCategory'));
    }

    public function show(Product $product)
    {
        if (! $product->is_visible) {
            abort(404);
        }

        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->where('is_visible', true)
            ->take(4)
            ->get();

        return view('customer.menu.show', compact('product', 'relatedProducts'));
    }
}
