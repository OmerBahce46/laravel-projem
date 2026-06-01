<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Dijital Oyun Mağazası</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center font-sans p-4">

    <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 w-full max-w-md shadow-xl">
        <div class="text-center mb-6">
            <a href="/" class="text-2xl font-bold tracking-wider text-amber-500">🎮 DİJİTAL OYUN MAĞAZASI</a>
            <h2 class="text-xl font-semibold text-slate-200 mt-4">Yeni Hesap Oluştur</h2>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-1">Ad Soyad</label>
                <input type="text" name="name" required autofocus class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 focus:outline-none focus:border-amber-500 transition-colors">
                @error('name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-1">E-Posta Adresi</label>
                <input type="email" name="email" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 focus:outline-none focus:border-amber-500 transition-colors">
                @error('email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-1">Şifre</label>
                <input type="password" name="password" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 focus:outline-none focus:border-amber-500 transition-colors">
                @error('password') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-400 mb-1">Şifre Tekrar</label>
                <input type="password" name="password_confirmation" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-slate-200 focus:outline-none focus:border-amber-500 transition-colors">
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-2.5 rounded-lg transition-colors shadow-md cursor-pointer">
                    Kayıt Olmayı Tamamla
                </button>
            </div>

            <div class="text-center text-xs text-slate-400 pt-2">
                Zaten hesabınız var mı? <a href="{{ route('login') }}" class="text-amber-500 hover:underline">Giriş Yap</a>
            </div>
        </form>
    </div>

</body>
</html>