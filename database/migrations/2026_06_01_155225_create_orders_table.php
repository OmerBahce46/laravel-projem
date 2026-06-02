<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siparişi veren kullanıcı
            $table->string('product_name'); // Alınan ürünün adı
            $table->decimal('price', 10, 2); // Satın alma anındaki fiyatı
            $table->string('code'); // Teslim edilen dijital oyun kodu (Rastgele üretilecek)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
