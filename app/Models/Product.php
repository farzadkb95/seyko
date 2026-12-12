<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'short_description', 'description',
        'price', 'sale_price', 'wholesale_price', 'min_wholesale_qty', 'stock',
        'image', 'is_active', 'is_featured', 'meta_title', 'meta_description',
    ];

    protected $casts = ['is_active' => 'boolean', 'is_featured' => 'boolean', 'has_variants' => 'boolean'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort');
    }

    public function priceTiers(): HasMany
    {
        return $this->hasMany(ProductPriceTier::class)->orderBy('min_qty');
    }

    /** Product stock = sum of active variant stocks (keeps listings and "in stock" filters correct). */
    public function syncStockFromVariants(): void
    {
        $active = $this->variants()->where('is_active', true);
        $has = $this->variants()->exists();
        $this->forceFill([
            'has_variants' => $has,
            'stock' => $has ? (int) $active->sum('stock') : $this->stock,
        ])->save();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function stockAlerts(): HasMany
    {
        return $this->hasMany(StockAlert::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    /* ---------- Pricing: one place decides who pays what ---------- */

    public function hasDiscount(): bool
    {
        return $this->sale_price !== null && $this->sale_price < $this->price;
    }

    public function retailPrice(): int
    {
        return $this->hasDiscount() ? $this->sale_price : $this->price;
    }

    public function discountPercent(): int
    {
        return $this->hasDiscount() ? (int) round(100 - $this->sale_price * 100 / $this->price) : 0;
    }

    public function usesWholesalePrice(?User $user): bool
    {
        return $user?->isWholesale() && $this->wholesale_price !== null;
    }

    public function priceFor(?User $user): int
    {
        return $this->usesWholesalePrice($user) ? $this->wholesale_price : $this->retailPrice();
    }

    /* ---------- Tiered wholesale pricing ---------- */

    public function tierFor(?User $user, int $qty): ?ProductPriceTier
    {
        if (! $user?->isWholesale()) {
            return null;
        }

        return $this->priceTiers->filter(fn ($t) => $t->min_qty <= $qty)->sortByDesc('min_qty')->first();
    }

    public function nextTierFor(?User $user, int $qty): ?ProductPriceTier
    {
        return $user?->isWholesale() ? $this->priceTiers->first(fn ($t) => $t->min_qty > $qty) : null;
    }

    /** Unit price for a quantity: normal price, or the cheaper wholesale tier the quantity unlocks. */
    public function unitPriceFor(?User $user, int $qty = 1): int
    {
        $base = $this->priceFor($user);
        $tier = $this->tierFor($user, $qty);

        return $tier ? min($base, (int) $tier->unit_price) : $base;
    }

    public function minQtyFor(?User $user): int
    {
        return $this->usesWholesalePrice($user) ? max(1, $this->min_wholesale_qty) : 1;
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function imageUrl(): string
    {
        return $this->image ? asset('storage/'.$this->image) : asset('images/placeholder.svg');
    }
}
