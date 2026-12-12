<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('front.account.wishlist', [
            'products' => $request->user()->wishlist()->active()->latest('wishlists.created_at')->paginate(12),
        ]);
    }

    public function toggle(Request $request, Product $product)
    {
        $result = $request->user()->wishlist()->toggle($product->id);

        return back()->with('success', $result['attached']
            ? '«'.$product->name.'» به علاقه‌مندی‌ها اضافه شد.'
            : '«'.$product->name.'» از علاقه‌مندی‌ها حذف شد.');
    }
}
