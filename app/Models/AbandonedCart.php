<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbandonedCart extends Model
{
    protected $fillable = ['user_id', 'items', 'last_activity_at', 'reminded_at', 'recovered_at'];

    protected $casts = [
        'items' => 'array',
        'last_activity_at' => 'datetime',
        'reminded_at' => 'datetime',
        'recovered_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
