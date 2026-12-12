<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Zibal: POST /v1/request → trackId → redirect /start/{trackId} → POST /v1/verify.
 * Merchant "zibal" = test mode. Amounts in Rial.
 */
class ZibalGateway implements PaymentGateway
{
    private const API = 'https://gateway.zibal.ir';

    public function key(): string
    {
        return 'zibal';
    }

    public function label(): string
    {
        return 'زیبال';
    }

    public function enabled(): bool
    {
        return setting('zibal_enabled') === '1' && (bool) setting('zibal_merchant');
    }

    public function request(Order $order): ?string
    {
        try {
            $res = Http::acceptJson()->timeout(20)->post(self::API.'/v1/request', [
                'merchant' => setting('zibal_merchant'),
                'amount' => $order->total * 10,
                'callbackUrl' => route('payment.callback', ['gateway' => $this->key()]),
                'description' => 'سفارش '.$order->number,
                'orderId' => $order->number,
                'mobile' => $order->receiver_mobile,
            ]);

            if ((int) $res->json('result') === 100 && $res->json('trackId')) {
                $trackId = (string) $res->json('trackId');
                $order->update(['authority' => $trackId, 'gateway' => $this->key()]);

                return self::API.'/start/'.$trackId;
            }
            Log::warning('Zibal request failed', ['order' => $order->number, 'body' => $res->json()]);
        } catch (Throwable $e) {
            Log::error('Zibal request error: '.$e->getMessage());
        }

        return null;
    }

    public function authorityFrom(Request $request): ?string
    {
        return $request->query('trackId');
    }

    public function returnedSuccessfully(Request $request): bool
    {
        return (string) $request->query('success') === '1';
    }

    public function verify(Order $order): ?string
    {
        try {
            $res = Http::acceptJson()->timeout(20)->post(self::API.'/v1/verify', [
                'merchant' => setting('zibal_merchant'),
                'trackId' => (int) $order->authority,
            ]);
            // 100 = verified now, 201 = already verified
            if (in_array((int) $res->json('result'), [100, 201], true)) {
                return (string) ($res->json('refNumber') ?: $order->authority);
            }
            Log::warning('Zibal verify failed', ['order' => $order->number, 'body' => $res->json()]);
        } catch (Throwable $e) {
            Log::error('Zibal verify error: '.$e->getMessage());
        }

        return null;
    }
}
