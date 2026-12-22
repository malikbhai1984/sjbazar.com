<?php

namespace App\Support;

class Home
{
    public static function get(): array
    {
        $saved = json_decode(@file_get_contents(storage_path('app/home.json')) ?: '', true) ?: [];

        return array_merge([
            'banner_h' => 240, 'icon' => 56, 'ad_h' => 176, 'auto_approve' => true, 'site_name' => 'sjbazar', 'brand' => '#047857', 'title' => '', 'banner' => null, 'cats' => 8, 'ads' => 3, 'mobile' => 1, 'per_page' => 18,
            'sections' => [
                ['key' => 'banner', 'show' => true],
                ['key' => 'categories', 'show' => true],
                ['key' => 'search', 'show' => true],
                ['key' => 'ads', 'show' => true],
            ],
        ], $saved);
    }
}