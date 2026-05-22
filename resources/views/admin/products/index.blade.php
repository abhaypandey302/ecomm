@extends('layouts.admin')

@section('title', 'Products - Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Products</h3>
        <p class="text-sm text-slate-500">Manage your product catalog</p>
    </div>
    <div class="flex items-center gap-3">
        <form id="bulk-delete-form" method="POST" action="{{ route('admin.products.bulk-destroy') }}" onsubmit="return confirm('Delete selected products?')" class="hidden">
            @csrf @method('DELETE')
            <input type="hidden" name="ids" id="bulk-ids" value="">
            <button type="submit" id="bulk-delete-btn" class="px-4 py-2.5 text-sm font-medium text-red-600 bg-red-50 border border-red-200 hover:bg-red-100 rounded-xl transition-all duration-200 cursor-pointer">
                Delete Selected
            </button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Add Product
        </a>
    </div>
</div>

<div class="glass-card rounded-2xl overflow-hidden shadow-soft border-slate-200/50">
    <div class="p-5 border-b border-slate-100 bg-slate-50/50">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-slate-500 mb-1">Search</label>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 placeholder-slate-400 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20" placeholder="Search products...">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200 cursor-pointer">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">Clear</a>
                @endif
            </div>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="w-10 py-3.5 px-4">
                        <input type="checkbox" id="select-all" class="rounded border-slate-300 text-emerald-500 focus:ring-emerald-400 cursor-pointer">
                    </th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Product</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden md:table-cell">Category</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600">Price</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden sm:table-cell">Stock</th>
                    <th class="text-left py-3.5 px-4 font-semibold text-slate-600 hidden lg:table-cell">Status</th>
                    <th class="text-right py-3.5 px-4 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $product)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3 px-4">
                        <input type="checkbox" class="product-checkbox rounded border-slate-300 text-emerald-500 focus:ring-emerald-400 cursor-pointer" value="{{ $product->id }}">
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-3">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-10 h-10 rounded-lg object-cover shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-slate-800">{{ $product->name }}</p>
                                <p class="text-xs text-slate-400 md:hidden">{{ $product->category->name ?? 'Uncategorized' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4 text-slate-500 hidden md:table-cell">{{ $product->category->name ?? 'Uncategorized' }}</td>
                    <td class="py-3 px-4 font-semibold text-slate-800">${{ number_format($product->price, 2) }}</td>
                    <td class="py-3 px-4 hidden sm:table-cell">
                        @if($product->stock > 10)
                            <span class="text-emerald-600 font-medium">{{ $product->stock }}</span>
                        @elseif($product->stock > 0)
                            <span class="text-yellow-600 font-medium">{{ $product->stock }}</span>
                        @else
                            <span class="text-red-500 font-medium">Out</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 hidden lg:table-cell">
                        @if($product->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-xs font-semibold text-slate-500 bg-slate-100 border border-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Inactive
                            </span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-right">
                        <div class="flex items-center gap-1.5 justify-end">
                            <a href="{{ route('admin.products.edit', $product) }}" class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Are you sure?')">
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
                    <td colspan="6" class="text-center py-8 text-sm text-slate-400">No products found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(method_exists($products, 'links'))
    <div class="px-4 py-3 border-t border-slate-100">{{ $products->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const bulkForm = document.getElementById('bulk-delete-form');
    const bulkIds = document.getElementById('bulk-ids');
    const bulkBtn = document.getElementById('bulk-delete-btn');

    selectAll?.addEventListener('change', function () {
        checkboxes.forEach(cb => cb.checked = this.checked);
        toggleBulkForm();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', toggleBulkForm);
    });

    function toggleBulkForm() {
        const checked = [...checkboxes].filter(cb => cb.checked);
        if (checked.length > 0) {
            bulkForm.classList.remove('hidden');
            bulkIds.value = checked.map(cb => cb.value).join(',');
            bulkBtn.textContent = 'Delete Selected (' + checked.length + ')';
        } else {
            bulkForm.classList.add('hidden');
        }
    }
</script>
@endpush
