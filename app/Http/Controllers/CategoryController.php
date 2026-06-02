<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        // Güvenlik Kontrolü: Giriş yapmamışsa veya e-postası admin@test.com değilse engelle!
        if (!auth()->check() || auth()->user()->email !== 'admin@test.com') {
            abort(403, 'Bu işlem için yetkiniz bulunmuyor.');
        }

        // Kategori adının girilmesini ve veritabanında benzersiz (unique) olmasını istiyoruz
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ]);

        // Veritabanına yeni kategoriyi kaydediyoruz
        Category::create([
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'Yeni kategori başarıyla dükkana eklendi!');
    }
}