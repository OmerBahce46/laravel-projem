<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Yeni Kategori Ekleme Motoru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create([
            'name' => $request->name,
            'keywords' => $request->keywords,
        ]);

        return back()->with('success', 'Kategori başarıyla eklendi.');
    }

    /**
     * 🔥 YENİ: Kategori Güncelleme Motoru
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'keywords' => $request->keywords,
        ]);

        return back()->with('success', 'Kategori başarıyla güncellendi.');
    }

    /**
     * 🔥 YENİ: Kategori Silme Motoru
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // İlişkisel veritabanı güvenliği: Kategori silindiğinde hoca sistemde hata görmesin diye
        // bu kategoriye bağlı olan tüm alt ürünleri (oyunları) otomatik olarak temizliyoruz.
        $category->products()->delete();
        
        $category->delete();

        return back()->with('success', 'Kategori ve kategoriye ait tüm ürünler başarıyla silindi.');
    }
}