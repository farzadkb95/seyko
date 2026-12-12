<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\AbandonedCart;
use App\Models\Product;
use App\Services\AbandonedCartService;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart, private AbandonedCartService $abandonedCarts) {}

    public function index(Request $request)
    {
        $items = $this->cart->items($request->user());
        $coupon = $this->cart->coupon();

        return view('front.shop.cart', [
            'items' => $items,
            'coupon' => $coupon,
            'totals' => $this->cart->totals($items, $coupon),
            'problems' => $this->cart->problems($items, $request->user()),
            'freeShippingOver' => (int) setting('free_shipping_over', 0),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        if (! $product->inStock()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'این محصول فعلاً موجود نیست.'], 422)
                : back()->with('error', 'این محصول فعلاً موجود نیست.');
        }
        // Colour / design: required when the product has variants, and must be in stock
        $variant = null;
        if ($product->has_variants) {
            $variant = $product->variants()->where('is_active', true)->find($request->input('variant_id'));
            $error = ! $variant ? 'لطفاً رنگ یا طرح را انتخاب کنید.' : ($variant->stock < 1 ? 'این رنگ/طرح فعلاً موجود نیست.' : null);
            if ($error) {
                return $request->expectsJson()
                    ? response()->json(['message' => $error], 422)
                    : back()->with('error', $error);
            }
        }
        // wholesale customers start at the product's minimum quantity
        $qty = max((int) fa_to_en((string) $request->input('qty', 1)), $product->minQtyFor($request->user()));
        $this->cart->add($product, $qty, $variant);
        if ($request->user()) {
            $this->abandonedCarts->sync($request->user(), $this->cart->raw());
        }
        $message = '«'.$product->name.($variant ? ' — '.$variant->name : '').'» به سبد خرید اضافه شد.';

        if ($request->expectsJson()) { // AJAX: no page reload, header badge updates live
            return response()->json(['message' => $message, 'count' => $this->cart->count()]);
        }

        return back()->with('success', $message);
    }

    public function update(Request $request, string $product)
    {
        $this->cart->update($product, (int) fa_to_en((string) $request->input('qty', 0)));
        if ($request->user()) {
            $this->abandonedCarts->sync($request->user(), $this->cart->raw());
        }

        return redirect()->route('cart.index');
    }

    public function remove(Request $request, string $product)
    {
        $this->cart->update($product, 0);
        if ($request->user()) {
            $this->abandonedCarts->sync($request->user(), $this->cart->raw());
        }

        return redirect()->route('cart.index')->with('success', 'محصول از سبد حذف شد.');
    }

    public function restore(Request $request, AbandonedCart $cart)
    {
        abort_unless($cart->user_id === $request->user()->id && $request->user()->cart_reminders && ! $cart->recovered_at, 404);
        $this->cart->restore($cart->items ?? []);
        $this->abandonedCarts->markRecovered($request->user());

        return redirect()->route('cart.index')->with('success', 'سبد خرید ذخیره‌شده‌ی شما بازیابی شد.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => ['required', 'string', 'max:40']]);
        $coupon = Coupon::where('code', mb_strtoupper(trim($request->code)))->first();
        $subtotal = (int) $this->cart->items($request->user())->sum('total');

        if (! $coupon || ! $coupon->isUsable($subtotal)) {
            return back()->withErrors(['code' => 'این کد تخفیف معتبر نیست یا شرایط استفاده از آن را ندارد.']);
        }
        session(['coupon' => $coupon->code]);

        return back()->with('success', 'کد تخفیف اعمال شد.');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');

        return back();
    }
}
