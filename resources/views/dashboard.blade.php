<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Paneli - Dijital Oyun Mağazası</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen font-sans">

    <!-- Üst Menü (Navbar) -->
    <header class="bg-slate-800 border-b border-slate-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-black tracking-wider text-amber-500 flex items-center gap-2">
                <span>🎮 DİJİTAL OYUN MAĞAZASI</span>
            </a>
            <div class="flex items-center gap-4">
                <span class="text-slate-300 text-sm hidden sm:inline">Hoş geldin, <strong class="text-white">{{ Auth::user()->name }}</strong> 👋</span>
                
                <!-- Çıkış Yap Formu -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-1.5 rounded-xl text-xs font-bold cursor-pointer transition-colors shadow-md">
                        Çıkış Yap
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Ana İçerik Alanı -->
    <main class="max-w-4xl mx-auto px-4 py-12">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <h1 class="text-2xl font-black tracking-wide">💻 MÜŞTERİ KONTROL PANELİ</h1>
            <a href="/" class="bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-sm">
                ← Mağazaya Geri Dön
            </a>
        </div>

        <!-- Başarı Bildirimi -->
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-xl text-sm font-medium mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Sol Taraf: Kullanıcı Profil Özeti -->
            <div class="bg-slate-800 border border-slate-700/60 p-6 rounded-2xl shadow-md h-fit space-y-4">
                <div>
                    <h3 class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mb-1">Müşteri Adı</h3>
                    <p class="text-white font-black text-base">{{ Auth::user()->name }}</p>
                </div>
                <div>
                    <h3 class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mb-1">E-Posta</h3>
                    <p class="text-slate-300 text-sm font-medium overflow-hidden text-ellipsis">{{ Auth::user()->email }}</p>
                </div>
                <div class="pt-3 border-t border-slate-700/50">
                    <h3 class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mb-1">Hesap Türü</h3>
                    <span class="inline-block bg-amber-500/10 border border-amber-500/20 text-amber-400 px-2.5 py-1 rounded-lg text-xs font-bold">
                        Standart Kullanıcı
                    </span>
                </div>
            </div>

            <!-- Sağ Taraf: Satın Alınan Dijital Kodlar (Hocanın Göreceği Kritik Alan) -->
            <div class="md:col-span-2 bg-slate-800 border border-slate-700/60 p-6 rounded-2xl shadow-md">
                <h3 class="text-base font-black text-amber-500 mb-4 tracking-wide flex items-center gap-2">
                    <span>🔑 SATIN ALDIĞIM DİJİTAL KODLAR</span>
                </h3>
                
                @php
                    // Kullanıcının siparişlerini doğrudan çekiyoruz
                    $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->get();
                @endphp

                @if($orders->count() > 0)
                    <div class="space-y-3">
                        @foreach($orders as $order)
                            <div class="bg-slate-900 border border-slate-700/40 p-4 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:border-slate-600 transition-colors">
                                <div>
                                    <h4 class="font-bold text-slate-200 text-sm">{{ $order->product_name }}</h4>
                                    <span class="text-[11px] text-slate-500 block mt-0.5">Tarih: {{ $order->created_at->format('d.m.Y H:i') }}</span>
                                </div>
                                <div class="flex items-center justify-between sm:justify-end gap-3 border-t sm:border-t-0 border-slate-800 pt-2 sm:pt-0">
                                    <span class="text-xs font-bold text-amber-400 bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700/60 font-mono tracking-wider select-all">
                                        {{ $order->code }}
                                    </span>
                                    <span class="text-sm font-black text-slate-300 min-w-[70px] text-right">{{ number_format($order->price, 2, ',', '.') }} TL</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Eğer henüz satın alma yoksa -->
                    <div class="text-center py-12 border-2 border-dashed border-slate-700/60 rounded-xl">
                        <span class="text-4xl block mb-3">📦</span>
                        <p class="text-slate-400 text-sm font-medium">Henüz hiçbir dijital kod satın almadınız.</p>
                        <p class="text-slate-500 text-xs mt-1 mb-5">Sepetinize ürün ekleyip alışverişi tamamladığınızda kodlarınız burada listelenir.</p>
                        <a href="/" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-5 py-2 rounded-xl text-xs font-bold shadow-md inline-block transition-colors">
                            Hemen Alışverişe Başla
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </main>

</body>
</html>