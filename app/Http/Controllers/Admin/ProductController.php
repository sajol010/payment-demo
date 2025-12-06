<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string|unique:products,key',
            'name' => 'required|string',
            'amount' => 'required|integer|min:50',
            'currency' => 'required|string',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
        ]);

        Product::create([
            'key' => $data['key'],
            'name' => $data['name'],
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'description' => $data['description'] ?? null,
            'features' => $data['features'] ? array_map('trim', explode(',', $data['features'])) : [],
            'active' => true,
        ]);

        return back()->with('status', 'Product added');
    }

    public function toggle(Product $product)
    {
        $product->update(['active' => !$product->active]);
        return back()->with('status', 'Product updated');
    }
}
