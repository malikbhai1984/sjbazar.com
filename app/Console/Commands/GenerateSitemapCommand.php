<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use App\Models\Ad;

class GenerateSitemapCommand extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate janaydey.com sitemap.xml without external packages';

    public function handle(): int
    {
        $urls = [
            [
                'loc' => 'https://janaydey.com/',
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => 'https://janaydey.com/post-ad',
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
        ];

        $modelClass = Ad::class;
        if (class_exists($modelClass)) {
            $query = $modelClass::query();
            $table = (new $modelClass)->getTable();

            if (Schema::hasColumn($table, 'status')) {
                $query->where('status', 'active');
            }

            $slugColumn = Schema::hasColumn($table, 'slug') ? 'slug' : 'id';

            $query->latest('updated_at')->chunk(500, function ($ads) use (&$urls, $slugColumn) {
                foreach ($ads as $ad) {
                    $slug = $ad->{$slugColumn} ?? $ad->id;
                    $urls[] = [
                        'loc' => 'https://janaydey.com/ads/' . $slug,
                        'lastmod' => optional($ad->updated_at)->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'daily',
                        'priority' => '0.7',
                    ];
                }
            });
        }

        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"/>');

        foreach ($urls as $entry) {
            $urlNode = $xml->addChild('url');
            $urlNode->addChild('loc', htmlspecialchars($entry['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8'));
            $urlNode->addChild('lastmod', $entry['lastmod']);
            $urlNode->addChild('changefreq', $entry['changefreq']);
            $urlNode->addChild('priority', $entry['priority']);
        }

        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;
        file_put_contents(public_path('sitemap.xml'), $dom->saveXML());

        $this->info('sitemap.xml updated with ' . count($urls) . ' URLs.');

        return self::SUCCESS;
    }
}
