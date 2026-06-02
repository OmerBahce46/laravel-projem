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
public function checkout(Request $request)
{
    // Giriş kontrolü: Satın almak için üye girişi şart!
    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'Sipariş vermek için lütfen önce giriş yapın.');
    }

    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect()->back()->with('error', 'Sepetiniz boş olduğu için işlem yapılamadı.');
    }

    $userId = auth()->id();

    // Sepetteki her ürünü sipariş olarak kaydet ve rastgele dijital kod üret
    foreach ($cart as $id => $item) {
        for ($i = 0; $i < $item['quantity']; $i++) {
            
            // Gerçekçi bir oyun key'i üretiyoruz (Örn: XXXXX-XXXXX-XXXXX)
            $generatedCode = strtoupper(substr(md5(uniqid(rand(), true)), 0, 5)) . '-' .
                             strtoupper(substr(md5(uniqid(rand(), true)), 0, 5)) . '-' .
                             strtoupper(substr(md5(uniqid(rand(), true)), 0, 5));

            Order::create([
                'user_id' => $userId,
                'product_name' => $item['name'],
                'price' => $item['price'],
                'code' => $generatedCode
            ]);
        }
    }

    // Satın alma bitince sepeti tertemiz temizle
    session()->forget('cart');

    return redirect()->route('dashboard')->with('success', 'Alışverişiniz başarıyla tamamlandı! Dijital kodlarınızı aşağıda görebilirsiniz.');
}
}