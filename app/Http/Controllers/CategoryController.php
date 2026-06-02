<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create([
            'name' => $request->name,
            'keywords' => $request->keywords,
        ]);

        return back()->with('success', 'Category added successfully!');
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'keywords' => $request->keywords,
        ]);

        return back()->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Unauthorized action.');
        }

        $category = Category::findOrFail($id);
        
        $category->products()->delete();
        $category->delete();

        return back()->with('success', 'Category and its related products deleted successfully!');
    }
}