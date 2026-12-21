<?php

namespace App\Filament\Resources\Ads\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class AdForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')->relationship('user', 'name')->default(fn () => auth()->id())->searchable()->preload()->required(),
                Select::make('category_id')->relationship('category', 'name')->searchable()->preload()->required(),
                Select::make('city_id')->relationship('city', 'name')->searchable()->preload()->live()->afterStateUpdated(fn (Set $set) => $set('area_id', null))->required(),
                Select::make('area_id')->relationship('area', 'name', modifyQueryUsing: fn (Builder $query, Get $get) => $query->where('city_id', $get('city_id')))->searchable()->preload()->default(null),
                TextInput::make('title')->required()->maxLength(255)->live(onBlur: true)->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->required()->maxLength(255),
                TextInput::make('price')->numeric()->default(null)->prefix('PKR'),
                Select::make('condition')->options(['used' => 'Used', 'new' => 'New'])->default('used')->required(),
                TextInput::make('contact_phone')->tel()->maxLength(30)->default(null),
                Select::make('status')->options(['pending' => 'Pending', 'active' => 'Active', 'sold' => 'Sold', 'expired' => 'Expired', 'rejected' => 'Rejected'])->default('pending')->required(),
                DateTimePicker::make('expires_at'),
                Toggle::make('is_negotiable')->default(true)->required(),
                Toggle::make('is_featured')->default(false)->required(),
                Textarea::make('description')->required()->columnSpanFull(),
            ]);
    }
}
