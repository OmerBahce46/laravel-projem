<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Formlardan gelen bu alanların veritabanına yazılmasına izin veriyoruz
    protected $fillable = [
        'category_id',
        'name',
        'keywords',
        'description',
        'price',
        'stock',
        'discount',
        'status',
        'image'
    ];

    // Ürünün ait olduğu kategoriyi bağlayan ilişkisel veritabanı fonksiyonu
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}