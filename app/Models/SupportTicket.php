<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupportTicket extends Model
{
    protected $fillable = ['number', 'user_id', 'order_id', 'subject', 'status', 'priority', 'last_reply_at'];

    protected $casts = ['last_reply_at' => 'datetime'];

    public const STATUSES = [
        'open' => 'باز',
        'in_progress' => 'در حال بررسی',
        'waiting_customer' => 'منتظر پاسخ مشتری',
        'closed' => 'بسته',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportTicketMessage::class)->orderBy('created_at');
    }

    public static function generateNumber(): string
    {
        do {
            $number = 'SUP-'.now()->format('ymd').'-'.random_int(1000, 9999);
        } while (static::where('number', $number)->exists());

        return $number;
    }
}
