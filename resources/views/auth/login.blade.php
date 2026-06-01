<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Dijital Oyun Mağazası</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center font-sans p-4">

    <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 w-full max-w-md shadow-xl">
        <div class="text-center mb-6">
            <a href="/" class="text-2xl font-bold tracking-wider text-amber-500">🎮 DİJİTAL OYUN MAĞAZASI</a>
            <h2 class="text-xl font-semibold text-slate-200 mt-4">Hesabınıza Giriş Yapın</h2>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-1">E-Posta Adresi</label>
                <input type="email" name="email" required autofocus class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 focus:outline-none focus:border-amber-500 transition-colors">
                @error('email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-1">Şifre</label>
                <input type="password" name="password" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 focus:outline-none focus:border-amber-500 transition-colors">
                @error('password') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 cursor-pointer text-slate-400">
                    <input type="checkbox" name="remember" class="rounded bg-slate-900 border-slate-700 text-amber-500 focus:ring-0">
                    <span>Beni Hatırla</span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-2.5 rounded-lg transition-colors shadow-md cursor-pointer">
                    Giriş Yap
                </button>
            </div>

            <div class="text-center text-xs text-slate-400 pt-2">
                Hesabınız yok mu? <a href="{{ route('register') }}" class="text-amber-500 hover:underline">Hemen Kayıt Ol</a>
            </div>
        </form>
    </div>

</body>
</html>