<?php

use App\Http\Controllers\ProfileController;


use Illuminate\Support\Facades\Route;



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\ClassifiedsController;
use App\Http\Controllers\SellerAdController;

Route::get('/', [ClassifiedsController::class, 'index'])->name('home');
Route::get('/ads/{slug}', [ClassifiedsController::class, 'show'])->name('ads.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [SellerAdController::class, 'showLogin'])->name('login');
    Route::post('/login', [SellerAdController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [SellerAdController::class, 'showRegister'])->name('register');
    Route::post('/register', [SellerAdController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SellerAdController::class, 'logout'])->name('logout');
    Route::get('/my-ads', [SellerAdController::class, 'myAds'])->name('seller.ads');
    Route::get('/post-ad', [SellerAdController::class, 'create'])->name('seller.create');
    Route::post('/post-ad', [SellerAdController::class, 'store'])->name('seller.store');
    Route::patch('/my-ads/{ad}/sold', [SellerAdController::class, 'markSold'])->name('seller.sold');
    Route::delete('/my-ads/{ad}', [SellerAdController::class, 'destroy'])->name('seller.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/my-ads/{ad}/edit', [SellerAdController::class, 'edit'])->name('seller.edit');
    Route::put('/my-ads/{ad}', [SellerAdController::class, 'update'])->name('seller.update');
    Route::post('/ads/{ad}/favorite', [SellerAdController::class, 'toggleFavorite'])->name('ads.favorite');
    Route::get('/saved-ads', [SellerAdController::class, 'savedAds'])->name('seller.saved');
});

Route::middleware('guest')->whereIn('provider', ['google', 'facebook'])->group(function () {
    Route::get('/auth/{provider}', [\App\Http\Controllers\SocialController::class, 'redirect'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [\App\Http\Controllers\SocialController::class, 'callback']);
});
Route::get('/c/{category:slug}', function (\App\Models\Category $category) {
    $ids = $category->children()->pluck('id')->push($category->id);
    $base = \App\Models\Ad::where('status', 'active')->whereIn('category_id', $ids);
    $counts = (clone $base)->selectRaw('city_id, count(*) as total')->groupBy('city_id')->pluck('total', 'city_id');
    $sort = ['low' => ['price', 'asc'], 'high' => ['price', 'desc']][request('sort')] ?? ['created_at', 'desc'];
    $ads = $base->with(['city', 'images'])
        ->when((int) request('city'), fn ($q, $v) => $q->where('city_id', $v))
        ->when((int) request('min'), fn ($q, $v) => $q->where('price', '>=', $v))
        ->when((int) request('max'), fn ($q, $v) => $q->where('price', '<=', $v))
        ->when(trim((string) request('brand')), fn ($q, $v) => $q->where(fn ($w) => $w->where('title', 'like', "%$v%")->orWhere('category_values', 'like', '%'.($v === 'iPhone' ? 'Apple' : $v).'%')))
        ->tap(fn ($q) => \App\Support\Sort::apply($q))->paginate(18)->withQueryString();
    $parent = $category->parent ?? $category;
    $cities = \App\Models\City::whereIn('id', $counts->keys())->orderBy('name')->get();
    return view('classifieds.category', compact('category', 'parent', 'ads', 'cities', 'counts'));
})->name('category');

Route::view('/about', 'page', ['title' => 'About Us', 'body' => 'janaydey.com Pakistan ki online classified ads website hai.'])->name('about');
Route::view('/contact', 'page', ['title' => 'Contact Us', 'body' => 'Rabtay ki maloomat jald yahan di jayen gi.'])->name('contact');
Route::view('/terms', 'legal.terms')->name('terms');
Route::view('/privacy', 'legal.privacy-policy')->name('privacy');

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
    $near = \App\Support\Sort::list($near);
    $rest = $base()->whereNotIn('id', $near->pluck('id'))->when($city, fn ($q) => $q->where('city_id', $city->id))->tap(fn ($q) => \App\Support\Sort::apply($q))->take(60)->get();

    return view('near', compact('near', 'rest', 'city', 'km', 'options'));
})->name('near');

Route::post('/ads/{ad}/report', function (\Illuminate\Http\Request $r, \App\Models\Ad $ad) {
    $v = $r->validate(['reason' => ['required', \Illuminate\Validation\Rule::in(\App\Models\Report::REASONS)], 'note' => 'nullable|string|max:255']);
    $user = $r->user();
    abort_if($user->blocked_at || $ad->user_id === $user->id, 403);
    \App\Models\Report::updateOrCreate(['ad_id' => $ad->id, 'user_id' => $user->id], $v + ['ip' => $r->ip()]);
    \App\Models\Activity::create(['user_id' => $user->id, 'action' => 'Ad report ki', 'detail' => "#{$ad->id} {$v['reason']}"]);
    $max = (int) (\App\Support\Home::get()['report_limit'] ?? 5);
    if ($max > 0 && \App\Models\Report::trusted($ad->id) >= $max) {
        \App\Models\Ad::where('id', $ad->id)->where('status', 'active')->update(['status' => 'pending']);
        return redirect('/')->with('status', 'Shukriya. Ad jaanch ke liye chhupa di gayi hai.');
    }
    return back()->with('reported', true);
})->middleware(['auth', 'throttle:5,60'])->name('ads.report');

Route::get('/seller/{user}', function (\App\Models\User $user) {
    abort_if($user->blocked_at, 404);
    $ads = \App\Models\Ad::with(['city', 'area', 'images'])->where('user_id', $user->id)->where('status', 'active')
        ->tap(fn ($q) => \App\Support\Sort::apply($q))->paginate(24)->withQueryString();

    return view('classifieds.seller', compact('user', 'ads'));
})->whereNumber('user')->name('seller.profile');

Route::get('/sitemap.xml', function () {
    $xml = \Illuminate\Support\Facades\Cache::remember('seo.sitemap.xml', 3600, function () {
        $urls = [
            [
                'loc' => url('/'),
                'lastmod' => now()->toAtomString(),
                'priority' => '1.0',
                'changefreq' => 'daily',
            ],
        ];

        if (class_exists(\App\Models\Ad::class)) {
            $ads = \App\Models\Ad::query()
                ->where('status', 'active')
                ->latest('updated_at')
                ->limit(500)
                ->get();

            foreach ($ads as $ad) {
                $urls[] = [
                    'loc' => url('/ads/' . ($ad->slug ?? $ad->id)),
                    'lastmod' => optional($ad->updated_at)->toAtomString(),
                    'priority' => '0.8',
                    'changefreq' => 'daily',
                ];
            }
        }

        return view('seo.sitemap', compact('urls'))->render();
    });

    return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
});
Route::view('/data-deletion', 'legal.data-deletion')->name('data-deletion');

Route::redirect('/add/pakistan', '/', 301);

Route::get('/feed.xml', function () {
    $ads = \App\Models\Ad::with(["city", "images"])->where("status", "active")->latest()->limit(25)->get();
    return response()->view("feeds.ads", compact("ads"), 200, ["Content-Type" => "application/xml; charset=UTF-8"]);
})->name("feed.ads");

Route::get("/{city}/{category}", [\App\Http\Controllers\SeoLandingController::class, "cityCategory"])
    ->where(["city" => "[a-z0-9-]+", "category" => "[a-z0-9-]+"])
    ->name("seo.city-category");
