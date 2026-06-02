<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Panel - Digital Game Store</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 font-sans min-h-screen flex">

    <aside class="w-64 bg-slate-800 border-r border-slate-700 flex flex-col justify-between shrink-0 sticky top-0 h-screen">
        <div>
            <div class="p-6 border-b border-slate-700 flex items-center gap-2">
                <span class="text-xl">🛡️</span>
                <h1 class="font-black text-amber-500 tracking-wider text-sm uppercase">Admin Panel</h1>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 text-slate-950' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                    <span>📊</span> Dashboard
                </a>
                <a href="{{ route('admin.categories') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('admin.categories') ? 'bg-amber-500 text-slate-950' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                    <span>📁</span> Categories
                </a>
                <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('admin.products') ? 'bg-amber-500 text-slate-950' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                    <span>🎮</span> Products
                </a>
                <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('admin.orders') ? 'bg-amber-500 text-slate-950' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                    <span>📦</span> Orders
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all {{ request()->routeIs('admin.users') ? 'bg-amber-500 text-slate-950' : 'text-slate-300 hover:bg-slate-700/50 hover:text-white' }}">
                    <span>👤</span> Users
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-700 space-y-2">
            <a href="/" class="flex items-center justify-center gap-2 w-full bg-slate-900 hover:bg-slate-950 text-slate-300 py-2.5 rounded-xl text-xs font-bold border border-slate-700 transition-colors">
                🌐 View Store
            </a>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full bg-rose-600/20 hover:bg-rose-600 border border-rose-500/30 text-rose-400 hover:text-white py-2 rounded-xl text-xs font-bold transition-all cursor-pointer">
                    🚪 Log Out
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto h-screen">
        <header class="flex justify-between items-center mb-8 pb-4 border-b border-slate-800">
            <div>
                <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest">Welcome Back</h2>
                <h1 class="text-xl font-black text-white">Hello, Admin User</h1>
            </div>
            <div class="bg-slate-800 px-4 py-2 rounded-xl border border-slate-700 text-sm font-semibold text-amber-500">
                🔒 Secure Session Active
            </div>
        </header>

        @yield('admin_content')
    </main>

</body>
</html>