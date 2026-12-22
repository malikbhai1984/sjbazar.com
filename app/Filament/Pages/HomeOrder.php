<?php

namespace App\Filament\Pages;

class HomeOrder extends HomeSettings
{
    protected static ?string $navigationLabel = 'Page ki tarteeb';
    protected static ?string $title = 'Page ki tarteeb';
    protected static ?int $navigationSort = 3;
    protected array $boxes = ['order'];
}
