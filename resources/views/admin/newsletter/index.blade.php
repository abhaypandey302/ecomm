@extends('layouts.admin')

@section('title', 'Newsletter Subscribers - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Newsletter Subscribers</h3>
        <p class="text-sm text-slate-500">{{ $activeCount }} active · {{ $totalCount }} total</p>
    </div>
    <a href="{{ route('admin.newsletter.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 rounded-xl transition-all duration-200 btn-premium shadow-glow">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        Send Newsletter
    </a>
</div>

<div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Email</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden sm:table-cell">Name</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden md:table-cell">Subscribed</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Status</th>
                    <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($subscribers as $subscriber)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3 px-4 font-medium text-slate-800">{{ $subscriber->email }}</td>
                    <td class="py-3 px-4 text-slate-600 hidden sm:table-cell">{{ $subscriber->name ?? '—' }}</td>
                    <td class="py-3 px-4 text-slate-500 text-xs hidden md:table-cell">{{ $subscriber->created_at->format('M d, Y') }}</td>
                    <td class="py-3 px-4">
                        @if($subscriber->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200">Active</span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-semibold text-slate-500 bg-slate-100 border border-slate-200">Unsubscribed</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-right">
                        <form action="{{ route('admin.newsletter.destroy', $subscriber) }}" method="POST" onsubmit="return confirm('Remove this subscriber?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors cursor-pointer">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Remove
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-sm text-slate-400">No subscribers yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($subscribers, 'links'))
    <div class="px-4 py-3 border-t border-slate-100">{{ $subscribers->links() }}</div>
    @endif
</div>
@endsection
