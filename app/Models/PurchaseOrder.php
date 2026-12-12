<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    protected $fillable = ['number', 'supplier_id', 'status', 'ordered_at', 'received_at', 'note'];

    protected $casts = ['ordered_at' => 'date', 'received_at' => 'datetime'];

    public const STATUSES = [
        'ordered' => 'ثبت‌شده',
        'partially_received' => 'دریافت بخشی از کالا',
        'received' => 'دریافت کامل',
        'cancelled' => 'لغو شده',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function orderedValue(): int
    {
        return (int) $this->items->sum(fn ($item) => $item->quantity * $item->unit_cost);
    }

    public function remainingQuantity(): int
    {
        return (int) $this->items->sum(fn ($item) => max(0, $item->quantity - $item->received_quantity));
    }

    public static function generateNumber(): string
    {
        do {
            $number = 'PO-'.now()->format('ymd').'-'.random_int(1000, 9999);
        } while (static::where('number', $number)->exists());

        return $number;
    }
}
