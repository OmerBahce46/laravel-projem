<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Ana sayfaya girildiğinde çalışacak akıllı rota
Route::get('/', function () {
    // Veritabanındaki tüm kategorileri ve onlara ait ürünleri tek seferde çekiyoruz
    $categories = Category::with('products')->get();

    // Çektiğimiz bu verileri "welcome" isimli arayüz sayfasına fırlatıyoruz
    return view('welcome', compact('categories'));
});