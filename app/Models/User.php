<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // role and wholesale_status are NOT fillable: only set via forceFill by trusted code
    protected $fillable = [
        'name', 'mobile', 'email', 'password', 'company_name', 'national_id',
        'province', 'city', 'address', 'postal_code', 'cart_reminders',
    ];

    protected $attributes = ['points' => 0];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'cart_reminders' => 'boolean'];
    }

    public const WHOLESALE_LABELS = [
        'none' => 'خرده‌فروشی', 'pending' => 'در انتظار تأیید',
        'approved' => 'همکار تأییدشده', 'rejected' => 'رد شده',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function wishlist(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    public function pointTransactions(): HasMany
    {
        return $this->hasMany(PointTransaction::class)->latest();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isWholesale(): bool
    {
        return $this->wholesale_status === 'approved';
    }
}
