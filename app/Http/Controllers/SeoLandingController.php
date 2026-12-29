<?php

namespace App\Http\Controllers;

use App\Models\{Ad, Category, City};
use Illuminate\Support\Str;

class SeoLandingController extends Controller
{
    public function cityCategory(string $city, string $category)
    {
        // Ghalat city ya category par 404
        $c = City::all()->first(fn ($x) => Str::slug($x->name) === $city);
        $k = Category::all()->first(fn ($x) => $x->slug === $category || Str::slug($x->name) === $category);
        abort_unless($c && $k, 404);

        $ids = Category::where('parent_id', $k->id)->pluck('id')->push($k->id);
        $ads = Ad::where('status', 'active')->where('city_id', $c->id)->whereIn('category_id', $ids)->latest()->paginate(24);
        [$cityName, $catName, $citySlug, $catSlug] = [$c->name, $k->name, $city, $category];
        $title = "{$catName} in {$cityName} | janaydey.com";
        $description = "Buy and sell {$catName} in {$cityName} on janaydey.com. Free classified ads with direct seller contact.";
        $canonical = url("/{$city}/{$category}");
        $robots = $ads->total() > 0 ? 'index, follow' : 'noindex, follow';

        return view('seo.city-category', compact('ads', 'citySlug', 'catSlug', 'cityName', 'catName', 'title', 'description', 'canonical', 'robots'));
    }
}
