<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Category;

// 1. Ana Sayfa: Kategorileri ve Ürünleri Listeleme Rotası
Route::get('/', function () {
    // Veritabanındaki tüm kategorileri ürünleriyle birlikte çekiyoruz
    $categories = Category::with('products')->get();
    
    // welcome.blade.php sayfasına verileri gönderiyoruz
    return view('welcome', compact('categories'));
})->name('home');

// 2. Breeze Paketi ile Gelen Kullanıcı Paneli (Dashboard) Rotaları
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profil Düzenleme Rotaları
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Breeze Kimlik Doğrulama (Giriş/Kayıt) Rotalarını Dahil Etme
require __DIR__.'/auth.php';