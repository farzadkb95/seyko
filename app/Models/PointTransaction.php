<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointTransaction extends Model
{
    protected $fillable = ['user_id', 'order_id', 'points', 'type', 'description'];

    public const TYPES = [
        'earn' => 'امتیاز خرید', 'redeem' => 'استفاده در خرید', 'refund' => 'بازگشت امتیاز',
        'revoke' => 'لغو امتیاز', 'adjust' => 'تغییر توسط مدیر',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
