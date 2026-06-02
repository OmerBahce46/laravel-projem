<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'product_id', 'quantity', 'price'];

    // Satın alınan ürünün detay bilgileri (İlişkisel DB)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}