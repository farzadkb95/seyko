<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PointTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Customer club. All numbers come from Admin › Settings › باشگاه مشتریان:
 *  - points_earn_per:   Toman spent per 1 point earned       (default 10,000)
 *  - point_value:       Toman discount per 1 point redeemed  (default 100)
 *  - points_min_redeem: minimum balance before points can be used
 *  - points_max_percent: max % of the cart (after coupon) payable with points
 */
class LoyaltyService
{
    public function enabled(): bool
    {
        return setting('club_enabled') === '1';
    }

    public function pointValue(): int
    {
        return max(1, (int) setting('point_value', 100));
    }

    public function earnPer(): int
    {
        return max(1, (int) setting('points_earn_per', 10000));
    }

    public function pointsForAmount(int $amount): int
    {
        return $this->enabled() ? intdiv(max(0, $amount), $this->earnPer()) : 0;
    }

    /** How many points this user may spend on a cart worth $payable (subtotal − coupon). */
    public function redeemablePoints(User $user, int $payable): int
    {
        if (! $this->enabled() || $user->points < (int) setting('points_min_redeem', 100)) {
            return 0;
        }
        $maxPercent = min(100, max(0, (int) setting('points_max_percent', 50)));
        $maxToman = intdiv($payable * $maxPercent, 100);

        return min($user->points, intdiv($maxToman, $this->pointValue()));
    }

    /** Called inside the checkout transaction (user row already locked). */
    public function spend(User $user, Order $order, int $points): void
    {
        if ($points < 1) {
            return;
        }
        $user->decrement('points', $points);
        $this->log($user, $order, -$points, 'redeem', 'استفاده در سفارش '.$order->number);
    }

    /** Award points once, when an order is paid. */
    public function earn(Order $order): void
    {
        if (! $this->enabled() || $order->points_earned > 0 || ! $order->user) {
            return;
        }
        $points = $this->pointsForAmount($order->subtotal - $order->discount - $order->points_discount);
        if ($points < 1) {
            return;
        }
        DB::transaction(function () use ($order, $points) {
            $order->user->increment('points', $points);
            $order->update(['points_earned' => $points]);
            $this->log($order->user, $order, $points, 'earn', 'خرید سفارش '.$order->number);
        });
    }

    /** Order cancelled: give back spent points, take back earned points. */
    public function reverse(Order $order): void
    {
        $user = $order->user;
        if (! $user) {
            return;
        }
        if ($order->points_used > 0) {
            $user->increment('points', $order->points_used);
            $this->log($user, $order, $order->points_used, 'refund', 'لغو سفارش '.$order->number);
        }
        if ($order->points_earned > 0) {
            $take = min($user->fresh()->points, $order->points_earned); // never below zero
            $user->decrement('points', $take);
            $this->log($user, $order, -$take, 'revoke', 'لغو سفارش '.$order->number);
        }
        $order->update(['points_used' => 0, 'points_earned' => 0]);
    }

    public function adjust(User $user, int $points, ?string $note): void
    {
        $points = max(-$user->points, $points);
        if ($points === 0) {
            return;
        }
        $points > 0 ? $user->increment('points', $points) : $user->decrement('points', -$points);
        $this->log($user, null, $points, 'adjust', $note);
    }

    private function log(User $user, ?Order $order, int $points, string $type, ?string $description): void
    {
        PointTransaction::create([
            'user_id' => $user->id, 'order_id' => $order?->id,
            'points' => $points, 'type' => $type, 'description' => $description,
        ]);
    }
}
