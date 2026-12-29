<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SyncSeoSitemap extends Command
{
    protected $signature = "seo:sync-sitemap";
    protected $description = "Generate split sitemap index with active ads and populated city/category pages";

    public function handle(): int
    {
        $hasStatus = Schema::hasTable("ads") && Schema::hasColumn("ads", "status");
        $adsUrls = [["loc" => url("/"), "freq" => "daily", "prio" => "1.0"]];

        if (Schema::hasTable("ads")) {
            $q = DB::table("ads")->whereNull("deleted_at")->select("slug", "updated_at");
            if ($hasStatus) $q->where("status", "active");
            foreach ($q->orderByDesc("id")->limit(5000)->get() as $ad) {
                if (!empty($ad->slug)) {
                    $adsUrls[] = [
                        "loc" => url("/ads/" . $ad->slug),
                        "lastmod" => $ad->updated_at ? date(DATE_ATOM, strtotime((string) $ad->updated_at)) : null,
                        "freq" => "daily",
                        "prio" => "0.8",
                    ];
                }
            }
        }

        $landingUrls = [];
        if (Schema::hasTable("ads") && Schema::hasTable("cities") && Schema::hasTable("categories")) {
            $q = DB::table("ads")->whereNull("deleted_at");
            if ($hasStatus) $q->where("status", "active");
            $combos = $q->select("city_id", "category_id")->distinct()->get();
            $cities = DB::table("cities")->pluck("name", "id");
            $cats = DB::table("categories")->pluck("name", "id");
            foreach ($combos as $row) {
                $cName = $cities[$row->city_id] ?? null;
                $kName = $cats[$row->category_id] ?? null;
                if (!$cName || !$kName) continue;
                $cSlug = Str::slug((string) $cName);
                $kSlug = Str::slug((string) $kName);
                if ($cSlug === "" || $kSlug === "") continue;
                $landingUrls[] = ["loc" => url("/{$cSlug}/{$kSlug}"), "freq" => "daily", "prio" => "0.7"];
            }
        }

        $writeUrlset = function (string $file, array $items): int {
            $seen = [];
            $out = ["<?xml version=\"1.0\" encoding=\"UTF-8\"?>", "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">"];
            foreach ($items as $u) {
                if (isset($seen[$u["loc"]])) continue;
                $seen[$u["loc"]] = true;
                $out[] = "  <url>";
                $out[] = "    <loc>" . htmlspecialchars($u["loc"], ENT_XML1) . "</loc>";
                if (!empty($u["lastmod"])) $out[] = "    <lastmod>" . $u["lastmod"] . "</lastmod>";
                $out[] = "    <changefreq>" . $u["freq"] . "</changefreq>";
                $out[] = "    <priority>" . $u["prio"] . "</priority>";
                $out[] = "  </url>";
            }
            $out[] = "</urlset>";
            file_put_contents(public_path($file), implode("\n", $out) . "\n");
            return count($seen);
        };

        $cAds = $writeUrlset("sitemap-ads.xml", $adsUrls);
        $cLand = $writeUrlset("sitemap-landing.xml", $landingUrls);

        $now = date(DATE_ATOM);
        $index = [
            "<?xml version=\"1.0\" encoding=\"UTF-8\"?>",
            "<sitemapindex xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">",
            "  <sitemap><loc>" . htmlspecialchars(url("/sitemap-ads.xml"), ENT_XML1) . "</loc><lastmod>{$now}</lastmod></sitemap>",
            "  <sitemap><loc>" . htmlspecialchars(url("/sitemap-landing.xml"), ENT_XML1) . "</loc><lastmod>{$now}</lastmod></sitemap>",
            "</sitemapindex>",
        ];
        file_put_contents(public_path("sitemap.xml"), implode("\n", $index) . "\n");

        $this->info("Index ready. Ads URLs: {$cAds}, Populated Landing URLs: {$cLand}");
        return self::SUCCESS;
    }
}
