<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = ['product_id', 'variant_id', 'product_name', 'variant_name', 'unit_price', 'quantity', 'total'];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function displayName(): string
    {
        return $this->product_name.($this->variant_name ? ' — '.$this->variant_name : '');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
