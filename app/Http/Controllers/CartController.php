<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Sepet Sayfasını Göster
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart', compact('cart', 'total'));
    }

    // Sepete Ürün Ekle
    public function add($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Eğer ürün sepette zaten varsa miktarını artır
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Yoksa yeni ekle
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Ürün sepete eklendi!');
    }

    // Sepetten Ürün Sil
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Ürün sepetten kaldırıldı!');
    }
    // Alışverişi Tamamla (Sipariş Oluştur)
    public function checkout()
    {
        // 1. Sepet boş mu kontrol et
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Sepetiniz boş olduğu için sipariş oluşturulamadı.');
        }

        // 2. Giriş yapılmış mı kontrol et (Sipariş için kullanıcı şart)
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Sipariş vermek için lütfen önce giriş yapın.');
        }

        // 3. Toplam tutarı hesapla
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        // 4. Ana Sipariş Kaydını Oluştur (Orders Tablosu)
        $order = \App\Models\Order::create([
            'user_id' => auth()->id(),
            'total_price' => $totalPrice,
            'status' => 'Pending', // İlk aşamada onay bekliyor
        ]);

        // 5. Sepetteki Ürünleri Tek Tek Sipariş Detayına Ekle ve Stok Düş
        foreach ($cart as $id => $item) {
            // Sipariş detay tablosuna yaz
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            // Ürünün stok adedini canlı olarak düşür
            $product = \App\Models\Product::find($id);
            if ($product) {
                $product->stock = max(0, $product->stock - $item['quantity']);
                $product->save();
            }
        }

        // 6. Sepeti tamamen temizle ve müşteriyi sevinçle ana sayfaya fırlat
        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Siparişiniz başarıyla alındı! Kodlarınız kısa süre içinde teslim edilecektir.');
    }
}