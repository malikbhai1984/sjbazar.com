<?php

namespace App\Filament\Pages;

class HomeStyle extends HomeSettings
{
    protected static ?string $navigationLabel = 'Har page ka style';
    protected static ?string $title = 'Har page ka style';
    protected static ?int $navigationSort = 10;
    protected array $boxes = ['style'];
}
