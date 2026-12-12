<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Log;

/**
 * One place for every customer/admin SMS. Pattern codes and variable names are
 * set in Admin › Settings; the variable names below must match your IPPanel patterns.
 */
class ShopNotifier
{
    public function __construct(private SmsService $sms) {}

    public function otp(string $mobile, string $code): bool
    {
        if (app()->isLocal()) {
            Log::info("Siko OTP for {$mobile}: {$code}"); // dev convenience: read it in storage/logs/laravel.log
        }

        return $this->sms->sendPattern($mobile, setting('pattern_otp'), ['code' => $code], 'otp');
    }

    /** Bank-transfer orders: customer gets amount to pay, admin gets alerted. */
    public function orderPlaced(Order $order): void
    {
        $this->sms->sendPattern($order->receiver_mobile, setting('pattern_order_placed'), [
            'name' => $order->receiver_name, 'order' => $order->number, 'amount' => number_format($order->total),
        ], 'order_placed');
        $this->adminNewOrder($order);
    }

    public function orderPaid(Order $order): void
    {
        $this->sms->sendPattern($order->receiver_mobile, setting('pattern_order_paid'), [
            'order' => $order->number, 'amount' => number_format($order->total),
        ], 'order_paid');
    }

    public function orderShipped(Order $order): void
    {
        $this->sms->sendPattern($order->receiver_mobile, setting('pattern_order_shipped'), [
            'order' => $order->number, 'tracking' => $order->tracking_code ?: '-',
        ], 'order_shipped');
    }

    public function adminNewOrder(Order $order): void
    {
        if ($admin = setting('sms_admin_mobile')) {
            $this->sms->sendPattern($admin, setting('pattern_admin_new_order'), [
                'order' => $order->number, 'amount' => number_format($order->total), 'name' => $order->receiver_name,
            ], 'admin_new_order');
        }
    }

    public function wholesaleApproved(User $user): void
    {
        $this->sms->sendPattern($user->mobile, setting('pattern_wholesale_approved'), ['name' => $user->name], 'wholesale_approved');
    }

    public function backInStock(Product $product): void
    {
        foreach ($product->stockAlerts()->whereNull('notified_at')->get() as $alert) {
            $this->sms->sendPattern($alert->mobile, setting('pattern_back_in_stock'), ['product' => $product->name], 'back_in_stock');
            $alert->update(['notified_at' => now()]);
        }
    }
}
