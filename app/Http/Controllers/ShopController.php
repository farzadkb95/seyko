<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::active()->whereNull('parent_id')->with('children')->orderBy('sort')->get();
        $current = $request->filled('category')
            ? Category::active()->with('children')->where('slug', $request->category)->first()
            : null;

        $query = Product::active()
            // a parent category also shows its sub-categories' products
            ->when($current, fn ($q) => $q->whereIn('category_id', $current->children->pluck('id')->push($current->id)))
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', '%'.$s.'%'))
            ->when($request->boolean('available'), fn ($q) => $q->where('stock', '>', 0));

        match ($request->sort) {
            'cheap' => $query->orderByRaw('COALESCE(sale_price, price) asc'),
            'expensive' => $query->orderByRaw('COALESCE(sale_price, price) desc'),
            default => $query->latest(),
        };

        return view('front.shop.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => $categories,
            'current' => $current,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('images', 'category', 'approvedReviews.user:id,name', 'priceTiers', 'variants')
            ->loadAvg(['reviews as rating_avg' => fn ($q) => $q->where('is_approved', true)], 'rating');

        // Recently viewed (session, newest first, max 8)
        $recentIds = array_values(array_diff(session('recently_viewed', []), [$product->id]));
        session(['recently_viewed' => array_slice(array_merge([$product->id], $recentIds), 0, 8)]);
        $recent = $recentIds ? Product::active()->whereIn('id', $recentIds)->get()
            ->sortBy(fn ($p) => array_search($p->id, $recentIds))->take(4)->values() : collect();

        $related = Product::active()->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)->inRandomOrder()->take(4)->get();

        return view('front.shop.show', compact('product', 'related', 'recent'));
    }
}
