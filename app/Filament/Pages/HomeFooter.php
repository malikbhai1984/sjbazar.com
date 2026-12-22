<?php

namespace App\Filament\Pages;

class HomeFooter extends HomeSettings
{
    protected static ?string $navigationLabel = 'Footer';
    protected static ?string $title = 'Footer';
    protected static ?int $navigationSort = 6;
    protected array $boxes = ['footer'];
}
