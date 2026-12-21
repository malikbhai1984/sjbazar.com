<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            \Filament\Actions\Action::make('layout')
                ->label('Home Settings')
                ->schema([
                    \Filament\Forms\Components\TextInput::make('cats')->label('Ek line mein categories (computer)')->numeric()->minValue(2)->maxValue(10)->required(),
                    \Filament\Forms\Components\TextInput::make('ads')->label('Ek line mein ad cards (computer)')->numeric()->minValue(1)->maxValue(6)->required(),
                ])
                ->fillForm(fn () => json_decode(@file_get_contents(storage_path('app/home.json')) ?: '', true) ?: ['cats' => 8, 'ads' => 3])
                ->action(fn (array $data) => file_put_contents(storage_path('app/home.json'), json_encode($data))),
        ];
    }
}
