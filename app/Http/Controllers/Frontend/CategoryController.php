<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('activeProducts')
            ->having('active_products_count', '>', 0)
            ->get();

        return view('frontend.categories.index', compact('categories'));
    }
}
