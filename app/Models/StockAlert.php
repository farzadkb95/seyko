<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAlert extends Model
{
    protected $fillable = ['product_id', 'mobile', 'notified_at'];

    protected $casts = ['notified_at' => 'datetime'];
}
