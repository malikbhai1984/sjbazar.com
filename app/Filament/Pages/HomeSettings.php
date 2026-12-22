<?php

namespace App\Filament\Pages;

use App\Support\Home;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class HomeSettings extends Page
{
    protected string $view = 'filament.pages.home-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Home::get());
    }

    public function form(Schema $schema): Schema
    {
        $names = ['banner' => 'Banner / Heading', 'categories' => 'Categories', 'search' => 'Search', 'ads' => 'Ads'];
        $num = fn (string $n, string $label, int $min, int $max, string $unit = '') => TextInput::make($n)->label($label)->numeric()->integer()->minValue($min)->maxValue($max)->suffix($unit ?: null);
        $box = fn (string $title, array $fields) => \Filament\Schemas\Components\Section::make($title)->schema($fields)->columns(2)->collapsible();

        return $schema->statePath('data')->components([
            $box('1. Page ki tarteeb (pakar kar upar neeche karen)', [
                Repeater::make('sections')->hiddenLabel()->columnSpanFull()->columns(3)
                    ->schema([
                        Hidden::make('key'),
                        Toggle::make('show')->label('Dikhayen')->columnSpanFull(),
                        $num('width', 'Chaurai (computer)', 40, 100, '%')->placeholder('100'),
                        $num('space', 'Neeche khali jagah', 0, 100, 'px')->placeholder('0'),
                    ])
                    ->itemLabel(fn (array $state): string => $names[$state['key'] ?? ''] ?? 'Section')
                    ->addable(false)->deletable(false)->reorderable()->collapsible(),
            ]),
            $box('2. Banner aur heading', [
                TextInput::make('title')->label('Heading')->maxLength(150),
                $num('banner_h', 'Banner ki unchai', 80, 600, 'px')->required(),
                FileUpload::make('banner')->label('Banner image')->disk('public')->directory('home')->image()->maxSize(2048)->columnSpanFull(),
            ]),
            $box('3. Categories', [
                $num('cats', 'Ek line mein (computer)', 2, 10)->required(),
                $num('icon', 'Image ka size', 32, 120, 'px')->required(),
            ]),
            $box('5. Nayi ads ki manzoori', [
                Toggle::make('auto_approve')->label('Nayi ad khud live ho jaye (admin ki manzoori ke baghair)')->columnSpanFull(),
            ]),
            $box('4. Ad cards', [
                $num('ads', 'Ek line mein (computer)', 1, 6)->required(),
                $num('mobile', 'Ek line mein (mobile)', 1, 2)->required(),
                $num('ad_h', 'Photo ki unchai', 100, 400, 'px')->required(),
                $num('per_page', 'Ek page par kitni ads', 1, 60)->required(),
            ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $data['sections'] = array_values($data['sections']);
        file_put_contents(storage_path('app/home.json'), json_encode($data));
        Notification::make()->title('Save ho gaya')->success()->send();
    }
}