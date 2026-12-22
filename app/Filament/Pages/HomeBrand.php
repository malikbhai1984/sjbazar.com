<?php

namespace App\Filament\Pages;

class HomeBrand extends HomeSettings
{
    protected static ?string $navigationLabel = 'Naam aur rang';
    protected static ?string $title = 'Naam aur rang';
    protected static ?int $navigationSort = 7;
    protected array $boxes = ['brand'];
}
