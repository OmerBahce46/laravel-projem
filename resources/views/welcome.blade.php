<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Game Store - Secure Shopping</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen font-sans">

    <header class="bg-slate-800 border-b border-slate-700 sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl md:text-2xl font-black tracking-wider text-amber-500 flex items-center gap-2">
                <span>🎮 DIGITAL GAME STORE</span>
            </a>

            <nav class="flex items-center gap-3 md:gap-6">
                <!-- 🛒 Shopping Cart Button -->
                <a href="{{ route('cart.index') }}" class="bg-slate-900 hover:bg-slate-950 text-slate-200 px-4 py-2 rounded-xl text-sm font-semibold border border-slate-700 flex items-center gap-2 transition-all relative">
                    <span>🛒 My Cart</span>
                    <span class="bg-amber-500 text-slate-950 text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ count(session('cart', [])) }}
                    </span>
                </a>

                @if (Route::has('login'))
                    <div class="flex items-center gap-2 border-l border-slate-700 pl-3 md:pl-6 space-x-2">
                        @auth
                            <!-- Authenticated User Links -->
                            <a href="{{ url('/dashboard') }}" class="text-slate-300 hover:text-amber-500 text-sm font-medium transition-colors">
                                💻 Dashboard
                            </a>
                            
                            <!-- Admin Panel Shortcut -->
                            @if(auth()->user()->email === 'admin@test.com')
                                <a href="{{ route('admin.dashboard') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 px-4 py-2 rounded-xl text-sm font-bold transition-colors shadow-md">
                                    🛡️ Admin Panel
                                </a>
                            @endif
                        @else
                            <!-- Guest Links -->
                            <a href="{{ route('login') }}" class="text-slate-300 hover:text-amber-500 text-sm font-medium transition-colors">
                                Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-slate-700 hover:bg-slate-600 text-slate-200 px-4 py-2 rounded-xl text-sm font-semibold border border-slate-600 transition-colors shadow-md">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </nav>
        </div>
    </header>

    <section class="bg-gradient-to-b from-slate-800 to-slate-900 py-12 border-b border-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-white mb-4">
                Most Popular Games & Wallet Codes with Instant Delivery!
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto text-sm md:text-base">
                Advanced automation platform developed with relational database infrastructure for Dr. Yuksel Celik's Advanced Web Programming course.
            </p>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 py-12">
        
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-xl text-sm font-medium mb-8">
                {{ session('success') }}
            </div>
        @endif

        @foreach($categories as $category)
            <div class="mb-16">
                <!-- Category Header Area -->
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-6 border-b border-slate-800 pb-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="w-2 h-6 bg-amber-500 rounded-full"></span>
                            <h2 class="text-xl md:text-2xl font-bold tracking-wide text-slate-200">{{ $category->name }}</h2>
                            <span class="text-xs bg-slate-800 border border-slate-700 text-slate-400 px-2.5 py-1 rounded-md font-medium">
                                {{ $category->products->count() }} Products
                            </span>
                        </div>
                        
                        <!-- Category Tags (Keywords) List -->
                        @if($category->keywords)
                            <div class="flex flex-wrap gap-1.5 mt-2 pl-5">
                                @foreach(explode(',', $category->keywords) as $tag)
                                    @if(trim($tag) != '')
                                        <span class="text-[10px] bg-slate-800/80 text-slate-400 border border-slate-700/60 px-2 py-0.5 rounded-md font-mono tracking-wide">
                                            #{{ trim($tag) }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($category->products as $product)
                        <div class="bg-slate-800 rounded-2xl border border-slate-700/60 overflow-hidden flex flex-col hover:border-slate-600 transition-all shadow-md group relative">
                            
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
                                    Stock: {{ $product->stock }}
                                </span>
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-100 group-hover:text-amber-400 transition-colors mb-2">
                                        {{ $product->name }}
                                    </h3>
                                    <p class="text-slate-400 text-xs md:text-sm line-clamp-3 leading-relaxed mb-4">
                                        {{ $product->description ?? 'No detailed description available for this product.' }}
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-slate-700/50 flex items-center justify-between gap-4">
                                    <div>
                                        <span class="text-xs text-slate-500 block uppercase font-bold tracking-wider">Price</span>
                                        <span class="text-xl font-black text-amber-400">{{ number_format($product->price, 2, ',', '.') }} TL</span>
                                    </div>
                                    
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-slate-700 hover:bg-amber-500 hover:text-slate-950 text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer shadow-sm">
                                            <span>🛒 Add to Cart</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <section class="bg-slate-800 border border-slate-700/60 rounded-3xl p-8 mt-16 shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 text-7xl opacity-10 pointer-events-none">🎧</div>
            <div class="max-w-2xl">
                <h3 class="text-amber-500 text-xs font-bold uppercase tracking-wider mb-2">📞 Customer Service & Technical Support</h3>
                <h2 class="text-xl md:text-2xl font-black mb-4">Have a Question? Get in Touch with Us</h2>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">
                    If you experience any issues with your digital codes or our system, you can reach our 24/7 active support team through the following channels. Your requests are typically answered within 15 minutes.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-900 border border-slate-700/50 p-4 rounded-xl flex items-center gap-3">
                        <span class="text-xl">✉️</span>
                        <div>
                            <h4 class="text-xs font-bold text-slate-500 uppercase">Email Address</h4>
                            <p class="text-slate-200 text-sm font-medium">support@digitalgame.com</p>
                        </div>
                    </div>
                    <div class="bg-slate-900 border border-slate-700/50 p-4 rounded-xl flex items-center gap-3">
                        <span class="text-xl">📱</span>
                        <div>
                            <h4 class="text-xs font-bold text-slate-500 uppercase">WhatsApp Line</h4>
                            <p class="text-slate-200 text-sm font-medium">+90 (555) 000 00 00</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

</body>
</html>