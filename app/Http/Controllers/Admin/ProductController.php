<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ShopNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")->orWhere('sku', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->stock === 'low', fn ($q) => $q->where('stock', '<=', 5))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'min_wholesale_qty' => 1, 'stock' => 0]),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($this->payload($request));
        $this->syncOptions($request, $product);
        $this->saveGallery($request, $product);

        return redirect()->route('admin.products.edit', $product)->with('success', 'محصول ساخته شد.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product->load('images', 'variants', 'priceTiers'),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(ProductRequest $request, Product $product, ShopNotifier $notifier)
    {
        $wasOutOfStock = $product->stock < 1;
        $product->update($this->payload($request, $product));
        $this->syncOptions($request, $product); // variants first: they decide the real stock
        if ($wasOutOfStock && $product->stock > 0 && $product->is_active) {
            $notifier->backInStock($product); // "tell me when it's back" SMS
        }
        $this->saveGallery($request, $product);

        return back()->with('success', 'تغییرات محصول ذخیره شد.');
    }

    public function destroy(Product $product)
    {
        // Order history keeps product_name, so deleting is safe
        Storage::disk('public')->delete(array_filter([$product->image, ...$product->images->pluck('path')]));
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'محصول حذف شد.');
    }

    public function destroyImage(ProductImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return back()->with('success', 'تصویر حذف شد.');
    }

    private function payload(ProductRequest $request, ?Product $product = null): array
    {
        $data = $request->safe()->except(['image', 'gallery', 'variants', 'tiers']);
        $data['slug'] = unique_slug(Product::class, ($data['slug'] ?? null) ?: $data['name'], $product?->id);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($product?->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        return $data;
    }

    /** Variants (update / create / delete removed rows) + wholesale tiers, then recalc stock. */
    private function syncOptions(ProductRequest $request, Product $product): void
    {
        $keep = [];
        foreach ($request->validated('variants') ?? [] as $i => $row) {
            $attrs = [
                'name' => $row['name'], 'color' => $row['color'] ?? null, 'sku' => $row['sku'] ?? null,
                'extra_price' => (int) ($row['extra_price'] ?? 0), 'stock' => (int) $row['stock'],
                'is_active' => ! empty($row['is_active']), 'sort' => count($keep),
            ];
            $variant = ! empty($row['id']) ? $product->variants()->find($row['id']) : null;
            if ($file = $request->file("variants.{$i}.image")) {
                if ($variant?->image) {
                    Storage::disk('public')->delete($variant->image);
                }
                $attrs['image'] = $file->store('products/variants', 'public');
            }
            $variant ? $variant->update($attrs) : $variant = $product->variants()->create($attrs);
            $keep[] = $variant->id;
        }
        $product->variants()->whereNotIn('id', $keep)->get()->each(function ($v) {
            if ($v->image) {
                Storage::disk('public')->delete($v->image);
            }
            $v->delete();
        });

        $product->priceTiers()->delete();
        foreach ($request->validated('tiers') ?? [] as $tier) {
            $product->priceTiers()->create(['min_qty' => (int) $tier['min_qty'], 'unit_price' => (int) $tier['unit_price']]);
        }

        $product->syncStockFromVariants();
    }

    private function saveGallery(ProductRequest $request, Product $product): void
    {
        $sort = (int) $product->images()->max('sort');
        foreach ($request->file('gallery', []) as $file) {
            $product->images()->create(['path' => $file->store('products/gallery', 'public'), 'sort' => ++$sort]);
        }
    }
}
