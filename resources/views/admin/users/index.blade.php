@extends('layouts.admin')

@section('title', 'Users - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Users</h3>
        <p class="text-sm text-slate-500">Manage registered users</p>
    </div>
</div>

<div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
    <div class="p-5 border-b border-slate-100 bg-slate-50/50">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-slate-500 mb-1">Search</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 placeholder-slate-400 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="Search by name or email...">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200 cursor-pointer">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">Clear</a>
                @endif
            </div>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">User</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden sm:table-cell">Email</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Role</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden md:table-cell">Joined</th>
                    <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shrink-0">
                                <span class="text-xs font-bold text-white">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                            <span class="font-medium text-slate-800">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 text-slate-500 hidden sm:table-cell">{{ $user->email }}</td>
                    <td class="py-3 px-4">
                        @if($user->isAdmin())
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 border border-rose-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Admin
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-semibold text-slate-500 bg-slate-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                User
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-slate-500 text-xs hidden md:table-cell">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="py-3 px-4 text-right">
                        <div class="flex items-center gap-2 justify-end">
                            <span class="text-xs text-slate-400">{{ $user->orders_count ?? 0 }} orders</span>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.toggle-role', $user) }}" onsubmit="return confirm('Toggle role for {{ $user->name }}?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="p-1.5 text-xs font-medium rounded-lg transition-all duration-200 cursor-pointer {{ $user->isAdmin() ? 'text-slate-500 bg-slate-100 hover:bg-slate-200 hover:text-slate-700' : 'text-rose-600 bg-rose-50 hover:bg-rose-100 hover:text-rose-700' }}" title="{{ $user->isAdmin() ? 'Demote to User' : 'Promote to Admin' }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-sm text-slate-400">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($users, 'links'))
    <div class="px-4 py-3 border-t border-slate-100">{{ $users->links() }}</div>
    @endif
</div>
@endsection
