<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Digital Game Store Project
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', function () {
    $categories = Category::with('products')->get();
    return view('welcome', compact('categories'));
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// User Profile Routes (Breeze Infrastructure)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Shopping Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');


// ==========================================
// 🛡️ Admin Panel Routes (Laravel 12 Standard)
// ==========================================
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // Main Dashboard
    Route::get('/', function () {
        if (auth()->user()->email !== 'admin@test.com') { abort(403, 'Unauthorized.'); }
        return view('admin_dashboard');
    })->name('admin.dashboard');

    // Category Management
    Route::get('/categories', function () {
        if (auth()->user()->email !== 'admin@test.com') { abort(403, 'Unauthorized.'); }
        $categories = \App\Models\Category::all();
        return view('admin_categories', compact('categories'));
    })->name('admin.categories');

    // Product Management
    Route::get('/products', function () {
        if (auth()->user()->email !== 'admin@test.com') { abort(403, 'Unauthorized.'); }
        $categories = \App\Models\Category::all();
        $products = \App\Models\Product::with('category')->get();
        return view('admin_products', compact('products', 'categories'));
    })->name('admin.products');

    // Order Management
    Route::get('/orders', function () {
        if (auth()->user()->email !== 'admin@test.com') { abort(403, 'Unauthorized.'); }
        $orders = \App\Models\Order::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin_orders', compact('orders'));
    })->name('admin.orders');

    // User Management
    Route::get('/users', function () {
        if (auth()->user()->email !== 'admin@test.com') { abort(403, 'Unauthorized.'); }
        $users = \App\Models\User::orderBy('created_at', 'desc')->get();
        return view('admin_users', compact('users'));
    })->name('admin.users');

    // Admin CRUD Actions
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('admin.category.store');
    Route::put('/categories/update/{id}', [CategoryController::class, 'update'])->name('admin.category.update');
    Route::delete('/categories/destroy/{id}', [CategoryController::class, 'destroy'])->name('admin.category.destroy');

    Route::post('/products/store', [ProductController::class, 'store'])->name('admin.product.store');
    Route::put('/products/update/{id}', [ProductController::class, 'update'])->name('admin.product.update');
    Route::delete('/products/destroy/{id}', [ProductController::class, 'destroy'])->name('admin.product.destroy');
    
    Route::post('/orders/status/{id}', function (\Illuminate\Http\Request $request, $id) {
        if (auth()->user()->email !== 'admin@test.com') { abort(403, 'Unauthorized.'); }
        $order = \App\Models\Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        return back()->with('success', 'Order status updated successfully.');
    })->name('admin.order.status');
});

// Auth Routes (Breeze)
require __DIR__.'/auth.php';