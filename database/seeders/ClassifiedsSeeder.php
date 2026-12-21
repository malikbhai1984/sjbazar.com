<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClassifiedsSeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'Lahore', 'province' => 'Punjab', 'sort_order' => 1],
            ['name' => 'Karachi', 'province' => 'Sindh', 'sort_order' => 2],
            ['name' => 'Islamabad', 'province' => 'ICT', 'sort_order' => 3],
            ['name' => 'Rawalpindi', 'province' => 'Punjab', 'sort_order' => 4],
            ['name' => 'Faisalabad', 'province' => 'Punjab', 'sort_order' => 5],
            ['name' => 'Multan', 'province' => 'Punjab', 'sort_order' => 6],
        ];
        foreach ($cities as $c) {
            DB::table('cities')->updateOrInsert(['slug' => Str::slug($c['name'])], $c + ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }
        $lahoreId = DB::table('cities')->where('slug', 'lahore')->value('id');
        if ($lahoreId) {
            foreach (['Gulberg', 'DHA', 'Model Town', 'Johar Town', 'Akbari Mandi'] as $a) {
                DB::table('areas')->updateOrInsert(['city_id' => $lahoreId, 'slug' => Str::slug($a)], ['name' => $a, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
        $cats = [
            ['name' => 'Mobiles & Tablets', 'icon' => 'heroicon-o-device-phone-mobile', 'sort_order' => 1],
            ['name' => 'Vehicles', 'icon' => 'heroicon-o-truck', 'sort_order' => 2],
            ['name' => 'Property for Sale', 'icon' => 'heroicon-o-home', 'sort_order' => 3],
            ['name' => 'Property for Rent', 'icon' => 'heroicon-o-key', 'sort_order' => 4],
            ['name' => 'Electronics & Home', 'icon' => 'heroicon-o-tv', 'sort_order' => 5],
            ['name' => 'Food, Spices & Agro', 'icon' => 'heroicon-o-shopping-bag', 'sort_order' => 6],
            ['name' => 'Jobs & Services', 'icon' => 'heroicon-o-briefcase', 'sort_order' => 7],
        ];
        foreach ($cats as $cat) {
            DB::table('categories')->updateOrInsert(['slug' => Str::slug($cat['name'])], $cat + ['parent_id' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
}
