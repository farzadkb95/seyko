<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class SitemapController extends Controller
{
    public function index()
    {
        return response()->view('sitemap', [
            'categories' => Category::active()->get(['slug', 'updated_at']),
            'products' => Product::active()->get(['slug', 'updated_at']),
        ])->header('Content-Type', 'application/xml');
    }
}
