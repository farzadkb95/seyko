<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Zarinpal REST v4. Amounts are sent in Rial (Toman × 10).
 * Settings now come from Admin › Settings › Payment (fallback: config/zarinpal.php / .env).
 */
class ZarinpalGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'zarinpal';
    }

    public function label(): string
    {
        return 'زرین‌پال';
    }

    public function enabled(): bool
    {
        return setting('zarinpal_enabled', '1') === '1' && (bool) $this->merchant();
    }

    public function request(Order $order): ?string
    {
        try {
            $res = Http::acceptJson()->timeout(20)->post($this->base().'/pg/v4/payment/request.json', [
                'merchant_id' => $this->merchant(),
                'amount' => $order->total * 10,
                'description' => 'سفارش '.$order->number.' از '.setting('site_name', 'سیکو'),
                'callback_url' => route('payment.callback', ['gateway' => $this->key()]),
                'metadata' => ['mobile' => $order->receiver_mobile],
            ]);

            if ($res->json('data.code') === 100) {
                $authority = $res->json('data.authority');
                $order->update(['authority' => $authority, 'gateway' => $this->key()]);

                return $this->base().'/pg/StartPay/'.$authority;
            }
            Log::warning('Zarinpal request failed', ['order' => $order->number, 'body' => $res->json()]);
        } catch (Throwable $e) {
            Log::error('Zarinpal request error: '.$e->getMessage());
        }

        return null;
    }

    public function authorityFrom(Request $request): ?string
    {
        return $request->query('Authority');
    }

    public function returnedSuccessfully(Request $request): bool
    {
        return $request->query('Status') === 'OK';
    }

    /** Returns the bank reference id on success (100 = paid, 101 = already verified). */
    public function verify(Order $order): ?string
    {
        try {
            $res = Http::acceptJson()->timeout(20)->post($this->base().'/pg/v4/payment/verify.json', [
                'merchant_id' => $this->merchant(),
                'amount' => $order->total * 10,
                'authority' => $order->authority,
            ]);
            if (in_array($res->json('data.code'), [100, 101], true)) {
                return (string) $res->json('data.ref_id');
            }
            Log::warning('Zarinpal verify failed', ['order' => $order->number, 'body' => $res->json()]);
        } catch (Throwable $e) {
            Log::error('Zarinpal verify error: '.$e->getMessage());
        }

        return null;
    }

    private function merchant(): ?string
    {
        return setting('zarinpal_merchant') ?: config('zarinpal.merchant_id');
    }

    private function base(): string
    {
        $sandbox = setting('zarinpal_sandbox');
        $sandbox = $sandbox === null ? config('zarinpal.sandbox') : $sandbox === '1';

        return $sandbox ? 'https://sandbox.zarinpal.com' : 'https://payment.zarinpal.com';
    }
}
