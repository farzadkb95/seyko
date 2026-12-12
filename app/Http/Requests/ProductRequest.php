<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    // Accept "۱۲٬۰۰۰" as well as "12000"
    protected function prepareForValidation(): void
    {
        $numeric = ['price', 'sale_price', 'wholesale_price', 'min_wholesale_qty', 'stock'];
        $this->merge(collect($numeric)->mapWithKeys(fn ($f) => [$f => fa_to_en($this->input($f))])->all());

        // Same for variant rows and wholesale tier rows (and drop completely empty rows)
        $variants = collect($this->input('variants', []))->map(fn ($v) => array_merge($v, [
            'extra_price' => fa_to_en($v['extra_price'] ?? null) ?? 0,
            'stock' => fa_to_en($v['stock'] ?? null) ?? 0,
        ]))->filter(fn ($v) => filled($v['name'] ?? null))->all();
        $tiers = collect($this->input('tiers', []))->map(fn ($t) => [
            'min_qty' => fa_to_en($t['min_qty'] ?? null),
            'unit_price' => fa_to_en($t['unit_price'] ?? null),
        ])->filter(fn ($t) => filled($t['min_qty']) || filled($t['unit_price']))->values()->all();
        $this->merge(['variants' => $variants, 'tiers' => $tiers]);
    }

    public function rules(): array
    {
        $id = $this->route('product')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($id)],
            'category_id' => ['nullable', 'exists:categories,id'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'sale_price' => ['nullable', 'integer', 'min:0', 'lt:price'],
            'wholesale_price' => ['nullable', 'integer', 'min:0'],
            'min_wholesale_qty' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gallery' => ['nullable', 'array', 'max:8'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'variants' => ['nullable', 'array', 'max:40'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.name' => ['required', 'string', 'max:100'],
            'variants.*.color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'variants.*.sku' => ['nullable', 'string', 'max:50'],
            'variants.*.extra_price' => ['nullable', 'integer', 'min:0'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
            'variants.*.is_active' => ['nullable', 'boolean'],
            'variants.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tiers' => ['nullable', 'array', 'max:10'],
            'tiers.*.min_qty' => ['required', 'integer', 'min:2', 'distinct'],
            'tiers.*.unit_price' => ['required', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ];
    }
}
