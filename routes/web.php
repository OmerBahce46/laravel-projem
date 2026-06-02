<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Rotaları (Web Routes)
|--------------------------------------------------------------------------
*/

// 1. Ana Sayfa: Kategorileri ve Ürünleri Listeleme
Route::get('/', function () {
    $categories = Category::with('products')->get();
    return view('welcome', compact('categories'));
})->name('home');

// 2. Müşteri Kontrol Paneli (Dashboard)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Kullanıcı Profil Ayarları Rotaları (Breeze Altyapısı)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. Sepet ve Alışveriş İşlemleri Rotaları
Route::get('/sepet', [CartController::class, 'index'])->name('cart.index');
Route::post('/sepet/ekle/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/sepet/sil/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/sepet/satinal', [CartController::class, 'checkout'])->name('cart.checkout');

// 5. Yönetici (Admin) Özel Otomasyon Rotaları
Route::post('/admin/kategori-ekle', [CategoryController::class, 'store'])->name('admin.category.store');
Route::post('/admin/urun-ekle', [ProductController::class, 'store'])->name('admin.product.store');
Route::put('/admin/urun-guncelle/{id}', [ProductController::class, 'update'])->name('admin.product.update');
Route::delete('/admin/urun-sil/{id}', [ProductController::class, 'destroy'])->name('admin.product.destroy');

// Breeze Kimlik Doğrulama (Giriş/Kayıt) Sistem Rotaları
require __DIR__.'/auth.php';