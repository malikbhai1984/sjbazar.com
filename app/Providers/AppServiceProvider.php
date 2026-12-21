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
        View::composer("*", function ($view) {
            static $navCategories = null;
            if ($navCategories === null) {
                $navCategories = Category::query()->whereNull("parent_id")->where("is_active", true)->with(["children" => fn ($q) => $q->where("is_active", true)->orderBy("sort_order")->orderBy("name")])->orderBy("sort_order")->orderBy("name")->get();
            }
            $view->with("navCategories", $navCategories);
        });
    }
}
