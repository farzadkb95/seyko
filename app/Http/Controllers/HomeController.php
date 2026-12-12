<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        return view('front.home', [
            'banners' => Banner::where('is_active', true)->orderBy('sort')->get(),
            'categories' => Category::active()->whereNull('parent_id')->orderBy('sort')->take(8)->get(),
            'featured' => Product::active()->where('is_featured', true)->latest()->take(8)->get(),
            'latest' => Product::active()->latest()->take(8)->get(),
        ]);
    }
}
