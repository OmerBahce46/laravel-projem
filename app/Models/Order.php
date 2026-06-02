<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Yeni veritabanı şemamıza uygun alanlar
    protected $fillable = ['user_id', 'total_price', 'status'];

    // Siparişi veren müşteriye ulaşmak için (İlişkisel DB)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Bu siparişin içindeki tüm alt ürün detaylarına ulaşmak için
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}