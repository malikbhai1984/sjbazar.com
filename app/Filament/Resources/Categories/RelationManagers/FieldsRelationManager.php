<?php

namespace App\Filament\Resources\Categories\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FieldsRelationManager extends RelationManager
{
    protected static string $relationship = 'fields';

    protected static ?string $title = 'Details ke boxes (user ad lagate waqt bharta hai)';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Box ka naam (jaise Bedrooms)')->required()->maxLength(60),
            Select::make('type')->label('Kism')->options(['text' => 'Likhne wala box', 'number' => 'Number', 'select' => 'List se chunna'])->default('text')->required()->live(),
            TagsInput::make('options')->label('List ke options (Enter dabayen)')->visible(fn ($get) => $get('type') === 'select'),
            Toggle::make('is_required')->label('Zaroori hai'),
            TextInput::make('sort_order')->label('Tarteeb')->numeric()->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('Naam')->searchable(),
                TextColumn::make('type')->label('Kism'),
                IconColumn::make('is_required')->label('Zaroori')->boolean(),
                TextColumn::make('sort_order')->label('Tarteeb')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
// END
