<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dijital Oyun Mağazası - Güvenli Alışveriş</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen font-sans">

    <header class="bg-slate-800 border-b border-slate-700 sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold tracking-wider text-amber-500">🎮 DİJİTAL OYUN MAĞAZASI</h1>
            
            <!-- Dynamic Authentication & Student Info Bar -->
            <div class="flex items-center gap-6">
                @if (Route::has('login'))
                    <div class="flex items-center gap-4 text-sm font-medium">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-amber-500 hover:text-amber-400 font-semibold transition-colors">Kullanıcı Paneli</a>
                        @else
                            <a href="{{ route('login') }}" class="text-slate-300 hover:text-amber-500 transition-colors">Giriş Yap</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-3 py-1.5 rounded-lg font-bold transition-colors shadow-sm">Kayıt Ol</a>
                            @endif
                        @endauth
                    </div>
                @endif
                <div class="text-sm text-slate-400 font-medium border-l border-slate-700 pl-4 hidden sm:block">Öğrenci: Ömer Bahçe</div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        
        <div class="bg-gradient-to-r from-amber-500 to-orange-600 rounded-2xl p-6 md:p-8 mb-10 shadow-lg">
            <h2 class="text-2xl md:text-3xl font-extrabold text-slate-950 mb-2">En Popüler Dijital Kodlar & Oyunlar</h2>
            <p class="text-slate-900 font-medium opacity-90">Laravel 12 ve Eloquent Relationship altyapısı ile dinamik olarak listelenmektedir.</p>
        </div>

        @foreach($categories as $category)
            <div class="mb-12">
                <div class="flex items-center gap-3 mb-6 border-b border-slate-700 pb-2">
                    <span class="w-3 h-6 bg-amber-500 rounded-full"></span>
                    <h3 class="text-xl font-bold text-amber-400 tracking-wide">{{ $category->name }}</h3>
                    <span class="bg-slate-800 text-xs text-slate-400 px-2.5 py-1 rounded-full font-semibold">
                        {{ $category->products->count() }} Ürün
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @forelse($category->products as $product)
                        <div class="bg-slate-800 rounded-xl p-5 border border-slate-700/60 flex flex-col justify-between hover:border-amber-500/50 transition-all duration-300 shadow-sm hover:shadow-md">
                            <div>
                                <h4 class="font-bold text-slate-200 text-lg mb-3 line-clamp-2 min-h-[56px]">{{ $product->name }}</h4>
                                
                                <div class="flex items-center gap-2 mb-4 text-xs font-semibold">
                                    @if($product->stock > 0)
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span class="text-emerald-400">Stokta Var ({{ $product->stock }} adet)</span>
                                    @else
                                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                        <span class="text-rose-400">Tükendi</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-4 border-t border-slate-700/50 pt-4 flex items-center justify-between">
                                <div>
                                    <span class="text-xs text-slate-400 block font-medium">Fiyat</span>
                                    <span class="text-xl font-extrabold text-amber-500">{{ number_format($product->price, 2, ',', '.') }} TL</span>
                                </div>
                                <button class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-4 py-2 rounded-lg text-sm transition-colors cursor-pointer shadow-sm">
                                    Satın Al
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-slate-800/40 border border-dashed border-slate-700 rounded-xl p-6 text-center text-slate-400 text-sm">
                            Bu kategoride henüz aktif ürün bulunmuyor.
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach

    </main>

    <footer class="bg-slate-950 text-slate-500 text-xs text-center py-6 border-t border-slate-800 mt-20">
        <p>&copy; 2026 Ömer Bahçe. Tüm Hakları Saklıdır. Laravel Proje Ödevi.</p>
    </footer >

</body>
</html>