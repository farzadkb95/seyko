<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\DeliveryMethod;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\LoyaltyService;
use App\Services\CartService;
use App\Services\AbandonedCartService;
use App\Services\ShopNotifier;
use App\Services\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart, private PaymentManager $payments, private LoyaltyService $loyalty) {}

    /** Payment methods this customer may use: online (if a gateway is on) and/or bank transfer. */
    private function allowedMethods($user): array
    {
        $methods = $this->payments->enabled() ? ['online'] : [];
        if ($user->isWholesale() || setting('transfer_for_all') === '1') {
            $methods[] = 'transfer';
        }

        return $methods;
    }

    public function show(Request $request)
    {
        $user = $request->user();
        $items = $this->cart->items($user);
        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }
        if ($problems = $this->cart->problems($items, $user)) {
            return redirect()->route('cart.index')->withErrors($problems);
        }

        $coupon = $this->cart->coupon();
        $baseTotals = $this->cart->totals($items, $coupon);
        $deliveryOptions = DeliveryMethod::active()->get();
        $selectedDelivery = $deliveryOptions->firstWhere('id', (int) old('delivery_method_id')) ?? $deliveryOptions->first();
        $province = old('province', $user->province);
        $shippingPreview = $selectedDelivery?->priceFor($province, $baseTotals['subtotal']) ?? $baseTotals['shipping'];
        $totals = $this->cart->totals($items, $coupon, 0, $shippingPreview);

        return view('front.shop.checkout', [
            'items' => $items,
            'user' => $user,
            'totals' => $totals,
            // customer club: points usable on this cart, and points this order will earn
            'redeemable' => $this->loyalty->redeemablePoints($user, $totals['subtotal'] - $totals['discount']),
            'pointValue' => $this->loyalty->pointValue(),
            'willEarn' => $this->loyalty->pointsForAmount($totals['subtotal'] - $totals['discount']),
            'gateways' => $this->payments->enabled(),
            'methods' => $this->allowedMethods($user),
            'deliveryOptions' => $deliveryOptions,
            'selectedDeliveryId' => $selectedDelivery?->id,
            'shippingSubtotal' => $baseTotals['subtotal'],
        ]);
    }

    public function store(Request $request, ShopNotifier $notifier, AbandonedCartService $abandonedCarts)
    {
        $user = $request->user();
        $deliveryOptions = DeliveryMethod::active()->get();
        $deliveryRule = $deliveryOptions->isNotEmpty()
            ? ['required', 'integer', Rule::in($deliveryOptions->pluck('id')->all())]
            : ['nullable', 'integer'];
        $request->merge([
            'receiver_mobile' => fa_to_en($request->receiver_mobile),
            'postal_code' => fa_to_en($request->postal_code),
        ]);
        $data = $request->validate([
            'receiver_name' => ['required', 'string', 'max:100'],
            'receiver_mobile' => ['required', 'regex:/^09\d{9}$/'],
            'province' => ['required', Rule::in(config('iran.provinces'))],
            'city' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:500'],
            'postal_code' => ['required', 'digits:10'],
            'note' => ['nullable', 'string', 'max:500'],
            // bank transfer is offered to approved B2B customers only
            'payment_method' => ['required', Rule::in($this->allowedMethods($user))],
            'gateway' => ['required_if:payment_method,online', 'nullable', Rule::in(array_keys($this->payments->enabled()))],
            'delivery_method_id' => $deliveryRule,
        ]);

        $items = $this->cart->items($user);
        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }
        if ($problems = $this->cart->problems($items, $user)) {
            return redirect()->route('cart.index')->withErrors($problems);
        }
        $coupon = $this->cart->coupon();
        $deliveryMethod = $deliveryOptions->firstWhere('id', (int) ($data['delivery_method_id'] ?? 0));
        $baseTotals = $this->cart->totals($items, $coupon);
        $shippingFee = $deliveryMethod?->priceFor($data['province'], $baseTotals['subtotal']) ?? $baseTotals['shipping'];
        $plain = $this->cart->totals($items, $coupon, 0, $shippingFee);
        $pointsToUse = $request->boolean('use_points')
            ? $this->loyalty->redeemablePoints($user, $plain['subtotal'] - $plain['discount']) : 0;
        $totals = $this->cart->totals($items, $coupon, $pointsToUse * $this->loyalty->pointValue(), $shippingFee);

        $data['delivery_method_id'] = $deliveryMethod?->id;
        $data['delivery_method_name'] = $deliveryMethod?->name;

        $order = DB::transaction(function () use ($items, $user, $data, $coupon, $totals, $pointsToUse) {
            // Row locks stop two customers buying the last item at the same time
            $products = Product::whereIn('id', $items->pluck('product.id'))->lockForUpdate()->get()->keyBy('id');
            $variants = ProductVariant::whereIn('id', $items->pluck('variant.id')->filter())->lockForUpdate()->get()->keyBy('id');
            foreach ($items as $i) {
                $available = $i->variant ? $variants[$i->variant->id]->stock : $products[$i->product->id]->stock;
                if ($available < $i->qty) {
                    throw ValidationException::withMessages(['cart' => 'موجودی «'.$i->product->name.($i->variant ? ' — '.$i->variant->name : '').'» کافی نیست.']);
                }
            }
            // points: re-check the balance on a locked row (two tabs can't spend the same points)
            $buyer = User::whereKey($user->id)->lockForUpdate()->first();
            if ($pointsToUse > $buyer->points) {
                throw ValidationException::withMessages(['use_points' => 'موجودی امتیاز شما تغییر کرده؛ دوباره تلاش کنید.']);
            }

            $data['gateway'] = $data['payment_method'] === 'online' ? $data['gateway'] : null;
            $order = Order::create($data + $totals + [
                'number' => Order::generateNumber(),
                'user_id' => $user->id,
                'customer_type' => $user->isWholesale() ? 'wholesale' : 'retail',
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'coupon_code' => $coupon && $totals['discount'] > 0 ? $coupon->code : null,
                'points_used' => $pointsToUse,
            ]);

            foreach ($items as $i) {
                $order->items()->create([
                    'product_id' => $i->product->id, 'product_name' => $i->product->name,
                    'variant_id' => $i->variant?->id, 'variant_name' => $i->variant?->name,
                    'unit_price' => $i->price, 'quantity' => $i->qty, 'total' => $i->total,
                ]);
                $products[$i->product->id]->decrement('stock', $i->qty); // reserve stock
                if ($i->variant) {
                    $variants[$i->variant->id]->decrement('stock', $i->qty);
                }
            }
            $this->loyalty->spend($buyer, $order, $pointsToUse);
            if ($order->coupon_code) {
                $coupon->increment('used');
            }

            return $order;
        });

        if ($request->boolean('save_address')) {
            $user->update(collect($data)->only(['province', 'city', 'address', 'postal_code'])->all());
        }
        $this->cart->clear();
        $abandonedCarts->markRecovered($user);

        // Points/discounts covered everything: nothing to pay
        if ($order->total === 0) {
            $order->update(['payment_status' => 'paid', 'status' => 'processing', 'paid_at' => now()]);
            $this->loyalty->earn($order);
            $notifier->orderPaid($order);
            $notifier->adminNewOrder($order);

            return redirect()->route('account.orders.show', $order->number)->with('success', 'سفارش ثبت و پرداخت شد.');
        }

        if ($order->payment_method === 'online') {
            if ($url = $this->payments->get($order->gateway)?->request($order)) {
                return redirect()->away($url);
            }

            return redirect()->route('account.orders.show', $order->number)
                ->with('error', 'اتصال به درگاه برقرار نشد. از همین صفحه دوباره پرداخت کنید.');
        }

        $notifier->orderPlaced($order); // SMS: amount + bank info reminder to customer, alert to admin

        return redirect()->route('account.orders.show', $order->number)
            ->with('success', 'سفارش ثبت شد. لطفاً مبلغ را واریز کنید؛ بعد از تأیید، سفارش آماده می‌شود.');
    }
}
