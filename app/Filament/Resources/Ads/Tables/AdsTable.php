<?php

namespace App\Filament\Resources\Ads\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AdsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable()->limit(40),
                TextColumn::make('category.name')->searchable()->sortable(),
                TextColumn::make('city.name')->searchable()->sortable(),
                TextColumn::make('area.name')->toggleable(),
                TextColumn::make('price')->money('PKR', locale: 'en_PK')->sortable(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) { 'active' => 'success', 'pending' => 'warning', 'sold' => 'info', 'rejected' => 'danger', default => 'gray' })->sortable(),
                IconColumn::make('is_featured')->boolean()->sortable(),
                TextColumn::make('user.name')->label('Seller')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('contact_phone')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(['pending' => 'Pending', 'active' => 'Active', 'sold' => 'Sold', 'expired' => 'Expired', 'rejected' => 'Rejected']),
                SelectFilter::make('city_id')->relationship('city', 'name')->label('City'),
                TernaryFilter::make('is_featured')->label('Featured'),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record): bool => $record->status !== 'active')
                    ->action(fn ($record) => $record->update(['status' => 'active'])),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
