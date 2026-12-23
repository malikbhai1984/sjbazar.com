<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CategoryField extends Model
{
    protected $fillable = ['category_id', 'name', 'slug', 'type', 'options', 'is_required', 'sort_order'];
    protected $casts = ['options' => 'array', 'is_required' => 'boolean'];
    protected static function booted(): void
    {
        static::saving(fn (CategoryField $f) => $f->slug = $f->slug ?: (\Illuminate\Support\Str::slug($f->name) ?: 'field'));
    }

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
}
