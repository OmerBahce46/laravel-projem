<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Digital Game Store</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen font-sans">

    <header class="bg-slate-800 border-b border-slate-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-black tracking-wider text-amber-500 flex items-center gap-2">
                <span>🎮 DIGITAL GAME STORE</span>
            </a>
            <div class="flex items-center gap-4">
                @auth
                    <span class="text-slate-300 text-sm hidden sm:inline">Welcome, <strong class="text-white">{{ Auth::user()->name }}</strong> 👋</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-1.5 rounded-xl text-xs font-bold cursor-pointer transition-colors shadow-md">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-slate-300 hover:text-white transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-4 py-1.5 rounded-xl text-xs font-bold transition-colors shadow-md">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-12">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <h1 class="text-2xl font-black tracking-wide">🛒 SHOPPING CART</h1>
            <a href="/" class="bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-sm">
                ← Continue Shopping
            </a>
        </div>

        @if(session('error'))
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 p-4 rounded-xl text-sm font-medium mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if(!empty($cart))
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cart as $id => $item)
                        <div class="bg-slate-800 border border-slate-700/60 p-4 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md">
                            <div class="flex items-center gap-4 w-full sm:w-auto">
                                @if(!empty($item['image']))
                                    <img src="{{ $item['image'] }}" class="w-16 h-16 object-cover rounded-xl border border-slate-700" alt="{{ $item['name'] }}">
                                @endif
                                <div>
                                    <h3 class="font-bold text-slate-100 text-sm sm:text-base">{{ $item['name'] }}</h3>
                                    <p class="text-slate-400 text-xs mt-0.5">Price: {{ number_format($item['price'], 2, '.', ',') }} TL</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto border-t sm:border-t-0 border-slate-700/50 pt-3 sm:pt-0">
                                <span class="text-sm font-bold text-slate-300">Qty: {{ $item['quantity'] }}</span>
                                <span class="text-base font-black text-amber-500 min-w-[80px] text-right">{{ number_format($item['price'] * $item['quantity'], 2, '.', ',') }} TL</span>
                                <a href="{{ route('cart.remove', $id) }}" class="text-rose-500 hover:text-rose-400 text-xs font-bold p-1 transition-colors">
                                    Remove
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="bg-slate-800 border border-slate-700/60 p-6 rounded-2xl shadow-md space-y-4">
                    <h2 class="text-sm font-bold text-slate-400 uppercase tracking-wider">Order Summary</h2>
                    <div class="flex justify-between items-center pt-2 border-t border-slate-700/50">
                        <span class="text-slate-300 font-medium">Total Amount:</span>
                        <span class="text-xl font-black text-amber-500">{{ number_format($total, 2, '.', ',') }} TL</span>
                    </div>

                    <form action="{{ route('cart.checkout') }}" method="POST" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 rounded-xl text-sm transition-colors shadow-lg cursor-pointer flex items-center justify-center gap-2">
                            🔒 Complete Purchase
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-slate-800 border border-slate-700/50 rounded-2xl p-12 text-center max-w-md mx-auto">
                <span class="text-5xl block mb-4">🛒</span>
                <h2 class="text-lg font-bold text-slate-300 mb-1">Your Cart is Empty</h2>
                <p class="text-slate-500 text-xs mb-6">Explore our store to discover amazing games and codes.</p>
                <a href="/" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-6 py-2.5 rounded-xl text-xs font-bold shadow-md inline-block transition-colors">
                    Start Shopping Now
                </a>
            </div>
        @endif
    </main>

</body>
</html>