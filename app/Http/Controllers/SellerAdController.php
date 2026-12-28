<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\AdImage;
use App\Models\Area;
use App\Models\Category;
use App\Models\CategoryField;
use App\Models\City;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SellerAdController extends Controller
{
    public function showLogin(): View { return view('auth.login'); }
    public function login(Request $request): RedirectResponse
    {
        $creds = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        if (Auth::attempt($creds, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('seller.ads'));
        }
        return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
    }
    public function showRegister(): View { return view('auth.register'); }
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'unique:users,email'], 'password' => ['required', 'min:8', 'confirmed']]);
        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => Hash::make($data['password'])]);
        Auth::login($user);
        return redirect()->intended(route('seller.create'))->with('status', 'Account ban gaya. Ab apni ad lagayen.');
    }
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('home');
    }
    public function myAds(): View
    {
        $ads = Ad::with(['city', 'category', 'images'])->where('user_id', Auth::id())->tap(fn ($q) => \App\Support\Sort::apply($q))->paginate(15)->withQueryString();
        return view('seller.ads', compact('ads'));
    }
    public function create(): View
    {
        $cities = City::where('is_active', true)->orderBy('sort_order')->get();
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $fields = CategoryField::orderBy('id')->get();
        return view('seller.create', compact('cities', 'areas', 'categories', 'fields'));
    }
    public function store(Request $request): RedirectResponse
    {
        $set = \App\Support\Home::get();
        $max = (int) ($set['ad_limit'] ?? 5);
        $days = (int) ($set['limit_days'] ?? 30);
        if ($max > 0 && Ad::withTrashed()->where('user_id', Auth::id())->where('created_at', '>=', now()->subDays($days))->count() >= $max) {
            return back()->withInput()->withErrors(['title' => "Aap $days din mein $max ads laga sakte hain. Limit poori ho gayi hai."]);
        }
        if ($name = trim((string) $request->input('new_category'))) {
            $request->validate(['new_category' => ['string', 'min:2', 'max:60'], 'new_parent' => ['nullable', 'exists:categories,id']]);
            $limit = 'newcat:'.Auth::id();
            if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($limit, 5)) {
                return back()->withInput()->withErrors(['new_category' => 'Bohat zyada nayi categories. Baad mein koshish karen.']);
            }
            \Illuminate\Support\Facades\RateLimiter::hit($limit, 3600);
            $parent = $request->filled('new_parent') ? Category::whereNull('parent_id')->find($request->input('new_parent')) : null;
            $slug = \Illuminate\Support\Str::slug(($parent ? $parent->name.'-' : '').$name) ?: 'cat-'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(6));
            $category = Category::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'parent_id' => $parent?->id, 'is_active' => true,
                'sort_order' => (int) Category::where('parent_id', $parent?->id)->max('sort_order') + 1,
            ]);
            $request->merge(['category_id' => $category->id]);
        }
        $data = $request->validate(['title' => ['required', 'string', 'max:200'], 'category_id' => ['required', 'exists:categories,id'], 'city_id' => ['required', 'exists:cities,id'], 'area_id' => ['nullable', 'exists:areas,id'], 'price' => ['nullable', 'numeric', 'min:0'], 'condition' => ['required', 'in:new,used'], 'contact_phone' => ['required', 'string', 'max:30'], 'description' => ['required', 'string', 'max:5000'], 'is_negotiable' => ['nullable'], 'images.*' => ['nullable', 'image', 'max:8192']]);
        $baseSlug = Str::slug($data['title']) ?: 'ad';
        $slug = $baseSlug . '-' . Str::lower(Str::random(6));
        $ad = Ad::create(['user_id' => Auth::id(), 'category_id' => $data['category_id'], 'city_id' => $data['city_id'], 'area_id' => $data['area_id'] ?? null, 'title' => $data['title'], 'slug' => $slug, 'price' => $data['price'] ?? null, 'is_negotiable' => $request->boolean('is_negotiable'), 'condition' => $data['condition'], 'description' => $data['description'], 'contact_phone' => $data['contact_phone'], 'status' => \App\Support\Home::get()['auto_approve'] ? 'active' : 'pending', 'is_featured' => false, 'category_values' => $this->categoryValues($request, (int) $data['category_id'])]);
        if ($request->hasFile('images')) {
            foreach (array_slice($request->file('images'), 0, 50) as $i => $file) {
                $path = $file->store('ads', 'public');
                AdImage::create(['ad_id' => $ad->id, 'path' => $path, 'sort_order' => $i]);
            }
        }
        if ($secret = config('services.ga4.api_secret')) { try { \Illuminate\Support\Facades\Http::timeout(2)->post('https://www.google-analytics.com/mp/collect?measurement_id=G-H72Q4HW5R1&api_secret=' . $secret, ['client_id' => (string) (auth()->id() ?? request()->session()->getId()), 'events' => [['name' => 'ad_posted', 'params' => ['currency' => 'PKR', 'value' => 1]]]]); } catch (\Throwable $e) {} } 
        return redirect()->route('seller.ads')->with(['status' => 'Ad submitted for review.', 'ad_posted' => 1]);
    }
    private function categoryValues(Request $request, int $categoryId): array
    {
        $names = CategoryField::whereIn('category_id', array_filter([$categoryId, Category::whereKey($categoryId)->value('parent_id')]))->pluck('name')->all();
        $input = $request->input('category_values', []);
        return collect(is_array($input) ? $input : [])
            ->only($names)
            ->filter(fn ($v) => is_string($v) && $v !== '' && mb_strlen($v) <= 255)
            ->all();
    }

    public function markSold(Ad $ad): RedirectResponse
    {
        abort_unless($ad->user_id === Auth::id(), 403);
        $ad->update(['status' => 'sold']);
        return back()->with('status', 'Marked as sold.');
    }
    public function destroy(Ad $ad): RedirectResponse
    {
        abort_unless($ad->user_id === Auth::id(), 403);
        $ad->delete();
        return back()->with('status', 'Ad deleted.');
    }

    public function edit(Ad $ad): View {
        abort_unless($ad->user_id === Auth::id(), 403);
        $cities = City::where('is_active', true)->orderBy('sort_order')->get();
        $areas = Area::where('is_active', true)->orderBy('name')->get();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $fields = CategoryField::orderBy('sort_order')->orderBy('id')->get();
        return view('seller.edit', compact('ad', 'cities', 'areas', 'categories', 'fields'));
    }
    public function update(Request $request, Ad $ad): RedirectResponse {
        abort_unless($ad->user_id === Auth::id(), 403);
        $data = $request->validate(['title' => ['required', 'string', 'max:200'], 'category_id' => ['required', 'exists:categories,id'], 'city_id' => ['required', 'exists:cities,id'], 'area_id' => ['nullable', 'exists:areas,id'], 'price' => ['nullable', 'numeric', 'min:0'], 'condition' => ['required', 'in:new,used'], 'contact_phone' => ['required', 'string', 'max:30'], 'description' => ['required', 'string', 'max:5000'], 'category_values' => ['nullable', 'array'], 'images.*' => ['nullable', 'image', 'max:8192']]);
        $ad->update(['status' => $ad->status === 'sold' ? 'sold' : ($ad->status !== 'rejected' && \App\Support\Home::get()['auto_approve'] ? 'active' : 'pending'), 'category_id' => $data['category_id'], 'city_id' => $data['city_id'], 'area_id' => $data['area_id'] ?? null, 'title' => $data['title'], 'price' => $data['price'] ?? null, 'is_negotiable' => $request->boolean('is_negotiable'), 'condition' => $data['condition'], 'description' => $data['description'], 'contact_phone' => $data['contact_phone'], 'category_values' => $this->categoryValues($request, (int) $data['category_id'])]);
        if ($request->hasFile('images')) {
            $left = max(0, 50 - $ad->images()->count());
            $start = (int) $ad->images()->max('sort_order') + 1;
            foreach (array_slice($request->file('images'), 0, $left) as $i => $file) {
                $path = $file->store('ads', 'public');
                AdImage::create(['ad_id' => $ad->id, 'path' => $path, 'sort_order' => $start + $i]);
            }
        }
        return redirect()->route('seller.ads')->with('status', 'Ad updated and sent for review.');
    }
    public function toggleFavorite(Ad $ad): RedirectResponse {
        $fav = Favorite::where('user_id', Auth::id())->where('ad_id', $ad->id)->first();
        if ($fav) { $fav->delete(); $msg = 'Removed from saved ads.'; }
        else { Favorite::create(['user_id' => Auth::id(), 'ad_id' => $ad->id]); $msg = 'Saved to favorites.'; }
        return back()->with('status', $msg);
    }
    public function savedAds(): View {
        $ads = Ad::with(['city', 'category', 'images'])->whereHas('favorites', fn ($q) => $q->where('user_id', Auth::id()))->tap(fn ($q) => \App\Support\Sort::apply($q))->paginate(15)->withQueryString();
        return view('seller.saved', compact('ads'));
    }
}
