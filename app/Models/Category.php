<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['parent_id', 'name', 'slug', 'icon', 'is_active', 'sort_order'];
    protected $casts = ['is_active' => 'boolean'];
    public function parent(): BelongsTo { return $this->belongsTo(self::class, 'parent_id'); }
    public function children(): HasMany { return $this->hasMany(self::class, 'parent_id'); }
    public function fields(): HasMany { return $this->hasMany(CategoryField::class); }
    public function ads(): HasMany { return $this->hasMany(Ad::class); }
}
