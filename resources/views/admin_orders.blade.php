@extends('admin')

@section('admin_content')
    <div class="space-y-8">
        
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- 📊 ORDERS MANAGEMENT TABLE -->
        <div class="bg-slate-800 border border-slate-700 rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-slate-700">
                <h3 class="text-lg font-bold text-white">Incoming Customer Orders</h3>
                <p class="text-xs text-slate-400 mt-1">Manage and update live orders from your digital game store.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-900/40 text-xs font-bold uppercase text-slate-400 border-b border-slate-700">
                        <tr>
                            <th class="px-6 py-4">Order ID</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Total Price</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @forelse($orders as $order)
                            <tr class="hover:bg-slate-700/10 transition-colors">
                                <td class="px-6 py-4 font-mono text-amber-500 font-bold">#ORD-{{ $order->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-white">{{ $order->user->name ?? 'Unknown User' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $order->user->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 font-black text-slate-200">
                                    {{ number_format($order->total_price, 2, ',', '.') }} TL
                                </td>
                                <td class="px-6 py-4">
                                    @if($order->status === 'Pending')
                                        <span class="bg-amber-500/10 border border-amber-500/30 text-amber-400 px-3 py-1 rounded-full text-xs font-bold uppercase">Pending</span>
                                    @elseif($order->status === 'Completed')
                                        <span class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-3 py-1 rounded-full text-xs font-bold uppercase">Delivered</span>
                                    @else
                                        <span class="bg-rose-500/10 border border-rose-500/30 text-rose-400 px-3 py-1 rounded-full text-xs font-bold uppercase">{{ $order->status }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.order.status', $order->id) }}" method="POST" class="inline-flex items-center gap-2">
                                        @csrf
                                        <select name="status" class="bg-slate-900 border border-slate-700 text-slate-300 text-xs rounded-lg p-1.5 focus:outline-none focus:border-amber-500">
                                            <option value="Pending" {{ $order->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="Completed" {{ $order->status === 'Completed' ? 'selected' : '' }}>Delivered</option>
                                            <option value="Canceled" {{ $order->status === 'Canceled' ? 'selected' : '' }}>Canceled</option>
                                        </select>
                                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-2.5 py-1.5 rounded-lg text-xs uppercase cursor-pointer">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                    <span class="text-3xl block mb-2">📦</span>
                                    Henüz verilmiş bir sipariş bulunmuyor reis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection