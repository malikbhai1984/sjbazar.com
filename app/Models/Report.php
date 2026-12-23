<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    public const REASONS = ['Fraud ya dhoka', 'Fake ya ghalat maloomat', 'Pehle paise mang raha hai', 'Mana ki hui cheez', 'Dohri ad', 'Cheez bik chuki hai', 'Gandi ya badtameez', 'Kuch aur'];

    protected $guarded = [];

    /** Sirf 3+ din purane accounts ki reports (auto-hide ke liye) */
    public static function trusted(int $adId): int
    {
        return static::where('ad_id', $adId)->whereIn('user_id', User::where('created_at', '<=', now()->subDays(3))->select('id'))->count();
    }
}