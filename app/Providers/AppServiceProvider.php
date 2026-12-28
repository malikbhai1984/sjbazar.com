<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        \App\Models\Ad::saving(function ($ad) { $n = trim((string) request()->input('area_name')); if ($n === '' || ! $ad->city_id || $ad->area_id) return; $ad->area_id = \App\Models\Area::firstOrCreate(['city_id' => $ad->city_id, 'slug' => \Illuminate\Support\Str::slug($n) ?: md5($n)], ['name' => mb_substr(strip_tags($n), 0, 60), 'is_active' => true])->id; });
        \App\Models\User::creating(function ($u) {
            $c = request()->input('signup_city');
            if ($c && \App\Models\City::where('name', $c)->exists()) $u->signup_city = $c;
        });
        \App\Models\User::created(fn ($u) => \App\Models\Activity::create(['user_id' => $u->id, 'action' => 'Account bana', 'detail' => $u->email]));
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Login::class, fn ($e) => \App\Models\Activity::create(['user_id' => $e->user->getAuthIdentifier(), 'action' => 'Login', 'detail' => request()->ip()]));
        $days = (int) (\App\Support\Home::get()['expire_days'] ?? 0);
        if ($days > 0 && ! app()->runningInConsole() && \Illuminate\Support\Facades\Cache::add('ads-expire', 1, 3600)) {
            \App\Models\Ad::where('status', 'active')->where('created_at', '<', now()->subDays($days))->update(['status' => 'expired']);
        }
        View::composer("*", function ($view) {
            static $navCategories = null;
            if ($navCategories === null) {
                $navCategories = Category::query()->whereNull("parent_id")->where("is_active", true)->with(["children" => fn ($q) => $q->where("is_active", true)->orderBy("sort_order")->orderBy("name")])->orderBy("sort_order")->orderBy("name")->get();
            }
            $view->with("navCategories", $navCategories);
        });
    }
}
