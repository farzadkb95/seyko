<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\LoyaltyService;
use App\Services\PaymentManager;
use App\Services\ShopNotifier;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /** "Pay again" from the order page — uses the order's gateway, or the chosen one if that gateway was switched off. */
    public function pay(Request $request, Order $order, PaymentManager $payments)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        if (! $order->canPayOnline()) {
            return back()->with('error', 'این سفارش قابل پرداخت آنلاین نیست.');
        }

        $enabled = $payments->enabled();
        $key = $request->input('gateway', $order->gateway);
        $gateway = $enabled[$key] ?? reset($enabled) ?: null;
        if (! $gateway) {
            return back()->with('error', 'در حال حاضر درگاه پرداخت فعالی وجود ندارد.');
        }
        $url = $gateway->request($order);

        return $url ? redirect()->away($url) : back()->with('error', 'اتصال به درگاه برقرار نشد. چند دقیقه بعد دوباره امتحان کنید.');
    }

    /** Bank returns here: /payment/callback (Zarinpal, old URL kept) or /payment/callback/{gateway}. */
    public function callback(Request $request, PaymentManager $payments, ShopNotifier $notifier, LoyaltyService $loyalty, ?string $gateway = 'zarinpal')
    {
        $driver = $payments->get($gateway);
        abort_unless($driver, 404);

        $authority = (string) $driver->authorityFrom($request);
        abort_if($authority === '', 404); // never query "authority IS NULL"

        $order = Order::where('authority', $authority)->firstOrFail();
        $back = redirect()->route('account.orders.show', $order->number);

        if ($order->isPaid()) {
            return $back->with('success', 'این سفارش قبلاً پرداخت شده است.');
        }
        if (! $driver->returnedSuccessfully($request)) {
            $order->update(['payment_status' => 'failed']);

            return $back->with('error', 'پرداخت انجام نشد. می‌توانید دوباره پرداخت کنید.');
        }

        $refId = $driver->verify($order);
        if (! $refId) {
            $order->update(['payment_status' => 'failed']);

            return $back->with('error', 'تأیید پرداخت ناموفق بود. اگر مبلغی کسر شده، طی ۷۲ ساعت به حسابتان برمی‌گردد.');
        }

        $order->update(['payment_status' => 'paid', 'status' => 'processing', 'ref_id' => $refId, 'paid_at' => now()]);
        $loyalty->earn($order); // customer club points
        $notifier->orderPaid($order);
        $notifier->adminNewOrder($order);

        return $back->with('success', 'پرداخت موفق بود. کد پیگیری بانک: '.$refId);
    }
}
