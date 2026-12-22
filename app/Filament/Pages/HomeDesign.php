<?php

namespace App\Filament\Pages;

class HomeDesign extends HomeSettings
{
    protected static ?string $navigationLabel = 'Design aur rang';
    protected static ?string $title = 'Design aur rang';
    protected static ?int $navigationSort = 8;
    protected array $boxes = ['design'];
}