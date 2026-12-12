<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'min_total', 'max_uses', 'expires_at', 'is_active'];

    protected $casts = ['expires_at' => 'datetime', 'is_active' => 'boolean'];

    public function isUsable(int $subtotal): bool
    {
        return $this->is_active
            && (! $this->expires_at || $this->expires_at->isFuture())
            && (! $this->max_uses || $this->used < $this->max_uses)
            && $subtotal >= $this->min_total;
    }

    public function discountFor(int $subtotal): int
    {
        if (! $this->isUsable($subtotal)) {
            return 0;
        }
        $discount = $this->type === 'percent' ? intdiv($subtotal * $this->value, 100) : $this->value;

        return min($discount, $subtotal);
    }

    public function label(): string
    {
        return $this->type === 'percent' ? fa_num($this->value).'٪' : toman($this->value);
    }
}
