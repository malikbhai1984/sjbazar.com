<?php

namespace App\Filament\Pages;

class HomeMenu extends HomeSettings
{
    protected static ?string $navigationLabel = 'Header menu';
    protected static ?string $title = 'Header menu';
    protected static ?int $navigationSort = 5;
    protected array $boxes = ['menu'];
}
