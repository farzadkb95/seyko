<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMethod;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DeliveryMethodController extends Controller
{
    public function index()
    {
        return view('admin.delivery.index', ['methods' => DeliveryMethod::orderBy('sort')->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        DeliveryMethod::create($this->validated($request));

        return back()->with('success', 'روش ارسال اضافه شد.');
    }

    public function update(Request $request, DeliveryMethod $deliveryMethod)
    {
        $deliveryMethod->update($this->validated($request));

        return back()->with('success', 'روش ارسال ذخیره شد.');
    }

    public function destroy(DeliveryMethod $deliveryMethod)
    {
        $deliveryMethod->delete(); // Old orders retain delivery_method_name as a snapshot.

        return back()->with('success', 'روش ارسال حذف شد.');
    }

    private function validated(Request $request): array
    {
        $rates = $request->input('province_prices', []);
        if (! is_array($rates) || array_diff(array_keys($rates), config('iran.provinces', [])) !== []) {
            throw ValidationException::withMessages(['province_prices' => 'نرخ هر استان باید برای یک استان معتبر ثبت شود.']);
        }
        $rates = collect($rates)->mapWithKeys(fn ($amount, $province) => [$province => fa_to_en((string) $amount)])
            ->reject(fn ($amount) => trim((string) $amount) === '')->all();

        $request->merge([
            'base_price' => fa_to_en($request->input('base_price')),
            'free_over' => fa_to_en($request->input('free_over')),
            'sort' => fa_to_en($request->input('sort', 0)),
            'is_active' => $request->boolean('is_active'),
            'province_prices' => $rates,
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'base_price' => ['required', 'integer', 'min:0', 'max:100000000000'],
            'province_prices' => ['nullable', 'array'],
            'province_prices.*' => ['required', 'integer', 'min:0', 'max:100000000000'],
            'free_over' => ['nullable', 'integer', 'min:0', 'max:100000000000'],
            'estimated_days' => ['nullable', 'string', 'max:60'],
            'sort' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
