<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoLandingController extends Controller
{
    public function cityCategory(string $city, string $category)
    {
        $citySlug = strtolower(trim($city));
        $catSlug  = strtolower(trim($category));

        $cityName = Str::of($citySlug)->replace("-", " ")->title()->toString();
        $catName  = Str::of($catSlug)->replace("-", " ")->title()->toString();

        $query = DB::table("ads")->whereNull("deleted_at");
        if (Schema::hasColumn("ads", "status")) {
            $query->where("status", "active");
        }

        if (Schema::hasTable("cities")) {
            $cCols = Schema::getColumnListing("cities");
            $cityRow = DB::table("cities")
                ->where(function ($q) use ($citySlug, $cityName, $cCols) {
                    if (in_array("slug", $cCols)) $q->orWhere("slug", $citySlug);
                    if (in_array("name", $cCols)) $q->orWhereRaw("LOWER(name) = ?", [strtolower($cityName)]);
                })
                ->first();
            if ($cityRow && Schema::hasColumn("ads", "city_id")) {
                $cityName = $cityRow->name ?? $cityName;
                $query->where("city_id", $cityRow->id);
            }
        }

        if (Schema::hasTable("categories")) {
            $kCols = Schema::getColumnListing("categories");
            $catRow = DB::table("categories")
                ->where(function ($q) use ($catSlug, $catName, $kCols) {
                    if (in_array("slug", $kCols)) $q->orWhere("slug", $catSlug);
                    if (in_array("name", $kCols)) $q->orWhereRaw("LOWER(name) = ?", [strtolower($catName)]);
                })
                ->first();
            if ($catRow && Schema::hasColumn("ads", "category_id")) {
                $catName = $catRow->name ?? $catName;
                $query->where("category_id", $catRow->id);
            }
        }

        $ads = $query->orderByDesc("created_at")->paginate(24);

        $title = "{$catName} in {$cityName} — OLX Alternative | janaydey.com";
        $description = "Buy and sell {$catName} in {$cityName} on janaydey.com. Free classified ads, local PKR prices, and direct seller contact.";
        $canonical = url("/{$citySlug}/{$catSlug}");

        $robots = (isset($ads) && method_exists($ads,"total") && $ads->total() > 0) ? "index, follow" : "noindex, follow";
        return view("seo.city-category", compact(
            "ads", "citySlug", "catSlug", "cityName", "catName", "title", "description", "canonical", "robots"
        ));
    }
}