<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
->defaultSort(fn ($query) => $query->orderByDesc(\App\Models\Activity::selectRaw('max(created_at)')->whereColumn('activities.user_id', 'users.id'))->orderByDesc('users.id'))
            ->columns([
                TextColumn::make('id')->label('User ID')->searchable()->sortable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
TextColumn::make('shehar')->label('City')->state(fn ($record) => $record->signup_city ?: \App\Models\Ad::withTrashed()->where('user_id', $record->id)->get()->map(fn ($a) => $a->city?->name)->filter()->unique()->implode(', ') ?: 'Ad nahi lagayi'),
                TextColumn::make('total')->label('Kul ads')->state(fn ($record) => \App\Models\Ad::withTrashed()->where('user_id', $record->id)->count()),
                TextColumn::make('gone')->label('Delete hui')->state(fn ($record) => \App\Models\Ad::onlyTrashed()->where('user_id', $record->id)->count()),
                TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                \Filament\Actions\Action::make('block')->label(fn ($record) => $record->blocked_at ? 'Unblock' : 'Block')->color('danger')->requiresConfirmation()
                    ->visible(fn ($record) => $record->email !== 'shahidjamshaid@live.com')
                    ->action(function ($record) {
                        $record->forceFill(['blocked_at' => $record->blocked_at ? null : now()])->save();
                        if ($record->blocked_at) \App\Models\Ad::where('user_id', $record->id)->where('status', 'active')->update(['status' => 'rejected']);
                    }),
                \Filament\Actions\Action::make('detail')->label('Poori detail')->slideOver()->modalSubmitAction(false)->modalContent(fn ($record) => view('filament.user-detail', ['user' => $record])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
