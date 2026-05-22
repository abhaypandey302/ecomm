<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true)->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->having('products_count', '>', 0)->get();

        return view('frontend.products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'approvedReviews.user', 'approvedReviews' => function ($q) {
            $q->latest()->take(10);
        }])->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        $avgRating = $product->approvedReviews->avg('rating');
        $reviewCount = $product->approvedReviews->count();

        return view('frontend.products.show', compact('product', 'relatedProducts', 'avgRating', 'reviewCount'));
    }
}
