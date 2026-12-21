<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = ['name', 'slug', 'province', 'is_active', 'sort_order'];
    protected $casts = ['is_active' => 'boolean'];
    public function areas(): HasMany { return $this->hasMany(Area::class); }
    public function ads(): HasMany { return $this->hasMany(Ad::class); }
}
