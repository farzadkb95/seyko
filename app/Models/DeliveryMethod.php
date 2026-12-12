<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryMethod extends Model
{
    protected $fillable = ['name', 'base_price', 'province_prices', 'free_over', 'estimated_days', 'sort', 'is_active'];

    protected $casts = ['province_prices' => 'array', 'is_active' => 'boolean'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort')->orderBy('id');
    }

    public function priceFor(?string $province, int $subtotal): int
    {
        if ($this->free_over && $subtotal >= $this->free_over) {
            return 0;
        }

        return max(0, (int) ($this->province_prices[$province] ?? $this->base_price));
    }
}
