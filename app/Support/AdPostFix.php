<?php

namespace App\Support;

class AdPostFix
{
    private static function files(): array
    {
        $list = ['app/Http/Controllers/SellerAdController.php', 'app/Models/Ad.php', 'app/Providers/AppServiceProvider.php', 'resources/views/seller/create.blade.php', 'resources/views/partials/gps.blade.php', 'routes/web.php'];
        foreach (glob(base_path('resources/views/partials/post-*.blade.php')) as $f) $list[] = 'resources/views/partials/'.basename($f);
        return $list;
    }
    public static function save(): void
    {
        foreach (self::files() as $f) {
            $to = storage_path('app/adpost-good/'.$f);
            @mkdir(dirname($to), 0755, true);
            copy(base_path($f), $to);
        }
    }
    public static function restore(): bool
    {
        if (! is_dir(storage_path('app/adpost-good'))) return false;
        foreach (self::files() as $f) {
            if (is_file($from = storage_path('app/adpost-good/'.$f))) copy($from, base_path($f));
        }
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        if (function_exists('opcache_reset')) @opcache_reset();
        return true;
    }
}
