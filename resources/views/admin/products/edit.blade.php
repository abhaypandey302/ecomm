@extends('layouts.admin')

@section('title', 'Edit Product - Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Edit Product</h3>
        <p class="text-sm text-slate-500">{{ $product->name }}</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Products
    </a>
</div>

<div class="glass-card rounded-2xl p-6 md:p-8 shadow-soft border-slate-200/50">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Product Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('name') border-red-300 @enderror">
                @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="category_id" class="block text-sm font-medium text-slate-700 mb-1.5">Category <span class="text-red-400">*</span></label>
                <select name="category_id" id="category_id" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('category_id') border-red-300 @enderror">
                    <option value="">Select category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="price" class="block text-sm font-medium text-slate-700 mb-1.5">Price <span class="text-red-400">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium">$</span>
                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                        class="w-full pl-8 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('price') border-red-300 @enderror">
                </div>
                @error('price') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="stock" class="block text-sm font-medium text-slate-700 mb-1.5">Stock <span class="text-red-400">*</span></label>
                <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('stock') border-red-300 @enderror">
                @error('stock') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="image" class="block text-sm font-medium text-slate-700 mb-1.5">Image</label>
                @if($product->image)
                    <div class="flex items-center gap-3 mb-2 p-2 rounded-xl bg-slate-50 border border-slate-100">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover">
                        <span class="text-xs text-slate-400">Current image</span>
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all cursor-pointer @error('image') border-red-300 @enderror">
                <p class="text-xs text-slate-400 mt-1">Upload new image to replace. Max 2MB.</p>
                @error('image') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                <label class="inline-flex items-center gap-2.5 cursor-pointer p-3 rounded-xl border border-slate-200 hover:border-emerald-300 transition-all has-checked:border-emerald-500 has-checked:bg-emerald-50/50">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-emerald-500 focus:ring-emerald-400/20">
                    <span class="text-sm text-slate-600">Active</span>
                </label>
            </div>
            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">Description</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white/50 text-sm text-slate-900 outline-none transition-all duration-200 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 @error('description') border-red-300 @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white text-sm font-semibold rounded-xl transition-all duration-200 btn-premium shadow-glow cursor-pointer">
                    <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Update Product
                </button>
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition-all duration-200">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
