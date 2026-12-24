<?php

namespace App\Support;

class Home
{
    public static function url(?string $u): string
    {
        return preg_match('~^(/|https?://)~i', (string) $u) ? $u : '#';
    }

    public static function get(): array
    {
        $saved = json_decode(@file_get_contents(storage_path('app/home.json')) ?: '', true) ?: [];

        return array_merge([
            'banner_h' => 240, 'icon' => 56, 'ad_h' => 176, 'auto_approve' => true, 'site_name' => 'janaydey.com', 'brand' => '#047857', 'menu_cats' => true, 'menu' => [], 'footer_cats' => 6, 'footer_text' => '', 'footer_cols' => [['title' => 'janaydey.com', 'links' => [['label' => 'About Us', 'url' => '/about'], ['label' => 'Contact Us', 'url' => '/contact'], ['label' => 'Terms of Use', 'url' => '/terms'], ['label' => 'Privacy Policy', 'url' => '/privacy']]]], 'title' => 'Buy Anything|Sell Anything|Shop Worldwide', 'banner' => null, 'cats' => 8, 'ads' => 3, 'mobile' => 1, 'per_page' => 18,
            'sections' => [
                ['key' => 'banner', 'show' => true],
                ['key' => 'categories', 'show' => true],
                ['key' => 'search', 'show' => true],
                ['key' => 'ads', 'show' => true],
            ],
        ], $saved);
    }
}