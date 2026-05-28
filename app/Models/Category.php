<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name'];

    /**
     * Bir kategorinin birden fazla ürünü olur.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}