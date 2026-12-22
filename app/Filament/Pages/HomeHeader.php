<?php

namespace App\Filament\Pages;

class HomeHeader extends HomeSettings
{
    protected static ?string $navigationLabel = 'Header (upar ki patti)';
    protected static ?string $title = 'Header (upar ki patti)';
    protected static ?int $navigationSort = 9;
    protected array $boxes = ['header'];
}
