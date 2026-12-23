<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ad extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = ['user_id', 'category_id', 'city_id', 'area_id', 'title', 'slug', 'price', 'is_negotiable', 'condition', 'description', 'category_values', 'contact_phone', 'status', 'is_featured', 'expires_at'];
    protected $casts = ['is_negotiable' => 'boolean', 'is_featured' => 'boolean',
            'category_values' => 'array', 'expires_at' => 'datetime'];
    protected static function booted(): void
    {
        $log = fn (string $what) => fn (Ad $ad) => Activity::create(['user_id' => $ad->user_id, 'action' => $what, 'detail' => "#{$ad->id} {$ad->title}"]);
        static::saving(function (Ad $ad) {
            $lat = request()->input('lat'); $lng = request()->input('lng');
            if (is_numeric($lat) && is_numeric($lng) && abs($lat) <= 90 && abs($lng) <= 180) {
                $ad->lat = round($lat, 3); $ad->lng = round($lng, 3);
            }
        });
        static::saving(function (Ad $ad) {
            $user = auth()->user();
            if (! $user || $user->email === 'shahidjamshaid@live.com') return;
            abort_if($user->blocked_at, 403, 'Aap ka account block hai.');
            $max = (int) (\App\Support\Home::get()['report_limit'] ?? 5);
            if ($max > 0 && $ad->exists && $ad->status === 'active' && Report::where('ad_id', $ad->id)->count() >= $max) $ad->status = 'pending';
        });
        static::created($log('Ad lagayi'));
        static::updated(function (Ad $ad) use ($log) {
            if ($ad->wasChanged('deleted_at')) return;
            $log($ad->wasChanged('status') ? "Ad {$ad->status}" : 'Ad badli')($ad);
        });
        static::deleted($log('Ad delete hui'));
        static::deleting(function (Ad $ad) {
            if (! $ad->isForceDeleting()) return;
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
