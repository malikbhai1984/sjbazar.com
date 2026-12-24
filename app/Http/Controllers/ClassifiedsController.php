<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Category;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassifiedsController extends Controller
{
    public function index(Request $request): View
    {
        $query = Ad::query()->with(['city', 'area', 'category', 'images'])->where('status', 'active');
        if ($citySlug = $request->string('city')->toString()) { $query->whereHas('city', fn ($q) => $q->where('slug', $citySlug)); }
        if ($catSlug = $request->string('category')->toString()) { $query->whereHas('category', fn ($q) => $q->where('slug', $catSlug)->orWhereHas('parent', fn ($p) => $p->where('slug', $catSlug))); }
        if ($cond = $request->string('condition')->toString()) { if (in_array($cond, ['new', 'used'], true)) { $query->where('condition', $cond); } }
        if ($search = trim($request->string('q')->toString())) { $query->where(fn ($q) => $q->where('title', 'like', '%'.$search.'%')->orWhere('description', 'like', '%'.$search.'%')); }
        $ads = $query->tap(fn ($q) => \App\Support\Sort::apply($q))->paginate((int) \App\Support\Home::get()['per_page'])->withQueryString();
        $cities = City::where('is_active', true)->orderBy('sort_order')->get();
        $categories = Category::whereNull('parent_id')->where('is_active', true)->orderBy('sort_order')->get();
        return view('classifieds.index', compact('ads', 'cities', 'categories'));
    }
    public function show(string $slug): \Illuminate\Http\Response|\Illuminate\Contracts\View\View
    {
        $ad = Ad::with(['user', 'city', 'area', 'category', 'images'])
            ->where('slug', $slug)
            ->first();

        if (! $ad || $ad->status !== 'active') {
            return response()
                ->view('classifieds.ad-gone', ['ad' => $ad], 410)
                ->header('X-Robots-Tag', 'noindex, nofollow');
        }

        $related = Ad::with(['city', 'images'])
            ->where('status', 'active')
            ->where('id', '!=', $ad->id)
            ->where('category_id', $ad->category_id)
            ->latest()
            ->limit(4)
            ->get();

        $sellerAds = Ad::where('user_id', $ad->user_id)->where('status', 'active')->count();

        return view('classifieds.show', compact('ad', 'related', 'sellerAds'));
    }
}
