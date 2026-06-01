<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Paneli - Dijital Oyun Mağazası</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen font-sans">

    <header class="bg-slate-800 border-b border-slate-700 shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-bold tracking-wider text-amber-500">🎮 DİJİTAL OYUN MAĞAZASI</a>
            
            <div class="flex items-center gap-4">
                @auth
                    <span class="text-slate-300 font-medium">Hoş geldin, {{ Auth::user()->name }} 👋</span>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer">
                            Çıkış Yap
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-12">
        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 md:p-8 shadow-xl text-center">
            <div class="w-16 h-16 bg-amber-500/10 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
            </div>
            
            <h2 class="text-2xl font-bold text-slate-100 mb-2">Müşteri Kontrol Paneli</h2>
            <p class="text-slate-400 text-sm max-w-md mx-auto mb-6">
                Yüksel Hoca için hazırlanan Laravel 12 projesinin resmi kullanıcı yetkilendirme (Auth) arayüzüdür.
            </p>
            
            <div class="border-t border-slate-700/60 pt-6 flex flex-col sm:flex-row justify-around gap-4 text-left">
                <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-700/40 flex-1">
                    <span class="text-xs text-slate-500 block font-semibold uppercase">Hesap Türü</span>
                    <span class="text-amber-400 font-bold text-sm">Standart Kullanıcı</span>
                </div>
                <div class="bg-slate-900/50 p-4 rounded-xl border border-slate-700/40 flex-1">
                    <span class="text-xs text-slate-500 block font-semibold uppercase">E-Posta</span>
                    <span class="text-slate-300 font-medium text-sm">@auth {{ Auth::user()->email }} @endauth</span>
                </div>
            </div>
        </div>
    </main>

</body>
</html>