<?php

namespace App\Console\Commands;

use App\Models\AbandonedCart;
use App\Services\SmsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\URL;

class SendAbandonedCartReminders extends Command
{
    protected $signature = 'siko:remind-abandoned-carts';

    protected $description = 'Send opted-in customers a one-time SMS to restore their saved cart.';

    public function handle(SmsService $sms): int
    {
        if (setting('cart_reminders_enabled') !== '1' || ! $sms->enabled() || ! setting('pattern_cart_reminder')) {
            $this->info('Cart reminders are disabled or not fully configured.');

            return self::SUCCESS;
        }

        $hours = max(1, min(168, (int) setting('cart_reminder_hours', 4)));
        $sent = 0;
        AbandonedCart::query()->with('user')
            ->whereNull('reminded_at')->whereNull('recovered_at')
            ->where('last_activity_at', '<=', now()->subHours($hours))
            ->whereHas('user', fn ($query) => $query->where('cart_reminders', true))
            ->chunkById(100, function ($carts) use ($sms, &$sent) {
                foreach ($carts as $cart) {
                    $user = $cart->user;
                    if (! $user || ! $user->cart_reminders) {
                        continue;
                    }

                    $url = URL::temporarySignedRoute('cart.restore', now()->addDays(3), ['cart' => $cart->id]);
                    $quantity = collect($cart->items ?? [])->sum(fn ($qty) => max(0, (int) $qty));
                    if ($quantity < 1) {
                        $cart->update(['recovered_at' => now()]);
                        continue;
                    }

                    $ok = $sms->sendPattern($user->mobile, setting('pattern_cart_reminder'), [
                        'name' => $user->name,
                        'count' => (string) $quantity,
                        'cart_url' => $url,
                    ], 'cart_reminder');

                    if ($ok) {
                        $cart->update(['reminded_at' => now()]);
                        $sent++;
                    }
                }
            });

        $this->info("Sent {$sent} abandoned-cart reminder(s).");

        return self::SUCCESS;
    }
}
