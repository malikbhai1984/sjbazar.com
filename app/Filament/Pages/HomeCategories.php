<?php

namespace App\Filament\Pages;

class HomeCategories extends HomeSettings
{
    protected static ?string $navigationLabel = 'Categories';
    protected static ?string $title = 'Categories';
    protected static ?int $navigationSort = 1;
    protected array $boxes = ['categories', 'catsize'];
}
