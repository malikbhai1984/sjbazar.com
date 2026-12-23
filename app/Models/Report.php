<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    public const REASONS = ['Fraud ya dhoka', 'Fake ya ghalat maloomat', 'Pehle paise mang raha hai', 'Mana ki hui cheez', 'Dohri ad', 'Cheez bik chuki hai', 'Gandi ya badtameez', 'Kuch aur'];

    protected $guarded = [];
}