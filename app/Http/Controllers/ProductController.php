<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Ana sayfa listeleme
    public function index()
    {
        $categories = Category::with('products')->get();
        return view('welcome', compact('categories'));
    }

    // 1. GÜNCELLEME: Admin için Yeni Ürün Ekleme Motoru (Artık URL Linki Alıyor)
    public function store(Request $request)
    {
        // Güvenlik Kontrolü
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Bu işlem için yetkiniz bulunmuyor.');
        }

        // Form Verilerini Doğrulama (image artık dosya değil, düz metin/link)
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string' // Burası değişti!
        ]);

        // Gelen tüm verileri (link dahil) doğrudan veritabanına yazıyoruz
        Product::create($request->all());

        return redirect()->back()->with('success', 'Yeni ürün başarıyla mağazaya eklendi!');
    }

    // 2. GÜNCELLEME: Admin için Ürün Silme Motoru (Klasörden resim silme yükü kalktı)
    public function destroy($id)
    {
        // Güvenlik Kontrolü
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Bu işlem için yetkiniz bulunmuyor.');
        }

        // Ürünü bulup direkt siliyoruz, link olduğu için hafızada yer kaplamıyor
        Product::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Ürün mağazadan tamamen kaldırıldı!');
    }

    // 3. GÜNCELLEME: Admin için Ürün Güncelleme Motoru (Artık URL Linki Alıyor)
    public function update(Request $request, $id)
    {
        // Güvenlik Kontrolü
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Bu işlem için yetkiniz bulunmuyor.');
        }

        $product = Product::findOrFail($id);

        // Form Verilerini Doğrulama (image artık düz metin/link)
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|string' // Burası değişti!
        ]);

        // Yeni gelen tüm verileri ve yeni resim linkini tek seferde güncelliyoruz
        $product->update($request->all());

        return redirect()->back()->with('success', 'Ürün bilgileri başarıyla güncellendi!');
    }
}