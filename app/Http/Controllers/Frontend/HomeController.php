<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();

        $featuredProducts = Product::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $trendingProducts = Product::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('is_active', true)
            ->withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(8)
            ->get();

        $testimonials = \App\Models\Review::with('user', 'product')
            ->where('rating', '>=', 4)
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.home', compact('categories', 'featuredProducts', 'trendingProducts', 'testimonials'));
    }
}
