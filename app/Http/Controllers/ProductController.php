<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::with('products')->get();
        return view('welcome', compact('categories'));
    }

    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string'
        ]);

        Product::create($request->all());

        return redirect()->back()->with('success', 'New product added to store successfully!');
    }

    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Unauthorized action.');
        }

        Product::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Product removed from store successfully!');
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Unauthorized action.');
        }

        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string'
        ]);

        $product->update($request->all());

        return redirect()->back()->with('success', 'Product details updated successfully!');
    }
}