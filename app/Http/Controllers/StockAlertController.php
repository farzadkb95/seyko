<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StockAlertController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->merge(['mobile' => fa_to_en($request->mobile)]);
        $data = $request->validate(['mobile' => ['required', 'regex:/^09\d{9}$/']]);

        $product->stockAlerts()->updateOrCreate(['mobile' => $data['mobile']], ['notified_at' => null]);

        return back()->with('success', 'وقتی «'.$product->name.'» موجود شد، پیامک می‌گیری.');
    }
}
