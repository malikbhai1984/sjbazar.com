<?php

namespace App\Filament\Pages;

class HomeBanner extends HomeSettings
{
    protected static ?string $navigationLabel = 'Banner aur heading';
    protected static ?string $title = 'Banner aur heading';
    protected static ?int $navigationSort = 2;
    protected array $boxes = ['banner'];
}
