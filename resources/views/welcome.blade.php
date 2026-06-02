<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dijital Oyun Mağazası - Güvenli Alışveriş</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen font-sans">

    <!-- Üst Menü (Navbar) -->
    <header class="bg-slate-800 border-b border-slate-700 sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl md:text-2xl font-black tracking-wider text-amber-500 flex items-center gap-2">
                <span>🎮 DİJİTAL OYUN MAĞAZASI</span>
            </a>

            <nav class="flex items-center gap-3 md:gap-6">
                <a href="{{ route('cart.index') }}" class="bg-slate-900 hover:bg-slate-950 text-slate-200 px-4 py-2 rounded-xl text-sm font-semibold border border-slate-700 flex items-center gap-2 transition-all relative">
                    <span>🛒 Sepetim</span>
                    <span class="bg-amber-500 text-slate-950 text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ count(session('cart', [])) }}
                    </span>
                </a>

                @if (Route::has('login'))
                    <div class="flex items-center gap-2 border-l border-slate-700 pl-3 md:pl-6">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-slate-300 hover:text-amber-500 text-sm font-medium transition-colors">
                                💻 Hesabım
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-slate-300 hover:text-amber-500 text-sm font-medium transition-colors">
                                Giriş Yap
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-4 py-2 rounded-xl text-sm font-bold transition-colors shadow-md">
                                    Kayıt Ol
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </nav>
        </div>
    </header>

    <!-- Hero Banner -->
    <section class="bg-gradient-to-b from-slate-800 to-slate-900 py-12 border-b border-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-white mb-4">
                En Popüler Oyunlar ve Cüzdan Kodları Anında Teslimatla!
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-sm md:text-base">
                Yüksel Hoca Laravel 12 Dönem Projesi kapsamında hazırlanan, ilişkisel veritabanı altyapısına sahip resmi otomasyon platformu.
            </p>
        </div>
    </section>

    <!-- Ana İçerik -->
    <main class="max-w-7xl mx-auto px-4 py-12">
        
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-xl text-sm font-medium mb-8">
                {{ session('success') }}
            </div>
        @endif

        <!-- Yönetici Paneli -->
        @auth
            @if(auth()->user()->email === 'admin@test.com')
                <div class="bg-slate-800 border-2 border-dashed border-amber-500/40 p-6 rounded-2xl mb-12 shadow-xl space-y-6">
                    
                    <!-- Form 1: Yeni Kategori Ekle -->
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-lg">📁</span>
                            <h2 class="text-sm font-black text-amber-500 tracking-wide uppercase">YÖNETİCİ PANELİ - YENİ KATEGORİ EKLE</h2>
                        </div>
                        <form action="{{ route('admin.category.store') }}" method="POST" class="flex gap-2 max-w-md">
                            @csrf
                            <input type="text" name="name" required placeholder="Örn: PlayStation Network" class="flex-1 bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-black px-4 rounded-xl text-xs cursor-pointer">Kategori Ekle</button>
                        </form>
                    </div>

                    <hr class="border-slate-700/60">

                    <!-- Form 2: Yeni Ürün Ekle (URL Link Tabanlı) -->
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-lg">➕</span>
                            <h2 class="text-sm font-black text-amber-500 tracking-wide uppercase">YÖNETİCİ PANELİ - YENİ ÜRÜN EKLE</h2>
                        </div>
                        <form action="{{ route('admin.product.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Kategori</label>
                                <select name="category_id" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Oyun / Ürün Adı</label>
                                <input type="text" name="name" required placeholder="Örn: Steam 100 TL Cüzdan Kodu" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Fiyat (TL)</label>
                                    <input type="number" step="0.01" name="price" required placeholder="0.00" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Stok Adedi</label>
                                    <input type="number" name="stock" required placeholder="0" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200">
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Ürün Açıklaması</label>
                                <input type="text" name="description" placeholder="Ürün detaylarını buraya yazın..." class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Ürün Resim Linki (URL)</label>
                                <input type="text" name="image" placeholder="https://site.com/resim.png" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200">
                            </div>

                            <div class="md:col-span-3 flex justify-end pt-2">
                                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-black px-6 py-2.5 rounded-xl text-xs tracking-wide shadow-md cursor-pointer">
                                    ➕ Ürünü Mağazaya Ekle
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endauth

        <!-- Ürün Listeleri -->
        @foreach($categories as $category)
            <div class="mb-16">
                <div class="flex items-center gap-3 mb-6 border-b border-slate-800 pb-3">
                    <span class="w-2 h-6 bg-amber-500 rounded-full"></span>
                    <h2 class="text-xl md:text-2xl font-bold tracking-wide text-slate-200">{{ $category->name }}</h2>
                    <span class="text-xs bg-slate-800 border border-slate-700 text-slate-400 px-2.5 py-1 rounded-md font-medium">
                        {{ $category->products->count() }} Ürün
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($category->products as $product)
                        <div class="bg-slate-800 rounded-2xl border border-slate-700/60 overflow-hidden flex flex-col hover:border-slate-600 transition-all shadow-md group relative">
                            
                            <!-- Ürün Resim Alanı -->
                            <div class="h-44 bg-slate-950 flex items-center justify-center relative overflow-hidden border-b border-slate-700/40">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-60"></div>
                                
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="text-5xl">🎮</span>
                                    </div>
                                @endif

                                <span class="absolute top-3 right-3 bg-slate-900/80 backdrop-blur-md text-xs font-semibold text-slate-300 px-2.5 py-1 rounded-lg border border-slate-700/50">
                                    Stok: {{ $product->stock }}
                                </span>

                                <!-- Admin İçin Gizli Silme Butonu -->
                                @auth
                                    @if(auth()->user()->email === 'admin@test.com')
                                        <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" class="absolute top-3 left-3">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Bu ürünü silmek istediğinize emin misiniz?')" class="bg-rose-600/90 hover:bg-rose-700 text-white p-1.5 rounded-lg text-xs font-bold border border-rose-500 shadow-md cursor-pointer">
                                                🗑️ Sil
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>

                            <!-- Ürün Bilgileri -->
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-100 group-hover:text-amber-400 transition-colors mb-2">
                                        {{ $product->name }}
                                    </h3>
                                    <p class="text-slate-400 text-xs md:text-sm line-clamp-3 leading-relaxed mb-4">
                                        {{ $product->description ?? 'Bu oyun için detaylı açıklama bulunmuyor.' }}
                                    </p>
                                </div>

                                <!-- Admin Canlı Hızlı Düzenleme Paneli -->
                                @auth
                                    @if(auth()->user()->email === 'admin@test.com')
                                        <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-700/40 mb-4 text-xs space-y-2">
                                            <b class="text-amber-500 text-[10px] uppercase tracking-wider block">✏️ Ürünü Hızlı Düzenle</b>
                                            <form action="{{ route('admin.product.update', $product->id) }}" method="POST" class="space-y-2">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                                                <input type="text" name="name" value="{{ $product->name }}" required class="w-full bg-slate-800 border border-slate-700 rounded p-1 text-slate-200">
                                                <input type="text" name="description" value="{{ $product->description }}" class="w-full bg-slate-800 border border-slate-700 rounded p-1 text-slate-300">
                                                <div class="grid grid-cols-2 gap-1">
                                                    <input type="number" step="0.01" name="price" value="{{ $product->price }}" required class="w-full bg-slate-800 border border-slate-700 rounded p-1 text-amber-400 font-bold">
                                                    <input type="number" name="stock" value="{{ $product->stock }}" required class="w-full bg-slate-800 border border-slate-700 rounded p-1 text-slate-200">
                                                </div>
                                                <input type="text" name="image" value="{{ $product->image }}" placeholder="Resim URL Linki" class="w-full bg-slate-800 border border-slate-700 rounded p-1 text-slate-400 text-[11px]">
                                                <div class="flex justify-end pt-1">
                                                    <button type="submit" class="bg-amber-500 text-slate-950 font-black px-3 py-1 rounded text-[10px] uppercase cursor-pointer">Kaydet</button>
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                @endauth

                                <div class="pt-4 border-t border-slate-700/50 flex items-center justify-between gap-4">
                                    <div>
                                        <span class="text-xs text-slate-500 block uppercase font-bold tracking-wider">Fiyat</span>
                                        <span class="text-xl font-black text-amber-400">{{ number_format($product->price, 2, ',', '.') }} TL</span>
                                    </div>
                                    
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-slate-700 hover:bg-amber-500 hover:text-slate-950 text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer shadow-sm">
                                            <span>🛒 Sepete Ekle</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <!-- 📞 İletişim & Canlı Destek Katmanı -->
        <section class="bg-slate-800 border border-slate-700/60 rounded-3xl p-8 mt-16 shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 text-7xl opacity-10 pointer-events-none">🎧</div>
            <div class="max-w-2xl">
                <h3 class="text-amber-500 text-xs font-bold uppercase tracking-wider mb-2">📞 Müşteri Hizmetleri & Teknik Destek</h3>
                <h2 class="text-xl md:text-2xl font-black mb-4">Bir Sorunuz mu Var? Bizimle İletişime Geçin</h2>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                    Satın aldığınız dijital kodlar veya sistemimizle ilgili herhangi bir problem yaşarsanız, 7/24 aktif olan destek ekiplerimize aşağıdaki kanallardan ulaşabilirsiniz. Talepleriniz ortalama 15 dakika içinde yanıtlanır.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-900 border border-slate-700/50 p-4 rounded-xl flex items-center gap-3">
                        <span class="text-xl">✉️</span>
                        <div>
                            <h4 class="text-xs font-bold text-slate-500 uppercase">E-Posta Adresi</h4>
                            <p class="text-slate-200 text-sm font-medium">destek@dijitaloyun.com</p>
                        </div>
                    </div>
                    <div class="bg-slate-900 border border-slate-700/50 p-4 rounded-xl flex items-center gap-3">
                        <span class="text-xl">📱</span>
                        <div>
                            <h4 class="text-xs font-bold text-slate-500 uppercase">WhatsApp Hattı</h4>
                            <p class="text-slate-200 text-sm font-medium">+90 (555) 000 00 00</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-800 text-slate-500 text-xs text-center py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4">
            <p>© 2026 Dijital Oyun Mağazası. Tüm Hakları Saklıdır.</p>
            <p class="mt-1 text-slate-600">Geliştirici: Ömer Bahçe | Öğrenci Projesi</p>
        </div>
    </footer>

</body>
</html>