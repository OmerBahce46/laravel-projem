@extends('admin')

@section('admin_content')
    <div class="space-y-8">
        
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- ➕ CREATE NEW PRODUCT FORM -->
        <div class="bg-slate-800 border border-slate-700 p-6 rounded-2xl shadow-xl">
            <h3 class="text-base font-black text-amber-500 uppercase tracking-wide mb-4">🎮 Add New Product</h3>
            <form action="{{ route('admin.product.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Product Name</label>
                    <input type="text" name="name" required placeholder="e.g., PUBG UC 1000" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Category</label>
                    <select name="category_id" required class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Price (TL)</label>
                    <input type="number" step="0.01" name="price" required placeholder="e.g., 250.00" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Stock</label>
                    <input type="number" name="stock" required placeholder="e.g., 100" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>
                
                <!-- 🖼️ RESİM URL ALANI (Yeni Ürün İçin) -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Product Image URL</label>
                    <input type="url" name="image" placeholder="https://example.com/game-cover.jpg" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>

                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Description</label>
                    <input type="text" name="description" placeholder="Product details and digital delivery description..." class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>
                <div class="md:col-span-3 flex justify-end mt-2">
                    <button type="submit" class="w-full md:w-auto bg-amber-500 hover:bg-amber-600 text-slate-950 font-black px-8 py-2.5 rounded-xl text-xs uppercase tracking-wider transition-colors cursor-pointer">
                        ➕ Save Product
                    </button>
                </div>
            </form>
        </div>

        <!-- 📊 PRODUCTS LIVE LIST & INLINE UPDATE TABLE -->
        <div class="bg-slate-800 border border-slate-700 rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-slate-700">
                <h3 class="text-lg font-bold text-white">Active Products</h3>
                <p class="text-xs text-slate-400 mt-1">You can directly edit product details, images, or manage inventories within the table.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-900/40 text-xs font-bold uppercase text-slate-400 border-b border-slate-700">
                        <tr>
                            <th class="px-3 py-4">ID</th>
                            <th class="px-3 py-4">Product Name</th>
                            <th class="px-3 py-4">Category</th>
                            <th class="px-3 py-4">Price</th>
                            <th class="px-3 py-4">Stock</th>
                            <th class="px-3 py-4">Image URL</th>
                            <th class="px-3 py-4">Description</th>
                            <th class="px-3 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @forelse($products as $product)
                            <tr class="hover:bg-slate-700/10 transition-colors">
                                <td class="px-3 py-4 font-mono text-slate-500 text-xs">#PROD-{{ $product->id }}</td>
                                
                                <!-- 📝 INLINE UPDATE FORM FOR EACH PRODUCT -->
                                <form action="{{ route('admin.product.update', $product->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    
                                    <td class="px-3 py-4">
                                        <input type="text" name="name" value="{{ $product->name }}" required class="bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200 focus:outline-none focus:border-amber-500 font-bold w-32">
                                    </td>
                                    <td class="px-3 py-4">
                                        <select name="category_id" required class="bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-300 focus:outline-none focus:border-amber-500">
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-3 py-4">
                                        <input type="number" step="0.01" name="price" value="{{ $product->price }}" required class="bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-amber-400 focus:outline-none focus:border-amber-500 w-20 font-mono font-bold">
                                    </td>
                                    <td class="px-3 py-4">
                                        <input type="number" name="stock" value="{{ $product->stock }}" required class="bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-200 focus:outline-none focus:border-amber-500 w-16 font-mono">
                                    </td>
                                    
                                    <!-- 🖼️ SATIR İÇİ RESMİ GÜNCELLEME ALANI -->
                                    <td class="px-3 py-4">
                                        <input type="url" name="image" value="{{ $product->image }}" placeholder="Image URL" class="bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-300 focus:outline-none focus:border-amber-500 w-36 font-mono">
                                    </td>

                                    <td class="px-3 py-4">
                                        <input type="text" name="description" value="{{ $product->description }}" class="bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-slate-400 focus:outline-none focus:border-amber-500 w-40">
                                    </td>
                                    <td class="px-3 py-4 text-right flex justify-end items-center gap-1.5 pt-5">
                                        <button type="submit" class="bg-emerald-600/20 hover:bg-emerald-600 border border-emerald-500/30 text-emerald-400 hover:text-white px-2 py-1 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                            Update
                                        </button>
                                </form>
                                        
                                        <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product, reis?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-rose-600/20 hover:bg-rose-600 border border-rose-500/30 text-rose-400 hover:text-white px-2 py-1 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-3 py-12 text-center text-slate-500">
                                    <span class="text-3xl block mb-2">🎮</span>
                                    No products available yet. Add your first product above!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection