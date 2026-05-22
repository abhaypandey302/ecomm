@extends('layouts.admin')

@section('title', 'Add Category - Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Add Category</h3>
        <p class="text-sm text-slate-500">Create a new product category</p>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Categories
    </a>
</div>

<div class="glass-card rounded-2xl p-6 md:p-8 shadow-soft border-slate-200/50">
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Category Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('name') border-red-300 @enderror"
                    placeholder="Category name">
                @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="slug" class="block text-sm font-medium text-slate-700 mb-1.5">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('slug') border-red-300 @enderror"
                    placeholder="auto-generated if empty">
                <p class="text-xs text-slate-400 mt-1">Leave empty to auto-generate from name.</p>
                @error('slug') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Description</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 placeholder-slate-400 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('description') border-red-300 @enderror"
                    placeholder="Category description">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                    <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">Cancel</a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.getElementById('name').addEventListener('input', function() {
        const slugField = document.getElementById('slug');
        if (!slugField.dataset.manual) {
            slugField.value = this.value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').trim();
        }
    });
    document.getElementById('slug').addEventListener('input', function() { this.dataset.manual = true; });
</script>
@endpush
@endsection
