<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sepetim - Dijital Oyun Mağazası</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen font-sans">

    <!-- Üst Menü -->
    <header class="bg-slate-800 border-b border-slate-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-black tracking-wider text-amber-500">🎮 DİJİTAL OYUN MAĞAZASI</a>
            <a href="/" class="text-slate-400 hover:text-white text-sm font-semibold transition-colors">← Alışverişe Devam Et</a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-12">
        <h1 class="text-2xl font-black tracking-wide mb-8">🛒 SEPETİMİZ</h1>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-xl mb-6 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(count($cart) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Sepetteki Ürünler Listesi -->
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cart as $id => $item)
                        <div class="bg-slate-800 border border-slate-700/60 rounded-2xl p-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-slate-950 rounded-xl flex items-center justify-center text-2xl">
                                    🕹️
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-200 text-sm md:text-base">{{ $item['name'] }}</h3>
                                    <span class="text-xs text-slate-500">{{ number_format($item['price'], 2, ',', '.') }} TL x {{ $item['quantity'] }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <span class="font-bold text-amber-400 text-sm md:text-base">
                                    {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }} TL
                                </span>
                                <!-- Ürün Silme Formu -->
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-rose-500 hover:text-rose-400 text-xs font-bold cursor-pointer">Kaldır</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Sipariş Özeti (Fatura) -->
                <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 h-fit shadow-xl">
                    <h2 class="text-lg font-bold mb-4 pb-2 border-b border-slate-700/60">Sipariş Özeti</h2>
                    <div class="flex justify-between text-sm mb-6">
                        <span class="text-slate-400">Toplam Tutar:</span>
                        <span class="font-black text-xl text-amber-400">{{ number_format($total, 2, ',', '.') }} TL</span>
                    </div>

                    <!-- Alışverişi Tamamla Formu -->
<form action="{{ route('cart.checkout') }}" method="POST">
    @csrf
    <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-black py-3 rounded-xl text-sm tracking-wide transition-all cursor-pointer shadow-md text-center">
        🔒 Alışverişi Tamamla
    </button>
</form>
                </div>
            </div>
        @else
            <!-- Sepet Boş Uyarısı -->
            <div class="bg-slate-800 border border-slate-700/50 rounded-2xl p-12 text-center max-w-md mx-auto">
                <span class="text-5xl block mb-4">🛒</span>
                <h2 class="text-lg font-bold text-slate-300 mb-1">Sepetiniz Boş</h2>
                <p class="text-slate-500 text-xs mb-6">Mağazamızdaki harika oyunlara göz atıp sepetinizi doldurabilirsiniz.</p>
                <a href="/" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-6 py-2.5 rounded-xl text-xs font-bold shadow-md inline-block">
                    Oyunları Keşfet
                </a>
            </div>
        @endif
    </main>

</body>
</html>