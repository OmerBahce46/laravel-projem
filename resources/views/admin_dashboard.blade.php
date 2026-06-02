@extends('admin')

@section('admin_content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
        <div class="bg-slate-800 border border-slate-700 p-6 rounded-2xl flex items-center justify-between shadow-md">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Orders</span>
                <span class="text-3xl font-black text-white">1,284</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-xl text-blue-400 border border-blue-500/20">📦</div>
        </div>

        <div class="bg-slate-800 border border-slate-700 p-6 rounded-2xl flex items-center justify-between shadow-md">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Revenue</span>
                <span class="text-3xl font-black text-amber-400">$24,560</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-xl text-emerald-400 border border-emerald-500/20">💰</div>
        </div>

        <div class="bg-slate-800 border border-slate-700 p-6 rounded-2xl flex items-center justify-between shadow-md">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Users</span>
                <span class="text-3xl font-black text-white">3,712</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 flex items-center justify-center text-xl text-indigo-400 border border-indigo-500/20">👤</div>
        </div>

        <div class="bg-slate-800 border border-slate-700 p-6 rounded-2xl flex items-center justify-between shadow-md">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Reviews</span>
                <span class="text-3xl font-black text-white">956</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-500/10 flex items-center justify-center text-xl text-purple-400 border border-purple-500/20">⭐</div>
        </div>
    </div>

    <div class="bg-slate-800 border border-slate-700 rounded-2xl shadow-xl overflow-hidden">
        <div class="p-6 border-b border-slate-700">
            <h3 class="text-lg font-bold text-white">Recent Orders</h3>
            <p class="text-xs text-slate-400 mt-1">Overview of the latest customer purchases in your store.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/40 text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-700">
                    <tr>
                        <th class="px-6 py-4"># Order ID</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Total Price</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    <tr class="hover:bg-slate-700/20 transition-colors">
                        <td class="px-6 py-4 font-mono text-amber-500">#1042</td>
                        <td class="px-6 py-4 font-medium text-white">Ahmet Yilmaz</td>
                        <td class="px-6 py-4 font-bold">$18.00</td>
                        <td class="px-6 py-4"><span class="bg-emerald-500/10 text-emerald-400 text-xs px-2.5 py-1 rounded-full border border-emerald-500/20 font-semibold">Delivered</span></td>
                    </tr>
                    <tr class="hover:bg-slate-700/20 transition-colors">
                        <td class="px-6 py-4 font-mono text-amber-500">#1041</td>
                        <td class="px-6 py-4 font-medium text-white">Mehmet Demir</td>
                        <td class="px-6 py-4 font-bold">$10.00</td>
                        <td class="px-6 py-4"><span class="bg-amber-500/10 text-amber-400 text-xs px-2.5 py-1 rounded-full border border-amber-500/20 font-semibold">Pending</span></td>
                    </tr>
                    <tr class="hover:bg-slate-700/20 transition-colors">
                        <td class="px-6 py-4 font-mono text-amber-500">#1040</td>
                        <td class="px-6 py-4 font-medium text-white">Ayse Kaya</td>
                        <td class="px-6 py-4 font-bold">$12.50</td>
                        <td class="px-6 py-4"><span class="bg-blue-500/10 text-blue-400 text-xs px-2.5 py-1 rounded-full border border-blue-500/20 font-semibold">Shipped</span></td>
                    </tr>
                    <tr class="hover:bg-slate-700/20 transition-colors">
                        <td class="px-6 py-4 font-mono text-amber-500">#1039</td>
                        <td class="px-6 py-4 font-medium text-white">Fatma Celik</td>
                        <td class="px-6 py-4 font-bold">$5.00</td>
                        <td class="px-6 py-4"><span class="bg-rose-500/10 text-rose-400 text-xs px-2.5 py-1 rounded-full border border-rose-500/20 font-semibold">Canceled</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection