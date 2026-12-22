<?php

namespace App\Filament\Pages;

class HomeCards extends HomeSettings
{
    protected static ?string $navigationLabel = 'Ads aur manzoori';
    protected static ?string $title = 'Ads aur manzoori';
    protected static ?int $navigationSort = 4;
    protected array $boxes = ['cards', 'approve'];
}
