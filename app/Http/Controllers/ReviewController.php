<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['nullable', 'string', 'max:1000'],
        ]);

        // One review per customer; editing it sends it back for approval
        $product->reviews()->updateOrCreate(['user_id' => $request->user()->id], $data + ['is_approved' => false]);

        return back()->with('success', 'ممنون! نظرت بعد از تأیید نمایش داده می‌شود.');
    }
}
