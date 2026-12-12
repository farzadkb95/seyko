<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

/** Live suggestions under the header search box. */
class SearchController extends Controller
{
    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q'));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }
        $user = $request->user();

        return response()->json(
            Product::active()->where('name', 'like', '%'.$q.'%')->orderByDesc('stock')->take(6)->get()
                ->map(fn (Product $p) => [
                    'name' => $p->name,
                    'url' => route('shop.show', $p->slug),
                    'image' => $p->imageUrl(),
                    'price' => $p->inStock() ? toman($p->priceFor($user)) : 'ناموجود',
                ])
        );
    }
}
