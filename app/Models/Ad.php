<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ad extends Model
{
    protected $fillable = ['user_id', 'category_id', 'city_id', 'area_id', 'title', 'slug', 'price', 'is_negotiable', 'condition', 'description', 'category_values', 'contact_phone', 'status', 'is_featured', 'expires_at'];
    protected $casts = ['is_negotiable' => 'boolean', 'is_featured' => 'boolean',
            'category_values' => 'array', 'expires_at' => 'datetime'];
    protected static function booted(): void
    {
        static::deleting(function (Ad $ad) {
            foreach ($ad->images as $image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($image->path);
            }
        });
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function city(): BelongsTo { return $this->belongsTo(City::class); }
    public function area(): BelongsTo { return $this->belongsTo(Area::class); }
    public function images(): HasMany { return $this->hasMany(AdImage::class)->orderBy('sort_order'); }

    public function favorites() { return $this->hasMany(\App\Models\Favorite::class); }
}
