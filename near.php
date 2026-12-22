<?php
$out = [];
function sub($p, $a, $b) {
    global $out;
    $s = $out[$p] ?? file_get_contents($p);
    if (!str_contains($s, $a)) { echo "RUK GAYA, kuch nahi badla: $p => $a\n"; exit(1); }
    $out[$p] = implode($b, explode($a, $s, 2));
}
if (is_file('resources/views/near.blade.php')) { echo "Pehle se laga hua hai\n"; exit(1); }
sub('app/Models/Ad.php', "static::created(", <<<'X'
static::saving(function (Ad $ad) {
            $lat = request()->input('lat'); $lng = request()->input('lng');
            if (is_numeric($lat) && is_numeric($lng) && abs($lat) <= 90 && abs($lng) <= 180) {
                $ad->lat = round($lat, 3); $ad->lng = round($lng, 3);
            }
        });
        static::created(
X);
sub('resources/views/seller/create.blade.php', '@csrf', "@csrf\n@include('partials.gps')");
sub('resources/views/seller/edit.blade.php', '@csrf', "@csrf\n@include('partials.gps')");
sub('resources/views/layouts/app.blade.php', '<nav class="flex', "@include('partials.near-btn')\n<nav class=\"flex");
sub('app/Filament/Pages/HomeSettings.php', "Toggle::make('auto_approve')", "\$num('near_km', 'Near me: shuru ka faasla', 1, 100, 'km')->placeholder('5'),\n                Toggle::make('auto_approve')");

$out['resources/views/partials/gps.blade.php'] = <<<'X'
<input type="hidden" name="lat" id="lat" value="{{ old('lat') }}"><input type="hidden" name="lng" id="lng" value="{{ old('lng') }}">
<div><button type="button" class="border px-4 py-2" onclick="const s=document.getElementById('gps-s');if(!navigator.geolocation){s.textContent='Is browser mein location nahi hai';return}s.textContent='Location li ja rahi hai...';navigator.geolocation.getCurrentPosition(p=>{lat.value=p.coords.latitude;lng.value=p.coords.longitude;s.textContent='Location lag gayi'},()=>s.textContent='Location nahi mili. Browser mein ijazat dein.')">&#128205; Cheez ki location lagayen</button>
<span id="gps-s" class="text-sm text-slate-600">Jahan cheez mojood hai wahan se dabayein, taake qareeb ke buyers ko nazar aaye.</span></div>
X;
$out['resources/views/partials/near-btn.blade.php'] = <<<'X'
<button type="button" class="font-bold text-sm" onclick="if(!navigator.geolocation){alert('Location support nahi');return}navigator.geolocation.getCurrentPosition(p=>location.href='{{ url('/near-me') }}?lat='+p.coords.latitude.toFixed(3)+'&lng='+p.coords.longitude.toFixed(3),()=>alert('Location ki ijazat dein'))">&#128205; Near me</button>
X;
$out['resources/views/near.blade.php'] = <<<'X'
@extends('layouts.app')
@section('title', 'Qareeb ki ads')
@section('content')
<div class="mb-4 flex flex-wrap gap-2">@foreach($options as $o)<a href="{{ request()->fullUrlWithQuery(['km' => $o]) }}" class="rounded-full border px-4 py-2 {{ $o == $km ? 'bg-emerald-700 text-white' : 'bg-white' }}">{{ $o }} km</a>@endforeach</div>
@foreach(["$km km ke andar" => $near, ($city ? $city->name.' ki baqi ads' : 'Baqi ads') => $rest] as $head => $list)
<h2 class="mb-3 mt-6 text-xl font-bold">{{ $head }}</h2>
<div class="ad-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
@forelse($list as $ad)
  <a href="{{ route('ads.show', $ad->slug) }}" class="overflow-hidden rounded-xl border bg-white">
    <div class="h-44 bg-slate-100">@if($img = $ad->images->first()?->path)<img src="{{ asset('storage/'.$img) }}" alt="{{ $ad->title }}" class="h-full w-full object-cover">@endif</div>
    <div class="p-3"><div class="text-lg font-bold">{{ $ad->price ? 'PKR '.number_format($ad->price) : 'Call for Price' }}</div><div>{{ $ad->title }}</div>
    <div class="text-xs text-slate-500">{{ $ad->area?->name }} {{ $ad->city?->name }}@isset($ad->km), {{ number_format($ad->km, 1) }} km @endisset</div></div>
  </a>
@empty
  <p class="col-span-full text-slate-500">Yahan abhi koi ad nahi.</p>
@endforelse
</div>
@endforeach
@endsection
X;
$out['database/migrations/2026_12_22_000001_add_ad_location.php'] = <<<'X'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ads', function (Blueprint $t) {
            $t->decimal('lat', 9, 6)->nullable();
            $t->decimal('lng', 9, 6)->nullable();
        });
    }
};
X;
$out['routes/web.php'] = file_get_contents('routes/web.php') . <<<'X'


Route::get('/near-me', function (\Illuminate\Http\Request $r) {
    $v = $r->validate(['lat' => 'required|numeric|between:-90,90', 'lng' => 'required|numeric|between:-180,180', 'km' => 'nullable|integer|between:1,100']);
    $def = (int) (\App\Support\Home::get()['near_km'] ?? 5) ?: 5;
    $km = (int) ($v['km'] ?? $def);
    $options = collect([2, 5, 10, $def])->unique()->sort()->values();
    $dist = fn ($a, $b) => 6371 * 2 * asin(min(1, sqrt(sin(deg2rad($a - $v['lat']) / 2) ** 2 + cos(deg2rad($v['lat'])) * cos(deg2rad($a)) * sin(deg2rad($b - $v['lng']) / 2) ** 2)));
    $centres = ['lahore' => [31.520, 74.359], 'karachi' => [24.861, 67.001], 'islamabad' => [33.684, 73.048], 'rawalpindi' => [33.565, 73.017], 'faisalabad' => [31.450, 73.135], 'multan' => [30.158, 71.525], 'peshawar' => [34.015, 71.525], 'quetta' => [30.180, 66.975], 'sialkot' => [32.495, 74.523], 'gujranwala' => [32.188, 74.195], 'hyderabad' => [25.396, 68.358]];
    $city = \App\Models\City::whereIn('slug', array_keys($centres))->get()->sortBy(fn ($c) => $dist(...$centres[$c->slug]))->first();
    if ($city && $dist(...$centres[$city->slug]) > 60) $city = null;
    $base = fn () => \App\Models\Ad::with(['city', 'area', 'images'])->where('status', 'active');
    $near = $base()->whereNotNull('lat')->get()->each(fn ($a) => $a->km = $dist($a->lat, $a->lng))->where('km', '<=', $km)->sortBy('km')->take(60);
    $rest = $base()->whereNotIn('id', $near->pluck('id'))->when($city, fn ($q) => $q->where('city_id', $city->id))->latest()->take(60)->get();

    return view('near', compact('near', 'rest', 'city', 'km', 'options'));
})->name('near');
X;
foreach ($out as $f => $t) file_put_contents($f, $t);
echo "OK NEAR\n";
