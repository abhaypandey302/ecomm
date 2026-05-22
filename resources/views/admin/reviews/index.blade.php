@extends('layouts.admin')

@section('title', 'Reviews - Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Product Reviews</h3>
        <p class="text-sm text-slate-500">Manage customer reviews</p>
    </div>
</div>

<div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Product</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden sm:table-cell">Customer</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Rating</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden md:table-cell">Comment</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Status</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden lg:table-cell">Date</th>
                    <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($reviews as $review)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-3">
                            @if($review->product->image)
                                <img src="{{ asset('storage/' . $review->product->image) }}" alt="{{ $review->product->name }}" class="w-10 h-10 rounded-lg object-cover shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            <span class="font-medium text-slate-800 line-clamp-1">{{ $review->product->name }}</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 hidden sm:table-cell">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shrink-0">
                                <span class="text-[9px] font-bold text-white">{{ substr($review->user->name, 0, 1) }}</span>
                            </div>
                            <span class="text-slate-600">{{ $review->user->name }}</span>
                        </div>
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </td>
                    <td class="py-3 px-4 text-slate-500 text-xs max-w-[200px] hidden md:table-cell">
                        <span class="line-clamp-2">{{ $review->comment ?? '—' }}</span>
                    </td>
                    <td class="py-3 px-4">
                        @if($review->is_approved)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Approved
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-semibold text-yellow-700 bg-yellow-50 border border-yellow-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span>
                                Pending
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-xs text-slate-500 hidden lg:table-cell">{{ $review->created_at->format('M d, Y') }}</td>
                    <td class="py-3 px-4 text-right">
                        <div class="flex items-center gap-1.5 justify-end">
                            @if(!$review->is_approved)
                                <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-2 text-emerald-500 hover:bg-emerald-50 rounded-lg transition-all" title="Approve">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.reviews.reject', $review) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition-all" title="Reject">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-red-400 hover:bg-red-50 rounded-lg transition-all cursor-pointer" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-sm text-slate-400">No reviews found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($reviews, 'links'))
    <div class="px-4 py-3 border-t border-slate-100">{{ $reviews->links() }}</div>
    @endif
</div>
@endsection
