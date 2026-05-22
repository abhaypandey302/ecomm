@extends('layouts.admin')

@section('title', 'Categories - Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Categories</h3>
        <p class="text-sm text-slate-500">Organize your products</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        Add Category
    </a>
</div>

<div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
    <div class="p-5 border-b border-slate-100 bg-slate-50/50">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-slate-500 mb-1">Search</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 placeholder-slate-400 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="Search categories...">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200 cursor-pointer">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">Clear</a>
                @endif
            </div>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Name</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden sm:table-cell">Slug</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Products</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden md:table-cell">Created</th>
                    <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $category)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center shrink-0">
                                <span class="text-xs font-bold text-white">{{ substr($category->name, 0, 1) }}</span>
                            </div>
                            <span class="font-medium text-slate-800">{{ $category->name }}</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 hidden sm:table-cell"><code class="text-xs text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded">{{ $category->slug }}</code></td>
                    <td class="py-3 px-4">
                        <span class="inline-flex px-2 py-0.5 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100">{{ $category->products_count }}</span>
                    </td>
                    <td class="py-3 px-4 text-slate-500 text-xs hidden md:table-cell">{{ $category->created_at->format('M d, Y') }}</td>
                    <td class="py-3 px-4 text-right">
                        <div class="flex items-center gap-1.5 justify-end">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all cursor-pointer" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-sm text-slate-400">No categories found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($categories, 'links'))
    <div class="px-4 py-3 border-t border-slate-100">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
