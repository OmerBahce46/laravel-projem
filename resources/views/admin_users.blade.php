@extends('admin')

@section('admin_content')
    <div class="space-y-8">
        
        <!-- 📊 USERS MANAGEMENT TABLE -->
        <div class="bg-slate-800 border border-slate-700 rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-slate-700">
                <h3 class="text-lg font-bold text-white">Registered System Users</h3>
                <p class="text-xs text-slate-400 mt-1">Overview of registered customers and administrators in your store.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-900/40 text-xs font-bold uppercase text-slate-400 border-b border-slate-700">
                        <tr>
                            <th class="px-6 py-4">User ID</th>
                            <th class="px-6 py-4">Full Name</th>
                            <th class="px-6 py-4">Email Address</th>
                            <th class="px-6 py-4">Role / Rank</th>
                            <th class="px-6 py-4 text-right">Registration Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        @foreach($users as $user)
                            <tr class="hover:bg-slate-700/10 transition-colors">
                                <td class="px-6 py-4 font-mono text-slate-500">#USR-{{ $user->id }}</td>
                                <td class="px-6 py-4 font-bold text-white">
                                    {{ $user->name }}
                                </td>
                                <td class="px-6 py-4 text-slate-300">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->email === 'admin@test.com')
                                        <span class="bg-amber-500/10 border border-amber-500/30 text-amber-400 px-2.5 py-1 rounded-lg text-xs font-black uppercase tracking-wide">
                                            👑 Administrator
                                        </span>
                                    @else
                                        <span class="bg-slate-900 border border-slate-700 text-slate-400 px-2.5 py-1 rounded-lg text-xs font-medium">
                                            👤 Customer
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right text-slate-400 font-mono text-xs">
                                    {{ $user->created_at ? $user->created_at->format('d.m.Y H:i') : 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection