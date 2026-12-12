<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['title', 'subtitle', 'image', 'link', 'sort', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function url(): string
    {
        return asset('storage/'.$this->image);
    }
}
