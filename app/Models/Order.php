<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $guarded = ['id']; // only ever filled from server-side arrays, never request()->all()

    protected $casts = ['paid_at' => 'datetime'];

    public const STATUSES = [
        'pending' => 'در انتظار پرداخت',
        'processing' => 'در حال آماده‌سازی',
        'shipped' => 'ارسال شده',
        'delivered' => 'تحویل شده',
        'cancelled' => 'لغو شده',
    ];

    public const STATUS_COLORS = [
        'pending' => 'warning', 'processing' => 'info', 'shipped' => 'primary',
        'delivered' => 'success', 'cancelled' => 'secondary',
    ];

    public const PAYMENT_STATUSES = ['unpaid' => 'پرداخت نشده', 'paid' => 'پرداخت شده', 'failed' => 'ناموفق'];

    public const PAYMENT_METHODS = ['online' => 'درگاه آنلاین', 'transfer' => 'واریز / کارت به کارت'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function deliveryMethod(): BelongsTo
    {
        return $this->belongsTo(DeliveryMethod::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function statusColor(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function gatewayLabel(): string
    {
        return app(\App\Services\PaymentManager::class)->label($this->gateway);
    }

    public function canPayOnline(): bool
    {
        return $this->payment_method === 'online' && ! $this->isPaid() && $this->status === 'pending';
    }

    /** Cancel and put the reserved stock back on the shelf. */
    public function cancel(): void
    {
        if ($this->status === 'cancelled') {
            return;
        }
        DB::transaction(function () {
            foreach ($this->items()->with('product', 'variant')->get() as $item) {
                $item->variant?->increment('stock', $item->quantity); // variant stock…
                $item->product?->increment('stock', $item->quantity); // …and the product total
            }
            app(\App\Services\LoyaltyService::class)->reverse($this); // refund spent / revoke earned points
            $this->update(['status' => 'cancelled']);
        });
    }

    public static function generateNumber(): string
    {
        do {
            $number = 'SK-'.now()->format('ymd').'-'.random_int(1000, 9999);
        } while (static::where('number', $number)->exists());

        return $number;
    }
}
