@extends('admin')

@section('admin_content')
    <div class="space-y-8">
        
        <!-- Üst Bildirim Alanı (Başarı Mesajları İçin) -->
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- ➕ ADD NEW CATEGORY FORM -->
        <div class="bg-slate-800 border border-slate-700 p-6 rounded-2xl shadow-xl">
            <h3 class="text-base font-black text-amber-500 uppercase tracking-wide mb-4">📁 Create New Category</h3>
            <form action="{{ route('admin.category.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Category Name</label>
                    <input type="text" name="name" required placeholder="e.g., PlayStation" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Keywords</label>
                    <input type="text" name="keywords" placeholder="e.g., ps5, plus, codes" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-2.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-black py-2.5 rounded-xl text-xs uppercase tracking-wider transition-colors cursor-pointer">
                        ➕ Save Category
                    </button>
                </div>
            </form>
        </div>

        <!-- 📊 CATEGORIES LIVE LIST & UPDATE TABLE -->
        <div class="bg-slate-800 border border-slate-700 rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-slate-700">
                <h3 class="text-lg font-bold text-white">Active Categories</h3>
                <p class="text-xs text-slate-400 mt-1">You can edit category names directly from the table or remove them completely.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-900/40 text-xs font-bold uppercase text-slate-400 border-b border-slate-700">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Category Name</th>
                            <th class="px-6 py-4">Keywords</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @forelse($categories as $category)
                            <tr class="hover:bg-slate-700/10 transition-colors">
                                <td class="px-6 py-4 font-mono text-slate-500">#CAT-{{ $category->id }}</td>
                                
                                <!-- 📝 GÜNCELLEME FORMU (Satır İçi Inputlar) -->
                                <form action="{{ route('admin.category.update', $category->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    
                                    <td class="px-6 py-4">
                                        <input type="text" name="name" value="{{ $category->name }}" required class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-sm text-slate-200 focus:outline-none focus:border-amber-500 font-bold">
                                    </td>
                                    <td class="px-6 py-4">
                                        <input type="text" name="keywords" value="{{ $category->keywords }}" class="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-sm text-slate-400 focus:outline-none focus:border-amber-500 w-full max-w-xs">
                                    </td>
                                    <td class="px-6 py-4 text-right flex justify-end items-center gap-2 pt-5">
                                        <!-- Güncelleme Butonu -->
                                        <button type="submit" class="bg-emerald-600/20 hover:bg-emerald-600 border border-emerald-500/30 text-emerald-400 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                            Update
                                        </button>
                                </form>
                                        
                                        <!-- 🗑️ SİLME FORMU (İlişkisel Veritabanı Korumalı) -->
                                        <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Bu kategoriyi silerseniz içindeki TÜM ÜRÜNLER de silinecektir reis! Emin misin?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-rose-600/20 hover:bg-rose-600 border border-rose-500/30 text-rose-400 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                    <span class="text-3xl block mb-2">📁</span>
                                    Sistemde henüz kategori bulunmuyor reis. Üstteki formdan ilk kategoriyi ekle!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection