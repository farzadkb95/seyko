<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Session cart: ['{productId}-{variantId}' => qty]  (variantId 0 = no variant).
 * Old carts saved as [productId => qty] still load. Prices are NEVER stored in the
 * session — they're recalculated from the DB for the current user (retail, wholesale,
 * wholesale tier for the total quantity of that product, plus the variant's extra price).
 */
class CartService
{
    private const KEY = 'cart';

    public static function lineKey(int $productId, ?int $variantId = null): string
    {
        return $productId.'-'.($variantId ?: 0);
    }

    public function raw(): array
    {
        return session(self::KEY, []);
    }

    public function add(Product $product, int $qty, ?ProductVariant $variant = null): void
    {
        $cart = $this->raw();
        $key = self::lineKey($product->id, $variant?->id);
        // migrate an old-format line for the same product
        if (! $variant && isset($cart[$product->id])) {
            $qty += $cart[$product->id];
            unset($cart[$product->id]);
        }
        $cart[$key] = ($cart[$key] ?? 0) + $qty;
        session([self::KEY => $cart]);
    }

    public function update(string|int $key, int $qty): void
    {
        $cart = $this->raw();
        if ($qty <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key] = $qty;
        }
        session([self::KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget([self::KEY, 'coupon']);
    }

    /** Restore the server-saved cart after an opted-in customer opens a reminder link. */
    public function restore(array $items): void
    {
        session([self::KEY => $items]);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function items(?User $user): Collection
    {
        $raw = $this->raw();
        if (! $raw) {
            return collect();
        }

        $parsed = [];
        foreach ($raw as $key => $qty) {
            [$pid, $vid] = array_pad(explode('-', (string) $key), 2, 0);
            $parsed[(string) $key] = [(int) $pid, (int) $vid, (int) $qty];
        }
        $products = Product::active()->with(['priceTiers', 'variants'])
            ->whereIn('id', array_unique(array_column($parsed, 0)))->get()->keyBy('id');

        // 1) valid lines, capped by the right stock (variant or product)
        $lines = collect();
        foreach ($parsed as $key => [$pid, $vid, $qty]) {
            $product = $products->get($pid);
            if (! $product) {
                continue;
            }
            $variant = null;
            if ($product->has_variants) {
                $variant = $product->variants->firstWhere('id', $vid);
                if (! $variant || ! $variant->is_active) {
                    continue; // variant removed / disabled, or an old line without a variant
                }
                $stock = $variant->stock;
            } elseif ($vid) {
                continue;
            } else {
                $stock = $product->stock;
            }
            $qty = min($qty, $stock);
            if ($qty > 0) {
                $lines->push(['key' => $key, 'product' => $product, 'variant' => $variant, 'qty' => $qty]);
            }
        }

        // 2) wholesale tiers use the TOTAL quantity of a product across its variants
        $perProduct = $lines->groupBy(fn ($l) => $l['product']->id)->map(fn ($g) => $g->sum('qty'));

        return $lines->map(function ($l) use ($perProduct, $user) {
            $p = $l['product'];
            $productQty = $perProduct[$p->id];
            $tier = $p->tierFor($user, $productQty);
            $price = $p->unitPriceFor($user, $productQty) + ($l['variant']?->extra_price ?? 0);

            return (object) [
                'key' => $l['key'], 'product' => $p, 'variant' => $l['variant'],
                'qty' => $l['qty'], 'productQty' => $productQty,
                'price' => $price, 'total' => $price * $l['qty'],
                'min' => $p->minQtyFor($user),
                'wholesale' => $p->usesWholesalePrice($user) || (bool) $tier,
                'tier' => $tier, 'nextTier' => $p->nextTierFor($user, $productQty),
                'stock' => $l['variant']?->stock ?? $p->stock,
            ];
        })->values();
    }

    /** Business rules that block checkout (B2B minimums), counted per product across variants. */
    public function problems(Collection $items, ?User $user): array
    {
        $errors = [];
        foreach ($items->groupBy(fn ($i) => $i->product->id) as $lines) {
            $first = $lines->first();
            if ($first->productQty < $first->min) {
                $errors[] = 'حداقل تعداد سفارش عمده‌ی «'.$first->product->name.'» '.fa_num($first->min).' عدد است.';
            }
        }
        $minOrder = (int) Setting::get('wholesale_min_order', 0);
        if ($user?->isWholesale() && $minOrder && $items->sum('total') < $minOrder) {
            $errors[] = 'حداقل مبلغ سفارش همکاران '.toman($minOrder).' است.';
        }

        return $errors;
    }

    public function coupon(): ?Coupon
    {
        $code = session('coupon');

        return $code ? Coupon::where('code', $code)->first() : null;
    }

    public function totals(Collection $items, ?Coupon $coupon = null, int $pointsDiscount = 0, ?int $shippingOverride = null): array
    {
        $subtotal = (int) $items->sum('total');
        $discount = $coupon?->discountFor($subtotal) ?? 0;
        $pointsDiscount = min($pointsDiscount, $subtotal - $discount);
        $freeOver = (int) Setting::get('free_shipping_over', 0);
        $shipping = $shippingOverride ?? (($items->isEmpty() || ($freeOver && $subtotal >= $freeOver)) ? 0 : (int) Setting::get('shipping_cost', 0));

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'points_discount' => $pointsDiscount,
            'shipping' => $shipping,
            'total' => $subtotal - $discount - $pointsDiscount + $shipping,
        ];
    }
}
