<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['status' => ['nullable', 'in:ordered,partially_received,received,cancelled']]);
        $orders = PurchaseOrder::with('supplier', 'items:id,purchase_order_id,quantity,unit_cost')->withCount('items')
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.purchases.index', ['orders' => $orders]);
    }

    public function create()
    {
        return view('admin.purchases.create', [
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
            'products' => Product::active()->with('variants')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'ordered_at' => ['nullable', 'date_format:Y-m-d'],
            'note' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.unit_cost' => ['required', 'integer', 'min:0', 'max:100000000000'],
        ]);

        $products = Product::with('variants')->whereIn('id', collect($data['items'])->pluck('product_id'))->get()->keyBy('id');
        foreach ($data['items'] as $index => $line) {
            $product = $products[$line['product_id']];
            $variant = ! empty($line['variant_id']) ? $product->variants->firstWhere('id', (int) $line['variant_id']) : null;
            if ($product->has_variants && ! $variant) {
                throw ValidationException::withMessages(["items.{$index}.variant_id" => 'برای این محصول، انتخاب تنوع الزامی است.']);
            }
            if (! $product->has_variants && ! empty($line['variant_id'])) {
                throw ValidationException::withMessages(["items.{$index}.variant_id" => 'این محصول تنوع ندارد.']);
            }
        }

        $purchaseOrder = DB::transaction(function () use ($data) {
            $order = PurchaseOrder::create([
                'number' => PurchaseOrder::generateNumber(),
                'supplier_id' => $data['supplier_id'],
                'status' => 'ordered',
                'ordered_at' => $data['ordered_at'] ?? today(),
                'note' => $data['note'] ?? null,
            ]);
            foreach ($data['items'] as $line) {
                $order->items()->create([
                    'product_id' => $line['product_id'],
                    'variant_id' => $line['variant_id'] ?? null,
                    'quantity' => $line['quantity'],
                    'unit_cost' => $line['unit_cost'],
                ]);
            }

            return $order;
        });

        return redirect()->route('admin.purchases.show', $purchaseOrder)->with('success', 'سفارش خرید ثبت شد؛ موجودی پس از دریافت کالا افزایش می‌یابد.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        return view('admin.purchases.show', ['purchaseOrder' => $purchaseOrder->load('supplier', 'items.product', 'items.variant')]);
    }

    public function receive(Request $request, PurchaseOrder $purchaseOrder)
    {
        abort_if(in_array($purchaseOrder->status, ['received', 'cancelled'], true), 422, 'این سفارش خرید دیگر قابل دریافت نیست.');
        $purchaseOrder->load('items');
        $rules = ['received' => ['required', 'array']];
        $itemIds = $purchaseOrder->items->modelKeys();
        foreach ($purchaseOrder->items as $item) {
            $remaining = $item->quantity - $item->received_quantity;
            $rules['received.'.$item->id] = ['nullable', 'integer', 'min:0', 'max:'.$remaining];
        }
        $data = $request->validate($rules);
        $unknownIds = array_diff(array_map('intval', array_keys($data['received'])), $itemIds);
        if ($unknownIds !== []) {
            throw ValidationException::withMessages(['received' => 'ردیف نامعتبر در فرم دریافت کالا وجود دارد.']);
        }

        DB::transaction(function () use ($data, $purchaseOrder) {
            $lockedOrder = PurchaseOrder::whereKey($purchaseOrder->id)->lockForUpdate()->firstOrFail();
            abort_if(in_array($lockedOrder->status, ['received', 'cancelled'], true), 422, 'وضعیت سفارش تغییر کرده است.');
            $items = PurchaseOrderItem::where('purchase_order_id', $lockedOrder->id)->lockForUpdate()->get();

            foreach ($items as $item) {
                $receivedNow = (int) ($data['received'][$item->id] ?? 0);
                $remaining = $item->quantity - $item->received_quantity;
                if ($receivedNow < 0 || $receivedNow > $remaining) {
                    throw ValidationException::withMessages(['received' => 'مقدار دریافت‌شده از مقدار باقی‌مانده بیشتر است. صفحه را تازه‌سازی کنید.']);
                }
                if ($receivedNow === 0) {
                    continue;
                }

                $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                if ($item->variant_id) {
                    $variant = ProductVariant::whereKey($item->variant_id)->where('product_id', $product->id)->lockForUpdate()->firstOrFail();
                    $variant->increment('stock', $receivedNow);
                    $product->syncStockFromVariants();
                } else {
                    $product->increment('stock', $receivedNow);
                }
                $item->increment('received_quantity', $receivedNow);
            }

            $items->each->refresh();
            $allReceived = $items->every(fn ($item) => $item->received_quantity >= $item->quantity);
            $anyReceived = $items->contains(fn ($item) => $item->received_quantity > 0);
            $lockedOrder->update([
                'status' => $allReceived ? 'received' : ($anyReceived ? 'partially_received' : 'ordered'),
                'received_at' => $allReceived ? now() : null,
            ]);
        });

        return back()->with('success', 'موجودی اقلام دریافت‌شده به محصولات اضافه شد.');
    }

    public function cancel(PurchaseOrder $purchaseOrder)
    {
        DB::transaction(function () use ($purchaseOrder) {
            $order = PurchaseOrder::whereKey($purchaseOrder->id)->lockForUpdate()->firstOrFail();
            abort_if(in_array($order->status, ['received', 'cancelled'], true), 422, 'این سفارش خرید دیگر قابل لغو نیست.');
            $order->update(['status' => 'cancelled']); // Previously received units remain in inventory.
        });

        return back()->with('success', 'سفارش خرید لغو شد؛ کالاهای دریافت‌شده در موجودی باقی ماندند.');
    }
}
